<div class="form">

    <?php
    $form = $this->beginWidget('CActiveForm', array(
        'id' => 'hotel-form',
        'htmlOptions' => array('class' => 'custom'),
        'enableAjaxValidation' => false,
    ));
    ?>

    <?php echo $form->errorSummary($model); ?>

    <?php if ($this->action->id == 'updateVat'): ?>
        <div class="row">
            <div class="large-6 columns">
                <div class="field">
                    <h4><?php echo $form->labelEx($model, 'government_tax'); ?></h4>
                    <div class="large-3">
                        <div class="row collapse">
                            <div class="small-6 columns">
                                <?php echo $form->textField($model, 'government_tax', array('style' => '')); ?> 
                            </div>
                            <div class="small-6 columns">
                                <span class="postfix">%</span>
                            </div>
                        </div>
                    </div>
                    <?php echo $form->error($model, 'government_tax'); ?>
                </div>
                <div class="field">
                    <h4><?php echo $form->labelEx($model, 'service_charge'); ?></h4>
                    <div class="large-3">
                        <div class="row collapse">
                            <div class="small-6 columns">
                                <?php echo $form->textField($model, 'service_charge', array('style' => '')); ?>
                            </div>
                            <div class="small-6 columns">
                                <span class="postfix">%</span>
                            </div>
                        </div>
                    </div>
                    <?php echo $form->error($model, 'service_charge'); ?>
                </div>
            </div>
        </div>
        <div class="buttons">
            <?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Update', array("class" => "small button")); ?>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="large-6 columns">

                <?php if ($model->isNewRecord): ?>   
                    <div class="field">
                        <?php echo $form->labelEx($model, 'code'); ?>
                        <?php echo $form->textField($model, 'code', array('size' => 15, 'maxlength' => 15)); ?>
                        <?php echo $form->error($model, 'code'); ?>
                    </div>
                <?php endif; ?>

                <div class="field">
                    <?php echo $form->labelEx($model, 'name'); ?>
                    <?php echo $form->textField($model, 'name', array('size' => 50, 'maxlength' => 50)); ?>
                    <?php echo $form->error($model, 'name'); ?>
                </div>

                <div class="field" style="height:177px">
                    <?php echo $form->labelEx($model, 'description_eng'); ?>
                    <?php $this->widget('cleditor.ECLEditor', array('model' => $model, 'attribute' => 'description_eng', 'options' => array('width' => 600,
                            'height' => 160, 'controls' => 'bold italic underline strikethrough subscript superscript | font size color removeformat | bullets numbering | alignleft center alignright justify | undo redo | link unlink | cut copy paste pastetext | print source')));
                    ?>
    <?php echo $form->error($model, 'description_eng'); ?>
                </div>

                <!--<div class="field" style="height:177px">
                <?php echo $form->labelEx($model, 'description_ind'); ?>
                <?php $this->widget('cleditor.ECLEditor', array('model' => $model, 'attribute' => 'description_ind', 'options' => array('width' => 600,
                        'height' => 160, 'controls' => 'bold italic underline strikethrough subscript superscript | font size color removeformat | bullets numbering | alignleft center alignright justify | undo redo | link unlink | cut copy paste pastetext | print source')));
                ?>
    <?php echo $form->error($model, 'description_ind'); ?>
                </div>-->

                <div class="field">
                    <?php echo $form->labelEx($model, 'phone'); ?>
    <?php echo $form->textField($model, 'phone', array('size' => 25, 'maxlength' => 25)); ?>
    <?php echo $form->error($model, 'phone'); ?>
                </div>

                <div class="field">
                    <?php echo $form->labelEx($model, 'fax'); ?>
    <?php echo $form->textField($model, 'fax', array('size' => 25, 'maxlength' => 25)); ?>
    <?php echo $form->error($model, 'fax'); ?>
                </div>

                <div class="field">
                    <?php echo $form->labelEx($model, 'email'); ?>
    <?php echo $form->textField($model, 'email', array('size' => 60, 'maxlength' => 255)); ?>
    <?php echo $form->error($model, 'email'); ?>
                </div>

                <div class="field" style="height:177px">
                    <?php echo $form->labelEx($model, 'community'); ?>
                    <?php $this->widget('cleditor.ECLEditor', array('model' => $model, 'attribute' => 'community', 'options' => array('width' => 600,
                            'height' => 160, 'controls' => 'bold italic underline strikethrough subscript superscript | font size color removeformat | bullets numbering | alignleft center alignright justify | undo redo | link unlink | cut copy paste pastetext | print source')));
                    ?>
                    <?php echo $form->error($model, 'community'); ?>
                </div>
                <div class="field" style="height:177px">
                    <?php echo $form->labelEx($model, 'neighbourhood'); ?>
    <?php $this->widget('cleditor.ECLEditor', array('model' => $model, 'attribute' => 'neighbourhood', 'options' => array('width' => 600,
            'height' => 160, 'controls' => 'bold italic underline strikethrough subscript superscript | font size color removeformat | bullets numbering | alignleft center alignright justify | undo redo | link unlink | cut copy paste pastetext | print source')));
    ?>
    <?php echo $form->error($model, 'neighbourhood'); ?>
                </div>

            </div>
            <div class="large-6 columns">
                <div class="field">
    <?php echo $form->labelEx($model, 'address_1'); ?>
                    <?php echo $form->textField($model, 'address_1', array('size' => 60, 'maxlength' => 255)); ?>
                    <?php echo $form->error($model, 'address_1'); ?>
                </div>

                <div class="field">
    <?php echo $form->labelEx($model, 'address_2'); ?>
                <?php echo $form->textField($model, 'address_2', array('size' => 60, 'maxlength' => 255)); ?>
                <?php echo $form->error($model, 'address_2'); ?>
                </div>

                <!--<div class="field">
    <?php echo $form->labelEx($model, 'city'); ?>
                    <?php echo $form->textField($model, 'city', array('size' => 50, 'maxlength' => 50)); ?>
                    <?php echo $form->error($model, 'city'); ?>
                </div>-->

                <div class="field">
    <?php echo $form->labelEx($model, 'province_eng'); ?>
                <?php echo $form->textField($model, 'province_eng', array('size' => 50, 'maxlength' => 50)); ?>
                <?php echo $form->error($model, 'province_eng'); ?>
                </div>

                <!--<div class="field">
    <?php echo $form->labelEx($model, 'province_ind'); ?>
                    <?php echo $form->textField($model, 'province_ind', array('size' => 50, 'maxlength' => 50)); ?>
                    <?php echo $form->error($model, 'province_ind'); ?>
                </div>-->

                <div class="field">
    <?php echo $form->labelEx($model, 'area_eng'); ?>
                <?php echo $form->dropDownList($model, 'area_eng', array('Java' => 'Java', 'Sumatera' => 'Sumatera')); ?>
                <?php echo $form->error($model, 'area_eng'); ?>
                </div>

                <!--<div class="field">
    <?php echo $form->labelEx($model, 'area_ind'); ?>
                    <?php echo $form->dropDownList($model, 'area_ind', array('Jawa' => 'Jawa', 'Sumatera' => 'Sumatera')); ?>
                    <?php echo $form->error($model, 'area_ind'); ?>
                </div>-->

                <div class="field">
    <?php echo $form->labelEx($model, 'zip_code'); ?>
                    <?php echo $form->textField($model, 'zip_code', array('size' => 10, 'maxlength' => 10)); ?>
                    <?php echo $form->error($model, 'zip_code'); ?>
                </div>

                <div class="field">
    <?php echo $form->labelEx($model, 'country_id'); ?>
                    <?php echo $form->dropDownList($model, 'country_id', array(CHtml::listData(Country::model()->findAll(), 'id', 'name'))); ?>
                    <?php echo $form->error($model, 'country_id'); ?>
                </div>

                <div class="field" style="height:417px">
    <?php echo $form->labelEx($model, 'google_map'); ?>
    <?php $this->widget('cleditor.ECLEditor', array('model' => $model, 'attribute' => 'google_map', 'options' => array('width' => 600,
            'height' => 160, 'controls' => 'source')));
    ?>
                <?php echo $form->error($model, 'google_map'); ?>
                </div>	

                <!--<div class="row">
                <?php /* echo $form->labelEx($model,'government_tax'); ?>
                  <?php echo $form->textField($model,'government_tax'); ?>
                  <?php echo $form->error($model,'government_tax'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'service_charge'); ?>
                  <?php echo $form->textField($model,'service_charge'); ?>
                  <?php echo $form->error($model,'service_charge'); */ ?>
                </div>-->

                <!--<div class="row">
                <?php /* echo $form->labelEx($model,'start_price'); ?>
                  <?php echo $form->textField($model,'start_price'); ?>
                  <?php echo $form->error($model,'start_price'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'latitude'); ?>
                  <?php echo $form->textField($model,'latitude'); ?>
                  <?php echo $form->error($model,'latitude'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'longitude'); ?>
                  <?php echo $form->textField($model,'longitude'); ?>
                  <?php echo $form->error($model,'longitude'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'airport_name_eng'); ?>
                  <?php echo $form->textField($model,'airport_name_eng',array('size'=>60,'maxlength'=>100)); ?>
                  <?php echo $form->error($model,'airport_name_eng'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'airport_name_ind'); ?>
                  <?php echo $form->textField($model,'airport_name_ind',array('size'=>60,'maxlength'=>100)); ?>
                  <?php echo $form->error($model,'airport_name_ind'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'airport_direction_eng'); ?>
                  <?php echo $form->textArea($model,'airport_direction_eng',array('rows'=>6, 'cols'=>50)); ?>
                  <?php echo $form->error($model,'airport_direction_eng'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'airport_direction_ind'); ?>
                  <?php echo $form->textArea($model,'airport_direction_ind',array('rows'=>6, 'cols'=>50)); ?>
                  <?php echo $form->error($model,'airport_direction_ind'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'train_station_name'); ?>
                  <?php echo $form->textField($model,'train_station_name',array('size'=>50,'maxlength'=>50)); ?>
                  <?php echo $form->error($model,'train_station_name'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'train_station_direction_eng'); ?>
                  <?php echo $form->textArea($model,'train_station_direction_eng',array('rows'=>6, 'cols'=>50)); ?>
                  <?php echo $form->error($model,'train_station_direction_eng'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'train_station_direction_ind'); ?>
                  <?php echo $form->textArea($model,'train_station_direction_ind',array('rows'=>6, 'cols'=>50)); ?>
                  <?php echo $form->error($model,'train_station_direction_ind'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'tj_shelter_name'); ?>
                  <?php echo $form->textField($model,'tj_shelter_name',array('size'=>50,'maxlength'=>50)); ?>
                  <?php echo $form->error($model,'tj_shelter_name'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'tj_shelter_direction_eng'); ?>
                  <?php echo $form->textArea($model,'tj_shelter_direction_eng',array('rows'=>6, 'cols'=>50)); ?>
                  <?php echo $form->error($model,'tj_shelter_direction_eng'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'tj_shelter_direction_ind'); ?>
                  <?php echo $form->textArea($model,'tj_shelter_direction_ind',array('rows'=>6, 'cols'=>50)); ?>
                  <?php echo $form->error($model,'tj_shelter_direction_ind'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'opening_eng'); ?>
                  <?php echo $form->textField($model,'opening_eng',array('size'=>50,'maxlength'=>50)); ?>
                  <?php echo $form->error($model,'opening_eng'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'opening_ind'); ?>
                  <?php echo $form->textField($model,'opening_ind',array('size'=>50,'maxlength'=>50)); ?>
                  <?php echo $form->error($model,'opening_ind'); ?>
                  </div>

                  <div class="row">
                  <?php echo $form->labelEx($model,'is_inactive'); ?>
                  <?php echo $form->textField($model,'is_inactive'); ?>
                  <?php echo $form->error($model,'is_inactive'); */ ?>
                </div>-->
            </div>
        </div>
    </div>


    <div class="buttons">
    <?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array("class" => "small button")); ?>
    <?php echo CHtml::link(CHtml::encode("Cancel"), array("view", 'id' => $model->id), array("class" => "small button")); ?>	
    </div>
<?php endif; ?>
<?php $this->endWidget(); ?>

</div><!-- form -->