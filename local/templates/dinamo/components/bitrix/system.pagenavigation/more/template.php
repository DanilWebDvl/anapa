<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$count=(int)$arResult['NavPageCount']; $current=(int)$arResult['NavPageNomer'];
if ($count < 2) return;
$base=$arResult['sUrlPathParams'].'PAGEN_'.(int)$arResult['NavNum'].'=';
$pages=array_unique(array_merge([1], range(max(1,$current-1),min($count,$current+2)),[$count])); sort($pages);
?>
<nav class="n26-pagination" aria-label="Страницы">
 <?php if ($current>1): ?><a href="<?=htmlspecialcharsbx($base.($current-1))?>" aria-label="Предыдущая страница">‹</a><?php endif; ?>
 <?php $prev=0; foreach ($pages as $page): if ($page>$prev+1): ?><span>…</span><?php endif; ?>
 <?php if ($page===$current): ?><span aria-current="page"><?=$page?></span><?php else: ?><a href="<?=htmlspecialcharsbx($base.$page)?>"><?=$page?></a><?php endif; $prev=$page; endforeach; ?>
 <?php if ($current<$count): ?><a href="<?=htmlspecialcharsbx($base.($current+1))?>" aria-label="Следующая страница">›</a><?php endif; ?>
</nav>
