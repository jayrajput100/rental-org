<?php
$ci=&get_instance();
$ci->load->helper('data_load');
$get_warduser_menu_data=get_warduser_dynamic_menu_list_data();   
$get_menu_action_name_data=get_menu_action_name_data(); 
$ward_url=get_warduser_dynamic_menu_url();
?>

<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>Edit WardUser</h4>
        </div>
        <div class="tbl-cell col-lg-10"> 
        </div>
      </div>
    </div>
  </header>

  <!-- CHANGES START HERE-->
  <div class="container-fluid">
    <section class="card card-blue-fill ">
      <header class="card-header" role="tab" id="headingOne">Edit WardUser  </header>
      <div  class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
        <div class="row alert alert-info">
        <h5 >Hospitals & Wards</h5>
        <div class="row">
          <div class="col-lg-12">
            <div class="col-lg-6">
              <fieldset class="form-group required">
                <label class="form-label">Hospital Name</label>
                  <input type="hidden" name="my_id"  id="my_id" value="<?php print_r($Ward_User_Record[0]['id']) ?>">
                  <input type="hidden" name="status_id" id="status_id" value="<?php echo $Ward_User_Record[0]['status']; ?>">
                  <select id="dd_hospital_id" class="form-control">
                    <option value="">Select Hospital</option>
                    <?php
                      foreach($Hospital_Record as $HCA)
                      {  
                        $selected=($Ward_User_Record[0]['hospital_id'] == $HCA['id'])?"selected" : " ";
                        echo '<option value="'.$HCA['id'].'" '.$selected.'> '.$HCA['hospital_name'].' ('.$HCA['sort_name'].')</option>';
                      }
                    ?>
                  </select>
              </fieldset>
            </div>
            <div class="col-lg-6">
              <fieldset class="form-group required">
                <label class="form-label">Ward Name</label>
                <select id="dd_ward_id" class="form-control">
                  <option value="0" >Select Ward</option>
                 <?php foreach($Ward_Record as $ward_row) { ?>
                  <option <?php if($Ward_User_Record[0]['ward_id']==$ward_row['id']){ echo "Selected"; } else { echo ""; }  ?> value="<?php echo $ward_row['id']; ?>"><?php echo $ward_row['ward_name']." (".$ward_row['sort_name'].")"; ?></option>
                   <?php  } ?>
                </select>
              </fieldset>
            </div>
          </div>
        </div>
      </div>  
        <div class="row alert alert-info">
          <h5 >Personal Details</h5>
          <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-3">
              <fieldset class="form-group required">
                <label class="form-label">First Name</label>
                  <input type="text" id="txt_user_first_name" name="txt_user_first_name" class="form-control"  placeholder="User First Name" required="required" onkeypress="return onlyAlphaNumeric(event)" value="<?php print_r($Ward_User_Record[0]['firstname']) ?>">
              </fieldset>
            </div>
            <div class="col-lg-3">
              <fieldset class="form-group required">
                <label class="form-label">Last Name</label>
                  <input type="text" id="txt_user_last_name" name="txt_user_last_name"  class="form-control"  placeholder="User Last Name" required="required" onkeypress="return onlyAlphaNumeric(event)"  value="<?php print_r($Ward_User_Record[0]['lastname']) ?>">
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
              <fieldset class="form-group required">
                <label class="form-label">Contact No</label>
                <div class="input-group">
                  <div class="input-group-addon"> <span class="glyphicon glyphicon-earphone"></span> </div>
                  <input type="text" id="txt_user_contact" name="txt_user_contact" class="form-control" placeholder="Contact No" onkeypress="return onlyNumbers(event)" maxlength="10" value="<?php print_r($Ward_User_Record[0]['contact']) ?>">
                </div>
              </fieldset>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <fieldset class="form-group required">
                <label class="form-label">Address</label>
                <input type="text" id="txt_user_address" name="txt_user_address" class="form-control"  placeholder="Address" value="<?php print_r($Ward_User_Record[0]['address']) ?>">
              </fieldset>
            </div>
            <div class="col-lg-6">
              <fieldset class="form-group">
                <label class="form-label">Remarks</label>
                <textarea rows="2" id="txt_user_remarks" name="txt_user_remarks" class="form-control" placeholder="Remarks"><?php print_r($Ward_User_Record[0]['remarks']) ?></textarea>
              </fieldset>
            </div>
          </div>
        </div>
      </div>
      <div class="row alert alert-info">
        <h5 >Login Details</h5>
        <div class="row">
          <div class="col-lg-6">
            <fieldset class="form-group required">
              <label class="form-label">User Email</label>
              <input type="text" id="txt_user_email" name="txt_user_email" class="form-control"  placeholder="User Email" value="<?php print_r($Ward_User_Record[0]['email']) ?>" disabled>
            </fieldset>
          </div>
          <!--<?php 
            $password = $this->encrypt->decode($Ward_User_Record[0]['password']);
          ?>-->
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
      <div id="dvScalable" style="display: none" class="row alert alert-info">
        <h5 >Password Details</h5>
        <div class="row">
          <!--<div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Old Password</label>
              <input type="password" id="txt_old_password" name="txt_old_password"  class="form-control" placeholder="Old Password">
            </fieldset>
          </div>-->
          <div class="col-lg-6">
            <fieldset class="form-group required">
              <label class="form-label">New Password</label>
              <input type="password" class="form-control" name="txt_new_password" id="txt_new_password" placeholder="New Password">
            </fieldset>
          </div>
          <div class="col-lg-6">
            <fieldset class="form-group required">
              <label class="form-label">Confirm New Password</label>
              <input type="password" class="form-control" name="txt_confirm_new_password" id="txt_confirm_new_password" placeholder="Confirm New Password" >
            </fieldset>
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
      <div class="col-lg-12">
         <div class="col-lg-7">
          <!-- -----Start---First Level Menu-------------- -->
          <div class="dd" id="nestable">
            <ul class="dd-list">
              <li>
                <label class="dd-handle"><input type="checkbox" name="selectall" id="selectall"/> Select All </label>
              </li>
            </ul>
          
             <ul id="tree" class="dd-list">
                  <?php if (isset($get_warduser_menu_data)) { foreach ($get_warduser_menu_data as $menu) { ?>
                  <li class="dd-item">
                    <label class="dd-handle">
                      <?php if($menu->menu_id==1){ ?>
                         <input type="checkbox" name="ParentCheckBox" id="<?php echo $menu->menu_id; ?>" class="ParentCheckBox_<?php echo $menu->menu_id; ?>" value="<?php echo $menu->menu_id; ?>" checked disabled>
                      <?php } else { ?> 
                         <input type="checkbox" name="ParentCheckBox" id="<?php echo $menu->menu_id; ?>" class="ParentCheckBox_<?php echo $menu->menu_id; ?> warduser"  <?php foreach (json_decode($Ward_User_Record[0]['roles_json']) as $key => $value) { if($value==$menu->menu_id) {?>
                    checked
                  <?php } } ?> value="<?php echo $menu->menu_id; ?>" >
                     <?php  } echo $menu->menu_name; ?>
                      <?php if((isset($menu->menu_action)) && ($menu->menu_action!="")) { ?>
                          <?php
                            $parent_item=json_decode($menu->menu_action,true);
                            foreach ((array)$parent_item as $value_1) 
                            {
                              foreach ($value_1 as $key_2 => $value_2) 
                              {
                                foreach ($value_2 as $key_3 => $value_3) 
                                {
                                  foreach ($get_menu_action_name_data as $w_action) 
                                  {
                                    if($value_3==$w_action['action_id'])
                                    {
                                ?>
                                  <input type="checkbox" name="ChildCheckBox<?php echo $menu->menu_id; ?>" id="<?php echo $menu->menu_id; ?>" class="ChildCheckBox_action_<?php echo $menu->menu_id; ?> warduser" value="<?php echo $value_3; ?>"  <?php 
                              foreach (json_decode($Ward_User_Record[0]['json_action']) as $key => $value) 
                              {
                                if($key==$menu->menu_id)
                                {
                                  foreach ($value as $new_value) 
                                  {
                                    if($new_value==$w_action['action_id'])
                                    {
                                      ?>
                                      checked
                                      <?php
                                    }
                                  }
                                }
                              }
                              ?>/> <?php echo $w_action['action_title']; ?>
                                <?php
                                    }
                                  }
                                }
                              }
                            }
                            ?>
                            <?php } ?>
                    </label>
                                          <ul class="dd-list">

                      <?php if (isset($menu->children)) { foreach ($menu->children as $child) { ?>
                      <li class="dd-item">
                        <label class="dd-handle">
                          <input type="checkbox" name="ParentCheckBox" class="ChildCheckBox_<?php echo $child->menu_id; ?> warduser" id="<?php echo $child->menu_id; ?>" value="<?= $child->menu_id ?>"  <?php foreach (json_decode($Ward_User_Record[0]['roles_json']) as $key => $value) { if($value==$child->menu_id) {?>
                    checked
                  <?php } } ?>/> <?= $child->menu_name; ?>
                          <?php if((isset($child->menu_action)) && ($child->menu_action!="")) {?>
                          <?php
                            $parent_item=json_decode($child->menu_action,true);
                            foreach ((array)$parent_item as $value_1) 
                            {
                              foreach ($value_1 as $key_2 => $value_2) 
                              {
                                foreach ($value_2 as $key_3 => $value_3) 
                                {
                                  foreach ($get_menu_action_name_data as $w_action) 
                                  {
                                    if($value_3==$w_action['action_id'])
                                    {
                                ?>
                                  <input type="checkbox" name="ChildCheckBox<?php echo $child->menu_id; ?>" id="<?php echo $child->menu_id; ?>" class="ChildCheckBox_action_<?php echo $child->menu_id; ?> warduser" value="<?= $value_3 ?>"  <?php 
                              foreach (json_decode($Ward_User_Record[0]['json_action']) as $key => $value) 
                              {
                                if($key==$child->menu_id)
                                {
                                  foreach ($value as $new_value) 
                                  {
                                    if($new_value==$w_action['action_id'])
                                    {
                                      ?>
                                      checked
                                      <?php
                                    }
                                  }
                                }
                              }
                              ?>/> <?php echo $w_action['action_title']; ?>
                                <?php
                                    }
                                  }
                                }
                              }
                            }
                            ?>
                            <?php } ?>
                        </label>
                
                       
                    
                      </li>
                    
                      <?php } } ?>
                        </ul>
                  </li>
                  <?php } } ?>
                </ul>
          </div>
          <!-- -----End---First Level Menu-------------- -->
        </div>
      <div class="col-lg-4">
      </div>
      <div class="col-lg-2">
      </div>
    </div>   
  </div>
