<?php
	$this->pageTitle=Yii::t('site','Offers').' :: ' . Yii::app()->name;
?>
<script>
jQuery(document).ready(function(){ 	
	jQuery('.tabs').tabs();
	//jQuery('#slider').nivoSlider({
		//directionNav:false
	//});
	jQuery('.map').maphilight();
	checkoffer();
	jQuery('#expandable .expand').click(function(){
		if(jQuery(this).parent('li').hasClass('active')){
			jQuery(this).parent('li').removeClass('active');
			jQuery('#expandable li .expand').html("+");
		}else {			
			jQuery('#expandable li').removeClass('active');
			jQuery(this).parent('li').addClass('active');
			jQuery('#expandable li .expand').html("+");
			jQuery(this).html("-");
		}
	});
});  	

function checkoffer(){
	if(window.location.hash.toLowerCase() == "#free-night"){
		jQuery('#expandable li').removeClass('active');
		jQuery('li#free-night').addClass('active');		
		jQuery('li#free-night').find('.expand').html("-");	
	}
	if(window.location.hash.toLowerCase() == "#500-points"){
		jQuery('#expandable li').removeClass('active');
		jQuery('li#500-points').addClass('active');
		jQuery('li#500-points').find('.expand').html("-");
	}
	if(window.location.hash.toLowerCase() == "#first-stay-discount"){
		jQuery('#expandable li').removeClass('active');
		jQuery('li#first-stay-discount').addClass('active');
		jQuery('li#first-stay-discount').find('.expand').html("-");
	}
}

</script>

<section id="features">
   <div id="banner" class="container">	
   	<div class="banner-overlay-internal"></div>
   	<img src="images/banners/offers-banner.jpg" alt="banner">
      <div class="booking internal2 loc">    
        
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

<style>
	#expandable li .content { display: none; text-align:left;}
	#expandable li .content li { margin-bottom:5px}
	#expandable li .content img { display: inline-block; margin:0 0 10px;}
	#expandable li.active .content { display: block;}
	#expandable .expand { 
		display:block; width: 20px; height:20px; background:#efefef; color:#3075bb; text-align:center; line-height:13px; font-size:18px;
		float:right; margin:3px 0 0 10px;
		cursor:pointer;
		border-radius:1px;
		border:1px solid #3075bb;
	}
</style>

