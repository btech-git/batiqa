<?php
$this->breadcrumbs=array(
	'Reservations'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List Reservation', 'url'=>array('index')),
	array('label'=>'Create Reservation', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('reservation-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<div class="search-form">
<?php $this->renderPartial('_search',array(
	'model'=>$model,
)); ?>
</div><!-- search-form -->

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'reservation-grid',
	'dataProvider'=>$model->search(),
	//'filter'=>$model,
	'columns'=>array(
		//'id',
		//array('name'=>'code', 'value'=>$model->code),
		'book_date',
		'code',
		'user_id',
		//'guest.first_name',
		array('name'=>'guest_name', 'value'=>'$data->guest->first_name ." ".$data->guest->last_name'),		
		'date_from',
		'date_to',		
		'hotel_room_type_id',
		'room_quantity',
		'adult',
		'child',
		'total_revenue',
		//'package_id',
		/*
		'date_from',
		'date_to',
		'night',
		'promo_id',
		'adult',
		'child',
		'total_revenue',
		'total_point_used',
		'user_id',
		'guest_id',
		'cc_type',
		'cc_number',
		'cc_ccv',
		'cc_expired_date',
		'cc_holder_name',
		'cc_holder_address',
		'cc_holder_email',
		'cc_holder_phone',
		'description',
		'is_confirmed',
		'is_inactive',
		*/
		
	),
)); ?>
