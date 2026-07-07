<?php

/**
 * This is the model class for table "tblbk_letter".
 *
 * The followings are the available columns in table 'tblbk_letter':
 * @property integer $id
 * @property integer $hotel_id
 * @property string $sender_name
 * @property string $reservation_email
 * @property string $subject_email
 * @property string $body_email
 * @property string $created_time
 * @property integer $created_by
 * @property string $modified_time
 * @property integer $modified_by
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property UserAccess $modifiedBy
 * @property Hotel $hotel
 * @property UserAccess $createdBy
 */
class Letter extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Letter the static model class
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
		return 'tblbk_letter';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('hotel_id, sender_name, reservation_email, subject_email, body_email, created_time, created_by, modified_time, modified_by', 'required'),
			array('hotel_id, created_by, modified_by, is_inactive', 'numerical', 'integerOnly'=>true),
			array('sender_name', 'length', 'max'=>50),
			array('reservation_email', 'length', 'max'=>255),
			array('subject_email', 'length', 'max'=>60),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, hotel_id, sender_name, reservation_email, subject_email, body_email, created_time, created_by, modified_time, modified_by, is_inactive', 'safe', 'on'=>'search'),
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
			'modifiedBy' => array(self::BELONGS_TO, 'UserAccess', 'modified_by'),
			'hotel' => array(self::BELONGS_TO, 'Hotel', 'hotel_id'),
			'createdBy' => array(self::BELONGS_TO, 'UserAccess', 'created_by'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'hotel_id' => 'Hotel',
			'sender_name' => 'Sender Name',
			'reservation_email' => 'Reservation Email',
			'subject_email' => 'Subject Email',
			'body_email' => 'Body Email',
			'created_time' => 'Created Time',
			'created_by' => 'Created By',
			'modified_time' => 'Modified Time',
			'modified_by' => 'Modified By',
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
		$criteria->compare('hotel_id',$this->hotel_id);
		$criteria->compare('sender_name',$this->sender_name,true);
		$criteria->compare('reservation_email',$this->reservation_email,true);
		$criteria->compare('subject_email',$this->subject_email,true);
		$criteria->compare('body_email',$this->body_email,true);
		$criteria->compare('created_time',$this->created_time,true);
		$criteria->compare('created_by',$this->created_by);
		$criteria->compare('modified_time',$this->modified_time,true);
		$criteria->compare('modified_by',$this->modified_by);
		$criteria->compare('is_inactive',$this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}