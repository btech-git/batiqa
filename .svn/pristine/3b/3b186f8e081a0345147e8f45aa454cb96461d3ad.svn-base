<?php /* @var $this Controller */ ?>
<!DOCTYPE html>
<!--[if IE 8]><html class="no-js lt-ie9" lang="en" ><![endif]-->
<!--[if gt IE 8]><!--><html class="no-js" lang="en" ><!--<![endif]-->
    <head>
        <meta charset="utf-8" />
        <meta name="language" content="en" />
        <meta name="viewport" content="width=device-width" />  
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/foundation.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/select2.css" />   
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/font-awesome.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/fontface.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/buking.css" />
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/vendor/custom.modernizr.js"></script>
        <!--<link href='http://fonts.googleapis.com/css?family=Open+Sans&subset=latin,latin-ext' rel='stylesheet' type='text/css'>-->	
        <script>
            document.write('<script src=' + '<?php echo Yii::app()->request->baseUrl; ?>/' + ('__proto__' in {} ? 'js/vendor/zepto' : 'js/vendor/jquery') + '.js><\/script>');
        </script>       
        <title><?php echo CHtml::encode($this->pageTitle); ?></title>   
    </head>
    <body class="<?php if (Yii::app()->user->isGuest) echo "guest"; ?>">
        <?php if (!Yii::app()->user->isGuest) : ?>
            <?php $hotelName = HotelUserAccess::model()->findAllByAttributes(array('user_access_id' => Yii::app()->user->id, 'hotel_id' => (Yii::app()->session['hotel']) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id'])); ?>

            <div id="header">            	
                <div class="row">
                    <div id="logo" class="large-3 columns">
                        <?php echo CHtml::link('<img src="images/logo.png" />', array("/buking")); ?>
                    </div>
                    <div id="top_menu" class="large-9 columns"> 
                        <?php if (!Yii::app()->user->isGuest) : ?>        	
                            <?php
                            $this->widget('zii.widgets.CMenu', array(
                                'htmlOptions' => array('class' => 'rightmenu'),
                                'items' => array(
                                    array('label' => 'Login', 'url' => array('/buking/login'), 'visible' => Yii::app()->user->isGuest),
                                    array('label' => 'Logout', 'url' => array('/buking/logout'), 'visible' => !Yii::app()->user->isGuest, 'itemOptions' => array('class' => 'logout')),
                                ),));
                            ?> 
                            <?php
                            $this->widget('zii.widgets.CMenu', array(
                                'htmlOptions' => array('class' => 'leftmenu'),
                                'items' => array(
                                    array('label' => 'Hello, ' . Yii::app()->user->name, 'url' => "", 'itemOptions' => array('class' => 'welcome')),
                                    array('label' => 'Change Password', 'url' => array('/buking/userAccess/change', 'id' => Yii::app()->user->id), 'itemOptions' => array('class' => 'change_pass'))
                                ),));
                            ?>    
                        <?php else : ?>
                            <?php
                            $this->widget('zii.widgets.CMenu', array(
                                'htmlOptions' => array('class' => 'right guest'),
                                'items' => array(
                                    array('label' => 'Login', 'url' => array('/buking/login'), 'visible' => Yii::app()->user->isGuest)
                                ),));
                            ?>    
                        <?php endif; ?>          
                    </div>   
                    <div id="hotelName"><?php echo $hotelName[0]->hotel->name ?></div>   
                </div>
            </div>

            <nav class="top-bar" id="mainmenu">
                <ul class="title-area">
                    <li class="name"></li>      
                    <li class="toggle-topbar menu-icon"><a href="#"><span></span></a></li>
                </ul>
                <section class="top-bar-section">
                    <ul class="left">
                        <li class="home <?php echo (Yii::app()->controller->id == 'default') ? 'active' : ''; ?>">
                            <a href="<?php echo Yii::app()->baseUrl; ?>/?r=buking">Home</a>
                        </li>         
                    </ul>
                    <?php
                    $this->widget('zii.widgets.CMenu', array(
                        'htmlOptions' => array('class' => 'left menu'),
                        'items' => array(
                            array('label' => 'Inventory',
                                'url' => array('/buking/inventory/update'),
                                'visible' => !Yii::app()->user->isGuest,
                                'itemOptions' => array('class' => (Yii::app()->controller->id == 'inventory') ? 'active inventory' : 'inventory'),),
                            array('label' => 'Reports',
                                'url' => array('/buking/reservation/date'),
                                'itemOptions' => array('class' => 'report'),
                                'visible' => !Yii::app()->user->isGuest,
                                'itemOptions' => array('class' => (Yii::app()->controller->id == 'reservation') ? 'report active' : 'report'),),
                            array('label' => 'CMS',
                                'url' => array('/buking/cms'),
                                'itemOptions' => array('class' => 'cms'),
                                'visible' => !Yii::app()->user->isGuest,
                                'itemOptions' => array('class' => (Yii::app()->controller->id == 'cms') ? 'active cms' : 'cms'),),
                        ),));
                    ?>
                    <?php
                    $this->widget('zii.widgets.CMenu', array(
                        'htmlOptions' => array('class' => 'right menu'),
                        'items' => array(
                            array('label' => 'Setting',
                                'url' => '#',
                                'visible' => !Yii::app()->user->isGuest,
                                'itemOptions' => array('class' => (in_array(Yii::app()->controller->id, array('hotel', 'userAccess', 'hotelImage', 'facility', 'roomType', 'package', 'amenity', 'extra', 'letter', 'promo'))) ? 'has-dropdown setting active' : 'has-dropdown setting'),
                                'submenuOptions' => array('class' => 'dropdown'),
                                'items' => array(
                                    array('label' => 'Property',
                                        'url' => array('/buking/hotel/view',
                                            'id' => (Yii::app()->session['hotel']) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id']),
                                        'itemOptions' => array('class' => (in_array(Yii::app()->controller->id, array('hotel', 'hotelImage', 'facility', 'roomType', 'package', 'amenity', 'extra', 'letter', 'promo'))) ? 'active' : '')),
                                    array('label' => 'User',
                                        'url' => array('/buking/userAccess/admin'),
                                        'itemOptions' => array('class' => (in_array(Yii::app()->controller->id, array('userAccess'))) ? 'active' : '')))
                    ))));
                    ?>
                    <div class="clear"></div>
                </section>
            </nav>
        <?php else : ?>	
            <div id="header_no_login">
                <div class="row text-center">
                    <div id="logo" class="large-12 columns">
                        <a href="<?php echo Yii::app()->request->baseUrl; ?>/?r=buking"><img src="<?php echo Yii::app()->request->baseUrl; ?>/images/logo-blue.png"></a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <section id="maincontentwrap" class="<?php if (Yii::app()->user->isGuest) echo "no_login"; ?>">
            <div class="row">
                <?php echo $content; ?>
                <div class="clear"></div>
            </div>
        </section>

        <?php if (!Yii::app()->user->isGuest) : ?>
            <!-- <footer id="footer">
                <div class="copyright">&copy;<?php echo date('Y'); ?> Batiqa Hotels. All Rights Reserved.</div>     
             </footer>-->
        <?php endif; ?>  

        <div class="clear"></div>

        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/foundation.min.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/foundation/foundation.forms.js"></script>     
        <!--<script src="<?php echo Yii::app()->request->baseUrl; ?>/js/buking/buking/foundation/foundation.dropdown.js"></script>  --> 
        <?php Yii::app()->clientScript->registerCoreScript('jquery'); ?>
        <script src="<?php echo Yii::app()->request->baseUrl;
        ; ?>/js/select2.min.js"></script>  
        <style>
            .facility-icon { margin:2px 15px 0 0; vertical-align:top; }
            .select2-results .facility-icon { vertical-align:middle; margin:0 15px 0 0; }
        </style>
        <script>
            jQmain = jQuery.noConflict();
            jQmain(document).foundation();
            jQmain(document).ready(function(e) {
                function format(state) {
                    if (!state.id)
                        return state.text; // optgroup				
                    return "<img class='facility-icon' src='images/icons/icon-" + state.id.toLowerCase() + "." + jQmain(state.element).data('ext') + "'/>" + state.text;
                }
                jQmain('form .select2-icon').select2({formatResult: format, formatSelection: format, escapeMarkup: function(m) {
                        return m;
                    }});
                jQmain('select.select2').select2();

                jQmain(function() {
                    var menuOffset = jQmain('#mainmenu')[0].offsetTop;
                    jQmain(document).bind('ready scroll', function() {
                        var docScroll = jQmain(document).scrollTop();

                        if (docScroll >= menuOffset) {
                            jQmain('#mainmenu').addClass('fixed');
                        } else {
                            jQmain('#mainmenu').removeClass('fixed');
                        }
                    });
                    if (jQmain('#toggleHotelList').hasClass('collapse')) {
                        jQmain(this).removeClass('expand').addClass('collapse');
                        jQmain('#hotelpanel').removeClass('expandHotel').addClass('collapseHotel');
                        jQmain('#contentpanel').removeClass('collapseHotel').addClass('expandHotel');
                    }
                });
                if (jQmain('#mainwrapper').height() <= (jQmain(window).height() - 133)) {
                    console.log(jQmain('#mainwrapper').height() + "<=" + (jQmain(window).height() - 133))
                    jQmain('#mainwrapper').css('height', '100%');
                }
                jQmain('#toggleHotelList').click(function(e) {
                    if (!jQmain(this).hasClass('collapse')) {
                        jQmain(this).removeClass('expand').addClass('collapse');
                        jQmain('#hotelpanel').removeClass('expandHotel').addClass('collapseHotel');
                        jQmain('#contentpanel').removeClass('collapseHotel').addClass('expandHotel');
                    } else {
                        jQmain(this).removeClass('collapse').addClass('expand');
                        jQmain('#hotelpanel').removeClass('collapseHotel').addClass('expandHotel');
                        jQmain('#contentpanel').removeClass('expandHotel').addClass('collapseHotel');
                    }
                });
                jQmain('.check_update').click(function(e) {
                    jQmain('.check_update').parent().removeClass('disabled').addClass('disabled');
                    $(this).addClass('active').parent().removeClass('disabled');
                })
                jQmain('.days-filter input[type=checkbox]').change(function(e) {
                    var flag = 0;
                    jQmain('#Inventory_days > label.checkbox').each(function(i, e) {
                        if (jQmain(e).find('input[type=checkbox]').prop('checked')) {
                            flag++;
                        }
                    })
                    if (flag >= 1) {
                        jQmain('.dayfilter a').removeClass('active').addClass('active');
                    }
                    if (flag == 7) {
                        jQmain('.dayfilter a#selectAll').removeClass('active');
                    } else if (flag == 0) {
                        jQmain('.dayfilter a#selectNone').removeClass('active');
                    }

                });
                jQmain('#daily_update').addClass('disabled');
                jQmain('.dayfilter a').click(function(e) {
                    if (jQmain(this).attr('id') == 'selectAll') {
                        jQmain('.dayfilter a').removeClass('active').addClass('active');
                        jQmain(this).removeClass('active');
                        jQmain('.days-filter input[type=checkbox]').prop('checked', true);
                        jQmain('.days-filter input[type=checkbox]').attr('checked', true);
                        jQmain('.days-filter span.custom.checkbox').removeClass('checked').addClass('checked');
                    } else if (jQmain(this).attr('id') == 'selectNone') {
                        jQmain('.dayfilter a').removeClass('active').addClass('active');
                        jQmain(this).removeClass('active');
                        jQmain('.days-filter input[type=checkbox]').prop('checked', false);
                        jQmain('.days-filter input[type=checkbox]').attr('checked', false);
                        jQmain('.days-filter span.custom.checkbox').removeClass('checked');
                    }
                })
                jQmain('#Inventory_date_from').live('change', function(e) {
                    jQmain('#Inventory_date_to').datepicker({
                        minDate: new Date(jQmain('#Inventory_date_from').datepicker('getDate')),
                    });
                });
            });
        </script>
    </body>
</html>