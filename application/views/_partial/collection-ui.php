<?php
$showActionBtns = !empty($showActionBtns) ? $showActionBtns : false;
$isWishList = isset($isWishList) ? $isWishList : 0;
$staticCollectionClass = '';
if ($controllerName = 'Products' && isset($action) && $action == 'view') {
    $staticCollectionClass = 'static--collection';
}
$isSmallThumb = isset($smallThumb) && $smallThumb;
?> <?php
    if (!isset($showAddToFavorite)) {
        $showAddToFavorite = true;
        if (UserAuthentication::isUserLogged() && (!User::isBuyer())) {
            $showAddToFavorite = false;
        }
    }

    if ($showAddToFavorite) {
    ?>

    <?php if (true == $showActionBtns) { ?>
        <div class="favourite-wrapper">
            <div class="actions-wishlist">
                <ul>
                    <?php
                    if ($product['is_buy_now'] == AppConstants::YES && $product['in_stock'] && time() >= strtotime($product['selprod_available_from'])) {
                    ?>
                        <li>
                            <label class="checkbox wlch">
                                <input type="checkbox" name='selprod_id[]' class="selectItem--js" value="<?php echo $product['selprod_id']; ?>" />
                                <i class="input-helper"></i>
                            </label>
                        </li>
                        <li>
                            <a onClick="addToCart($(this), event, <?php echo $isWishList; ?>);" href="javascript:void(0)" class="" title="<?php echo Labels::getLabel('LBL_Move_to_cart', $siteLangId); ?>" data-id='<?php echo $product['selprod_id']; ?>'><i class="fa fa-shopping-cart"></i></a>
                        </li>
                    <?php } ?>

                    <?php /* <li>
                        <a href="javascript:void(0)" onclick="RequestForQuote('<?php echo $product["selprod_id"]; ?>')" title="<?php echo Labels::getLabel('LBL_Request_for_quote', $siteLangId); ?>"><i class="fa fa-paper-plane"></i></a>
                    </li>  */ ?>

                    <li>
                        <?php if (FatApp::getConfig('CONF_ADD_FAVORITES_TO_WISHLIST', FatUtility::VAR_INT, 1) == AppConstants::YES) { ?>
                            <a title='<?php echo Labels::getLabel('LBL_Move_to_trash', $siteLangId); ?>' onclick="removeFromWishlist(<?php echo $product['selprod_id']; ?>, <?php echo $product['uwlp_uwlist_id']; ?>, event);" href="javascript:void(0)" class="">
                                <i class="fa fa-trash"></i>
                            </a>
                        <?php } else { ?>
                            <a title='<?php echo Labels::getLabel('LBL_Move_to_trash', $siteLangId); ?>' href="javascript:void(0)" onclick="removeFromFavorite(<?php echo $product['selprod_id']; ?>, 'searchFavouriteListItems');" data-id="<?php echo $product['selprod_id']; ?>">
                                <i class="fa fa-trash"></i>
                            </a>
                        <?php } ?>
                    </li>
                </ul>
            </div>
        </div>
        <?php
        } else {
            if (!$isSmallThumb) {
                if (FatApp::getConfig('CONF_ADD_FAVORITES_TO_WISHLIST', FatUtility::VAR_INT, 1) == AppConstants::NO) {
                    $jsFunc = 0 < $product['ufp_id'] ? 'removeFromFavorite(' . $product['selprod_id'] . ')' : 'markAsFavorite(' . $product['selprod_id'] . ')';
        ?>
                <div class="product-labels">
                    <span class="d-flex align-items-center">
                        <?php if ($product['selprod_type'] == SellerProduct::PRODUCT_TYPE_SERVICE) { ?>
                            <span class="badge"><?php echo Labels::getLabel("LBL_Service", $siteLangId); ?></span>
                        <?php } ?>
                        <?php
                        if ($product['in_stock'] == 0) { ?>
                            <span class="badge sold-out"><?php echo Labels::getLabel('LBL_SOLD_OUT', $siteLangId); ?></span>
                        <?php  } ?>
                    </span>

                    <a href="javascript:void(0)" class="product-wishlist <?php echo ($product['ufp_id']) ? 'is-active' : ''; ?>" onclick="<?php echo $jsFunc; ?>" data-id="<?php echo $product['selprod_id']; ?>"" title=" <?php echo ($product['ufp_id']) ? Labels::getLabel('LBL_Remove_product_from_favourite_list', $siteLangId) : Labels::getLabel('LBL_Add_Product_to_favourite_list', $siteLangId); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 14.8">
                            <path d="M13.6,3A4.521,4.521,0,0,1,18,7.8c0,5.6-6,8.8-8,10-2-1.2-8-4.4-8-10A4.54,4.54,0,0,1,6.4,3,5.293,5.293,0,0,1,10,4.6,5.293,5.293,0,0,1,13.6,3Z" transform="translate(-2 -3)" />
                        </svg>
                    </a>
                </div>
            <?php } else { ?>
                <div class="product-labels wishListLink-Js">
                    <span class="d-flex align-items-center">
                        <?php if ($product['selprod_type'] == SellerProduct::PRODUCT_TYPE_SERVICE) { ?>
                            <span class="badge"><?php echo Labels::getLabel("LBL_Service", $siteLangId); ?></span>
                        <?php } ?>
                        <?php
                        if (isset($product['smallui']) && $product['smallui'] == true && $product['in_stock'] == 0) { ?>
                            <span class="badge sold-out"><?php echo Labels::getLabel('LBL_SOLD_OUT', $siteLangId); ?></span>
                        <?php  } ?>
                    </span>

                    <a href="javascript:void(0)" class="product-wishlist <?php echo ($product['is_in_any_wishlist']) ? 'is-active' : ''; ?>" id="listDisplayDiv_<?php echo $product['selprod_id']; ?>" data-id="<?php echo $product['selprod_id']; ?>" onClick="viewWishList(<?php echo $product['selprod_id']; ?>, this, event);" title="<?php echo ($product['is_in_any_wishlist']) ? Labels::getLabel('LBL_Remove_product_from_your_wishlist', $siteLangId) : Labels::getLabel('LBL_Add_Product_to_your_wishlist', $siteLangId); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 14.8">
                            <path d="M13.6,3A4.521,4.521,0,0,1,18,7.8c0,5.6-6,8.8-8,10-2-1.2-8-4.4-8-10A4.54,4.54,0,0,1,6.4,3,5.293,5.293,0,0,1,10,4.6,5.293,5.293,0,0,1,13.6,3Z" transform="translate(-2 -3)" />
                        </svg>
                    </a>
                </div>
<?php
                }
            }
        }
    }
?>

<?php

if (isset($product['vsmallui']) && !empty($product['vsmallui'])) { ?>

    <div class="product-labels">
        <span class="align-items-center">
            <?php if ($product['selprod_type'] == SellerProduct::PRODUCT_TYPE_SERVICE) { ?>
                <span class="badge"><?php echo Labels::getLabel("LBL_Service", $siteLangId); ?></span>
            <?php } ?>
            <?php
            if (isset($product['smallui']) && $product['smallui'] == true && $product['in_stock'] == 0) { ?>
                <span class="badge sold-out"><?php echo Labels::getLabel('LBL_SOLD_OUT', $siteLangId); ?></span>
            <?php  } ?>
        </span>
    </div>
<?php } ?>
<style>
    .wlch {
        line-height: 45px;
    }
</style>