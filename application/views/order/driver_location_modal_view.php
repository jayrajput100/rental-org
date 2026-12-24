<style>

#driver_direction { width: 100%; height: 400px; top: 0; left: 0; right: 0; bottom: 0;display: none;
  text-align: center; }
/* Center the loader */
#loader {
  position: absolute;
  left: 50%;
  top: 50%;
  z-index: 1;
  width: 150px;
  height: 150px;
  margin-left:0%;
  border: 4px solid #f3f3f3;
  border-radius: 50%;
  border-top: 4px solid #000;
  width: 30px;
  height: 30px;
  -webkit-animation: spin 2s linear infinite;
  animation: spin 2s linear infinite;
}
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}
@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Add animation to "page content" */
.animate-bottom {
  position: relative;
  -webkit-animation-name: animatebottom;
  -webkit-animation-duration: 1s;
  animation-name: animatebottom;
  animation-duration: 1s
}

@-webkit-keyframes animatebottom {
  from { bottom:-100px; opacity:0 } 
  to { bottom:0px; opacity:1 }
}

@keyframes animatebottom { 
  from{ bottom:-100px; opacity:0 } 
  to{ bottom:0; opacity:1 }
}
</style>

<div id="loader"></div>
<div class="modal-dialog modal-lg" role="document" id="driver_direction">
  <div class="modal-content">
    <div class="modal-header" style="font-size: 20px;">
      <div class="row">
        <div class="col-lg-4">
           <span><i class="fa fa-hospital-o blue"></i> <?php print_r($driver_location[0]['hospital_name']); ?> </span>
        </div>
        <div class="col-lg-4">
          <span><i class="fa fa-car red"></i> <?php echo $driver_location[0]['name']; ?> </span>
        </div>
        <div class="col-lg-4">
          <span><i class="fa fa-location-arrow green"></i> <span id="distance<?php echo $driver_location[0]['order_id']; ?>">Location Not Found</span> </span>
        </div>
      </div>          
    </div>
                        
    <div class="modal-body">
      <div class="tab-content">
     
          <input type="hidden" name="end" id="end" value="<?php echo trim($driver_location[0]['address']); ?>">

          <div id="map_canvas" style="width: 100%; height: 450px; padding:0;margin:0"></div>
       
       </div>
    </div>
      <div class="modal-footer">
       <button type="submit" id="submit" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>

      </div>
    </div>
  </div>
</div>

<script>
 var cars_Ref = firebase.database().ref('drivers/<?php echo $driver_location[0]['driver_id']; ?>');
 var data_loader;
     data_loader = setTimeout(showPage,1000);
     function showPage() { 
      document.getElementById("loader").style.display = "none";
      document.getElementById("driver_direction").style.display = "block";
     }
 var MAP,
