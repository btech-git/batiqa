<?php

/**
 * This is the model class for table "tblbk_hotel".
 *
 * The followings are the available columns in table 'tblbk_hotel':
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $description_en
 * @property string $description_id
 * @property string $description_jp
 * @property string $phone
 * @property string $fax
 * @property string $email
 * @property string $community
 * @property string $address_1
 * @property string $address_2
 * @property string $city
 * @property string $province_en
 * @property string $province_id
 * @property string $province_jp
 * @property string $area_en
 * @property string $area_id
 * @property string $area_jp
 * @property string $zip_code
 * @property integer $country_id
 * @property string $google_map
 * @property string $neighbourhood
 * @property integer $government_tax
 * @property integer $service_charge
 * @property integer $start_price
 * @property double $latitude
 * @property double $longitude
 * @property string $airport_name_en
 * @property string $airport_name_id
 * @property string $airport_name_jp
 * @property string $airport_direction_en
 * @property string $airport_direction_id
 * @property string $airport_direction_jp
 * @property string $train_station_name_en
 * @property string $train_station_name_id
 * @property string $train_station_name_jp
 * @property string $train_station_direction_en
 * @property string $train_station_direction_id
 * @property string $train_station_direction_jp
 * @property string $tj_shelter_name_en
 * @property string $tj_shelter_name_id
 * @property string $tj_shelter_name_jp
 * @property string $tj_shelter_direction_en
 * @property string $tj_shelter_direction_id
 * @property string $tj_shelter_direction_jp
 * @property string $opening_en
 * @property string $opening_id
 * @property string $opening_jp
 * @property string $created_time
 * @property integer $created_by
 * @property string $modified_time
 * @property integer $modified_by
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property Amenity[] $amenities
 * @property Extra[] $extras
 * @property Facility[] $facilities
 * @property UserAccess $modifiedBy
 * @property Country $country
 * @property UserAccess $createdBy
 * @property HotelImage[] $hotelImages
 * @property HotelUserAccess[] $hotelUserAccesses
 * @property Letter[] $letters
 * @property Promo[] $promos
 * @property RateType[] $rateTypes
 * @property RoomType[] $roomTypes
 */
