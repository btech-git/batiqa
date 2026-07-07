<?php
$this->breadcrumbs=array(
	'Extras'=>array('index'),
	'Create',
);

$this->menu=array(
	array('label'=>'List Extra', 'url'=>array('index')),
	array('label'=>'Manage Extra', 'url'=>array('admin')),
);
?>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>