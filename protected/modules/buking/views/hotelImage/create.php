<?php
$this->breadcrumbs=array(
	'Hotel Images'=>array('index'),
	'Create',
);

$this->menu=array(
	array('label'=>'List HotelImage', 'url'=>array('index')),
	array('label'=>'Manage HotelImage', 'url'=>array('admin')),
);
?>

<?php echo $this->renderPartial('_form', array(
					'model'=>$model,
					'hotel_images_number' => $hotel_images_number,
					'max_allowed_number' => $max_allowed_number,
					'remaining_allowed_number' => $remaining_allowed_number)); ?>