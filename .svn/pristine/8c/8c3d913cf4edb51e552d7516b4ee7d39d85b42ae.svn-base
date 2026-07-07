<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'room-type-form',
	'htmlOptions'=>array('class'=>'custom'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>
	
   <div class="row">
   <div class="large-6 columns">
	<div class="field">
		<?php echo $form->labelEx($model,'code'); ?>
		<?php echo $form->textField($model,'code',array('size'=>3,'maxlength'=>3)); ?>
		<?php echo $form->error($model,'code'); ?>
	</div>

	<div class="field" style="height:177px">
		<?php echo $form->labelEx($model,'description'); ?>
       <?php $this->widget('cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'description',  'options'=>array('width'=>600,
            'height'=>160)));?>
		<?php echo $form->error($model,'description'); ?>
	</div>
	
	</div>
   <div class="large-6 columns">
   
   <div class="field">
		<?php echo $form->labelEx($model,'name'); ?>
		<?php echo $form->textField($model,'name',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'name'); ?>
	</div>
   
	<!--<div class="field">
		<?php /*echo $form->labelEx($model,'is_inactive'); ?>
		<?php echo $form->textField($model,'is_inactive'); ?>
		<?php echo $form->error($model,'is_inactive');*/ ?>
	</div>-->
	</div>
   </div>
	<div class="field buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array("class" => "small button")); ?>
		<?php echo CHtml::link(CHtml::encode("Cancel"), array('admin'), array("class" => "small button")); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->