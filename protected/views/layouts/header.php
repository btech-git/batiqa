<header id="header">	
<?php /*foreach (Yii::app()->UrlManager->listLanguage() as $language => $languageUrl) {
    echo '<ul>';
    if (Yii::app()->language==$language) {
        echo '<li>'.$language.'</li>';
    } else {
        echo '<li>'.CHtml::link($language,$languageUrl).'</li>';
    }
    echo '</ul>';
	 */
$current_lang = Yii::app()->getLanguage();
$blog_url = "*";
$media_url = "*";
if($current_lang=="id"){
$blog_url .= "/id";
$media_url = "blog/id/news-media";
} ?>
	<!--<div id="topmenu" class="">   
   	<ul class="container">
      	<li><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php">Home</a></li>
         <li class="no-link"><a href="#">Customer Service</a></li>  
         <li><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/contact">Contact Us</a></li>           
         <!--<li class="right signin">
         	<a href="#" id="login">Login / Sign Up</a>
            <div class="booking flylogin">
               <form method="post" action="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login">	
			         
							<table>
                     <tr>
                        <td colspan="2"><input type="text" id="UserLogin_username" name="UserLogin[username]" placeholder="Email"></td>
                     </tr>
                     <tr>
                        <td colspan="2"><input type="password" id="UserLogin_password" name="UserLogin[password]" placeholder="PIN Number"></td>
                     </tr>
                     <tr>
                        <td><input type="submit" value="Login" name="step2" class="button"></td>
                        <td>&nbsp;</td>
                     </tr>
                     <tr>
                        <td colspan="2">
                           <div class="guarantee">Want to be a Batiqa member?<br>
                              <a class="no-fee" href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/registration">Click here for more information</a>
                           </div>                     	
                        </td>
                     </tr>
                  </table>
               </form>
            </div>
         </li>   
         <li class="right lang hide"><a href="#"><?php if(isset($_SESSION['lang'])) if($_SESSION['lang']=="English") echo "English"; else echo "Indonesia";?></a>
         	<ul>
               <li><a href="#" onclick="changeLang();"><?php if(isset($_SESSION['lang'])) if($_SESSION['lang']=="English") echo "Indonesia"; else echo "English";?></a></li>
            </ul>
         </li> 
         
		<?php if(!Yii::app()->user->isGuest) { ?>
		<script>
			$('#topmenu li.signin a').hide();
		</script>
		
		<?php } ?>
		
      </ul>	
             
   </div>-->

   <div id="navigation">   
   	<div class="container">	
   		<a id="logo" href="<?php echo Yii::app()->request->baseUrl; ?>/index.php" title="Batiqa Hotels"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/logo.png" alt="Batiqa Hotels"></a>
         <div id="nav-container">
         <div id="usercp">         	
         	<?php $this->widget('zii.widgets.CMenu',array(
				'id'=>'usercp_menu',				
				'items'=>array(
					array('label'=>Yii::t('site','Home'), 'url'=>array('/site/index')),
					//array('url'=>Yii::app()->getModule('user')->loginUrl, 'label'=>Yii::app()->getModule('user')->t("Login"), 'visible'=>Yii::app()->user->isGuest),
					//array('url'=>Yii::app()->getModule('user')->registrationUrl, 'label'=>Yii::app()->getModule('user')->t("Register"), 'visible'=>Yii::app()->user->isGuest),					
					array('label'=>Yii::t('site','Contact Us'), 'url'=>array('/site/contact')),
					array('label'=>Yii::t('site','About Us'), 'url'=>array('/site/about')),
					array('label'=>Yii::t('site','Terms of Use'), 'url'=>array('/site/terms')),
					array('label'=>Yii::t('site','Privacy Policy'), 'url'=>array('/site/policy')),
					array('label'=>Yii::t('site','Careers'), 'url'=>array('/site/career')),
					))); ?>              	
         </div>
         <div id="lang">
				<?php foreach (Yii::app()->UrlManager->listLanguage() as $language => $languageUrl) {
				 echo '<ul>';
				 if (Yii::app()->language==$language) {
					  echo '<li class="'.$language.'">'.$language.'</li>';
				 } else {
					  echo '<li class="'.$language.'">'.CHtml::link($language,$languageUrl).'</li>';
				 }
				 echo '</ul>';
			}?>
         	<!--<ul>
            	<li class="id"><a href="#">Indonesian</a></li>
               <li class="en active"><a href="#">English</a></li>
            </ul>-->
         </div>
      	<nav id="menu" class="clearfix">
         <?php $blog="blog/id";?>
         	<?php
					$this->widget('zii.widgets.CMenu', array(
						'encodeLabel'=>false,
					 	'items'=>array(
						  // Important: you need to specify url as 'controller/action',
						  // not just as 'controller' even if default acion is used.
						  
						  // 'Products' menu item will be selected no matter which tag parameter value is since it's not specified.
						 	
						  	array('label'=>'Be Batiqa', 'url'=>array('/site/BeBatiqa'),
						  	'items'=>array(
								array('label'=>'<div class="icon"><img src="'.Yii::app()->request->baseUrl.'/images/icons/be-connected.jpg" alt="Be Connected"><span></span></div>Be Connected!<p><strong>'.Yii::t('site', 'Conneqt&trade; Lobby.').'</strong> '.Yii::t('site','is where you stay connected. It is the center of your business activities').'.</p>', 'url'=>array('/site/BeBatiqa', '#'=>'connected'),'itemOptions'=>array('class'=>'connect')),
								array('label'=>'<div class="icon"><img src="'.Yii::app()->request->baseUrl.'/images/icons/be-innovative.jpg" alt="Be Connected"><span></span></div>Be Innovative!<p><strong> '.Yii::t('site','Equity&trade; Meeting Rooms').'</strong> '.Yii::t('site','is the future of meetings. A place where innovation happens').'.</p>', 'url'=>array('/site/BeBatiqa', '#'=>'innovative'),'itemOptions'=>array('class'=>'innovative')),
								array('label'=>'<div class="icon"><img src="'.Yii::app()->request->baseUrl.'/images/icons/be-refreshed.jpg" alt="Be Connected"><span></span></div>Be Refreshed!<p><strong> '.Yii::t('site','Aquo&trade; Bathroom Amenities').'</strong>  '.Yii::t('site','keep you refreshed, everyday').'.</p>', 'url'=>array('/site/BeBatiqa', '#'=>'refreshed'), 'itemOptions'=>array('class'=>'refresh')),
								array('label'=>'<div class="icon"><img src="'.Yii::app()->request->baseUrl.'/images/icons/be-satisfied.jpg" alt="Be Connected"><span></span></div>Be Satisfied!<p><strong> '.Yii::t('site','Fresqa&trade; Restaurant').'</strong> '.Yii::t('site','is where one is satisfied. A place to give yourself a treat').'.</p>', 'url'=>array('/site/BeBatiqa', '#'=>'satisfied'), 'itemOptions'=>array('class'=>'satisfy')),
						  		), 'itemOptions'=>array('class'=>'be-batiqa submenu')),
						  	array('label'=>Yii::t('site','Locations'), 'url'=>array('/site/Location'),
							'items'=>array(
								array('label'=>'<img src="'.Yii::app()->request->baseUrl.'/images/icons/map.png" width="237" height="126" class="map" usemap="#location_map">								
                        <map id="location_map" name="location_map">
                        <area id="sumatera" class="map-child" shape="poly" alt="sumatera" title="Sumatera" coords="12,33,17,34,17,35,25,36,28,42,32,44,37,48,38,50,43,50,43,53,47,55,49,55,49,58,51,58,52,59,51,62,52,64,53,65,56,66,56,69,59,69,60,67,63,68,66,73,66,75,63,74,63,80,62,87,57,87,56,88,51,82,48,81,45,78,38,70,36,65,35,63,31,59,31,56,28,52,26,49,24,50,24,48,22,46,19,42,15,40,13,37,12,35" target="" data-maphilight=\'{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"}\'/>
                        <area id="kalimantan" class="map-child" shape="poly" alt="kalimantan" title="Kalimantan" coords="76,55,78,49,81,52,84,55,85,55,89,56,92,53,96,53,98,54,102,53,105,48,107,45,107,42,108,40,112,40,115,41,118,43,115,44,117,46,118,49,118,52,123,55,123,57,121,57,117,56,116,59,116,62,117,63,114,66,111,68,111,70,113,71,111,73,109,75,110,78,108,78,106,79,103,80,102,79,101,77,98,77,96,75,94,76,93,77,89,77,89,74,87,75,84,75,82,74,80,70,81,67,79,65,77,63,76,60,76,56" target="" data-maphilight=\'{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"}\'/>
                        <area id="sulawesi" class="map-child" shape="poly" alt="sulawesi" title="Sulawesi" coords="125,60,128,56,129,55,131,54,135,55,140,55,143,56,146,55,149,52,151,52,151,54,148,58,146,59,139,58,132,59,128,60,129,64,129,65,132,67,134,64,138,64,139,64,140,63,143,62,144,65,145,66,144,68,141,69,139,69,140,67,137,68,135,69,136,72,139,75,138,77,140,79,142,82,142,85,140,87,138,86,136,87,135,84,138,83,140,82,139,81,138,82,136,83,134,82,134,79,132,78,131,76,132,75,131,72,130,75,129,77,129,82,129,86,128,87,124,87,125,81,124,76,122,76,123,71,124,68,124,63,126,63,125,61" target="" data-maphilight=\'{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"}\'/>
                        <area id="papua" class="map-child" shape="poly" alt="papua" title="Papua" coords="176,64,179,64,183,62,186,62,190,63,193,64,193,69,193,71,196,74,198,76,203,72,204,70,199,69,199,67,200,66,197,65,197,63,197,62,201,62,203,65,204,65,202,66,201,68,207,68,206,70,209,67,212,68,215,69,219,70,224,71,224,103,220,99,219,98,216,99,212,100,209,101,210,97,213,94,214,94,214,92,211,89,212,87,208,85,205,84,201,82,196,82,195,79,192,79,190,77,189,79,188,80,186,80,186,77,186,76,183,76,182,74,183,73,185,73,186,73,188,72,192,72,189,71,185,71,182,71,181,70,182,68,180,68,177,68,176,66" target="" data-maphilight=\'{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"}\'/>
                        <area id="java" class="map-child" shape="poly" alt="java" title="Java" coords="58,91,61,90,62,88,65,89,67,87,71,88,74,90,76,91,81,92,83,92,84,89,86,91,91,91,95,92,100,92,98,94,94,93,95,96,96,97,96,100,93,101,91,99,89,100,87,98,84,99,83,97,80,98,77,97,73,97,69,96,66,95,64,95,64,93,61,93,58,92" target="" data-maphilight=\'{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"}\'/>
                        <area id="bali" class="map-child" shape="poly" alt="bali" title="Bali" coords="107,100,105,97,102,97,99,96,97,97,98,100,101,101,102,102,103,100,104,100,105,101" target="" data-maphilight=\'{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"}\'/>
                        
                        <area class="map-child" shape="rect" alt="sumatera" title="Sumatera" coords="36,33,80,41" target="" data-maphilight=\'{"stroke":false,"fill":false,"groupBy":"alt"}\'/>
                        <area class="map-child" shape="rect" alt="kalimantan" title="Kalimantan" coords="86,17,141,24" target="" data-maphilight=\'{"stroke":false,"fill":false,"groupBy":"alt"}\'/>
                        <area class="map-child" shape="rect" alt="sulawesi" title="Sulawesi" coords="129,39,169,46" target="" data-maphilight=\'{"stroke":false,"fill":false,"groupBy":"alt"}\'/>
                        <area class="map-child" shape="rect" alt="papua" title="Papua" coords="197,53,223,60" target="" data-maphilight=\'{"stroke":false,"fill":false,"groupBy":"alt"}\'/>
                        <area class="map-child" shape="rect" alt="java" title="Java" coords="62,102,82,109" target="" data-maphilight=\'{"stroke":false,"fill":false,"groupBy":"alt"}\'/>
                        <area class="map-child" shape="rect" alt="bali" title="Bali" coords="99,105,115,112" target="" data-maphilight=\'{"stroke":false,"fill":false,"groupBy":"alt"}\'/>
                        </map>')),  'itemOptions'=>array('class'=>'location')),
															
							//array('label'=>Yii::t('site','Reservation'), 'url'=>array('/site/reservation')),
						  	array('label'=>Yii::t('site','Offers'), 'url'=>array('/site/offers')),
							array('label'=>Yii::t('site','Blog'), 'url'=>''),
							array('label'=>Yii::t('site','News & Media'), 'url'=>''),
							array('label'=>'BatiqaQlub', 'url'=>(Yii::app()->user->isGuest) ? array('/member/login') : array('/member/profile', 'id' =>  Yii::app()->user->id), 'itemOptions'=>array('class'=>'submenu logout'),
							'items'=>array(
								array('label'=>Yii::t('site', 'Logout'), 'url'=>array('/site/logout'), 'visible'=>!Yii::app()->user->isGuest)
							),
							),
					 ),
				));
				?>
         
            <!--<ul>
               <li class="submenu be-batiqa <?php if(isset($_SESSION['page'])){ if($_SESSION['page']=="be-batiqa") echo "active";}?>"><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/bebatiqa">Be Batiqa</a>
                  <ul>
                     <li class=""><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/bebatiqa#connected"><div class="icon"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/be-connected.jpg" alt="Be Connected"><span></span></div>Be Connected!<p><strong>BATIQA LOBBY&trade;</strong> is where you stay connected. It is the center of your business activities.</p></a></li>
                     <li class=""><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/bebatiqa#innovative"><div class="icon"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/be-innovative.jpg" alt="Be Connected"><span></span></div>Be Innovative!<p><strong>BATIQA WORKSMART&trade;</strong> is the future of meetings. A place where innovation happens.</p></a></li>                    
                     <li  class=""><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/bebatiqa#refreshed"><div class="icon"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/be-refreshed.jpg" alt="Be Connected"><span></span></div>Be Refreshed!<p><strong>BATIQA GUEST ROOM&trade;</strong> keeps you refreshed, everyday.</p></a></li>
                      <li class="last"><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/bebatiqa#satisfied"><div class="icon"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/be-satisfied.jpg" alt="Be Connected"><span></span></div>Be Satisfied!<p><strong>BATIQA BISTRO&trade;</strong> is where one is satisfied. A place to give yourself a treat.</p></a></li>
                  </ul>
               </li>
               <li class="location <?php if(isset($_SESSION['page'])){ if($_SESSION['page']=="location" || $_SESSION['page']=="location" || $_SESSION['page']=="java" || $_SESSION['page']=="kalimantan" || $_SESSION['page']=="sulawesi" || $_SESSION['page']=="bali" || $_SESSION['page']=="papua" || $_SESSION['page']=="sumatera") echo "active";}?>"><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/location">Locations</a>
                  <ul>
                  	<li><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/map.png" width="237" height="126" class="map" usemap="#location_map">								
                        <map id="location_map" name="location_map">
                        <area id="sumatera" class="map-child" shape="poly" alt="sumatera" title="Sumatera" coords="12,33,17,34,17,35,25,36,28,42,32,44,37,48,38,50,43,50,43,53,47,55,49,55,49,58,51,58,52,59,51,62,52,64,53,65,56,66,56,69,59,69,60,67,63,68,66,73,66,75,63,74,63,80,62,87,57,87,56,88,51,82,48,81,45,78,38,70,36,65,35,63,31,59,31,56,28,52,26,49,24,50,24,48,22,46,19,42,15,40,13,37,12,35" target="" data-maphilight='{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"<?php if(isset($_SESSION['page'])){ if($_SESSION['page']=="sumatera") echo ", \"alwaysOn\":true";}?>}'/>
                        <area id="kalimantan" class="map-child" shape="poly" alt="kalimantan" title="Kalimantan" coords="76,55,78,49,81,52,84,55,85,55,89,56,92,53,96,53,98,54,102,53,105,48,107,45,107,42,108,40,112,40,115,41,118,43,115,44,117,46,118,49,118,52,123,55,123,57,121,57,117,56,116,59,116,62,117,63,114,66,111,68,111,70,113,71,111,73,109,75,110,78,108,78,106,79,103,80,102,79,101,77,98,77,96,75,94,76,93,77,89,77,89,74,87,75,84,75,82,74,80,70,81,67,79,65,77,63,76,60,76,56" target="" data-maphilight='{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"<?php if(isset($_SESSION['page'])){ if($_SESSION['page']=="kalimantan") echo ", \"alwaysOn\":true";}?>}'/>
                        <area id="sulawesi" class="map-child" shape="poly" alt="sulawesi" title="Sulawesi" coords="125,60,128,56,129,55,131,54,135,55,140,55,143,56,146,55,149,52,151,52,151,54,148,58,146,59,139,58,132,59,128,60,129,64,129,65,132,67,134,64,138,64,139,64,140,63,143,62,144,65,145,66,144,68,141,69,139,69,140,67,137,68,135,69,136,72,139,75,138,77,140,79,142,82,142,85,140,87,138,86,136,87,135,84,138,83,140,82,139,81,138,82,136,83,134,82,134,79,132,78,131,76,132,75,131,72,130,75,129,77,129,82,129,86,128,87,124,87,125,81,124,76,122,76,123,71,124,68,124,63,126,63,125,61" target="" data-maphilight='{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"<?php if(isset($_SESSION['page'])){ if($_SESSION['page']=="sulawesi") echo ", \"alwaysOn\":true";}?>}'/>
                        <area id="papua" class="map-child" shape="poly" alt="papua" title="Papua" coords="176,64,179,64,183,62,186,62,190,63,193,64,193,69,193,71,196,74,198,76,203,72,204,70,199,69,199,67,200,66,197,65,197,63,197,62,201,62,203,65,204,65,202,66,201,68,207,68,206,70,209,67,212,68,215,69,219,70,224,71,224,103,220,99,219,98,216,99,212,100,209,101,210,97,213,94,214,94,214,92,211,89,212,87,208,85,205,84,201,82,196,82,195,79,192,79,190,77,189,79,188,80,186,80,186,77,186,76,183,76,182,74,183,73,185,73,186,73,188,72,192,72,189,71,185,71,182,71,181,70,182,68,180,68,177,68,176,66" target="" data-maphilight='{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"<?php if(isset($_SESSION['page'])){ if($_SESSION['page']=="papua") echo ", \"alwaysOn\":true";}?>}'/>
                        <area id="java" class="map-child" shape="poly" alt="java" title="Java" coords="58,91,61,90,62,88,65,89,67,87,71,88,74,90,76,91,81,92,83,92,84,89,86,91,91,91,95,92,100,92,98,94,94,93,95,96,96,97,96,100,93,101,91,99,89,100,87,98,84,99,83,97,80,98,77,97,73,97,69,96,66,95,64,95,64,93,61,93,58,92" target="" data-maphilight='{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"<?php if(isset($_SESSION['page'])){ if($_SESSION['page']=="java") echo ", \"alwaysOn\":true";}?>}'/>
                        <area id="bali" class="map-child" shape="poly" alt="bali" title="Bali" coords="107,100,105,97,102,97,99,96,97,97,98,100,101,101,102,102,103,100,104,100,105,101" target="" data-maphilight='{"strokeColor":"fdb714","strokeOpacity":0.5,"fillColor":"3075BB", "fillOpacity":1,"groupBy":"alt"<?php if(isset($_SESSION['page'])){ if($_SESSION['page']=="bali") echo ", \"alwaysOn\":true";}?>}'/>
                        
                        <area class="map-child" shape="rect" alt="sumatera" title="Sumatera" coords="36,33,80,41" target="" data-maphilight='{"stroke":false,"fill":false,"groupBy":"alt"}'/>
                        <area class="map-child" shape="rect" alt="kalimantan" title="Kalimantan" coords="86,17,141,24" target="" data-maphilight='{"stroke":false,"fill":false,"groupBy":"alt"}'/>
                        <area class="map-child" shape="rect" alt="sulawesi" title="Sulawesi" coords="129,39,169,46" target="" data-maphilight='{"stroke":false,"fill":false,"groupBy":"alt"}'/>
                        <area class="map-child" shape="rect" alt="papua" title="Papua" coords="197,53,223,60" target="" data-maphilight='{"stroke":false,"fill":false,"groupBy":"alt"}'/>
                        <area class="map-child" shape="rect" alt="java" title="Java" coords="62,102,82,109" target="" data-maphilight='{"stroke":false,"fill":false,"groupBy":"alt"}'/>
                        <area class="map-child" shape="rect" alt="bali" title="Bali" coords="99,105,115,112" target="" data-maphilight='{"stroke":false,"fill":false,"groupBy":"alt"}'/>
                        </map>                     
							</li>
                  </ul>
               </li>
               <li class="<?php if(isset($_SESSION['page'])){ if($_SESSION['page']=="reservation") echo "active";}?>"><a href="../reservation.php">Reservations</a></li>
               <li class="<?php if(isset($_SESSION['page'])){ if($_SESSION['page']=="offers") echo "active";}?>"><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=site/offers">Offers</a></li>

              	<li class="last priority submenu <?php if(isset($_SESSION['page'])){ if($_SESSION['page']=="qlub") echo "active";}?>"><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/login" class="prior">BatiqaQlub</a>
               	<ul>
                  	<li><a href="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=user/registration"><div class="icon"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/dummy-icon.jpg" alt=""><span></span></div>Join Us<p><strong>BATIQA</strong> <span class="prior alt">Priority<strong>Club</strong></span> is our way of thanking our guests</p></a></li>
                     <li class="last line"><a href="index.php?r=user/login"><div class="icon"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/icons/dummy-icon.jpg" alt=""><span></span></div>Login<p>You can Login on <strong>BATIQA</strong> <span class="prior alt">Priority<strong>Club</strong></span> and start to make reservations</p></a></li>
                  </ul>               
               </li>
            </ul>-->
            <div class="clear"></div>
         </nav>
   	</div>  
   </div>   
   </div>
	  	
	<!--<div id="mainmenu">
		<?php $this->widget('zii.widgets.CMenu',array(
			'items'=>array(
//				array('url'=>Yii::app()->getModule('user')->loginUrl, 'label'=>Yii::app()->getModule('user')->t("Login"), 'visible'=>Yii::app()->user->isGuest),
//				array('url'=>Yii::app()->getModule('user')->registrationUrl, 'label'=>Yii::app()->getModule('user')->t("Register"), 'visible'=>Yii::app()->user->isGuest),
//				array('url'=>Yii::app()->getModule('user')->profileUrl, 'label'=>Yii::app()->getModule('user')->t("Profile"), 'visible'=>!Yii::app()->user->isGuest),
//				array('url'=>Yii::app()->getModule('user')->logoutUrl, 'label'=>Yii::app()->getModule('user')->t("Logout").' ('.Yii::app()->user->name.')', 'visible'=>!Yii::app()->user->isGuest),
			),
		)); ?>
	</div>--><!-- mainmenu -->
	<!--<?php if(isset($this->breadcrumbs)):?>
		<?php $this->widget('zii.widgets.CBreadcrumbs', array(
			'links'=>$this->breadcrumbs,
		)); ?>
	<?php endif?>-->
</header>
