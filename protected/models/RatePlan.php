<?php

/**
 * This is the model class for table "tblbk_rate_plan".
 *
 * The followings are the available columns in table 'tblbk_rate_plan':
 * @property integer $id
 * @property integer $room_type_id
 * @property integer $rate_type_id
 * @property string $code
 * @property string $name_en
 * @property string $name_id
 * @property string $name_jp
 * @property string $description_en
 * @property string $description_id
 * @property string $description_jp
 * @property string $created_time
 * @property integer $created_by
 * @property string $modified_time
 * @property integer $modified_by
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property InventoryRatePlan[] $inventoryRatePlans
 * @property RateType $rateType
 * @property UserAccess $createdBy
 * @property UserAccess $modifiedBy
 * @property RoomType $roomType
 * @property Reservation[] $reservations
 */
class RatePlan extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return RatePlan the static model class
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
		return 'tblbk_rate_plan';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('id, room_type_id, rate_type_id, created_time, created_by, modified_time, modified_by', 'required'),
			array('id, room_type_id, rate_type_id, created_by, modified_by, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code', 'length', 'max'=>6),
			array('name_en, name_id, name_jp', 'length', 'max'=>50),
			array('description_en, description_id, description_jp', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, room_type_id, rate_type_id, code, name_en, name_id, name_jp, description_en, description_id, description_jp, created_time, created_by, modified_time, modified_by, is_inactive', 'safe', 'on'=>'search'),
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
			'inventoryRatePlans' => array(self::HAS_MANY, 'InventoryRatePlan', 'rate_plan_id'),
			'rateType' => array(self::BELONGS_TO, 'RateType', 'rate_type_id'),
			'createdBy' => array(self::BELONGS_TO, 'UserAccess', 'created_by'),
			'modifiedBy' => array(self::BELONGS_TO, 'UserAccess', 'modified_by'),
			'roomType' => array(self::BELONGS_TO, 'RoomType', 'room_type_id'),
			'reservations' => array(self::HAS_MANY, 'Reservation', 'rate_plan_id'),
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
			'rate_type_id' => 'Rate Type',
			'code' => 'Code',
			'name_en' => 'Name En',
			'name_id' => 'Name',
			'name_jp' => 'Name Jp',
			'description_en' => 'Description En',
			'description_id' => 'Description',
			'description_jp' => 'Description Jp',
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
		$criteria->compare('rate_type_id',$this->rate_type_id);
		$criteria->compare('code',$this->code,true);
		$criteria->compare('name_en',$this->name_en,true);
		$criteria->compare('name_id',$this->name_id,true);
		$criteria->compare('name_jp',$this->name_jp,true);
		$criteria->compare('description_en',$this->description_en,true);
		$criteria->compare('description_id',$this->description_id,true);
		$criteria->compare('description_jp',$this->description_jp,true);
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