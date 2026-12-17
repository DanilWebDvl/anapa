<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult['ITEMS'])) return;
?>
<section class="h26-matches h26-section" aria-label="Календарь матчей">
 <div class="h26-match-track">
 <?php foreach ($arResult['ITEMS'] as $item): ?>
  <article class="h26-match" data-past="<?=$item['PREV']==='Y'?'1':'0'?>">
   <div class="h26-match-date"><time><?=htmlspecialcharsbx($item['DATE'])?></time><span><?=htmlspecialcharsbx($item['TIME'])?> <small>мск</small></span></div>
   <p class="h26-match-league"><?=htmlspecialcharsbx($item['PROPERTIES']['BATTLE']['VALUE'])?></p>
   <div class="h26-match-teams">
    <div><img src="<?=htmlspecialcharsbx($item['TEAM_H']['ICO'])?>" alt="" loading="lazy"><p><?=htmlspecialcharsbx($item['TEAM_H']['NAME'])?></p></div>
    <strong><?=htmlspecialcharsbx($item['PROPERTIES']['SCORE']['VALUE'] ?: 'VS')?></strong>
    <div><img src="<?=htmlspecialcharsbx($item['TEAM_G']['ICO'])?>" alt="" loading="lazy"><p><?=htmlspecialcharsbx($item['TEAM_G']['NAME'])?></p></div>
   </div>
   <p class="h26-match-sets"><?=htmlspecialcharsbx($item['PROPERTIES']['SET']['VALUE'] ?: 'Матч впереди')?></p>
   <p class="h26-match-city"><?=htmlspecialcharsbx($item['CITY'])?></p>
  </article>
 <?php endforeach; ?>
 </div>
</section>
