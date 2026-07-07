<div id="login_panel" style="width:400px; margin:0 auto;">
<fieldset>

<div class="form">
    <?php $form=$this->beginWidget('CActiveForm', array(
                     'id'=>'login-form',
                     'enableClientValidation'=>true,
                     'clientOptions'=>array(
                        'validateOnSubmit'=>true,
                     ),
                  )); ?>

    <!--<p class="note">Fields with <span class="required">*</span> are required.</p>-->
    <div class="row">
    	<div class="small-12 large-12 columns">
		<div>
		<?php echo $form->labelEx($model,'username'); ?>
    	<?php echo $form->textField($model, 'username', array('class' => 'span3')) ?>
		<?php echo $form->error($model,'username');?>
		</div>
		<div>
		<?php echo $form->labelEx($model,'password'); ?>
    	<?php echo $form->passwordField($model, 'password', array('tip' => 'demo/demo or admin/admin', 'class' => 'span3')); ?>
		<?php echo $form->error($model, 'password');?>
		</div>
    	<?php echo CHtml::htmlButton('<i class="icon-ok icon-white"></i> Login', array('class' => 'btn btn-primary button small', 'type' => 'submit', 'style'=>'margin:0 auto; float:none;')); ?>
    	</div>
    </div>
    <?php $this->endWidget(); ?>
</div><!-- form -->
</fieldset>
</div>