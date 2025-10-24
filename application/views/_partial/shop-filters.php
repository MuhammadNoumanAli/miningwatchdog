<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php $subscriptionsArray = $filters['subscriptionsArray'];

$subscriptionsCheckedArray = $filters['subscriptionsCheckedArray'];
$countriesCheckedArray = $filters['countriesCheckedArray'];
$countriesArray = $filters['countriesArray'];
$siteLangId = $filters['siteLangId'];

?>
<div class="page-filters">
    <div class="container container--fixed -clearfix">
        <div class="row">
            <?php if (isset($subscriptionsArray) && $subscriptionsArray) {
                $subscriptionsCheckedArray = (isset($subscriptionsCheckedArray) && !empty($subscriptionsCheckedArray)) ? $subscriptionsCheckedArray : array(); ?>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="field-set">
                        <div class="select-dropdown">
                            <a href="javascript:void(0)" class="select-dropdown__trigger select-dropdown__trigger-js"><?php echo Labels::getLabel('LBL_Seller_Subscription', $siteLangId); ?></a>
                            <div class="select-dropdown__target select-dropdown__target-js" style="display: none;">
                                <div class="drop-down__body custom-scroller" tabindex="0" style="width: 90px; padding-right: 10px; outline: none; overflow: hidden;">
                                    <ul class="list-vertical">
                                        <?php foreach ($subscriptionsArray as $subscription) { ?>
                                            <li><label class="checkbox subscriptionlist" id="subscription_<?php echo $subscription['ossubs_plan_id']; ?>"><input name="subscriptions" value="<?php echo $subscription['ossubs_plan_id']; ?>" type="checkbox" <?php if (in_array($subscription['ossubs_plan_id'], $subscriptionsCheckedArray)) {
                                                                                                                                                                                                                                                                    echo "checked='true'";
                                                                                                                                                                                                                                                                } ?>><i class="input-helper"></i><?php echo (!empty($subscription['spackage_name'])) ? $subscription['spackage_name'] : $subscription['spackage_identifier']; ?> </label></li>
                                        <?php } ?>

                                    </ul>
                                </div>
                                <div style="position: absolute; z-index: 1; margin: 0px; padding: 0px; display: none; left: 100px; top: 0px;">
                                    <div class="enscroll-track scroll__track" style="position: relative; height: 114px;"><a href="" class="scroll__handle" style="position: absolute; z-index: 1; height: 114px;">
                                            <div class="top"></div>
                                            <div class="bottom"></div>
                                        </a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php }
            if (isset($countriesArray) && $countriesArray) {
                $countriesCheckedArray = (isset($countriesCheckedArray) && !empty($countriesCheckedArray)) ? $countriesCheckedArray : array();
            ?>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="field-set">
                        <div class="select-dropdown">
                            <a href="javascript:void(0)" class="select-dropdown__trigger select-dropdown__trigger-js"><?php echo Labels::getLabel('LBL_Seller_Country', $siteLangId); ?></a>
                            <div class="select-dropdown__target select-dropdown__target-js" style="display: none;">
                                <div class="drop-down__body custom-scroller" tabindex="0" style="width: 90px; padding-right: 10px; outline: none; overflow: hidden;">
                                    <ul class="list-vertical">
                                        <?php foreach ($countriesArray as $country) { ?>
                                            <li><label class="checkbox country" id="country_<?php echo $country['country_id']; ?>"><input name="countries" value="<?php echo $country['country_id']; ?>" type="checkbox" <?php if (in_array($country['country_id'], $countriesCheckedArray)) {
                                                                                                                                                                                                                                echo "checked='true'";
                                                                                                                                                                                                                            } ?>><i class="input-helper"></i><?php echo $country['country_name']; ?> </label></li>
                                        <?php } ?>

                                    </ul>
                                </div>
                                <div style="position: absolute; z-index: 1; margin: 0px; padding: 0px; display: none; left: 100px; top: 0px;">
                                    <div class="enscroll-track scroll__track" style="position: relative; height: 114px;"><a href="" class="scroll__handle" style="position: absolute; z-index: 1; height: 114px;">
                                            <div class="top"></div>
                                            <div class="bottom"></div>
                                        </a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <?php echo $frm->getFormHtml(); ?>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="switch-group">
                    <a href="javascript:void(0)" class="switch switch-js is-grid -hide-mobile is-active">
                        <span class="svg-icon"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15">
                                <path d="M1306,302h3v3l-3-.025V302Zm6,0h3v3h-3v-3Zm6,0h3v2.975l-3,.025v-3Zm-12,6h3v3h-3v-3Zm6,0h3v3h-3v-3Zm6,0h3v3h-3v-3Zm-12,6h3v3h-3v-3Zm6,0h3v3h-3v-3Zm6,0h3v3h-3v-3Z" transform="translate(-1306 -302)"></path>
                            </svg>
                        </span>
                    </a>
                    <a href="javascript:void(0)" class="switch switch-js is-list -hide-mobile">
                        <span class="svg-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="14" viewBox="0 0 16 14">
                                <path d="M1363,299h3v2l-3-.017V299Zm5,0h11v2h-11v-2Zm-5,6h3v2h-3v-2Zm5,0h11v2h-11v-2Zm-5,6h3v2h-3v-2Zm5,0h11v2h-11v-2Z" transform="translate(-1363 -299)"></path>
                            </svg>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $("document").ready(function() {
        if ($(window).width() > 1050) {
            $('.scrollbar').enscroll({
                verticalTrackClass: 'scroll__track',
                verticalHandleClass: 'scroll__handle'
            });
        }
        <?php /* } */ ?>
        /* ] */
        /* left side filters expand-collapse functionality [ */
        $('.span--expand').bind('click', function() {
            $(this).parent('li.level').toggleClass('is-active');
            $(this).toggleClass('is--active');
            $(this).next('ul').toggle("");
        });
        $('.span--expand').click();
        /* ] */
    });
</script>