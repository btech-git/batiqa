<?php

class BukingModule extends CWebModule {

    public $loginUrl = array("/buking/login");
	 public $returnLogoutUrl = array("/user/login");
    static private $_admin;
	 static private $_user;
	 static private $_users=array();
	 static private $_userByName=array();
	 static private $_admins;

    public function init() {
        // this method is called when the module is being created
        // you may place code here to customize the module or the application
        // import the module-level models and components
        $this->setImport(array(
            'buking.models.*',
            'buking.components.*',
        ));

        Yii::app()->setComponents(array(
            'errorHandler' => array(
                'errorAction' => 'buking/default/error',
        )));
        
        Yii::app()->user->setStateKeyPrefix('buking_');
		  
        //Yii::app()->theme = 'foundation4';
    }

    public function beforeControllerAction($controller, $action) {
        if (parent::beforeControllerAction($controller, $action)) {
            // this method is called before any module controller action is performed
            // you may place customized code here
             
            if (!isset(Yii::app()->session['hotel'])) {
                Yii::app()->session['hotel'] = Yii::app()->session['hotel_admin_id'];
            }
            if (Yii::app()->controller->id == 'hotel') {
                if ($action->id == 'viewVat' | $action->id == 'updateVat')
                    Yii::app()->session['property'] = 'vat';
                else
                    Yii::app()->session['property'] = 'details';
            }
            elseif (Yii::app()->controller->id == 'inventory') {
                if ($action->id == 'updateAvailability')
                    Yii::app()->session['property'] = 'availability';
                elseif ($action->id == 'updateRate')
                    Yii::app()->session['property'] = 'rate';
                else
                    Yii::app()->session['property'] = 'createInventory';
            }
            else {
                Yii::app()->session['property'] = $controller->id;
            }

            return true;
        } else
            return false;
    }

    public static function isAdmin() {
        if (Yii::app()->buking->isGuest)
            return false;
        else {
            $hotelUserAccesses = HotelUserAccess::model()->findAllByAttributes(array('user_access_id' => Yii::app()->buking->id));
            if (!isset(self::$_admin)) {
                if (count($hotelUserAccesses) == 5)
                    self::$_admin = true;
                else
                    self::$_admin = false;
            }
            return self::$_admin;
        }
    }
	 
	 public static function user($id=0,$clearCache=false) {
        if (!$id&&!Yii::app()->buking->isGuest)
            $id = Yii::app()->buking->id;
		if ($id) {
            if (!isset(self::$_users[$id])||$clearCache)
                self::$_users[$id] = UserAccess::model()->findbyPk($id);
			return self::$_users[$id];
        } else return false;
	}
	 

}
