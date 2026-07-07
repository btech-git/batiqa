<?php $this->pageTitle=Yii::t('site', 'Profile') . ' :: '.Yii::app()->name;
$this->breadcrumbs=array(
	Yii::t('site', 'Profile')=>array('profile'),
	Yii::t('site', 'Edit'),
);
$this->menu=array(
    array('label'=>Yii::t('site', 'Profile'), 'url'=>array('profile', 'id' => $model->id)),
    array('label'=>Yii::t('site', 'Change PIN'), 'url'=>array('changepassword', 'id' => $model->id)),
    array('label'=>Yii::t('site', 'Logout'), 'url'=>array('/site/logout')),
);
?><h1><?php echo Yii::t('site', 'Edit profile'); ?></h1>

<?php if(Yii::app()->user->hasFlash('profileMessage')): ?>
<div class="success">
<?php echo Yii::app()->user->getFlash('profileMessage'); ?>
</div>
<?php endif; ?>
<div class="form form-horizontal">

	<?php echo CHtml::beginForm(); ?>

	<p class="note"><?php echo Yii::t('site', 'Fields with <span class="required">*</span> are required.'); ?></p>

	<?php echo CHtml::errorSummary(array($model)); ?>
	<fieldset>
		<legend><?php echo Yii::t('site', 'Personal Information');?></legend>
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'titleuser'); ?>
			<?php echo CHtml::activeDropDownList($model, 'titleuser', array(Member::MR => Member::MR_LITERAL, Member::MRS => Member::MRS_LITERAL, Member::MS => Member::MS_LITERAL)); ?>
			<?php echo CHtml::error($model, 'titleuser'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'first_name'); ?>
			<?php echo CHtml::activeTextField($model, 'first_name'); ?>
			<?php echo CHtml::error($model, 'first_name'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'last_name'); ?>
			<?php echo CHtml::activeTextField($model, 'last_name'); ?>
			<?php echo CHtml::error($model, 'last_name'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'birthday'); ?>
			<?php
				$this->widget('zii.widgets.jui.CJuiDatePicker', array(
					'model' => $model,
					'attribute' => 'birthday',
					'options'=>array(
						'showAnim'=>'clip',
						'changeMonth'=>true,
						'changeYear'=>true,
						'yearRange'=>'-60:-10',
						'dateFormat'=>'yy-mm-dd',
						'defaultDate'=>'-10y',
					 ),
					'htmlOptions' => array(
							'readonly' => true,
					),
				));
			?>
			<?php echo CHtml::error($model, 'birthday'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'points'); ?>
			<?php echo CHtml::activeTextField($model, 'points', array('readOnly' => true)); ?>
			<?php echo CHtml::error($model, 'points'); ?>
		</div>
	</fieldset>
	
	<fieldset>
		<legend><?php echo Yii::t('site', 'Contact Information');?></legend>
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'email'); ?>
			<?php echo CHtml::activeTextField($model, 'email', array('readOnly' => true)); ?>
			<?php echo CHtml::error($model, 'email'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'phone_number'); ?>
			<?php echo CHtml::activeTextField($model, 'phone_number'); ?>
			<?php echo CHtml::error($model, 'phone_number'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'address_1'); ?>
			<?php echo CHtml::activeTextField($model, 'address_1'); ?>
			<?php echo CHtml::error($model, 'address_1'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'address_2'); ?>
			<?php echo CHtml::activeTextField($model, 'address_2'); ?>
			<?php echo CHtml::error($model, 'address_2'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'country_id'); ?>
			<?php echo CHtml::activeDropDownList($model, 'country_id', CHtml::listData(Country::model()->findAll(), 'id', 'name')); ?>
			<?php echo CHtml::error($model, 'country_id'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'city'); ?>
			<?php echo CHtml::activeTextField($model, 'city'); ?>
			<?php echo CHtml::error($model, 'city'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'zip_code'); ?>
			<?php echo CHtml::activeTextField($model, 'zip_code'); ?>
			<?php echo CHtml::error($model, 'zip_code'); ?>
		</div>
	</fieldset>
	
	<fieldset>
		<legend><?php echo Yii::t('site', 'Preferences');?></legend>
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'smoking'); ?>
			<?php echo CHtml::activeDropDownList($model, 'smoking', array(Member::SMOKING_YES => Member::SMOKING_YES_LITERAL, Member::SMOKING_NO => Member::SMOKING_NO_LITERAL)); ?>
			<?php echo CHtml::error($model, 'smoking'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'Language Preference'); ?>
			<?php echo CHtml::activeDropDownList($model, 'language', array(Member::LANG_IND => Member::LANG_IND_LITERAL, Member::LANG_ENG => Member::LANG_ENG_LITERAL)); ?>
			<?php echo CHtml::error($model, 'language'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'room_floor'); ?>
			<?php echo CHtml::activeDropDownList($model, 'room_floor', array(Member::ROOM_HIGH => Member::ROOM_HIGH_LITERAL, Member::ROOM_LOW => Member::ROOM_LOW_LITERAL)); ?>
			<?php echo CHtml::error($model, 'room_floor'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'room_location'); ?>
			<?php echo CHtml::activeDropDownList($model, 'room_location', array(Member::RLOC_FAR => Member::RLOC_FAR_LITERAL, Member::RLOC_NEAR => Member::RLOC_NEAR_LITERAL)); ?>
			<?php echo CHtml::error($model, 'room_location'); ?>
		</div>
		
		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'accessible'); ?>
			<?php echo CHtml::activeCheckBox($model , 'accessible', array(Member::ASC => Member::ASC_LITERAL)); ?>Yes
			<?php echo CHtml::error($model, 'accessible'); ?>
		</div>
	</fieldset>
	
	<?php echo CHtml::submitButton(Yii::t('site', 'Save'), array('class'=>'button blue', 'style'=>'width:160px')); ?>
	<?php echo CHtml::endForm(); ?>
</div>