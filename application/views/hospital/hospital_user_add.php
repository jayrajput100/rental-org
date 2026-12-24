<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>Hospital Users</h4>
        </div>
        <div class="tbl-cell col-lg-10">
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
  <section class="card card-blue-fill ">
     <a data-toggle="collapse"
                   data-parent="#accordion"
                   href="#collapseOne"
                   aria-expanded="true"
                   aria-controls="collapseOne" class="headerlink">  <header class="card-header" role="tab" id="headingOne">Add Hospital Users<i class="font-icon font-icon-arrow-down"></i> </header></a>
     <div id="collapseOne" class="card-block panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
    <div class="col-lg-12">
    <div class="row">
      <div class="col-lg-3">
        <fieldset class="form-group">
          <label class="form-label">Hospital</label>
          <?php foreach ($Hospital_Record as $HCA) { ?>
           <input type="text" id="dd_hospital_id" name="dd_hospital_id" class="form-control"  value="<?php print_r($HCA['hospital_name']) ?>" readonly> 
          <?php } ?>
        </fieldset>
      </div>

      <div class="col-lg-3">
        <fieldset class="form-group">
          <label class="form-label">Ward</label>
          <select id="dd_ward_id" class="form-control">
            <option selected="" value="0" >Select Ward</option>
            <?php foreach ($Get_Hospital_Wards as $WUR) { ?>
              <option value="<?php echo $WUR['ward_id']; ?>">
                <?php echo $WUR['ward_name']; ?>
              </option>
            <?php } ?>
          </select>
        </fieldset>
      </div>
        
         <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label">User First Name</label>
              <input type="text" id="txt_user_first_name" name="txt_user_first_name" class="form-control"  placeholder="User First Name" onkeypress="return onlyAlphaNumeric(event)">
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label">User Last Name</label>
              <input type="text" id="txt_user_last_name" name="txt_user_last_name"  class="form-control"  placeholder="User Last Name" onkeypress="return onlyAlphaNumeric(event)">
            </fieldset>
          </div>
        </div>
    <div class="row">
      <div class="col-lg-6">
        <fieldset class="form-group">
          <label class="form-label">Address</label>
          <input type="text" id="txt_user_address" name="txt_user_address" class="form-control"  placeholder="Address">
        </fieldset>
      </div>
      <div class="col-md-3">
        <div class="form-group">
          <label class="form-label">Date of Birth</label>
          <div class='input-group date'>
            <!--<input id="daterange3" type="text" value="10/24/1984" class="form-control" onkeypress="date_only(event)">-->
            <input id="txt_user_dob" name="txt_user_dob" type="text" class="form-control" onkeypress="date_only(event)">
            <span class="input-group-addon"> <i class="font-icon font-icon-calend"></i> </span> </div>
        </div>
      </div>
      <div class="col-lg-3">
        <fieldset class="form-group">
          <label class="form-label">Contact Number</label>
          <div class="input-group">
            <div class="input-group-addon"> <span class="glyphicon glyphicon-earphone"></span> </div>
            <input type="text" id="txt_user_contact" name="txt_user_contact" class="form-control" placeholder="Contact Number" onkeypress="return onlyNumbers(event)" maxlength="10">
          </div>
        </fieldset>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4">
        <fieldset class="form-group">
          <label class="form-label">User Email</label>
          <input type="text" id="txt_user_email" name="txt_user_email" class="form-control"  placeholder="User Email" >
        </fieldset>
      </div>
      <div class="col-lg-4">
        <label class="form-label" for="hide-show-password">Password</label>
        <input id="hide-show-password" type="password" class="form-control" value="Example">
        <!--<input  id="txt_user_password" name="txt_user_password" type="password" class="form-control" value="Example">-->
      </div>
      <div class="col-lg-4">
        <label class="form-label" >&nbsp;</label>
        <button type="submit" class="btn btn-warning btn-block" id="generate_pass" name="generate_pass">Auto Generate Password</button>
      </div>
    </div>
    <div class="form-group row">
      <div class="col-sm-12">
        <textarea rows="2" id="txt_user_remarks" name="txt_user_remarks" class="form-control" placeholder="Remarks"></textarea>
      </div>
    </div>
  </div>
  <div class="col-lg-10">
    <div class="checkbox-toggle -large">
      <input type="checkbox" class="input" name="status" id="status" checked >
      <label for="status">Status</label>
    </div>
  </div>
  <div class="col-lg-2">
    <!--<button type="submit" class="btn btn-success btn-block" id="Save_Record">Save</button>-->
    <input type="button" id="submit" value="Save" class="btn btn-success btn-block">
  </div>
