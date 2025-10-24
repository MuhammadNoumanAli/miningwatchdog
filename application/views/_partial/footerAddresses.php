<div class="footer-flex__colum">

    <div class="footer-sitemap">
        <div class="footer-sitemap__title footer-sitemap__title-trigger toggle__trigger-js"><?php echo Labels::getLabel("LBL_Get_in_Touch", $siteLangId); ?></div>
        <div class="footer-sitemap__links footer-sitemap__title-target toggle__target-js">
            <nav class="nav-vertical">
                <ul>
                    <li class="mb-2">
                        <span class="nav-vertical__item">
                            <span class="site-icon site-icon--small mt-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 14 16.899">
                                    <path d="M14.95,13.95,10,18.9,5.05,13.95a7,7,0,1,1,9.9,0ZM10,12.111A3.111,3.111,0,1,0,6.889,9,3.111,3.111,0,0,0,10,12.111Zm0-1.556A1.556,1.556,0,1,1,11.556,9,1.556,1.556,0,0,1,10,10.556Z" transform="translate(-3 -2)"></path>
                                </svg>

                            </span>
                            <?php echo nl2br(FatApp::getConfig('CONF_ADDRESS_' . $siteLangId, FatUtility::VAR_STRING, '')); ?></span>
                    </li>

                    <?php
                    $site_conatct = FatApp::getConfig('CONF_SITE_PHONE', FatUtility::VAR_STRING, '');
                    if ($site_conatct) { ?>
                        <li class="mb-2">
                            <span class="nav-vertical__item">
                                <span class="site-icon site-icon--small mt-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <path d="M18.48 22.926l-1.193.658c-6.979 3.621-19.082-17.494-12.279-21.484l1.145-.637 3.714 6.467-1.139.632c-2.067 1.245 2.76 9.707 4.879 8.545l1.162-.642 3.711 6.461zm-9.808-22.926l-1.68.975 3.714 6.466 1.681-.975-3.715-6.466zm8.613 14.997l-1.68.975 3.714 6.467 1.681-.975-3.715-6.467z" />
                                    </svg>

                                </span>
                                <?php echo $site_conatct; ?></span>
                        </li>
                    <?php } ?>
                    <?php $email_id = FatApp::getConfig('CONF_CONTACT_EMAIL', FatUtility::VAR_STRING, '');
                    if ($email_id) { ?>
                        <li class="mb-2">
                            <span class="nav-vertical__item">
                                <span class="site-icon site-icon--small mt-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 14 12.6">
                                        <path d="M2.7,3H15.3a.7.7,0,0,1,.7.7V14.9a.7.7,0,0,1-.7.7H2.7a.7.7,0,0,1-.7-.7V3.7A.7.7,0,0,1,2.7,3ZM9.042,9.078,4.554,5.267,3.647,6.333l5.4,4.588L14.358,6.33l-.916-1.059-4.4,3.807Z" transform="translate(-2 -3)"></path>
                                    </svg>
                                </span>
                                <?php echo $email_id; ?> </span>
                        </li>
                    <?php } ?>

                </ul>
            </nav>
        </div>
    </div>

</div>