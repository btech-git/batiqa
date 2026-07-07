<?php 
	$this->pageTitle = Yii::t('site', 'Change PIN') . ' :: '.Yii::app()->name;

	$this->menu=array(
		array('label'=>Yii::t('site', 'Profile'), 'url'=>array('/member/profile', 'id' => $model->id)),
		array('label'=>Yii::t('site', 'Edit'), 'url'=>array('edit', 'id' => $model->id)),
		array('label'=>Yii::t('site', 'Logout'), 'url'=>array('/site/logout')),
	);
?>

<div class="internal">
	<h1><?php echo Yii::t('site', 'Change PIN'); ?></h1>

	<div class="form">
		<?php echo CHtml::beginForm(); ?>

		<p class="note"><?php echo Yii::t('site', 'Fields with <span class="required">*</span> are required.'); ?></p>

		<?php echo CHtml::errorSummary($model); ?>

		<div class="row">
			<?php echo CHtml::activeLabelEx($model, 'current_password'); ?>
			<?php echo CHtml::activePasswordField($model, 'current_password', array('size' => 32, 'maxlength' => 32)); ?>
			<?php echo CHtml::error($model, 'current_password'); ?>
		</div>

		<div class="row">
			<?php echo CHtml::activelabelEx($model, 'new_password'); ?>
			<?php echo CHtml::activePasswordField($model, 'new_password', array('size' => 32, 'maxlength' => 32, 'placeholder' => Yii::t('site', 'Minimal PIN length 6 symbols.'))); ?>
			<?php echo CHtml::error($model, 'new_password'); ?>
		</div>

		<div class="row">
			<?php echo CHtml::activelabelEx($model, 'confirm_password'); ?>
			<?php echo CHtml::activePasswordField($model, 'confirm_password', array('size' => 32, 'maxlength' => 32, 'placeholder' => Yii::t('site', 'Minimal PIN length 6 symbols.'))); ?>
			<?php echo CHtml::error($model, 'confirm_password'); ?>
		</div>

		<div class="row submit">
			<?php echo CHtml::submitButton(Yii::t('site', 'Save'),array('class'=>'button blue', 'style'=>'width:160px')); ?>
		</div>

	</div>

	<?php echo CHtml::endForm(); ?>
	
</div>