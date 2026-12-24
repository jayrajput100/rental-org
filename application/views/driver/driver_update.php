<?php

  $ci=&get_instance(); 
  $ci->load->helper('data_load');
  $driver_url=get_driver_dynamic_menu_url();
  $driver_menu=get_driver_dynamic_menu_list_data(); 
  $driver_action=get_menu_action_name_data();

  $json_value=$driver_single_data[0]['emergency_contact_detail'];
  $myarray=json_decode($json_value,TRUE);
  @$value=implode(":",$myarray[0]);
  $emergency_contact_detail=explode(":",$value);
  @$password = $this->encrypt->decode($driver_single_data[0]['password']);
 
  $driver_roles=json_decode($driver_single_data[0]['driver_roles'],TRUE);
  
  $driver_data_action=json_decode($driver_single_data[0]['driver_action']);
  
?>
<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-12">
          <h4>Edit Driver # <?php echo $driver_single_data[0]['driver_first_name'].' '.$driver_single_data[0]['driver_last_name']; ?></h4>
        </div>
        <div class="tbl-cell col-lg-10"> 
        </div>
      </div>
    </div>
  </header>
<!-- CHANGES START HERE-->
<div class="container-fluid">
  <section class="card card-blue-fill ">
      <header class="card-header" role="tab" id="headingOne">Edit Driver  </header>
      <div  class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
        <form id="uploadForm" method="post" enctype="multipart/form-data">
          <div class="row alert alert-info">
            <h5 >Personal Details</h5>
            <div class="col-lg-10">
              <input type="hidden" name="status_id" id="status_id" value="1">
              <input type="hidden" name="driver_id" id="driver_id" value="<?php echo $driver_single_data[0]['id']; ?>">

              <input type="hidden" name="array_menu[]" id="array_menu" >
              <input type="hidden" name="array_action[]" id="array_action" >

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
                    <input id="daterange3" type="text" name="date_of_birth" class="form-control datepicker" onkeypress="date_only(event)" value="<?php echo $driver_single_data[0]['driver_birth_date']; ?>">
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
                  <input type="text" class="form-control" name="license_number" id="license_number"  placeholder="Driving License Number" maxlength="20"  value="<?php echo $driver_single_data[0]['license_number']; ?>" onkeypress="return onlyAlphaNumeric(event)">
                </fieldset>
              </div>
              <div class="col-lg-8" style="margin-bottom: 15px;">
                <textarea rows="2" class="form-control" name="remarks" id="remarks" placeholder="Remarks"><?php echo $driver_single_data[0]['remarks']; ?></textarea>
              </div>
            </div>
            <div class="col-lg-2 "> 
              <div class="photo-block photo-panel">
                <?php if($driver_single_data[0]['photo']==""){ ?>
                  <img id="images"  class="img-circle" src="../asset/img/avatar-sign.png" style="width: 140px; height: 140px;">
                  <span class="btn"><span id="change-profile-pic">Add Photo</span></span>
                  <input type="hidden" value="<?php echo $driver_single_data[0]['photo']; ?>" name="img_path" id="img_path">
                <?php } else { ?>
                   <img id="images"  class="img-circle" src="../<?php echo $driver_single_data[0]['photo']; ?>" style="width: 140px; height: 140px;">
                   <span class="btn"><span id="change-profile-pic">Add Photo</span></span>
                   <input type="hidden" value="<?php echo $driver_single_data[0]['photo']; ?>" name="img_path" id="img_path">
                <?php } ?>
              </div>
            </div>
          </div>
          <div class="row alert alert-info">
            <h5 >Assign Warehouse</h5>
            <div class="col-lg-8">
              <fieldset class="form-group">
                <label class="form-label" >Assign Warehouse</label>
                <select id="warehouse_id" name="warehouse_id" class="form-control" onChange="cabnumberdetails(this.value)">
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
                <input type="text" class="form-control" name="d_email" id="d_email" placeholder="Driver Email" value="<?php echo $driver_single_data[0]['driver_email']; ?>">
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
             
              <div class="col-lg-6">
                <fieldset class="form-group required">
                  <label class="form-label">New Password</label>
                  <input type="password" class="form-control" name="txt_new_password" id="txt_new_password" placeholder="New Password">
                </fieldset>
                <input type="hidden"  id="mypassnew" name="mypassnew" />
              </div>
              <div class="col-lg-6">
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
            <div class="checkbox-toggle -large">
              <?php if($driver_single_data[0]['status']==1)
              { ?>
                <input type="checkbox" id="status_value" checked>
                <label for="status_value">Status</label>
              <?php } else { ?>
                <input type="checkbox" id="status_value">
                <label for="status_value">Status</label>
              <?php  } ?>
            </div>
          </div>
          <div class="col-lg-2">
            <button type="submit" class="btn btn-success btn-block" id="submit">Save</button>
          </div>
           <div class="row">
            <div class="col-lg-6">
              <h5>Driver Roles</h5>
              <div class="dd" id="nestable">
              <ul class="dd-list">
                  <li>
                    <label class="dd-handle"><input type="checkbox" name="check_all_driver" id="check_all_driver" /> Select All </label>
                  </li>
                </ul>
                <ul id="driver_menu_tree" class="dd-list">
                <?php
                      if (isset($driver_menu)) { foreach ($driver_menu as $key=> $d_menu) {
                   ?>
                  <li class="dd-item">
                    <label class="dd-handle">
                       <?php if($d_menu->menu_id==1){ ?>
<input type="checkbox" name="driver_menu" id="<?php echo $d_menu->menu_id; ?>" class="driver_menu_<?php echo $d_menu->menu_id; ?> " value="<?php echo $d_menu->menu_id; ?>" checked disabled>
<?php } 
                       else { ?>
                        <input type="checkbox" name="driver_menu" id="<?php echo $d_menu->menu_id; ?>" class="driver_menu_<?php echo $d_menu->menu_id; ?> driver" value="<?php echo $d_menu->menu_id; ?>" <?php if(!$driver_roles=="") {foreach ($driver_roles as $key => $value) { if($value==$d_menu->menu_id) { ?>
                    checked
                  <?php } } }  ?>> <?php } echo $d_menu->menu_name; ?>
                    <?php if((isset($d_menu->menu_action)) && ($d_menu->menu_action!="")) {  
                            ?>
                          <?php
                            $parent_item=json_decode($d_menu->menu_action,true);
                            foreach ((array)$parent_item as $value_1) 
                            {
                              foreach ($value_1 as $key_2 => $value_2) 
                              {
                                foreach ($value_2 as $key_3 => $value_3) 
                                {
                                  foreach ($driver_action as $d_action) 
                                  {
                                    if($value_3==$d_action['action_id'])
                                    {
                                ?>
                                  <input type="checkbox" name="driver_sub_menu<?= $d_menu->menu_id ?>" id="<?php echo $d_menu->menu_id; ?>" class="driver_action_<?php echo $d_menu->menu_id; ?> driver"
                                  <?php if(!$driver_data_action=="")
                                  {
                                  foreach ($driver_data_action as $key => $value) 
                                    {
                                      if($key==$d_menu->menu_id)
                                      {
                                        foreach ($value as $new_value) 
                                        {
                                          if($new_value==$d_action['action_id'])
                                          { ?>
                                            checked
                                          <?php }
                                        }
                                      }
                                    } } ?> value="<?= $value_3 ?>"
                                 
                                  /> <?php echo $d_action['action_title']; ?>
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

                      <?php if (isset($d_menu->children)) { foreach ($d_menu->children as $key=> $d_child) {
                          ?>
                       
                      <li class="dd-item">
                        <label class="dd-handle">
                          <input type="checkbox" name="driver_menu" class="driver_sub_menu_<?php echo $d_child->menu_id; ?> driver" id="<?php echo $d_menu->menu_id; ?>" value="<?= $d_child->menu_id ?>"  <?php if(!$driver_roles==""){ foreach ($driver_roles as $key => $value) { if($value==$d_child->menu_id) { ?>
                    checked
                  <?php } } } ?>/> <?php echo $d_child->menu_name; ?>
                          <?php if((isset($d_child->menu_action)) && ($d_child->menu_action!="")) {  
                            ?>
                          <?php
                            $parent_item=json_decode($d_child->menu_action,true);
                            foreach ((array)$parent_item as $value_1) 
                            {
                              foreach ($value_1 as $key_2 => $value_2) 
                              {
                                foreach ($value_2 as $key_3 => $value_3) 
                                {
                                  foreach ($driver_action as $d_action) 
                                  {
                                    if($value_3==$d_action['action_id'])
                                    {
                                ?>
                                  <input type="checkbox" name="driver_sub_menu<?= $d_child->menu_id ?>" id="<?php echo $d_menu->menu_id; ?>" class="driver_action_<?php echo $d_child->menu_id; ?> driver"
                                  <?php if(!$driver_data_action=="")
                                  {
                                  foreach ($driver_data_action as $key => $value) 
                                    {
                                      if($key==$d_child->menu_id)
                                      {
                                        foreach ($value as $new_value) 
                                        {
                                          if($new_value==$d_action['action_id'])
                                          { ?>
                                            checked
                                          <?php }
                                        }
                                      }
                                    } } ?> value="<?= $value_3 ?>"
                                 
                                  /> <?php echo $d_action['action_title']; ?>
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
            <div class="col-lg-8">
            </div>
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
                <input type="hidden" class="form-control" name="driver_first_name" id="driver_first_name"  placeholder="Driver First Name" value="<?php echo $driver_single_data[0]['driver_first_name']; ?>">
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
<?php $this->load->view('layout/admin_js.php'); ?>
<script src="<?php echo base_url(); ?>asset/js/jquery-checktree.js"></script>

<script>

$('#driver_menu_tree').checktree();
$('#check_all_driver').click(function(){ 
  if($(this).prop("checked") == true)
  {
    $('.driver').each(function() 
    {
      this.checked = true;                        
    });
  } 
  else 
  {
    $('.driver').each(function() 
    {
      this.checked = false;                       
    });
  }
 });
$('.driver').change(function(){
    if($('.driver:checked').length==0)
    {
      $('#check_all_driver').prop('checked', !'checked');
    }
});


<?php foreach ($driver_url as $key => $d_url) { ?>
//Group Check-boxes


  $('.driver_menu_<?php echo $d_url->menu_id; ?>').click(function(){ 

       if($(this).prop("checked") == true){
         $('.driver_action_<?php echo $d_url->menu_id; ?>').prop('checked', 'checked');
       }
       else if($(this).prop("checked") == false)
       {
         $('.driver_action_<?php echo $d_url->menu_id; ?>').prop('checked', !'checked'); 
       } 

 });

$('.driver_sub_menu_<?php echo $d_url->menu_id; ?>').click(function(){ 

       if($(this).prop("checked") == true){
         $('.driver_action_<?php echo $d_url->menu_id; ?>').prop('checked', 'checked');
       }
       else if($(this).prop("checked") == false)
       {
         $('.driver_action_<?php echo $d_url->menu_id; ?>').prop('checked', !'checked'); 
       } 
     
 });
$('.driver_action_<?php echo $d_url->menu_id; ?>').click(function(){

       if($(this).prop("checked") == true){

        $('.driver_menu_<?php echo $d_url->menu_id; ?>').prop('checked', 'checked');
        $('.driver_sub_menu_<?php echo $d_url->menu_id; ?>').prop('checked', 'checked');
       
       }
      /* else if($(this).prop("checked") == false){

        $('.driver_menu_<?php echo $d_url->menu_id; ?>').prop('checked', !'checked');
        
       }*/

});

$('.driver_menu_<?php echo $d_url->menu_id; ?>').click(function()
{ 
    if($(this).prop("checked") == true)
  {
   $('.driver_action_<?php echo $d_url->menu_id; ?>').prop('checked', 'checked');
  }
  else if($(this).prop("checked") == false)
  {
   $('.driver_action_<?php echo $d_url->menu_id; ?>').prop('checked', !'checked'); 
  } 
});

<?php  }  ?>
</script>

<script type="text/javascript">

var birth_date = '<?php echo $driver_single_data[0]['driver_birth_date']; ?>';

var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");

$("#daterange3").val(date_of_birth);  

function cabnumberdetails(id)
{
  var warehouse_id=id;
  var html='';
  $.ajax(
  {
    type: "POST",
    url: '<?php echo base_url();?>Driver_cntrl/warehouse_cabnumber',
    data: "warehouse_id="+warehouse_id,
    
    success: function(data)
    {
      var result=$.parseJSON(data);
            
      $( result ).each(function(k,v ) 
      {
        html +='<fieldset class="form-group"><label class="form-label">Cab Number</label><input type="text" class="form-control" name="cab_number" id="cab_number"  placeholder="Cab Number1" value="'+v['cab_number']+'" readonly></fieldset>';           
      });
      $('#cab_number1').empty().append(html);
    },
  });
}

$("#gen_pass").click(function()
{
  var chars = "abcdefghijklmnopqrstuvwxyz!@#$%^&*()-+<>ABCDEFGHIJKLMNOP1234567890";
  var pass = "";

  for (var x = 0; x < 8; x++) 
  {
      var i = Math.floor(Math.random() * chars.length);
      pass += chars.charAt(i);
  }
  $("#password").val(pass) ;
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

$(document).ready(function (e) 
{
  $("#uploadForm").on('submit',(function(e) 
  {
    e.preventDefault();
    
    var Menu_Json_Array = [];
    var json_menu_final=[];
    
    var Menu_Action_Array = [];
    var json_action_final=[];

    var val_menu="";
    var val_action="";
    
    var json_action_ary=[];
    var json_ary_2=[];
    var json_obj_3 = {};

    var ival=0;

    //---Start---Get Menu Json CheckBox Selected--------------------
    $("input:checkbox[name=driver_menu]:checked").each(function()
    {
      val_menu="";
      val_menu=$(this).val();
      Menu_Json_Array.push(val_menu);

      Menu_Action_Array=[];
      $(this).closest('li').find('input:checkbox[name=driver_sub_menu'+val_menu+']:checked').each(function()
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
   
    //---End---Get Menu Json CheckBox Selected--------------------//
    $('[name="array_menu[]"]').val(json_menu_final);
    $('[name="array_action[]"]').val(json_action_ary);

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
    var warehouse_id=$("#warehouse_id").val();
    //------------------------------------------------------------------------
    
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
    $("#scale").val(is_scalable_value);

    $("#mypassnew").val(new_password);
    //----------------------------------------------------------------------------------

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
         swal({
              title: "Please Enter Last Name !!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
              })
    }
    else if(contact_number =="")
    {
         swal({
              title: "Please Enter Contact Number !!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
              })
    }
    else if(license_number =="")
    {
         swal({
              title: "Please enter license number!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
              })
    }
    
    else if(address=="")
    {
         swal({
              title: "Please enter address!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
              })
    }
    else if(warehouse_id=="")
    {
      swal({
        title: "Please Select Warehouse!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      }) 
    }
    else if(d_email=="")
    {
      swal({
        title: "Please enter email!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      })
    }
    else if(chk_email_Valid==1)
    {
      swal({
      title: "Invalid email !",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
      
    }
    else if(emergency_email==1)
    {
      swal({
      title: "Invalid email !",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
      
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
        url: "<?php echo base_url();?>Driver_cntrl/update_driver",
        type: "POST",
        data:  new FormData(this),

        contentType: false,
        cache: false,
        processData:false,
      
        success: function(data)
        {
          
          if(data==2)
          {
            swal(
            {
              title: "Warehouse already assigned, Please Change!!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
            }); 
          }
          else if(data==1)
          {
            swal(
            {
              title: "Email is already used, Please change!!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
            }); 
          } 
          else 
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
              window.location="<?php echo base_url(); ?>driver/index";
              
            });
          }
        }          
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
     params = 
    {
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
  jQuery.ajax(
  {
    url: params['targetUrl'],
    cache: false,
    dataType: "html",
    data: 
    {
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
    success: function (response) 
    {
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
$("#profile_pic_modal").on("hidden.bs.modal", function () 
{
  jQuery("#preview-profile-pic").html('');
  jQuery(".imgareaselect-border1,.imgareaselect-border2,.imgareaselect-border3,.imgareaselect-border4,.imgareaselect-border2,.imgareaselect-outer , .imgareaselect-handle").css('display', 'none');
  $('img#photo').imgAreaSelect(
  {
    remove:true
  });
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