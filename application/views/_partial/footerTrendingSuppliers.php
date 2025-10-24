<?php if(isset($footer_trending_suppliers) && count($footer_trending_suppliers)>0) { $k=0;?>
		<div class="footer-flex mt-5 pt-4">
			<div class="footer-sitemap">
				<div class="footer-sitemap__title footer-trigger-js"><?php echo Labels::getLabel("LBL_Trending_Suppliers", $siteLangId); ?></div>
				<div class="footer-sitemap__links footer-target-js">
					<nav class="nav-inline">
						<ul>
						<?php foreach($footer_trending_suppliers as $sup) {
									
									echo "<li><a href='".CommonHelper::generateUrl('Shops', 'View', array($sup['shop_id']))."'>".$sup['shop_name']."</a></li>";
								$k++; } ?>
						<?php if(isset($footer_trending_suppliers) && count($footer_trending_suppliers)>=20) { ?>
							<li class="nav-inline__more"><a href="<?php echo CommonHelper::generateUrl('Shops'); ?>"><?php echo Labels::getLabel("LBL_View_All", $siteLangId); ?></a></li>
						<?php } ?>
						</ul>
					</nav>
				</div>
			</div>  
		</div>
<?php } ?>