<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'icon-form',
	'htmlOptions' => array('class' => 'custom', 'enctype' => 'multipart/form-data'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>

   <div class="large-6 columns">
   <div class="rows">
	<?php echo CHtml::label('Upload Icon', false); ?></h3>
                <?php
                $this->widget('CMultiFileUpload', array(
                    'model' => $model,
                    'attribute' => 'icons',
                    'accept' => 'jpg|jpeg|png|gif',
                    'denied' => 'Only jpg, jpeg, png and gif are allowed',
                    //'max' => 10,
                    'remove' => 'x',
                    'duplicate' => 'Already Selected',
                ));
                ?>
                <?php echo $form->error($model, 'icons'); ?>
				
  
	</div>
	<div class="rows">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array('class'=>'small button', 'name'=>'Submit')); ?>
	</div>
  </div>



<?php $this->endWidget(); ?>

</div><!-- form -->