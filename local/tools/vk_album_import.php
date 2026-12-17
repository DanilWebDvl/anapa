<?php

use Dinamo\VkAlbumImport;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_before.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/vk_album_import.php';

$id = (int)($_GET['ID'] ?? 0);
if (!VkAlbumImport::canEdit($id)) {
    http_response_code(403);
    die('Недостаточно прав для импорта в этот фотоальбом.');
}

$albumLink = is_string($_POST['album'] ?? null) ? trim($_POST['album']) : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['progress'])) {
    $APPLICATION->RestartBuffer();
    header('Content-Type: application/json; charset=UTF-8');
    try {
        if (!check_bitrix_sessid()) {
            throw new RuntimeException('Сессия истекла. Обновите страницу и повторите импорт.');
        }

        if ($_POST['progress'] === 'start') {
            [$photos, $incomplete] = VkAlbumImport::albumPhotos($albumLink);
            $_SESSION['DINAMO_VK_IMPORT'][$id] = [
                'token' => bin2hex(random_bytes(16)),
                'photos' => $photos,
                'incomplete' => $incomplete,
                'added' => 0, 'skipped' => 0, 'failed' => 0,
            ];
        }
        $job = &$_SESSION['DINAMO_VK_IMPORT'][$id];
        if (!is_array($job) || ($_POST['progress'] !== 'start' && ($_POST['token'] ?? '') !== $job['token'])) {
            throw new RuntimeException('Импорт прерван. Запустите его заново.');
        }

        if ($_POST['progress'] !== 'start') {
            $batch = array_slice($job['photos'], 0, 4, true);
            $result = VkAlbumImport::importPhotos($id, $batch);
            foreach (['added', 'skipped', 'failed'] as $key) {
                $job[$key] += $result[$key];
            }
            $job['photos'] = array_slice($job['photos'], count($batch) - $result['pending'], null, true);
        }
        $remaining = count($job['photos']);
        $processed = $job['added'] + $job['skipped'] + $job['failed'];
        $response = [
            'token' => $job['token'], 'remaining' => $remaining, 'processed' => $processed,
            'total' => $remaining + $processed, 'added' => $job['added'], 'skipped' => $job['skipped'],
            'failed' => $job['failed'], 'incomplete' => $job['incomplete'],
        ];
        if ($remaining === 0) {
            unset($_SESSION['DINAMO_VK_IMPORT'][$id]);
        }
    } catch (RuntimeException $error) {
        http_response_code(400);
        $response = ['error' => $error->getMessage()];
    }
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!check_bitrix_sessid()) {
            throw new RuntimeException('Сессия истекла. Обновите страницу и повторите импорт.');
        }
        $result = VkAlbumImport::import($id, $albumLink);
        $summary = sprintf('Добавлено: %d. Пропущено: %d. Ошибок загрузки: %d.', $result['added'], $result['skipped'], $result['failed']);
        if ($result['pending']) {
            $summary .= sprintf(' Осталось обработать: %d. Нажмите «Импортировать фотографии» ещё раз.', $result['pending']);
        }
        if ($result['incomplete']) {
            $summary .= ' ВК вернул неполный список фотографий.';
        }
        $type = $result['failed'] || $result['pending'] || $result['incomplete'] ? 'ERROR' : 'OK';
        $message = new CAdminMessage(['MESSAGE' => $summary, 'TYPE' => $type]);
    } catch (RuntimeException $error) {
        $message = new CAdminMessage(['MESSAGE' => $error->getMessage(), 'TYPE' => 'ERROR']);
    }
}

$APPLICATION->SetTitle('Импорт фотографий из ВК');
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';

$back = '/bitrix/admin/iblock_element_edit.php?' . http_build_query([
    'IBLOCK_ID' => VkAlbumImport::IBLOCK, 'type' => 'media',
    'ID' => $id, 'lang' => LANGUAGE_ID,
]);
(new CAdminContextMenu([['TEXT' => 'К фотоальбому', 'LINK' => $back, 'ICON' => 'btn_list']]))->Show();
if ($message) {
    echo $message->Show();
}
?>
<form method="post" id="vk-import-form">
    <?= bitrix_sessid_post() ?>
    <p><label for="vk-album-url">Ссылка на публичный фотоальбом ВКонтакте</label></p>
    <p><input type="url" id="vk-album-url" name="album" required maxlength="300" size="65" value="<?= htmlspecialcharsbx($albumLink) ?>" placeholder="https://vk.ru/album…"></p>
    <p><input type="submit" class="adm-btn-save" value="Импортировать фотографии"></p>
</form>
<div id="vk-import-progress" hidden>
    <progress max="100" value="0" aria-label="Прогресс импорта"></progress>
    <p role="status"></p>
</div>
<script>
(() => {
    const form = document.querySelector('#vk-import-form');
    const container = document.querySelector('#vk-import-progress');
    const progress = container.querySelector('progress');
    const status = container.querySelector('[role="status"]');
    const submit = form.querySelector('[type="submit"]');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (submit.disabled) {
            return;
        }
        submit.disabled = true;
        container.hidden = false;
        progress.removeAttribute('value');
        status.textContent = 'Получаем список фотографий из ВК…';
        const data = new FormData(form);

        try {
            data.set('progress', 'start');
            do {
                const response = await fetch(location.href, { method: 'POST', body: data });
                const result = await response.json();
                if (!response.ok || result.error) {
                    throw new Error(result.error || 'Сервер не ответил на запрос импорта.');
                }
                const percent = Math.floor(100 * result.processed / result.total);
                progress.value = percent;
                status.textContent = 'Обработано ' + percent + '% (' + result.processed + ' из ' + result.total
                    + '). Осталось: ' + result.remaining + '. Добавлено: ' + result.added + '. Пропущено: '
                    + result.skipped + '. Ошибок: ' + result.failed + '.'
                    + (result.incomplete ? ' ВК вернул неполный список фотографий.' : '');
                if (!result.remaining) {
                    break;
                }
                data.set('progress', 'continue');
                data.set('token', result.token);
            } while (true);
        } catch (error) {
            status.textContent += ' Импорт прерван. ' + (error instanceof SyntaxError
                ? 'Обновите страницу и повторите импорт.' : error.message);
            if (!progress.hasAttribute('value')) {
                progress.value = 0;
            }
        } finally {
            submit.disabled = false;
        }
    });
})();
</script>
<?php
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';
