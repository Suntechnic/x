<?php

use Bitrix\Main\Loader;
use Bitrix\Main\Routing\RoutingConfigurator;

return static function (RoutingConfigurator $routes): void {
    if (Loader::includeModule('x.module')) {
        \X\Module\Module::registerRoutes($routes);
    }
};
