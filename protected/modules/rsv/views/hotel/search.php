<?php
/* @var $this HotelController */

$this->breadcrumbs = array(
    'Hotel',
);
?>
<?php
Yii::app()->clientScript->registerScript('search', "var ajaxUpdateTimeout;
    var ajaxRequest;
	 var category;
    $('input#string').keyup(function(){
        ajaxRequest = $(this).serialize();
        clearTimeout(ajaxUpdateTimeout);
        ajaxUpdateTimeout = setTimeout(function () {
            $.fn.yiiListView.update(
// this is the id of the CListView
                'ajaxListView',
                {data: ajaxRequest}
            )
        },
// this is the delay
        300);
    });
    
$('#hotel_name').change(function(){
        $.fn.yiiListView.update('ajaxListView', {
                data: $(this).serialize(),
            }
        );
    });
    
$('#date_from').change(function(){
        $.fn.yiiListView.update('ajaxListView', {
                data: $(this).serialize(),
            }
        );
    });
 $('#date_to').change(function(){
        $.fn.yiiListView.update('ajaxListView', {
                data: $(this).serialize(),
            }
        );
    });
   	 
	 $('.facilityFilter').change(function(){
    facility = $('.facilityFilter').serialize();
    $.fn.yiiListView.update(
        'ajaxListView',
        {data: facility}
    )
	});"
);
?>

<div class="left one-third sidebar" style="width:25%">
    <div class="filter form_default">
        <div class="header">
            <h2>Find A Room</h2>
            <div class="arrow right"></div>
        </div>
        <?php
        echo CHtml::beginForm(CHtml::normalizeUrl(array('hotel/search')), 'get', array('id' => 'filter-form'))
        //  . CHtml::label('Hotel name contains', 'string')
        //  . CHtml::textField('string', (isset($_GET['string'])) ? $_GET['string'] : '', array('id' => 'string'))
        . CHtml::dropDownList('hotel_name', (isset($_GET['hotel_name'])) ? $_GET['hotel_name'] : "", CHtml::listData(Hotel::model()->findAll(), 'id', 'name'), array('prompt' => 'Select hotel', 'id' => 'hotel_name'));
        //
        ?>
        <table>
            <tr>
                <td>
                    <?php
                    $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'name' => 'date_from',
                        'value'=>date("Y-m-d"),
                        // additional javascript options for the date picker plugin
                        'options' => array(
                            'showAnim' => 'fold',
                            'dateFormat' => 'yy-mm-dd',
                            'minDate' => 0,
                            
                        ),
                        'htmlOptions' => array('style' => 'height:28px;', 'id'=>'date_from'),
                    ));
                    ?>
                </td>
                <td>
                    <?php
                    $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                        'name' => 'date_to',
                         'value'=>date("Y-m-d"),
                        // additional javascript options for the date picker plugin
                        'options' => array(
                            'showAnim' => 'fold',
                            'dateFormat' => 'yy-mm-dd',
                            'minDate' => 0,
                            //'value'=>date("Y-m-d")
                           // 'defaultDate'=>0
                        ),
                        'htmlOptions' => array('style' => 'height:28px;', 'id'=>'date_to'),
                    ));
                    ?>
                </td>
            </tr>
            <tr>
                <td><?php echo CHtml::label('Room', 'room'); ?></td>
                <td><?php echo CHtml::label('Adult', 'adult'); ?></td>
                <td><?php echo CHtml::label('Child', 'child'); ?></td>
            </tr>
            <tr>
                <td>
                    <?php echo CHtml::dropDownList('room', 1, array(1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5, 6 => 6, 7 => 7, 8 => 8, 9 => 9, 10 => 10)); ?>
                </td>
                <td>
                    <?php echo CHtml::dropDownList('adult', 1, array(1 => 1, 2 => 2, 3 => 3, 4 => 4)); ?>
                </td>
                <td>
                    <?php echo CHtml::dropDownList('child', 1, array(1 => 1, 2 => 2, 3 => 3, 4 => 4)); ?>
                </td>
            </tr>
        </table>
        <?php
        echo CHtml::label('Promo Codes', 'promo')
        . CHtml::textField('promo')
        . CHtml::submitButton('Search', array('name' => ''))
        . CHtml::endForm();
        ?>

    </div>
    <div class="filter form_default area">
        <div class="header">
            <h2>Facilities</h2>
            <div class="arrow right"></div>
        </div>
        <?php
        $facilities = array("Cafe" => "Cafe", "Meeting Room" => "Meeting Room", "Swimming Pool"=>"Swimming Pool", "Massage"=>"Massage", "Game Center"=>"Game Center");
        echo CHtml::beginForm(CHtml::normalizeUrl(array('hotel/search')), 'get', array('id' => 'filter-form-area'))
        . CHtml::checkBoxList('facility', (isset($_GET['facility'])) ? $_GET['facility'] : '', $facilities, array(
            'class' => 'facilityFilter',
                )
        )
        . CHtml::endForm();
        ?>
    </div>
</div>

<div class="two-third right" style="width:75%">


    <?php
    $this->widget('zii.widgets.CListView', array(
        'dataProvider' => $dataProvider,
        'itemView' => '_search',
        'sortableAttributes' => array(
            'code' => 'Default',
            'name' => 'Hotel Name',
            'start_price',
        ),
        'id' => 'ajaxListView',
    ));
    ?>
</div>