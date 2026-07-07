<?php
	$this->pageTitle='Be Batiqa :: ' . Yii::app()->name;	
?>

<!--[if lt IE 9]>
   <script>
      document.createElement('header');
      document.createElement('nav');
      document.createElement('section');
      document.createElement('article');
      document.createElement('footer');
   </script>
<![endif]-->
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
	jQuery('.map').maphilight();
	
	$("li.connect").click(function(){				
		$('.panel').stop().animate({left:0}, {duration:800});
		$('#be-batiqa-tabs > ul li').removeClass('active');
		$('#be-batiqa-tabs > ul li:nth-child(1)').addClass('active');	
		$("#menu ul li ul li").removeClass('active');
		$(this).addClass('active');	
	});
	
	$("li.innovative").click(function(){							
		$('.panel').stop().animate({left:-1020}, {duration:800});
		$('#be-batiqa-tabs > ul li').removeClass('active');
		$('#be-batiqa-tabs > ul li:nth-child(2)').addClass('active');	
		$('#menu ul li ul li').removeClass('active');
		$(this).addClass('active');						
	});
				
				
	$("li.refresh").click(function(){							
		$('.panel').stop().animate({left:-2040}, {duration:800});
		$('#be-batiqa-tabs > ul li').removeClass('active');
		$('#be-batiqa-tabs > ul li:nth-child(3)').addClass('active');
		$('#menu ul li ul li').removeClass('active');
		$(this).addClass('active');				
	});
		
	$("li.satisfy").click(function(){							
		$('.panel').stop().animate({left:-3060}, {duration:800});
		$('#be-batiqa-tabs > ul li').removeClass('active');
		$('#be-batiqa-tabs > ul li:nth-child(4)').addClass('active');	
		$('#menu ul li ul li').removeClass('active');
		$(this).addClass('active');			
	});
	
	
}); 
</script>

