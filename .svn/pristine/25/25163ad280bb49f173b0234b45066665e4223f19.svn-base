<div class="form">
<?php 
	$num = array();
	for($i=1; $i<=10; $i++){ array_push($num, $i);}
?>

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'reservation-form',
	'htmlOptions'=>array('class'=>'custom'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>

	<div class="field">
		<?php echo $form->labelEx($model,'code'); ?>
		<?php echo $form->textField($model,'code',array('size'=>15,'maxlength'=>15)); ?>
		<?php echo $form->error($model,'code'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'book_date'); ?>
		<?php echo $form->textField($model,'book_date'); ?>
		<?php echo $form->error($model,'book_date'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'hotel_room_type_id'); ?>
		<?php echo $form->textField($model,'hotel_room_type_id'); ?>
		<?php echo $form->error($model,'hotel_room_type_id'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'room_quantity'); ?>
		<?php echo $form->dropDownList($model,'room_quantity',$num); ?>
		<?php echo $form->error($model,'room_quantity'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'date_from'); ?>
      <?php
        $this->widget('zii.widgets.jui.CJuiDatePicker', array(
            'attribute' => 'date_from',
            'model' => $model,
            'options' => array(
                'dateFormat' => 'yy-mm-dd',
                'changeMonth' => 'true',
                'changeYear' => 'true',
            ),
            'htmlOptions' => array(
                'style' => 'height:27px;'
            ),
        ));
     	?>
		<?php echo $form->error($model,'date_from'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'date_to'); ?>
      <?php
        $this->widget('zii.widgets.jui.CJuiDatePicker', array(
            'attribute' => 'date_to',
            'model' => $model,
            'options' => array(
                'dateFormat' => 'yy-mm-dd',
                'changeMonth' => 'true',
                'changeYear' => 'true',
            ),
            'htmlOptions' => array(
                'style' => 'height:27px;'
            ),
        ));
     	?>
		<?php echo $form->error($model,'date_to'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'night'); ?>
		<?php echo $form->dropDownList($model,'night', $num); ?>
		<?php echo $form->error($model,'night'); ?>
	</div>
   
	<div class="field">
		<?php echo $form->labelEx($model,'adult'); ?>
		<?php echo $form->dropDownList($model,'adult', $num); ?>
		<?php echo $form->error($model,'adult'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'child'); ?>
		<?php echo $form->dropDownList($model,'child', $num); ?>
		<?php echo $form->error($model,'child'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'total_revenue'); ?>
		<?php echo $form->textField($model,'total_revenue',array('size'=>18,'maxlength'=>18)); ?>
		<?php echo $form->error($model,'total_revenue'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'guest_id'); ?>
		<?php echo $form->textField($model,'guest_id'); ?>
		<?php echo $form->error($model,'guest_id'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model,'description'); ?>
      <?php $this->widget('cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'description',  'options'=>array('width'=>600,
            'height'=>160,'controls'=>'bold italic underline strikethrough subscript superscript | font size color removeformat | bullets numbering | alignleft center alignright justify | undo redo | link unlink | cut copy paste pastetext | print')));?>
		<?php echo $form->error($model,'description'); ?>
	</div>

   <div class="field">
    	<?php echo $form->labelEx($model, 'is_confirmed'); ?>
      <?php echo $form->radioButtonList($model, 'is_confirmed', array(0 => 'No', 1 => 'Yes'), array('labelOptions' => array('style' => 'display:inline-block'),'template'=>'<label class="checkbox">{input}{label}</label>')); ?>
   </div>
   
   <div class="field">
    	<?php echo $form->labelEx($model, 'is_inactive'); ?>
      <?php echo $form->radioButtonList($model, 'is_inactive', array(0 => 'No', 1 => 'Yes'), array('labelOptions' => array('style' => 'display:inline-block'),'template'=>'<label class="checkbox">{input}{label}</label>')); ?>
   </div>   
   
   <div class="field buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array('class'=>'small button')); ?>
   </div>
   
<?php $this->endWidget(); ?>

</div><!-- form -->
