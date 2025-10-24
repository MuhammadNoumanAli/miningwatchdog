<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$this->includeTemplate('_partial/dashboardNavigation.php');
$merchantId = isset($userData[$keyName . '_merchantId']) ? $userData[$keyName . '_merchantId'] : '';
$aggregatorId = isset($userData[$keyName . '_aggregatorId']) ? $userData[$keyName . '_aggregatorId'] : '';
$serviceAccInfo = isset($userData['service_account']) ? $userData['service_account'] : '';
?>
<main id="main-area" class="main" role="main">
    <div class="content-wrapper content-space">
        <div class="content-header row">
            <div class="col">
                <h2 class="content-header-title"><?php echo $pluginName; ?></h2>
            </div>
        </div>
        <div class="content-body">
            <div class="row mb-4">
                <div class="col-lg-12">
                    <div class="cards">
                        <div class="cards-content d-flex justify-content-between align-items-center">
                            <h6 class="m-0">
                                <?php if (!empty($aggregatorId)) { ?>
                                    <div>
                                        <?php echo Labels::getLabel('LBL_AGGREGATOR_ID', $siteLangId) . ': '; ?>
                                        <span class="badge bg-light text-dark"><?php echo $aggregatorId; ?></span>
                                        <span class="form-text text-muted">
                                            <?php echo Labels::getLabel('LBL_MCA(MULTI-CLIENT_ACCOUNT)', $siteLangId); ?>
                                        </span>
                                    </div>
                                <?php
                                }

                                if (!empty($merchantId)) { ?>
                                    <div>
                                        <?php echo Labels::getLabel('Lbl_MERCHANT_ID', $siteLangId) . ': '; ?>
                                        <span class="badge bg-light text-dark"><?php echo $merchantId; ?></span>
                                    </div>
                                <?php } else if (empty($aggregatorId)) { ?>
                                    <a class="btn btn-outline-primary btn--sm" href="<?php echo CommonHelper::generateUrl($keyName, 'getAccessToken') ?>" title="<?php echo Labels::getLabel('Lbl_SETUP_MERCHANT_ACCOUNT', $siteLangId); ?>"><?php echo Labels::getLabel('Lbl_SETUP_MERCHANT_ACCOUNT', $siteLangId); ?></a>
                                <?php } ?>
                            </h6>

                            <div>
                                <a class="btn btn-gray" href="javascript:void(0)" onclick="serviceAccountForm();" id="userAccInfoBtn">
                                    <?php echo Labels::getLabel('Lbl_SERVICE_ACCOUNT_INFO', $siteLangId); ?>
                                </a>

                                <?php if (!empty($aggregatorId) && !empty($serviceAccInfo)) { ?>
                                    <a class="btn btn-outline-gray" href="javascript:void(0)" onclick="subUsersAccountList();" id="subUsersAccListBtn" title="<?php echo Labels::getLabel('Lbl_PLESE_SELECT_MERCHANT_SUB_USER_ACCOUNT', $siteLangId); ?>" data-bs-toggle="tooltip">
                                        <?php echo Labels::getLabel('Lbl_SELECT_SUB_USER_ACCOUNT', $siteLangId); ?>
                                    </a>
                                <?php } ?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <?php if (!empty($merchantId) && !empty($serviceAccInfo)) { ?>
                <div class="row mb-4">
                    <div class="col-lg-12">
                        <div class="cards">
                            <div class="cards-content">
                                <h5 class="cards-title mb-3">
                                    <?php echo Labels::getLabel('LBL_BATCH_SETUP', $siteLangId); ?>
                                </h5>
                                <div id="batchSetup"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="cards">
                            <div class="cards-content">
                                <div id="listing"></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</main>

<?php if (!empty($merchantId) && empty($serviceAccInfo)) { ?>
    <script>
        serviceAccountForm();
    </script>
<?php }

