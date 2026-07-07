<?php
$this->breadcrumbs=array(
	'Hotels'=>array('index'),
	$model->name=>array('view','id'=>$model->id),
	'Update',
);

$this->menu=array(
	array('label'=>'View Hotel', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage Hotel', 'url'=>array('admin'), 'visible' => Yii::app()->getModule('buking')->isAdmin()),
);
?>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>