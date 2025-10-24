<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php if ($rows) { ?>
    <div class="footer-flex__colum">
        <div class="footer-sitemap">
            <div class="footer-sitemap__title footer-sitemap__title-trigger toggle__trigger-js"><?php echo Labels::getLabel("LBL_Follow_Us", $siteLangId); ?></div>
            <div class="footer-sitemap__links footer-sitemap__title-target toggle__target-js">
                <nav class="nav-vertical">
                    <ul>
                        <?php foreach ($rows as $row) {
                            $img = AttachedFile::getAttachment(AttachedFile::FILETYPE_SOCIAL_PLATFORM_IMAGE, $row['splatform_id']);
                            $title = ($row['splatform_title'] != '') ? $row['splatform_title'] : $row['splatform_identifier']; ?>

                            <li><a class="nav-vertical__item" title="<?php echo $title; ?>" <?php if ($row['splatform_url'] != '') { ?>target="_blank" <?php } ?> href="<?php echo ($row['splatform_url'] != '') ? $row['splatform_url'] : 'javascript:void(0)'; ?>">
                                    <?php if ($img) { ?>
                                        <span class="site-icon site-icon--small"><img loading='lazy' src="<?php echo CommonHelper::generateFileUrl('Image', 'SocialPlatform', array($row['splatform_id'])); ?>" alt=""></span> <?php echo $title; ?>
                                    <?php
                                    } elseif ($row['splatform_icon_class'] != '') { ?>
                                        <i class="fab fa-<?php echo $row['splatform_icon_class']; ?>"></i>
                                    <?php } ?>
                                </a></li>
                        <?php
                        } ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

<?php } ?>