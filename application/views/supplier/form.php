<?php $frm->setFormTagAttribute('class', 'form form--registration');
$frm->setFormTagAttribute('onsubmit', 'register(this); return(false);');

/* $frm->developerTags['colClassPrefix'] = 'col-lg-12 col-md-12 col-sm-';
$frm->developerTags['fld_default_col'] = 12; */
?>

<div class="step-container__head">
	<h1 class="page-title mb-4"><?php echo Labels::getLabel('LBL_Seller_Registration',$siteLangId);?></h1>
	<div class="steps-vertical">
		<ul>
			<li class="steps-vertical__item is-current is--active">
				<a href="javascript:void(0)">
					<span class="steps-vertical__count">1</span>
					<span class="steps-vertical__label"><?php echo Labels::getLabel('LBL_Personal_Details',$siteLangId);?></span>
				</a>
			</li>
			<li class="steps-vertical__item">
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

<div class="step-container__body">

                        <div class="step-container__title text-center mb-5">
                            <h6 class="mb-2"><?php echo Labels::getLabel('LBL_Personal_Information',$siteLangId);?></h6>
                            <p><?php echo Labels::getLabel('LBL_In_order_to_complete_registration',$siteLangId); ?></p>
                        </div>


                        <?php echo $frm->getFormTag(); ?>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="field-set">
                                        <div class="caption-wraper">
                                            <label class="field_label"><?php echo Labels::getLabel('LBL_NAME',$siteLangId);?> <span class="mandatory">*</span></label>
                                        </div>
                                        <div class="field-wraper">
                                            <div class="field_cover"><?php echo $frm->getFieldHTML('user_name');?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="field-set">
                                        <div class="caption-wraper">
                                            <label class="field_label"><?php echo Labels::getLabel('LBL_USERNAME',$siteLangId);?> <span class="mandatory">*</span></label>
                                        </div>
                                        <div class="field-wraper">
                                            <div class="field_cover"><?php echo $frm->getFieldHTML('user_username');?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="field-set">
                                        <div class="caption-wraper">
                                            <label class="field_label"><?php echo Labels::getLabel('LBL_EMAIL',$siteLangId);?> <span class="mandatory">*</span></label>
                                        </div>
                                        <div class="field-wraper">
                                            <div class="field_cover"><?php echo $frm->getFieldHTML('user_email');?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-md-6">
                                    <div class="field-set">
                                        <div class="caption-wraper">
                                            <label class="field_label"><?php echo Labels::getLabel('LBL_PASSWORD',$siteLangId);?> <span class="mandatory">*</span></label>
                                        </div>
                                        <div class="field-wraper">
                                            <div class="field_cover">
											<?php echo $frm->getFieldHTML('user_password');?>
											</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="field-set">
                                        <div class="caption-wraper">
                                            <label class="field_label"><?php echo Labels::getLabel('LBL_CONFIRM_PASSWORD',$siteLangId);?>  <span class="mandatory">*</span></label>
                                        </div>
                                        <div class="field-wraper">
                                            <div class="field_cover">
											<?php echo $frm->getFieldHTML('password1');?>
											</div>
                                        </div>
                                    </div>
                                </div>
                            </div>


							<div class="row">
							  <div class="col-md-12">
								<div class="field-set">
								  <label class="checkbox">
									<?php
												$fld = $frm->getFieldHTML('agree');
												$fld = str_replace("<label >","",$fld);
												$fld = str_replace("</label>","",$fld);
												echo $fld;
											?>
									<i class="input-helper"></i> <?php echo sprintf(Labels::getLabel('LBL_I_agree_to_the_terms_conditions',$siteLangId),
							"<a target='_blank' href='$termsAndConditionsLinkHref'>".Labels::getLabel('LBL_Terms_Conditions',$siteLangId).'</a>');?> </label>
								  <?php if($frm->getField('user_newsletter_signup')) { ?>
								  <span class="gap"></span>
								  <label class="checkbox">
									<?php
												$fld = $frm->getFieldHTML('user_newsletter_signup');
												$fld = str_replace("<label >","",$fld);
												$fld = str_replace("</label>","",$fld);
												echo $fld;
											?>
									<i class="input-helper"></i> </label>
								  <?php }?>
								</div>
							  </div>
							</div>

                           


                            <div class="row">
                                <div class="col-md-12">
                                    <div class="field-set">
                                        <div class="caption-wraper">
                                            <label class="field_label"></label>
                                        </div>
                                        <div class="field-wraper">
                                            <div class="field_cover d-flex justify-content-end"><?php echo $frm->getFieldHTML('user_id');?> <?php echo $frm->getFieldHTML('btn_submit');?> </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

						<?php  echo $frm->getExternalJS();?>
                        </form>


                    </div>


