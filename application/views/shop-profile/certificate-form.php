<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$frm->setFormTagAttribute('onsubmit', 'setupSellerCertificates(this); return(false);');
$frm->setFormTagAttribute('class', 'form');
$frm->developerTags['colClassPrefix'] = 'col-sm-';
$frm->developerTags['fld_default_col'] = 3;

$fileFld = $frm->getField('shopdoc_file[]');
$fileFld->addFieldTagAttribute('id', 'shopdoc_file');
$fileFld->addFieldTagAttribute('multiple', 'true');
$fileFld->htmlAfterField = "<small class='note'>" . Labels::getLabel('LBL_You_Can_Upload_Multiple_Files_at_same_time._Allowed_File_Type:_jpg_jpeg_png_pdf_docx', $siteLangId) . "</small>";
?>
<div class="row justify-content-center">
    <div class="col-md-12">
        <?php echo $frm->getFormTag(); ?>
        <div class="row">
            <div class="col-md-6">
                <div class="field-set">
                    <div class="caption-wraper">
                        <label class="field_label">
                            <?php
                            $fld = $frm->getField('shopdoc_identifier');
                            echo $fld->getCaption();
                            ?>
                        </label>
                        <span class="spn_must_field">*</span>
                    </div>
                    <div class="field-wraper">
                        <div class="field_cover">
                            <?php echo $frm->getFieldHtml('shopdoc_identifier'); ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            if (!empty($otherLanguages)) {
                foreach ($otherLanguages as $langId => $data) {
                    $layout = Language::getLayoutDirection($langId);
                    ?>
                    <div class="col-md-6">
                        <div class="field-set">
                            <div class="caption-wraper">
                                <label class="field_label">
                                    <?php
                                    $fld = $frm->getField('shopdoc_name[' . $langId . ']');
                                    echo $fld->getCaption();
                                    ?>
                                </label>
                            </div>
                            <div class="field-wraper">
                                <div class="field_cover">
                                    <?php echo $frm->getFieldHtml('shopdoc_name[' . $langId . ']'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
            <div class="col-md-6">
                <div class="field-set">
                    <div class="caption-wraper">
                        <label class="field_label">
                            <?php
                            $fld = $frm->getField('shopdoc_file[]');
                            echo $fld->getCaption();
                            ?>
                        </label>
                    </div>
                    <div class="field-wraper">
                        <div class="field_cover">
                            <?php echo $frm->getFieldHtml('shopdoc_file[]'); ?>
                        </div>
                    </div>
                </div>
            </div>
        
            <div class="col-6 mb-3">
                <div class="field-set">
                    <div class="caption-wraper"><label class="field_label"></label></div>
                    <div class="field-wraper">
                        <div class="field_cover">
                            <?php
                            echo $frm->getFieldHtml('shopdoc_id');
                            echo $frm->getFieldHtml('shopdoc_type');
                            echo $frm->getFieldHtml('shopdoc_shop_id');
                            echo $frm->getFieldHtml('btn_submit');
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>
        <?php echo $frm->getExternalJS(); ?>
    </div>
</div>