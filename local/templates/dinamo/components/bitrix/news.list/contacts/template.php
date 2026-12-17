<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global \CMain $APPLICATION */
/** @global \CUser $USER */
/** @global \CDatabase $DB */
/** @var \CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var array $templateData */
/** @var \CBitrixComponent $component */
$this->setFrameMode(true);
?>
<div class="container_ui n26-contacts">
    <? if (!empty($arResult['ITEMS'])): ?>
        <section class="page_contacts_place def_pt_page">
            <div class="parts_contact_place">
                <? foreach ($arResult['ITEMS'] as $arItem): ?>
                    <div class="part_contact">
                        <span class="name_part"><?=$arItem['NAME'] ?> </span>
                        <span class="value_part">
                            <? if ($arItem['PROPERTIES']['IS_PHONE']['VALUE'] == 'Y'): ?>
                                <a href="tel:<?=$arItem['~PREVIEW_TEXT'] ?>"><?=$arItem['~PREVIEW_TEXT'] ?></a>
                            <? elseif ($arItem['PROPERTIES']['IS_EMAIL']['VALUE'] == 'Y'): ?>
                                <a href="mailto:<?=$arItem['~PREVIEW_TEXT'] ?>"><?=$arItem['~PREVIEW_TEXT'] ?></a>
                            <? else: ?>
                                <?=$arItem['~PREVIEW_TEXT'] ?>
                            <? endif; ?>
                        </span>
                    </div>
                <? endforeach; ?>
            </div>
        </section>
    <? endif ?>
    <? if (!empty($arResult['MAP'])): ?>
        <section class="map_place">
            <iframe title="Волейград — карта проезда" src="https://yandex.ru/map-widget/v1/?um=constructor%3A48c0e58d233f4e94f7923efcbdb048fadbebd96f87b60699e1f60b44e70d914b&amp;source=constructor" width="100%" height="455" frameborder="0" loading="lazy"></iframe>
            <a class="n26-map-link" href="https://yandex.ru/maps/?text=Волейград%20Анапа%20Южный%205" target="_blank" rel="noopener">Открыть карту проезда</a>
        </section>
    <? endif ?>
</div>
