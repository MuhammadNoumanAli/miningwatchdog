<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$frmSearch->setFormTagAttribute('id', 'frmSearchProductQuotes');
$frmSearch->setFormTagAttribute('onsubmit', 'searchProductQuotes(this); return(false);');
$frmSearch->changeFieldPosition(7, 3);

$frmSearch->setFormTagAttribute('class', 'form');
$frmSearch->developerTags['colClassPrefix'] = 'col-md-';
$frmSearch->developerTags['fld_default_col'] = 12;
$frmSearch->developerTags['noCaptionTag'] = true;

$keyFld = $frmSearch->getField('keyword');
$keyFld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_Keyword', $siteLangId));
$keyFld->setWrapperAttribute('class', 'col-lg-4');
$keyFld->developerTags['col'] = 4;
$keyFld->developerTags['noCaptionTag'] = true;

$keyFld = $frmSearch->getField('request_from_date');
$keyFld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_Date_From', $siteLangId));
$keyFld->setWrapperAttribute('class', 'col-lg-2');
$keyFld->developerTags['col'] = 2;
$keyFld->developerTags['noCaptionTag'] = true;

$keyFld = $frmSearch->getField('request_to_date');
$keyFld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_Date_To', $siteLangId));
$keyFld->setWrapperAttribute('class', 'col-lg-2');
$keyFld->developerTags['col'] = 2;
$keyFld->developerTags['noCaptionTag'] = true;

$keyFld = $frmSearch->getField('rfq_status');
//$keyFld->setFieldTagAttribute('placeholder', Labels::getLabel('LBL_Date_To', $siteLangId));
$keyFld->setWrapperAttribute('class', 'col-lg-2');
$keyFld->developerTags['col'] = 2;
$keyFld->developerTags['noCaptionTag'] = true;

$keyFld = $frmSearch->getField('prod_type');
$keyFld->setWrapperAttribute('class', 'col-lg-2');
$keyFld->developerTags['col'] = 2;
$keyFld->developerTags['noCaptionTag'] = true;

$submitBtnFld = $frmSearch->getField('btn_submit');
$submitBtnFld->setFieldTagAttribute('class', 'btn--block');
$submitBtnFld->setWrapperAttribute('class', 'col-lg-2');
$submitBtnFld->developerTags['col'] = 2;
$submitBtnFld->developerTags['noCaptionTag'] = true;

$cancelBtnFld = $frmSearch->getField('btn_clear');
$cancelBtnFld->setFieldTagAttribute('class', 'btn--block');
$cancelBtnFld->setWrapperAttribute('class', 'col-lg-2');
$cancelBtnFld->developerTags['col'] = 2;
$cancelBtnFld->developerTags['noCaptionTag'] = true;
?>

<?php $this->includeTemplate('_partial/seller/sellerDashboardNavigation.php'); ?>
<main id="main-area" class="main" role="main">
    <div class="content-wrapper content-space">
        <div class="content-header row">
            <div class="col">
                <?php $this->includeTemplate('_partial/dashboardTop.php'); ?>
                <h2 class="content-header-title"><?php echo Labels::getLabel('LBL_Request_listing', $siteLangId); ?></h2>
            </div>
            <div class="col-auto">
                <div class="btn-group">
                    <a href="<?php echo CommonHelper::generateUrl('RequestForQuotes', 'listing'); ?>" class="btn btn-outline-primary btn--sm"><?php echo Labels::getLabel('LBL_Back_to_offers_management', $siteLangId); ?></a>
                </div>
            </div>
        </div>
        <div class="content-body">
            <div class="row mb-4">
                <div class="col-lg-12">
                    <div class="cards">
                        <div class="cards-content">
                            <div class="replaced">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <?php
                                        $submitFld = $frmSearch->getField('btn_submit');
                                        $submitFld->setFieldTagAttribute('class', 'btn--block btn btn--primary');

                                        $fldClear= $frmSearch->getField('btn_clear');
                                        $fldClear->setFieldTagAttribute('class', 'btn--block btn btn-outline-primary');
                                        echo $frmSearch->getFormHtml();
                                        ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="cards">

                        <div class="cards-content">
                            <div id="listing"><?php echo Labels::getLabel('LBL_Loading..', $siteLangId); ?></div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
