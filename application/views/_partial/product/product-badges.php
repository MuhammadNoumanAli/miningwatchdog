<div class="badges icon-badges ">
    <ul class="d-flex justify-content-center">
        <?php if ((isset($product['subscription_package_id']) && ($product['subscription_package_id'] == SellerPackages::GOLD_PACKAGE)) && $product['seller_verified'] == AppConstants::YES) { ?>
            <li class="Verified">
                <span data-toggle="tooltip" data-placement="top" title="<?php echo Labels::getLabel('LBL_Verified', $siteLangId); ?>">
                    <i class="icn">
                        <svg class="svg">
                            <use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#seller-verified-dark" href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#seller-verified-dark"></use>
                        </svg>
                    </i>
                </span>
                <h4><?php echo Labels::getLabel('LBL_Verified', $siteLangId); ?></h4>
            </li>
        <?php } ?>
        <?php if (isset($product['subscription_package_id']) && ($product['subscription_package_id'] > 0)) { ?>
            <?php if ($product['subscription_package_id'] == SellerPackages::SILVER_PACKAGE) { ?>
                <li class="silver-member">
                    <span data-toggle="tooltip" data-placement="top" title="<?php echo Labels::getLabel('LBL_Silver_Member', $siteLangId); ?>">
                        <i class="icn">
                            <svg class="svg">
                                <use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#silver-member" href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#silver-member"></use>
                            </svg>
                        </i>
                    </span>
                    <h4><?php echo Labels::getLabel('LBL_Silver_Member', $siteLangId); ?></h4>
                </li>
            <?php } elseif ($product['subscription_package_id'] == SellerPackages::GOLD_PACKAGE) { ?>
                <li class="gold-member">
                    <span data-toggle="tooltip" data-placement="top" title="<?php echo Labels::getLabel('LBL_Gold_Member', $siteLangId); ?>">
                        <i class="icn">
                            <svg class="svg">
                                <use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#gold-member" href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#gold-member"></use>
                            </svg>
                        </i>
                    </span>
                    <h4><?php echo Labels::getLabel('LBL_Gold_Member', $siteLangId); ?></h4>
                </li>
        <?php
            }
        }
        ?>

        <?php if ($product['is_founding_member'] == AppConstants::YES) { ?>
            <li class="founding-member">
                <span>
                    <svg class="svg">
                        <use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#founding-member-dark" href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#founding-member-dark"></use>
                    </svg>
                </span>
                <h4><?php echo Labels::getLabel('LBL_Founding_Member', $siteLangId); ?></h4>
            </li>
        <?php } ?>
    </ul>
</div>