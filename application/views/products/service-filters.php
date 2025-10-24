<?php
defined('SYSTEM_INIT') or die('Invalid Usage.');
$currencySymbolLeft = isset($currencySymbolLeft) ? $currencySymbolLeft : CommonHelper::getCurrencySymbolLeft();
$currencySymbolRight = isset($currencySymbolRight) ? $currencySymbolRight : CommonHelper::getCurrencySymbolRight();
$catCodeArr = array();
$displayPrice = Product::isDisplayPriceByAdmin();
if (isset($prodcat_code)) {
    $currentCategoryCode = substr($prodcat_code, 0, -1);
    $catCodeArr = explode("_", $currentCategoryCode);
    array_walk($catCodeArr, function (&$n) {
        $n = FatUtility::int($n);
    });
}

?>
<!--Filters[ -->
<?php $priceFilterExist = false;
if ($displayPrice && (isset($priceArr) && $priceArr)) {
    $priceFilterExist = true;
} ?>
<div class="filters__head">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h5 class="mb-0"><?php echo Labels::getLabel('LBL_FILTERS', $siteLangId); ?></h5>
        </div>
        <div><a href="javascript:void(0)" class="resetAll link" id="resetAll" onClick="resetListingFilter(<?php echo $priceFilterExist; ?>)" style="display:none;"><?php echo Labels::getLabel('LBL_Reset_All', $siteLangId); ?></a></div>
    </div>
    <div class="selected-filters" id="filters"> </div>
</div>


<div class="filters__body">

    <?php if (isset($categoriesArr) && $categoriesArr) {
    ?>
        <div class="filters-widget widget-js">
            <div class="filters-widget__head widget-trigger-js filter-head-js1">
                <h6 class="mb-0"><?php echo Labels::getLabel('LBL_Categories', $siteLangId); ?></h6>
            </div>
            <?php if (!$shopCatFilters) {
            ?>
                <div class="filters-widget__body widget-target-js">
                    <div id="accordian" class="cat-accordion filters-scroll">
                        <nav class="vertical-nav vertical-nav-js">
                            <ul class="">
                                <?php
                                foreach ($categoriesArr as $cat) {
                                    $catUrl = CommonHelper::generateUrl('category', 'view', array($cat['prodcat_id']));
                                ?>
                                    <li>
                                        <a class="filter_categories" data-id="<?php echo $cat['prodcat_id']; ?>" href="<?php echo $catUrl; ?>"><?php echo $cat['prodcat_name']; ?></a>
                                        <?php
                                        if (count($cat['children']) > 0) {
                                            echo '<span class="acc-trigger1 nav-trigger nav-trigger-js" ripple="ripple" ripple-color="#000"></span>';
                                        }
                                        ?>

                                        <?php
                                        if (count($cat['children']) > 0) {
                                            echo '<ul style="display:none;">';
                                            foreach ($cat['children'] as $children) {
                                        ?>
                                    <li>
                                        <a class="filter_categories" data-id="<?php echo $children['prodcat_id']; ?>" href="<?php echo CommonHelper::generateUrl('category', 'view', array($children['prodcat_id'])); ?>"><?php echo $children['prodcat_name']; ?></a>
                                        <?php
                                                if (isset($children['children']) && count($children['children']) > 0) {
                                                    echo '<span class="acc-trigger1 nav-trigger nav-trigger-js" ripple="ripple" ripple-color="#000"></span>';
                                                }
                                        ?>

                                        <?php
                                                if (isset($children['children']) && count($children['children']) > 0) {
                                                    echo '<ul style="display:none;">';
                                                    foreach ($children['children'] as $subChildren) {
                                        ?>
                                    <li>
                                        <a class="filter_categories" data-id="<?php echo $subChildren['prodcat_id']; ?>" href="<?php echo CommonHelper::generateUrl('category', 'view', array($subChildren['prodcat_id'])); ?>"><?php echo $subChildren['prodcat_name']; ?></a>
                                        <?php
                                                        if (isset($subChildren['children']) && count($subChildren['children']) > 0) {
                                                            echo '<span class="acc-trigger1 nav-trigger nav-trigger-js" ripple="ripple" ripple-color="#000"></span>';
                                                        }
                                        ?>


                                        <?php
                                                        if (isset($subChildren['children']) && count($subChildren['children']) > 0) {
                                                            echo '<ul style="display:none;">';
                                                            foreach ($subChildren['children'] as $subSubChildren) {
                                        ?>

                                    <li>
                                        <a class="filter_categories" data-id="<?php echo $subSubChildren['prodcat_id']; ?>" href="<?php echo CommonHelper::generateUrl('category', 'view', array($subSubChildren['prodcat_id'])); ?>"><?php echo $subSubChildren['prodcat_name']; ?></a>
                                        <?php
                                                                if (isset($subSubChildren['children']) && count($subSubChildren['children']) > 0) {
                                                                    echo '<span class="acc-trigger1 nav-trigger nav-trigger-js" ripple="ripple" ripple-color="#000"></span>';
                                                                }
                                        ?>

                                    </li>
                            <?php
                                                            }
                                                            echo '</ul>';
                                                        }
                            ?>
                            </li>
                    <?php
                                                    }
                                                    echo '</ul>';
                                                }
                    ?>
                    </li>
            <?php
                                            }
                                            echo '</ul>';
                                        }
            ?>

            </li>
        <?php }
        ?>
                            </ul>
                        </nav>
                        <!--<a onClick="alert('Pending')" class="btn btn--link ripplelink"><?php echo Labels::getLabel('LBL_View_more', $siteLangId); ?> </a> -->
                    </div>
                </div>
        </div>
    <?php } else { //Work in Progress
    ?>
        <div class="brands-list toggle-target scrollbar-filters" id="scrollbar-filters">
            <ul>
                <?php
                $seprator = '&raquo;&raquo;&nbsp;&nbsp;';
                foreach ($categoriesArr as $cat) {
                    $catName = $cat['prodcat_name'];
                    $productCatCode = explode("_", $cat['prodcat_code']);
                    $productCatName = '';
                    $seprator = '';
                    foreach ($productCatCode as $code) {
                        $code = FatUtility::int($code);
                        if ($code) {
                            if (isset($categoriesArr[$code]['prodcat_name'])) {
                                $productCatName .= $seprator . $categoriesArr[$code]['prodcat_name'];
                                $seprator = '&raquo;&raquo;&nbsp;&nbsp;';
                            }
                        }
                    }
                ?>
                    <li>
                        <label class="checkbox brand" id="prodcat_<?php echo $cat['prodcat_id']; ?>"><input name="category" value="<?php echo $cat['prodcat_id']; ?>" type="checkbox" data-title="<?php echo $catName; ?>" <?php
                                                                                                                                                                                                                            if (in_array($cat['prodcat_id'], $prodcatArr)) {
                                                                                                                                                                                                                                echo "checked";
                                                                                                                                                                                                                            }
                                                                                                                                                                                                                            ?>><i class="input-helper"></i><?php echo $productCatName; ?></label></a>
                    </li>

                <?php }
                ?>
            </ul>
            <!--<a onClick="alert('Pending')" class="btn btn--link ripplelink"><?php echo Labels::getLabel('LBL_View_More', $siteLangId); ?> </a> -->
        </div>

    <?php }
    ?>
<?php
    }
?>
<!-- ] -->
<!--Price Filters[ -->
<?php if ($displayPrice && isset($priceArr) && $priceArr && $priceArr['maxPrice'] > 0) { ?>
    <div class="filters-widget widget-js">
        <div class="filters-widget__head widget-trigger-js filter-head-js1">
            <h6 class="mb-0"><?php echo Labels::getLabel('LBL_Price', $siteLangId) . ' (' . (CommonHelper::getCurrencySymbolRight() ? CommonHelper::getCurrencySymbolRight() : CommonHelper::getCurrencySymbolLeft()) . ')'; ?> </h6>
        </div>
        <div class="filters-widget__body widget-target-js">
            <div class="price-controls">
                <div class="prices price-controls__range" id="perform_price">
                    <div id="rangeSlider"></div>
                </div>
                <div class="price-controls__form form">
                    <?php $symbol = CommonHelper::getCurrencySymbolRight() ? CommonHelper::getCurrencySymbolRight() : CommonHelper::getCurrencySymbolLeft(); ?>

                    <div class="price-range mt-4">
                        <div class="price-range__group">

                            <span class="range-field">
                                <span class="range-field__value"><?php echo $symbol; ?></span>
                                <span class="range-field__input"><input type="text" value="<?php echo floor($priceArr['minPrice']); ?>" data-defaultvalue="<?php echo $filterDefaultMinValue; ?>" name="priceFilterMinValue" type="text" id="priceFilterMinValue"></span>
                            </span>

                        </div>

                        <div class="price-range__group">

                            <span class="range-field">
                                <span class="range-field__value"><?php echo $symbol; ?></span>
                                <span class="range-field__input"><input type="text" value="<?php echo ceil($priceArr['maxPrice']); ?>" data-defaultvalue="<?php echo $filterDefaultMaxValue; ?>" name="priceFilterMaxValue" type="text" id="priceFilterMaxValue"></span>
                            </span>

                        </div>
                    </div>

                </div>
                <!--<input value="GO" class="btn " name="toVal" type="submit">-->
            </div>
        </div>
    </div>
<?php }
?>
<!-- ] -->

