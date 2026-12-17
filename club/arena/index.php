<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("title", "Универсальный спортивный комплекс «Волейград Арена» –  домашняя арена волейбольного клуба «Динамо-Анапа»");
$APPLICATION->SetTitle("Арена");
if (\Bitrix\Main\Loader::includeModule('fileman')) {
    CMedialib::Init();
    $collectionID = 9; 
    $arItems = CMedialibItem::GetList([
        'arCollections' => [$collectionID]
    ]);
	$arImg=[];
    foreach ($arItems as $arItem) {
        $imagePath = $arItem['PATH']; 
        $imageName = $arItem['NAME']; 

        $arImg[]='<img src="' . htmlspecialcharsbx($imagePath) . '" alt="' . htmlspecialcharsbx($imageName) . '">';
    }
}
?>
<div class="container_ui def_pt_page">
    <?
    $APPLICATION->IncludeComponent(
        "bitrix:menu",
        "voleigrad",
        Array(
            "ALLOW_MULTI_SELECT" => "N",
            "CHILD_MENU_TYPE" => "left",
            "DELAY" => "N",
            "MAX_LEVEL" => "1",
            "MENU_CACHE_GET_VARS" => array(""),
            "MENU_CACHE_TIME" => "3600",
            "MENU_CACHE_TYPE" => "N",
            "MENU_CACHE_USE_GROUPS" => "Y",
            "ROOT_MENU_TYPE" => "inner",
            "USE_EXT" => "N"
        )
    );
    ?>
</div>
<article class="container_ui n26-club-copy n26-arena"><h2>Волейград Арена</h2><p class="n26-arena-intro">Универсальный спортивный комплекс «Волейград Арена» – домашняя арена волейбольного клуба «Динамо-Анапа»</p><div class="n26-prose-panel">
    <p>УСК «Волейград Арена» – это один из крупнейших в РФ спорткомплексов международного уровня. Открытие комплекса состоялось 21 октября 2023 года. Торжественную церемонию посетил председатель наблюдательного совета Всероссийской федерации волейбола (ВФВ). Гостями торжественного мероприятия также стали полномочный представитель Президента РФ в ЮФО Владимир Устинов, губернатор Краснодарского края Вениамин Кондратьев.</p>
    <p>Финальным и предельно значимым событием торжества стало открытие Аллеи Славы отечественного волейбола, которая будет символизировать связь прошлого с будущим в истории волейбола.</p>
    <p>В предстоящем 2024-2025 игровом сезоне арена примет первые домашние матчи нашей команды.</p>
    <p>Вместимость арены составляет 1500 человек. В спортивной зоне предусмотрены оборудованные раздевалки, тренерские, медицинский кабинет, а также арена оснащена новейшей мультимедиа-инфраструктурой.</p>
    <p>Кроме этого, в УСК «Волейград Арена» расположен бассейн с пятью дорожками и трибунами для зрителей на 150 мест, а также: тренажерный зал, 2 зала для групповых занятий, тренировочные площадки.</p>
    <?/*<div class="slider_multiple_3 owl-carousel">
        <div>
            <img src="/upload/medialibrary/d27/yhz07pbczvrb32yl3dcpqkhqlsxsnh0x.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/b22/dqnel3ul7iw1cdyxyw5mv4usig7vyedu.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/a47/np9sqqjcldf9nsivs8bseuzl42lqmchh.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/5d1/jt8ika6rrul3uxkvc12s195k7sr2p503.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/1ad/owxy8dx8kpgww805svxfe9tr29qj4wqh.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/b40/9z5btfk47a8ftrh1aur3npcivbjq064e.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/777/3uyvb7d94do5r3mww5p89tytspbnia1s.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/659/9ty87vbun8psjnklyixabv6o03n1vplb.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/862/t6lay6v0vd0a6263pig13795t1y0xpij.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/fa5/ku0ti1hsno7xwtwn7per2eorxij80ns1.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/081/llxtyx4kr67k23aq3qu3rbkotisywqeh.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/bc1/sdpaeapukhkzal79d5zn6abmf09v8hqi.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/10d/2scnovb6183umj7wyej0rbcchta46m4e.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/c39/jmbnww5smhhs73q6kf5apn2qtkf5lpoo.jpg"/>
        </div>
        <div>
            <img src="/upload/medialibrary/ffc/z5w2kfiui3aemehr1sf56w2di654e0us.jpg"/>
        </div>
    </div>
    <div class="mb100 slide_for_content">
        <div class="nav_by_slider nav_by_slider_multiple_3"></div>
    </div>*/?>
</div></article>
<?if(!empty($arImg)):?>
	<div class="container_ui n26-club-gallery">
        <div class="owl-carousel n26-club-slider">
            <?
				foreach ($arImg as $img):
					echo $img;
				endforeach; 
			?>
        </div>
    </div>
<?endif;?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>