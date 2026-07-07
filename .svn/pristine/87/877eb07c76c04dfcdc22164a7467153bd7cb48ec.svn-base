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
$('#page-form').submit(function(){
	$.fn.yiiGridView.update('reservation-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<?php echo $this->renderPartial('_search', array('model'=>$model)); ?>

<style>
	.report_table .grid-view table.items { border-collapse:collapse;}
	.report_table .grid-view table.items th { background:#999; border-color:#999 #999 #fff; }
	.report_table .grid-view table.items th a { font-size:12px; padding:10px 8px; color:#efefef; line-height:1;}
	.report_table .grid-view table.items th a:hover { color:#fff;}
	.report_table .grid-view table.items th a.asc, .report_table .grid-view table.items th a.desc { padding-left:1px;}
	.report_table .grid-view table.items td { background:#fff;}
	.report_table .grid-view table.items tr:nth-child(2n+2) td { background:#f7f7f7;}
</style>

<div class="report_table">
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'reservation-grid',
	'dataProvider'=>$model->search(),
	//'filter'=>$model,
	'columns'=>array(
		//'id',
		//array('name'=>'code', 'value'=>$model->code),
		array('name'=>'user_id', 'htmlOptions'=>array('class'=>'text-center')),
		array('name'=>'guest_name', 'value'=>'$data->guest->first_name ." ".$data->guest->last_name'),	
		array('name'=>'date_from', 'value'=>'Yii::app()->dateFormatter->format("dd/MM/y",strtotime($data->date_from))','htmlOptions'=>array('class'=>'text-center')),
		array('name'=>'date_to', 'value'=>'Yii::app()->dateFormatter->format("dd/MM/y",strtotime($data->date_to))', 'htmlOptions'=>array('class'=>'text-center')),	
		array('name'=>'book_date', 'value'=>'Yii::app()->dateFormatter->format("dd/MM/y",strtotime($data->book_date))','htmlOptions'=>array('class'=>'text-center')),
		array('name'=>'code', 'htmlOptions'=>array('class'=>'text-center')),	
		//'guest.first_name',		
		array('name'=>'hotel_room_type_id', 'value'=>'$data->roomType->code', 'htmlOptions'=>array('class'=>'text-center')),
		array('name'=>'room_quantity', 'htmlOptions'=>array('class'=>'text-center')),
		array('name'=>'adult', 'htmlOptions'=>array('class'=>'text-center')),
		array('name'=>'child', 'htmlOptions'=>array('class'=>'text-center')),
		array('name'=>'total_revenue', 'htmlOptions'=>array('class'=>'text-right')),
	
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
</div>