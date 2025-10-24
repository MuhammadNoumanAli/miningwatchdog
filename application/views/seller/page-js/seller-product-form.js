$(document).ready(function () {
  sellerProductForm(product_id, selprod_id);
});

$(document).on("change", ".selprodoption_optionvalue_id", function () {
  var frm = document.frmSellerProduct;
  var data = fcom.frmData(frm);
  fcom.ajax(
    fcom.makeUrl("Seller", "checkSellProdAvailableForUser"),
    data,
    function (t) {
      var ans = $.parseJSON(t);
      if (ans.status == 0) {
        $.mbsmessage(ans.msg, false, "alert--danger");
        return;
      }
      $.mbsmessage.close();
    }
  );
});

(function () {
  var runningAjaxReq = false;
  var runningAjaxMsg =
    "some requests already running or this stucked into runningAjaxReq variable value, so try to relaod the page and update the same to WebMaster. ";
  //var dv = '#sellerProductsForm';
  var dv = "#listing";

  checkRunningAjax = function () {
    if (runningAjaxReq == true) {
      console.log(runningAjaxMsg);
      return;
    }
    runningAjaxReq = true;
  };

  loadSellerProducts = function (frm) {
    sellerProducts($(frm.product_id).val());
  };

  sellerProductForm = function (product_id, selprod_id) {
    $("#tabs_001").html(fcom.getLoader());
    fcom.ajax(
      fcom.makeUrl("Seller", "sellerProductGeneralForm", [
        product_id,
        selprod_id,
      ]),
      "",
      function (t) {
        $(".tabs_panel").html("");
        $(".tabs_panel").hide();
        $(".tabs_nav-js  > li").removeClass("is-active");
        $("#tabs_001").show();
        $("a[rel='tabs_001']").parent().addClass("is-active");
        $("#tabs_001").html(t);
        fcom.resetEditorWidth();
      }
    );
  };

  translateData = function (item, defaultLang, toLangId) {
    var autoTranslate = $(
      "input[name='auto_update_other_langs_data']:checked"
    ).length;
    var prodName = $("input[name='selprod_title" + defaultLang + "']").val();
    var prodDesc = $(
      "textarea[name='selprod_comments" + defaultLang + "']"
    ).val();
    var alreadyOpen = $(".collapse-js-" + toLangId).hasClass("show");
    if (autoTranslate == 0 || prodName == "" || alreadyOpen == true) {
      return false;
    }
    /* var data = "product_name=" + prodName + '&product_description=' + prodDesc + "&toLangId=" + toLangId; */
    var data = {
      product_name: prodName,
      product_description: prodDesc,
      toLangId: toLangId,
    };

    fcom.updateWithAjax(
      fcom.makeUrl("Seller", "translatedProductData"),
      data,
      function (t) {
        if (t.status == 1) {
          $("input[name='selprod_title" + toLangId + "']").val(t.productName);
          $("textarea[name='selprod_comments" + toLangId + "']").val(
            t.productDesc
          );
        }
      }
    );
  };

  setUpSellerProduct = function (frm) {
    var getFrm = $("form[name='frmSellerProduct']")[0];
    var validator = $(getFrm).validation({ errordisplay: 3 });
    validator.validate();
    if (!validator.isValid()) return;
    var data = fcom.frmData(getFrm);

    events.customizeProduct();
    runningAjaxReq = true;
    fcom.updateWithAjax(
      fcom.makeUrl("Seller", "setUpSellerProduct"),
      data,
      function (t) {
        runningAjaxReq = false;
        $("input[name='selProdId']").val(t.selprod_id);
        if (productType === PRODUCT_TYPE_DIGITAL) {
          sellerProductDownloadFrm(t.product_id, t.selprod_id);
          return;
        }
        if (t.product_miner_id > 0) {
          selProdSpecificationsSection(t.selprod_id);
          return;
        }
        //window.location.replace(fcom.makeUrl('Seller', 'products'));
        setTimeout(function () {
          window.location.href = fcom.makeUrl("Seller", "products");
        }, 1000);
      }
    );
  };

  setUpMultipleSellerProducts = function (frm) {
    if (!$(frm).validate()) return;

    runningAjaxReq = true;
    var data = fcom.frmData(frm);

    $(".optionFld-js").each(function () {
      var $this = $(this);
      var errorInRow = false;
      $this.find("input").each(function () {
        if (
          $(this).parent().hasClass("fldSku") &&
          CONF_PRODUCT_SKU_MANDATORY != 1
        ) {
          return;
        }
        if ($(this).val().length == 0 || $(this).val() == 0) {
          errorInRow = true;
          return false;
        }
      });
      if (errorInRow) {
        $this.parent().addClass("invalid");
      } else {
        $this.parent().removeClass("invalid");
      }
    });
    if (
      $("#optionsTable-js > tbody > tr.invalid").length ==
      $("#optionsTable-js > tbody > tr").length
    ) {
      $.systemMessage(LBL_MANDATORY_OPTION_FIELDS, "alert--danger");
      return false;
    }

    fcom.updateWithAjax(
      fcom.makeUrl("Seller", "setUpMultipleSellerProducts"),
      data,
      function (t) {
        runningAjaxReq = false;
        if (productType === PRODUCT_TYPE_DIGITAL) {
          sellerProductDownloadFrm(t.product_id, 0);
          return;
        }
        setTimeout(function () {
          window.location.href = fcom.makeUrl("Seller", "products");
        }, 1000);
      }
    );
  };

  sellerProductDownloadFrm = function (product_id, selprod_id) {
    $("#tabs_002").html(fcom.getLoader());
    fcom.ajax(
      fcom.makeUrl("Seller", "sellerProductDownloadFrm", [
        product_id,
        selprod_id,
      ]),
      "",
      function (t) {
        $(".tabs_panel").html("");
        $(".tabs_panel").hide();
        $(".tabs_nav-js  > li").removeClass("is-active");
        $("#tabs_002").show();
        $("a[rel='tabs_002']").parent().addClass("is-active");
        $("#tabs_002").html(t);
        $(".downloadType-js").each(function () {
          $(this).trigger("change");
        });
      }
    );
  };

  setUpSellerProductDownloads = function (type, product_id, selprod_id) {
    var data = new FormData();
    $inputs = $(
      "#frmDownload input[type=text],#frmDownload input[type=textarea],#frmDownload select,#frmDownload input[type=hidden]"
    );
    $inputs.each(function () {
      data.append(this.name, $(this).val());
    });
    data.append("selprod_id", selprod_id);
    if (DIGITAL_DOWNLOAD_FILE == type) {
      $.each($("#downloadable_file" + selprod_id)[0].files, function (i, file) {
        $(dv).html(fcom.getLoader());
        data.append("downloadable_file", file);
        $.ajax({
          url: fcom.makeUrl("Seller", "uploadDigitalFile"),
          type: "POST",
          data: data,
          processData: false,
          contentType: false,
          success: function (t) {
            var ans = $.parseJSON(t);
            if (ans.status == 0) {
              $.mbsmessage(ans.msg, true, "alert--danger");
              sellerProductDownloadFrm(product_id, selprod_id);
              return;
            }
            sellerProductDownloadFrm(product_id, selprod_id);
          },
          error: function (jqXHR, textStatus, errorThrown) {
            alert("Error Occurred.");
          },
        });
      });
    } else {
      var data = fcom.frmData(document.frmDownload);
      data = data + "&" + "selprod_id" + "=" + selprod_id;
      /*if (!$('#frmDownload').validate()) return;*/
      $(dv).html(fcom.getLoader());
      fcom.ajax(
        fcom.makeUrl("Seller", "uploadDigitalFile"),
        data,
        function (t) {
          var ans = $.parseJSON(t);
          if (ans.status == 0) {
            $.mbsmessage(ans.msg, true, "alert--danger");
            return;
          }
          $.systemMessage(ans.msg, "alert--success");
          sellerProductDownloadFrm(product_id, selprod_id);
        }
      );
    }
  };

  deleteDigitalFile = function (selprod_id, afile_id) {
    var agree = confirm(langLbl.confirmDelete);
    if (!agree) {
      return false;
    }
    fcom.updateWithAjax(
      fcom.makeUrl("seller", "deleteDigitalFile", [selprod_id, afile_id]),
      "",
      function (t) {
        sellerProductDownloadFrm(product_id, selprod_id, 0);
      }
    );
  };

  updateDiscountString = function () {
    var splprice_display_list_price = 0;
    var splprice_display_dis_val = 0;
    var splprice_display_dis_type = 0;

    splprice_display_list_price = $(
      "input[name='splprice_display_list_price']"
    ).val();
    if (
      splprice_display_list_price == "" ||
      typeof splprice_display_list_price == undefined
    ) {
      splprice_display_list_price = 0;
    }

    splprice_display_dis_val = $(
      "input[name='splprice_display_dis_val']"
    ).val();
    if (
      splprice_display_dis_val == "" ||
      typeof splprice_display_dis_val == undefined
    ) {
      splprice_display_dis_val = 0;
    }

    splprice_display_dis_type = $(
      "select[name='splprice_display_dis_type']"
    ).val();
    if (
      splprice_display_dis_type == 0 ||
      typeof splprice_display_dis_type == undefined ||
      typeof splprice_display_dis_type == ""
    ) {
      splprice_display_dis_type = FLAT;
    }
    var data =
      "splprice_display_list_price=" +
      splprice_display_list_price +
      "&splprice_display_dis_val=" +
      splprice_display_dis_val +
      "&splprice_display_dis_type=" +
      splprice_display_dis_type;
    $("#special-price-discounted-string").html(fcom.getLoader());
    fcom.ajax(
      fcom.makeUrl("Seller", "getSpecialPriceDiscountString"),
      data,
      function (res) {
        $("#special-price-discounted-string").html(res);
      }
    );
  };

  gotToProucts = function () {
    window.location.href = fcom.makeUrl("seller", "Products");
  };

  selProdSpecificationsSection = function (selProdId) {
    $("#tabs_003").html(fcom.getLoader());
    var data = {
      selProdId: selProdId,
    };
    fcom.ajax(
      fcom.makeUrl("Seller", "selProdSpecificationsSection"),
      data,
      function (t) {
        $(".tabs_panel").html("");
        $(".tabs_panel").hide();
        $(".tabs_nav-js  > li").removeClass("is-active");
        $("#tabs_003").show();
        $("a[rel='tabs_003']").parent().addClass("is-active");
        $("#tabs_003").html(t);
      }
    );
  };

  selProdSpecForm = function (selProdSpecId = 0) {
    var selProdId = $("input[name='selProdId']").val();
    var data = "selProdId=" + selProdId + "&selProdSpecId=" + selProdSpecId;
    fcom.ajax(fcom.makeUrl("Seller", "selProdSpecForm"), data, function (res) {
      $(".specifications-form").html(res);
    });
  };

  selProdSpecifications = function () {
    var selProdId = $("input[name='selProdId']").val();
    var data = "selProdId=" + selProdId;
    fcom.ajax(
      fcom.makeUrl("Seller", "selProdSpecifications"),
      data,
      function (res) {
        $(".specifications-list").html(res);
      }
    );
  };

  saveSelProdSpecification = function () {
    var langId = $("input[name='langId").val();
    var prodspec_name = $("input[name='prodspec_name[" + langId + "]").val();
    var prodspec_value = $("input[name='prodspec_value[" + langId + "]").val();
    if (prodspec_name == "" || prodspec_value == "") {
      $(".erlist_specification_" + langId).show();
      return false;
    }

    $(".erlist_specification_" + langId).hide();
    var frm = $("form.attr-spec-frm--js")[0];
    var data = fcom.frmData(frm);
    fcom.updateWithAjax(
      fcom.makeUrl("Seller", "setUpSelProdSpecifications"),
      data,
      function (t) {
        selProdSpecForm();
        selProdSpecifications();
      }
    );
  };

  deleteSelProdSpec = function (selProdSpecId) {
    var selProdId = $("input[name='selProdId']").val();
    var data = {
      selProdId: selProdId,
      selProdSpecId: selProdSpecId,
    };
    fcom.updateWithAjax(
      fcom.makeUrl("seller", "deleteSelProdSpec"),
      data,
      function (t) {
        selProdSpecifications();
      }
    );
  };

  selProdImages = function (selProdId) {
      fcom.ajax(fcom.makeUrl('Seller', 'selProdImages'), {selProdId:selProdId}, function (t) {
          $('#imageupload_div').html(t);
      });
  };

  sellerProductMedia = function (selProdId) {
      $("#tabs_004").html(fcom.getLoader());
      var data = {
        selProdId: selProdId,
      };
      fcom.ajax(
        fcom.makeUrl("Seller", "sellerProductMedia"),
        data,
        function (t) {
            $(".tabs_panel").html("");
            $(".tabs_panel").hide();
            $(".tabs_nav-js  > li").removeClass("is-active");
            $("#tabs_004").show();
            $("a[rel='tabs_004']").parent().addClass("is-active");
            $("#tabs_004").html(t);
            selProdImages(selProdId);
        }
      );
  };

  popupImage = function (inputBtn) {
    if (inputBtn.files && inputBtn.files[0]) {
        fcom.ajax(fcom.makeUrl('Seller', 'imgCropper'), '', function (t) {
            $.facebox(t, 'faceboxWidth');
            var file = inputBtn.files[0];
            var minWidth = document.selProdImageFrm.min_width.value;
            var minHeight = document.selProdImageFrm.min_height.value;
            var options = {
                aspectRatio: 1 / 1,
                data: {
                    width: minWidth,
                    height: minHeight,
                },
                minCropBoxWidth: minWidth,
                minCropBoxHeight: minHeight,
                toggleDragModeOnDblclick: false,
            };
            $(inputBtn).val('');
            return cropImage(file, options, 'uploadImages', inputBtn);
        });
    }
  };

  uploadImages = function (formData) {
      var selprod_id = document.selProdImageFrm.selprod_id.value;
      formData.append('selprod_id', selprod_id);
      $.ajax({
          url: fcom.makeUrl('Seller', 'setUpSelProdImages'),
          type: 'post',
          dataType: 'json',
          data: formData,
          cache: false,
          contentType: false,
          processData: false,
          beforeSend: function () {
              $('#loader-js').html(fcom.getLoader());
          },
          complete: function () {
              $('#loader-js').html(fcom.getLoader());
          },
          success: function (ans) {
              if (ans.status == 1) {
                  $.mbsmessage(ans.msg, true, 'alert--success');
              } else {
                  $.mbsmessage(ans.msg, true, 'alert--danger');
              }
              selProdImages($('#selProdImageFrm input[name=selprod_id]').val());
              $('#selprod_image').val('');
              $(document).trigger('close.facebox');
          },
          error: function (xhr, ajaxOptions, thrownError) {
              alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
          }
      });
  }

  deleteSelProdImage = function (selProdId, imageId) {
      var agree = confirm(langLbl.confirmDelete);
      if (!agree) {
          return false;
      }
      var data = {selProdId: selProdId, imageId: imageId};
      fcom.ajax(fcom.makeUrl('Seller', 'deleteSelProdImage'), data, function (t) {
          var ans = $.parseJSON(t);
          $.mbsmessage(ans.msg, true, 'alert--success');
          if (ans.status == 0) {
              return;
          }
          selProdImages(selProdId);
      });
  }

})();

