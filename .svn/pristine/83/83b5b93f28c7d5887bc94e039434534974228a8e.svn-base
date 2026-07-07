<?php $this->pageTitle=Yii::t('site', 'Restore') . ' :: '.Yii::app()->name;
$this->breadcrumbs=array(
	Yii::t('site', 'Login') => array('/user/login'),
	Yii::t('site', 'Restore'),
);
?>

<div class="form">
	
	<?php echo CHtml::beginForm(); ?>
	<?php echo CHtml::errorSummary($member); ?>
		<div class="row">
			<?php echo CHtml::activeLabelEx($member, 'email'); ?>
			<?php echo CHtml::activeTextField($member, 'email', array('size' => 60, 'maxlength' => 60)); ?>
			<?php echo CHtml::error($member, 'email'); ?>
			<?php echo CHtml::submitButton(Yii::t('site', 'Restore'), array('class'=>'button blue', 'style'=>'width:160px; margin:1px 0 0 5px')); ?>
		</div>
	
    <?php echo CHtml::endForm(); ?>
	
</div><!-- form -->


<?php if(Yii::app()->user->hasFlash('forgotMessage')): ?>
<div class="success">
	<?php echo Yii::app()->user->getFlash('forgotMessage'); ?>
</div>
<?php endif; ?>

