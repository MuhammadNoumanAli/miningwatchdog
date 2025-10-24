<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$disabledBuy = 0;
if (!Product::isDisplayPriceByAdmin()) {
    $disabledBuy = 1;
}
/* $buyQuantity = $frmBuyProduct->getField('quantity');
  $buyQuantity->addFieldTagAttribute('class', 'qty-input cartQtyTextBox productQty-js');
  $buyQuantity->addFieldTagAttribute('data-page', 'product-view'); */
$selProdId = $product['selprod_id'];
?>

<div id="body" class="body" role="main">
    <section class="section section-details">
        <div class="container">

            <div class="breadcrumbs">
                <?php $this->includeTemplate('_partial/custom/header-breadcrumb.php'); ?>
            </div>


            <div class="site-panel">

                <!-- [ PANEL LEFT =========== -->
                <div class="site-panel__large site-panel--first">
                    <div class="product-panel">
                        <div class="product-panel__media">
                            <div class="product-slideshow">
                                <div class="product-slideshow__media">
                                    <?php
                                    $productImagesArr = AttachedFile::getMultipleAttachments(AttachedFile::FILETYPE_SERVICE_PRODUCT_IMAGE, $product['selprod_id'], -1, $siteLangId, true, '');
                                    $data['product'] = $product;
                                    $data['productImagesArr'] = $productImagesArr;
                                    $data['imageGallery'] = true;
                                    /* $this->includeTemplate('products/product-gallery.php',$data,false); */
                                    ?>
                                    <div class="product-gallery--js slider-for" dir="<?php echo CommonHelper::getLayoutDirection(); ?>" id="slider-for">
                                        <?php if ($productImagesArr) { ?>
                                            <?php
                                            foreach ($productImagesArr as $afile_id => $image) {
                                                $originalImgUrl = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Image', 'serviceProduct', array($product['selprod_id'], 'ORIGINAL', 0, $image['afile_id'])), CONF_IMG_CACHE_TIME, '.jpg');
                                                $mainImgUrl = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Image', 'serviceProduct', array($product['selprod_id'], 'MEDIUM', 0, $image['afile_id'])), CONF_IMG_CACHE_TIME, '.jpg');
                                                $thumbImgUrl = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Image', 'serviceProduct', array($product['selprod_id'], 'THUMB', 0, $image['afile_id'])), CONF_IMG_CACHE_TIME, '.jpg');
                                                ?>
                                                <img class="xzoom active" id="xzoom-default" src="<?php echo $mainImgUrl; ?>" xoriginal="<?php echo $originalImgUrl; ?>">
                                                    <?php
                                                    break;
                                                }
                                                ?>
                                                <?php
                                            } else {
                                                $mainImgUrl = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Image', 'serviceProduct', array(0, 'MEDIUM', 0)), CONF_IMG_CACHE_TIME, '.jpg');
                                                $originalImgUrl = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Image', 'serviceProduct', array(0, 'ORIGINAL', 0)), CONF_IMG_CACHE_TIME, '.jpg');
                                                ?>
                                                <img class="xzoom" src="<?php echo $mainImgUrl; ?>" xoriginal="<?php echo $originalImgUrl; ?>">
                                                <?php } ?>
                                                </div>
                                                </div>

                                                <div class="product-slideshow__controls">

                                                    <?php if ($productImagesArr) { ?>
                                                        <div class="slider-nav slideshow-controls slideshow-controls-js xzoom-thumbs" dir="<?php echo CommonHelper::getLayoutDirection(); ?>" id="slider-nav">
                                                            <?php
                                                            foreach ($productImagesArr as $afile_id => $image) {
                                                                $originalImgUrl = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Image', 'serviceProduct', array($product['selprod_id'], 'ORIGINAL', $image['afile_id'])), CONF_IMG_CACHE_TIME, '.jpg');
                                                                $mainImgUrl = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Image', 'serviceProduct', array($product['selprod_id'], 'MEDIUM', $image['afile_id'])), CONF_IMG_CACHE_TIME, '.jpg');
                                                                /* $thumbImgUrl = FatCache::getCachedUrl(CommonHelper::generateFileUrl('Image', 'serviceProduct', array($product['selprod_id'], 'THUMB', 0, $image['afile_id']) ), CONF_IMG_CACHE_TIME, '.jpg'); */
                                                                ?>
                                                                <div class="slideshow-thumb"><a href="<?php echo $originalImgUrl; ?>"><img class="xzoom-gallery " width="80" src="<?php echo $mainImgUrl; ?>"></a></div>
                                                            <?php } ?>

                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                </div>



                                                </div>
                                                <!-- ] -->


                                                <!-- [ PANEL MIDDLE =========== -->
                                                <div class="product-panel__content">

                                                    <h1 class="page-title mt-0 mb-2"><?php echo $product['selprod_title']; ?></h1>


                                                    <!-- [ PANEL ACTIONS =========== -->
                                                    <div class="panel-list">

                                                        <?php
                                                        if (FatApp::getConfig('CONF_ADD_FAVORITES_TO_WISHLIST', FatUtility::VAR_INT, 1) == AppConstants::NO) {
                                                            $jsFunc = 0 < $product['ufp_id'] ? 'removeFromFavorite(' . $product['selprod_id'] . ')' : 'markAsFavorite(' . $product['selprod_id'] . ')';
                                                            ?>
                                                            <div class="panel-list__item">
                                                                <a href="javascript:void(0)" class="btn btn--icon btn--fav <?php echo ($product['ufp_id']) ? 'is-active' : ''; ?>" onclick="<?php echo $jsFunc; ?>" data-id="<?php echo $product['selprod_id']; ?>"" title=" <?php echo ($product['ufp_id']) ? Labels::getLabel('LBL_Remove_product_from_favourite_list', $siteLangId) : Labels::getLabel('LBL_Add_Product_to_favourite_list', $siteLangId); ?>">
                                                                    <span class="site-icon">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 14.8">
                                                                            <path d="M13.6,3A4.521,4.521,0,0,1,18,7.8c0,5.6-6,8.8-8,10-2-1.2-8-4.4-8-10A4.54,4.54,0,0,1,6.4,3,5.293,5.293,0,0,1,10,4.6,5.293,5.293,0,0,1,13.6,3Z" transform="translate(-2 -3)"></path>
                                                                        </svg>
                                                                    </span> <?php echo Labels::getLabel('LBL_Favorite', $siteLangId) ?>
                                                                </a>
                                                            </div>
                                                        <?php } else { ?>
                                                            <div class="panel-list__item">
                                                                <a href="javascript:void(0)" class="btn btn--icon btn--fav  <?php echo ($product['is_in_any_wishlist']) ? 'is-active' : ''; ?>" id="listDisplayDiv_<?php echo $product['selprod_id']; ?>" data-id="<?php echo $product['selprod_id']; ?>" onClick="viewWishList(<?php echo $product['selprod_id']; ?>, this, event);" title="<?php echo ($product['is_in_any_wishlist']) ? Labels::getLabel('LBL_Remove_product_from_your_wishlist', $siteLangId) : Labels::getLabel('LBL_Add_Product_to_your_wishlist', $siteLangId); ?>">
                                                                    <span class="site-icon">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 14.8">
                                                                            <path d="M13.6,3A4.521,4.521,0,0,1,18,7.8c0,5.6-6,8.8-8,10-2-1.2-8-4.4-8-10A4.54,4.54,0,0,1,6.4,3,5.293,5.293,0,0,1,10,4.6,5.293,5.293,0,0,1,13.6,3Z" transform="translate(-2 -3)"></path>
                                                                        </svg>
                                                                    </span><?php echo Labels::getLabel('LBL_Favorite', $siteLangId) ?>
                                                                </a>
                                                            </div>
                                                        <?php } ?>

                                                        <div class="panel-list__item">

                                                            <div class="social-share social-share--hovered">
                                                                <a href="#social-target-js" class="btn btn--icon btn--share trigger-js">
                                                                    <span class="site-icon">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 13 13.009">
                                                                            <path d="M1514.616,192.269a2.38,2.38,0,0,0-1.866.908l-4.058-2.058a2.1,2.1,0,0,0-.017-1.278l4.039-2.049a2.356,2.356,0,1,0-.487-1.421,2.331,2.331,0,0,0,.092.615l-4.056,2.059a2.368,2.368,0,1,0,.035,2.879l4.038,2.049a2.32,2.32,0,0,0-.109.667,2.389,2.389,0,1,0,2.388-2.371Z" transform="translate(-1504.006 -184.001)"></path>
                                                                        </svg>
                                                                    </span> <?php echo Labels::getLabel('Lbl_Share', $siteLangId); ?>
                                                                </a>
                                                                <div id="social-target-js" class="social-share__target social-share__target-js">
                                                                    <ul class="sharing-actions">
                                                                        <li class="social-facebook">
                                                                            <a class="st-custom-button" data-network="facebook" data-url="<?php echo CommonHelper::generateFullUrl('Products', 'view', array($product['selprod_id'])); ?>/">
                                                                                <i class="icn">
                                                                                    <svg class="svg" viewBox="0 0 430.113 430.114">
                                                                                        <path d="M158.081,83.3c0,10.839,0,59.218,0,59.218h-43.385v72.412h43.385v215.183h89.122V214.936h59.805   c0,0,5.601-34.721,8.316-72.685c-7.784,0-67.784,0-67.784,0s0-42.127,0-49.511c0-7.4,9.717-17.354,19.321-17.354   c9.586,0,29.818,0,48.557,0c0-9.859,0-43.924,0-75.385c-25.016,0-53.476,0-66.021,0C155.878-0.004,158.081,72.48,158.081,83.3z"></path>
                                                                                    </svg></i>
                                                                            </a>
                                                                        </li>
                                                                        <li class="social-twitter">
                                                                            <a class="st-custom-button" data-network="twitter">
                                                                                <i class="icn">
                                                                                    <svg class="svg" viewBox="0 0 512 512">
                                                                                        <path d="M512,97.248c-19.04,8.352-39.328,13.888-60.48,16.576c21.76-12.992,38.368-33.408,46.176-58.016    c-20.288,12.096-42.688,20.64-66.56,25.408C411.872,60.704,384.416,48,354.464,48c-58.112,0-104.896,47.168-104.896,104.992    c0,8.32,0.704,16.32,2.432,23.936c-87.264-4.256-164.48-46.08-216.352-109.792c-9.056,15.712-14.368,33.696-14.368,53.056    c0,36.352,18.72,68.576,46.624,87.232c-16.864-0.32-33.408-5.216-47.424-12.928c0,0.32,0,0.736,0,1.152    c0,51.008,36.384,93.376,84.096,103.136c-8.544,2.336-17.856,3.456-27.52,3.456c-6.72,0-13.504-0.384-19.872-1.792    c13.6,41.568,52.192,72.128,98.08,73.12c-35.712,27.936-81.056,44.768-130.144,44.768c-8.608,0-16.864-0.384-25.12-1.44    C46.496,446.88,101.6,464,161.024,464c193.152,0,298.752-160,298.752-298.688c0-4.64-0.16-9.12-0.384-13.568    C480.224,136.96,497.728,118.496,512,97.248z"></path>
                                                                                    </svg></i>
                                                                            </a>
                                                                        </li>
                                                                        <li class="social-pintrest">
                                                                            <a class="st-custom-button" data-network="pinterest">
                                                                                <i class="icn"><svg class="svg" viewBox="0 0 100.001 100.001">
                                                                                        <path d="M43.081,66.14c-2.626,13.767-5.833,26.966-15.333,33.861c-2.932-20.809,4.307-36.436,7.668-53.027   c-5.73-9.646,0.689-29.062,12.777-24.277c14.873,5.885-12.881,35.865,5.75,39.611c19.453,3.908,27.395-33.752,15.332-46   C51.847-1.376,18.542,15.905,22.638,41.224c0.996,6.191,7.391,8.068,2.555,16.611c-11.154-2.473-14.484-11.27-14.055-23   c0.69-19.197,17.25-32.639,33.86-34.498c21.006-2.352,40.721,7.711,43.443,27.471c3.066,22.303-9.48,46.459-31.943,44.721   C50.41,72.056,47.853,69.04,43.081,66.14z"></path>
                                                                                    </svg></i>
                                                                            </a>
                                                                        </li>
                                                                        <li class="social-email">
                                                                            <a class="st-custom-button" data-network="email">
                                                                                <i class="icn"><svg class="svg" viewBox="0 0 483.3 483.3">
                                                                                        <g>
                                                                                            <path d="M424.3,57.75H59.1c-32.6,0-59.1,26.5-59.1,59.1v249.6c0,32.6,26.5,59.1,59.1,59.1h365.1c32.6,0,59.1-26.5,59.1-59.1    v-249.5C483.4,84.35,456.9,57.75,424.3,57.75z M456.4,366.45c0,17.7-14.4,32.1-32.1,32.1H59.1c-17.7,0-32.1-14.4-32.1-32.1v-249.5    c0-17.7,14.4-32.1,32.1-32.1h365.1c17.7,0,32.1,14.4,32.1,32.1v249.5H456.4z"></path>
                                                                                            <path d="M304.8,238.55l118.2-106c5.5-5,6-13.5,1-19.1c-5-5.5-13.5-6-19.1-1l-163,146.3l-31.8-28.4c-0.1-0.1-0.2-0.2-0.2-0.3    c-0.7-0.7-1.4-1.3-2.2-1.9L78.3,112.35c-5.6-5-14.1-4.5-19.1,1.1c-5,5.6-4.5,14.1,1.1,19.1l119.6,106.9L60.8,350.95    c-5.4,5.1-5.7,13.6-0.6,19.1c2.7,2.8,6.3,4.3,9.9,4.3c3.3,0,6.6-1.2,9.2-3.6l120.9-113.1l32.8,29.3c2.6,2.3,5.8,3.4,9,3.4    c3.2,0,6.5-1.2,9-3.5l33.7-30.2l120.2,114.2c2.6,2.5,6,3.7,9.3,3.7c3.6,0,7.1-1.4,9.8-4.2c5.1-5.4,4.9-14-0.5-19.1L304.8,238.55z"></path>
                                                                                        </g>
                                                                                    </svg></i>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- ] -->

                                                    <?php if (CommonHelper::isDisplayPrice($product)) { ?>
                                                        <div class="panel-price">
                                                            <span class="panel-price__standard">
                                                                <span class="panel-price__main"><?php echo CommonHelper::getCurrencyCode() . CommonHelper::displayMoneyFormat($product['selprod_price']); ?></span>
                                                            </span>
                                                            <span class="panel-price__standard">
                                                                <span>
                                                                    <?php
                                                                    $usdtCoinAmount = CryptoPriceConverter::convertToUsdtCoin($usdtCoinPrice, $product['selprod_price']);
                                                                    if ($usdtCoinAmount > 0) {
                                                                        echo Labels::getLabel('Lbl_USDT_COINS', $siteLangId) . ': ' . $usdtCoinAmount;
                                                                    }
                                                                    ?>
                                                                </span>                                        
                                                            </span>
                                                        </div>
                                                    <?php } ?>

                                                    <div class="panel-options">
                                                        <!-- [ OPTION 7  =========== -->
                                                        <div class="options-list">
                                                            <div class="options-list__trigger"><?php
                                                                $yesOrNo = AppConstants::getYesNoArr($siteLangId);
                                                                echo Labels::getLabel('LBL_Shipping_Required', $siteLangId);
                                                                ?></div>
                                                            <div class="options-list__target">
                                                                <div class="hifen-list"> <?php echo $yesOrNo[$product['selprod_is_shipping_required']]; ?></div>
                                                            </div>
                                                        </div>
                                                        <div class="options-list">
                                                            <div class="options-list__trigger"><?php echo Labels::getLabel('LBL_Document_Required', $siteLangId); ?></div>
                                                            <div class="options-list__target">
                                                                <div class="hifen-list"> <?php echo $yesOrNo[$product['selprod_document_required']]; ?></div>
                                                            </div>
                                                        </div>
                                                        <!-- ] -->
                                                        <!-- [ OPTION 8  =========== -->
                                                        <div class="options-list">
                                                            <div class="options-list__trigger"><?php echo Labels::getLabel('Lbl_Payments', $siteLangId); ?></div>
                                                            <div class="options-list__target">

                                                                <div class="pay-cards">
                                                                    <img class="border" src="<?php echo CommonHelper::generateFullUrl(); ?>/public/images/banktransfer.png" alt="Bank Transfer" title="Bank Transfer">
                                                                        <img class="border" src="<?php echo CommonHelper::generateFullUrl(); ?>/public/images/payment-3.png" alt="Paypal" title="Paypal">
                                                                            <img class="border" src="<?php echo CommonHelper::generateFullUrl(); ?>/public/images/payment-2.png" alt="Stripe" title="Stripe">
                                                                                </div>

                                                                                </div>
                                                                                </div>
                                                                                <!-- ] -->

                                                                                <!-- [ OPTION 9  =========== -->
                                                                                <?php include(CONF_THEME_PATH . '_partial/product/shipping-rates.php'); ?>
                                                                                <!-- ] -->
                                                                                </div>
                                                                                </div>
                                                                                </div>
                                                                                </div>
                                                                                <!-- ] -->

                                                                                <!-- [ PANEL RIGHT =========== -->
                                                                                <div class="site-panel__small site-panel--second">


                                                                                    <!-- [ PANEL BOX BUYING FORM =========== -->
                                                                                    <div class="site-panel__box-sticky">
                                                                                        <div class="panel-box mb-4 panel-box--buying">
                                                                                            <div class="buying-selection buying-sticky-js">
                                                                                                <div class="btns-selection">
                                                                                                    <div class="btns-selection__group text-center">
                                                                                                        <small class="small-label"><?php echo Labels::getLabel('Lbl_get_a_quote_for_this_service', $siteLangId); ?></small>
                                                                                                        <a onclick="rfqForService('<?php echo $product["selprod_id"]; ?>')" href="javascript:void(0);" class="btn btn--brand btn--block"><?php echo Labels::getLabel('LBL_Request_for_quote', $siteLangId); ?></a>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>

                                                                                            <!-- ] -->

                                                                                        </div>
                                                                                        <!-- ] -->

                                                                                        <!-- [ PANEL BOX SELLER DETAILS =========== -->
                                                                                        <div class="panel-box mb-4 panel-box--seller">

                                                                                            <div class="seller-connect">

                                                                                                <!-- [ SELLER PROFILE =========== -->
                                                                                                <div class="seller-portlet">
                                                                                                    <div class="seller-portlet__head">
                                                                                                        <div class="seller-portlet__logo"><img src="<?php echo CommonHelper::generateFileUrl('Image', 'shopLogo', array($shop['shop_id'], $siteLangId, 'SMALL')); ?>" alt="<?php echo $shop['shop_name']; ?>"></div>
                                                                                                        <div class="seller-portlet__info">
                                                                                                            <h6><a href="<?php echo CommonHelper::generateUrl('shops', 'View', array($shop['shop_id'])); ?>"> <?php echo $shop['shop_name']; ?></a></h6>

                                                                                                            <div class="seller-portlet__details">
                                                                                                                <span class="seller-location"><?php
                                                                                                                    if ($shop['shop_state_name']) {
                                                                                                                        echo $shop['shop_state_name'] . ', ';
                                                                                                                    }
                                                                                                                    ?> <?php
                                                                                                                    if ($shop['shop_country_name']) {
                                                                                                                        echo $shop['shop_country_name'] . ', ';
                                                                                                                    }
                                                                                                                    ?></span>
                                                                                                                <?php if (0 < FatApp::getConfig("CONF_ALLOW_REVIEWS", FatUtility::VAR_INT, 0)) { ?>
                                                                                                                    <div class="seller-ratings">
                                                                                                                        <div class="ratings">
                                                                                                                            <span class="ratings__star site-icon site-icon--small">
                                                                                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 15.216">
                                                                                                                                    <path d="M8.587,12.949,3.643,15.716l1.1-5.557L.587,6.312l5.627-.667L8.587.5,10.96,5.645l5.627.667-4.16,3.847,1.1,5.557Z" transform="translate(-0.587 -0.5)" fill="#f59f1f"></path>
                                                                                                                                </svg>
                                                                                                                            </span>
                                                                                                                            <span class="ratings__value"><?php echo round($shop_rating, 1); ?></span>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                <?php } ?>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                    </div>
                                                                                                    <div class="seller-portlet__body">
                                                                                                        <?php if ($subscription_package_id > 0) { ?>
                                                                                                            <div class="seller-badges">

                                                                                                                <?php if ((isset($subscription_package_id) && $subscription_package_id == SellerPackages::GOLD_PACKAGE) && $shop['seller_verified'] == 1) { ?>
                                                                                                                    <div class="seller-badges__grid">
                                                                                                                        <div class="badge-item">
                                                                                                                            <span class="badge-item__media"><img src="<?php echo CommonHelper::generateFullUrl(); ?>images/green-tick.svg" alt=""></span>
                                                                                                                            <span class="badge-item__label"><?php echo Labels::getLabel('LBL_TrustSEAL_Verified', $siteLangId); ?></span>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                <?php } ?>
                                                                                                                <?php if (FatApp::getConfig('CONF_ENABLE_SELLER_SUBSCRIPTION_MODULE', FatUtility::VAR_INT, 0)) { ?>
                                                                                                                    <?php if ($subscription_package_id == SellerPackages::SILVER_PACKAGE) { ?>
                                                                                                                        <div class="seller-badges__grid">
                                                                                                                            <div class="badge-item">
                                                                                                                                <span class="badge-item__media"><img class="gray-scale" src="<?php echo CONF_WEBROOT_URL; ?>images/dollar.png" alt=""></span>
                                                                                                                                <span class="badge-item__label"><?php echo $subscription_package; ?></span>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    <?php } elseif ($subscription_package_id == SellerPackages::GOLD_PACKAGE) { ?>
                                                                                                                        <div class="seller-badges__grid">
                                                                                                                            <div class="badge-item">
                                                                                                                                <span class="badge-item__media"><img src="<?php echo CONF_WEBROOT_URL; ?>images/dollar.png"></span>
                                                                                                                                <span class="badge-item__label"><?php echo $subscription_package; ?></span>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    <?php } else { ?>
                                                                                                                        <div class="seller-badges__grid">
                                                                                                                            <div class="badge-item">
                                                                                                                                <span class="badge-item__label"><?php echo $subscription_package; ?></span>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                        <?php
                                                                                                                    }
                                                                                                                }
                                                                                                                if ($shop['is_founding_member'] == 1) {
                                                                                                                    ?>
                                                                                                                    <div class="seller-badges__grid">
                                                                                                                        <div class="badge-item">
                                                                                                                            <span class="badge-item__media"> <img src="<?php echo CONF_WEBROOT_URL; ?>images/crown.png"></span>
                                                                                                                            <span class="badge-item__label"><?php echo Labels::getLabel('LBL_Founding_Member', $siteLangId); ?></span>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                <?php } ?>

                                                                                                            </div>
                                                                                                        <?php } ?>

                                                                                                        <div class="seller-stats">
                                                                                                            <?php if ($sellerStats['responseTime']) { ?>
                                                                                                                <div class="seller-stats__item">
                                                                                                                    <small><?php echo Labels::getLabel('LBL_Response_Time', $siteLangId); ?></small>
                                                                                                                    <h6>&gt; <?php echo $sellerStats['responseTime']; ?></h6>
                                                                                                                </div>
                                                                                                                <?php
                                                                                                            }
                                                                                                            if ($sellerStats['deliveryRate']) {
                                                                                                                ?>
                                                                                                                <div class="seller-stats__item">
                                                                                                                    <small><?php echo Labels::getLabel('LBL_On-time_delivery_rate', $siteLangId); ?></small>
                                                                                                                    <h6><?php echo $sellerStats['deliveryRate']; ?>%</h6>
                                                                                                                </div>
                                                                                                            <?php } ?>
                                                                                                        </div>

                                                                                                        <div class="btns-selection mt-3">
                                                                                                            <div class="btns-selection__group text-center">
                                                                                                                <small class="small-label"><?php echo Labels::getLabel('Lbl_Ask_for_more_details_from_the_seller', $siteLangId); ?></small>
                                                                                                                <a onClick="contactWithSeller(<?php echo $shop['shop_id']; ?>, <?php echo $product['selprod_id']; ?>);" href="javascript:void(0);" class="btn btn--bordered-brand d-flex align-items-center justify-content-center">
                                                                                                                    <span class="site-icon site-icon--small mr-2">
                                                                                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 14.4">
                                                                                                                            <path d="M2.8,3H17.2a.8.8,0,0,1,.8.8V16.6a.8.8,0,0,1-.8.8H2.8a.8.8,0,0,1-.8-.8V3.8A.8.8,0,0,1,2.8,3Zm7.248,6.946L4.918,5.59,3.882,6.81l6.176,5.244,6.065-5.248L15.077,5.6,10.049,9.946Z" transform="translate(-2 -3)"></path>
                                                                                                                        </svg>
                                                                                                                    </span>
                                                                                                                    <span> <?php echo Labels::getLabel('Lbl_Contact_Seller', $siteLangId); ?></span>

                                                                                                                </a>
                                                                                                            </div>
                                                                                                        </div>


                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <!-- ] -->

                                                                                        </div>

                                                                                    </div>
                                                                                    <!-- ] -->

                                                                                </div>



                                                                                <div class="site-panel__large site-panel--third">
                                                                                    <div class="site-content">

                                                                                        <nav class="nav-detail horizontal-jump-nav-js">
                                                                                            <ul>
                                                                                                <?php if ($product['selprod_features'] != '') { ?>
                                                                                                    <li><a class="scrolls is-active" href="#description"><?php echo Labels::getLabel('LBL_Description', $siteLangId); ?> </a></li>
                                                                                                <?php } ?>
                                                                                                <li><a class="scrolls" href="#seller-profile"><?php echo Labels::getLabel('LBL_Seller_Profile', $siteLangId); ?> </a></li>
                                                                                            </ul>
                                                                                        </nav>


                                                                                        <div class="site-content__container">

                                                                                            <!--[ DESCRITION-->
                                                                                            <?php if ($product['selprod_features'] != '') { ?>
                                                                                                <div id="description" class="panel-row cms">
                                                                                                    <h3><?php echo Labels::getLabel('LBL_Description', $siteLangId); ?></h3>
                                                                                                    <p><?php echo CommonHelper::renderHtml(str_replace('col-', 'noclass-', $product['selprod_features'])); ?></p>
                                                                                                </div>
                                                                                            <?php } ?>
                                                                                            <!--]-->

                                                                                            <div id="seller-profile" class="panel-row">
                                                                                                <div class="cms">
                                                                                                    <h3><?php echo Labels::getLabel('LBL_Seller_Profile', $siteLangId); ?></h3>
                                                                                                </div>
                                                                                                <?php
                                                                                                $shop['subscription_package_id'] = $subscription_package_id;
                                                                                                $shop['selprod_id'] = $product['selprod_id'];
                                                                                                $this->includeTemplate('/shops/seller-profile.php', array('isProductDetail' => true, 'shop_rating' => $shop_rating, 'shop' => $shop, 'siteLangId' => $siteLangId, 'faqs' => $faqs, 'sellerProfileData' => $sellerProfileData, 'countryCode' => $product['seller_country'], 'sellerTypeArr' => $sellerTypeArr, 'shopDocuments' => $shopDocuments), false);
                                                                                                ?>
                                                                                            </div>
                                                                                            <!--]-->

                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                </div>
                                                                                </div>
                                                                                </section>

                                                                                <?php if (isset($banners['Product_Detail_Page_Banner']) && $banners['Product_Detail_Page_Banner']['blocation_active'] && count($banners['Product_Detail_Page_Banner']['banners'])) { ?>
                                                                                    <section class="section">
                                                                                        <div class="container">
                                                                                            <div class="row justify-content-center">


                                                                                                <?php
                                                                                                foreach ($banners['Product_Detail_Page_Banner']['banners'] as $val) {
                                                                                                    $desktop_url = '';
                                                                                                    $tablet_url = '';
                                                                                                    $mobile_url = '';
                                                                                                    if (!AttachedFile::getMultipleAttachments(AttachedFile::FILETYPE_BANNER, $val['banner_id'], 0, $siteLangId)) {
                                                                                                        continue;
                                                                                                    } else {
                                                                                                        $slideArr = AttachedFile::getMultipleAttachments(AttachedFile::FILETYPE_BANNER, $val['banner_id'], 0, $siteLangId);
                                                                                                        foreach ($slideArr as $slideScreen) {
                                                                                                            $mobile_url = CommonHelper::generateFileUrl('Banner', 'productDetailPageBanner', array($val['banner_id'], $siteLangId, AppConstants::SCREEN_MOBILE)) . ",";
                                                                                                            $tablet_url = CommonHelper::generateFileUrl('Banner', 'productDetailPageBanner', array($val['banner_id'], $siteLangId, AppConstants::SCREEN_IPAD)) . ",";
                                                                                                            $desktop_url = CommonHelper::generateFileUrl('Banner', 'productDetailPageBanner', array($val['banner_id'], $siteLangId, AppConstants::SCREEN_DESKTOP)) . ",";
                                                                                                        }
                                                                                                    }
                                                                                                    ?>


                                                                                                    <div class="col-md-6">
                                                                                                        <div class="banner-ppc 1">
                                                                                                            <a href="<?php echo CommonHelper::generateFileUrl('Banner', 'url', array($val['banner_id'])); ?>" target="<?php echo $val['banner_target']; ?>" title="<?php echo $val['banner_title']; ?>">

                                                                                                                <picture>
                                                                                                                    <source data-aspect-ratio="4:3" srcset="<?php echo $mobile_url; ?>" media="(max-width: 767px)">
                                                                                                                        <source data-aspect-ratio="4:3" srcset="<?php echo $tablet_url; ?>" media="(max-width: 1024px)">
                                                                                                                            <source data-aspect-ratio="4:1" srcset="<?php echo $desktop_url; ?>">
                                                                                                                                <img data-aspect-ratio="4:1" srcset="<?php echo $desktop_url; ?>" alt="">
                                                                                                                                    </picture>

                                                                                                                                    </a>
                                                                                                                                    </div>
                                                                                                                                    </div>
                                                                                                                                <?php } ?>


                                                                                                                                </div>
                                                                                                                                </div>
                                                                                                                                <?php
                                                                                                                                if (isset($val['banner_record_id']) && $val['banner_record_id'] > 0 && $val['banner_type'] == Banner::TYPE_PPC) {
                                                                                                                                    Promotion::updateImpressionData($val['banner_record_id']);
                                                                                                                                }
                                                                                                                                ?>
                                                                                                                                </section>
                                                                                                                            <?php } ?>

                                                                                                                            <!-- Don't remove scrollUpTo-js span -->
                                                                                                                            <span id="scrollUpTo-js"></span>
                                                                                                                            <!-- ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^ -->




                                                                                                                            <div id="recentlyViewedProductsDiv"></div>

                                                                                                                            </div>
                                                                                                                            <script type="text/javascript">
                                                                                                                                var mainSelprodId = <?php echo $product['selprod_id']; ?>;
                                                                                                                                var layout = '<?php echo CommonHelper::getLayoutDirection(); ?>';

                                                                                                                                $("document").ready(function () {
                                                                                                                                    recentlyViewedProducts(<?php echo $product['selprod_id']; ?>);
                                                                                                                                    /*zheight = $(window).height() - 180; */
                                                                                                                                    zwidth = $(window).width() / 3 - 15;

                                                                                                                                    if (layout == 'rtl') {
                                                                                                                                        $('.xzoom, .xzoom-gallery').xzoom({
                                                                                                                                            zoomWidth: zwidth,
                                                                                                                                            /*zoomHeight: zheight,*/
                                                                                                                                            title: true,
                                                                                                                                            tint: '#333',
                                                                                                                                            position: 'left'
                                                                                                                                        });
                                                                                                                                    } else {
                                                                                                                                        $('.xzoom, .xzoom-gallery').xzoom({
                                                                                                                                            zoomWidth: zwidth,
                                                                                                                                            /*zoomHeight: zheight,*/
                                                                                                                                            title: true,
                                                                                                                                            tint: '#333',
                                                                                                                                            Xoffset: 2
                                                                                                                                        });
                                                                                                                                    }

                                                                                                                                    window.setInterval(function () {
                                                                                                                                        var scrollPos = $(window).scrollTop();
                                                                                                                                        if (scrollPos > 0) {
                                                                                                                                            setProductWeightage('<?php echo $product['selprod_code']; ?>');
                                                                                                                                        }
                                                                                                                                    }, 5000);

                                                                                                                                });

