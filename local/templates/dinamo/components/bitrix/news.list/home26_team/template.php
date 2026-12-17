<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult['ITEMS'])) return;
?>
<section class="h26-section h26-team" aria-labelledby="home-team-title">
 <div class="h26-container"><h2 class="h26-title" id="home-team-title">Команда</h2></div>
 <div class="h26-team-field"><div class="h26-container"><div class="h26-team-track">
 <?php foreach ($arResult['ITEMS'] as $item): ?>
  <a class="h26-player" href="/team/" aria-label="<?=htmlspecialcharsbx($item['NAME'])?> — состав команды">
   <div class="h26-player-photo"><span class="h26-player-number"><?=htmlspecialcharsbx($item['PROPERTIES']['NUM']['VALUE'])?></span><img src="<?=htmlspecialcharsbx($item['PREVIEW_PICTURE']['SRC'])?>" alt="<?=htmlspecialcharsbx($item['NAME'])?>" loading="lazy"></div>
   <p class="h26-player-name"><?=htmlspecialcharsbx($item['NAME'])?></p><p class="h26-player-role"><?=htmlspecialcharsbx($item['PROPERTIES']['POSITION']['VALUE'])?></p>
  </a>
 <?php endforeach; ?>
 </div></div></div>
 <div class="h26-container h26-actions"><div class="h26-team-arrows h26-arrows"></div><a class="h26-button" href="/team/">Вся команда</a></div>
</section>
