<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>User Profile1 # </h4>
          <span class="label label-primary"><?php echo $Hospital_Admin[0]['hospital_admin_fname'].' '.$Hospital_Admin[0]['hospital_admin_lname']; ?></span>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill ">
      <header class="card-header">
        <div class="col-lg-6"> User Profile </div>
        <div class="col-lg-6">
          <div class="right">
            Profile Created On :  <input type="text" name="order_created_datetime" id="order_created_datetime" value="" style="border:none;background:#00a8ff;color:#fff;" readonly>
          </div>
        </div>
      </header>
      <div class="card-block">
        <div class="col-lg-12" >
          <div class="row alert alert-info alert-border-left">
            <div class="col-lg-6">
              <strong>First Name :</strong>
              <input type="text" class="form-control"  placeholder="First Name" name="txt_admin_fname" id="txt_admin_fname" value="<?php print_r($Hospital_Admin[0]['hospital_admin_fname']) ?>" onkeypress="return onlyAlphaNumeric(event)">
            </div>
            <div class="col-lg-6">
              <strong>Last Name :</strong>
              <input type="text" class="form-control"  placeholder="Last Name" name="txt_admin_lname" id="txt_admin_lname" value="<?php print_r($Hospital_Admin[0]['hospital_admin_lname']) ?>" onkeypress="return onlyAlphaNumeric(event)">
            </div>
          </div>
        </div>
        <div class="col-lg-12" >
          <div class="row alert alert-info alert-border-left">
            <div class="col-lg-6">
              <strong>Contact No :</strong>
              <input type="text" class="form-control"  placeholder="Contact Number" name="txt_admin_contact" id="txt_admin_contact" value="<?php print_r($Hospital_Admin[0]['hospital_admin_contact']) ?>" onkeypress="return onlyNumbers(event)" maxlength="10">
            </div>
            <div class="col-lg-6">
              <strong>Hospital Attn Name :</strong>
              <input type="text" class="form-control"  placeholder="Hospital Attn Name" name="txt_attn_name" id="txt_attn_name" value="<?php print_r($Hospital_Admin[0]['hospital_attn_name']) ?>" onkeypress="return onlyAlphaNumeric(event)">
            </div>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="row alert alert-info alert-border-left">
            <strong>Email :</strong>
            <input type="text" class="form-control"  placeholder="Email" name="txt_admin_email" id="txt_admin_email" value="<?php print_r($Hospital_Admin[0]['hospital_admin_email']) ?>" readonly>
          </div>
        </div>
        <div class="col-lg-12" >
          <div class="row alert alert-info alert-border-left">
            <strong>Change Password ? :</strong>
            <div class="checkbox-toggle -large">
              <input type="checkbox" class="is_scalable" id="chkScalable" />
              <label for="chkScalable"></label>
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
        <div class="col-lg-12" >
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
  var Hospital_User_Id='<?php print_r($Hospital_Main[0]['id']) ?>';
  var Hospital_Id='<?php print_r($Hospital_Admin[0]['id']) ?>';

  var admin_f_name = $("#txt_admin_fname").val();
  var admin_l_name = $("#txt_admin_lname").val();
  var admin_contact = $("#txt_admin_contact").val();
  var admin_attn_name = $("#txt_attn_name").val();

  var old_password = $("#txt_old_password").val();
  var new_password = $("#txt_new_password").val();
  var confirn_password = $("#txt_confirm_new_password").val();

  var my_db_pass ='[REDACTED]'hospital_admin_password'])) ?>';
  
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

  if(admin_f_name=="")
  {
    swal(
    {
      title: "Insert Admin First Name...",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(admin_l_name=="")
  {
    swal(
    {
      title: "Insert Admin Last Name...",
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
  else if(admin_attn_name=="")
  {
    swal(
    {
      title: "Insert Attendy Name...",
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
  else if(is_scalable_value=="1" && confirn_password=="")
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
  else if(is_scalable_value=="1" && (new_password!=confirn_password))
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
      url: "<?php echo base_url();?>Hospital_cntrl/Update_Hospital_Tbl_Cntrl_LHU", 
      data: 
      {
        Hospital_User_Id:Hospital_User_Id,
        Hospital_Id:Hospital_Id,
        admin_f_name:admin_f_name,
        admin_l_name:admin_l_name,
        admin_contact:admin_contact,
        admin_attn_name:admin_attn_name,
        new_password:new_password,
        is_scalable_value:is_scalable_value
      },
      success:function(data)
      {
        swal(
        {
          title: "Hospital Profile Updated!!",
          text: "",
          type: "success",
          showConfirmButton: false,timer: 1500
        },
        function(isConfirm)
        {
          window.location = "<?php echo base_url();?>hospitals";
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

// order_created_datetime start
  var order_created_date_time=new Date('<?php echo $Hospital_Admin[0]['date_created']; ?>');
  var created_newDate = new Date(order_created_date_time.getTime()+order_created_date_time.getTimezoneOffset()*60*1000);
  var offset = order_created_date_time.getTimezoneOffset() / 60;
  var hours = order_created_date_time.getHours()+1;

  created_newDate.setHours(hours - offset);
  var actual_created_date_time=moment(created_newDate).format('Y-MM-DD hh:mm:ss');
  $("#order_created_datetime").val(actual_created_date_time);
 // order_created_datetime end
</script>