<section id="features" class="hide">
   <div id="banner" class="container">	
   	<div class="banner-overlay-internal"></div>
   	<img src="<?php echo Yii::app()->request->baseUrl; ?>/images/banners/be-connected-banner.jpg" alt="banner">
      <div class="booking internal2 loc" style="display:none">    
        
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
   <div id="maincontent" class="container nomargin">
   	<script>
			$(document).ready(function(e) {
				
            $('#be-batiqa-tabs > ul li').click( function(){
					$('.panel').stop().animate({left:$(this).position()['left'] * (-4)}, {duration:800});
					$('#be-batiqa-tabs > ul li').removeClass('active');
					$(this).addClass('active');
					
					$("#menu ul li ul li").removeClass("active");
					if ($(this).hasClass("bconnect") )  $("#menu ul li.connect").addClass("active"); 
					else if ($(this).hasClass("binnovative"))  $("#menu ul li.innovative").addClass("active"); 
					else if ($(this).hasClass("brefresh") )  $("#menu ul li.refresh").addClass("active"); 
					else if ($(this).hasClass("bsatisfy") )  $("#menu ul li.satisfy").addClass("active"); 

					
				})
				$('#be-batiqa-tabs > ul li a').click( function (e){
					e.preventDefault();
				});


				if(window.location.hash.toLowerCase() == "#connected"){
					$('.panel').stop().animate({left:0}, {duration:800});
					$('#be-batiqa-tabs > ul li').removeClass('active');
					$('#be-batiqa-tabs > ul li:nth-child(1)').addClass('active');	
					$('#menu ul li ul li').removeClass('active');					
					$('#menu ul li ul li.connect').addClass('active');			
				}else if(window.location.hash.toLowerCase() == "#innovative"){
					$('.panel').stop().animate({left:-1020}, {duration:800});
					$('#be-batiqa-tabs > ul li').removeClass('active');
					$('#be-batiqa-tabs > ul li:nth-child(2)').addClass('active');	
					$('#menu ul li ul li').removeClass('active');
					$('#menu ul li ul li.innovative').addClass('active');						
				}else if(window.location.hash.toLowerCase() == "#refreshed"){
					$('.panel').stop().animate({left:-2040}, {duration:800});
					$('#be-batiqa-tabs > ul li').removeClass('active');
					$('#be-batiqa-tabs > ul li:nth-child(3)').addClass('active');
					$('#menu ul li ul li').removeClass('active');
					$('#menu ul li ul li.refresh').addClass('active');				
				}else if(window.location.hash.toLowerCase() == "#satisfied"){
					$('.panel').stop().animate({left:-3060}, {duration:800});
					$('#be-batiqa-tabs > ul li').removeClass('active');
					$('#be-batiqa-tabs > ul li:nth-child(4)').addClass('active');	
					$('#menu ul li ul li').removeClass('active');
					$('#menu ul li ul li.satisfy').addClass('active');			
				}else {
					$('#be-batiqa-tabs > ul li').removeClass('active');
					$('#be-batiqa-tabs > ul li:nth-child(1)').addClass('active');	
					$('#menu ul li ul li').removeClass('active');
					$('#menu ul li ul li:nth-child(1)').addClass('active');	
				}
				
         });
			
		</script>
      <style>
		
		</style>
  		<div id="be-batiqa-tabs" class="tab" style="width:1020px; overflow:hidden;">
      	<ul>
         	<li class="bconnect active"><a href="#"><span class="title">Be-Connected</span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/elements/be-connected-tab.jpg"><div class="overlay"></div></a></li>
            <li class="binnovative"><a href="#"><span class="title">Be Innovative</span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/elements/be-innovative-tab.jpg"><div class="overlay"></div></a></li>
            <li class="brefresh"><a href="#"><span class="title">Be Refreshed</span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/elements/be-refreshed-tab.jpg"><div class="overlay"></div></a></li>
            <li class="bsatisfy"><a href="#"><span class="title">Be Satisfied</span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/elements/be-satisfied-tab.jpg"><div class="overlay"></div></a></li>
            <div class="banner-overlay-internal"></div>
            <div class="clear"></div>
         </ul>
         <div class="clear"></div>
         <div class="content" style="overflow:hidden; position:relative">
         <div class="panel">
         <div id="be-connecteds">
         	<article>
            <img class="right hide" src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-connected-widget.png" alt="Be Connected">
            <h1>Be Connected</h1>
            <p><?php echo Yii::t('site','Batiqa delivers a common space concept that mixes play and work. The social');?> <span class="highlights tooltip"><?php echo Yii::t('site','Lounge');?> <span><img src="images/icons/lounge-large.png"></span></span> <?php echo Yii::t('site','is supplemented with');?> <span class="highlights tooltip"><?php echo Yii::t('site','Free WiFi');?><span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/wifi-large.png"></span></span>, <span class="highlights tooltip"><?php echo Yii::t('site','24 Hour Service');?><span><img src="images/icons/reception-large.png"></span></span><?php echo Yii::t('site',', and the'); ?> <span class="highlights tooltip"><?php echo Yii::t('site','Gaming');?><span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/conneqt-gaming-large.png"></span></span> <?php echo Yii::t('site','area.');?> <?php echo Yii::t('site','The space also provides');?> <span class="highlights tooltip"><?php echo Yii::t('site','Dining');?><span><img src="images/icons/dinning-large.png"></span></span> <?php echo Yii::t('site','alternatives, and is designed for optimal working, socializing, and relaxing. The space is created to fulfill the human desire of being connected both to friends and colleagues through personal communication and digitally in this fast-paced world.');?></p>
            <!--<p>The newly defined common space Lounge concept that mixes play and work. The lounge is supplemented with <span class="highlights tooltip">Free WiFi<span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/wifi-large.png"></span></span>, <span class="highlights tooltip">24 Hour Reception Service<span><img src="images/icons/reception-large.png"></span></span>, and the <span class="highlights tooltip">Conneqt Gaming<span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/conneqt-gaming-large.png"></span></span> area. The space also provides <span class="highlights tooltip">Dinning<span><img src="images/icons/dinning-large.png"></span></span> alternatives, and is designed for optimal working, socializing, and relaxing. Batiqa is where you connect physically and digitally.</p>-->
            <br>
            <h1 class="prior blue "><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/conneqt.jpg" class="left" style="margin:0 3px 0 0; position:relative; top:-2px">&trade; Lounge</h1>
            <p class="prior blue"><?php echo Yii::t('site','Where you stay connected. The center of your business activities');?>.</p>
           <!-- <p><span class="highlights">BATIQA Lobby</span>&trade; where you stay connected.<br>It is the center of your business activities.</p>
            <p>Our newly-defined common spaces welcome you with open, yet defined areas. <span class="highlights">BATIQA Lobby</span>&trade; is designed for optimum working, socializing, and relaxing. You‘ll find our team staffed 24 hours at the reception.</p>
            <p>You will find flexible seating options that range from a communal table for larger group interactions to more private meeting space. We understand the importance of staying connected, thus we provide that ease of mind by having free wi-fi access throughout the hotel.</p>-->
            <div class="clear"></div>
            <div class="features">         	
               <ul>
                  <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-connected-4.jpg" alt="#"></a></li>
                  <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-connected-3.jpg" alt="#"></a></li>
                  <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-connected-2.jpg" alt="#"></a></li>
                  <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-connected-1.jpg" alt="#"></a></li>
               </ul> 
               <ul class="bottom">
                  <li><h2><a href="#">Reception & WiFi Accessibility</a></h2></li>
                  <li><h2><a href="#">Private Work Space</a></h2></li>
                  <li><h2><a href="#">Social Lounge</a></h2></li>
                  <li><h2><a href="#">Private Work Space</a></h2></li>
               </ul>  
               <div class="features-overlay"></div> 
               <div class="clear"></div>       	
            </div>  
            <div class="clear"></div>      
         </article> 
         </div>
         <div id="be-innovatives">
         	<article>
      	<img class="right hide" src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-innovative-widget.png" alt="Be Innovative">
         <h1>Be Innovative</h1>
         <p><?php echo Yii::t('site','Welcome to the transformed space that delivers');?> <span class="highlights tooltip"><?php echo Yii::t('site','Modular Meeting Room');?> <span> <img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/meeting-room-large.png"></span></span> <?php echo  Yii::t('site','and'); ?> <span class="highlights tooltip"><?php echo Yii::t('site','Collaborative Workspace');?> <span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/worksmart-large.png"></span></span> <?php echo Yii::t('site','which promote creativity, fun and innovation. Further equipped with');?> <span class="highlights tooltip"><?php echo Yii::t('site','Computer Kiosk');?><span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/business-center-large.png"></span></span> <?php echo Yii::t('site','in the lounge, multi-function printer/copier/scanner devices and');?> <span class="highlights tooltip"><?php if (Yii::app()->getLanguage()=='id') echo '<i>WiFi</i>'; else echo 'WiFi';?><span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/wifi-large.png"></span></span> <?php echo Yii::t('site','throughout the hotel, Batiqa delivers on innovation and facilitates all business-related activities');?>.</p>
         
         <!--<p>Welcome to the transformed space that delivers <span class="highlights tooltip">Modular Meeting Room<span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/meeting-room-large.png"></span></span> and <span class="highlights tooltip">Collaborative Workspace<span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/worksmart-large.png"></span></span> which promote creativity, fun and innovation. Further equipped with <span class="highlights tooltip">Business Center<span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/business-center-large.png"></span></span> and <span class="highlights tooltip">WiFi<span><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/wifi-large.png"></span></span> throughout the hotel, Batiqa delivers on innovation and facilitates all business-related activities.</p>-->
         <br>
         <h1 class="prior blue "><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/equity.jpg" class="left" style="margin:0 3px 0 0; position:relative; top:-2px">&trade; Meeting Rooms</h1>
         <p class="prior blue"><?php echo Yii::t('site','The Future of Meetings. A Place where Innovation Happens');?>.</p>
         <div class="clear"></div>
         <div class="features">         	
         	<ul>
            	<li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-innovative-1.jpg" alt="#"></a></li>
               <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-innovative-4.jpg" alt="#"></a></li>
               <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-innovative-3.jpg" alt="#"></a></li>
               <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-innovative-2.jpg" alt="#"></a></li>
            </ul> 
            <ul class="bottom">
            	<li><h2><a href="#">Modular Meeting Room</a></h2></li>
               <li><h2><a href="#">Business Center</a></h2></li>
            	<li><h2><a href="#">Energizing Community Space</a></h2></li>
            	<li><h2><a href="#">Energizing Community Space</a></h2></li>
            </ul>  
            <div class="features-overlay"></div> 
            <div class="clear"></div>       	
         </div> 
         <div class="clear"></div>            
      </article> 
         </div>         
         <div id="be-refresheds">
         	<article>
      	<img class="right hide" src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-refreshed-widget.png" alt="Be Connected">
         <h1>Be Refreshed</h1>
         <p><?php echo Yii::t('site','The stylish and contemporary guest rooms are packed with a flat screen TV');?>, <span class="highlights tooltip"> <?php echo Yii::t('site','Free WiFi');?><span><img src="images/icons/wifi-large.png"></span></span> <?php echo Yii::t('site','and an easily accessible charging station to suit the busy traveler');?>.<?php echo Yii::t('site','The comfortable');?> <span class="highlights tooltip"><?php echo Yii::t('site','5-Star Dream Bed');?><span><img src="images/icons/bed-large.png"></span></span> <?php echo Yii::t('site','and invigorating rain showers allow one to rejuvenate while one feels refreshed and energized with the fragrant');?> <span class="highlights tooltip"><?php echo Yii::t('site','Aquo Bathroom Amenities');?><span><img src="images/icons/aquo-large.png"></span></span> <?php echo Yii::t('site','. Batiqa’s goal is to provide ultimate comfort that allows the body to stay charged');?>.</p>
         
        <!-- <p>Our guest rooms are packed with a <span class="highlights">Flat Screen TV</span>, <span class="highlights tooltip">Free WiFi<span><img src="images/icons/wifi-large.png"></span></span>, and an easily accessible <span class="highlights">Charging Station</span> to suit the busy traveler. Our comfortable <span class="highlights tooltip">5-Star Bed and Pillows<span><img src="images/icons/bed-large.png"></span></span> allow you to rejuvenate yourself. Take a refreshing shower with our quality <span class="highlights tooltip">Aquo Bathroom Amenities<span><img src="images/icons/aquo-large.png"></span></span> and feel energized. Experience Batiqa because a good day tomorrow starts with a good night’s sleep.</p>-->
         <br>
         <h1 class="prior blue "><img src="images/icons/aquo.jpg" class="left" style="margin:0 3px 0 0; position:relative; top:-2px">&trade; Bath</h1>
         <p class="prior blue"><?php echo Yii::t('site','Keep you Refreshed, Everyday. A Good day Tomorrow Starts with A Good Night\'s Sleep');?>.</p>
         <div class="clear"></div>
         <div class="features">         	
         	<ul>
            	<li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-refreshed-3.jpg" alt="#"></a></li>
               <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-refreshed-4.jpg" alt="#"></a></li>
               <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-refreshed-1.jpg" alt="#"></a></li>
               <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-refreshed-2.jpg" alt="#"></a></li>
            </ul> 
            <ul class="bottom">
            	<li><h2><a href="#">Comfortable 5-Star Bed & Pillows</a></h2></li>
               <li><h2><a href="#">Refreshing BATIQA Amenities</a></h2></li>
            	<li><h2><a href="#">Invigorating Spa Shower</a></h2></li>
            	<li><h2><a href="#">Invigorating Spa Shower</a></h2></li>
            </ul>  
            <div class="features-overlay"></div> 
            <div class="clear"></div>       	
         </div>  
         <div class="clear"></div>      
      </article>    
         </div>
         <div id="be-satisfieds">
         	<article>
      	<img class="right hide" src="images/be-satisfied-widget.png" alt="Be Satisfied">
      	<h1>Be Satisfied</h1>
         <p><?php echo Yii::t('site','Created to fulfill and satisfy one’s appetite, Batiqa dining consists of various eating choices from the three-meal dining of');?> <span class="highlights tooltip"><?php echo Yii::t('site','Fresqa Restaurant');?><span><img src="images/icons/dinning-large.png"></span></span> <?php echo Yii::t('site','to the');?> <span class="highlights tooltip"><?php echo Yii::t('site','Grab-N-Go');?><span><img src="images/icons/grab-n-go-large.png"></span></span> <?php echo Yii::t('site','food items and');?> <span class="highlights tooltip"><?php if (Yii::app()->getLanguage()!='id') echo 'Vending Machine'; else echo '<i>Vending Machine</i>';?><span><img src="images/icons/vending-machine-large.png"></span></span> <?php echo Yii::t('site','snacks. Guests can relax in the comforts of their rooms while receiving quick delivery room service, or hang out in the outdoor restaurant lounge. The');?> <span class="highlights tooltip"><?php echo Yii::t('site','Free Breakfasts');?><span><img src="images/icons/breakfast-large.png"></span></span> <?php echo Yii::t('site','and various food options provide the variety to satisfy guest’s needs');?>.</p>
         
        <!-- <p>Created to fulfill and satisfy your appetite, Batiqa dining consists of various eating choices from <span class="highlights tooltip">Grab-N-Go Snacks<span><img src="images/icons/grab-n-go-large.png"></span></span>, to <span class="highlights tooltip">Vending Machines<span><img src="images/icons/vending-machine-large.png"></span></span> and the <span class="highlights tooltip">Fresqa Restaurant<span><img src="images/icons/dinning-large.png"></span></span>. Our <span class="highlights tooltip">Free Breakfasts<span><img src="images/icons/breakfast-large.png"></span></span> and various food options provide the sophisticated culinary tastes to satisfy your needs.</p>-->
         <br>
         <h1 class="prior blue "><img src="images/icons/fresqa.jpg" class="left" style="margin:0 3px 0 0; position:relative; top:-2px">&trade; Restaurant</h1>
         <p class="prior blue"><?php echo Yii::t('site','Where one is satisfied. A Place to give yourself a treat');?>.</p>
			<div class="clear"></div>
         <div class="features">         	
         	<ul>
            	<li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-satisfied-4.jpg" alt="#"></a></li>
               <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-satisfied-1.jpg" alt="#"></a></li>
               <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-satisfied-2.jpg" alt="#"></a></li>
               <li><a href="#"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/be-batiqa/be-satisfied-3.jpg" alt="#"></a></li>
            </ul> 
            <ul class="bottom">    
        
            	<li><h2><a href="#">Vending Machines</a></h2></li>
               <li><h2><a href="#">Full Service Dining</a></h2></li>
            	<li><h2><a href="#">Self-Serve Grab & Go F&amp;B</a></h2></li>
            	<li><h2><a href="#">Fresh Food &amp; Beverage</a></h2></li>
            </ul>  
            <div class="features-overlay"></div> 
            <div class="clear"></div>       	
         </div>     
         <div class="clear"></div>   
      </article> 
         </div>
         </div></div>
      </div>     
   </div>