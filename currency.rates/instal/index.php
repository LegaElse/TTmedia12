<?php
use Bitrix\Main\Application;
use Bitrix\Main\DB\Connection;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class currency_rates extends CModule
{
    var $MODULE_ID = "currency.rates";
    var $MODULE_VERSION;
    var $MODULE_VERSION_DATE;
    var $MODULE_NAME;
    var $MODULE_DESCRIPTION;

    function __construct()
    {
        $arModuleVersion = array();
        include(__DIR__ . "/version.php");
        $this->MODULE_VERSION = $arModuleVersion["VERSION"];
        $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
        $this->MODULE_NAME = Loc::getMessage("CURRENCY_RATES_MODULE_NAME");
        $this->MODULE_DESCRIPTION = Loc::getMessage("CURRENCY_RATES_MODULE_DESC");
    }

    function DoInstall()
    {
        global $APPLICATION;
        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallDB();
        $this->InstallComponents();
        return true;
    }

    function DoUninstall()
    {
        global $APPLICATION;
        $this->UnInstallComponents();
        $this->UnInstallDB();
        ModuleManager::unRegisterModule($this->MODULE_ID);
        return true;
    }

    function InstallDB()
    {
        global $DB;
        $DB->Query("CREATE TABLE IF NOT EXISTS `currency_rates` (
            `ID` int(11) NOT NULL AUTO_INCREMENT,
            `CODE` varchar(3) NOT NULL,
            `DATE` datetime NOT NULL,
            `COURSE` float NOT NULL,
            PRIMARY KEY (`ID`)
        );");
        return true;
    }

    function UnInstallDB()
    {
        global $DB;
        $DB->Query("DROP TABLE IF EXISTS `currency_rates`;");
        return true;
    }

    function InstallComponents()
    {
        CopyDirFiles(__DIR__ . "/components", $_SERVER["DOCUMENT_ROOT"] . "/local/components", true, true);
        return true;
    }

    function UnInstallComponents()
    {
        DeleteDirFilesEx("/local/components/currency.rates");
        return true;
    }
}
?>