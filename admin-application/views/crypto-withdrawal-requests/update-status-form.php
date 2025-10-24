<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<section class="section">
    <div class="sectionhead">
        <h4><?php echo Labels::getLabel('LBL_Crypto_Withdrawal_Requests', $adminLangId); ?>
        </h4>
    </div>
    <div class="sectionbody space">
        <div class="tabs_nav_container responsive flat">
            <div class="tabs_panel_wrap">
                <?php
                $frm->setFormTagAttribute('onsubmit', 'updateStatus(this); return(false);');
                $frm->setFormTagAttribute('class', 'web_form form_horizontal layout--' . $formLayout);
                $frm->developerTags['colClassPrefix'] = 'col-md-';
                $frm->developerTags['fld_default_col'] = 12;
                echo $frm->getFormHtml();
                ?>
            </div>

        </div>
    </div>
</section>