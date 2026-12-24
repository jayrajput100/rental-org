<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>Update User</h4>
        </div>
        <div class="tbl-cell col-lg-10">
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
  <section class="card card-blue-fill">
     <a data-toggle="collapse"
                   data-parent="#accordion"
                   href="#collapseOne"
                   aria-expanded="true"
                   aria-controls="collapseOne" class="headerlink">  <header class="card-header" role="tab" id="headingOne">Update User<i class="font-icon font-icon-arrow-down"></i> </header></a>
     <div id="" class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
    <div class="col-lg-12">
    <div class="row">
          <div class="col-lg-3">
            <fieldset class="form-group">
              <input type="hidden" name="my_id"  id="my_id" value="<?php print_r($Ward_User_Record[0]['id']) ?>">
              <input type="hidden" name="status_id" id="status_id" value="<?php echo $Ward_User_Record[0]['status']; ?>">
              <label class="form-label">Hospital</label>
              <?php
                foreach($Hospital_Record as $HCA)
                {  
                  if($Ward_User_Record[0]['hospital_id'] == $HCA['id'])
                  { 
              ?>
                    <input type="text" id="dd_hospital_id" name="dd_hospital_id" class="form-control"  value="<?php print_r($HCA['hospital_name']) ?>" readonly>
              <?php
                  }
                }
              ?>
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label">Ward</label>
              <select id="dd_ward_id" class="form-control">
                <option selected="" value="0" >Select Ward</option>
                <?php
                $QURVAL=$Ward_User_Record[0]['hospital_id'];

                $Select = "select distinct(HWI.ward_id)as ward_id,HWT.hospital_ward_name as ward_name,hwi.hospital_id from    hospital_ward_items HWI,hospital_ward_tbl HWT where hwi.ward_id=HWT.id and hwi.hospital_id='$QURVAL'";

                  $query = $this->db->query($Select);
                  $Local_Query_Ary  = $query->result_array();
                  
                  foreach($Local_Query_Ary as $LQA)
                  {
                    $selected=($Ward_User_Record[0]['ward_id'] == $LQA['ward_id'])?"selected" : " ";
                    echo '<option value="'.$LQA['ward_id'].'" '.$selected.'>'.$LQA['ward_name'].'</option>';
                  }
                ?>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label">User First Name</label>
              <input type="text" id="txt_user_first_name" name="txt_user_first_name" class="form-control"  placeholder="User First Name" onkeypress="return onlyAlphaNumeric(event)" value="<?php print_r($Ward_User_Record[0]['firstname']) ?>">
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label">User Last Name</label>
              <input type="text" id="txt_user_last_name" name="txt_user_last_name"  class="form-control"  placeholder="User Last Name" onkeypress="return onlyAlphaNumeric(event)"  value="<?php print_r($Ward_User_Record[0]['lastname']) ?>">
            </fieldset>
          </div>
        </div>
    <div class="row">
      <div class="col-lg-6">
        <fieldset class="form-group">
          <label class="form-label">Address</label>
          <input type="text" id="txt_user_address" name="txt_user_address" class="form-control"  placeholder="Address" value="<?php print_r($Ward_User_Record[0]['address']) ?>">
        </fieldset>
      </div>
      <div class="col-md-3">
        <div class="form-group">
          <label class="form-label">Date of Birth</label>
          <div class='input-group date'>
            <input id="txt_user_dob" name="txt_user_dob" type="text" class="form-control" onkeypress="date_only(event)">
            <span class="input-group-addon"> <i class="font-icon font-icon-calend"></i> </span> </div>
        </div>
      </div>
      <div class="col-lg-3">
        <fieldset class="form-group">
          <label class="form-label">Contact Number</label>
          <div class="input-group">
            <div class="input-group-addon"> <span class="glyphicon glyphicon-earphone"></span> </div>
            <input type="text" id="txt_user_contact" name="txt_user_contact" class="form-control" placeholder="Contact Number" onkeypress="return onlyNumbers(event)" maxlength="10" value="<?php print_r($Ward_User_Record[0]['contact']) ?>">
          </div>
        </fieldset>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4">
        <fieldset class="form-group">
          <label class="form-label">User Email</label>
          <input type="text" id="txt_user_email" name="txt_user_email" class="form-control"  placeholder="User Email" value="<?php print_r($Ward_User_Record[0]['email']) ?>">
        </fieldset>
      </div>
      <?php 
        $password = $this->encrypt->decode($Ward_User_Record[0]['password']);
      ?>
      <div class="col-lg-4">
        <label class="form-label" for="hide-show-password">Password</label>
        <input id="hide-show-password" type="password" class="form-control" value="<?php print_r($password) ?>">
      </div>
      <div class="col-lg-4">
        <label class="form-label" >&nbsp;</label>
        <button type="submit" class="btn btn-warning btn-block" id="generate_pass" name="generate_pass">Auto Generate Password</button>
      </div>
    </div>
    <div class="form-group row">
      <div class="col-sm-12">
        <textarea rows="2" id="txt_user_remarks" name="txt_user_remarks" class="form-control" placeholder="Remarks"><?php print_r($Ward_User_Record[0]['remarks']) ?></textarea>
      </div>
    </div>
  </div>
  <div class="col-lg-10">
    <div class="checkbox-toggle -large">
      <?php if($Ward_User_Record[0]['status']==1){ ?>
      <input type="checkbox" name="status" id="status_value" checked>
      <label for="status_value">Status</label>
     <?php } else { ?>
       <div class="col-lg-10">
         <div class="checkbox-toggle-large">
            <input type="checkbox" name="status" id="status_value">
            <label for="status_value">Status</label>
          </div>
        </div>
     <?php } ?>
    </div>
  </div>
  <div class="col-lg-2">
    <input type="button" id="submit" value="Update Record" class="btn btn-success btn-block">
  </div>
