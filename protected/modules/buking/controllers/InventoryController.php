<?php

class InventoryController extends Controller {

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
    public function accessRules()
	{
		return array(
			array('allow',
				'actions' => array('update','rateUpdate'),
				'roles' => array('inventoryUpdate'),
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

        $model = new Inventory;

        $criteria = new CDbCriteria;
        $criteria->together = true;
        $criteria->with = array('hotelRoomType');
        $criteria->compare('hotelRoomType.hotel_id', (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id']);

        $hotelRoomTypePackageIds = HotelRoomTypePackage::model()->findAll($criteria);

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);
        if (isset($_POST['Inventory'])) {
            $model->attributes = $_POST['Inventory'];
            $dateinit = date($model->date_from);
            $dateend = date($model->date_to);

            if ($model->validate()) {
                while (strtotime($dateinit) <= strtotime($dateend)) {
                    $inventory = new Inventory;
                    $inventory->attributes = $_POST['Inventory'];
                    $inventory->date_on = $dateinit;
                    $inventory->save();

                    $dateinit = date("Y-m-d", strtotime("+1 day", strtotime($dateinit)));
                }
                $this->redirect(array('admin'));
            }
        }

        $this->render('create', array(
            'model' => $model,
            'hotelRoomTypePackageIds' => $hotelRoomTypePackageIds,
        ));
    }

    public function actionUpdateAvailability() {

        //$model=$this->loadModel($id);
        $model = new Inventory;

        $inventories = Inventory::model()->findAll();
        $inventoriesPackageIds = array();
        foreach ($inventories as $i => $inventory) {
            array_push($inventoriesPackageIds, $inventory->hotel_room_type_package_id);
        }

        $criteria = new CDbCriteria;
        $criteria->together = true;
        $criteria->with = array('hotelRoomType');
        $criteria->compare('hotelRoomType.hotel_id', (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id']);
        $criteria->addInCondition('t.id', $inventoriesPackageIds);

        $hotelRoomTypePackageIds = HotelRoomTypePackage::model()->findAll($criteria);
        //if ($hotelRoomTypePackageIds !== null) {
        $this->performAjaxValidationUpdate($model);
        if (isset($_POST['Inventory'])) {
            $model->attributes = $_POST['Inventory'];
            $dateinit = date($model->date_from);
            $dateend = date($model->date_to);

            $inventories = Inventory::model()->findAllByAttributes(array('hotel_room_type_package_id' => $model->hotel_room_type_package_id), 'date_on BETWEEN :dateinit AND :dateend', array('dateinit' => $dateinit, 'dateend' => $dateend));

            if ($model->validate()) {

                foreach ($inventories as $i => $inventory) {
                    if ($inventory->availability != $model->availability) {
                        $inventory->availability = $model->availability;
                        $inventory->update(array('availability'));
                    }
                }

                $this->redirect(array('admin'));
            }
        }

        $this->render('update', array(
            'model' => $model,
            'hotelRoomTypePackageIds' => $hotelRoomTypePackageIds,
        ));
//        } else
//            throw new CHttpException(400, 'Data is not available! Please add first.');
        // Uncomment the following line if AJAX validation is needed
    }

    public function actionUpdate() {

        Yii::app()->session['hotel'] = Yii::app()->session['hotel_admin_id'];

        $modelMass = new Inventory;
        $modelDaily = new Inventory;
        //$modelDaily = new Inventory;
        $hotel_id = (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'];

        $criteria = new CDbCriteria;
        $criteria->together = true;
        $criteria->with = array('hotelRoomType');
        $criteria->compare('hotelRoomType.hotel_id', $hotel_id);

        $hotelRoomTypePackageIds = HotelRoomTypePackage::model()->findAll($criteria);
        $hotel_room_type_package_ids = array();
        foreach ($hotelRoomTypePackageIds as $hotelRoomTypePackageId) {
            $hotel_room_type_package_ids[] = $hotelRoomTypePackageId->id;
        }

        $criteriaInventory = new CDbCriteria;
        $criteriaInventory->addInCondition('hotel_room_type_package_id', $hotel_room_type_package_ids);

        $modelMass->hotel_room_type_package_id = $hotel_room_type_package_ids[0];
        $modelDaily->hotel_room_type_package_id = $hotel_room_type_package_ids[0];

        $inventories = Inventory::model()->findAll($criteriaInventory);

        $this->performAjaxValidationMass($modelMass);
        $this->performAjaxValidationDaily($modelDaily);
        if (isset($_POST['Inventory'])) {
            if (isset($_POST['mass_submit'])) {
                
                $modelMass->attributes = $_POST['Inventory'];
                $date_init = date($modelMass->date_from);
                $date_end = date($modelMass->date_to);
                $modelMass->days = $_POST['Inventory']['days'];

                if ($modelMass->validate()) {

                    while (strtotime($date_init) <= strtotime($date_end)) {
                        foreach ($modelMass->days as $day) {
                            if (stripos(date("D", strtotime($date_init)), $day) !== false) {

                                $data_inventory = Inventory::model()->findByAttributes(array(
                                    'hotel_room_type_package_id' => $modelMass->hotel_room_type_package_id,
                                    'date_on' => $date_init,
                                    'is_inactive' => 0));

                                if ($data_inventory === null) {
                                    $newInventory = new Inventory;
                                    $newInventory->attributes = $_POST['Inventory'];
                                    $newInventory->date_on = $date_init;
                                    $newInventory->save();
                                } else {
                                    $data_inventory->availability = $modelMass->availability;
                                    $data_inventory->update(array('availability'));
                                }
                            }
                        }
                        $date_init = date("Y-m-d", strtotime("+1 day", strtotime($date_init)));
                    }
                    $this->redirect(array('update'));
                }
                // }
            } else {
                // if (isset($_POST['Inventory'])) {
                $modelDaily->attributes = $_POST['Inventory'];
                $date_init = date($modelDaily->date_on);
                $modelDaily->availability = $_POST['Inventory']['availability'];
                foreach ($modelDaily->availability as $dateon => $availability) {
                   
                    $data_inventoryy = Inventory::model()->findByAttributes(array(
                        'hotel_room_type_package_id' => $modelDaily->hotel_room_type_package_id,
                        'date_on' => $dateon,
                        'is_inactive' => 0));

                    if ($data_inventoryy === null)
                        {
                            $inventory = new Inventory;
                            $inventory->attributes = $_POST['Inventory'];
                            $inventory->hotel_room_type_package_id = $modelDaily->hotel_room_type_package_id;
                            $inventory->date_on = $dateon;
                            $inventory->availability = $availability;
                            $inventory->save();
                            
                        } 
                    else {
                        if ($data_inventoryy->availability != $availability) {
                            

                            $data_inventoryy->availability = $availability;
                            $data_inventoryy->update(array('availability'));
                            
                        }
                    }
                }


                $this->redirect(array('update'));
            }
        }

        $this->render('update', array('modelMass' => $modelMass, 'modelDaily' => $modelDaily, 'hotelRoomTypePackageIds' => $hotelRoomTypePackageIds, 'hotel_room_type_package_ids' => $hotel_room_type_package_ids));
    }
	
	public function actionRateUpdate() {

        Yii::app()->session['hotel'] = Yii::app()->session['hotel_admin_id'];

        $modelMass = new Inventory;
        $modelDaily = new Inventory;
        //$modelDaily = new Inventory;
        $hotel_id = (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'];

        $criteria = new CDbCriteria;
        $criteria->together = true;
        $criteria->with = array('hotelRoomType');
        $criteria->compare('hotelRoomType.hotel_id', $hotel_id);

        $hotelRoomTypePackageIds = HotelRoomTypePackage::model()->findAll($criteria);
        $hotel_room_type_package_ids = array();
        foreach ($hotelRoomTypePackageIds as $hotelRoomTypePackageId) {
            $hotel_room_type_package_ids[] = $hotelRoomTypePackageId->id;
        }

        $criteriaInventory = new CDbCriteria;
        $criteriaInventory->addInCondition('hotel_room_type_package_id', $hotel_room_type_package_ids);

        $modelMass->hotel_room_type_package_id = $hotel_room_type_package_ids[0];
        $modelDaily->hotel_room_type_package_id = $hotel_room_type_package_ids[0];

        $inventories = Inventory::model()->findAll($criteriaInventory);

        $this->performAjaxValidationMass($modelMass);
        $this->performAjaxValidationDaily($modelDaily);
        if (isset($_POST['Inventory'])) {
            if (isset($_POST['mass_submit'])) {
                
                $modelMass->attributes = $_POST['Inventory'];
                $date_init = date($modelMass->date_from);
                $date_end = date($modelMass->date_to);
                $modelMass->days = $_POST['Inventory']['days'];

                if ($modelMass->validate()) {

                    while (strtotime($date_init) <= strtotime($date_end)) {
                        foreach ($modelMass->days as $day) {
                            if (stripos(date("D", strtotime($date_init)), $day) !== false) {

                                $data_inventory = Inventory::model()->findByAttributes(array(
                                    'hotel_room_type_package_id' => $modelMass->hotel_room_type_package_id,
                                    'date_on' => $date_init,
                                    'is_inactive' => 0));

                                if ($data_inventory === null) {
                                    $newInventory = new Inventory;
                                    $newInventory->attributes = $_POST['Inventory'];
                                    $newInventory->date_on = $date_init;
                                    $newInventory->save();
                                } else {
                                    $data_inventory->rate = $modelMass->rate;
                                    $data_inventory->update(array('rate'));
                                }
                            }
                        }
                        $date_init = date("Y-m-d", strtotime("+1 day", strtotime($date_init)));
                    }
                    $this->redirect(array('rateUpdate'));
                }
                // }
            } else {
                // if (isset($_POST['Inventory'])) {
                $modelDaily->attributes = $_POST['Inventory'];
                $date_init = date($modelDaily->date_on);
                $modelDaily->rate = $_POST['Inventory']['rate'];
                foreach ($modelDaily->rate as $dateon => $rate) {
                   
                    $data_inventoryy = Inventory::model()->findByAttributes(array(
                        'hotel_room_type_package_id' => $modelDaily->hotel_room_type_package_id,
                        'date_on' => $dateon,
                        'is_inactive' => 0));

                    if ($data_inventoryy === null)
                        {
                            $inventory = new Inventory;
                            $inventory->attributes = $_POST['Inventory'];
                            $inventory->hotel_room_type_package_id = $modelDaily->hotel_room_type_package_id;
                            $inventory->date_on = $dateon;
                            $inventory->rate = $rate;
                            $inventory->save();
                            
                        } 
                    else {
                        if ($data_inventoryy->rate != $rate) {
                            

                            $data_inventoryy->rate = $rate;
                            $data_inventoryy->update(array('rate'));
                            
                        }
                    }
                }


                $this->redirect(array('rateUpdate'));
            }
        }

        $this->render('rate_update', array('modelMass' => $modelMass, 'modelDaily' => $modelDaily, 'hotelRoomTypePackageIds' => $hotelRoomTypePackageIds, 'hotel_room_type_package_ids' => $hotel_room_type_package_ids));
    }

    public function actionUpdateRate() {

        //$model=$this->loadModel($id);
        $model = new Inventory;

        $inventories = Inventory::model()->findAll();
        $inventoriesPackageIds = array();
        foreach ($inventories as $i => $inventory) {
            array_push($inventoriesPackageIds, $inventory->hotel_room_type_package_id);
        }

        $criteria = new CDbCriteria;
        $criteria->together = true;
        $criteria->with = array('hotelRoomType');
        $criteria->compare('hotelRoomType.hotel_id', (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id']);
        $criteria->addInCondition('t.id', $inventoriesPackageIds);

        $hotelRoomTypePackageIds = HotelRoomTypePackage::model()->findAll($criteria);
        //if ($hotelRoomTypePackageIds !== null) {
        $this->performAjaxValidationUpdate($model);
        if (isset($_POST['Inventory'])) {
            $model->attributes = $_POST['Inventory'];
            $dateinit = date($model->date_from);
            $dateend = date($model->date_to);

            $inventories = Inventory::model()->findAllByAttributes(array('hotel_room_type_package_id' => $model->hotel_room_type_package_id), 'date_on BETWEEN :dateinit AND :dateend', array('dateinit' => $dateinit, 'dateend' => $dateend));

            if ($model->validate()) {

                foreach ($inventories as $i => $inventory) {
                    if ($inventory->rate != $model->rate) {
                        $inventory->rate = $model->rate;
                        $inventory->update(array('availability'));
                    }
                }

                $this->redirect(array('admin'));
            }
        }

        $this->render('update', array(
            'model' => $model,
            'hotelRoomTypePackageIds' => $hotelRoomTypePackageIds,
        ));
//        } else
//            throw new CHttpException(400, 'Data is not available! Please add first.');
        // Uncomment the following line if AJAX validation is needed
    }

    /**
     * Deletes a particular model.
     * If deletion is successful, the browser will be redirected to the 'admin' page.
     * @param integer $id the ID of the model to be deleted
     */
    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            // we only allow deletion via POST request
            $this->loadModel($id)->delete();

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
        $dataProvider = new CActiveDataProvider('Inventory');
        $this->render('index', array(
            'dataProvider' => $dataProvider,
        ));
    }

    /**
     * Manages all models.
     */
    public function actionAdmin() {
        $model = new Inventory('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Inventory']))
            $model->attributes = $_GET['Inventory'];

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
        $model = Inventory::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    /**
     * Performs the AJAX validation.
     * @param CModel the model to be validated
     */
    protected function performAjaxValidationMass($model) {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'mass-availability-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }

    protected function performAjaxValidationDaily($model) {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'daily-availability-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }

    protected function performAjaxValidationUpdate($model) {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'inventory-update-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }

}
