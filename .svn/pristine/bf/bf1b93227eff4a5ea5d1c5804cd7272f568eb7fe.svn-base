<?php

class UserAccessController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout ='/layouts/column1';

	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
		//	'accessControl', // perform access control for CRUD operations
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules()
	{
		return array(
			array('allow',
				'actions' => array('create'),
				'roles' => array('userAdd'),
			),
			array('allow',
				'actions' => array('update'),
				'roles' => array('userUpdate'),
			),
			array('allow',
				'actions' => array('delete'),
				'roles' => array('userDelete'),
			),
			array('allow',
				'actions' => array('admin'),
				'roles' => array('userAdd','userUpdate','userDelete'),
			),
			array('deny', // deny all users
				'users' => array('*'),
                                'deniedCallback' => function() {Yii::app()->controller->redirect(Yii::app()->buking->loginUrl);},
			),
		);
	}

	/**
	 * Displays a particular model.
	 * @param integer $id the ID of the model to be displayed
	 */
	public function actionView($id)
	{
		$this->render('view', array(
			'model' => $this->loadModel($id),
		));
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$model = new UserAccess;
		

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['UserAccess']))
		{
			$model->attributes = $_POST['UserAccess'];
			$model->password = md5($model->password);
			$model->hotel_id = (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'];
			$model->salt='xxxx';
                        $model->created_by = Yii::app()->buking->id;
                        $model->modified_by = Yii::app()->buking->id;
			if ($model->save())
			{
//				foreach ($model['hotel_id'] as $hotel)
//				{
					$hotelUserAccess = new HotelUserAccess;
					$hotelUserAccess->hotel_id = $model->hotel_id;
					$hotelUserAccess->user_access_id = $model->id;
                                        $hotelUserAccess->created_by = Yii::app()->buking->id;
                                        $hotelUserAccess->modified_by = Yii::app()->buking->id;
					$hotelUserAccess->save();
//				}
				$this->redirect(array('admin'));
			}
		}

		$this->render('create', array(
			'model' => $model,
		));
	}
	
	public function actionCreateAdmin()
	{
		$model = new UserAccess;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['UserAccess']))
		{
			$model->attributes = $_POST['UserAccess'];
			$model->password = md5($model->password);
			$model->hotel_id = (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'];
			if ($model->save())
			{
				foreach ($model['hotel_id'] as $hotel)
				{
					$hotelUserAccess = new HotelUserAccess;
					$hotelUserAccess->hotel_id = $model->hotel_id;
					$hotelUserAccess->user_access_id = $model->id;
					$hotelUserAccess->save();
				}
				$this->redirect(array('admin'));
			}
		}

		$this->render('create', array(
			'model' => $model,
		));
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model = $this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);
		
		if (isset($_POST['UserAccess']))
		{
			$model->attributes = $_POST['UserAccess'];
			$model->hotel_id = Yii::app()->session['hotel'];
			if ($model->save())
				$this->redirect(array('admin'));
		}

		$this->render('update', array(
			'model' => $model,
		));
	}
	
	public function actionChange($id)
	{
		$model = $this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if (isset($_POST['UserAccess']))
		{
			$model->attributes = $_POST['UserAccess'];
			if ($model->save())
				$this->redirect(array('view', 'id' => $model->id));
		}

		$this->render('change', array(
			'model' => $model,
		));
	}


	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		if (Yii::app()->request->isPostRequest)
		{
			// we only allow deletion via POST request
			//$this->loadModel($id)->delete();
			
			$hotel_id=(isset(Yii::app()->session['hotel']))?Yii::app()->session['hotel']:Yii::app()->session['hotel_admin_id'];
			$hotelUserAccess=HotelUserAccess::model()->findByAttributes(array('hotel_id'=>$hotel_id,'user_access_id'=>$id));
			$hotelUserAccess->is_inactive=!$hotelUserAccess->is_inactive;
			$hotelUserAccess->update(array('is_inactive'));
			
			// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
			if (!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider = new CActiveDataProvider('UserAccess');
		$this->render('index', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model = new UserAccess('search');
		$model->unsetAttributes();  // clear any default values
		//$model->is_inactive=0;
		if (isset($_GET['UserAccess']))
			$model->attributes = $_GET['UserAccess'];

		$this->render('admin', array(
			'model' => $model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer the ID of the model to be loaded
	 */
	public function loadModel($id)
	{
		$model = UserAccess::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param CModel the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if (isset($_POST['ajax']) && $_POST['ajax'] === 'user-access-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