<section id="content">   
   <div id="maincontent" class="container">
   	<article>
      	<h1><?php echo Yii::t('site','Offers');?></h1>
         <div class="offers-filter form_default">
         	<label><?php echo Yii::t('site','Enjoy our special offers & packages');?></label>
            <!--<select class="custom-select">
            	<option selected>Choose Hotel</option>
               <option>Hotel A</option>
               <option>Hotel B</option>
            </select>-->
         </div>
  			<div id="offers-tabs" class="tabs">
         	<ul>
            	<li><a href="#offers"><?php echo Yii::t('site','Offers');?></a></li>
            	<li><a href="#package"><?php echo Yii::t('site','Packages');?></a></li>            	               
            </ul>
            <div id="offers" class="offers-list">
            	<ul id="expandable">
               	<li id="free-night" class="active">                  	
                  	<div class="expand">+</div>
                  	<h2><?php echo Yii::t('site','Free Stay at Gran Melia Hotel, Melia Bali Villas & Spa Resort and Banyan Tree Ungasan Bali');?></h2>
                     <div class="content">
                        <img src="<?php echo Yii::app()->request->baseUrl; ?>/images/offers/free-night.jpg" alt="free night">
                        <h2><?php echo Yii::t('site','Terms &amp; Conditions :');?></h2>
                        <ul class="batiqa-bullet">
                        	<li><?php echo Yii::t('site','There will be a drawing at the end of 2014 to determine a winner');?></li>
                           <li><?php echo Yii::t('site','The winner will be randomly selected from the database of Qlub members, and will be notified via email');?></li>
                           <li><?php echo Yii::t('site','If the winner does not claim their prize within a month, then another member will be selected for the drawing');?></li>
                           <!--<li><?php echo Yii::t('site','This offer cannot be transferred, exchanged or used with another offer');?></li>-->
                           <li><?php echo Yii::t('site','The offer is valid for one year from the date of distribution of the prize');?></li>
                           <li><?php echo Yii::t('site','The offer is valid for a one night’s stay at one of the following: Gran Melia Jakarta, Melia Bali, or Banyan Tree Ungasan, Bali');?></li>
                           <li><?php echo Yii::t('site','The voucher must be provided by the guest to the reception at the time of checking');?></li>
                           <li><?php echo Yii::t('site','The chosen hotel’s policy should be reviewed prior to guest arrival');?></li>
                        </ul>
                        <div class="clear"></div>
                     </div>
                  </li>
                  <li id="500-points">
                  	<div class="expand">+</div>
                  	<h2>500 <?php echo Yii::t('site','points upon first reservation through Batiqa.com');?></h2>
                     <div class="content">
                     	<img src="<?php echo Yii::app()->request->baseUrl; ?>/images/offers/500-points.jpg" alt="500 Points">
                        <h2><?php echo Yii::t('site','Terms &amp; Conditions :');?></h2>
                        <ul class="batiqa-bullet">
                        	<li><?php echo Yii::t('site','This points cannot be transferred, exchanged or used with another offer');?></li>
                           <li><?php echo Yii::t('site','Upon a Qlub member’s first reservation made using the <a href="http://www.batiqa.com/">batiqa.com</a> website, 500 points will be credited to the guest’s account who made the booking');?></li>
                           <li><?php echo Yii::t('site','The accrued points can be used only towards the rewards as defined in the Batiqa Qlub terms &amp; conditions');?></li>
                           </ul>
                        <div class="clear"></div>
                     </div>
                  </li>
                  <li id="first-stay-discount">
                  	<div class="expand">+</div>
                  	<h2>50% <?php echo Yii::t('site','discount on the next night after your first stay');?></h2>
                     <div class="content">
                     	<img src="<?php echo Yii::app()->request->baseUrl; ?>/images/offers/first-stay-discount.jpg" alt="First Stay Discount">
                        <h2><?php echo Yii::t('site','Terms &amp; Conditions :');?></h2>
                        <ul class="batiqa-bullet">
                        	<li><?php echo Yii::t('site','This offer cannot be transferred, exchanged or used with another offer');?></li>
                           <li><?php echo Yii::t('site','The discount can be claimed only after a Qlub member completes his/her first stay at any Batiqa location. Note that the guest must already be a Qlub member upon the first stay');?></li>
                           <li><?php echo Yii::t('site','The discount is only available for a purchase made through the <a href="http://www.batiqa.com/">batiqa.com</a> website');?></li>
                           <li><?php echo Yii::t('site','Once the offer is used, there is no cancellation allowed to re-redeem the offer. If the guest chooses to cancel a reservation in which the discount was used, the offer cannot be reclaimed');?></li>
                           <li><?php echo Yii::t('site','The discount can be used only once');?></li>
                           <li><?php echo Yii::t('site','Standard hotel terms &amp; conditions still apply');?></li>
                        </ul>
                        <div class="clear"></div>
                     </div>
                  </li>
               	<!--<li>
                  	<img src="images/discount1.jpg" alt="discount">
                     <h2>15% DISCOUNT FOR <span class="prior">Batiqa <strong>Qlub</strong></span> MEMBERS AT BATIQA LOUNGE</h2>
                     <p>Lorem ipsum dolor sit amet adipisicing uiat quibus veni cus ullore consequias et iumendiate poriam etus serumquibero expernam harum atin con praecum quatur abor arcienditat eum sume voluptiis et doluptatur, eaquis ma nones ut facerit
