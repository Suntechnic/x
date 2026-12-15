<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$router = \Bitrix\Main\Application::getInstance()->getRouter();
$HomeUrl = $router->route('home') ?: '/';
$NewsUrl = $router->route('news') ?: '/news/';
?>
</main>
<footer class="site-footer">
    <div class="container site-footer__inner">
        <div class="site-footer__copy">&copy; <?=date('Y')?> Новостной сайт</div>
        <nav class="site-footer__nav" aria-label="Навигация в подвале">
            <a href="<?=$HomeUrl?>">Главная</a>
            <a href="<?=$NewsUrl?>">Новости</a>
        </nav>
    </div>
</footer>
<?php
include(\Bitrix\Main\Application::getDocumentRoot().'/local/templates/.default/footer.php');