DIRECTIONSRENDERER1,infoWindow;
var markers=[];
var mapOptions = {
    
    center: new google.maps.LatLng(38.8282, -98.5795),
    styles: [{
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#f5f5f5"
      }
    ]
  },
  {
    "elementType": "labels.icon",
    "stylers": [
      {
        "visibility": "off"
      }
    ]
  },
  {
    "elementType": "labels.text.fill",
    "stylers": [
      {
        "color": "#616161"
      }
    ]
  },
  {
    "elementType": "labels.text.stroke",
    "stylers": [
      {
        "color": "#f5f5f5"
      }
    ]
  },
  {
    "featureType": "administrative.land_parcel",
    "elementType": "labels.text.fill",
    "stylers": [
      {
        "color": "#bdbdbd"
      }
    ]
  },
  {
    "featureType": "poi",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#eeeeee"
      }
    ]
  },
  {
    "featureType": "poi",
    "elementType": "labels.text.fill",
    "stylers": [
      {
        "color": "#757575"
      }
    ]
  },
  {
    "featureType": "poi.park",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#e5e5e5"
      }
    ]
  },
  {
    "featureType": "poi.park",
    "elementType": "labels.text.fill",
    "stylers": [
      {
        "color": "#9e9e9e"
      }
    ]
  },
  {
    "featureType": "road",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#ffffff"
      }
    ]
  },
  {
    "featureType": "road.arterial",
    "elementType": "labels.text.fill",
    "stylers": [
      {
        "color": "#757575"
      }
    ]
  },
  {
    "featureType": "road.highway",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#dadada"
      }
    ]
  },
  {
    "featureType": "road.highway",
    "elementType": "labels.text.fill",
    "stylers": [
      {
        "color": "#616161"
      }
    ]
  },
  {
    "featureType": "road.local",
    "elementType": "labels.text.fill",
    "stylers": [
      {
        "color": "#9e9e9e"
      }
    ]
  },
  {
    "featureType": "transit.line",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#e5e5e5"
      }
    ]
  },
  {
    "featureType": "transit.station",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#eeeeee"
      }
    ]
  },
  {
    "featureType": "water",
    "elementType": "geometry",
    "stylers": [
      {
        "color": "#c9c9c9"
      }
    ]
  },
  {
    "featureType": "water",
    "elementType": "labels.text.fill",
    "stylers": [
      {
        "color": "#9e9e9e"
      }
    ]
  }]
  };
  //Make the map
  MAP = new google.maps.Map(document.getElementById('map_canvas'), mapOptions);
  
  infoWindow = new google.maps.InfoWindow;
 
  var icons = {
      start:{
      path: "M17.402,0H5.643C2.526,0,0,3.467,0,6.584v34.804c0,3.116,2.526,5.644,5.643,5.644h11.759c3.116,0,5.644-2.527,5.644-5.644 V6.584C23.044,3.467,20.518,0,17.402,0z M22.057,14.188v11.665l-2.729,0.351v-4.806L22.057,14.188z M20.625,10.773 c-1.016,3.9-2.219,8.51-2.219,8.51H4.638l-2.222-8.51C2.417,10.773,11.3,7.755,20.625,10.773z M3.748,21.713v4.492l-2.73-0.349 V14.502L3.748,21.713z M1.018,37.938V27.579l2.73,0.343v8.196L1.018,37.938z M2.575,40.882l2.218-3.336h13.771l2.219,3.336H2.575z M19.328,35.805v-7.872l2.729-0.355v10.048L19.328,35.805z",
      scale: .7,
      strokeColor: '#9c9c9c',
      strokeWeight: .10,
      fillOpacity: 1,
      fillColor: '#C21F25',
      offset: '100%',
      anchor: new google.maps.Point(10, 25) // orig 10,50 back of car, 10,0 front of car, 10,25 center of car
    },
  end:{
      url:'<?php echo base_url(); ?>asset/img/icon/hospital_icon.png',
      scaledSize: new google.maps.Size(35, 40)
  }
 };

  DIRECTIONSRENDERER1 = new google.maps.DirectionsRenderer({
    map: MAP,   
    suppressMarkers: true
  });
    
