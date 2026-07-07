<?php

class RecoveryController extends Controller
{
	public $defaultAction = 'recovery';
	
	/**
	 * Recovery password
	 */
public function actionRecovery()
	{
		$member = new Member;
		$member->scenario = 'forgotPassword';
		
		if (isset($_POST['Member']))
		{
			$member->attributes = $_POST['Member'];

			if ($member->validate(array('email')))
			{
				$member = Member::model()->active()->findByAttributes(array('email' => $member->email));
				if ($member !== null)
				{
					$headers = "Content-type: text/html;charset=iso-8859-1\r\nFrom: ".Yii::app()->params['adminEmail']."\r\nReply-To: ".Yii::app()->params['adminEmail'];
					$message = CHtml::openTag('html') . CHtml::openTag('body') .
						'Click the following link to reset your password:' . CHtml::tag('br') .
						CHtml::link('Reset Password', CController::createAbsoluteUrl('reset', array('id' => $member->id, 'token' => $member->activation_number))) .
						CHtml::closeTag('body') . CHtml::closeTag('html');
					mail($member->email, 'Inquiry From Natashine', $message, $headers);
					
					Yii::app()->user->setFlash('forgot', 'Your request has been sent to your email.');
					$this->redirect(array('recovery', 'name' => 'forgotMessage'));
				}
				else
					$member->addError('email', 'Email is invalid.');
			}
		}

		$this->render('/user/recovery', array(
			'member' => $member,
		));
	}

}