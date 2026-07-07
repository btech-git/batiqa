<?php

/**
 * This is the model class for table "tblbk_member".
 *
 * The followings are the available columns in table 'tblbk_member':
 * @property integer $id
 * @property string $created_time
 * @property string $username
 * @property string $password
 * @property string $salt
 * @property string $activation_number
 * @property string $first_name
 * @property string $last_name
 * @property integer $titleuser
 * @property string $phone_number
 * @property string $email
 * @property string $address_1
 * @property string $address_2
 * @property string $city
 * @property string $state
 * @property string $zip_code
 * @property integer $gender
 * @property string $birthday
 * @property integer $smoking
 * @property integer $language
 * @property integer $room_floor
 * @property integer $room_location
 * @property integer $accessible
 * @property string $referred
 * @property integer $hear_id
 * @property integer $country_id
 * @property string $membership
 * @property integer $points
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property BookingHeader[] $bookingHeaders
 * @property Country $country
 * @property Hear $hear
 */
class Member extends ActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Member the static model class
	 */
	
	const MR = 1;
	const MRS = 2;
	const MS = 3;
	
	const SMOKING_YES = 1;
	const SMOKING_NO = 2;
	
	const LANG_IND = 1;
	const LANG_ENG = 2;
	
	const ROOM_HIGH = 1;
	const ROOM_LOW = 2;
	
	const RLOC_FAR = 1;
	const RLOC_NEAR = 2;
	
	const ASC = 1;
	
	const MALE = 1;
	const FEMALE = 2;
	
	const MR_LITERAL = 'Mr';
	const MRS_LITERAL = 'Mrs';
	const MS_LITERAL = 'Ms';
	
	const SMOKING_YES_LITERAL = 'Yes';
	const SMOKING_NO_LITERAL = 'No';
	
	const LANG_IND_LITERAL = 'Indonesia';
	const LANG_ENG_LITERAL = 'English';
	
	const ROOM_HIGH_LITERAL = 'High';
	const ROOM_LOW_LITERAL = 'Low';
	
	const RLOC_FAR_LITERAL = 'Far from elevator';
	const RLOC_NEAR_LITERAL = 'Near elevator';
	
	const ASC_LITERAL = 'Yes';
	
	const MALE_LITERAL = 'MALE';
	const FEMALE_LITERAL = 'FEMALE';
	
	public $current_password = '';
	public $new_password = '';
	public $confirm_password = '';
	public $verifyCode;
	
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'tblbk_member';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('first_name, last_name, email, address_1, city, zip_code, birthday, country_id, membership, points', 'required'),
			array('email', 'email'),
			array('email', 'unique', 'message' => "This user's email address already exists", 'on'=>'insert, update'),
			array('email', 'exist', 'on'=>'forgotPassword'),
			array('titleuser, gender, smoking, language, room_floor, room_location, accessible, phone_number, hear_id, country_id, points, zip_code, is_inactive', 'numerical', 'integerOnly'=>true),
			array('username, first_name, last_name, phone_number, email, city, state, referred', 'length', 'max'=>60),
			array('password', 'length', 'max'=>40),
			array('salt, activation_number', 'length', 'max'=>32),
			array('membership', 'length', 'max'=>9),
			array('new_password', 'length', 'max'=> 40, 'min' => 6, 'message' => "Incorrect password (minimal length 6 symbols)"),
			array('new_password, confirm_password', 'required', 'on'=>'insert, changePassword'),
			array('confirm_password', 'compare', 'compareAttribute'=>'new_password', 'on'=>'insert, changePassword'),
			array('current_password', 'required', 'on'=>'changePassword'),
			array('current_password', 'authenticatePassword', 'on'=>'changePassword'),
			array('email, address_2', 'safe'),
			array('verifyCode', 'captcha', 'allowEmpty'=>!CCaptcha::checkRequirements()),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, created_time, username, password, salt, activation_number, first_name, last_name, titleuser, phone_number, email, address_1, address_2, city, state, zip_code, gender, birthday, smoking, language, room_floor, room_location, accessible, referred, hear_id, country_id, membership, points, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
			'bookingHeaders' => array(self::HAS_MANY, 'BookingHeader', 'member_id'),
			'country' => array(self::BELONGS_TO, 'Country', 'country_id'),
			'hear' => array(self::BELONGS_TO, 'Hear', 'hear_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'created_time' => 'Created Time',
			'username' => 'Username',
			'password' => 'Password',
			'salt' => 'Salt',
			'activation_number' => 'Activation Number',
			'first_name' => 'First Name',
			'last_name' => 'Last Name',
			'titleuser' => 'Titleuser',
			'phone_number' => 'Phone Number',
			'email' => 'Email',
			'address_1' => 'Address 1',
			'address_2' => 'Address 2',
			'city' => 'City',
			'state' => 'State',
			'zip_code' => 'Zip Code',
			'gender' => 'Gender',
			'birthday' => 'Birthday',
			'smoking' => 'Smoking',
			'language' => 'Language',
			'room_floor' => 'Room Floor',
			'room_location' => 'Room Location',
			'accessible' => 'Accessible',
			'referred' => 'Referred',
			'hear_id' => 'Hear',
			'country_id' => 'Country',
			'membership' => 'Membership',
			'points' => 'Points',
			'is_inactive' => 'Is Inactive',
		);
	}

	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 * @return CActiveDataProvider the data provider that can return the models based on the search/filter conditions.
	 */
	public function search()
	{
		// Warning: Please modify the following code to remove attributes that
		// should not be searched.

		$criteria=new CDbCriteria;

		$criteria->compare('id',$this->id);
		$criteria->compare('created_time',$this->created_time,true);
		$criteria->compare('username',$this->username,true);
		$criteria->compare('password',$this->password,true);
		$criteria->compare('salt',$this->salt,true);
		$criteria->compare('activation_number',$this->activation_number,true);
		$criteria->compare('first_name',$this->first_name,true);
		$criteria->compare('last_name',$this->last_name,true);
		$criteria->compare('titleuser',$this->titleuser);
		$criteria->compare('phone_number',$this->phone_number,true);
		$criteria->compare('email',$this->email,true);
		$criteria->compare('address_1',$this->address_1,true);
		$criteria->compare('address_2',$this->address_2,true);
		$criteria->compare('city',$this->city,true);
		$criteria->compare('state',$this->state,true);
		$criteria->compare('zip_code',$this->zip_code,true);
		$criteria->compare('gender',$this->gender);
		$criteria->compare('birthday',$this->birthday,true);
		$criteria->compare('smoking',$this->smoking);
		$criteria->compare('language',$this->language);
		$criteria->compare('room_floor',$this->room_floor);
		$criteria->compare('room_location',$this->room_location);
		$criteria->compare('accessible',$this->accessible);
		$criteria->compare('referred',$this->referred,true);
		$criteria->compare('hear_id',$this->hear_id);
		$criteria->compare('country_id',$this->country_id);
		$criteria->compare('membership',$this->membership,true);
		$criteria->compare('points',$this->points);
		$criteria->compare('is_inactive',$this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
	
	public function getName()
	{
		return $this->first_name . ' ' . $this->last_name;
	}
	
	public function getHash($word)
	{
		return sha1($this->username . $word . $this->salt);
	}
	
	public function checkPassword($password)
	{
		return $this->password === $this->getHash($password);
	}
	
	protected function beforeSave()
	{
		if (parent::beforeSave())
		{
			if ($this->isNewRecord)
			{
				$this->activation_number = md5(uniqid());
				$this->is_inactive = ActiveRecord::INACTIVE;
			}
			
			$this->salt = md5(uniqid());
			$this->password = $this->getHash($this->new_password);

			return true;
		}
		else
			return false;
	}

	public function authenticatePassword($attribute, $params)
	{
		if (!$this->checkPassword($this->$attribute))
			$this->addError($attribute, 'Password is incorrect');
	}
}
