<?php
   $json_value=$driver_single_data[0]['emergency_contact_detail'];
   $myarray=json_decode($json_value,TRUE);
   @$value=implode(":",$myarray[0]);
   $emergency_contact_detail=explode(":",$value);
   $password = $this->encrypt->decode($driver_single_data[0]['password']);
?>
<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>My Profile</h4>
        </div>
        <div class="tbl-cell col-lg-10"> 
        </div>
      </div>
    </div>
  </header>
<div class="container-fluid">
  <section class="card card-blue-fill ">
      <header class="card-header" role="tab" id="headingOne">Edit Driver  </header>
      <div  class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
        <form id="uploadForm" method="post" enctype="multipart/form-data">
          <div class="row alert alert-info">
            <h5 >Personal Details</h5>
            <div class="col-lg-10">
              <input type="hidden" name="driver_id" id="driver_id" value="<?php echo $driver_single_data[0]['id']; ?>">
              <input type="hidden" name="image" id="image" value="<?php echo $driver_single_data[0]['photo']; ?>">
              <div class="col-lg-4">
                <fieldset class="form-group required">
                  <label class="form-label">First Name</label>
                  <input type="text" class="form-control" name="d_first_name" id="d_first_name"  placeholder="Driver First Name" value="<?php echo $driver_single_data[0]['driver_first_name']; ?>" onkeypress="return onlyAlphaNumeric(event)">
                </fieldset>
              </div>
              <div class="col-lg-4">
                <fieldset class="form-group required">
                  <label class="form-label">Last Name</label>
                  <input type="text" class="form-control" name="d_last_name" id="d_last_name"  placeholder="Driver Last Name" value="<?php echo $driver_single_data[0]['driver_last_name']; ?>" onkeypress="return onlyAlphaNumeric(event)">
                </fieldset>
              </div>
              <div class="col-lg-4">
                <fieldset class="form-group required">
                  <label class="form-label">Contact Number</label>
                  <div class="input-group">
                    <div class="input-group-addon"> <span class="glyphicon glyphicon-earphone"></span> </div>
                    <input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="Contact Number" maxlength="10"  value="<?php echo $driver_single_data[0]['contact_number']; ?>" onkeypress="return onlyNumbers(event)">
                  </div>
                </fieldset>
              </div>
              <div class="col-lg-4">
                <div class="form-group required">
                  <label class="form-label">Date of Birth</label>
                  <div class='input-group date'>
                    <input id="daterange3" type="text" name="date_of_birth" class="form-control" onkeypress="date_only(event)">
                    <input type="hidden" name="actual_date_of_birth" id="actual_date_of_birth" class="form-control">
                    <span class="input-group-addon"> <i class="font-icon font-icon-calend"></i> </span> </div>
                </div>
              </div>
              <div class="col-lg-8">
                <fieldset class="form-group required">
                  <label class="form-label">Address</label>
                  <input type="text" class="form-control" name="address" id="address"  placeholder="Address" value="<?php echo $driver_single_data[0]['address']; ?>">
                </fieldset>
              </div>
              <div class="col-lg-4 ">
                <fieldset class="form-group required">
                  <label class="form-label">Driving License Number</label>
                  <input type="text" class="form-control" name="license_number" id="license_number"  placeholder="Driving License Number" maxlength="15"  value="<?php echo $driver_single_data[0]['license_number']; ?>" onkeypress="return onlyAlphaNumeric(event)">
                </fieldset>
              </div>
              <div class="col-lg-8" style="margin-bottom: 15px;">
                <textarea rows="2" class="form-control" name="remarks" id="remarks" placeholder="Remarks"><?php echo $driver_single_data[0]['remarks']; ?></textarea>
              </div>
            </div>
            <div class="col-lg-2 "> 
              <div class="photo-block photo-panel">
                <img id="images"  class="img-circle" src="../<?php echo $driver_single_data[0]['photo']; ?>" style="width: 140px; height: 140px;">
                <span class="btn"><span id="change-profile-pic">Add Photo</span></span>
                <input type="hidden" value="<?php echo $driver_single_data[0]['photo']; ?>" name="img_path" id="img_path">
              </div>
            </div>
          </div>
          <div class="row alert alert-info">
            <h5 >Assign Warehouse</h5>
            <div class="col-lg-8">
              <fieldset class="form-group">
                <label class="form-label" >Assign Warehouse</label>
                <select id="warehouse_id" name="warehouse_id" class="form-control" onChange="cabnumberdetails(this.value)" disabled="true">
                  <option  value="">--Select Warehouse--</option>
                  <?php foreach ($warehouse_data as $warehouse) { ?>
                  <option <?php if($driver_single_data[0]['warehouse_id']==$warehouse['id']){ echo "Selected"; } else { echo ""; } ?> value="<?php echo $warehouse['id']; ?>"> <?php echo $warehouse['warehouse_name']; ?> </option>

                  <?php } ?>
                </select>
              </fieldset>
            </div>
            <div class="col-lg-4" id="cab_number1">
              <fieldset class="form-group">
                <label class="form-label">Cab Number</label>
                <input type="text" class="form-control" name="cab_number" id="cab_number"  placeholder="Cab Number" value="<?php echo $driver_single_data[0]['cab_number']; ?>" readonly> 
              </fieldset>
            </div>
          </div>
          <div class="row alert alert-info">
            <h5 >Login Details</h5>
            <div class="col-lg-4">
              <fieldset class="form-group required">
                <label class="form-label">Driver Email</label>
                <input type="text" class="form-control" name="d_email" id="d_email" placeholder="Driver Email" value="<?php echo $driver_single_data[0]['driver_email']; ?>" disabled>
              </fieldset>
            </div>
            <div class="col-lg-4">
              <fieldset class="form-group">
                <label class="form-label" >Change Password ?</label>
                <div class="checkbox-toggle -large">
                  <input type="checkbox" class="is_scalable" id="chkScalable" />
                  <label for="chkScalable"></label>
                </div>
              </fieldset>
              <input type="hidden"  id="scale" name="scale" />
            </div>
            <div class="col-lg-4">
            </div>
          </div>
          <div id="dvScalable" style="display: none" >
            <div class="row alert alert-info">
              <h5 >Password Change</h5>
              <div class="col-lg-4">
                <fieldset class="form-group required">
                  <label class="form-label">Old Password</label>
                  <input type="password" id="txt_old_password" name="txt_old_password"  class="form-control" placeholder="Old Password">
                  <!--<input id="password" type="text" name="password" class="form-control">-->
                </fieldset>
              </div>
              <div class="col-lg-4">
                <fieldset class="form-group required">
                  <label class="form-label">New Password</label>
                  <input type="password" class="form-control" name="txt_new_password" id="txt_new_password" placeholder="New Password">
                </fieldset>
                <input type="hidden"  id="mypassnew" name="mypassnew" />
              </div>
              <div class="col-lg-4">
                <fieldset class="form-group required">
                  <label class="form-label">Confirm New Password</label>
                  <input type="password" class="form-control" name="txt_confirm_new_password" id="txt_confirm_new_password" placeholder="Confirm New Password" >
                </fieldset>
              </div>
            </div>
          </div>
          <div class="row alert alert-info">
            <h5 >Emergency Contact Details</h5>
            <div class="col-lg-3">
              <fieldset class="form-group">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="name" id="name" placeholder="Name" value="<?php if(isset($emergency_contact_detail[0])){ echo $emergency_contact_detail[0]; } ?>" onkeypress="return onlyAlphaNumeric(event)" > 
              </fieldset>
            </div>
            <div class="col-lg-2">
              <fieldset class="form-group">
                <label class="form-label">Mobile Number</label>
                <input type="text" class="form-control" name="mobile_number" id="mobile_number"  placeholder="Mobile Number" maxlength="10" value="<?php if(isset($emergency_contact_detail[1])){ echo $emergency_contact_detail[1]; } ?>" onkeypress="return onlyNumbers(event)" > 
              </fieldset>
            </div>
            <div class="col-lg-3">
              <fieldset class="form-group">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" name="email" id="email" placeholder="Email" value="<?php if(isset($emergency_contact_detail[2])){ echo $emergency_contact_detail[2]; } ?>"> 
              </fieldset>
            </div>
            <div class="col-lg-4">
              <fieldset class="form-group">
                <label class="form-label">Address</label>
                <input type="text" class="form-control" name="address1" id="address1" placeholder="Address" value="<?php if(isset($emergency_contact_detail[3])){echo $emergency_contact_detail[3]; } ?>"> 
              </fieldset>
            </div>
          </div>
          <div class="col-lg-10">
            <!--<div class="checkbox-toggle -large">
              <?php if($driver_single_data[0]['status']==1)
              { ?>
                <input type="checkbox" id="status_value" checked>
                <label for="status_value">Status</label>
              <?php } else { ?>
                <input type="checkbox" id="status_value">
                <label for="status_value">Status</label>
              <?php  } ?>
            </div>-->
          </div>
          <div class="col-lg-2">
            <button type="submit" class="btn btn-success btn-block" id="submit">Save</button>
          </div>
        </form>
      </div>

      <div id="profile_pic_modal" class="modal fade">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               <h3>Upload  Picture</h3>
            </div>
            <div class="modal-body">
              <form id="cropimage" method="post" enctype="multipart/form-data" action="<?php echo base_url();?>Driver_cntrl/change_pic">
                <strong>Upload Image:</strong> <br><br>
                <input type="file" name="profile-pic" id="profile-pic"  required="true" />
                <input type="hidden" name="hdn-profile-id" id="hdn-profile-id" value="1" />
                <input type="hidden" name="hdn-x1-axis" id="hdn-x1-axis" value="" />
                <input type="hidden" name="hdn-y1-axis" id="hdn-y1-axis" value="" />
                <input type="hidden" name="hdn-x2-axis" value="" id="hdn-x2-axis" />
                <input type="hidden" name="hdn-y2-axis" value="" id="hdn-y2-axis" />
                <input type="hidden" name="hdn-thumb-width" id="hdn-thumb-width" value="" />
                <input type="hidden" name="hdn-thumb-height" id="hdn-thumb-height" value="" />
                <input type="hidden" name="action" value="" id="action" />
                <input type="hidden" name="image_name" value="" id="image_name" />
                <input type="hidden" class="form-control" name="id" id="id"  placeholder="Driver First Name" value="<?php echo $driver_single_data[0]['id']; ?>">
                <div id='preview-profile-pic'></div>
              <div id="thumbs" style="padding:5px; width:600p"></div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" id="save_crop" class="btn btn-primary">Crop & Save</button>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
