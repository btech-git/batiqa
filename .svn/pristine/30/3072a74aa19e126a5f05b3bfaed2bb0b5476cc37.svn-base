<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'package-form',
	'htmlOptions'=>array('class'=>'custom'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>
	<div class="row">
   <div class="large-6 columns">
	<div class="field">
		<?php echo $form->labelEx($model,'code'); ?>
		<?php echo $form->textField($model,'code',array('size'=>2,'maxlength'=>2)); ?>
		<?php echo $form->error($model,'code'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'name'); ?>
		<?php echo $form->textField($model,'name',array('size'=>15,'maxlength'=>15)); ?>
		<?php echo $form->error($model,'name'); ?>
	</div>

	<div class="field" style="height:177px">
		<?php echo $form->labelEx($model,'description'); ?>
      <?php $this->widget('cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'description',  'options'=>array('width'=>600,
            'height'=>160) ));?>
		<?php echo $form->error($model,'description'); ?>
	</div>
   
   </div>
	
	<?php
		
	/****	$hotelRoomTypes = HotelRoomType::model()->findAll(array('select'=>'hotel_id', 'distinct'=>true));
		$hotels = array();
		
		foreach ($hotelRoomTypes as $hotelRoomType):
			array_push($hotels, $hotelRoomType->hotel_id);
		endforeach;
		
		/**- $hotels = array(1,2,...,5); **/
		
	/****	$rooms = array();
		foreach ($hotels as $hotel):
			$rooms[$hotel] = HotelRoomType::model()->findAllByAttributes(array('hotel_id'=>$hotel));
		endforeach;
		
		/*8-$hotel_rooms = array();*/
	/****	foreach ($hotels as $hotel):
			echo Hotel::model()->findByAttributes(array('id'=>$hotel))->name; echo '<br />';
			foreach ($rooms[$hotel] as $room[$hotel]):
				//array_push($hotel_rooms[$hotel], $room[$hotel]->room_type_id);
				//echo $room[$hotel]->hotel->name.
				echo $form->checkBox($model, 'hotel_room_type_id');
				echo $room[$hotel]->roomType->name; echo '<br />';
			endforeach;
		endforeach;
		****/
	
	?>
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
      <?php echo CHtml::link(CHtml::encode("Cancel"), array('admin'), array("class" => "small button")); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->