</div>
</section>
    <section class="card card-blue-fill">
        <header class="card-header">List Hospital Users</header>
        <div class="card-block">
        <table id="example" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th>Name</th>
              <th>Hospital</th>
              <th>Ward</th>
              <th>Mobile</th>
              <th>Email</th>
              <th>Status</th>
              <th width="10%">Action</th>
            </tr>
          </thead>
          <tfoot>
            <tr>
              <th>Name</th>
              <th>Hospital</th>
              <th>Ward</th>
              <th>Mobile</th>
              <th>Email</th>
              <th>Status</th>
              <th width="10%">Action</th>
            </tr>
          </tfoot>
          <tbody>
          <?php if($Ward_User_Record)
          {
            foreach($Ward_User_Record as $W_User_Rec): ?>
            <tr>
            <td><?php echo $W_User_Rec['firstname']; ?></td>
            <td><?php echo $W_User_Rec['hospital_name']; ?></td>
            <td><?php echo $W_User_Rec['hospital_ward_name']; ?></td>
            <td><?php echo $W_User_Rec['contact']; ?></td>
            <td><?php echo $W_User_Rec['email']; ?></td>
            <td>
              <?php if($W_User_Rec['status']==1){ ?>
                  <span class="label label-success">Active</span>
                  <?php } else  { ?> 
                  <span class="label label-default">Inactive</span>       
                <?php } ?>
            </td>
            <td>
              <input type="hidden" name="delete_id_<?php echo $W_User_Rec['id']; ?>" id="delete_id_<?php echo $W_User_Rec['id']; ?>" value="<?php echo $W_User_Rec['id']; ?>">

              <input type="hidden" name="status_<?php echo $W_User_Rec['id']; ?>" id="status_<?php echo $W_User_Rec['id']; ?>" value="<?php echo $W_User_Rec['status']; ?>">

              <div class="dropdown dropdown-typical">
                <a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span></a>
                <div class="dropdown-menu" aria-labelledby="dd-header-form-builder">
                  <form method="post" target="_self" action ="<?php echo base_url();?>hospitals/viewuser" >
                  <input type="hidden" name="id" value="<?php echo $W_User_Rec['id']; ?>" />
                  <button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg2"><span class="glyphicon glyphicon-eye-open"></span> View User</button>
                </form>
                <form method="post" target="_self" action ="<?php echo base_url();?>hospitals/updateuser">
                  <input type="hidden" name="id" value="<?php echo $W_User_Rec['id']; ?>" />
                  <button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-pencil"></span> Edit User</button>
                </form>
                
                <a class="dropdown-item" href="#" data-toggle="modal" id="status_update_<?php echo $W_User_Rec['id']; ?>">
                  <span class="glyphicon glyphicon-off">
                  </span> Active / Inactive
                </a>
                <div class="dropdown-divider"></div>
                  <a class="dropdown-item swal-btn-warning" href="#" data-toggle="modal" id="delete_<?php echo $W_User_Rec['id']; ?>">
                  <span class="glyphicon glyphicon-trash"></span> Delete User
                  </a> 
                <div class="dropdown-divider"></div>
                
                <form method="post" target="_blank" action ="<?php echo base_url();?>hospitalswards/autologin">
                  <input type="hidden" name="u_name" value="<?php echo $W_User_Rec['email']; ?>" />
                  <input type="hidden" name="p_word" value="<?php echo $W_User_Rec['password']; ?>" />
                  <button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-log-in"></span>Auto Login</button>
                </form>
                </div>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
             <?php } ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
  var birth_date = '1984-10-24';
  var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");
  $("#txt_user_dob").val(date_of_birth);

  $(document).ready(function()
  {   
    $('#dd_hospital_id').change(function()
    {
      //var hosp_id=$('#dd_hospital_id').val();
      var hosp_id='<?php echo($Hospital_Record[0]['id']) ?>';
      
      var html='';
        
      $.ajax({"method":"POST",
        "url":"onchange_hospital_dd",
        "data":"hosp_val="+hosp_id,

        success:function(data)
          {
            $("#dd_ward_id").val();  
              var result=$.parseJSON(data);
              html='<option value=>Select Ward</option>'

            $( result ).each(function(k,v ) 
            {
                html +='<option value='+v['ward_id']+'>'+v['ward_name']+'</option>';           
            });
            $("#dd_ward_id").empty().append(html);
          },
          error:function(data)
          {
          }
        });
      }); 
  });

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
$(function() 
{
  $('#txt_user_dob').daterangepicker({singleDatePicker: true,showDropdowns: true,locale: 
      {format: '<?php echo $date_format[0]['option_value']; ?>'},});
});
$("#generate_pass").click(function()
{
  var chars = "abcdefghijklmnopqrstuvwxyz!@#$%^&*()-+<>ABCDEFGHIJKLMNOP1234567890";
  var pass = "";

  for (var x = 0; x < 8; x++) 
  {
      var i = Math.floor(Math.random() * chars.length);
      pass += chars.charAt(i);
  }
  $("#hide-show-password").val(pass) ;
});
//----Inser Ward User---------
$("#submit").click(function()
  { 
    //var hospital_id    = $("#dd_hospital_id").val();
    var hospital_id='<?php echo($Hospital_Record[0]['id']) ?>';
    //var hospital_id='<?php print_r($_SESSION['hospital']['hosp_id']); ?>';

    var ward_id      = $("#dd_ward_id").val();
    var user_first_name    = $("#txt_user_first_name").val();
    var user_last_name      = $("#txt_user_last_name").val();
    var user_address    = $("#txt_user_address").val();
    var user_contact    = $("#txt_user_contact").val();
    var user_email      = $("#txt_user_email").val();
    var password_show    = $("#hide-show-password").val();
    var user_remarks      = $("#txt_user_remarks").val();
    var user_dob      = $("#txt_user_dob").val(); 
    var user_dob_date = moment(user_dob, "<?php echo $date_format[0]['option_value'] ?>").format("YYYY-MM-DD");

    //----Start----Check For Email Validation------------------------------
    var chk_email_Valid=0;
    var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
    if (reg.test(user_email) == false) 
    {
        chk_email_Valid=1;
    }
    else
    {
      if ($.isNumeric(user_email.slice(0, 1))) 
      {
        chk_email_Valid=1;
      }
    }
    //----End----Check For Email Validation------------------------------

    inputs = $('.input');
    inputs.each(function() 
    {
      var value;
      if( $( this ).attr( 'type' ) === 'checkbox' ) 
      {
        value = $(this).is( ':checked' ) ? 1: 0;
      }
      else
      {
        value = $(this).val();
      }

      if(hospital_id=="")
      {
        swal({
        title: "Select Hospital Name...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      else if(ward_id=="0")
      {
        swal({
        title: "Select Ward Name...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      else if(user_first_name=="")
      {
        swal({
        title: "Enter First Name...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      else if(user_last_name=="")
      {
        swal({
        title: "Enter Last Name...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      else if(user_address=="")
      {
        swal({
        title: "Enter Address...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      else if(user_dob_date=="")
      {
        swal({
        title: "Enter Birth Date...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      else if(user_contact=="")
      {
        swal({
        title: "Enter Contact No...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      else if(user_email=="")
      {
        swal({
        title: "Enter Email...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      else if(chk_email_Valid==1)
      {
        swal({
        title: "Invalid email !",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      else if(password_show=="")
      {
        swal({
        title: "Enter Password...",
        text: "",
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
            url: "<?php echo base_url();?>Hospital_cntrl/Insert_Hospital_UserWise_Cntrl", 
            data: {hospital_id: hospital_id,
                  ward_id: ward_id,
                  user_first_name: user_first_name,
                  user_last_name: user_last_name,
                  user_address: user_address,
                  user_dob: user_dob_date,
                  user_contact: user_contact,
                  user_email: user_email,
                  password_show: password_show,
                  user_remarks: user_remarks, 
                  a_status:value },
            success:function(data)
            {
              if(data==1)
              {
                swal({
                   title: "Email Already Exist...",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==2)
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
                title: "Record Saved !",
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
});
//Insert User Ward 
</script>
<script type="text/javascript">
  <?php if($Ward_User_Record)
  {
  foreach($Ward_User_Record as $W_User_Rec): ?>

 $( document ).on( "click", "#status_update_<?php echo $W_User_Rec['id']; ?>", function(e) {

 
    var id=$("#delete_id_<?php echo $W_User_Rec['id']; ?>").val(); 
    var status_field =  $("#status_<?php echo $W_User_Rec['id']; ?>").val(); 
//--------------------------------------------------------------------------------------------------------------
    if(status_field==1)
    {
      swal({title: "Are you sure to inactive status!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-success",
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            closeOnConfirm: false,
            closeOnCancel: true
            },
      function(isConfirm) 
      {
        if (isConfirm) 
        {
          $.ajax({type: "POST",
                  url: "<?php echo base_url();?>Hospital_cntrl/Status_Update_Hospital_UserWise_Cntrl", 
                  data: {id:id, status_field:status_field},
                  
                  success:function(data)
                  {
                    swal({title: "Inactive!",
                          text: "Status Inactive",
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
      }
      else if(status_field==0)
      {
        swal({title: "Are you sure to active status!",
              type: "warning",
              showCancelButton: true,
              confirmButtonClass: "btn-success",
              confirmButtonText: "Yes",
              cancelButtonText: "No",
              closeOnConfirm: false,
              closeOnCancel: true},
        function(isConfirm) 
        {
          if (isConfirm) 
          {
              $.ajax({type: "POST",
                      url: "<?php echo base_url();?>Hospital_cntrl/Status_Update_Hospital_UserWise_Cntrl", 
                      data: {id:id, status_field:status_field},
              success:function(data)
              {
                swal({title: "Active!",
                      text: "Status Active.",
                      type: "success",
                      showConfirmButton: false,
                      timer: 1500},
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
      }
//--------------------------------------------------------------------------------------------------------------
  });
  
   $( document ).on( "click", "#delete_<?php echo $W_User_Rec['id']; ?>", function(e) {
  

    swal(
        {
          title: "Are you sure to delete this record?",
          text: "",
          type: "warning",
          showCancelButton: true,
          confirmButtonClass: "btn-success",
          confirmButtonText: "Yes",
          cancelButtonText: "No",
          closeOnConfirm: false,
          closeOnCancel: true
        },
        function(isConfirm) 
        {
          if (isConfirm) 
          {
            var id=$("#delete_id_<?php echo $W_User_Rec['id']; ?>").val();

            $.ajax(
            {
              url: "<?php echo base_url(); ?>Hospital_cntrl/Delete_Hospital_UserWise_Cntrl",
              type: "POST",
              data: {"id":id},

              success: function (data) 
              { 
                swal(
                {
                  title: "Deleted!",
                  text: "record is removed.",
                  type: "success",
                  //confirmButtonClass: "btn-success"
                  showConfirmButton: false,
                  timer: 1000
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
          /*else 
          {
            swal({
              title: "Cancelled",
              text: "Cancelled",
              type: "error",
              confirmButtonClass: "btn-danger"
            });
          }*/
        });
      });
    <?php endforeach; ?>
    <?php } ?>
  </script>

