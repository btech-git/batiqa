<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Batiqa Hotels</title>
<link rel="stylesheet" href="css/reset.css" />
<link rel="stylesheet" href="css/typography.css" />
<link rel="stylesheet" href="css/fontface.css" />
<link rel="stylesheet" href="css/forms.css" />
<link rel="stylesheet" href="css/grid.css" />
<link rel="stylesheet" href="css/fontface.css"/>
<script src="js/jquery-1.8.2.js"></script>
<script src="js/jquery-ui-1.9.0.custom.min.js"></script>
<link href="css/jquery-ui-1.9.0.custom.css" rel="stylesheet"/>
<script src="js/jquery.cycle.all.js"></script>
<link rel="stylesheet" href="css/batiqa.css" />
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
	var dateToday = new Date();
	jQuery('#chkIn').datepicker({minDate:dateToday});
	jQuery('#chkOut').datepicker({minDate:'+1D'});  	
	jQuery('#tabs').tabs();	
	jQuery('.tabs').tabs();
    	jQuery('.slider').cycle({
			fx: 'fade'
		});
}); 
$(window).resize(function() {
	var windowwidth = $(window).width();
	var resizewidth = 0;
	if ( windowwidth <= 1200 )
	{
		resizewidth = ((1200 - windowwidth)/2)*-1;
		$('#banner .slider img').css('margin-left',resizewidth);
	}
}); 	
</script>
</head>

<body class="home">

<header id="header">	
	<div id="topmenu" class="">   
   	<ul class="container">
      	<li><a href="#index.html">Home</a></li>
         <li><a href="#">Customer Service</a></li>  
         <li><a href="#">Contact Us</a></li>          
         <li class="right signin">
         	<a href="#">Login / Sign Up</a>
            <div class="booking flylogin">
               <form>
                  <table>
                     <tr>
                        <td colspan="2"><input type="text" name="fname" placeholder="Email / Priority ID"></td>
                     </tr>
                     <tr>
                        <td colspan="2"><input type="password" name="fpass" placeholder="PIN Number"></td>
                     </tr>
                     <tr>
                        <td><input type="submit" class="button" value="LOGIN"></td>
                        <td>&nbsp;</td>
                     </tr>
                     <tr>
                        <td colspan="2">
                           <div class="guarantee">Want to be a Batiqa member?<br>
                              <a class="no-fee" href="#">Click here for more information</a>
                           </div>                     	
                        </td>
                     </tr>
                  </table>
               </form>
            </div>
         </li>
         <li class="right lang"><a href="#">English</a>
         	<ul>            	
               <li><a href="#">Indonesian</a></li>
            </ul>
         </li>      
      </ul>	       
   </div>
   <div id="navigation">   
   	<div class="container">	
   		<a id="logo" href="index.html" title="#"><img src="images/logo.png" alt="Batiqa Hotels"></a>
      	<nav id="menu" class="clearfix">
            <ul>
               <li class="submenu"><a href="be-batiqa.html">Be Batiqa</a>
                  <ul>
                     <li><div class="icon"><img src="images/icons/be-connected.jpg" alt="Be Connected"><span></span></div><a href="be-connected.html">Be Connected</a><p><strong>BATIQA LOBBY&trade;</strong> is where you stay connected. It is the center of your business activities.</p></li>
                     <li class="last"><div class="icon"><img src="images/icons/be-innovative.jpg" alt="Be Connected"><span></span></div><a href="be-innovative.html">Be Innovative</a><p><strong>BATIQA WORKSMART&trade;</strong> is the future of meetings. A place where innovation happens.</p></li>
                     <li class="line"><div class="icon"><img src="images/icons/be-satisfied.jpg" alt="Be Connected"><span></span></div><a href="be-satisfied.html">Be Satisfied</a><p><strong>BATIQA BISTRO&trade;</strong> is where one is satisfied.
      A place to give yourself a treat.</p></li>
                     <li  class="line last"><div class="icon"><img src="images/icons/be-refreshed.jpg" alt="Be Connected"><span></span></div><a href="be-refreshed.html">Be Refreshed</a><p><strong>BATIQA GUEST ROOM&trade;</strong> keeps you refreshed, everyday.</p></li>
                  </ul>
               </li>
               <style>
						
					</style>
               <li class="location"><a href="location.html">Locations</a>
                  <ul>
                  	<li><a href="location.html"><img src="images/icons/map.png"></a></li>
                  </ul>
               </li>
               <li><a href="reservation.html">Reservations</a></li>
               <li><a href="offers.html">Offers</a></li>
               <li class="last"><a class="prior" href="priority.html">Priority<strong>Club</strong></a></li>
            </ul>
            <div class="clear"></div>
         </nav>
   	</div>  
   </div>   
