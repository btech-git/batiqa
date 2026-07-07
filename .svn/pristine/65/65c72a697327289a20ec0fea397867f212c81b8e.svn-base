<?php

class HotelImageController extends Controller {

    /**
     * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
     * using two-column layout. See 'protected/views/layouts/column2.php'.
     */
    public $layout = '/layouts/column1';

    /**
     * @return array action filters
     */
    public function filters() {
        return array(
                'accessControl', // perform access control for CRUD operations
        );
    }

    /**
     * Specifies the access control rules.
     * This method is used by the 'accessControl' filter.
     * @return array access control rules
     */
    public function accessRules() {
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
    public function actionView($id) {
        $this->render('view', array(
            'model' => $this->loadModel($id),
        ));
    }

    /**
     * Creates a new model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     */
    public function actionCreate() {
        $hotelImages = HotelImage::model()->findAllByAttributes(array(
            'is_inactive' => 0,
            'hotel_id' => (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'],
        ));

        $hotel_images_number = count($hotelImages);
        $max_allowed_number = 10;
        $remaining_allowed_number = $max_allowed_number - $hotel_images_number;

        if ($hotel_images_number < $max_allowed_number) {
            $model = new HotelImage;

            if (isset($_POST['Submit'])) {
                $model->images = CUploadedFile::getInstances($model, 'images');
                foreach ($model->images as $image) {
                    $hotelImage = new HotelImage;
                    $hotelImage->hotel_id = (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'];
                    $hotelImage->extension = $image->extensionName;

                    if ($hotelImage->save()) {
                        $path = dirname(Yii::app()->request->scriptFile) . '/images/hotels/' . $hotelImage->filename;
                        $image->saveAs($path);
                        $picture = Yii::app()->image->load($path);
                        $picture->resize(833, 500);
                        $picture->save();
                    }
                }

                $hotelImagePrimary = HotelImage::model()->findByAttributes(array(
                    'is_inactive' => 0,
                    'hotel_id' => (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'],
                    'is_primary_image' => 1));

                if ((!isset($hotelImagePrimary)) | empty($hotelImagePrimary)) {
                    $hotelImagePrimary = HotelImage::model()->findByAttributes(array(
                        'is_inactive' => 0,
                        'hotel_id' => (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'],
                    ));

                    $hotelImagePrimary->is_primary_image = !$hotelImagePrimary->is_primary_image;
                    $hotelImagePrimary->update(array('is_primary_image'));
                }

                $this->redirect(array('admin'));
            }

            $this->render('create', array(
                'model' => $model,
                'hotel_images_number' => $hotel_images_number,
                'max_allowed_number' => $max_allowed_number,
                'remaining_allowed_number' => $remaining_allowed_number
            ));
        } else
            throw new CHttpException(400, 'Maximal allowed number of images has been reached. Please delete or update existing images.');
    }

    /**
     * Updates a particular model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id the ID of the model to be updated
     */
    public function actionUpdate($id) {
        $model = $this->loadModel($id);
        $hotelImage = HotelImage::model()->findByPk($id);

        // Uncomment the following line if AJAX validation is needed
        // $this->performAjaxValidation($model);

        if (isset($_POST['HotelImage'])) {
            $model->attributes = $_POST['HotelImage'];
            $model->images = CUploadedFile::getInstances($model, 'images');

            if ($model->is_primary_image !== $hotelImage->is_primary_image) {
                $hotelImagePrimary = HotelImage::model()->findByAttributes(array(
                    'is_inactive' => 0,
                    'hotel_id' => (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'],
                    'is_primary_image' => $model->is_primary_image));
                $hotelImagePrimary->is_primary_image = !$hotelImagePrimary->is_primary_image;
                $hotelImagePrimary->update(array('is_primary_image'));
            }

            if (isset($model->images)) {
                foreach ($model->images as $image) {
                    $model->extension = $image->extensionName;

                    if ($model->save()) {
                        $path = dirname(Yii::app()->request->scriptFile) . '/images/hotels/' . $model->filename;
                        $image->saveAs($path);
                        $picture = Yii::app()->image->load($path);
                        $picture->resize(833, 500);
                        $picture->save();
                        break;
                    }
                }
            } else
                $model->save();
            $this->redirect(array('admin'));
        }

        $this->render('update', array(
            'model' => $model,
        ));
    }

    /**
     * Deletes a particular model.
     * If deletion is successful, the browser will be redirected to the 'admin' page.
     * @param integer $id the ID of the model to be deleted
     */
    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            // we only allow deletion via POST request
            //$this->loadModel($id)->delete();
            $hotelImage = HotelImage::model()->findByPk($id);
            $hotelImage->is_inactive = !$hotelImage->is_inactive;
            $hotelImage->update(array('is_inactive'));
            //$path = dirname(Yii::app()->request->scriptFile) . '/images/hotels/' . $hotelImage->filename;
            //unlink($path);
            // if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        } else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    /**
     * Lists all models.
     */
    public function actionIndex() {
        $dataProvider = new CActiveDataProvider('HotelImage');
        $this->render('index', array(
            'dataProvider' => $dataProvider,
        ));
    }

    /**
     * Manages all models.
     */
    public function actionAdmin() {

        $model = new HotelImage('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['HotelImage']))
            $model->attributes = $_GET['HotelImage'];

        $this->render('admin', array(
            'model' => $model,
        ));
    }

    /**
     * Returns the data model based on the primary key given in the GET variable.
     * If the data model is not found, an HTTP exception will be raised.
     * @param integer the ID of the model to be loaded
     */
    public function loadModel($id) {
        $model = HotelImage::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    /**
     * Performs the AJAX validation.
     * @param CModel the model to be validated
     */
    protected function performAjaxValidation($model) {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'hotel-image-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }

}