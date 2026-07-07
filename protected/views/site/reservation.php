<script>
jQuery(document).ready(function(){ 
	//var dateToday = new Date();
	//jQuery('#chkIn').datepicker({minDate:dateToday});
	//jQuery('#chkOut').datepicker({minDate:'+1D'});    	
	//jQuery('#tabs').tabs();	
	jQuery('.tabs').tabs();
	//jQuery('#slider').nivoSlider({
		//directionNav:false
	//});
	// jQuery('#hotel-gallery').jcarousel({
//        visible: 5,
//		  wrap: 'circular',
//		  scroll : 1,
//    });
	jQuery('.map').maphilight();
	
	//initialize();
});  	
//function initialize() {
//	var addressMarker = new google.maps.LatLng(0,0);
//	var mapOptions = {
//	  center: new google.maps.LatLng(0,0),
//	  
//	  zoom: 15,
//	  mapTypeId: google.maps.MapTypeId.ROADMAP
//	};
//	var map = new google.maps.Map(document.getElementById("hotel-map"),
//		 mapOptions);
//	marker = new google.maps.Marker({ map:map, position: addressMarker });
//}
</script>

<section id="features">
   <div id="banner" class="container">	
   	<div class="banner-overlay-internal"></div>
   	<img src="images/banners/location-banner.jpg" alt="banner">
      <div class="booking internal2 loc" style="display:block;">    
        
         <div id="booknow">
         <form>
         	<table>
            	<tr>
               	<td>Destination</td>
                  <td>Arrival</td>
                  <td>Departure</td>
                  <td>Room(s)</td>
                  <td>Adult(s)</td>
                  <td>Children</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
               </tr>
               <tr>
               	<td><select>
                             <option value="1">Select a Destination</option>
                             <option value="2">Java</option>
                             <option value="3">Sumatera</option>
                             <option value="4">Kalimantan</option>
                             <option value="5">Sulawesi</option>
                             <option value="6">Papua</option>
                             <option value="7">Bali</option>
                          </select>
                  </td>
                  <td width="120"><input type="text" class="date" id="chkIn" placeholder="Check In"></td>
                  <td width="120"><input type="text" class="date" id="chkOut" placeholder="Check Out"></td>
                  <td>
                     <select id="roomnumber">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                     </select>
                  </td>
                  <td>
                     <select id="adult" class="num">
                        <option value="1">1</option>
                        <option value="2">2</option>      
                     </select>
                  </td>
                  <td>
                     <select id="child" class="num">
                        <option value="0">0</option>
                        <option value="1">1</option>
                     </select>
                  </td>
                  <td><input type="submit" class="button" value="SEARCH"></td>
                  <td><div class="guarantee">Guaranteed Best Rates<br /><span class="no-fee">No Booking Fees</span></div></td>
               </tr>
            </table>
         </form>
         </div>         
      </div>
   </div>      	 
</section>

