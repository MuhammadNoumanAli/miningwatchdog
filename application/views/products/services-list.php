<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$packageMemberLabels = SellerPackages::getPackageMemberLabels($siteLangId);
if ($products) {
    $showActionBtns = !empty($showActionBtns) ? $showActionBtns : false;
    $isWishList = isset($isWishList) ? $isWishList : 0;
    $showAddToFavorite = false;

    foreach ($products as $product) { //echo '<pre>';print_r($product); die;
        $product['selprod_type'] = SellerProduct::PRODUCT_TYPE_SERVICE;
        $product['product_id'] = $product['selprod_id'];
        $product['product_updated_on'] = $product['selprod_updated_on'];
        $product['product_name'] = $product['selprod_title'];
        $productUrl = CommonHelper::generateUrl('Products', 'View', array($product['selprod_id']));
        $product['theprice'] = $product['selprod_price'];
		$product['from_listing'] = true;
		$product['is_service_listing'] = true;
?>
        <div class="product-list__item">
            <!--product tile-->

            <div class="product-card product-card--hovered">
                <?php include(CONF_THEME_PATH . '_partial/collection/product-card.php'); ?>

            </div>

            <!--/product tile-->
        </div> <?php
            }

            $searchFunction = 'goToProductListingSearchPage';
            if (isset($pagingFunc)) {
                $searchFunction = $pagingFunc;
            }

            $postedData['page'] = (isset($page)) ? $page : 1;
            $postedData['recordDisplayCount'] = $recordCount;
            echo FatUtility::createHiddenFormFromData($postedData, array('name' => 'frmProductSearchPaging', 'id' => 'frmProductSearchPaging'));
            $pagingArr = array('pageCount' => $pageCount, 'page' => $postedData['page'], 'recordCount' => $recordCount, 'callBackJsFunc' => $searchFunction);
            $this->includeTemplate('_partial/pagination.php', $pagingArr, false);
        } else {
            $arr['recordDisplayCount'] = $recordCount;
            echo FatUtility::createHiddenFormFromData($arr, array('name' => 'frmProductSearchPaging', 'id' => 'frmProductSearchPaging'));
            $message = Labels::getLabel('LBL_No_Records_Found', $siteLangId);
            $this->includeTemplate('_partial/no-record-found.php', array('siteLangId' => $siteLangId, 'message' => $message));
        }
