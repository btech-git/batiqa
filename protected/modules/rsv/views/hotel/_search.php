<?php
/* @var $this AdminController */
/* @var $data Hotel */
?>
<?php
$hotel_image = HotelImage::model()->findByAttributes(array('hotel_id'=>$data->id, 'is_inactive'=>0, 'is_primary_image'=>1)); 

/*$criteriaHotel = new CDbCriteria;
$criteriaHotel->together = true;
$criteriaHotel->with = array('roomType');
$criteriaHotel->compare('roomType.hotel_id', $data->id);
$hotelRoomTypePackages = HotelRoomTypePackage::model()->findAll($criteria);
$hotel_room_type_package_ids = array();
*foreach ($hotelRoomTypePackages as $hotelRoomTypePackage):
    $hotel_room_type_package_ids[] = $hotelRoomTypePackage->id;
endforeach;

$criteriaInventory = new CDbCriteria;
$criteriaInventory->addInCondition('hotel_room_type_package_id', $hotel_room_type_package_ids);
$inventories = Inventory::model()->findAll($criteriaAvailable);*/
?>
<div class="view">

	<!--<b><?php echo CHtml::encode($data->getAttributeLabel('code')); ?>:</b>
	<?php echo CHtml::link(CHtml::encode($data->code), array('site/hotel', 'q'=>$data->code)); ?>
	<br />-->

	<div class="hotel-pict">
           <?php echo CHtml::link(CHtml::image(Yii::app()->baseUrl . '/images/hotels/' . $hotel_image->filename, '', array('style'=>'width:25%')), '', array('rel'=>'lightbox')); ?>
        </div>
        		
	<!--<b><?php echo CHtml::encode($data->getAttributeLabel('name')); ?>:</b>-->
	<?php //echo CHtml::link(CHtml::encode($data->name), array('site/hotel', 'q'=>$data->code)); ?>
        <?php echo CHtml::encode($data->name); ?>
	<br />
	
	<!--<b><?php echo CHtml::encode($data->getAttributeLabel('address_1')); ?>:</b>-->
	<?php echo CHtml::encode($data->address_2); ?>
	<br />

	<!--<b><?php echo CHtml::encode($data->getAttributeLabel('address_2')); ?>:</b>-->
	<?php echo CHtml::encode($data->address_2); ?>
	<br />

	<!--<b><?php echo CHtml::encode($data->getAttributeLabel('opening_eng')); ?>:</b>-->
	<?php echo CHtml::encode($data->opening_eng); ?>
	<br />

	<!--<b><?php echo CHtml::encode($data->getAttributeLabel('price')); ?>:</b>-->
	<?php echo CHtml::encode($data->start_price); ?>
	<br />
        <?php echo CHtml::link('Book Now', array('hotel/rate'), '',array('class'=>'small button'));?>
	
	<?php /*<b><?php echo CHtml::encode($data->getAttributeLabel('HotelPublish')); ?>:</b>
	<?php echo CHtml::encode($data->HotelPublish); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('HotelArea')); ?>:</b>
	<?php echo CHtml::encode($data->HotelArea); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('NumberOfRooms')); ?>:</b>
	<?php echo CHtml::encode($data->NumberOfRooms); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('NumberOfMeetingRooms')); ?>:</b>
	<?php echo CHtml::encode($data->NumberOfMeetingRooms); ?>
	<br />
	<br>
	<?php /*
	<b><?php echo CHtml::encode($data->getAttributeLabel('HotelURL')); ?>:</b>
	<?php echo CHtml::encode($data->HotelURL); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('HotelImages')); ?>:</b>
	<?php echo CHtml::encode($data->HotelImages); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Address1')); ?>:</b>
	<?php echo CHtml::encode($data->Address1); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Address2')); ?>:</b>
	<?php echo CHtml::encode($data->Address2); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Province')); ?>:</b>
	<?php echo CHtml::encode($data->Province); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Tel')); ?>:</b>
	<?php echo CHtml::encode($data->Tel); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Fax')); ?>:</b>
	<?php echo CHtml::encode($data->Fax); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Price')); ?>:</b>
	<?php echo CHtml::encode($data->Price); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Lat')); ?>:</b>
	<?php echo CHtml::encode($data->Lat); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Long')); ?>:</b>
	<?php echo CHtml::encode($data->Long); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('SuperiorRoom')); ?>:</b>
	<?php echo CHtml::encode($data->SuperiorRoom); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('ApartmentRoom')); ?>:</b>
	<?php echo CHtml::encode($data->ApartmentRoom); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('GuestRoom')); ?>:</b>
	<?php echo CHtml::encode($data->GuestRoom); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('HollywoodTwin')); ?>:</b>
	<?php echo CHtml::encode($data->HollywoodTwin); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('SuperiorKing')); ?>:</b>
	<?php echo CHtml::encode($data->SuperiorKing); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Apartment')); ?>:</b>
	<?php echo CHtml::encode($data->Apartment); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('HollywoodTwinDesc')); ?>:</b>
	<?php echo CHtml::encode($data->HollywoodTwinDesc); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('SuperiorKingDesc')); ?>:</b>
	<?php echo CHtml::encode($data->SuperiorKingDesc); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('ApartmentDesc')); ?>:</b>
	<?php echo CHtml::encode($data->ApartmentDesc); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('AirportName')); ?>:</b>
	<?php echo CHtml::encode($data->AirportName); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('TrainStationName')); ?>:</b>
	<?php echo CHtml::encode($data->TrainStationName); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('BuswayName')); ?>:</b>
	<?php echo CHtml::encode($data->BuswayName); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('AirportDrivingDirection')); ?>:</b>
	<?php echo CHtml::encode($data->AirportDrivingDirection); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('TrainDrivingDirection')); ?>:</b>
	<?php echo CHtml::encode($data->TrainDrivingDirection); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('BuswayDrivingDirection')); ?>:</b>
	<?php echo CHtml::encode($data->BuswayDrivingDirection); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Facilities')); ?>:</b>
	<?php echo CHtml::encode($data->Facilities); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Description')); ?>:</b>
	<?php echo CHtml::encode($data->Description); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('HotelGallery')); ?>:</b>
	<?php echo CHtml::encode($data->HotelGallery); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Breakfast')); ?>:</b>
	<?php echo CHtml::encode($data->Breakfast); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Reception')); ?>:</b>
	<?php echo CHtml::encode($data->Reception); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Wifi')); ?>:</b>
	<?php echo CHtml::encode($data->Wifi); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Dinning')); ?>:</b>
	<?php echo CHtml::encode($data->Dinning); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('BusinessCenter')); ?>:</b>
	<?php echo CHtml::encode($data->BusinessCenter); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('MeetingRoom')); ?>:</b>
	<?php echo CHtml::encode($data->MeetingRoom); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Bed')); ?>:</b>
	<?php echo CHtml::encode($data->Bed); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('SwimmingPool')); ?>:</b>
	<?php echo CHtml::encode($data->SwimmingPool); ?>
	<br />

	<b><?php echo CHtml::encode($data->getAttributeLabel('Massage')); ?>:</b>
	<?php echo CHtml::encode($data->Massage); ?>
	<br />

	*/ ?>

</div>