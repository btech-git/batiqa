<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'amenity-form',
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
	</div>
   <div class="large-6 columns">
	<div class="field">
	<?php echo $form->labelEx($model, 'hotel_room_type_id'); ?>
			<?php echo $form->checkBoxList($model, 'hotel_room_type_id', CHtml::listData(HotelRoomType::model()->findAllByAttributes(array('is_inactive'=>0 , 'hotel_id'=>(isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id']),array('order'=>'hotel_id ASC')), 'id', 'dataLabel'), array('labelOptions' => array('style' => 'display:inline-block'), 'template'=>'<label class="checkbox">{input}{label}</label>')); ?>
			<?php echo $form->error($model, 'hotel_id_room_type_id'); ?>
	</div>
	</div>
   </div>
	<div class="field buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array('class'=>'small button')); ?>
      <?php echo CHtml::link(CHtml::encode("Cancel"),  array('admin'), array("class" => "small button")); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->