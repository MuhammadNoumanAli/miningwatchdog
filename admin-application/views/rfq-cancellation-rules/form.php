<?php defined('SYSTEM_INIT') or die('Invalid Usage.');?> 
<?php
$frm->setFormTagAttribute ( 'onsubmit', 'setupRuleForBuyer(this); return(false);');
$frm->setFormTagAttribute ( 'class', 'web_form form_horizontal' );					
$frm->developerTags['colClassPrefix'] = 'col-md-';							
$frm->developerTags['fld_default_col'] = 12;

$keyFld = $frm->getField('rule_reasons');
$keyFld->setWrapperAttribute('id', 'cancel-reasons-js');

if ($rfqRuleType == User::USER_TYPE_BUYER) {
    $keyFld = $frm->getField('rfqcrule_return_amount');
    $keyFld->htmlAfterField = "<small>" . Labels::getLabel("LBL_Amount_in_percentage_that_need_to_return", $adminLangId) . "</small>";
}

?>
<section class="section">
    <div class="sectionhead">
        <h4><?php echo Labels::getLabel('LBL_RFQ_Cancel_Rule_Form', $adminLangId); ?></h4>
    </div>
    <div class="sectionbody space">
        <div class="row">
            <div class="col-sm-12">
                <div class="tabs_nav_container responsive flat">
                    <div class="tabs_panel_wrap">
                        <div class="tabs_panel rfq-cancel-rule-form">
                            <?php echo $frm->getFormHtml(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>