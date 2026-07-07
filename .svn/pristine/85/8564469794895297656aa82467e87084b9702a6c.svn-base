<?php
$this->breadcrumbs = array(
	'Promos' => array('index'),
	'Manage',
);

$this->menu = array(
	array('label' => 'List Promo', 'url' => array('index')),
	array('label' => 'Create Promo', 'url' => array('create')),
);

?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
	'id' => 'promo-grid',
	'dataProvider' => $model->search(),
	'filter' => $model,
	'columns' => array(
		'code',
		'description',
		'valid_from',
		'valid_to',
		array('name'=>'discount', 'value'=>'CHtml::encode($data->discount . "%")'),
		/*
		  'is_inactive',
		 */
		array(
			'class' => 'CButtonColumn',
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
));
?>
<div class="buttons">
	<?php echo CHtml::link(CHtml::encode("Add"), array("create"), array("class" => "small button")); ?>	
</div>