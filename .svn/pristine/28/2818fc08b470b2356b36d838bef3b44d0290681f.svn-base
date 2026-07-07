<?php
//session_start();
if (!isset($_SESSION['lang'])) {
$_SESSION['lang'] = "Indonesia";
}

/* if (isset($q)) {
  $hotel = $q;
  } else {
  $hotel = "BTQ001";
  } */
?>
<script>
    jQuery(document).ready(function() {
        //var dateToday = new Date();
        //jQuery('#chkIn').datepicker({minDate:dateToday});
        //jQuery('#chkOut').datepicker({minDate:'+1D'});    	
        //jQuery('#tabs').tabs();	
        jQuery('.tabs').tabs();
        //jQuery('#slider').nivoSlider({
        //directionNav:false
        //});
        jQuery('#hotel-gallery').jcarousel({
            visible: 5,
            wrap: 'circular',
            scroll: 1,
        });
        jQuery('.map').maphilight();

        initialize();
    });
    function initialize() {
        var addressMarker = new google.maps.LatLng(<?php echo $hotel->latitude; ?>, <?php echo $hotel->longitude; ?>);
        var mapOptions = {
            center: new google.maps.LatLng(<?php echo $hotel->latitude; ?>, <?php echo $hotel->longitude; ?>),
            zoom: 15,
            mapTypeId: google.maps.MapTypeId.ROADMAP
        };
        var map = new google.maps.Map(document.getElementById("hotel-map"),
                mapOptions);
        marker = new google.maps.Marker({map: map, position: addressMarker});
    }
</script>

<section id="content">   
    <div id="maincontent" class="container full">  <?php if ((Yii::app()->getLanguage() == 'id') && ($hotel->area_eng == 'Java')) $hotel->area_eng = 'Jawa'; ?>
        <h1 class="yellow"><a href="index.php?r=site/Location" class="yellow"><?php echo Yii::t('site', 'Location') ?></a> > <span class="grey"><?php echo $hotel->area_eng ?></span></h1> 	
        <div class="left one-third sidebar" style="width:370px">
            <div class="hotel-pict">
                <?php
                /* $querypict = "select * from hotel where ID='" . $hotel . "'";
                  $resultpict = mysql_query($querypict);
                  while ($recpict = mysql_fetch_array($resultpict)) {
                  $hotelPict = $recpict['thumb_0']; */
                ?>
                <?php //$temppath = "http://buking.cakrastudio.com/batiqa/images/hotels/"; ?>
                    <!--<a rel="lightbox" href="images/hotels/<?php //echo $hotelPict        ?>"><img src="images/hotels/<?php //echo $hotelPict        ?>" width="290" height="348"></a>-->
               <!-- <a rel="lightbox" href="<?php //echo $temppath . $hotelPict         ?>"><img src="<?php //echo $temppath . $hotelPict         ?>" width="340"></a>-->
                <?php
                $image = CHtml::image(Yii::app()->baseUrl . "/images/hotels/" . $hotel_primary_image->filename, "", array("style" => "width:340"));
                echo CHtml::link($image, Yii::app()->baseUrl . "/images/hotels/" . $hotel_primary_image->filename);
                ?>
            </div>
            <div class="gmaps">
                <div id="hotel-map" style="width:338px; height:190px;"></div>
            </div>
            <div class="hotel-info">
                <h2><?php echo Yii::t('site', 'TRANSPORTATION TO HOTEL'); ?></h2>
                <h3><?php echo (Yii::app()->getLanguage() == "id") ? $hotel->airport_name_ind : $hotel->airport_name_eng; ?></h3>
                <ul>
                    <?php
                    echo $hotel->airport_direction_eng;
                    ?>
                </ul>
                <h3><?php echo $hotel->train_station_name ?></h3>
                <ul>
<?php echo (Yii::app()->getLanguage() == "id") ? $hotel->train_station_direction_ind : $hotel->train_station_direction_eng ?>
                </ul>
                <h3><?php echo $hotel->tj_shelter_name ?></h3>
                <ul>
                    <?php
                    echo (Yii::app()->getLanguage() == "id") ? $hotel->tj_shelter_direction_ind : $hotel->tj_shelter_direction_eng
                    ?>
                </ul>
            </div>
        </div>
        <div class="two-third right" style="width:640px">
            <article class="list no-border">
                <div class="tools right" style="display:none">
                    <input type="submit" class="button" value="Book Now">
                </div>
                <h2><?php echo $hotel->name ?></h2>
                <address>
                    <p><?php echo $hotel->address_1 ?><br>
                        <?php echo $hotel->address_2 ?><br>
