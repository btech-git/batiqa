<?php

class SiteController extends Controller
{
	/**
	 * Declares class-based actions.
	 */
	public function actions()
	{
		return array(
			// captcha action renders the CAPTCHA image displayed on the contact page
			'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xFFFFFF,
			),
			// page action renders "static" pages stored under 'protected/views/site/pages'
			// They can be accessed via: index.php?r=site/page&view=FileName
			'page'=>array(
				'class'=>'CViewAction',
			),
		);
	}

	/**
	 * This is the default 'index' action that is invoked
	 * when an action is not explicitly requested by users.
	 */
	public function actionIndex()
	{
		$member = Member::model()->findByPk(Yii::app()->user->id);
		
		$model = new MainLoginForm;
		
		if(isset($_POST['ajax']) && $_POST['ajax']==='login-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}

		if(isset($_POST['MainLoginForm']))
		{
			$model->attributes=$_POST['MainLoginForm'];
			
			if($model->validate() && $model->login())
				$this->redirect(array('/member/profile', 'id' =>  Yii::app()->user->id));
		}

		$_SESSION['yii_lang'] = Yii::app()->getLanguage();
		
		$this->render('login',array(
			'model'=>$model, 
			'member' => $member,
		));	
	}
	/**
	 * This is the action to handle external exceptions.
	 */
	public function actionError()
	{
		if($error=Yii::app()->errorHandler->error)
		{
			if(Yii::app()->request->isAjaxRequest)
				echo $error['message'];
			else
				$this->render('error', $error);
		}
	}

	/**
	 * Displays the contact page
	 */
	public function actionContact()
	{
		$model=new ContactForm;
		if(isset($_POST['ContactForm']))
		{
			$model->attributes=$_POST['ContactForm'];
			if($model->validate())
			{
				$name='=?UTF-8?B?'.base64_encode($model->name).'?=';
				$subject='=?UTF-8?B?'.base64_encode($model->subject).'?=';
				$headers="From: $name <{$model->email}>\r\n".
					"Reply-To: {$model->email}\r\n".
					"MIME-Version: 1.0\r\n".
					"Content-type: text/plain; charset=UTF-8";

				mail(Yii::app()->params['adminEmail'],$subject,$model->body,$headers);
				Yii::app()->user->setFlash('contact','Thank you for contacting us. We will respond to you as soon as possible.');
				$this->refresh();
			}
		}
		$this->render('contact',array('model'=>$model));
	}

	/**
	 * Displays the login page
	 */
	public function actionLogin()
	{
//		$model=new LoginForm;
//
//		// if it is ajax validation request
//		if(isset($_POST['ajax']) && $_POST['ajax']==='login-form')
//		{
//			echo CActiveForm::validate($model);
//			Yii::app()->end();
//		}
//
//		// collect user input data
//		if(isset($_POST['LoginForm']))
//		{
//			$model->attributes=$_POST['LoginForm'];
//			// validate user input and redirect to the previous page if valid
//			if($model->validate() && $model->login())
//				$this->redirect(Yii::app()->user->returnUrl);
//				//$this->redirect(Yii::app()->homeUrl.'?r=site/bebatiqa&language='.Yii::app()->getLanguage());
//				$this->redirect(Yii::app()->homeUrl.'?r=user/profile&language='.Yii::app()->getLanguage());
//				$_SESSION['favcolor'] = 'green';
//				$_SESSION['uemail'] = Yii::app()->user->name;
//				$_SESSION['ufname'] = Yii::app()->user->first_name." ".Yii::app()->user->last_name;
//		}
//		// display the login form
//		$this->render('login',array('model'=>$model));
	}

	/**
	 * Logs out the current user and redirect to homepage.
	 */
	public function actionLogout()
	{
		Yii::app()->user->logout(false);
		$this->redirect(Yii::app()->homeUrl.'?r=site/index&language='.Yii::app()->getLanguage());
	}
	
	public function actionBeBatiqa()
	{
		// renders the view file 'protected/views/site/index.php'
		// using the default layout 'protected/views/layouts/main.php'
		$this->render('be-batiqa');
	}
	
	public function actionOffers()
	{
		// renders the view file 'protected/views/site/index.php'
		// using the default layout 'protected/views/layouts/main.php'
		$this->render('offers');
	}
	
	public function actionAbout()
	{
		// renders the view file 'protected/views/site/index.php'
		// using the default layout 'protected/views/layouts/main.php'
		$this->render('about');
	}
	
	public function actionCareer()
	{
		// renders the view file 'protected/views/site/index.php'
		// using the default layout 'protected/views/layouts/main.php'
		$this->render('career');
	}
	
	public function actionLocation()
	{
		// renders the view file 'protected/views/site/index.php'
		// using the default layout 'protected/views/layouts/main.php'
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/quickpager.jquery.js');
		Yii::app()->clientScript->registerScriptFile('https://maps.googleapis.com/maps/api/js?sensor=false');
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/infobox.js');
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/googlemaps.js');
		$this->render('location');	
	}
	
	public function actionHotel($q='BTQ001'){
					
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/lightbox.js');
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/jquery.jcarousel.min.js');
		Yii::app()->clientScript->registerScriptFile('https://maps.googleapis.com/maps/api/js?sensor=false');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/lightbox.css');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/tango/skin.css');
               
                $hotel = Hotel::model()->findByAttributes(array('code'=>$q));
                $criteria = new CDbCriteria;
                $criteria->together = true;
                $criteria->with = array('hotel');
                $criteria->compare('hotel.code', $q);
                             
                $hotel_primary_image = HotelImage::model()->findByAttributes(array('is_inactive'=>0, 'is_primary_image'=>1),$criteria);
	        $hotel_images = HotelImage::model()->findAllByAttributes(array('is_inactive'=>0, 'is_primary_image'=>0),$criteria);
                
                $criteriaRoom = new CDbCriteria;
                $criteriaRoom->together = true;
                $criteriaRoom->with = array('hotel', 'roomType');
                $criteriaRoom->compare('hotel.code', $q);
                $hotel_room_types = HotelRoomType::model()->findAllByAttributes(array('is_inactive'=>0), $criteriaRoom);
               
                $hotel_facilities = HotelFacility::model()->findAllByAttributes(array('is_inactive'=>0), $criteria);
                $this->render('hotel', array(
                    'q'=>$q,
                    'hotel'=>$hotel,
                    'hotel_primary_image'=>$hotel_primary_image,
                    'hotel_images'=>$hotel_images,
                    'hotel_room_types'=>$hotel_room_types,
                    'hotel_facilities'=>$hotel_facilities));
	}
	public function actionReservation($q='HT00000001'){
					
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/lightbox.js');
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/jquery.jcarousel.min.js');
		Yii::app()->clientScript->registerScriptFile('https://maps.googleapis.com/maps/api/js?sensor=false');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/lightbox.css');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/tango/skin.css');
		
		$this->render('reservation', array('q'=>$q));
	}
	public function actionReservation2($q='HT00000001'){
					
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/lightbox.js');
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/jquery.jcarousel.min.js');
		Yii::app()->clientScript->registerScriptFile('https://maps.googleapis.com/maps/api/js?sensor=false');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/lightbox.css');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/tango/skin.css');
		
		$this->render('reservation2', array('q'=>$q));
	}
	public function actionReservation3($q='HT00000001'){
					
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/lightbox.js');
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/jquery.jcarousel.min.js');
		Yii::app()->clientScript->registerScriptFile('https://maps.googleapis.com/maps/api/js?sensor=false');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/lightbox.css');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/tango/skin.css');
		
		$this->render('reservation3', array('q'=>$q));
	}
	public function actionReservation4($q='HT00000001'){
					
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/lightbox.js');
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/jquery.jcarousel.min.js');
		Yii::app()->clientScript->registerScriptFile('https://maps.googleapis.com/maps/api/js?sensor=false');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/lightbox.css');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/tango/skin.css');
		
		$this->render('reservation4', array('q'=>$q));
	}
	public function actionReservation5($q='HT00000001'){
					
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/lightbox.js');
		Yii::app()->clientScript->registerScriptFile(Yii::app()->baseUrl.'/js/jquery.jcarousel.min.js');
		Yii::app()->clientScript->registerScriptFile('https://maps.googleapis.com/maps/api/js?sensor=false');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/lightbox.css');
		Yii::app()->getClientScript()->registerCssFile(Yii::app()->request->baseUrl.'/css/tango/skin.css');
		
		$this->render('reservation5', array('q'=>$q));
	}
	
	public function loadModel($id)
	{
		$member = Member::model()->findByPk($id);
		if ($member === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $member;
	}
	
	
}