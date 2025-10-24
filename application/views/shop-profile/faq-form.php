<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('onsubmit', 'setupFaq(this); return(false);');
$frm->setFormTagAttribute('class', 'form form--horizontal');
$frm->developerTags['colClassPrefix'] = 'col-sm-6 col-lg-';
$frm->developerTags['fld_default_col'] = 4;

$cancelFld = $frm->getField('btn_cancel');
$cancelFld->setFieldTagAttribute('class', 'faq-cancel-btn');
?> 

<div class="tabs__content form">
    <div class="row">
        <div class="col-lg-12 col-md-12" id="shopFormBlock"> 
            <div class="tabs tabs-sm tabs--scroll clearfix">
                <ul class="setactive-js">
                    <li class="is-active"><a href="javascript:void(0)" onClick="addUpdateFaqForm(<?php echo $faqId; ?>);"><?php echo Labels::getLabel('LBL_General', $siteLangId); ?></a></li>
                    <li>
                        <a href="javascript:void(0);" <?php if($faqId > 0) { ?> onclick="faqLangForm(<?php echo $faqId . ',' . FatApp::getConfig('conf_default_site_lang', FatUtility::VAR_INT, 1); ?>);" <?php } ?>>
                            <?php echo Labels::getLabel('LBL_Language_Data', $siteLangId); ?>
                        </a>
                    </li>
                </ul>
            </div>
            <?php echo $frm->getFormHtml(); ?>
        </div>
    </div>
</div>
<style>
    .faq-cancel-btn{margin-left: 15px !important;}
</style>