function setupTag(frm)
{
	let getFrm = $('#tagForm')[0];
	let validator = $(getFrm).validation({errordisplay: 3});
	validator.validate();
	if (!validator.isValid())
		return;
	var tagId = $('input[name = "tag_id"]').val();
	let data = fcom.frmData(getFrm);
	fcom.ajax(fcom.makeUrl('Tags', 'setup'), data, function (t) {
		let ans = JSON.parse(t);
		if (ans.status == 1) {
			$.mbsmessage(ans.msg, true, 'alert--success');
			
			if (tagId == 0) {
				$('input[name = "tag_id"]').val(ans.tag_id);
				window.location = fcom.makeUrl('Tags', '');
			}
			return;
		}
		$.mbsmessage(ans.msg, true, 'alert--danger');
	});
}