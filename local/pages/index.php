<?php
/**
 * @var CMain $APPLICATION
 */

require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');

$APPLICATION->SetTitle('Главная');

$router = \Bitrix\Main\Application::getInstance()->getRouter();
$NewsUrl = $router->route('news') ?: '/news/';
$SlidersIblockId = \App\Iblock::getIdByCode('sliders');
$NewsIblockId = \App\Iblock::getIdByCode('news');
?>
<div class="container">
    <?php
    if ($SlidersIblockId > 0) {
        $APPLICATION->IncludeComponent(
            'x:ib.list',
            'home-slider',
            [
                'IBLOCK_ID' => $SlidersIblockId,
                'FILTER' => ['ACTIVE' => 'Y'],
                'SORT' => ['SORT' => 'ASC', 'ID' => 'ASC'],
                'SELECT' => [
                    'ID',
                    'IBLOCK_ID',
                    'NAME',
                    'PREVIEW_TEXT',
                    'PREVIEW_PICTURE',
                    'DETAIL_PICTURE',
                    'PROPERTY_URL',
                ],
                'CACHE_TYPE' => 'A',
                'CACHE_TIME' => 3600,
            ],
            false
        );
    }
    ?>

    <?php if ($NewsIblockId > 0): ?>
        <section class="section" aria-label="Последние новости">
            <div class="section-header">
                <h2 class="section-title">Последние новости</h2>
                <a class="section-more" href="<?=$NewsUrl?>">Все новости &rarr;</a>
            </div>
            <?php
            $APPLICATION->IncludeComponent(
                'bitrix:news.list',
                'news-cards',
                [
                    'IBLOCK_ID' => $NewsIblockId,
                    'NEWS_COUNT' => 3,
                    'SORT_BY1' => 'ACTIVE_FROM',
                    'SORT_ORDER1' => 'DESC',
                    'SORT_BY2' => 'SORT',
                    'SORT_ORDER2' => 'ASC',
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
                    'DETAIL_URL' => '/news/#ELEMENT_CODE#/',
                    'CHECK_DATES' => 'Y',
                    'ACTIVE_DATE_FORMAT' => 'd.m.Y',
                    'SET_TITLE' => 'N',
                    'SET_BROWSER_TITLE' => 'N',
                    'SET_META_KEYWORDS' => 'N',
                    'SET_META_DESCRIPTION' => 'N',
                    'SET_LAST_MODIFIED' => 'N',
                    'INCLUDE_IBLOCK_INTO_CHAIN' => 'N',
                    'ADD_SECTIONS_CHAIN' => 'N',
                    'HIDE_LINK_WHEN_NO_DETAIL' => 'N',
                    'DISPLAY_TOP_PAGER' => 'N',
                    'DISPLAY_BOTTOM_PAGER' => 'N',
                    'CACHE_TYPE' => 'A',
                    'CACHE_TIME' => 3600,
                    'CACHE_GROUPS' => 'Y',
                ],
                false
            );
            ?>
        </section>
    <?php endif; ?>
</div>
<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php');
