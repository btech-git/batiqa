<?php $this->pageTitle=UserModule::t("Registration") . ' :: '.Yii::app()->name;?>
<?php $this->beginContent('/layouts/form'); ?>
<section id="features">
 	<div class="step priority">
   	<ul>
      	<li class="first 1 disable"><?php echo UserModule::t("Login Information");?></li>
         <li class="2 active"><?php echo UserModule::t("Personal Information");?></li>
         <li class="3"><?php echo UserModule::t("Preferences");?></li>        
         <li class="last 4"><?php echo UserModule::t("Confirmation");?></li>
      </ul>
   </div>
</section>
<div class="clear"></div>
<div class="form step2">
	<article>
<?php $form=$this->beginWidget('UActiveForm', array(
	'id'=>'registration-form',
	'enableAjaxValidation'=>true,
    'stateful'=>true,
	 'htmlOptions' => array('historyEnabled'=>true),
	 //'disableAjaxValidationAttributes'=>array('RegistrationForm_verifyCode'),
));?>
<?php echo $form->errorSummary(array($model,$profile)); ?>
			<div class="fourty left">
         
         	<h1><?php echo UserModule::t("Complete your Personal Information"); ?></h1>
            <p><?php echo UserModule::t("To receive advantages of our Batiqa PriorityClub, please enter valid data from your identification card including your first name, last name, address, email address, and your phone number. Please fill in your birthday date to enjoy our special treat that will be given on your birthday."); ?></p>
         
				<?php 
				$profileFields=$profile->getFields();
				if ($profileFields) {
				foreach($profileFields as $field) {
				if ($field->position>0 && $field->position<6){
				//for ($field->id = 1; $field->id < 13; $field->id++){
					?>
				<div class="row">
				<?php echo $form->labelEx($profile,$field->varname);
				
				if ($widgetEdit = $field->widgetEdit($profile)) {
					echo $widgetEdit;
				} elseif ($field->range) {
					echo $form->dropDownList($profile,$field->varname,Profile::range($field->range));
				} elseif ($field->field_type=="TEXT") {
					echo $form->textArea($profile,$field->varname,array('rows'=>6, 'cols'=>44));
				} elseif ($field->varname=="accessible") {
					echo $form->checkBox($profile,$field->varname,array('value'=>'Yes', 'uncheckValue'=>'No'));
					echo 'Yes';
				}  elseif ($field->varname=="birthday") {
					$this->widget('zii.widgets.jui.CJuiDatePicker',array(
						 'model'=>$profile,
						 'name'=>$field->varname,						 
						 'attribute'=>$field->varname,
						 'language'=>Yii::app()->getLanguage(),
						 // additional javascript options for the date picker plugin
						 'options'=>array(
							  'showAnim'=>'clip',
							  'changeMonth'=>true,
							  'changeYear'=>true,
							  'yearRange'=>'1930:2010',
							  'dateFormat'=>'dd-mm-yy',
						 ),
						 'htmlOptions'=>array(
							 'style'=>'height:20px;',
							 'value'=>'01-01-1980'
						 ),
					));
				}else {
					echo $form->textField($profile,$field->varname,array('size'=>60,'maxlength'=>(($field->field_size)?$field->field_size:255),'class'=>'input_field_12em required'));
				}
				echo $form->error($profile,$field->varname); ?>
				</div>	
			
					<?php
					}
					}
					//}
				}
				?>
	</div>
   <div class="sixty right" style="border:1px solid #ccc;border-radius:10px 0 20px 10px">
   
   	<h3><?php echo UserModule::t("Contact Information"); ?></h3>
      <hr>      
            
		<div class="row">
		<?php echo $form->labelEx($model,'email'); ?>
		<?php echo $form->emailField($model,'email', array('class'=>'input_field_12em email required', 'emptyField'=>'Email', 'title'=>'Please input your E-mail Address', 'readonly'=>true)); ?>
		<?php echo $form->error($model,'email'); ?>
		</div>		
		
		<?php 
				$profileFields=$profile->getFields();
				if ($profileFields) {
				foreach($profileFields as $field) {
				if ($field->position>5 && $field->position<14){
				//for ($field->id = 1; $field->id < 13; $field->id++){
					?>
			 <div class="row">
				<?php echo $form->labelEx($profile,$field->varname);
				
				if ($widgetEdit = $field->widgetEdit($profile)) {
					echo $widgetEdit;
				} elseif ($field->range) {
					echo $form->dropDownList($profile,$field->varname,Profile::range($field->range));
				} elseif ($field->field_type=="TEXT") {
					echo $form->textArea($profile,$field->varname,array('rows'=>6, 'cols'=>44));
				} elseif ($field->varname=="accessible") {
					echo $form->checkBox($profile,$field->varname,array('value'=>'Yes', 'uncheckValue'=>'No'));
				}  elseif ($field->varname=="birthday") {
					$this->widget('zii.widgets.jui.CJuiDatePicker',array(
						 'model'=>$profile,
						 'name'=>$field->varname,
						 'attribute'=>$field->varname,
						 'class'=>'date',
						 // additional javascript options for the date picker plugin
						 'options'=>array(
							  'showAnim'=>'clip',
							  'changeMonth'=>true,
							  'changeYear'=>true,
							  'yearRange'=>'1930:2010',
							  'dateFormat'=>'yy-mm-dd',
						 ),
						 'htmlOptions'=>array(
							 'style'=>'height:20px;',
							 'value'=>'1980-01-01'
						 ),
					));
				}else {
					if ($field->required==1){
					echo $form->textField($profile,$field->varname,array('size'=>60,'maxlength'=>(($field->field_size)?$field->field_size:255), 'class'=>'input_field_12em required'));}
					else{
					echo $form->textField($profile,$field->varname,array('size'=>60,'maxlength'=>(($field->field_size)?$field->field_size:255)));
					}
				}
				echo $form->error($profile,$field->varname); ?>
			</div>	
			
					<?php
					}
					}
					//}
				}
		?>
   </div>
   <div class="clear"></div>
<?php //echo CHtml::submitButton("Previous",array('name'=>'step1'));
echo CHtml::submitButton(UserModule::t("NEXT").">>",array('name'=>'step3', 'class'=>'button blue', 'style'=>'width:160px; margin:20px auto 0; float:right;display:block;clear:both'));
$this->endWidget(); ?>
	<div class="clear"></div>
	</article>
</div>
<?php $this->endContent(); ?>