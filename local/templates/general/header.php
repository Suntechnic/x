<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var CMain $APPLICATION
 */

include(\Bitrix\Main\Application::getDocumentRoot().'/local/templates/.default/header.php');

$bxApp = \Bitrix\Main\Application::getInstance();
$router = $bxApp->getRouter();
$CurrentPath = $bxApp->getContext()->getRequest()->getRequestedPageDirectory();
$HomeUrl = $router->route('home') ?: '/';
$NewsUrl = $router->route('news') ?: '/news/';
$IsNewsSection = str_starts_with($CurrentPath.'/', '/news/');

$APPLICATION->ShowPanel();
?>
<header class="site-header">
    <div class="container site-header__inner">
        <a class="site-logo" href="<?=$HomeUrl?>">Новости</a>
        <nav class="site-nav" aria-label="Основное меню">
            <a class="site-nav__link<?=!$IsNewsSection ? ' site-nav__link--active' : ''?>" href="<?=$HomeUrl?>">Главная</a>
            <a class="site-nav__link<?=$IsNewsSection ? ' site-nav__link--active' : ''?>" href="<?=$NewsUrl?>">Новости</a>
        </nav>
    </div>
</header>
<main class="site-main">
