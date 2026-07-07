<?php

// uncomment the following to define a path alias
// Yii::setPathOfAlias('local','path/to/local-folder');
// This is the main Web application configuration. Any writable
// CWebApplication properties can be configured here.
Yii::setPathOfAlias('cleditor', dirname(__FILE__) . '/../extensions/cleditor');
return array(
    'basePath' => dirname(__FILE__) . DIRECTORY_SEPARATOR . '..',
    'name' => 'Batiqa Hotels',
    // preloading 'log' component
    'preload' => array('log'),
    // autoloading model and component classes
    'import' => array(
        'application.models.*',
        'application.components.*',
        'application.modules.user.models.*',
        'application.modules.user.components.*',
        'application.modules.buking.models.*',
        'application.modules.buking.components.*',
    ),
    'sourceLanguage' => 'en',
    'language' => 'id',
    'modules' => array(
        // uncomment the following to enable the Gii tool

        'gii' => array(
            'class' => 'system.gii.GiiModule',
            'password' => '',
        // If removed, Gii defaults to localhost only. Edit carefully to taste.
        //'ipFilters'=>array('127.0.0.1','::1'),
        ),
        #...
        'user' => array(
            # encrypting method (php hash function)
            'hash' => 'md5',
            ## send activation email
            'sendActivationMail' => false,
            # allow access for non-activated users
            'loginNotActiv' => false,
            ## activate user on registration (only sendActivationMail = false)
            'activeAfterRegister' => true,
            # automatically login from registration
            'autoLogin' => true,
            # registration path
            'registrationUrl' => array('/user/registration'),
            # recovery password path
            'recoveryUrl' => array('/user/recovery'),
            # login form path
            'loginUrl' => array('/user/login'),
            # page after login
            'returnUrl' => array('/user/profile'),
            # page after register
            'cardUrl' => array('/user/confirm'),
            # page after logout
            'returnLogoutUrl' => array('/user/login'),
            'profileRelations' => array(
                'country' => array(CActiveRecord::BELONGS_TO, 'Country', 'country'),
            ),
        ),
        'buking' => array(
            'loginUrl' => array('/buking/login'),
            'returnLogoutUrl' => array('/buking/login'),
        ),
        'rsv',
		'reservation',
		'member',
    #...
    ),
    // application components
    'components' => array(
        'user' => array(
            // enable cookie-based authentication
            'class' => 'WebUser',
            'allowAutoLogin' => true,
            'loginUrl' => array('/user/login'),
            'stateKeyPrefix' => 'batiqaUser_',
        ),
		'authManager'=>array(
			'class'=>'CDbAuthManager',
			'defaultRoles'=>array('member', 'own'),
		),
        'buking' => array(
            'class' => 'BukingWebUser',
            'loginUrl' => array('/buking/login'),
            'stateKeyPrefix' => 'buking_',
        ),
        // uncomment the following to enable URLs in path-format
        'urlManager' => array(
            'class' => 'ext.yii-multilanguage.MLUrlManager',
            //'class'=>'application.components.UrlManager',
            //'urlFormat'=>'path',
            'languages' => array(
                #...
                'en',
                'id',
            ),
            'rules' => array(
                '<controller:\w+>/<id:\d+>' => '<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
                '<module:\w+>/<controller:\w+>/<id:\d+>/<action:\w+>' => '<module>/<controller>/<action>',
                '<module:\w+>/<controller:\w+>/<id:\d+>' => '<module>/<controller>/view',
                '<module:\w+>/<controller:\w+>/<action:\w+>' => '<module>/<controller>/<action>',
                '<module:\w+>/<controller:\w+>' => '<module>/<controller>',
                '<module:\w+>' => '<module>',
            ),
        ),
        'image' => array(
            'class' => 'application.extensions.image.CImageComponent',
            'driver' => 'GD',
        ),
        /* 'db'=>array(
          'connectionString' => 'sqlite:'.dirname(__FILE__).'/../data/testdrive.db',
          ), */
        // uncomment the following to use a MySQL database
        'db' => array(
            'connectionString' => 'mysql:host=localhost;dbname=admbatiq_buking',
            'emulatePrepare' => true,
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8',
	    ),
/*
		'db' => array(
            'connectionString' => 'mysql:host=pioneer;dbname=batiqa',
            'emulatePrepare' => true,
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8',
        ),
		*/
        'errorHandler' => array(
            // use 'site/error' action to display errors
            'errorAction' => 'site/error',
        ),
        'log' => array(
            'class' => 'CLogRouter',
            'routes' => array(
                array(
                    'class' => 'CFileLogRoute',
                    'levels' => 'error, warning',
                ),
            // uncomment the following to show log messages on web pages
            /*
              array(
              'class'=>'CWebLogRoute',
              ),
             */
            ),
        ),
    ),
    // application-level parameters that can be accessed
    // using Yii::app()->params['paramName']
    'params' => array(
        // this is used in contact page
        'adminEmail' => 'support@cakrastudio.com',
    ),
);
