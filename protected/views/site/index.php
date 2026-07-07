<?php
/* @var $this SiteController */

$this->pageTitle=Yii::app()->name;
?>
<title>Batiqa Hotels</title>
<link rel="stylesheet" href="css/reset.css" />
<link rel="stylesheet" href="css/typography.css" />
<link rel="stylesheet" href="css/fontface.css" />
<link rel="stylesheet" href="css/forms.css" />
<link rel="stylesheet" href="css/grid.css" />
<link rel="stylesheet" href="css/fontface.css"/>
<link rel="shortcut icon" type="image/x-icon" href="<?php echo Yii::app()->request->baseUrl; ?>/images/favicon.ico">
<script src="js/jquery-1.8.2.js"></script>
<script src="js/jquery-ui-1.9.0.custom.min.js"></script>
<link href="css/jquery-ui-1.9.0.custom.css" rel="stylesheet"/>
<script src="js/modernizr.js"></script>
<script src="js/jquery.cycle.all.js"></script>
<script src="js/maphighlight.js"></script>
 
<link rel="stylesheet" href="js/plugins/qtip2/jquery.qtip.min.css" />
<link rel="stylesheet" href="css/batiqa.css" />
<script>
jQuery(document).ready(function(){ 
	jQuery('.tabs').tabs();
	//jQuery('.tabs').tabs("disable",1);
	/*jQuery('.tabs li.last a').click(function(e){
		e.preventDefault();
		$('#login').show();
		//window.location.href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login";
	});*/
    	jQuery('.slider').after('<div id="nav">').cycle({
			fx: 'fade',
			pager: "#nav"
		});
		jQuery('.home-slider').cycle({
			fx: 'scrollHorz',			
			prev:   '#prev',
			next:   '#next',
		});
		jQuery('.home-slider').cycle('pause');		
}); 
$(window).resize(function() {
	var windowwidth = $(window).width();
	var resizewidth = 0;
	if ( windowwidth <= 1200 )
	{
		resizewidth = ((1200 - windowwidth)/2)*-1;
		$('#banner .slider img').css('margin-left',resizewidth);
	}
	else
	{
		$('#banner .slider img').css('margin-left',0);	
	}
}); 
</script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/js/main.js"></script>
<style>
	.booking h3 { font-size:17px; margin-bottom:10px}
	.booking .tabs li a { font-family:"Trajan Pro Regular";}
	.booking input[type="submit"], .booking input.button { width:100% !important; margin:10px 0 5px 0;}
	.booking .email-subs .guarantee a{ font-family:"Futura Light"; color:#3075bb; font-size:14px;margin-left:0}
	.services .service-lists {background:none; border-top:9px solid #BCD8F1; padding:0} 
	.services .services-widget {margin:0}
	.services {margin-top:0}
	.services h1 {margin-bottom:23px; margin-top:15px}
	
	.homecontent, .homesidebar {float:left; border:1px solid #ccc; height:200px; margin-bottom:20px}
	.homecontent {width:70%}
	.homesidebar {width:27%; float:right}
	.clear {clear:both}
	
	#maincontent .homecontent{color:#333; margin-right: 20px}
	
	.homecontent h2, .homesidebar h2 {background:#3075BB; padding:3px 12px; color:white; font-size:16px;}
	.homecontent p, .homesidebar p {padding:12px}
	
	#homecontent { float:left; border:0px solid #ccc;   width:67%}
	#sidebar {float:right; border:0px solid #ccc;   width:30%}
	
	
	#content #maincontent.home {padding:0; margin-top:30px}
	.box {border:1px solid #ccc;   background:white; 
	
	}
	/*.box h2 { padding:3px 12px; color:white; font-size:14px}*/
	.box h2 { text-transform:uppercase !important}
	
	#homecontent .icon {height:40px}
	
	#homeLeft { float:left; border:0px solid #ccc; width:24%; }
	#homeMain { float:left; border:0px solid #ccc; width:52%; padding:0 45px;}
	#homeRight { float:left; border:0px solid #ccc; width:24%}
	
	.box {background:#F6F6F6; padding:0; border:0; margin-bottom:30px;}
	
	.box h2 { margin-bottom:15px; font-size:20px}
	.box p {font-size:16px;}
	#be-batiqa-tabs > ul > li { width:25%;}
	#be-batiqa-tabs ul li a .title { display:none}
	#be-batiqa-tabs > ul li a img { width:100%; height:auto}
	
	.services-widget {  width:269px; background:url(images/elements/batiqa-widget.png) no-repeat center top; background-size:cover;height:297px;}
	.services-widget ul { float:left; margin-top:5px;}
	.services-widget > div { padding:30px 20px 20px;}
	.widget-batiqa h2 { text-transform:uppercase;text-align:left;margin-bottom:15px;}
	.widget-batiqa li { color:#444;padding-left:45px; background:url(images/check.png) no-repeat left top;;line-height:16px;margin-bottom:10px; text-transform:uppercase;}
	.widget-batiqa li span { color:#777;font-style:italic;text-transform:none}
	.widget-batiqa li span.prior { font-style:normal;text-transform:uppercase;color:#3075bb}
	.widget-batiqa li span.prior  strong { color:#666}
	
	#cornerstone {  border:1px solid #3075bb; background:url(images/elements/cornerstone.jpg) no-repeat top left;}
	#cornerstone li { float:left; width:50%; position:relative; background:rgba(255,255,255,0.2)}
	#cornerstone img { width:100%; display:block; margin:0; padding:0; opacity:0.2;}
	#cornerstone li:hover { background:#fff;  background:rgba(255,255,255,1) ;transition:all ease .5s}
	#cornerstone li:hover img { opacity:1; transition:all ease-out 1s;}
	
	.home-slider { width:100%; position:relative; min-height:745px;}
	.home-slider img { width:409px !important; z-index:-1;}
	.home-slider h2 { font-size:18px !important; text-transform:none !important; margin-bottom:10px; color:#3075bb;}
	.home-slider p { font-size:16px; margin-bottom:10px}
	
	.home-slider .content { overflow-y:auto; padding:20px 0 15px}
	.home-slider-nav { padding:0 4px;position:absolute;z-index:99;display:block; top:305px; width:100%;}
	.home-slider-nav > a { border-radius:0 60px 60px 0;background:#ffffff; display:block; width:40px; height:60px; text-indent:-9999px; background:#ffffff url(images/elements/home-slider-nav.png) -5px top;}
	.home-slider-nav > a:hover { background-color:#3075bb;transition:all ease-out .5s}
	#prev { float:left;}
	#next { border-radius:60px 0 0 60px;float:right; background-position:-35px 0;}
	.slider-overlay { top:64px;position:absolute; width:409px; height:531px;background:url(images/elements/slider-overlay.png) no-repeat left top;background-size:cover; z-index:9}
	.hotel-description { margin:0; height:54px; margin-bottom:10px;}
	.hotel-description td { width:50%; padding:0 !important}
	.hotel-description td.tright { text-align:right;}
	.hotel-description h2 { color:#fdb714; font-size:16px; margin:0;}
	.hotel-description h3 { color:#3075bb; font-size:14px}
	.content a { color:#3075bb; font-size:14px; font-style:italic}
	
	.widget-batiqa li { font-size: 16px; color:#3075bb;}
	.widget-batiqa li.prior strong { color:#fdb714 !important; font-size:16px !important}
	.widget-batiqa li span { color:#999; display:inline-block; margin-top:5px;line-height:22px}

	.services-icon { text-align:center; border-top:6px dotted #B8C9DB;padding-top:30px; margin-top:20px}
	.services-icon h3 { font-size:15px; color:#999; text-transform:none; font-weight:normal; margin:0}
	.services-icon li { display:inline-block; margin:0 13px; text-align:center;}
	.services-icon li img { margin:0 auto 6px}
	.services-icon .tooltip { display:none;}
	.tooltip h1 { font-size:16px !important; color:#3075bb !important; margin:5px 0 10px; text-align:center}
	.tooltip p { font-size:14px; line-height:18px }
	.tooltip img { width:100%; margin-bottom:10px}
	.round-tip { border-radius:8px}
	.img-holder { margin-bottom:10px;}
	.img-holder img { display:block; margin:0 !important; padding:0; float:none;}
	.blue-border { border:1px solid #3075bb;}
</style>

<section id="features" class="clearfix">
   <div id="banner" class="home">
   	<ul class="slider">
         <li><a href="#" title="Banner"><img src="images/banners/banner1.jpg" alt="banner"/></a></li>
         <li><a href="#" title="Banner"><img src="images/banners/banner2.jpg" alt="banner"/></a></li>
         <li><a href="#" title="Banner"><img src="images/banners/banner3.jpg" alt="banner"/></a></li>
         <li><a href="#" title="Banner"><img src="images/banners/banner4.jpg" alt="banner"/></a></li>
         <li><a href="#" title="Banner"><img src="images/banners/banner5.jpg" alt="banner"/></a></li>
         <li><a href="#" title="Banner"><img src="images/banners/banner6.jpg" alt="banner"/></a></li>
      </ul>
      <div class="banner-overlay"></div>
   	<div id="book-wrap" class="container">      
      <div class="booking">
         <h3 class="prior">The next generation<br><span class="prior">business traveler hotel</span></h3>
         <div class="tabs">
            <ul>
               <li><a href="#booknow">SUBSCRIBE</a></li>
               <li class="last"><a href="#login">LOGIN</a></li>
            </ul>        
            <div id="booknow">
               <?php include 'subscribe-form.php';?>
            </div> 
            <div id="login">
            	<!--<p>Login to our Batiqa Qlub</p>
               <input class="button" value="Login">-->
               <form method="post" action="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">	
			         <table>
                     <tr>
                        <td colspan="6"><input type="text" id="UserLogin_username" name="UserLogin[username]" placeholder="Email"></td>
                     </tr>
                     <tr>
                        <td colspan="6"><input type="password" id="UserLogin_password" name="UserLogin[password]" placeholder="PIN Number"></td>
                     </tr>
                     <tr>
                        <td width="34%" colspan="2"><input type="submit" value="Login" name="step2" class="button"></td>
                        <td colspan="4">
                           <div class="guarantee">Want to be a Batiqa member?<br>
                              <a class="no-fee" href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/registration">Click here for more information</a>
                           </div>                     	
                     </tr>
						</table>
               </form>
            </div>       
				<?php if(!Yii::app()->user->isGuest) { ?>
						<script>
							//$('.tabs li.last a').hide();
							//$('.tabs li.last a').at('disabled', true);
							$('.tabs').tabs({disabled: [1]});
						</script>
						
						
						<?php } ?>				
         </div>
      </div>
   </div>
   </div>   
     <div class="clear"></div>
</section>

<section id="content"> 	
	<div id="maincontent" class="container home" style="position:relative; overflow:visible">
 		
		
		<div id="homeLeft">

			
			<div class="box">
				<h2>Be Batiqa</h2>
				
				<p>
				Experience the four cornerstones of Batiqa Hotel.<br>Be Connected, Innovative, Refreshed and Satisfied.
				</p>
            <ul id="cornerstone">
               <li><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/bebatiqa#connected"><div class="white-overlay"></div><img src="images/elements/connect.png" alt="connect"></a></li>
               <li><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/bebatiqa#innovative"><img src="images/elements/innovate.png" alt="connect"><div class="white-overlay"></div></a></li>
               <li><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/bebatiqa#refreshed"><img src="images/elements/refresh.png" alt="connect"><div class="white-overlay"></div></a></li>
               <li><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/bebatiqa#satisfied"><img src="images/elements/satisfy.png" alt="connect"><div class="white-overlay"></div></a></li>
               <div class="clear"></div>
            </ul>
			</div>
			
			<div class="box">
				<h2>Offers</h2>

				<div class="img-holder blue-border">
            	<img src="<?php echo Yii::app()->request->baseUrl; ?>/images/offers.jpg" alt="offers">
            </div>
				<p>
				
				<a style="color:#3075bb" href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/registration">Sign Up Now</a> and you will be enrolled in a lucky draw to win a free at one of Gran Melia, Melia Bali or Banyan Tree Ungasan.<br>
<a style="color:#3075bb" href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/offers">Learn how here ></a>
 
				</p>
            
			</div>		
		</div>
		
		<div id="homeMain">
			<div class="box">
 				<h2>Batiqa Hotels</h2>
            
            <div id="hotel-slider" style="position:relative;">
            	<div class="slider-overlay"></div>
               <ul class="home-slider">               	
                  <li>
                  	<div class="top-content">
                        <table class="hotel-description">
                           <tr>
                              <td class="hotel-name" width="50%"><h2>Batiqa Karawang</h2></td>
                              <td class="tright"><h3>Soft opening rates starting from</h3></td>
                           </tr>
                           <tr>
                              <td class="hotel-opening"><h3>Opening September 2013</h3></td>
                              <td class="hotel-price tright"><h2>IDR 510.000++</h2></td>
                           </tr>
                        </table>
                     </div>
                     <img src="images/hotels/karawang-hotel.jpg">
                  	<div class="content">
                     
                     <p>Take advantage of many special offers, events and opportunities that are sure to help you stay relaxed, satisfied and looking forward to more.</p>
                     <a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Enjoy our special offers for Registered <span class="prior blue">Batiqa<strong>Qlub</strong></span> Member</a>
                     <div class="clear"></div>
                     </div>
                  </li>
                  <li>
                  	<div class="top-content">
                     	<table class="hotel-description">
                           <tr>
                              <td class="hotel-name" width="50%"><h2>Batiqa Palembang</h2></td>
                              <td class="tright"><h3>&nbsp;</h3></td>
                           </tr>
                           <tr>
                              <td class="hotel-opening"><h3>Opening Soon !</h3></td>
                              <td class="hotel-price tright"><h2>&nbsp;</h2></td>
                           </tr>
                        </table>        
                     </div>
                     <img src="images/hotels/palembang-hotel.jpg">
                  	<div class="content">                                  
                     <p>Enjoy a much deserved getaway at Batiqa and be on your way to a memorable stay at Batiqa! Enjoy free Internet for all room packages!</p>
                     <a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Enjoy our special offers for Registered <span class="prior blue">Batiqa<strong>Qlub</strong></span> Member</a>
                     <div class="clear"></div>
                     </div>
                  </li>
                  <li>
                  	<div class="top-content">
                     	<table class="hotel-description">
                           <tr>
                              <td class="hotel-name" width="50%"><h2>Batiqa Pekanbaru</h2></td>
                              <td class="tright"><h3>&nbsp;</h3></td>
                           </tr>
                           <tr>
                              <td class="hotel-opening"><h3>Opening Soon !</h3></td>
                              <td class="hotel-price tright"><h2>&nbsp;</h2></td>
                           </tr>
                        </table>
                     </div>
                     <img src="images/hotels/pekanbaru-hotel.jpg">                  	
                  	<div class="content">                     
                     <p>Come and take advantage of our opening specials� Includes lodging in pool view rooms for two adults and two children under 12 years of age sharing room with adults.</p>
                     <a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Enjoy our special offers for Registered <span class="prior blue">Batiqa<strong>Qlub</strong></span> Member</a>
                     <div class="clear"></div>
                     </div>
                  </li>
                  <li>
                  	<div class="top-content">
                     	<table class="hotel-description">
                           <tr>
                              <td class="hotel-name" width="50%"><h2>Batiqa Jababeka</h2></td>
                              <td class="tright"><h3>&nbsp;</h3></td>
                           </tr>
                           <tr>
                              <td class="hotel-opening"><h3>Opening Soon !</h3></td>
                              <td class="hotel-price tright"><h2>&nbsp;</h2></td>
                           </tr>
                        </table>
                     </div>
                  	<img src="images/hotels/jababeka-hotel.jpg">                  	
                  	<div class="content">                     
                     <p>Check out the current promotions and special offers on our Grand Opening to help make your stay with Batiqa even more affordable!</p>
                     <a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Enjoy our special offers for Registered <span class="prior blue">Batiqa<strong>Qlub</strong></span> Member</a>
                     <div class="clear"></div>
                     </div>
                  </li>
                  <li>
                  	<div class="top-content">
                     	<table class="hotel-description">
                           <tr>
                              <td class="hotel-name" width="50%"><h2>Batiqa Casablanca</h2></td>
                              <td class="tright"><h3>&nbsp;</h3></td>
                           </tr>
                           <tr>
                              <td class="hotel-opening"><h3>Opening Soon !</h3></td>
                              <td class="hotel-price tright"><h2>&nbsp;</h2></td>
                           </tr>
                        </table>
                     </div>
                     <img src="images/hotels/casablanca-hotel.jpg">                  	
                  	<div class="content">                     
                     <p>Save up to 20% off our Best Available Rate when you book in advance on our website. You also can earn Reward Points for a Batiqa Qlub member</p>
                     <a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Enjoy our special offers for Registered <span class="prior blue">Batiqa<strong>Qlub</strong></span> Member</a>
                     <div class="clear"></div>
                     </div>
                  </li>        
               </ul>
               
               <nav class="home-slider-nav">
                  <a href="#" id="prev">Prev</a> 
                  <a href="#" id="next">Next</a>
               </nav>
              
            </div>
           
				
			</div>
		
		
		
		
		
			<div class="box">
				<!-- <h2>Explore Our Services</h2>-->	
			
			
			
			</div>
		
		
		</div>
			
		<div id="homeRight">

			<div class="box">
				<h2>Batiqa Qlub</h2>
				
				<p>
				Not a member yet? Sign up now and start receiving bonus points. 
				</p>				
            <p><img src="images/batiqa-card.png"></p>
            <p><span class="prior blue">BATIQA<strong>QLUB</strong></span> allows guests to begin receiving rewards after just one stay, such as discounts, points, priority bookings and other exclusive perks.</p>
            <p style="font-size:14px;"><a style="color:#3075bb;" href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Click for more information ></a></p>
			</div>

			<div class="box">
				<div class="widget-batiqa">
         	<div>
               <h2>Why Batiqa.com?</h2>
               <p>
					Not a member yet? Sign up now and start receiving bonus points. 
					</p>	
               <ul>
                  <li>Best Rates Guarantee<br><span>If you find a lower price elsewhere, we�ll beat it by 10% !</span></li>
                  <li class="prior">Batiqa<strong>Qlub</strong><br><span>Access exclusive privileges and earn points at a BatiqaQlub member only when booking through Batiqa.com.</span></li>
               </ul>
            </div>
         </div>

			</div>		
		
		</div>
		
		<div class="clear"></div>
		      
		<div class="box services-icon"  >
      	<ul>
         	<li>
            	<img src="images/icons/home-bed.png" id="iconBed" class="icon" alt="Bed">
               <h3>5 Stars Bed</h3>
               <div class="tooltip">
               	<h1>5 Stars Bed</h1>
                  <img src="images/icons/facilities/5starbed.jpg">
                  <p>5-star bed and pillow with quality linen</p>
               </div>
            </li>        
            <li>
            	<img src="images/icons/home-breakfast.png" id="iconBreakfast" class="icon" alt="Breakfast">
               <h3>Breakfast</h3>
               <div class="tooltip">
               	<h1>Breakfast</h1>
                  <img src="images/icons/facilities/breakfast.jpg">
                  <p>Complimentary breakfast for 2 people per night</p>
               </div>
            </li>
            <li>
            	<img src="images/icons/home-reception.png" class="icon" alt="Reception">
               <h3>Reception</h3>
               <div class="tooltip">
               	<h1>Reception</h1>
                  <img src="images/icons/facilities/reception.jpg">
                  <p>24-hour reception and security</p>
               </div>
            </li>
            <li>
            	<img src="images/icons/home-dinning.png" class="icon" alt="Dining">
               <h3>Dinning</h3>
               <div class="tooltip">
               	<h1>Dinning</h1>
                  <img src="images/icons/facilities/dinning.jpg">
                  <p>Local and International Menus</p>
               </div>
            </li> 
            <li>
            	<img src="images/icons/home-business-center.png" class="icon" alt="Business Center">
               <h3>Business Center</h3>
               <div class="tooltip">
               	<h1>Business Center</h1>
                  <img src="images/icons/facilities/businesscenter.jpg">
                  <p>Internet and business services</p>
               </div>
            </li>
            <li>
            	<img src="images/icons/home-meeting-room.png" class="icon" alt="Meeting Room">
               <h3>Meeting Room</h3>
               <div class="tooltip">
               	<h1>Meeting Room</h1>
                  <img src="images/icons/facilities/meetingroom.jpg">
                  <p>Modular meeting rooms with flexible seating arrangements</p>
               </div>
            </li>
            <li>
            	<img src="images/icons/home-conneqt-gaming.png" class="icon" alt="Gaming Corner">
               <h3>Conneqt Gaming</h3>
               <div class="tooltip">
               	<h1>Conneqt Gaming</h1>
                  <img src="images/icons/facilities/gameroom.jpg">
                  <p>Play your favorite games in the Conneqt Lounge</p>
               </div>
            </li>
            <li>
            	<img src="images/icons/aquo-small.png" class="icon" height="30" alt="Aquo Bed">
              	<h3>Aquo Bath</h3>
               <div class="tooltip">
               	<h1>Aquo Bath</h1>
                  <img src="images/icons/facilities/amenities.jpg">
                  <p>Keep you refreshed, everyday.</p>
               </div>
            </li>
            <li>
            	<img src="images/icons/home-wifi.png" class="icon" alt="WiFi">
               <h3>WiFi</h3>
               <div class="tooltip">
               	<h1>WiFi</h1>
                  <img src="images/icons/facilities/wifi.jpg">
                  <p>Free wifi throughout hotel</p>
               </div>
            </li>
         </ul>
      </div>
		
		
	  
	  
  	</div>
   
   

<script src="js/plugins/qtip2/jquery.qtip.min.js"></script>

<script type="text/javascript">

jQuery(document).ready(function(){
	jQuery(".services-icon li").each(function(index, element) {
		var tipcontent = jQuery(this).find('.tooltip');
    	jQuery(this).qtip( {
		content: {
			text: tipcontent
		},		
		position: {			
			my: 'bottom center',   
			at: 'top center'
		},
		style: {
			tip:{
				width: 24,
				height:20		
			},
			classes: 'qtip-blue qtip-shadow round-tip'
		},		
		hide:{
			fixed:true
		}		
	});
   });
	
	
});

</script>
