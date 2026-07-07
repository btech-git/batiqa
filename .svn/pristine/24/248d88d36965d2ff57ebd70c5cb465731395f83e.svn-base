<?php

/**
 * This is the model class for table "tblbk_promo".
 *
 * The followings are the available columns in table 'tblbk_promo':
 * @property integer $id
 * @property integer $hotel_id
 * @property string $code
 * @property string $description_en
 * @property string $description_id
 * @property string $description_jp
 * @property string $valid_from
 * @property string $valid_to
 * @property string $discount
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
 * @property Reservation[] $reservations
 */
class Promo extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Promo the static model class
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
		return 'tblbk_promo';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('hotel_id, code, valid_from, valid_to, discount, created_time, created_by, modified_time, modified_by', 'required'),
			array('hotel_id, created_by, modified_by, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code', 'length', 'max'=>20),
			array('discount', 'length', 'max'=>3),
			array('description_en, description_id, description_jp', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, hotel_id, code, description_en, description_id, description_jp, valid_from, valid_to, discount, created_time, created_by, modified_time, modified_by, is_inactive', 'safe', 'on'=>'search'),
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
			'reservations' => array(self::HAS_MANY, 'Reservation', 'promo_id'),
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
			'code' => 'Code',
			'description_en' => 'Description En',
			'description_id' => 'Description',
			'description_jp' => 'Description Jp',
			'valid_from' => 'Valid From',
			'valid_to' => 'Valid To',
			'discount' => 'Discount',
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
		$criteria->compare('code',$this->code,true);
		$criteria->compare('description_en',$this->description_en,true);
		$criteria->compare('description_id',$this->description_id,true);
		$criteria->compare('description_jp',$this->description_jp,true);
		$criteria->compare('valid_from',$this->valid_from,true);
		$criteria->compare('valid_to',$this->valid_to,true);
		$criteria->compare('discount',$this->discount,true);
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