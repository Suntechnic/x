<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arResult
 * @var CBitrixComponentTemplate $this
 */

$this->setFrameMode(true);
?>
<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <a href="<?=$arResult['HOME_URL']?>">Главная</a>
    <span class="breadcrumbs__sep">/</span>
    <a href="<?=$arResult['LIST_URL']?>">Новости</a>
    <span class="breadcrumbs__sep">/</span>
    <span class="breadcrumbs__current"><?=$arResult['NAME']?></span>
</nav>

<article
    class="news-detail"
    data-bx-iblock-element-id="<?=(int)$arResult['ID']?>"
    data-bx-iblock-element-code="<?=htmlspecialcharsbx((string)$arResult['CODE'])?>"
>
    <?php if (!empty($arResult['DISPLAY_ACTIVE_FROM'])): ?>
        <time class="news-detail__date"><?=$arResult['DISPLAY_ACTIVE_FROM']?></time>
    <?php endif; ?>

    <h1 class="news-detail__title"><?=$arResult['NAME']?></h1>

    <?php if (!empty($arResult['DISPLAY_IMAGE']['SRC'])): ?>
        <figure class="news-detail__media">
            <img
                class="news-detail__img"
                src="<?=htmlspecialcharsbx($arResult['DISPLAY_IMAGE']['SRC'])?>"
                alt="<?=htmlspecialcharsbx($arResult['DISPLAY_IMAGE']['ALT'])?>"
            >
        </figure>
    <?php endif; ?>

    <?php if ($arResult['DISPLAY_CONTENT'] !== ''): ?>
        <div class="news-detail__content">
            <?=$arResult['DISPLAY_CONTENT']?>
        </div>
    <?php endif; ?>

    <footer class="news-detail__footer">
        <a class="btn-back" href="<?=$arResult['LIST_URL']?>">&larr; Все новости</a>
    </footer>
</article>