<!-- SELLER COUNTRY FILTER -->
<?php
if (!empty($countriesArr)) {
    $checkedCountriesArr = (isset($checkedCountriesArr) && !empty($checkedCountriesArr)) ? $checkedCountriesArr : array();
?>
    <div class="filters-widget widget-js">
        <div class="filter-head-js1 filters-widget__head widget-trigger-js">
            <h6 class="mb-0"><?php echo Labels::getLabel('LBL_Store_Location', $siteLangId); ?></h6>
        </div>
        <div class="filters-widget__body widget-target-js">
            <div class="scrollbar-filters" id="scrollbar-filters">
                <ul class="list-vertical countryFilter-js">
                    <?php
                    foreach ($countriesArr as $country) {
                    ?>
                        <li>
                            <label class="checkbox country" id="country_<?php echo $country['country_id']; ?>">
                                <input name="country" data-id="country_<?php echo $country['country_id']; ?>" value="<?php echo $country['country_id']; ?>" data-title="<?php echo $country['country_name']; ?>" type="checkbox" <?php echo (in_array($country['country_id'], $checkedCountriesArr)) ? "checked" : ''; ?>>
                                <i class="input-helper"></i>
                                <?php echo $country['country_name']; ?>
                            </label>
                        </li>
                    <?php
                    }
                    ?>
                </ul>
            </div>
        </div>
        <?php if (count($countriesArr) >= 10) { ?>
            <div class="py-3">
                <a href="javascript:void(0)" onClick="serviceCountriesFilters();" class="link"><?php echo Labels::getLabel('LBL_View_More', $siteLangId); ?> </a>
            </div>
        <?php } ?>

    </div>


<?php }
?>
</div>
<div class="filters__footer">
    <div class="filter-actions">
        <a href="javascript:void(0);" onclick="resetListingFilter(<?php echo $priceFilterExist; ?>)" class="filter-actions__trigger filter-actions__reset trigger-js clear-fileters is-active"><?php echo Labels::getLabel('LBL_Clear_All', $siteLangId); ?></a>
        <a href="javascript:void(0);" class="filter-actions__trigger filter-actions__submit apply-fileters trigger-js"><?php echo Labels::getLabel('LBL_Apply', $siteLangId); ?></a>
    </div>
