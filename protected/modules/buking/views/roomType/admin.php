<?php
$this->breadcrumbs=array(
	'Room Types'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List RoomType', 'url'=>array('index')),
	array('label'=>'Create RoomType', 'url'=>array('create')),
);

?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'room-type-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'code',
		'name',
		array('name'=>'description','type'=>'raw'),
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
