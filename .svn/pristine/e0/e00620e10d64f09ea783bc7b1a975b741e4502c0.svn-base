<?php

class RegistrationController extends Controller
{
	public $defaultAction = 'register';

	public function actions()
	{
		return array(
			// captcha action renders the CAPTCHA image displayed on the contact page
			'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xFFFFFF,
			),
		);
	}
	
	public function actionRegister()
	{
		if (!Yii::app()->user->id) 
		{
			$model = new Member;
			
			if (isset($_POST['Member']))
			{
				$model->attributes = $_POST['Member'];
				$fields = array('email', 'new_password', 'confirm_password');
				if ($model->validate($fields))
				{
					$registerData = (Yii::app()->session['RegisterData'] === null) ? new Member() : Yii::app()->session['RegisterData'];
					$registerData->attributes = $model->attributes;
					$registerData->new_password = $model->new_password;
					$registerData->confirm_password = $model->confirm_password;
					$registerData->verifyCode = $model->verifyCode;
					Yii::app()->session['RegisterData'] = $registerData;

					$this->redirect(array('personalInformation'));
				}
			}

			$this->render('/user/form1', array(
				'model'=>$model,
			));
		}
		else
			$this->redirect(array('/site/index'));
	}
	
	public function actionPersonalInformation()
	{
		if (!Yii::app()->user->id) 
		{
			$profile = new Member;

			$registerData = (Yii::app()->session['RegisterData'] === null) ? new Member() : Yii::app()->session['RegisterData'];

			$profile->attributes = $registerData->attributes;

			if (isset($_POST['Member']))
			{
				$profile->attributes = $_POST['Member'];
				$fields = array('titleuser', 'first_name', 'last_name', 'birthday', 'phone_number', 'address_1', 'address_2', 'country_id', 'city', 'zip_code');
				
				if ($profile ->validate($fields) && Yii::app()->session['RegisterData'] !== null)
				{
					$registerData->attributes = $profile->attributes;

					Yii::app()->session['RegisterData'] = $registerData;

					$this->redirect(array('preference'));
				}
				elseif (Yii::app()->session['RegisterData'] === null)
				{
					$this->redirect(array('register'));
				}
			}

			$this->render('/user/form2', array(
				'profile' => $profile
			));
		}
		else
			$this->redirect(array('/site/index'));
	}
	
	public function actionPreference()
	{
		if (!Yii::app()->user->id) 
		{
			$member = new Member;

			$registerData = (Yii::app()->session['RegisterData'] === null) ? new Member() : Yii::app()->session['RegisterData'];
			
			$member->attributes = $registerData->attributes;
			$member->username = $registerData->email;
			$member->gender = ($registerData->titleuser == Member::MR_LITERAL) ? $model->gender = Member::MALE : $model->gender = Member::FEMALE;
			$member->membership = 'BLUE';
			$member->points = 500;

			if (isset($_POST['Member']))
			{
				$member->attributes = $_POST['Member'];

				$fields = array('$register', 'smoking', 'language', 'room_floor', 'room_location', 'accessible', 'hear_id', 'referred');

				if ($member->validate($fields) && Yii::app()->session['RegisterData'] !== null)
				{
					$registerData->attributes = $member->attributes;
					
					Yii::app()->session['RegisterData'] = $registerData;

					Yii::app()->user->setFlash('profileMessage', 'Your account has been created successfully.');
					$this->redirect(array('confirmation'));
				}
			}

			$this->render('/user/form3', array(
				'member' => $member,
				'point' => $point,
			));
		}
//		else
//			$this->redirect(array('/site/index'));
	}
	
	public function actionConfirmation()
	{
		$registerData = Yii::app()->session['RegisterData'];
		
		if ($registerData !== null)
		{
			$member = new Member();
			$member->attributes = $registerData->attributes;
			$member->new_password = $registerData->new_password;
			$member->confirm_password = $registerData->confirm_password;
			$member->verifyCode = $registerData->verifyCode;
			if (!$member->save())
				$this->redirect(array('/site/index'));
			
//			$headers = "Content-type: text/html;charset=iso-8859-1\r\nFrom: ".Yii::app()->params['adminEmail']."\r\nReply-To: ".Yii::app()->params['adminEmail'];
//			$message = CHtml::openTag('html') . CHtml::openTag('body') .
//				'Click the following link to activate your account:' . CHtml::tag('br') .
//				CHtml::link('Activation', CController::createAbsoluteUrl('activate', array('id' => $member->id, 'token' => $member->activation_number))) .
//				CHtml::closeTag('body') . CHtml::closeTag('html');
//			mail($member->email, 'Inquiry From Batiqa', $message, $headers);
		}
		else
			$this->redirect(array('/site/index'));

		Yii::app()->session->remove('RegisterData');
		
		$this->render('/user/form4', array(
			'member' => $member,
		));
	}


	public function actionActivate($id, $token)
	{
		$member = Member::model()->findByPk($id);
		
		if ($member === null || $token !== $member->activation_number)
			throw new CHttpException(404, 'The requested page does not exist.');
		
		$member->is_inactive = ActiveRecord::ACTIVE;
		$member->activation_number = md5(uniqid());
		
		if ($member->update(array('is_inactive', 'activation_number')))
		{
			Yii::app()->user->setFlash('activate', 'Your account has been activated.');
			$this->redirect(array('user/message', 'name' => 'activate'));
		}
		else
			throw new CHttpException(404, 'The requested page does not exist.');
	}
}