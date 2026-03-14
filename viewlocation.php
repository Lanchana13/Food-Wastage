<html>
	<head>
		<title>Google Map</title>
		<meta name="viewport" content="initial-scale=1.0">
		<meta charset="utf-8">
		<style>		  
		  #map { 
			height: 300px;	
			width: 600px;			
		  }		  
		</style>		
	</head>	
	<body>		
    <h1 align="center"><a href="alertforrec.php">Home</a></h1>
		<div style="padding:10px">
			<div id="map">
			  <p>&nbsp;</p>
			  <p>&nbsp;</p>
			</div>
		</div>
		
		<script type="text/javascript">
		var map;
	
		function initMap() {							
			var latitude = <?php 
                        
 $t1=$_GET["lg"];
		  		$t2=$_GET["lt"];
				
                                echo($t1);
			
?> // YOUR LATITUDE VALUE
			var longitude =<?php echo($t2); ?>
                           // 77.498145; // YOUR LONGITUDE VALUE
			
			var myLatLng = {lat: latitude, lng: longitude};
			
			map = new google.maps.Map(document.getElementById('map'), {
			  center: myLatLng,
			  zoom: 14					
			});
					
			var marker = new google.maps.Marker({
			  position: myLatLng,
			  map: map,
			  //title: 'Hello World'
			  
			  // setting latitude & longitude as title of the marker
			  // title is shown when you hover over the marker
			  title: latitude + ', ' + longitude 
			});			
		}
		</script>
		<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAWjQ21aNnbryUxEuV8qPFrKGaUtpULauM&callback=initMap"
		async defer></script>
	</body>	
</html>