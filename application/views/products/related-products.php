<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
if ($relatedProductsRs) {
?>
    <section class="section">
        <div class="container">
            <div class="section-card">
                <div class="section-head">
                    <div class="section-head__title">
                        <h2><?php echo Labels::getLabel('LBL_Similar_Products', $siteLangId); ?></h2>
                    </div>
                </div>
                <div class="section-body">
                    <div class="site-caraousel site-caraousel--6 site-caraousel-js" dir="<?php echo CommonHelper::getLayoutDirection(); ?>">
                        <?php $swipeShop = $shop;
                        $swipeProduct = $product;
                        $shop = [];
                        foreach ($relatedProductsRs as $product) {
                            $productUrl = CommonHelper::generateUrl('Products', 'View', array($product['selprod_id']));
                        ?>
                            <div>
                                <div class="site-caraousel__item">
                                    <div class="product-card product-card--hovered">
                                        <?php include(CONF_THEME_PATH . '_partial/collection/product-card.php'); ?>
                                    </div>
                                </div>
                            </div>

                        <?php }
                        $product = $swipeProduct;
                        $shop =  $swipeShop; ?>
                    </div>
                </div>
            </div>
        </div>
    </section> <?php } ?> <script>
    var rtlmode = false;
    if (langLbl.layoutDirection == 'rtl') {
        rtlmode = true;
    }

    $('.site-caraousel-js').slick({
        dots: false,
        arrows: true,
        rtl: rtlmode,
        infinite: false,
        speed: 300,
        slidesToShow: 6,
        slidesToScroll: 1,
        prevArrow: '<a data-role="none" class="slick-prev" aria-label="previous"></a>',
        nextArrow: '<a data-role="none" class="slick-next" aria-label="next"></a>',
        responsive: [{
                breakpoint: 1599,
                settings: {
                    slidesToShow: 5,
                    slidesToScroll: 1,
                }
            },

            {
                breakpoint: 1199,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    arrows: false,
                    dots: true,
                }
            },
            {
                breakpoint: 1023,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    arrows: false,
                    dots: true,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1,
                    arrows: false,
                    dots: true,

                }
            }
        ]
    });
</script>