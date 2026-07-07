<?php
$this->breadcrumbs=array(
	'Amenities'=>array('index'),
	'Create',
);

$this->menu=array(
	array('label'=>'List Amenity', 'url'=>array('index')),
	array('label'=>'Manage Amenity', 'url'=>array('admin')),
);
?>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>