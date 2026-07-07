<?php
$this->breadcrumbs=array(
	'Icons'=>array('index'),
	$model->id=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List Icon', 'url'=>array('index')),
	array('label'=>'Create Icon', 'url'=>array('create')),
	array('label'=>'View Icon', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Icon', 'url'=>array('admin')),
);
?>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>