function AddDriver(data)
{
var d=0.1;
var numDeltas=100;
var delay = 10;
var i = 0;
var deltaLat;
var deltaLng;
var polyline,poly2;
var marker;
  cars_Ref.child("location").once('value').then(function(mydata) { 
    var firebase_lat=mydata.val().lat;
    var firebase_lng=mydata.val().lng;

    $.ajax({
       type: "POST",
       url:'<?php echo base_url();?>Order_cntrl/modal_view_driver_map',
       data:{id:<?php echo $driver_location[0]['driver_id']; ?>,lat:firebase_lat,lng:firebase_lng},
       success:function(data) { 
        result=$.parseJSON(data);
        $.each(result,function(k,v){
         var address=v['address'];
         
         var previous_lat=v['lat'];
         var previous_lng=v['lng'];
         firebase_map(address,previous_lat,previous_lng); 
         data_loader = setTimeout(showPage,0);
        })
       }
     
     });
function firebase_map(address,previous_lat,previous_lng)
{
  polyline = new google.maps.Polyline({
    path: [],
    strokeColor: '#00a8ff',
    strokeWeight: 0
  });
  poly2 = new google.maps.Polyline({
    path: [],
    strokeColor: '#00a8ff',
    strokeWeight: 0
  });
var start_address=address;

var end_address = $('#end').val();
var locations=[[start_address],[end_address]];

getDirections(locations, displayDirections1);
 
  function displayDirections1(result, status) {
    
  DIRECTIONSRENDERER1.setDirections(result);
  var bounds = new google.maps.LatLngBounds();
  var route = result.routes[0];
  
      startLocation = new Object();
      endLocation = new Object();

      // For each route, display summary information.
      var path = result.routes[0].overview_path;
     
      var legs = result.routes[0].legs;
      for (i = 0; i < legs.length; i++) {
        if (i === 0) {
          startLocation.latlng = legs[i].start_location;
          startLocation.address = legs[i].start_address;
        }
        endLocation.latlng = legs[i].end_location;
        endLocation.address = legs[i].end_address;
        var steps = legs[i].steps;
        for (j = 0; j < steps.length; j++) {
          var nextSegment = steps[j].path;

          for (k = 0; k < nextSegment.length; k++) {
            polyline.getPath().push(nextSegment[k]);
            bounds.extend(nextSegment[k]);
          }
        }
      }
      polyline.setMap(MAP);
      MAP.fitBounds(bounds);
      
      makeMarker1(legs[0].start_location,icons.start,start_address);
      makeMarker(legs[0].end_location, icons.end,end_address);  
  }
  function makeMarker( position, icon, title) {
    
    var infowincontent = document.createElement('div');
    var text = document.createElement('text');
        text.textContent = title;
        infowincontent.appendChild(text); 
       
    marker=new google.maps.Marker({
      position: position,
      map: MAP,
      title: title,
    });
    
    marker.setIcon(icon);
    
    marker.setPosition(endLocation.latlng);

    marker.addListener('click', function() {
      infoWindow.setContent(infowincontent);
      infoWindow.open(MAP, marker);
      MAP.setZoom(20);
      MAP.setCenter(position);
    });
  }

  function makeMarker1( position, icon, title) {
    
    var infowincontent = document.createElement('div');
    var text = document.createElement('text');
        text.textContent = title;
        infowincontent.appendChild(text); 
       
    marker=new google.maps.Marker({
      position: position,
      map: MAP,
      title: title,
    });
    var lastPosn = polyline.getPath().getAt(0);
    var p = polyline.GetPointAtDistance(d);
    var heading = google.maps.geometry.spherical.computeHeading(lastPosn, p);
        icon.rotation = heading;
       
    markers = marker; // add marker in the markers array...
    markers.setIcon(icon);

    markers.setPosition(position);

    markers.addListener('click', function() {
      infoWindow.setContent(infowincontent);
      infoWindow.open(MAP, markers);
      MAP.setZoom(20);
      MAP.setCenter(position);
    });
   
    var result=p.toString();
    var latlng1=result.split("(");
    var latlng2=latlng1[1].split(")");
    var latlng3=latlng2[0].split(",");
   
    var result = [latlng3[0],latlng3[1]];
    
    transition(result);
  }
  var position_location=[parseFloat(previous_lat),parseFloat(previous_lng)];
  function transition(result){
    i = 0;
    deltaLat = (result[0] - position_location[0])/numDeltas;
    deltaLng = (result[1] - position_location[1])/numDeltas;
   
    moveMarker();
  }
 
function moveMarker(){
  if(i!==numDeltas){
    position_location[0] += deltaLat;
    position_location[1] += deltaLng;
    var latlng = new google.maps.LatLng(position_location[0], position_location[1]);
    i++;
    markers.setPosition(latlng);
    setTimeout(moveMarker, delay);
  }
}

  function getDirections(location, displayCallback) {
  
   var request = {
    travelMode: google.maps.TravelMode.DRIVING,
    origin: start_address,
    destination: end_address
   };

   var service = new google.maps.DirectionsService();
   service.route(request, displayCallback);
  }

  var service = new google.maps.DistanceMatrixService();
      service.getDistanceMatrix({
        origins: [start_address],
        destinations: [end_address],
        travelMode: google.maps.TravelMode.DRIVING,
        unitSystem: google.maps.UnitSystem.METRIC,
        avoidHighways: false,
        avoidTolls: false
      }, function (response, status) {
      if (status == google.maps.DistanceMatrixStatus.OK && response.rows[0].elements[0].status != "ZERO_RESULTS") {
        var distance = response.rows[0].elements[0].distance.text;
        var duration = response.rows[0].elements[0].duration.text;
        var dvDistance = document.getElementById("distance<?php echo $driver_location[0]['order_id']; ?>");
        dvDistance.innerHTML = "";
        dvDistance.innerHTML += distance +" ("+ duration +")";
      }  
     });
  }
});
}
cars_Ref.on('child_added', function (data) {
    AddDriver(data);
});

