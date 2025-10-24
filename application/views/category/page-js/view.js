var frm = document.frmProductSearch;
function resetListingFilter(priceFilterExist) {
	searchArr = [];
	document.frmProductSearch.reset();
    if (document.frmProductSearchPaging) {
        document.frmProductSearchPaging.reset();
    }

	$('#filters a').each(function(){
		id = $(this).attr('class'); 
		id = id.split(' ')[0]; 
		clearFilters(id,this);
	});
	if(priceFilterExist){
		updatePriceFilter();
	}
	reloadProductListing(frm);
	$("#resetAll").hide();
	$("#filters-js").removeClass("is-visible");
	$(".is-toggle").removeClass("is-toggle");
	//searchProducts(frm,0,0,1,1);
}
