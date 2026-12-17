<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$image = $arResult['DETAIL_PICTURE']['SRC'] ?: $arResult['PREVIEW_PICTURE']['SRC'];
?>
<article class="n26-article">
 <?php if ($image): ?><div class="n26-article-hero"><img src="<?=htmlspecialcharsbx($image)?>" alt="<?=htmlspecialcharsbx($arResult['NAME'])?>" fetchpriority="high"></div><?php endif; ?>
 <div class="n26-article-head"><h1><?=htmlspecialcharsbx($arResult['NAME'])?></h1><time><?=htmlspecialcharsbx($arResult['DATE'])?><br><?=htmlspecialcharsbx($arResult['TIME'])?></time></div>
 <div class="n26-article-body"><?=$arResult['~DETAIL_TEXT']?>
	<?
	if (\Bitrix\Main\Loader::includeModule('fileman') && $arResult['PROPERTIES']['SLIDER']['VALUE']>0):
		CMedialib::Init();
		$collectionID = $arResult['PROPERTIES']['SLIDER']['VALUE']; 
		$arItems = CMedialibItem::GetList([
			'arCollections' => [$collectionID]
		]);
?>
	<div class="container_content">
        <div class="owl-carousel news_slider">
			<?		
				foreach ($arItems as $arItem) {
					$imagePath = $arItem['PATH']; 
					$imageName = $arItem['NAME']; 

					echo '<img src="' . htmlspecialcharsbx($imagePath) . '" alt="' . htmlspecialcharsbx($imageName) . '">';
				}
			?>
	    </div>
    </div>
<?endif;?>
</div>
</article>
