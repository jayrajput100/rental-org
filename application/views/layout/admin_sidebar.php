<?php 
 $ci=&get_instance(); 
 $ci->load->helper('data_load');
 @$all_parent_id=$_POST["all_parent_id"];  
 @$all_menu_id=$_POST["all_menu_id"];
 @$all_sub_parent_id=$_POST["all_sub_parent_id"];

?>

<div class="mobile-menu-left-overlay"></div>
<nav class="side-menu">
<!-- ========== Start Admin Dynamic Menu From Database Here ========== -->
<?php if(isset($_SESSION['user_type']) == "admin" && $_SESSION['current_user']=="admin") { ?>

<?php 
$on_page_load_authorization_by_admin=on_page_load_authorization_by_admin();    
//print_r($on_page_load_authorization_by_admin);
if(current_url()==base_url()."profile")
{
  $on_page_load_authorization_by_admin=0; 
}
if(current_url()==base_url()."user/update")
{
  $on_page_load_authorization_by_admin=0; 
}
if(current_url()==base_url()."order/faultyview")
{
  $on_page_load_authorization_by_admin=0; 
}
if(current_url()==base_url()."all_driver_notification")
{
  $on_page_load_authorization_by_admin=0; 
}
if(current_url()==base_url()."all_admin_notification")
{
  $on_page_load_authorization_by_admin=0; 
}
if(current_url()==base_url()."hospital/view_invoice")
{
  $on_page_load_authorization_by_admin=0; 
}
if(current_url()==base_url()."xero_connect_start")
{
  $on_page_load_authorization_by_admin=0; 
}
if(current_url()==base_url()."xero_connect_end")
{
  $on_page_load_authorization_by_admin=0; 
}

if($on_page_load_authorization_by_admin==1)
{
  redirect("dashboard");
}


$admin_dynamic_menu_list=get_admin_dynamic_menu_list_data();    
$admin_menu_json=fetch_admin_roles_json();
foreach ($admin_menu_json as $value_json) 
{
  foreach ($value_json as $kl => $ps) 
  {
    $ID_Array=json_decode($ps);
  }
}

$admin_url=get_admin_dynamic_menu_url();
//print_r($admin_url);
$admin_parent_id=array(); 
$admin_menu_id=array();
$admin_menu_action=array();

foreach ($admin_url as $key=> $a_url) 
{
    if(current_url()==base_url().$a_url->menu_link)
    {
     
      $admin_parent_id=$a_url->menu_parent_id;
    
       $admin_menu_id=$a_url->menu_id;
       $admin_menu_action=json_decode($a_url->menu_action,true);
       $admin_sub_menu=get_admin_dynamic_menu_parent_id($admin_parent_id);
       foreach ($admin_sub_menu as $key => $sub_menu)
       {
          $admin_sub_menu=$sub_menu->menu_parent_id;
       }
    }
}


?>
<ul class="side-menu-list">
  <?php if(isset($admin_dynamic_menu_list)) foreach ($admin_dynamic_menu_list as $menu) { ?>
    <?php if(isset($ID_Array)) foreach ($ID_Array as $key => $iary) { if($iary==$menu->menu_id) { ?>
      <?php if (isset($menu->children)) { ?>
      <!-- ----------2nd Level----Start-SChild Menu ---------------- -->
      <li <?php if($menu->menu_id==$admin_parent_id || $menu->menu_id==@$admin_sub_menu || $menu->menu_id==$all_parent_id) 
        { 
          echo 'class="'.$menu->menu_class_1.' opened"';
        } 
        else 
        { 
          echo 'class="'.$menu->menu_class_1.'"';
        } ?> >
        <span>
          <i class="<?= $menu->menu_class_2 ?>" aria-hidden="true"></i>
          <span class="lbl">
            <?= $menu->menu_name; ?>
          </span>
        </span>
        <?php foreach ($menu->children as $child) { ?>
        <!-- -----Start-----menu second level roles check----- -->
        <?php foreach ($ID_Array as $key => $iary) { if($iary==$child->menu_id) { ?>
        <ul>
        <!-- ----------3rd Level----Start-Sub Child Menu ---------------- -->
        <?php if (isset($child->sub_children)) { ?>
          <li 
            <?php 
            if($child->menu_id==$admin_parent_id || $child->menu_id==$all_sub_parent_id) 
            { 
              echo 'class="with-sub opened"'; 
            } 
            else 
            { 
              echo 'class="with-sub"'; 
            } ?>>
            <span>
              <span class="lbl"><?= $child->menu_name ?></span>
            </span>
            <?php foreach ($child->sub_children as $sub_child) { ?>
            <!-- -----Start----Menu Third Level Roles Check----- -->
            <?php foreach ($ID_Array as $key => $iary) { if($iary==$sub_child->menu_id) { ?>
            <ul>
              <li <?php if(current_url()==base_url().$sub_child->menu_link || $sub_child->menu_id==$all_menu_id){ echo 'class="active"'; } else { echo ""; } ?> >
                <a href="<?php echo base_url().$sub_child->menu_link; ?>">
                  <span class="lbl">
                    <?= $sub_child->menu_name; ?>
                    <!-- ----------Start third level OrderMenu Counting no of orders----------- -->
                    <?php 
                    if($sub_child->menu_link=="order/pendinglist")
                    {
                    ?>
                      <span class="label label-custom label-pill label-danger">
                      <?php 
                      if(!isset($order_pending_data)=="")
                      { 
                        echo $order_pending_data; 
                      } 
                      ?>
                      </span>
                    <?php
                    }
                    else if($sub_child->menu_link=="order/onroutelist")
                    {
                    ?>
                      <span class="label label-custom label-pill label-danger">
                      <?php 
                      if(!isset($order_onroute_data)=="")
                      { 
                        echo $order_onroute_data; 
                      } 
                      ?>
                      </span>
                    <?php
                    }
                    else if($sub_child->menu_link=="order/draftlist")
                    {
                    ?>
                      <span class="label label-custom label-pill label-danger">
                      <?php 
                      if(!isset($order_draft_data)=="")
                      { 
                        echo $order_draft_data; 
                      } 
                      ?>
                      </span>  
                    <?php
                    }
                    else if($sub_child->menu_link=="order/pickuplist")
                    {
                    ?>
                      <span class="label label-custom label-pill label-danger">
                      <?php 
                      if(!isset($order_pickup_data)=="")
                      { 
                        echo $order_pickup_data; 
                      } 
                      ?>
                      </span>
                    <?php
                    }
                    else if($sub_child->menu_link=="order/onpickuplist")
                    {
                    ?>
                      <span class="label label-custom label-pill label-danger">
                      <?php 
                      if(!isset($order_onpickup_data)=="")
                      { 
                        echo $order_onpickup_data; 
                      } 
                      ?>
                      </span>
                    <?php
                    }
                    else if($sub_child->menu_link=="order/faultlist")
                    {
                    ?>
                      <span class="label label-custom label-pill label-danger">
                      <?php 
                      if(!isset($order_fault_data)=="")
                      { 
                        echo $order_fault_data; 
                      } 
                      ?>
                      </span>
                    <?php
                    }
                    else if($sub_child->menu_link=="order/onfaultlist")
                    {
                    ?>
                      <span class="label label-custom label-pill label-danger">
                      <?php 
                      if(!isset($order_on_fault_data)=="")
                      { 
                        echo $order_on_fault_data; 
                      } 
                      ?>
                      </span>
                    <?php
                    }
                    ?>
                    <!------------End  third level OrderMenu Counting no of orders------------->
                  </span>
                </a>
              </li>
            </ul>
            <?php } } ?>
            <?php } ?>
          </li>
          <?php } else { ?>
          <li <?php if(current_url()==base_url().$child->menu_link || $child->menu_id==$all_menu_id){ echo  'class="active"'; } else { echo ""; } ?>>
            <a href="<?php echo base_url(); ?><?= $child->menu_link ?>">
              <span class="lbl">
                <?= $child->menu_name ?>
                <!-- ----------Start Second Level OrderMenu Counting no of orders----------- -->
                <?php if($child->menu_link=="order/index") { ?>
                <span class="label label-custom label-pill label-danger">
                <?php if(!isset($order_data_all_count)=="") { echo $order_data_all_count; } ?>
                </span>
                <?php
                }
                else if($child->menu_link=="order/onrentlist")
                {
                ?>
                  <span class="label label-custom label-pill label-danger">
                  <?php 
                  if(!isset($order_onrent_data)=="")
                  { 
                    echo $order_onrent_data; 
                  } 
                  ?>
                  </span>
                <?php
                }
                else if($child->menu_link=="order/completedlist")
                {
                ?>
                  <span class="label label-custom label-pill label-danger">
                  <?php 
                  if(!isset($order_completed_data)=="")
                  { 
                    echo $order_completed_data; 
                  } 
                  ?>
                  </span>  
                <?php
                }
                ?>
                <!-- ----------End Second Level OrderMenu Counting no of orders----------- -->
              </span>
            </a>
          </li>
        <?php } ?>
      <!-- ----------3rd Level----End-Sub Child Menu ---------------- -->
        </ul>
        <?php } } ?>
        <!-- -----End-----menu second level roles check----- -->
        <?php } ?>
      </li>
      <!-- ----------2nd Level----End-Child Menu ---------------- -->
      <?php } else { 

       //print_r($menu->menu_link);
      ?>
      <!-- ----------1st Level----Start Parent Menu ---------------- -->
      <li <?php if(current_url()==base_url().$menu->menu_link || $menu->menu_id==$all_menu_id) { echo 'class="'.$menu->menu_class_1.' active opened"'; } else { echo 'class="'.$menu->menu_class_1.'"'; } ?>>
        <a href="<?php echo base_url().$menu->menu_link; ?>">
          <i class="<?= $menu->menu_class_2 ?>"></i>
          <span class="lbl">
            <?= $menu->menu_name; ?>
          </span>
        </a>
      </li>
      <!-- ----------1st Level----End Parent Menu ---------------- -->
      <?php } ?>
      <?php } } ?>  
      <?php } ?>
    </ul>
    <?php } ?>