class Hotel extends CActiveRecord
{
	/**
	 * Returns the static model of the specified AR class.
	 * @param string $className active record class name.
	 * @return Hotel the static model class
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
		return 'tblbk_hotel';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('code, name, country_id, created_time, created_by, modified_by', 'required'),
			array('country_id, government_tax, service_charge, start_price, created_by, modified_by, is_inactive', 'numerical', 'integerOnly'=>true),
			array('latitude, longitude', 'numerical'),
			array('code', 'length', 'max'=>15),
			array('name, city, province_en, province_id, province_jp, train_station_name_en, train_station_name_id, train_station_name_jp, tj_shelter_name_en, tj_shelter_name_id, tj_shelter_name_jp, opening_en, opening_id, opening_jp', 'length', 'max'=>50),
			array('phone, fax', 'length', 'max'=>25),
			array('email, address_1, address_2', 'length', 'max'=>255),
			array('area_en, area_id, area_jp', 'length', 'max'=>20),
			array('zip_code', 'length', 'max'=>10),
			array('airport_name_en, airport_name_id, airport_name_jp', 'length', 'max'=>100),
			array('description_en, description_id, description_jp, community, google_map, neighbourhood, airport_direction_en, airport_direction_id, airport_direction_jp, train_station_direction_en, train_station_direction_id, train_station_direction_jp, tj_shelter_direction_en, tj_shelter_direction_id, tj_shelter_direction_jp, modified_time', 'safe'),
			// The following rule is used by search().
			// Please remove those attributes that should not be searched.
			array('id, code, name, description_en, description_id, description_jp, phone, fax, email, community, address_1, address_2, city, province_en, province_id, province_jp, area_en, area_id, area_jp, zip_code, country_id, google_map, neighbourhood, government_tax, service_charge, start_price, latitude, longitude, airport_name_en, airport_name_id, airport_name_jp, airport_direction_en, airport_direction_id, airport_direction_jp, train_station_name_en, train_station_name_id, train_station_name_jp, train_station_direction_en, train_station_direction_id, train_station_direction_jp, tj_shelter_name_en, tj_shelter_name_id, tj_shelter_name_jp, tj_shelter_direction_en, tj_shelter_direction_id, tj_shelter_direction_jp, opening_en, opening_id, opening_jp, created_time, created_by, modified_time, modified_by, is_inactive', 'safe', 'on'=>'search'),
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
			'amenities' => array(self::HAS_MANY, 'Amenity', 'hotel_id'),
			'extras' => array(self::HAS_MANY, 'Extra', 'hotel_id'),
			'facilities' => array(self::HAS_MANY, 'Facility', 'hotel_id'),
			'modifiedBy' => array(self::BELONGS_TO, 'UserAccess', 'modified_by'),
			'country' => array(self::BELONGS_TO, 'Country', 'country_id'),
			'createdBy' => array(self::BELONGS_TO, 'UserAccess', 'created_by'),
			'hotelImages' => array(self::HAS_MANY, 'HotelImage', 'hotel_id'),
			'hotelUserAccesses' => array(self::HAS_MANY, 'HotelUserAccess', 'hotel_id'),
			'letters' => array(self::HAS_MANY, 'Letter', 'hotel_id'),
			'promos' => array(self::HAS_MANY, 'Promo', 'hotel_id'),
			'rateTypes' => array(self::HAS_MANY, 'RateType', 'hotel_id'),
			'roomTypes' => array(self::HAS_MANY, 'RoomType', 'hotel_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'description_en' => 'Description En',
			'description_id' => 'Description',
			'description_jp' => 'Description Jp',
			'phone' => 'Phone',
			'fax' => 'Fax',
			'email' => 'Email',
			'community' => 'Community',
			'address_1' => 'Address 1',
			'address_2' => 'Address 2',
			'city' => 'City',
			'province_en' => 'Province En',
			'province_id' => 'Province',
			'province_jp' => 'Province Jp',
			'area_en' => 'Area En',
			'area_id' => 'Area',
			'area_jp' => 'Area Jp',
			'zip_code' => 'Zip Code',
			'country_id' => 'Country',
			'google_map' => 'Google Map',
			'neighbourhood' => 'Neighbourhood',
			'government_tax' => 'Government Tax',
			'service_charge' => 'Service Charge',
			'start_price' => 'Start Price',
			'latitude' => 'Latitude',
			'longitude' => 'Longitude',
			'airport_name_en' => 'Airport Name En',
			'airport_name_id' => 'Airport Name',
			'airport_name_jp' => 'Airport Name Jp',
			'airport_direction_en' => 'Airport Direction En',
			'airport_direction_id' => 'Airport Direction',
			'airport_direction_jp' => 'Airport Direction Jp',
			'train_station_name_en' => 'Train Station Name En',
			'train_station_name_id' => 'Train Station Name',
			'train_station_name_jp' => 'Train Station Name Jp',
			'train_station_direction_en' => 'Train Station Direction En',
			'train_station_direction_id' => 'Train Station Direction',
			'train_station_direction_jp' => 'Train Station Direction Jp',
			'tj_shelter_name_en' => 'Tj Shelter Name En',
			'tj_shelter_name_id' => 'Tj Shelter Name',
			'tj_shelter_name_jp' => 'Tj Shelter Name Jp',
			'tj_shelter_direction_en' => 'Tj Shelter Direction En',
			'tj_shelter_direction_id' => 'Tj Shelter Direction',
			'tj_shelter_direction_jp' => 'Tj Shelter Direction Jp',
			'opening_en' => 'Opening En',
			'opening_id' => 'Opening',
			'opening_jp' => 'Opening Jp',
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
		$criteria->compare('code',$this->code,true);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('description_en',$this->description_en,true);
		$criteria->compare('description_id',$this->description_id,true);
		$criteria->compare('description_jp',$this->description_jp,true);
		$criteria->compare('phone',$this->phone,true);
		$criteria->compare('fax',$this->fax,true);
		$criteria->compare('email',$this->email,true);
		$criteria->compare('community',$this->community,true);
		$criteria->compare('address_1',$this->address_1,true);
		$criteria->compare('address_2',$this->address_2,true);
		$criteria->compare('city',$this->city,true);
		$criteria->compare('province_en',$this->province_en,true);
		$criteria->compare('province_id',$this->province_id,true);
		$criteria->compare('province_jp',$this->province_jp,true);
		$criteria->compare('area_en',$this->area_en,true);
		$criteria->compare('area_id',$this->area_id,true);
		$criteria->compare('area_jp',$this->area_jp,true);
		$criteria->compare('zip_code',$this->zip_code,true);
		$criteria->compare('country_id',$this->country_id);
		$criteria->compare('google_map',$this->google_map,true);
		$criteria->compare('neighbourhood',$this->neighbourhood,true);
		$criteria->compare('government_tax',$this->government_tax);
		$criteria->compare('service_charge',$this->service_charge);
		$criteria->compare('start_price',$this->start_price);
		$criteria->compare('latitude',$this->latitude);
		$criteria->compare('longitude',$this->longitude);
		$criteria->compare('airport_name_en',$this->airport_name_en,true);
		$criteria->compare('airport_name_id',$this->airport_name_id,true);
		$criteria->compare('airport_name_jp',$this->airport_name_jp,true);
		$criteria->compare('airport_direction_en',$this->airport_direction_en,true);
		$criteria->compare('airport_direction_id',$this->airport_direction_id,true);
		$criteria->compare('airport_direction_jp',$this->airport_direction_jp,true);
		$criteria->compare('train_station_name_en',$this->train_station_name_en,true);
		$criteria->compare('train_station_name_id',$this->train_station_name_id,true);
		$criteria->compare('train_station_name_jp',$this->train_station_name_jp,true);
		$criteria->compare('train_station_direction_en',$this->train_station_direction_en,true);
		$criteria->compare('train_station_direction_id',$this->train_station_direction_id,true);
		$criteria->compare('train_station_direction_jp',$this->train_station_direction_jp,true);
		$criteria->compare('tj_shelter_name_en',$this->tj_shelter_name_en,true);
		$criteria->compare('tj_shelter_name_id',$this->tj_shelter_name_id,true);
		$criteria->compare('tj_shelter_name_jp',$this->tj_shelter_name_jp,true);
		$criteria->compare('tj_shelter_direction_en',$this->tj_shelter_direction_en,true);
		$criteria->compare('tj_shelter_direction_id',$this->tj_shelter_direction_id,true);
		$criteria->compare('tj_shelter_direction_jp',$this->tj_shelter_direction_jp,true);
		$criteria->compare('opening_en',$this->opening_en,true);
		$criteria->compare('opening_id',$this->opening_id,true);
		$criteria->compare('opening_jp',$this->opening_jp,true);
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