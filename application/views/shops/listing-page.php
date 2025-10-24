<?php
/* if (empty($allShops)) {
    $pSrchFrm = Common::getSiteSearchForm();
    $pSrchFrm->fill(array('btnSiteSrchSubmit' => Labels::getLabel('LBL_Submit', $siteLangId)));
    $pSrchFrm->setFormTagAttribute('onSubmit', 'submitSiteSearch(this); return(false);');

    $this->includeTemplate('_partial/no-product-found.php', array('pSrchFrm' => $pSrchFrm, 'siteLangId' => $siteLangId, 'postedData' => $postedData), true);
    return;
} */

$frmProductSearch->setFormTagAttribute('onSubmit', 'searchShops(this); return(false);');
$keywordFld = $frmProductSearch->getField('keyword');
$keywordFld->addFieldTagAttribute('placeholder', Labels::getLabel('LBL_Search', $siteLangId));
$keywordFld = $frmProductSearch->getField('keyword');
$keywordFld->overrideFldType("hidden");

$sortByFld = $frmProductSearch->getField('sortBy');
$sortByFld->addFieldTagAttribute('class', 'custom-select1 custom-select-sm');

$pageSizeFld = $frmProductSearch->getField('pageSize');
$pageSizeFld->addFieldTagAttribute('class', 'custom-select1 custom-select-sm');


?>
<!-- LEFT -->
<aside class="page-view__small">
	<div id="filters-js" class="filters shopFilters-js"></div>
	<a href="#filters-js" class="filters-overlay trigger-js"></a>
	<?php
	if (isset($block1['epage_content']) && !empty($block1['epage_content'])) {
		echo FatUtility::decodeHtmlEntities($block1['epage_content']);
	}
	?>
</aside>
<!---->
<?php $this->includeTemplate('_partial/shopsSearchForm.php', array('frmProductSearch' => $frmProductSearch, 'siteLangId' => $siteLangId, 'recordCount' => $recordCount, 'pageTitle' => (isset($pageTitle)) ? $pageTitle : 'Products'), false); ?>

<!-- MIDDLE -->
<div class="page-view__middle">
	<?php //if($recordCount > 0) { 
	?>
	<div class="sorting-bar" <?php if ($recordCount <= 0) {
									echo "style='visibility:hidden;'";
								} ?>>
		<div class="row align-items-lg-center ailgn-items-md-start justify-content-between">
			<div class="col-sm-8">
				<h1 class="page-title mt-0 mb-1"><span id="total_records"><?php echo $recordCount; ?></span> <?php echo $pageTitle; ?>
					<span>
						<?php
						$keywordStr = '';
						if (isset($keyword) && !empty($keyword)) {
							$short_keyword = (mb_strlen($keyword) > 20) ? mb_substr($keyword, 0, 20) . "..." : $keyword;
							$keywordStr = '<span title="' . $keyword . '" class="search-results">"' . $short_keyword . '"</span>';
							echo '"' . $keyword . '"';
						}
						?></span>
				</h1>
				<!--div class="related-list"><strong>Related Searches:</strong> 
						<a href="#" class="related-list__item">Women hand <strong> bags</strong></a>, 
						<a href="#" class="related-list__item">Cosmetics <strong>bags</strong></a>, 
						<a href="#" class="related-list__item">Poop <strong>bags</strong></a>, 
						<a href="#" class="related-list__item">Paper <strong>bags</strong></a>,
						<a href="#" class="related-list__item">Women hand <strong>bags</strong></a>
					</div-->
			</div>
			<div class="col-sm-auto shopListPageTitle">
				<div class="sorting-controls">
					<div class="sorting-controls__item">
						<?php echo $frmProductSearch->getFieldHtml('sortBy'); ?>
						<div class="d-none"><?php echo $frmProductSearch->getFieldHtml('pageSize'); ?></div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php //} 
	?>

	<div id="sellersResult">
		<div class="seller-result" id="productsList" class="product-listing">
			<?php
			$productsData = array(
				'allShops' => $allShops,
				'page' => $page,
				'pageCount' => $pageCount,
				'postedData' => $postedData,
				'recordCount' => $recordCount,
				'siteLangId' => $siteLangId,
			);
			$this->includeTemplate('shops/shops-list.php', $productsData, false);
			?>
		</div>
	</div>
	<div class="page-sticky-actions page-sticky-actions-js">
		<a href="#filters-js" class="btn btn--filter trigger-js">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
				<path d="M6.17 18a3.001 3.001 0 0 1 5.66 0H22v2H11.83a3.001 3.001 0 0 1-5.66 0H2v-2h4.17zm6-7a3.001 3.001 0 0 1 5.66 0H22v2h-4.17a3.001 3.001 0 0 1-5.66 0H2v-2h10.17zm-6-7a3.001 3.001 0 0 1 5.66 0H22v2H11.83a3.001 3.001 0 0 1-5.66 0H2V4h4.17z"></path>
			</svg> Filters
		</a>
	</div>


</div>
<!---->

<!-- RIGHT-->
<div class="page-view__xsmall  relatedProducts-js"></div>
<!---->


<script type="text/javascript">
	$(document).ready(function() {
		$currentPageUrl = '<?php echo html_entity_decode($canonicalUrl, ENT_QUOTES, 'utf-8'); ?>';
		$productSearchPageType = '<?php echo $productSearchPageType; ?>';
		$recordId = <?php echo $recordId; ?>;
		loadShopListingfilters(document.frmSearchShops);
		iskeyword = $("input[name=keyword]").val();
		loadRelatedProducts(iskeyword);
	});
</script>