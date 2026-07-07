<?php //$this->beginContent('/layouts/form'); ?>

<section id="features">
 	<div class="step priority">
   	<ul>
      	<li class="first 1 disable">Login Information</li>
         <li class="2 active">Personal Information</li>
         <li class="3">Preferences</li>        
         <li class="last 4">Confirmation</li>
      </ul>
   </div>
</section>
<div class="clear"></div>

<div class="form step2">
	<article>
	<?php $form = $this->beginWidget('CActiveForm', array(
		'id'=>'personal-Information-form',
		'enableAjaxValidation'=>false,
	)); ?>
		
	<?php echo $form->errorSummary($profile); ?>
	
	<div class="fourty left">
         
        <h1>Complete your Personal Information</h1>
        <p>To receive advantages of our Batiqa Priority Club, please enter valid data from your identification card including your first name, last name, address, email address, and your phone number. Please fill in your birthday date to enjoy our special treat that will be given on your birthday</p>
		
		<div class="row">
			<?php echo CHtml::label('Title', false); ?>
			<?php echo $form->dropDownList($profile,'titleuser', array(Member::MR => Member::MR_LITERAL, Member::MRS => Member::MRS_LITERAL, Member::MS => Member::MS_LITERAL)); ?>
			<?php echo $form->error($profile, 'titleuser'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($profile, 'first_name'); ?>
			<?php echo $form->textField($profile, 'first_name'); ?>
			<?php echo $form->error($profile, 'first_name'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($profile, 'last_name'); ?>
			<?php echo $form->textField($profile, 'last_name'); ?>
			<?php echo $form->error($profile, 'last_name'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($profile, 'birthday'); ?>
			<?php
				$this->widget('zii.widgets.jui.CJuiDatePicker', array(
					'model' => $profile,
					'attribute' => 'birthday',
					'options' => array(
						'showAnim'=>'clip',
						'changeMonth'=>true,
						'changeYear'=>true,
						'yearRange'=>'-60:-10',
						'dateFormat'=>'yy-mm-dd',
						'defaultDate'=>'-10y',
					),
					'htmlOptions' => array(
							'readonly' => true,
					),
				));
			?>
			<?php echo $form->error($profile, 'birthday'); ?>
		</div>
	</div>
		
	<div class="sixty right" style="border:1px solid #ccc;border-radius:10px 0 20px 10px">
		<h3>Contact Information</h3>
		
		<hr>
		
		<div class="row">
			<?php echo $form->labelEx($profile, 'email'); ?>
			<?php echo $form->emailField($profile,'email', array('class'=>'input_field_12em email required', 'emptyField'=>'Email', 'title'=>'Please input your E-mail Address', 'readonly'=>true)); ?>
			<?php echo $form->error($profile, 'email'); ?>
		</div>	
		
		<div class="row">
			<?php echo $form->labelEx($profile, 'phone_number'); ?>
			<?php echo $form->textField($profile, 'phone_number'); ?>
			<?php echo $form->error($profile, 'phone_number'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($profile, 'address_1'); ?>
			<?php echo $form->textField($profile, 'address_1'); ?>
			<?php echo $form->error($profile, 'address_1'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($profile, 'address_2'); ?>
			<?php echo $form->textField($profile, 'address_2'); ?>
			<?php echo $form->error($profile, 'address_2'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($profile, 'country_id'); ?>
			<?php echo $form->dropDownList($profile, 'country_id', CHtml::listData(Country::model()->findAll(), 'id', 'name')); ?>
			<?php echo $form->error($profile, 'country_id'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($profile, 'city'); ?>
			<?php echo $form->textField($profile, 'city'); ?>
			<?php echo $form->error($profile, 'city'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($profile, 'zip_code'); ?>
			<?php echo $form->textField($profile, 'zip_code'); ?>
			<?php echo $form->error($profile, 'zip_code'); ?>
		</div>
	</div>
	<div class="clear"></div>
	<?php echo CHtml::submitButton("NEXT".">>", array('class'=>'button blue', 'style'=>'width:160px; margin:20px auto 0; float:right;display:block;clear:both')); ?>
    <?php $this->endWidget(); ?>
	<div class="clear"></div>
	</article>
</div>