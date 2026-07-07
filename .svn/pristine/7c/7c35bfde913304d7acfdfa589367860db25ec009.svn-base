<?php
$this->breadcrumbs=array(
	'Letters'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List Letter', 'url'=>array('index')),
	array('label'=>'Create Letter', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('letter-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'letter-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'id',
		'hotel_id',
		'sender_name',
		'reservation_email',
		'subject_email',
		'body_email',
		/*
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
