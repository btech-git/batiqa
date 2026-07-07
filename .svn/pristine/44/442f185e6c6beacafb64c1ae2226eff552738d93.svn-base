<?php

class LoginController extends Controller
{
	public $defaultAction = 'login';
	public $layout = '/layouts/main';

	public function actionLogin()
	{
		$model = new LoginForm;

		// if it is ajax validation request
		if (isset($_POST['ajax']) && $_POST['ajax'] === 'login-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}

		// collect user input data
		if (isset($_POST['LoginForm']))
		{
			$model->attributes = $_POST['LoginForm'];

			if ($model->validate() && $model->login())
			{
				$hotelUser = HotelUserAccess::model()->findByAttributes(array('user_access_id' => Yii::app()->buking->id));
				if ($hotelUser !== null)
				{
					Yii::app()->session['hotel_admin_id'] = $hotelUser->hotel_id;
                                        Yii::app()->session['hotel'] = $hotelUser->hotel_id;
				}
				else
				{
					Yii::app()->buking->logout();
					$this->redirect(array(''));
				}
				$this->redirect(array('/buking'));
				//$this->redirect(array('/buking/hotel/view', 'id'=>Yii::app()->session['hotel_admin_id']));
			}
		}
		// display the login form
		if(Yii::app()->buking->isGuest)
                    $this->render('login', array('model' => $model));
		else
                    $this->redirect(array('/buking/'));
	}
}