<!--.page-content--> 
<?php $this->load->view('layout/admin_js.php'); ?>

<script type="text/javascript">
var birth_date = '<?php echo $driver_single_data[0]['driver_birth_date']; ?>';
var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");

$("#daterange3").val(date_of_birth);
$(function() 
{
  $('#daterange3').daterangepicker(
  {
    singleDatePicker: true,
    showDropdowns: true,
    locale: 
    {
      format:'<?php echo $date_format[0]['option_value']; ?>'
    },
    maxDate:current_value,
  });
});
function cabnumberdetails(id)
{
  var warehouse_id=id;
  $.ajax(
  {
    type: "POST",
    url: '<?php echo base_url();?>Driver_cntrl/warehouse_cabnumber',
    data: "warehouse_id="+warehouse_id,
    success: function(data)
    {
      $('#cab_number1').html(data);
    },
  });
}
$(document).ready(function (e) 
{
  $("#uploadForm").on('submit',(function(e) 
  {
    e.preventDefault();

    var dob=$("#daterange3").val();
  
    var main_date=moment(dob, "<?php echo $date_format[0]['option_value']; ?>").format("YYYY-MM-DD");
  
    $("#actual_date_of_birth").val(main_date);

    var d_first_name   = $("#d_first_name").val();
    var d_last_name    = $("#d_last_name").val();
    var contact_number = $("#contact_number").val();
    var license_number = $("#license_number").val();
    var warehouse_id   = $("#warehouse_id").val();
    var cab_number     = $("#cab_number").val();
    var address        = $("#address").val();
    var d_email        = $("#d_email").val();
    var email          = $("#email").val();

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
     
    $("#scale").val(is_scalable_value);
    $("#mypassnew").val(new_password);

    //----Start----Check For Email Validation------------------------------
    var chk_email_Valid=0;
    var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
    if (reg.test(d_email) == false) 
    {
        chk_email_Valid=1;
    }

     var emergency_email=0;
    if(!email=="")
    {
     if (reg.test(email) == false) 
     {
        emergency_email=1;
     }
    }
    //----End----Check For Email Validation------------------------------
    if(d_first_name=="")
    {
      swal(
      {
        title: "Please Enter First Name !!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      })
    }
    else if(d_last_name =="")
    {
      swal(
      {
        title: "Please Enter Last Name !!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      })
    }
    else if(contact_number =="")
    {
      swal(
      {
        title: "Please Enter Contact Number !!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      })
    }
    else if(license_number =="")
    {
      swal(
      {
        title: "Please enter license number!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      })
    }
    else if(warehouse_id =="")
    {
      swal(
      {
        title: "Please select warehouse!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      })
    }
    else if(cab_number =="")
    {
      swal(
      {
        title: "Please enter cab number!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      })
    }
    else if(address=="")
    {
      swal(
      {
        title: "Please enter address!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      })
    }
    else if(d_email=="")
    {
      swal(
      {
        title: "Please enter email!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      })
    }
    else if(chk_email_Valid==1)
    {
      swal(
      {
        title: "Invalid email !",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      });
    }
    else if(emergency_email==1)
    {
      swal(
      {
        title: "Invalid email !",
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
        url: "<?php echo base_url();?>Driver_cntrl/update_driver_user_profile",
        type: "POST",
        data:  new FormData(this),
        contentType: false,
        cache: false,
        processData:false,

        success: function(data)
        {
          swal( 
          {  
            title: "Driver updated successfully!!",
            type: "success",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            window.location="<?php echo base_url(); ?>driver_user/profile";
          });
        },
     });
    }
  }));
});

google.maps.event.addDomListener(window, 'load', function () {
  var places = new google.maps.places.Autocomplete(document.getElementById('address'));
    google.maps.event.addListener(places, 'place_changed', function () {
       var place = places.getPlace();
       var address = place.formatted_address;
       var latitude = place.geometry.location.lat();
       var longitude = place.geometry.location.lng();
    });
});

google.maps.event.addDomListener(window, 'load', function () {
  var places = new google.maps.places.Autocomplete(document.getElementById('address1'));
    google.maps.event.addListener(places, 'place_changed', function () {
       var place = places.getPlace();
       var address = place.formatted_address;
       var latitude = place.geometry.location.lat();
       var longitude = place.geometry.location.lng();
               
    });
});



jQuery('#save_crop').on('click', function(e)
{
    var imgVal = $('#profile-pic').val(); 
    
    if(imgVal=='')
    {
       e.preventDefault();
       alert("please upload image ");   
    } 
    else 
    {


    e.preventDefault();
    var x_axiz,x2_axiz,y_axiz,y2_axiz,thumb_width,thumb_height;
    if(jQuery('#hdn-x1-axis').val()=='')
    { 
      x_axiz='30';
      y_axiz='50';
      x2_axiz='70';
      y2_axiz='70';
      thumb_width='50';
      thumb_height='50';


    }
    else 
    {
      
      x_axiz=jQuery('#hdn-x1-axis').val();
      y_axiz=jQuery('#hdn-y1-axis').val();
      x2_axiz=jQuery('#hdn-x2-axis').val();
      y2_axiz=jQuery('#hdn-y2-axis').val();  
      thumb_width=jQuery('#hdn-thumb-width').val(); 
      thumb_height= jQuery('#hdn-thumb-height').val();  
    }  
 
    params = {
            targetUrl: '<?php echo base_url();?>Driver_cntrl/saveProfilePicTmp',
            action: 'save',
            x_axis: x_axiz,
            y_axis : y_axiz,
            x2_axis: x2_axiz,
            y2_axis : y2_axiz,
            thumb_width :thumb_width ,
            thumb_height:thumb_height
        };
        saveCropImage(params);
     }
    });

    /* Function to save crop images */
    function saveCropImage(params) 
    {
    jQuery.ajax({
      url: params['targetUrl'],
      cache: false,
      dataType: "html",
      data: {
        action: params['action'],
        id: jQuery('#hdn-profile-id').val(),
        t: 'ajax',
                  w1:params['thumb_width'],
                  x1:params['x_axis'],
                  h1:params['thumb_height'],
                  y1:params['y_axis'],
                  x2:params['x2_axis'],
                  y2:params['y2_axis'],
                  image_name :jQuery('#image_name').val()
      },
      type: 'Post',
        success: function (response) {
          jQuery('#profile_pic_modal').modal('hide');

          jQuery(".imgareaselect-border1,.imgareaselect-border2,.imgareaselect-border3,.imgareaselect-border4,.imgareaselect-border2,.imgareaselect-outer , .imgareaselect-handle").css('display', 'none');

          $('img#photo').imgAreaSelect({remove:true});
          var path_slacer='../'+response;
          jQuery("#images").attr('src', path_slacer);
          $("#img_path").val(response);
          jQuery("#preview-profile-pic").html('');
          jQuery("#profile-pic").val();
      },
      error: function (xhr, ajaxOptions, thrownError) 
      {
        
      }
    });
    }
    $("#profile_pic_modal").on("hidden.bs.modal", function () {
     jQuery("#preview-profile-pic").html('');
     jQuery(".imgareaselect-border1,.imgareaselect-border2,.imgareaselect-border3,.imgareaselect-border4,.imgareaselect-border2,.imgareaselect-outer , .imgareaselect-handle").css('display', 'none');

          $('img#photo').imgAreaSelect({remove:true});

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
