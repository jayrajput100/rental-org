<style>
#driver_location { width: 100%; height: 400px; top: 0; left: 0; right: 0; bottom: 0;display: none;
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
<div class="modal-dialog modal-lg" role="document" id="driver_location">
  <div class="modal-content">
    <div class="modal-header" style="font-size: 20px;">
      <div class="row">
       
        <div class="col-lg-4">
          <span><i class="fa fa-car red"></i> <?php echo $driver_location[0]['name']; ?></span>
        </div>
        <div class="col-lg-8">
          <span><i class="fa fa-location-arrow green"></i> <span id="distance<?php echo $driver_location[0]['id']; ?>">Location Not Found</span> </span>
        </div>
      </div>         
    </div>
                        
    <div class="modal-body">
      <div class="tab-content">
         
          <div id="map_canvas" style="width: 100%; height: 450px; padding:0;margin:0"></div>
       
       </div>
    </div>
      <div class="modal-footer">
       <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
// markers array to store all the markers, so that we could remove marker when any car goes offline and its data will be remove from realtime database...
var map;
var infoWindow;
var markers = [];
function initMap() { // Google Map Initialization... 
 


  infoWindow = new google.maps.InfoWindow;

    map = new google.maps.Map(document.getElementById('map_canvas'), {
      styles: [
          {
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
          }
],
center: new google.maps.LatLng(38.8282, -98.5795),
  mapTypeId: 'terrain',
});

}
initMap();

// This Function will create a car icon with angle and add/display that marker on the map
function AddDriver(data) {
  var data_loader;
var numDeltas = 100;
var delay = 10;
var i = 0;
var deltaLat;
var deltaLng;
var marker;
   cars_Ref.child("location").once('value').then(function(mydata) {
     var firebase_lat=parseFloat(mydata.val().lat);
     var firebase_lng=parseFloat(mydata.val().lng);
     var latlng = { lat: firebase_lat, lng:firebase_lng };
     var latlngbound=new google.maps.LatLng(latlng);
     $.ajax({
       type: "POST",
       url:'<?php echo base_url();?>Driver_cntrl/driver_location_tracking',
       data:{id:<?php echo $driver_location[0]['id']; ?>,lat:firebase_lat,lng:firebase_lng},
       success:function(data) { 
        result=$.parseJSON(data);
        $.each(result,function(k,v){
          var photo=v['photo'];
          var address=v['address'];
          var driver_name=v['driver_name'];
          var previous_lat=v['lat'];
          var previous_lng=v['lng']; 
         
          main_data(photo,address,driver_name,previous_lat,previous_lng);
          
          var dvDistance = document.getElementById("distance<?php echo $driver_location[0]['id']; ?>");
          dvDistance.innerHTML = "";
          dvDistance.innerHTML += address;
        });
        
        data_loader = setTimeout(showPage,0);
       }
     });
     
    function main_data(photo,address,driver_name,previous_lat,previous_lng)
    {  
      
      var infowincontent = document.createElement('div');
      var strong = document.createElement('strong');
          strong.textContent =driver_name;
          infowincontent.appendChild(strong);
          infowincontent.appendChild(document.createElement('br'));
      var text = document.createElement('text');
          text.textContent = address;
          infowincontent.appendChild(text); 

      var icon = { // car icon
        url:'../'+photo,
        scaledSize: new google.maps.Size(40, 40),
        labelOrigin: new google.maps.Point(20, 50),
      };

      marker = new google.maps.Marker({
        position:latlngbound,
        icon: icon,
        map: map,
        label: {
            text: ''+driver_name+'',
            color: "#eb3a44",
            background: "#fee1d7",
            fontWeight: "bold",
        },
      });

      markers[<?php echo $driver_location[0]['id']; ?>]=marker; // add marker in the markers array...
      marker.addListener('click', function() {
      infoWindow.setContent(infowincontent);
      infoWindow.open(map, marker);
    });
   
    map.setZoom(18);

    
     var result=[firebase_lat,firebase_lng];
     var position_location=[parseFloat(previous_lat),parseFloat(previous_lng)];
     
     transition(result);
     function transition(result)
     {
       i = 0;
       deltaLat = (result[0] - position_location[0])/numDeltas;
       deltaLng = (result[1] - position_location[1])/numDeltas;
       moveMarker();
     }
     
     function moveMarker()
     {
      if(i!=numDeltas){
       position_location[0] += deltaLat;
       position_location[1] += deltaLng;
 
       var latlng = new google.maps.LatLng(position_location[0], position_location[1]);
       
       markers[<?php echo $driver_location[0]['id']; ?>].setPosition(latlng);

       markers[<?php echo $driver_location[0]['id']; ?>].addListener('click', function() {
         map.setZoom(20);
         map.setCenter(latlng);
       });
       
       map.setCenter(latlng);
       
         i++;
         setTimeout(moveMarker, delay);
       }
     } 
}
  });

}

// get firebase database reference...
var cars_Ref = firebase.database().ref('drivers/<?php echo $driver_location[0]['id']; ?>');
// this event will be triggered when a new object will be added in the database...
    data_loader = setTimeout(showPage,1000);
    function showPage() { 
      document.getElementById("loader").style.display = "none";
      document.getElementById("driver_location").style.display = "block";
    }
cars_Ref.on('child_added', function (data) {
  
  AddDriver(data);

});

// this event will be triggered on location change of any car...
cars_Ref.on('child_changed', function (data) {
  
  markers[<?php echo $driver_location[0]['id']; ?>].setMap(null);
  markers=[];
  AddDriver(data);
});

// If any car goes offline then this event will get triggered and we'll remove the marker of that car...  
cars_Ref.on('child_removed', function (data) {
  markers[<?php echo $driver_location[0]['id']; ?>].setMap(null);
  markers=[];
});

</script>