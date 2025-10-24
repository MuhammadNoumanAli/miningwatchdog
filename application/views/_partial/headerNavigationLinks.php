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
            $target = $link['nlink_target'];
            if (isset($link['children']) && 0 < count($link['children'])) {
                //$href = 'javascript:void(0)';
                $navchild = 'menu-primary__dropdown';
                $target = '';
            }
            if ($link['nlink_type'] == NavigationLinks::NAVLINK_TYPE_CATEGORY_PAGE) {
?>
                <li class="menu-primary__item  <?php echo $navchild; ?>">
                    <a target="<?php echo $target; ?>" class="menu-primary__link" data-org-url="<?php echo $OrgnavUrl; ?>" href="<?php echo $href; ?>">
                        <span class="menu-primary__meta">
                            <span class="menu-primary__meta-media">
                                <span class="site-icon site-icon--xlarge">
                                    <img loading='lazy' src="<?php echo CommonHelper::generateFileUrl("Category", "Icon", [$link['nlink_category_id'], $siteLangId, 'THUMB']) ?>" alt="">
                                </span>
                            </span>
                            <span class="menu-primary__meta-label"><?php echo $link['nlink_caption']; ?></span>
                        </span>
                    </a>


                    <?php if (isset($link['children']) && count($link['children']) > 0) { ?>
                        <span class="menu-primary__trigger menu-primary__trigger-js"></span>
                        <div class="menu-primary__target menu-primary__target-js">

                            <div class="container">

                                <div class="menu-primary__row">
                                    
                                                <?php
                                                $subyChild = 0;
                                                foreach ($link['children'] as $children) {
                                                    $subCatUrl = CommonHelper::generateUrl('category', 'view', array($children['prodcat_id']));
                                                    $subCatOrgUrl = CommonHelper::generateUrl('category', 'view', array($children['prodcat_id']), '', null, false, $getOrgUrl);
                                                ?>
												<div class="menu-primary__colum">
													<nav class="menu-vertical">
														<ul class="">
															<li class="menu-vertical__item menu-vertical__item-title"><a data-org-url="<?php echo $subCatOrgUrl; ?>" href="<?php echo $subCatUrl; ?>"><?php echo $children['prodcat_name']; ?></a>
																<?php if (isset($children['children']) && count($children['children']) > 0) { ?>
																	<ul class="menu-vertical__sub">
																		<?php
																		$subChild = 0;
																		foreach ($children['children'] as $childCat) {
																			$catUrl = CommonHelper::generateUrl('category', 'view', array($childCat['prodcat_id']));
																			$catOrgUrl = CommonHelper::generateUrl('category', 'view', array($children['prodcat_id']), '', null, false, $getOrgUrl);
																		?>
																			<li><a data-org-url="<?php echo $catOrgUrl; ?>" href="<?php echo $catUrl; ?>"><?php echo $childCat['prodcat_name']; ?></a></li>
																			<?php
																			if ($subChild++ == 4) {
																				break;
																			}
																		}
																		if (count($children['children']) > 5) {
																			?>
																			<li class="menu-more"><a data-org-url="<?php echo $subCatOrgUrl; ?>" href="<?php echo $subCatUrl; ?>"><?php echo Labels::getLabel('LBL_View_All', $siteLangId); ?></a></li>
																		<?php } ?>
																	</ul>
																<?php } ?>
															</li>
														</ul>
													</nav>
												</div>
                                                <?php
                                                    if ($subyChild++ == 7) {
                                                        break;
                                                    }
                                                }
                                                ?>
                                            
                                            <?php if (count($link['children']) > 8) { /* ?>
												<a class="btn btn--sm btn--secondary ripplelink " data-org-url="<?php echo $OrgnavUrl; ?>" href="<?php echo $navUrl; ?>"><?php echo Labels::getLabel('LBL_View_All', $siteLangId); ?></a>
                                            <?php */} ?>
                                        
                                </div>
                            </div>

                        </div>
                    <?php } ?>
                </li>
        <?php }
        } ?>

        <li class="menu-primary__item menu-primary__item-last">
            <a href="<?php echo CommonHelper::generateUrl("category"); ?>" class="menu-primary__link">
                <span class="menu-primary__meta">
                    <span class="menu-primary__meta-media">
                        <span class="site-icon site-icon--xlarge">
                            <img loading='lazy' src="<?php echo CONF_WEBROOT_FRONT_URL; ?>images/32x32_more.png" alt="">
                        </span>
                    </span>
                    <span class="menu-primary__meta-label"><?php echo Labels::getLabel("LBL_View_All_Categories", $siteLangId); ?></span>
                </span>

            </a>
        </li>



    <?php } ?>
<?php } ?>