</header>

<style>
	
</style>

<section id="features" class="clearfix">
   <div id="banner" class="home">
   	<ul class="slider">
         <li><a href="internal.html" title="Banner"><img src="images/banner-wide.jpg" alt="banner"/></a></li>
         <li><a href="reservation.html" title="Banner"><img src="images/banner-wide-2.jpg" alt="banner"/></a></li>
         <li><a href="#" title="Banner"><img src="images/banners/adbanner1.jpg" alt="banner"/></a></li>
         <li><a href="#" title="Banner"><img src="images/banners/adbanner2.jpg" alt="banner"/></a></li>
         <li><a href="#" title="Banner"><img src="images/banners/adbanner3.jpg" alt="banner"/></a></li>
         <li><a href="#" title="Banner"><img src="images/banners/adbanner4.jpg" alt="banner"/></a></li>
      </ul>
   	<div id="book-wrap" class="container">
      <div class="booking">
         <h3>The next generation<br>business traveler hotel</h3>
         <div class="tabs">
            <ul>
               <li><a href="#booknow">BOOK NOW</a></li>
               <li class="last"><a href="#login">LOGIN</a></li>
            </ul>        
            <div id="booknow">
               <form>
                  <table>
                     <tr>
                        <td colspan="6">
                           <select>
                              <option value="1">Select a Destination</option>
                              <option value="2">Java</option>
                              <option value="3">Sumatera</option>
                              <option value="4">Kalimantan</option>
                              <option value="5">Sulawesi</option>
                              <option value="6">Papua</option>
                              <option value="7">Bali</option>
                           </select>
                        </td>
                     </tr>
                     <tr>
                        <td colspan="3"><input type="text" class="date" id="chkIn" placeholder="Check In"></td>
                        <td colspan="3"><input type="text" class="date" id="chkOut" placeholder="Check Out"></td>
                     </tr>
                     <tr class="one-third text">
                        <td colspan="2">Room(s)</td>
                        <td colspan="2">Adult(s)</td>
                        <td colspan="2">Children</td>
                     </tr>
                     <tr class="one-third">
                        <td colspan="2">
                           <select id="roomnumber">
                              <option value="1">1</option>
                              <option value="2">2</option>
                              <option value="3">3</option>
                              <option value="4">4</option>
                              <option value="5">5</option>
                              <option value="6">6</option>
                           </select>
                        </td>
                        <td colspan="2">
                           <select id="adult" class="num">
                              <option value="1">1</option>
                              <option value="2">2</option>      
                           </select>
                        </td>
                        <td colspan="2">
                           <select id="child" class="num">
                              <option value="0">0</option>
                              <option value="1">1</option>
                           </select>
                        </td>
                     </tr>
                     <tr>
                        <td colspan="2"><input type="submit" class="button" value="SEARCH"></td>
                        <td colspan="4"><div class="guarantee">Guaranteed Best Rates<br /><span class="no-fee">No Booking Fees</span></div></td>
                     </tr>  
                  </table>
               </form>
            </div> 
            <div id="login">
               <form>
                  <table>
                     <tr>
                        <td colspan="6">
                           <input type="text" id="uName" name="uName" placeholder="Email / Priority ID">
                        </td>
                     </tr>
                     <tr>
                        <td colspan="6">
                           <input type="password" id="uPass" name="uPass" placeholder="PIN Number">
                        </td>
                     </tr>
                     <tr>
                        <td colspan="2" width="34%"><input type="submit" value="Login" class="button"></td>
                        <td colspan="4">
                           <div class="guarantee">Want to be a Batiqa member?<br>
                              <a class="no-fee" href="#">Click here for more information</a>
                           </div>                     	
                        </td> 
                     </tr>
                  </table>
               </form>
            </div>         
         </div>
      </div>
   </div>
   </div>   
     <div class="clear"></div>
