<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arResult
 */

$router = \Bitrix\Main\Application::getInstance()->getRouter();

$arResult['HOME_URL'] = $router->route('home') ?: '/';
$arResult['LIST_URL'] = $router->route('news') ?: '/news/';

// Берём детальную картинку, а при её отсутствии — картинку анонса
$dctPicture = !empty($arResult['DETAIL_PICTURE']['SRC'])
    ? $arResult['DETAIL_PICTURE']
    : ($arResult['PREVIEW_PICTURE'] ?? null);

if (is_array($dctPicture) && !empty($dctPicture['SRC'])) {
    $arResult['DISPLAY_IMAGE'] = [
        'SRC' => (string)$dctPicture['SRC'],
        'ALT' => (string)($dctPicture['ALT'] ?: $arResult['NAME']),
    ];
} else {
    $arResult['DISPLAY_IMAGE'] = null;
}

// Подготавливаем текст новости с учётом формата text / html
$BodyText = '';
if (!empty($arResult['DETAIL_TEXT'])) {
    $BodyText = $arResult['DETAIL_TEXT_TYPE'] === 'html'
        ? (string)$arResult['~DETAIL_TEXT']
        : nl2br(htmlspecialcharsbx((string)$arResult['~DETAIL_TEXT']));
} elseif (!empty($arResult['PREVIEW_TEXT'])) {
    $BodyText = $arResult['PREVIEW_TEXT_TYPE'] === 'html'
        ? (string)$arResult['~PREVIEW_TEXT']
        : nl2br(htmlspecialcharsbx((string)$arResult['~PREVIEW_TEXT']));
}

$arResult['DISPLAY_CONTENT'] = $BodyText;
