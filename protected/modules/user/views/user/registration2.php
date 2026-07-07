<?php
$this->breadcrumbs=array(
	UserModule::t("Registration"),
);
?>
<h1>Registration</h1>

<?php echo $this->renderPartial('/user/registration1', array('model'=>$model, 'profile'=>$profile)); ?>