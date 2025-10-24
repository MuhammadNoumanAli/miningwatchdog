$(document).ready(function () {
    getForm();
});
(function () {

    var dv = '#listing';
    getForm = function () {
        $(dv).html(fcom.getLoader());
        fcom.ajax(fcom.makeUrl('SeoSettings', 'form'), '', function (res) {
            $(dv).html(res);
        });
    };

    setup = function (frm) {
        if (!$(frm).validate()) {
            return;
        }
        var data = fcom.frmData(frm);
        fcom.updateWithAjax(fcom.makeUrl('SeoSettings', 'setup'), data, function (ans) {
            getForm();
        });
    }

})();
