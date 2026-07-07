<?php 
	$this->pageTitle=UserModule::t("Registration") . ' :: '.Yii::app()->name;
	if(isset($_POST['Email'])){
		$_SESSION['lms_email'] = $_POST['Email'];
	}else if(isset($_POST['EmailFooter'])){
		$_SESSION['lms_email'] = $_POST['EmailFooter'];
	}else{
		unset($_SESSION['lms_email']);
	}
?>
<?php $this->beginContent('/layouts/form'); ?>
<section id="features">
 	<div class="step priority">
   	<ul>
      	<li class="first 1 active"><?php echo UserModule::t("Login Information");?></li>
         <li class="2"><?php echo UserModule::t("Personal Information");?></li>
         <li class="3"><?php echo UserModule::t("Preferences");?></li>        
         <li class="last 4"><?php echo UserModule::t("Confirmation");?></li>
      </ul>
   </div>
</section>
<div class="clear"></div>
<style type="text/css">
#qlubregister {float:left; width:50%; padding-right:30px;}
#qlubintro {float:right; width:50%; font-size:15px}
.highlights {
    color: #3075BB;
    font-family: "Trajan Pro Regular";
}
</style>

<div class="form" id="qlubregister">
<?php $form=$this->beginWidget('UActiveForm', array(
	'id'=>'registration-form',
	'enableAjaxValidation'=>true,
    'stateful'=>true,
	'disableAjaxValidationAttributes'=>array('RegistrationForm_verifyCode'),
	'htmlOptions' => array('historyEnabled'=>true),
));?>


<?php echo $form->errorSummary(array($model,$profile)); ?>
		<div class="row">
		<?php echo $form->labelEx($model,'email'); ?>
      <?php $email = (isset($_SESSION['lms_email']) ? $_SESSION['lms_email'] : "" );?>
      <?php if($email!=""): ?>
		<?php echo $form->emailField($model,'email', array('class'=>'input_field_12em email required', 'emptyField'=>'Email', 'value'=> $email, 'readonly'=>(isset($_SESSION['lms_email']) ? true : false ), 'title'=>'Please input your E-mail Address', 'placeholder'=>'user@email.com')); ?>
      <?php else : ?>
      <?php echo $form->emailField($model,'email', array('class'=>'input_field_12em email required', 'emptyField'=>'Email', 'title'=>'Please input your E-mail Address')); ?>
      <?php endif; ?>
		<?php echo $form->error($model,'email'); ?>
		</div>		
		
		<!--<div class="row">
		<?php echo $form->labelEx($model,'verifyEmail'); ?>
		<?php echo $form->textField($model,'verifyEmail'); ?>
		<?php echo $form->error($model,'verifyEmail'); ?>
		</div>
		
		<!--<div class="row">
		<?php echo $form->labelEx($model,'username'); ?>
		<?php echo $form->textField($model,'username'); ?>
		<?php echo $form->error($model,'username'); ?>
		</div>-->
		
		<div class="row">
		<?php echo $form->labelEx($model,'password'); ?>
		<?php echo $form->passwordField($model,'password', array('class'=>'input_field_12em required', 'title'=>'Please create PIN')); ?>
		<?php echo $form->error($model,'password'); ?>
		</div>
		
		<div class="row">
		<?php echo $form->labelEx($model,'verifyPassword'); ?>
		<?php echo $form->passwordField($model,'verifyPassword', array('class'=>'input_field_12em required', 'title'=>'Please verify your PIN')); ?>
		<?php echo $form->error($model,'verifyPassword'); ?>
		</div>

		<?php if (UserModule::doCaptcha('registration')): ?>
      <style>
			.captcha > img { border:1px solid #8DAAD2;}
		</style>
		<div class="row">
			<?php echo $form->labelEx($model,'verifyCode'); ?>
			<?php echo $form->textField($model,'verifyCode'); ?>
         <?php echo $form->error($model,'verifyCode'); ?>
			<div class="captcha" style="padding:5px 0 10px 190px;"><?php $this->widget('CCaptcha'); ?></div>
		</div>
		<?php endif; ?>


<?php
	//echo CHtml::submitButton("Cancel",array('name'=>'cancel'));
echo CHtml::submitButton(UserModule::t("NEXT"),array('name'=>'step2','class'=>'button blue', 'style'=>'width:160px;margin-left:190px')); 

$this->endWidget(); ?>		
		
	</div>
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
	
<div class="clear"></div>	
<?php $this->endContent(); ?>