$(document).ready(function () {
    creditsInfo();
    search(document.frmSearch);
});
(function () {
    var dv = '#creditListing';
    var dvForm = '#withdrawalReqForm';

    search = function (frm) {
        var data = fcom.frmData(frm);
        $(dv).html(fcom.getLoader());
        fcom.ajax(fcom.makeUrl('CryptoWallet', 'search'), data, function (res) {
            $(dv).html(res);
        });
    };

    creditsInfo = function () {
        var div = '#credits-info';
        $(div).html(fcom.getLoader());
        fcom.ajax(fcom.makeUrl('CryptoWallet', 'creditsInfo'), '', function (res) {
            $(div).html(res);
        });
    };

    goToSearchPage = function (page) {
        if (typeof page == undefined || page == null) {
            page = 1;
        }
        var frm = document.frmSearchPaging;
        $(frm.page).val(page);
        search(frm);
    };

    clearSearch = function () {
        document.frmSearch.reset();
        search(document.frmSearch);
    };

    withdrawalReqForm = function () {
        $(dvForm).html(fcom.getLoader());
        fcom.ajax(fcom.makeUrl('CryptoWallet', 'requestWithdrawal'), '', function (res) {
            var rsp = $.parseJSON(res);
            if (rsp.status == 1) {
                $(dvForm).html(rsp.html);
                $(".withdrawForm").removeClass('d-none');
            } else {
                $(dvForm).html('');
                $(".withdrawForm").addClass('d-none');
                $.systemMessage(rsp.msg, 'alert--danger');
            }
            $('html, body').animate({
                scrollTop: $('.withdrawForm').offset().top - 100
            }, 'slow');
        });
    };

    setupWithdrawalReq = function (frm) {
        if (!$(frm).validate())
            return;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('CryptoWallet', 'setupRequestWithdrawal'), data, function (t) {
            $(dvForm).html('');
            creditsInfo();
            search(document.frmSearch);
        });
    };

    closeForm = function () {
        $(dvForm).html('');
        $(".withdrawForm").addClass('d-none');
        $('html, body').animate({
            scrollTop: $('html, body').offset().top - 100
        }, 'slow');
    };

    setUpWalletRecharge = function (frm) {
        if (!$(frm).validate())
            return;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('CryptoWallet', 'setUpWalletRecharge'), data, function (t) {
            if (t.redirectUrl) {
                window.location = t.redirectUrl;
            }
        });
    }

})();
