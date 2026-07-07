<div class="search_filter form">
<?php $form=$this->beginWidget('CActiveForm', array(
    'id'=>'page-form',
	 'htmlOptions'=>array('class'=>'custom'),
    'enableAjaxValidation'=>true,
)); ?>
<?php if(in_array($model->task, array('date', 'checkin', 'checkout'))) : ?>
<div class="book_date">
<label style="display:inline-block;" for="from_date">Date From</label>
<?php
$this->widget('zii.widgets.jui.CJuiDatePicker', array(
	'id'=>'from_date',
    'name'=>'from_date',  // name of post parameter
    'value'=>(isset(Yii::app()->request->cookies['from_date']->value) ? Yii::app()->request->cookies['from_date']->value : '' ),  // value comes from cookie after submittion
     'options'=>array(
        'showAnim'=>'fold',
        'dateFormat'=>'yy-mm-dd',
    ),
	 'htmlOptions'=>array('style'=>'width:120px; margin:0 15px 0 5px; display:inline-block'),
));
?>
<label style="display:inline-block;" for="to_date">Date To</label>
<?php
$this->widget('zii.widgets.jui.CJuiDatePicker', array(
	'id'=>'to_date',
    'name'=>'to_date',
    'value'=>(isset(Yii::app()->request->cookies['to_date']->value) ? Yii::app()->request->cookies['to_date']->value : ''),
     'options'=>array(
        'showAnim'=>'fold',
        'dateFormat'=>'yy-mm-dd', 
    ),
	 'htmlOptions'=>array('style'=>'width:120px; margin:0 20px 0 5px; display:inline-block'),
));
?>

<?php else : ?>
<div class="book_id">
<label style="display:inline-block;" for="search_by"><?php if($model->task == "guest") echo "Guest Name"; else if ($model->task == "member") echo "Member ID"; else if($model->task == "id") echo "Booking ID";?></label>
<?php
	echo CHtml::activeTextField($model, 'search_by', array('style'=>'display:inline-block; width:120px; margin:0 15px 0 5px;'));
?>

<?php endif;?>
<?php echo CHtml::activeHiddenField($model,'filter', array('value'=>$model->task)); ?>
<?php echo CHtml::submitButton('Search', array('class'=>'small button')); ?>
</div>
<?php $this->endWidget(); ?>
</div><!-- search-form -->