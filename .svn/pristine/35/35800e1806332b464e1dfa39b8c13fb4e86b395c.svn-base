<?php

class LoginController extends Controller
{
	public $defaultAction = 'login';

	public function actionLogin()
	{
		$model = new LoginForm;

		if(isset($_POST['ajax']) && $_POST['ajax']==='login-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}

		if(isset($_POST['LoginForm']))
		{
			$model->attributes=$_POST['LoginForm'];
			
			if($model->validate() && $model->login())
				$this->redirect(array('/member/profile', 'id' =>  Yii::app()->user->id));
		}
		
		$this->render('/user/login', array(
			'model' => $model
		));
	}
}