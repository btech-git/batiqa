<?php $this->pageTitle=UserModule::t("Profile") . ' :: '.Yii::app()->name;
$this->breadcrumbs=array(
	UserModule::t("Profile")=>array('profile'),
	UserModule::t("Edit"),
);
$this->menu=array(
	((UserModule::isAdmin())
		?array('label'=>UserModule::t('Manage Users'), 'url'=>array('/user/admin'))
		:array()),
    //array('label'=>UserModule::t('List User'), 'url'=>array('/user')),
    array('label'=>UserModule::t('Profile'), 'url'=>array('/user/profile')),
    array('label'=>UserModule::t('Change PIN'), 'url'=>array('changepassword')),
    array('label'=>UserModule::t('Logout'), 'url'=>array('/user/logout')),
);
?><h1><?php echo UserModule::t('Edit profile'); ?></h1>

<?php if(Yii::app()->user->hasFlash('profileMessage')): ?>
<div class="success">
<?php echo Yii::app()->user->getFlash('profileMessage'); ?>
</div>
<?php endif; ?>
<div class="form form-horizontal">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'profile-form',
	'enableAjaxValidation'=>true,
	'htmlOptions' => array('enctype'=>'multipart/form-data'),
)); ?>

	<p class="note"><?php echo UserModule::t('Fields with <span class="required">*</span> are required.'); ?></p>

	<?php echo $form->errorSummary(array($model,$profile)); ?>
<fieldset><legend><?php echo UserModule::t("Personal Information");?></legend>
<?php 
		$profileFields=$profile->getFields();
		if ($profileFields) {
		foreach($profileFields as $field) {
		if ($field->position>0 && $field->position<6){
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
		}  elseif ($field->varname=="birthday") {
					$this->widget('zii.widgets.jui.CJuiDatePicker',array(
						 'model'=>$profile,
						 'name'=>$field->varname,						 
						 'attribute'=>$field->varname,
						 'language'=>Yii::app()->getLanguage(),
						 // additional javascript options for the date picker plugin
						 'options'=>array(
							  'showAnim'=>'clip',
							  'changeMonth'=>true,
							  'changeYear'=>true,
							  'yearRange'=>'1930:2010',
							  'dateFormat'=>'dd-mm-yy',
						 ),
						 'htmlOptions'=>array(
							 'style'=>'height:20px;',
							// 'value'=>'01-01-1980'
						 ),
					));
				}else {
			echo $form->textField($profile,$field->varname,array('size'=>60,'maxlength'=>(($field->field_size)?$field->field_size:255)));
		}
		echo $form->error($profile,$field->varname); ?>
	</div>	
	
			<?php
			}
			}
			//}
		}
		$profileFields=$profile->getFields();
		if ($profileFields) {
			foreach($profileFields as $field) {
				if ($field->position==24){
					?>
					<div class="row">
					<?php echo $form->labelEx($profile,$field->varname);
				if ($field->varname=="points") {
					echo $form->textField($profile,$field->varname,array('size'=>60,'maxlength'=>(($field->field_size)?$field->field_size:255), 'readonly'=>true));
				}
				echo $form->error($profile,$field->varname); ?>
				</div>	
					<?php
				}
			}
		}
?>
</fieldset>

<fieldset><legend><?php echo UserModule::t("Contact Information");?></legend>

	<div class="row">
		<?php echo $form->labelEx($model,'email'); ?>
		<?php echo $form->emailField($model,'email',array('size'=>60,'maxlength'=>128, 'readonly'=>true, 'class'=>'help-inline')); ?>
		<?php echo $form->error($model,'email'); ?>
	</div>