cars_Ref.on('child_changed', function (data) {
  markers.setMap(null);
  markers = [];
  AddDriver(data);
});


// === first support methods that don't (yet) exist in v3
google.maps.LatLng.prototype.distanceFrom = function(newLatLng) {
  var EarthRadiusMeters = 6378137.0; // meters
  
  var lat1 = this.lat();
  var lon1 = this.lng();
  var lat2 = newLatLng.lat();
  var lon2 = newLatLng.lng();
  var dLat = (lat2 - lat1) * Math.PI / 180;
  var dLon = (lon2 - lon1) * Math.PI / 180;
  var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) * Math.sin(dLon / 2);
  var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  var d = EarthRadiusMeters * c;
  return d;
}

google.maps.LatLng.prototype.latRadians = function() {
  return this.lat() * Math.PI / 180;
}

google.maps.LatLng.prototype.lngRadians = function() {
  return this.lng() * Math.PI / 180;
}

// === A method which returns the length of a path in metres ===
google.maps.Polygon.prototype.Distance = function() {
  var dist = 0;
  for (var i = 1; i < this.getPath().getLength(); i++) {
    dist += this.getPath().getAt(i).distanceFrom(this.getPath().getAt(i - 1));
  }
  return dist;
}

// === A method which returns a GLatLng of a point a given distance along the path ===
// === Returns null if the path is shorter than the specified distance ===
google.maps.Polygon.prototype.GetPointAtDistance = function(metres) {
  // some awkward special cases
  if (metres == 0) return this.getPath().getAt(0);
  if (metres < 0) return null;
  if (this.getPath().getLength() < 2) return null;
  var dist = 0;
  var olddist = 0;
  for (var i = 1;
    (i < this.getPath().getLength() && dist < metres); i++) {
    olddist = dist;
    dist += this.getPath().getAt(i).distanceFrom(this.getPath().getAt(i - 1));
  }
  if (dist < metres) {
    return null;
  }
  var p1 = this.getPath().getAt(i - 2);
  var p2 = this.getPath().getAt(i - 1);
  var m = (metres - olddist) / (dist - olddist);
  return new google.maps.LatLng(p1.lat() + (p2.lat() - p1.lat()) * m, p1.lng() + (p2.lng() - p1.lng()) * m);
}

// === A method which returns an array of GLatLngs of points a given interval along the path ===
google.maps.Polygon.prototype.GetPointsAtDistance = function(metres) {
  var next = metres;
  var points = [];
  // some awkward special cases
  if (metres <= 0) return points;
  var dist = 0;
  var olddist = 0;
  for (var i = 1;
    (i < this.getPath().getLength()); i++) {
    olddist = dist;
    dist += this.getPath().getAt(i).distanceFrom(this.getPath().getAt(i - 1));
    while (dist > next) {
      var p1 = this.getPath().getAt(i - 1);
      var p2 = this.getPath().getAt(i);
      var m = (next - olddist) / (dist - olddist);
      points.push(new google.maps.LatLng(p1.lat() + (p2.lat() - p1.lat()) * m, p1.lng() + (p2.lng() - p1.lng()) * m));
      next += metres;
    }
  }
  return points;
}

// === A method which returns the Vertex number at a given distance along the path ===
// === Returns null if the path is shorter than the specified distance ===
google.maps.Polygon.prototype.GetIndexAtDistance = function(metres) {
    // some awkward special cases
    if (metres == 0) return this.getPath().getAt(0);
    if (metres < 0) return null;
    var dist = 0;
    var olddist = 0;
    for (var i = 1;
      (i < this.getPath().getLength() && dist < metres); i++) {
      olddist = dist;
      dist += this.getPath().getAt(i).distanceFrom(this.getPath().getAt(i - 1));
    }
    if (dist < metres) {
      return null;
    }
    return i;
  }
  // === Copy all the above functions to GPolyline ===
google.maps.Polyline.prototype.Distance = google.maps.Polygon.prototype.Distance;
google.maps.Polyline.prototype.GetPointAtDistance = google.maps.Polygon.prototype.GetPointAtDistance;
google.maps.Polyline.prototype.GetPointsAtDistance = google.maps.Polygon.prototype.GetPointsAtDistance;
google.maps.Polyline.prototype.GetIndexAtDistance = google.maps.Polygon.prototype.GetIndexAtDistance;

</script>
