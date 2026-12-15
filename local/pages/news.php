<?php
/**
 * @var CMain $APPLICATION
 */

require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');

$APPLICATION->SetTitle('Новости');

$NewsIblockId = \App\Iblock::getIdByCode('news');
?>
<div class="container">
    <div class="page-header">
        <h1 class="page-title">Новости</h1>
    </div>

    <?php
    if ($NewsIblockId > 0) {
        $APPLICATION->IncludeComponent(
            'bitrix:news.list',
            'news-cards',
            [
                'IBLOCK_ID' => $NewsIblockId,
                'NEWS_COUNT' => 12,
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
                'DISPLAY_BOTTOM_PAGER' => 'Y',
                'PAGER_TITLE' => 'Новости',
                'PAGER_SHOW_ALWAYS' => 'N',
                'PAGER_TEMPLATE' => '.default',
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
