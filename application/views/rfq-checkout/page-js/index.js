var pageContent = '.checkout-content-js';
var paymentDiv = '#payment';
var financialSummary = '.summary-listing';

function checkLogin() {
    if (isUserLogged() == 0) {
        loginPopUpBox();
        return false;
    }
    return true;
}

(function () {
    loadFinancialSummary = function (orderId) {
        var data = 'order_id=' + orderId;
        $(financialSummary).html(fcom.getLoader());
        fcom.ajax(fcom.makeUrl('RfqCheckout', 'getFinancialSummary'), data, function (ans) {
            $(financialSummary).html(ans);
        });
    };

    loadPaymentSummary = function (orderId) {
        if (!checkLogin() || orderId == '') {
            return false;
        }
        $(pageContent).html(fcom.getLoader());
        var data = 'order_id=' + orderId;
        fcom.ajax(fcom.makeUrl('RfqCheckout', 'PaymentSummary'), data, function (ans) {
            $(pageContent).html(ans);
            $(paymentDiv).addClass('is-current');
            setTimeout(function () {
                $("#payment_methods_tab li:first a").trigger('click');
            }, 500);
        });
    };

    walletSelection = function (el, orderId) {
        if (!checkLogin()) {
            return false;
        }
        var wallet = ($(el).is(":checked")) ? 1 : 0;
        var data = 'payFromWallet=' + wallet + '&order_id=' + orderId;
        fcom.ajax(fcom.makeUrl('RfqCheckout', 'walletSelection'), data, function (ans) {
            loadPaymentSummary(orderId);
        });
    };

})();
