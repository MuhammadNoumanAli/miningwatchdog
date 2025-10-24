
<?php if(isset($footer_popular_categories) && count($footer_popular_categories)>0) { $k=0;?>
		<div class="footer-flex mt-5">
			<div class="footer-sitemap">
				<div class="footer-sitemap__title footer-trigger-js"><?php echo Labels::getLabel("LBL_Popular_Categories", $siteLangId); ?></div>
				<div class="footer-sitemap__links footer-target-js">
					<nav class="nav-inline">
						<ul>
						<?php foreach($footer_popular_categories as $cat) {
									if($k>19) { break; }
									echo "<li><a href='".CommonHelper::generateUrl('Category', 'View', array($cat['prodcat_id']))."'>".$cat['prodcat_name']."</a></li>";
								$k++; } ?>
						<?php if(isset($footer_popular_categories) && count($footer_popular_categories)>=20) { ?>
							<li class="nav-inline__more"><a href="<?php echo CommonHelper::generateUrl('category'); ?>"><?php echo Labels::getLabel("LBL_View_All", $siteLangId); ?></a></li>
						<?php } ?>
						</ul>
					</nav>
				</div>
			</div>  
		</div>
					
<?php } ?>