<?php 

?>
<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'facility-form',
	'htmlOptions'=>array('class'=>'custom'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>
	<div class="row">
   <div class="large-6 columns">
	<div class="field">
		<?php echo $form->labelEx($model,'name'); ?>
		<?php echo $form->textField($model,'name',array('size'=>60,'maxlength'=>60)); ?>
		<?php echo $form->error($model,'name'); ?>
	</div>

	<div class="field" style="height:177px">
		<?php echo $form->labelEx($model,'description'); ?>
      <?php $this->widget('cleditor.ECLEditor', array('model'=>$model, 'attribute'=>'description',  'options'=>array('width'=>600,
            'height'=>160,'controls'=>'bold italic underline strikethrough subscript superscript | font size color removeformat | bullets numbering | alignleft center alignright justify | undo redo | link unlink | cut copy paste pastetext | print source')));?>
		<?php echo $form->error($model,'description'); ?><span class="required">*max 100 words.</span>
	</div>
	</div>
   <div class="large-6 columns">
	<?php 
	/*$this->beginWidget('zii.widgets.jui.CJuiDialog',array(
	    'id'=>'mydialog',
	    'options'=>array(
	        'title'=>'Icons',
	        'autoOpen'=>false,
	    ),
	));
	
	
	$counter=0;
	foreach ($icons as $icon):
		echo CHtml::radioButton("Facility[icon_id]", CHtml::resolveValue($model, "icon_id"), array('id' => 'Facility_icon_id_' . $counter, 'value' => $icon->id));
		echo CHtml::image(Yii::app()->baseUrl."/images/icons/".$icon->filename);
		echo " ";
		$counter++;
	endforeach;
	 
	$this->endWidget('zii.widgets.jui.CJuiDialog');
	
	
	
	echo CHtml::link('Select Icon', '#', array(
	   'onclick'=>'jQuery("#mydialog").dialog("open"); return false;',
	));*/
	?>   
   <?php echo $form->labelEx($model,'icon_id'); ?>
   <select id="Facility_icon_id" class="select2-icon" data-customforms="disabled" name="Facility[icon_id]">
   <?php 
	$counter=0;
	$icons = Icon::model()->findAllByAttributes(array('is_inactive'=>0));
	if(isset($model->icon_id)){
		$selIcon = Icon::model()->findByPk($model->icon_id);
		foreach ($icons as $icon):
		echo "<option value='$icon->id' data-ext='$icon->extension' ".($selIcon->id == $icon->id ? ' selected' : ' ').">$icon->name</option>";
		endforeach; 
	} else {
		foreach ($icons as $icon):
		echo "<option value='$icon->id' data-ext='$icon->extension'>$icon->name</option>";
		endforeach; 
	}
	?>
   </select>
	
	<?php /*if (Yii::app()->getModule('buking')->isAdmin()): ?>
		<div class="field checkall">
			<?php echo $form->labelEx($model, 'hotel_id'); ?>
			<?php echo $form->checkBoxList($model, 'hotel_id', CHtml::listData(Hotel::model()->findAll(), 'id', 'name'), array('labelOptions' => array('style' => 'display:inline-block'), 'template'=>'<label class="checkbox">{input}{label}</label>')); ?>
			<?php echo $form->error($model, 'hotel_id'); ?>
		</div>
	<?php endif;*/ ?>

	<!--<div class="field">
		<?php /*echo $form->labelEx($model,'is_inactive'); ?>
		<?php echo $form->textField($model,'is_inactive'); ?>
		<?php echo $form->error($model,'is_inactive');*/ ?>
	</div>-->
	</div>
	<div class="field buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array("class" => "small button")); ?>
		<?php echo CHtml::link(CHtml::encode("Cancel"), array('admin'), array("class" => "small button")); ?>	
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->