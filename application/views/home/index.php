<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>

<script>
    events.viewContent();
</script>

<div id="body" class="body" role="main">
    <?php
    if (!empty($blockdata[Extrapage::LANDING_PAGE_FIRST_BLOCK]['epage_content'])) {
        echo FatUtility::decodeHtmlEntities($blockdata[Extrapage::LANDING_PAGE_FIRST_BLOCK]['epage_content']);
    }

    if (!empty($blockdata[Extrapage::LANDING_PAGE_SECOND_BLOCK]['epage_content'])) {
        echo FatUtility::decodeHtmlEntities($blockdata[Extrapage::LANDING_PAGE_SECOND_BLOCK]['epage_content']);
    }

    if (!empty($blockdata[Extrapage::LANDING_PAGE_THIRD_BLOCK]['epage_content'])) {
        echo FatUtility::decodeHtmlEntities($blockdata[Extrapage::LANDING_PAGE_THIRD_BLOCK]['epage_content']);
    }

    if (!empty($blockdata[Extrapage::LANDING_PAGE_FOURTH_BLOCK]['epage_content'])) {
        echo FatUtility::decodeHtmlEntities($blockdata[Extrapage::LANDING_PAGE_FOURTH_BLOCK]['epage_content']);
    }
    ?>

    <section class="section">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md-5">
                    <div class="section__head mb-5 mb-md-0">
                        <h2><?php echo Labels::getLabel('LBL_Frequently_Asked_Questions', $siteLangId); ?></h2>
                        <p><?php echo Labels::getLabel('LBL_Got_questions?_Find_answers_here_first', $siteLangId); ?></p>
                        <div class="text-right mt-4">
                            <div class="img-wrap m-0 d-inline-block">
                                <img src="<?php echo CONF_WEBROOT_URL; ?>images/questions.svg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div id="categoryPanel" class="faq-filters mb-4"></div>
                    <div id="listing" class="faq"></div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="application/ld+json">
    {
        "@context": "http://schema.org",
        "@type": "Organization",
        <?php if (FatApp::getConfig("CONF_WEBSITE_NAME_1", FatUtility::VAR_STRING, '')) { ?> "name": <?php echo FatApp::getConfig("CONF_WEBSITE_NAME_1", FatUtility::VAR_STRING, ''); ?>,
        <?php } ?> "url": <?php echo $_SERVER['HTTP_HOST']; ?>,
        "logo": <?php echo CommonHelper::generateFullFileUrl('image', 'mainHeaderLogo', array($siteLangId), CONF_WEBROOT_FRONT_URL); ?>,
    }
</script>

<script>
    $(document).ready(function() {
        $(".faq").on("click", ".faq-question", function() {
            $(this).parent().toggleClass("active").find('.js-target').slideToggle();
            $(this).parent().siblings().removeClass("active").find('.js-target').slideUp(400);
        });

        searchFaqs();
        faqCategories();
    });

    searchFaqs = function(catId = 0) {
        if (catId > 0) {
            $('.is--active').removeClass('is--active');
            $('#' + catId).addClass('is--active');
        }
        fcom.ajax(fcom.makeUrl('Home', 'searchFaqs', [catId]), '', function(ans) {
            $('#listing').html(ans);
        });
    };

    faqCategories = function() {
        fcom.ajax(fcom.makeUrl('Home', 'faqCategories'), '', function(ans) {
            $('#categoryPanel').html(ans);
        });
    }
</script>