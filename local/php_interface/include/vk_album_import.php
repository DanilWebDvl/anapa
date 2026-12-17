<?php

namespace Dinamo;

use Bitrix\Main\Loader;
use Bitrix\Main\Web\HttpClient;

final class VkAlbumImport
{
    public const IBLOCK = 6;
    public const PROPERTY = 'MORE_PHOTO';

    public static function canEdit(int $id): bool
    {
        if ($id <= 0 || !$GLOBALS['USER']->IsAuthorized() || !Loader::includeModule('iblock')) {
            return false;
        }

        $element = \CIBlockElement::GetList([], [
            'IBLOCK_ID' => self::IBLOCK, 'ID' => $id, 'CHECK_PERMISSIONS' => 'N',
        ], false, false, ['ID'])->Fetch();

        return (bool)$element && \CIBlockElementRights::UserHasRightTo(
            self::IBLOCK, $id, 'element_edit'
        );
    }

    public static function addButton(array &$items): void
    {
        if ($GLOBALS['APPLICATION']->GetCurPage(true) !== '/bitrix/admin/iblock_element_edit.php'
            || (int)($_GET['IBLOCK_ID'] ?? 0) !== self::IBLOCK
            || !self::canEdit($id = (int)($_GET['ID'] ?? 0))) {
            return;
        }

        $items[] = [
            'TEXT' => 'Импорт из ВК',
            'LINK' => '/local/tools/vk_album_import.php?' . http_build_query(['ID' => $id, 'lang' => LANGUAGE_ID]),
        ];
    }

    public static function albumPhotos(string $url): array
    {
        if (!preg_match('~^https://(?:www\.|m\.)?vk\.(?:ru|com)/(album-?\d+_\d+)/?(?:[?#][^\s]*)?$~iD', trim($url), $match)) {
            throw new \RuntimeException('Введите ссылку на альбом ВКонтакте.');
        }

        $albumUrl = 'https://vk.ru/' . strtolower($match[1]);
        $photos = [];
        $expected = null;
        for ($page = 0; $page < 30; $page++) {
            $offset = count($photos);
            $html = self::fetch($albumUrl . ($offset ? '?offset=' . $offset : ''), 6000000);
            if ($expected === null && preg_match('/"totalCount"\s*:\s*(\d+)\s*,\s*"moreFrom"\s*:\s*"' . preg_quote($match[1], '/') . '"/i', $html, $count)) {
                $expected = (int)$count[1];
            }

            preg_match_all('~<div\b[^>]*\bid="photo_row_(-?\d+_\d+)"[^>]*>~i', $html, $rows, PREG_SET_ORDER);
            foreach ($rows as [$tag, $id]) {
                $photos[$id] ??= '';
                if (preg_match('~background-image:\s*url\((https://[^\s)]+)\)~i', $tag, $image)) {
                    $photos[$id] = self::largestImage(html_entity_decode($image[1], ENT_QUOTES, 'UTF-8'));
                }
            }

            if ($expected !== null && count($photos) >= $expected) {
                break;
            }
            $more = str_contains($html, 'id="ui_photos_load_more"');
            if (count($photos) === $offset || ($expected === null && !$more)) {
                break;
            }
        }

        if (!$photos) {
            throw new \RuntimeException('Фотографии не найдены. Проверьте, открывается ли альбом без входа в ВК.');
        }

        return [$photos, $expected === null || count($photos) < $expected];
    }

    public static function import(int $id, string $url): array
    {
        [$photos, $incomplete] = self::albumPhotos($url);
        return self::importPhotos($id, $photos, $incomplete);
    }

