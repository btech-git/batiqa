<?php
/**
 * RegistrationForm class.
 * RegistrationForm is the data structure for keeping
 * user registration form data. It is used by the 'registration' action of 'UserController'.
 */
class EmailRegister extends CActiveRecord {
	
	public $email;
	
	public function tableName()
	{
		return '{{users}}';
	}
	
	public function rules() {
		$rules = array(
			array('email', 'required'),
			array('email', 'safe'),
			array('email', 'email'),
			array('email', 'unique', 'message' => UserModule::t("This user's email address already exists.")),
		);
		return $rules;
	}
	
}