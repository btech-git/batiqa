<?php
$this->breadcrumbs=array(
	'Packages'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List Package', 'url'=>array('index')),
	array('label'=>'Create Package', 'url'=>array('create')),
);

?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'package-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		array('name'=>'package.code','value'=>'$data->package->code', 'filter' => CHtml::activeTextField($model, 'code'),),
		array('name'=>'package.name','value'=>'$data->package->name', 'filter' => CHtml::activeTextField($model, 'name'),),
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
					'url'=>'Yii::app()->createUrl("buking/package/update",array("id"=>$data->package_id))',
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