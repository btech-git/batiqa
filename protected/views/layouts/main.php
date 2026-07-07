<?php /* @var $this Controller */
	if(isset($_SESSION['page']) || !isset($_SESSION['page'])){
		$_SESSION['page']="qlub";
	}
	if(!isset(Yii::app()->session['var'])){
		Yii::app()->session['var'] = 'en';
	}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="language" content="en" />

<!-- blueprint CSS framework -->
<!--<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/screen.css" media="screen, projection" />
<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/print.css" media="print" />-->
<!--[if lt IE 8]>
<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/ie.css" media="screen, projection" />
<![endif]-->

<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/main.css" />
<link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/form.css" />
<link rel="shortcut icon" type="image/x-icon" href="<?php echo Yii::app()->request->baseUrl; ?>/favicon.ico">

<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/css/reset.css" />
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/css/typography.css" />
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/css/fontface.css" />
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/css/forms.css" />
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/css/grid.css" />
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/css/fontface.css"/>
<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/css/social_foundicons.css"/>
<link rel="shortcut icon" type="image/x-icon" href="<?php echo Yii::app()->request->baseUrl; ?>/images/favicon.ico">
<?php Yii::app()->getClientScript()->registerCoreScript( 'jquery' ); ?>
<?php Yii::app()->getClientScript()->registerCoreScript( 'jquery.ui' ); ?>
<?php Yii::app()->clientScript->registerCssFile(
  Yii::app()->clientScript->getCoreScriptUrl().'/jui/css/base/jquery-ui.css');?>

<title><?php echo CHtml::encode($this->pageTitle); ?></title>	
<?php Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/batiqa.css'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/modernizr.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/jquery.cycle.all.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/maphighlight.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/main.js'); ?>
<?php Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/booking.js'); ?>

<link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/js/plugins/qtip2/jquery.qtip.min.css" />

<?php 
	$isFrontpage = false;
	if ((Yii::app()->controller->getId().'/'.Yii::app()->controller->getAction()->getId()) == 'site/index'  ) { 
		 $isFrontpage = true;
	}
?>

</head>

<body class="<?php if($isFrontpage) echo 'home'; ?>">

	<?php include 'header.php'; ?>

	<?php echo $content; ?>
	
	<?php include 'footer.php'; ?>
   
   <?php include 'feedback-widget.php';?>
  
</body>
</html>
