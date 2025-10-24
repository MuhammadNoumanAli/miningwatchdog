<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="cards-header">
    <h5 class="cards-title"><?php echo Labels::getLabel('LBL_Request_Withdrawal', $siteLangId); ?></h5>
</div>
<div class="cards-content ">
    <?php
    $frm->setFormTagAttribute('class', 'form');
    $frm->developerTags['colClassPrefix'] = 'col-md-';
    $frm->developerTags['fld_default_col'] = 12;
    $frm->setFormTagAttribute('onsubmit', 'setupWithdrawalReq(this); return(false);');

    $submitBtnFld = $frm->getField('btn_submit');
    $submitBtnFld->setFieldTagAttribute('class', 'btn btn--primary btn-block');
    $submitBtnFld->setWrapperAttribute('class', 'col-6 col-lg-2');
    $submitBtnFld->developerTags['col'] = 3;

    $cancelBtnFld = $frm->getField('btn_cancel');
    $cancelBtnFld->setFieldTagAttribute('onClick', 'closeForm()');
    $cancelBtnFld->setFieldTagAttribute('class', 'btn btn-outline-primary btn-block');
    $cancelBtnFld->setWrapperAttribute('class', 'col-6 col-lg-2');
    $cancelBtnFld->developerTags['col'] = 3;

    echo $frm->getFormHtml();
    ?> 
</div>
