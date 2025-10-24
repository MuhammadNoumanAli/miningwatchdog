<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$shop_city = $shop['shop_city'];
$shop_state = (strlen($shop['shop_city']) > 0) ? ', '. $shop['shop_state_name'] : $shop['shop_state_name'];
$shop_country = (strlen($shop_state) > 0) ? ', '.$shop['shop_country_name'] : $shop['shop_country_name'];
$shopLocation = $shop_city . $shop_state. $shop_country;
?>
<div id="body" class="body">
   <section class="section section-shop shop-section-narrow">
		
	<div class="container">
		<div class="shop-panel">
				<?php
				$userParentId = (isset($userParentId)) ? $userParentId : 0;
				 $this->includeTemplate('shops/templates/top-header.php', ['shop'=>$shop,'collectionData'=>$collectionData,'action' => $action,'shopTotalReviews' => $shopTotalReviews,'template_id' => $template_id, 'siteLangId'=>$siteLangId, 'shopRating' => $shopRating, 'userParentId' => $userParentId,'reviews'=>$reviews,'subscription_package_id'=>$subscription_package_id,'subscription_package'=>$subscription_package], false);	?>
			
		</div>

	</div>		
   </section>
	
	
<section class="section section-gray shop-section-narrow">

            <div class="container">

                <!--[ RATINGS-->
                <div class="panel">
					<h4 class="mb-3"><?php echo Labels::getLabel('Lbl_Ratings_&_Reviews',$siteLangId); ?></h4>
					<?php echo $frmReviewSearch->getFormHtml(); ?>
					<?php $this->includeTemplate('_partial/shop-reviews.php', array('reviews'=>$reviews,'siteLangId'=>$siteLangId,'shop_id'=>$shop['shop_id']), false); ?>
                    
                </div>
                <!--]-->

            </div>
</section>	
	
	
</div>
    <?php echo $this->includeTemplate('_partial/shareThisScript.php'); ?>