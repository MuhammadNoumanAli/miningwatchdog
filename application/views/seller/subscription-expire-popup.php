<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php
if ($currentActivePlan) {
    if (strtotime(date("Y-m-d")) >= strtotime('-14 day', strtotime($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'till_date']))) {
        if ($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'type'] == SellerPackages::PAID_TYPE && FatDate::diff(date("Y-m-d"), $currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'till_date']) > 0) {
            $message = sprintf(Labels::getLabel('MSG_Your_Subscription_is_going_to_expire_in_%s_day(s),Please_maintain_your_wallet_to_continue_your_subscription,_Amount_required_%s', $siteLangId), FatDate::diff(date("Y-m-d"), $currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'till_date']), CommonHelper::displayMoneyFormat($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'price']));
        } elseif ($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'type'] == SellerPackages::PAID_TYPE && FatDate::diff(date("Y-m-d"), $currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'till_date']) == 0) {
            $message = sprintf(Labels::getLabel('MSG_Your_Subscription_is_going_to_expire_today,_Please_maintain_your_wallet_to_continue_your_subscription,_Amount_required_%s', $siteLangId), CommonHelper::displayMoneyFormat($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'price']));
        } elseif ($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'type'] == SellerPackages::PAID_TYPE && FatDate::diff(date("Y-m-d"), $currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'till_date']) < 0 && $autoRenew) {
            $message = sprintf(Labels::getLabel('MSG_Your_Subscription_has_been_expired,Please_purchase_new_plan_or_maintain_your_wallet_to_continue_your_subscription,_Amount_required_%s', $siteLangId), CommonHelper::displayMoneyFormat($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'price']));
        } elseif ($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'type'] == SellerPackages::PAID_TYPE && FatDate::diff(date("Y-m-d"), $currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'till_date']) < 0 && !$autoRenew) {
            $message = sprintf(Labels::getLabel('MSG_Your_Subscription_has_been_expired,Please_purchase_new_plan_or_add_%s_in_your_wallet_before_renewing_your_subscription', $siteLangId), CommonHelper::displayMoneyFormat($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'price']));
        } elseif ($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'type'] == SellerPackages::FREE_TYPE && FatDate::diff(date("Y-m-d"), $currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'till_date']) > 0) {
            $message = sprintf(Labels::getLabel('MSG_Your_Free_Subscription_is_going_to_expire_in_%s_day(s),Please_Purchase_new_Subscription_to_continue_services', $siteLangId), FatDate::diff(date("Y-m-d"), $currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'till_date']));
        } elseif ($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'type'] == SellerPackages::FREE_TYPE && FatDate::diff(date("Y-m-d"), $currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'till_date']) == 0) {
            $message = sprintf(Labels::getLabel('MSG_Your_Free_Subscription_is_going_to_expire_today,_Please_Purchase_new_Subscription_to_continue_services', $siteLangId));
        } elseif ($currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'type'] == SellerPackages::FREE_TYPE && FatDate::diff(date("Y-m-d"), $currentActivePlan[OrderSubscription::DB_TBL_PREFIX . 'till_date']) < 0) {
            $message = Labels::getLabel('MSG_Your_Free_Subscription_has_been_expired,Please_Purchase_new_Subscription_to_continue_services', $siteLangId);
        }
        ?> <?php
    }
}
?>
<?php if (isset($message)) { ?>
    <div class="text-center">
        <h5><?php echo Labels::getLabel('MSG_Subscription_expire_alert', $siteLangId); ?></h5>
        <p class="highlighted-note"> <?php echo $message; ?> </p>
    </div>
    <?php
}?>