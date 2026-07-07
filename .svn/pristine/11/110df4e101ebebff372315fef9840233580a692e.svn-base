<?php

class DefaultController extends Controller
{
	public $layout = '/layouts/main';
	
	public function actionIndex()
	{
		if(!Yii::app()->buking->isGuest)
			//$this->redirect(array('/buking/hotel/view', 'id'=>Yii::app()->session['hotel_admin_id']));
			$this->render('index');
		else
			$this->redirect(array('/buking/login'));
	}
	public function actionSetSession($hotel_session_id, $c_id, $act_id, $redirect_url)
	{
		Yii::app()->session['hotel'] = $hotel_session_id;
		if ($act_id != 'admin') 
		{
			if ($c_id == 'hotel')
				$redirect_url = array('/buking/'.$c_id.'/'.$act_id, 'id'=>$hotel_session_id);
			elseif ($c_id == 'letter')
				$redirect_url = array('/buking/'.$c_id.'/'.$act_id, 'id'=>Letter::model()->findByAttributes(array('hotel_id'=> $hotel_session_id))->id);
			elseif ($c_id == 'inventory')
                                $redirect_url = array('/buking/'.$c_id.'/'.$act_id);
                        else
				$redirect_url = array('/buking/'.$c_id.'/admin');
		}	
		$this->redirect($redirect_url);
	}
	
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

}