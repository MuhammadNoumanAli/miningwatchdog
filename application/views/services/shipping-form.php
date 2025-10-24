<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php
$shippingFrm->setFormTagAttribute('class', 'form ');
$shippingFrm->setFormTagAttribute('onsubmit', 'setupSellerShipping(this); return(false);');

$shippingFrm->developerTags['colClassPrefix'] = 'col-md-';
$shippingFrm->developerTags['fld_default_col'] = 12;

$countryFld = $shippingFrm->getField('shipping_country');
$countryFld->developerTags['col'] = 6;

/*$psFreeFld = $shippingFrm->getField('ps_free');
$psFreeFld->developerTags['col'] = 6; */

$submitFld = $shippingFrm->getField('btn_submit');
$submitFld->developerTags['col'] = 2;
$submitFld->setWrapperAttribute('class', 'col-6');
$submitFld->setFieldTagAttribute('class', 'btn btn-primary btn-block');

$cancelFld = $shippingFrm->getField('btn_cancel');
$cancelFld->setFieldTagAttribute('onClick', 'searchCatalogProducts()');
$cancelFld->developerTags['col'] = 2;
$cancelFld->setWrapperAttribute('class', 'col-6');
$cancelFld->setFieldTagAttribute('class', 'btn btn-outline-primary btn-block');
//$submitFld->attachField($cancelFld);

echo $shippingFrm->getFormHTML();
?>
<script >
    var productOptions = [];
    var dv = $("#listing");
    $(document).ready(function () {
        /* Shipping Information */
        $('input[name=\'shipping_country\']').autocomplete({
            'classes': {
                "ui-autocomplete": "custom-ui-autocomplete"
            },
            'source': function (request, response) {
                $.ajax({
                    url: fcom.makeUrl('seller', 'countries_autocomplete'),
                    data: {keyword: request['term'], fIsAjax: 1},
                    dataType: 'json',
                    type: 'post',
                    success: function (json) {
                        response($.map(json, function (item) {
                            return {
                                label: item['name'],
                                value: item['name'],
                                id: item['id']
                            };
                        }));
                    },
                });
            },
            select: function (event, ui) {
                $('input[name=\'ps_from_country_id\']').val(ui.item.id);
            }
        });

        $('input[name=\'shipping_country\']').keyup(function () {
            $('input[name=\'product_shipping_country\']').val('');
        })

        var serviceId =<?php echo $service_id; ?>;
        addShippingTab(serviceId, <?php echo SellerProduct::PRODUCT_TYPE_SERVICE; ?>);

    });</script>
