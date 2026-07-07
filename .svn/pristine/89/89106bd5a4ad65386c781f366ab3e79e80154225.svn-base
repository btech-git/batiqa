<?php
/*$this->breadcrumbs = array(
	'Hotels' => array('index'),
	$model->name,
);*/

$this->menu = array(
	array('label' => 'Update Hotel', 'url' => array('update', 'id' => $model->id)),
	array('label' => 'Manage Hotel', 'url' => array('admin'), 'visible' => Yii::app()->getModule('buking')->isAdmin()),
);
?>
<?php if ($this->action->id == 'viewVat'): ?>
<div class="row">
<div class="large-6 columns">
	<?php
	$this->widget('zii.widgets.CDetailView', array(
		'data' => $model,
		'attributes' => array(
			'government_tax',
			'service_charge',
		),
	));
	?>
</div>
</div>
<div class="buttons">
	<?php echo CHtml::link(CHtml::encode("Update"), array("updateVat", 'id' => $model->id), array("class" => "small button")); ?>	
</div>
<?php else: ?>
<div class="row">
<div class="large-6 columns">
	<?php
	$this->widget('zii.widgets.CDetailView', array(
		'data' => $model,
		'attributes' => array(
			'name',
			'description_eng',
			//'description_ind',
			'phone',
			'fax',
			'email',
			array('name'=>'community', 'type'=>'raw'),
		),
	));
	?>
</div>
<div class="large-6 columns">
	<?php
	$this->widget('zii.widgets.CDetailView', array(
		'data' => $model,
		'attributes' => array(
			'address_1',
			'address_2',
			//'city',
			'province_eng',
			//'province_ind',
			'area_eng',
			//'area_ind',
			'zip_code',
			array('label'=>'Country', 'value'=>Country::model()->findByPk($model->country_id)->name),
			'google_map',
			'neighbourhood',
		)
	));
	?>
</div>

</div>
<div class="buttons">
	<?php echo CHtml::link(CHtml::encode("Update"), array("update", 'id' => $model->id), array("class" => "small button")); ?>	
</div>
<?php endif; ?>
