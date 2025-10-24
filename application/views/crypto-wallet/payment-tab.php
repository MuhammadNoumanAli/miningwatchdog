<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('action', CommonHelper::generateUrl($paymentMethod['pmethod_code'] . 'Pay', 'charge', [$orderInfo['order_id']]));
$frm->setFormTagAttribute('class', 'form form--normal');
$frm->developerTags['colClassPrefix'] = 'col-lg-12 col-md-12 col-sm-';
$frm->developerTags['fld_default_col'] = 12;
$frm->setFormTagAttribute('onsubmit', 'confirmOrder(this); return(false);');
?>
<div>
    <p><strong><?php echo sprintf(Labels::getLabel('LBL_Pay_using_Payment_Method', $siteLangId), $paymentMethod["pmethod_name"]) ?>:</strong></p><br />
    <p><?php echo $paymentMethod["pmethod_description"] ?></p><br />
    <?php echo $frm->getFormHtml(); ?>
</div>
<script type="text/javascript">
    function confirmOrder(frm) {
        var data = fcom.frmData(frm);
        var action = $(frm).attr('action')
        fcom.updateWithAjax(fcom.makeUrl('CryptoWallet', 'ConfirmOrder'), data, function (ans) {
            $(location).attr("href", action);
        });
    }
</script>