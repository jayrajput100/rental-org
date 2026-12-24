<?php
  $ci=&get_instance();
  $ci->load->helper('data_load');
  $admin_dynamic_menu_list=get_admin_menu_roles_allocation_data();    
  $get_menu_action_name_data=get_menu_action_name_data();   
  $admin_url=get_admin_dynamic_menu_url();    
?>
<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-4">
          <h4>Admin User Profile</h4>
        </div>
        <div class="tbl-cell col-lg-10">
        </div>
      </div>
    </div>
  </header>
  <section class="card card-blue-fill ">
    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="headerlink">  <header class="card-header" role="tab" id="headingOne">Admin User Profile<i class="font-icon font-icon-arrow-down"></i> </header></a>
    <div id="" class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
      <div class="col-lg-12" >
        <div class="row alert alert-info alert-border-left">
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <input type="hidden" name="admin_id"  id="admin_id" value="<?php echo $admin_record[0]['admin_id']; ?>">
              <label class="form-label">Admin Name</label>
              <input type="text" class="form-control"  placeholder="Admin Name" name="admin_name" id="admin_name" onkeypress="return onlyAlphaNumeric(event)" value="<?php echo $admin_record[0]['admin_name']; ?>">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Contact Number</label>
              <input type="text" class="form-control"  placeholder="Contact Number" name="admin_contact" id="admin_contact" onkeypress="return onlyNumbers(event)" maxlength="10" value="<?php echo $admin_record[0]['admin_phone']; ?>">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Email</label>
              <input type="text" class="form-control"  placeholder="Email" name="admin_email" id="admin_email" value="<?php echo $admin_record[0]['admin_email']; ?>" readonly="true">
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
              <input type="password" id="old_password" name="old_password"  class="form-control" placeholder="Old Password">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">New Password</label>
              <input type="password" class="form-control" name="new_password" id="new_password" placeholder="New Password">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Confirm New Password</label>
              <input type="password" class="form-control" name="confirm_new_password" id="confirm_new_password" placeholder="Confirm New Password" >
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
      <div class="col-lg-12">
        <div class="col-lg-6">
          <!-- -----Start---First Level Menu-------------- -->
          <div class="dd" id="nestable">
          <ul class="dd-list">
            <li>
              <label class="dd-handle"><input type="checkbox" name="selectall" id="selectall"/> Select All </label>
            </li>
          </ul>
          <ul id="tree" class="dd-list">
          <?php if (isset($admin_dynamic_menu_list)) { foreach ($admin_dynamic_menu_list as $menu) { ?>
            <li class="dd-item">
              <label class="dd-handle">
                 <?php if($menu->menu_id==1){ ?>
                        <input type="checkbox" name="ParentCheckBox" id="<?php echo $menu->menu_id; ?>" class="ParentCheckBox_<?php echo $menu->menu_id; ?>" value="<?php echo $menu->menu_id; ?>" checked disabled> 
                    <?php } else { ?> 
                <input type="checkbox" name="ParentCheckBox" id="<?php echo $menu->menu_id; ?>" class="ParentCheckBox_<?php echo $menu->menu_id; ?> admin" <?php foreach (json_decode($admin_record[0]['roles_json']) as $key => $value) { if($value==$menu->menu_id) {?>
                checked
              <?php } } ?> value="<?php echo $menu->menu_id; ?>" > <?php } echo $menu->menu_name; ?>
                <?php if((isset($menu->menu_action)) && ($menu->menu_action!="")) {?>
                    <?php
                      $parent_item=json_decode($menu->menu_action,true);
                      foreach ((array)$parent_item as $value_1) 
                      {
                        foreach ($value_1 as $key_2 => $value_2) 
                        {
                          foreach ($value_2 as $key_3 => $value_3) 
                          {
                            foreach ($get_menu_action_name_data as $a_action) 
                            {
                              if($value_3==$a_action['action_id'])
                              {
                          ?>
                            <input type="checkbox" name="ChildCheckBox<?php echo $menu->menu_id; ?>" id="<?php echo $menu->menu_id; ?>" class="ChildCheckBox_action_<?php echo $menu->menu_id; ?> admin" value="<?php echo $value_3; ?>" <?php 
                      foreach (json_decode($admin_record[0]['json_action']) as $key => $value) 
                      {
                        if($key==$menu->menu_id)
                        {
                          foreach ($value as $new_value) 
                          {
                            if($new_value==$a_action['action_id'])
                            {
                              ?>
                              checked
                              <?php
                            }
                          }
                        }
                      }
                      ?>/> <?php echo $a_action['action_title']; ?>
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
                        <input type="checkbox" name="ParentCheckBox" class="ChildCheckBox_<?php echo $child->menu_id; ?> admin" id="<?php echo $child->menu_id; ?>" <?php foreach (json_decode($admin_record[0]['roles_json']) as $key => $value) { if($value==$child->menu_id) {?>
                      checked
                        <?php } } ?> value="<?= $child->menu_id ?>"/> <?= $child->menu_name; ?>
                          <?php if((isset($child->menu_action)) && ($child->menu_action!="")) {?>
                          <?php
                            $parent_item=json_decode($child->menu_action,true);
                            foreach ((array)$parent_item as $value_1) 
                            {
                              foreach ($value_1 as $key_2 => $value_2) 
                              {
                                foreach ($value_2 as $key_3 => $value_3) 
                                {
                                  foreach ($get_menu_action_name_data as $a_action) 
                                  {
                                    if($value_3==$a_action['action_id'])
                                    {
                                ?>
                                  <input type="checkbox" name="ChildCheckBox<?php echo $child->menu_id; ?>" id="<?php echo $child->menu_id; ?>" class="ChildCheckBox_action_<?php echo $child->menu_id; ?> admin" value="<?= $value_3 ?>" <?php 
                            foreach (json_decode($admin_record[0]['json_action']) as $key => $value) 
                            {
                              if($key==$child->menu_id)
                              {
                                foreach ($value as $new_value) 
                                {
                                  if($new_value==$a_action['action_id'])
                                  {
                                    ?>
                                    checked
                                    <?php
                                  }
                                }
                              }
                            }
                            ?>/> <?php echo $a_action['action_title']; ?>
                                <?php
                                    }
                                  }
                                }
                              }
                            }
                            ?>
                            <?php } ?>
                        </label>
                
                        <!-- -----Start---Third Level Menu-------------- -->
                        <?php if (isset($child->sub_children)) { ?>
                          <ul class="dd-list">
                          <?php foreach ($child->sub_children as $sub_child) { ?>
                        <li class="dd-item">
                          <label class="dd-handle">
                            <input type="checkbox" name="ParentCheckBox" class="SubChildCheckBox_<?php echo $child->menu_id; ?> admin" id="<?php echo $child->menu_id; ?>" <?php foreach (json_decode($admin_record[0]['roles_json']) as $key => $value) { if($value==$sub_child->menu_id) {?>
                      checked
                    <?php } } ?> value="<?php echo $sub_child->menu_id ?>"/> <?= $sub_child->menu_name ?>
                            <?php 
                            if((isset($sub_child->menu_action)) && ($sub_child->menu_action!=""))
                            {
                              ?>
                              <?php
                              $parent_item=json_decode($sub_child->menu_action,true);
                              foreach ((array)$parent_item as $value_1) 
                              {
                                foreach ($value_1 as $key_2 => $value_2) 
                                {
                                  foreach ($value_2 as $key_3 => $value_3) 
                                  {
                                    foreach ($get_menu_action_name_data as $a_action) 
                                    {
                                      if($value_3==$a_action['action_id'])
                                      {
                                  ?>
                                    <input type="checkbox" name="ChildCheckBox<?= $sub_child->menu_id ?>" id="<?php echo $sub_child->menu_id; ?>" class="ChildCheckBox_action_<?php echo $sub_child->menu_id; ?> admin" value="<?= $value_3 ?>" <?php 
                            foreach (json_decode($admin_record[0]['json_action']) as $key => $value) 
                            {
                              if($key==$sub_child->menu_id)
                              {
                                foreach ($value as $new_value) 
                                {
                                  if($new_value==$a_action['action_id'])
                                  {
                                    ?>
                                    checked
                                    <?php
                                  }
                                }
                              }
                            }
                            ?>/> <?php echo $a_action['action_title']; ?>
                                  <?php
                                      }
                                    }
                                  }
                                }
                              }
                              ?>
                              <?php
                            }
                            ?>
                          </label>
                        </li>
                        <?php } ?>
                           </ul>
                      <?php } ?>
                      <!-- -----End---Third Level Menu-------------- --->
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
  </div>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/jquery-checktree.js"></script>
<script>
$('#tree').checktree();

$('#selectall').click(function(){ 
  if($(this).prop("checked") == true)
  {
    $('.admin').each(function() 
    {
      this.checked = true;                        
    });
  } 
  else 
  {
    $('.admin').each(function() 
    {
      this.checked = false;                       
    });
  }
});

$('.admin').change(function()
{
  if($('.admin:checked').length==0)
  {
    $('#selectall').prop('checked', !'checked');
  }
});
<?php foreach ($admin_url as $key => $a_url) { ?>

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
   $('.SubChildCheckBox_<?php echo $a_url->menu_id; ?>').prop('checked', 'checked');
  }
  else if($(this).prop("checked") == false)
  {
    $('.ChildCheckBox_action_<?php echo $a_url->menu_id; ?>').prop('checked', !'checked'); 
   $('.SubChildCheckBox_<?php echo $a_url->menu_id; ?>').prop('checked', !'checked');
  } 
});

$('.SubChildCheckBox_<?php echo $a_url->menu_id; ?>').click(function(){ 

       if($(this).prop("checked") == true){
        
         $('.ChildCheckBox_<?php echo $a_url->menu_id; ?>').prop('checked', 'checked');
       }
       else  if($(this).prop("checked") == true){
       
         $('.ChildCheckBox_<?php echo $a_url->menu_id; ?>').prop('checked', !'checked');
       }
 });

$('.ChildCheckBox_action_<?php echo $a_url->menu_id; ?>').click(function()
{ 
  if($(this).prop("checked") == true)
  {
    $('.ParentCheckBox_<?php echo $a_url->menu_id; ?>').prop('checked', 'checked');
    $('.ChildCheckBox_<?php echo $a_url->menu_id; ?>').prop('checked', 'checked');
    $('.SubChildCheckBox_<?php echo $a_url->menu_id; ?>').prop('checked', 'checked');
  }
});

<?php } ?>

var Menu_Json_Array = [];
var json_menu_final=[];

var Menu_Action_Array = [];
var json_action_final=[];
</script>

<?php $this->load->view('layout/admin_js.php'); ?>

<script type="text/javascript">
$("#submit").click(function()
{ 
  Menu_Json_Array = [];
  json_menu_final=[];
  
  Menu_Action_Array = [];
  json_action_final=[];

  var val_menu="";
  var val_action="";
  
  var json_action_ary=[];
  var json_ary_2=[];
  var json_obj_3 = {};

  var id                   = $("#admin_id").val();
  var admin_name           = $("#admin_name").val();
  var admin_contact        = $("#admin_contact").val();
  var admin_email          = $("#admin_email").val();
  var old_password         = $("#old_password").val();
  var new_password         = $("#new_password").val();
  var confirn_new_password = $("#confirm_new_password").val();
  var my_db_pass='[REDACTED]'admin_password'])) ?>';
  var chk_admin_email_Valid=0;
  var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
  
  if (reg.test(admin_email) == false) 
  {
      chk_admin_email_Valid=1;
  }
  else
  {
    if ($.isNumeric(admin_email.slice(0, 1))) 
    {
      chk_admin_email_Valid=1;
    }
  }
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

  /*----------Start-----Menu Json Add-------------------*/
  var ival=0;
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
 
 
  /*----------End-----Menu Json Add-------------------*/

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
  else if(admin_email=="")
  {
       swal({
       title: "Admin Email ?",
       text: "Please enter admin email.",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });
  }
  else if(chk_admin_email_Valid==1)
  {
      swal({
      title: "Admin Email ?",
      text: "Please enter valid admin email.",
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
  else if(is_scalable_value=="1" && (new_password!=confirn_new_password))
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
      url: "<?php echo base_url();?>Admin_cntrl/update_admin_profile", 
      data: 
      {
        id:id,
        admin_name:admin_name,
        admin_contact:admin_contact,
        admin_email:admin_email,
        new_password:new_password,
        is_scalable_value:is_scalable_value,
        json_menu_final:json_menu_final,
        json_action_ary:json_action_ary
      },
      success:function(data)
      {
        if(data==1)
          {
            swal(
            {
              title: "Already Exist Email...",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
            });
            return true;
          }
          else
          {
          swal(
          {
          title: "Profile Updated Successfully!!",
          text: "",
          type: "success",
          showConfirmButton: false,
          timer: 1500
          },
          function(isConfirm)
          {
             window.location = "<?php echo base_url();?>user/list";
          });
         }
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