<!-- ========== End Admin Dynamic Menu From Database Here ========== -->

<!-- ========== Start Hospital Dynamic Menu From Database Here ========== -->
<?php if(isset($_SESSION['hospital']['user_type']) == "hospital"  && $_SESSION['current_user']=="hospital") { ?>
<?php $hospital_menu=get_hospital_dynamic_menu_list_data();
?>
<ul class="side-menu-list">
<?php foreach ($hospital_menu as $key => $h_menu) { ?>
  <li class="<?php if(current_url()==base_url().$h_menu->menu_link || $h_menu->menu_id==$all_menu_id){ echo $h_menu->menu_class_1.' active'; } else { echo $h_menu->menu_class_1; } ?>">
    <a href="<?php echo base_url().$h_menu->menu_link; ?>">
      <i class="<?php echo $h_menu->menu_class_2; ?>"></i> 
      <span class="lbl">
        <?php echo $h_menu->menu_name; ?>
      </span>
    </a>
  </li>
<?php } ?>
</ul>
<?php } ?>
<!-- ========== End Hospital Dynamic Menu From Database Here ========== -->


<!-- ========== Start Driver Login Dynamic Menu From Database Here ========== -->
 <?php 
  if(isset($_SESSION['drivers']['user_type']) == "driver"  && $_SESSION['current_user']=="driver")
  {
 $on_page_load_authorization_by_driver=on_page_load_authorization_by_driver();    
if(current_url()==base_url()."driver_user/profile")
{
  $on_page_load_authorization_by_driver=0; 
}
if(current_url()==base_url()."driver_user/acceptorder")
{
  $on_page_load_authorization_by_driver=0; 
}
if(current_url()==base_url()."driver_user/completefaultyview")
{
  $on_page_load_authorization_by_driver=0; 
}
if(current_url()==base_url()."driver_user/all_admin_notification")
{
  $on_page_load_authorization_by_driver=0; 
}
if(current_url()==base_url()."driver_user/all_driver_notification")
{
  $on_page_load_authorization_by_driver=0; 
}
if(current_url()==base_url()."driver_user/orderview")
{
  $on_page_load_authorization_by_driver=0; 
}
if(current_url()==base_url()."driver_user/completedorderview")
{
  $on_page_load_authorization_by_driver=0; 
}
if($on_page_load_authorization_by_driver==1)
{
  redirect("driver_user");
}
    $driver_menu=get_driver_dynamic_menu_list_data();
    $driver_url=get_driver_dynamic_menu_url();
    $driver_parent_id=array();
    foreach ($driver_url as $key=> $d_url) 
    {
    if(current_url()==base_url().$d_url->menu_link)
    {
      $driver_parent_id=$d_url->menu_parent_id;
    }
    }

   $driver_menu_json=fetch_driver_roles_json();
  
   foreach ($driver_menu_json as $value_json) 
   {
     foreach ($value_json as $kl => $ps) 
     {
      $ID_Array=json_decode($ps);
     }
   }
  ?>
  <ul class="side-menu-list">
          <!--------------------------Sub Menu------------------------------------>  

    <?php foreach ($driver_menu as $key => $d_menu) { 
         if(isset($ID_Array)) foreach ($ID_Array as $key => $iary) { if($iary==$d_menu->menu_id) { 
       if($d_menu->menu_sub_level==0){ ?>
      <li class="<?php if(current_url()==base_url().$d_menu->menu_link || $d_menu->menu_id==$all_menu_id)
      {  
        echo $d_menu->menu_class_1.' active';
      } 
      else 
      { 
        echo $d_menu->menu_class_1; 
      } ?>">
        <a href="<?php echo base_url().$d_menu->menu_link; ?>">
          <i class="<?php echo $d_menu->menu_class_2; ?>"></i>
          <span class="lbl"><?php echo $d_menu->menu_name; ?></span>
        </a>
      </li>
      <?php } else if($d_menu->menu_sub_level==1) { ?>
      <li class="<?php if($d_menu->menu_id==$driver_parent_id || $d_menu->menu_id==$all_parent_id)
      {
        echo $d_menu->menu_class_1.' opened';
      }
      else
      {
         echo $d_menu->menu_class_1;
      }
      ?>
      ">
        <span>
          <i class="<?php echo $d_menu->menu_class_2; ?>" aria-hidden="true"></i>
          <span class="lbl"> <?php echo $d_menu->menu_name; ?></span>
        </span> 
        <ul>
        <!--Sub Menu-->
        <?php foreach ($d_menu->children as $d_child_menu) {  if(isset($ID_Array)) foreach ($ID_Array as $key => $iary) { if($iary==$d_child_menu->menu_id) {  ?>
        <!--Start Category Product Menu-->
        <li <?php if(current_url()==base_url().$d_child_menu->menu_link || $d_child_menu->menu_id==$all_menu_id){ echo  'class="active"'; } else { echo ""; } ?> >
              <a href="<?php echo base_url(); ?><?php echo $d_child_menu->menu_link; ?>">
                <span class="lbl"><?php echo $d_child_menu->menu_name ?></span>
    <!--Sub Menu Count data-->
    <?php 
    if($d_child_menu->menu_link=="driver_user/orderpending"){ 
      ?>
         <span class="label label-custom label-pill label-danger">
            <?php echo $driver_pending_order_all; ?> 
        </span>
    <?php } else if ($d_child_menu->menu_link=="driver_user/orderonroute") { ?>
        <span class="label label-custom label-pill label-danger"> 
          <?php if(!$_SESSION['drivers']['warehouse_name']==""){ 
            echo  $driver_onroute_order_count; } else { echo '0'; } ?> 
        </span>
    <?php } else if ($d_child_menu->menu_link=="driver_user/completedelivery") { ?>
         <span class="label label-custom label-pill label-danger"> 
           <?php echo $driver_completed_delivery_count;  ?> </span>
    <?php } else if ($d_child_menu->menu_link=="driver_user/pendingpickup") { ?>
        <span class="label label-custom label-pill label-danger"> 
          <?php echo $driver_pending_pickup_all;  ?> 
        </span>
    <?php } else if ($d_child_menu->menu_link=="driver_user/mypickup") { ?>
         <span class="label label-custom label-pill label-danger"> 
           <?php echo $driver_my_pickup_count;  ?> </span>
    <?php } else if ($d_child_menu->menu_link=="driver_user/completedpickup") { ?>
         <span class="label label-custom label-pill label-danger"> 
           <?php echo $driver_completed_pickup_count;  ?> </span>
    <?php } else if ($d_child_menu->menu_link=="driver_user/pendingfaulty") { ?>
        <span class="label label-custom label-pill label-danger"> 
          <?php echo $driver_faulty_order_all;  ?> 
        </span>
    <?php } else if ($d_child_menu->menu_link=="driver_user/myfaulty") { ?>
         <span class="label label-custom label-pill label-danger"> 
           <?php echo $driver_my_faulty_count;  ?> </span>
    <?php } else if ($d_child_menu->menu_link=="driver_user/completedfaulty") { ?>
        <span class="label label-custom label-pill label-danger"> 
          <?php echo $driver_faulty_completed_count;  ?> 
        </span>
    <?php } ?>
     </a>
    </li>
      <?php } } } ?>
        
      </ul>
       </li>
    <?php } ?>
        <!--------------------------Sub Menu------------------------------------>  
    <?php }}} ?>  
     
    </ul>
  <?php } ?>
