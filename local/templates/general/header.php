<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();?>
<?include(\Bitrix\Main\Application::getDocumentRoot().'/local/templates/.default/header.php');
$ss = \Bxx\Stringstorage::getInstance();
$phone = \Bitrix\Main\PhoneNumber\Parser::getInstance()->parse($ss->getStringVal('phone'));
$router = \Bitrix\Main\Application::getInstance()->getRouter();

\Bitrix\Main\UI\Extension::load(['app.vue.components.favorites.link','app.vue.components.basket.link']);

$APPLICATION->ShowPanel();
?>
<header>

    

    
</header>
<main>