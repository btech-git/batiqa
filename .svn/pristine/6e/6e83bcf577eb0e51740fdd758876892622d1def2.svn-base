
<script>
jQuery(document).ready(function(){
//$('#Email').keyup(email_check);
	if(jQuery('#login #login-form > div').hasClass('errorSummary')){
		jQuery('.tabs').tabs("option", "active", 1);
	}
	jQuery('#subscribeHeader').submit(function(e){
		jQuery('.email-subs').removeClass('red');
		var $email = jQuery(this).find('#Email').val();
		if(validateEmail($email)){
			if(submitForm($email)==1){
				jQuery('.email-subs').addClass('red');
				e.preventDefault();
				return false;
			}
			else {
				return true;				
			}
		}	
		else {
			e.preventDefault();
		}
		return true;
	});
	if(submitForm(jQuery('#login #LoginForm_username').val())==1){
		jQuery('#login #LoginForm_username').addClass('valid');
	}
});
	
function submitForm(email){
	return jQuery.ajax({
		type: "POST",
		url: "<?php echo Yii::app()->request->baseUrl; ?>/process/check.php",
		data: 'email='+ email,
		async:false,
	}).responseText;
}
//function email_check(){	
//var errorMessages = new Array();	
//var email = $('#Email').val();
///*if(email == ""){
//$('#Email').css('border', '3px #CCC solid');
//$('#tick').hide();
//}else{*/
//
//jQuery.ajax({
//   type: "POST",
//   url: "<?php echo Yii::app()->request->baseUrl; ?>/process/check.php",
//   data: 'email='+ email,
//   cache: false,
//   success: function(response){
//		
//if(response == 1){
//	$('#Email').css('border', '3px #C33 solid');	
//	$('#tick').hide();
//	//$('#cross').fadeIn();
//	alert("This user's email already exists.");
//	}
//	/*else{
//	$('#Email').css('border', '3px #090 solid');
//	$('#cross').hide();
//	$('#tick').fadeIn();
//	     }*/
//
//}
//});
////}
//
//
//
//}

</script>

<div class="email-subs">
   <form method="post" action="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=member/registration" id="subscribeHeader" class="validate">
         <div>
				<div id="subscribeError" class="errorMsg"></div>
            <div class="error-msg"><?php echo Yii::t('site','This user\'s email address already exists.');?></div>
            <input type="text" name="Email" class="email" id="Email" placeholder="<?php echo Yii::t('site','Email Address');?>" required><?php Yii::app()->user->setState("email", "email"); ?>
				<img id="tick" src="<?php echo Yii::app()->request->baseUrl; ?>/images/tick.png" width="16" height="16"/>
				<img id="cross" src="<?php echo Yii::app()->request->baseUrl; ?>/images/cross.png" width="16" height="16"/>
				<input type="submit" value="<?php echo Yii::t('site','Add My Email');?>" name="subscribe" id="subscribe" class="button"><div class="guarantee"><?php echo CHtml::link(Yii::t('site','Start getting special promotions NOW!'), array('/member/login'));?></div>
         </div>
   </form>
</div>