<?php

/**
 * This is the model class for table "tblbk_booking_detail".
 *
 * The followings are the available columns in table 'tblbk_booking_detail':
 * @property integer $id
 * @property integer $quantity_adult
 * @property integer $quantity_child
 * @property string $unit_price
 * @property integer $booking_header_id
 * @property integer $room_type_id
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property BookingHeader $bookingHeader
 * @property RoomType $roomType
 */
class BookingDetail extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return BookingDetail the static model class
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
		return 'tblbk_booking_detail';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('booking_header_id, room_type_id', 'required'),
			array('quantity_adult, quantity_child, booking_header_id, room_type_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('unit_price', 'length', 'max'=>18),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, quantity_adult, quantity_child, unit_price, booking_header_id, room_type_id, is_inactive', 'safe', 'on'=>'search'),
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
			'bookingHeader' => array(self::BELONGS_TO, 'BookingHeader', 'booking_header_id'),
			'roomType' => array(self::BELONGS_TO, 'RoomType', 'room_type_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'quantity_adult' => 'Quantity Adult',
			'quantity_child' => 'Quantity Child',
			'unit_price' => 'Unit Price',
			'booking_header_id' => 'Booking Header',
			'room_type_id' => 'Room Type',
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
		$criteria->compare('quantity_adult',$this->quantity_adult);
		$criteria->compare('quantity_child',$this->quantity_child);
		$criteria->compare('unit_price',$this->unit_price,true);
		$criteria->compare('booking_header_id',$this->booking_header_id);
		$criteria->compare('room_type_id',$this->room_type_id);
		$criteria->compare('is_inactive',$this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}