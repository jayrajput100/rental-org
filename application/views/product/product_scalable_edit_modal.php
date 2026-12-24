<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
      <h4 class="modal-title" id="myModalLabel">Product Scalable Update</h4>  
    </div>
    
    <div class="modal-body">
      <form method="post" enctype="multipart-form/data">
        <div class="row">
         <div class="col-lg-12">
            <div class="col-lg-5"> <b>Scalable Name</b> </div>
              <input type="hidden" name="scalable_id_<?php echo $scalable_row[0]['id']; ?>" id="scalable_id_<?php echo $scalable_row[0]['id']; ?>" value="<?php echo $scalable_row[0]['id']; ?>">
              <input type="hidden" name="status_id_<?php echo $scalable_row[0]['id']; ?>" id="status_id_<?php echo $scalable_row[0]['id']; ?>" value="<?php echo $scalable_row[0]['status']; ?>">
                <div class="col-lg-7" style="margin-bottom:10px;">
                  <fieldset class="form-group">
                    <input type="text" class="form-control" style="min-width:270px;" name="scalable_name1_<?php echo $scalable_row[0]['id']; ?>" id="scalable_name1_<?php echo $scalable_row[0]['id']; ?>" Placeholder="Scalable Name" value="<?php echo $scalable_row[0]['scalable_name'] ?>" onkeypress="return onlyAlphaNumeric(event)">
                  </fieldset>
                </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Remarks</b> </div>
              <div class="col-lg-7">
                <fieldset class="form-group">
                  <textarea rows="4" class="form-control" style="width:270px;" placeholder="Remarks" name="remarks1_<?php echo $scalable_row[0]['id']; ?>" id="remarks1_<?php echo $scalable_row[0]['id']; ?>"><?php echo $scalable_row[0]['remarks'] ?></textarea>
                </fieldset>
              </div>
            </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Status</b> </div>
              <div class="col-lg-7">
                <div class="checkbox-toggle -large">
                  <?php if($scalable_row[0]['status']==1){ ?>
                    <input type="checkbox" class="input1" name="status1_<?php echo $scalable_row[0]['id']; ?>" id="status1_<?php echo $scalable_row[0]['id']; ?>" checked >
                    <label for="status1_<?php echo $scalable_row[0]['id']; ?>"></label>
                  <?php } else { ?>
                    <input type="checkbox" class="input1_<?php echo $scalable_row[0]['id']; ?>" name="status1_<?php echo $scalable_row[0]['id']; ?>" id="status1_<?php echo $scalable_row[0]['id']; ?>" >
                     <label for="status1_<?php echo $scalable_row[0]['id']; ?>"></label>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button"  name="update_<?php echo $scalable_row[0]['id']; ?>" id="update_<?php echo $scalable_row[0]['id']; ?>" class="btn btn-rounded btn-primary">Update</button>
        <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
<script>
  $("#status1_<?php echo $scalable_row[0]['id']; ?>").on("click", function () 
{ 
  if($(this).prop("checked") == true)
  {
     $("#status_id_<?php echo $scalable_row[0]['id']; ?>").val(1);
  }
  else
  {
     $("#status_id_<?php echo $scalable_row[0]['id']; ?>").val(0);
  }
});

$( document ).on( "click", "#update_<?php echo $scalable_row[0]['id']; ?>", function(e) 
{
  var scalable_id     =  $("#scalable_id_<?php echo $scalable_row[0]['id']; ?>").val(); 
  
  var scalable_name1  =  $("#scalable_name1_<?php echo $scalable_row[0]['id']; ?>").val();

  var remarks1   =  $("#remarks1_<?php echo $scalable_row[0]['id']; ?>").val();
  var value2     =  $("#status_id_<?php echo $scalable_row[0]['id']; ?>").val();
 
  <?php 
  if(!$product_data=="")
  {
  foreach ($product_data as $key => $products){
        $json_value=$products['scalable_value_json'];        
  ?>
    var scalable_id1=<?php echo $json_value; ?>;
    var scalable_data=JSON.stringify(scalable_id1);
    var scalable = JSON.parse(scalable_data);

   if(typeof scalable[scalable_id]!=="undefined" && value2==0)
   {
    swal(
      {
       title: "Product Scalable Found!!",
       text: "You can not Status Update this product scalable.",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
      });
      return true;
   } 
 
   else if(scalable_name1==="")
  {
    swal(
    {
      title: "Please enter Scalable name!!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  else
  {
   $.ajax({
    type: "POST",
    url: "<?php echo base_url();?>Product_cntrl/product_scalable_update", 
    data: 
    {
      id:scalable_id,
      scalable_name:scalable_name1,
      remarks:remarks1,
      status:value2
    },
    success:function(data)
    {
     
      if(data==1)
      {
        swal(
        {
          title: "Product Scalable Already Exist...",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });
        return true;
      }
      else 
      {
        swal(
        {
          title: "Product Scalable update successfully!!",
          type: "success",
          showConfirmButton: false,
          timer: 1500
        },
        function(isConfirm)
        {
          window.location="<?php echo base_url(); ?>product/scalable";
        });  
      }
    },
    error:function(data)
    {
    }

  });
}
<?php } } else { ?>
if(scalable_name1==="")
  {
    swal(
    {
      title: "Please enter Scalable name!!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  else
  {
   $.ajax({
    type: "POST",
    url: "<?php echo base_url();?>Product_cntrl/product_scalable_update", 
    data: 
    {
      id:scalable_id,
      scalable_name:scalable_name1,
      remarks:remarks1,
      status:value2
    },
    success:function(data)
    {
     
      if(data==1)
      {
        swal(
        {
          title: "Product Scalable Already Exist...",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });
        return true;
      }
      else 
      {
        swal(
        {
          title: "Product Scalable update successfully!!",
          type: "success",
          showConfirmButton: false,
          timer: 1500
        },
        function(isConfirm)
        {
          window.location="<?php echo base_url(); ?>product/scalable";
        });  
      }
    },
    error:function(data)
    {
    }

  });
}
<?php } ?>
});
</script>                  