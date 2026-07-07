<?php /* @var $this Controller */ ?>
<?php $this->beginContent('//layouts/main'); ?>
<?php 
	$controller = Yii::app()->getController();
	$isHome = $controller->getAction()->getId() === 'index' ? true : false;
?>
<?php if($isHome) : ?>
<section id="content">
	<?php echo $content; ?>
</section>
<?php else : ?>
<section id="content">
   <div id="maincontent" class="container nomargin" style="min-height:500px; margin-bottom:30px;">
      <?php echo $content; ?>
   </div>
</section>
<?php endif;?>
<?php $this->endContent(); ?>