<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$displayPrice = Product::isDisplayPriceByAdmin();
if ($shop_id > 0) {
    $shopData = Shop::getAttributesById($shop_id, ['shop_is_buy_now', 'shop_hide_price_for_guests', 'shop_hide_price_for_loginusers']);
    $displayPrice = CommonHelper::isDisplayPrice($shopData);
}
$currencySymbolLeft = isset($currencySymbolLeft) ? $currencySymbolLeft : CommonHelper::getCurrencySymbolLeft();
$currencySymbolRight = isset($currencySymbolRight) ? $currencySymbolRight : CommonHelper::getCurrencySymbolRight();
$catCodeArr = array();

if (isset($prodcat_code)) {
    $currentCategoryCode = substr($prodcat_code, 0, -1);
    $catCodeArr = explode("_", $currentCategoryCode);
    array_walk($catCodeArr, function (&$n) {
        $n = FatUtility::int($n);
    });
}


if ($shopCatFilters) {
    /*     $searchFrm->setFormTagAttribute('onSubmit', 'searchProducts(this); return(false);');
    $keywordFld = $searchFrm->getField('keyword');
    $keywordFld->addFieldTagAttribute('placeholder', Labels::getLabel('LBL_Shop_Search', $siteLangId));
    $keywordFld->htmlAfterField = '<input name="btnSrchSubmit" value="" type="submit" class="input-submit">'; */
    /* $keywordFld = $frmProductSearch->getField('keyword');
      $keywordFld->overrideFldType("hidden"); */
?>
    <div class="product-search">
        <?php
        /* echo $searchFrm->getFormTag();
        $fld = $searchFrm->getField('keyword');
        $fld->addFieldTagAttribute("class", "input-field nofocus");
        echo $searchFrm->getFieldHTML('keyword');
        echo $searchFrm->getFieldHTML('shop_id');
        echo $searchFrm->getFieldHTML('join_price');
        echo '</form>';
        echo $searchFrm->getExternalJS(); */
        ?>
    </div>
<?php }
?>
<!--Filters[ -->
<?php $priceFilterExist = false;
if ($displayPrice && (isset($priceArr) && $priceArr)) {
    $priceFilterExist = true;
} ?>
<div class="filters__head">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h5 class="mb-0"><?php echo Labels::getLabel('LBL_FILTERS', $siteLangId); ?></h5>
        </div>
        <div><a href="javascript:void(0)" class="resetAll link" id="resetAll" onClick="resetListingFilter(<?php echo $priceFilterExist; ?>)" style="display:none;"><?php echo Labels::getLabel('LBL_Reset_All', $siteLangId); ?></a></div>
    </div>
    <div class="selected-filters" id="filters"> </div>
</div>




<!-- ] -->
<div class="filters__body">
    <?php
    $sellerTypesArr = ShopProfile::getSellerTypeArr($siteLangId);
    if (!empty($sellerTypesArr)  && $shop_id <= 0) {
        //$conditionsCheckedArr = (isset($conditionsCheckedArr) && !empty($conditionsCheckedArr)) ? $conditionsCheckedArr : array();
    ?>
        <div class="filters-widget widget-js">
            <div class="filters-widget__head widget-trigger-js filter-head-js1">
                <h6 class="mb-0"><?php echo Labels::getLabel('LBL_Business_Type', $siteLangId); ?></h6>
            </div>
            <div class="filters-widget__body widget-target-js">
                <div class="filters-scroll">
                    <ul class="list-vertical">
                        <?php
                        foreach ($sellerTypesArr as $typeKey => $sellerType) {
                        ?>
                            <li><label class="checkbox seller-type" id="sellertypes_<?php echo $typeKey; ?>">
                                    <input value="<?php echo $typeKey; ?>" name="sellertypes" type="checkbox" <?php echo (in_array($typeKey, $sellerTypeCheckedArr)) ? "checked='true'" : ''; ?>>
                                    <i class="input-helper"></i>
                                    <?php echo $sellerType; ?>
                                </label>
                            </li>
                        <?php }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php }
    ?>
    <!--Categories Filters[ resetAll-->

    <?php if (isset($categoriesArr) && $categoriesArr) {
    ?>
        <div class="filters-widget widget-js">
            <div class="filters-widget__head widget-trigger-js filter-head-js1">
                <h6 class="mb-0"><?php echo Labels::getLabel('LBL_Categories', $siteLangId); ?></h6>
            </div>
            <?php if (!$shopCatFilters) {
            ?>
                <div class="filters-widget__body widget-target-js">
                    <div id="accordian" class="cat-accordion filters-scroll">
                        <nav class="vertical-nav vertical-nav-js">
                            <ul class="">
                                <?php
                                foreach ($categoriesArr as $cat) {
                                    $catUrl = CommonHelper::generateUrl('category', 'view', array($cat['prodcat_id']));
                                ?>
                                    <li>
                                        <a class="filter_categories" data-id="<?php echo $cat['prodcat_id']; ?>" href="<?php echo $catUrl; ?>"><?php echo $cat['prodcat_name']; ?></a>
                                        <?php
                                        if (count($cat['children']) > 0) {
                                            echo '<span class="acc-trigger1 nav-trigger nav-trigger-js" ripple="ripple" ripple-color="#000"></span>';
                                        }
                                        ?>

                                        <?php
                                        if (count($cat['children']) > 0) {
                                            echo '<ul style="display:none;">';
                                            foreach ($cat['children'] as $children) {
                                        ?>
                                    <li>
                                        <a class="filter_categories" data-id="<?php echo $children['prodcat_id']; ?>" href="<?php echo CommonHelper::generateUrl('category', 'view', array($children['prodcat_id'])); ?>"><?php echo $children['prodcat_name']; ?></a>
                                        <?php
                                                if (isset($children['children']) && count($children['children']) > 0) {
                                                    echo '<span class="acc-trigger1 nav-trigger nav-trigger-js" ripple="ripple" ripple-color="#000"></span>';
                                                }
                                        ?>

                                        <?php
                                                if (isset($children['children']) && count($children['children']) > 0) {
                                                    echo '<ul style="display:none;">';
                                                    foreach ($children['children'] as $subChildren) {
                                        ?>
                                    <li>
                                        <a class="filter_categories" data-id="<?php echo $subChildren['prodcat_id']; ?>" href="<?php echo CommonHelper::generateUrl('category', 'view', array($subChildren['prodcat_id'])); ?>"><?php echo $subChildren['prodcat_name']; ?></a>
                                        <?php
                                                        if (isset($subChildren['children']) && count($subChildren['children']) > 0) {
                                                            echo '<span class="acc-trigger1 nav-trigger nav-trigger-js" ripple="ripple" ripple-color="#000"></span>';
                                                        }
                                        ?>


                                        <?php
                                                        if (isset($subChildren['children']) && count($subChildren['children']) > 0) {
                                                            echo '<ul style="display:none;">';
                                                            foreach ($subChildren['children'] as $subSubChildren) {
                                        ?>

                                    <li>
                                        <a class="filter_categories" data-id="<?php echo $subSubChildren['prodcat_id']; ?>" href="<?php echo CommonHelper::generateUrl('category', 'view', array($subSubChildren['prodcat_id'])); ?>"><?php echo $subSubChildren['prodcat_name']; ?></a>
                                        <?php
                                                                if (isset($subSubChildren['children']) && count($subSubChildren['children']) > 0) {
                                                                    echo '<span class="acc-trigger1 nav-trigger nav-trigger-js" ripple="ripple" ripple-color="#000"></span>';
                                                                }
                                        ?>

                                    </li>
                            <?php
                                                            }
                                                            echo '</ul>';
                                                        }
                            ?>
                            </li>
                    <?php
                                                    }
                                                    echo '</ul>';
                                                }
                    ?>
                    </li>
            <?php
                                            }
                                            echo '</ul>';
                                        }
            ?>

            </li>
        <?php }
        ?>
                            </ul>
                        </nav>
                        <!--<a onClick="alert('Pending')" class="btn btn--link ripplelink"><?php echo Labels::getLabel('LBL_View_more', $siteLangId); ?> </a> -->
                    </div>
                </div>
        </div>
    <?php } else { //Work in Progress
    ?>
        <div class="brands-list toggle-target scrollbar-filters" id="scrollbar-filters">
            <ul>
                <?php
                $seprator = '&raquo;&raquo;&nbsp;&nbsp;';
                foreach ($categoriesArr as $cat) {
                    $catName = $cat['prodcat_name'];
                    $productCatCode = explode("_", $cat['prodcat_code']);
                    $productCatName = '';
                    $seprator = '';
                    foreach ($productCatCode as $code) {
                        $code = FatUtility::int($code);
                        if ($code) {
                            if (isset($categoriesArr[$code]['prodcat_name'])) {
                                $productCatName .= $seprator . $categoriesArr[$code]['prodcat_name'];
                                $seprator = '&raquo;&raquo;&nbsp;&nbsp;';
                            }
                        }
                    }
                ?>
                    <li>
                        <label class="checkbox brand" id="prodcat_<?php echo $cat['prodcat_id']; ?>"><input name="category" value="<?php echo $cat['prodcat_id']; ?>" type="checkbox" data-title="<?php echo $catName; ?>" <?php
                                                                                                                                                                                                                            if (in_array($cat['prodcat_id'], $prodcatArr)) {
                                                                                                                                                                                                                                echo "checked";
                                                                                                                                                                                                                            }
                                                                                                                                                                                                                            ?>><i class="input-helper"></i><?php echo $productCatName; ?></label></a>
                    </li>

                <?php }
                ?>
            </ul>
            <!--<a onClick="alert('Pending')" class="btn btn--link ripplelink"><?php echo Labels::getLabel('LBL_View_More', $siteLangId); ?> </a> -->
        </div>

    <?php }
    ?>
<?php
    }
?>
<!-- ] -->

