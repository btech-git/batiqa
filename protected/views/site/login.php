<?php

/* @var $this SiteController */
/* @var $model LoginForm */
/* @var $form CActiveForm  */

//$this->pageTitle=Yii::app()->name . ' - Login';
$this->pageTitle='Batiqa Qlub - Login';
$this->breadcrumbs=array(
	'Login',
);
?>

<?php
/* @var $this SiteController */
$this->pageTitle=Yii::app()->name;
?>
<script>
jQuery(document).ready(function(){ 
		jQuery('.tabs').tabs();
	//jQuery('.tabs').tabs("disable",1);
	/*jQuery('.tabs li.last a').click(function(e){
		e.preventDefault();
		$('#login').show();
		//window.location.href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login";
	});*/
		function onResize() {
			var windowwidth = $(window).width();
			var resizewidth = 0;
			if ( windowwidth <= 1920 )
			{
				resizewidth = ((1920 - windowwidth)/2)*-1;
				$('#banner .slider').css('margin-left',resizewidth);
			}
			else
			{
				$('#banner .slider').css('margin-left','auto');	
			}
		}
	
		function onBefore(){
			$('.slider').attr('data', $(this).attr('data'));
		}
		$('.slider div').each(function (n){
			$(this).attr('data',n);
		});
	
    	jQuery('.slider').cycle({
			fx: 'fade',
			pager: "#nav",
			before: onBefore,
		});
		
		jQuery('.home-slider').cycle({
			fx: 'scrollHorz',			
			prev:   '#prev',
			next:   '#next',
		});
		jQuery('.home-slider').cycle('pause');	
		onResize();
		
	$(window).resize(function() {
	
	$('.slider').cycle('destroy');
	
	$('.slider').each(function() {
      newWidth	= $(this).width();
		$(this).children('div').width(newWidth);
   });
	
	jQuery('.slider').cycle({
			fx: 'fade',
			pager: "#nav",
			startingSlide: $('.slider').attr('data'),
			before: onBefore,
	});
	onResize();
}); 		
}); 
</script>
<script src="<?php echo Yii::app()->request->baseUrl; ?>/js/main.js"></script>
<style>
	
	.container { width:1020px; min-width:1020px;}


	.booking h3 { font-size:17px; margin-bottom:10px}
	.booking .tabs li a { font-family:"Trajan Pro Regular";}
	.booking input[type="submit"], .booking input.button { width:100% !important; margin:10px 0 5px 0; border:none; box-shadow:none;}
	.booking .email-subs .guarantee a{ font-family:"Futura Light"; color:#ffffff; font-size:14px;margin-left:0}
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
	
	
	#content #maincontent.home {padding:0; margin-top:15px}
	.box {border:1px solid #ccc;   background:white; 
	
	}
	/*.box h2 { padding:3px 12px; color:white; font-size:14px}*/
	.box h2 { text-transform:uppercase !important}
	
	#homecontent .icon {height:40px}
	
	.icon { height:29px;}
	
	#homeLeft { float:left; border:0px solid #ccc; width:26%; }
	#homeMain { float:left; border:0px solid #ccc; width:49%; padding:0 40px 0 50px;}
	#homeRight { float:left; border:0px solid #ccc; width:25%}
	
	.box {background:#F6F6F6; padding:0; border:0; margin-bottom:15px;}
	
	.box h2 { margin-bottom:15px; font-size:20px}
	.box p {font-size:16px;}
	#be-batiqa-tabs > ul > li { width:25%;}
	#be-batiqa-tabs ul li a .title { display:none}
	#be-batiqa-tabs > ul li a img { width:100%; height:auto}
	
	.services-widget {  width:269px; background:url(images/elements/batiqa-widget.png) no-repeat center top; background-size:cover;height:297px;}
	.services-widget ul { float:left; margin-top:5px;}
	.services-widget > div { padding:30px 20px 20px;}
	.widget-batiqa h2 { text-transform:uppercase;text-align:left;margin-bottom:15px;}
	.widget-batiqa li { padding-top:3px; color:#444;padding-left:45px; background:url(images/check.png) no-repeat left top;;line-height:14px;margin-bottom:20px; text-transform:uppercase;}
	.widget-batiqa li span { color:#777;font-style:italic;text-transform:none}
	.widget-batiqa li span.prior { font-style:normal;text-transform:uppercase;color:#3075bb}
	.widget-batiqa li span.prior  strong { color:#666}
	
	
	#cornerstone {  border:1px solid #3075bb; background:url(images/elements/cornerstone.jpg) no-repeat top left;}
	#cornerstone li { float:left; width:50%; position:relative; background:rgba(255,255,255,0.2)}
	#cornerstone img { width:100%; display:block; margin:0; padding:0; opacity:0.2;}
	#cornerstone li:hover { background:#fff;  background:rgba(255,255,255,1) ;transition:all ease .5s}
	#cornerstone li:hover img { opacity:1; transition:all ease-out 1s;}
	
	.home-slider { width:100%; position:relative;}
	.home-slider img { width:409px !important; z-index:-1; height:300px !important;}
	.home-slider h2 { font-size:18px !important; text-transform:none !important; margin-bottom:10px; color:#3075bb;}
	.home-slider p { font-size:16px; margin-bottom:10px}
	
	.home-slider .top-content {
		position:absolute; top:0px;
		padding:15px 25px 10px;
		background: rgba(23, 98, 158,0.6);
		width:100%;
		transition:all ease .3s;
		opacity:1;
	}
	#hotel-slider:hover .home-slider .top-content {
		transition:all ease .5s;
		opacity:1;
		top:0;
	}
	.home-slider .top-content table {
		margin:0;	
	}
	.home-slider .content { overflow-y:auto; padding:20px 0 15px}
	.home-slider-nav { padding:0 4px;position:absolute;z-index:99;display:block; top:50%;margin-top:-30px; width:100%;}
	.home-slider-nav > a { border-radius:0 60px 60px 0;background:#ffffff; display:block; width:40px; height:60px; text-indent:-9999px; background:#ffffff url(images/elements/home-slider-nav.png) -5px top;}
	.home-slider-nav > a:hover { background-color:#3075bb;transition:all ease-out .5s}
	#prev { float:left;}
	#next { border-radius:60px 0 0 60px;float:right; background-position:-35px 0;}
	.slider-overlay { pointer-events:none; top:0;position:absolute; width:409px; height:300px;background:url(images/elements/slider-overlay.png) no-repeat left top;background-size:cover; z-index:9}
	.hotel-description { margin:0; height:54px; margin-bottom:10px;}
	.hotel-description td { width:50%; padding:0 !important}
	.hotel-description td.tright { text-align:right;}
	.hotel-description h2 { color:#fdb714; font-size:16px; margin:0;}
	.hotel-description h3 { color:#ffffff; font-size:14px}
	.content a { color:#3075bb; font-size:14px; font-style:italic}
	
	.widget-batiqa h2 { margin-bottom:20px;}
	.widget-batiqa li { font-size: 16px; color:#3075bb;}
	.widget-batiqa li div.prior { color: #3075bb; margin-bottom:2px;}
	.widget-batiqa li div.prior strong { color:#fdb714 !important; font-size:16px !important}
	.widget-batiqa li span { color:#999; display:inline-block; margin-top:5px; font-size:14px; line-height:20px}

	.services-icon { text-align:center; border-top:3px dotted #B8C9DB;padding-top:20px; margin-top:0px; margin-bottom:20	px}
	.services-icon h3 { display:none;font-size:10px; color:#777; text-transform:none; font-weight:normal; margin:0}
	.services-icon li { display:inline-block; margin:0 19px; text-align:center;}
	.services-icon li.first { float:left; margin:0;}
	.services-icon li.last { float:right; margin:0}
	.services-icon li img { margin:0 auto 0px; height:34px;}
	.services-icon .tooltip { display:none;}
	.tooltip h1 { font-size:16px !important; color:#3075bb !important; margin:5px 0 10px; text-align:center; }
	.tooltip p { font-size:14px; line-height:18px }
	.tooltip h1 i { font-style:normal !important;}
	.tooltip img { width:100%; margin-bottom:10px}
	.round-tip { border-radius:8px}
	.img-holder { margin-bottom:10px;}
	.img-holder img { display:block; margin:0 !important; padding:0; float:none;}
	.blue-border { border:1px solid #3075bb;}
	
	.booking .ui-tabs .ui-tabs-nav li.full {
		width:100% !important;
		margin:0 !important;
		pointer-events:none !important;
		cursor:default !important;
	}
	.booking .ui-tabs .ui-tabs-nav li.full:hover a, .booking .ui-tabs .ui-tabs-nav li.full.ui-state-hover a {
		background:#fdb714 !important;
	}
	
	#profile {
		border-color: #3075bb;
		background:#ffffff;
	}
</style>

<section id="features" class="clearfix home">
   <div id="banner" class="home">
   	<div class="slider">
         <div><img src="images/new-banner/banner1.jpg" alt="banner"/></div>
         <div><img src="images/new-banner/banner3.jpg" alt="banner"/></div>
         <div><img src="images/new-banner/banner4.jpg" alt="banner"/></div>
         <div><img src="images/new-banner/banner5.jpg" alt="banner"/></div>
      </div>
   	<div id="book-wrap">
      	<div class="container">
      		<div id="nav"></div>    
      			<div class="booking">
         			<h3 class="prior"><span class="prior">Seriously Enjoyable</span></h3>
                  <div class="tabs">
                     <?php if(Yii::app()->user->isGuest) { ?>
                     <ul>
                        <li><a href="#booknow"><?php echo Yii::t('site','Register');?></a></li>
                        <li class="last"><a href="#login"><?php echo Yii::t('site','Login');?></a></li>
                     </ul>        
                     <div id="booknow">
                        <?php include 'subscribe-form.php';?>
                        <?php //include 'booking-form.php';?>
                     </div>
                     <div id="login">                        
                     	<?php echo CHtml::beginForm(); ?>	
                        <?php echo CHtml::errorSummary($model); ?>
                        <table>
                              <tr>
                                 <td colspan="6"><?php echo CHtml::activeTextField($model, 'username', array('placeholder'=>Yii::t('site','Email Address'))); ?></td>
                              </tr>
                              <tr>
                                 <td colspan="6"><?php echo CHtml::activePasswordField($model, 'password', array('placeholder'=>Yii::t('site','Your PIN'))); ?>
                                 <div class="lost_pin"><?php echo CHtml::link(Yii::t('site','Lost your PIN?'), array('/member/recovery')); ?></div></td>
                              </tr>
                              <tr>
                                 <td width="34%" colspan="2"><?php echo CHtml::submitButton('Login'); ?></td>
                                 <td colspan="4">
                                    <div class="guarantee">Want to be a Batiqa member?<br>
                                       <a class="no-fee" href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=member/registration">Click here for more information</a>
                                    </div>                     	
                              </tr>
                           </table>
                        <?php echo CHtml::endForm(); ?>
                     <?php } else { ?>		
                        <ul>
                           <li class="full"><a href="#profile"><?php echo Yii::t('site','My Profile');?></a></li>
                        </ul>  
                        <style>
									#profile {
										padding:5px 10px !important;
										border-color:#3075bb;
										border-width:3px 1px 1px;
										border-style:solid;
										box-shadow:0 0 4px 2px #cacaca inset;
									}
									#profile table {
										margin:5px 0 !important;
									}
									#profile .button {
										margin-top:10px;
									}
									#profile td {
										color: #3075bb;
										font-size:13px;
										padding:2px;
									}
									#profile .button.blue {
									}
                        </style>
                        <div id="profile">
                           <table>
                              <tr>
                                 <td width="35%"><?php echo Yii::t('site','Name');?></td>
                                 <td width="5">:</td>
                                 <td width="60%"><?php echo CHtml::encode(CHtml::value($member, 'name')); ?></td>
                              </tr>
                              <tr>
                                 <td>Level</td>
                                 <td>:</td>
                                 <td><?php echo  CHtml::encode(CHtml::value($member, 'membership')); ?></td>
                              </tr>
                              <tr>
                                 <td>Total <?php echo Yii::t('site','Points');?></td>
                                 <td>:</td>
                                 <td><?php echo CHtml::encode(CHtml::value($member, 'points')); ?></td>
                              </tr>
                              <tr>
                                 <td><?php echo Yii::t('site','Member Since');?></td>
                                 <td>:</td>
                                 <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($member, 'create_at')))); ?></td>
                              </tr>
                              <tr>
                                 <td colspan="3">
									 <?php echo CHtml::link(Yii::t('site','View My Profile'), array('/member/profile/', 'id' => CHtml::value($member, 'id')), array('class' => 'button blue')); ?>
								 </tr>
                           </table>                     
                        </div>  
                        <?php }?>
                     </div>       
                     <?php if(!Yii::app()->user->isGuest) { ?>
                        <script>
                           //$('.tabs li.last a').hide();
                           //$('.tabs li.last a').at('disabled', true);
                           $('.tabs').tabs({disabled: [1]});
                           $('.tabs li.last').addClass('disabled');
                        </script>					
                     <?php 
                    // $_SESSION['favcolor'] = 'green';
                    // $_SESSION['uemail'] = Yii::app()->user->name;
                    // $_SESSION['ufname'] = Yii::app()->user->first_name." ".Yii::app()->user->last_name;
                     } ?>				
             	</div>
         	</div>
      	</div>
   	</div>
   </div>   
   <div class="clear"></div>
</section>

<section id="content"> 	
	<div id="maincontent" class="container home" style="position:relative; overflow:visible">
 		
		
		<div id="homeLeft">

			<!--<div class="box">
         	<ul>
            	<li>Sign up to get a free night at your choice of: Banyan Tree Ungasan, Melia Bali or Gran Melia Jakarta</li>
            	<li>Get 500 points upon your first reservation</li>
            	<li>50% discount after your first stay</li>
            </ul>
         </div>-->
         
         <style>
				.box.offer {
					margin-bottom:15px;
					font-size:12px;
					position:relative;
					height:90px;
					background:#3075bb;
					display:block;
					/*box-shadow:5px 5px 5px #e3e3e3 inset;
					border-radius:4px 0 0 0;*/
				}
				.box.offer:hover {
					background:#0C4470;
					transition:all ease 1s;
				}
				.box.offer.last {
					margin:0;
				}
				.box.offer .img {
					width:90px;
					height:90px;
					float:left;
					margin-right:10px;
				}
				.box.offer .img img {
					height:100%; width:100%;
				}
				.box.offer span{
					display:block;	
					float:left;
					width:125px;
					margin:10px 0 0;
					color:#ffffff;
					font-size:12px;
				}
			</style>
        
            <?php /*?><a class="box offer" href="index.php?r=site/offers">
            	<div class="img">
               <img src="<?php echo Yii::app()->request->baseUrl; ?>/images/offer1.png" alt="Offers image">
               </div>
               <!--<span>Sign up to get a free night at your choice of: Banyan Tree Ungasan, Melia Bali or Gran Melia Jakarta</span>-->
               <span>Free night at Banyan Tree, Melia or Gran Melia</span>
            </a>
            
            <a class="box offer even" href="index.php?r=site/offers">
            	<div class="img">
               <img src="<?php echo Yii::app()->request->baseUrl; ?>/images/offer2.png" alt="Offers image">
               </div>
              	<!-- <span>Get 500 points upon your first reservation</span>-->
              	<span>500 points upon first reservation through Batiqa.com.</span>
            </a>
            
            <a class="box offer last" href="index.php?r=site/offers">
            	<div class="img">
               <img src="<?php echo Yii::app()->request->baseUrl; ?>/images/offer1.png" alt="Offers image">
               </div>
               <!--<span>50% discount after your first stay</span>-->
               <span>50% discount on the next night after your first stay</span>
            </a><?php */?>
            
            <style>
					.poster {
						display:block;
						border:1px solid #e3e3e3;
						box-shadow:0 0 8px 4px #efefef;
						text-align:center;
						padding:10px 0 5px;
						background:#7AAED6;
						background:-webkit-gradient(linear, 0% 0%, 0% 75%, from(#BBD6EB), to(#7AAED6));
						background:-moz-linear-gradient(0% 50% 90deg,#7AAED6, #BBD6EB);
						margin-bottom:0px;
					}
					.poster ul {
						width:80%;
						margin:0px auto 0;
					}
					.poster img {
						margin:0px auto 0;
						float:none;
					}
					.poster li {
						list-style-image:url(<?php echo Yii::app()->request->baseUrl; ?>/images/icons/batiqa-bullet.png);
						display: list-item;
						text-align:left;
						width:90%;
						margin:0 auto 3px;
						font-size:12px;
					}
					.poster li a {
						color: #efefef;
						vertical-align:top;
						line-height:11px;
					}
					.poster h2 {
						color:#17629E;
						font-size:20px;
						line-height:1;
						margin:0px 0 3px;
						text-align:center;
						text-transform:uppercase;
						font-family:"Times New Roman", Times, serif;
					}
					.poster h2 span {
						font-size:14px;
						font-family:"Times New Roman", Times, serif;
					}
					.poster li a:hover {
						color:#ffffff;
					}
				</style>
            
            <div class="poster offers">
            	<h2><?php echo Yii::t('site','WIN');?><br><span><?php echo Yii::t('site','a Free Night At');?></span></h2>
            	<a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/offers#free-night"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/free-night-hotel.png" alt="Offers"></a>
               <ul>
               	<li><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/offers"><?php echo Yii::t('site','Free Stay at Gran Melia Hotel, Melia Bali Villas & Spa Resort and Banyan Tree Ungasan Bali');?></a></li>                  
               </ul>
            </div>
            
            <div class="poster offers">
            	<ul>
               	<li><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/offers#500-points">500 <?php echo Yii::t('site','points upon first reservation through Batiqa.com');?></a></li>
               </ul>
            </div>
         
         	<div class="poster offers">
            	<ul>               	
                  <li><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/offers#first-stay-discount">50% <?php echo Yii::t('site','discount on the next night after your first stay');?></a></li>
               </ul>
            </div>
        
         
			<!--<div class="box">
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
			</div>-->
			
         <!--<div class="box" style="border:2px solid #3075bb; height:75px; padding:20px; text-align:center;">
         	<h2>Your Banner</h2>
         </div>-->
			<!--<div class="box">
				<h2>Offers</h2>

				<div class="img-holder blue-border">
            	<img src="<?php echo Yii::app()->request->baseUrl; ?>/images/offers.jpg" alt="offers">
            </div>
				<p>
				
				<a style="color:#3075bb" href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/registration">Sign Up Now</a> and you will be enrolled in a lucky draw to win a free at one of Gran Melia, Melia Bali or Banyan Tree Ungasan.<br>
<a style="color:#3075bb" href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/offers">Learn how here ></a>
 
				</p>
            
			</div>-->		
		</div>
		
		<div id="homeMain">
			<div class="box">
 				<!--<h2>Batiqa Hotels</h2>-->
            
            <div id="hotel-slider" style="position:relative;">
            	<div class="slider-overlay"></div>
               <ul class="home-slider">               	
                  <li>
                  	<div class="top-content">
                        <table class="hotel-description">
                           <tr>
                              <td class="hotel-name" width="50%"><h2>Batiqa Karawang</h2></td>
                              <td class="tright"><h3><?php echo Yii::t('site','Rates starting from');?></h3></td>
                           </tr>
                           <tr>
                              <td class="hotel-opening"><h3><?php echo Yii::t('site','Opening January 2014');?></h3></td>
                              <td class="hotel-price tright"><h2>IDR 510.000++</h2></td>
                           </tr>
                        </table>
                     </div>
                     <img src="<?php echo Yii::app()->request->baseUrl; ?>/images/hotels/karawang-hotel2.jpg">
                  	<!--<div class="content">
                     
                     <p>Take advantage of many special offers, events and opportunities that are sure to help you stay relaxed, satisfied and looking forward to more.</p>
                     <a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Enjoy our special offers for Registered <span class="prior blue">Batiqa<strong>Qlub</strong></span> Member</a>
                     <div class="clear"></div>
                     </div>-->
                  </li>
                  <li>
                  	<div class="top-content">
                     	<table class="hotel-description">
                           <tr>
                              <td class="hotel-name" width="50%"><h2>Batiqa Palembang</h2></td>
                              <td class="tright"><h3>&nbsp;</h3></td>
                           </tr>
                           <tr>
                              <td class="hotel-opening"><h3><?php echo Yii::t('site','Opening Soon');?> !</h3></td>
                              <td class="hotel-price tright"><h2>&nbsp;</h2></td>
                           </tr>
                        </table>        
                     </div>
                     <img src="<?php echo Yii::app()->request->baseUrl; ?>/images/hotels/palembang-hotel2.jpg">
                  	<!--<div class="content">                                  
                     <p>Enjoy a much deserved getaway at Batiqa and be on your way to a memorable stay at Batiqa! Enjoy free Internet for all room packages!</p>
                     <a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Enjoy our special offers for Registered <span class="prior blue">Batiqa<strong>Qlub</strong></span> Member</a>
                     <div class="clear"></div>
                     </div>-->
                  </li>
                  <li>
                  	<div class="top-content">
                     	<table class="hotel-description">
                           <tr>
                              <td class="hotel-name" width="50%"><h2>Batiqa Pekanbaru</h2></td>
                              <td class="tright"><h3>&nbsp;</h3></td>
                           </tr>
                           <tr>
                              <td class="hotel-opening"><h3><?php echo Yii::t('site','Opening Soon');?> !</h3></td>
                              <td class="hotel-price tright"><h2>&nbsp;</h2></td>
                           </tr>
                        </table>
                     </div>
                     <img src="<?php echo Yii::app()->request->baseUrl; ?>/images/hotels/pekanbaru-hotel2.jpg">                  	
                  	<!--<div class="content">                     
                     <p>Come and take advantage of our opening specials… Includes lodging in pool view rooms for two adults and two children under 12 years of age sharing room with adults.</p>
                     <a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Enjoy our special offers for Registered <span class="prior blue">Batiqa<strong>Qlub</strong></span> Member</a>
                     <div class="clear"></div>
                     </div>-->
                  </li>
                  <li>
                  	<div class="top-content">
                     	<table class="hotel-description">
                           <tr>
                              <td class="hotel-name" width="50%"><h2>Batiqa Jababeka</h2></td>
                              <td class="tright"><h3>&nbsp;</h3></td>
                           </tr>
                           <tr>
                              <td class="hotel-opening"><h3><?php echo Yii::t('site','Opening Soon');?> !</h3></td>
                              <td class="hotel-price tright"><h2>&nbsp;</h2></td>
                           </tr>
                        </table>
                     </div>
                  	<img src="<?php echo Yii::app()->request->baseUrl; ?>/images/hotels/jababeka-hotel2.jpg">                  	
                  	<!--<div class="content">                     
                     <p>Check out the current promotions and special offers on our Grand Opening to help make your stay with Batiqa even more affordable!</p>
                     <a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Enjoy our special offers for Registered <span class="prior blue">Batiqa<strong>Qlub</strong></span> Member</a>
                     <div class="clear"></div>
                     </div>-->
                  </li>
                  <li>
                  	<div class="top-content">
                     	<table class="hotel-description">
                           <tr>
                              <td class="hotel-name" width="50%"><h2>Batiqa Casablanca</h2></td>
                              <td class="tright"><h3>&nbsp;</h3></td>
                           </tr>
                           <tr>
                              <td class="hotel-opening"><h3><?php echo Yii::t('site','Opening Soon');?> !</h3></td>
                              <td class="hotel-price tright"><h2>&nbsp;</h2></td>
                           </tr>
                        </table>
                     </div>
                     <img src="<?php echo Yii::app()->request->baseUrl; ?>/images/hotels/casablanca-hotel2.jpg">                  	
                  	<!--<div class="content">                     
                     <p>Save up to 20% off our Best Available Rate when you book in advance on our website. You also can earn Reward Points for a Batiqa Qlub member</p>
                     <a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Enjoy our special offers for Registered <span class="prior blue">Batiqa<strong>Qlub</strong></span> Member</a>
                     <div class="clear"></div>
                     </div>-->
                  </li>        
               </ul>
               
               <nav class="home-slider-nav">
                  <a href="#" id="prev">Prev</a> 
                  <a href="#" id="next">Next</a>
               </nav>
              
            </div>
			</div>
		
		
		
		</div>
			
		<div id="homeRight">

			<!--<div class="box">
				<h2>Batiqa Qlub</h2>
				
				<p>
				Not a member yet? Sign up now and start receiving bonus points. 
				</p>				
            <p><img src="images/batiqa-card.png"></p>
            <p><span class="prior blue">BATIQA<strong>QLUB</strong></span> allows guests to begin receiving rewards after just one stay, such as discounts, points, priority bookings and other exclusive perks.</p>
            <p style="font-size:14px;"><a style="color:#3075bb;" href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">Click for more information ></a></p>
			</div>-->

			<div class="box">
				<div class="widget-batiqa">
         	<div>
              	<h2>Why Batiqa.com?</h2>
               <!--
               <p>
					Not a member yet? Sign up now and start receiving bonus points. 
					</p>	-->
               <ul>
                  <li><?php echo Yii::t('site','Best Rates Guarantee!');?><br><span><?php echo Yii::t('site','Batiqa.com offers the cheapest online rates for all Batiqa Hotels, GUARANTEED!');?></span></li>
                  <li><div class="prior">Batiqa<strong>Qlub</strong></div><span style="font-size:16px; font-style:normal; margin-top:2px; margin-bottom:3px; color:#777;"><?php echo Yii::t('site','Exclusive Priveleges');?></span></strong><br><span><?php echo Yii::t('site','Access exclusive privileges, receive discounts and earn additional points when booking through Batiqa.com.');?></span></li>
               </ul>
            </div>
         </div>

			</div>		
		
		</div>
		
		<div class="clear"></div>
		      
		<div class="box services-icon"  >
      	<ul>
         	<li class="first">
            	<img src="images/icons/home-bed.png" id="iconBed" class="icon" alt="Bed">
               <h3><?php echo Yii::t('site','5-star Dream Bed')?></h3>
               <div class="tooltip">
               	<h1><?php echo Yii::t('site','5-star Dream Bed')?></h1>
                  <img src="images/icons/facilities/bed.png">
                  <p><?php echo Yii::t('site','5-star Dream Bed and pillow with quality linen')?></p>
               </div>
            </li>        
            <li>
            	<img src="images/icons/home-breakfast.png" id="iconBreakfast" class="icon" alt="Breakfast">
               <h3><?php echo Yii::t('site','Breakfast')?></h3>
               <div class="tooltip">
               	<h1><?php echo Yii::t('site','Breakfast')?></h1>
                  <img src="images/icons/facilities/breakfast.png">
                  <p><?php echo Yii::t('site','Complimentary breakfast for 2 people per night')?></p>
               </div>
            </li>
            <li>
            	<img src="images/icons/home-reception.png" class="icon" alt="Reception">
               <h3><?php echo Yii::t('site','Reception')?></h3>
               <div class="tooltip">
               	<h1><?php echo Yii::t('site','Reception')?></h1>
                  <img src="images/icons/facilities/reception.png">
                  <p><?php echo Yii::t('site','24-hour reception and security')?></p>
               </div>
            </li>
            <li>
            	<img src="images/icons/home-dinning.png" class="icon" alt="Dining">
               <h3><?php echo Yii::t('site','Dining')?></h3>
               <div class="tooltip">
               	<h1><?php echo Yii::t('site','Dining')?></h1>
                  <img src="images/icons/facilities/dining.png">
                  <p><?php echo Yii::t('site','Local and International Menus')?></p>
               </div>
            </li> 
            <li>
            	<img src="images/icons/home-business-center.png" class="icon" alt="Computer Kiosk">
               <h3><?php echo Yii::t('site','Computer Kiosks')?></h3>
               <div class="tooltip">
               	<h1><?php echo Yii::t('site','Computer Kiosks')?></h1>
                  <img src="images/icons/facilities/computer-kiosk.png">
                  <p><?php echo Yii::t('site','Internet and business services')?></p>
               </div>
            </li>
            <li>
            	<img src="images/icons/home-meeting-room.png" class="icon" alt="Meeting Room">
               <h3><?php echo Yii::t('site','Equity Meeting Rooms')?></h3>
               <div class="tooltip">
               	<h1><?php echo Yii::t('site','Equity Meeting Rooms')?></h1>
                  <img src="images/icons/facilities/meeting.png">
                  <p><?php echo Yii::t('site','Modular meeting rooms with flexible seating arrangements')?></p>
               </div>
            </li>
            
            <!--<li>
            	<img src="images/icons/worksmart.png" class="icon" alt="Worksmart">
               <h3><?php echo Yii::t('site','Equity Meeting Rooms')?></h3>
               <div class="tooltip">
               	<h1><?php echo Yii::t('site','Equity Meeting Rooms')?></h1>
                  <img src="images/icons/facilities/worksmart2.png">
                  <p><?php echo Yii::t('site','Collaborative workspace which promotes creativity, fun and innovation')?></p>
               </div>
            </li>-->
            <li>
            	<img src="images/icons/grab-n-go.png" class="icon" alt="Grab N Go">
               <h3>Grab-n-Go snacks</h3>
               <div class="tooltip">
               	<h1>Grab-n-Go snacks</h1>
                  <img src="images/icons/facilities/grab-n-go.png">
                  <p><?php echo Yii::t('site','Pre-packaged food items for those on the run')?></p>
               </div>
            </li>
            <li>
            	<img src="images/icons/vending-machine.png" class="icon" alt="Vending Machine">
               <h3>Vending Machine</h3>
               <div class="tooltip">
               	<h1>Vending Machine</h1>
                  <img src="images/icons/facilities/vending-machine.png">
                  <p><?php echo Yii::t('site','Provides all-time favorite snacks and beverages')?></p>
               </div>
            </li>
            <li>
            	<img src="images/icons/lounge.png" class="icon" alt="Lounge">
               <h3><?php echo Yii::t('site','Lounge')?></h3>
               <div class="tooltip">
               	<h1><?php echo Yii::t('site','Lounge')?></h1>
                  <img src="images/icons/facilities/lounge.png">
                  <p><?php echo Yii::t('site','24-hour lounge is designed for optimal working, socializing and relaxing')?></p>
               </div>
            </li>           
            
            <li>
            	<img src="images/icons/home-conneqt-gaming.png" class="icon" alt="Gaming Corner">
               <h3><?php echo Yii::t('site','Conneqt Gaming')?></h3>
               <div class="tooltip">
               	<h1><?php echo Yii::t('site','Conneqt Gaming')?></h1>
                  <img src="images/icons/facilities/conneqt.png">
                  <p><?php echo Yii::t('site','Play your favorite games in the Conneqt Lounge')?></p>
               </div>
            </li>
            <li>
            	<img src="images/icons/home-aquo.png" class="icon" height="30" alt="Aquo Bed">
              	<h3><?php echo Yii::t('site','Aquo Bathroom Amenities')?></h3>
               <div class="tooltip">
               	<h1><?php echo Yii::t('site','Aquo Bathroom Amenities')?></h1>
                  <img src="images/icons/facilities/aquo.png">
                  <p><?php echo Yii::t('site','Keep you refreshed everyday')?>.</p>
               </div>
            </li>
            <li class="last">
            	<img src="images/icons/home-wifi.png" class="icon" alt="WiFi">
               <h3><?php echo Yii::t('site','Wifi')?></h3>
               <div class="tooltip">
               	<h1><?php echo Yii::t('site','Wifi')?></h1>
                  <p><?php echo Yii::t('site','Free wifi throughout hotel')?></p>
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