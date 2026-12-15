<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arResult
 * @var CBitrixComponentTemplate $this
 */

$this->setFrameMode(true);

if (empty($arResult['ITEMS'])) return;

$HasMultiple = count($arResult['ITEMS']) > 1;
?>
<section class="home-slider-section" aria-label="Слайдер">
    <div class="home-slider swiper js-home-slider">
        <div class="swiper-wrapper">
            <?php foreach ($arResult['ITEMS'] as $arItem): ?>
                <div class="swiper-slide home-slider__slide" data-bx-iblock-element-id="<?=(int)$arItem['ID']?>">
                    <?php if ($arItem['SLIDE_URL'] !== ''): ?>
                        <a class="home-slider__link" href="<?=htmlspecialcharsbx($arItem['SLIDE_URL'])?>">
                    <?php endif; ?>

                    <?php if ($arItem['IMAGE_SRC'] !== ''): ?>
                        <img
                            class="home-slider__img"
                            src="<?=htmlspecialcharsbx($arItem['IMAGE_SRC'])?>"
                            alt="<?=htmlspecialcharsbx($arItem['IMAGE_ALT'])?>"
                            loading="lazy"
                        >
                    <?php endif; ?>

                    <div class="home-slider__overlay">
                        <div class="home-slider__caption">
                            <h2 class="home-slider__title"><?=$arItem['NAME']?></h2>
                            <?php if (!empty($arItem['PREVIEW_TEXT'])): ?>
                                <p class="home-slider__text"><?=$arItem['PREVIEW_TEXT']?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($arItem['SLIDE_URL'] !== ''): ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($HasMultiple): ?>
            <button class="home-slider__btn home-slider__btn--prev js-home-slider-prev" type="button" aria-label="Предыдущий слайд">
                <span aria-hidden="true">&#8249;</span>
            </button>
            <button class="home-slider__btn home-slider__btn--next js-home-slider-next" type="button" aria-label="Следующий слайд">
                <span aria-hidden="true">&#8250;</span>
            </button>
            <div class="home-slider__pagination js-home-slider-pagination"></div>
        <?php endif; ?>
    </div>
</section>
