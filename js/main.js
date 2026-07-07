jQuery(document).ready(function(e) {
	jQuery('.map-child').click(function(){
	  jQuery.ajax({
		  type:"GET",
		  url:"process/setSession.php",
		  data:"&map="+jQuery(this).attr('alt'),
		  success: function(data){
			  location.href = "index.php?r=site/location";
		  }
	  });
  	});	
	jQuery('.map').maphilight();	
	jQuery('#menu li.location > a').click(function(e){
		e.preventDefault();
		jQuery.ajax({
		type:"GET",
		url:"process/setSession.php",
		data:"&map=location",
		success: function(data){
		  location.href = "index.php?r=site/location";
		}
	  });
	});
	
	
});
function changeLang(){
  jQuery.ajax({
	  type:"POST",
	  url:"process/changeLang.php",
	  success: function(data){
		  document.location.reload();
	  }		
  });	
}
function validateEmail(email){
	var errorMessages = new Array();		
	/*jQuery.post("process/checkmail.php", {"email" : email}, function(data) {
        if(data=="exist") return errorMessages.push("Email must be filled out.");
        else $("#subscribeHeader").submit();
    }, 'JSON');*/
	 /*jQuery.ajax({
		type: "POST",
		url:"process/checkmail.php",
		success: function(data) {
		if (data == "exist") 
			{
				alert("Terima kasih .");
			}

			return false;
			}
			});*/
	if (email == null || email == "") {
		errorMessages.push("Email must be filled out.");
	}
	else if (!isEmailValid(email)) {
		errorMessages.push("Email is not valid");
	}	
	
	/*else{
			jQuery.ajax({
			type: "POST",
			url: "batiqa2/process/check.php",
			data: 'email='+ email,
			cache: false,
			success: function(response){
		if(response == 1){
			//$('#Email').css('border', '3px #C33 solid');	
			//$('#tick').hide();
			//$('#cross').fadeIn();
				errorMessages.push("This user's email already exists.");
			}else{
			$('#Email').css('border', '3px #090 solid');
			$('#cross').hide();
			$('#tick').fadeIn();
				  }

		}
		});
	}*/
	

		
	
	
		
	if (errorMessages.length > 0) {
		var errors; 		
		errors = "<ul id=\"errors\">";
		for (i = 0 ; i < errorMessages.length ; i++) {
			errors += "<li style=\"color: red; font-size: 10px\">" + errorMessages[i] + "</li>";
		}
		errors += "</ul>";		
		document.getElementById("subscribeError").innerHTML = errors;
		document.getElementById("subscribeError").style.display = "inline-block";
		document.getElementById("Email").style.borderColor="#cc0000";
		document.getElementById("Email").style.background="#FFEEEE";
		return false;
	}
	else {	
		document.getElementById("subscribeError").innerHTML = "";
		return true;		
	}
}
function validateFooter(){
	var errorMessages = new Array();	
	var email = document.getElementById("EmailFooter").value;	
	if (email == null || email == "") {
		errorMessages.push("Email must be filled out.");
	}
	else if (!isEmailValid(email)) {
		errorMessages.push("Email is not valid");
	}	
	if (errorMessages.length > 0) {
		var errors; 		
		errors = "<ul id=\"errors\">";
		for (i = 0 ; i < errorMessages.length ; i++) {
			errors += "<li style=\"color: red; font-size: 10px\">" + errorMessages[i] + "</li>";
		}
		errors += "</ul>";		
		document.getElementById("subscribeErrorFooter").innerHTML = errors;
		document.getElementById("subscribeErrorFooter").style.display = "inline-block";
		document.getElementById("EmailFooter").style.borderColor="#cc0000";
		document.getElementById("EmailFooter").style.background="#FFEEEE";
		return false;
	}
	else {	
		document.getElementById("subscribeErrorFooter").innerHTML = "";
		return true;		
	}
}
function isEmailValid(email) {
	var pattern = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;	
	return pattern.test(email);
}