</div>
<!-- ] -->
<!-- ] -->
<script language="javascript">
    var catCodeArr = <?php echo json_encode($catCodeArr); ?>;
    $.each(catCodeArr, function(key, value) {
        if ($("ul li a[data-id='" + value + "']").parent().find('span')) {
            $("ul li a[data-id='" + value + "']").parent().find('span:first').addClass('is--active');
            $("ul li a[data-id='" + value + "']").parent().find('ul:first').css('display', 'block');
        }

    });

    $("document").ready(function() {
        var min = 0;
        var max = 0;
        <?php if ($displayPrice &&  isset($priceArr) && $priceArr) { ?>
            var $from = $('input[name="priceFilterMinValue"]');
            var $to = $('input[name="priceFilterMaxValue"]');
            var range,
                min = Math.floor(<?php echo $filterDefaultMinValue; ?>),
                max = Math.floor(<?php echo $filterDefaultMaxValue; ?>),
                from,
                to;

            const len = 4;
            var step = (max - min) / (len - 1);
            var steps = Array(len).fill().map((_, idx) => min + (idx * step));
            var rangeSlider = document.getElementById('rangeSlider');
            noUiSlider.create(rangeSlider, {
                start: [$from.val(), $to.val()],
                step: Math.floor(step / len),
                range: {
                    'min': [min],
                    'max': [max]
                },
                connect: true,
                tooltips: true,
                direction: '<?php echo $layoutDirection; ?>',
                pips: {
                    mode: 'values',
                    values: steps,
                    density: 4
                }
            });

            rangeSlider.noUiSlider.on('change', function(values, handle) {
                var value = values[handle];
                /* handle return 0,1(min hanle and max handle) in RTL it return opposite */
                if (handle) {
                    to = value;
                } else {
                    from = value;
                }
                updateValues();
                addPricefilter(true);
            });

            var updateRange = function() {
                rangeSlider.noUiSlider.set([from, to]);
                updateValues();
                addPricefilter();
            };

            $from.on("change", function() {
                from = $(this).prop("value");
                if (!$.isNumeric(from)) {
                    from = 0;
                }
                if (from < min) {
                    from = min;
                }
                if (from >= max) {
                    from = (max - 1);
                }
                updateRange();
            });

            $to.on("change", function() {
                to = $(this).prop("value");
                if (!$.isNumeric(to)) {
                    to = 0;
                }
                if (to > max) {
                    to = max;
                }
                if (to < min) {
                    to = min;
                }
                updateRange();
            });

            var updateValues = function() {
                $from.prop("value", from);
                $to.prop("value", to);
            };


            updatePriceFilter(<?php echo floor($priceArr['minPrice']); ?>, <?php echo ceil($priceArr['maxPrice']); ?>);
        <?php } ?>

        /* left side filters scroll bar[ */

        <?php if (true === $shopCatFilters) { ?>
            // new SimpleBar(document.getElementById('accordian'));
        <?php } ?>
        var x = document.getElementsByClassName("scrollbar-filters");
        var i;
        for (i = 0; i < x.length; i++) {
            new SimpleBar(x[i]);
        }
        /* ] */

        /* left side filters expand-collapse functionality [ */
        $('.span--expand').bind('click', function() {
            $(this).parent('li.level').toggleClass('is-active');
            $(this).toggleClass('is--active');
            $(this).next('ul').toggle("");
        });
        $('.span--expand').click();
        /* ] */



        if ('rtl' == langLbl.layoutDirection && 0 < $("[data-simplebar]").length) {
            $("[data-simplebar]").attr('data-simplebar-direction', 'rtl');
        }


        $('.nav-trigger-js').click(function() {
            if ($(this).hasClass('is-active')) {
                $(this).removeClass('is-active');
                $(this).next('.vertical-nav-js > ul > li ul').find('.nav-trigger-js').removeClass('is-active');
                $(this).next('.vertical-nav-js > ul > li ul').slideUp();
                $(this).next('.vertical-nav-js > ul > li ul').find('.vertical-nav-js > ul > li ul').slideUp();
                return false;
            }
            $('.nav-trigger-js').removeClass('is-active');
            $(this).addClass("is-active");
            $(this).parents('ul').each(function() {
                $(this).siblings('span').addClass('is-active');
            });
            $(this).closest('ul').find('li .vertical-nav-js > ul > li ul').slideUp();
            $(this).next('.vertical-nav-js > ul > li ul').slideDown();
        });


    });

    $("#accordian li span.acc-trigger").click(function() {
        var link = $(this);
        var closest_ul = link.siblings("ul");

        if (link.hasClass("is--active")) {
            closest_ul.slideUp();
            link.removeClass("is--active");
        } else {
            closest_ul.slideDown();
            link.addClass("is--active");
        }
    });



    $(".widget-target-js").hide();
    $(".widget-target-js:first").show();
    $(".widget-trigger-js").click(function() {
        if ($(this).parents('.widget-js').hasClass('is-active')) {
            $(this).siblings('.accordian__target-js').slideUp();
            $('.accordian-js').removeClass('is-active');
        } else {
            $('.widget-js').removeClass('is-active');
            $(this).parents('.widget-js').addClass('is-active');
            $('.widget-target-js').hide();
            $(this).siblings('.widget-target-js').show();
        }
    });

    $(".apply-fileters").click(function() {
        $("#filters-js").removeClass("is-visible");
        $(".is-toggle").removeClass("is-toggle");
    });
</script>