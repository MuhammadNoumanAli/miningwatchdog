<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?> 
<div class="step-container__head">
	<h1 class="page-title mb-4"><?php echo Labels::getLabel('LBL_Seller_Registration',$siteLangId);?></h1>
	<div class="steps-vertical">
		<ul>
			<li class="steps-vertical__item is-completed ">
				<a href="javascript:void(0)">
					<span class="steps-vertical__count">1</span>
					<span class="steps-vertical__label"><?php echo Labels::getLabel('LBL_Personal_Details',$siteLangId);?></span>
				</a>
			</li>
			<li class="steps-vertical__item is-current is--active">
				<a href="javascript:void(0)">
					<span class="steps-vertical__count">2</span>
					<span class="steps-vertical__label"><?php echo Labels::getLabel('LBL_Account_Activation',$siteLangId);?></span>
				</a>
			</li>
			<li class="steps-vertical__item">
				<a href="javascript:void(0)">
					<span class="steps-vertical__count">3</span>
					<span class="steps-vertical__label"><?php echo Labels::getLabel('LBL_Confirmation',$siteLangId);?></span>
				</a>
			</li>
		</ul>
	</div>
</div>
 <?php
    $approvalFrm->setFormTagAttribute('onsubmit', 'setupSupplierApproval(this); return(false);');
    $approvalFrm->setFormTagAttribute('class', 'form form--registration');
    $approvalFrm->developerTags['colClassPrefix'] = 'col-lg-12 col-md-12 col-sm-';
    $approvalFrm->developerTags['fld_default_col'] = 12;
    //echo $approvalFrm->getFormHtml();
?>

<div class="step-container__body">

		<div class="step-container__title text-center mb-5">
			<h6 class="mb-2"><?php echo Labels::getLabel('LBL_Business_Information',$siteLangId); ?></h6>
			<p><?php echo Labels::getLabel('LBL_In_order_to_complete_registration',$siteLangId); ?></p>
		</div>
						
 <?php
    $approvalFrm->setFormTagAttribute('onsubmit', 'setupSupplierApproval(this); return(false);');
    $approvalFrm->setFormTagAttribute('class', 'form form--registration');
    $approvalFrm->developerTags['colClassPrefix'] = 'col-lg-12 col-md-12 col-sm-';
    $approvalFrm->developerTags['fld_default_col'] = 12;
	
	$btnFinishFld = $approvalFrm->getField('btn_submit');
	$btnFinishFld->setFieldTagAttribute('class','float-right');	
    echo $approvalFrm->getFormHtml();
?>
 </div>