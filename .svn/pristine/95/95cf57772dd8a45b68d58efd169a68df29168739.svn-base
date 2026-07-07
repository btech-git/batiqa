<?php

/*$this->menu=array(
	array('label'=>'List Inventory', 'url'=>array('index')),
	array('label'=>'Create Inventory', 'url'=>array('create')),
	array('label'=>'Manage Inventory', 'url'=>array('admin')),
);*/
?>
<div id="mass_update" class="availability">
    <h3 class="check_update"><div class="tick"></div>Mass Update</h3> 
    <div class="form_availability">   
    <?php echo $this->renderPartial('_rate_update', array(
        'modelMass' => $modelMass,
        'hotelRoomTypePackageIds' => $hotelRoomTypePackageIds,
        'hotel_room_type_package_ids'=>$hotel_room_type_package_ids)); ?>
    <div class="overlay"></div>
    </div>
</div>
<div id="daily_update" class="availability">
    <h3 class="check_update"><div class="tick"></div>Daily Update</h3>
    <div class="form_availability">   
    <?php echo $this->renderPartial('_rate_update_daily', array(
        'modelDaily'=>$modelDaily,
        'hotelRoomTypePackageIds' => $hotelRoomTypePackageIds,
        'hotel_room_type_package_ids'=>$hotel_room_type_package_ids)); ?>
	<div class="overlay"></div>
</div>
