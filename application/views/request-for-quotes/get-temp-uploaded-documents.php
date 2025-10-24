<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php
if (!empty($records)) {
    $imageType = array('png', 'jpeg', 'jpg', 'gif', 'bmp', 'ico', 'tiff', 'tif');
    $serviceId = (isset($serviceId)) ? FatUtility::int($serviceId) : 0;
    foreach ($records as $sn => $row) {
        $attachmentId = $row['afile_id'];
        $ext = pathinfo($row['afile_name'], PATHINFO_EXTENSION);
        //$icon = '<i class="fa fa-times" onclick="removeRfqDocument('.$attachmentId.')"></i>';
        //echo '<span id="document-js-'.$attachmentId.'">'.$row["afile_name"].$icon.'</span>';
        $documentUrl = CommonHelper::generateUrl('CounterOffer', 'downloadTempDigitalFile', [$attachmentId, AttachedFile::FILETYPE_SERVICE_DOCUMENTS_FOR_SELLER, true, 70, 70]);
        echo "<span id='document-js-" . $attachmentId . "'>";
        if (in_array($ext, $imageType)) {
            ?>
            <a href="<?php echo CommonHelper::generateUrl('CounterOffer', 'downloadTempDigitalFile', [$attachmentId, AttachedFile::FILETYPE_SERVICE_DOCUMENTS_FOR_SELLER]); ?>" title="<?php echo Labels::getLabel('LBL_Download_file', $siteLangId); ?>">
                <img src="<?php echo $documentUrl; ?>" alt="<?php echo $row['afile_name']; ?>" title="<?php echo $row['afile_name']; ?>" />
            </a>
        <?php } else { ?>
            <a href="<?php echo CommonHelper::generateUrl('CounterOffer', 'downloadTempDigitalFile', [$attachmentId, AttachedFile::FILETYPE_SERVICE_DOCUMENTS_FOR_SELLER]); ?>" title="<?php echo Labels::getLabel('LBL_Download_file', $siteLangId); ?>">
                <i class="icn rfq-doc-file-icon">
                    <svg class="svg">
                    <use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#dash-my-subscriptions" href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg#dash-my-subscriptions"></use>
                    </svg>
                </i>
            </a>
            <?php
        }
        echo '<p class="doc-title"><span>' . $icon = $row["afile_name"] . '</span><i class="fa fa-trash" onclick="removeRfqDocument(' . $attachmentId . ', ' . $serviceId . ')"></i></p>';
        echo "</span>";
    }
}