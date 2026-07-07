<?php
$this->breadcrumbs=array(
	'Hotels'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List Hotel', 'url'=>array('index')),
	array('label'=>'Create Hotel', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('hotel-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'hotel-grid',
	'dataProvider'=>$model->search(),
	'template'=>"{items}",
	'filter'=>$model,
	'columns'=>array(
		'id',
		'code',
		'name',
		'description_eng',
		'description_ind',
		'phone',
		/*
		'fax',
		'email',
		'community',
		'address_1',
		'address_2',
		'city',
		'province_eng',
		'province_ind',
		'area_eng',
		'area_ind',
		'zip_code',
		'country_id',
		'google_map',
		'neighbourhood',
		'government_tax',
		'service_charge',
		'start_price',
		'latitude',
		'longitude',
		'airport_name_eng',
		'airport_name_ind',
		'airport_direction_eng',
		'airport_direction_ind',
		'train_station_name',
		'train_station_direction_eng',
		'train_station_direction_ind',
		'tj_shelter_name',
		'tj_shelter_direction_eng',
		'tj_shelter_direction_ind',
		'opening_eng',
		'opening_ind',
		'is_inactive',
		*/
		array(
			'class'=>'CButtonColumn',
			'buttons'=>array
			(
				'view' => array
				(					
					'imageUrl'=>Yii::app()->request->baseUrl.'/images/icons/view.png',
				),
				'update' => array
				(					
					'imageUrl'=>Yii::app()->request->baseUrl.'/images/icons/update.png',
				),
				'delete' => array
				(					
					'imageUrl'=>Yii::app()->request->baseUrl.'/images/icons/delete.png',
				),
			),
		),
	),
)); ?>