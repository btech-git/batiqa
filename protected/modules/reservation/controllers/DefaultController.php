<?php

class DefaultController extends Controller
{

	public function actionIndex()
	{
		$this->render('index');
	}

	public function actionHotel()
	{
		$dataProvider = Hotel::model()->search();

		$this->render('hotel', array(
			'dataProvider' => $dataProvider,
		));
	}

	public function actionRoom()
	{
		if (!isset($_GET['RoomQuantity'], $_GET['HotelSearch']))
			$this->redirect(array('index'));

		Yii::app()->session->remove('RoomCart');

		$roomCart = array();
		for ($i = 0; $i < $_GET['RoomQuantity']; $i++)
			$roomCart[] = '';

		Yii::app()->session['RoomCart'] = $roomCart;

		$hotel = Hotel::model()->findByPk($_GET['HotelSearch']);

		$this->render('room', array(
			'hotel' => $hotel,
		));
	}

	public function actionBooking()
	{
		if (!isset($_POST['RoomTypeId']))
			$this->redirect(array('index'));

		$roomCart = isset(Yii::app()->session['RoomCart']) ? Yii::app()->session['RoomCart'] : array();

		if (isset($_POST['RoomTypeId']))
		{
			for ($i = 0; $i < count($roomCart); $i++)
				$roomCart[$i] = $_POST['RoomTypeId'];
		}

		Yii::app()->session['RoomCart'] = $roomCart;

		if (isset($_POST['Continue']))
		{
			$this->redirect(array('information'));
		}
		$roomType = RoomType::model();
		$this->render('booking', array(
			'roomType' => $roomType,
			'roomCart' => $roomCart,
		));
	}

	public function actionInformation()
	{
		$billing= $this->instantiate(null);
		
		if (Yii::app()->user->checkAccess('member'))
		{
			$member = Member::model()->findByPk(Yii::app()->user->id);
			if ($member !== null)
			{
				$billing->header->attributes = $member->attributes;
				
				if (isset($_POST['BillingInformation']['special_request'])&& (isset($_POST['BillingInformation']['booking_header_id'])))
				{
					$billing->header->special_request = $_POST['BillingInformation']['special_request'];
					$billing->header->booking_header_id = $_POST['BillingInformation']['booking_header_id'];
					if (isset($_POST['Submit']))
					{
						$this->loadState($billing);
						if ($billing->save(Yii::app()->db))
						{	
							Yii::app()->session['Billing'] = $billing;
							$this->redirect(array('confirm_booking', 'id' => $billing->header->id));
						}
					}
				}
			}
		}
		else
		{
			if (isset($_POST['BillingInformation']))
			{
				$billing->header->attributes = $_POST['BillingInformation'];
				if (isset($_POST['Submit']))
					{
						$this->loadState($billing);
						if ($billing->save(Yii::app()->db))
						{	
							Yii::app()->session['Billing'] = $billing;
							$this->redirect(array('confirm', 'id' => $billing->header->id));
						}
					}
			}
		}

		$this->render('information', array(
			'billing' => $billing,
		));
	}

	public function actionConfirm($id)
	{
		$billing = $this->loadModel($id);
		
        $this->render('confirm_booking', array(
            'billing' => $billing,
        ));
	}
	
	public function instantiate($id)
	{
		if (empty($id))
			$billing = new Billing(new BillingInformation(), array());
		else
		{
			$billing = $this->loadModel($id);
			$billing = new Billing($billing);
		}

		return $billing;
	}

	public function loadModel($id)
	{
		$model = BillingInformation::model()->findByPk($id);
		if ($model === null)
			throw new CHttpException(404, 'The requested page does not exist.');
		return $model;
	}
	
	protected function loadState($billing)
    {
        if (isset($_POST['BillingInformation']))
        {
            $purchaseInvoice->header->attributes = $_POST['BillingInformation'];
        }
    }
}