<!--Price Filters[ -->
<?php
if ($displayPrice && (isset($priceArr) && $priceArr)) { ?>
    <div class="filters-widget widget-js">
        <div class="filters-widget__head widget-trigger-js filter-head-js1">
            <h6 class="mb-0"><?php echo Labels::getLabel('LBL_Price', $siteLangId) . ' (' . (CommonHelper::getCurrencySymbolRight() ? CommonHelper::getCurrencySymbolRight() : CommonHelper::getCurrencySymbolLeft()) . ')'; ?> </h6>
        </div>
        <div class="filters-widget__body widget-target-js">
            <div class="price-controls">
                <div class="prices price-controls__range" id="perform_price">
                    <div id="rangeSlider"></div>
                </div>
                <div class="price-controls__form form">
                    <?php $symbol = CommonHelper::getCurrencySymbolRight() ? CommonHelper::getCurrencySymbolRight() : CommonHelper::getCurrencySymbolLeft(); ?>

                    <div class="price-range mt-4">
                        <div class="price-range__group">

                            <span class="range-field">
                                <span class="range-field__value"><?php echo $symbol; ?></span>
                                <span class="range-field__input"><input type="text" value="<?php echo floor($priceArr['minPrice']); ?>" data-defaultvalue="<?php echo $filterDefaultMinValue; ?>" name="priceFilterMinValue" type="text" id="priceFilterMinValue"></span>
                            </span>

                        </div>

                        <div class="price-range__group">

                            <span class="range-field">
                                <span class="range-field__value"><?php echo $symbol; ?></span>
                                <span class="range-field__input"><input type="text" value="<?php echo ceil($priceArr['maxPrice']); ?>" data-defaultvalue="<?php echo $filterDefaultMaxValue; ?>" name="priceFilterMaxValue" type="text" id="priceFilterMaxValue"></span>
                            </span>

                        </div>
                    </div>

                </div>
                <!--<input value="GO" class="btn " name="toVal" type="submit">-->
            </div>
        </div>
    </div>
<?php }
?>
<!-- ] -->

