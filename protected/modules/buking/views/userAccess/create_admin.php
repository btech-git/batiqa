<?php
$this->breadcrumbs=array(
	'User Accesses'=>array('index'),
	'Create',
);

$this->menu=array(
	array('label'=>'List UserAccess', 'url'=>array('index')),
	array('label'=>'Manage UserAccess', 'url'=>array('admin')),
);
?>

<?php echo $this->renderPartial('_form_admin', array('model'=>$model, 'counter'=>0)); ?>