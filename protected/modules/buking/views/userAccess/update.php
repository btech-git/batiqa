<?php
$this->breadcrumbs=array(
	'User Accesses'=>array('index'),
	$model->name=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List UserAccess', 'url'=>array('index')),
	array('label'=>'Create UserAccess', 'url'=>array('create')),
	array('label'=>'View UserAccess', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage UserAccess', 'url'=>array('admin')),
);
?>

<?php echo $this->renderPartial('_form', array('model'=>$model, 'counter'=>0)); ?>