<?php 
		$profileFields=$profile->getFields();
		if ($profileFields) {
		foreach($profileFields as $field) {
		if ($field->position>5 && $field->position<14){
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
		}  elseif ($field->varname=="birthday") {
					$this->widget('zii.widgets.jui.CJuiDatePicker',array(
						 'model'=>$profile,
						 'name'=>$field->varname,						 
						 'attribute'=>$field->varname,
						 'language'=>Yii::app()->getLanguage(),
						 // additional javascript options for the date picker plugin
						 'options'=>array(
							  'showAnim'=>'clip',
							  'changeMonth'=>true,
							  'changeYear'=>true,
							  'yearRange'=>'1930:2010',
							  'dateFormat'=>(Yii::app()->getLanguage()=='id')?'dd-mm-yy':'mm-dd-yy',
						 ),
						 'htmlOptions'=>array(
							 'style'=>'height:20px;',
							 'value'=>'01-01-1980'
						 ),
					));
				}else {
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
</fieldset>

	<?php /*$this->beginWidget('ext.coolfieldset.JCollapsibleFieldset', array(
        'collapsed'=>true,
        'legend'=>'Preferences',
        'legendHtmlOptions'=>array('title'=>'Click to edit!')

    )); */?>
<fieldset><legend><?php echo UserModule::t("Preferences");?></legend>
		<?php 
		$list2=array('No'=>'Tidak', 'Yes'=>'Ya');
		$list3=array('High'=>'Tinggi', 'Low'=>'Rendah');
		$list4=array('Far'=>'Jauh', 'Near'=>'Dekat');
		
		$profileFields=$profile->getFields();
		if ($profileFields) {
		foreach($profileFields as $field) {
		if ($field->position>13 && $field->position<19){
		//for ($field->id = 1; $field->id < 13; $field->id++){
			?>
	 <div class="row">
		<?php echo $form->labelEx($profile,$field->varname);
		
		if ($widgetEdit = $field->widgetEdit($profile)) {
			echo $widgetEdit;
		} 
		elseif ($field->range) {
										/*if ($field->varname=="hear"){
										echo $form->radioButtonList($profile,$field->varname,Profile::range($field->range)); 
										} */
										if ($field->varname=="smoking"){
											echo $form->dropDownList($profile,$field->varname,(Yii::app()->getLanguage() == "id")?$list2:Profile::range($field->range)); }
										elseif ($field->varname=="room_floor"){
											echo $form->dropDownList($profile,$field->varname,(Yii::app()->getLanguage() == "id")?$list3:Profile::range($field->range)); }
										elseif ($field->varname=="room_location"){
											echo $form->dropDownList($profile,$field->varname,(Yii::app()->getLanguage() == "id")?$list4:Profile::range($field->range)); }
										else{
											echo $form->dropDownList($profile,$field->varname,Profile::range($field->range)); }
									}
		elseif ($field->field_type=="TEXT") {
			echo $form->textArea($profile,$field->varname,array('rows'=>6, 'cols'=>44));
		} elseif ($field->varname=="accessible") {
								echo $form->checkBox($profile,$field->varname,array('value'=>'Yes', 'uncheckValue'=>'No', 'title'=>'Click for Yes'));?> <?php echo UserModule::t("Yes");?><?php
							}  else {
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
</fieldset>
		<?php //$this->endWidget('ext.coolfieldset.JCollapsibleFieldset'); ?> <!--collabsible fieldset -->


	<!--<div class="row">
		<?php echo $form->labelEx($model,'username'); ?>
		<?php echo $form->textField($model,'username',array('size'=>20,'maxlength'=>20)); ?>
		<?php echo $form->error($model,'username'); ?>
	</div>-->
	<?php
		
	?>	
		
	<div class="row buttons">
		<?php 
			if($model->isNewRecord)	
				echo CHtml::submitButton('Create', array('class'=>'button blue', 'style'=>'width:160px'));
			else
				echo CHtml::submitButton(UserModule::t('Save'), array('class'=>'button blue', 'style'=>'width:160px'));
		
		
		?>
	</div>
<?php $this->endWidget(); ?>

</div><!-- form -->
