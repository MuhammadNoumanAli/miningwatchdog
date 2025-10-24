$(document).ready(function(){
	/* searchShops(document.frmSearchShops); */
});

(function() {
	var dv = '#shopsListing';
	var currPage = 1;
	
	reloadListing = function(){
		searchShops(document.frmSearchShops);
	};
	
	searchShops = function(frm, append){ 
		if(typeof append == undefined || append == null){
			append = 0;
		}
		
		var data = fcom.frmData(frm);
		if( append == 1 ){
			$(dv).prepend(fcom.getLoader());
		} else {
			$(dv).html(fcom.getLoader());
		}
		var qryParam = ($(frm).serialize_without_blank());
		console.log(qryParam);
		fcom.updateWithAjax(fcom.makeUrl('Shops','search'), data, function(ans){
			$.mbsmessage.close();
			if( append == 1 ){
				$(document.frmShopSearchPaging).remove();
				$(dv).find('.loader-yk').remove();
				$(dv).append(ans.html);
			} else {
				$(dv).html(ans.html);
			}
			$("#loadMoreBtnDiv").html( ans.loadMoreBtnHtml ); debugger;
			$("#total_records").html( ans.totalRecords );
		}); 
	};
	
	goToLoadMore = function(page){
		if(typeof page == undefined || page == null){
			page = 1;
		}
		currPage = page;
		var frm = document.frmSearchShopsPaging;		
		$(frm.page).val(page);
		searchShops(frm,1);
	};

	goToShopListingSearchPage = function (page) {
        if (typeof page == undefined || page == null) {
            page = 1;
        }
		currPage = page;
        removePaginationFromLink(page);
        var frm = document.frmShopSearchPaging;
        $(frm.page).val(page);
        $("form[name='frmSearchShopPaging']").remove();
        getSetSelectedOptionsUrl(frm);
        var url = getSearchQueryUrl(true);
        window.location.href = url + setQueryParamSeperator(url) + 'page-' + page;
        
    };

	unFavoriteShopFavorite = function(shopId,e){
		toggleShopFavorite(shopId);
		$(e).attr('onclick','markShopFavorite('+shopId+',this)');
		$(e).html(langLbl.favoriteToShop);
		//reloadListing();
	};
	
	markShopFavorite = function(shopId,e){
		toggleShopFavorite(shopId);
		$(e).attr('onclick','unFavoriteShopFavorite('+shopId+',this)');
		console.log(e);
				$(e).html(langLbl.unfavoriteToShop);
		//reloadListing();
	};

	loadShopListingfilters = function (frm) {
        
        $('.shopFilters-js').html(fcom.getLoader());
        var url = window.location.href; 
        if ($currentPageUrl == removeLastSpace(url) + '/index') {
            url = fcom.makeUrl('Shops', 'filters');
        } else {
            url = url.replace($currentPageUrl, fcom.makeUrl('Shops', 'filters'));
        }

        if (url.indexOf("shops/filters") == -1) {
            url = fcom.makeUrl('Shops', 'filters');
        }  
        //url = fcom.makeUrl('Products','filters');
        var data = fcom.frmData(frm);
        fcom.ajax(url, data, function (res) {
            $('.shopFilters-js').html(res);
            getSetSelectedOptionsUrl(frm);
        });				
    };

	loadRelatedProducts = function (keyword) {
        $('.relatedProducts-js').html(fcom.getLoader());
        var url = window.location.href;
        if ($currentPageUrl == removeLastSpace(url) + '/index') {
            url = fcom.makeUrl('Shops', 'relatedProducts');
        } else {
            url = url.replace($currentPageUrl, fcom.makeUrl('Shops', 'relatedProducts'));
        }

        if (url.indexOf("shops/relatedProducts") == -1) {
            url = fcom.makeUrl('Shops', 'relatedProducts');
        }
        
        var data = 'keyword='+keyword;
        fcom.ajax(url, data, function (res) { 
            $('.relatedProducts-js').html(res);
			if(res=="") {
				$(".page-view__middle").addClass("page-view_fullwidth");	
			}else {
				$(".page-view__middle").removeClass("page-view_fullwidth");
			}
			var frm = document.frmShopSearchPaging;
            getSetSelectedOptionsUrl(frm);
        });
    };


})();