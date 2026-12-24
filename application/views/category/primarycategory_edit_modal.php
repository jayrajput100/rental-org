<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
      <h4 class="modal-title" id="myModalLabel">Primary Category Update</h4>
    </div>
  <div class="modal-body">
    <form method="post" enctype="multipart-form/data">
      <div class="row">
        <div class="col-lg-12">
          <div class="col-lg-5"> <b>Primary Category Name</b> </div>
            <input type="hidden" name="cat_id_<?php echo $cat_row[0]['cat_id']; ?>" id="cat_id_<?php echo $cat_row[0]['cat_id']; ?>" value="<?php echo $cat_row[0]['cat_id']; ?>">
            <input type="hidden" name="status_id_<?php echo $cat_row[0]['cat_id']; ?>" id="status_id_<?php echo $cat_row[0]['cat_id']; ?>" value="<?php echo $cat_row[0]['status']; ?>">
          <div class="col-lg-7" style="margin-bottom:10px;">
            <fieldset class="form-group">
             <input type="text" class="form-control" style="min-width:270px;" name="cat_name1_<?php echo $cat_row[0]['cat_id']; ?>" id="cat_name1_<?php echo $cat_row[0]['cat_id']; ?>" Placeholder="Primary Category" value="<?php echo $cat_row[0]['cat_name'] ?>" onkeypress="return onlyAlphaNumeric(event)">
            </fieldset>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="col-lg-5"> <b>Remarks</b> </div>
            <div class="col-lg-7">
              <fieldset class="form-group">
                <textarea rows="4" class="form-control" style="width:270px;" placeholder="Remarks" name="remarks1_<?php echo $cat_row[0]['cat_id']; ?>" id="remarks1_<?php echo $cat_row[0]['cat_id']; ?>"><?php echo $cat_row[0]['remarks'] ?></textarea>
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Status</b> </div>
              <div class="col-lg-7">
                <div class="checkbox-toggle -large">
                  <?php if($cat_row[0]['status']==1){ ?>
                    <input type="checkbox" class="input1" name="status1_<?php echo $cat_row[0]['cat_id']; ?>" id="status1_<?php echo $cat_row[0]['cat_id']; ?>" checked >
                    <label for="status1_<?php echo $cat_row[0]['cat_id']; ?>"></label>
                  <?php } else { ?>
                  <input type="checkbox" class="input1_<?php echo $cat_row[0]['cat_id']; ?>" name="status1_<?php echo $cat_row[0]['cat_id']; ?>" id="status1_<?php echo $cat_row[0]['cat_id']; ?>" >
                  <label for="status1_<?php echo $cat_row[0]['cat_id']; ?>"></label>
                 <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button"  name="update_<?php echo $cat_row[0]['cat_id']; ?>" id="update_<?php echo $cat_row[0]['cat_id']; ?>" class="btn btn-rounded btn-primary">Update</button>
        <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
<script>
  $("#status1_<?php echo $cat_row[0]['cat_id']; ?>").on("click", function () 
{ 
  if($(this).prop("checked") == true)
  {
     $("#status_id_<?php echo $cat_row[0]['cat_id']; ?>").val(1);
  }
  else
  {
     $("#status_id_<?php echo $cat_row[0]['cat_id']; ?>").val(0);
  }
});
$( document ).on( "click", "#update_<?php echo $cat_row[0]['cat_id']; ?>", function(e) 
{
  var cat_id     =  $("#cat_id_<?php echo $cat_row[0]['cat_id']; ?>").val(); 
  var cat_name1  =  $("#cat_name1_<?php echo $cat_row[0]['cat_id']; ?>").val();
  var remarks1   =  $("#remarks1_<?php echo $cat_row[0]['cat_id']; ?>").val();
  var value2     =  $("#status_id_<?php echo $cat_row[0]['cat_id']; ?>").val();

  if(cat_name1=="")
  {
    swal(
    {
      title: "Please enter primary category name!!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }

  $.ajax(
  {
    type: "POST",
    url: "<?php echo base_url();?>Category_cntrl/Primary_Category_Update_Cntrl", 
    data: 
    {
      cat_id:cat_id,
      cat_name1:cat_name1,
      remarks1:remarks1,
      status1:value2
    },
    success:function(data)
    {
      
      if(data==1)
      {
        swal(
        {
          title: "Category Name Already Exist...",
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
          title: "Primary category update successfully!!",
          type: "success",
          showConfirmButton: false,
          timer: 1500
        },
        function(isConfirm)
        {
          window.location="<?php echo base_url(); ?>primarycategory/index";
        });  
      }
    },
    error:function(data)
    {
    }
  });
});
</script>                    