<?php
$this->breadcrumbs=array(
	'Reservations'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List Reservation', 'url'=>array('index')),
	array('label'=>'Create Reservation', 'url'=>array('create')),
	array('label'=>'Update Reservation', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Reservation', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Reservation', 'url'=>array('admin')),
);
?>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'code',
		'book_date',
		'hotel_room_type_id',
		'room_quantity',
		'package_id',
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
	),
)); ?>

<div class="buttons">
	<?php echo CHtml::link(CHtml::encode("Update"), array("update", 'id' => $model->id), array("class" => "small button")); ?>	
	<?php echo CHtml::link(CHtml::encode("Manage"), array("admin"), array("class" => "small button")); ?>	
</div>
