<?php
/*$this->breadcrumbs=array(
	'Hotel Images'=>array('index'),
	$model->id,
);*/

$this->menu=array(
	array('label'=>'List HotelImage', 'url'=>array('index')),
	array('label'=>'Create HotelImage', 'url'=>array('create')),
	array('label'=>'Update HotelImage', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete HotelImage', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage HotelImage', 'url'=>array('admin')),
);
?>
<div class="row">
<div class="large-12 columns">
<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'hotel_id',
		'extension',
		'is_primary_image',
		'is_inactive',
	),
)); ?>
</div>
</div>
<div class="field buttons">
	<?php echo CHtml::link(CHtml::encode("Update"), array("update", 'id' => $model->id), array("class" => "small button")); ?>	
	<?php echo CHtml::link(CHtml::encode("Cancel"), ($this->action->id == 'update') ? array("view", 'id' => $model->id) : array('admin'), array("class" => "small button")); ?>
</div>