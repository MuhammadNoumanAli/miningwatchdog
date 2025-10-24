<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php

if (!empty($records)) {
    foreach ($records as $sn => $row) {
        $attachmentId = $row['afile_id'];
        $icon = '<i class="fa fa-times" onclick="removeOrderDocument(' . $attachmentId . ')"></i>';
        echo '<span title="'. $row["afile_name"] .'" id="document-js-' . $attachmentId . '"><span class="document-name">' . $row["afile_name"] . '</span>' . $icon . '</span>';
    }
}