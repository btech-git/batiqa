<div class="form">

    <?php
    $form = $this->beginWidget('CActiveForm', array(
        'id' => 'mass-availability-form',
        'htmlOptions' => array('class' => 'custom', 'name' => 'mass-availability-form'),
        'enableAjaxValidation' => true,
            /* 'clientOptions' => array(
              'validateOnSubmit' => true) */
    ));
    ?>    
    <?php //var_dump($hotel_room_type_package_ids); ?>

    <style>
        fieldset.mass { padding:20px 10px; height:160px;}
        fieldset.mass label { font-size:0.875em;}
        fieldset.dates { padding-top:35px;}
    </style>
    <div class="row">
        <div class="large-4 columns">
            <fieldset class="mass dates">
                <legend>Dates</legend>
                <div class="middle">
                    <div class="row">
                        <div class="large-5 columns">
                            <?php echo $form->labelEx($modelMass, 'date_from', array('style' => 'font-size:0.765625em; margin-top:5px;')); ?>
                        </div>
                        <div class="large-7 columns">
                            <?php
                            $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                                'model' => $modelMass,
                                'attribute' => 'date_from',
                                // additional javascript options for the date picker plugin
                                'options' => array(
                                    'showAnim' => 'fold',
                                    'dateFormat' => 'yy-mm-dd',
                                    'minDate' => '0',
                                ),
                            ));
                            ?>
                            <?php echo $form->error($modelMass, 'date_from'); ?>
                        </div>
                        <div class="large-5 columns">
                            <?php echo $form->labelEx($modelMass, 'date_to', array('style' => 'font-size:0.765625em; margin-top:5px;')); ?>
                        </div>
                        <div class="large-7 columns">
                            <?php
                            $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                                'model' => $modelMass,
                                'attribute' => 'date_to',
                                // additional javascript options for the date picker plugin
                                'options' => array(
                                    'showAnim' => 'fold',
                                    'dateFormat' => 'yy-mm-dd',
                                    'minDate' => '1',
                                ),
                            ));
                            ?>
                            <?php echo $form->error($modelMass, 'date_to'); ?>
                        </div>
                    </div>
                </div>
            </fieldset>      	
        </div>
        <div class="large-4 columns">
            <fieldset class="mass">
                <legend>Days of Week</legend>
                <div>
                    <div class="dayfilter">
                        <a href="" id="selectAll" class="active" onclick="return false;">Select All</a>
                        <span>|</span>
                        <a href="" id="selectNone" onclick="return false;">Select None</a>
                    </div>
                    <div class="days-filter">
                        <?php
                        echo $form->checkBoxList($modelMass, 'days', array('Mon' => 'Mon', 'Tue' => 'Tue', 'Wed' => 'Wed', 'Thu' => 'Thu', 'Fri' => 'Fri', 'Sat' => 'Sat', 'Sun' => 'Sun'), array(
                            'labelOptions' => array('style' => 'display:inline-block'), // add this code
                            'template' => '<label class="checkbox">{input}{label}</label>',
                            'separator' => ' '));
                        ?>
                        <?php echo $form->error($modelMass, 'days'); ?>
                    </div>

                </div>
            </fieldset>
        </div>
        <div class="large-4 columns">
            <fieldset class="mass">
                <div class="row">
                    <div class="large-12 columns">
                        <?php echo $form->labelEx($modelMass, 'hotel_room_type_package_id', array('style' => 'font-size:0.765625em')); ?>
                    </div>
                    <div class="field large-12 columns">
                        <?php echo $form->dropDownList($modelMass, 'hotel_room_type_package_id', CHtml::listData($hotelRoomTypePackageIds, 'id', 'package.name', 'hotelRoomType.roomType.name'), array('empty' => '-Select Room Type and Package-', 'class' => 'select2', 'style' => 'max-width:100%', 'data-customforms' => 'disabled', 'id' => 'packageselect1')); ?>
                        <?php echo $form->error($modelMass, 'hotel_room_type_package_id'); ?>
                    </div>
                    <div class="large-12 columns">
                        <?php echo $form->labelEx($modelMass, 'availability'); ?>
                    </div>
                    <div class="large-12 columns">
                        <?php echo $form->textField($modelMass, 'availability'); ?>
                        <?php echo $form->error($modelMass, 'availability'); ?>
                    </div>
                </div>
            </fieldset>
        </div>
    </div>



    <div class="field buttons">
        <?php echo CHtml::submitButton('Save', array('name' => 'mass_submit', 'class' => 'small button')); ?>
    </div>
    <?php $this->endWidget(); ?>

</div>

