$(document).ready(function () {
    search(document.frmSearch);
});
(function () {
    var dv = '#listing';

    goToSearchPage = function (page) {
        if (typeof page == undefined || page == null) {
            page = 1;
        }
        var frm = document.frmSearchPaging;
        $(frm.page).val(page);
        search(frm);
    }

    search = function (form) {
        $(dv).html(fcom.getLoader());
        data = fcom.frmData(form);
        fcom.ajax(fcom.makeUrl('CryptoWithdrawalRequests', 'search'), data, function (res) {
            $(dv).html(res);
        });
    };

    updateStatusForm = function (id) {
        fcom.ajax(fcom.makeUrl('CryptoWithdrawalRequests', 'updateStatusForm', [id]), '', function (t) {
            $.facebox(t, 'faceboxWidth');
        });
    };

    updateStatus = function (frm) {
        if (!$(frm).validate())
            return;
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('CryptoWithdrawalRequests', 'updateStatus'), data, function (t) {
            search(document.frmSearchPaging);
            $(document).trigger('close.facebox');
        });
    };

    clearSearch = function () {
        document.frmSearch.reset();
        search(document.frmSearch);
    };

})();
