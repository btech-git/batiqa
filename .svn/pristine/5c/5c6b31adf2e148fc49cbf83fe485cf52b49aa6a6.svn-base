<?php
$this->breadcrumbs=array(
	'Room Type Images'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List RoomTypeImage', 'url'=>array('index')),
	array('label'=>'Create RoomTypeImage', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('room-type-image-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'room-type-image-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'id',
		'room_type_id',
		'extension',
		'is_primary_image',
		'is_inactive',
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
