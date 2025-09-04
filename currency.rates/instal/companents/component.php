<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arResult = array(
    'DATE_FROM' => htmlspecialchars($_GET['date_from']),
    'DATE_TO' => htmlspecialchars($_GET['date_to']),
    'COURSE_FROM' => htmlspecialchars($_GET['course_from']),
    'COURSE_TO' => htmlspecialchars($_GET['course_to']),
    'CODE' => htmlspecialchars($_GET['code'])
);

$this->includeComponentTemplate();
?>