function createmap(ins,types,area, sortby, pagesize, lang){
	var task="";
	var query="";
	
	var language = lang;
	
	var opening, hotel_match1, hotel_match2, from_night, opening_soon;
	if(language=="id"){
		opening = "Dibuka";
		hotel_match1 = "Tidak ada Hotel yang sesuai dengan Kriteria Anda."
		hotel_match2 = "Hotel sesuai dengan Kriteria Anda.";
		from_night = "Mulai dari/Malam";
		opening_soon = "Segera<br>dibuka";
	}else {
		opening = "Opening";
		hotel_match1 = "No Hotel(s) match your search criteria."
		hotel_match2 = "Hotels match all of your search criteria.";
		from_night = "FROM/NIGHT";
		opening_soon = "Opening<br>Soon";
	}
	
	var showhotel = pagesize;
	
	if(ins==1){
		task="LISTING";
		query="task="+task;
	}else if(ins==2){
		task="UPDATE";
	}
		task="LISTING";
		var stationList;	
	
		var infoWnd;
		
		var sorting="";
		
		if(sortby==2){
			sorting="Name";
		}
		else if ( sortby==3){
			sorting="Price";
		}
		else {
			sorting="default";
		}
		
		bounds = new google.maps.LatLngBounds();
		var station, i, latlng;
		
		var ib = new InfoBox();
		
		//$.getScript('js/map.json',function(data){
			
		//Creates a map object.
		var mapDiv = document.getElementById("gmaps");
		mapCanvas = new google.maps.Map(mapDiv);
		mapCanvas.setMapTypeId(google.maps.MapTypeId.ROADMAP );
		
		infoWnd = new google.maps.InfoWindow();
			
		$.ajax({
			type: "GET",  
			url: "process/getData3.php",
			data: "&task="+task+"&q="+types+"&sort="+sorting, 
			beforeSend: function(){	
				$('.results').css({'opacity':'0.4'});
				$('.loading').show();
			},
			success: function(data) {  
				$('.loading').hide();	
				$('.results').css({'opacity':'1'});	
				$('.results').css({'webkit-opacity':'1'});
				$('.results').css({'filter':'alpha(opacity=100)'});
				stationList = $.parseJSON(data);
											
				for (i in stationList) {
				//Creates a marker
				station = stationList[i];
				latlng = new google.maps.LatLng(station.Lat, station.Long);
				bounds.extend(latlng);
				
				var priceHotel = "";
				if(station.HotelPublish==1){
					priceHotel = "IDR "+station.Price;
				}
				else
				{
					priceHotel = "coming soon"
				}
				
				var desc = "<div class='mark'><p>Name : "+station.Name+"</p><p>Price : "+priceHotel+"</p><p>Number of Rooms : "+station.GuestRoom+"</p><p>Number of Meeting Rooms : "+station.NumberOfMeetingRooms+"</p></div>"
				var datadesc= [];
				datadesc=[station.HotelCode,station.HotelName];
				
				var marker = createMarker(
					mapCanvas, latlng, station.Name, desc
					);	
					//createDataList(marker,datadesc);		 
				}			
				
				mapCanvas.fitBounds(bounds);			
				var dataList = $.parseJSON(data);
				if(!dataList){
					$('.search-result').html(hotel_match1);
					$('#gmaps').hide();
					$('.results').html("");
				}else{
					$('.results').html("");
					$('.search-result').show();
					for (i in dataList){
						dataview = dataList[i];
						var arraydata= [];
						arraydata = [dataview.ID, dataview.Name, dataview.HotelArea, dataview.Address1, dataview.Address2, dataview.Province, dataview.Price, dataview.Lat, dataview.Long, dataview.SwimmingPool, dataview.Internet, dataview.Gym, dataview.Spa, dataview.BusinessFacilities, dataview.FamilyorChildFriendly, dataview.Restaurant, dataview.NonSmokingRooms, dataview.SmokingArea, dataview.AirportTransfer, dataview.PetsAllowed, dataview.DisableFacilities, dataview.GolfCourse, dataview.HotelOpening];
						var temppath = "http://buking.cakrastudio.com/batiqa/images/hotels/";
						var tools = "";
					/*	var contents = "<li><article class='list'><div class='left'><a href=\"index.php?r=site/hotel&q="+dataview.ID+"\"><img src='\images/hotels/"+ dataview.thumb_0 + "'></a></div><div class='right'><div class='header'><h2><a href=\"index.php?r=site/hotel&q="+dataview.ID+"\">"+dataview.Name+"</a></h2><div class=\"facilities right\"><ul>"; */
					
						var contents = "<li><article class='list'><div class='left'><a href=\"index.php?r=site/hotel&q="+dataview.ID+"\"><img src='\http://buking.cakrastudio.com/batiqa/images/hotels/"+ dataview.thumb_0 + "'></a></div><div class='right'><div class='header'><h2><a href=\"index.php?r=site/hotel&q="+dataview.ID+"\">"+dataview.Name+"</a></h2><div class=\"facilities right\"><ul>";
						
						// Facilities 
						if (dataview.Breakfast==1) { contents += "<li><img src=\"images/icons/breakfast.png\" height=\"20\"></li>"; }
						if (dataview.Reception==1) { contents += "<li><img  src=\"images/icons/reception.png\" height=\"20\"></li>"; }				
						if (dataview.Wifi==1) { contents += "<li><img src=\"images/icons/wifi.png\" height=\"20\">"+"</li>"; }						 						
						if (dataview.Dinning==1) { contents += "<li><img src=\"images/icons/dinning.png\" height=\"20\"></li>"; }						
						if (dataview.BusinessCenter==1) { contents += "<li><img src=\"images/icons/business-center.png\" height=\"20\"></li>"; }
						if (dataview.MeetingRoom==1) { contents += "<li><img src=\"images/icons/meeting-room.png\" height=\"20\"></li>"; }
						if (dataview.Bed==1) { contents += "<li><img src=\"images/icons/bed.png\" height=\"20\"></li>"; }
						if (dataview.SwimmingPool==1) { contents += "<li><img src=\"images/icons/swimming-pool.png\" height=\"20\"></li>"; }
						if (dataview.Massage==1) { contents += "<li><img src=\"images/icons/message.png\" height=\"20\"></li>"; }
						if (dataview.HotelPublish==1) { tools ="<div class=\"tools right\"><p>"+opening+" :</p><h2>"+dataview.HotelOpening+"</h2><form onSubmit=\"return validate(this);\"><p>"+from_night+"</p><label>"+dataview.Price+"<span>IDR</span></label><br><input type=\"hidden\" value=\"300000\" name=\"price\"></form><!--<a href=\"#\" class=\"no-link\">Avaibility &amp; rates></a>--></div>"}
						else
							tools ="<div class=\"tools right\" style='text-align:right;'><form onSubmit=\"return validate(this);\"><label>"+opening_soon+"</label><br></form></div>";
						contents += "</ul><div class=\"clear\"></div></div></div><div class=\"clear\"></div><div class=\"content\">"+tools+"<address>	<p>"+dataview.Address1+"<br>"+dataview.Address2+"<br>"+dataview.City+"</p></address>l</div></div></article><div class=\"clear\"></div></li>";
						$('.results').append(contents);										
						$('.search-result').html(parseInt(i)+1+" "+hotel_match2);
					}														
					$('.results').quickPager({pageSize:showhotel});
					$('.results').append('<div style="position:absolute; top:50%; margin-top:-50px; left:50%; margin-left:-50px;display:none;" class="loading" ><img src="images/ajax-loader.gif" /></div>');	
					$('.results').css({'opacity':'1'});
					$('.loading').hide();
				}
			}
		});	
		
		
  
		// do something only the first time the map is loaded	  

				  
		function createMarker(map, latlng, title, description) {
			//Creates a marker
			var image = 'http://www.indojpg.com/images/676marker.png';
			var marker = new google.maps.Marker({
				position : latlng,
				map : map,
				title : title,	
				icon: image			
			});
			//marker.set('class','marker');
			var boxText = document.createElement("div");
        	
        	boxText.setAttribute('class','infobox')
			boxText.innerHTML = description;
                
        	var myOptions = {
                 content: boxText
                ,disableAutoPan: false
                ,maxWidth: 0				
                ,pixelOffset: new google.maps.Size(-120, 0)
                ,zIndex: null				
                ,boxStyle: { 
                  background: "url('images/tipbox.png') no-repeat top center",width:'240px'}
                ,closeBoxMargin: "8px"
                ,closeBoxURL: "http://www.google.com/intl/en_us/mapfiles/close.gif"
                ,infoBoxClearance: new google.maps.Size(1, 1)
                ,isHidden: false
                ,pane: "floatPane"
                ,enableEventPropagation: false
        	};		
			

			//The infoWindow is opened when the sidebar button is clicked
			google.maps.event.addListener(marker, "mouseover", function(){				
				 //infoWnd.setContent(description);
				// infoWnd.open(map, marker);
				 ib.close();	  
				 ib.setOptions(myOptions);    
       			 ib.open(map, this);
				 //mapCanvas.panTo(latlng);
				 //mapCanvas.setZoom(17);
			});
			google.maps.event.addListener(marker, "click", function(){				
				 //infoWnd.setContent(description);
				// infoWnd.open(map, marker);
				 ib.close();	  
				 ib.setOptions(myOptions);    
       			 ib.open(map, this);
				 mapCanvas.panTo(latlng);
				 mapCanvas.setZoom(17);
			});

			return marker;
		}
		//var ul = document.getElementById("dataList");
		//ul.innerHTML="";
		
		function createDataList(marker,desc) {
			//Creates a sidebar button
			
			
			var li = document.createElement("li");
			li.setAttribute('class','dataView');			
			var label = document.createElement("a");
			label.setAttribute('href','javascript:void(0)');
			var title = marker.getTitle();
			var dsc = desc;
			label.innerHTML =  "";
			            	
            
			li.appendChild(label);
			ul.appendChild(li);
			
			//Trigger a click event to marker when the button is clicked.
			google.maps.event.addDomListener(label, "mouseover", function(){
				google.maps.event.trigger(marker, "mouseover");
			});
			google.maps.event.addDomListener(label, "click", function(){
				google.maps.event.trigger(marker, "click");
			});
		}
}