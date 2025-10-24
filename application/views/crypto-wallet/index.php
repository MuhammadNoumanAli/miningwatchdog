<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frmSrch->setFormTagAttribute('onSubmit', 'search(this); return false;');
$frmSrch->setFormTagAttribute('class', 'form');
$frmSrch->developerTags['colClassPrefix'] = 'col-md-';
$frmSrch->developerTags['fld_default_col'] = 12;

$keyFld = $frmSrch->getField('keyword');
$keyFld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_Keyword', $siteLangId));
$keyFld->setWrapperAttribute('class', 'col-lg-6');
$keyFld->developerTags['col'] = 6;
$keyFld->developerTags['noCaptionTag'] = true;

$keyFld = $frmSrch->getField('debit_credit_type');
$keyFld->setWrapperAttribute('class', 'col-lg-6');
$keyFld->developerTags['col'] = 6;
$keyFld->developerTags['noCaptionTag'] = true;

$keyFld = $frmSrch->getField('date_from');
$keyFld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_From_Date', $siteLangId));
$keyFld->setWrapperAttribute('class', 'col-lg-4');
$keyFld->developerTags['col'] = 4;
$keyFld->developerTags['noCaptionTag'] = true;

$keyFld = $frmSrch->getField('date_to');
$keyFld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_To_Date', $siteLangId));
$keyFld->setWrapperAttribute('class', 'col-lg-4');
$keyFld->developerTags['col'] = 4;
$keyFld->developerTags['noCaptionTag'] = true;

$submitBtnFld = $frmSrch->getField('btn_submit');
$submitBtnFld->setFieldTagAttribute('class', 'btn--block btn btn--primary');
$submitBtnFld->setWrapperAttribute('class', 'col-lg-2');
$submitBtnFld->developerTags['col'] = 2;
$submitBtnFld->developerTags['noCaptionTag'] = true;

$cancelBtnFld = $frmSrch->getField('btn_clear');
$cancelBtnFld->setFieldTagAttribute('onclick', 'clearSearch();');
$cancelBtnFld->setFieldTagAttribute('class', 'btn--block btn btn-outline-primary');
$cancelBtnFld->setWrapperAttribute('class', 'col-lg-2');
$cancelBtnFld->developerTags['col'] = 2;
$cancelBtnFld->developerTags['noCaptionTag'] = true;

$this->includeTemplate('_partial/dashboardNavigation.php');
?> 
<main id="main-area" class="main" role="main">
    <div class="content-wrapper content-space">
        <div class="content-header row">
            <div class="col"> 
                <h2 class="content-header-title"><?php echo Labels::getLabel('LBL_CRYPTO_WALLET', $siteLangId); ?></h2>
            </div>
        </div>
        <div class="content-body">
            <div class="row mb-4">
                <div class="col-lg-12">
                    <div class="cards">
                        <div class="cards-content">
                            <div id="credits-info"></div>
                            <div class="row">
                                <div class="col-lg-6 mb-3 mb-lg-0">
                                    <div class="balancebox border h-100 rounded text-center p-3">
                                        <p><?php echo Labels::getLabel('LBL_Available_Balance', $siteLangId); ?>: </p>
                                        <h3>
                                            <?php echo $userAvailableBalance; ?>
                                        </h3>
                                        <div class="row">
                                            <div class="col-md-12 mb-3 mb-md-0">
                                                <a href="javascript:void(0)" onClick="withdrawalReqForm()" class="btn btn--secondary">
                                                    <?php echo Labels::getLabel('LBL_Withdraw', $siteLangId); ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="replaced amount-added-box border h-100 rounded text-center p-3">
                                        <h6 class="cards-title mb-4">
                                            <?php echo Labels::getLabel('LBL_ADD_COINS', $siteLangId); ?>
                                        </h6>
                                        <div id="rechargeWalletDiv" class="cellright nopadding--bottom">
                                            <?php
                                            $frmRechargeWallet->setFormTagAttribute('onSubmit', 'setUpWalletRecharge(this); return false;');
                                            $frmRechargeWallet->setFormTagAttribute('class', 'form');
                                            $frmRechargeWallet->developerTags['colClassPrefix'] = 'col-md-';
                                            $frmRechargeWallet->developerTags['fld_default_col'] = 12;
                                            $frmRechargeWallet->setRequiredStarPosition(Form::FORM_REQUIRED_STAR_WITH_NONE);

                                            $amountFld = $frmRechargeWallet->getField('amount');
                                            $amountFld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_ENTER_COIN', $siteLangId));
                                            $amountFld->developerTags['noCaptionTag'] = true;
                                            $amountFld->developerTags['col'] = 7;
                                            $buttonFld = $frmRechargeWallet->getField('btn_submit');
                                            $buttonFld->setFieldTagAttribute('class', 'btn--block block-on-mobile');
                                            $buttonFld->developerTags['noCaptionTag'] = true;
                                            $buttonFld->developerTags['col'] = 5;
                                            echo $frmRechargeWallet->getFormHtml();
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="gap"></div>
                </div>
            </div>
            <div class="row mb-4 d-none withdrawForm">
                <div class="col-lg-12">
                    <div class="cards">
                        <div id="withdrawalReqForm"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="cards">
                        <div class="cards-content">
                            <div class="replaced">
                                <h5 class="cards-title mb-2"><?php echo Labels::getLabel('LBL_Search_Transactions', $siteLangId); ?></h5>
                                <?php echo $frmSrch->getFormHtml(); ?>
                            </div>
                        </div>                                       
                    </div>                                   
                </div>
            </div>
            <div class="gap"></div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="cards">

                        <div class="cards-content">
                            <div id="creditListing"><?php echo Labels::getLabel('LBL_Loading..', $siteLangId); ?></div>
                            <span class="gap"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
