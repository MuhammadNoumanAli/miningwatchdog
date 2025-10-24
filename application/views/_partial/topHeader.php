<div class="outdated">
    <div class="outdated-inner">
        <div class="outdated-messages">
            <h2>The browser you are using is not supported. Some critical security features are not available for your
                browser version.</h2>
            <p>We want you to have the best possible experience with <?php echo FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, FatUtility::VAR_STRING, ''); ?>.
                For this you'll need to use a supported browser and upgrade to the latest version. </p>
            <ul class="list-browser">
                <li><a href="https://www.google.com/chrome" target="_blank" rel="noopener noreferrer"><i class="icn chrome"></i>
                        <p><strong>Chrome</strong><br>
                            <span>Get the latest version</span>
                        </p>
                    </a></li>
                <li><a href="https://getfirefox.com" target="_blank" rel="noopener noreferrer"><i class="icn firefox"></i>
                        <p><strong>Firefox</strong><br>
                            <span>Get the latest version</span>
                        </p>
                    </a></li>
                <li><a href="http://support.apple.com/downloads/#safari" target="_blank" rel="noopener noreferrer"><i class="icn safari"></i>
                        <p><strong>Safari</strong><br>
                            <span>Get the latest version</span>
                        </p>
                    </a></li>
                <li><a href="http://getie.com" target="_blank" rel="noopener noreferrer"><i class="icn internetexplorer"></i>
                        <p><strong>Internet Explorer</strong><br>
                            <span>Get the latest version</span>
                        </p>
                    </a></li>
            </ul>
        </div>
    </div>
</div>

<div id="loader-wrapper">
    <div class="loading-container">
        <div class="loading-text"></div>
        <div class="loader-container">
            <div class="loader"></div>
        </div>
        <div class="quote"><?php echo Labels::getLabel("LBL_Our_data_is_undergoing_a_meticulous_process._We_are_almost_done_refining_it_for_your_viewing_pleasure.", $siteLangId); ?></div>
    </div>
