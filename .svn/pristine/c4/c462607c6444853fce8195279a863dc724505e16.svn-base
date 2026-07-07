<?php

/**
 * This is the model class for table "tblbk_inventory_availability".
 *
 * The followings are the available columns in table 'tblbk_inventory_availability':
 * @property integer $id
 * @property integer $room_type_id
 * @property string $date_on
 * @property integer $availability
 * @property string $created_time
 * @property integer $created_by
 * @property string $modified_time
 * @property integer $modified_by
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property UserAccess $modifiedBy
 * @property RoomType $roomType
 * @property UserAccess $createdBy
 */
class InventoryAvailability extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return InventoryAvailability the static model class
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
		return 'tblbk_inventory_availability';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('room_type_id, date_on, created_time, created_by, modified_time, modified_by', 'required'),
			array('room_type_id, availability, created_by, modified_by, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, room_type_id, date_on, availability, created_time, created_by, modified_time, modified_by, is_inactive', 'safe', 'on'=>'search'),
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
			'roomType' => array(self::BELONGS_TO, 'RoomType', 'room_type_id'),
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
			'room_type_id' => 'Room Type',
			'date_on' => 'Date On',
			'availability' => 'Availability',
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
		$criteria->compare('room_type_id',$this->room_type_id);
		$criteria->compare('date_on',$this->date_on,true);
		$criteria->compare('availability',$this->availability);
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