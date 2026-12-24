<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
      <h4 class="modal-title" id="myModalLabel">Warehouse Master</h4>
    </div>
    <div class="modal-body">
      <form method="post" enctype="multipart-form/data">
        <div class="row">
          <div class="col-lg-12" style="margin-bottom:10px;">
            <div class="col-lg-5"> <b>Warehouse Name</b> </div>
            <input type="hidden" name="id_<?php echo $warehouse[0]['id']; ?>" id="id_<?php echo $warehouse[0]['id']; ?>" value="<?php echo $warehouse[0]['id']; ?>">
            <input type="hidden" name="status_id_<?php echo $warehouse[0]['id']; ?>" id="status_id_<?php echo $warehouse[0]['id']; ?>" value="<?php echo $warehouse[0]['status']; ?>">
            <div class="col-lg-7">
              <fieldset class="form-group">
                <input type="text" class="form-control" style="min-width:270px;" name="warehouse_name_<?php echo $warehouse[0]['id']; ?>" id="warehouse_name_<?php echo $warehouse[0]['id']; ?>" Placeholder="Please Enter Warehouse Name" value="<?php echo $warehouse[0]['warehouse_name']; ?>" onkeypress="return onlyAlphaNumeric(event)">
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12" style="margin-bottom:10px;">
            <div class="col-lg-5"> <b>Cab Number</b> </div>
            <div class="col-lg-7">
              <fieldset class="form-group">
                <input type="text" class="form-control" style="min-width:270px;" name="cab_number_<?php echo $warehouse[0]['id']; ?>" id="cab_number_<?php echo $warehouse[0]['id']; ?>" Placeholder="Please Enter Warehouse Name" value="<?php echo $warehouse[0]['cab_number']; ?>" onkeypress="return onlyAlphaNumeric(event)" maxlength="20">
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Warehouse Address</b> </div>
            <div class="col-lg-7" style="margin-bottom:10px;">
              <fieldset class="form-group">
                <input type="text" class="form-control" style="min-width:270px;"  name="warehouse_address_<?php echo $warehouse[0]['id']; ?>" id="warehouse_address_<?php echo $warehouse[0]['id']; ?>" Placeholder="Please Enter warehouse address" value="<?php echo $warehouse[0]['warehouse_address']; ?>" >
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Remarks</b> </div>
            <div class="col-lg-7">
              <fieldset class="form-group">
                <textarea rows="4" class="form-control"  style="min-width:270px;" placeholder="Remarks" name="remarks_<?php echo $warehouse[0]['id']; ?>" id="remarks_<?php echo $warehouse[0]['id']; ?>"><?php echo $warehouse[0]['remarks'] ?></textarea>
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Status</b> </div>
            <div class="col-lg-7">
              <div class="checkbox-toggle -large">
                <?php if($warehouse[0]['status']==1){ ?>
                <input type="checkbox" class="input1" name="status1_<?php echo $warehouse[0]['id']; ?>" id="status1_<?php echo $warehouse[0]['id']; ?>" checked >
                <label for="status1_<?php echo $warehouse[0]['id']; ?>"></label>
                <?php } else { ?>
                <input type="checkbox" class="input1_<?php echo $warehouse[0]['id']; ?>" name="status1_<?php echo $warehouse[0]['id']; ?>" id="status1_<?php echo $warehouse[0]['id']; ?>" >
                <label for="status1_<?php echo $warehouse[0]['id']; ?>"></label>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
      <button type="button"  name="update_<?php echo $warehouse[0]['id']; ?>" id="update_<?php echo $warehouse[0]['id']; ?>" class="btn btn-rounded btn-primary">Save Changes</button>
    </div>
  </div>
</div>

<script>
  var places = new google.maps.places.Autocomplete(document.getElementById('warehouse_address_<?php echo $warehouse[0]['id']; ?>'));
  
  google.maps.event.addListener(places,'place_changed', function () 
  {
    var place = places.getPlace();
    var address = place.formatted_address;
    var latitude = place.geometry.location.lat();
    var longitude = place.geometry.location.lng();
  });
  
   $( document ).on( "click", "#status1_<?php echo $warehouse[0]['id']; ?>", function(e) {

  if($(this).prop("checked") == true)
  {
    $("#status_id_<?php echo $warehouse[0]['id']; ?>").val(1);
  }
  else
  {
    $("#status_id_<?php echo $warehouse[0]['id']; ?>").val(0);
  }
});
$( document ).on( "click", "#update_<?php echo $warehouse[0]['id']; ?>", function(e) {        

  var id                = $("#id_<?php echo $warehouse[0]['id']; ?>").val(); 
  var warehouse_name    = $("#warehouse_name_<?php echo $warehouse[0]['id']; ?>").val();
  var cab_number        = $("#cab_number_<?php echo $warehouse[0]['id']; ?>").val();
  var warehouse_address = $("#warehouse_address_<?php echo $warehouse[0]['id']; ?>").val();
  var remarks           = $("#remarks_<?php echo $warehouse[0]['id']; ?>").val();
  var value2            = $("#status_id_<?php echo $warehouse[0]['id']; ?>").val();

/*
  <?php foreach($Check_Driver_Table as $CDT){ ?> 
  var CDT_Warehouse_Id="<?php echo $CDT['warehouse_id']; ?>";

  if(id==CDT_Warehouse_Id)
  {  
    swal(
    {
      title: "Already allocated to Driver!",
      text: "You Can Not Update this WareHouse.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>

  <?php foreach($Check_Product_Item as $CPI){ ?> 
  var CPI_Warehouse_Id="<?php echo $CPI['warehouse_id']; ?>";

  if(id==CPI_Warehouse_Id)
  {  
    swal(
    {
      title: "Already allocated to Products!",
      text: "You Can Not Update this WareHouse.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
  */        
  if(warehouse_name=="")
    {
       swal({
       title: "Please Enter Warehouse Name!",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });

    }
  else if(cab_number=="")
    {
       swal({
       title: "Please Enter Cab Number!",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });

    }
  else if(warehouse_address=="")
    {
           
       swal({
       title: "Please Enter Warehouse Address!",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });  

    }
  else
  {
      $.ajax({
         type: "POST",
         url: "<?php echo base_url();?>Warehouse_cntrl/warehouse_update", 
         data: {id:id,warehouse_name: warehouse_name,cab_number: cab_number, warehouse_address:warehouse_address, remarks: remarks, status:value2},
         success:function(data)
         {
              
              if(data==1)
                {
                   swal({
                     title: "Already Exist Warehouse Name, Please Change...",
                     type: "error",
                     confirmButtonClass: "btn-danger",
                     confirmButtonText: "Ok"
                     });
                }
             else
               {
                 swal({
                      title: "Warehouse Updated successfully!",
                      type: "success",
                       showConfirmButton: false,
                       timer: 1500
                    },
                    function(isConfirm)
                      {
                         location.reload();
                      }
                    );
                
              }  // End Of else..
              
         },
         error:function(data)
         {
         }
      });
      //End Ajax 

  }
        
    });
    //End Update 
  </script>