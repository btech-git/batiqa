<?php /* @var $this Controller */ ?>
<?php $this->beginContent('//layouts/main'); ?>	
<script>
	jQuery(document).ready(function(e) {
	  jQuery('#accordion_priority').accordion({heightStyle: "content"});
	});
</script>
<style>
	#maincontent { padding:20px 0 30px !important; min-height:500px;}
</style>
<section id="content" class="container">
<div id="maincontent" class="container priority profile">
	<article>
		<?php echo $content; ?>	
	</article>
	<div id="sidebar">
	<?php
		/*$this->beginWidget('zii.widgets.CPortlet', array(
	'title'=>'Manage Account',
	));*/
	$this->beginWidget('zii.widgets.CPortlet', array());
		$this->widget('zii.widgets.CMenu', array(
			'items'=>$this->menu,
			'htmlOptions'=>array('class'=>'profile-menu'),
		));
		$this->endWidget();
	?>
   <article id="qlubintro">
   <h1 class="prior blue"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/batiqa-qlub.jpg" height="34" class="left" style="margin:0 2px 0 0 !important;position:relative;top:-2px;">&trade; Loyalty Program</h1>         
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
	</div><!-- sidebar -->
   
</div>
</section>
<?php $this->endContent(); ?>