</div>
<!--header start here-->
<header id="header" class="header no-print" role="site-header">
    <?php
    if (FatApp::getConfig('CONF_AUTO_RESTORE_ON', FatUtility::VAR_INT, 1) && CommonHelper::demoUrl()) {
        $this->includeTemplate('restore-system/top-header.php');
    }
    ?>
    <?php if ($isActiveTopHeader) {
        $orderUrl = CommonHelper::generateUrl('Buyer', 'orders');
        if (UserAuthentication::isUserLogged()) {
            if (User::canViewSupplierTab()) {
                $orderUrl = CommonHelper::generateUrl('seller', 'sales');
            }
        }
    ?>
    <div class="header__secondary">
        <div class="container">
            <div id="secondary-menu-js" class="header-row header-offset">
                <div class="header-row__cell header-row__cell-2">
                    <div class="menu-secondary">
                        <ul>
                            <?php
                                $isSeller = false;
                                if (UserAuthentication::isUserLogged() && User::canViewSupplierTab()) {
                                    $isSeller = true;
                                }
                                $isAffiliate = false;
                                if (UserAuthentication::isUserLogged() && User::canViewAffiliateTab()) {
                                    $isAffiliate = true;
                                }
                                $isAdvertiser = false;
                                if (UserAuthentication::isUserLogged() && User::canViewAdvertiserTab()) {
                                    $isAdvertiser = true;
                                }
                                ?>
                            <?php if (!$isSeller) { ?>
                            <li class="menu-secondary__item"><a href="<?php echo CommonHelper::generateUrl("Supplier"); ?>">
                                    <span class="site-icon site-icon--small">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 15 17.53">
                                            <path
                                                d="M10.523,11.6V13.23a4.892,4.892,0,0,0-4.892,4.892H4A6.523,6.523,0,0,1,10.523,11.6Zm0-.815a4.892,4.892,0,1,1,4.892-4.892A4.891,4.891,0,0,1,10.523,10.784Zm0-1.631A3.261,3.261,0,1,0,7.261,5.892,3.261,3.261,0,0,0,10.523,9.154Zm2.116,6.37a2.862,2.862,0,0,1,0-1.323l-.809-.467.815-1.412.809.467a2.85,2.85,0,0,1,1.146-.662v-.934H16.23v.934a2.847,2.847,0,0,1,1.146.662l.809-.467L19,13.733l-.809.467a2.862,2.862,0,0,1,0,1.322l.809.467L18.185,17.4l-.809-.467a2.85,2.85,0,0,1-1.146.662v.934H14.6V17.6a2.85,2.85,0,0,1-1.146-.662l-.809.467-.815-1.412.809-.466Zm2.776.561a1.223,1.223,0,1,0-1.223-1.223A1.223,1.223,0,0,0,15.415,16.084Z"
                                                transform="translate(-4 -1)"></path>
                                        </svg>
                                    </span>
                                    <?php echo Labels::getLabel("LBL_Become_a_Seller", $siteLangId); ?></a></li>
                            <?php } ?>
                            <li class="menu-secondary__item">

                                <a href="<?php echo CommonHelper::generateUrl('Account', 'Messages'); ?>">


                                    <span class="site-icon site-icon--small">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 15.619">
                                            <path d="M4.394,11.9,1,14.571V2.762A.762.762,0,0,1,1.762,2H13.19a.762.762,0,0,1,.762.762V11.9Zm-.527-1.524h8.562V3.524h-9.9v7.912Zm2.466,3.048h7.8l1.343,1.055V6.571h.762A.762.762,0,0,1,17,7.333V17.619l-3.394-2.667H7.1a.762.762,0,0,1-.762-.762Z" transform="translate(-1 -2)"></path>
                                        </svg>
                                    </span>

                                    <?php echo Labels::getLabel("LBL_Messages", $siteLangId); ?>
                                    <?php if (UserAuthentication::isUserLogged()) { ?>
                                    <span class="header-control__trigger-count top-0"><?php echo CommonHelper::displayBadgeCount($todayUnreadMessageCount, 9); ?></span>
                                    <?php } ?>
                                </a>
                            </li>
                            <li class="menu-secondary__item"><a href="<?php echo $orderUrl; ?>">
                                    <span class="site-icon site-icon--small">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 14 15.556">
                                            <path d="M16.222,17.556H3.778A.778.778,0,0,1,3,16.778v-14A.778.778,0,0,1,3.778,2H16.222A.778.778,0,0,1,17,2.778v14A.778.778,0,0,1,16.222,17.556ZM15.444,16V3.556H4.556V16ZM6.889,5.889h6.222V7.444H6.889ZM6.889,9h6.222v1.556H6.889Zm0,3.111h6.222v1.556H6.889Z" transform="translate(-3 -2)"></path>
                                        </svg>
                                    </span>
                                    <?php echo Labels::getLabel("LBL_Orders", $siteLangId); ?></a></li>

                            <?php $this->includeTemplate('_partial/headerLanguageArea.php'); ?>

                        </ul>

                    </div>

                </div>

                <div class="header-row__cell header-row__cell-1">
                    <?php $title = !$isSeller ? Labels::getLabel("LBL_Seller", $siteLangId) : Labels::getLabel("LBL_FAQ", $siteLangId); ?>
                    <div class="menu-secondary">

                        <?php $this->includeTemplate('_partial/headerTopNavigation.php');
                            ?>
                    </div>


                </div>


            </div>

        </div>
    </div>
    <?php } ?>




    <div class="header__primary">
        <div class="container">
            <div class="header-row">

                <div class="header-control header-control--categories">

                    <a href="#menu-primary-js" class="header-control__trigger header-control__trigger-arrow trigger-js">
                        <span class="header-control__trigger-media">
                            <span class="menu-hamburger">
                                <svg class="svg-hbm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path d="M3 4h18v2H3V4zm0 7h18v2H3v-2zm0 7h18v2H3v-2z" />
                                </svg>
                                <svg class="svg-close" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
                                </svg>
                            </span>
                        </span>
                        <span class="header-control__trigger-meta">
                            <span class="header-control__trigger-label"><?php echo Labels::getLabel("LBL_Shop_by", $siteLangId); ?></span>
                            <span class="header-control__trigger-value"><?php echo Labels::getLabel("LBL_Categories", $siteLangId); ?></span>
                        </span>
                    </a>

                </div>



                <?php
                if (CommonHelper::isThemePreview() && isset($_SESSION['preview_theme'])) {
                    $logoUrl = CommonHelper::generateUrl('home', 'index');
                } else {
                    $logoUrl = CommonHelper::generateUrl();
                }
                ?>
                <div class="logo">
                    <a href="<?php echo $logoUrl; ?>">
                        <?php
                        $fileData = AttachedFile::getAttachment(AttachedFile::FILETYPE_MAIN_HEADER_LOGO, 0, 0, $siteLangId, false);
                        $aspectRatioArr = AttachedFile::getRatioTypeArray($siteLangId);
                        ?>
                        <img loading='lazy' <?php if (isset($fileData['afile_aspect_ratio']) > 0) { ?> data-ratio="<?php echo $aspectRatioArr[$fileData['afile_aspect_ratio']]; ?>" <?php } ?> src="<?php echo CommonHelper::generateFullFileUrl('image', 'mainHeaderLogo', array($siteLangId), CONF_WEBROOT_FRONT_URL); ?>" alt="<?php echo FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, FatUtility::VAR_STRING, '') ?>"
                            title="<?php echo FatApp::getConfig('CONF_WEBSITE_NAME_' . $siteLangId, FatUtility::VAR_STRING, '') ?>">
                    </a>
                </div>






                <!-- FOR GUEST USER ACCOUNT =========== -->
                <?php $this->includeTemplate('_partial/headerUserArea.php'); ?>

                <!-- ] -->


                <div id="cartSummary" class="header-control header-control--cart">
                    <?php $this->includeTemplate('_partial/headerWishListAndCartSummary.php'); ?>





                </div>


                <div class="header-control header-control--qlinks d-block d-xl-none">

                    <a href="#secondary-menu-js" class="header-control__trigger trigger-js">
                        <span class="header-control__trigger-media">
                            <span class="site-icon site-icon--normal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="4" height="18" viewBox="0 0 4 18">
                                    <g transform="translate(-12 -2)">
                                        <circle cx="2" cy="2" r="2" transform="translate(12 2)" fill="currentColor" />
                                        <circle cx="2" cy="2" r="2" transform="translate(12 9)" fill="currentColor" />
                                        <circle cx="2" cy="2" r="2" transform="translate(12 16)" fill="currentColor" />
                                    </g>
                                </svg>

                            </span>
                        </span>
                    </a>

                </div>
                <?php $this->includeTemplate('_partial/headerSearchFormArea.php'); ?>


            </div>
        </div>
    </div>

    <?php $this->includeTemplate('_partial/headerNavigation.php'); ?>

</header>
<div class="after-header no-print"></div>
<!--header end here-->
<!--body start here-->