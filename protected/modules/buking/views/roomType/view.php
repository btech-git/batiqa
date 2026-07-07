<?php
$this->breadcrumbs=array(
	'Room Types'=>array('index'),
	$model->name,
);

$this->menu=array(
	array('label'=>'List RoomType', 'url'=>array('index')),
	array('label'=>'Create RoomType', 'url'=>array('create')),
	array('label'=>'Update RoomType', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete RoomType', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage RoomType', 'url'=>array('admin')),
);
?>
<div class="row">
<div class="large-12 columns">
<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'code',
		'name',
		array('name'=>'description','type'=>'raw'),
	),
)); ?>
</div>
</div>
<div class="buttons">
	<?php echo CHtml::link(CHtml::encode("Update"), array("update", 'id' => $model->id), array("class" => "small button")); ?>
	<?php echo CHtml::link(CHtml::encode("Manage"), array("admin"), array("class" => "small button")); ?>	
</div>