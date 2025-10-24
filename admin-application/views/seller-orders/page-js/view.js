$(document).ready(function () {
    $(".div_tracking_number").hide();
    $("select[name='op_status_id']").change(function () {
        var data = 'val=' + $(this).val();
        fcom.ajax(fcom.makeUrl('SellerOrders', 'checkIsShippingMode'), data, function (t) {
            var response = $.parseJSON(t);
            if (response["shipping"] == 1) {
                $(".div_tracking_number").show();
                $(".quality_certificate--js").hide();
            } else if (response["quality_check"] == 1) {
                $(".quality_certificate--js").show();
                $(".div_tracking_number").hide();
            } else {
                $(".div_tracking_number").hide();
                $(".quality_certificate--js").hide();
            }
        });
    });

    $(document).on('click', 'ul.linksvertical li a.redirect--js', function (event) {
        event.stopPropagation();
    });

});
function pageRedirect(op_id) {
    window.location.replace(fcom.makeUrl('SellerOrders', 'view', [op_id]));
}
(function () {
    updateStatus = function () {
        /* if (!$(frm).validate())
         return;
         var op_id = $(frm.op_id).val();
         var data = fcom.frmData(frm);
         fcom.updateWithAjax(fcom.makeUrl('SellerOrders', 'changeOrderStatus'), data, function (t) {
         
         setTimeout("pageRedirect(" + op_id + ")", 1000);
         }); */

        var frm = "form[name='frmOrderComments']";
        if (!$(frm).validate())
            return;

        var data = new FormData($(frm)[0]);
        var op_id = $('form[name="frmOrderComments"] input[name="op_id"]').val();
        $.ajax({
            url: fcom.makeUrl('SellerOrders', 'changeOrderStatus'),
            type: "POST",
            data: data,
            processData: false,
            contentType: false,
            beforeSend: function () {
                $.mbsmessage(langLbl.processing, false, 'alert--process');
            },
            success: function (t) {
                $.mbsmessage.close();
                var ans = $.parseJSON(t);
                if (ans.status == 1) {
                    $.systemMessage(ans.msg, 'alert--success');
                    setTimeout("pageRedirect(" + op_id + ")", 1000);
                } else {
                    $.systemMessage(ans.msg, 'alert--danger');
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert("Error Occurred.");
            }
        });

    };

    updateShippingCompany = function (frm) {
        var data = fcom.frmData(frm);
        var op_id = $(frm.op_id).val();
        if (!$(frm).validate())
            return;
        fcom.updateWithAjax(fcom.makeUrl('SellerOrders', 'updateShippingCompany'), data, function (t) {
            /* window.location.href = fcom.makeUrl('SellerOrders', 'view',[op_id]); */
            setTimeout("pageRedirect(" + op_id + ")", 1000);
        });
    };
})();