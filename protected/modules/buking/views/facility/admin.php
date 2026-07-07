<?php
$this->breadcrumbs=array(
	'Facilities'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'Create Facility', 'url'=>array('create')),
);

?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'facility-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
                'name',
		array('name'=>'description', 'type'=>'raw'),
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
<div class="field buttons">
	<?php echo CHtml::link(CHtml::encode("Add"), array("create"), array("class" => "small button")); ?>	
</div>
