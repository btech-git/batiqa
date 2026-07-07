<?php

class HotelController extends Controller {

    public function actionIndex() {
        $this->render('index');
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

    public function actionSearch($string = '', array $category = array(), $hotel_name='') {
        //$this->render('index');
        $criteria = new CDbCriteria();
       /* if (strlen($string) > 0)
        {
            $criteria->addSearchCondition('name', $string, true, 'OR');
        }
        if (count($category) > 0)
        {
            $criteria->addInCondition('area_eng', $category);
        }*/
      $criteria = (isset($_GET['hotel_name'])) ? 
             array(
            'condition'=>'id='.$_GET['hotel_name'],
            'order'=>'name ASC',
             ) :  $criteria = array(
                  'order'=>'name ASC',
             );
        

        $dataProvider = new CActiveDataProvider('Hotel', array('criteria' => $criteria,));

        $this->render('search', array(
            'dataProvider' => $dataProvider,
                //'hotel'=>$hotel,
        ));
    }

}