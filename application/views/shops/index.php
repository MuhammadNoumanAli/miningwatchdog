<?php defined('SYSTEM_INIT') or die('Invalid Usage'); ?>
<?php /* <div id="body" class="body">
    <section class="bg-second pt-3 pb-3">
        <div class="container">
            <div class="section-head section--white--head justify-content-center mb-0">
                <div class="section__heading">
                    <h2 class="mb-0"><?php echo Labels::getLabel('Lbl_All_Shops', $siteLangId); ?>
                    </h2>
                </div>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <?php if ($shopFiltersArray) {
                $this->includeTemplate('_partial/shop-filters.php', array('filters' => $shopFiltersArray, 'frm' => $searchForm), false);
            } ?>
            <div id="listing"> </div>
            <div id="loadMoreBtnDiv"></div>
        </div>
    </section>
</div>
<?php echo $searchForm->getFormHtml(); */ ?>

<div id="body" class="body">
    <section class="section section-listing">
        <div class="container">
            <div class="page-view">
                <?php $shopsData = array(
                    'data' => $data,
                );  ?>
                <?php echo $this->includeTemplate('shops/listing-page.php', $data, false); ?>

            </div>
        </div>
    </section>
</div>
<?php
$obj = new Extrapage();
$footerData = $obj->getContentByPageType(Extrapage::SHOP_SEARCH_PAGE_FOOTER_CONTENT_BLOCK, $siteLangId);
?>
<?php if (!empty($footerData['epage_content'])) { ?>
    <section class="section section-cms">
        <div class="container">
            <?php

            echo FatUtility::decodeHtmlEntities($footerData['epage_content']);
            ?>
        </div>
    </section>
<?php } ?>