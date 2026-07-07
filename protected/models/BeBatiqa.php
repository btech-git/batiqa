<?php

/**
 * This is the model class for table "tblbk_be_batiqa".
 *
 * The followings are the available columns in table 'tblbk_be_batiqa':
 * @property integer $id
 * @property string $title_en
 * @property string $title_id
 * @property string $title_jp
 * @property string $description_en
 * @property string $description_id
 * @property string $description_jp
 * @property string $extension_1
 * @property string $extension_2
 * @property string $extension_3
 * @property string $extension_4
 * @property string $extension_5
 * @property string $created_time
 * @property integer $created_by
 * @property string $modified_time
 * @property integer $modified_by
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property UserAccess $modifiedBy
 * @property UserAccess $createdBy
 */
class BeBatiqa extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return BeBatiqa the static model class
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
		return 'tblbk_be_batiqa';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('title_en, extension_1, extension_2, extension_3, extension_4, extension_5, created_time, created_by, modified_time, modified_by', 'required'),
			array('created_by, modified_by, is_inactive', 'numerical', 'integerOnly'=>true),
			array('title_en, title_id, title_jp', 'length', 'max'=>50),
			array('extension_1, extension_2, extension_3, extension_4, extension_5', 'length', 'max'=>20),
			array('description_en, description_id, description_jp', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, title_en, title_id, title_jp, description_en, description_id, description_jp, extension_1, extension_2, extension_3, extension_4, extension_5, created_time, created_by, modified_time, modified_by, is_inactive', 'safe', 'on'=>'search'),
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
			'title_en' => 'Title En',
			'title_id' => 'Title',
			'title_jp' => 'Title Jp',
			'description_en' => 'Description En',
			'description_id' => 'Description',
			'description_jp' => 'Description Jp',
			'extension_1' => 'Extension 1',
			'extension_2' => 'Extension 2',
			'extension_3' => 'Extension 3',
			'extension_4' => 'Extension 4',
			'extension_5' => 'Extension 5',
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
		$criteria->compare('title_en',$this->title_en,true);
		$criteria->compare('title_id',$this->title_id,true);
		$criteria->compare('title_jp',$this->title_jp,true);
		$criteria->compare('description_en',$this->description_en,true);
		$criteria->compare('description_id',$this->description_id,true);
		$criteria->compare('description_jp',$this->description_jp,true);
		$criteria->compare('extension_1',$this->extension_1,true);
		$criteria->compare('extension_2',$this->extension_2,true);
		$criteria->compare('extension_3',$this->extension_3,true);
		$criteria->compare('extension_4',$this->extension_4,true);
		$criteria->compare('extension_5',$this->extension_5,true);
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