$(document).on("click", ".tabs_001", function () {
  var selprod_id = 0;
  if($("input[name='selProdId']").length){
    selprod_id = $("input[name='selProdId']").val()
  }else if($("input[name='selprod_id']").length){
    selprod_id = $("input[name='selprod_id']").val()
  }
  if (selprod_id > 0) {
    sellerProductForm(product_id, selprod_id);
  }
});

$(document).on("click", ".tabs_002", function () {
  var selprod_id = $("input[name='selprod_id']").val()
  if (selprod_id > 0) {
    sellerProductDownloadFrm(product_id, selprod_id);
  }
});

$(document).on("click", ".tabs_003", function () {
  var selProdId = 0;
  if($("input[name='selProdId']").length){
     selProdId = $("input[name='selProdId']").val()
  }else if($("input[name='selprod_id']").length){
     selProdId = $("input[name='selprod_id']").val()
  }
  if (selProdId > 0) {
    selProdSpecificationsSection(selProdId);
  }
});

$(document).on("click", ".tabs_004", function () {
  var selProdId = 0;
  if($("input[name='selProdId']").length){
     selProdId = $("input[name='selProdId']").val()
  }else if($("input[name='selprod_id']").length){
     selProdId = $("input[name='selprod_id']").val()
  }
  if (selProdId > 0) {
    sellerProductMedia(selProdId);
  }
});
