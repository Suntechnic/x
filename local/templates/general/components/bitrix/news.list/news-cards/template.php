<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponentTemplate $this
 */

$this->setFrameMode(true);
?>
<?php if (empty($arResult['ITEMS'])): ?>
    <div class="news-empty">Новостей пока нет.</div>
<?php else: ?>
    <div class="news-grid">
        <?php foreach ($arResult['ITEMS'] as $arItem): ?>
            <?php
            $this->AddEditAction(
                $arItem['ID'],
                $arItem['EDIT_LINK'],
                \CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT')
            );
            $this->AddDeleteAction(
                $arItem['ID'],
                $arItem['DELETE_LINK'],
                \CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'),
                ['CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]
            );
            ?>
            <article
                class="news-card"
                id="<?=$this->GetEditAreaId($arItem['ID'])?>"
                data-bx-iblock-element-id="<?=(int)$arItem['ID']?>"
                data-bx-iblock-element-code="<?=htmlspecialcharsbx((string)$arItem['CODE'])?>"
            >
                <?php if (!empty($arItem['DISPLAY_IMAGE']['SRC'])): ?>
                    <a class="news-card__media" href="<?=$arItem['DETAIL_PAGE_URL']?>">
                        <img
                            class="news-card__img"
                            src="<?=htmlspecialcharsbx($arItem['DISPLAY_IMAGE']['SRC'])?>"
                            alt="<?=htmlspecialcharsbx($arItem['DISPLAY_IMAGE']['ALT'])?>"
                            loading="lazy"
                        >
                    </a>
                <?php endif; ?>

                <div class="news-card__body">
                    <?php if (!empty($arItem['DISPLAY_ACTIVE_FROM'])): ?>
                        <time class="news-card__date"><?=$arItem['DISPLAY_ACTIVE_FROM']?></time>
                    <?php endif; ?>

                    <h2 class="news-card__title">
                        <a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a>
                    </h2>

                    <?php if ($arItem['DISPLAY_EXCERPT'] !== ''): ?>
                        <p class="news-card__excerpt"><?=htmlspecialcharsbx($arItem['DISPLAY_EXCERPT'])?></p>
                    <?php endif; ?>

                    <a class="news-card__more" href="<?=$arItem['DETAIL_PAGE_URL']?>">Читать далее &rarr;</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if (($arParams['DISPLAY_BOTTOM_PAGER'] ?? 'N') === 'Y' && !empty($arResult['NAV_STRING'])): ?>
        <div class="news-pager">
            <?=$arResult['NAV_STRING']?>
        </div>
    <?php endif; ?>
<?php endif; ?>
