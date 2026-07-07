<?php
$this->breadcrumbs=array(
	'User Accesses'=>array('index'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List UserAccess', 'url'=>array('index')),
	array('label'=>'Create UserAccess', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('user-access-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>
<div>
<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'user-access-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array( 
		'username',
		'name',
		array('header'=>'Roles','value'=>'($data->displayAllroles()=="administrator")?"Administrator":"Manager"'),
		//array('header'=>'Access', 'value'=>'$data->displayAllroles()'),
		/*'is_inactive',
		*/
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
</div>
<div class="buttons">
	<?php if (Yii::app()->getModule('buking')->isAdmin()) ?>
	<?php echo CHtml::link(CHtml::encode("Add"), array("create"), array("class" => "small button")); ?>	
</div>