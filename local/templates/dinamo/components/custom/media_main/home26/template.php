<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult['SLIDE'])) return;
?>
<section class="h26-section h26-media" aria-labelledby="home-media-title">
 <div class="h26-container">
 <h2 class="h26-title" id="home-media-title">Медиа</h2>
 <div class="h26-media-track">
 <?php foreach ($arResult['SLIDE'] as $slide):
  $tiles=[];
  if (!empty($slide['VIDEO'][0])) {
   $v=$slide['VIDEO'][0];
   $tiles[]=['image'=>$v['PREVIEW_PICTURE'],'title'=>$v['NAME'],'url'=>$v['PROPERTIES']['VIDEO']['VALUE']['path'] ?: '/media/video/','video'=>true];
  }
  foreach ($slide['PHOTO'] ?? [] as $photo) $tiles[]=['image'=>$photo['PICTURE'],'title'=>$photo['NAME'],'url'=>$photo['SECTION_PAGE_URL'],'video'=>false];
  if (empty($tiles)) continue;
 ?>
  <div class="h26-media-slide"><div class="h26-media-grid">
   <?php foreach (array_slice($tiles,0,4) as $n=>$tile): ?>
   <a class="h26-media-tile <?=$n===0?'h26-media-main':''?>" href="<?=htmlspecialcharsbx($tile['url'])?>" <?=$tile['video']?'data-fancybox':''?>>
    <img class="h26-cover" src="<?=htmlspecialcharsbx($tile['image'])?>" alt="<?=htmlspecialcharsbx($tile['title'])?>" loading="lazy">
    <?php if ($tile['video']): ?><span class="h26-play" aria-label="Смотреть видео"></span><?php endif; ?>
    <span class="h26-media-copy"><?=htmlspecialcharsbx($tile['title'])?></span>
   </a>
   <?php endforeach; ?>
  </div></div>
 <?php endforeach; ?>
 </div>
 <div class="h26-actions"><div class="h26-media-arrows h26-arrows"></div><a class="h26-button" href="/media/photo/">Все медиа</a></div>
 </div>
</section>
