<div class="row">
<div class="large-12 columns">
<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'username',
		'password',
		'salt',
		'name',
		'roles.inventoryUpdate',
		'roles.reportView',
		'roles.settingAdd',
		'roles.settingUpdate',
		'roles.settingDelete',
		'roles.userAdd',
		'roles.userUpdate',
		'roles.userDelete',		
	),
)); ?>
</div>
</div>
<div class="buttons">
	<?php echo CHtml::link(CHtml::encode("Update"), array("update", 'id' => $model->id), array("class" => "small button")); ?>	
</div>