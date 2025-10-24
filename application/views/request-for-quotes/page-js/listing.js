$(document).ready(function () {
    searchQuotesRequests(document.frmSearchQuotesRequests);
});
(function () {
    var runningAjaxReq = false;
    var dv = '#listing';

    searchQuotesRequests = function (frm) {
        var data = fcom.frmData(frm);
        $(dv).html(fcom.getLoader());

        fcom.ajax(fcom.makeUrl('RequestForQuotes', 'search'), data, function (res) {
            $(dv).html(res);
        });
    };

    reloadList = function () {
        searchQuotesRequests(document.frmSearchQuotesRequests);
    };

    goToSearchPage = function (page) {
        if (typeof page == undefined || page == null) {
            page = 1;
        }
        var frm = document.frmSearchQuotesRequestsPaging;
        $(frm.page).val(page);
        searchQuotesRequests(frm);
    };

    clearSearch = function () {
        document.frmSearchQuotesRequests.reset();
        searchQuotesRequests(document.frmSearchQuotesRequests);
    };

})();
