<div class="product-price">
    <?php
    if (CommonHelper::isDisplayPrice($product)) { ?>
        <span class="product-price__sell"><?php echo CommonHelper::displayMoneyFormat($product['theprice']); ?></span>
        <?php
        $usdtCoinPrice = CryptoPriceConverter::getUsdtCoinPrice();
        $usdtCoinAmount = CryptoPriceConverter::convertToUsdtCoin($usdtCoinPrice, $product['theprice']);
        if ($usdtCoinAmount > 0) { ?>
            <span class="product-price__sell" style="width:100%"><?php echo Labels::getLabel('Lbl_USDT_COINS', $siteLangId) . ': ' . $usdtCoinAmount; ?></span>
        <?php } ?>
        <?php if ($product['theprice'] != $product['selprod_price']) { ?>
            <span class="product-price__original"><?php echo CommonHelper::displayMoneyFormat($product['selprod_price']); ?></span>
        <?php } ?>
        <?php $discount =  CommonHelper::showProductDiscountedText($product, $siteLangId); ?>
        <?php if (!empty($discount)) { ?> <span class="product-price__off"><?php echo CommonHelper::showProductDiscountedText($product, $siteLangId); ?></span> <?php } ?>
    <?php } else { ?>
        <a onclick="enquireShop(<?php echo $product['shop_id']; ?>, <?php echo $product['selprod_id']; ?> )" href="javascript:void(0)" class="link" tabindex="0"><?php echo Labels::getLabel("LBL_Contact_for_Price", $siteLangId); ?></a>
    <?php } ?>
</div>
<?php
if (!empty($product['product_daily_profit'])) {
    $dailyprofit = str_replace('$', '', $product['product_daily_profit']);
    if ($dailyprofit < 1) {
        $style = 'style="background:#fa3131; padding: 5px 10px;"';
    } else if ($dailyprofit >= 1  && $dailyprofit < 5) {
        $style = 'style="background:#F8FF53; padding: 5px 10px;"';
    } else if ($dailyprofit >= 5  && $dailyprofit < 10) {
        $style = 'style="background:#ADF802; padding: 5px 10px;"';
    } else {
        $style = 'style="background:#8cff58; padding: 5px 10px;"';
    }
?>
    <?php /* <div class="small">
        <?php echo Labels::getLabel('LBL_Profitability_(Per_Day)', $siteLangId) . ': ' ?>
        <span <?php echo $style; ?>><?php echo $product['product_daily_profit']; ?></span>
    </div> */ ?>
<?php } ?>