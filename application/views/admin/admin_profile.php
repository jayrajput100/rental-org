<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>Admin Profile</h4>
        </div>
        <div class="tbl-cell col-lg-10">
        </div>
      </div>
    </div>
  </header>
  <section class="card card-blue-fill ">
    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="headerlink">  <header class="card-header" role="tab" id="headingOne">Admin Profile<i class="font-icon font-icon-arrow-down"></i> </header></a>
    <div id="" class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
      <div class="col-lg-12" >
        <div class="row alert alert-info alert-border-left">
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <input type="hidden" name="my_id"  id="my_id" value="<?php print_r($Admin_Data[0]['admin_id']) ?>">
              <label class="form-label">Admin Name</label>
              <input type="text" class="form-control"  placeholder="Admin Name" name="txt_admin_name" id="txt_admin_name" onkeypress="return onlyAlphaNumeric(event)" value="<?php print_r($Admin_Data[0]['admin_name']) ?>">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Contact Number</label>
              <input type="text" class="form-control"  placeholder="Contact Number" name="txt_admin_contact" id="txt_admin_contact" onkeypress="return onlyNumbers(event)" maxlength="10" value="<?php print_r($Admin_Data[0]['admin_phone']) ?>">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Email</label>
              <input type="text" class="form-control"  placeholder="Email" name="txt_admin_email" id="txt_admin_email" value="<?php print_r($Admin_Data[0]['admin_email']) ?>" readonly>
            </fieldset>
          </div>
        </div>
      </div>
      <div class="col-lg-12" >
        <div class="row alert alert-info alert-border-left">
          <div class="col-lg-2">
            <fieldset class="form-group">
              <label class="form-label" >Change Password ?</label>
              <div class="checkbox-toggle -large">
                <input type="checkbox" class="is_scalable" id="chkScalable" />
                <label for="chkScalable"></label>
              </div>
            </fieldset>
          </div>
        </div>
      </div>
      <div class="col-lg-12">
        <div id="dvScalable" style="display: none" class="row alert alert-info alert-border-left">
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Old Password</label>
              <input type="password" id="txt_old_password" name="txt_old_password"  class="form-control" placeholder="Old Password">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">New Password</label>
              <input type="password" class="form-control" name="txt_new_password" id="txt_new_password" placeholder="New Password">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Confirm New Password</label>
              <input type="password" class="form-control" name="txt_confirm_new_password" id="txt_confirm_new_password" placeholder="Confirm New Password" >
            </fieldset>
          </div>
        </div>
      </div>
      <div class="col-lg-12">
        <div class="col-lg-10">
        </div>
        <div class="col-lg-2">
          <input type="button" id="submit" value="Save Record" class="btn btn-success btn-block">
        </div>
      </div>
    </div>
  </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>

<script type="text/javascript">
$("#submit").click(function()
{ 
  var id                   = $("#my_id").val();
  var admin_name           = $("#txt_admin_name").val();
  var admin_contact        = $("#txt_admin_contact").val();
  
  var old_password         = $("#txt_old_password").val();
  var new_password         = $("#txt_new_password").val();
  var confirn_new_password = $("#txt_confirm_new_password").val();
  var my_db_pass='[REDACTED]'admin_password'])) ?>';
  
  var is_scalable_value;
  
  is_scalable = $('.is_scalable');
  is_scalable.each(function() 
  {
    if( $( this ).attr( 'type' ) === 'checkbox' ) 
    {
      is_scalable_value = $(this).is( ':checked' ) ? 1: 0;
    }
    else
    {
      is_scalable_value = $(this).val();
    }
  });

  if(admin_name=="")
  {
    swal(
    {
      title: "Enter admin name!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(admin_contact=="")
  {
    swal(
    {
      title: "Enter Contact Number !!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }

  else if(is_scalable_value=="1" && old_password=="" )
  {
    swal(
    {
      title: "Enter old password !!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });  
  }
   else if(is_scalable_value=="1" && (old_password==new_password))
  {
    swal(
    {
      title: "Old Password and New Password are Same !!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });  
  }
   else if(is_scalable_value=="1" && (old_password==new_password))
  {
    swal(
    {
      title: "Please Change New Password!!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });  
  }
  else if(is_scalable_value=="1" && new_password=="" )
  {
    swal(
    {
      title: "Enter new password !!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });  
  }
  else if(is_scalable_value=="1" && confirn_new_password=="")
  {
    swal(
    {
      title: "Enter confirm new password !!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });  
  }
  else if(is_scalable_value=="1" && (new_password!=confirn_new_password))
  {
    swal(
    {
      title: "Confirm Password Not Match !!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });  
  }
  else if(is_scalable_value=="1" && (old_password!=my_db_pass))
  {
    swal(
    {
      title: "Incorrent old passowrd !!",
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
      url: "<?php echo base_url();?>Admin_cntrl/Update_Admin_Profile_Cntrl", 
      data: 
      {
        id:id,
        admin_name:admin_name,
        admin_contact:admin_contact,
        new_password:new_password,
        is_scalable_value:is_scalable_value
      },
      success:function(data)
      {
        swal(
        {
          title: "Profile Updated Successfully!!",
          text: "",
          type: "success",
          showConfirmButton: false,timer: 1500
        },
        function(isConfirm)
        {
          window.location = "<?php echo base_url();?>dashboard";
        });
      },
      error:function(data)
      {
      }
    });
  }
});
</script>
<script type="text/javascript">
$(function () 
{
  $("#chkScalable").click(function () 
  {
    if ($(this).is(":checked")) 
    {
      $("#dvScalable").show();
    } 
    else 
    {
      $("#dvScalable").hide();
    }
  });
});
</script>
