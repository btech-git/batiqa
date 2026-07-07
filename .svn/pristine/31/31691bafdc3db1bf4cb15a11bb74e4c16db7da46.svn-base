<?php $this->pageTitle=Yii::app()->name . ' - '.UserModule::t("Profile");
$this->breadcrumbs=array(
	UserModule::t("Profile"),
);
$this->menu=array(
	((UserModule::isAdmin())
		?array('label'=>UserModule::t('Manage Users'), 'url'=>array('/user/admin'))
		:array()),
    //array('label'=>UserModule::t('List User'), 'url'=>array('/user')),
    array('label'=>UserModule::t('Edit'), 'url'=>array('edit')),
    array('label'=>UserModule::t('Change PIN'), 'url'=>array('changepassword')),
    array('label'=>UserModule::t('Logout'), 'url'=>array('/user/logout')),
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



<h1><?php echo UserModule::t('Your profile'); ?></h1>

<?php if(Yii::app()->user->hasFlash('profileMessage')): ?>
<div class="success">
	<?php echo Yii::app()->user->getFlash('profileMessage'); ?>
</div>
<?php endif; ?>

 

<div class="member-card">
	<table>
		<tr>
		<td class="label" style="width:100px"><?php echo UserModule::t("Name");?></td>
    	<td>: &nbsp; <?php echo $profile->titleuser.' '.$profile->first_name.' '.$profile->last_name ?></td>
	</tr>
	<tr>
		<td class="label"><?php echo UserModule::t("Membership");?> </td>
    	<td>: &nbsp; <?php echo $profile->membership; ?></td>
	</tr>
	<tr>
		<td class="label"><?php echo UserModule::t("Loyalty Number");?> </td>
    	<td>: &nbsp; <?php echo $model->id; ?></td>
	</tr>
	</table>
</div>

<div class="member-info">
 
	<table>
		<tr><td><p><?php echo UserModule::t("Email Address");?>: <span class="infobox"><?php echo CHtml::encode($model->email); ?></span></p></td></tr>
		<tr><td><p><?php echo UserModule::t("Mailing Address for");?> <span class="highlights">Batiqa Qlub</span> :</p>
		<div class="infobox">
		<?php echo CHtml::encode($profile->address_1); ?>
		<?php echo (CHtml::encode($profile->address_2)!="" ? ", ".CHtml::encode($profile->address_2): ", "); ?> 
		<?php echo CHtml::encode($profile->city); ?>
		</div>
		</td></tr>
	</table>
</div>