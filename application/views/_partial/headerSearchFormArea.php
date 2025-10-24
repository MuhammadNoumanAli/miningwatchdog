<?php
defined('SYSTEM_INIT') or die('Invalid Usage');
$headerSrchFrm->setFormTagAttribute('class', 'header-search__form');
$keywordFld = $headerSrchFrm->getField('keyword');
$submitFld = $headerSrchFrm->getField('btnSiteSrchSubmit');
$submitFld->setFieldTagAttribute('class', 'search--btn submit--js');
$keywordFld->setFieldTagAttribute('class', 'search--keyword search--keyword--js no--focus');
$keywordFld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_Enter_Product_/_Service_to_search', $siteLangId));
$keywordFld->setFieldTagAttribute('id', 'header_search_keyword');
$keywordFld->setFieldTagAttribute('onkeyup', 'animation(this)');
$selectFld = $headerSrchFrm->getField('category');
$selectFld->setFieldTagAttribute('id', 'searched_category');
$selTypeFld = $headerSrchFrm->getField('sellertype');
$selTypeFld->setFieldTagAttribute('id', 'searched_seller_type');
?>
<div class="header-search">
    <div id="form--search-popup">
        <?php echo $headerSrchFrm->getFormTag(); ?>
        <div class="header-search__type dropdown">
            <span class="header-search__type-trigger dropdown-toggle" id="selected_seller_type_value--js" data-display="static" data-toggle="dropdown"> <?php echo Labels::getLabel('LBL_Products', $siteLangId); ?></span>
            <div class="header-search__type-target dropdown-menu dropdown-menu-fit dropdown-menu-anim">
                <ul class="nav nav-block">
                   <li class="nav__item"><a class="dropdown-item nav__link" id="seller-type--js-0" href="javascript:void(0);" onclick="setSelectedSellerTypeValue(0)"><?php echo Labels::getLabel('LBL_Products', $siteLangId); ?></a></li>
                   <li class="nav__item"><a class="dropdown-item nav__link" id="seller-type--js-1" href="javascript:void(0);" onclick="setSelectedSellerTypeValue(1)"><?php echo Labels::getLabel('LBL_Suppliers', $siteLangId); ?></a></li>
                    <?php
                    /* $sellerTypeArr = ShopProfile::getSellerTypeArr($siteLangId);
                    foreach ($sellerTypeArr as $typeKey => $typeVal) {
                    ?>
                        <li class="nav__item"><a class="dropdown-item nav__link" id="seller-type--js-<?php echo $typeKey; ?>" href="javascript:void(0);" onclick="setSelectedSellerTypeValue('<?php echo $typeKey; ?>')"><?php echo $typeVal; ?></a></li>
                    <?php } */ ?>
                </ul>
            </div>
        </div>
        <div class="header-search__field"><?php echo $headerSrchFrm->getFieldHTML('keyword'); ?></div>
        <div class="header-search__action">
            <?php echo $headerSrchFrm->getFieldHTML('category'); ?>
            <?php echo $headerSrchFrm->getFieldHTML('sellertype'); ?>
            <?php echo $headerSrchFrm->getFieldHTML('btnSiteSrchSubmit'); ?>
        </div>
        </form>
        <?php echo $headerSrchFrm->getExternalJS(); ?>
    </div>
</div>