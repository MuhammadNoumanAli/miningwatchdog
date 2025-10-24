<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="page">
	<section class="section">
		<div class="sectionhead"><h4><?php echo Labels::getLabel('LBL_Sent_Email_Detail',$adminLangId); ?></h4></div>
		<div class="sectionbody">
			<div class="contentheight">
				<ul class="descList">
					<li>
						<span class="captions"><?php echo Labels::getLabel('LBL_Template_Name',$adminLangId); ?></span>
						<span class="value "><?php echo $data['emailarchive_tpl_name'];?></span>
					</li>
					<li>
						<span class="captions"><?php echo Labels::getLabel('LBL_Subject',$adminLangId); ?></span>
						<span class="value "><?php echo $data['emailarchive_subject'];?></span>
					</li>
					<li>
						<span class="captions"><?php echo Labels::getLabel('LBL_Sent_On',$adminLangId); ?></span>
						<span class="value "><?php echo FatDate::format($data['emailarchive_sent_on']);?></span>
					</li>
					<li>
						<span class="captions"><?php echo Labels::getLabel('LBL_Sent_To',$adminLangId); ?></span>
						<span class="value "><?php echo $data['emailarchive_to_email'];?></span>
					</li>
					<li>
						<span class="captions"><?php echo Labels::getLabel('LBL_Headers',$adminLangId); ?></span>
						<span class="value "><?php echo CommonHelper::renderHtml($data['emailarchive_headers'],true);?></span>
					</li>
					<li>
						<div  class="email-temp"><?php echo CommonHelper::renderHtml($data['emailarchive_body'],true);?></div>
					</li>
					
				</ul>
			</div>
		</div>
	</section>
</div>