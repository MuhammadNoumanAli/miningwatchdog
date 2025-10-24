<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$layout = Language::getLayoutDirection($siteDefaultLangId);
?>
<div class="p-4 mb-4 bg-gray rounded" dir="<?php echo $layout; ?>">
    <div class="row">
        <div class="col-md-6">
            <div class="field-set">
                <div class="caption-wraper">
                    <label class="field_label"><?php echo Labels::getLabel('LBL_Specification_Label_Text', $siteLangId); ?></label>
                    <span class="spn_must_field">*</span>
                </div>
                <div class="field-wraper">
                    <div class="field_cover">
                        <input class="specification-field-js" type="text" name="prodspec_name[<?php echo $siteDefaultLangId; ?>]" value="<?php echo (!empty($specData) && isset($specData[$siteDefaultLangId])) ? $specData[$siteDefaultLangId]['selprodspec_name'] : ""; ?>">
                        <ul style="display:none;" class="errorlist erlist_specification_<?php echo $siteDefaultLangId; ?>">
                            <li><a href="javascript:void(0);"><?php echo Labels::getLabel('LBL_Specification_Label_Text_Is_Mandatory', $siteLangId); ?></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="field-set">
                <div class="caption-wraper">
                    <label class="field_label"><?php echo Labels::getLabel('LBL_Specification_Value', $siteLangId); ?></label>
                    <span class="spn_must_field">*</span>
                </div>
                <div class="field-wraper">
                    <div class="field_cover">
                        <input class="specification-field-js" type="text" name="prodspec_value[<?php echo $siteDefaultLangId; ?>]" value="<?php echo (!empty($specData) && isset($specData[$siteDefaultLangId])) ? $specData[$siteDefaultLangId]['selprodspec_value'] : ""; ?>">
                        <ul style="display:none;" class="errorlist erlist_specification_<?php echo $siteDefaultLangId; ?>">
                            <li><a href="javascript:void(0);"><?php echo Labels::getLabel('LBL_Specification_Value_Is_Mandatory', $siteLangId); ?></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if (!empty(FatApp::getConfig('CONF_TRANSLATOR_SUBSCRIPTION_KEY', FatUtility::VAR_STRING, ''))) { ?>
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="field-set">
                    <div class="field-wraper">
                        <div class="field_cover">
                            <label class="checkbox">
                                <input title="<?php echo Labels::getLabel('LBL_Translate_To_Other_Languages', $siteLangId); ?>" type="checkbox" name="autocomplete_lang_data" value="1">
                                <i class="input-helper"></i>
                                <?php echo Labels::getLabel('LBL_Translate_To_Other_Languages', $siteLangId); ?>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <?php if (!empty($otherLanguages)) { ?>
        <div class="row">
            <div class="col-md-12">
                <?php foreach ($otherLanguages as $otherLangId => $data) {
                ?>
                    <div class="accordion my-4" id="specification-accordion-<?php echo $otherLangId; ?>">
                        <h6 class="dropdown-toggle toggle-other-lang-data" data-toggle="collapse" data-target="#collapse-<?php echo $otherLangId; ?>" aria-expanded="true" aria-controls="collapse-<?php echo $otherLangId; ?>" onClick="displayOtherLangProdSpec(this,<?php echo $otherLangId; ?>, '<?php echo $siteDefaultLangId; ?>')">
                            <span>
                                <?php
                                echo $data . " ";
                                echo Labels::getLabel('LBL_Language_Specification', $siteLangId);
                                ?>
                            </span>
                        </h6>
                        <div id="collapse-<?php echo $otherLangId; ?>" class="collapse collapse-js-<?php echo $otherLangId; ?>" aria-labelledby="headingOne" data-parent="#specification-accordion-<?php echo $otherLangId; ?>">
                            <div class="specifications-form-<?php echo $otherLangId; ?>">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="field-set">
                                            <div class="caption-wraper">
                                                <label class="field_label"><?php echo Labels::getLabel('LBL_Specification_Label_Text', $siteLangId); ?></label>
                                                <span class="spn_must_field">*</span>
                                            </div>
                                            <div class="field-wraper">
                                                <div class="field_cover">
                                                    <input class="specification-field-js" type="text" name="prodspec_name[<?php echo $otherLangId; ?>]" value="<?php echo (!empty($specData) && isset($specData[$otherLangId])) ? $specData[$otherLangId]['selprodspec_name'] : ""; ?>">
                                                    <ul style="display:none;" class="errorlist erlist_specification_<?php echo $otherLangId; ?>">
                                                        <li><a href="javascript:void(0);"><?php echo Labels::getLabel('LBL_Specification_Label_Text_Is_Mandatory', $siteLangId); ?></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="field-set">
                                            <div class="caption-wraper">
                                                <label class="field_label"><?php echo Labels::getLabel('LBL_Specification_Value', $siteLangId); ?></label>
                                                <span class="spn_must_field">*</span>
                                            </div>
                                            <div class="field-wraper">
                                                <div class="field_cover">
                                                    <input class="specification-field-js" type="text" name="prodspec_value[<?php echo $otherLangId; ?>]" value="<?php echo (!empty($specData) && isset($specData[$otherLangId])) ? $specData[$otherLangId]['selprodspec_value'] : ""; ?>">
                                                    <ul style="display:none;" class="errorlist erlist_specification_<?php echo $otherLangId; ?>">
                                                        <li><a href="javascript:void(0);"><?php echo Labels::getLabel('LBL_Specification_Value_Is_Mandatory', $siteLangId); ?></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
                ?>
            </div>
        </div>
    <?php }
    ?>

    <div class="col-md-2">
        <div class="field-set">
            <div class="caption-wraper">
                <label class="field_label"></label>
            </div>
            <div class="field-wraper">
                <div class="field_cover">
                    <input type="hidden" name="langId" value="<?php echo $siteDefaultLangId; ?>">
                    <input type="hidden" name="selProdSpecId" value="<?php echo (!empty($specData) && isset($specData[$siteDefaultLangId])) ? $specData[$siteDefaultLangId]['selprodspec_id'] : 0; ?>">
                    <button type="button" class="btn btn-outline-primary btn-block" onClick="saveSelProdSpecification()"><?php echo Labels::getLabel('LBL_Add', $siteLangId) ?></button>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('.specification-field-js').on('keyup keypress', function(e) {
            var keyCode = e.keyCode || e.which;
            if (keyCode === 13) {
                e.preventDefault();
                return false;
            }
        });
    });
</script>