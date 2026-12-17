<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

$this->setFrameMode(true);

$banner = [
    'SRC' => SITE_TEMPLATE_PATH . '/img/redesign/hero-team-20261026.jpg',
    'ALT' => 'Игроки и тренерский штаб Динамо-Анапа',
    'WIDTH' => 2643,
    'HEIGHT' => 1295,
];

foreach ($arResult['ITEMS'] as $item) {
    $picture = !empty($item['PREVIEW_PICTURE']['SRC']) ? $item['PREVIEW_PICTURE'] : $item['DETAIL_PICTURE'];
    if (!empty($picture['SRC'])) {
        $banner = $picture;
        $banner['ALT'] = trim($picture['ALT'] ?? '') ?: $item['NAME'];
        break;
    }
}
?>
<section class="h26-hero h26-team-banner" aria-label="Баннер главной страницы">
    <img src="<?= htmlspecialcharsbx($banner['SRC']) ?>"
         alt="<?= htmlspecialcharsbx($banner['ALT']) ?>"
         width="<?= (int)$banner['WIDTH'] ?>" height="<?= (int)$banner['HEIGHT'] ?>"
         style="aspect-ratio: auto" fetchpriority="high">
</section>
