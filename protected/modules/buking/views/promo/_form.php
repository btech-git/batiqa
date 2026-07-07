<div class="form">

	<?php
	$form = $this->beginWidget('CActiveForm', array(
		'id' => 'promo-form',
		'htmlOptions'=>array('class'=>'custom'),
		'enableAjaxValidation' => false,
		));
	?>

	<?php echo $form->errorSummary($model); ?>
	<div class="row">
   <div class="large-6 columns">
	<div class="field">
		<?php echo $form->labelEx($model, 'code'); ?>
		<?php echo $form->textField($model, 'code', array('size' => 15, 'maxlength' => 15)); ?>
		<?php echo $form->error($model, 'code'); ?>
	</div>

	<div class="field" style="height:177px">
		<?php echo $form->labelEx($model, 'description'); ?>		
      <?php $this->widget('cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'description',  'options'=>array('width'=>600,
            'height'=>160)));?>
		<?php echo $form->error($model, 'description'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model, 'valid_from'); ?>
		<?php
		$this->widget('zii.widgets.jui.CJuiDatePicker', array(
			'attribute' => 'valid_from',
			'model' => $model,
			'options' => array(
				'dateFormat' => 'yy-mm-dd',
				'minDate' => 0,
			),
		));
		?>
		<?php echo $form->error($model, 'valid_from'); ?>
	</div>

	<div class="field">
		<?php echo $form->labelEx($model, 'valid_to'); ?>
		<?php
		$this->widget('zii.widgets.jui.CJuiDatePicker', array(
			'attribute' => 'valid_to',
			'model' => $model,
			'options' => array(
				'dateFormat' => 'yy-mm-dd',
				'minDate' => 0,
			),
		));
		?>
		<?php echo $form->error($model, 'valid_to'); ?>
	</div>
	</div>
   <div class="large-6 columns">
	<div class="field">
		<?php echo $form->labelEx($model, 'discount'); ?>
		<?php echo $form->dropDownList($model, 'discount', array(10 => '10%', 15 => '15%', 20=>'20%', 25=>'25%', 50=>'50%', 75=>'75%')); ?>
		<?php echo $form->error($model, 'discount'); ?>
	</div>

	<?php if (Yii::app()->getModule('buking')->isAdmin()): ?>
		<div class="field checkall">
			<?php echo $form->labelEx($model, 'hotel_id'); ?>
			<?php echo $form->checkBoxList($model, 'hotel_id', CHtml::listData(Hotel::model()->findAll(), 'id', 'name'), array('labelOptions' => array('style' => 'display:inline'), 'template'=>'<label class="checkbox">{input}{label}</label>')); ?>
			<?php echo $form->error($model, 'hotel_id'); ?>
		</div>
	<?php endif; ?>
   
	</div>
   </div>
	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array('class'=>'button small')); ?>
		<?php echo CHtml::link(CHtml::encode("Cancel"),  array('admin'), array("class" => "small button")); ?>
	</div>

	<?php $this->endWidget(); ?>

</div><!-- form -->