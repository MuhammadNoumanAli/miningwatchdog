<?php defined('SYSTEM_INIT') or die('Invalid Usage'); ?>
<section class="section bg-gray-dark">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="section-head  section--head--center">
                    <div class="section__heading">
                        <h2><?php echo Labels::getLabel('LBL_Add_Coin_to_wallet', $siteLangId); ?></h2>
                    </div>
                </div>
                <div class="box box--white box--radius p-4">
                    <section id="payment" class="section-checkout">
                        <?php if ($orderInfo['order_usdt_coins'] > 0) { ?>
                            <div class="row">
                                <?php if (!empty($paymentMethod)) { ?>
                                    <div class="col-md-4 mb-4 mb-md-0 ">
                                        <div class="payment_methods_list">
                                            <ul id="payment_methods_tab" class="simplebar-horizontal" data-simplebar>
                                                <li>
                                                    <a href="<?php echo CommonHelper::generateUrl('CryptoWallet', 'PaymentTab', [$orderInfo['order_id'], $paymentMethod['pmethod_id']]); ?>">
                                                        <div class="payment-box">
                                                            <i class="payment-icn">
                                                                <img src="<?php echo CommonHelper::generateFileUrl('Image', 'paymentMethod', [$paymentMethod['pmethod_id'], 'SMALL']); ?>">
                                                            </i>
                                                            <span><?php echo $paymentMethod['pmethod_name']; ?></span>
                                                        </div>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="payment-here">
                                            <div class="you-pay">
                                                <?php echo Labels::getLabel('LBL_Net_Payable', $siteLangId) . ' ' . Labels::getLabel('Lbl_USDT_COINS', $siteLangId); ?> : <?php echo $orderInfo['order_usdt_coins']; ?>
                                            </div>
                                            <div class="gap"></div>
                                            <div id="tabs-container"></div>
                                        </div>
                                    </div>
                                    <?php
                                } else {
                                    echo Labels::getLabel("LBL_Payment_method_is_not_available._Please_contact_your_administrator.", $siteLangId);
                                }
                                ?>
                            </div>
                        <?php } ?>
                    </section>
                </div>
            </div>
        </div>
    </div>
</section>
<?php if ($orderInfo['order_usdt_coins'] > 0) { ?>
    <script type="text/javascript">
        var containerId = '#tabs-container';
        var tabsId = '#payment_methods_tab';
        $(document).ready(function () {
            if ($(tabsId + ' li a.is-active').length > 0) {
                loadTab($(tabsId + ' li A.is-active'));
            }
            $(tabsId + ' a').click(function () {
                if ($(this).hasClass('is-active')) {
                    return false;
                }
                $(tabsId + ' li A.is-active').removeClass('is-active');
                $('li').removeClass('is-active');
                $(this).parent().addClass('is-active');
                loadTab($(this));
                return false;
            });
            $("#payment_methods_tab li:first a").trigger('click');
        });

        function loadTab(tabObj) {
            if (!tabObj || !tabObj.length) {
                return;
            }
            $(containerId).html(fcom.getLoader());
            fcom.ajax(tabObj.attr('href'), '', function (response) {
                var json = $.parseJSON(response);
                if (json.status == 1) {
                    $(containerId).html(json.html);
                    return false;
                }
                $.systemMessage(json.msg, 'alert--danger', false);
            });
        }
    </script>
<?php } ?>