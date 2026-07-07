<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'user-access-form',
	'htmlOptions'=>array('class'=>'custom'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>
	<div class="row">
   <div class="large-3 columns">		
   	<h2>User Password</h2>
	<div class="field">
		<?php echo $form->labelEx($model,'Old Password'); ?>
		<?php echo $form->passwordField($model,'password',array('size'=>32,'maxlength'=>32)); ?>
		<?php echo $form->error($model,'password'); ?>
	</div>
   
   <div class="field">
		<?php echo $form->labelEx($model,'New Password'); ?>
		<?php echo $form->passwordField($model,'password',array('size'=>32,'maxlength'=>32)); ?>
		<?php echo $form->error($model,'password'); ?>
	</div>
   <div class="field">
		<?php echo $form->labelEx($model,'Confirm Password'); ?>
		<?php echo $form->passwordField($model,'password',array('size'=>32,'maxlength'=>32)); ?>
		<?php echo $form->error($model,'password'); ?>
	</div>
   
	</div>
   	
   </div>
   </div>
   <div class="clear"></div>
	<div class="field buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array('class'=>'small button')); ?>
      <?php echo CHtml::link(CHtml::encode("Cancel"), ($this->action->id == 'change') ? array("view", 'id' => $model->id) : array('admin'), array("class" => "small button")); ?>
	</div>


<?php $this->endWidget(); ?>

</div><!-- form -->