<?php echo $hotel->province_eng ?></p>
                    <p><?php if ($hotel->phone != '') { ?>
                        <span>Tel.</span><?php echo $hotel->phone; ?><br><?php } ?>
                        <?php if ($hotel->fax != '') { ?>
                        <span>Fax.</span><?php
                        echo $hotel->fax;
                        }
                        ?></p>
                </address> 

                <ul id="hotel-gallery" class="jcarousel-skin-tango">

                    <?php
                    foreach ($hotel_images as $hotel_image):
                    $imageGallery = CHtml::image(Yii::app()->baseUrl . "/images/hotels/" . $hotel_image->filename, "", array());
                    echo "<li>" . CHtml::link($imageGallery, Yii::app()->baseUrl . "/images/hotels/" . $hotel_image->filename, array("rel" => "lightbox[1]")) . "</li>";
                    endforeach;
                    ?>
                </ul>
            </article>
            <div id="internal-tabs" class="tabs desc">
                <ul>
                    <li><a href="#detail"><?php echo Yii::t('site', 'Room Details'); ?></a></li>
                    <li><a href="#facilities"><?php echo Yii::t('site', 'Facilities'); ?></a></li>
                    <li><a href="#neighbourhood"><?php echo Yii::t('site', 'Neighbourhood'); ?></a></li>
                    <li><a href="#community"><?php echo Yii::t('site', 'Community'); ?></a></li>
                    <li><a href="#review"><?php echo Yii::t('site', 'Reviews'); ?></a></li>
                </ul>
                <div id="detail">
                    <?php
                    foreach ($hotel_room_types as $hotel_room_type):
                    ?>
                    <article class="list">
                        <div class="header">
                            <h2><?php echo $hotel_room_type->roomType->name; ?></h2>
                            <div class="tools right">
                                <div class="price-tag"><?php echo Yii::t('site', 'Coming Soon'); ?></div>
                                                                        <!--<input type="submit" class="button" value="Book Now">-->
                            </div>
                            <div class="clear"></div>
                        </div>
                        <?php
                        $hotel_room_type_image_primary = HotelRoomTypeImage::model()->findByAttributes(array('hotel_room_type_id' => $hotel_room_type->id, 'is_primary_image' => 1));
                        if ($hotel_room_type_image_primary === null):
                        $imgsrc = Yii::app()->baseUrl . '/images/coming-soon.jpg';
                        else:
                        $imgsrc = '';
                        endif;
                        ?>
                        <div class="img-holder">
                            <img src="<?php echo $imgsrc; ?>" style="width:180px height:115px">  
                        </div>
                        <div class="content">
                            <h3><?php echo Yii::t('site', 'Room Description'); ?></h3>
                            <p><?php
                                if ($hotel_room_type->roomType->description !== null):
                                echo $hotel_room_type->roomType->description;
                                else:
                                echo Yii::t('site', 'Coming Soon');
                                endif;
                                ?></p>
                            <h3><?php echo Yii::t('site', 'AMENITIES'); ?></h3>
                            <p><?php
                                $hotel_room_type_amenities = HotelRoomTypeAmenity::model()->findAllByAttributes(array('hotel_room_type_id' => $hotel_room_type->id, 'is_inactive' => 0));
                                if ($hotel_room_type_amenities !== null):
                                foreach ($hotel_room_type_amenities as $hotel_room_type_amenity):
                                echo $hotel_room_type_amenity->amenity->name . '; ';
                                endforeach;
                                else:
                                echo Yii::t('site', 'Coming Soon');
                                endif;
                                ?></p>
                            <!--<h3>POLICY</h3>
                            <p>Xerum aut quatem endi blabora nullor re vid et laborpo ratiani milluptHarum ad maio doluptatem autate nihici asinihic te mi, qui od quia enis estiusdaeste nosanto tassint moluptat ex.</p>-->
                        </div>
                        <div class="clear"></div>
                    </article>
                    <br>
                    <?php endforeach;
                    ?>
                </div>

                <div id="facilities">            	
                    <article class="list">               	
                        <div class="content form">   
                            <style>
                                .ul-list { list-style:disc outside !important; margin-bottom:20px;}
                                .list .content.form .ul-list li { float:none;display:list-item;margin-left:15px ;-webkit-box-sizing:border-box; -moz-box-sizing:border-box; box-sizing:border-box; width:100% !important}              
                                .list .content.form .ul-list li li { list-style:circle outside; display:list-item; font-size:1em; margin-left:20px;}   
                                .list .content.form .ul-list li ul { margin-top:5px;}   
                            </style>
                            <ul class="ul-list two-column">

                                <?php
                                foreach ($hotel_facilities as $hotel_facility):
                                if ($hotel_facility !== null):

                                echo "<li>" . $hotel_facility->facility->name . "</li>";
                               // echo "<ul>" . "<li>" . $hotel_facility->facility->description . "</li>" . "</ul>";
                                endif;
                                endforeach;
                                ?>
                            </ul>
                            <div class="clear"></div>               	
                            <ul>      
                            <?php /* $breakfast = 0;
                              $wifi = 0;
                              $dinning = 0;
                              $reception = 0;
                              $business = 0;
                              $meetroom = 0;
                              $bed = 0;
                              $swimpool = 0;
                              $massage = 0;
                              $conneqt = 0;
                              $aquo = 0;
                              $fresqa = 0;
                              $powershower = 0;
                              $vendingmachines = 0;
                              $grabngo = 0;
                              $queryfacilities = "select * from facility where hotelid='" . $hotel . "'";
                              $resultfacilities = mysql_query($queryfacilities);
                              while ($r = mysql_fetch_array($resultfacilities)) {

                              if (strpos($r['name'], 'breakfast') !== false || strpos($r['name'], 'Breakfast') !== false)
                              $breakfast = 1;
                              if (strpos($r['name'], 'reception') !== false || strpos($r['name'], 'Reception') !== false)
                              $reception = 1;
                              if (strpos($r['name'], 'dinning') !== false || strpos($r['name'], 'Dinning') !== false)
                              $dinning = 1;
                              if (strpos($r['name'], 'business') !== false || strpos($r['name'], 'Business') !== false)
                              $business = 1;
                              if (strpos($r['name'], 'meeting') !== false || strpos($r['name'], 'Meeting') !== false)
                              $meetroom = 1;
                              if (strpos($r['name'], 'conneqt') !== false || strpos($r['name'], 'Conneqt') !== false)
                              $conneqt = 1;
                              if (strpos($r['name'], 'aquo') !== false || strpos($r['name'], 'Aquo') !== false)
                              $aquo = 1;
                              if (strpos($r['name'], 'wifi') !== false || strpos($r['name'], 'Wifi') !== false || strpos($r['name'], 'WiFi') !== false)
                              $wifi = 1;
                              if (strpos($r['name'], 'swimming') !== false || strpos($r['name'], 'Swimming') !== false)
                              $swimpool = 1;
                              if (strpos($r['name'], 'massage') !== false || strpos($r['name'], 'Massage') !== false)
                              $massage = 1;
                              if (strpos($r['name'], 'fresqa') !== false || strpos($r['name'], 'Fresqa') !== false)
                              $fresqa = 1;
                              if (strpos($r['name'], 'shower') !== false || strpos($r['name'], 'Shower') !== false)
                              $powershower = 1;
                              if (strpos($r['name'], 'vending') !== false || strpos($r['name'], 'Vending') !== false)
                              $vendingmachines = 1;
                              if (strpos($r['name'], 'grab') !== false || strpos($r['name'], 'Grab') !== false)
                              $grabngo = 1;
                              }
                             */ ?>
                            <?php
                            foreach ($hotel_facilities as $hotel_facility):
                            if ($hotel_facility !== null):
                            $facility_icon = Icon::model()->findByPk($hotel_facility->facility->icon_id);
                           
                            if ($facility_icon !== null && $facility_icon->name!=="None"): ?>
                            <li class="available"><?php echo CHtml::image(Yii::app()->baseUrl . "/images/icons/" . $facility_icon->filename, "", array());?></li>
                            <?php endif;
                            endif; ?>
                            <?php endforeach; ?>
                            <!-- <li class="<?php /* /if($bed) echo "available"        ?>"><img src="images/icons/bed.png">Bed</li-->              	
                              <li class="<?php if ($breakfast) echo "available" ?>"><img src="images/icons/breakfast.png"><?php echo Yii::t('site', 'Breakfast'); ?></li>
                              <li class="<?php if ($reception) echo "available" ?>"><img src="images/icons/reception.png"><?php echo Yii::t('site', 'Reception'); ?></li>
                              <li class="<?php if ($dinning) echo "available" ?>"><img src="images/icons/dinning.png"><?php echo Yii::t('site', 'Dinning'); ?></li>
                              <li class="<?php if ($business) echo "available" ?>"><img src="images/icons/business-center.png"><?php echo Yii::t('site', 'Business Center'); ?></li>
                              <li class="<?php if ($meetroom) echo "available" ?>"><img src="images/icons/meeting-room.png"><?php echo Yii::t('site', 'Meeting Room'); ?></li>
                              <li class="<?php if ($conneqt) echo "available" ?>"><img src="images/icons/conneqt-gaming.png"><?php echo Yii::t('site', 'Conneqt '); ?></li>
                              <li class="<?php if ($aquo) echo "available" ?>"><img src="images/icons/aquo-bath.png"><?php echo Yii::t('site', 'Aquo Bath'); ?></li>
                              <li class="<?php if ($wifi) echo "available" ?>"><img src="images/icons/wifi.png"><?php echo Yii::t('site', 'Wi-Fi'); ?></li>
                              <li class="<?php if ($swimpool) echo "available" ?>"><img src="images/icons/swimming-pool.png"><?php echo Yii::t('site', 'Swimming Pool'); ?></li>
                              <li class="<?php if ($massage) echo "available" ?>"><img src="images/icons/message.png"><?php echo Yii::t('site', 'Massage/Spa'); ?></li>
                              <li class="<?php if ($fresqa) echo "available" ?>"><img src="images/icons/fresqa.png"><?php echo Yii::t('site', 'Fresqa Restaurant'); ?></li>
                              <!--<li class="<?php //if($powershower) echo "available"          ?>"><img src="images/icons/power-shower.png"><?php //echo Yii::t('site','Power Shower');         ?></li>-->
                              <li class="<?php if ($vendingmachines) echo "available" ?>"><img src="images/icons/vending-machines.png"><?php echo Yii::t('site', 'Vending Machines'); ?></li>
                              <li class="<?php if ($grabngo) echo "available" ?>"><img src="images/icons/grab-n-go.png"><?php echo Yii::t('site', 'Grab N Go'); */ ?></li>
                         </ul>-->
                            <div class="clear"></div>
                        </div>
                    </article>
                </div>
                <div id="neighbourhood" class="description">
                    <h2><?php echo Yii::t('site', 'PLACE OF INTEREST'); ?></h2>
                    <p><?php
                        if ($hotel->neighbourhood != ''):
                        echo $hotel->neighbourhood;
                        else:
                        echo Yii::t('site', 'Content Coming Soon !');
                        endif;
                        ?></p>
                </div>
                <div id="community" class="description">
                    <h2><?php echo Yii::t('site', 'LIST OF MERCHANTS'); ?></h2>
                    <p><?php
                        if ($hotel->community != ''):
                        echo $hotel->community;
                        else:
                        echo Yii::t('site', 'Content Coming Soon !');
                        endif;
                        ?></p>
                </div>
                <div id="review" class="description">
                    <style>
                        .rating img { display:inline-block;}
                        .reviewUser { width:40%;}
                        .reviewItem { border-bottom:1px dotted #C0D8F1; margin-bottom:10px;}
                        .reviewContent { width:60%;}
                        .reviewUser > img { float:left; margin:0 10px 10px 0}
                        .reviewList .reviewer { display:block;}
                        .reviewCount img { float:left; margin:0 10px 0 0}
                        .reviewList p { color:#777; margin-bottom:10px !important}						
                        .hotelName h3  { text-transform:uppercase;margin-bottom:10px;}
                        .hotelName h3 a { color:#3075bb !important; font-size:14px;}
                    </style>
                    <h2><?php echo Yii::t('site', 'HOTEL REVIEWS'); ?></h2>
                    <p><?php echo Yii::t('site', 'Content Coming Soon !'); ?></p>

                </div>

            </div>
        </div>
    </div>
