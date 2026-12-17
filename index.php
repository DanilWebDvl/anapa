<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Динамо-Анапа");
include $_SERVER['DOCUMENT_ROOT'] . '/filters.php';
?><?$APPLICATION->IncludeComponent(
	"bitrix:news.list",
	"home26_slider",
	Array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "N",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "N",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "N",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array("",""),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => Module\Project\Helpers\Utils::getIdByCode('mainslider'),
		"IBLOCK_TYPE" => "public",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "20",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "",
		"PARENT_SECTION" => "",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array("LINK","*"),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "SORT",
		"SORT_BY2" => "ID",
		"SORT_ORDER1" => "DESC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N"
	)
);?> <style>
.home26 .broadcast.h26-container {
  box-sizing: border-box;
  margin-block: 36px 0;
  padding: 28px clamp(22px, 3.3vw, 48px);
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 24px;
  border-radius: 18px;
  background: linear-gradient(105deg, #062a50 20%, #123e78 100%);
  color: #fff;
}
.home26 .broadcast h2 {
  margin: 0 0 9px;
  color: #fff;
  font: 500 clamp(30px, 3vw, 46px)/1.05 var(--h26-display);
  text-transform: uppercase;
}
.home26 .broadcast p {
  margin: 0;
  color: #e6f4ff;
  font: 400 clamp(15px, 1.5vw, 19px)/1.45 var(--h26-body);
}
.home26 .broadcast time { white-space: nowrap; }
.home26 .broadcast .broadcast-link {
  box-sizing: border-box;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  min-height: 54px;
  padding: 12px 22px;
  border-radius: 8px;
  background: #e6f4ff;
  color: #062a50;
  font: 500 20px/1.15 var(--h26-display);
  text-decoration: none;
}
.home26 .broadcast .broadcast-link:hover { background: #fff; }
.home26 .broadcast .broadcast-link:focus-visible {
  outline: 3px solid #fff;
  outline-offset: 4px;
}
.home26 .broadcast-play {
  width: 0;
  height: 0;
  border-block: 6px solid transparent;
  border-left: 9px solid currentColor;
}
.home26 .broadcast + .h26-matches { margin-top: 36px; }
@media (max-width: 600px) {
  .home26 .broadcast.h26-container { margin-top: 24px; padding: 22px; gap: 18px; }
  .home26 .broadcast .broadcast-link { width: 100%; }
  .home26 .broadcast + .h26-matches { margin-top: 24px; }
}
</style> <!--
<section class="broadcast h26-container" aria-labelledby="broadcast-title">
<div>
	<h2 id="broadcast-title">Трансляция матча</h2>
	<p>
		Динамо Анапа - Амурские Тигрицы<br>
		<time datetime="2026-12-05T17:00:00+03:00">6 декабря в 17:00</time>
	</p>
</div>
 <a href="https://volley.ru/games/01KZ8KM26M8VPH19M84P3A0MC7?t=glbtab-1" class="broadcast-link"> <span class="broadcast-play" aria-hidden="true"></span>
Смотреть трансляцию </a> </section>
-->
 <?$APPLICATION->IncludeComponent(
	"custom:last.season",
	"",
	Array(
		"IBLOCK_ID" => Module\Project\Helpers\Utils::getIdByCode('calendar'),
		"IBLOCK_TYPE" => "teams",
		"NEAR_CUR_DATE" => "Y",
		"NEWS_COUNT" => 11,
		"SORT_BY" => "PROPERTY_DATE",
		"SORT_ORDER" => "ASC",
		"TEMPLATE_NAME" => "home26_calendar"
	)
);?> 
<?$APPLICATION->IncludeComponent(
	"bitrix:news.list",
	"home26_news",
	Array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "N",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "N",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "N",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array("",""),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => Module\Project\Helpers\Utils::getIdByCode('articles'),
		"IBLOCK_TYPE" => "news",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "20",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_LINK" => "/news/",
		"PAGER_SHOW_ALL" => "Y",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "ВСЕ НОВОСТИ",
		"PARENT_SECTION" => "",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array("*"),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "PROPERTY_DATE",
		"SORT_BY2" => "ID",
		"SORT_ORDER1" => "DESC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N",
		"TITLE_BLOCK" => "Новости"
	)
);?> 
<?

global $customFilter;

$arFilter = [
    "IBLOCK_ID" => 11,
    "ACTIVE" => "Y",
    "SECTION_ID" => "71",
    ">DATE_CREATE" => "01.01.2024",
    [
        'LOGIC' => 'OR',
        "!=PROPERTY_SET" => ':',
        "!=PROPERTY_SET" => '0:0',
    ]

];
$obEl = CIblockElement::GetList(
    ["ID" => "DESC"],
    $arFilter,
    false,
    ['nTopCount' => 50],
    ['ID', 'PROPERTY_SCORE']
);
while ($obEl_tmp = $obEl->GetNextElement()) {
    $arfieldTmp = $obEl_tmp->GetFields();
    $arId[] = $arfieldTmp['ID']; // Прошедшие игры

}

$GLOBALS['customFilter'] = ['ID' => $arId];

?> <?$APPLICATION->IncludeComponent(
	"bitrix:catalog.section",
	"home26_table",
	Array(
		"ACTION_VARIABLE" => "action",
		"ADD_PICT_PROP" => "-",
		"ADD_PROPERTIES_TO_BASKET" => "N",
		"ADD_SECTIONS_CHAIN" => "N",
		"ADD_TO_BASKET_ACTION" => "",
		"BACKGROUND_IMAGE" => "-",
		"BASKET_URL" => "/personal/basket.php",
		"BRAND_PROPERTY" => "",
		"BROWSER_TITLE" => "-",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"COMPARE_NAME" => "",
		"COMPARE_PATH" => "/team/tournament/",
		"COMPATIBLE_MODE" => "Y",
		"CONVERT_CURRENCY" => "N",
		"CURRENCY_ID" => "",
		"DATA_LAYER_NAME" => "",
		"DETAIL_URL" => "/team/tournament/#SECTION_CODE_PATH#/#ELEMENT_CODE#/",
		"DISABLE_INIT_JS_IN_COMPONENT" => "N",
		"DISCOUNT_PERCENT_POSITION" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_COMPARE" => "N",
		"DISPLAY_TOP_PAGER" => "N",
		"ELEMENT_SORT_FIELD" => "sort",
		"ELEMENT_SORT_FIELD2" => "id",
		"ELEMENT_SORT_ORDER" => "asc",
		"ELEMENT_SORT_ORDER2" => "desc",
		"ENLARGE_PRODUCT" => "STRICT",
		"ENLARGE_PROP" => "",
		"FILE_404" => "",
		"FILTER_NAME" => "",
		"HIDE_NOT_AVAILABLE" => "N",
		"HIDE_NOT_AVAILABLE_OFFERS" => "N",
		"IBLOCK_ID" => "11",
		"IBLOCK_TYPE" => "teams",
		"INCLUDE_SUBSECTIONS" => "Y",
		"LABEL_PROP" => [],
		"LABEL_PROP_MOBILE" => "",
		"LABEL_PROP_POSITION" => "",
		"LAZY_LOAD" => "N",
		"LINE_ELEMENT_COUNT" => "3",
		"LOAD_ON_SCROLL" => "N",
		"MAX_ELEMENT_COUNT" => "6",
		"MESSAGE_404" => "",
		"MESS_BTN_ADD_TO_BASKET" => "В корзину",
		"MESS_BTN_BUY" => "Купить",
		"MESS_BTN_COMPARE" => "Сравнение",
		"MESS_BTN_DETAIL" => "Подробнее",
		"MESS_BTN_LAZY_LOAD" => "Показать ещё",
		"MESS_BTN_SUBSCRIBE" => "Подписаться",
		"MESS_NOT_AVAILABLE" => "Нет в наличии",
		"MESS_RELATIVE_QUANTITY_FEW" => "",
		"MESS_RELATIVE_QUANTITY_MANY" => "",
		"MESS_SHOW_MAX_QUANTITY" => "",
		"META_DESCRIPTION" => "-",
		"META_KEYWORDS" => "-",
		"OFFERS_CART_PROPERTIES" => [],
		"OFFERS_FIELD_CODE" => null,
		"OFFERS_LIMIT" => 0,
		"OFFERS_PROPERTY_CODE" => [],
		"OFFERS_SORT_FIELD" => null,
		"OFFERS_SORT_FIELD2" => null,
		"OFFERS_SORT_ORDER" => null,
		"OFFERS_SORT_ORDER2" => null,
		"OFFER_ADD_PICT_PROP" => null,
		"OFFER_TREE_PROPS" => [],
		"PAGER_BASE_LINK" => "",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_LINK" => "/team/tournament/",
		"PAGER_PARAMS_NAME" => "",
		"PAGER_SHOW_ALL" => "Y",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "ПОКАЗАТЬ ВСЕ",
		"PAGE_ELEMENT_COUNT" => "30",
		"PARTIAL_PRODUCT_PROPERTIES" => "N",
		"PRICE_CODE" => [],
		"PRICE_VAT_INCLUDE" => "N",
		"PRODUCT_BLOCKS_ORDER" => "price,props,sku,quantityLimit,quantity,buttons",
		"PRODUCT_DISPLAY_MODE" => null,
		"PRODUCT_ID_VARIABLE" => "id",
		"PRODUCT_PROPERTIES" => [],
		"PRODUCT_PROPS_VARIABLE" => "prop",
		"PRODUCT_QUANTITY_VARIABLE" => "quantity",
		"PRODUCT_SUBSCRIPTION" => "Y",
		"PROPERTY_CODE_MOBILE" => "",
		"RELATIVE_QUANTITY_FACTOR" => "",
		"SECTION_CODE" => "01KYPZAKJB0SMM0D6TGV3W0Y85",
		"SECTION_ID" => "177",
		"SECTION_ID_VARIABLE" => "SECTION_ID",
		"SECTION_URL" => "/team/tournament/#SECTION_CODE_PATH#/",
		"SET_LAST_MODIFIED" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SHOW_CLOSE_POPUP" => "N",
		"SHOW_DISCOUNT_PERCENT" => "N",
		"SHOW_MAX_QUANTITY" => "N",
		"SHOW_OLD_PRICE" => "N",
		"SHOW_PRICE_COUNT" => "1",
		"SHOW_SLIDER" => "N",
		"SLIDER_INTERVAL" => "3000",
		"SLIDER_PROGRESS" => "N",
		"TEMPLATE_THEME" => "blue",
		"TITLE_BLOCK" => "Турнирная таблица",
		"TITLE_BLOCK_2" => "Игрок месяца",
		"USE_COMPARE_LIST" => "Y",
		"USE_ENHANCED_ECOMMERCE" => "N",
		"USE_MAIN_ELEMENT_SECTION" => "N",
		"USE_PRICE_COUNT" => "N",
		"USE_PRODUCT_QUANTITY" => "N"
	),
$component
);?> <? /*$APPLICATION->IncludeComponent(
    "custom:last.season",
    "",
    Array(
        "IBLOCK_ID" => Module\Project\Helpers\Utils::getIdByCode('tournament'),
        "IBLOCK_TYPE" => "teams",
        "TEMPLATE_NAME" => "main_tournament",
        "SORT_BY" => "PROPERTY_PLACE",
        "SORT_ORDER" => "ASC",
        'FILTER_NAME' => 'customFilter',
        "NEWS_COUNT" => "9",
        "PAGER_SHOW_ALL" => "Y",
        "PAGER_LINK" => "/team/tournament/",
        "PAGER_TITLE" => "ПОКАЗАТЬ ВСЕ",
        "TITLE_BLOCK" => "Турнирная таблица",
        "TITLE_BLOCK_2" => "Игрок месяца"
    )
);*/ ?> <?$APPLICATION->IncludeComponent(
	"bitrix:news.list",
	"home26_team",
	Array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "N",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "N",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "N",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array("",""),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => Module\Project\Helpers\Utils::getIdByCode('team'),
		"IBLOCK_TYPE" => "team",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "20",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_LINK" => "/team/",
		"PAGER_SHOW_ALL" => "Y",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "ВСЯ КОМАНДА",
		"PARENT_SECTION" => "5",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array("*"),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "SORT",
		"SORT_BY2" => "ID",
		"SORT_ORDER1" => "DESC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N",
		"TITLE_BLOCK" => "Команда"
	)
);?> <?$APPLICATION->IncludeComponent(
	"custom:media_main",
	"home26",
	Array(
		"IBLOCK_ID_PHOTO" => Module\Project\Helpers\Utils::getIdByCode('photo'),
		"IBLOCK_ID_VIDEO" => Module\Project\Helpers\Utils::getIdByCode('video'),
		"IBLOCK_TYPE" => "media",
		"PAGER_LINK" => "/media/photo/",
		"PAGER_TITLE" => "ВСЕ МЕДИА",
		"TITLE_BLOCK" => "Медиа"
	)
);?><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>