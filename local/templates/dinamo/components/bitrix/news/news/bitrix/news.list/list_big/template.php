<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true); if (empty($arResult['ITEMS'])) return; ?>
<div class="js_page_filtrable">
 <div class="pager_cards_list n26-news-grid items<?=$arResult['NAV_NUM'] . $arResult['ID']?>">
 <!--items-<?=$arResult['NAV_NUM'] . $arResult['ID']?>-->
 <?php $isFirst = true; foreach ($arResult['ITEMS'] as $item): ?>
  <a class="n26-news-tile<?=$isFirst ? ' n26-news-tile--featured' : ''?>" href="<?=htmlspecialcharsbx($item['DETAIL_PAGE_URL'])?>">
   <img src="<?=htmlspecialcharsbx($item['PREVIEW_PICTURE']['RESIZE'] ?: $item['PREVIEW_PICTURE']['SRC'])?>" alt="<?=htmlspecialcharsbx($item['NAME'])?>" loading="lazy">
   <time><?=htmlspecialcharsbx($item['FORMAT_DATE'])?></time>
   <h2><?=htmlspecialcharsbx($item['NAME'])?></h2>
  </a>
 <?php $isFirst = false; endforeach; ?>
 <!--items-<?=$arResult['NAV_NUM'] . $arResult['ID']?>-->
 </div>
 <?php if ($arParams['DISPLAY_BOTTOM_PAGER']): ?>
 <div class="n26-pagination-wrap text_center pagen<?=$arResult['NAV_NUM'] . $arResult['ID']?>">
 <!--pagen-<?=$arResult['NAV_NUM'] . $arResult['ID']?>-->
 <?=$arResult['NAV_STRING']?>
 <!--pagen-<?=$arResult['NAV_NUM'] . $arResult['ID']?>-->
 </div>
 <?php endif; ?>
</div>
