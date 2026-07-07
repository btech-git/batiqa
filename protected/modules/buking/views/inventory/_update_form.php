<div class="form">

    <?php
    $form = $this->beginWidget('CActiveForm', array(
        'id' => 'inventory-update-form',
		  'htmlOptions'=>array('class'=>'custom'),
        'enableAjaxValidation' => true,
    ));
    ?>    
   
    <?php echo $form->errorSummary($model); ?>
	
	<div class="row">
   
   <div class="large-6 columns">
    
    <div class="field">
        <?php echo $form->labelEx($model, 'hotel_room_type_package_id'); ?>
        <?php echo $form->dropDownList($model, 'hotel_room_type_package_id', CHtml::listData($hotelRoomTypePackageIds, 'id', 'package.name', 'hotelRoomType.roomType.name'), array('empty'=>'-- Select Room Type and Package --', 'class'=>'select2', 'data-customforms'=>'disabled')); ?>
        <?php echo $form->error($model, 'hotel_room_type_package_id'); ?>
    </div>
    
      <?php if ($this->action->id == 'updateAvailability'): ?>
        <div class="field">
            <?php echo $form->labelEx($model, 'availability'); ?>
            <?php echo $form->textField($model, 'availability'); ?>
            <?php echo $form->error($model, 'availability'); ?>
        </div>

    <?php else: ?>

        <div class="field">
            <?php echo $form->labelEx($model, 'rate'); ?>
            <?php echo $form->textField($model, 'rate'); ?>
            <?php echo $form->error($model, 'rate'); ?>
        </div>

    <?php endif; ?>
    
    </div>
   
   <div class="large-6 columns">
	   

    <div class="field">
        <?php echo $form->labelEx($model, 'date_from'); ?>
        <?php
        $this->widget('zii.widgets.jui.CJuiDatePicker', array(
            'attribute' => 'date_from',
            'model' => $model,
            'options' => array(
                'dateFormat' => 'yy-mm-dd',
                'changeMonth' => 'true',
                'changeYear' => 'true',
            ),
            'htmlOptions' => array(
            ),
        ));
        ?>
        <?php echo $form->error($model, 'date_from'); ?>
    </div>
    <?php echo date($model->date_from); ?>
    <div class="field">
        <?php echo $form->labelEx($model, 'date_to'); ?>
        <?php
        $this->widget('zii.widgets.jui.CJuiDatePicker', array(
            'attribute' => 'date_to',
            'model' => $model,
            'options' => array(
                'dateFormat' => 'yy-mm-dd',
                'changeMonth' => 'true',
                'changeYear' => 'true',
            ),
            'htmlOptions' => array(
            ),
        ));
        ?>
        <?php echo $form->error($model, 'date_to'); ?>
    </div>

  
    
    </div>
    
    </div>

    <div class="field buttons">
        <?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array('name' => 'Submit', 'class'=>'small button')); ?>
    </div>

    <?php $this->endWidget(); ?>

</div><!-- form -->