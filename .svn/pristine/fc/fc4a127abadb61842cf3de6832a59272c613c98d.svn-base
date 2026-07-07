<?php

class MemberModule extends CWebModule
{
	public $returnUrl = array("/member/profile");
	
	public function init()
	{
		// this method is called when the module is being created
		// you may place code here to customize the module or the application

		// import the module-level models and components
		$this->setImport(array(
			'member.models.*',
			'member.components.*',
		));
	}

	public function beforeControllerAction($controller, $action)
	{
		if(parent::beforeControllerAction($controller, $action))
		{
			// this method is called before any module controller action is performed
			// you may place customized code here
			return true;
		}
		else
			return false;
	}
	
	public static function t($str='',$params=array(),$dic='user') {
		if (Yii::t("MemberModule", $str)==$str)
		    return Yii::t("MemberModule.".$dic, $str, $params);
        else
            return Yii::t("MemberModule", $str, $params);
	}
}
