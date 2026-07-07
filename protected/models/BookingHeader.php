<?php

/**
 * This is the model class for table "tblbk_booking_header".
 *
 * The followings are the available columns in table 'tblbk_booking_header':
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date_in
 * @property string $date_out
 * @property integer $note
 * @property integer $member_id
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property BookingDetail[] $bookingDetails
 * @property Member $member
 */
class BookingHeader extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return BookingHeader the static model class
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
		return 'tblbk_booking_header';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('cn_ordinal, cn_month, cn_year, date_in, date_out, note, member_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, note, member_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, cn_ordinal, cn_month, cn_year, date_in, date_out, note, member_id, is_inactive', 'safe', 'on'=>'search'),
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
			'bookingDetails' => array(self::HAS_MANY, 'BookingDetail', 'booking_header_id'),
			'member' => array(self::BELONGS_TO, 'Member', 'member_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date_in' => 'Date In',
			'date_out' => 'Date Out',
			'note' => 'Note',
			'member_id' => 'Member',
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
		$criteria->compare('cn_ordinal',$this->cn_ordinal);
		$criteria->compare('cn_month',$this->cn_month);
		$criteria->compare('cn_year',$this->cn_year);
		$criteria->compare('date_in',$this->date_in,true);
		$criteria->compare('date_out',$this->date_out,true);
		$criteria->compare('note',$this->note);
		$criteria->compare('member_id',$this->member_id);
		$criteria->compare('is_inactive',$this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}