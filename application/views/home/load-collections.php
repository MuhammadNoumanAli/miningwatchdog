<?php
/* Product Layout1[ */
if (count($sponsoredProds) > 0) {
    $this->includeTemplate('_partial/collection/sponsored-products.php', array('products' => $sponsoredProds, 'siteLangId' => $siteLangId), false);
}

echo FatUtility::decodeHtmlEntities($homePageProdLayout2);
echo FatUtility::decodeHtmlEntities($homePageShopLayout1);
$obj = new Extrapage();
$footerData = $obj->getContentByPageType(Extrapage::HOME_PAGE_CTA_BLOCK, $siteLangId);
echo FatUtility::decodeHtmlEntities($footerData['epage_content']);

echo FatUtility::decodeHtmlEntities($homePageCatLayout1);

if (isset($collections[Collections::TYPE_CATEGORY_LAYOUT2])) {
    $this->includeTemplate('_partial/collection/category-layout-2.php', array('collections' => $collections[Collections::TYPE_CATEGORY_LAYOUT2], 'siteLangId' => $siteLangId, 'action' => $action), false);
}

if (count($sponsoredShops) > 0) {
    $this->includeTemplate('_partial/collection/sponsored-shops.php', array('sponsoredShops' => $sponsoredShops, 'siteLangId' => $siteLangId, 'action' => $action), false);
}



/* Product Layout2[ */
echo FatUtility::decodeHtmlEntities($homePageProdLayout3);
/* ] */


if (isset($banners['Home_Page_Two_Columns'])) {
    $this->includeTemplate('_partial/banners/home-banner-second-layout.php', array('bannerLayout1' => $banners['Home_Page_Two_Columns'], 'siteLangId' => $siteLangId), false);
}

echo FatUtility::decodeHtmlEntities($homePageProdLayout4);


/* Top Banner Layout[ */
if (isset($banners['Home_Page_Full_Width_(Bottom)'])) {
    $this->includeTemplate('_partial/banners/home-banner-first-layout.php', array('bannerLayout1' => $banners['Home_Page_Full_Width_(Bottom)'], 'siteLangId' => $siteLangId), false);
}

/* Brand Layout1[ */
echo FatUtility::decodeHtmlEntities($homePageBrandLayout1);
/* ] */
