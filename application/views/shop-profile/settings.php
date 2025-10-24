<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('onsubmit', 'setupShopSettings(this); return(false);');
$frm->setFormTagAttribute('class', 'form');
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 4;
$fld = $frm->getField('shop_is_buy_now');
$fld->developerTags['col'] = 12;

$messageForSeller = '';
if (FatApp::getConfig('CONF_PRICE_HIDE_SETTING_ENABLED', FatUtility::VAR_INT, 0) == 1 && FatApp::getConfig('CONF_PRODUCT_PRICE_DISABLED_FOR_GUEST_USERS', FatUtility::VAR_INT, 0) == 1 && FatApp::getConfig('CONF_PRODUCT_PRICE_DISABLED_FOR_LOGGED_IN_USERS', FatUtility::VAR_INT, 0) == 1) {
    $fld = $frm->getField('shop_is_buy_now');
    $fld->setFieldTagAttribute('disabled', 'disabled');
    $fld->setWrapperAttribute('class', 'disabled');
    $fld = $frm->getField('btn_submit');
    $fld->setFieldTagAttribute('disabled', 'disabled');
    $fld->setFieldTagAttribute('class', 'disabled');
}

if (FatApp::getConfig('CONF_PRICE_HIDE_SETTING_ENABLED', FatUtility::VAR_INT, 0) == 1 && FatApp::getConfig('CONF_PRODUCT_PRICE_DISABLED_FOR_GUEST_USERS', FatUtility::VAR_INT, 0) == 0) {

    $fld = $frm->getField('shop_hide_price_for_guests');
    $fld->htmlBeforeField = "<small class='price-indicator'>" . Labels::getLabel('LBL_Do_you_want_to_hide_price_For_Guest_Users?', $siteLangId) . "</small>";
    $fld->setWrapperAttribute('class', 'rfq_permissions list-inline');
    $fld->addHtmlAfter = ['<label>' . Labels::getLabel("LBL_Price_Level_Prmission", $siteLangId) . '</label>'];
    $fld->developerTags['col'] = 4;
}
if (FatApp::getConfig('CONF_PRICE_HIDE_SETTING_ENABLED', FatUtility::VAR_INT, 0) == 1 && FatApp::getConfig('CONF_PRODUCT_PRICE_DISABLED_FOR_LOGGED_IN_USERS', FatUtility::VAR_INT, 0) == 0) {
    $fld = $frm->getField('shop_hide_price_for_loginusers');
    $fld->htmlBeforeField = "<small class='price-indicator'>" . Labels::getLabel('LBL_Do_you_want_to_hide_price_For_Logged-In_Users?', $siteLangId) . "</small>";
    $fld->setWrapperAttribute('class', 'rfq_permissions list-inline');
    $fld->developerTags['col'] = 4;
}

$variables = array('language' => $language, 'siteLangId' => $siteLangId, 'shop_id' => $shop_id, 'action' => 'storeSettings');
$this->includeTemplate('seller/_partial/shop-navigation.php', $variables, false);
?>
<div class="cards">
    <div class="cards-content ">
        <?php echo $frm->getFormHtml(); ?>
    </div>
</div>

<script>
    $(document).ready(function() {
        var can_buy = "<?php echo $frm->getField('shop_is_buy_now')->value; ?>";
        if (can_buy == "1") {
            $(".rfq_permissions").hide();
        } else {
            $(".rfq_permissions").show();
        }

        $(".can_buy").change(function() {
            if ($(this).val() == 1) {
                $(".rfq_permissions").hide();
            } else {
                $(".rfq_permissions").show();
            }



        });
    });
</script>
<style>
    .disabled.col-md-4 li,
    input.disabled {
        opacity: .5;
        cursor: not-allowed !important;

    }
</style>