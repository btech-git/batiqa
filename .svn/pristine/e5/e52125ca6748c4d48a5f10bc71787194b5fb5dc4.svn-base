<div class="form">

    <script>
        $(document).ready(function(e) {
            $('.img_holder .close').live('click', function() {
                var el = $(this);
                $('.MultiFile-list').each(function(index, element) {
                    if ($(element).find('.MultiFile-title').html() == el.attr('rel')) {
                        $(element).find('.MultiFile-remove').trigger('click');
                        el.parent().fadeOut(100);
                    }
                });
            });
        });
    </script>

    <?php
    $form = $this->beginWidget('CActiveForm', array(
        'id' => 'hotel-image-form',
        'htmlOptions' => array('class' => 'custom', 'enctype' => 'multipart/form-data'),
        'enableAjaxValidation' => false,
    ));
    ?>

    <?php echo $form->errorSummary($model); ?>

    <style>
        #HotelImage_images_wrap_list .MultiFile-label { position:relative; width:100%; overflow:hidden; background:#efefef; border:1px solid #e3e3e3; padding:10px; margin:0 0 15px; box-shadow:0 0 3px 1px #efefef;}
        #HotelImage_images_wrap_list img { border:1px solid #e3e3e3; width:auto; max-width:100%; display:block; margin:0;}
        #HotelImage_images_wrap_list .img_holder .title { display:inline-block;margin:5px 0; font-size:12px; color:#3075bb;}
        #HotelImage_images_wrap_list .img_holder { margin: 10px 0 0}
        #HotelImage_images_wrap_list .MultiFile-remove { float:right; margin:0 0 5px 5px; color:red; background:#efefef; padding:2px 3px; text-transform:uppercase;}
        #HotelImage_images_wrap_list .MultiFile-remove:hover { box-shadow:0 0 2px red;}
        .MultiFile-title { color:#3075bb; font-size:12px;}
    </style>

    <div class="row">

        <?php if (!$model->isNewRecord): ?>
            <div class="large-6 columns">
                <div class="field">
                    <?php echo CHtml::image(Yii::app()->baseUrl . "/images/hotels/" . $model->filename."?".time()); ?>
                </div>
            </div>      
        <?php endif; ?>
        <div class="large-6 columns">
            <div class="field">
                <h3 style="margin-bottom:10px;"><?php echo CHtml::label('Upload Image', false); ?></h3>
                <?php
                $this->widget('CMultiFileUpload', array(
                    'model' => $model,
                    'attribute' => 'images',
                    'accept' => 'jpg|jpeg|png|gif',
                    'denied' => 'Only jpg, jpeg, png and gif are allowed',
                    'max' => ($model->isNewRecord) ? $remaining_allowed_number : 1,
                    'remove' => 'x',
                    //'duplicate' => 'Already Selected',
                    'options' => array(
                        'afterFileSelect' => 'function(e, v, m){ 
						
						var input = e;
						var filename = v;
						if (input.files && input.files[0]) {
							
							var reader = new FileReader();
							reader.onload = function (x) {
								jQuery("#HotelImage_images_wrap_list .MultiFile-label").last().find(".MultiFile-title").after("<div id=\""+jQuery(input).attr("id")+"\" class=\"img_holder\"><img src=\""+x.target.result+"\"></div>");
																	
							}
							
							reader.readAsDataURL(input.files[0]);
							
						}	
						getToggleResize();
					}',
                     )
                ));
                ?>
                <?php echo $form->error($model, 'images'); ?>
                <?php //echo CHtml::error($followUpImageCustomer->followUpHeader, 'files'); ?>
            </div>	
            <?php if (!$model->isNewRecord): ?>
            <div class="field">
                    <h3><?php echo $form->labelEx($model, 'is_primary_image'); ?></h3>
                    <?php echo $form->radioButtonList($model, 'is_primary_image', array(0 => 'No', 1 => 'Yes'), array('labelOptions' => array('style' => 'display:inline-block'),'template'=>'<label class="checkbox">{input}{label}</label>')); ?>
            </div>
            <?php endif; ?>
        </div>
        <?php if ($model->isNewRecord) : ?>
            <div class="large-6 columns">
                <div id="img_prev"></div>
            </div>
        <?php endif; ?>
    </div>

    <div class="field buttons">
        <?php echo CHtml::submitButton('Save', array('class' => 'small button', 'name' => 'Submit')); ?>
        <?php echo CHtml::link(CHtml::encode("Cancel"), array('admin'), array("class" => "small button")); ?>
    </div>
    <?php $this->endWidget(); ?>

</div><!-- form -->