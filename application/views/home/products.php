<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>

<script>
    events.viewContent();
</script>

<div id="body" class="body" role="main">
    <section class="section pt-3">
        <div class="container">
            <div class="hero-layout">
                <?php
                if (isset($slides) && count($slides)) {
                    $this->includeTemplate('_partial/homePageSlides.php', array('slides' => $slides, 'siteLangId' => $siteLangId), false);
                }
                ?>
                <div class=" hero-layout__small">
                    <?php echo FatUtility::decodeHtmlEntities($homecollections['homePageProdLayout1']); ?>
                </div>
            </div>
        </div>
    </section>
    <!--]-->


    <div id="sponsoredProds" class="">
        <?php
        if (count($homecollections['sponsoredProds']) > 0) {
            $this->includeTemplate('_partial/collection/sponsored-products.php', array('products' => $homecollections['sponsoredProds'], 'siteLangId' => $siteLangId), false);
        }
        ?>
    </div>


    <div id="homePageProdLayout2" class="">
        <?php
        if (!empty($homecollections['homePageProdLayout2'])) {
            echo FatUtility::decodeHtmlEntities($homecollections['homePageProdLayout2']);
        }
        ?>
    </div>


    <div id="homePageShopLayout1" class="">
        <?php
        if (!empty($homecollections['homePageShopLayout1'])) {
            echo FatUtility::decodeHtmlEntities($homecollections['homePageShopLayout1']);
        }
        ?>
    </div>

    <div id="homePagecta" class="">
        <?php
        $obj = new Extrapage();
        $footerData = $obj->getContentByPageType(Extrapage::HOME_PAGE_CTA_BLOCK, $siteLangId);
        echo FatUtility::decodeHtmlEntities($footerData['epage_content']);
        ?>
    </div>

    <div id="homePageCatLayout1" class="">
        <?php echo FatUtility::decodeHtmlEntities($homecollections['homePageCatLayout1']); ?>
    </div>

    <div id="homePageCatLayout2" class="">
        <?php echo FatUtility::decodeHtmlEntities($homecollections['homePageCatLayout2']); ?>

    </div>

    <div id="sponsoredShops" class="">

        <?php
        if (count($homecollections['sponsoredShops']) > 0) {
            $this->includeTemplate('_partial/collection/sponsored-shops.php', array('sponsoredShops' => $homecollections['sponsoredShops'], 'siteLangId' => $siteLangId, 'action' => $action), false);
        }
        ?>

    </div>

    <div id="homePageProdLayout3" class="">
        <?php echo FatUtility::decodeHtmlEntities($homecollections['homePageProdLayout3']); ?>

    </div>
    <?php
    if (isset($banners['Home_Page_Two_Columns'])) {
        $this->includeTemplate('_partial/banners/home-banner-second-layout.php', array('bannerLayout1' => $banners['Home_Page_Two_Columns'], 'siteLangId' => $siteLangId), false);
    }
    ?>
    <div id="homePageProdLayout4" class="">

        <?php echo FatUtility::decodeHtmlEntities($homecollections['homePageProdLayout4']); ?>
    </div>
    <?php
    /* Top Banner Layout[ */
    if (isset($banners['Home_Page_Full_Width_(Bottom)'])) {
        $this->includeTemplate('_partial/banners/home-banner-first-layout.php', array('bannerLayout1' => $banners['Home_Page_Full_Width_(Bottom)'], 'siteLangId' => $siteLangId), false);
    }
    ?>
    <div id="homePageBrandLayout1" class="">
        <?php echo FatUtility::decodeHtmlEntities($homecollections['homePageBrandLayout1']); ?>
    </div>
</div>

<?php
$obj = new Extrapage();
$footerData = $obj->getContentByPageType(Extrapage::HOME_FOOTER_CONTENT_BLOCK, $siteLangId);
if (isset($footerData['epage_content']) && !empty($footerData['epage_content'])) {
    ?>
    <section class="section section-cms">
        <div class="container">
            <?php
            $obj = new Extrapage();
            $footerData = $obj->getContentByPageType(Extrapage::HOME_FOOTER_CONTENT_BLOCK, $siteLangId);
            echo FatUtility::decodeHtmlEntities($footerData['epage_content']);
            ?>
        </div>
    </section>
<?php } ?>
<style>
    span.tag--soldouts {
        width: inherit !important;
        margin: 0 auto;
        display: block;
        text-align: center;
        margin-top: 10 px;
    }
</style>
<script type="application/ld+json">
    {
    "@context": "http://schema.org",
    "@type": "Organization",
    <?php if (FatApp::getConfig("CONF_WEBSITE_NAME_1", FatUtility::VAR_STRING, '')) { ?>
    "name": <?php echo FatApp::getConfig("CONF_WEBSITE_NAME_1", FatUtility::VAR_STRING, ''); ?>,
    <?php } ?>
    "url": <?php echo $_SERVER['HTTP_HOST']; ?>,
    "logo": <?php echo CommonHelper::generateFullFileUrl('image', 'mainHeaderLogo', array($siteLangId), CONF_WEBROOT_FRONT_URL); ?>,
    }
</script>