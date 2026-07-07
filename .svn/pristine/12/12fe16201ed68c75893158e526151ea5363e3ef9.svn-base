<?php

class ReportController extends Controller
{
	public $layout = '/layouts/main';
	
	public function actionIndex()
	{
		if(!Yii::app()->user->isGuest)
			//$this->redirect(array('/buking/hotel/view', 'id'=>Yii::app()->session['hotel_admin_id']));
			$this->render('index');
		else
			$this->redirect(array('/buking/login'));
	}
	

}