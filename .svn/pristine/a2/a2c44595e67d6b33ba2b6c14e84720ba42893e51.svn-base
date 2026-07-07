<?php
	$id = Yii::app()->user->id;
	$member = Member::model()->findByPk($id);
?>

<style>
	#feedback { width:360px;}
	#feedback textarea, #feedback input[type=email], #feedback input[type=text] { transition:all ease 1s; font-size:12px;width:100%; color:#777; height:auto;}
	#feedback textarea { height:120px;}
	#feedback_button { display:inline-block;  padding:10px 15px; background:#fdb714; margin-top:-40px;letter-spacing:3px; left:-91px; top:85px; position:absolute;z-index:99; border:1px solid #3075bb; color:#054371; font-family:"Trajan Pro Regular"; cursor:pointer; font-size:16px; border-width:1px 1px 0;	transform: rotate(-90deg);-ms-transform: rotate(-90deg);-webkit-transform: rotate(-90deg);}
	#feedback_button:hover { background:#F7B022; box-shadow:0 0 5px 0 #CCCCCC;}
	#feedback_wrapper { padding:10px 15px 20px; position:fixed; top:50%; right:-392px; margin-top:-85px; background:#fdb714; border:1px solid #3075bb; border-width:1px 0 1px 1px;z-index:99999999; transition:all ease .3s}
	#feedback h2 { font-style:italic; font-size:18px; margin-bottom:10px;}
	#feedback_wrapper.active { margin-top:-145px; right:0; transition:all ease 1s}
	#feedback_wrapper.active #feedback_button { background:#3075bb; color:#ffffff;}
	#feedback_wrapper.active #feedback_button:hover { box-shadow:none; }
	#feedback textarea.red, #feedback input[type=email].red, #feedback input[type=text].red { border-color:#cc0000;}
	#feedback textarea.red::-webkit-input-placeholder, #feedback input[type=email].red::-webkit-input-placeholder, #feedback input[type=text].red::-webkit-input-placeholder { color:#cc0000 !important;}
	#feedback textarea.red:-moz-placeholder, #feedback input[type=email].red:-moz-placeholder, #feedback input[type=text].red:-moz-placeholder { color:#cc0000 !important;}
	#feedback textarea.red::-moz-placeholder, #feedback input[type=email].red::-moz-placeholder, #feedback input[type=text].red::-moz-placeholder { color:#cc0000 !important;}
	#feedback textarea.red:-ms-input-placeholder, #feedback input[type=email].red:-ms-input-placeholder, #feedback input[type=text].red:-ms-input-placeholder { color:#cc0000 !important;}
	
</style>
<script>
	jQuery(document).ready(function(e) {
      jQuery('#feedback_button').toggle(function(){
			jQuery('#feedback_wrapper').addClass('active');
		}, function (){
			jQuery('#feedback_wrapper').removeClass('active');
		});
		jQuery('#feedback_form').submit(function(){
			var flag = true;
			var f_email = jQuery(this).find('#feedback_email');
			var f_comment = $(this).find('#feedback_comment');
			if(f_email.val() == ""){
				f_email.addClass('red');
				flag=false;
			}else {
				f_email.removeClass('red');
			}
			if(f_comment.val() == ""){
				f_comment.addClass('red');
				flag=false;
			}else {
				f_comment.removeClass('red');
			}
			return flag;
		});
		jQuery('.feedback_el').focus( function(){			
			jQuery(this).removeClass('red');	
		});
	});
</script>
<div id="feedback_wrapper">
<div id="feedback_button">
	Feedback
</div>

<div id="feedback" class="modal" title="Website Feedback">
	<div class="forms">
   	<h2>Give us your feedback</h2>
   	<form id="feedback_form" action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
		<input type="text" id="feedback_name" name="feedback_name" placeholder="Your Name" class="feedback_el" value="<?php echo (Yii::app()->user->isGuest) ? '' : CHtml::value($member, 'name'); ?>">
      	<input type="email" name="feedback_email" id="feedback_email" placeholder="Your Email Address" class="feedback_el" value="<?php echo (Yii::app()->user->isGuest) ? '' : CHtml::value($member, 'email'); ?>">
         <textarea id="feedback_comment" name="feedback_comment" placeholder="Your feedback.." class="feedback_el"></textarea>
         <input type="submit" name="feedback_submit" id="feedback_submit" class="button blue" value="Submit">
      </form>
   </div>
</div>
</div>
<div id="feedback_response" style="border:1px solid #e3e3e3; padding:25px 20px 20px; box-shadow:0 0 5px 0 #ccc; position:fixed; top:50%; height:120px; width:260px; margin-top:-80px; margin-left:-100px; left:50%; background:#efefef;z-index:999; text-align:center; display:none;">
	<h2 style="margin-bottom:15px;">Thank you for your feedback</h2>
   <button class="button blue" id="feedback_close">Close</button>
</div>
<?php 

if(isset($_POST['feedback_submit'])){
	$to = "inquiry@batiqa.com";
	$headers = "From: <" .strip_tags($_POST['feedback_email']) .">". "\r\n";
	
	if(isset($_POST['feedback_name'])){
		if(!$_POST['feedback_name']==""){
			$headers = "From: ".strip_tags($_POST['feedback_name'])." <" .strip_tags($_POST['feedback_email']) .">". "\r\n";
		}
	}	
	$headers .= "Reply-To: ". $to . "\r\n";
	$headers .= "CC: support@cakrastudio.com\r\n";
	$headers .= "MIME-Version: 1.0\r\n";
	$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
	 	
	$subject = "Batiqa Website Feedback";
	
	$message = "".strip_tags($_POST['feedback_comment']);
	$c = mail( $to, $subject, $message, $headers );
	if($c){
		echo "<script>
	jQuery(document).ready(function(e) {
		jQuery('#feedback_response').show();
      jQuery('#feedback_close').bind('click', function(){
			jQuery('#feedback_response').fadeOut(500);	
		});
   });
</script>";
	}
}

?>