<section id="content">   
   <div id="maincontent" class="container full">  
   	<h1 class="yellow">Reservation</h1> 	
      <p>Coming Soon</p>
  		<?php /*?><div class="left one-third sidebar" style="width:320px">
      	<div class="hotel-pict">
      		<a rel="lightbox" href="<?php echo $hotelPict ?>"><img src="<?php echo $hotelPict ?>" width="290" height="348"></a>
         </div>
         <div class="gmaps">
         	<div id="hotel-map" style="width:288px; height:170px;"></div>
         </div>
         <div class="hotel-info">
         	<h2><?php echo Yii::t('site','TRANSPORTATION TO HOTEL');?></h2>
            <h3><?php echo $airportName; ?></h3>
            <ul>
            	<?php 					
						foreach($hotelDirection as $direction){
							echo "<li>".$direction."</li>";
						}
					?>
            </ul>
            <h3><?php echo $trainStation ?></h3>
            <ul>
            	<?php 					
						foreach($trainDirection as $tdirection){
							echo "<li>".$tdirection."</li>";
						}
					?>
            </ul>
            <h3><?php echo $buswayStation ?></h3>
            <ul>
            	<?php 					
						foreach($buswayDirection as $bdirection){
							echo "<li>".$bdirection."</li>";
						}
					?>
            </ul>
         </div>
      </div>
      <div class="two-third right" style="width:640px">
      	<article class="list no-border">
            <div class="tools right" style="display:none">
               <input type="submit" class="button" value="Book Now">
            </div>
            <h2><?php echo $hotelName ?></h2>
            <address>
              <p><?php echo $hotelAddr1 ?><br>
              <?php echo $hotelAddr2 ?><br>
              <?php echo $hotelProvince ?></p>
<!--              <p><span>Tel.</span><?php echo $hotelPhone ?><br>
				  <span>Fax.</span><?php echo $hotelFax ?></p>-->
            </address> 
            
            <ul id="hotel-gallery" class="jcarousel-skin-tango">
               
               <?php 
						$galleryArray = explode("?", $hotelGallery);
						foreach ($galleryArray as $gallery){
							echo "<li><a href=\"".$gallery."\" rel=\"lightbox[1]\" title=\"".$hotelName."\"><img src=\"".$gallery."\" width=\"120\" height=\"82\"></a></li>";
						}					
					?>
            </ul>
         </article>
         <div id="internal-tabs" class="tabs desc">
         	<ul>
            	<li><a href="#detail"><?php echo Yii::t('site','Room Details');?></a></li>
               <li><a href="#facilities"><?php echo Yii::t('site','Facilities');?></a></li>
               <li><a href="#neighbourhood"><?php echo Yii::t('site','Neighbourhood');?></a></li>
               <li><a href="#community"><?php echo Yii::t('site','Community');?></a></li>
               <li><a href="#review"><?php echo Yii::t('site','Reviews');?></a></li>
            </ul>
            <div id="detail">
            	<?php if($hasTwin){?>
            	<article class="list">
               	<div class="header">
                  	<h2><?php echo Yii::t('site','Hollywood Twin Bed Superior Room');?></h2>
                     <div class="tools right">
                     	<div class="price-tag"><?php echo Yii::t('site','Coming Soon');?></div>
                        <!--<input type="submit" class="button" value="Book Now">-->
                     </div>
                     <div class="clear"></div>
                  </div>
               	<div class="img-holder">
                  	<img src="images/coming-soon.jpg">                     
                  </div>
                  <div class="content">
                  	<h3><?php echo Yii::t('site','Room Description');?></h3>
                     <p><?php echo $TwinDescription?></p>
                     <h3><?php echo Yii::t('site','AMENITIES');?></h3>
                     <p><?php echo Yii::t('site','TV flat screen, wifi, fridge, hairdryer');?></p>
                     <!--<h3>POLICY</h3>
                     <p>Xerum aut quatem endi blabora nullor re vid et laborpo ratiani milluptHarum ad maio doluptatem autate nihici asinihic te mi, qui od quia enis estiusdaeste nosanto tassint moluptat ex.</p>-->
                  </div>
                  <div class="clear"></div>
               </article>
               <?php } 
					if($hasKing){
					?>
               <article class="list">
               	<div class="header">
                  	<h2><?php echo Yii::t('site','King Bed Superior Room');?></h2>
                     <div class="tools right">
                     	<div class="price-tag"><?php echo Yii::t('site','Coming Soon');?></div>
                        <!--<input type="submit" class="button" value="Book Now">-->
                     </div>
                     <div class="clear"></div>
                  </div>
               	<div class="img-holder">
                  	<img src="images/coming-soon.jpg">                     
                  </div>
                  <div class="content">
                  	<h3><?php echo Yii::t('site','Room Description');?></h3>
                     <p><?php echo $KingDescription?></p>
                     <h3><?php echo Yii::t('site','AMENITIES');?></h3>
                     <p><?php echo Yii::t('site','TV flat screen, wifi, fridge, hairdryer');?></p>
                     <!--<h3>POLICY</h3>
                     <p>Xerum aut quatem endi blabora nullor re vid et laborpo ratiani milluptHarum ad maio doluptatem autate nihici asinihic te mi, qui od quia enis estiusdaeste nosanto tassint moluptat ex.</p>-->
                  </div>
                  <div class="clear"></div>
               </article>
               <?php } 
					if($hasApartment){
					?>
               <article class="list">
               	<div class="header">
                  	<h2>Apartment</h2>
                     <div class="tools right">
                     	<div class="price-tag"><?php echo Yii::t('site','Coming Soon');?></div>
                        <!--<input type="submit" class="button" value="Book Now">-->
                     </div>
                     <div class="clear"></div>
                  </div>
               	<div class="img-holder">
                  	<img src="images/coming-soon.jpg">                     
                  </div>
                  <div class="content">
                  	<h3><?php echo Yii::t('site','Room Description');?></h3>
                     <p><?php echo $ApartDesc; ?></p>
                     <h3><?php echo Yii::t('site','AMENITIES');?></h3>
                     <p><?php echo Yii::t('site','TV flat screen, wifi, fridge, hairdryer');?></p><!--<h3>POLICY</h3>
                     <p>Xerum aut quatem endi blabora nullor re vid et laborpo ratiani milluptHarum ad maio doluptatem autate nihici asinihic te mi, qui od quia enis estiusdaeste nosanto tassint moluptat ex.</p>-->
                     
                  </div>
                  <div class="clear"></div>
               </article>
               <?php }?>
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
                         <li><?php echo $guestRoom;?> <?php echo Yii::t('site','Refreshing Guest Rooms')?>
                         	<ul>
                           	<li><?php echo ( $superiorRoom==0 ? Yii::t('site','Coming Soon') : $superiorRoom." ".Yii::t('site','Superior Rooms')) ?></li>
                         		<li><?php echo ( $apartmentRoom==0 ? Yii::t('site','Coming Soon') : $apartmentRoom." ".Yii::t('site','Apartment Rooms')) ?></li>
                           </ul>
                         </li>                         
                         <li><?php echo $meetRoom ?> <?php echo Yii::t('site','Equity Meeting Rooms')?></li>
                         <?php 
                            foreach($hfacilities as $facility){
                               echo "<li>".$facility."</li>";
                            }
                         ?>
                     </ul>
                     <div class="clear"></div>               	
                  	<ul>      
                     	<!--<li class="<?php if($bed) echo "available" ?>"><img src="images/icons/bed.png">Bed</li-->              	
                        <li class="<?php if($breakfast) echo "available" ?>"><img src="images/icons/breakfast.png"><?php echo Yii::t('site','Breakfast');?></li>
                        <li class="<?php if($reception) echo "available" ?>"><img src="images/icons/reception.png"><?php echo Yii::t('site','Reception');?></li>
                        <li class="<?php if($dinning) echo "available" ?>"><img src="images/icons/dinning.png"><?php echo Yii::t('site','Dinning');?></li>
                        <li class="<?php if($business) echo "available" ?>"><img src="images/icons/business-center.png"><?php echo Yii::t('site','Business Center');?></li>
                        <li class="<?php if($meetroom) echo "available" ?>"><img src="images/icons/meeting-room.png"><?php echo Yii::t('site','Meeting Room');?></li>
                        <li class="<?php if($conneqt) echo "available" ?>"><img src="images/icons/conneqt-gaming.png"><?php echo Yii::t('site','Conneqt ');?></li>
                        <li class="<?php if($aquo) echo "available" ?>"><img src="images/icons/aquo-bath.png"><?php echo Yii::t('site','Aquo Bath');?></li>
                        <li class="<?php if($wifi) echo "available" ?>"><img src="images/icons/wifi.png"><?php echo Yii::t('site','Wi-Fi');?></li>                                                  
                        <li class="<?php if($swimpool) echo "available" ?>"><img src="images/icons/swimming-pool.png"><?php echo Yii::t('site','Swimming Pool');?></li>   
                        <li class="<?php if($massage) echo "available" ?>"><img src="images/icons/message.png"><?php echo Yii::t('site','Massage/Spa');?></li>
                        <li class="<?php if($fresqa) echo "available" ?>"><img src="images/icons/fresqa.png"><?php echo Yii::t('site','Fresqa Restaurant');?></li>
                        <!--<li class="<?php if($powershower) echo "available" ?>"><img src="images/icons/power-shower.png"><?php echo Yii::t('site','Power Shower');?></li>-->
                        <li class="<?php if($vendingmachines) echo "available" ?>"><img src="images/icons/vending-machines.png"><?php echo Yii::t('site','Vending Machines');?></li>
                        <li class="<?php if($grabngo) echo "available" ?>"><img src="images/icons/grab-n-go.png"><?php echo Yii::t('site','Grab N Go');?></li>
                     </ul>
                     <div class="clear"></div>
                  </div>
               </article>
            </div>
            <div id="neighbourhood" class="description">
            	<h2><?php echo Yii::t('site','PLACE OF INTEREST');?></h2>
               <p><?php echo Yii::t('site','Content Coming Soon !');?></p>
            </div>
            <div id="community" class="description">
            	<h2><?php echo Yii::t('site','LIST OF MERCHANTS');?></h2>
            	<p><?php echo Yii::t('site','Content Coming Soon !');?></p>
            	<!--<div class="merchant description">
               	<div class="left">
                  	<div class="merchant-img">
                     	<img src="images/merchants/kfc.jpg">
                     </div>
                     <div class="content">
                     	<h2>MERCHANT NAME</h2>
                        <p>Brief description of merchant goes here. Poreped Beaquation perit lam num que pero molum iusam cori res et fugitia ntestis debit atium alis am apelest, nonem eaquam fugia.</p>
                        <h3>OFFERS</h3>
                        <ul>
                        	<li>Offers 1</li>
                           <li>Offers 2</li>
                        </ul>
                     </div>
                  </div>
                  <div class="right">
                     <div class="merchant-img">
                        <img src="images/merchants/mcd.jpg">
                     </div>
                     <div class="content">
                     	<h2>MERCHANT NAME</h2>
                        <p>Brief description of merchant goes here. Poreped Beaquation perit lam num que pero molum iusam cori res et fugitia ntestis debit atium alis am apelest, nonem eaquam fugia.</p>
                        <h3>OFFERS</h3>
                        <ul>
                        	<li>Offers 1</li>
                           <li>Offers 2</li>
                        </ul>
                     </div>
                  </div>
                  <div class="clear"></div>
               </div>
               <div class="merchant description">
               	<div class="left">
                  	<div class="merchant-img">
                     	<img src="images/merchants/sevel.jpg">
                     </div>
                     <div class="content">
                     	<h2>MERCHANT NAME</h2>
                        <p>Brief description of merchant goes here. Poreped Beaquation perit lam num que pero molum iusam cori res et fugitia ntestis debit atium alis am apelest, nonem eaquam fugia.</p>
                        <h3>OFFERS</h3>
                        <ul>
                        	<li>Offers 1</li>
                           <li>Offers 2</li>
                        </ul>
                     </div>
                  </div>
                  <div class="right">
                     <div class="merchant-img">
                        <img src="images/merchants/century.jpg">
                     </div>
                     <div class="content">
                     	<h2>MERCHANT NAME</h2>
                        <p>Brief description of merchant goes here. Poreped Beaquation perit lam num que pero molum iusam cori res et fugitia ntestis debit atium alis am apelest, nonem eaquam fugia.</p>
                        <h3>OFFERS</h3>
                        <ul>
                        	<li>Offers 1</li>
                           <li>Offers 2</li>
                        </ul>
                     </div>
                  </div>
                  <div class="clear"></div>
               </div>-->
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
               <h2><?php echo Yii::t('site','HOTEL REVIEWS');?></h2>
               <p><?php echo Yii::t('site','Content Coming Soon !');?></p>
            	<!--<div class="reviewList">
              		<div class="reviewItem">
                  	<div class="reviewUser left">
                     	<img src="images/reviewer.jpg" width="100">
                        <div class="reviewer"><p>Name 1</p></div>
                        <div class="reviewLocation"><p>Jakarta</p></div>
                        <div class="reviewCount"><img src="images/icons/star-on.png"> <p>30 reviews</p></div>
                     </div>
                     <div class="reviewContent right">
                     	<div class="hotelName"><h3><a href="#"><?php echo $hotelName ?></a></h3></div>
                        <div class="reviewComment"><p class="comments">"This hotel was superb !"</p></div>
                        <div class="rating left"></div>
                        <div class="reviewDate"><p>Apr 12, 2013</p></div>
                     </div>
                     <div class="clear"></div>
                  </div>
                  <div class="reviewItem">
                  	<div class="reviewUser left">
                     	<img src="images/reviewer.jpg" width="100">
                        <div class="reviewer"><p>Name 2</p></div>
                        <div class="reviewLocation"><p>Jakarta</p></div>
                        <div class="reviewCount"><img src="images/icons/star-on.png"> <p>20 reviews</p></div>
                     </div>
                     <div class="reviewContent right">
                     	<div class="hotelName"><h3><a href="#"><?php echo $hotelName ?></a></h3></div>
                        <div class="reviewComment"><p class="comments">"This hotel was superb, we will absolutely come back again !"</p></div>
                        <div class="rating left"></div>
                        <div class="reviewDate"><p>Apr 12, 2013</p></div>
                     </div>
                     <div class="clear"></div>
                  </div>
                  <div class="reviewItem">
                  	<div class="reviewUser left">
                     	<img src="images/reviewer.jpg" width="100">
                        <div class="reviewer"><p>Name 3</p></div>
                        <div class="reviewLocation"><p>Jakarta</p></div>
                        <div class="reviewCount"><img src="images/icons/star-on.png"> <p>50 reviews</p></div>
                     </div>
                     <div class="reviewContent right">
                     	<div class="hotelName"><h3><a href="#"><?php echo $hotelName ?></a></h3></div>
                        <div class="reviewComment"><p class="comments">"This hotel was superb !!!"</p></div>
                        <div class="rating left"></div>
                        <div class="reviewDate"><p>Apr 12, 2013</p></div>
                     </div>
                     <div class="clear"></div>
                  </div>	
               </div>-->
            </div>

         </div>
     	</div><?php */?>
   </div>