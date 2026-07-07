<?php
$this->breadcrumbs=array(
	'Letters'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List Letter', 'url'=>array('index')),
	array('label'=>'Create Letter', 'url'=>array('create')),
	array('label'=>'Update Letter', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Letter', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Letter', 'url'=>array('admin')),
);
?>
<div class="row">
<div class="large-12 columns">
<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'sender_name',
		'reservation_email',
		'subject_email',
		array('name'=>'body_email','type'=>'raw'),
		array('name'=>'is_inactive','value'=>($model->is_inactive == 0) ? 'Active' : 'Inactive'),
	),
)); ?>
</div>
</div>
<div class="buttons">
	<?php echo CHtml::link(CHtml::encode("Update"), array("update", 'id' => $model->id), array("class" => "small button")); ?>	
</div>