<!--Brand Filters[ -->
<?php
if (isset($brandsArr) && count($brandsArr) > 1) {
    $brandsCheckedArr = (isset($brandsCheckedArr) && !empty($brandsCheckedArr)) ? $brandsCheckedArr : array();
?>
    <!--div class="filters-widget widget-js">
		<div class="filter-head-js1 filters-widget__head widget-trigger-js"><h6 class="mb-0"><?php echo Labels::getLabel('LBL_Brand', $siteLangId); ?></h6></div>
		<div class="filters-widget__body widget-target-js">
			<div class="scrollbar-filters" id="scrollbar-filters">
				<ul class="list-vertical brandFilter-js filters-scroll">
					<?php
                    foreach ($brandsArr as $brand) {
                        if ($brand['brand_id'] == null) {
                            continue;
                        }
                    ?>
						<li>
							<label class="checkbox brand" id="brand_<?php echo $brand['brand_id']; ?>">
								<input name="brands" data-id="brand_<?php echo $brand['brand_id']; ?>" value="<?php echo $brand['brand_id']; ?>" data-title="<?php echo $brand['brand_name']; ?>" type="checkbox" <?php
                                                                                                                                                                                                                    if (in_array($brand['brand_id'], $brandsCheckedArr)) {
                                                                                                                                                                                                                        echo "checked='true'";
                                                                                                                                                                                                                    }
                                                                                                                                                                                                                    ?>>
								<i class="input-helper"></i>
								<span class="lb-txt"><?php echo $brand['brand_name']; ?></span>
							</label>
						</li>
					<?php }
                    ?>
				</ul>
			</div>
		</div>	
		
    </div-->



    <div class="filters-widget  widget-js">
        <div class="filters-widget__head widget-trigger-js">
            <h6 class="mb-0"><?php echo Labels::getLabel('LBL_Brand', $siteLangId); ?></h6>
        </div>
        <div class="filters-widget__body widget-target-js" style="display: none;">

            <div class="single-search mb-4">
                <form class="form single-search__form">
                    <span class="single-search__icon site-icon site-icon--search site-icon--small">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                            <path d="M13.048,12.074,16,15.025,15.025,16l-2.951-2.952a6.2,6.2,0,1,1,.975-.974Zm-1.382-.511a4.822,4.822,0,1,0-.1.1l.1-.1Z" transform="translate(-2 -2)"></path>
                        </svg>
                    </span>

                    <input type="text" placeholder="Search brand" class="filter-directory_search_input" onkeyup="autoKeywordSearch(this.value)" onkeydown="noareturnkey(event)">
                </form>
            </div>

            <div class="filters-scroll">
                <ul class="list-vertical auto-search-keyword-filter-js">
                    <?php
                    foreach ($brandsArr as $brand) {
                        if ($brand['brand_id'] == null) {
                            continue;
                        }
                    ?>
                        <li>
                            <label class="checkbox brand" id="brand_<?php echo $brand['brand_id']; ?>">
                                <input name="brands" data-id="brand_<?php echo $brand['brand_id']; ?>" value="<?php echo $brand['brand_id']; ?>" data-title="<?php echo $brand['brand_name']; ?>" type="checkbox" <?php
                                                                                                                                                                                                                    if (in_array($brand['brand_id'], $brandsCheckedArr)) {
                                                                                                                                                                                                                        echo "checked='true'";
                                                                                                                                                                                                                    }
                                                                                                                                                                                                                    ?>>
                                <i class="input-helper"></i>
                                <span class="lb-txt"><?php echo $brand['brand_name']; ?></span>
                            </label>
                        </li>
                    <?php }
                    ?>

                </ul>
            </div>
        </div>
    </div>




<?php }
?>
<!-- ] -->

