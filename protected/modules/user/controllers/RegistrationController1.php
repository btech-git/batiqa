<?php

class RegistrationController extends Controller
{
	public $defaultAction = 'registration';
	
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
            $profile=new Profile;
            $profile->regMode = true;
				
	// ajax validator
	if(isset($_POST['ajax']) && $_POST['ajax']==='registration-form')
		{
			echo UActiveForm::validate(array($model,$profile));
			ii::app()->end();
		}
				
	 if (isset($_POST['cancel'])) {
		$this->redirect(array('loginUrl'));
		elseif (isset($_POST['step2'])) {
			$this->setPageState('step1',$_POST['RegistrationForm']); // save step1 into form state
			
            
	}
	
	// public function behaviors(){
                // return array_merge(parent::behaviors(),array(
                        // 'wizard'=>array(
                                // 'class'=>'ext.behaviors.WizardBehavior',
                                // 'actions'=>array(
                                        // array('initial'),
                                        // array('search'),
                                        // array('result'),
                                        // array('locate'),
                                        // array('confirm'),
                                        // array('complete'),
                                // ),
                        // ),
                // ));
        // }
		  
	// public function behaviors() {
		// return array(
		// 'wizard'=>array(
		// 'class'=>'ext.behaviors.WizardBehavior',
		// 'steps'=>array('step1','step2',…,'stepN'),
		//other wizard configuration
		// )
		// );
		// }
		
	// public function actionWizard($step=null) {
		// $this->pageTitle = 'Registration Wizard';
		// $this->process($step);
	// }
	
	
}