<?php $this->pageTitle=UserModule::t("Registration") . ' :: '.Yii::app()->name;?>
<?php $this->beginContent('/layouts/form'); ?>
<section id="features">
 	<div class="step priority">
   	<ul>
      	<li class="first 1 disable"><?php echo UserModule::t("Login Information");?></li>
         <li class="2 disable"><?php echo UserModule::t("Personal Information");?></li>
         <li class="3 active"><?php echo UserModule::t("Preferences");?></li>        
         <li class="last 4"><?php echo UserModule::t("Confirmation");?></li>
      </ul>
   </div>
</section>
<div class="clear"></div>
<script>
	function Validate(){
		if(document.getElementById('RegistrationForm[iagree]').checked)
			return true;
		else{
			jQuery('div.form .agree label').css({'color':'red'});
			return false;
		}
	}
</script>
<div class="form step3">
<?php $form=$this->beginWidget('UActiveForm', array(
	'id'=>'registration-form',
	'enableAjaxValidation'=>true,
    'stateful'=>true,
	 'htmlOptions' => array('historyEnabled'=>true, 'onSubmit'=>'return Validate();'),
	// 'disableAjaxValidationAttributes'=>array('RegistrationForm_verifyCode'),
));?>
<?php echo $form->errorSummary(array($model,$profile)); ?>

 	<div class="fourty left">
<?php 
$list2=array('No'=>'Tidak', 'Yes'=>'Ya');
$list3=array('High'=>'Tinggi', 'Low'=>'Rendah');
$list4=array('Far elevator'=>'Jauh elevator', 'Near elevator'=>'Dekat elevator');
			$profileFields=$profile->getFields();
			if ($profileFields) {
				foreach($profileFields as $field) {
					if ($field->position>13 && $field->position<19){
					//for ($field->id = 1; $field->id < 13; $field->id++){
						?>
						<div class="row">
							<?php echo $form->labelEx($profile,$field->varname);
							
							if ($widgetEdit = $field->widgetEdit($profile)) {
								echo $widgetEdit;
							} elseif ($field->range) {
								/*if ($field->varname=="hear"){
								echo $form->radioButtonList($profile,$field->varname,Profile::range($field->range)); 
								} */
								if ($field->varname=="smoking"){
									echo $form->dropDownList($profile,$field->varname,(Yii::app()->getLanguage() == "id")?$list2:Profile::range($field->range)); }
								elseif ($field->varname=="room_floor"){
									echo $form->dropDownList($profile,$field->varname,(Yii::app()->getLanguage() == "id")?$list3:Profile::range($field->range)); }
								elseif ($field->varname=="room_location"){
									echo $form->dropDownList($profile,$field->varname,(Yii::app()->getLanguage() == "id")?$list4:Profile::range($field->range)); }
								else{
									echo $form->dropDownList($profile,$field->varname,Profile::range($field->range)); }
							} elseif ($field->field_type=="TEXT") {
								echo $form->textArea($profile,$field->varname,array('rows'=>6, 'cols'=>44));
							} elseif ($field->varname=="accessible") {
								echo $form->checkBox($profile,$field->varname,array('value'=>'Yes', 'uncheckValue'=>'No', 'title'=>'Click for Yes'));?> <?php echo UserModule::t("Yes");?><?php
							} else {
								echo $form->textField($profile,$field->varname,array('size'=>15,'maxlength'=>(($field->field_size)?$field->field_size:255)));
							}
							echo $form->error($profile,$field->varname); ?>
						</div>	
				
						<?php
					}
				}		
			}
			?>
	</div>
   <div class="sixty right"  style="border:1px solid #ccc;border-radius:10px 0 20px 10px">
<?php 
$list1 = array('Word of Mouth'=>'<i>Word of Mouth</i>', 'Hotel Staff'=>'Pegawai Hotel', 'Google'=>'Google', 'Social Media'=>'Media Sosial', 'Online Advertisement'=>'Iklan Online', 'Printed Advertisement'=>'Iklan Cetak');
			$profileFields=$profile->getFields();
			if ($profileFields) {
				foreach($profileFields as $field) {
					if ($field->position>18 && $field->position<21){
					//for ($field->id = 1; $field->id < 13; $field->id++){
						?>
						<div class="row">
							<?php echo $form->labelEx($profile,$field->varname, array("style"=>"width:auto; margin-right:10px"));
							
							if ($widgetEdit = $field->widgetEdit($profile)) {
								echo $widgetEdit;
							} 
							elseif ($field->range) {
								if ($field->varname=="hear"){
								echo $form->radioButtonList($profile,$field->varname,(Yii::app()->getLanguage() == "id")?$list1:Profile::range($field->range)); 
								} 
								/*else {
								echo $form->dropDownList($profile,$field->varname,Profile::range($field->range)); }*/
							} 
							/*elseif ($field->varname=="hear"){
								echo $form->radioButtonList($profile,$field->varname,(Yii::app()->getLanguage() == "id")?$list1:$list2);
							}*/
							elseif ($field->field_type=="TEXT") {
								echo $form->textArea($profile,$field->varname,array('rows'=>6, 'cols'=>44));
							} elseif ($field->varname=="accessible") {
								echo $form->checkBox($profile,$field->varname,array('value'=>'Yes', 'uncheckValue'=>'No', 'title'=>'Click for Yes'));?> Yes<?php
							} else {
								echo $form->textField($profile,$field->varname,array('size'=>15,'maxlength'=>(($field->field_size)?$field->field_size:255)));
							}
							echo $form->error($profile,$field->varname); ?>
						</div>	
				
						<?php
					}
				}		
			}
			?>			
	</div>
   <div class="clear"></div>
   <div class="row agree" style="float:right; display:block;">
			 <?php //echo $form->checkBox($model, 'iagree', array('class'=>'required'));?>
			 <input type="checkbox"  id="RegistrationForm[iagree]" name="RegistrationForm[iagree]" required />
			 <label for="RegistrationForm[iagree]"><?php echo UserModule::t("I Accept Term and Condition");?></label>
	</div>
   <div class="clear"></div>
		<?php //echo CHtml::submitButton("Previous",array('name'=>'step2'));
echo CHtml::submitButton(UserModule::t("Complete REGISTRATION"),array('name'=>'finish', 'class'=>'button blue', 'style'=>'width:auto; margin:5px 0 0; display:block; float:right'));
$this->endWidget(); ?>
<div class="clear"></div>
</div>
</div>
<?php $this->endContent(); ?>