<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php if (!empty($serviceImages)) { ?>
    <ul id="sortable" class="inline-images">
        <?php
        foreach ($serviceImages as $afile_id => $row) {
        ?>
            <li id="<?php echo $row['afile_id']; ?>">
                <img src="<?php echo FatCache::getCachedUrl(CommonHelper::generateFileUrl('Image', 'serviceProduct', array($row['afile_record_id'], "MINI-THUMB", $row['afile_id']), CONF_WEBROOT_URL), CONF_IMG_CACHE_TIME, '.jpg'); ?>" title="<?php echo $row['afile_name']; ?>" alt="<?php echo $row['afile_name']; ?>">
                <hr>
                <a class="deleteLink" href="javascript:void(0);" title="<?php echo Labels::getLabel('LBL_Delete', $siteLangId); ?> <?php echo $row['afile_name']; ?>" onclick="deleteImage(<?php echo $row['afile_record_id']; ?>, <?php echo $row['afile_id']; ?>);" class="delete">
                    <i class="fa fa-times"></i>
                </a>
                <?php
                $lang_name = Labels::getLabel('LBL_All', $siteLangId);
                if ($row['afile_lang_id'] > 0) {
                    $lang_name = $languages[$row['afile_lang_id']];
                }
                ?>
                <p class=""><strong> <?php echo Labels::getLabel('LBL_Language', $siteLangId); ?>:</strong> <?php echo $lang_name; ?></p>
            </li>
        <?php
        }
        ?>
    </ul>
<?php } ?>