laboritias voluptaquis restrunt odicius.</p>
                     <p>Valid for stays until June 0th, 2013. Book by April 0th, 2013</p>
                     <a href="#" class="uppercase">Terms & Conditions</a>
                  </li>
                  <li>
                  	<img src="images/discount2.jpg" alt="discount">
                     <h2>ENJOY 15% OFF ON OUR SPA OFFER</h2>
                     <p>Lorem ipsum dolor sit amet adipisicing uiat quibus veni cus ullore consequias et iumendiate poriam etus serumquibero expernam harum atin con praecum quatur abor arcienditat eum sume voluptiis et doluptatur, eaquis ma nones ut facerit
laboritias voluptaquis restrunt odicius.</p>
                     <p>Valid for stays until June 0th, 2013. Book by April 0th, 2013</p>
                     <a href="#" class="uppercase">Terms & Conditions</a>
                  </li>-->
                  <!--<li>
                  	<h2>COMING SOON</h2>
                  	<img src="images/discount3.jpg" alt="discount">
                     <h2>10% DISCOUNT WHEN DINING AT BATIQA RESTAURANT</h2>
                     <p>Lorem ipsum dolor sit amet adipisicing uiat quibus veni cus ullore consequias et iumendiate poriam etus serumquibero expernam harum atin con praecum quatur abor arcienditat eum sume voluptiis et doluptatur, eaquis ma nones ut facerit
laboritias voluptaquis restrunt odicius.</p>
                     <p>Valid for stays until June 0th, 2013. Book by April 0th, 2013</p>
                     <a href="#" class="uppercase">Terms & Conditions</a>
                  </li>-->
               </ul>
            </div>
            <div id="package" class="offers-list">
            	<ul>
               	<!--<li>
                  	<img src="images/package1.jpg" alt="package">
                     <h2>CORPORATE SPECIAL PACKAGE</h2>
                     <p>Enjoy our special corporate offers quiat quibus veni cus ullore consequias et iumendiate poriam etus serumquibero expernam harum atin con praecum quatur abor arcienditat eum sume voluptiis et doluptatur, eaquis ma nones ut facerit laboritias voluptaquis restrunt odicius.</p>
                     <ul>
                     	<li>Savings of 20%.</li>
                        <li>Rates start from USD 00++ per night. Valid for stays until June 0th, 2013. Book by April 0th, 2013.</li>
                     </ul>
                     <a href="#" class="uppercase">Terms & Conditions</a>
                  </li>
                  <li>
                  	<img src="images/package2.jpg" alt="package">
                     <h2>Treat yourself for just a little more</h2>
                     <p>Recharge with the upgraded benefits you deserve and enjoy a 20% discount on prevailing best available rate for an upgrade to the Suite. Stretch out in your Suite, with plenty of room to stretch out and relax.</p>
                     <ul>
                     	<li>Rates start from USD 00++ per night. Valid for stays until June 0th, 2013. Book by April 0th, 2013</li>
                     </ul>
                     <a href="#" class="uppercase">Terms & Conditions</a>
                  </li>-->
                  <li>
                  	<h2><?php echo Yii::t('site','COMING SOON');?></h2>
                  	<!--<img src="images/package3.jpg" alt="package">
                     <h2>Family Package</h2>
                     <p>Bring your family closer to each other. Lore consequias et iumendiate poriam etus serumquibero expernam harum atin con praecum quatur abor arcienditat eum sume voluptiis et doluptatur, eaquis ma nones ut facerit laboritias voluptaquis restrunt odicius.</p>
                     <ul>
                     	<li>Free refill of kids drinking bottle with soft drinks and juices</li>
                        <li>Daily breakfast for two adults and up to two children as well as 20% off Food and Beverage off the kids menu for children</li>
                        <li>Rates start from USD00++ per night for a minimum stay of 3 nights. Valid for stays until April 00th, 2014. Booked by December 00th, 2013</li>
                     </ul>
                     <a href="#" class="uppercase">Terms & Conditions</a>-->
                  </li>
               </ul>
            </div>
         </div>
      </article>
   </div>
</section>
