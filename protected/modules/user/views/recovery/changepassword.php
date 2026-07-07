<?php $this->pageTitle=UserModule::t("Change PIN") . ' :: '.Yii::app()->name;
$this->breadcrumbs=array(
	UserModule::t("Login") => array('/user/login'),
	UserModule::t("Change PIN"),
);
?>
<div class="internal">
<h1><?php echo UserModule::t("Change PIN"); ?></h1>


<div class="form">
<?php echo CHtml::beginForm(); ?>

	<p class="note"><?php echo UserModule::t('Fields with <span class="required">*</span> are required.'); ?></p>
	<?php echo CHtml::errorSummary($form); ?>
	
	<div class="row">
	<?php echo CHtml::activeLabelEx($form,'password'); ?>
	<?php echo CHtml::activePasswordField($form,'password'); ?>
	<!--<p class="hint">
	<?php echo UserModule::t("Minimal PIN length 6 symbols."); ?>
	</p>-->
	</div>
	
	<div class="row">
	<?php echo CHtml::activeLabelEx($form,'verifyPassword'); ?>
	<?php echo CHtml::activePasswordField($form,'verifyPassword'); ?>
	</div>
	
	<div class="buttons">
	<div class="row submit">
	<?php echo CHtml::submitButton(UserModule::t("Save"),array('class'=>'button blue', 'style'=>'width:160px;')); ?>
	</div>
   </div>

<?php echo CHtml::endForm(); ?>
</div><!-- form -->
</div>