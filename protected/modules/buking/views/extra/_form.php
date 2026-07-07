<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'extra-form',
	'htmlOptions'=>array('class'=>'custom'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
   <div class="large-6 columns">

	<div class="field">
		<?php echo $form->labelEx($model,'name'); ?>
		<?php echo $form->textField($model,'name',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'name'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'price'); ?>
		<?php echo $form->textField($model,'price',array('size'=>18,'maxlength'=>18)); ?>
		<?php echo $form->error($model,'price'); ?>
	</div>

	</div>
   <div class="large-6 columns">

	</div>
   </div>
	<div class="field buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array('class'=>'small button')); ?>
      <?php echo CHtml::link(CHtml::encode("Cancel"), array('admin'), array("class" => "small button")); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->