</section>
</div>
<!-- CHANGES END HERE-->
</div>

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/jquery-checktree.js"></script>
<script>
$('#tree').checktree();$('#selectall').click(function()
{ 
  if($(this).prop("checked") == true)
  {
    $('.warduser').each(function() 
    {
      this.checked = true;                        
    });
  } 
  else 
  {
    $('.warduser').each(function() 
    {
      this.checked = false;                       
    });
  }
});

$('.warduser').change(function()
{
  if($('.warduser:checked').length==0)
  {
    $('#selectall').prop('checked', !'checked');
  }
});
<?php foreach ($ward_url as $key => $a_url) { ?>

$('.ParentCheckBox_<?php echo $a_url->menu_id; ?>').click(function()
{ 
   if($(this).prop("checked") == true)
  {
    $('.ChildCheckBox_action_<?php echo $a_url->menu_id; ?>').prop('checked', 'checked');
  }
  else if($(this).prop("checked") == false)
  {
    $('.ChildCheckBox_action_<?php echo $a_url->menu_id; ?>').prop('checked', !'checked'); 
  } 
});

$('.ChildCheckBox_<?php echo $a_url->menu_id; ?>').click(function()
{ 
  if($(this).prop("checked") == true)
  {
    $('.ChildCheckBox_action_<?php echo $a_url->menu_id; ?>').prop('checked', 'checked'); 
  }
  else if($(this).prop("checked") == false)
  {
    $('.ChildCheckBox_action_<?php echo $a_url->menu_id; ?>').prop('checked', !'checked'); 
  } 
});

$('.ChildCheckBox_action_<?php echo $a_url->menu_id; ?>').click(function()
{ 
  if($(this).prop("checked") == true)
  {
    $('.ChildCheckBox_<?php echo $a_url->menu_id; ?>').prop('checked', 'checked');
    $('.ParentCheckBox_<?php echo $a_url->menu_id; ?>').prop('checked', 'checked');
  }
});
<?php } ?>

