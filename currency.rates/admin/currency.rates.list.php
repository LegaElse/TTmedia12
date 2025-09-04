<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_before.php");

if ($APPLICATION->GetGroupRight("currency.rates") == "D") {
    $APPLICATION->AuthForm(GetMessage("ACCESS_DENIED"));
}

$APPLICATION->SetTitle("Список курсов валют");

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_admin_after.php");

$APPLICATION->IncludeComponent(
    "currency.rates:currency.rates.list",
    "",
    array(
        "FILTER_DATE_FROM" => $_REQUEST["date_from"],
        "FILTER_DATE_TO" => $_REQUEST["date_to"],
        "FILTER_COURSE_FROM" => $_REQUEST["course_from"],
        "FILTER_COURSE_TO" => $_REQUEST["course_to"],
        "FILTER_CODE" => $_REQUEST["code"]
    )
);

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/epilog_admin.php");
?>