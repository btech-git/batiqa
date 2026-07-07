<?php
/* @var $this AdminController */
/* @var $model Hotel */

$this->breadcrumbs=array(
	'Hotels'=>array('index'),
	$model->HotelName,
);

$this->menu=array(
	array('label'=>'List Hotel', 'url'=>array('index')),
	array('label'=>'Create Hotel', 'url'=>array('create')),
	array('label'=>'Update Hotel', 'url'=>array('update', 'id'=>$model->HotelCode)),
	array('label'=>'Delete Hotel', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->HotelCode),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Hotel', 'url'=>array('admin')),
);
?>

<h1>View Hotel #<?php echo $model->HotelName; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		//'HotelCode',
		'HotelName',
		/*'HotelOpening',
		'HotelPublish',
		'HotelArea',
		'NumberOfRooms',
		'NumberOfMeetingRooms',
		'HotelURL',
		'HotelImages',*/
		'Address1',
		'Address2',
		'Province',
		/*'Tel',
		'Fax',
		'Price',
		'Lat',
		'Long',
		'SuperiorRoom',
		'ApartmentRoom',
		'GuestRoom',
		'HollywoodTwin',
		'SuperiorKing',
		'Apartment',
		'HollywoodTwinDesc',
		'SuperiorKingDesc',
		'ApartmentDesc',
		'AirportName',
		'TrainStationName',
		'BuswayName',
		'AirportDrivingDirection',
		'TrainDrivingDirection',
		'BuswayDrivingDirection',
		'Facilities',
		'Description',
		'HotelGallery',
		'Breakfast',
		'Reception',
		'Wifi',
		'Dinning',
		'BusinessCenter',
		'MeetingRoom',
		'Bed',
		'SwimmingPool',
		'Massage',*/
	),
)); ?>
