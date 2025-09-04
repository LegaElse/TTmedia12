<?php
if ($APPLICATION->GetGroupRight("currency.rates") == "D") {
    return false;
}

IncludeModuleLangFile(__FILE__);


$aMenu = array(
    "parent_menu" => "global_menu_content", 
    "sort" => 10, 
    "text" => "Курсы валют", 
    "title" => "Курсы валют", 
    "url" => "currency_rates_list.php", 
    "items_id" => "menu_currency_rates", 
    "items" => array()
);

return $aMenu;
?>