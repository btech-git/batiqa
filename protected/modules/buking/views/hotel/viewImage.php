<?php
$this->breadcrumbs = array(
	'Hotels' => array('index'),
	$model->name,
);

$this->menu = array(
	array('label' => 'Update Hotel Images', 'url' => array('updateImage', 'id' => $model->id)),
);
?>

<h1>View Hotel #<?php echo $model->code; ?></h1>

<div class="small-6 columns">
	<?php
	$this->widget('bootstrap.widgets.TbDetailView', array(
		'data' => $model,
		'attributes' => array(
			'image',
		),
	));
	?>    
</div>

<div class="small-6 columns">
	<?php
	$this->widget('bootstrap.widgets.TbDetailView', array(
		'data' => $model,
		'attributes' => array(
			'thumb_1',
			'thumb_2',
			'thumb_3',
			'thumb_4',
			'thumb_5',
			'thumb_6',
			'thumb_7',
			'thumb_8',
			'thumb_9',
		),
	));
	?>
</div>
