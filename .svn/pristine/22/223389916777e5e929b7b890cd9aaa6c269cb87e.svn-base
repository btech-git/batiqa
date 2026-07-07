<section id="features">
 	<div class="step priority">
   	<ul>
      	<li class="first 1 disable">Login Information</li>
         <li class="2 disable">Personal Information</li>
         <li class="3 disable">Preferences</li>        
         <li class="last 4 active">Confirmation</li>
      </ul>
   </div>
</section>

<div class="clear"></div>

<h1><?php echo Yii::t('site', 'Your profile'); ?></h1>

<?php if(Yii::app()->user->hasFlash('profileMessage')): ?>
<div class="success">
	<?php echo Yii::app()->user->getFlash('profileMessage'); ?>
</div>
<?php endif; ?>
<table class="dataGrid">
	<tr>
		<th class="label">Name</th>
		<td><?php echo CHtml::encode(CHtml::value($member, 'name')); ?></td>
	</tr>
	<tr>
		<th class="label">Membership </th>
    	<td><?php echo CHtml::encode(CHtml::value($member, 'membership')); ?></td>
	</tr>
	<tr>
		<th class="label">Loyalty Number </th>
    	<td><?php echo CHtml::encode(CHtml::value($member, 'id')); ?></td>
	</tr>
</table>
