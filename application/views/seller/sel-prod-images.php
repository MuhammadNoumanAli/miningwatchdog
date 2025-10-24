<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<script type="text/javascript">
	$(function() {
		$("#sortable").sortable({
			stop: function() {
				var mysortarr = new Array();
				$(this).find('li').each(function() {
					mysortarr.push($(this).attr("id"));
				});
				var selProdId = $('#selProdImageFrm input[name=selprod_id]').val();
				var sort = mysortarr.join('-');
				data = '&selProdId=' + selProdId + '&ids=' + sort;
				fcom.updateWithAjax(fcom.makeUrl('Seller', 'setSelProdImagesOrder'), data, function(t) {
					selProdImages(selProdId);
				});
			}
		}).disableSelection();
	});
</script>
<?php if (!empty($images)) { ?>
	<ul id="sortable" class="inline-images">
		<?php
		$count = 1;
		foreach ($images as $afile_id => $row) { ?>
			<li id="<?php echo $row['afile_id']; ?>"> <img src="<?php echo FatCache::getCachedUrl(CommonHelper::generateFileUrl('Image', 'sellerProduct', array($row['afile_record_id'], "MINI-THUMB", $row['afile_id']), CONF_WEBROOT_URL), CONF_IMG_CACHE_TIME, '.jpg'); ?>" title="<?php echo $row['afile_name']; ?>" alt="<?php echo $row['afile_name']; ?>">
				<hr> <a class="deleteLink" href="javascript:void(0);" title="<?php echo Labels::getLabel('LBL_Delete', $siteLangId); ?> <?php echo $row['afile_name']; ?>" onclick="deleteSelProdImage(<?php echo $row['afile_record_id']; ?>, <?php echo $row['afile_id']; ?>);" class="delete"><i class="fa fa-times"></i></a> <?php echo ($count == 1) ? '<p><strong>' . Labels::getLabel('LBL_Main_Photo', $siteLangId) . '</strong></p>' : '&nbsp;'; ?></i></a>
				<?php if (!empty($imgTypesArr[$row['afile_record_subid']])) {
					echo '<p class=""><strong>' . Labels::getLabel('LBL_Type', $siteLangId) . ':</strong> ' . $imgTypesArr[$row['afile_record_subid']] . '</p>';
				}
				?>
			</li>
		<?php $count++;
		}
		?>
	</ul>
<?php } ?>