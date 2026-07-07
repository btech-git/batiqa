<?php
$this->breadcrumbs=array(
	'Facilities'=>array('index'),
	$model->name,
);

$this->menu=array(
	array('label'=>'List Facility', 'url'=>array('index')),
	array('label'=>'Create Facility', 'url'=>array('create')),
	array('label'=>'Update Facility', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Facility', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Facility', 'url'=>array('admin')),
);
?>
<div class="row">
<div class="large-12 columns">
<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'name',
		'description',
		array('name'=>'Icon', 'value'=>(isset($model->icon_id)) ? '<img src="'.Yii::app()->request->baseUrl.'/images/icons/'.Icon::model()->findByAttributes(array('id' => $model->icon_id))->filename.'">' : '<span class="null">Not set</span>', 'type'=>'html'),
	),
)); ?>
</div>
</div>
<div class="buttons">
	<?php echo CHtml::link(CHtml::encode("Update"), array("update", 'id' => $model->id), array("class" => "small button")); ?>	
	<?php echo CHtml::link(CHtml::encode("Manage"), array("admin"), array("class" => "small button")); ?>	
</div>