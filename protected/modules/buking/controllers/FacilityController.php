<?php

class FacilityController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout = '/layouts/column1';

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
				'actions' => array('create'),
				'roles' => array('settingAdd'),
			),
			array('allow',
				'actions' => array('update'),
				'roles' => array('settingUpdate'),
			),
			array('allow',
				'actions' => array('delete'),
				'roles' => array('settingDelete'),
			),
			array('allow',
				'actions' => array('admin'),
				'roles' => array('settingAdd','settingUpdate','settingDelete'),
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
		$model = new Facility;
		//$icons = Icon::model()->findAllByAttributes(array('is_inactive'=>0));
		//$icons_path = dirname(Yii::app()->request->scriptFile) . '/images/icons/' . $icons->filename;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);
		
		if (isset($_POST['Facility']))
		{
			$model->attributes = $_POST['Facility'];
			$model->hotel_id = (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'];

			if ($model->save())
			{
				/*foreach ($model['hotel_id'] as $hotel)
				{*/
					$hotelFacility = new HotelFacility;
					$hotelFacility->hotel_id = $model->hotel_id;
					$hotelFacility->facility_id = $model->id;
					$hotelFacility->save();
				//}
				$this->redirect(array('admin'));
			}
		}

		$this->render('create', array(
			'model' => $model,
			//'icons' => $icons,
			//'icons_path' => $icons_path,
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
		//$icons = Icon::model()->findAllByAttributes(array('is_inactive'=>0));

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		$criteria = new CDbCriteria;
		$criteria->compare('facility_id', $model->id);
		$hotelFacilities = HotelFacility::model()->findAllByAttributes(array('facility_id' => $model->id, 'is_inactive' => 0));
		$hotel_facility_id = array();
		foreach ($hotelFacilities as $hotelFacility)
		{
			array_push($hotel_facility_id, $hotelFacility->hotel->id);
		}
		$model->hotel_id = $hotel_facility_id;

		if (isset($_POST['Facility']))
		{
			$model->attributes = $_POST['Facility'];
			$old_facilities = $hotel_facility_id;

			if ($model->validate())
			{
				if (Yii::app()->getModule('buking')->isAdmin())
				{
					foreach ($model['hotel_id'] as $hotel)
					{
						if (!in_array($hotel, $old_facilities))
						{
							$hotelFacility = HotelFacility::model()->findByAttributes(array('facility_id' => $model->id, 'hotel_id' => $hotel));
							if ($hotelFacility !== null)
							{
								$hotelFacility->is_inactive = !$hotelFacility->is_inactive;
								$hotelFacility->update(array('is_inactive'));
							}
							else
							{
								$hotelFacility = new HotelFacility;
								$hotelFacility->hotel_id = $hotel;
								$hotelFacility->facility_id = $model->id;
								$hotelFacility->save();
							}
						}
					}

					foreach ($old_facilities as $old_facility)
					{
						if (!in_array($old_facility, $model['hotel_id']))
						{
							$hotelFacility = HotelFacility::model()->findByAttributes(array('facility_id' => $model->id, 'hotel_id' => $old_facility));
							$hotelFacility->is_inactive = !$hotelFacility->is_inactive;
							$hotelFacility->update(array('is_inactive'));
						}
					}
				}

				if ($model->save())
					$this->redirect(array('admin'));
			}
		}

		$this->render('update', array(
			'model' => $model,
			//'icons' => $icons,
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
			//	$this->loadModel($id)->delete();
			$hotelFacility = HotelFacility::model()->findByAttributes(
				array(
					'hotel_id' => (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'],
					'facility_id' => $id,
				)
			);

			$hotelFacility->is_inactive = !$hotelFacility->is_inactive;
			$hotelFacility->update(array('is_inactive'));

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
		$dataProvider = new CActiveDataProvider('Facility');
		$this->render('index', array(
			'dataProvider' => $dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model = new Facility('search');
		$model->unsetAttributes();  // clear any default values
		if (isset($_GET['Facility']))
			$model->attributes = $_GET['Facility'];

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
		$model = Facility::model()->findByPk($id);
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
		if (isset($_POST['ajax']) && $_POST['ajax'] === 'facility-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}
