document.addEventListener('DOMContentLoaded',function(){
 if(!document.body.classList.contains('inner26'))return;
 var $menu=$('.js_menu');
 $menu.attr({role:'button',tabindex:'0','aria-label':'Открыть меню','aria-expanded':'false'});
 $menu.on('keydown.site26',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();$(this).trigger('click');}});
 $menu.on('click.site26',function(){var open=$('body').hasClass('active_menu');$menu.attr({'aria-expanded':String(open),'aria-label':open?'Закрыть меню':'Открыть меню'});});
 document.addEventListener('keydown',function(e){if(e.key==='Escape'&&$('body').hasClass('active_menu')){$menu.trigger('click');$menu.focus();}});
 var sponsors=$('.sponsors_slider');
 if(sponsors.data('owl.carousel'))sponsors.trigger('destroy.owl.carousel');
 sponsors.owlCarousel({loop:false,autoplay:false,dots:false,margin:26,responsive:{0:{items:2,margin:16},601:{items:3},1100:{items:4}}});
});
document.addEventListener('DOMContentLoaded',function(){
 if(!document.body.classList.contains('inner26'))return;
 var $date=$('.js_filter_burger');
 $date.children('.part').attr({role:'button',tabindex:'0','aria-expanded':'false'}).on('keydown.site26',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();$(this).trigger('click');}});
 $('.filter_hide').on('click.site26',function(e){e.stopPropagation();});
 $('body').on('click.site26','.js_filter_burger',function(){$(this).children('.part').attr('aria-expanded',String($(this).hasClass('active')));});
 $('[data-fancybox]').each(function(){if(this.tagName!=='A'&&this.tagName!=='BUTTON')$(this).attr({role:'button',tabindex:'0'});}).on('keydown.site26',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();$(this).trigger('click');}});
 document.querySelectorAll('.n26-article-body img').forEach(function(img){img.removeAttribute('width');img.removeAttribute('height');});
});
document.addEventListener('DOMContentLoaded',function(){
 if(!document.body.classList.contains('inner26'))return;
 function syncExpanded(){var open=document.body.classList.contains('active_menu');$('.js_menu').attr({'aria-expanded':String(open),'aria-label':open?'Закрыть меню':'Открыть меню'});$('.js_filter_burger').each(function(){$(this).children('.part').attr('aria-expanded',String(this.classList.contains('active')));});}
 var expandedObserver=new MutationObserver(syncExpanded);expandedObserver.observe(document.body,{attributes:true,attributeFilter:['class']});document.querySelectorAll('.js_filter_burger').forEach(function(el){expandedObserver.observe(el,{attributes:true,attributeFilter:['class']});});syncExpanded();
});
document.addEventListener('DOMContentLoaded',function(){
 var gallery=document.querySelector('.inner26.view-gallery .pager_cards_list.rain');
 if(!gallery)return;
 var photos=Array.from(gallery.children).filter(function(el){return el.classList.contains('pager_card');});
 var pageSize=12,total=Math.ceil(photos.length/pageSize),current=1;
 if(total<2)return;
 var nav=document.createElement('nav');nav.className='n26-pagination n26-photo-pagination';nav.setAttribute('aria-label','Страницы фотографий');gallery.insertAdjacentElement('afterend',nav);
 function button(label,page,description){var el=document.createElement('button');el.type='button';el.textContent=label;el.dataset.page=page;if(description)el.setAttribute('aria-label',description);if(page===current)el.setAttribute('aria-current','page');return el;}
 function show(page,focus){current=Math.max(1,Math.min(total,page));photos.forEach(function(photo,i){photo.hidden=i<(current-1)*pageSize||i>=current*pageSize;});nav.replaceChildren();if(current>1)nav.appendChild(button('‹',current-1,'Предыдущие фотографии'));var pages=Array.from(new Set([1,total,current-1,current,current+1].filter(function(n){return n>0&&n<=total}))).sort(function(a,b){return a-b});var previous=0;pages.forEach(function(n){if(n>previous+1){var dots=document.createElement('span');dots.textContent='…';nav.appendChild(dots);}nav.appendChild(button(String(n),n));previous=n;});if(current<total)nav.appendChild(button('›',current+1,'Следующие фотографии'));if(focus){gallery.scrollIntoView({block:'start',behavior:window.matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'});nav.querySelector('[aria-current]').focus({preventScroll:true});}}
 nav.addEventListener('click',function(e){var target=e.target.closest('button[data-page]');if(target)show(Number(target.dataset.page),true);});show(1,false);
});
document.addEventListener('DOMContentLoaded',function(){
 $('.n26-club-slider').owlCarousel({items:3,margin:24,loop:['/club/istoriya/','/club/arena/'].indexOf(document.body.getAttribute('data-path'))!==-1,slideBy:1,smartSpeed:350,nav:true,dots:true,navText:['‹','›'],responsive:{0:{items:1},601:{items:2},1100:{items:3}}});
 $('.n26-club-slider .owl-prev').attr('aria-label','Предыдущее фото');$('.n26-club-slider .owl-next').attr('aria-label','Следующее фото');
 // Restore the desktop title as the single visible mobile biography heading.
 document.querySelectorAll('.hide_card_sport .more_data_card>.title').forEach(function(title){title.classList.remove('mob_hide');});
 // Section lists have no built-in Bitrix pager: paginate their real album records.
 function paginateAlbums(){var list=document.querySelector('.inner26.section-media:not(.view-gallery) .pager_cards_list.grid');if(!list||list.dataset.paginated)return;list.dataset.paginated='true';var cards=Array.from(list.children),size=12,total=Math.ceil(cards.length/size);if(total<2)return;var nav=document.createElement('nav');nav.className='n26-pagination';nav.setAttribute('aria-label','Страницы фотоальбомов');list.after(nav);function show(page,scroll){cards.forEach(function(card,i){card.hidden=i<(page-1)*size||i>=page*size;});nav.replaceChildren();var pages=Array.from(new Set([1,page-1,page,page+1,total].filter(function(n){return n>0&&n<=total}))).sort(function(a,b){return a-b;});function button(label,n,aria){var b=document.createElement('button');b.type='button';b.textContent=label;b.setAttribute('aria-label',aria||'Страница '+n);if(n===page)b.setAttribute('aria-current','page');b.onclick=function(){show(n,true)};nav.append(b)}if(page>1)button('‹',page-1,'Предыдущая страница');var prev=0;pages.forEach(function(n){if(n>prev+1){var dots=document.createElement('span');dots.textContent='…';nav.append(dots)}button(String(n),n);prev=n});if(page<total)button('›',page+1,'Следующая страница');if(scroll){list.scrollIntoView({block:'start'});nav.querySelector('[aria-current]').focus({preventScroll:true})}}show(1,false)}
 paginateAlbums();var region=document.querySelector('.inner26.section-media main');if(region)new MutationObserver(paginateAlbums).observe(region,{childList:true,subtree:true});
});
