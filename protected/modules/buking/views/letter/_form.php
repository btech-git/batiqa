<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'letter-form',
	'htmlOptions'=>array('class'=>'custom'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
   <div class="large-6 columns">
	<?php if (Yii::app()->getModule('buking')->isAdmin() && $model->isNewRecord): ?>
	<div class="field">
		<?php echo $form->labelEx($model,'hotel_id'); ?>
		<?php echo $form->dropDownList($model,'hotel_id',CHtml::listData(Hotel::model()->findAll(),'id','name')); ?>
		<?php echo $form->error($model,'hotel_id'); ?>
	</div>
	<?php endif; ?>

	<div class="field">
		<?php echo $form->labelEx($model,'sender_name'); ?>
		<?php echo $form->textField($model,'sender_name',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'sender_name'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'reservation_email'); ?>
		<?php echo $form->textField($model,'reservation_email',array('size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'reservation_email'); ?>
	</div>
   </div>
   <div class="large-6 columns">
	<div class="field">
		<?php echo $form->labelEx($model,'subject_email'); ?>
		<?php echo $form->textField($model,'subject_email',array('size'=>60,'maxlength'=>60)); ?>
		<?php echo $form->error($model,'subject_email'); ?>
	</div>
	
	<div class="field">
		<?php echo $form->labelEx($model,'is_inactive'); ?>
		<?php echo $form->radioButtonList($model,'is_inactive', array(0=>'Active', 1=>'Inactive'), array('labelOptions'=>array('style'=>'display:inline-block'), 'template'=>'<label class="checkbox">{input}{label}</label>')); ?>
		<?php echo $form->error($model,'is_inactive'); ?>
	</div>
	</div>
   </div>
	<div class="field" style="height:267px">
		<?php echo $form->labelEx($model,'body_email'); ?>
<?php $this->widget('cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'body_email',  'options'=>array('width'=>600,
            'height'=>250)
				/*'controls'=>'bold italic underline alignleft center alignright font strikethrough undo redo'), 
				'id'=>'cltest'*/
				//)
				)); ?><?php echo $form->error($model,'body_email');?>
	</div>

	

	<div class="field buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array("class" => "small button")); ?>
		<?php echo CHtml::link(CHtml::encode("Cancel"), array("view", 'id' => $model->id), array("class" => "small button")); ?>	
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->