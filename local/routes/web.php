<?php
use Bitrix\Main\Routing\RoutingConfigurator;
use Bitrix\Main\Routing\Controllers\PublicPageController;
return function (RoutingConfigurator $routes) {

    $routes->name('home')
            ->get('/', new PublicPageController('/local/pages/index.php'));

    
    // новости
    $routes->name('news')
            ->get(
                    '/news/', 
                    new PublicPageController('/local/pages/news.php')
                );
    $routes->name('news/detail')
            ->get(
                    '/news/{News}/', 
                    new PublicPageController('/local/pages/news-detail.php')
                );
};