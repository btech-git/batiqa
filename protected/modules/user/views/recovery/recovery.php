<?php $this->pageTitle=UserModule::t("Restore") . ' :: '.Yii::app()->name;
$this->breadcrumbs=array(
	UserModule::t("Login") => array('/user/login'),
	UserModule::t("Restore"),
);
?>
<div class="internal">
<h1><?php echo UserModule::t("Restore"); ?></h1>

<?php if(Yii::app()->user->hasFlash('recoveryMessage')): ?>
<p>
<?php echo Yii::app()->user->getFlash('recoveryMessage'); ?>
</p>
<?php else: ?>

<div class="form">
<?php echo CHtml::beginForm(); ?>

	<?php echo CHtml::errorSummary($form); ?>
	
	<div class="row">
		<?php echo CHtml::activeLabel($form,'login_or_email'); ?>
		<?php echo CHtml::activeTextField($form,'login_or_email') ?>
		<!--<p class="hint"><?php echo UserModule::t("Please enter your login or email addres."); ?></p>-->
      <?php echo CHtml::submitButton(UserModule::t("Restore"), array('class'=>'button blue', 'style'=>'width:160px; margin:1px 0 0 5px')); ?>
	</div>
   
	
	<div class="row submit">   	
		
	</div>

<?php echo CHtml::endForm(); ?>
</div><!-- form -->
<?php endif; ?>
</div>