$(document).ready(function(){
	searchThreadMessages(document.frmMessageSrch, 1);
});
(function() {
	var dv = '#messageListing';
	var currPage = 1;

	searchThreadMessages = function(frm, append, threadId){
		if(typeof append == undefined || append == null){
			append = 0;
		}

		/*[ this block should be written before overriding html of 'form's parent div/element, otherwise it will through exception in ie due to form being removed from div */
		var data = fcom.frmData(frm);
		// var check = data.split("&");
		var data_array = data.split("&");
		var id = data_array[1].split("=")[1];
		if(id == 0 || id == '0') {
			if(typeof threadId != "undefined"){
				console.log("works ");
				// data = data_array[0]+"&thread_id="+threadId;
				location.reload(); 
			}
		}
		console.log("data ",data);
		/*]*/
		if( append == 1 ){
			$(dv).find('.loader-yk').remove();
		} else {
			$(dv).html(fcom.getLoader());
		}



		fcom.updateWithAjax(fcom.makeUrl('RequestForQuotes','threadMessageSearch'), data, function(ans){
			$.mbsmessage.close();
			console.log("ans ",ans);
			if( append == 1 ){
				$(dv).find('.loader-yk').remove();
				$(dv).prepend(ans.html);
			} else {
				$(dv).html(ans.html);
			}
			$("#loadMoreBtnDiv").html( ans.loadMoreBtnHtml );
		});
	};

	goToLoadPrevious = function(page) {
		if(typeof page == undefined || page == null){
			page = 1;
		}
		currPage = page;
		var frm = document.frmMessageSrch;
		$(frm.page).val(page);
		searchThreadMessages(frm,1);
		$(dv).find('.loader-yk').remove();
	};

	sendMessage = function(frm){
		if (!$(frm).validate()) return;
		var data = fcom.frmData(frm);
		fcom.updateWithAjax(fcom.makeUrl('RequestForQuotes', 'sendMessage'), data, function(t) {
			document.frmMessageSrch.reset();
			$(frm.message_text).val('');
			$(document.frmMessageSrch.page).val(0);
			currPage = 1;
			searchThreadMessages(document.frmMessageSrch, 0, t.threadId);
		});
	};

})();
