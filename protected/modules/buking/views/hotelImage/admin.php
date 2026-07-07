<?php
$this->breadcrumbs=array(
	'Hotel Images'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List HotelImage', 'url'=>array('index')),
	array('label'=>'Create HotelImage', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('hotel-image-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'hotel-image-grid',
	'dataProvider'=>$model->search(),
	//'filter'=>$model,
	'columns'=>array(
		array('header'=>'Image', 'type'=>'raw', 'value'=>'CHtml::image(Yii::app()->baseUrl."/images/hotels/".$data->filename."?".time(),"",array("style"=>"width:30%"))'),
		array('name'=>'is_primary_image', 'type'=>'raw', 'htmlOptions'=>array('class'=>'text-center'), 'value'=>'($data->is_primary_image==1) ? CHtml::image(Yii::app()->request->baseUrl."/images/icons/icon-checked.png") : ""'),
		array(
			'class'=>'CButtonColumn',
			'template'=>'{update}{delete}',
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

<div class="buttons">
	<?php echo CHtml::link(CHtml::encode("Add"), array("create"), array("class" => "small button")); ?>	
</div>

