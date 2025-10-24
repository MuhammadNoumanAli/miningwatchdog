addTagData = function(e){
	var product_id = $(e.detail.tagify.DOM.originalInput).attr('data-product_id');
	var tag_id = e.detail.tag.id;
	var tag_name = e.detail.tag.title;
	
	if(tag_id != ''){
		fcom.updateWithAjax(fcom.makeUrl('Seller', 'updateServiceTag'), 'service_id='+product_id+'&tag_id='+tag_id, function(t) { });
	}else{
		var tagifyId = e.detail.tag.__tagifyId;
		$('tag[__tagifyid='+tagifyId+']').remove();
	}
}

removeTagData = function(e){
	var tag_id = e.detail.tag.id;
	var product_id = $(e.detail.tagify.DOM.originalInput).attr('data-product_id');
	if(tag_id!=''){
		fcom.updateWithAjax(fcom.makeUrl('Seller', 'removeServiceTag'), 'service_id='+product_id+'&tag_id='+tag_id, function(t) {
		});
	}
}

setupProductLangMetaTag = function (frm, exit){
	if (!$(frm).validate()) return;
	var data = fcom.frmData(frm);
	fcom.updateWithAjax(fcom.makeUrl('seller', 'setupProdMetaLang'), data, function(t) {
		if (!exit && t.langId > 0) {
			editProductMetaTagLangForm(t.metaRecordId, t.langId);
			return ;
		} else {
			$("#dvForm").hide();
			$("#dvAlert").show();
		}
	});
}