<?php
$this->breadcrumbs=array(
	'Amenities'=>array('index'),
	$model->name=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List Amenity', 'url'=>array('index')),
	array('label'=>'Create Amenity', 'url'=>array('create')),
	array('label'=>'View Amenity', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Amenity', 'url'=>array('admin')),
);
?>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>