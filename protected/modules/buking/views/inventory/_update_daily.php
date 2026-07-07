<div class="form">
    <?php
    $form = $this->beginWidget('CActiveForm', array(
        'id' => 'daily-availability-form',
        // 'name'=> 'daily-inventory-form',
        'htmlOptions' => array('class' => 'custom', 'name' => 'daily-availability-form'),
        'enableAjaxValidation' => true,
    ));
    ?>

    <table class="compact">
        <div class="loading"><img src="<?php echo Yii::app()->baseUrl . "/images/loading.gif"; ?>" alt="Loading"></div>
        <tr class="headercalendar">
        <div></div>
        <td style="text-align:center;" class="header"> 
            <i class="icon-double-angle-left sbutton" id="previousweeksinventory"></i> 
            <i class="icon-angle-left sbutton" id="previousdateinventory"></i>   
            <?php
            $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'model' => $modelDaily,
                'attribute' => 'date_on',
                'options' => array(
                    'showAnim' => 'fold',
                    'dateFormat' => 'yy-mm-dd',
                //'onSelect' => 'js: populateList'
                ),
                'htmlOptions' => array(
                    'style' => 'height:25px;',
						  'class' => 'no-calendar',
                    'value' => date('Y-m-d'),
                ),
            ));
            ?>
            <?php echo $form->error($modelDaily, 'date_on'); ?>
            <i class="icon-angle-right sbutton" id="nextdateinventory"></i>
            <i class="icon-double-angle-right sbutton" id="nextweeksinventory"></i>
        </td>

        <?php
        $dateinit = date("Y-m-d");
        $dateend = date("Y-m-d", strtotime("+13 days", strtotime($dateinit)));

        while (strtotime($dateinit) <= strtotime($dateend)) {
            $headerday = date("Y", strtotime($dateinit)) . "-" . date("m", strtotime($dateinit)) . "-" . date("d", strtotime($dateinit));

            echo "<td align='center' class='headerday'><div class='hday'>" . substr(date("D", strtotime($headerday)), 0, 3) . "</div><div class='hdate'>" . date("d", strtotime($headerday)) . "</div><div class='hmonth'>" . date("M", strtotime($dateinit)) . "</div></td>";

            $dateinit = date("Y-m-d", strtotime("+1 day", strtotime($dateinit)));
        }
        ?>
        </tr> 
        <tr class="calendarcontents" id="calendarsuite">
            <td class="header2"><?php echo $form->dropDownList($modelDaily, 'hotel_room_type_package_id', CHtml::listData($hotelRoomTypePackageIds, 'id', 'package.name', 'hotelRoomType.roomType.name'), array('empty' => '-- Select Room Type and Package --', 'class' => 'select2', 'data-customforms' => 'disabled', 'id'=>'packageselect2')); ?></td>
            <?php echo $form->error($modelDaily, 'hotel_room_type_package_id');?>
                <?php
            $dateinit = date("Y-m-d");
            $dateend = date("Y-m-d", strtotime("+13 days", strtotime($dateinit)));

            while (strtotime($dateinit) <= strtotime($dateend)) {
                $headerdays = date("Y", strtotime($dateinit)) . "-" . date("m", strtotime($dateinit)) . "-" . date("d", strtotime($dateinit));

                $data_inventories = Inventory::model()->findByAttributes(array(
                    'hotel_room_type_package_id' => $modelDaily->hotel_room_type_package_id,
                    'date_on' => $dateinit,
                    'is_inactive' => 0
                ));
                if ($data_inventories['availability'] === null)
                    $data_inventories['availability'] = 0;

                echo "<td align='center'>" . $form->textField($modelDaily, "availability[{$dateinit}]", array('size' => 5, 'maxlength' => 3, 'value' => $data_inventories['availability'], 'class' => 'suitecontents', 'style' => 'text-align:center;', 'onkeypress' => 'return isNumberKey(event)')) . "</td>";

                $dateinit = date("Y-m-d", strtotime("+1 day", strtotime($dateinit)));
            }
            ?>
        </tr>
         <div class="field buttons">
            <?php echo CHtml::submitButton('Save', array('name' => 'daily_submit', 'class' => 'small button')); ?>
        </div>

        <?php
        /*$packages = array();
        $packages['test'][0] = 1;
        $packages['test'][1] = 2;
        $packages['test'][2] = 3;

        $i = 0;
        var_dump($packages['test']);
        foreach ($packages['test'] as $packageid => $package):
            echo $packageid;
            echo $package;
            echo '<br />';
        endforeach;

        $packagesdate = array();
        $packagesdate['test']['2013-09-02'] = 5;
        $packagesdate['test']['2013-09-03'] = 6;
        $dateon = date("Y-m-d");
        echo $packagesdate['test'][$dateon];*/
        /* foreach ($packages['test'] as $package):
          echo $package[$i];
          $i+=1;
          endforeach; */
        ?>

<?php $this->endWidget(); ?>
</div>



