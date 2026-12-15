<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arResult
 */

$router = \Bitrix\Main\Application::getInstance()->getRouter();

foreach ($arResult['ITEMS'] as &$arItem) {
    // Формируем ссылку на детальную новость через маршрут /news/{News}/
    if (!empty($arItem['CODE'])) {
        $DetailUrl = $router->route('news/detail', ['News' => $arItem['CODE']]);
        if ($DetailUrl) {
            $arItem['DETAIL_PAGE_URL'] = $DetailUrl;
        }
    }

    // Берём картинку анонса, а если она не задана — детальную картинку
    $dctPicture = !empty($arItem['PREVIEW_PICTURE']['SRC'])
        ? $arItem['PREVIEW_PICTURE']
        : ($arItem['DETAIL_PICTURE'] ?? null);

    if (is_array($dctPicture) && !empty($dctPicture['SRC'])) {
        $arItem['DISPLAY_IMAGE'] = [
            'SRC' => (string)$dctPicture['SRC'],
            'ALT' => (string)($dctPicture['ALT'] ?: $arItem['NAME']),
        ];
    } else {
        $arItem['DISPLAY_IMAGE'] = null;
    }

    // Формируем краткий анонс из PREVIEW_TEXT или обрезанного DETAIL_TEXT
    $RawText = trim(strip_tags((string)($arItem['~PREVIEW_TEXT'] ?: $arItem['~DETAIL_TEXT'] ?: '')));
    $RawText = preg_replace('/\s+/u', ' ', $RawText) ?? '';

    if (mb_strlen($RawText) > 160) {
        $RawText = rtrim(mb_substr($RawText, 0, 157)).'…';
    }

    $arItem['DISPLAY_EXCERPT'] = $RawText;
}
unset($arItem);
