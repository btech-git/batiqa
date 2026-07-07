<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'room-type-image-form',
	'htmlOptions'=>array('class'=>'custom'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
   <div class="large-6 columns">
	<div class="field">
		<?php echo $form->labelEx($model,'room_type_id'); ?>
		<?php echo $form->textField($model,'room_type_id'); ?>
		<?php echo $form->error($model,'room_type_id'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'extension'); ?>
		<?php echo $form->textField($model,'extension',array('size'=>20,'maxlength'=>20)); ?>
		<?php echo $form->error($model,'extension'); ?>
	</div>
   
   </div>
   <div class="large-6 columns">

	<div class="field">
		<?php echo $form->labelEx($model,'is_primary_image'); ?>
		<?php echo $form->textField($model,'is_primary_image'); ?>
		<?php echo $form->error($model,'is_primary_image'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'is_inactive'); ?>
		<?php echo $form->textField($model,'is_inactive'); ?>
		<?php echo $form->error($model,'is_inactive'); ?>
	</div>

	</div>
   </div>

	<div class="field buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array('class'=>'small button')); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->