<!DOCTYPE html>
<html>
<head lang="en">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta http-equiv='cache-control' content='no-cache'>
<meta http-equiv='expires' content='0'>
<meta http-equiv='pragma' content='no-cache'>
<title>JB Medical</title>
<link href="<?php echo base_url(); ?>asset/img/favicon.144x144.png" rel="apple-touch-icon" type="image/png" sizes="144x144">
<link href="<?php echo base_url(); ?>asset/img/favicon.114x114.png" rel="apple-touch-icon" type="image/png" sizes="114x114">
<link href="<?php echo base_url(); ?>asset/img/favicon.72x72.png" rel="apple-touch-icon" type="image/png" sizes="72x72">
<link href="<?php echo base_url(); ?>asset/img/favicon.57x57.png" rel="apple-touch-icon" type="image/png">
<link href="<?php echo base_url(); ?>asset/img/favicon.png" rel="icon" type="image/png">
<link href="<?php echo base_url(); ?>asset/img/favicon.ico" rel="shortcut icon">
<link href="<?php echo base_url(); ?>asset/css/imgareaselect-default.css" rel="stylesheet">

<link href="<?php echo base_url(); ?>asset/css/tableexport.css">

<link rel="stylesheet" href="<?php echo base_url(); ?>asset/dist_files/imgareaselect.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/lobipanel/lobipanel.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/vendor/lobipanel.min.css">


<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/bootstrap-sweetalert/sweetalert.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/vendor/sweet-alert-animations.min.css">
<!-- Alert -->

<!-- Datepicker -->
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/vendor/bootstrap-datetimepicker.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/vendor/bootstrap-daterangepicker.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/clockpicker/bootstrap-clockpicker.min.css">
<!-- Datepicker -->

<!-- Datatable -->
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/datatables-net/datatables.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/vendor/datatables-net.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/datatables-net/responsive-2.1.0/css/responsive.bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/datatables-net/responsive-2.1.0/css/responsive.dataTables.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/bootstrap-table/bootstrap-table.min.css">
<!--<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/datatables-net/jquery-ui.css">-->
<!-- Datatable -->
<!-- select2 -->
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/vendor/tags_editor.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/vendor/bootstrap-select/bootstrap-select.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/vendor/select2.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/vendor/bootstrap-touchspin.min.css">
<!-- select2 -->

<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/font-awesome/font-awesome.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/main.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/pages/contacts.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/jqueryui/jquery-ui.min.css">

<!-- chart -->
<link href="<?php echo base_url(); ?>asset/css/lib/charts-c3js/c3.min.css" rel="stylesheet" type="text/css">

<!-- profile -->
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/pages/profile-2.min.css">

<!-- widgets -->
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/pages/widgets.min.css">

<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.9.2/themes/base/jquery-ui.css" rel="stylesheet" type="text/css" />
<?php 
  $ci=&get_instance(); 
  $ci->load->helper('data_load'); 
  $google_api_key=GOOGLE_API_KEY(); 
