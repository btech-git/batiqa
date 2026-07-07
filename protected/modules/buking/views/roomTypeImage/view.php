<?php
$this->breadcrumbs=array(
	'Room Type Images'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List RoomTypeImage', 'url'=>array('index')),
	array('label'=>'Create RoomTypeImage', 'url'=>array('create')),
	array('label'=>'Update RoomTypeImage', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete RoomTypeImage', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage RoomTypeImage', 'url'=>array('admin')),
);
?>
<div class="row">
<div class="large-12 columns">
<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'room_type_id',
		'extension',
		'is_primary_image',
		'is_inactive',
	),
)); ?>
</div>
</div>