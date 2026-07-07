<?php
$this->breadcrumbs=array(
	'Amenities'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List Amenity', 'url'=>array('index')),
	array('label'=>'Create Amenity', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('amenity-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'amenity-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		array('name'=>'amenity.name','value'=>'$data->amenity->name', 'filter' => CHtml::activeTextField($model, 'name'),),
		array('header'=>'Room Type','name'=>'hotel_room_type_id','value'=>'$data->hotelRoomType->roomType->name', 'filter' =>CHtml::listData(HotelRoomType::model()->findAllByAttributes(array('hotel_id'=>(isset(Yii::app()->session['hotel']))?Yii::app()->session['hotel']:Yii::app()->session['hotel_admin_id'],'is_inactive'=>0)), 'id', 'roomType.name')),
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
					'url'=>'Yii::app()->createUrl("buking/amenity/update",array("id"=>$data->amenity_id))',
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
