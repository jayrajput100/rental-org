
<style>
/* Center the loader */
#loader {
  position: absolute;
  left: 50%;
  top: 50%;
  z-index: 1;
  width: 150px;
  height: 150px;
  margin: -75px 0 0 -75px;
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

#loaderdiv {
  display: none;
  text-align: center;
}
</style>
      <div id="loader"></div>

<div class="modal-dialog" role="document" id="loaderdiv">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
      <h4 class="modal-title" id="myModalLabel">Order Driver Allocate</h4>
    </div>
    <div class="modal-body">
      <form method="post" enctype="multipart-form/data">
        <div class="row" >
        <div class="col-lg-12" style="margin-bottom:10px;" >
          <div class="col-lg-4"> <b>Allocate Driver</b> </div>
          <div class="col-lg-8">
            <select id="driver_name_<?php echo $driver_data[0]['order_id']; ?>" name="driver_name_<?php echo $driver_data[0]['order_id']; ?>" class="form-control" style="width:100%;" >
              <option value="">--Select Driver--</option>
              <?php 
              foreach ($driver_data as $key=> $driver) {
                if(!$driver['warehouse_id']=="")
                {
               ?>
               <option id="dvDistance_<?php echo $driver_data[0]['order_id']."_".$driver['id'] ?>" value="<?php echo $driver['id']; ?>"><?php echo $driver['driver_first_name']." ".$driver['driver_last_name']." ( Distance Not Found )"; ?></option>
              <?php } } ?>
            </select>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
      <button type="button"  name="update_<?php echo $driver_data[0]['order_id']; ?>" id="update_<?php echo $driver_data[0]['order_id']; ?>" class="btn btn-rounded btn-primary">Save Changes</button>
    </div>
  </div>
</div>

<script type="text/javascript">

$( document ).ready(function() 
{
  var cars_Ref = firebase.database().ref('drivers/');

  function add_driver(data) {
    
  
  cars_Ref.child(data.key).child("location").once('value').then(function(mydata) {
    
    $.ajax({
       type: "POST",
       url:'<?php echo base_url();?>Order_cntrl/modal_view_driver_address',
       data:{id:data.key,lat:mydata.val().lat,lng:mydata.val().lng},
       success:function(data) {
        var data_loader;
        data_loader = setTimeout(showPage,0);
        function showPage() { 
          document.getElementById("loader").style.display = "none";
          document.getElementById("loaderdiv").style.display = "block";
        }  
       }
     });
   <?php  foreach ($driver_data as $key=> $driver) { ?>
   var id="<?php echo $driver['id']; ?>";
   var source="<?php echo $driver['address']; ?>";
   var driver_name="<?php echo $driver['driver_first_name']." ".$driver['driver_last_name']; ?>";
   if(id==data.key)
   {
    firebase_source(id,source,driver_name);
   }
    <?php } ?>
   
});

}

function firebase_source(id,source,driver_name)
{
  
  var destination = "<?php print_r($driver_data[0]['hospital_address'][0]['address']) ?>";
  
  var directionsDisplay;
  var directionsService = new google.maps.DirectionsService();

  //*********DISTANCE AND DURATION**********************
  var service = new google.maps.DistanceMatrixService();
                          
  service.getDistanceMatrix(
  {
    origins: [source],
    destinations: [destination],
    travelMode: google.maps.TravelMode.DRIVING,
    unitSystem: google.maps.UnitSystem.METRIC,
    avoidHighways: false,
    avoidTolls: false
  },
  function (response, status) 
  {
    if (status == google.maps.DistanceMatrixStatus.OK && response.rows[0].elements[0].status != "ZERO_RESULTS") 
    {
      var distance = driver_name + " (" + response.rows[0].elements[0].distance.text +", " + response.rows[0].elements[0].duration.text + ")";
      
        $("#dvDistance_<?php echo $driver_data[0]['order_id']; ?>_"+id).html(distance);

    } 
  });

}
cars_Ref.on('child_added', function (data) {
  add_driver(data);
});

// this event will be triggered on location change of any car...
cars_Ref.on('child_changed', function (data) {
  add_driver(data);
});
}); 

                 $( document ).on( "click", "#update_<?php echo $driver_data[0]['order_id'] ?>", function(e) {

                          var order_id="<?php echo $driver_data[0]['order_id'] ?>";
                          var driver_id=$("#driver_name_<?php echo $driver_data[0]['order_id'] ?>").val();
                           
                          var order_status_type="<?php print_r($driver_data[0]['hospital_address'][0]['order_status']) ?>";

                          if(driver_id=="")
                          {
                            swal({
                              title: "Please Select Driver...",
                              type: "error",
                              confirmButtonClass: "btn-danger",
                              confirmButtonText: "Ok"
                            });
                          }
                          else
                          {
                            if(order_status_type=="Pending")
                            {
                              //-Start----------For Pending Status----------------------
                              $.ajax(
                              {
                                type: "POST",
                                url: '<?php echo base_url();?>order_cntrl/driver_allocate_order',
                                data:{order_id:order_id,driver_id:driver_id},

                                success: function(data)
                                {
                                 
                                    //--Start-------is confirm allocation-----------------------------------
                                    swal(
                                    {
                                      title: "Are you sure Allocate Order?",
                                      text: "Items are not available in your warehouse !",
                                      type: "warning",
                                      showCancelButton: true,
                                      confirmButtonClass: "btn-success",
                                      confirmButtonText: "Yes",
                                      cancelButtonText: "No",
                                      closeOnConfirm: false,
                                      closeOnCancel: true
                                    },
                                    function(isConfirm) 
                                    {
                                      if (isConfirm) 
                                      {
                                        $.ajax(
                                        {
                                          type: "POST",
                                          url: '<?php echo base_url();?>order_cntrl/driver_allocate_confirm',
                                          data:
                                          {
                                            order_id:order_id,
                                            driver_id:driver_id
                                          },
                                          success: function (data) 
                                          {
                                              
                                           swal(
                                            {
                                              title: "Order Allocate!",
                                              text: "Your order is allocated",
                                              type: "success",
                                              showConfirmButton: false,
                                              timer: 1500
                                            },
                                            function(isConfirm) 
                                            {
                                              location.reload();
                                            });
                                          },
                                          error:function()
                                          {
                                            
                                          }
                                        });
                                      } 
                                    });
                                    //--End-------is confirm allocation-----------------------------------
                                  

                                 },
                                 error:function(data)
                                 {
                                 }
                              });
                              //-End----------For Pending Status----------------------
                            }
                            else if(order_status_type=="Pickup")
                            {
                              //-Start----------For Pickup Status----------------------
                              $.ajax(
                              {
                                type: "POST",
                                url: '<?php echo base_url();?>order_cntrl/allocate_pickup_to_driver_cntrl',
                                data:{order_id:order_id,driver_id:driver_id},

                                success: function(data)
                                {
                                  swal(
                                  {
                                    title: "Pickup allocate to driver successfully!",
                                    type: "success",
                                    showConfirmButton: false,
                                    timer: 1500
                                  },
                                  function(isConfirm)
                                  {
                                    location.reload();
                                  });
                                },
                                error:function(data)
                                {
                                }
                              });
                              //-End----------For Pickup Status----------------------
                            }
                          }
                        });     


                                    </script>