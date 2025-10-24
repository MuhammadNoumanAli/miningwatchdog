<?php defined('SYSTEM_INIT') or die('Invalid Usage'); ?>
<ul>
    <?php if ($top_header_navigation && count($top_header_navigation)) {
        $parent = [];
        $addedItems = [];
        foreach ($top_header_navigation as $nav) {
            if ($nav['pages']) {
                $getOrgUrl = (CONF_DEVELOPMENT_MODE) ? true : false;
                foreach ($nav['pages'] as $k => $link) {
                    if (isset($link['nlink_parent']) && ((!in_array($link['nlink_id'], $addedItems)) || $link['nlink_parent'] == 0)) {
                        $navUrl = CommonHelper::getnavigationUrl($link['nlink_type'], $link['nlink_url'], $link['nlink_cpage_id'], $link['nlink_category_id']);
                        $OrgnavUrl = CommonHelper::getnavigationUrl($link['nlink_type'], $link['nlink_url'], $link['nlink_cpage_id'], $link['nlink_category_id'], $getOrgUrl); ?>
                        <?php if (!empty($link['children'])) {
                            $addedItems[] = $link['nlink_id'];

                            $pnavUrl = CommonHelper::getnavigationUrl($link['nlink_type'], $link['nlink_url'], $link['nlink_cpage_id'], $link['nlink_category_id']);
                            $pOrgnavUrl = CommonHelper::getnavigationUrl($link['nlink_type'], $link['nlink_url'], $link['nlink_cpage_id'], $link['nlink_category_id'], $getOrgUrl);
                            $parent[] = $link['nlink_id'];


                        ?>
                            <li class="menu-secondary__item menu-secondary__dropdown">
                                <a target="<?php echo $link['nlink_target']; ?> data-org-url=" <?php echo $pOrgnavUrl; ?>" href="<?php echo $pnavUrl; ?>"><?php echo $link['nlink_caption']; ?></a>
                                <span class="menu-secondary__trigger menu-secondary__trigger-js"></span>

                                <div class="menu-secondary__target menu-secondary__target-js">
                                    <ul>
                                        <?php foreach ($link['children'] as $clink) {
                                            $navUrl = CommonHelper::getnavigationUrl($clink['nlink_type'], $clink['nlink_url'], $clink['nlink_cpage_id'], $clink['nlink_category_id']);
                                            $OrgnavUrl = CommonHelper::getnavigationUrl($clink['nlink_type'], $clink['nlink_url'], $clink['nlink_cpage_id'], $clink['nlink_category_id'], $getOrgUrl); ?>
                                            <li class="menu-secondary__item"><a target="<?php echo $clink['nlink_target']; ?>" data-org-url="<?php echo $OrgnavUrl; ?>" href="<?php echo $navUrl; ?>"><?php echo $clink['nlink_caption']; ?></a></li>
                                        <?php }
                                        unset($link);
                                        ?>

                                    </ul>
                                </div>

                            </li>
                        <?php } else {
                        ?>
                            <li class="menu-secondary__item"><a target="<?php echo $link['nlink_target']; ?>" data-org-url="<?php echo $OrgnavUrl; ?>" href="<?php echo $navUrl; ?>"><?php echo $link['nlink_caption']; ?></a></li>
    <?php }
                    }
                }
            }
        }
    } ?>

</ul>