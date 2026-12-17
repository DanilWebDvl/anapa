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
<? if (!empty($arResult)):
$academy = []; $others = [];
foreach ($arResult as $item) {
    if (mb_stripos($item['TEXT'], 'Академ') !== false) { $item['TEXT'] = 'Академия ВФВ'; $academy[] = $item; }
    else $others[] = $item;
}
$insert = count($others);
foreach ($others as $i => $item) if (mb_stripos($item['TEXT'], 'Волейград') !== false) { $insert = $i; break; }
array_splice($others, $insert, 0, $academy); $arResult = $others;
?>
    <ul class="flex flex-center">
        <? foreach ($arResult as $arItem): ?>
            <li class="part<?=($arItem['SELECTED'] == true) ? ' active' : '' ?>">
                <a href="<?=$arItem['LINK'] ?>"><?=$arItem['TEXT'] ?></a>
            </li>
        <? endforeach; ?>
    </ul>
<? endif ?>
