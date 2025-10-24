<div class="products__price">
    <?php
    if (CommonHelper::isDisplayPrice($product)) {
        echo CommonHelper::displayMoneyFormat($product['theprice']); ?>
        <?php if ($product['special_price_found']) { ?>
            <span class="products__price_old"> <?php echo CommonHelper::displayMoneyFormat($product['selprod_price']); ?></span>
            <div class="product_off"><?php echo CommonHelper::showProductDiscountedText($product, $siteLangId); ?></div>
    <?php }
    } ?>
    <?php /* if($product['selprod_sold_count']>0){?>
      <span class="products__price_sold"><?php echo $product['selprod_sold_count'];?> <?php echo Labels::getLabel('LBL_Sold',$siteLangId);?></span>
      <?php } */ ?>
</div>
<div class="seller-name">
    <?php echo (!empty($product['seller_country'])) ? '<img loading="lazy" src="' . CommonHelper::generateFullUrl() . '/public/images/flags/' . strtolower($product['seller_country']) . '.png">' : ''; ?>
    <a href="<?php echo CommonHelper::generateUrl('shops', 'sellerProfile', array($product['shop_id'])); ?>" class="seller-profile"><?php echo $product['shop_name']; ?></a>
</div>