<!-- ========== End Driver Login Dynamic Menu From Database Here ========== -->

<!-- ========== Start WardUser Login Dynamic Menu From Database Here ========== -->
  <?php if(isset($_SESSION['Ward']['user_type']) == "Ward"  && $_SESSION['current_user']=="Ward") { ?>
  <?php
  $on_page_load_authorization_by_warduser=on_page_load_authorization_by_warduser();    
if(current_url()==base_url()."wards/transferrequestview")
{
  $on_page_load_authorization_by_warduser=0; 
}  
if(current_url()==base_url()."wards/requestaccept")
{
  $on_page_load_authorization_by_warduser=0; 
}
if(current_url()==base_url()."wards/profile")
{
  $on_page_load_authorization_by_warduser=0; 
}
if(current_url()==base_url()."wards/faultyupdate")
{
  $on_page_load_authorization_by_warduser=0; 
}
if(current_url()==base_url()."wards/all_admin_notification")
{
  $on_page_load_authorization_by_warduser=0; 
}
if(current_url()==base_url()."wards/all_driver_notification")
{
  $on_page_load_authorization_by_warduser=0; 
}
if($on_page_load_authorization_by_warduser==1)
{
  redirect("wards");
}

  $warduser_dynamic_menu=get_warduser_dynamic_menu_list_data();
  $warduser_menu_json=fetch_warduser_roles_json();
  
   foreach ($warduser_menu_json as $value_json) 
   {
     foreach ($value_json as $kl => $ps) 
     {
      $ID_Array=json_decode($ps);
     }
   }

    $ward_url=get_warduser_dynamic_menu_url();
    $ward_parent_id=array();
    foreach ($ward_url as $key=> $w_url) 
    {
    if(current_url()==base_url().$w_url->menu_link)
    {
      $ward_parent_id=$w_url->menu_parent_id;
    }
    }
  ?>
  <ul class="side-menu-list">
  <?php if(isset($warduser_dynamic_menu)) foreach ($warduser_dynamic_menu as $menu) { ?>
    <?php if(isset($ID_Array)) foreach ($ID_Array as $key => $iary) { if($iary==$menu->menu_id) { ?>
      <?php if (isset($menu->children)) { ?>
      <!-- ----------2nd Level----Start-SChild Menu ---------------- -->
      <li <?php 
        if($menu->menu_id==$ward_parent_id || $menu->menu_id==$all_parent_id)
        { 
          echo 'class="'.$menu->menu_class_1.' opened"';
        } 
        else 
        { 
          echo 'class="'.$menu->menu_class_1.'"';
        } ?>>
        <span>
          <i class="<?= $menu->menu_class_2; ?>" aria-hidden="true"></i>
          <span class="lbl">
            <?= $menu->menu_name; ?>
          </span>
        </span>
        <?php foreach ($menu->children as $child) { ?>
        <!-- -----Start-----menu second level roles check----- -->
        <?php foreach ($ID_Array as $key => $iary) { if($iary==$child->menu_id) { ?>
        <ul>
        <!-- ----------3rd Level----Start-Sub Child Menu ---------------- -->
        <?php if (isset($child->sub_children)) { ?>
          <li 
            <?php 
            if(current_url()==base_url().$child->menu_link) 
            { 
              echo 'class="with-sub opened"'; 
            } 
            else 
            { 
              echo 'class="with-sub"'; 
            }?>>
            <span>
              <span class="lbl">
                <?= $child->menu_name ?>
                </span>
            </span>
            <?php foreach ($child->sub_children as $sub_child) { ?>
            <!-- -----Start----Menu Third Level Roles Check----- -->
            <?php foreach ($ID_Array as $key => $iary) { if($iary==$sub_child->menu_id) { ?>
            <ul>
              <li <?php if(current_url()==base_url().$sub_child->menu_link){ echo 'class="active"'; } else { echo ""; } ?> >
                <a href="<?php echo base_url().$sub_child->menu_link; ?>">
                  <span class="lbl">
                    <?= $sub_child->menu_name; ?>
                  </span>
                </a>
              </li>
            </ul>
            <?php } } ?>
            <?php } ?>
          </li>
          <?php } else { ?>
          <li <?php if(current_url()==base_url().$child->menu_link || $child->menu_id==$all_menu_id){ echo  'class="active"'; } else { echo ""; } ?>>
            <a href="<?php echo base_url(); ?><?= $child->menu_link ?>">
              <span class="lbl">
                <?= $child->menu_name ?>
                <!-- ----------Start Menu Counting no of orders----------- -->
                <?php if($child->menu_link=="wards/pendingorder") { ?>
                  <span class="label label-custom label-pill label-danger">
                  <?php 
                  if(!isset($order_ward_pending_data)=="")
                  { 
                    echo $order_ward_pending_data; 
                  } 
                  ?>
                  </span>
                <?php } else if($child->menu_link=="wards/onrouteorder") { ?>                   
                  <span class="label label-custom label-pill label-danger">
                  <?php 
                  if(!isset($order_ward_onroute_data)=="")
                  { 
                    echo $order_ward_onroute_data; 
                  } 
                  ?>
                  </span>
                <?php } else if($child->menu_link=="wards/draftorder") { ?>                   
                  <span class="label label-custom label-pill label-danger">
                  <?php 
                  if(!isset($order_ward_draft_data)=="")
                  { 
                    echo $order_ward_draft_data; 
                  } 
                  ?>
                  </span>
                <?php } else if($child->menu_link=="wards/pickuporder") { ?>
                  <span class="label label-custom label-pill label-danger">
                  <?php 
                  if(!isset($order_ward_pickup_data)=="")
                  { 
                    echo $order_ward_pickup_data; 
                  } 
                  ?>
                  </span>
                <?php } else if($child->menu_link=="wards/onpickuporder") { ?>
                  <span class="label label-custom label-pill label-danger">
                  <?php 
                  if(!isset($order_ward_onpickup_data)=="")
                  { 
                    echo $order_ward_onpickup_data; 
                  } 
                  ?>
                  </span>
                <?php } else if($child->menu_link=="wards/faultyorder") { ?>
                  <span class="label label-custom label-pill label-danger">
                  <?php 
                  if(!isset($order_ward_fault_data)=="")
                  { 
                    echo $order_ward_fault_data; 
                  } 
                  ?>
                  </span>
                <?php } else if($child->menu_link=="wards/onfaultyorder") { ?>
                  <span class="label label-custom label-pill label-danger">
                  <?php 
                  if(!isset($order_ward_onfault_data)=="")
                  { 
                    echo $order_ward_onfault_data; 
                  } 
                  ?>
                  </span>
                  <?php } else if($child->menu_link=="wards/transferrequest") { ?>
                  <span class="label label-custom label-pill label-danger">
                  <?php 
                  if(!isset($order_ward_pending_approval_data)=="")
                  { 
                    echo $order_ward_pending_approval_data; 
                  } 
                  ?>
                  </span>
                <?php } else if($child->menu_link=="wards/myrequest") { ?>
                  <span class="label label-custom label-pill label-danger">
                  <?php 
                  if(!isset($order_ward_my_request_data)=="")
                  { 
                    echo $order_ward_my_request_data; 
                  } 
                  ?>
                  </span>
                <?php } ?>
                <!-- ----------End Menu Counting no of orders----------- -->
              </span>
            </a>
          </li>
        <?php } ?>
      <!-- ----------3rd Level----End-Sub Child Menu ---------------- -->
        </ul>
        <?php } } ?>
        <!-- -----End-----menu second level roles check----- -->
        <?php } ?>
      </li>
      <!-- ----------2nd Level----End-Child Menu ---------------- -->
      <?php } else { ?>
      <!-- ----------1st Level----Start Parent Menu ---------------- -->
      <li <?php if(current_url()==base_url().$menu->menu_link || $menu->menu_id==$all_menu_id) { echo 'class="'.$menu->menu_class_1.' active opened"'; } else { echo 'class="'.$menu->menu_class_1.'"'; } ?>>
        <a href="<?php echo base_url().$menu->menu_link; ?>">
          <i class="<?= $menu->menu_class_2 ?>"></i>
          <span class="lbl">
            <?= $menu->menu_name; ?>
            <!-- ----------Start Menu Counting no of orders----------- -->
            <?php if($menu->menu_link=="wards/orderlist") { ?>
              <span class="label label-custom label-pill label-danger">
              <?php 
              if(!isset($order_ward_data_all_count)=="")
              { 
                echo $order_ward_data_all_count; 
              } 
              ?>
              </span>
            <?php } else if($menu->menu_link=="wards/onrentorder") { ?>
              <span class="label label-custom label-pill label-danger">
              <?php 
              if(!isset($order_ward_onrent_data)=="")
              { 
                echo $order_ward_onrent_data; 
              } 
              ?>
              </span>
            <?php } else if($menu->menu_link=="wards/completeorder") { ?>
              <span class="label label-custom label-pill label-danger">
              <?php 
              if(!isset($order_ward_completed_data)=="")
              { 
                echo $order_ward_completed_data; 
              } 
              ?>
              </span>

            <?php } ?>                   
            <!-- ----------End Menu Counting no of orders----------- -->
          </span>
        </a>
      </li>
      <!-- ----------1st Level----End Parent Menu ---------------- -->
      <?php } ?>
      <?php } } ?>  
      <?php } ?>
    </ul>
 <?php } ?>
</nav>