</section>

<section id="content">   
   <div id="maincontent" class="container home">
   	<div class="three-box">
      	<ul>
         	<li>
            	<h1><a href="be-connected.html">Be Batiqa</a></h1>
               <p>Experience the four cornestones of Batiqa Hotel.</p>
               <p>Be Connected, Innovated, Refreshed and Satisfied.</p>
               <a href="be-connected.html" class="readmore">See More >></a>
            </li>
            <li>
            	<h1><a href="priority.html">Batiqa <span class="prior">Priority<strong>Club</strong></span></a></h1>
               <ul>
               	<li><p>Are you a Priority Club member?<br><i>If you’re a Priority Club member, you can earn points just for staying at BATIQA Hotel.</i></p></li>
                  <li><p>Not a member of the program yet? <i>Join for free by <a href="priority.html">clicking here.</a></i></p></li>
               </ul>
               <a href="priority.html" class="readmore">See More >></a>
            </li>
            <li class="last">
            	<h1><a href="offers.html">Offers</a></h1>
               <h2><strong>BOOK EARLY</strong> &amp;<br>Save Up To<span>25%</span></h2>
               <a href="offers.html" class="readmore">See More >></a>
            </li>
            <div class="clear">
         </ul>
         <ul class="box-img">
         	<li><a href="be-connected.html"><img src="images/home-img-1.jpg" alt="#"></a></li>
            <li><a href="priority.html"><img src="images/home-img-2.jpg" alt="#"></a></li>
            <li class="last"><a href="offers.html"><img src="images/home-img-3.jpg" alt="#"></a></li>
            <div class="clear">
         </ul>
         <div class="clear"></div>
      </div>
      <div class="services">
      	<h1><a href="#">Explore Batiqa Services</a></h1>
         <div class="services-widget right">
         	<div>
               <h2>Why book at Batiqa.com?</h2>
               <ul>
                  <li>Best Rates Guarantee<br><span>If you find a lower price elsewhere, we’ll beat it by 10% !</span></li>
                  <li>Batiqa <span class="prior">Priority<strong>Club</strong></span><br><span>Access exclusive privileges and earn points as a Batiqa Priority Club member only when booking through Batiqa.com</span></li>
               </ul>
            </div>
         </div>
      	<ul class="items left">
         	<li>
            	<img src="images/icons/bed.png" alt="#">
               <h2><a href="#">Bed</a></h2>
               <p>5-star bed and pillow with quality linen</p>
            </li>
            <li>
            	<img src="images/icons/breakfast.png" alt="#">
               <h2><a href="#">Breakfast</a></h2>
               <p>Complimentary breakfast for 2 people per night</p>
            </li>
            <li>
            	<img src="images/icons/reception.png" alt="#">
               <h2><a href="#">Reception</a></h2>
               <p>24-hour reception and security</p>
            </li>
            <li>
            	<img src="images/icons/dinning.png" alt="#">
               <h2><a href="#">Dinning</a></h2>
               <p>Local and International Menus</p>
            </li>
            <li>
            	<img src="images/icons/business-center.png" alt="#">
               <h2><a href="#">Business Center</a></h2>
               <p>Internet and business services</p>
            </li>
            <li>
            	<img src="images/icons/meeting-room.png" alt="#">
               <h2><a href="#">Meeting Room</a></h2>
               <p>Modular meeting rooms with flexible seating arrangements</p>
            </li> 
            <li>
            	<img src="images/icons/swimming-pool.png" alt="#">
               <h2><a href="#">Swimming Pool</a></h2>
               <p>Swimming pool (at select locations)</p>
            </li>            
            <li>
            	<img src="images/icons/message.png" alt="#">
               <h2><a href="#">Message</a></h2>
               <p>Message facilities and services (at select locations)</p>
            </li>
            <li>
            	<img src="images/icons/wifi.png" alt="#">
               <h2><a href="#">Wifi</a></h2>
               <p>Free wifi throughout hotel</p>
            </li>
                      
         </ul>  
         <div class="clear"></div>       
      </div>     
  	</div>
   <div id="footermenu">
   	<div class="container">
         <ul class="left">
            <li>
               <h3>Corporate</h3>
               <ul>
                  <li><a href="#" title="#">About</a></li>
                  <li><a href="#" title="#">History</a></li>
                  <li><a href="#" title="#">Contact</a></li>
               </ul>
            </li>
            <li>
               <h3>Join Us</h3>
               <ul>
                  <li><a href="priority.html" title="#">Batiqa Members</a></li>
                  <li><a href="#" title="#">Neighbourhood Program</a></li>
                  <li><a href="#" title="#">Affiliate Program</a></li>
                  <li><a href="#" title="#">Career</a></li>
               </ul>
            </li>
            <li>
               <h3>Legal</h3>
               <ul>
                  <li><a href="#" title="#">Privacy Statement</a></li>
                  <li><a href="#" title="#">Terms of Use</a></li>
                  <li><a href="#" title="#">Guest Policy</a></li>
               </ul>
            </li>
            <li class="last">
               <h3>Connect With Us</h3> 	
               <ul class="socials"> 
                  <li><a href="#"><img src="images/fb.png" alt="FB">Facebook</a></li>
                  <li><a href="#"><img src="images/twitter.png" alt="Twitter">Twitter</a></li>
               </ul>
            </li>
         </ul> 
         <div class="mobile right">       	  	
            <h3>Batiqa On Your Mobile</h3>  
            <ul>
               <li><img src="images/icons/mobile.jpg" alt="Mobile">
                  <p>Manage your online booking and loyalty points directly from your mobile phone</p>
                  <a href="#" title="#">Learn More</a>
               </li>
            </ul>
         </div>      
         <div class="clear"></div>
      </div>
   </div>
   <div id="contentbottom">
   	<div class="container">
         <ul>
            <li>
               <a href="priority.html"><img src="images/priority-card.png" alt="card"></a>
               <h2><a href="priority.html" class="prior">Priority<span>Club</span><span class="yellow">Rewards</span></a></h2>
               <p>Exchange your points for Reward Nights at <b>Batiqa Hotels.</b></p>
            </li>
            <li>
               <img src="images/check-grey.png" alt="check">
               <h2>Best Rates Guarantee</h2>
               <p>If you find a lower price elsewhere, we’ll beat it by 10%.</p>
            </li>
            <li>
               <img src="images/news.png" alt="newsletter">
               <form action="http://cakrastudio.us6.list-manage.com/subscribe/post?u=7c96719792&amp;id=960a15f00f" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate" target="_blank" novalidate>
    <label for="mce-EMAIL"><h2>Subscribe to our mailing list</h2></label>
    	<div>
         <input type="text" value="" name="EMAIL" class="email" id="mce-EMAIL" placeholder="Email Address" required>
         <input type="submit" value="SUBMIT" name="subscribe" id="mc-embedded-subscribe" class="button"> 
     	</div>
</form>
            </li>
         </ul>
         <div class="clear"></div>
      </div>
   </div>  
   
</section>

<footer id="footer">  	
	<div class="container">
      <div class="left copyright">
        Copyright @2013 Batiqa Hotels.
      </div>
      <div class="right">
         Web Design &amp; Development by Cakra Studio
      </div>
   </div>
</footer>

</body>
</html>
