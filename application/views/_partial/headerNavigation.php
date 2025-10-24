<?php defined('SYSTEM_INIT') or die('Invalid Usage'); ?>
<?php if ($headerNavigation && count($headerNavigation)) { ?>
    <div class="header__menu">
        <div id="menu-primary-js" class="menu-primary-offset">
            <div class="container">
                <nav class="menu-primary menu-primary--horizontal">

                    <?php /*  <div class="navigation-wrapper"> */ ?>
                    <?php
                    $getOrgUrl = (CONF_DEVELOPMENT_MODE) ? true : false;
                    if (strtolower($siteLangCode) == 'de') {
                        $noOfCharAllowedInNav = 135;
                    } else if (strtolower($siteLangCode) == 'pt' || strtolower($siteLangCode) == 'ru') {
                        $noOfCharAllowedInNav = 75;
                    } else if (strtolower($siteLangCode) == 'es') {
                        $noOfCharAllowedInNav = 100;
                    } else if (strtolower($siteLangCode) == 'ja') {
                        $noOfCharAllowedInNav = 70;
                    } else if (strtolower($siteLangCode) == 'fr') {
                        $noOfCharAllowedInNav = 70;
                    } else {
                        $noOfCharAllowedInNav = 120;
                    }
                    $rightNavCharCount = 5;
                    if (!$isUserLogged) {
                        $rightNavCharCount = $rightNavCharCount + mb_strlen(html_entity_decode(Labels::getLabel('LBL_Sign_In', $siteLangId), ENT_QUOTES, 'UTF-8'));
                    } else {
                        $rightNavCharCount = $rightNavCharCount + mb_strlen(html_entity_decode(Labels::getLabel('LBL_Hi,', $siteLangId) . ' ' . $userName, ENT_QUOTES, 'UTF-8'));
                    }
                    $rightNavCharCount = $rightNavCharCount + mb_strlen(html_entity_decode(Labels::getLabel("LBL_Cart", $siteLangId), ENT_QUOTES, 'UTF-8'));
                    $noOfCharAllowedInNav = $noOfCharAllowedInNav - $rightNavCharCount;

                    $navLinkCount = 0;
                    $categoryItemsCount = 0;

                    

                    $nomalPageLinks = [];
                    foreach ($headerNavigation as $navId => $nav) {
                        if (!$nav['pages']) {
                            break;
                        }
                        foreach ($nav['pages'] as $navLinkKey => $link) {
                            if ($link['nlink_type'] == NavigationLinks::NAVLINK_TYPE_CATEGORY_PAGE) {
                                $categoryItemsCount++;
                            } else {
                                $nomalPageLinks[$navId]['parent'] = $nav['parent'];
                                $nomalPageLinks[$navId]['pages'][] = $link;
                                unset($headerNavigation[$navId]['pages'][$navLinkKey]);
                                $noOfCharAllowedInNav = $noOfCharAllowedInNav - mb_strlen(html_entity_decode($link['nlink_caption'], ENT_QUOTES, 'UTF-8'));
                            }
                            if ($noOfCharAllowedInNav < 0) {
                                break;
                            }
                            $navLinkCount++;
                        }
                    }


                    ?>


                    <!-- [ LANGUAGE / CURRENCY -->

                    <!-- ] -->
                    <!-- [ CATEGORIES -->
                    <?php if ($categoryItemsCount > 0) { ?>
                        <ul>
                            <?php $this->includeTemplate('_partial/headerNavigationLinks.php', array('headerNavigation' => $headerNavigation, 'navLinkCount' => $navLinkCount, 'getOrgUrl' => $getOrgUrl, 'siteLangId' => $siteLangId), false); ?>

                        </ul>

                    <?php } ?>
                    <!-- ] -->





                </nav>
            </div>
        </div>
    <?php } ?>