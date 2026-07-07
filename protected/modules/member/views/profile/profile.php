<?php $this->pageTitle=Yii::app()->name . ' - '.Yii::t('site', 'Profile');

$this->menu=array(
	array('label'=>Yii::t('site', 'Edit'), 'url'=>array('edit', 'id' => $model->id)),
	array('label'=>Yii::t('site', 'Change PIN'), 'url'=>array('changepassword', 'id' => $model->id)),
	array('label'=>Yii::t('site', 'Logout'), 'url'=>array('/site/logout')),
);
?>

<style type="text/css">
table {color:#333}


.member-card h2 { color:#fdb714; margin-bottom:10px }
.member-card table {margin-bottom:0}
#content #maincontent.profile .member-card table tr td {padding:0; color:white}


 


.sucess {color:#666; margin:0; font-size:15px}

h1 {margin-bottom:20px}
.member-info table tr td {font-size:15px; padding:10px 0;}


.infobox {color:#3075BB; padding:5px; background:#efefef; border:1px solid #ccc; display:inline-block; padding:5px 10px}
</style>



<h1><?php echo Yii::t('site', 'Your Profile');?></h1>

<?php if(Yii::app()->user->hasFlash('profileMessage')): ?>
<div class="success">
	<?php echo Yii::app()->user->getFlash('profileMessage'); ?>
</div>
<?php endif; ?>

 

<div class="member-card">
	<table>
		<tr>
		<td class="label" style="width:100px"><?php echo Yii::t('site', 'Name');?></td>
    	<td>: &nbsp; <?php echo CHtml::encode(CHtml::value($model, 'name')); ?></td>
	</tr>
	<tr>
		<td class="label"><?php echo Yii::t('site', 'Membership');?> </td>
    	<td>: &nbsp; <?php echo CHtml::encode(CHtml::value($model, 'membership')); ?></td>
	</tr>
	<tr>
		<td class="label"><?php echo Yii::t('site', 'Loyalty Number');?> </td>
    	<td>: &nbsp; <?php echo CHtml::encode(CHtml::value($model, 'id')); ?></td>
	</tr>
	</table>
</div>

<div class="member-info">
 
	<table>
		<tr><td><p><?php echo Yii::t('site', 'Email Address');?>: <span class="infobox"><?php echo CHtml::encode(CHtml::value($model, 'email')); ?></span></p></td></tr>
		<tr><td><p><?php echo Yii::t('site', 'Mailing Address for');?> <span class="highlights">Batiqa Qlub</span> :</p>
		<div class="infobox">
		<?php echo CHtml::encode(CHtml::value($model, 'address_1')); ?>
		<?php echo ($model->address_2 === null) ?  '' : CHtml::encode(CHtml::value($model, 'address_2')); ?>
		, <?php echo CHtml::encode(CHtml::value($model, 'city')); ?>
		</div>
		</td></tr>
	</table>
</div>