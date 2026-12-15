<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arResult
 */

$lstSlides = [];

foreach ($arResult['ITEMS'] as $arItem) {
    $ImageId = (int)($arItem['DETAIL_PICTURE'] ?: $arItem['PREVIEW_PICTURE']);
    $dctImage = $ImageId > 0 ? \CFile::GetFileArray($ImageId) : null;

    $arItem['IMAGE_SRC'] = $dctImage ? (string)$dctImage['SRC'] : '';
    $arItem['IMAGE_ALT'] = (string)($arItem['NAME'] ?? '');
    $arItem['SLIDE_URL'] = trim((string)($arItem['PROPERTY_URL_VALUE'] ?? ''));

    $lstSlides[] = $arItem;
}

$arResult['ITEMS'] = $lstSlides;
