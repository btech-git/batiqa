<?php /* @var $this Controller */ ?>
<?php $this->beginContent('/layouts/main'); ?>
<?php $hotelUserAccesses = HotelUserAccess::model()->findAllByAttributes(array('user_access_id' => Yii::app()->user->id)); ?>
<style>
	#maincontentwrap { min-height:400px;}
	#singleTab { background:#17629e; padding:10px 1.5em;}
	#singleTab h1 { margin:0; line-height:1; font-weight:normal; font-size:1.5em; text-transform:capitalize; color:#ffffff;}
	#singleTabContent { padding:1.5em 1.5em 90px; position:relative; border:1px solid #17629e; border-top:none;}
	#singleTabContent h2 { font-weight:normal; font-size:2em;}
	#singleTabContent .buttons { position:absolute; left:0; bottom:0; width:100%;	}
	
</style>
<div class="singleContainer large-12 columns">	
   <div id="singleTab">
   	<h1><?php echo Yii::app()->controller->id; echo (isset(Yii::app()->controller->action->id)? " - ".Yii::app()->controller->action->id : '')?></h1>
   </div>
   <div id="singleTabContent">
  	 	<?php echo $content; ?>
   </div>
</div>   
<?php $this->endContent(); ?>