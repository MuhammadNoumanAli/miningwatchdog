<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php $this->includeTemplate('_partial/dashboardNavigation.php'); ?>
<main id="main-area" class="main" role="main">
    <div class="content-wrapper content-space">
        <div class="content-body">
            <div class="section-head section--head--center mt-4 mb-5">
                <div class="section__heading">
                    <?php echo html_entity_decode($pageData['epage_content']); ?>
                </div>
            </div>
            <!-- [ NEW PACKAGE DESIGN -->
            <div class="cards">
                <div class="flex-container">
                    <?php
                    /*
                    $staticContent = array(
                        'LBL_exclusive_mini_website' => array(
                            SellerPackages::FREE_PACKAGE => AppConstants::YES,
                            SellerPackages::SILVER_PACKAGE => AppConstants::YES,
                            SellerPackages::GOLD_PACKAGE => AppConstants::YES,
                            SellerPackages::BASIC_PAID_PACKAGE => AppConstants::YES,
                        ),
                        'LBL_Mini_Webpage_Design_Assistance_Access_Free_Images' => array(
                            SellerPackages::FREE_PACKAGE => AppConstants::NO,
                            SellerPackages::SILVER_PACKAGE => AppConstants::NO,
                            SellerPackages::GOLD_PACKAGE => AppConstants::YES,
                            SellerPackages::BASIC_PAID_PACKAGE => AppConstants::NO,
                        ),
                        'LBL_Sub_Users' => array(
                            SellerPackages::FREE_PACKAGE => Labels::getlabel('LBL_Unlimited', $siteLangId),
                            SellerPackages::SILVER_PACKAGE => Labels::getlabel('LBL_Unlimited', $siteLangId),
                            SellerPackages::GOLD_PACKAGE => Labels::getlabel('LBL_Unlimited', $siteLangId),
                            SellerPackages::BASIC_PAID_PACKAGE => Labels::getlabel('LBL_Unlimited', $siteLangId),
                        ),
                        'LBL_Trade_show_information_Limited' => array(
                            SellerPackages::FREE_PACKAGE => AppConstants::NO,
                            SellerPackages::SILVER_PACKAGE => AppConstants::YES,
                            SellerPackages::GOLD_PACKAGE => AppConstants::YES,
                            SellerPackages::BASIC_PAID_PACKAGE => AppConstants::NO,
                        ),
                        'LBL_Receive_&_reply_quote_Requests_RFQ' => array(
                            SellerPackages::FREE_PACKAGE => Labels::getlabel('LBL_Services', $siteLangId),
                            SellerPackages::SILVER_PACKAGE => Labels::getlabel('LBL_Products/Services', $siteLangId),
                            SellerPackages::GOLD_PACKAGE => Labels::getlabel('LBL_Products/Services', $siteLangId),
                            SellerPackages::BASIC_PAID_PACKAGE => Labels::getlabel('LBL_Services', $siteLangId),
                        ),
                        'LBL_Keyword_ad_investment_included_in_your_plan' => array(
                            SellerPackages::FREE_PACKAGE => AppConstants::NO,
                            SellerPackages::SILVER_PACKAGE => "10%",
                            SellerPackages::GOLD_PACKAGE => "30%",
                            SellerPackages::BASIC_PAID_PACKAGE => AppConstants::NO,
                        ), //
                        'LBL_Authentication_&_verification_account_services' => array(
                            SellerPackages::FREE_PACKAGE => AppConstants::NO,
                            SellerPackages::SILVER_PACKAGE => AppConstants::NO,
                            SellerPackages::GOLD_PACKAGE => AppConstants::YES,
                            SellerPackages::BASIC_PAID_PACKAGE => AppConstants::NO,
                        ),
                        'LBL_Customer_service' => array(
                            SellerPackages::FREE_PACKAGE => Labels::getlabel('LBL_Via_email', $siteLangId),
                            SellerPackages::SILVER_PACKAGE => Labels::getlabel('LBL_Via_email', $siteLangId),
                            SellerPackages::GOLD_PACKAGE => Labels::getlabel('LBL_Dedicated', $siteLangId),
                            SellerPackages::BASIC_PAID_PACKAGE => Labels::getlabel('LBL_Via_email', $siteLangId),
                        ),
                        'LBL_B2B_conference_access' => array(
                            SellerPackages::FREE_PACKAGE => AppConstants::NO,
                            SellerPackages::SILVER_PACKAGE => AppConstants::NO,
                            SellerPackages::GOLD_PACKAGE => AppConstants::YES,
                            SellerPackages::BASIC_PAID_PACKAGE => AppConstants::NO,
                        ),
                        'LBL_Monthly_news_&_updates_from_your_industry' => array(
                            SellerPackages::FREE_PACKAGE => AppConstants::NO,
                            SellerPackages::SILVER_PACKAGE => AppConstants::NO,
                            SellerPackages::GOLD_PACKAGE => AppConstants::YES,
                            SellerPackages::BASIC_PAID_PACKAGE => AppConstants::NO,
                        ), //
                        'LBL_Sales_insights_of_your_industry' => array(
                            SellerPackages::FREE_PACKAGE => AppConstants::NO,
                            SellerPackages::SILVER_PACKAGE => AppConstants::NO,
                            SellerPackages::GOLD_PACKAGE => AppConstants::YES,
                            SellerPackages::BASIC_PAID_PACKAGE => AppConstants::NO,
                        ),
                    );
                    */
                    $plans = $packagesNewArr['plans'];
                    $cheapPlan = $packagesNewArr['cheapPlan'];
                    $activePlanIds = array_keys($packagesNewArr['spackage_name']['packages']);
                    unset($packagesNewArr['plans']);
                    unset($packagesNewArr['cheapPlan']);
                    foreach ($packagesNewArr as $key => $packageRow) {
                        $headerContainerClss = '';
                        $headerColumnClss = 'flex-colum--hovered';
                        if ($key == 'spackage_name') {
                            $headerContainerClss = 'flex-row--header';
                            $headerColumnClss = 'flex-colum--title feature';
                        }
                        ?>
                        <div class="flex-row <?php echo $headerContainerClss; ?>">
                            <div class="flex-colum flex-colum--first <?php echo $headerColumnClss; ?>">
                                <?php if ($key == 'spackage_name') { ?>
                                    <h3 class="text-left"> <?php echo Labels::getLabel('LBL_Plan', $siteLangId); ?></h3>
                                    <h4 class="text-left price-total"><?php echo Labels::getLabel('LBL_Platform_Advantages_and_Services', $siteLangId); ?></h4>
                                <?php } else { ?>
                                    <div class="flex-colum__trigger flex-colum__trigger-js text-capitalize">
                                        <?php echo $packageRow['label']; ?>
                                    </div>
                                <?php } ?>
                            </div>
                            <?php
                            $packageArr = $packageRow['packages'];
                            $packageTextArr = (isset($packageRow['packages_text'])) ? $packageRow['packages_text'] : [];
                            $keysArr = array('exclusive_mini_website', 'mini_webpage_design_assistance', 'trade_show_information', 'keyword_ad_investment_included_in_your_plan', 'authentication_verification_account_services', '2B2_conference_access', 'monthly_news_updates_from_your_industry', 'sales_insights_of_your_industry');
                            foreach ($packageArr as $planId => $rowValue) {
                                //$activePlanIds[] = $planId;
                                ?>
                                <?php if ($key == 'spackage_name') { ?>
                                    <div class="flex-colum flex-colum--title color1 text-capitalize">
                                        <h6><?php echo $rowValue; ?> <small><?php echo $packageTextArr[$planId]; ?></small></h6>
                                        <h4><?php echo SellerPackagePlans::getCheapPlanPriceWithPeriod($cheapPlan[$planId], $cheapPlan[$planId][SellerPackagePlans::DB_TBL_PREFIX . 'price']);
                                    ?> </h4>
                                    </div>
                                <?php } else { ?>
                                    <div class="flex-colum color1 text-capitalize">
                                        <?php echo $rowValue; ?>
                                    </div>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    <?php } ?>

                    <!-- [ STATIC CONTENT LOOP START -->
                    <?php /* if (!empty($activePlanIds)) { ?>
                        <?php foreach ($staticContent as $labelKey => $staticContentRow) { ?>
                            <div class="flex-row <?php echo $headerContainerClss; ?>">
                                <div class="flex-colum flex-colum--first <?php echo $headerColumnClss; ?>">
                                    <div class="flex-colum__trigger flex-colum__trigger-js text-capitalize">
                                        <?php echo Labels::getlabel($labelKey, $siteLangId); ?>
                                    </div>
                                </div>
                                <?php
                                $packageArr = $staticContentRow;
                                $keysArr = array('LBL_exclusive_mini_website', 'LBL_Mini_Webpage_Design_Assistance_Access_Free_Images', 'LBL_Trade_show_information_Limited', 'LBL_Authentication_&_verification_account_services', 'LBL_B2B_conference_access', 'LBL_Monthly_news_&_updates_from_your_industry', 'LBL_Sales_insights_of_your_industry');
                                krsort($packageArr);

                                foreach ($activePlanIds as $planId) {
                                    $rowValue = (isset($packageArr[$planId])) ? $packageArr[$planId] : '';
                                    ?>
                                    <div class="flex-colum color1">
                                        <?php
                                        if (in_array($labelKey, $keysArr)) {
                                            $imgUrl = ($rowValue == AppConstants::YES) ? 'tick-green.svg' : 'cross-red.svg';
                                            $rowValue = '<img src="' . CommonHelper::generateFullUrl() . '/images/' . $imgUrl . '" class="colum-icon">';
                                        } elseif (in_array($labelKey, array('LBL_Keyword_ad_investment_included_in_your_plan', 'LBL_Customer_service', 'LBL_Receive_&_reply_quote_Requests_RFQ'))) {
                                            if ($rowValue == AppConstants::YES) {
                                                $rowValue = '<img src="' . CommonHelper::generateFullUrl() . '/images/tick-green.svg" class="colum-icon">';
                                            } else if (is_numeric($rowValue) && $rowValue == AppConstants::NO) {
                                                $rowValue = '<img src="' . CommonHelper::generateFullUrl() . '/images/cross-red.svg" class="colum-icon">';
                                            } else {
                                                $rowValue = $rowValue;
                                            }
                                        }
                                        echo $rowValue;
                                        ?>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                        <?php } ?>
                    <?php } */ ?>
                    <!-- ] -->


                    <div class="flex-row">
                        <div class="flex-colum flex-colum--first flex-colum--hovered">
                            <div class="flex-colum__trigger flex-colum__trigger-js">

                            </div>
                        </div>
                        <?php
                        if (!empty($plans)) {
                            foreach ($plans as $pId => $pricePlans) {
                                ?>
                                <div class="flex-colum color1 d-flex plan-validity" id="plan-container--js_<?php echo $pId; ?>">
                                    <ul class="plan-choose">
                                        <?php foreach ($pricePlans as $pricePlan) { ?>
                                            <li>
                                                <label class="radio">
                                                    <input value="<?php echo $pricePlan[SellerPackagePlans::DB_TBL_PREFIX . 'id']; ?>" name="packages" <?php
                                                    if ($currentActivePlanId == $pricePlan[SellerPackagePlans::DB_TBL_PREFIX . 'id']) {
                                                        echo'checked=checked ';
                                                    }
                                                    ?> type="radio">
                                                    <i class="input-helper"></i> <?php echo SellerPackagePlans::getPlanPriceWithPeriod($pricePlan, $pricePlan[SellerPackagePlans::DB_TBL_PREFIX . 'price']); ?></label>
                                            </li>
                                        <?php } ?>
                                    </ul> 
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>

                    <div class="flex-row">
                        <div class="flex-colum flex-colum--first flex-colum--hovered">
                            <div class="flex-colum__trigger flex-colum__trigger-js text-capitalize">
                            </div>
                        </div>
                        <?php
                        if ($currentActivePlanId) {
                            $buyPlanText = Labels::getLabel('LBL_Change_Plan', $siteLangId);
                        } else {
                            $buyPlanText = Labels::getLabel('LBL_Buy_Plan', $siteLangId);
                        }
                        ?>
                        <?php
                        if (!empty($plans)) {
                            foreach ($plans as $planId => $pricePlans) {
                                ?>
                                <div class="flex-colum color1"><a href="javascript:void(0)"  data-id="<?php echo $planId; ?>" class="btn btn--primary-bordered btn--small btn-bottom buySubscription--js"><?php echo $buyPlanText; ?></a></div>
                                    <?php
                                }
                            }
                            ?>                       
                    </div>
                </div>
            </div>
            <!-- NEW PACKAGE DESIGN END ] -->
        </div>
    </div>
</main>

<script>
    var currentActivePlanId = <?php echo ($currentActivePlanId) ? $currentActivePlanId : 0; ?>
</script>