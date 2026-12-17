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
<? if (!empty($arResult)): ?>
    <div class="filter_left">
        <?
usort($arResult, function($a,$b) { return (int)$b['SELECTED'] - (int)$a['SELECTED']; });
$supplementary = [];
$arResult = array_values(array_filter($arResult, function($item) use (&$supplementary) {
    if (mb_stripos($item['TEXT'], 'Кубок') !== false && !$item['SELECTED']) { $supplementary[] = $item; return false; }
    return true;
}));
foreach ($arResult as $arItem):
$seasonLabel = $arItem['TEXT'];
if (mb_stripos($seasonLabel, 'Чемпионат России') !== false && preg_match('/20(\d{2})/', $seasonLabel, $year)) {
    $seasonLabel = 'Сезон ' . str_pad((string)((int)$year[1]-1), 2, '0', STR_PAD_LEFT) . '/' . $year[1];
}
?>
            <div class="filter_part<?=$arItem['SELECTED'] ? ' active' : '' ?>">
                <a href="<?=$arItem['LINK'] ?>"><?=htmlspecialcharsbx($seasonLabel) ?></a>
            </div>
        <? endforeach; ?>
        <? if (!empty($supplementary)): ?>
        <details class="n26-tournaments"><summary>Другие турниры</summary>
        <? foreach ($supplementary as $item): ?><a href="<?=htmlspecialcharsbx($item['LINK'])?>"><?=htmlspecialcharsbx($item['TEXT'])?></a><? endforeach; ?>
        </details>
        <? endif; ?>
    </div>
<? endif ?>