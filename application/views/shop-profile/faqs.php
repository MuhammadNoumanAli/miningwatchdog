<?php
$variables = array('language' => $language, 'siteLangId' => $siteLangId, 'shop_id' => $shop_id, 'action' => 'faq');
$this->includeTemplate('seller/_partial/shop-navigation.php', $variables, false);
?>
<div class="cards">
    <div class="cards-content ">
        <div class="tabs__content">
            <div class="row">
                <div class="col-lg-12 col-md-12" id="shopFormBlock"> 
                    <div class="tabs tabs-sm tabs--scroll clearfix text-right">
                        <p style="width:100%;" class="faq-button--js">
                            <a href="javascript:void(0)" onclick="addUpdateFaqForm();" class="btn btn-outline-primary btn--sm"> <?php echo Labels::getLabel('LBL_ADD_FAQ', $siteLangId); ?></a>
                        </p>
                    </div>

                    <div id="faq-form"></div>
                    <div class="divider"></div>
                    <div id="faq-listing"></div>
                </div>
            </div>
        </div>
    </div>
</div>