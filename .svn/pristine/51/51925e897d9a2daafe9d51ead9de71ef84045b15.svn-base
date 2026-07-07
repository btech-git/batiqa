<?php
	$this->pageTitle=Yii::t('site','Location').' :: ' . Yii::app()->name;
?>

<script>
jQuery(document).ready(function(){ 	
	var curr_lang;
	if(getLang()=="")
	{
		curr_lang = "en";
	}else {
		curr_lang = getLang();
	}

	//jQuery('#tabs').tabs();	
	jQuery('.tabs').tabs();
	jQuery('.filter .header .arrow').toggle(function(){
		jQuery(this).parent().parent().children('.content').slideUp();
		jQuery(this).css({'border-color':'transparent transparent transparent #fdb714','position':'relative','right':'-4px','margin-top':'4px'});
	}, function(){
		jQuery(this).parent().parent().children('.content').slideDown();
		jQuery(this).css({'border-color':'#fdb714 transparent transparent','position':'static','right':'auto','margin-top':'8px'});
	});
	//jQuery('#slider').nivoSlider({
		//directionNav:false
	//});
	
	jQuery('#gmap-btn').click( function(e) {
    	google.maps.event.trigger(mapCanvas, 'resize');
		mapCanvas.fitBounds(bounds);	
  	});
	jQuery('.map').maphilight();
	//initialize();
	hotel_available();
	
	createmap(1,$.ajax({
		type:"GET",
		url:"process/getSession.php",
		async:false
	}).responseText,1,1,$('.showhotel').val(), curr_lang);
	$('.filter input[type=radio]').click( function(){
		//search($(this).attr('id'));
		var checked = $(this).is(":checked");
		if(!checked){
			createmap(1,1,1,$('.sortby').val(),$('.showhotel').val(), curr_lang);
			$('.filter input[type=radio]').attr('checked',false);			
		}
		else{
			createmap(1,$(this).attr('id'),1,$('.sortby').val(),$('.showhotel').val(), curr_lang);
			$('.filter input[type=radio]').attr('checked',false);
			$(this).attr('checked',true);
		}	
	});
	$('#hname_submit').click( function(){
		createmap(1,$(this).siblings('#hname').val(),1,$('.sortby').val(),$('.showhotel').val(), curr_lang);
		
		$('.filter input[type=radio]').attr('checked',false);
	});
	$('.sortby').change(function(){
		$('.sortby').val($(this).val());	
		createmap(1,$('.filter.area input[type=radio]:checked').map(function(i,el){return el.id;}).get(),1,$(this).val(),$('.showhotel').val(), curr_lang);				
	});
	$('.showhotel').change(function(){
		$('.showhotel').val($(this).val());
		createmap(1,$('.filter.area input[type=radio]:checked').map(function(i,el){return el.id;}).get(),1,$('.sortby').val(),$(this).val(), curr_lang);		
	})	
}); 
function hotel_available(){
	$.ajax({
		type: "GET",  
		url: "process/update.php", 
		success: function(data) {  
			var sc = $.parseJSON(data);
			for (i in sc){
				var s = sc[i];				
				$('li.all span').html('('+s.All+')');
				$('li.java span').html('('+s.Java+')');
				$('li.bali span').html('('+s.Bali+')');
				$('li.sumatera span').html('('+s.Sumatera+')');
				$('li.kalimantan span').html('('+s.Kalimantan+')');
				$('li.sulawesi span').html('('+s.Sulawesi+')');
				$('li.papua span').html('('+s.Papua+')');
			}
		}
	});
}
function getLang() {
    name = name.replace(/[\[]/, "\\\[").replace(/[\]]/, "\\\]");
    var regex = new RegExp("[\\?&]" + "language" + "=([^&#]*)"),
        results = regex.exec(location.search);
    return results == null ? "" : decodeURIComponent(results[1].replace(/\+/g, " "));
}
</script>
<style>
	.infobox{ box-shadow:5px 5px 5px #ccc; padding:20px;border-radius:10px;border: 1px solid #fdb714; background:rgba(48, 117, 187, 0.9);font-size:14px;color:#666;}
	.infobox p { color:#efefef}
	.search-result { position:relative; display:none}
</style>
<section id="features">
   <div id="banner" class="container">	
   	<div class="banner-overlay-internal"></div>
   	<img src="images/banners/location-banner.jpg" alt="banner">
      <div class="booking internal2 loc" style="display:none;">    
        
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
   <div id="maincontent" class="container">  
   <h1 class="yellow"><?php echo Yii::t('site','Location');?></h1> 	
  		<div class="left one-third sidebar" style="width:28%">
      	<div class="filter form_default">
         	<div class="header">
            	<div class="arrow right"></div>
            	<h2 style="display:inline"><?php echo Yii::t('site','Filter Your Results');?></h2>               
            </div>
            <div class="content inline">
            	<label><?php echo Yii::t('site','Hotel name contains');?></label>
               <input type="text" id="hname" class=""><input type="submit" id="hname_submit" value="GO">
            </div>
         </div> 
         <div class="filter form_default area">
         	<div class="header">
            	<div class="arrow right"></div>
            	<h2 style="display:inline"><?php echo Yii::t('site','Hotel Area');?></h2>
               
            </div>
            <div class="content">
            	<ul>           
                	<li class="all"><input type="radio" id="cb0" <?php if(isset($_SESSION['page_location']))if($_SESSION['page_location']=="location") echo "checked";?>><label for="cb0"><?php echo Yii::t('site','All Area');?></label><span class="right">(0)</span></li>
						<li class="java"><input type="radio" id="cb1" <?php if(isset($_SESSION['page_location']))if($_SESSION['page_location']=="java") echo "checked";?>><label for="cb1"><?php echo Yii::t('site','Java');?></label><span class="right">(0)</span></li>
						<!--<li class="bali"><input type="radio" id="cb2" <?php if(isset($_SESSION['page'])) if($_SESSION['page']=="bali") echo "checked";?>><label for="cb2">Bali</label><span class="right">(2)</span></li>-->
						<li class="sumatera"><input type="radio" id="cb3" <?php if(isset($_SESSION['page_location']))if($_SESSION['page_location']=="sumatera") echo "checked";?>><label for="cb3">Sumatera</label><span class="right">(0)</span></li>
						<!--<li class="kalimantan"><input type="radio" id="cb4" <?php if(isset($_SESSION['page'])) if($_SESSION['page']=="kalimantan") echo "checked";?>><label for="cb4">Casablanca</label><span class="right">(1)</span></li>
						<li class="sulawesi"><input type="radio" id="cb5" <?php if(isset($_SESSION['page'])) if($_SESSION['page']=="sulawesi") echo "checked";?>><label for="cb5">Jababeka</label><span class="right">(1)</span></li>
						<li class="papua"><input type="radio" id="cb6" <?php if(isset($_SESSION['page'])) if($_SESSION['page']=="papua") echo "checked";?>><label for="cb6">Papua</label><span class="right">(1)</span></li>-->
               </ul>             
            </div>
         </div>    
         <div class="filter form_default" style="display:none">
         	<div class="header">
            	<h2>Hotel Facilities</h2>
               <div class="arrow right"></div>
            </div>
            <div class="content">
            	<ul>
            		<li><input type="radio" id="hf1"><label for="hf1">Swimming Pool</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf2"><label for="hf2">Internet</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf3"><label for="hf3">Gym/Fitness</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf4"><label for="hf4">Spa/Sauna</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf5"><label for="hf5">Business Facilities</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf6"><label for="hf6">Family/Child Friendly</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf7"><label for="hf7">Restaurant</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf8"><label for="hf8">Non Smoking Rooms</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf9"><label for="hf9">Smoking Area</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf10"><label for="hf10">Airport Transfer</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf11"><label for="hf11">Pets Allowed</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf12"><label for="hf12">Disable Facilities</label><span class="right">(0)</span></li>
                  <li><input type="radio" id="hf13"><label for="hf13">Golf Course (On Site)</label><span class="right">(0)</span></li>   
               </ul>             
            </div>
         </div>     	
      </div>
      <div class="two-third right" style="width:72%">
      	<div id="list-tab" class="tabs">
         	<ul>
            	<li><a href="#list"><?php echo Yii::t('site','List');?></a></li>
               <li><a id="gmap-btn" href="#maps"><?php echo Yii::t('site','Map');?></a></li>
            </ul>
            <div id="list" class="data-list">   	
            	<div class="search-nav form_default">
               	<div class="sort">
                  	<label><?php echo Yii::t('site','Sort by');?></label><select class="sortby"><option value="1" selected>Default</option><option value="2"><?php echo Yii::t('site','Hotel Name');?></option><option value="3"><?php echo Yii::t('site','Price');?></option></select>
<span style="display:inline-block; width:25px"></span><label><?php echo Yii::t('site','Show');?></label><select class="showhotel"><option value="5">5 <?php echo Yii::t('site','Hotels');?></option><option value="10" selected>10 <?php echo Yii::t('site','Hotels');?></option><option value="15">15 <?php echo Yii::t('site','Hotels');?></option><option value="20">20 <?php echo Yii::t('site','Hotels');?></option></select>
                  </div>
                  <div class="search-result"><span></span> <?php echo Yii::t('site','Hotels match all of your search criteria');?>.</div>
               </div>               
               <div class="results"> 
               </div>
               
            </div>          
            <div id="maps" class="data-list">            	
            	<div id="gmaps" class="gmaps" style="width:734px; height:420px; display:block !important;"></div>               
            	<div class="search-nav form_default">
               	<div class="sort">
                  	<label><?php echo Yii::t('site','Sort by');?></label><select class="sortby"><option value="1" selected>Default</option><option value="2"><?php echo Yii::t('site','Hotel Name');?></option><option value="3"><?php echo Yii::t('site','Price');?></option></select><span style="display:inline-block; width:25px"></span><label><?php echo Yii::t('site','Show');?></label><select class="showhotel"><option value="5">5 <?php echo Yii::t('site','Hotels');?></option><option value="10" selected>10 <?php echo Yii::t('site','Hotels');?></option><option value="15">15 <?php echo Yii::t('site','Hotels');?></option><option value="20">20 <?php echo Yii::t('site','Hotels');?></option></select>
                  </div>
                  <div class="search-result"><span>13</span> <?php echo Yii::t('site','Hotels match all of your search criteria');?>.</div>
               </div>               
               <div class="results">              
               </div>
            </div>
         </div>      	
      </div>  
   </div>
