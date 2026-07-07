<div style="width:800px; border-left:1px solid black; border-right:1px solid black; border-bottom:1px solid black; border-top:1px solid black">
	<div style="float:left; font-weight: bold; font-size: 18px; vertical-align:middle">
		CONFIRM BOOKING
	</div>
	<div style="margin-left:300px">
		<div>THANK YOU!</div>
		Your Booking is now confirmed.
		<br/>
		<div style="font-weight: bold; font-size: 14px"></div>
		<br/>
		<div style="font-style: italic">*keep your booking number for a proof of your booking </div>
	</div>
</div>
<br/>
<div style="width:800px; height:150px; border-left:1px solid black; border-right:1px solid black; border-bottom:1px solid black; border-top:1px solid black">
	<div style="float:left; font-weight: bold; font-size: 18px; vertical-align:middle">
		YOUR STAY
	</div>
	<div style="margin-left:300px">
		<div><?php echo CHtml::encode(CHtml::value($billing, 'bookingHeader.bookingDetails.roomType.hotel.name_en')); ?></div>
		<br/>
		<div style="float:left">Arrival
			<div></div>
		</div>
		<div style="margin-left: 100px">Departure
			<div></div>
		</div>
		<br/>
		<div style="float:left; font-weight: bold">Rooms
			<div></div>
		</div>
		<div style="float:left; margin-left:30px; font-weight: bold">Adult
			<div></div>
		</div>
		<div style= "float:left; margin-left:30px; font-weight: bold">Child
			<div></div>
		</div>
		<br/>
		<div style="float:left; font-weight:bold">Room Type</div>
		<div style="margin-left:300px"></div>
		<br/>
		<div style="float:left; font-weight:bold">Package</div>
		<div style="margin-left:300px"></div>
		<br/>
		<div style="float:left; font-weight:bold">Total</div>
		<div style="margin-left:300px"></div>
	</div>
</div>
<br/>
<div style="width:800px; border-left:1px solid black; border-right:1px solid black; border-bottom:1px solid black; border-top:1px solid black">
	<div style="float:left; font-weight: bold; font-size: 18px; vertical-align:middle">
		YOUR INFORMATION
	</div>
	<div style="margin-left:300px">
		<div><?php echo CHtml::encode(CHtml::value($billing, 'first_name')); ?></div>
		<div><?php echo CHtml::encode(CHtml::value($billing, 'email')); ?></div>
		<div><?php echo CHtml::encode(CHtml::value($billing, 'phone_number')); ?></div>
		<div><?php echo CHtml::encode(CHtml::value($billing, 'address')); ?></div>
		<div><?php echo CHtml::encode(CHtml::value($billing, 'city')); ?></div>
		<div><?php echo CHtml::encode(CHtml::value($billing, 'country.name')); ?></div>
	</div>
</div>

