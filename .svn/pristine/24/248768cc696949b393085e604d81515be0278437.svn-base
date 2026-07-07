<?php

/**
 * This is the model class for table "tblbk_pages".
 *
 * The followings are the available columns in table 'tblbk_pages':
 * @property integer $id
 * @property string $title_en
 * @property string $title_id
 * @property string $title_jp
 * @property string $description_en
 * @property string $description_id
 * @property string $description_jp
 * @property string $extension
 * @property string $contact_email
 * @property string $facebook
 * @property string $twitter
 * @property string $gplus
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
class Pages extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Pages the static model class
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
		return 'tblbk_pages';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('title_en, extension, contact_email, created_time, created_by, modified_time, modified_by', 'required'),
			array('created_by, modified_by, is_inactive', 'numerical', 'integerOnly'=>true),
			array('title_en, title_id, title_jp', 'length', 'max'=>50),
			array('extension', 'length', 'max'=>20),
			array('contact_email, facebook, twitter, gplus', 'length', 'max'=>255),
			array('description_en, description_id, description_jp', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, title_en, title_id, title_jp, description_en, description_id, description_jp, extension, contact_email, facebook, twitter, gplus, created_time, created_by, modified_time, modified_by, is_inactive', 'safe', 'on'=>'search'),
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
			'extension' => 'Extension',
			'contact_email' => 'Contact Email',
			'facebook' => 'Facebook',
			'twitter' => 'Twitter',
			'gplus' => 'Gplus',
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
		$criteria->compare('extension',$this->extension,true);
		$criteria->compare('contact_email',$this->contact_email,true);
		$criteria->compare('facebook',$this->facebook,true);
		$criteria->compare('twitter',$this->twitter,true);
		$criteria->compare('gplus',$this->gplus,true);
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