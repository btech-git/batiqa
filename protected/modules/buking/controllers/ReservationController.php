<?php

class ReservationController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout='/layouts/report';

	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl', // perform access control for CRUD operations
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
				'actions' => array('create','date','id','checkIn','checkOut','guest','member'),
				'roles' => array('reportView'),
			),
			array('allow',
				'actions' => array('update'),
				'roles' => array('reportView'),
			),
			array('allow',
				'actions' => array('delete'),
				'roles' => array('reportView'),
			),
			array('allow',
				'actions' => array('admin'),
				'roles' => array('reportView'),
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
		$this->render('view',array(
			'model'=>$this->loadModel($id),
		));
	}

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$model=new Reservation;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Reservation']))
		{
			$model->attributes=$_POST['Reservation'];
			$model->user_id = 0;
			$model->package_id = 1;
			$model->promo_id = 1;
			if($model->save())
				$this->redirect(array('view','id'=>$model->id));
		}

		$this->render('create',array(
			'model'=>$model,
		));
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
		$model=$this->loadModel($id);

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Reservation']))
		{
			$model->attributes=$_POST['Reservation'];
			if($model->save())
				$this->redirect(array('view','id'=>$model->id));
		}

		$this->render('update',array(
			'model'=>$model,
		));
	}

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		if(Yii::app()->request->isPostRequest)
		{
			// we only allow deletion via POST request
			$this->loadModel($id)->delete();

			// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
			if(!isset($_GET['ajax']))
				$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
		}
		else
			throw new CHttpException(400,'Invalid request. Please do not repeat this request again.');
	}

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider=new CActiveDataProvider('Reservation');
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		//$guest = new CActiveDataProvider('Guest');
		
		unset(Yii::app()->request->cookies['from_date']);  // first unset cookie for dates
		unset(Yii::app()->request->cookies['to_date']);
		
		$model=new Reservation('search');
		$model->unsetAttributes();  // clear any default values
		/*if(isset($_GET['Reservation']))
			$model->attributes=$_GET['Reservation'];
		$this->render('admin',array(
			'model'=>$model,
		//	'guest'=>$guest,
		));*/
		//$newData;
		
		if(!empty($_GET))
		{
			if(isset($_GET['from_date'])) {
				 Yii::app()->request->cookies['from_date'] = new CHttpCookie('from_date', $_GET['from_date']);
				 	$model->from_date=$_GET['from_date'];
			} else {
				 if(isset(Yii::app()->request->cookies['from_date'])) 
				 	$model->from_date=Yii::app()->request->cookies['from_date'];
			}
			if(isset($_GET['to_date'])) {
				 Yii::app()->request->cookies['to_date'] = new CHttpCookie('to_date', $_GET['to_date']);
				 	$model->to_date=$_GET['to_date'];
			} else {
				 if(isset(Yii::app()->request->cookies['to_date'])) 
				 	$model->to_date=Yii::app()->request->cookies['to_date'];
			}		
							
			//$model->attributes=$_GET['Reservation'];		
		}
		
		if(isset($_GET['Reservation']))
			$model->attributes=$_GET['Reservation'];
		$this->render('admin',array(
			'model'=>$model,
			//'newData'=>$newData,
		//	'guest'=>$guest,
		));
		
	}
	
	public function actionDate()
	{		
		unset(Yii::app()->request->cookies['from_date']);
		unset(Yii::app()->request->cookies['to_date']);		
		$model=new Reservation('search');
		$model->unsetAttributes();	
		$model->task = $this->action->id;	
		if(!empty($_GET))
		{
			if(isset($_GET['from_date'])) {
				 Yii::app()->request->cookies['from_date'] = new CHttpCookie('from_date', $_GET['from_date']);
				 	$model->from_date=$_GET['from_date'];
			} else {
				 if(isset(Yii::app()->request->cookies['from_date'])) 
				 	$model->from_date=Yii::app()->request->cookies['from_date'];
			}
			if(isset($_GET['to_date'])) {
				 Yii::app()->request->cookies['to_date'] = new CHttpCookie('to_date', $_GET['to_date']);
				 	$model->to_date=$_GET['to_date'];
			} else {
				 if(isset(Yii::app()->request->cookies['to_date'])) 
				 	$model->to_date=Yii::app()->request->cookies['to_date'];
			}				
		}		
		if(isset($_GET['Reservation']))
			$model->attributes=$_GET['Reservation'];
			
		$model->dbCriteria->order='book_date asc';		
		
		$this->render('book_date',array(
			'model'=>$model,
		));		
	}
	
	public function actionId()
	{	
		$model=new Reservation('search');
		$model->unsetAttributes();
		
		$model->task = $this->action->id;
		
		if(!empty($_GET))
		{
			$model->search_by = (isset($_GET['search_by']) ? $_GET['search_by'] : '') ;
		}		
		
		if(isset($_GET['Reservation']))
			$model->attributes=$_GET['Reservation'];
			
		$model->dbCriteria->order='t.code asc';
		
		$this->render('book_id',array(
			'model'=>$model,
		));		
	}
	
	public function actionCheckIn()
	{		
		unset(Yii::app()->request->cookies['from_date']);
		unset(Yii::app()->request->cookies['to_date']);		
		$model=new Reservation('search');
		$model->unsetAttributes();
		$model->task = $this->action->id;
		if(!empty($_GET))
		{
			if(isset($_GET['from_date'])) {
				 Yii::app()->request->cookies['from_date'] = new CHttpCookie('from_date', $_GET['from_date']);
				 	$model->from_date=$_GET['from_date'];
			} else {
				 if(isset(Yii::app()->request->cookies['from_date'])) 
				 	$model->from_date=Yii::app()->request->cookies['from_date'];
			}
			if(isset($_GET['to_date'])) {
				 Yii::app()->request->cookies['to_date'] = new CHttpCookie('to_date', $_GET['to_date']);
				 	$model->to_date=$_GET['to_date'];
			} else {
				 if(isset(Yii::app()->request->cookies['to_date'])) 
				 	$model->to_date=Yii::app()->request->cookies['to_date'];
			}				
		}		
		if(isset($_GET['Reservation']))
			$model->attributes=$_GET['Reservation'];
			
		$model->dbCriteria->order='date_from asc';		
	
		$this->render('book_in',array(
			'model'=>$model,
		));		
	}
	
	public function actionCheckOut()
	{		
		unset(Yii::app()->request->cookies['from_date']);
		unset(Yii::app()->request->cookies['to_date']);		
		$model=new Reservation('search');
		$model->unsetAttributes();
		$model->task = $this->action->id;
		if(!empty($_GET))
		{
			if(isset($_GET['from_date'])) {
				 Yii::app()->request->cookies['from_date'] = new CHttpCookie('from_date', $_GET['from_date']);
				 	$model->from_date=$_GET['from_date'];
			} else {
				 if(isset(Yii::app()->request->cookies['from_date'])) 
				 	$model->from_date=Yii::app()->request->cookies['from_date'];
			}
			if(isset($_GET['to_date'])) {
				 Yii::app()->request->cookies['to_date'] = new CHttpCookie('to_date', $_GET['to_date']);
				 	$model->to_date=$_GET['to_date'];
			} else {
				 if(isset(Yii::app()->request->cookies['to_date'])) 
				 	$model->to_date=Yii::app()->request->cookies['to_date'];
			}				
		}		
		if(isset($_GET['Reservation']))
			$model->attributes=$_GET['Reservation'];
			
		$model->dbCriteria->order='date_to asc';
		
		$this->render('book_out',array(
			'model'=>$model,
		));		
	}
	
	public function actionGuest()
	{		
		$model=new Reservation('search');
		$model->unsetAttributes();
		
		$model->task = $this->action->id;
		
		if(!empty($_GET))
		{
			$model->search_by = (isset($_GET['search_by']) ? $_GET['search_by'] : '') ;		
		}		
		if(isset($_GET['Reservation']))
			$model->attributes=$_GET['Reservation'];
			
		$model->dbCriteria->order='guest.first_name asc';
		
		$this->render('book_guest',array(
			'model'=>$model,
		));		
	}
	
	public function actionMember()
	{		
		$model=new Reservation('search');
		$model->unsetAttributes();
		$model->task = $this->action->id;
		if(!empty($_GET))
		{
			$model->search_by = (isset($_GET['search_by']) ? $_GET['search_by'] : '') ;							
		}		
		if(isset($_GET['Reservation']))
			$model->attributes=$_GET['Reservation'];
		
		$model->dbCriteria->order='user_id asc';
		
		$this->render('book_member',array(
			'model'=>$model,
		));		
	}
	
	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer the ID of the model to be loaded
	 */
	public function loadModel($id)
	{
		$model=Reservation::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param CModel the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='reservation-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