</script>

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
  $(function() 
  {
     var birth_date = '<?php echo $Ward_User_Record[0]['dob']; ?>';    
      if(birth_date=="")
      {
          //var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");
          //$("#txt_user_dob").val('1984-10-24');  
      }
      else 
      {
          var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");
          $("#txt_user_dob").val(birth_date);  
      }  
    $("#txt_user_dob").mouseup(function()
    {
       if(birth_date=="")
       {
          var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");
          $("#txt_user_dob").val('1984-10-24');  
       }
      
          $('#txt_user_dob').daterangepicker(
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
  });
  $(document).ready(function()
  {   
    $('#dd_hospital_id').change(function()
    {
      var hosp_id=$('#dd_hospital_id').val();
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
                html +='<option value='+v['id']+'>'+v['ward_name']+' ('+v['sort_name']+')</option>';           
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
    var Menu_Json_Array = [];
    var json_menu_final=[];
    
    var Menu_Action_Array = [];
    var json_action_final=[];

    var val_menu="";
    var val_action="";
    
    var json_action_ary=[];
    var json_ary_2=[];
    var json_obj_3 = {};

    var myid=$("#my_id").val();

    var hospital_id     = $("#dd_hospital_id").val();
    var ward_id         = $("#dd_ward_id").val();
    var user_first_name = $("#txt_user_first_name").val();
    var user_last_name  = $("#txt_user_last_name").val();
    var user_address    = $("#txt_user_address").val();
    var user_contact    = $("#txt_user_contact").val();
    var user_remarks    = $("#txt_user_remarks").val();
    var status_value    = $("#status_id").val();
    var user_dob        = $("#txt_user_dob").val(); 
    var user_dob_date   = moment(user_dob, "<?php echo $date_format[0]['option_value'] ?>").format("YYYY-MM-DD");

    //var old_password         = $("#txt_old_password").val();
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

    var ival=0;
    //---Start---Get Menu Json CheckBox Selected--------------------
    $("input:checkbox[name=ParentCheckBox]:checked").each(function()
    {
      val_menu="";
      val_menu=$(this).val();
      
      Menu_Json_Array.push(val_menu);

      Menu_Action_Array=[];
      $(this).closest('li').find('input:checkbox[name=ChildCheckBox'+val_menu+']:checked').each(function()
      {
        val_action="";
        val_action=$(this).val();
        Menu_Action_Array.push(val_action);
      });
      if (Menu_Action_Array!=undefined && Menu_Action_Array.length > 0)
      {
        json_obj_3[ival] = {};
        json_obj_3[ival][val_menu]=Menu_Action_Array;
        json_ary_2.push(json_obj_3[ival]);
        ival++;
      }
    });

    if(Menu_Json_Array.length>0)
    {
      json_menu_final=JSON.stringify(Menu_Json_Array);
      json_action_ary=JSON.stringify(json_ary_2);
    }

    if(json_action_ary.length>0)
    {
      /*----------Start----Json Format Change--------------*/
      var new_string_1 = json_action_ary.substring(1, json_action_ary.length-1);
      var new_string_2=new_string_1.replace(/[{}]/g, ''); 
      var new_string_3 = "{"+new_string_2+"}";
      json_action_ary=new_string_3
      /*----------End----Json Format Change--------------*/
    }
    //---End---Get Menu Json CheckBox Selected--------------------

    //alert(json_menu_final+' --- '+json_action_ary);
    //return;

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
      else if(ward_id=="")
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
        title: "Enter Contact No..",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      /*else if(is_scalable_value=="1" && old_password=="" )
      {
        swal(
        {
          title: "Enter old password !!",
          text: "",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });  
      }*/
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
      /*else if(is_scalable_value=="1" && (old_password!=my_db_pass))
      {
        swal(
        {
          title: "Incorrent old passowrd !!",
          text: "",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });  
      }*/
      else if(json_menu_final.length<=0 && json_menu_final=="")
      {
        swal(
        {
          title: "Plese Select Menu Roles !!",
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
          url: "<?php echo base_url();?>Warduser_cntrl/Update_Ward_User_Cntrl", 
          data: 
          {
            myid: myid,
            hospital_id: hospital_id,
            ward_id: ward_id,
            user_first_name: user_first_name,
            user_last_name: user_last_name,
            user_address: user_address,
            user_dob: user_dob_date,
            user_contact: user_contact,
            user_remarks: user_remarks, 
            status_value:status_value,
            new_password:new_password,
            is_scalable_value:is_scalable_value,
            json_menu_final:json_menu_final,
            json_action_ary:json_action_ary
          },
            success:function(data)
            {
              swal(
              {
                title: "Record Updated Success...!",
                type: "success",
                showConfirmButton: false,
                timer: 1500
              },
              function(isConfirm)
              {
                   //location.reload();
                    window.location = "<?php echo base_url();?>warduser/index";
                });
              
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