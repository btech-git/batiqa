<?php

/**
 * This is the model class for table "tblbk_billing_information".
 *
 * The followings are the available columns in table 'tblbk_billing_information':
 * @property integer $id
 * @property string $first_name
 * @property string $last_name
 * @property string $phone_number
 * @property string $email
 * @property string $address
 * @property string $city
 * @property string $zip_code
 * @property string $special_request
 * @property integer $booking_header_id
 * @property integer $country_id
 * @property integer $is_business
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property Country $country
 * @property BookingHeader $bookingHeader
 */
class BillingInformation extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return BillingInformation the static model class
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
		return 'tblbk_billing_information';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('first_name, last_name, email, city, zip_code, booking_header_id, country_id', 'required'),
			array('booking_header_id, country_id, is_business, is_inactive', 'numerical', 'integerOnly'=>true),
			array('first_name, last_name, phone_number, email, city, zip_code', 'length', 'max'=>60),
			array('address, special_request', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, first_name, last_name, phone_number, email, address, city, zip_code, special_request, booking_header_id, country_id, is_business, is_inactive', 'safe', 'on'=>'search'),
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
			'bookingHeader' => array(self::BELONGS_TO, 'BookingHeader', 'booking_header_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'first_name' => 'First Name',
			'last_name' => 'Last Name',
			'phone_number' => 'Phone Number',
			'email' => 'Email',
			'address' => 'Address',
			'city' => 'City',
			'zip_code' => 'Zip Code',
			'special_request' => 'Special Request',
			'booking_header_id' => 'Booking Header',
			'country_id' => 'Country',
			'is_business' => 'Is Business',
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
		$criteria->compare('first_name',$this->first_name,true);
		$criteria->compare('last_name',$this->last_name,true);
		$criteria->compare('phone_number',$this->phone_number,true);
		$criteria->compare('email',$this->email,true);
		$criteria->compare('address',$this->address,true);
		$criteria->compare('city',$this->city,true);
		$criteria->compare('zip_code',$this->zip_code,true);
		$criteria->compare('special_request',$this->special_request,true);
		$criteria->compare('booking_header_id',$this->booking_header_id);
		$criteria->compare('country_id',$this->country_id);
		$criteria->compare('is_business',$this->is_business);
		$criteria->compare('is_inactive',$this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}