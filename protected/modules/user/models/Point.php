<?php

/**
 * This is the model class for table "tblbk_point".
 *
 * The followings are the available columns in table 'tblbk_point':
 * @property integer $id
 * @property integer $id_user
 * @property integer $id_admin
 * @property integer $point
 * @property integer $update_type
 * @property string $update_time
 *
 * The followings are the available model relations:
 * @property UpdateType $updateType
 */
class Point extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Point the static model class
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
		return 'tblbk_point';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('id_user, id_admin, point, update_type, update_time', 'required'),
			array('id_user, id_admin, point, update_type', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, id_user, id_admin, point, update_type, update_time', 'safe', 'on'=>'search'),
			array('update_time', 'default', 'value' => new CDbExpression('NOW()'), 'setOnEmpty' => true, 'on' => 'insert'),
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
			'updateType' => array(self::BELONGS_TO, 'UpdateType', 'update_type'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'id_user' => 'Id User',
			'id_admin' => 'Id Admin',
			'point' => 'Point',
			'update_type' => 'Update Type',
			'update_time' => 'Update Time',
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
		$criteria->compare('id_user',$this->id_user);
		$criteria->compare('id_admin',$this->id_admin);
		$criteria->compare('point',$this->point);
		$criteria->compare('update_type',$this->update_type);
		$criteria->compare('update_time',$this->update_time,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
	
	public function getUpdatetime() {
        return strtotime($this->update_time);
    }

	public function setUpdatetime($value) {
			  $this->update_time=date('Y-m-d H:i:s',$value);
		 }
}