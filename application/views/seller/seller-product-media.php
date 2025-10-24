<?php defined('SYSTEM_INIT') or die('Invalid Usage.');
$imagesFrm->setFormTagAttribute('class', 'form form-horizontal');
$imagesFrm->developerTags['colClassPrefix'] = 'col-md-';
$imagesFrm->developerTags['fld_default_col'] = 6;

$imgFld = $imagesFrm->getField('selprod_image');
$imgFld->addFieldTagAttribute('onChange', 'popupImage(this)');
?>
<input type="hidden" name="selProdId" value="<?php echo $selProdId; ?>">
<div id="cropperBox-js"></div>
<div class="tabs_data" id="mediaForm-js">
     <div class="tabs_body">
        <?php echo $imagesFrm->getFormHtml(); ?>
        <div id="imageupload_div"></div>
    </div>
</div>
