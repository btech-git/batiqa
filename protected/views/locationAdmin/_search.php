<?php
/* @var $this LocationAdminController */
/* @var $model Hotel */
/* @var $form CActiveForm */
?>

<div class="wide form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'action'=>Yii::app()->createUrl($this->route),
	'method'=>'get',
)); ?>

	<div class="row">
		<?php echo $form->label($model,'HotelCode'); ?>
		<?php echo $form->textField($model,'HotelCode',array('size'=>10,'maxlength'=>10)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'HotelName'); ?>
		<?php echo $form->textField($model,'HotelName',array('size'=>50,'maxlength'=>50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'HotelOpening'); ?>
		<?php echo $form->textField($model,'HotelOpening',array('size'=>60,'maxlength'=>255)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'HotelPublish'); ?>
		<?php echo $form->textField($model,'HotelPublish'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'HotelArea'); ?>
		<?php echo $form->textField($model,'HotelArea',array('size'=>20,'maxlength'=>20)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'NumberOfRooms'); ?>
		<?php echo $form->textField($model,'NumberOfRooms'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'NumberOfMeetingRooms'); ?>
		<?php echo $form->textField($model,'NumberOfMeetingRooms'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'HotelURL'); ?>
		<?php echo $form->textField($model,'HotelURL',array('size'=>50,'maxlength'=>50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'HotelImages'); ?>
		<?php echo $form->textField($model,'HotelImages',array('size'=>50,'maxlength'=>50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Address1'); ?>
		<?php echo $form->textField($model,'Address1',array('size'=>60,'maxlength'=>255)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Address2'); ?>
		<?php echo $form->textField($model,'Address2',array('size'=>60,'maxlength'=>255)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Province'); ?>
		<?php echo $form->textField($model,'Province',array('size'=>50,'maxlength'=>50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Tel'); ?>
		<?php echo $form->textField($model,'Tel',array('size'=>60,'maxlength'=>99)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Fax'); ?>
		<?php echo $form->textField($model,'Fax',array('size'=>60,'maxlength'=>99)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Price'); ?>
		<?php echo $form->textField($model,'Price'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Lat'); ?>
		<?php echo $form->textField($model,'Lat',array('size'=>50,'maxlength'=>50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Long'); ?>
		<?php echo $form->textField($model,'Long',array('size'=>50,'maxlength'=>50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'SuperiorRoom'); ?>
		<?php echo $form->textField($model,'SuperiorRoom'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'ApartmentRoom'); ?>
		<?php echo $form->textField($model,'ApartmentRoom'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'GuestRoom'); ?>
		<?php echo $form->textField($model,'GuestRoom'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'HollywoodTwin'); ?>
		<?php echo $form->textField($model,'HollywoodTwin'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'SuperiorKing'); ?>
		<?php echo $form->textField($model,'SuperiorKing'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Apartment'); ?>
		<?php echo $form->textField($model,'Apartment'); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'HollywoodTwinDesc'); ?>
		<?php echo $form->textField($model,'HollywoodTwinDesc',array('size'=>60,'maxlength'=>2555)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'SuperiorKingDesc'); ?>
		<?php echo $form->textField($model,'SuperiorKingDesc',array('size'=>60,'maxlength'=>2555)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'ApartmentDesc'); ?>
		<?php echo $form->textField($model,'ApartmentDesc',array('size'=>60,'maxlength'=>2555)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'AirportName'); ?>
		<?php echo $form->textField($model,'AirportName',array('size'=>60,'maxlength'=>255)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'TrainStationName'); ?>
		<?php echo $form->textField($model,'TrainStationName',array('size'=>60,'maxlength'=>255)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'BuswayName'); ?>
		<?php echo $form->textField($model,'BuswayName',array('size'=>60,'maxlength'=>255)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'AirportDrivingDirection'); ?>
		<?php echo $form->textField($model,'AirportDrivingDirection',array('size'=>60,'maxlength'=>2550)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'TrainDrivingDirection'); ?>
		<?php echo $form->textField($model,'TrainDrivingDirection',array('size'=>60,'maxlength'=>2556)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'BuswayDrivingDirection'); ?>
		<?php echo $form->textField($model,'BuswayDrivingDirection',array('size'=>60,'maxlength'=>2556)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Facilities'); ?>
		<?php echo $form->textField($model,'Facilities',array('size'=>60,'maxlength'=>2555)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Description'); ?>
		<?php echo $form->textArea($model,'Description',array('rows'=>6, 'cols'=>50)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'HotelGallery'); ?>
		<?php echo $form->textField($model,'HotelGallery',array('size'=>60,'maxlength'=>2555)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Breakfast'); ?>
		<?php echo $form->textField($model,'Breakfast',array('size'=>1,'maxlength'=>1)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Reception'); ?>
		<?php echo $form->textField($model,'Reception',array('size'=>1,'maxlength'=>1)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Wifi'); ?>
		<?php echo $form->textField($model,'Wifi',array('size'=>1,'maxlength'=>1)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Dinning'); ?>
		<?php echo $form->textField($model,'Dinning',array('size'=>1,'maxlength'=>1)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'BusinessCenter'); ?>
		<?php echo $form->textField($model,'BusinessCenter',array('size'=>1,'maxlength'=>1)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'MeetingRoom'); ?>
		<?php echo $form->textField($model,'MeetingRoom',array('size'=>1,'maxlength'=>1)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Bed'); ?>
		<?php echo $form->textField($model,'Bed',array('size'=>1,'maxlength'=>1)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'SwimmingPool'); ?>
		<?php echo $form->textField($model,'SwimmingPool',array('size'=>1,'maxlength'=>1)); ?>
	</div>

	<div class="row">
		<?php echo $form->label($model,'Massage'); ?>
		<?php echo $form->textField($model,'Massage',array('size'=>1,'maxlength'=>1)); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Search'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- search-form -->