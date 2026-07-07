<?php

/**
 * This is the model class for table "tblbk_reservation_extra".
 *
 * The followings are the available columns in table 'tblbk_reservation_extra':
 * @property integer $id
 * @property integer $reservation_id
 * @property integer $extra_id
 * @property string $description
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property Extra $extra
 * @property Reservation $reservation
 */
class ReservationExtra extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return ReservationExtra the static model class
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
		return 'tblbk_reservation_extra';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('reservation_id, extra_id, description', 'required'),
			array('reservation_id, extra_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, reservation_id, extra_id, description, is_inactive', 'safe', 'on'=>'search'),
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
			'extra' => array(self::BELONGS_TO, 'Extra', 'extra_id'),
			'reservation' => array(self::BELONGS_TO, 'Reservation', 'reservation_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'reservation_id' => 'Reservation',
			'extra_id' => 'Extra',
			'description' => 'Description',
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
		$criteria->compare('reservation_id',$this->reservation_id);
		$criteria->compare('extra_id',$this->extra_id);
		$criteria->compare('description',$this->description,true);
		$criteria->compare('is_inactive',$this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}