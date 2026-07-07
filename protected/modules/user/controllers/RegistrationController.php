<?php

class RegistrationController extends Controller
{
	public $defaultAction = 'registration';
	public $emailok;
	public $email;
	/**
	 * Declares class-based actions.
	 */
	public function actions()
	{
		return array(
			'captcha'=>array(
				'class'=>'CCaptchaAction',
				'backColor'=>0xFFFFFF,
			),
		);
	}
	/**
	 * Registration user
	 */
	public function actionRegistration() {
            $model = new RegistrationForm;
				$point = new Point;
            $profile=new Profile;
            $profile->regMode = true;
				
				$profile->hear="";
				$profile->country_id=99;
            
			 //ajax validator
			 if(isset($_POST['ajax']) && $_POST['ajax']==='registration-form')
			 {
				 echo UActiveForm::validate(array($model,$profile));
				 Yii::app()->end();
			}
			
		    if (Yii::app()->user->id) {
		    	$this->redirect(Yii::app()->controller->module->profileUrl);
		    } else {
				if (isset($_POST['step3'])) {
						$this->setPageState('step2', $_POST['Profile']); // save step1 into form state
						$model->attributes = $this->getPageState('step1',array());
						$model->attributes = $_POST['RegistrationForm'];
					//	$profile->attributes = $this->setPageState('step2',array());
						$profile->attributes = ((isset($_POST['Profile'])?$_POST['Profile']:array()));
						//$profile->attributes = $_POST['Profile'];
						if($profile->validate())
							$this->render('/user/form3',array('model'=>$model, 'profile'=>$profile, 'point'=>$point));
						else {
							$this->render('/user/form2',array('model'=>$model, 'profile'=>$profile));
						 }
				}
				elseif (isset($_POST['step2'])) {
						$this->setPageState('step1',$_POST['RegistrationForm']); // save step1 into form state
						$model->attributes = $this->getPageState('step1',array());
						$model->attributes = $_POST['RegistrationForm'];
						$profile->attributes = ((isset($_POST['Profile'])?$_POST['Profile']:array()));
						if($model->validate())
							$this->render('/user/form2',array('model'=>$model, 'profile'=>$profile));
						else {
							$this->render('/user/form1',array('model'=>$model, 'profile'=>$profile));
						 }
				} elseif (isset($_POST['finish'])) {
					 // $this->setPageState('step3',$_POST['Profile']);
					  $model->attributes = $this->getPageState('step1',array()); //get the info from step 1
					  $model->attributes = $_POST['RegistrationForm']; // then the info from step2
					  $model->username=$model->email;
					  //$point->attributes = $_POST['Point'];
					  $profile->attributes = $this->getPageState('step2',array());
					  //$profile->attributes = ((isset($_POST['Profile'])?$_POST['Profile']:array()));
					 $profile->attributes = $_POST['Profile'];
					// $profile=$model->profile;
					  
					  // Join Title First_Name Last_Name
					  $arrayname = array($profile->titleuser, $profile->first_name, $profile->last_name);
					  $comma_separated = implode(" ", $arrayname);
					  $profile->guest_name=$comma_separated;
					  
					  //identify gender from title
					  if ($profile->titleuser=="Mr"){
					 	 $profile->gender='Male';
					  } else {
						 $profile->gender='Female';
					  }
					
					  $profile->membership='BLUE';
					  $point->point=500;
					  $profile->points=$point->point;
					  
					  
					  
					   if($profile->validate())
					{
						$soucePassword = $model->password;
						$model->activkey=UserModule::encrypting(microtime().$model->password);
						$model->password=UserModule::encrypting($model->password);
						$model->verifyPassword=UserModule::encrypting($model->verifyPassword);
						$model->superuser=0;
						$model->status=((Yii::app()->controller->module->activeAfterRegister)?User::STATUS_ACTIVE:User::STATUS_NOACTIVE);
						
						if ($model->save()) {
							$profile->user_id=$model->id;
							$point->id_user=$model->id;
							$point->id_admin=0;
							$point->update_type=5;
							$point->update_time = new CDbExpression('NOW()');
							$profile->save();
							$point->save();
							
							// ====================== ADD MAILCHIMP SUBSCRIBING FUNCTION ============================ //
							//require_once('MCAPI.class.php');
							//===== Batiqa API and LIST ID =====//
							// $api = new MCAPI('0a6eaf81ce2356b932a434cd3ea298f8-us6');
							// $list_id = "960a15f00f";
							// ===== Dummy API and LIST ID =====//
							// $api = new MCAPI('cc370eb72f01787ca9c3db5ae34e5db2-us6');
							// $list_id = "f5785dacc3";						
							// if($api->listSubscribe($list_id, $model->email, '', '', 'false') === true) {
							// }
							// ====================== END MAILCHIMP SUBSCRIBING FUNCTION ============================ //
							
							if (Yii::app()->controller->module->sendActivationMail) {
								$activation_url = $this->createAbsoluteUrl('/user/activation/activation',array("activkey" => $model->activkey, "email" => $model->email));
								UserModule::sendMail($model->email,UserModule::t("You registered from {site_name}",array('{site_name}'=>Yii::app()->name)),UserModule::t("Please activate you account go to {activation_url}",array('{activation_url}'=>$activation_url)),1);
							}
							
							if ((Yii::app()->controller->module->loginNotActiv||(Yii::app()->controller->module->activeAfterRegister&&Yii::app()->controller->module->sendActivationMail==false))&&Yii::app()->controller->module->autoLogin) {
									$identity=new UserIdentity($model->username,$soucePassword);
									$identity->authenticate();
									Yii::app()->user->login($identity,0);
									$this->redirect(Yii::app()->controller->module->returnUrl);
									//$this->redirect(Yii::app()->controller->module->returnUrl);
							} else {
								if (!Yii::app()->controller->module->activeAfterRegister&&!Yii::app()->controller->module->sendActivationMail) {
									Yii::app()->user->setFlash('registration',UserModule::t("Thank you for your registration. Contact Admin to activate your account."));
								} elseif(Yii::app()->controller->module->activeAfterRegister&&Yii::app()->controller->module->sendActivationMail==false) {
									Yii::app()->user->setFlash('registration',UserModule::t("Thank you for your registration. Please {{login}}.",array('{{login}}'=>CHtml::link(UserModule::t('Login'),Yii::app()->controller->module->loginUrl))));
								} elseif(Yii::app()->controller->module->loginNotActiv) {
									Yii::app()->user->setFlash('registration',UserModule::t("Thank you for your registration. Please check your email or login."));
								} else {
									Yii::app()->user->setFlash('registration',UserModule::t("Thank you for your registration. Please check your email."));
								}
								$this->refresh();
							}
						} else $profile->validate();
					} 
					  else 
						 $this->render('/user/form3',array('model'=>$model, 'profile'=>$profile, 'point'=>$point)); 
				} else { // this is the default, first time (step1)
					  $this->render('/user/form1',array('model'=>$model, 'profile'=>$profile));
				}
		    	// if(isset($_POST['RegistrationForm'])) {
					// $model->attributes=$_POST['RegistrationForm'];
					// $model->username=$model->email;
					// $emailok=$model->email;
					// $profile->attributes=((isset($_POST['Profile'])?$_POST['Profile']:array()));
					//$profile=$model->profile;
		
					//join Title First_Name Last_Name
					// $arrayname = array($profile->titleuser, $profile->first_name, $profile->last_name);
					// $comma_separated = implode(" ", $arrayname);
					// $profile->guest_name=$comma_separated;
					
					//identify gender from title
					// if ($profile->titleuser=="Mr"){
						// $profile->gender='Male';
					// } else {
						// $profile->gender='Female';
					// }
					
					// $profile->membership='BLUE';
					
					// if($model->validate()&&$profile->validate())
					// {
						// $soucePassword = $model->password;
						// $model->activkey=UserModule::encrypting(microtime().$model->password);
						// $model->password=UserModule::encrypting($model->password);
						// $model->verifyPassword=UserModule::encrypting($model->verifyPassword);
						// $model->superuser=0;
						// $model->status=((Yii::app()->controller->module->activeAfterRegister)?User::STATUS_ACTIVE:User::STATUS_NOACTIVE);
						
						// if ($model->save()) {
							// $profile->user_id=$model->id;
							// $profile->save();
							// if (Yii::app()->controller->module->sendActivationMail) {
								// $activation_url = $this->createAbsoluteUrl('/user/activation/activation',array("activkey" => $model->activkey, "email" => $model->email));
								// UserModule::sendMail($model->email,UserModule::t("You registered from {site_name}",array('{site_name}'=>Yii::app()->name)),UserModule::t("Please activate you account go to {activation_url}",array('{activation_url}'=>$activation_url)));
							// }
							
							// if ((Yii::app()->controller->module->loginNotActiv||(Yii::app()->controller->module->activeAfterRegister&&Yii::app()->controller->module->sendActivationMail==false))&&Yii::app()->controller->module->autoLogin) {
									// $identity=new UserIdentity($model->username,$soucePassword);
									// $identity->authenticate();
									// Yii::app()->user->login($identity,0);
									//$this->redirect(Yii::app()->controller->module->returnUrl);
									// $this->redirect(Yii::app()->controller->module->returnUrl);
							// } else {
								// if (!Yii::app()->controller->module->activeAfterRegister&&!Yii::app()->controller->module->sendActivationMail) {
									// Yii::app()->user->setFlash('registration',UserModule::t("Thank you for your registration. Contact Admin to activate your account."));
								// } elseif(Yii::app()->controller->module->activeAfterRegister&&Yii::app()->controller->module->sendActivationMail==false) {
									// Yii::app()->user->setFlash('registration',UserModule::t("Thank you for your registration. Please {{login}}.",array('{{login}}'=>CHtml::link(UserModule::t('Login'),Yii::app()->controller->module->loginUrl))));
								// } elseif(Yii::app()->controller->module->loginNotActiv) {
									// Yii::app()->user->setFlash('registration',UserModule::t("Thank you for your registration. Please check your email or login."));
								// } else {
									// Yii::app()->user->setFlash('registration',UserModule::t("Thank you for your registration. Please check your email."));
								// }
								// $this->refresh();
							// }
						// }
					// } else $profile->validate();
				// }
			    // $this->render('/user/registration2',array('model'=>$model,'profile'=>$profile));
		    }
	}
}