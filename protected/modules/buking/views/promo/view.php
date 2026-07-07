<?php
$this->breadcrumbs=array(
	'Promos'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List Promo', 'url'=>array('index')),
	array('label'=>'Create Promo', 'url'=>array('create')),
	array('label'=>'Update Promo', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Promo', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Promo', 'url'=>array('admin')),
);
?>
<div class="row">
<div class="large-12 columns">
<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'code',
		'description',
		'valid_from',
		'valid_to',
		array('label'=>'Discount','value'=>CHtml::encode($model->discount ."%")),
	),
)); ?>
</div>
</div>
<div class="buttons">
	<?php echo CHtml::link(CHtml::encode("Update"), array("update", 'id' => $model->id), array("class" => "small button")); ?>	
	<?php echo CHtml::link(CHtml::encode("Manage"), array("admin"), array("class" => "small button")); ?>	
</div>