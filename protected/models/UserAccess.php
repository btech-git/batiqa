<?php

/**
 * This is the model class for table "tblbk_user_access".
 *
 * The followings are the available columns in table 'tblbk_user_access':
 * @property integer $id
 * @property string $username
 * @property string $password
 * @property string $salt
 * @property string $name
 * @property string $email
 * @property string $created_time
 * @property integer $created_by
 * @property string $modified_time
 * @property integer $modified_by
 * @property integer $is_inactive
 *
 * The followings are the available model relations:
 * @property Amenity[] $amenities
 * @property Amenity[] $amenities1
 * @property BeBatiqa[] $beBatiqas
 * @property BeBatiqa[] $beBatiqas1
 * @property Extra[] $extras
 * @property Extra[] $extras1
 * @property Facility[] $facilities
 * @property Facility[] $facilities1
 * @property HomeBanner[] $homeBanners
 * @property HomeBanner[] $homeBanners1
 * @property HomeIcon[] $homeIcons
 * @property HomeIcon[] $homeIcons1
 * @property HomePhoto[] $homePhotos
 * @property HomePhoto[] $homePhotos1
 * @property HomeSidebar[] $homeSidebars
 * @property HomeSidebar[] $homeSidebars1
 * @property Hotel[] $hotels
 * @property Hotel[] $hotels1
 * @property HotelImage[] $hotelImages
 * @property HotelImage[] $hotelImages1
 * @property HotelUserAccess[] $hotelUserAccesses
 * @property HotelUserAccess[] $hotelUserAccesses1
 * @property HotelUserAccess[] $hotelUserAccesses2
 * @property Icon[] $icons
 * @property Icon[] $icons1
 * @property InventoryAvailability[] $inventoryAvailabilities
 * @property InventoryAvailability[] $inventoryAvailabilities1
 * @property InventoryRatePlan[] $inventoryRatePlans
 * @property InventoryRatePlan[] $inventoryRatePlans1
 * @property Letter[] $letters
 * @property Letter[] $letters1
 * @property Log[] $logs
 * @property Offer[] $offers
 * @property Offer[] $offers1
 * @property Package[] $packages
 * @property Package[] $packages1
 * @property Pages[] $pages
 * @property Pages[] $pages1
 * @property Promo[] $promos
 * @property Promo[] $promos1
 * @property RatePlan[] $ratePlans
 * @property RatePlan[] $ratePlans1
 * @property RateType[] $rateTypes
 * @property RateType[] $rateTypes1
 * @property RoomType[] $roomTypes
 * @property RoomType[] $roomTypes1
 * @property RoomTypeAmenity[] $roomTypeAmenities
 * @property RoomTypeAmenity[] $roomTypeAmenities1
 * @property RoomTypeExtra[] $roomTypeExtras
 * @property RoomTypeExtra[] $roomTypeExtras1
 * @property RoomTypeImage[] $roomTypeImages
 * @property RoomTypeImage[] $roomTypeImages1
 * @property UserAccess $createdBy
 * @property UserAccess[] $userAccesses
 * @property UserAccess $modifiedBy
 * @property UserAccess[] $userAccesses1
 */
class UserAccess extends CActiveRecord {
    public $hotel_id;
    public $roles = array();

