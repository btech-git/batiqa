jQuery(document).ready(function(e) {
	jQuery('.map-child').click(function(){
	  jQuery.ajax({
		  type:"GET",
		  url:"../process/setSession.php",
		  data:"&map="+jQuery(this).attr('alt'),
		  success: function(data){
			  location.href = "../location.php";
		  }
	  });	  
  	});
	jQuery('.map').maphilight();	
});
function changeLang(){
  jQuery.ajax({
	  type:"POST",
	  url:"../process/changeLang.php",
	  success: function(data){
		  document.location.reload();
	  }		
  });	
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