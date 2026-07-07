<div class="form">
<?php echo CHtml::beginForm(); ?>
	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<div class="row">
		<?php echo CHtml::label('First Name', false); ?>
		<?php echo CHtml::activeTextField($billing->header, 'first_name', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo CHtml::error($billing->header, 'first_name'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Last Name', false); ?>
		<?php echo CHtml::activeTextField($billing->header, 'last_name', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo CHtml::error($billing->header, 'last_name'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Phone Number', false); ?>
		<?php echo CHtml::activeTextField($billing->header, 'phone_number', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo CHtml::error($billing->header, 'phone_number'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Email', false); ?>
		<?php echo CHtml::activeTextField($billing->header, 'email', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo CHtml::error($billing->header, 'email'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Address', ''); ?>
		<?php echo CHtml::activeTextArea($billing->header, 'address', array('rows' => 5, 'cols' => 30)); ?>
		<?php echo CHtml::error($billing->header, 'address'); ?>
    </div>
	
	<div class="row">
		<?php echo CHtml::label('City', false); ?>
		<?php echo CHtml::activeTextField($billing->header, 'city', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo CHtml::error($billing->header, 'city'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Zip Code', false); ?>
		<?php echo CHtml::activeTextField($billing->header, 'zip_code', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo CHtml::error($billing->header, 'zip_code'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Special Request', ''); ?>
		<?php echo CHtml::activeTextArea($billing->header, 'special_request', array('rows' => 5, 'cols' => 30)); ?>
		<?php echo CHtml::error($billing->header, 'special_request'); ?>
    </div>
	
	<div class="row">
		<?php echo CHtml::label('Country', false); ?>
		<?php echo CHtml::activeDropDownList($billing->header, 'country_id', CHtml::listData(Country::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Country --')); ?>
		<?php echo CHtml::error($billing->header, 'country_id'); ?>
	</div>
	
	<div class="row">
		<?php echo CHtml::label('Booking', false); ?>
		<?php echo CHtml::activeDropDownList($billing->header, 'booking_header_id', CHtml::listData(BookingHeader::model()->findAll(), 'id', 'cn_ordinal'), array('empty' => '-- Pilih Booking --')); ?>
		<?php echo CHtml::error($billing->header, 'booking_header_id'); ?>
	</div>
	
	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array('name'=>'Submit', 'confirm'=>'Are you sure you want to save?')); ?>
	</div>

<?php echo CHtml::endForm(); ?>	
</div><!-- form -->