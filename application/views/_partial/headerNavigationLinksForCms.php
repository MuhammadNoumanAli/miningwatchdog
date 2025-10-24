<?php defined('SYSTEM_INIT') or die('Invalid Usage'); ?>
<?php
foreach ($headerNavigation as $nav) {
    if ($nav['pages']) {
        $mainNavigation = array_slice($nav['pages'], 0, $navLinkCount);
        foreach ($mainNavigation as $link) {
            $navUrl = CommonHelper::getnavigationUrl($link['nlink_type'], $link['nlink_url'], $link['nlink_cpage_id'], $link['nlink_category_id']);
            $OrgnavUrl = CommonHelper::getnavigationUrl($link['nlink_type'], $link['nlink_url'], $link['nlink_cpage_id'], $link['nlink_category_id'], $getOrgUrl);
            $href = $navUrl;
            $navchild = '';
            $navclass = '';
            $target = $link['nlink_target'];
            if (isset($link['children']) && 0 < count($link['children'])) {
                $href = 'javascript:void(0)';
                $navchild = 'dropdown subchild';
                $target = '';
                $navclass = 'sub';
            }
?>
            <li class="<?php echo $navchild; ?>">
                <a class="<?php echo $navclass; ?>" data-org-url="<?php echo $OrgnavUrl; ?>" href="<?php echo $navUrl; ?>"><?php echo $link['nlink_caption']; ?></a>
                
                <?php if (isset($link['children']) && count($link['children']) > 0) { ?>
                    <span class="dropdown_trigger"></span>
                    <ul class="dropdown_target">   
                            <?php
                            foreach ($link['children'] as $children) {
                                $navsubchild = '';
                                $navsubclass = '';
                                if (isset($children['children']) && 0 < count($children['children'])) {
                                    $navsubchild = 'dropdown subchild';
                                    $navsubclass = 'sub';
                                }
                                $subCatUrl = CommonHelper::getnavigationUrl($children['nlink_type'], $children['nlink_url'], $children['nlink_cpage_id'], $children['nlink_category_id']);
                                $subCatOrgUrl = CommonHelper::getnavigationUrl($children['nlink_type'], $children['nlink_url'], $children['nlink_cpage_id'], $children['nlink_category_id'], $getOrgUrl);
                            ?>
                            <li class="<?php echo $navsubchild; ?>">
                                <a class="<?php echo $navsubclass; ?>" data-org-url="<?php echo $subCatOrgUrl; ?>" href="<?php echo $subCatUrl; ?>"><?php echo $children['nlink_caption']; ?></a>
                                <?php if (isset($children['children']) && count($children['children']) > 0) { ?>
                                    <span class="dropdown_trigger"></span>
                                    <ul class="dropdown_target">
                                        <?php
                                        foreach ($children['children'] as $childCat) {
                                            $catUrl = CommonHelper::getnavigationUrl($childCat['nlink_type'], $childCat['nlink_url'], $childCat['nlink_cpage_id'], $childCat['nlink_category_id']);
                                            $catOrgUrl = CommonHelper::getnavigationUrl($childCat['nlink_type'], $childCat['nlink_url'], $childCat['nlink_cpage_id'], $childCat['nlink_category_id'], $getOrgUrl);
                                        ?>
                                            <li><a data-org-url="<?php echo $catOrgUrl; ?>" href="<?php echo $catUrl; ?>"><?php echo $childCat['nlink_caption']; ?></a></li>
                                        <?php
                                        }
                                        ?>
                                    </ul>
                                </li>
                            <?php }
                            } ?>
                    </ul>
                <?php
                }
                ?>
            </li>
<?php
        }
    }
}
?>