<?php /* if( isset($banners['Product_Detail_Page_Banner']) && $banners['Product_Detail_Page_Banner']['blocation_active'] && count($banners['Product_Detail_Page_Banner']['banners']) ) { ?>
  $(function() {
  if ($(window).width() > 1050) {
  $(window).scroll(sticky_relocate);
  sticky_relocate();
  }
  });
  <?php } */ ?>
                                                                                                                            </script>
                                                                                                                            <script>
                                                                                                                                $(document).ready(function () {
                                                                                                                                    /* [ HIDE SHOW PAYMENT ICONS ON HOVER */
                                                                                                                                    $('.payment-icon--js').on('mouseover', function () {
                                                                                                                                        //$('.on-hover-active').hide();
                                                                                                                                        $(this).find('.on-hover-active').addClass('show-payment-icon');
                                                                                                                                    });
                                                                                                                                    $('.payment-icon--js').on('mouseout', function () {
                                                                                                                                        //$('.on-hover-active').hide();
                                                                                                                                        $(this).find('.on-hover-active').removeClass('show-payment-icon');
                                                                                                                                    });
                                                                                                                                    /* ] */
                                                                                                                                    $("#btnAddToCart").addClass("quickView");
                                                                                                                                    $('#slider-for').slick(getSlickGallerySettings(false));
                                                                                                                                    //  $('#slider-nav').slick(getSlickGallerySettings(true, '<?php echo CommonHelper::getLayoutDirection(); ?>'));

                                                                                                                                    /* for toggling of tab/list view[ */
                                                                                                                                    $('.list-js').hide();
                                                                                                                                    $('.view--link-js').on('click', function (e) {
                                                                                                                                        $('.view--link-js').removeClass("btn--active");
                                                                                                                                        $(this).addClass("btn--active");
                                                                                                                                        if ($(this).hasClass('list')) {
                                                                                                                                            $('.tab-js').hide();
                                                                                                                                            $('.list-js').show();
                                                                                                                                        } else if ($(this).hasClass('tab')) {
                                                                                                                                            $('.list-js').hide();
                                                                                                                                            $('.tab-js').show();
                                                                                                                                        }
                                                                                                                                    });
                                                                                                                                    /* ] */

                                                                                                                                    $(".nav-scroll-js").click(function (event) {
                                                                                                                                        event.preventDefault();
                                                                                                                                        var full_url = this.href;
                                                                                                                                        var parts = full_url.split("#");
                                                                                                                                        var trgt = parts[1];
                                                                                                                                        /* var target_offset = $("#" + trgt).offset();
                                                                                                                                         
                                                                                                                                         var target_top = target_offset.top - $('#header').height();
                                                                                                                                         $('html, body').animate({
                                                                                                                                         scrollTop: target_top
                                                                                                                                         }, 800); */
                                                                                                                                        $('html, body').animate({
                                                                                                                                            scrollTop: parseInt($("#" + trgt).position().top) + parseInt($("#scrollUpTo-js").position().top)
                                                                                                                                        }, 800);

                                                                                                                                    });
                                                                                                                                    $('.nav-detail-js li a').click(function () {
                                                                                                                                        $('.nav-detail-js li a').removeClass('is-active');
                                                                                                                                        $(this).addClass('is-active');
                                                                                                                                    });

                                                                                                                                    var headerHeight = $("#header").height();
                                                                                                                                    var subHeaderHeight = $("#header .last-bar").height();
                                                                                                                                    headerHeight = headerHeight - subHeaderHeight - 5;
                                                                                                                                    $(".nav-detail-js").css('top', headerHeight);

                                                                                                                                });



                                                                                                                                /* FOR PRODUCT SLIDESHOW */
                                                                                                                                $('.slideshow-controls-js').slick({
                                                                                                                                    slidesToShow: 4,
                                                                                                                                    slidesToScroll: 1,
                                                                                                                                    infinite: false,
                                                                                                                                    arrows: true,

                                                                                                                                    prevArrow: '<a data-role="none" class="slick-prev" aria-label="previous"><span></span></a>',
                                                                                                                                    nextArrow: '<a data-role="none" class="slick-next" aria-label="next"><span></span></a>',
                                                                                                                                    responsive: [

                                                                                                                                        {
                                                                                                                                            breakpoint: 1199,
                                                                                                                                            settings: {
                                                                                                                                                slidesToShow: 3,
                                                                                                                                            }
                                                                                                                                        }, {
                                                                                                                                            breakpoint: 1023,
                                                                                                                                            settings: {
                                                                                                                                                slidesToShow: 6,
                                                                                                                                            }
                                                                                                                                        }, {
                                                                                                                                            breakpoint: 767,
                                                                                                                                            settings: {
                                                                                                                                                slidesToShow: 4,
                                                                                                                                            }
                                                                                                                                        }


                                                                                                                                    ]
                                                                                                                                });




                                                                                                                                $(".selection-trigger-js").click(function () {
                                                                                                                                    $(this).toggleClass("is-active");
                                                                                                                                    $(".selection-target-js").slideToggle();
                                                                                                                                });
                                                                                                                            </script>
                                                                                                                            <script>
                                                                                                                                $(document).ready(function () {
                                                                                                                                    var stopVideo = function (player) {
                                                                                                                                        var vidSrc = $(player).prop('src');
                                                                                                                                        $(player).prop('src', ''); // to force it to pause
                                                                                                                                        $(player).prop('src', vidSrc);
                                                                                                                                    };

                                                                                                                                    $('.product-video-thum--js').on('click', function (e) {
                                                                                                                                        e.preventDefault();
                                                                                                                                        $('.product-gallery--js').hide();
                                                                                                                                        $('.product-video--js').show();
                                                                                                                                    });
<?php if (!empty($youtube_embed_code)) { ?>
                                                                                                                                        $('.product-thumb--js').on('click', function (e) {
                                                                                                                                            stopVideo('#product-video');
                                                                                                                                            $('.product-gallery--js').show();
                                                                                                                                            $('.product-video--js').hide();
                                                                                                                                        })
<?php } ?>
                                                                                                                                })
                                                                                                                            </script>
                                                                                                                            <style>
                                                                                                                                .slick-track {
                                                                                                                                    margin-left: 0px;
                                                                                                                                }

                                                                                                                                .w-inh {
                                                                                                                                    width: inherit;
                                                                                                                                }

                                                                                                                                .detail-page .product-labels {
                                                                                                                                    position: initial;
                                                                                                                                }
                                                                                                                            </style>
                                                                                                                            <!--Here is the facebook OG for this product  -->
                                                                                                                            <?php echo $this->includeTemplate('_partial/shareThisScript.php'); ?>