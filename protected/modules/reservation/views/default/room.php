<?php
/* @var $this DefaultController */

$this->breadcrumbs=array(
	$this->module->id,
);
?>
<h1><?php echo $this->uniqueId . '/' . $this->action->id; ?></h1>

<div style="margin-left: 200px; width:600px; height:100px; border-left:1px solid black; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black">
	<div style="float:left; margin-left:300px">
		<div><?php echo CHtml::encode(CHtml::value($hotel, 'hotelImages.id')); ?></div>
	</div>
	<div style="margin-left: 5px">
		<div><?php echo CHtml::encode(CHtml::value($hotel, 'name')); ?></div>
		<div><?php echo CHtml::encode(CHtml::value($hotel, 'hotelImages.id')); ?></div>
		<div><?php echo CHtml::encode(CHtml::value($hotel, 'description_en')); ?></div>
	</div>
</div>
<div style="clear:both"></div>
<br/>
<div style="margin-left: 200px; width:600px; height:auto; border-left:1px solid black; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black">
	<div>
		<?php echo CHtml::beginForm(array('booking')); ?>
		<?php foreach ($hotel->roomTypes as $roomType): ?>
			<div style="background-color:#D4D0C8">
			<?php echo CHtml::encode(CHtml::value($roomType, 'name_en')); ?>
			</div>
			<div style="float:left">
				<div>
					<?php echo CHtml::encode(CHtml::value($roomType, 'romTypeImages.id')); ?>
				</div>
			</div>
			<div style="margin-left:100px">
				<?php echo CHtml::encode(CHtml::value($roomType, 'description_en')); ?>
			</div>
			<br/>
			<div style="margin-left:120px; margin-bottom:10px" class="row buttons">
				<?php echo CHtml::htmlButton('Book Now', array('name'=>'RoomTypeId', 'value' => $roomType->id, 'type' => 'submit')); ?>
			</div>
			<div style="border-bottom:1px solid black"></div>
		<?php endforeach; ?>
		<?php echo CHtml::endForm(); ?>
	</div>
</div>
