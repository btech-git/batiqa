<?php
$this->pageTitle=UserModule::t("Login") . ' :: '.Yii::app()->name;
$this->breadcrumbs=array(
	UserModule::t("Login"),
);
?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/jquery.cycle.all.js'); ?>
<style>
#qlubintro { float:left; width:70%;}
#loyalty { position:relative; height:320px;}
.slider-content { background:#ccc; width:100%; height: 300px;}
#accordion_priority .ui-tabs .ui-tabs-panel, #accordion_priority .ui-state-active, .ui-widget-content .ui-state-active, #accordion_priority .ui-widget-header .ui-state-active {
	background:none;
}
.ui-tabs .ui-tabs-nav li.ui-tabs-active {
	margin-bottom:0; padding-bottom:0;
}
#accordion_priority .ui-state-default, #accordion_priority .ui-widget-content .ui-state-default, #accordion_priority .ui-widget-header .ui-state-default {
	background: #ccc;
}
.ui-tabs .ui-tabs-nav li a {
	padding:5px 10px;
}
#accordion_priority > div { background: #ffffff;}
#accordion_priority { width:700px; overflow:hidden; position:relative;}
#accordion_priority .panel { width:2100px; position:relative; padding:0; left:0; height:260px}
#accordion_priority .wrap { border:1px solid #ccc;}
#accordion_priority .panel > div { width:700px; float:left; padding:30px;}
#accordion_priority > ul > li { display:inline-block; margin:0; float:left; text-align:center; width:175px;}
#accordion_priority > ul > li a { display: block; background:#e3e3e3; width:165px; padding:5px 0; color:#3075bb; text-transform:uppercase; font-size:14px;}
#accordion_priority > ul > li.active a { background:#3075bb; color:#ffffff}
</style>
<script>
	jQuery(document).ready(function(e) {
		//jQuery('#accordion_priority').accordion({heightStyle: "content"});		
		//jQuery('#accordion_priority').tabs();
		//jQuery('#loyalty').cycle({
			 //fx: 'uncover', 
   
		//});
		jQuery('#accordion_priority li > a').click(function(e){
			e.preventDefault();
		})
		jQuery('#accordion_priority > ul > li').click(function(){
			$('#accordion_priority .panel').stop().animate({left:$(this).position()['left'] * (-4)}, {duration:800});
			$('#accordion_priority > ul > li').removeClass('active');
			$(this).addClass('active');
		})
	});
</script>
<?php $this->beginContent('/layouts/internal'); ?>
<div id="sidebar" class="login">
   <div class="form">
      <h1><?php echo UserModule::t("Login"); ?></h1>
      
      <?php if(Yii::app()->user->hasFlash('loginMessage')): ?>      
      <div class="success">
      <?php echo Yii::app()->user->getFlash('loginMessage'); ?>
      </div>
      <?php endif; ?>
      
      <?php echo CHtml::beginForm(); ?>	
			<?php echo CHtml::errorSummary($model); ?>
         
         <div class="row">
        		<?php echo CHtml::activeLabelEx($model,'username'); ?>
         	<?php echo CHtml::activeTextField($model,'username') ?>
         </div>
         
         <div class="row">
         	<?php echo CHtml::activeLabelEx($model,'password'); ?>
         	<?php echo CHtml::activePasswordField($model,'password') ?>
         </div>
         
         <div class="row buttons">
         	<p class="hint"><?php echo CHtml::link(UserModule::t("Lost your PIN?"),Yii::app()->getModule('user')->recoveryUrl); ?></p>
         </div>
         
         <div class="row rememberMe buttons">
         	<?php echo CHtml::activeCheckBox($model,'rememberMe'); ?>
         	<?php echo CHtml::activeLabelEx($model,'rememberMe'); ?>
         </div>
         
         <div class="row submit buttons">
         	<?php echo CHtml::submitButton("Login",array('name'=>'step2','class'=>'button blue', 'style'=>'width:160px'));  ?>
         </div>
         <?php 
			if(!Yii::app()->user->isGuest) {
			$_SESSION['favcolor'] = 'green';
			$_SESSION['uemail'] = Yii::app()->user->name;
				}?>
         <article class="row" style="margin-top:15px;">
         	<p><strong class="highlights" style="font-weight:normal;"><?php echo CHtml::link(UserModule::t("Register"),Yii::app()->getModule('user')->registrationUrl); ?></strong> <?php echo Yii::t('site','to become a member');?></p>
         </article>
      <?php echo CHtml::endForm(); ?>
   </div><!-- form -->
</div>
<article id="qlubintro">
   <h1 class="prior blue"><img src="<?php echo Yii::app()->request->baseUrl;?>/images/icons/batiqa-qlub.jpg" height="34" class="left" style="margin:0 2px 0 0 !important;position:relative;top:-2px;">&trade; Loyalty Program</h1>         
   <p><?php echo Yii::t('site','With');?> <a class="highlights" href="http://www.batiqa.com/qlub/" title="Batiqa Qlub">Batiqa Qlub</a>, <?php echo Yii::t('site','guests begin receiving rewards just after signing up, such as discounts, points, priority reservations and other exclusive perks');?>.</p>
   <div id="accordion_priority">
   	<ul>
      	<li class="accrual active"><a href="#accrual"><?php echo Yii::t('site','Point Accrual');?></a></li>
         <li class="usage"><a href="#usage"><?php echo Yii::t('site','Point Usage');?></a></li>
         <li class="benefits"><a href="#benefits"><?php echo Yii::t('site','Benefits');?></a></li>
         <div class="clear"></div>
      </ul>
      <div class="wrap">
      <div class="panel">
      <div id="accrual">
         <ul class="ul-list">        
            <li><strong>1</strong> <?php echo Yii::t('site','Point for every Rp 10.000 spent at any Batiqa outlet');?></li>
            <li><strong>5</strong> <?php echo Yii::t('site','Points for posting a review about your stay');?></li>
            <li><strong>5</strong> <?php echo Yii::t('site','Points after a referred friend joins the Qlub and stays at any Batiqa location');?></li>
            <li><strong>10</strong> <?php echo Yii::t('site','Points for rejecting cleaning service');?></li>
            <li><strong>500</strong> <?php echo Yii::t('site','Points after your first reservation through');?> <a href="http://www.batiqa.com/" class="highlights">batiqa.com</a></li>
         </ul>
      </div>
      
      <div id="usage">
         <ul class="ul-list">
            <li><strong>300</strong> <?php echo Yii::t('site','Points for a beverage at Fresqa (up to Rp 30,000 value)');?></li>
            <li><strong>500</strong> <?php echo Yii::t('site','Points for a food item at Fresqa (up to Rp 100,000 value)');?></li>
            <li><strong>1,200</strong> <?php echo Yii::t('site','Points for a free room night (varies by location)');?></li>
         </ul>
      </div>			
      
      <div id="benefits">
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
      </div>
   </div>
   <!--<div id="loyalty" class="slider">
   	<div class="slider-content"> asd    	
      </div>
      <div class="slider-content">cxz
      </div>
   </div>-->
</article>
<div class="clear"></div>

<?php
$form = new CForm(array(
    'elements'=>array(
        'username'=>array(
            'type'=>'text',
            'maxlength'=>32,
        ),
        'password'=>array(
            'type'=>'password',
            'maxlength'=>32,
        ),
        'rememberMe'=>array(
            'type'=>'checkbox',
        )
    ),

    'buttons'=>array(
        'login'=>array(
            'type'=>'submit',
            'label'=>'Login',
        ),
    ),
), $model);
?>
<?php $this->endContent();?>