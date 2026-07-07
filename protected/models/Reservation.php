<?php

/**
 * This is the model class for table "tblbk_reservation".
 *
 * The followings are the available columns in table 'tblbk_reservation':
 * @property integer $id
 * @property string $code
 * @property string $book_date
 * @property integer $rate_plan_id
 * @property integer $room_quantity
 * @property string $date_from
 * @property string $date_to
 * @property integer $night
 * @property integer $promo_id
 * @property integer $adult
 * @property integer $child
 * @property string $total_revenue
 * @property integer $total_point_used
 * @property integer $user_id
 * @property integer $guest_id
 * @property integer $cc_type
 * @property string $cc_number
 * @property integer $cc_ccv
 * @property string $cc_expired_date
 * @property string $cc_holder_name
 * @property string $cc_holder_address
 * @property string $cc_holder_email
 * @property string $cc_holder_phone
 * @property string $description
 * @property integer $is_confirmed
 * @property integer $is_cancelled
 * @property string $cancel_date
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property Guest $guest
 * @property RatePlan $ratePlan
 * @property Promo $promo
 * @property Users $user
 * @property ReservationExtra[] $reservationExtras
 */
class Reservation extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Reservation the static model class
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
		return 'tblbk_reservation';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('code, book_date, rate_plan_id, room_quantity, date_from, date_to, night, promo_id, adult, total_point_used, user_id, guest_id, cc_type, cc_number, cc_ccv, cc_expired_date, cc_holder_name, cc_holder_address, cc_holder_email, cc_holder_phone, description', 'required'),
			array('rate_plan_id, room_quantity, night, promo_id, adult, child, total_point_used, user_id, guest_id, cc_type, cc_ccv, is_confirmed, is_cancelled, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code', 'length', 'max'=>15),
			array('total_revenue', 'length', 'max'=>18),
			array('cc_number', 'length', 'max'=>20),
			array('cc_holder_name', 'length', 'max'=>60),
			array('cc_holder_email', 'length', 'max'=>255),
			array('cc_holder_phone', 'length', 'max'=>25),
			array('cancel_date', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, code, book_date, rate_plan_id, room_quantity, date_from, date_to, night, promo_id, adult, child, total_revenue, total_point_used, user_id, guest_id, cc_type, cc_number, cc_ccv, cc_expired_date, cc_holder_name, cc_holder_address, cc_holder_email, cc_holder_phone, description, is_confirmed, is_cancelled, cancel_date, is_inactive', 'safe', 'on'=>'search'),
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
			'guest' => array(self::BELONGS_TO, 'Guest', 'guest_id'),
			'ratePlan' => array(self::BELONGS_TO, 'RatePlan', 'rate_plan_id'),
			'promo' => array(self::BELONGS_TO, 'Promo', 'promo_id'),
			'user' => array(self::BELONGS_TO, 'Users', 'user_id'),
			'reservationExtras' => array(self::HAS_MANY, 'ReservationExtra', 'reservation_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'book_date' => 'Book Date',
			'rate_plan_id' => 'Rate Plan',
			'room_quantity' => 'Room Quantity',
			'date_from' => 'Date From',
			'date_to' => 'Date To',
			'night' => 'Night',
			'promo_id' => 'Promo',
			'adult' => 'Adult',
			'child' => 'Child',
			'total_revenue' => 'Total Revenue',
			'total_point_used' => 'Total Point Used',
			'user_id' => 'User',
			'guest_id' => 'Guest',
			'cc_type' => 'Cc Type',
			'cc_number' => 'Cc Number',
			'cc_ccv' => 'Cc Ccv',
			'cc_expired_date' => 'Cc Expired Date',
			'cc_holder_name' => 'Cc Holder Name',
			'cc_holder_address' => 'Cc Holder Address',
			'cc_holder_email' => 'Cc Holder Email',
			'cc_holder_phone' => 'Cc Holder Phone',
			'description' => 'Description',
			'is_confirmed' => 'Is Confirmed',
			'is_cancelled' => 'Is Cancelled',
			'cancel_date' => 'Cancel Date',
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
		$criteria->compare('code',$this->code,true);
		$criteria->compare('book_date',$this->book_date,true);
		$criteria->compare('rate_plan_id',$this->rate_plan_id);
		$criteria->compare('room_quantity',$this->room_quantity);
		$criteria->compare('date_from',$this->date_from,true);
		$criteria->compare('date_to',$this->date_to,true);
		$criteria->compare('night',$this->night);
		$criteria->compare('promo_id',$this->promo_id);
		$criteria->compare('adult',$this->adult);
		$criteria->compare('child',$this->child);
		$criteria->compare('total_revenue',$this->total_revenue,true);
		$criteria->compare('total_point_used',$this->total_point_used);
		$criteria->compare('user_id',$this->user_id);
		$criteria->compare('guest_id',$this->guest_id);
		$criteria->compare('cc_type',$this->cc_type);
		$criteria->compare('cc_number',$this->cc_number,true);
		$criteria->compare('cc_ccv',$this->cc_ccv);
		$criteria->compare('cc_expired_date',$this->cc_expired_date,true);
		$criteria->compare('cc_holder_name',$this->cc_holder_name,true);
		$criteria->compare('cc_holder_address',$this->cc_holder_address,true);
		$criteria->compare('cc_holder_email',$this->cc_holder_email,true);
		$criteria->compare('cc_holder_phone',$this->cc_holder_phone,true);
		$criteria->compare('description',$this->description,true);
		$criteria->compare('is_confirmed',$this->is_confirmed);
		$criteria->compare('is_cancelled',$this->is_cancelled);
		$criteria->compare('cancel_date',$this->cancel_date,true);
		$criteria->compare('is_inactive',$this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}