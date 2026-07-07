<?php
	$this->pageTitle=Yii::t('site','About Us').' :: ' . Yii::app()->name;
?>

<section id="features">
   <div id="banner" class="container">	
   	<div class="banner-overlay-internal"></div>
   	<img src="images/banners/about-us.jpg" alt="banner">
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
	#meaning { padding:15px; background:#3075bb; margin-bottom:25px;}
	#meaning h2 { text-align:center; text-transform:uppercase; color:#fff; margin-bottom:10px;}
	#meaning h2 .prior { color:#fff; font-weight:normal; font-size:24px;}
	#meaning p { color:#fff; text-align:center; font-style:italic}
	#meaning h3 { color:#fff; text-align:center; font-size:20px; text-transform:uppercase; margin:15px 0 5px;}
</style>

<section id="content">   
   <div id="maincontent" class="container" style="padding-bottom:30px;">
   	<article>
      	<h1><?php echo Yii::t('site','About Us');?></h1>
         <div id="meaning">
         	<h2><?php echo Yii::t('site','The Meaning of');?> <span class="prior">Batiqa</span></h2>
            <p><?php echo Yii::t('site','The name is derived from the combined words of Batik and grade A "Q"uality.');?></p>
            <h3 class="prior"><?php echo Yii::t('site','Batiqa Represents Quintessential Asian hospitality.');?></h3>
         </div>
         <h1><?php echo Yii::t('site','Who We Are');?></h1>
         <p><?php echo Yii::t('site','PT Surya Semesta Internusa Tbk (SSIA) was established in June 15, 1971. In March 1997, the company placed its shares in Bursa Efek Indonesia. As a real estate developer for the past 41 years, SSIA has metamorphosed into a public company with three main divisions: property, construction, and hotels. To maintain focus, the budget hotel management division was entrusted to PT Surya Internusa Hotels (SIH).');?></p>
         <p><?php echo Yii::t('site','SIH’s vision is to become the largest, most trusted and respected hospitality management company in Southeast Asia. The company’s mission is to provide a quality product and superior service through the commitment and excellence of its people in creating optimal value for the stakeholders.');?></p>
         <p><?php echo Yii::t('site','This plan will be fulfilled by launching BATIQA Hotels, the next generation of business traveler hotels.');?></p>
      </article>
   </div>
</section>
