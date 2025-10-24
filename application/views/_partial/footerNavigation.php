<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
if (!empty($footer_navigation)) { ?>

    <?php foreach ($footer_navigation as $nav) { ?>
        <div class="footer-flex__colum">
            <div class="footer-sitemap">
                <div class="footer-sitemap__title footer-sitemap__title-trigger toggle__trigger-js"><?php echo $nav['parent']; ?></div>
                <div class="footer-sitemap__links footer-sitemap__title-target toggle__target-js">
                    <nav class="nav-vertical">
                        <ul>
                            <?php if (isset($nav['pages'])) {
                                $getOrgUrl = (CONF_DEVELOPMENT_MODE) ? true : false;
                                foreach ($nav['pages'] as $link) {
                                    $navUrl = CommonHelper::getnavigationUrl($link['nlink_type'], $link['nlink_url'], $link['nlink_cpage_id'], $link['nlink_category_id']);
                                    $OrgnavUrl = CommonHelper::getnavigationUrl($link['nlink_type'], $link['nlink_url'], $link['nlink_cpage_id'], $link['nlink_category_id'], $getOrgUrl); ?>
                                    <li><a class="nav-vertical__item" target="<?php echo $link['nlink_target']; ?>" data-org-url="<?php echo $OrgnavUrl; ?>" href="<?php echo $navUrl; ?>"><?php echo $link['nlink_caption']; ?></a></li>
                            <?php }
                            } ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    <?php } ?>


<?php } ?>