<section id="features">
 	<div class="step priority">
   	<ul>
      	<li class="first 1 disable">Login Information</li>
         <li class="2 disable">Personal Information</li>
         <li class="3 active">Preferences</li>        
         <li class="last 4">Confirmation</li>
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
	<?php $form = $this->beginWidget('CActiveForm', array(
		'id'=>'personal-Information-form',
		'enableAjaxValidation'=>false,
	)); ?>
	
	<?php echo $form->errorSummary(array($member)); ?>

 	<div class="fourty left">
		<div class="row">
			<?php echo $form->labelEx($member, 'smoking'); ?>
			<?php echo $form->dropDownList($member, 'smoking', array(Member::SMOKING_YES => Member::SMOKING_YES_LITERAL, Member::SMOKING_NO => Member::SMOKING_NO_LITERAL)); ?>
			<?php echo $form->error($member, 'smoking'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::label('Language Preference', false); ?>
			<?php echo $form->dropDownList($member, 'language', array(Member::LANG_IND => Member::LANG_IND_LITERAL, Member::LANG_ENG => Member::LANG_ENG_LITERAL)); ?>
			<?php echo $form->error($member, 'language'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($member, 'room_floor'); ?>
			<?php echo $form->dropDownList($member, 'room_floor', array(Member::ROOM_HIGH => Member::ROOM_HIGH_LITERAL, Member::ROOM_LOW => Member::ROOM_LOW_LITERAL)); ?>
			<?php echo $form->error($member, 'room_floor'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($member, 'room_location'); ?>
			<?php echo $form->dropDownList($member, 'room_location', array(Member::RLOC_FAR => Member::RLOC_FAR_LITERAL, Member::RLOC_NEAR => Member::RLOC_NEAR_LITERAL)); ?>
			<?php echo $form->error($member, 'room_location'); ?>
		</div>
		
		<div class="row">
			<?php echo $form->labelEx($member, 'accessible'); ?>
			<?php echo $form->checkBox($member , 'accessible', array(Member::ASC => Member::ASC_LITERAL)); ?>Yes
			<?php echo $form->error($member, 'accessible'); ?>
		</div>
	</div>
	<div class="sixty right"  style="border:1px solid #ccc;border-radius:10px 0 20px 10px">
		<?php echo CHtml::label('How do you hear about us?', false); ?>
		<?php echo $form->radioButtonList($member, 'hear_id', CHtml::listData(Hear::model()->findAll(), 'id', 'name'), array('style'=>'display:inline;')); ?>
		<?php echo $form->error($member, 'hear_id'); ?>	
		
		<div class="row">
			<?php echo $form->labelEx($member, 'referred'); ?>
			<?php echo $form->textField($member , 'referred'); ?>
			<?php echo $form->error($member, 'referred'); ?>
		</div>
	</div>
	
	<div class="clear"></div>
	<div class="row agree" style="float:right; display:block;">
			 <?php //echo $form->checkBox($model, 'iagree', array('class'=>'required'));?>
			 <input type="checkbox"  id="RegistrationForm[iagree]" name="RegistrationForm[iagree]" required />
			 <label for="RegistrationForm[iagree]">I Accept Term and Condition</label>
	</div>
   <div class="clear"></div>
   <?php echo CHtml::submitButton(("Complete REGISTRATION"),array('name'=>'finish', 'class'=>'button blue', 'style'=>'width:auto; margin:5px 0 0; display:block; float:right')); ?>
	<?php $this->endWidget(); ?>
</div>