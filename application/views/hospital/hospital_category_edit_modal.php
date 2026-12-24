 <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close">X </button>
          <h4 class="modal-title" id="myModalLabel" rel="record">Edit Hospital Category<span class="label label-success"></span></h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-lg-12">
              <div class="col-lg-4"> <b>Hospital Category Name</b> </div>
              <div class="col-lg-8" style="margin-bottom:10px;">
                <fieldset class="form-group">
                  <input type="hidden" name="id_<?php echo $cat_tbl[0]['id']; ?>" id="id_<?php echo $cat_tbl[0]['id']; ?>" value="<?php echo $cat_tbl[0]['id']; ?>">
                  <input type="hidden" name="status_id_<?php echo $cat_tbl[0]['id']; ?>" id="status_id_<?php echo $cat_tbl[0]['id']; ?>" value="<?php echo $cat_tbl[0]['status']; ?>">
                  <input type="text" class="form-control" style="min-width:270px;" name="category_name_<?php echo $cat_tbl[0]['id']; ?>" id="category_name_<?php echo $cat_tbl[0]['id']; ?>" Placeholder="Hospital Category Name" value="<?php echo $cat_tbl[0]['hospital_category_name'] ?>" onkeypress="return onlyAlphaNumeric(event)">
                </fieldset>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="col-lg-4"> <b>Discount Method</b> </div>
              <div class="col-lg-8" style="margin-bottom:10px;">
                <fieldset class="form-group">
                  <select name="method_name_<?php echo $cat_tbl[0]['id']; ?>" id="method_name_<?php echo $cat_tbl[0]['id']; ?>"class="select2 form-control" required="true" >
                    <option value="">Select Discount Method</option>
                    <?php
                      foreach($Discount_Method_Array as $d_method)
                      {  
                        $selected=($cat_tbl[0]['hospital_discount_method_id'] == $d_method['id'])?"selected" : " ";
                        echo '<option value="'.$d_method['id'].'" '.$selected.'>'.$d_method['mehotd_name'].'</option>';
                      }
                    ?>
                  </select>
                </fieldset>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="col-lg-4"> <b>Remarks</b> </div>
              <div class="col-lg-8" style="margin-bottom:10px;">
                <fieldset class="form-group">
                  <textarea rows="4" class="form-control" placeholder="Remarks" name="remarks_<?php echo $cat_tbl[0]['id']; ?>" id="remarks_<?php echo $cat_tbl[0]['id']; ?>"><?php echo $cat_tbl[0]['remarks'] ?></textarea>
                </fieldset>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="col-lg-4"> <b>Status</b> </div>
              <div class="col-lg-8">
                <div class="checkbox-toggle -large">
                  <?php if($cat_tbl[0]['status']==1){ ?>
                  <input type="checkbox" class="input1" name="status1_<?php echo $cat_tbl[0]['id']; ?>" id="status1_<?php echo $cat_tbl[0]['id']; ?>" checked >
                  <label for="status1_<?php echo $cat_tbl[0]['id']; ?>"></label>
                  <?php } else { ?>
                  <input type="checkbox" class="input1_<?php echo $cat_tbl[0]['id']; ?>" name="status1_<?php echo $cat_tbl[0]['id']; ?>" id="status1_<?php echo $cat_tbl[0]['id']; ?>" >
                  <label for="status1_<?php echo $cat_tbl[0]['id']; ?>"></label>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button"  name="update_<?php echo $cat_tbl[0]['id']; ?>" id="update_<?php echo $cat_tbl[0]['id']; ?>" class="btn btn-rounded btn-primary">Update</button>
          <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
   

<script type="text/javascript">
$("#status1_<?php echo $cat_tbl[0]['id']; ?>").on("click", function () 
{
  if($(this).prop("checked") == true)
  {
    $("#status_id_<?php echo $cat_tbl[0]['id']; ?>").val(1);
  }
  else
  {
    $("#status_id_<?php echo $cat_tbl[0]['id']; ?>").val(0);
  }
});
  
$("#update_<?php echo $cat_tbl[0]['id']; ?>").click(function()
{ 
  var id_updt             =  $("#id_<?php echo $cat_tbl[0]['id']; ?>").val(); 
  var category_name_updt  =  $("#category_name_<?php echo $cat_tbl[0]['id']; ?>").val();
  var method_name_updt    =  $("#method_name_<?php echo $cat_tbl[0]['id']; ?>").val();
  var remarks_updt        =  $("#remarks_<?php echo $cat_tbl[0]['id']; ?>").val();
  var status_updt         =  $("#status_id_<?php echo $cat_tbl[0]['id']; ?>").val();

  if(category_name_updt=="")
  {
     swal({
     title: "enter category name!",
     text: "",
     type: "error",
     confirmButtonClass: "btn-danger",
     confirmButtonText: "Ok"
     });
  }
  else if(method_name_updt=="")
  {
     swal({
     title: "select discount method! ",
     text: "",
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
      url: "<?php echo base_url();?>Hospital_cntrl/Update_Hospital_Category_Cntrl_HCAT", 
      data: 
      {
        id_updt:id_updt,
        category_name_updt: category_name_updt,
        method_name_updt: method_name_updt,
        remarks_updt:remarks_updt,
        status_updt:status_updt 
      },
      success:function(data)
      {
        if(data==1)
        {
          swal(
          {
            title: "All Ready Exist Category Name, Please Change...",
            text: "You clicked the button!",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"
          });
        }
        else 
        {
          swal(
          {
            title: "Record update succesfully !",
            text: "",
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
      error:function(data)
      {
      }
    });
  }
});
//-----End Update Category Master-----   
</script>