<!-- Option Filters[ -->
<?php
$optionIds = array();
$optionValueCheckedArr = (isset($optionValueCheckedArr) && !empty($optionValueCheckedArr)) ? $optionValueCheckedArr : array();

if (isset($options) && $options) {
?>
    <?php

    function sortByOrder($a, $b)
    {
        return $a['option_id'] - $b['option_id'];
    }

    usort($options, 'sortByOrder');
    $optionName = '';
    $liData = '';

    foreach ($options as $optionRow) {
        if ($optionName != $optionRow['option_name']) {
            if ($optionName != '') {
                echo "</ul></div></div></div>";
            }
            $optionName = ($optionRow['option_name']) ? $optionRow['option_name'] : $optionRow['option_identifier'];
    ?>

            <div class="filters-widget  widget-js">
                <div class="filters-widget__head widget-trigger-js">
                    <h6 class="mb-0"><?php echo ($optionRow['option_name']) ? $optionRow['option_name'] : $optionRow['option_identifier']; ?></h6>
                </div>
                <div class="filters-widget__body widget-target-js">
                    <div class="filters-scroll">
                        <ul class="list-vertical"><?php
                                                }
                                                $optionValueId = $optionRow['option_id'] . '_' . $optionRow['optionvalue_id'];
                                                //$liData.= "<li>".$optionRow['optionvalue_name']."</li>";
                                                    ?>
                        <li><label class="checkbox optionvalue" id="optionvalue_<?php echo $optionRow['optionvalue_id']; ?>"><input name="optionvalues" value="<?php echo $optionValueId; ?>" type="checkbox" <?php
                                                                                                                                                                                                                if (in_array($optionRow['optionvalue_id'], $optionValueCheckedArr)) {
                                                                                                                                                                                                                    echo "checked='true'";
                                                                                                                                                                                                                }
                                                                                                                                                                                                                ?>><i class="input-helper"></i><?php echo ($optionRow['optionvalue_name']) ? $optionRow['optionvalue_name'] : $optionRow['optionvalue_identifier']; ?> </label></li>

                <?php
            }
            echo "</ul></div></div></div>";
        }
                ?>
                <!-- ]-->

                <!-- SELLER COUNTRY FILTER -->
                <?php
                if (!empty($countriesArr) && $shop_id <= 0) {
                    $checkedCountriesArr = (isset($checkedCountriesArr) && !empty($checkedCountriesArr)) ? $checkedCountriesArr : array();
                ?>

                    <div class="filters-widget  widget-js">
                        <div class="filters-widget__head widget-trigger-js">
                            <h6 class="mb-0"><?php echo Labels::getLabel('LBL_Store_Location', $siteLangId); ?></h6>
                        </div>
                        <div class="filters-widget__body widget-target-js">
                            <div class="filters-scroll">
                                <ul class="list-vertical countryFilter-js">
                                    <?php
                                    foreach ($countriesArr as $country) {
                                    ?>
                                        <li>
                                            <label class="checkbox country" id="country_<?php echo $country['country_id']; ?>">
                                                <input name="country" data-id="country_<?php echo $country['country_id']; ?>" value="<?php echo $country['country_id']; ?>" data-title="<?php echo $country['country_name']; ?>" type="checkbox" <?php echo (in_array($country['country_id'], $checkedCountriesArr)) ? "checked" : ''; ?>>
                                                <i class="input-helper"></i>
                                                <?php echo $country['country_name']; ?>
                                            </label>
                                        </li>
                                    <?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>

                        <?php if (count($countriesArr) >= 10) { ?>
                            <div class="py-3">
                                <a href="javascript:void(0)" onClick="countriesFilters()" class="link"><?php echo Labels::getLabel('LBL_View_More', $siteLangId); ?> </a>
                            </div>
                        <?php } ?>

                    </div>


                <?php }
                ?>
                <!-- ] -->
                <!-- [ VERIFIED FILTER -->
                <?php if ($shop_id <= 0) { ?>

                    <div class="filters-widget  widget-js">
                        <div class="filters-widget__head widget-trigger-js">
                            <h6 class="mb-0"><?php echo Labels::getLabel('LBL_Seller_Types', $siteLangId); ?></h6>
                        </div>
                        <div class="filters-widget__body widget-target-js">
                            <div class="filters-scroll">
                                <ul class="list-vertical listing--vertical-chcek">
                                    <li>
                                        <label class="checkbox verified" id="verified_1">
                                            <input name="verified" data-id="verified_1" <?php if ($verified) {
                                                                                            echo "checked='true'";
                                                                                        }   ?> value="<?php echo Labels::getLabel('LBL_Verified', $siteLangId); ?>" data-title="<?php echo Labels::getLabel('LBL_Verified', $siteLangId); ?>" type="checkbox">
                                            <i class="input-helper"></i>
                                            <?php echo Labels::getLabel('LBL_Verified', $siteLangId); ?>
                                        </label>
                                    </li>
                                    <li><label class="checkbox supplier" id="supplier_1">
                                            <input name="supplier" data-id="supplier_1" <?php echo (in_array(1, $supplierTypeCheckedArr)) ? "checked" : ''; ?> value="1" data-title="<?php echo Labels::getLabel('LBL_Gold_Member', $siteLangId); ?>" type="checkbox">
                                            <i class="input-helper"></i>
                                            <?php echo Labels::getLabel('LBL_Gold_Member', $siteLangId); ?> </label>
                                    </li>
                                    <li><label class="checkbox foundingmember" id="foundingmember_1">
                                            <input name="foundingmember" data-id="foundingmember_1" <?php if ($foundingmember) {
                                                                                                        echo "checked='true'";
                                                                                                    }   ?> value="1" data-title="<?php echo Labels::getLabel('LBL_Founding_Member', $siteLangId); ?>" type="checkbox">
                                            <i class="input-helper"></i>
                                            <?php echo Labels::getLabel('LBL_Founding_Member', $siteLangId); ?> </label>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <!-- ] -->
                <!--Condition Filters[ -->

                <?php
                if (isset($conditionsArr) && count($conditionsArr) > 1) {
                    $conditionsCheckedArr = (isset($conditionsCheckedArr) && !empty($conditionsCheckedArr)) ? $conditionsCheckedArr : array();
                ?>

                    <div class="filters-widget  widget-js">
                        <div class="filters-widget__head widget-trigger-js">
                            <h6 class="mb-0"><?php echo Labels::getLabel('LBL_Condition', $siteLangId); ?></h6>
                        </div>
                        <div class="filters-widget__body widget-target-js">
                            <div class="filters-scroll">
                                <ul class="list-vertical listing--vertical-chcek">
                                    <?php
                                    foreach ($conditionsArr as $condition) {
                                        if (isset($condition['selprod_condition']) == 0) {
                                            continue;
                                        }
                                    ?>
                                        <li><label class="checkbox condition" id="condition_<?php echo $condition['selprod_condition']; ?>"><input value="<?php echo $condition['selprod_condition']; ?>" name="condition" type="checkbox" <?php
                                                                                                                                                                                                                                            if (in_array($condition['selprod_condition'], $conditionsCheckedArr)) {
                                                                                                                                                                                                                                                echo "checked='true'";
                                                                                                                                                                                                                                            }
                                                                                                                                                                                                                                            ?>><i class="input-helper"></i><?php echo Product::getConditionArr($siteLangId)[$condition['selprod_condition']]; ?>
                                            </label></li>
                                    <?php }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                <?php }
                ?>
                <!-- ] -->

                <!--Availability Filters[ -->
                <?php
                if (isset($availabilityArr) && count($availabilityArr) > 1) {
                    $availability = isset($availability) ? $availability : 0;
                ?>

                    <div class="filters-widget  widget-js">
                        <div class="filters-widget__head widget-trigger-js">
                            <h6 class="mb-0"><?php echo Labels::getLabel('LBL_Availability', $siteLangId); ?></h6>
                        </div>
                        <div class="filters-widget__body widget-target-js">
                            <div class="filters-scroll">
                                <ul class="list-vertical listing--vertical-chcek">
                                    <li><label class="checkbox availability" id="availability_1"><input name="out_of_stock" value="1" type="checkbox" <?php
                                                                                                                                                        if ($availability == 1) {
                                                                                                                                                            echo "checked='true'";
                                                                                                                                                        }
                                                                                                                                                        ?>><i class="input-helper"></i><?php echo Labels::getLabel('LBL_Exclude_out_of_stock', $siteLangId); ?> </label></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php }
                ?>
                <!-- ] -->

                    </div>

                    <div class="filters__footer">
                        <div class="filter-actions">
                            <a href="javascript:void(0);" onclick="resetListingFilter(<?php echo $priceFilterExist; ?>)" class="filter-actions__trigger filter-actions__reset trigger-js clear-fileters is-active"><?php echo Labels::getLabel('LBL_Clear_All', $siteLangId); ?></a>
                            <a href="javascript:void(0);" class="filter-actions__trigger filter-actions__submit apply-fileters trigger-js"><?php echo Labels::getLabel('LBL_Apply', $siteLangId); ?></a>
                        </div>
                    </div>

                    <!--Shipping Filters[ -->
                    <!--<div class="widgets">
    <div class="widgets-head"><h6>Shipping </h6></div>
    <div class="selected-filters">
        <ul class="list-vertical listing--vertical-chcek">
        <li><label class="checkbox"><input name="free_shipping" type="checkbox"><i class="input-helper"></i>Free </label></li>
        </ul>
    </div>
</div>-->
                    <!-- ] -->
                    <script language="javascript">
                        var catCodeArr = <?php echo json_encode($catCodeArr); ?>;
                        $.each(catCodeArr, function(key, value) {
                            if ($("ul li a[data-id='" + value + "']").parent().find('span')) {
                                $("ul li a[data-id='" + value + "']").parent().find('span:first').addClass('is--active');
                                $("ul li a[data-id='" + value + "']").parent().find('ul:first').css('display', 'block');
                            }

                        });

                        $("document").ready(function() {
                            var min = 0;
                            var max = 0;
                            <?php if ($displayPrice &&  isset($priceArr) && $priceArr) { ?>
                                var $from = $('input[name="priceFilterMinValue"]');
                                var $to = $('input[name="priceFilterMaxValue"]');
                                var range,
                                    min = Math.floor(<?php echo $filterDefaultMinValue; ?>),
                                    max = Math.floor(<?php echo $filterDefaultMaxValue; ?>),
                                    from,
                                    to;

                                const len = 4;
                                var step = (max - min) / (len - 1);
                                var steps = Array(len).fill().map((_, idx) => min + (idx * step));
                                var rangeSlider = document.getElementById('rangeSlider');
                                noUiSlider.create(rangeSlider, {
                                    start: [$from.val(), $to.val()],
                                    step: Math.floor(step / len),
                                    range: {
                                        'min': [min],
                                        'max': [max]
                                    },
                                    connect: true,
                                    tooltips: true,
                                    direction: '<?php echo $layoutDirection; ?>',
                                    pips: {
                                        mode: 'values',
                                        values: steps,
                                        density: 4
                                    }
                                });

                                rangeSlider.noUiSlider.on('change', function(values, handle) {
                                    var value = values[handle];
                                    /* handle return 0,1(min hanle and max handle) in RTL it return opposite */
                                    if (handle) {
                                        to = value;
                                    } else {
                                        from = value;
                                    }
                                    updateValues();
                                    addPricefilter(true);
                                });

                                var updateRange = function() {
                                    rangeSlider.noUiSlider.set([from, to]);
                                    updateValues();
                                    addPricefilter();
                                };

                                $from.on("change", function() {
                                    from = $(this).prop("value");
                                    if (!$.isNumeric(from)) {
                                        from = 0;
                                    }
                                    if (from < min) {
                                        from = min;
                                    }
                                    if (from >= max) {
                                        from = (max - 1);
                                    }
                                    updateRange();
                                });

                                $to.on("change", function() {
                                    to = $(this).prop("value");
                                    if (!$.isNumeric(to)) {
                                        to = 0;
                                    }
                                    if (to > max) {
                                        to = max;
                                    }
                                    if (to < min) {
                                        to = min;
                                    }
                                    updateRange();
                                });

                                var updateValues = function() {
                                    $from.prop("value", from);
                                    $to.prop("value", to);
                                };


                                updatePriceFilter(<?php echo floor($priceArr['minPrice']); ?>, <?php echo ceil($priceArr['maxPrice']); ?>);
                            <?php } ?>

                            /* left side filters scroll bar[ */

                            <?php if (true === $shopCatFilters) { ?>
                                // new SimpleBar(document.getElementById('accordian'));
                            <?php } ?>
                            var x = document.getElementsByClassName("scrollbar-filters");
                            var i;
                            for (i = 0; i < x.length; i++) {
                                new SimpleBar(x[i]);
                            }
                            /* ] */

                            /* left side filters expand-collapse functionality [ */
                            $('.span--expand').bind('click', function() {
                                $(this).parent('li.level').toggleClass('is-active');
                                $(this).toggleClass('is--active');
                                $(this).next('ul').toggle("");
                            });
                            $('.span--expand').click();
                            /* ] */



                            if ('rtl' == langLbl.layoutDirection && 0 < $("[data-simplebar]").length) {
                                $("[data-simplebar]").attr('data-simplebar-direction', 'rtl');
                            }


                            $('.nav-trigger-js').click(function() {
                                if ($(this).hasClass('is-active')) {
                                    $(this).removeClass('is-active');
                                    $(this).next('.vertical-nav-js > ul > li ul').find('.nav-trigger-js').removeClass('is-active');
                                    $(this).next('.vertical-nav-js > ul > li ul').slideUp();
                                    $(this).next('.vertical-nav-js > ul > li ul').find('.vertical-nav-js > ul > li ul').slideUp();
                                    return false;
                                }
                                $('.nav-trigger-js').removeClass('is-active');
                                $(this).addClass("is-active");
                                $(this).parents('ul').each(function() {
                                    $(this).siblings('span').addClass('is-active');
                                });
                                $(this).closest('ul').find('li .vertical-nav-js > ul > li ul').slideUp();
                                $(this).next('.vertical-nav-js > ul > li ul').slideDown();
                            });


                        });

                        $("#accordian li span.acc-trigger").click(function() {
                            var link = $(this);
                            var closest_ul = link.siblings("ul");

                            if (link.hasClass("is--active")) {
                                closest_ul.slideUp();
                                link.removeClass("is--active");
                            } else {
                                closest_ul.slideDown();
                                link.addClass("is--active");
                            }
                        });



                        $(".widget-target-js").hide();
                        $(".widget-target-js:first").show();
                        $(".widget-trigger-js").click(function() {
                            if ($(this).parents('.widget-js').hasClass('is-active')) {
                                $(this).siblings('.accordian__target-js').slideUp();
                                $('.accordian-js').removeClass('is-active');
                            } else {
                                $('.widget-js').removeClass('is-active');
                                $(this).parents('.widget-js').addClass('is-active');
                                $('.widget-target-js').hide();
                                $(this).siblings('.widget-target-js').show();
                            }
                        });

                        $(".apply-fileters").click(function() {
                            $("#filters-js").removeClass("is-visible");
                            $(".is-toggle").removeClass("is-toggle");
                        });
                    </script>