<?php /* @var $this Controller */ ?>
<?php $this->beginContent('/layouts/main');?>
<?php $hotelUserAccesses = HotelUserAccess::model()->findAllByAttributes(array('user_access_id' => Yii::app()->user->id)); ?>
<style>
	#hotelpanel, #contentpanel { transition:all ease-out 1s; padding-top:15px !important; padding-bottom:15px;}
</style>
<div id="mainwrapper">
    <div id="contentpanel" class="large-12 columns">        
        <div id="tabsmenu">
            <ul>
                <li <?php echo (Yii::app()->controller->id == 'reservation' && Yii::app()->controller->action->id == 'date') ? "class='active'" : ''; ?>><?php echo CHtml::link('Booking Date', array('reservation/date')); ?></li>
                <li <?php echo (Yii::app()->controller->id == 'reservation' && Yii::app()->controller->action->id == 'id') ? "class='active'" : ''; ?>><?php echo CHtml::link('Booking ID', array('reservation/id')); ?></li>
                <li <?php echo (Yii::app()->controller->id == 'reservation' && Yii::app()->controller->action->id == 'checkin') ? "class='active'" : ''; ?>><?php echo CHtml::link('Check In', array('reservation/checkin')); ?></li>
                <li <?php echo (Yii::app()->controller->id == 'reservation' && Yii::app()->controller->action->id == 'checkout') ? "class='active'" : ''; ?>><?php echo CHtml::link('Check Out', array('reservation/checkout')); ?></li>
                <li <?php echo (Yii::app()->controller->id == 'reservation' && Yii::app()->controller->action->id == 'guest') ? "class='active'" : ''; ?>><?php echo CHtml::link('Guest Name', array('reservation/guest')); ?></li>
                <li <?php echo (Yii::app()->controller->id == 'reservation' && Yii::app()->controller->action->id == 'member') ? "class='active'" : ''; ?>><?php echo CHtml::link('Member ID', array('reservation/member')); ?></li>
                <div class="clear"></div>
            </ul>
        </div>            
        
        <div class="tabscontent no-padding">
            <?php echo $content; ?>
        </div>
    </div>
    <div class="clear"></div>
</div>
<?php $this->endContent(); ?>