</div>
</section>
</div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>

<script type="text/javascript">
  var birth_date = '<?php echo $Ward_User_Record[0]['dob']; ?>';
  var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");

  $("#txt_user_dob").val(date_of_birth);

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
  
  $(document).ready(function()
  {   
    $('#dd_hospital_id').change(function()
    {
      //var hosp_id=$('#dd_hospital_id').val();
      var hosp_id='<?php echo($Ward_User_Record[0]['hospital_id']) ?>';

      var html='';
        
      $.ajax({"method":"POST",
        "url":"onchange_hospital_dd_edit",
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

$("#status_value").on("click", function () 
{ 
  if($(this).prop("checked") == true)
  {
    $("#status_id").val(1);
  }
  else
  {
    $("#status_id").val(0);
  }
});
$("#submit").click(function()
  { 
    var myid=$("#my_id").val();
    //var hospital_id    = $("#dd_hospital_id").val();
    var hospital_id    = '<?php echo($Ward_User_Record[0]['hospital_id']) ?>';
    var ward_id      = $("#dd_ward_id").val();
    var user_first_name    = $("#txt_user_first_name").val();
    var user_last_name      = $("#txt_user_last_name").val();
    var user_address    = $("#txt_user_address").val();
    var user_contact    = $("#txt_user_contact").val();
    var user_email      = $("#txt_user_email").val();
    var password_show    = $("#hide-show-password").val();
    var user_remarks      = $("#txt_user_remarks").val();
    var status_value        =$("#status_id").val();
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
            url: "<?php echo base_url();?>Hospital_cntrl/Update_Hospital_UserWise_Cntrl", 
            data: {myid: myid,
                  hospital_id: hospital_id,
                  ward_id: ward_id,
                  user_first_name: user_first_name,
                  user_last_name: user_last_name,
                  user_address: user_address,
                  user_dob: user_dob_date,
                  user_contact: user_contact,
                  user_email: user_email,
                  password_show: password_show,
                  user_remarks: user_remarks, 
                  status_value:status_value },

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
                title: "Record Updated Success...!",
                type: "success",
                showConfirmButton: false,
                timer: 1500
                },
                function(isConfirm)
                {
                  //location.reload();
                  window.location = "<?php echo base_url();?>hospitals/adduser";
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

