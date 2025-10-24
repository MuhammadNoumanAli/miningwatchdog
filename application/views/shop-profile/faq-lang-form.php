<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('id', 'sellerProfileLangFrm');
$frm->setFormTagAttribute('class', 'form form--horizontal layout--' . $formLayout);
$frm->developerTags['colClassPrefix'] = 'col-md-';
$frm->developerTags['fld_default_col'] = 12;
$frm->setFormTagAttribute('onsubmit', 'setupSellerFaqLang(this); return(false);');

$submitFld = $frm->getField('btn_submit');
$submitFld->developerTags['noCaptionTag'] = true;

$langFld = $frm->getField('lang_id');
$langFld->setfieldTagAttribute('onChange', "faqLangForm(". $faqId .", this.value);");
?> 

<div class="tabs__content form">
    <div class="row">
        <div class="col-lg-12 col-md-12" id="shopFormBlock"> 
            <div class="tabs tabs-sm tabs--scroll clearfix">
                <ul class="setactive-js">
                    <li><a href="javascript:void(0)" onClick="addUpdateFaqForm(<?php echo $faqId; ?>);"><?php echo Labels::getLabel('LBL_General', $siteLangId); ?></a></li>
                    <li class="is-active">
                        <a href="javascript:void(0);" onclick="faqLangForm(<?php echo $faqId .','. FatApp::getConfig('conf_default_site_lang', FatUtility::VAR_INT, 1); ?>);">
                            <?php echo Labels::getLabel('LBL_Language_Data', $siteLangId); ?>
                        </a>
                    </li>
                </ul>
            </div>
            <?php echo $frm->getFormHtml(); ?>
        </div>
    </div>
</div>