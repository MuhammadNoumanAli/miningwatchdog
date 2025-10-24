<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('class', 'form form--horizontal');
$frm->developerTags['colClassPrefix'] = 'col-lg-12 col-md-12 col-sm-';
$frm->developerTags['fld_default_col'] = 12;
$frm->setFormTagAttribute('onsubmit', 'setupCounterOffer(this); return(false);');

$priceFld = $frm->getField('counter_offer_total_cost');
$priceFld->addFieldTagAttribute('class', 'change-price--js');
$priceFld->htmlAfterField = '<small class="note">(' . Labels::getLabel('LBL_Excluded_Shipping_and_Tax_Charges', $siteLangId) . ')</small>';

$priceFld = $frm->getField('counter_offer_shipping_cost');
$priceFld->addFieldTagAttribute('class', 'change-price--js');


$totalPriceFld = $frm->getField('total_price');
$totalPriceFld->htmlAfterField = '<small class="note">(' . Labels::getLabel('LBL_Excluded_Tax_Charges', $siteLangId) . ')</small>';
?>
<h6 class="text-danger"><?php echo Labels::getLabel('LBL_All_Prices_are_including_services_prices(If_attached_any)', $siteLangId); ?></h6>
<?php echo $frm->getFormHTML(); ?>
<script>
    $(document).ready(function () {
        $('.change-price--js').on('change', function () {
            var productPrice = $('input[name="counter_offer_total_cost"]').val();
            var shippingCost = $('input[name="counter_offer_shipping_cost"]').val();
            $('.total_price--js').html(parseFloat(productPrice) + parseFloat(shippingCost));
        });
    });
</script>

