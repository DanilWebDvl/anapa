<!-- History gallery: nine photos, looping carousel -->
<section class="history-gallery" aria-label="Фотографии клуба Динамо-Анапа" aria-roledescription="карусель" tabindex="0">
    <div class="history-gallery__carousel owl-carousel">
        <div class="history-gallery__slide"><img src="/upload/history-gallery/1.jpg" alt="Команда «Динамо-Анапа» и тренерский штаб" width="1280" height="853" loading="lazy" decoding="async"></div>
        <div class="history-gallery__slide"><img src="/upload/history-gallery/2.jpg" alt="Встреча с командой «Динамо-Анапа»" width="1280" height="853" loading="lazy" decoding="async"></div>
        <div class="history-gallery__slide"><img src="/upload/history-gallery/3.jpg" alt="Игровая форма «Динамо-Анапа»" width="1280" height="853" loading="lazy" decoding="async"></div>
        <div class="history-gallery__slide"><img src="/upload/history-gallery/4.jpg" alt="Команда перед началом матча в Волейграде" width="1280" height="853" loading="lazy" decoding="async"></div>
        <div class="history-gallery__slide"><img src="/upload/history-gallery/5.jpg" alt="Волейболистки «Динамо-Анапа» во время игры" width="1280" height="853" loading="lazy" decoding="async"></div>
        <div class="history-gallery__slide"><img src="/upload/history-gallery/6.jpg" alt="Болельщики «Динамо-Анапа» на трибунах" width="1280" height="853" loading="lazy" decoding="async"></div>
        <div class="history-gallery__slide"><img src="/upload/history-gallery/7.jpg" alt="Волейбол — связь поколений" width="1280" height="853" loading="lazy" decoding="async"></div>
        <div class="history-gallery__slide"><img src="/upload/history-gallery/8.jpg" alt="Спортивный комплекс «Волейград»" width="1280" height="853" loading="lazy" decoding="async"></div>
        <div class="history-gallery__slide"><img src="/upload/history-gallery/9.jpg" alt="Тренажёрный зал спортивного комплекса" width="1280" height="853" loading="lazy" decoding="async"></div>
    </div>
</section>
<style>
.history-gallery{box-sizing:border-box;width:100%;max-width:1600px;margin:48px auto 0;padding:0 56px 12px;position:relative}
.history-gallery *, .history-gallery *::before, .history-gallery *::after{box-sizing:border-box}
.history-gallery .history-gallery__carousel{padding:0;position:relative}
.history-gallery .history-gallery__slide img{display:block;width:100%;height:auto;aspect-ratio:5/3;object-fit:cover;border-radius:0}
.history-gallery .owl-stage{display:flex;align-items:stretch}
.history-gallery .owl-nav{margin:0}
.history-gallery .owl-nav button.owl-prev,.history-gallery .owl-nav button.owl-next{position:absolute;top:calc((100% - 68px)/2);transform:translateY(-50%);display:flex;align-items:center;justify-content:center;width:44px;height:52px;padding:0!important;margin:0;background:transparent!important;color:#003cdb!important;border:0;border-radius:0;cursor:pointer}
.history-gallery .owl-nav button.owl-prev{left:-52px}
.history-gallery .owl-nav button.owl-next{right:-52px}
.history-gallery .owl-nav svg{display:block;width:24px;height:40px;fill:none;stroke:currentColor;stroke-width:5;stroke-linecap:round;stroke-linejoin:round}
.history-gallery .owl-dots{display:flex;justify-content:center;align-items:center;gap:18px;height:68px;padding-top:26px}
.history-gallery .owl-dots button.owl-dot{display:block;flex:0 0 20px;width:20px;height:20px;margin:0;padding:0!important;border:0;border-radius:50%;background:#ced3dd!important;cursor:pointer}
.history-gallery .owl-dots button.owl-dot.active{background:#003cdb!important}
.history-gallery .owl-dots button.owl-dot span{display:none}
.history-gallery button:focus-visible,.history-gallery:focus-visible{outline:2px solid #003cdb;outline-offset:5px}
.history-gallery__carousel:not(.owl-loaded){display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.history-gallery__carousel:not(.owl-loaded) .history-gallery__slide:nth-child(n+4){display:none}
@media(max-width:767px){
.history-gallery{margin-top:32px;padding:0 44px 8px}
.history-gallery .owl-nav button.owl-prev{left:-42px}
.history-gallery .owl-nav button.owl-next{right:-42px}
.history-gallery .owl-nav svg{width:18px;height:30px;stroke-width:4}
.history-gallery .owl-dots{gap:12px;height:58px;padding-top:20px}
.history-gallery .owl-dots button.owl-dot{flex-basis:12px;width:12px;height:12px}
.history-gallery .owl-nav button.owl-prev,.history-gallery .owl-nav button.owl-next{top:calc((100% - 58px)/2);width:38px}
.history-gallery__carousel:not(.owl-loaded){grid-template-columns:1fr}
.history-gallery__carousel:not(.owl-loaded) .history-gallery__slide:nth-child(n+2){display:none}
}
</style>
<script>
(function($){
    'use strict';
    $(function(){
        var $gallery=$('.history-gallery'), $slider=$gallery.find('.history-gallery__carousel');
        if (!$slider.length || !$.fn.owlCarousel || $slider.hasClass('owl-loaded')) return;
        var reducedMotion=window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        function labelControls(){
            $slider.find('.owl-prev').attr({'aria-label':'Предыдущие фотографии','title':'Предыдущие фотографии'});
            $slider.find('.owl-next').attr({'aria-label':'Следующие фотографии','title':'Следующие фотографии'});
            $slider.find('.owl-dot').each(function(i){
                $(this).attr({'aria-label':'Перейти к группе фотографий '+(i+1),'aria-current':$(this).hasClass('active')?'true':'false'});
            });
            $slider.find('.owl-item').each(function(){ $(this).attr('aria-hidden',$(this).hasClass('active')?'false':'true'); });
        }
        $slider.on('initialized.owl.carousel translated.owl.carousel refreshed.owl.carousel resized.owl.carousel',function(){ window.setTimeout(labelControls,0); });
        $slider.owlCarousel({
            items:3,margin:16,loop:true,nav:true,dots:true,slideBy:3,dotsEach:3,
            smartSpeed:reducedMotion?0:450,autoplay:false,mouseDrag:true,touchDrag:true,
            navText:['<svg viewBox="0 0 24 40" aria-hidden="true"><path d="M20 4 4 20l16 16"/></svg>','<svg viewBox="0 0 24 40" aria-hidden="true"><path d="m4 4 16 16L4 36"/></svg>'],
            responsive:{0:{items:1,slideBy:1,dotsEach:1},768:{items:3,slideBy:3,dotsEach:3}}
        });
        labelControls();
        $gallery.on('keydown',function(event){
            if(event.key==='ArrowLeft'){event.preventDefault();$slider.trigger('prev.owl.carousel');}
            if(event.key==='ArrowRight'){event.preventDefault();$slider.trigger('next.owl.carousel');}
        });
    });
})(window.jQuery);
</script>
