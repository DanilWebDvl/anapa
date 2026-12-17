<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult['ITEMS'])) return;
$featured = $arResult['ITEMS'][0];
?>
<section class="h26-section h26-news" aria-labelledby="home-news-title">
 <div class="h26-container">
  <h2 class="h26-title" id="home-news-title">Новости</h2>
  <a class="h26-featured" href="<?=htmlspecialcharsbx($featured['DETAIL_PAGE_URL'])?>">
   <img class="h26-cover" src="<?=htmlspecialcharsbx($featured['PREVIEW_PICTURE']['SRC'] ?: $featured['PREVIEW_PICTURE']['RESIZE'])?>" alt="<?=htmlspecialcharsbx($featured['NAME'])?>" loading="lazy">
   <span class="h26-news-ribbon" aria-hidden="true"></span>
   <span class="h26-featured-copy"><span class="h26-date"><?=htmlspecialcharsbx($featured['FORMAT_DATE'])?></span><span class="h26-featured-title"><?=htmlspecialcharsbx($featured['NAME'])?></span></span>
  </a>
  <div class="h26-news-track">
   <?php foreach (array_slice($arResult['ITEMS'],1) as $item): ?>
    <a class="h26-news-card" href="<?=htmlspecialcharsbx($item['DETAIL_PAGE_URL'])?>"><span class="h26-date"><?=htmlspecialcharsbx($item['FORMAT_DATE'])?></span><span class="h26-news-title"><?=htmlspecialcharsbx($item['NAME'])?></span></a>
   <?php endforeach; ?>
  </div>
  <div class="h26-actions"><div class="h26-news-arrows h26-arrows"></div><a class="h26-button" href="/news/">Все новости</a></div>
 </div>
</section>
