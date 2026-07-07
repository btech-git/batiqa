<?php
$this->breadcrumbs=array(
	'Extras'=>array('index'),
	$model->name,
);

$this->menu=array(
	array('label'=>'List Extra', 'url'=>array('index')),
	array('label'=>'Create Extra', 'url'=>array('create')),
	array('label'=>'Update Extra', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Extra', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Extra', 'url'=>array('admin')),
);
?>
<div class="row">
<div class="large-12 columns">
<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'name',
		'price',
	),
)); ?>
</div>
</div>
<div class="buttons">
	<?php echo CHtml::link(CHtml::encode("Update"), array("update", 'id' => $model->id), array("class" => "small button")); ?>	
	<?php echo CHtml::link(CHtml::encode("Manage"), array("admin"), array("class" => "small button")); ?>	
</div>