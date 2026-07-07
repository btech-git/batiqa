<?php

class LocationController extends Controller {

    public function actionIndex($string = '', array $category = array()) {
        //$this->render('index');
        $criteria = new CDbCriteria();
        if (strlen($string) > 0)
            $criteria->addSearchCondition('name', $string, true, 'OR');
        if (count($category) > 0)
            $criteria->addInCondition('area_eng', $category);

        $dataProvider = new CActiveDataProvider('Hotel', array('criteria' => $criteria,));
        
        $this->render('index', array(
            'dataProvider' => $dataProvider,
            //'hotel'=>$hotel,
        ));
    }

    public function actionView($id) {
        $model = new Hotel;
        $this->render('view', array(
            'model' => $this->loadModel($id),
        ));
    }

    public function loadModel($id) {
        $model = Hotel::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    // Uncomment the following methods and override them if needed
    /*
      public function filters()
      {
      // return the filter configuration for this controller, e.g.:
      return array(
      'inlineFilterName',
      array(
      'class'=>'path.to.FilterClass',
      'propertyName'=>'propertyValue',
      ),
      );
      }

      public function actions()
      {
      // return external action classes, e.g.:
      return array(
      'action1'=>'path.to.ActionClass',
      'action2'=>array(
      'class'=>'path.to.AnotherActionClass',
      'propertyName'=>'propertyValue',
      ),
      );
      }
     */
}