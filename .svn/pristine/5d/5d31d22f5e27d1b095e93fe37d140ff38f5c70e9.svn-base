<?php

/**
 * This is the model class for table "tblbk_guest".
 *
 * The followings are the available columns in table 'tblbk_guest':
 * @property integer $id
 * @property integer $title
 * @property string $first_name
 * @property string $last_name
 * @property string $phone
 * @property string $email
 * @property string $address
 * @property integer $country_id
 * @property string $city
 * @property string $zip_code
 * @property integer $reason
 * @property string $request
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property Country $country
 * @property Reservation[] $reservations
 */
class Guest extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Guest the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'tblbk_guest';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('first_name, last_name, phone, email, address, country_id, city, zip_code', 'required'),
			array('title, country_id, reason, is_inactive', 'numerical', 'integerOnly'=>true),
			array('first_name, last_name, city', 'length', 'max'=>50),
			array('phone', 'length', 'max'=>25),
			array('email', 'length', 'max'=>255),
			array('zip_code', 'length', 'max'=>10),
			array('request', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, title, first_name, last_name, phone, email, address, country_id, city, zip_code, reason, request, is_inactive', 'safe', 'on'=>'search'),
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
			'country' => array(self::BELONGS_TO, 'Country', 'country_id'),
			'reservations' => array(self::HAS_MANY, 'Reservation', 'guest_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'title' => 'Title',
			'first_name' => 'First Name',
			'last_name' => 'Last Name',
			'phone' => 'Phone',
			'email' => 'Email',
			'address' => 'Address',
			'country_id' => 'Country',
			'city' => 'City',
			'zip_code' => 'Zip Code',
			'reason' => 'Reason',
			'request' => 'Request',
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
		$criteria->compare('title',$this->title);
		$criteria->compare('first_name',$this->first_name,true);
		$criteria->compare('last_name',$this->last_name,true);
		$criteria->compare('phone',$this->phone,true);
		$criteria->compare('email',$this->email,true);
		$criteria->compare('address',$this->address,true);
		$criteria->compare('country_id',$this->country_id);
		$criteria->compare('city',$this->city,true);
		$criteria->compare('zip_code',$this->zip_code,true);
		$criteria->compare('reason',$this->reason);
		$criteria->compare('request',$this->request,true);
		$criteria->compare('is_inactive',$this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}