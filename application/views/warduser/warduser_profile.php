<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>User Profile # </h4>
          <span class="label label-primary"><?php echo $Ward_User_Record[0]['firstname'].' '.$Ward_User_Record[0]['lastname']; ?></span>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
  <section class="card card-blue-fill ">
    <!---Start Here------------------------------------>
    <header class="card-header">
      <div class="col-lg-8"> User Profile </div>
      <div class="col-lg-4">
        <div class="right">
          Profile Created:  <?php echo $Ward_User_Record[0]['date_created'] ?>
        </div>
      </div>
    </header>
    <div class="card-block">
      <div class="col-lg-12" >
        <div class="row alert alert-info alert-border-left">
          <div class="col-lg-6">
            <input type="hidden" name="my_id"  id="my_id" value="<?php print_r($Ward_User_Record[0]['id']) ?>">
            <input type="hidden" name="status_id" id="status_id" value="<?php echo $Ward_User_Record[0]['status']; ?>">
            
              <strong>Hospital:</strong>
            <?php
              foreach($Hospital_Record as $HCA)
              {  
                if($Ward_User_Record[0]['hospital_id'] == $HCA['id'])
                {
            ?>
                  <input type="text" id="txt_hospital_id" name="txt_hospital_id" class="form-control"  value="<?php print_r($HCA['hospital_name']) ?>" readonly>
            <?php
                }
              }
            ?>
        </div>
        <div class="col-lg-6">
          <strong>Ward :</strong>
          <?php
            $QURVAL=$Ward_User_Record[0]['hospital_id'];

            $Select = "select distinct(HWI.ward_id)as ward_id,HWT.hospital_ward_name as ward_name,HWI.hospital_id from hospital_ward_items HWI,hospital_ward_tbl HWT where HWI.ward_id=HWT.id and HWI.hospital_id='$QURVAL'";

              $query = $this->db->query($Select);
              $Local_Query_Ary  = $query->result_array();
              
              foreach($Local_Query_Ary as $LQA)
              {
                if($Ward_User_Record[0]['ward_id'] == $LQA['ward_id'])
                {
                  ?>
                  <input type="text" id="txt_ward_id" name="txt_ward_id" class="form-control"  value="<?php print_r($LQA['ward_name']) ?>" readonly>
               <?php }
              }
            ?>
        </div>
      </div>
    </div>
    <div class="col-lg-12" >
      <div class="row alert alert-info alert-border-left">
        <div class="col-lg-6">
          <strong>User First Name :</strong>
          <input type="text" id="txt_user_first_name" name="txt_user_first_name" class="form-control"  placeholder="User First Name" onkeypress="return onlyAlphabets(event)" value="<?php print_r($Ward_User_Record[0]['firstname']) ?>">
        </div>
        <div class="col-lg-6">
          <strong>User Last Name :</strong>
          <input type="text" id="txt_user_last_name" name="txt_user_last_name"  class="form-control"  placeholder="User Last Name" onkeypress="return onlyAlphabets(event)"  value="<?php print_r($Ward_User_Record[0]['lastname']) ?>">
        </div>
      </div>
    </div>
    <div class="col-lg-12" >
      <div class="row alert alert-info alert-border-left">
        <strong>Address :</strong>
        <input type="text" id="txt_user_address" name="txt_user_address" class="form-control"  placeholder="Address" value="<?php print_r($Ward_User_Record[0]['address']) ?>">
      </div>
    </div>
    <div class="col-lg-12" >
      <div class="row alert alert-info alert-border-left">
        <div class="col-lg-6">
          <div class="form-group">
          <strong>Date of Birth :</strong>
            <div class='input-group date'>
              <input id="txt_user_dob" name="txt_user_dob" type="text" class="form-control" onkeypress="date_only(event)">
              <span class="input-group-addon"> <i class="font-icon font-icon-calend"></i> </span>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <strong> Contact Number :</strong>
          <div class="input-group">
            <div class="input-group-addon"> <span class="glyphicon glyphicon-earphone"></span> </div>
            <input type="text" id="txt_user_contact" name="txt_user_contact" class="form-control" placeholder="Contact Number" onkeypress="return onlyNumbers(event)" maxlength="10" value="<?php print_r($Ward_User_Record[0]['contact']) ?>">
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-12" >
      <div class="row alert alert-info alert-border-left">
        <div class="col-lg-6">
          <strong>Email :</strong>
          <input type="text" id="txt_user_email" name="txt_user_email" class="form-control"  placeholder="User Email" value="<?php print_r($Ward_User_Record[0]['email']) ?>" disabled>
        </div>
        <div class="col-lg-6">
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
    <div class="col-lg-12" >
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
      <div class="row alert alert-info alert-border-left">
        <div class="col-lg-12">
          <strong>Remarks :</strong>
          <textarea rows="2" id="txt_user_remarks" name="txt_user_remarks" class="form-control" placeholder="Remarks"><?php print_r($Ward_User_Record[0]['remarks']) ?></textarea>
        </div>
      </div>
    </div>
    <div class="row">
    <div class="col-lg-2">
      <div class="checkbox-toggle -large">
        <?php if($Ward_User_Record[0]['status']==1){ ?>
        <input type="checkbox" name="status" id="status_value" checked>
        <label for="status">Status</label>
        <?php } else { ?>
         <div class="col-lg-10">
           <div class="checkbox-toggle-large">
              <input type="checkbox" name="status" id="status_value" disabled="true">
              <label for="status">Status</label>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
    <div class="col-lg-8">
    </div>
    <div class="col-lg-2">
      <input type="button" id="submit" value="Update Record" class="btn btn-success btn-block">
    </div>
  </div>
    <!---End   Here------------------------------------>
  </div>
</section>
</div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
google.maps.event.addDomListener(window, 'load', function () 
{
  var places = new google.maps.places.Autocomplete(document.getElementById('txt_user_address'));
  google.maps.event.addListener(places, 'place_changed', function () 
  {
     var place = places.getPlace();
     var address = place.formatted_address;
     var latitude = place.geometry.location.lat();
     var longitude = place.geometry.location.lng();
  });
});
</script>


<script type="text/javascript">
var birth_date = '<?php echo $Ward_User_Record[0]['dob']; ?>';
  var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");

  $("#txt_user_dob").val(date_of_birth);
    $(function() {
      
      $('#txt_user_dob').daterangepicker({
       singleDatePicker: true,
    showDropdowns: true,
    locale: 
    {
      format:'<?php echo $date_format[0]['option_value']; ?>'
    },
    maxDate:current_value,
      });
    });
  </script>
<script type="text/javascript">
$("#submit").click(function()
  { 
    var myid=$("#my_id").val();

    var user_first_name   = $("#txt_user_first_name").val();
    var user_last_name    = $("#txt_user_last_name").val();
    var user_address      = $("#txt_user_address").val();
    var user_contact      = $("#txt_user_contact").val();
    var user_remarks      = $("#txt_user_remarks").val();
    var user_dob          = $("#txt_user_dob").val(); 
    var user_dob_date     = moment(user_dob, "<?php echo $date_format[0]['option_value'] ?>").format("YYYY-MM-DD");
    
    var old_password         = $("#txt_old_password").val();
    var new_password         = $("#txt_new_password").val();
    var confirn_new_password = $("#txt_confirm_new_password").val();
    var my_db_pass='[REDACTED]'password'])) ?>';
    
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


    if(user_first_name=="")
    {
      swal({title: "Enter First Name...",
            text: "",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"
            });
      return true;
    }
    else if(user_last_name=="")
    {
      swal({title: "Enter Last Name...",
            text: "",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"
            });
      return true;
    }
    else if(user_address=="")
    {
      swal({title: "Enter Address...",
            text: "",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"
            });
      return true;
    }
    else if(user_dob=="")
    {
      swal({title: "Enter Birth Date...",
            text: "",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"
            });
      return true;
    }
    else if(user_contact=="")
    {
      swal({title: "Enter MRN...",
            text: "",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"
            });
      return true;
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
      $.ajax({
          type: "POST",
          url: "<?php echo base_url();?>Warduser_cntrl/Update_Ward_User_Profile_Cntrl_Profile", 
          data: 
          {
            myid: myid,
            user_first_name: user_first_name,
            user_last_name: user_last_name,
            user_address: user_address,
            user_dob: user_dob_date,
            user_contact: user_contact,
            user_remarks: user_remarks,
            new_password:new_password,
            is_scalable_value:is_scalable_value
          },
          success:function(data)
          {
            if(data==1)
            {
              swal({
                 title: "First Name Already Exist...",
                 text: "",
                 type: "error",
                 confirmButtonClass: "btn-danger",
                 confirmButtonText: "Ok"
              });
            }
            else 
            {
              swal({
              title: "Record Updated Success...!",
              type: "success",
              showConfirmButton: false,
              timer: 1500
              },
              function(isConfirm)
              {
                location.reload();
                //window.location = "<?php echo base_url();?>warduser/index";
              });
            }
          },
          error:function(data)
          {
          }
    });
  }
});
//---------Update User Ward ------------------------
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

