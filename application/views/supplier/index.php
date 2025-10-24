<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div id="body" class="body">
    <?php
    $haveBgImage = AttachedFile::getAttachment(AttachedFile::FILETYPE_SELLER_PAGE_SLOGAN_BG_IMAGE, $slogan['epage_id'], 0, $siteLangId);
    $bgImageUrl = ($haveBgImage) ? CommonHelper::generateFileUrl('Image', 'cblockBackgroundImage', array($slogan['epage_id'], $siteLangId, 'LARGE', AttachedFile::FILETYPE_SELLER_PAGE_SLOGAN_BG_IMAGE)) :  CONF_WEBROOT_URL . "images/seller-bg.jpg";
    ?>
    <section class="section section-seller">
        <div class="seller-banner">
            <img src="<?php echo $bgImageUrl; ?>" alt="">
        </div>

        <div class="container">
            <div class="float-box">
                <div class="float-box__container">
                    <div class="float-box__head">
                        <?php echo FatUtility::decodeHtmlEntities($slogan['epage_content']); ?>
                    </div>
                    <div class="float-box__body">
                        <?php $sellerFrm->developerTags['colClassPrefix'] = 'col-lg-12 col-md-12 col-sm-';
                        $sellerFrm->developerTags['fld_default_col'] = 12;
                        echo $sellerFrm->getFormHtml(); ?>
                        <p class="text-center help-text"><?php echo FatUtility::decodeHtmlEntities($formText['epage_content']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    if (!empty($block1['epage_content'])) {
        echo FatUtility::decodeHtmlEntities($block1['epage_content']);
    }
    if (!empty($block2['epage_content'])) {
        echo FatUtility::decodeHtmlEntities($block2['epage_content']);
    }
    if (!empty($block3['epage_content'])) {
        echo FatUtility::decodeHtmlEntities($block3['epage_content']);
    }
    ?>

    <?php
    if ($faqCount > 0) { ?>
        <section class="section">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-md-5">
                        <div class="section__head mb-5 mb-md-0">
                            <h2><?php echo Labels::getLabel('LBL_Frequently_Asked_Questions', $siteLangId); ?></h2>
                            <p class="pt-2"><?php echo Labels::getLabel('LBL_Got_questions?_Find_answers_here_first', $siteLangId); ?></p>
                            <div class="text-right mt-4">
                                <div class="img-wrap m-0 d-inline-block">
                                    <img src="/images/questions.svg" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="faq">
                            <?php foreach ($faqListing as $faqlist) {  ?>
                                <div class="faq__item js-trigger">
                                    <div class="faq-question">
                                        <h6><?php echo $faqlist['faq_title']; ?></h6>
                                    </div>
                                    <div class="faq-answer js-target">
                                        <p><?php echo $faqlist['faq_content']; ?></p>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php } ?>

</div>

<script>
    $(document).ready(function() {
        $(".faq").on("click", ".faq-question", function() {
            $(this).parent().toggleClass("active").find('.js-target').slideToggle();
            $(this).parent().siblings().removeClass("active").find('.js-target').slideUp(400);
        });
    });
</script>