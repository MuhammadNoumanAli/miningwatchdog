<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?> <div class="after-header"></div>

<section class="section section-gray pt-5">
            <div class="container container--xsmall">

                <div class="step-container" id="regFrmBlock" > <?php echo Labels::getLabel('LBL_Loading..', $siteLangId); ?>

                </div>

            </div>
        </section>




<?php if (!empty($postedData)) {
    echo FatUtility::createHiddenFormFromData($postedData, array('name' => 'frmSellerAccount'));
}
