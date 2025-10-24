<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$nextPage = $page + 1;
if( $nextPage <= $pageCount ){ ?>
	
	<div class="text-center p-4 border border-top-0">
		<a id="loadMoreBtn" href="javascript:void(0)" onClick="goToLoadMoreReviews(<?php echo $nextPage; ?>);" class=" color-brand underline"><?php echo Labels::getLabel('LBL_Load_More_Reviews', $siteLangId); ?></a>
	</div> 
<?php
}
?>
