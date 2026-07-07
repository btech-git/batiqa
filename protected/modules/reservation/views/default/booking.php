<?php
$this->breadcrumbs=array(
	$this->module->id,
);
?>
<h1><?php echo $this->uniqueId . '/' . $this->action->id; ?></h1>
<div style="margin-left: 200px; width:600px; height:auto; border-left:1px solid black; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black">
	<?php echo CHtml::beginForm(array('information')); ?>
	<?php foreach ($roomCart as $room): ?>
		<?php $roomType = RoomType::model()->findByPk($room); ?>
		<div style="background-color:#D4D0C8">Room # <?php echo CHtml::encode(CHtml::value($roomType, 'id')); ?></div>
		<div><?php echo CHtml::encode(CHtml::value($roomType, 'description_en')); ?></div>
		<div style="border-bottom:1px solid black"></div>			
	<?php endforeach; ?>
	<div class="row buttons">
		<?php echo CHtml::submitButton('Continue', array('name'=>'Continue')); ?>
	</div>
	<?php echo CHtml::endForm(); ?>	
</div>

