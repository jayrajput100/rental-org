<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
      <h4 class="modal-title" id="myModalLabel">Order Transfer #<?php echo $order_row[0]['id']; ?></h4>
    </div>
    <div class="modal-body">
      <form method="post" enctype="multipart-form/data">
        <div class="row">
        <div class="col-lg-12" style="margin-bottom:10px;">
          <div class="col-lg-4"><b>Ward To : </b></div>
          <div class="col-lg-8">
            <select id="transfer_ward_id<?php echo $order_row[0]['id']; ?>" name="transfer_ward_id<?php echo $order_row[0]['id']; ?>" class="form-control" style="width:100%;" onchange="fetch_bed(<?php echo $order_id ?>,<?php echo $hospital_id ?>,this.value)">
              <option  value=""> Select Ward </option>
              <?php foreach ($ward_data as $key => $WD) 
              { 
              ?>
              <option value="<?php echo $WD['id']; ?>"><?php echo $WD['hospital_ward_name']; ?></option>
              <?php 
              }
              ?>
            </select>
          </div>
        </div>
        
        <div class="col-lg-12" style="margin-bottom:10px;">
          <div class="col-lg-4"><b>Select Bed: </b></div>
          <div class="col-lg-8">
            <select id="transfer_bed_id<?php echo $order_row[0]['id']; ?>" name="transfer_bed_id<?php echo $order_row[0]['id']; ?>" class="form-control" style="width:100%;" onchange="fetch_ward_user(<?php echo $order_id ?>,<?php echo $hospital_id ?>)">
              <option value="-1">Select Bed</option>
            </select>
          </div>
        </div>
        <div class="col-lg-12" style="margin-bottom:10px;">
        <div class="col-lg-4"><b>Select User: </b></div>
          <div class="col-lg-8">
            <select id="transfer_user_id<?php echo $order_row[0]['id']; ?>" name="transfer_user_id<?php echo $order_row[0]['id']; ?>" class="form-control" style="width:100%;"  >
              <option value="-1">Select User</option>
            </select>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
      <button type="button"  name="send_transfer_request_<?php echo $order_row[0]['id']; ?>" id="send_transfer_request_<?php echo $order_row[0]['id']; ?>" class="btn btn-rounded btn-primary">Send Transfer Request</button>
    </div>
  </div>
</div>
<script type="text/javascript">
$(document).on("click","#send_transfer_request_<?php echo $order_row[0]['id']; ?>", function(e)   
{ 
  var order_id="<?php echo $order_row[0]['id']; ?>";
  var hospital_id="<?php echo $order_row[0]['hospital_id']; ?>";
  var from_ward_id="<?php echo $order_row[0]['ward_id']; ?>";
  var from_bed_id="<?php echo $order_row[0]['bed_id']; ?>";

  var to_ward_id=$("#transfer_ward_id<?php echo $order_row[0]['id']; ?>").val();
  var to_user_id=$('#transfer_user_id<?php echo $order_row[0]['id']; ?>').val();
  var to_bed_id=$('#transfer_bed_id<?php echo $order_row[0]['id']; ?>').val();
  

  if(from_ward_id=="-1" || from_ward_id=="")
  {
    swal({
      title: "From ward selection not found!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(to_ward_id=="-1" || to_ward_id=="")
  {
    swal({
      title: "Select Ward !!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(to_user_id=="-1" || to_user_id=="")
  {
    swal({
      title: "Select Ward User!!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(to_bed_id=="-1" || to_bed_id=="")
  {
    swal({
      title: "Select Bed Name !!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else
  {
    $.ajax(
    {
      type: "POST",
      url: '<?php echo base_url();?>Warduser_cntrl/order_transfer_request_cntrl',
      data:
      {
        order_id:order_id,
        from_ward_id:from_ward_id,
        to_ward_id:to_ward_id,
        hospital_id:hospital_id,
        from_bed_id:from_bed_id,
        to_bed_id:to_bed_id,
        to_user_id:to_user_id,
      },
      success: function (data) 
      {
        if(data==1) 
        {
          swal(
          {
            title: "Transfer request already registered!!",
            text: "Transfer",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"
          });
        }
        else
        {
          swal(
          {
            title: "Transfer request sent!!",
            text: "Transfer",
            type: "success",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm) 
          {
            location.reload();
          });
        }
      },
      error:function()
      {
        
      }
    });
  }
});
function fetch_ward_user(order_id,hospital_id)
{
  var html='';
  var ward_id=$("#transfer_ward_id"+order_id).val();  
  $.ajax(
  {
    url: "<?php echo base_url(); ?>Warduser_cntrl/onchange_ward_name_cntrl",
    type: "POST",
    data: 
    {
      hospital_id:hospital_id,
      ward_id:ward_id    
    },
    success:function(data)
    {
      $("#transfer_user_id"+order_id).val();  
  
      var result=$.parseJSON(data);
      //alert(JSON.stringify(result));
      html='<option value="-1">Select User</option>'

      $( result ).each(function(k,v ) 
      {
        html +='<option value='+v['id']+'>'+v['firstname']+' '+v['lastname']+'</option>';           
      });
      
      $("#transfer_user_id"+order_id).empty().append(html);
      //$("#transfer_bed_id"+order_id).empty().append('<option value="-1">Select Bed</option>');
    },
    error:function(data)
    {
    }
  });
}
function fetch_bed(order_id,hospital_id,ward_id)
{
 // var user_id=$('#transfer_user_id<?php echo $order_row['id']; ?>').val();

  var html='';
    
  $.ajax(
  {
    url: "<?php echo base_url(); ?>Driver_cntrl/onchange_driver_user_fetch_bed",
    type: "POST",
    data: 
    {
      order_id:order_id,
      hospital_id:hospital_id,
      ward_id:ward_id    
    },
    success:function(data)
    {
      $("#transfer_bed_id"+order_id).val();  
      var result=$.parseJSON(data);
      html='<option value="-1">Select Bed</option>'

      $( result ).each(function(k,v ) 
      {
        
          html +='<option value='+v['id']+'>'+v['bed_name']+'</option>';             
       
      });
      $("#transfer_bed_id"+order_id).empty().append(html);
    },
    error:function(data)
    {
    }
  });
}
</script>
