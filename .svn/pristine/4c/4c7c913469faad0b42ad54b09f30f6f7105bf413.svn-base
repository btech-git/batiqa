<?php
Yii::app()->clientScript->registerScript('userRoles', "
	function checkRoles(number, start, end)
	{
		if ($('#".CHtml::activeId($model, 'roles')."_' + number).attr('checked') || $('#".CHtml::activeId($model, 'roles')."_' + number).attr('disabled'))
		{
			for (i = start; i <= end; i++)
			{
				$('#".CHtml::activeId($model, 'roles')."_' + i).attr('checked',false);
				$('#".CHtml::activeId($model, 'roles')."_' + i).prop('checked',false);
				$('#".CHtml::activeId($model, 'roles')."_' + i).attr('disabled', true);
				$('#".CHtml::activeId($model, 'roles')."_' + i).siblings('span.custom.checkbox').addClass('disabled').removeClass('checked');
			}
		}
		else
		{
			for (i = start; i <= end; i++)
			{
				$('#".CHtml::activeId($model, 'roles')."_' + i).removeAttr('disabled');
				$('#".CHtml::activeId($model, 'roles')."_' + i).siblings('span.custom.checkbox').removeClass('disabled');
			}
		}
	}

	$(document).ready(function(){
		checkRoles(0, 1, 8);
	});

	$('#".CHtml::activeId($model, 'roles')."_0').change(function(){
		checkRoles(0, 1, 8);
	});

");
?>
<div class="form">

	<?php
	$form = $this->beginWidget('CActiveForm', array(
		'id' => 'user-access-form',
		'htmlOptions' => array('class' => 'custom'),
		'enableAjaxValidation' => false,
		));
	?>

	<?php echo $form->errorSummary($model); ?>
	<div class="row">
		<div class="large-4 columns">
      	<h2>User Information</h2>
			<div class="field">
				<?php echo $form->labelEx($model, 'username'); ?>
				<?php echo $form->textField($model, 'username', array('size' => 50, 'maxlength' => 50)); ?>
				<?php echo $form->error($model, 'username'); ?>
			</div>
         
         <div class="field">
				<?php echo $form->labelEx($model, 'name'); ?>
				<?php echo $form->textField($model, 'name', array('size' => 60, 'maxlength' => 255)); ?>
				<?php echo $form->error($model, 'name'); ?>
			</div>

			<div class="field">
				<?php echo $form->labelEx($model, 'password'); ?>
				<?php echo $form->passwordField($model, 'password', array('size' => 32, 'maxlength' => 32)); ?>
				<?php echo $form->error($model, 'password'); ?>
			</div>
			
			<?php if (Yii::app()->getModule('buking')->isAdmin()): ?>
				<div class="field">
					<?php echo $form->labelEx($model, 'hotel_id'); ?>
					<?php echo $form->checkBoxList($model, 'hotel_id', CHtml::listData(Hotel::model()->findAll(), 'id', 'name'), array('labelOptions' => array('style' => 'display:inline-block'),'template'=>'<label class="checkbox">{input}{label}</label>')); ?>
					<?php echo $form->error($model, 'hotel_id'); ?>
				</div>
			<?php endif; ?>    
         
		</div>
		<div class="large-8 columns">
			<div class="row-fluid">
				<div class="large-12 columns">   
            	<h2>User Roles and Access</h2>              
                  	
                     <div class="field"><label class="checkbox"><?php echo CHtml::checkBox("UserAccess[roles][administrator]", CHtml::resolveValue($model, "roles[administrator]"), array('id' => 'UserAccess_roles_' . $counter++, 'value' => 'administrator')); ?><?php echo CHtml::label('Is Administrator', 'UserAccess_roles_' . ($counter-1), array('style' => 'display: inline-block')); ?></label></div>
                  
               <table class="access">
               	<tr>
                  	<th class="large-8">User Access</th>
                     <th class="large-4 text-center" colspan="3">Permission</th>
                  </tr>
                  <tr>
                  	<td>Update Inventory</td>
                     <td class="text-center" colspan="3"><label style="display:inline"><?php echo CHtml::checkBox("UserAccess[roles][inventoryUpdate]", CHtml::resolveValue($model, "roles[inventoryUpdate]"), array('id' => 'UserAccess_roles_' . $counter++, 'value' => 'inventoryUpdate')); ?></label></td>
                  </tr>
                  <tr>
                  	<td>View Reports</td>
                     <td class="text-center" colspan="3"><label style="display:inline"><?php echo CHtml::checkBox("UserAccess[roles][reportView]", CHtml::resolveValue($model, "roles[reportView]"), array('id' => 'UserAccess_roles_' . $counter++, 'value' => 'reportView')); ?></label></td>
                  </tr>               
               	<tr>
                  	<th class="disabled">Settings</th>
                     <th class="large-2 text-center">Add</th>
                     <th class="large-2 text-center">Update</th>
                     <th class="large-2 text-center">Delete</th>
                  </tr>
                  <tr>
                  	<td>Property Setup</td>
                     <td class="text-center"><label style="display:inline"><?php echo CHtml::checkBox("UserAccess[roles][settingAdd]", CHtml::resolveValue($model, "roles[settingAdd]"), array('id' => 'UserAccess_roles_' . $counter++, 'value' => 'settingAdd', 'template'=>'<label class="checkbox">{input}{label}</label>"')); ?></label></td>
                     <td class="text-center"><label style="display:inline"><?php echo CHtml::checkBox("UserAccess[roles][settingUpdate]", CHtml::resolveValue($model, "roles[settingUpdate]"), array('id' => 'UserAccess_roles_' . $counter++, 'value' => 'settingUpdate', 'template'=>'<label class="checkbox">{input}{label}</label>"')); ?></label></td>
                     <td class="text-center"><label style="display:inline"><?php echo CHtml::checkBox("UserAccess[roles][settingDelete]", CHtml::resolveValue($model, "roles[settingDelete]"), array('id' => 'UserAccess_roles_' . $counter++, 'value' => 'settingDelete', 'template'=>'<label class="checkbox">{input}{label}</label>"')); ?></label></td>
                  </tr>
                  <tr>
                  	<td>User Management</td>
                     <td class="text-center"><label style="display:inline"><?php echo CHtml::checkBox("UserAccess[roles][userAdd]", CHtml::resolveValue($model, "roles[userAdd]"), array('id' => 'UserAccess_roles_' . $counter++, 'value' => 'userAdd'), array( 'template'=>'<label class="checkbox">{input}{label}</label>"')); ?></label></td>
                     <td class="text-center"><label style="display:inline"><?php echo CHtml::checkBox("UserAccess[roles][userUpdate]", CHtml::resolveValue($model, "roles[userUpdate]"), array('id' => 'UserAccess_roles_' . $counter++, 'value' => 'userUpdate'), array( 'template'=>'<label class="checkbox">{input}{label}</label>"')); ?></label></td>
                     <td class="text-center"><label style="display:inline"><?php echo CHtml::checkBox("UserAccess[roles][userDelete]", CHtml::resolveValue($model, "roles[userDelete]"), array('id' => 'UserAccess_roles_' . $counter++, 'value' => 'userDelete'), array( 'template'=>'<label class="checkbox">{input}{label}</label>"')); ?></label></td>
                  </tr>                  
               </table>	               
            </div>
            
         	</div>
        	</div>
		</div>
   </div>
   <div class="field buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save', array('class' => 'small button')); ?>
      <?php echo CHtml::link(CHtml::encode("Cancel"), array('admin'), array("class" => "small button")); ?>
   </div>
   
	<?php $this->endWidget(); ?>

</div><!-- form -->