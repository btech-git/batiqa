<?php
        Yii::app()->clientScript->registerScript('search_watermark', '
                $("#Search").focus(function() {
                        $("#search-mark").hide();
                });
                $("#Search").blur(function() {
                        if ($(this).val().length == 0) $("#search-mark").show();
                });
                $("#search-mark").click(function() {
                        $("#Search").focus();
                });
        ');
?>

<?php echo CHtml::beginForm($this->actionUrl, 'get'); ?>
        <div>
                <div>
                        <div style="position: relative">
                                <div id="search-mark" style="position: absolute; top: 4px; left: 5px; color: gray">Search</div>
                                <?php echo CHtml::textField('Search'); ?>
                        </div>
                </div>
                <div>
                        <?php echo CHtml::imageButton($this->buttonImageUrl); ?>
                </div>
                <div style="margin-top: 2px">
                        <?php echo CHtml::dropDownList('SearchOption', '0', CHtml::listData(Hotel::model()->findAll(), 'id', 'name'), array('empty'=>'-- Select Category --', 'style'=>'width: 99%; font-size: 1em; color: #666666; height: 23px; padding: 1px')); ?>
                </div>
        </div><!-- search -->
<?php echo CHtml::endForm(); ?>

