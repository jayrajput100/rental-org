<?php foreach ($mytransfer_data as $key => $MTD) { ?>
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
  <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
  <h4 class="modal-title" id="myModalLabel">Order Transfer  #<?php echo $MTD['id']; ?></h4>
</div>
<div class="modal-body">
  <form method="post" enctype="multipart-form/data">
    <div class="row">
    <div class="col-lg-12" style="margin-bottom:10px;">
      <div class="col-lg-4"><b>Ward To : </b></div>
      <div class="col-lg-8">
        <select id="transfer_ward_id<?php echo $MTD['id']; ?>" name="transfer_ward_id<?php echo $MTD['id']; ?>" class="form-control" style="width:100%;" onchange="fetch_bed('<?php echo $MTD['id']; ?>','<?php echo $MTD['hospital_id']; ?>',this.value)">
          <option  value="">  Select Ward  </option>
          <?php foreach ($ward_data as $key => $WD) 
          { 
          ?>
          <option <?php if ($mytransfer_data[0]['to_ward_id'] == $WD['id']) {echo "Selected";} else {echo "";}?> value="<?php echo $WD['id']; ?>"> <?php echo $WD['hospital_ward_name']; ?> </option>
           
          <?php 
          }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-12" style="margin-bottom:10px;">
      <div class="col-lg-4"><b>Select Bed: </b></div>
      <div class="col-lg-8">
        <select id="transfer_bed_id<?php echo $MTD['id']; ?>" name="transfer_bed_id<?php echo $MTD['id']; ?>" class="form-control" style="width:100%;" onchange="fetch_ward_user(<?php echo $MTD['id']; ?>,<?php echo $MTD['hospital_id']; ?>,this.value)">
          <option value="-1">Select Bed</option>
          <?php foreach ($beds_data as $key => $BD) 
          { 
          ?>
          <option <?php if ($mytransfer_data[0]['to_bed_id'] == $BD['id']) {echo "Selected";} else {echo "";}?> value="<?php echo $BD['id']; ?>"> <?php echo $BD['bed_name']; ?> </option>
          <?php 
          }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-12" style="margin-bottom:10px;">
      <div class="col-lg-4"><b>Select User: </b></div>
      <div class="col-lg-8">
        <select id="transfer_user_id<?php echo $MTD['id']; ?>" name="transfer_user_id<?php echo $MTD['id']; ?>" class="form-control" style="width:100%;" >
          <option value="-1">Select User</option>
          <?php foreach ($user_data as $key => $UD) 
          { 
          ?>
          <option <?php if ($mytransfer_data[0]['to_user_id'] == $UD['id']) {echo "Selected";} else {echo "";}?> value="<?php echo $UD['id']; ?>"> <?php echo $UD['firstname'].' '.$UD['lastname']; ?> </option>
          <?php 
          }
          ?>
        </select>
      </div>
    </div>
    
  </div>
  </form>
</div>
<div class="modal-footer">
  <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
  <button type="button"  name="edit_transfer_request_<?php echo $MTD['id']; ?>" id="edit_transfer_request_<?php echo $MTD['id']; ?>" class="btn btn-rounded btn-primary">Send Transfer Request</button>
</div>
</div>
</div>
<?php } ?>
<script type="text/javascript">
<?php foreach ($mytransfer_data as $key => $MTD) { ?>
  //--Start-------------Allocate Driver Pending Order---------------------------------------
$( document ).on( "click", "#edit_transfer_request_<?php echo $MTD['id']; ?>", function(e)
{ 
  var record_id="<?php echo $MTD['id']; ?>";
  var order_id="<?php echo $MTD['old_order_id']; ?>";
  var hospital_id="<?php echo $MTD['hospital_id']; ?>";
  
  var from_ward_id="<?php echo $MTD['from_ward_id']; ?>";
  var to_ward_id="<?php echo $MTD['to_ward_id']; ?>";

  var from_bed_id="<?php echo $MTD['from_bed_id']; ?>";
  var to_bed_id="<?php echo $MTD['to_bed_id']; ?>";
  
  var updated_ward_id=$("#transfer_ward_id<?php echo $MTD['id']; ?>").val();
  var updated_user_id=$('#transfer_user_id<?php echo $MTD['id']; ?>').val();
  var updated_bed_id=$('#transfer_bed_id<?php echo $MTD['id']; ?>').val();

  if(updated_ward_id=="" || updated_ward_id=="-1")
  {
    swal(
    {
      title: "Select Ward !!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(updated_user_id=="" || updated_user_id=="-1")
  {
    swal(
    {
      title: "Select WardUser !!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(to_bed_id=="" || to_bed_id=="-1")
  {
    swal(
    {
      title: "Select BedName !!",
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
      url: '<?php echo base_url();?>Warduser_cntrl/order_transfer_edit_Cntrl',
      data:
      {
        record_id:record_id,
        order_id:order_id,
        hospital_id:hospital_id,
        from_ward_id:from_ward_id,
        to_ward_id:to_ward_id,
        from_bed_id:from_bed_id,
        to_bed_id:to_bed_id,
        updated_ward_id:updated_ward_id,
        updated_user_id:updated_user_id,
        updated_bed_id:updated_bed_id
      },
      success: function (data) 
      {
        swal(
        {
          title: "Transfer ward update!",
          text: "Ward Updated",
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

//--End-------------Allocate Driver Pending Order---------------------------------------

<?php } ?>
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
  var html2='<option value="-1">Select User</option>';  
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
      $("#transfer_user_id"+order_id).empty().append(html2);
    },
    error:function(data)
    {
    }
  });
}
</script>