    public static function importPhotos(int $id, array $photos, bool $incomplete = false): array
    {
        if (!self::canEdit($id)) {
            throw new \RuntimeException('Недостаточно прав для импорта в этот фотоальбом.');
        }
        $property = \CIBlockProperty::GetList([], [
            'IBLOCK_ID' => self::IBLOCK, 'CODE' => self::PROPERTY, 'ACTIVE' => 'Y',
        ])->Fetch();
        if (!$property || $property['PROPERTY_TYPE'] !== 'F' || $property['MULTIPLE'] !== 'Y') {
            throw new \RuntimeException('В инфоблоке отсутствует множественное файловое свойство MORE_PHOTO.');
        }

        $lock = fopen(sys_get_temp_dir() . '/dinamo-vk-album-' . $id . '.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
            if ($lock) {
                fclose($lock);
            }
            throw new \RuntimeException('Импорт в этот фотоальбом уже запущен.');
        }

        try {
            $deadline = microtime(true) + 32;
            $existing = self::existingPhotos($id);
            $result = ['added' => 0, 'skipped' => 0, 'failed' => 0, 'pending' => 0, 'incomplete' => $incomplete];
            foreach ($photos as $photoId => $imageUrl) {
                $name = 'vk-photo_' . $photoId;
                if (isset($existing[$name])) {
                    $result['skipped']++;
                    continue;
                }
                if (microtime(true) >= $deadline) {
                    break;
                }

                try {
                    self::appendPhoto($id, $name, $imageUrl);
                    $result['added']++;
                } catch (\RuntimeException $e) {
                    $result['failed']++;
                }
            }
            $result['pending'] = count($photos) - $result['added'] - $result['skipped'] - $result['failed'];
            if ($result['added']) {
                \CIBlock::clearIblockTagCache(self::IBLOCK);
            }
            return $result;
        } finally {
            fclose($lock);
        }
    }

    private static function existingPhotos(int $id): array
    {
        $photos = [];
        $values = \CIBlockElement::GetProperty(self::IBLOCK, $id, [], ['CODE' => self::PROPERTY]);
        while ($value = $values->Fetch()) {
            if ($value['VALUE'] && ($file = \CFile::GetFileArray($value['VALUE']))) {
                $photos[pathinfo($file['ORIGINAL_NAME'], PATHINFO_FILENAME)] = true;
            }
        }
        return $photos;
    }

    private static function appendPhoto(int $id, string $name, string $url): void
    {
        if ($url === '') {
            throw new \RuntimeException('В разметке ВК отсутствует ссылка на снимок.');
        }
        $data = self::fetch($url, 20 * 1024 * 1024);
        $image = @getimagesizefromstring($data);
        $extension = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$image[2] ?? 0] ?? null;
        if (!$extension || $image[0] * $image[1] > 80000000) {
            throw new \RuntimeException('Недопустимый формат или размер снимка.');
        }

        $temporary = tempnam(sys_get_temp_dir(), 'vk-photo-');
        if ($temporary === false) {
            throw new \RuntimeException('Не удалось создать временный файл.');
        }
        try {
            if (file_put_contents($temporary, $data) !== strlen($data)) {
                throw new \RuntimeException('Не удалось сохранить временный файл.');
            }
            $file = \CFile::MakeFileArray($temporary);
            $file['name'] = $name . '.' . $extension;
            $file['type'] = $image['mime'];
            \CIBlockElement::SetPropertyValues($id, self::IBLOCK, [
                'n0' => ['VALUE' => $file],
            ], self::PROPERTY);
            if (!isset(self::existingPhotos($id)[$name])) {
                throw new \RuntimeException('Битрикс не сохранил снимок.');
            }
        } finally {
            if (is_file($temporary)) {
                unlink($temporary);
            }
        }
    }

    private static function largestImage(string $url): string
    {
        if (!preg_match('~^https://(?:[a-z0-9-]+\.)+(?:vkuserphoto\.ru|userapi\.com|vk\.com|vk\.ru)/[^\s]+$~iD', $url)) {
            return '';
        }

        if (preg_match('/[?&]as=([\dx,]+)(?:&|$)/', $url, $sizes) && str_contains($url, '&cs=')) {
            $dimensions = explode(',', $sizes[1]);
            $url = preg_replace('/&cs=[^&]*/', '&cs=' . end($dimensions), $url);
        }
        return $url;
    }

    public static function fetch(string $url, int $limit): string
    {
        $client = new HttpClient([
            'redirect' => false, 'privateIp' => false, 'bodyLengthMax' => $limit,
            'socketTimeout' => 4, 'streamTimeout' => 5,
        ]);
        $client->setHeader('User-Agent', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/131.0.0.0 Safari/537.36');
        $body = $client->get($url);
        if ($client->getStatus() === 200 && $body && strlen($body) < $limit && !$client->getError()) {
            return $body;
        }
        throw new \RuntimeException('ВК не вернул данные или превышен допустимый размер ответа.');
    }
}
