<?php defined('SYSTEM_INIT') or die('Invalid Usage'); ?>
<a  href="<?php echo $url?>" id="redirect" rel="noreferrer"></a>

<!--<iframe src="<?php echo $url?>" id="paymentFrame" width="482" height="450" frameborder="0" scrolling="No" ></iframe>-->
<script type="text/javascript" src="jquery-1.7.2.js"></script>
<script type="text/javascript">

window.onload = function () {
document.getElementById("redirect").click(); };

//     	$(document).ready(function(){
//     		 window.addEventListener('message', function(e) {
// 		    	 $("#paymentFrame").css("height",e.data['newHeight']+'px'); 	 
// 		 	 }, false);
	 	 	
// 		});
</script>