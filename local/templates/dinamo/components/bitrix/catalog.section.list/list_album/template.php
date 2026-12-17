<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
?>
<div class="js_page_filtrable">
<?php if (!empty($arResult['SECTIONS'])): ?>
    <div class="pager_cards_list grid n26-album-grid">
    <?php foreach ($arResult['SECTIONS'] as $arItem):
        $imageSrc = $arItem['PICTURE']['SRC'] ?? '';
        if (!empty($arItem['PICTURE']['ID'])) {
            $thumbnail = CFile::ResizeImageGet($arItem['PICTURE']['ID'], ['width'=>800,'height'=>600], BX_RESIZE_IMAGE_PROPORTIONAL, true);
            if (!empty($thumbnail['src'])) $imageSrc = $thumbnail['src'];
        }
    ?>
        <article class="js_pager_card pager_card pos-rel n26-album-card">
            <picture class="n26-album-cover">
                <?php if ($imageSrc !== ''): ?><img src="<?=htmlspecialcharsbx($imageSrc)?>" alt="<?=htmlspecialcharsbx($arItem['PICTURE']['ALT'] ?: $arItem['NAME'])?>" loading="lazy" decoding="async"><?php endif; ?>
                <span class="n26-album-count" aria-label="Количество фотографий"><?=(int)$arItem['ELEMENT_CNT']?></span>
            </picture>
            <div class="n26-album-text">
                <span class="n26-album-date"><?=htmlspecialcharsbx($arItem['UF_DATE'])?></span>
                <h2 class="n26-album-title"><a href="<?=htmlspecialcharsbx($arItem['SECTION_PAGE_URL'])?>"><?=htmlspecialcharsbx($arItem['NAME'])?></a></h2>
            </div>
        </article>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
</div>
