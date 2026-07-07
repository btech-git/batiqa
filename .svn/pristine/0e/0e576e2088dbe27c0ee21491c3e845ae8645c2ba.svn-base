<?php

/**
 * This is the model class for table "tblbk_home_banner".
 *
 * The followings are the available columns in table 'tblbk_home_banner':
 * @property integer $id
 * @property string $title_en
 * @property string $title_id
 * @property string $title_jp
 * @property string $extension
 * @property string $link
 * @property integer $order
 * @property string $created_time
 * @property integer $created_by
 * @property string $modified_time
 * @property integer $modified_by
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property UserAccess $createdBy
 * @property UserAccess $modifiedBy
 */
class HomeBanner extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return HomeBanner the static model class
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
		return 'tblbk_home_banner';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('extension, order, created_time, created_by, modified_time, modified_by', 'required'),
			array('order, created_by, modified_by, is_inactive', 'numerical', 'integerOnly'=>true),
			array('title_en, title_id, title_jp', 'length', 'max'=>50),
			array('extension', 'length', 'max'=>20),
			array('link', 'length', 'max'=>255),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, title_en, title_id, title_jp, extension, link, order, created_time, created_by, modified_time, modified_by, is_inactive', 'safe', 'on'=>'search'),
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
			'createdBy' => array(self::BELONGS_TO, 'UserAccess', 'created_by'),
			'modifiedBy' => array(self::BELONGS_TO, 'UserAccess', 'modified_by'),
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
			'extension' => 'Extension',
			'link' => 'Link',
			'order' => 'Order',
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
		$criteria->compare('extension',$this->extension,true);
		$criteria->compare('link',$this->link,true);
		$criteria->compare('order',$this->order);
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