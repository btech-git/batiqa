<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'user-form',
	'enableAjaxValidation'=>true,
	'htmlOptions' => array('enctype'=>'multipart/form-data'),
));
?>

	<p class="note"><?php echo UserModule::t('Fields with <span class="required">*</span> are required.'); ?></p>

	<?php echo $form->errorSummary(array($model,$profile)); ?>

	<!--<div class="row">
		<?php echo $form->labelEx($model,'username'); ?>
		<?php echo $form->textField($model,'username',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'username'); ?>
	</div>-->

	<div class="row">
		<?php echo $form->labelEx($model,'password'); ?>
		<?php echo $form->passwordField($model,'password',array('size'=>60,'maxlength'=>128)); ?>
		<?php echo $form->error($model,'password'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'email'); ?>
		<?php echo $form->textField($model,'email',array('size'=>60,'maxlength'=>128)); ?>
		<?php echo $form->error($model,'email'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'superuser'); ?>
		<?php echo $form->dropDownList($model,'superuser',User::itemAlias('AdminStatus')); ?>
		<?php echo $form->error($model,'superuser'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'status'); ?>
		<?php echo $form->dropDownList($model,'status',User::itemAlias('UserStatus')); ?>
		<?php echo $form->error($model,'status'); ?>
	</div>
<?php 
		$profileFields=$profile->getFields();
		if ($profileFields) {
		foreach($profileFields as $field) {
		if ($field->id<14 || $field->id==24){
		//for ($field->id = 1; $field->id < 13; $field->id++){
			?>
	 <div class="row">
		<?php echo $form->labelEx($profile,$field->varname);
		
		if ($widgetEdit = $field->widgetEdit($profile)) {
			echo $widgetEdit;
		} elseif ($field->range) {
			echo $form->dropDownList($profile,$field->varname,Profile::range($field->range));
		} elseif ($field->field_type=="TEXT") {
			echo $form->textArea($profile,$field->varname,array('rows'=>6, 'cols'=>44));
		} elseif ($field->varname=="accessible") {
			echo $form->checkBox($profile,$field->varname,array('value'=>'Yes', 'uncheckValue'=>'No'));
		} elseif ($field->varname=="birthday") {
					$this->widget('zii.widgets.jui.CJuiDatePicker',array(
						 'model'=>$profile,
						 'name'=>$field->varname,						 
						 'attribute'=>$field->varname,
						 // additional javascript options for the date picker plugin
						 'options'=>array(
							  'showAnim'=>'clip',
							  'changeMonth'=>true,
							  'changeYear'=>true,
							  'yearRange'=>'1930:2010',
							  'dateFormat'=>'yy-mm-dd',
						 ),
						 'htmlOptions'=>array(
							 'style'=>'height:20px;',
							 //'value'=>'1980-01-01'
						 ),
					));
				}
		else {
			echo $form->textField($profile,$field->varname,array('size'=>60,'maxlength'=>(($field->field_size)?$field->field_size:255)));
		}
		echo $form->error($profile,$field->varname); ?>
	</div>	
	
			<?php
			}
			}
			//}
		}
?>

	<?php $this->beginWidget('ext.coolfieldset.JCollapsibleFieldset', array(
        'collapsed'=>true,
        'legend'=>'Preferences',
        'legendHtmlOptions'=>array('title'=>'Click to edit!')

    )); ?>
		<?php 
		$profileFields=$profile->getFields();
		if ($profileFields) {
		foreach($profileFields as $field) {
		if ($field->position>13){
		//for ($field->id = 1; $field->id < 13; $field->id++){
			?>
	 <div class="row">
		<?php echo $form->labelEx($profile,$field->varname);
		
		if ($widgetEdit = $field->widgetEdit($profile)) {
			echo $widgetEdit;
		} elseif ($field->range) {
			echo $form->dropDownList($profile,$field->varname,Profile::range($field->range));
		} elseif ($field->field_type=="TEXT") {
			echo $form->textArea($profile,$field->varname,array('rows'=>6, 'cols'=>44));
		} elseif ($field->varname=="accessible") {
			echo $form->checkBox($profile,$field->varname,array('value'=>'Yes', 'uncheckValue'=>'No'));
		} elseif ($field->varname=="birthday") {
					$this->widget('zii.widgets.jui.CJuiDatePicker',array(
						 'model'=>$profile,
						 'name'=>$field->varname,						 
						 'attribute'=>$field->varname,
						 // additional javascript options for the date picker plugin
						 'options'=>array(
							  'showAnim'=>'clip',
							  'changeMonth'=>true,
							  'changeYear'=>true,
							  'yearRange'=>'1930:2010',
							  'dateFormat'=>'yy-mm-dd',
						 ),
						 'htmlOptions'=>array(
							 'style'=>'height:20px;',
							 //'value'=>'1980-01-01'
						 ),
					));
				}
		else {
			echo $form->textField($profile,$field->varname,array('size'=>60,'maxlength'=>(($field->field_size)?$field->field_size:255)));
		}
		echo $form->error($profile,$field->varname); ?>
	</div>	
	
			<?php
			}
			}
			//}
		}
?>
		<?php $this->endWidget('ext.coolfieldset.JCollapsibleFieldset'); ?> <!--collabsible fieldset -->
	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? UserModule::t('Create') : UserModule::t('Save')); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->