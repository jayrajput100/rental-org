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
        <div class="tbl-cell col-lg-3">
          <h4>Admin User</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill"> <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="headerlink">
      <header class="card-header" role="tab" id=" headingOne">Add Admin User <i class="font-icon font-icon-arrow-down"></i> </header>
      </a>
      <div id="" class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
      <div class="col-lg-12" >
        <div class="row alert alert-info alert-border-left">
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Admin Name</label>
              <input type="text" class="form-control"  placeholder="Admin Name" name="admin_name" id="admin_name" onkeypress="return onlyAlphaNumeric(event)">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Contact Number</label>
              <input type="text" class="form-control"  placeholder="Contact Number" name="admin_contact" id="admin_contact" onkeypress="return onlyNumbers(event)" maxlength="10">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Email</label>
              <input type="text" class="form-control"  placeholder="Email" name="admin_email" id="admin_email" >
            </fieldset>
          </div>
        </div>
      </div>
      <div class="col-lg-12">
        <div id="dvScalable" class="row alert alert-info alert-border-left">
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password" id="password" placeholder="Password">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label">Confirm Password</label>
              <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Confirm Password" >
            </fieldset>
          </div>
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
                  <?php if (isset($admin_dynamic_menu_list)) { foreach ($admin_dynamic_menu_list as $menu) { 
                    ?>
                  <li class="dd-item">
                    <label class="dd-handle">
                      <?php if($menu->menu_id==1){ ?>
                        <input type="checkbox" name="ParentCheckBox" id="<?php echo $menu->menu_id; ?>" class="ParentCheckBox_<?php echo $menu->menu_id; ?>" value="<?php echo $menu->menu_id; ?>" checked disabled> 
                    <?php } else { ?> 
                      <input type="checkbox" name="ParentCheckBox" id="<?php echo $menu->menu_id; ?>" class="ParentCheckBox_<?php echo $menu->menu_id; ?> admin" value="<?php echo $menu->menu_id; ?>" > <?php } ?>
                      <?php echo $menu->menu_name; ?>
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
                                  <input type="checkbox" name="ChildCheckBox<?php echo $menu->menu_id; ?>" id="<?php echo $menu->menu_id; ?>" class="ChildCheckBox_action_<?php echo $menu->menu_id; ?> admin" value="<?php echo $value_3; ?>"/> <?php echo $a_action['action_title']; ?>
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
                          <input type="checkbox" name="ParentCheckBox" class="ChildCheckBox_<?php echo $child->menu_id; ?> admin" id="<?php echo $child->menu_id; ?>" value="<?= $child->menu_id ?>"/> <?= $child->menu_name; ?>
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
                                  <input type="checkbox" name="ChildCheckBox<?php echo $child->menu_id; ?>" id="<?php echo $child->menu_id; ?>" class="ChildCheckBox_action_<?php echo $child->menu_id; ?> admin" value="<?= $value_3 ?>"/> <?php echo $a_action['action_title']; ?>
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
                            <input type="checkbox" name="ParentCheckBox" class="SubChildCheckBox_<?php echo $child->menu_id; ?> admin" id="<?php echo $child->menu_id; ?>" value="<?php echo $sub_child->menu_id ?>"/> <?= $sub_child->menu_name ?>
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
                                    <input type="checkbox" name="ChildCheckBox<?= $sub_child->menu_id ?>" id="<?php echo $sub_child->menu_id; ?>" class="ChildCheckBox_action_<?php echo $sub_child->menu_id; ?> admin" value="<?= $value_3 ?>"/> <?php echo $a_action['action_title']; ?>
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
          <input type="button" id="submit" value="Save" class="btn btn-success btn-block">
        </div>
      </div>
    </div>
    </section>
  </div>
</div>
<script src="<?php echo base_url(); ?>asset/js/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/jquery-checktree.js"></script>
<script>
$('#tree').checktree();

$('#selectall').click(function()
{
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

$('.SubChildCheckBox_<?php echo $a_url->menu_id; ?>').click(function()
{ 
  if($(this).prop("checked") == true)
  {
    $('.ChildCheckBox_<?php echo $a_url->menu_id; ?>').prop('checked', 'checked');
  }
  else  if($(this).prop("checked") == true)
  {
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
$( document ).on( "click", "#submit", function(e) 
{ 
  Menu_Json_Array = [];
  json_menu_final=[];
  
  Menu_Action_Array = [];
  json_action_final=[];

  var val_menu="";
  var val_action="";
  
  var json_action_ary_1=[];
  var json_ary_2=[];
  var json_obj_3 = {};

  var admin_name=$("#admin_name").val();
  var admin_contact=$("#admin_contact").val();
  var admin_email=$("#admin_email").val();
  var password=$("#password").val();
  var cpassword=$("#confirm_password").val();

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
    json_action_ary_1=JSON.stringify(json_ary_2);
  }

  if(json_action_ary_1.length>0)
  {
    /*----------Start----Json Format Change--------------*/
    var new_string_1 = json_action_ary_1.substring(1, json_action_ary_1.length-1);
    var new_string_2=new_string_1.replace(/[{}]/g, ''); 
    var new_string_3 = "{"+new_string_2+"}";
    json_action_ary_1=new_string_3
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
    swal(
    {
     title: "Admin Email ?",
     text: "Please enter admin email.",
     type: "error",
     confirmButtonClass: "btn-danger",
     confirmButtonText: "Ok"
    });
  }
  else if(chk_admin_email_Valid==1)
  {
    swal(
    {
      title: "Admin Email ?",
      text: "Please enter valid admin email.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(password=="")
  {
    swal(
    {
      title: "Enter Password !!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });  
  }
  else if(password!==cpassword)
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
      url: "<?php echo base_url();?>Admin_cntrl/admin_user_profile", 
      data: 
      {
        admin_name:admin_name,
        admin_contact:admin_contact,
        admin_email:admin_email,
        password:password,
        json_menu_final:json_menu_final,
        json_action_ary_1:json_action_ary_1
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
            title: "User Profile Added Successfully!!",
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



