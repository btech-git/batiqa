<?php /* @var $this Controller */ ?>
<?php $this->beginContent('/layouts/main');?>
<?php $hotelUserAccesses = HotelUserAccess::model()->findAllByAttributes(array('user_access_id' => Yii::app()->user->id)); ?>
<style>
	#hotelpanel, #contentpanel { transition:all ease-out 1s; padding-top:15px !important; padding-bottom:15px;}
	#hotelpanel.collapseHotel { width:0 !important; padding:0;}
	#contentpanel.expandHotel { width:100% !important;}
</style>
<div id="mainwrapper">
	<?php if (Yii::app()->getModule('buking')->isAdmin()): ?>
    <div id="hotelpanel" class="large-3 columns">	        
            <div id="hotel-widget">
                <table class="items">
                    <tr>
                        <th>Hotel ID</th>
                        <th>Hotel Name</th>
                    </tr>
                    <?php $hotelCount = 1; ?>
                    <?php foreach ($hotelUserAccesses as $hotelUserAccess): ?>
                        <tr class="<?php echo $hotelCount; ?><?php  echo ((string) $hotelCount == Yii::app()->session['hotel']) ? ' active' : ''; ?>">
                            <td><?php echo CHtml::link($hotelUserAccess->hotel->code, array('default/setSession', 'hotel_session_id' => $hotelUserAccess->hotel->id, 'c_id' => Yii::app()->getController()->id, 'act_id' => $this->action->id, 'redirect_url' => Yii::app()->request->url), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></td>
                            <td><?php echo CHtml::link($hotelUserAccess->hotel->name, array('default/setSession', 'hotel_session_id' => $hotelUserAccess->hotel->id, 'c_id' => Yii::app()->getController()->id, 'act_id' => $this->action->id, 'redirect_url' => Yii::app()->request->url), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></td>
                        </tr>
                        <?php
                        $hotelCount++;
                    endforeach;
                    ?>
                </table>
            </div>
        
        <!--<div id="sidebar">
        <?php
        $this->beginWidget('zii.widgets.CPortlet', array(
            'title' => 'Operations',
        ));
        $this->widget('zii.widgets.CMenu', array(
            'items' => $this->menu,
            'htmlOptions' => array('class' => 'operations'),
        ));
        $this->endWidget();
        ?>
        </div>-->
    </div>
    <?php endif; ?>

    <div id="contentpanel" class="large-9 columns <?php if (!Yii::app()->getModule('buking')->isAdmin()): echo "large-12"; endif;?>">
        <?php if (Yii::app()->getModule('buking')->isAdmin()): ?>
        	<div id="toggleHotelList">></div>
        <?php endif; ?>
        <?php if (Yii::app()->controller->id == 'inventory'): ?>
            <?php if ($this->action->id == 'create'): ?>
                <div id="tabsmenu">
                    <ul>
                        <li <?php echo (Yii::app()->session['property'] == 'createInventory') ? "class='active'" : ''; ?>><?php echo CHtml::link('Inventory', array('inventory/create'), array('confirm' => 'Are you sure you want to leave before saving?')); ?></li>
                        <div class="clear"></div>
                    </ul>
                </div>
            <?php else: ?>
                <div id="tabsmenu">
                    <ul>
                        <li <?php echo (Yii::app()->controller->id =='inventory' && Yii::app()->controller->action->id=='update') ? "class='active'" : ''; ?>><?php echo CHtml::link('Availability', array('inventory/update'), array('confirm' => 'Are you sure you want to leave before saving?')); ?></li>
                        <li <?php echo (Yii::app()->controller->id =='inventory' && Yii::app()->controller->action->id=='rateUpdate') ? "class='active'" : ''; ?>><?php echo CHtml::link('Rate', array('inventory/rateUpdate'), array('confirm' => 'Are you sure you want to leave before saving?')); ?></li>
                        <div class="clear"></div>
                    </ul>
                </div>
            <?php endif; ?>
        <?php else: ?>

            <?php if (Yii::app()->controller->id != 'userAccess' && Yii::app()->controller->id != 'reservation'): ?>
                <div id="tabsmenu">
                    <ul>
                        <li <?php echo (Yii::app()->session['property'] == 'details') ? "class='active'" : ''; ?>><?php echo CHtml::link('Details', array('hotel/view', 'id' => (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id']), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
                        <li <?php echo (Yii::app()->session['property'] == 'hotelImage') ? "class='active'" : ''; ?>><?php echo CHtml::link('Images', array('hotelImage/admin'), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
                        <li <?php echo (Yii::app()->session['property'] == 'facility') ? "class='active'" : ''; ?>><?php echo CHtml::link('Facilities', array('facility/admin'), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
                        <li <?php echo (Yii::app()->session['property'] == 'roomType') ? "class='active'" : ''; ?>><?php echo CHtml::link('Room Type', array('roomType/admin'), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
                        <li <?php echo (Yii::app()->session['property'] == 'package') ? "class='active'" : ''; ?>><?php echo CHtml::link('Package', array('package/admin'), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
                        <li <?php echo (Yii::app()->session['property'] == 'amenity') ? "class='active'" : ''; ?>><?php echo CHtml::link('Amenities', array('amenity/admin'), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
                        <li <?php echo (Yii::app()->session['property'] == 'extra') ? "class='active'" : ''; ?>><?php echo CHtml::link('Extras', array('extra/admin'), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
                        <li <?php echo (Yii::app()->session['property'] == 'letter') ? "class='active'" : ''; ?>><?php echo CHtml::link('Notification', array('letter/view', 'id' => Letter::model()->findByAttributes(array('hotel_id' => (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id']))->id), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
                        <li <?php echo (Yii::app()->session['property'] == 'promo') ? "class='active'" : ''; ?>><?php echo CHtml::link('Promo', array('promo/admin'), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
                        <li <?php echo (Yii::app()->session['property'] == 'vat') ? "class='active'" : ''; ?>><?php echo CHtml::link('VAT', array('hotel/updateVat', 'id' => (isset(Yii::app()->session['hotel'])) ? Yii::app()->session['hotel'] : Yii::app()->session['hotel_admin_id']), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
                        <div class="clear"></div>
                    </ul>
                </div>
            <?php elseif( Yii::app()->controller->id == 'userAccess'): ?>
                <div id="tabsmenu">
                    <ul>
						<li <?php echo (Yii::app()->session['property'] == 'userAccess') ? "class='active'" : ''; ?>><?php echo CHtml::link('User', array('userAccess/admin'), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
						<div class="clear"></div>
					</ul>
                </div>
            <?php elseif( Yii::app()->controller->id == 'reservation') : ?>
            	<div id="tabsmenu">
                  <ul>
							<li <?php echo (Yii::app()->session['property'] == 'reservation') ? "class='active'" : ''; ?>><?php echo CHtml::link('Booking Date', array('reservation/admin'), ($this->action->id == 'update' | $this->action->id == 'updateImage' | $this->action->id == 'updateVat') ? array('confirm' => 'Are you sure you want to leave before saving?') : ''); ?></li>
						<div class="clear"></div>
						</ul>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="tabscontent <?php echo (Yii::app()->controller->id=='inventory')? 'no-padding': ''?>">
            <?php echo $content; ?>
        </div>
    </div>
    <div class="clear"></div>
</div>
<?php $this->endContent(); ?>