<?php
$this->breadcrumbs=array(
	'Facilities',
);

$this->menu=array(
	array('label'=>'Create Facility', 'url'=>array('create')),
	array('label'=>'Manage Facility', 'url'=>array('admin')),
);
?>

<h1>Facilities</h1>

<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
)); ?>
