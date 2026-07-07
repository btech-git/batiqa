<?php
/* @var $this SiteController */
/* @var $model ContactForm */
/* @var $form CActiveForm */

$this->pageTitle=Yii::t('site','Contact Us').' :: ' . Yii::app()->name;
$this->breadcrumbs=array(
	'Contact',
);
?>
<style>
#qlubcontact {float:left; width:50%; padding-right:30px;}
#qlubintro {float:right; width:50%;}
.highlights {
    color: #3075BB;
    font-family: "Trajan Pro Regular";
}
</style>
<div class="internal priority">
	<article id="qlubcontact">
<h1><?php echo Yii::t('site','Contact Us');?></h1>

<?php if(Yii::app()->user->hasFlash('contact')): ?>

<div class="flash-success">
	<?php echo Yii::app()->user->getFlash('contact'); ?>
</div>

<?php else: ?>

<p>
<?php echo Yii::t('site','If you have business inquiries or other questions, please fill out the following form or call us at +62 (021) 527-6638 to get in contact with us. Thank you');?>.
</p>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'contact-form',
	'enableClientValidation'=>true,
	'clientOptions'=>array(
		'validateOnSubmit'=>true,
	),
)); ?>

	<p class="note"><?php echo Yii::t('site','Fields with');?> <span class="required">*</span> <?php echo Yii::t('site','are required');?>.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model,'name'); ?>
		<?php echo $form->textField($model,'name'); ?>
		<?php echo $form->error($model,'name'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'email'); ?>
		<?php echo $form->textField($model,'email'); ?>
		<?php echo $form->error($model,'email'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'subject'); ?>
		<?php echo $form->textField($model,'subject',array('size'=>60,'maxlength'=>128)); ?>
		<?php echo $form->error($model,'subject'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'body'); ?>
		<?php echo $form->textArea($model,'body',array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model,'body'); ?>
	</div>

	<?php if(CCaptcha::checkRequirements()): ?>
   <style>
		.captcha > img { border:1px solid #8DAAD2;}
	</style>
	<div class="row">
		<?php echo $form->labelEx($model,'verifyCode'); ?>
      <?php echo $form->textField($model,'verifyCode'); ?>
		<div class="captcha contact" style="padding-left:190px; padding-top:5px;">
		<?php $this->widget('CCaptcha'); ?>
		
		</div>
		<!--<div class="hint">Please enter the letters as they are shown in the image above.
		<br/>Letters are not case-sensitive.</div>-->
		<?php echo $form->error($model,'verifyCode'); ?>
	</div>
	<?php endif; ?>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit',array('class'=>'button blue', 'style'=>'width:160px; margin-left:190px;')); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->
</article>
<script>
		jQuery(document).ready(function(e) {
         jQuery('#accordion_priority').accordion({heightStyle: "content"});
      });
	</script>
<article id="qlubintro">
   <h1 class="prior blue"><img src="../images/icons/batiqa-qlub.jpg" height="34" class="left" style="margin:0 2px 0 0 !important;position:relative;top:-2px;">&trade; Loyalty Program</h1>         
   <p><?php echo Yii::t('site','With');?> <a class="highlights" href="http://www.batiqa.com/qlub/" title="Batiqa Qlub">Batiqa Qlub</a>, <?php echo Yii::t('site','guests begin receiving rewards just after signing up, such as discounts, points, priority reservations and other exclusive perks');?>.</p>
   <div id="accordion_priority">
      <h2 style="margin-bottom:5px;text-transform:uppercase"><?php echo Yii::t('site','Point Accrual');?></h2>
      <div>
         <ul class="ul-list">        
            <li><strong>1</strong> <?php echo Yii::t('site','Point for every Rp 10.000 spent at any Batiqa outlet');?></li>
            <li><strong>5</strong> <?php echo Yii::t('site','Points for posting a review about your stay');?></li>
            <li><strong>5</strong> <?php echo Yii::t('site','Points after a referred friend joins the Qlub and stays at any Batiqa location');?></li>
            <li><strong>10</strong> <?php echo Yii::t('site','Points for rejecting cleaning service');?></li>
            <li><strong>500</strong> <?php echo Yii::t('site','Points after your first reservation through');?> <a href="http://www.batiqa.com/" class="highlights">batiqa.com</a></li>
         </ul>
      </div>
      <h2 style="margin-bottom:5px;text-transform:uppercase"><?php echo Yii::t('site','Point Usage');?></h2>
      <div>
         <ul class="ul-list">
            <li><strong>300</strong> <?php echo Yii::t('site','Points for a beverage at Fresqa (up to Rp 30,000 value)');?></li>
            <li><strong>500</strong> <?php echo Yii::t('site','Points for a food item at Fresqa (up to Rp 100,000 value)');?></li>
            <li><strong>1,200</strong> <?php echo Yii::t('site','Points for a free room night (varies by location)');?></li>
         </ul>
      </div>			
      <h2 style="margin-bottom:5px;text-transform:uppercase"><?php echo Yii::t('site','Benefits');?></h2>
      <div>
         <ul class="ul-list">
            <li><?php echo Yii::t('site','Allocated availability');?></li>
            <li><?php echo Yii::t('site','Extended check-out time (2pm for Orange Members, 4pm for Diamond members');?></li>                           
            <li><?php echo Yii::t('site','Access to the Batiqa Community Program');?></li>
            <li><?php echo Yii::t('site','No blackout dates');?></li>
            <li><?php echo Yii::t('site','Holiday and seasonal discounts');?></li>
            <li><?php echo Yii::t('site','In-hotel perks and surprise rewards');?></li>
         </ul>
      </div>
   </div>
</article>

<?php endif; ?>
<div class="clear"></div>
</div>