    /**
     * Returns the static model of the specified AR class.
     * @param string $className active record class name.
     * @return UserAccess the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return 'tblbk_user_access';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('username, password, salt, name', 'required'),
            array('created_by, modified_by, is_inactive', 'numerical', 'integerOnly' => true),
            array('username', 'length', 'max' => 50),
            array('password', 'length', 'max' => 32),
            array('salt', 'length', 'max' => 48),
            array('name, email', 'length', 'max' => 255),
            array('roles', 'safe'),
            array('created_time', 'default', 'value' => date('Y-m-d H:i:s'), 'setOnEmpty' => true, 'on' => 'insert'),
            array('modified_time', 'default', 'value' => '0000-00-00 00:00:00', 'setOnEmpty' => true, 'on' => 'insert'),
            // The following rule is used by search().
            // Please remove those attributes that should not be searched.
            array('id, username, password, salt, name, email, created_time, created_by, modified_time, modified_by, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'amenities' => array(self::HAS_MANY, 'Amenity', 'modified_by'),
            'amenities1' => array(self::HAS_MANY, 'Amenity', 'created_by'),
            'beBatiqas' => array(self::HAS_MANY, 'BeBatiqa', 'modified_by'),
            'beBatiqas1' => array(self::HAS_MANY, 'BeBatiqa', 'created_by'),
            'extras' => array(self::HAS_MANY, 'Extra', 'modified_by'),
            'extras1' => array(self::HAS_MANY, 'Extra', 'created_by'),
            'facilities' => array(self::HAS_MANY, 'Facility', 'created_by'),
            'facilities1' => array(self::HAS_MANY, 'Facility', 'modified_by'),
            'homeBanners' => array(self::HAS_MANY, 'HomeBanner', 'created_by'),
            'homeBanners1' => array(self::HAS_MANY, 'HomeBanner', 'modified_by'),
            'homeIcons' => array(self::HAS_MANY, 'HomeIcon', 'modified_by'),
            'homeIcons1' => array(self::HAS_MANY, 'HomeIcon', 'created_by'),
            'homePhotos' => array(self::HAS_MANY, 'HomePhoto', 'modified_by'),
            'homePhotos1' => array(self::HAS_MANY, 'HomePhoto', 'created_by'),
            'homeSidebars' => array(self::HAS_MANY, 'HomeSidebar', 'modified_by'),
            'homeSidebars1' => array(self::HAS_MANY, 'HomeSidebar', 'created_by'),
            'hotels' => array(self::HAS_MANY, 'Hotel', 'modified_by'),
            'hotels1' => array(self::HAS_MANY, 'Hotel', 'created_by'),
            'hotelImages' => array(self::HAS_MANY, 'HotelImage', 'created_by'),
            'hotelImages1' => array(self::HAS_MANY, 'HotelImage', 'modified_by'),
            'hotelUserAccesses' => array(self::HAS_MANY, 'HotelUserAccess', 'modified_by'),
            'hotelUserAccesses1' => array(self::HAS_MANY, 'HotelUserAccess', 'user_access_id'),
            'hotelUserAccesses2' => array(self::HAS_MANY, 'HotelUserAccess', 'created_by'),
            'icons' => array(self::HAS_MANY, 'Icon', 'modified_by'),
            'icons1' => array(self::HAS_MANY, 'Icon', 'created_by'),
            'inventoryAvailabilities' => array(self::HAS_MANY, 'InventoryAvailability', 'modified_by'),
            'inventoryAvailabilities1' => array(self::HAS_MANY, 'InventoryAvailability', 'created_by'),
            'inventoryRatePlans' => array(self::HAS_MANY, 'InventoryRatePlan', 'modified_by'),
            'inventoryRatePlans1' => array(self::HAS_MANY, 'InventoryRatePlan', 'created_by'),
            'letters' => array(self::HAS_MANY, 'Letter', 'modified_by'),
            'letters1' => array(self::HAS_MANY, 'Letter', 'created_by'),
            'logs' => array(self::HAS_MANY, 'Log', 'user_access_id'),
            'offers' => array(self::HAS_MANY, 'Offer', 'modified_by'),
            'offers1' => array(self::HAS_MANY, 'Offer', 'created_by'),
            'packages' => array(self::HAS_MANY, 'Package', 'modified_by'),
            'packages1' => array(self::HAS_MANY, 'Package', 'created_by'),
            'pages' => array(self::HAS_MANY, 'Pages', 'modified_by'),
            'pages1' => array(self::HAS_MANY, 'Pages', 'created_by'),
            'promos' => array(self::HAS_MANY, 'Promo', 'modified_by'),
            'promos1' => array(self::HAS_MANY, 'Promo', 'created_by'),
            'ratePlans' => array(self::HAS_MANY, 'RatePlan', 'created_by'),
            'ratePlans1' => array(self::HAS_MANY, 'RatePlan', 'modified_by'),
            'rateTypes' => array(self::HAS_MANY, 'RateType', 'created_by'),
            'rateTypes1' => array(self::HAS_MANY, 'RateType', 'modified_by'),
            'roomTypes' => array(self::HAS_MANY, 'RoomType', 'created_by'),
            'roomTypes1' => array(self::HAS_MANY, 'RoomType', 'modified_by'),
            'roomTypeAmenities' => array(self::HAS_MANY, 'RoomTypeAmenity', 'modified_by'),
            'roomTypeAmenities1' => array(self::HAS_MANY, 'RoomTypeAmenity', 'created_by'),
            'roomTypeExtras' => array(self::HAS_MANY, 'RoomTypeExtra', 'modified_by'),
            'roomTypeExtras1' => array(self::HAS_MANY, 'RoomTypeExtra', 'created_by'),
            'roomTypeImages' => array(self::HAS_MANY, 'RoomTypeImage', 'modified_by'),
            'roomTypeImages1' => array(self::HAS_MANY, 'RoomTypeImage', 'created_by'),
            'createdBy' => array(self::BELONGS_TO, 'UserAccess', 'created_by'),
            'userAccesses' => array(self::HAS_MANY, 'UserAccess', 'created_by'),
            'modifiedBy' => array(self::BELONGS_TO, 'UserAccess', 'modified_by'),
            'userAccesses1' => array(self::HAS_MANY, 'UserAccess', 'modified_by'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'username' => 'Username',
            'password' => 'Password',
            'salt' => 'Salt',
            'name' => 'Name',
            'email' => 'Email',
            'created_time' => 'Created Time',
            'created_by' => 'Created By',
            'modified_time' => 'Modified Time',
            'modified_by' => 'Modified By',
            'is_inactive' => 'Is Inactive',
        );
    }
    
    public function scopes() {
        return array(
            'notsafe' => array(
                'select' => 'id, username, password, name',
            ),
        );
    }

    public function afterFind() {
        parent::afterFind();

        $auth = Yii::app()->authManager;

        $authItems = array_keys($auth->getAuthItems(null, $this->id));
        $this->roles = empty($authItems) ? array() : array_combine($authItems, $authItems);
    }

    public function afterSave() {
        parent::afterSave();

        $auth = Yii::app()->authManager;

        if ($this->scenario === 'insert') {
            foreach ($this->roles as $role) {
                $auth->assign($role, $this->id);
            }
        } else {
            $authItems = array_keys($auth->getAuthItems(null, $this->id));
            $assignedRoles = empty($authItems) ? array() : array_combine($authItems, $authItems);

            foreach ($this->roles as $role) {
                if (!$auth->isAssigned($role, $this->id))
                    $auth->assign($role, $this->id);

                unset($assignedRoles[$role]);
            }

            foreach ($assignedRoles as $role) {
                $auth->revoke($role, $this->id);
            }
        }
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
        $criteria->compare('username', $this->username, true);
        $criteria->compare('password', $this->password, true);
        $criteria->compare('salt', $this->salt, true);
        $criteria->compare('name', $this->name, true);
        $criteria->compare('email', $this->email, true);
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
    
    public function displayAllRoles() {
        $roles_data = array();
        foreach ($this->roles as $role) {
            $roles_data[] = $role;
        }
        return implode('; ', $roles_data);
    }

}