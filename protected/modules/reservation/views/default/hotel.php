<?php
/* @var $this DefaultController */

$this->breadcrumbs=array(
	$this->module->id,
);
?>
<h1><?php echo $this->uniqueId . '/' . $this->action->id; ?></h1>

<div style="float:left">
	
<?php echo CHtml::beginForm(array('room'), 'get'); ?>
	
	<div class="row">
		<?php echo CHtml::dropDownList('HotelSearch', '', CHtml::listData(Hotel::model()->findAll(), 'id', 'name')); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::dropDownList('RoomQuantity', '', array('1'=>'1', '2'=>'2', '3'=>'3', '4'=>'4', '5'=>'5')); ?>
	</div>
	
	<div class="row buttons">
		<?php echo CHtml::submitButton('Search'); ?>
	</div>
	
<?php echo CHtml::endForm(); ?>
	
</div>

<div style="width: 200px; margin-left: 400px">
        <?php $this->widget('zii.widgets.CListView', array(
                'dataProvider'=>$dataProvider,
                'itemView'=>'_view',
                'pagerCssClass'=>'pager clear',
//                'sortableAttributes'=>array(
//                        'name',
//                        'price',
//                ),
        )); ?>
</div>

<div style="clear: both"></div>