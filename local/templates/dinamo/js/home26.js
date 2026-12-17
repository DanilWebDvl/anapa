document.addEventListener('DOMContentLoaded', function () {
/* Home-only controllers; the shared scripts remain available to inner pages. */
$(function () {
    if (!$('body').hasClass('home26')) return;
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var motion = reducedMotion ? 0 : 350;
    function arrow(label, direction) {
        return '<button type="button" class="h26-arrow h26-' + direction + '" aria-label="' + label + '"></button>';
    }
    var $matches = $('.h26-match-track');
    var future = $matches.children('[data-past="0"]').first().index();
    $matches.slick({variableWidth:true,centerMode:true,slidesToShow:1,slidesToScroll:1,infinite:false,dots:true,arrows:false,speed:motion,initialSlide:future >= 0 ? future : Math.max(0,$matches.children().length-1),accessibility:true});
    var $news = $('.h26-news-track');
    function newsLayout() {
        if (window.matchMedia('(max-width: 600px)').matches) {
            if ($news.hasClass('slick-initialized')) $news.slick('unslick');
        } else if (!$news.hasClass('slick-initialized')) {
            $news.slick({slidesToShow:4,slidesToScroll:1,infinite:false,dots:false,speed:motion,appendArrows:$('.h26-news-arrows'),prevArrow:arrow('Предыдущие новости','prev'),nextArrow:arrow('Следующие новости','next'),responsive:[{breakpoint:1100,settings:{slidesToShow:3}},{breakpoint:800,settings:{slidesToShow:2}}]});
        }
    }
    newsLayout();
    var layoutTimer;
    window.addEventListener('resize',function(){clearTimeout(layoutTimer);layoutTimer=setTimeout(newsLayout,150);});
    $('.h26-team-track').slick({variableWidth:true,slidesToShow:1,slidesToScroll:1,infinite:true,dots:false,speed:motion,appendArrows:$('.h26-team-arrows'),prevArrow:arrow('Предыдущие игроки','prev'),nextArrow:arrow('Следующие игроки','next')});
    $('.h26-media-track').slick({slidesToShow:1,slidesToScroll:1,adaptiveHeight:true,infinite:false,dots:false,speed:motion,appendArrows:$('.h26-media-arrows'),prevArrow:arrow('Предыдущие материалы','prev'),nextArrow:arrow('Следующие материалы','next')});
    // Sponsors use the installed carousel, but respect the available width.
    var $sponsors=$('.sponsors_slider');
    if ($sponsors.data('owl.carousel')) $sponsors.trigger('destroy.owl.carousel');
    $sponsors.owlCarousel({loop:$sponsors.children().length>4,autoplay:!reducedMotion,autoplayTimeout:5000,autoplayHoverPause:true,dots:false,margin:26,responsive:{0:{items:2,margin:16},601:{items:3},1100:{items:4}}});
    var $menu=$('.js_menu');
    $menu.attr({role:'button',tabindex:'0','aria-label':'Открыть меню','aria-expanded':'false'});
    $menu.on('keydown.home26',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();$(this).trigger('click');}});
    $menu.on('click.home26',function(){var open=$('body').hasClass('active_menu');$menu.attr({'aria-expanded':String(open),'aria-label':open?'Закрыть меню':'Открыть меню'});});
    document.addEventListener('keydown',function(e){if(e.key==='Escape'&&$('body').hasClass('active_menu')){$menu.trigger('click');$menu.focus();}});
    $('.js_but_to_top').attr({role:'button',tabindex:'0','aria-label':'Наверх'}).on('keydown.home26',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();$(this).trigger('click');}});
});

});
