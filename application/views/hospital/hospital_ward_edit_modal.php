<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
      <h4 class="modal-title" id="myModalLabel">Edit Hospital Ward</h4>
    </div>
    <div class="modal-body">
      <form method="post" enctype="multipart-form/data">
        <div class="row">
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Ward Name</b> </div>
            <input type="hidden" name="id_<?php echo $ward_tbl[0]['id']; ?>" id="id_<?php echo $ward_tbl[0]['id']; ?>" value="<?php echo $ward_tbl[0]['id']; ?>">
            <input type="hidden" name="status_id_<?php echo $ward_tbl[0]['id']; ?>" id="status_id_<?php echo $ward_tbl[0]['id']; ?>" value="<?php echo $ward_tbl[0]['status']; ?>">
            <div class="col-lg-7" style="margin-bottom:10px;">
              <fieldset class="form-group">
                <input type="text" class="form-control" style="min-width:270px;" name="ward_name_<?php echo $ward_tbl[0]['id']; ?>" id="ward_name_<?php echo $ward_tbl[0]['id']; ?>" Placeholder="Ward Name" value="<?php echo $ward_tbl[0]['hospital_ward_name'] ?>" onkeypress="return onlyAlphaNumeric(event)">
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Ward Code</b> </div>
            
            <div class="col-lg-7" style="margin-bottom:10px;">
              <fieldset class="form-group">
                <input type="text" class="form-control" style="min-width:270px;" name="sort_name_<?php echo $ward_tbl[0]['id']; ?>" id="sort_name_<?php echo $ward_tbl[0]['id']; ?>" Placeholder="Ward Code" value="<?php echo $ward_tbl[0]['sort_name'] ?>" onkeypress="return onlyAlphaNumeric(event)">
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Remarks</b> </div>
            <div class="col-lg-7">
              <fieldset class="form-group">
                <textarea rows="4" class="form-control" style="width:270px;" placeholder="Remarks" name="remarks_<?php echo $ward_tbl[0]['id']; ?>" id="remarks_<?php echo $ward_tbl[0]['id']; ?>"><?php echo $ward_tbl[0]['remarks'] ?></textarea>
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Status</b> </div>
            <div class="col-lg-7">
              <div class="checkbox-toggle -large">
                <?php if($ward_tbl[0]['status']==1){ ?>
                <input type="checkbox" class="input1" name="status1_<?php echo $ward_tbl[0]['id']; ?>" id="status1_<?php echo $ward_tbl[0]['id']; ?>" checked >
                <label for="status1_<?php echo $ward_tbl[0]['id']; ?>"></label>
                <?php } else { ?>
                <input type="checkbox" class="input1_<?php echo $ward_tbl[0]['id']; ?>" name="status1_<?php echo $ward_tbl[0]['id']; ?>" id="status1_<?php echo $ward_tbl[0]['id']; ?>" >
                <label for="status1_<?php echo $ward_tbl[0]['id']; ?>"></label>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
    <button type="button"  name="update_<?php echo $ward_tbl[0]['id']; ?>" id="update_<?php echo $ward_tbl[0]['id']; ?>" class="btn btn-rounded btn-primary">Update</button>
      <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
    </div>
  </div>
</div>
<script type="text/javascript">
 $("#status1_<?php echo $ward_tbl[0]['id']; ?>").on("click", function () 
{ 
  if($(this).prop("checked") == true)
  {
     $("#status_id_<?php echo $ward_tbl[0]['id']; ?>").val(1);
  }
  else
  {
     $("#status_id_<?php echo $ward_tbl[0]['id']; ?>").val(0);
  }
});  
$("#update_<?php echo $ward_tbl[0]['id']; ?>").click(function()
{ 
  var id         =  $("#id_<?php echo $ward_tbl[0]['id']; ?>").val(); 
  var ward_name_updt  = $("#ward_name_<?php echo $ward_tbl[0]['id']; ?>").val();
  var sort_name= $("#sort_name_<?php echo $ward_tbl[0]['id']; ?>").val();
  var remarks    = $("#remarks_<?php echo $ward_tbl[0]['id']; ?>").val();
  var status     =  $("#status_id_<?php echo $ward_tbl[0]['id']; ?>").val();
   <?php foreach ($hospital_ward_record as $hospital_ward_row){ ?>
  var hospital_ward = "<?php echo $hospital_ward_row['ward_id']; ?>";

  if(hospital_ward==id && status==0)
  {  
    swal(
    {
      title: "Ward already allocated in Hospital !!",
      text: "You Can Not Delete this Ward.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    }); 
    return true;
  }
  <?php } ?>

  <?php foreach ($order_ward_record as $OWR){ ?>
  var order_ward = "<?php echo $OWR['ward_id']; ?>";

  if(order_ward==id  && status==0)
  {  
    swal(
    {
      title: "Ward already allocated in Order !!",
      text: "You Can Not Delete this Ward.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    }); 
    return true;
  }
  <?php } ?>
  else if(ward_name_updt=="")
  {
    swal(
    {
      title: "Enter Ward Name...",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(sort_name=="")
  {
    swal(
    {
      title: "Enter Ward Code...",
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
      url: "<?php echo base_url();?>Hospital_cntrl/Update_Hospital_Ward_Cntrl_HW", 
      data: 
      {
        u_id:id, 
        u_ward_name: ward_name_updt,
        sort_name:sort_name,
        u_remarks: remarks, 
        u_status:status 
      },
      success:function(data)
      {
        if(data==1)
        {
          swal(
          {
            title: "All Ready Exist Ward Name, Please Change...",
            text: "You clicked the button!",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"
          });
        }
        else if(data==2)
        {
          swal(
          {
            title: "All Ready Exist Ward Code, Please Change...",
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
            title: "Record updated successfully!!",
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
    });
  }
});
</script>

<script type="text/javascript">
$('input[type=text]').on('focusout', function (e) 
{
  var $this = $(this);
  $this.val($this.val().replace(/[^a-zA-Z0-9 ]/g, ''));
}).on('paste', function (e) 
{
  var $this = $(this);
  setTimeout(function () 
  {
    $this.val($this.val().replace(/[^a-zA-Z0-9 ]/g, ''));
  }, 5);
});
</script>