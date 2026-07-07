<?php
$this->breadcrumbs=array(
	'Hotel Images'=>array('index'),
	$model->id=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'List HotelImage', 'url'=>array('index')),
	array('label'=>'Create HotelImage', 'url'=>array('create')),
	array('label'=>'View HotelImage', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage HotelImage', 'url'=>array('admin')),
);
?>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>