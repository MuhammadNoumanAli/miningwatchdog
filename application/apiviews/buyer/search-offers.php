<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

foreach ($offers as $key => $offer) {
    $offers[$key]['offerImage'] = CommonHelper::generateFullFileUrl('image', 'coupon', array($offer['coupon_id'], $siteLangId, 'NORMAL'));
    $offers[$key]['coupon_min_order_value'] = CommonHelper::displayMoneyFormat($offer['coupon_min_order_value'], false, false, false);
    $offers[$key]['coupon_discount_value'] = ($offer['coupon_discount_in_percent'] == AppConstants::PERCENTAGE) ? $offer['coupon_discount_value'] : CommonHelper::displayMoneyFormat($offer['coupon_discount_value'], false, false, false);
}

$data = array(
    'offers'=> array_values($offers),
);

if (empty($offers)) {
    $status = AppConstants::OFF;
}
