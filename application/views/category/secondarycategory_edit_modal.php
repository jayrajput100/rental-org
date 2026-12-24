<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
      <h4 class="modal-title" id="myModalLabel">Secondary Category Master</h4>
    </div>
    <div class="modal-body">
      <form method="post" enctype="multipart-form/data">
        <div class="row">
          <div class="col-lg-12" style="margin-bottom:10px;">
            <div class="col-lg-5"> <b>Secondary Category Name</b> </div>
              <input type="hidden" name="scat_id_<?php echo $cat_row[0]['scat_id']; ?>" id="scat_id_<?php echo $cat_row[0]['scat_id']; ?>" value="<?php echo $cat_row[0]['scat_id']; ?>">
              <input type="hidden" name="status_id_<?php echo $cat_row[0]['scat_id']; ?>" id="status_id_<?php echo $cat_row[0]['scat_id']; ?>" value="<?php echo $cat_row[0]['status']; ?>">
            <div class="col-lg-7">
              <fieldset class="form-group">
                <input type="text" class="form-control" style="min-width:270px;" name="cat_name1_<?php echo $cat_row[0]['scat_id']; ?>" id="cat_name1_<?php echo $cat_row[0]['scat_id']; ?>" Placeholder="Secondary Category" value="<?php echo $cat_row[0]['scat_name'] ?>" onkeypress="return onlyAlphaNumeric(event)">
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12" style="margin-bottom:10px;">
            <div class="col-lg-5"> <b>Primary Category Name</b> </div>
              <div class="col-lg-7">
                <fieldset class="form-group">
                  <select class="form-control" style="min-width:270px;" name="category_<?php echo $cat_row[0]['scat_id']; ?>" id="category_<?php echo $cat_row[0]['scat_id']; ?>">
                  <option value="">--Select Primary Category--</option>
                  <?php foreach($primary_cat as $category): ?>
                    <option <?php if($cat_row[0]['cat_id']==$category['cat_id'])
                    { 
                        echo "Selected";
                    } 
                    else
                    {
                        echo "";
                    }
                  ?> 
                   value="<?php echo $category['cat_id']; ?>"> <?php echo $category['cat_name']; ?> </option>
                                      <?php endforeach; ?>
                                    </select>
                                  </fieldset>
                                </div>
                              </div>
                              <div class="col-lg-12">
                                <div class="col-lg-5"> <b>Remarks</b> </div>
                                <div class="col-lg-7">
                                  <fieldset class="form-group">
                                    <textarea rows="4" class="form-control"  style="min-width:270px;" placeholder="Remarks" name="remarks1_<?php echo $cat_row[0]['scat_id']; ?>" id="remarks1_<?php echo $cat_row[0]['scat_id']; ?>"><?php echo $cat_row[0]['remarks'] ?></textarea>
                                  </fieldset>
                                </div>
                              </div>
                              <div class="col-lg-12">
                                <div class="col-lg-5"> <b>Status</b> </div>
                                <div class="col-lg-7">
                                  <div class="checkbox-toggle -large">
                                    <?php if($cat_row[0]['status']==1){ ?>
                                    <input type="checkbox" class="input1" name="status1_<?php echo $cat_row[0]['scat_id']; ?>" id="status1_<?php echo $cat_row[0]['scat_id']; ?>" checked >
                                    <label for="status1_<?php echo $cat_row[0]['scat_id']; ?>"></label>
                                    <?php } else { ?>
                                    <input type="checkbox" class="input1_<?php echo $cat_row[0]['scat_id']; ?>" name="status1_<?php echo $cat_row[0]['scat_id']; ?>" id="status1_<?php echo $cat_row[0]['scat_id']; ?>" >
                                    <label for="status1_<?php echo $cat_row[0]['scat_id']; ?>"></label>
                                    <?php } ?>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </form>
                        </div>
                        <div class="modal-footer">
                          <button type="button"  name="update_<?php echo $cat_row[0]['scat_id']; ?>" id="update_<?php echo $cat_row[0]['scat_id']; ?>" class="btn btn-rounded btn-primary">Update</button>
                          <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
                        </div>
                      </div>
                    </div>
<script>
  $( document ).on( "click", "#status1_<?php echo $cat_row[0]['scat_id']; ?>", function(e) 
 {       

  if($(this).prop("checked") == true)
  {
    $("#status_id_<?php echo $cat_row[0]['scat_id']; ?>").val(1);
  }
  else
  {
    $("#status_id_<?php echo $cat_row[0]['scat_id']; ?>").val(0);
  }
});
 $( document ).on( "click", "#update_<?php echo $cat_row[0]['scat_id']; ?>", function(e) 
 {       

  var s_cat_id     =  $("#scat_id_<?php echo $cat_row[0]['scat_id']; ?>").val(); 
  var s_cat_name  =  $("#cat_name1_<?php echo $cat_row[0]['scat_id']; ?>").val();
  var category   =  $("#category_<?php echo $cat_row[0]['scat_id']; ?>").val();
  var remarks1   =  $("#remarks1_<?php echo $cat_row[0]['scat_id']; ?>").val();
  var value2     =  $("#status_id_<?php echo $cat_row[0]['scat_id']; ?>").val();

  /*
  <?php foreach($Check_Products as $CP){ ?> 
  var CP_S_Cat_Id="<?php echo $CP['subcategory_id']; ?>";

  if(cat_id==CP_S_Cat_Id)
  {  
    swal(
    {
      title: "Already allocated in Products!",
      text: "You Can Not Delete This Category.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
    
  <?php foreach($Check_Discount_Method as $CDM){ ?> 
  var CDM_S_Cat_Id="<?php echo $CDM['sub_category_id']; ?>";

  if(cat_id==CDM_S_Cat_Id)
  {  
    swal(
    {
      title: "Already allocated in Discount Method!",
      text: "You Can Not Delete This Category.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
  */
  if(s_cat_name=="")
  {
    swal(
    {
      title: "Please Enter Category Name!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(category=="")
  {
    swal(
    {
      title: "Please Select Primary Category!",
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
      url: "<?php echo base_url();?>Category_cntrl/Secondry_Category_Update_Cntrl", 
      data: 
      {
        s_cat_id:s_cat_id,
        s_cat_name: s_cat_name,
        category: category,
        remarks1: remarks1,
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
            title: "Secondary category updated successfully!!",
            type: "success",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            window.location="<?php echo base_url(); ?>secondarycategory/index";
          });
        }
      },
      error:function(data)
      {
      }
    });
  }
});
</script>