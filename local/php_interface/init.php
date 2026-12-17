<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Context;
use Bitrix\Main\Loader;

Loader::includeModule('module.project');
$docRoot = Context::getCurrent()->getServer()->getDocumentRoot();

if(file_exists($docRoot .'/local/php_interface/sb_tool/init.php')){
    include $docRoot .'/local/php_interface/sb_tool/init.php';
}

//Подключаем глобальные константы проекта
if (file_exists($docRoot . '/local/php_interface/include/define.php')) {
    require_once $docRoot . '/local/php_interface/include/define.php';
}

function pd($array) {
    ?><pre><? print_r($array) ?></pre><?
}

function initParser() {
    try {
        $parser = new \Module\Project\Parser\SaveVolley();
        $parser->parse();
    } catch (\Exception $e) {
        ShowError($e);
    }

    return "initParser();";
}

AddEventHandler("iblock", "OnIBlockPropertyBuildList", array("CIBPropMediaLibCollection", "GetUserTypeDescription"));

class CIBPropMediaLibCollection
{
    public static function GetUserTypeDescription()
    {
        return array(
            "PROPERTY_TYPE" => "S",
            "USER_TYPE" => "MediaLibCollection",
            "DESCRIPTION" => "Привязка к коллекции медиабиблиотеки (список)",
            "GetPropertyFieldHtml" => array("CIBPropMediaLibCollection", "GetPropertyFieldHtml"),
            "ConvertToDB" => array("CIBPropMediaLibCollection", "ConvertToDB"),
            "ConvertFromDB" => array("CIBPropMediaLibCollection", "ConvertFromDB"),
        );
    }

    public static function GetPropertyFieldHtml($arProperty, $value, $strHTMLControlName)
    {
        if (!CModule::IncludeModule("fileman")) {
            return "Ошибка: модуль fileman не установлен";
        }

        CMedialib::Init();

        $arCollections = CMedialibCollection::GetList(array('arFilter' => array('ACTIVE' => 'Y')));
        
        $currentValue = $value["VALUE"];
        
        $html = '<select name="'.htmlspecialcharsbx($strHTMLControlName["VALUE"]).'">';
        $html .= '<option value="">(не выбрано)</option>';
        
        foreach ($arCollections as $arColl) {
            $selected = ($arColl['ID'] == $currentValue) ? ' selected' : '';
            $html .= '<option value="'.$arColl['ID'].'"'.$selected.'>'.htmlspecialcharsbx($arColl['NAME']).' [ID: '.$arColl['ID'].']</option>';
        }
        
        $html .= '</select>';
        
        return $html;
    }

    public static function ConvertToDB($arProperty, $value)
    {
        if (is_array($value) && isset($value["VALUE"])) {
            $value["VALUE"] = intval($value["VALUE"]) > 0 ? intval($value["VALUE"]) : "";
        }
        return $value;
    }

    public static function ConvertFromDB($arProperty, $value)
    {
        return $value;
    }
}

if (defined('ADMIN_SECTION') && ADMIN_SECTION === true) {
    require_once __DIR__ . '/include/vk_album_import.php';
    AddEventHandler('main', 'OnAdminContextMenuShow', [\Dinamo\VkAlbumImport::class, 'addButton']);
}
?>