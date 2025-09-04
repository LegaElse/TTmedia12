<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use CurrencyRates\ORM\CurrencyRateTable;
use Bitrix\Main\UI\PageNavigation;

$filter = array();

if (!empty($_GET['date_from'])) {
    $filter['>=DATE'] = $_GET['date_from'];
}
if (!empty($_GET['date_to'])) {
    $filter['<=DATE'] = $_GET['date_to'];
}
if (!empty($_GET['course_from'])) {
    $filter['>=COURSE'] = $_GET['course_from'];
}
if (!empty($_GET['course_to'])) {
    $filter['<=COURSE'] = $_GET['course_to'];
}
if (!empty($_GET['code'])) {
    $filter['CODE'] = $_GET['code'];
}

$nav = new PageNavigation("page");
$nav->allowAllRecords(true)
    ->setPageSize(10)
    ->initFromUri();

$dbResult = CurrencyRateTable::getList(array(
    'select' => array('ID', 'CODE', 'DATE', 'COURSE'),
    'filter' => $filter,
    'order' => array('DATE' => 'DESC'),
    'count_total' => true,
    'offset' => $nav->getOffset(),
    'limit' => $nav->getLimit()
));

$arResult['ITEMS'] = array();
while ($row = $dbResult->fetch()) {
    $arResult['ITEMS'][] = $row;
}

$nav->setRecordCount($dbResult->getCount());
$arResult['NAV_OBJECT'] = $nav;

$arResult['FILTER_PARAMS'] = $_GET;

$this->includeComponentTemplate();
?>