<?php

/**
 * This is the model class for table "tblbk_hotel_user_access".
 *
 * The followings are the available columns in table 'tblbk_hotel_user_access':
 * @property integer $id
 * @property integer $hotel_id
 * @property integer $user_access_id
 * @property string $created_time
 * @property integer $created_by
 * @property string $modified_time
 * @property integer $modified_by
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property UserAccess $modifiedBy
 * @property Hotel $hotel
 * @property UserAccess $userAccess
 * @property UserAccess $createdBy
 */
class HotelUserAccess extends CActiveRecord {

    /**
     * Returns the static model of the specified AR class.
     * @param string $className active record class name.
     * @return HotelUserAccess the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'tblbk_hotel_user_access';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('hotel_id, user_access_id', 'required'),
            array('hotel_id, user_access_id, created_by, modified_by, is_inactive', 'numerical', 'integerOnly' => true),
            array('created_time', 'default', 'value' => date('Y-m-d H:i:s'), 'setOnEmpty' => true, 'on' => 'insert'),
            array('modified_time', 'default', 'value' => '0000-00-00 00:00:00', 'setOnEmpty' => true, 'on' => 'insert'),
            // The following rule is used by search().
            // Please remove those attributes that should not be searched.
            array('id, hotel_id, user_access_id, created_time, created_by, modified_time, modified_by, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'modifiedBy' => array(self::BELONGS_TO, 'UserAccess', 'modified_by'),
            'hotel' => array(self::BELONGS_TO, 'Hotel', 'hotel_id'),
            'userAccess' => array(self::BELONGS_TO, 'UserAccess', 'user_access_id'),
            'createdBy' => array(self::BELONGS_TO, 'UserAccess', 'created_by'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'hotel_id' => 'Hotel',
            'user_access_id' => 'User Access',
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
    public function search() {
        // Warning: Please modify the following code to remove attributes that
        // should not be searched.

        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('hotel_id', $this->hotel_id);
        $criteria->compare('user_access_id', $this->user_access_id);
        $criteria->compare('created_time', $this->created_time, true);
        $criteria->compare('created_by', $this->created_by);
        $criteria->compare('modified_time', $this->modified_time, true);
        $criteria->compare('modified_by', $this->modified_by);
        $criteria->compare('is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    public function getCreatetime() {
        return strtotime($this->created_time);
    }

    public function setCreatetime($value) {
        $this->created_time = date('Y-m-d H:i:s', $value);
    }

    public function getModifiedtime() {
        return strtotime($this->modified_time);
    }

    public function setModifiedtime($value) {
        $this->modified_time = date('Y-m-d H:i:s', $value);
    }

}