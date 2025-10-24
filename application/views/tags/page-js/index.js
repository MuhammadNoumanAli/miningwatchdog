    (function () {
        var runningAjaxMsg = 'some requests already running or this stucked into runningAjaxReq variable value, so try to relaod the page and update the same to WebMaster. ';
        var runningAjaxReq = false;
        var dv = '#tags-listing-js';

        checkRunningAjax = function () {
            if (runningAjaxReq == true) {
                console.log(runningAjaxMsg);
                return;
            }
            runningAjaxReq = true;
        };

        searchTags = function (frm) {
			
			checkRunningAjax();
            var data = fcom.frmData(frm);
            $(dv).html(fcom.getLoader());

            fcom.ajax(fcom.makeUrl('Tags', 'search'), data, function (res) {
                runningAjaxReq = false;
                $(dv).html(res);
            });
        };

        clearSearch = function () {
            document.frmSearchTags.reset();
            searchTags(document.frmSearchTags);
        };

        goToServicesProductSearchPage = function (page = 1) {
            if (typeof page == undefined || page == null) {
                page = 1;
            }
            var frm = document.frmTagSearchPaging;
            $(frm.page).val(page);
            searchTags(frm);
        }
        
		deleteTag = function(tagId){
			var data = 'tagId=' + tagId;
			fcom.updateWithAjax(fcom.makeUrl('Tags', 'deleteItem'), data, function (t) {
				window.location.reload();
			});
		}

    })();

    function changeStatus(tagId, status)
    {
        var data = 'tagId=' + tagId + '&status=' + status;
        fcom.updateWithAjax(fcom.makeUrl('Tags', 'changeStatus'), data, function (t) {
            window.location.reload();
        });
    }
    searchTags();