?>
</head>
<body class="with-side-menu">
<header class="site-header">
  <div class="container-fluid"> <a href="#" class="site-logo"> <img class="hidden-md-down" src="<?php echo base_url(); ?>asset/img/logo-2.png" alt=""> <img class="hidden-lg-up" src="<?php echo base_url(); ?>asset/img/logo-2-mob.png" alt=""> </a>
    <button id="show-hide-sidebar-toggle" class="show-hide-sidebar"> <span>toggle menu</span> </button>
    <button class="hamburger hamburger--htla"> <span>toggle menu</span> </button>
    <div class="site-header-content">
      <div class="site-header-content-in">
        <div class="site-header-shown">
          <div class="dropdown dropdown-notification messages"> <a href="#"
	                           class="header-alarm  
                             <?php 
                                 if(isset($notification[0]['cnt']) )
                                  { 
                                    if($notification[0]['cnt'] !=0) 
                                    {    
                                     ?> 
                                     active 
                                     <?php 
                                      } 
                                   } ?>"
	                           id="dd-messages"
	                           data-toggle="dropdown"
	                           aria-haspopup="true"
	                           aria-expanded="false"> <i class="font-icon font-icon-build"></i> </a>
            <div class="dropdown-menu dropdown-menu-right dropdown-menu-messages" aria-labelledby="dd-messages">
              <div class="dropdown-menu-messages-header">
                <ul class="nav" role="tablist">
                  <li class="nav-item"><strong> Hospital Notification</strong> <span class="label label-pill label-danger"> <?php echo ($notification)?$notification[0]['cnt']:'0' ?> </span>
                    <?php 
                                             
                                              if(isset($notification[0]['cnt']) )
                                              { 
                                                 if($notification[0]['cnt'] !=0) 
                                                 {    
                                                ?>
                    <a href="#" data-toggle="modal" onclick="ReadAllNotification()" style="display: block;" >Mark all as read</a>
                    <?php } 
                                                 }     
                                             ?>
                  </li>
                </ul>
              </div>
              <div class="tab-content">
                <div class="tab-pane active" id="tab-incoming" role="tabpanel">
                  <div class="dropdown-menu-messages-list">
                    <?php if(isset($notification))
                                   {  
                                    $id_concat='';
                                    if(isset($notification[0]['all'])) 
                                    {  
                                     foreach ($notification[0]['all'] as $k => $v) 
                                             {
                                                          if($k==0)
                                                        {
                                                           $id_concat=$v['id'];
                                                        }
                                                        else
                                                        {
                                                             $id_concat.=','.$v['id'];
                                                        }
                                              }
                                     }
                                    foreach ($notification as $key => $value) 
                                    { 
                                     $start_date = new DateTime($value['date']);
                                     $date=date('Y-m-d H:i:s');
                                     $since_start = $start_date->diff(new DateTime($date));
                                     
                                    
                                     if($value['is_read']==0)
                                     { 
                                      
                                   ?>
                    <a href="#" data-toggle="modal" class="mess-item" onclick="click_notification(<?php echo $value['id'] ?>,'<?php echo $value['link']?>')" > <span class="mess-item-name"><?php echo $value['description'] ?></span> <span class="mess-item-txt">
                    <?php  
                                                    echo  $this->fetchdataview->time_ago($value['date']);

                                        ?>
                    </span> </a>
                    <?php  }
                                else 
                                { ?>
                    <a href="#" data-toggle="modal" class="mess-item" onclick="click_notification(<?php echo $value['id'] ?>,'<?php echo $value['link']?>')" style="background-color: #FFF "> <span class="mess-item-name"><?php echo $value['description'] ?></span> <span class="mess-item-txt">
                    <?php  
                                              echo  $this->fetchdataview->time_ago($value['date']);

                                        ?>
                    </span> </a>
                    <?php } 
                               }
                           ?>
                    <input type="hidden" name="mark_read_ids" id="mark_read_ids" value="<?php echo $id_concat ?>">
                    <?php  }  
                    ?>
                  </div>
                </div>
              </div>
              <div class="dropdown-menu-notif-more"> 
                
                <!--admin see more -->
                <?php
                                  if((isset($_SESSION['user_type']) == "admin" && $_SESSION['current_user']=="admin")) {?>
                <a href="#" data-toggle="modal" onclick="see_more_admin()">See more</a>
                <?php }
                                   if( isset($_SESSION['hospital']['user_type']) == "hospital"  && $_SESSION['current_user']=="hospital")
                                     { ?>
                <a href="#" data-toggle="modal" onclick="see_more_hospital()">See more</a>
                <?php }
                                    if( isset($_SESSION['Ward']['user_type']) == "Ward"  && $_SESSION['current_user']=="Ward")
                                     { ?>
                <a href="#" data-toggle="modal" onclick="see_more_ward_transfer()">See more</a>
                <?php }    
                                    
                                   ?>
              </div>
            </div>
          </div>
          <?php  
     
             if((isset($_SESSION['user_type']) == "admin" && $_SESSION['current_user']=="admin") || isset($_SESSION['Ward']['user_type']) == "Ward"  && $_SESSION['current_user']=="Ward")
              {
                ?>
          <div class="dropdown dropdown-notification messages"> <a href="#"
	                           class="header-alarm 
                             <?php 
                                 if(isset($admin_driver_notification[0]['cnt']) )
                                  { 
                                    if($admin_driver_notification[0]['cnt'] !=0) 
                                    {    
                                     ?> 
                                     active 
                                     <?php 
                                      } 
                                   } ?>"
	                           id="dd-messages"
	                           data-toggle="dropdown"
	                           aria-haspopup="true"
	                           aria-expanded="false"> <i class="fa fa-automobile"></i> </a>
            <div class="dropdown-menu dropdown-menu-right dropdown-menu-messages" aria-labelledby="dd-messages">
              <div class="dropdown-menu-messages-header">
                <ul class="nav" role="tablist">
                  <li class="nav-item"> <strong>Driver Notification</strong> <span class="label label-pill label-danger"><?php echo ($admin_driver_notification)?$admin_driver_notification[0]['cnt']:'0' ?></span>
                    <?php 
                                             
                                              if(isset($admin_driver_notification[0]['cnt']) )
                                              {  
                                                if($admin_driver_notification[0]['cnt']!=0)
                                                {
                                                ?>
                    <a href="#" data-toggle="modal" onclick="ReadAllNotificationDriver()" style="display: block;"> Mark all as read</a>
                    <?php 
                                              }
                                           } ?>
                  </li>
                </ul>
             
              </div>
              <div class="tab-content">
                <div class="tab-pane active" id="tab-incoming" role="tabpanel">
                  <div class="dropdown-menu-messages-list">
                    <?php 
                                         
                                          if(isset($admin_driver_notification))
                                          {  
                                           $d_concat='';  
                                            if(isset($admin_driver_notification[0]['all'])) 
                                            {    
                                            foreach ($admin_driver_notification[0]['all'] as $k => $v) 
                                             {
                                                        if($k==0)
                                                        {
                                                           $d_concat=$v['id'];
                                                        }
                                                        else
                                                        {
                                                             $d_concat.=','.$v['id'];
                                                        }
                                              }
                                            }    
                                          foreach ($admin_driver_notification as $key => $value) 
                                          { 

                                           $start_date = new DateTime($value['date']);
                                           $date=date('Y-m-d H:i:s');
                                          $since_start = $start_date->diff(new DateTime($date));
                                                  
                                             if($value['is_read']==0)
                                             {

                                               
                                            ?>
                    <a href="#" data-toggle="modal" class="mess-item" onclick="click_notification(<?php echo $value['id'] ?>,'<?php echo $value['link']?>')" > <span class="avatar-preview avatar-preview-32">
                    <?php if($value['driver_img_path']=='')
                                      { ?>
                    <img src="<?php echo base_url(); ?>asset/img/avatar-1-32.png" alt="">
                    <?php  } 
                                     else 
                                     { ?>
                    <img src="<?php echo base_url().$value['driver_img_path'] ?>" alt="">
                    <?php } ?>
                    </span> <span class="mess-item-name"><?php echo $value['description'] ?></span> <span class="mess-item-txt">
                    <?php  
                                                                        echo  $this->fetchdataview->time_ago($value['date']); 

                                                            ?>
                    </span> </a>
                    <?php  }
                                          else 
                                          { ?>
                    <a href="#" data-toggle="modal" class="mess-item" onclick="click_notification(<?php echo $value['id'] ?>,'<?php echo $value['link']?>')" style="background-color: #FFF "> <span class="avatar-preview avatar-preview-32">
                     <?php if($value['driver_img_path']==''){ ?>
                           <img src="<?php echo base_url(); ?>asset/img/avatar-1-32.png" alt="">
                           <?php } else { ?>
                           <img src="<?php echo base_url().$value['driver_img_path'] ?>" alt="">
                     <?php } ?>
                    </span> <span class="mess-item-name"><?php echo $value['description'] ?></span> <span class="mess-item-txt">
                    <?php  
                                                                        echo  $this->fetchdataview->time_ago($value['date']);

                                                            ?>
                    </span> </a>
                    <?php } 
                                         }
                                     ?>
                    <input type="hidden" name="mark_read_ids_driver" id="mark_read_ids_driver" value="<?php echo $d_concat ?>">
                    <?php  }  
                                      ?>
                  </div>
                </div>
              </div>
              <div class="dropdown-menu-notif-more">
                <?php
                                  if((isset($_SESSION['user_type']) == "admin" && $_SESSION['current_user']=="admin")) {?>
                <a href="#" data-toggle="modal" onclick="see_more()">See more</a>
                <?php }
                                   if( isset($_SESSION['Ward']['user_type']) == "Ward"  && $_SESSION['current_user']=="Ward")
                                     { ?>
                <a href="#" data-toggle="modal" onclick="see_more_ward()">See more</a>
                <?php }  
                                    
                                   ?>
              </div>
            </div>
          </div>
          <?php }  
                                    
                                   ?>
          <div class="dropdown user-menu">
            <button class="dropdown-toggle" id="dd-user-menu" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <img src="<?php echo base_url(); ?>asset/img/avatar-sign.png" alt=""> </button>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dd-user-menu">
              <?php 
               
                if(isset($_SESSION['Ward']['user_type']) == "Ward"  && $_SESSION['current_user']=="Ward")
                {
                ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>Warduser_cntrl/view_Profile"> <span class="font-icon glyphicon glyphicon-user"> </span> Profile </a>
                <div class="dropdown-divider"></div>
              <?php } ?>
              <?php 
                
                if(isset($_SESSION['drivers']['user_type']) == "driver"  && $_SESSION['current_user']=="driver")
                {
                ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>driver_user/profile"> <span class="font-icon glyphicon glyphicon-user"> </span> Profile </a>
                  <div class="dropdown-divider"></div>
              <?php } ?>
              <?php 
               
                if(isset($_SESSION['hospital']['user_type']) == "hospital"  && $_SESSION['current_user']=="hospital")
                {
                ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>hospital_cntrl/view_Profile_HAL" > <span class="font-icon glyphicon glyphicon-user"> </span> Profile </a>
                <div class="dropdown-divider"></div>
              <?php } ?>
              <?php 
                if(isset($_SESSION['user_type']) == "admin" && $_SESSION['current_user']=="admin" && $this->session->userdata('id')==1)
                { 
                ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>profile"> <span class="font-icon glyphicon glyphicon-user"> </span> Profile </a> <a class="dropdown-item" href="<?php echo base_url(); ?>setting"> <span class="font-icon glyphicon glyphicon-cog"> </span> Settings </a>
                                          <div class="dropdown-divider"></div>
               <a class="dropdown-item" href="<?php echo base_url(); ?>admin_cntrl/logout"><span class="font-icon glyphicon glyphicon-log-out"></span>Logout</a>
              <?php }
             
                else if(isset($_SESSION['user_type']) == "admin" && $_SESSION['current_user']=="admin")
                { 
                ?>
                 <a class="dropdown-item" href="<?php echo base_url(); ?>profile"> <span class="font-icon glyphicon glyphicon-user"> </span> Profile </a>
                                             <div class="dropdown-divider"></div>

              <a class="dropdown-item" href="<?php echo base_url(); ?>admin_cntrl/logout"><span class="font-icon glyphicon glyphicon-log-out"></span>Logout</a>
              <?php } ?>
              <?php 
                
                if(isset($_SESSION['drivers']['user_type']) == "driver"  && $_SESSION['current_user']=="driver")
                {
                ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>Driver_cntrl/logout"><span class="font-icon glyphicon glyphicon-log-out"></span>Logout</a>
              <?php } ?>
              <?php 
                
                if(isset($_SESSION['hospital']['user_type']) == "hospital"  && $_SESSION['current_user']=="hospital")
                {
                ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>hospital_cntrl/logout_HAL"><span class="font-icon glyphicon glyphicon-log-out"></span>Logout</a>
              <?php } ?>
              <?php 
                
                if(isset($_SESSION['Ward']['user_type']) == "Ward"  && $_SESSION['current_user']=="Ward")
                {
                ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>Warduser_cntrl/logout"><span class="font-icon glyphicon glyphicon-log-out"></span>Logout</a>
              <?php } ?>
            </div>
          </div>
          <button type="button" class="burger-right"> <i class="font-icon-menu-addl"></i> </button>
        </div>
        <!--.site-header-shown-->
        
        <div class="mobile-menu-right-overlay"></div>
        <div class="site-header-collapsed">
          <div class="site-header-collapsed-in">
            <?php 
              if((isset($_SESSION['user_type']) == "admin" && $_SESSION['current_user']=="admin") || isset($_SESSION['hospital']['user_type']) == "hospital"  && $_SESSION['current_user']=="hospital" || isset($_SESSION['Ward']['user_type']) == "Ward"  && $_SESSION['current_user']=="Ward") 
              {
                if(isset($_SESSION['user_type']) == "admin" && $_SESSION['current_user']=="admin")
                {
                  if(isset($_SESSION['username']))
                  {
                      echo "<span class='label label-primary style='float: left;' data-toggle='tooltip' data-placement='bottom' data-original-title='User Name'> 
                              <i class='fa fa-user'></i><strong> ".$_SESSION['username']."</strong>
                            </span>"; 
                  }
                }

                if(isset($_SESSION['hospital']['user_type']) == "hospital"  && $_SESSION['current_user']=="hospital")
                {   
                  if(isset($_SESSION['hospital']['hosp_id']))
                  { 
                      $hospital_name=$this->fetchdataview->get_hospital_name($_SESSION['hospital']['hosp_id']);
                      echo "<span class='alert alert-aquamarine alert-fill alert-border-left'> ".$hospital_name."</span>";
                  } 
                }

                if(isset($_SESSION['Ward']['user_type']) == "Ward"  && $_SESSION['current_user']=="Ward")
                {   
                  if(isset($_SESSION['Ward']['Ward_id']))
                  { 
                      $ward=$this->fetchdataview->get_ward_name($_SESSION['Ward']['Ward_id']);
                      echo "<span class='label label-primary style='float: left;' data-toggle='tooltip' data-placement='bottom' data-original-title='User Name'> 
                              <i class='fa fa-user'></i><strong> ".$ward[0]['name']."</strong>
                            </span>
                            <span class='label label-success' data-toggle='tooltip' data-placement='bottom' data-original-title='Hospital Name' > 
                                 <i class='fa fa-hospital-o'></i><strong> ".$ward[0]['hospital_name']."</strong>
						                </span>
                            <span class='label label-coral' data-toggle='tooltip' data-placement='bottom' data-original-title='Ward Name' > 
                              <i class='fa fa-medkit'></i><strong> ".$ward[0]['hospital_ward_name']."</strong>
						                </span>";
                  } 
                }
							} ?>
          </div>
          <!--.site-header-collapsed-in--> 
        </div>
        <!--.site-header-collapsed--> 
      </div>
      <!--site-header-content-in--> 
    </div>
    <!--.site-header-content--> 
  </div>
  <!--.container-fluid--> 
</header>
<!--.site-header--> 
