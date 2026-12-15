<?php
/**
 * @var CMain $APPLICATION
 * @var \Bitrix\Main\Routing\Route|null $route
 */

require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');

$currentRoute = isset($route) && $route instanceof \Bitrix\Main\Routing\Route
    ? $route
    : \Bitrix\Main\Application::getInstance()->getCurrentRoute();

$NewsCode = $currentRoute ? trim((string)$currentRoute->getParameterValue('News')) : '';
$NewsIblockId = \App\Iblock::getIdByCode('news');
?>
<div class="container">
    <?php
    if ($NewsIblockId > 0) {
        $APPLICATION->IncludeComponent(
            'bitrix:news.detail',
            'news-detail',
            [
                'IBLOCK_ID' => $NewsIblockId,
                'ELEMENT_ID' => '',
                'ELEMENT_CODE' => $NewsCode,
                'CHECK_DATES' => 'Y',
                'FIELD_CODE' => [
                    'ID',
                    'CODE',
                    'NAME',
                    'ACTIVE_FROM',
                    'PREVIEW_TEXT',
                    'PREVIEW_PICTURE',
                    'DETAIL_TEXT',
                    'DETAIL_PICTURE',
                ],
                'PROPERTY_CODE' => [],
                'IBLOCK_URL' => '/news/',
                'ACTIVE_DATE_FORMAT' => 'd.m.Y',
                'SET_TITLE' => 'Y',
                'SET_BROWSER_TITLE' => 'Y',
                'SET_META_KEYWORDS' => 'N',
                'SET_META_DESCRIPTION' => 'N',
                'SET_CANONICAL_URL' => 'N',
                'SET_LAST_MODIFIED' => 'N',
                'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
                'ADD_SECTIONS_CHAIN' => 'N',
                'ADD_ELEMENT_CHAIN' => 'N',
                'SET_STATUS_404' => 'Y',
                'SHOW_404' => 'Y',
                'FILE_404' => '/404.php',
                'CACHE_TYPE' => 'A',
                'CACHE_TIME' => 3600,
                'CACHE_GROUPS' => 'Y',
            ],
            false
        );
    }
    ?>
</div>
<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php');
