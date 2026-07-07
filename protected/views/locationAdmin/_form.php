<?php
/* @var $this LocationAdminController */
/* @var $model Hotel */
/* @var $form CActiveForm */
?>

<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'hotel-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model,'HotelCode'); ?>
		<?php echo $form->textField($model,'HotelCode',array('size'=>10,'maxlength'=>10)); ?>
		<?php echo $form->error($model,'HotelCode'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'HotelName'); ?>
		<?php echo $form->textField($model,'HotelName',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'HotelName'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'HotelOpening'); ?>
		<?php echo $form->textField($model,'HotelOpening',array('size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'HotelOpening'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'HotelPublish'); ?>
		<?php echo $form->textField($model,'HotelPublish'); ?>
		<?php echo $form->error($model,'HotelPublish'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'HotelArea'); ?>
		<?php echo $form->textField($model,'HotelArea',array('size'=>20,'maxlength'=>20)); ?>
		<?php echo $form->error($model,'HotelArea'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'NumberOfRooms'); ?>
		<?php echo $form->textField($model,'NumberOfRooms'); ?>
		<?php echo $form->error($model,'NumberOfRooms'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'NumberOfMeetingRooms'); ?>
		<?php echo $form->textField($model,'NumberOfMeetingRooms'); ?>
		<?php echo $form->error($model,'NumberOfMeetingRooms'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'HotelURL'); ?>
		<?php echo $form->textField($model,'HotelURL',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'HotelURL'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'HotelImages'); ?>
		<?php echo $form->textField($model,'HotelImages',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'HotelImages'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Address1'); ?>
		<?php echo $form->textField($model,'Address1',array('size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'Address1'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Address2'); ?>
		<?php echo $form->textField($model,'Address2',array('size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'Address2'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Province'); ?>
		<?php echo $form->textField($model,'Province',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'Province'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Tel'); ?>
		<?php echo $form->textField($model,'Tel',array('size'=>60,'maxlength'=>99)); ?>
		<?php echo $form->error($model,'Tel'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Fax'); ?>
		<?php echo $form->textField($model,'Fax',array('size'=>60,'maxlength'=>99)); ?>
		<?php echo $form->error($model,'Fax'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Price'); ?>
		<?php echo $form->textField($model,'Price'); ?>
		<?php echo $form->error($model,'Price'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Lat'); ?>
		<?php echo $form->textField($model,'Lat',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'Lat'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Long'); ?>
		<?php echo $form->textField($model,'Long',array('size'=>50,'maxlength'=>50)); ?>
		<?php echo $form->error($model,'Long'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'SuperiorRoom'); ?>
		<?php echo $form->textField($model,'SuperiorRoom'); ?>
		<?php echo $form->error($model,'SuperiorRoom'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'ApartmentRoom'); ?>
		<?php echo $form->textField($model,'ApartmentRoom'); ?>
		<?php echo $form->error($model,'ApartmentRoom'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'GuestRoom'); ?>
		<?php echo $form->textField($model,'GuestRoom'); ?>
		<?php echo $form->error($model,'GuestRoom'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'HollywoodTwin'); ?>
		<?php echo $form->textField($model,'HollywoodTwin'); ?>
		<?php echo $form->error($model,'HollywoodTwin'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'SuperiorKing'); ?>
		<?php echo $form->textField($model,'SuperiorKing'); ?>
		<?php echo $form->error($model,'SuperiorKing'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Apartment'); ?>
		<?php echo $form->textField($model,'Apartment'); ?>
		<?php echo $form->error($model,'Apartment'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'HollywoodTwinDesc'); ?>
		<?php echo $form->textField($model,'HollywoodTwinDesc',array('size'=>60,'maxlength'=>2555)); ?>
		<?php echo $form->error($model,'HollywoodTwinDesc'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'SuperiorKingDesc'); ?>
		<?php echo $form->textField($model,'SuperiorKingDesc',array('size'=>60,'maxlength'=>2555)); ?>
		<?php echo $form->error($model,'SuperiorKingDesc'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'ApartmentDesc'); ?>
		<?php echo $form->textField($model,'ApartmentDesc',array('size'=>60,'maxlength'=>2555)); ?>
		<?php echo $form->error($model,'ApartmentDesc'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'AirportName'); ?>
		<?php echo $form->textField($model,'AirportName',array('size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'AirportName'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'TrainStationName'); ?>
		<?php echo $form->textField($model,'TrainStationName',array('size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'TrainStationName'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'BuswayName'); ?>
		<?php echo $form->textField($model,'BuswayName',array('size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'BuswayName'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'AirportDrivingDirection'); ?>
		<?php echo $form->textField($model,'AirportDrivingDirection',array('size'=>60,'maxlength'=>2550)); ?>
		<?php echo $form->error($model,'AirportDrivingDirection'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'TrainDrivingDirection'); ?>
		<?php echo $form->textField($model,'TrainDrivingDirection',array('size'=>60,'maxlength'=>2556)); ?>
		<?php echo $form->error($model,'TrainDrivingDirection'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'BuswayDrivingDirection'); ?>
		<?php echo $form->textField($model,'BuswayDrivingDirection',array('size'=>60,'maxlength'=>2556)); ?>
		<?php echo $form->error($model,'BuswayDrivingDirection'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Facilities'); ?>
		<?php echo $form->textField($model,'Facilities',array('size'=>60,'maxlength'=>2555)); ?>
		<?php echo $form->error($model,'Facilities'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Description'); ?>
		<?php echo $form->textArea($model,'Description',array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model,'Description'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'HotelGallery'); ?>
		<?php echo $form->textField($model,'HotelGallery',array('size'=>60,'maxlength'=>2555)); ?>
		<?php echo $form->error($model,'HotelGallery'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Breakfast'); ?>
		<?php echo $form->textField($model,'Breakfast',array('size'=>1,'maxlength'=>1)); ?>
		<?php echo $form->error($model,'Breakfast'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Reception'); ?>
		<?php echo $form->textField($model,'Reception',array('size'=>1,'maxlength'=>1)); ?>
		<?php echo $form->error($model,'Reception'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Wifi'); ?>
		<?php echo $form->textField($model,'Wifi',array('size'=>1,'maxlength'=>1)); ?>
		<?php echo $form->error($model,'Wifi'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Dinning'); ?>
		<?php echo $form->textField($model,'Dinning',array('size'=>1,'maxlength'=>1)); ?>
		<?php echo $form->error($model,'Dinning'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'BusinessCenter'); ?>
		<?php echo $form->textField($model,'BusinessCenter',array('size'=>1,'maxlength'=>1)); ?>
		<?php echo $form->error($model,'BusinessCenter'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'MeetingRoom'); ?>
		<?php echo $form->textField($model,'MeetingRoom',array('size'=>1,'maxlength'=>1)); ?>
		<?php echo $form->error($model,'MeetingRoom'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Bed'); ?>
		<?php echo $form->textField($model,'Bed',array('size'=>1,'maxlength'=>1)); ?>
		<?php echo $form->error($model,'Bed'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'SwimmingPool'); ?>
		<?php echo $form->textField($model,'SwimmingPool',array('size'=>1,'maxlength'=>1)); ?>
		<?php echo $form->error($model,'SwimmingPool'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'Massage'); ?>
		<?php echo $form->textField($model,'Massage',array('size'=>1,'maxlength'=>1)); ?>
		<?php echo $form->error($model,'Massage'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->