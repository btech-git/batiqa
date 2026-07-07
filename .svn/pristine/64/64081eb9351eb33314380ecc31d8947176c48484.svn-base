<?php

class ProfileController extends Controller
{
	public $defaultAction = 'profile';
	public $layout='//layouts/column2';

	public function actionProfile($id)
	{
		if (Yii::app()->user->id) 
		{
			$model = $this->loadModel(Yii::app()->user->id);

			$this->render('profile',array(
				'model'=>$model,
			));
		}
		else
			$this->redirect(Yii::app()->user->returnUrl);
	}

	public function actionEdit()
	{
		if (Yii::app()->user->id) 
		{
			$model = $this->loadModel(Yii::app()->user->id);

			if(isset($_POST['Member']))
			{
				$model->attributes=$_POST['Member'];

				$member->gender = ($model->titleuser == Member::MR) ? $model->gender = Member::MALE : $model->gender = Member::FEMALE;

				$fields = array('titleuser', 'first_name', 'last_name', 'birthday', 'phone_number', 'gender', 'point', 'email', 'phone_number', 'address_1', 'address_2', 'country_id', 'city', 'zip_code', 'smoking', 'smoking', 'language', 'room_floor', 'room_location', 'accessible');

				if($model->validate($fields) && $model->update($fields)) 
				{
					Yii::app()->user->setFlash('profileMessage', Yii::t('site', 'Changes are saved.'));
					$this->redirect(array('/member/profile', 'id' => $id));
				}
			}

			$this->render('edit',array(
				'model'=>$model,
			));
		}
		else
			$this->redirect(Yii::app()->user->returnUrl);
	}
	
	public function actionChangepassword($id) 
	{
		if (Yii::app()->user->id) 
		{
			$model = $this->loadModel(Yii::app()->user->id);
			$model->scenario = 'changePassword';
			
			if(isset($_POST['Member'])) 
			{
				$model->attributes = $_POST['Member'];
				$validateFields = array('current_password', 'new_password', 'confirm_password');
				$updateFields = array('password', 'salt');
			
				if ($model->validate($validateFields) && $model->update($updateFields))
				{
					Yii::app()->user->setFlash('profileMessage', Yii::t('site', 'New PIN is saved.'));
					$this->redirect(array('/member/profile', 'id' => $id));
				}
			}
			$this->render('changepassword', array(
				'model'=>$model
			));
	    }
		else
			$this->redirect(Yii::app()->user->returnUrl);
	}

	public function loadModel($id)
	{
		$model = Member::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}

}