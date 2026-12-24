<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Admin_cntrl extends CI_Controller 
{
	function __construct() 
	{
    parent::__construct();

    $this->load->helper('data_load');
    $this->load->library('xero');
    $this->load->model('Notification_mdl');
    $this->load->model('Admin_mdl');
    $this->load->model('Product_mdl');
    $this->load->model('Warduser_mdl');
	$this->load->database();
	}
	public function index()
	{
		if($this->session->userdata('username')=="" && $this->session->userdata('email')=="")
    { 
      $this->load->view('admin/admin_login');
    }
    else
    {
      unset($_SESSION['current_user']);
			$_SESSION["current_user"] = "admin";

      redirect("dashboard");
    } 
	}
	public function login()
	{
	  $chk_name= $this->input->post('u_name');
    $chk_pswrd= $this->input->post('p_word');
     
    $chk_db_result= $this->Admin_mdl->select_logger_data($chk_name);

    if(!$chk_db_result=="")
    { 
      $Get_id       = $chk_db_result[0]['admin_id'];
      $Get_Name     = $chk_db_result[0]['admin_name'];
      $Get_Email     = $chk_db_result[0]['admin_email'];
      $Get_Password = $chk_db_result[0]['admin_password'];
      $Temp_Get_Password = $chk_db_result[0]['temp_admin_password'];

      $decoded_pswrd = $this->encrypt->decode($Get_Password);
      
      $Temp_decoded_pswrd = $this->encrypt->decode($Temp_Get_Password);

      if($decoded_pswrd==$chk_pswrd)
      {
      	$sesson_array = array('id'        		=> $Get_id,
									            'username'  		=> $Get_Name,
									            'email'     		=> $Get_Email,
									            'user_type' 		=> "admin");
      	$this->session->set_userdata($sesson_array);

        unset($_SESSION['current_user']);
				$_SESSION["current_user"] = "admin";

				$server=$_SERVER['HTTP_USER_AGENT'];
        $browser_name=explode("/",$server);

        $array_data=array("merchant_id"       => 1,
                          "user_type"         => $this->session->userdata('user_type'),
                          "user_id"           => $this->session->userdata('id'),
                          "log_in_date_time"  => Date('Y-m-d H:i:s'),
                          "log_out_date_time" => Date('Y-m-d H:i:s'),
                          "browser_name"      => $browser_name[2],
                          "device_id"         => $_SERVER['HTTP_USER_AGENT'] . "\n\n",
                          "ip"                => $this->input->ip_address());

        $insert_id=$this->Admin_mdl->Insert_Admin_Log_Mdl($array_data);

  			$update_temp_admin_password=$this->Admin_mdl->update_temp_admin_password($Get_id);

        unset($_SESSION['admin_log_id_now']);
        $_SESSION["admin_log_id_now"] = $insert_id;
        $chk_db_result=2;
        echo json_encode($chk_db_result);                                          
      }
      else if($Temp_decoded_pswrd==$chk_pswrd)
      {
        $sesson_array = array('id'            => $Get_id,
                              'username'      => $Get_Name,
                              'email'         => $Get_Email,
                              'user_type'     => "admin");
        $this->session->set_userdata($sesson_array);

        unset($_SESSION['current_user']);
        $_SESSION["current_user"] = "admin";

        $server=$_SERVER['HTTP_USER_AGENT'];
        $browser_name=explode("/",$server);

        $array_data=array("merchant_id"       => 1,
                          "user_type"         => $this->session->userdata('user_type'),
                          "user_id"           => $this->session->userdata('id'),
                          "log_in_date_time"  => Date('Y-m-d H:i:s'),
                          "log_out_date_time" => Date('Y-m-d H:i:s'),
                          "browser_name"      => $browser_name[2],
                          "device_id"         => $_SERVER['HTTP_USER_AGENT'] . "\n\n",
                          "ip"                => $this->input->ip_address());

        $insert_id=$this->Admin_mdl->Insert_Admin_Log_Mdl($array_data);
        $encrypt_password=$this->encrypt->encode($chk_pswrd);
        $update_admin_password=$this->Admin_mdl->update_admin_password($Get_id,$encrypt_password);

        unset($_SESSION['admin_log_id_now']);
        $_SESSION["admin_log_id_now"] = $insert_id;

        $chk_db_result=2;
        echo json_encode($chk_db_result);
      }
      else
      {
        $chk_db_result=0;
        echo json_encode($chk_db_result);   
      }
    }
    else
    {
      $chk_db_result=0;
      echo json_encode($chk_db_result);    
    }
	}
  public function dashboard()
	{
		if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
		{
		  redirect("");
	  }
    else
    {
    	unset($_SESSION['current_user']);
			$_SESSION["current_user"] = "admin";
      
      $data['order_data_all_count']=get_order_data_all_count();
      $data['order_pending_data']=get_order_pending_data();
      $data['order_onroute_data']=get_order_onroute_data();
      $data['order_onrent_data']=get_order_onrent_data();
      $data['order_fault_data']=get_order_fault_data();
      $data['order_on_fault_data']=get_order_on_fault_data();
      $data['order_pickup_data']=get_order_pickup_data();
      $data['order_onpickup_data']=get_order_onpickup_data();
      $data['order_draft_data']=get_order_draft_data();
      $data['order_completed_data']=get_order_completed_data(); 
      $data['pending_request_data']=get_pending_request_data(); 
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
	   
  	  $data['hospital_data']=get_hospital_data();
  	  $data['ward_data']=get_ward_data();
  	  $data['driver_data']=get_driver_data();
  	  
  	  $data['item_available_data']=get_item_available_data();
  	  $data['item_onrent_data']=get_item_onrent_data();
  	  $data['item_faulty_data']=get_item_faulty_data();

  	  $delivery_average_time=delivery_average_time();
      
      //fetch the diiference between for  delivary 
      $total_seconds=0;
      $cnt=$delivery_average_time['cnt'];
      
      foreach ($delivery_average_time as $key => $value)
      { 
        $total_seconds +=$value['diff'];
      }  
      $total_seconds = @($total_seconds/$cnt);

      $hours = floor($total_seconds / 3600);

      if($hours<10)
      {
        $hours='0'.$hours; 
      }

      $total_seconds -= $hours * 3600;
      $minutes =floor(($total_seconds / 60) % 60);
      
      if($minutes<10)
      {
        $minutes='0'.$minutes; 
      }
      $total_seconds -= $minutes * 60;
      
      if(floor($total_seconds)<10)
      {
        $total_seconds='0'.floor($total_seconds); 
      }
      else
      {
        $total_seconds=floor($total_seconds);
      }
      
      $data['deleivery_average_time']['hours']=$hours;
      $data['deleivery_average_time']['minutes']=$minutes;
      $data['deleivery_average_time']['seconds']=$total_seconds;
      
      // for Pickup 
      $pickup_average_time=pickup_average_time();
      $seconds=0;
     
      foreach ($pickup_average_time as $key => $value)
      { 
        $seconds +=$value['diff'];
      }  

      $seconds = @($seconds/$cnt);
      $h = floor($seconds / 3600);
      if($h<10){$h='0'.$h; }
      $seconds -= $h * 3600;
      $min =floor(($seconds / 60) % 60);
      if($min<10){$min='0'.$min; }
      $seconds -= $min * 60;
      if(floor($seconds)<10){$seconds='0'.floor($seconds); }else{$seconds=floor($seconds);}
      $data['pickup_average_time']['hours']=$h;
      $data['pickup_average_time']['minutes']=$min;
      $data['pickup_average_time']['seconds']=floor($seconds);  
      
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('admin/admin_dashboard');
    }
	}
	public function logout()
	{
    $log_id=$_SESSION["admin_log_id_now"];
    
    $data=array("log_out_date_time" => Date('Y-m-d H:i:s'));

    $this->Admin_mdl->Update_Admin_Log_Mdl($log_id,$data);

		unset($_SESSION['id']);
		unset($_SESSION['username']);
		unset($_SESSION['email']);
		unset($_SESSION['phone']);
  	
  	redirect("");
  }

  //date format setting
  public function setting()
  {
    
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      if(XERO==1)
      {   
             // get details of all accounts
        $all_items = $this->xero->Items;

       
        // echo the results back
        if (is_object($all_items)) 
        {
          // use this to see the source code if the $format option is "xml"
           $xml =simplexml_load_string($all_items->asXML());
           //fetch the accounts details in accounts array
           $items[]=$xml->Items;
             foreach ($items as $k => $v) 
             {
              //make the array of all record which is used in Account
              $i=0;
              foreach ($v->Item as $key => $value) 
              {       

                        $data['default_product'][$i]['Code'] =(string)$value->Code;
                        $data['default_product'][$i]['Name'] =(string)$value->Name;
                      $i++;
              }
                
                    
             } 
             //complete foreach loop
             //pass the record inserted in the xero_sync_account table              
        } 
      }   

      $data['admin_setting']=$this->Admin_mdl->get_setting();
      $data['purchase_account'] = $this->Product_mdl->xero_purchase_account_data();
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
      $data['order_data_all_count']=get_order_data_all_count();
      $data['order_pending_data']=get_order_pending_data();
      $data['order_onroute_data']=get_order_onroute_data();
      $data['order_onrent_data']=get_order_onrent_data();
      $data['order_fault_data']=get_order_fault_data();
      $data['order_on_fault_data']=get_order_on_fault_data();
      $data['order_pickup_data']=get_order_pickup_data();
      $data['order_onpickup_data']=get_order_onpickup_data();
      $data['order_draft_data']=get_order_draft_data();
      $data['order_completed_data']=get_order_completed_data();
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A'); 
      $data['currency']=fetch_all_currency();

      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('admin/admin_setting');
    }
  }
  public function update_setting()
  {
    $val_key=$this->input->post('xero_consumer_key');
    $val_secret=$this->input->post('xero_consumer_secret');

    $data=array(array("option_value" =>$this->input->post('date_format_value')),
                array("option_value" =>$this->input->post('bill_date')),
                array("option_value" =>$this->input->post('invoice_type')),
                array("option_value" =>$this->input->post('invoice_status')),
                array("option_value" =>$this->input->post('xero_consumer_key')),
                array("option_value" =>$this->input->post('xero_consumer_secret')),
                array("option_value" =>$this->input->post('line_amount_type')),
                array("option_value" =>$this->input->post('invoice_prefix')),
                array("option_value" =>$this->input->post('hospital_payment_terms')),
                array("option_value" =>$this->input->post('purchases_account')),
                array("option_value" =>$this->input->post('sale_account_list')),
                array("option_value" =>$this->input->post('default_product_code'),),
                array("option_value" =>$this->input->post('default_currency_code')),
                array("option_value" =>$this->input->post('smtp_user')),array("option_value" =>$this->input->post('smtp_password')),array("option_value" =>$this->input->post('smtp_host')),array("option_value" =>$this->input->post('smtp_port'),),);
     
    $this->Admin_mdl->update_date_format($data,$val_key,$val_secret);
  }
  public function bill_duration()
  {
         $bill_day=$_POST['bill_date'];
         $bill_month=date('m');
         $bill_year=date('Y');
         $bill_date=$bill_year.'-'.$bill_month.'-'.$bill_day; 
         $d = new DateTime($bill_date);
         $d->modify('-1 month');
         $c_date=$d->format('Y-m-d');
         $c = new DateTime($c_date);
         $c->modify('-1 day'); 
         $d = new DateTime($bill_date);
         $d->modify('-2 days');
         
         $from_date=$c->format('Y-m-d');
         $to_date  =$d->format('Y-m-d');
         $data['from_date']=$from_date;
         $data['to_date']=$to_date;
         echo json_encode($data);

  }
  public function update_notification()
  {
      $notification_id=$_POST['id'];
      $notification_arr=array('is_read'=>1);
      $data=$this->Notification_mdl->update_notification($notification_id,$notification_arr);
  }
  public function view_order_detail()
  {
      $id=$_POST['id'];
      $data=$this->Notification_mdl->get_order_detail($id);
  }
  public function faulty_order_detail()
  {
      $id=$_POST['id'];
      $data=$this->Notification_mdl->get_faulty_detail($id);
  }
  public function profile()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      $id=$this->session->userdata('id');

      $data['Admin_Data']=$this->Admin_mdl->Get_Admin_Data_Mdl($id);

      $data['order_data_all_count']=get_order_data_all_count();
      $data['order_pending_data']=get_order_pending_data();
      $data['order_onroute_data']=get_order_onroute_data();
      $data['order_onrent_data']=get_order_onrent_data();
      $data['order_fault_data']=get_order_fault_data();
      $data['order_on_fault_data']=get_order_on_fault_data();
      $data['order_pickup_data']=get_order_pickup_data();
      $data['order_onpickup_data']=get_order_onpickup_data();
      $data['order_draft_data']=get_order_draft_data();
      $data['order_completed_data']=get_order_completed_data();
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A'); 

      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      
      $this->load->view('admin/admin_profile',$data);
    }
        
  }
  public function Update_Admin_Profile_Cntrl()
  {
     
    $is_scalable_value = $this->input->post('is_scalable_value');

    $id = $this->session->userdata('id');

    if($is_scalable_value==1)
    {
      $password = $this->encrypt->encode($this->input->post('new_password'));

      $array_Admin=array("admin_name"      => $this->input->post('admin_name'),
                         "admin_password"  => $password,
                         "admin_phone"     => $this->input->post('admin_contact'));
    }
    else
    {
      $array_Admin=array("admin_name"      => $this->input->post('admin_name'),
                         "admin_phone"     => $this->input->post('admin_contact'));
    }
   
     $data = $this->Admin_mdl->Update_Admin_Profile_Mdl($id,$array_Admin);
  }
  public function update_admin_profile()
  {
    $is_scalable_value = $this->input->post('is_scalable_value');

    $id = $this->input->post('id');

    if($is_scalable_value==1)
    {
      $password = $this->encrypt->encode($this->input->post('new_password'));

      $array_Admin=array("admin_name"       =>  $this->input->post('admin_name'),
                         "admin_password"   =>  $password,
                         "admin_phone"      =>  $this->input->post('admin_contact'),
                         "roles_json"       =>  $this->input->post('json_menu_final'),
                         "json_action"      =>  $this->input->post('json_action_ary'));
    }
    else
    {
      $array_Admin=array("admin_name"   =>  $this->input->post('admin_name'),
                         "admin_phone"  =>  $this->input->post('admin_contact'),
                         "roles_json"   =>  $this->input->post('json_menu_final'),
                         "json_action"  =>  $this->input->post('json_action_ary'));
    }

    $admin_email=$this->input->post('admin_email');
    $admin_email_data= $this->Admin_mdl->admin_email_data_id($id,$admin_email);
    if(!$admin_email_data=="")
    {
      $admin_email_data = 1; 
      echo json_encode($admin_email_data);
    }
    else
    {
      $data = $this->Admin_mdl->Update_Admin_Profile_Mdl($id,$array_Admin);
    }
  }
  public function update_all_notification()
  {
      $id=$_POST['id'];
      $array=explode(',',$id);
      
      foreach ($array as $key => $value) 
      {
        $notification_arr=array('is_read'=>1);
        $this->Notification_mdl->update_notification($value,$notification_arr);
      }
  }
  public function all_driver_notification()
  {
     if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      $id=$this->session->userdata('id');

      $data['Admin_Data']=$this->Admin_mdl->Get_Admin_Data_Mdl($id);

      $data['order_data_all_count']=get_order_data_all_count();
      $data['order_pending_data']=get_order_pending_data();
      $data['order_onroute_data']=get_order_onroute_data();
      $data['order_onrent_data']=get_order_onrent_data();
      $data['order_fault_data']=get_order_fault_data();
      $data['order_on_fault_data']=get_order_on_fault_data();
      $data['order_pickup_data']=get_order_pickup_data();
      $data['order_onpickup_data']=get_order_onpickup_data();
      $data['order_draft_data']=get_order_draft_data();
      $data['order_completed_data']=get_order_completed_data();
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
       
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      
      $this->load->view('admin/all_driver_notification',$data);
    }     

  }
  public function load_more_driver_notification()
  {
       $data['load_notification']=load_more_driver_notification($this->session->userdata('id'),'A',$_POST['id']);
        $final_count;
       foreach ($data['load_notification'] as $key => $value) 
       { 
         
         $start_date = new DateTime($value['date']);
         $date=date('Y-m-d H:i:s');
         $since_start = $start_date->diff(new DateTime($date));
                                     
         $last_id=$value['id'];
         $final_count=$value['cnt']; 
         if($value['is_read']==0)
         {   
         ?>
          
        <div class="alert alert-success alert-avatar  alert-dismissible fade in notification" role="alert" id="change_<?php echo $value['id'] ?>" >
        
          <div class="avatar-preview avatar-preview-32"> <img src="<?php echo $value['driver_img_path'] ?>" alt=""> </div>
         <a data-toggle="modal" onclick="click_notification(<?php echo $value['id'] ?>,'<?php echo $value['link']?>')"  >
          <?php echo $value['description'] ?><br>
          
          <span class=" text-has-action" data-toggle="tooltip" data-title="<?php echo $value['date'] ?>" data-original-title="" title="" aria-describedby="">
          
          <?php echo $this->fetchdataview->time_ago($value['date']); ?>
                                        </span>
                                        </a>
                                        <a href="#" data-toggle="modal" class="text-muted pull-right not-mark-as-read-inline notification-profile" id="btn_<?php echo $value['id'] ?>" onclick="particular_read(<?php echo $value['id'] ?>,'driver')" data-placement="left" data-toggle="tooltip" data-title="Mark as Read" data-original-title="" title=""><small><i class="fa fa-circle-thin" aria-hidden="true"></i></small></a>
        </div>
       
        <?php 
                 $last_id=$value['id']; 
               }
               else
               { ?>
        <div class="alert alert-grey-darker alert-avatar alert-close alert-dismissible fade in" role="alert" >
          <div class="avatar-preview avatar-preview-32"> <img src="<?php echo $value['driver_img_path'] ?>" alt=""> </div>
           <a data-toggle="modal" onclick="click_notification(<?php echo $value['id'] ?>,'<?php echo $value['link']?>')"  >
          <?php echo $value['description'] ?><br>
         <span class=" text-has-action" data-toggle="tooltip" data-title="<?php echo $value['date'] ?>" data-original-title="" title="" aria-describedby="">
          
          
          
   <?php echo $this->fetchdataview->time_ago($value['date']); ?>
                                        </span>
                                        </a>
        </div>
<?php
              } 
            }   
            if(isset($final_count) >= 10)
            { ?>
<div class="show_more_main" id="show_more_main<?php echo $last_id; ?>"> <span id="<?php echo $last_id; ?>" class="show_more" title="Load more posts">Show more</span> <span class="loding" style="display: none;"><span class="loding_txt">Loading...</span></span> </div>
<?php } 
     
  }
  public function all_admin_notification()
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      $id=$this->session->userdata('id');

      $data['Admin_Data']=$this->Admin_mdl->Get_Admin_Data_Mdl($id);

      $data['order_data_all_count']=get_order_data_all_count();
      $data['order_pending_data']=get_order_pending_data();
      $data['order_onroute_data']=get_order_onroute_data();
      $data['order_onrent_data']=get_order_onrent_data();
      $data['order_fault_data']=get_order_fault_data();
      $data['order_on_fault_data']=get_order_on_fault_data();
      $data['order_pickup_data']=get_order_pickup_data();
      $data['order_onpickup_data']=get_order_onpickup_data();
      $data['order_draft_data']=get_order_draft_data();
      $data['order_completed_data']=get_order_completed_data();
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A'); 

      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      
      $this->load->view('admin/all_admin_notification',$data);
    }     
    
  }
  function load_more_admin_notification()
  {
       $data['load_notification']=load_more_admin_notification($this->session->userdata('id'),'A',$_POST['id']);
        $final_count;
       foreach ($data['load_notification'] as $key => $value) 
       { 
         
         $start_date = new DateTime($value['date']);
         $date=date('Y-m-d H:i:s');
         $since_start = $start_date->diff(new DateTime($date));
                                     
         $last_id=$value['id'];
         $final_count=isset($value['cnt'])?$value['cnt']:'0'; 
              if($value['is_read']==0)
              {        
              ?>
      
        <div class="alert alert-success alert-dismissible fade in notification" role="alert" id="change_<?php echo $value['id'] ?>">
          
            <a href="#" data-toggle="modal" class="mess-item" onclick="click_notification(<?php echo $value['id'] ?>,'<?php echo $value['link']?>')" >
		  <?php echo $value['description'] ?> <br>
         <span class=" text-has-action" data-toggle="tooltip" data-title="<?php echo $value['date'] ?>" data-original-title="" title="" aria-describedby="">
          
          <?php echo $this->fetchdataview->time_ago($value['date']); ?>
                                        </span>
                                        </a>
                                        <a href="#" data-toggle="modal" class="text-muted pull-right not-mark-as-read-inline notification-profile" id="btn_<?php echo $value['id'] ?>" onclick="particular_read(<?php echo $value['id'] ?>,'admin')" data-placement="left" data-toggle="tooltip" data-title="Mark as Read" data-original-title="" title=""><small><i class="fa fa-circle-thin" aria-hidden="true"></i></small></a>
        </div>
        
        <?php 
                 $last_id=$value['id']; 
               }
               else
               { ?>
       
        <div class="alert alert-grey-darker  alert-close alert-dismissible fade in" role="alert" id="change_<?php echo $value['id'] ?>"> 
		
		
         <a href="#" data-toggle="modal" class="mess-item" onclick="click_notification(<?php echo $value['id'] ?>,'<?php echo $value['link']?>')" >
         <?php echo $value['description'] ?> <br>
        <span class=" text-has-action" data-toggle="tooltip" data-title="<?php echo $value['date'] ?>" data-original-title="" title="" aria-describedby="">
          
          <?php  
                                                
             echo  $this->fetchdataview->time_ago($value['date']);
                                        ?>
                                        </span>
                                        </a>
        </div>
      
<?php
              } 
            }   
            if(isset($final_count) >= 10)
            { ?>
<div class="show_more_main" id="show_more_main<?php echo $last_id; ?>"> <span id="<?php echo $last_id; ?>" class="show_more" title="Load more posts">Show more</span> <span class="loding" style="display: none;"><span class="loding_txt">Loading...</span></span> </div>
<?php } 
  }

public function admin_user_add()
{
  if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
  {
    redirect("");
  }
  else
  {
    unset($_SESSION['current_user']);
    $_SESSION["current_user"] = "admin";
    
    $data['order_data_all_count']=get_order_data_all_count();
    $data['order_pending_data']=get_order_pending_data();
    $data['order_onroute_data']=get_order_onroute_data();
    $data['order_onrent_data']=get_order_onrent_data();
    $data['order_fault_data']=get_order_fault_data();
    $data['order_on_fault_data']=get_order_on_fault_data();
    $data['order_pickup_data']=get_order_pickup_data();
    $data['order_onpickup_data']=get_order_onpickup_data();
    $data['order_draft_data']=get_order_draft_data();
    $data['order_completed_data']=get_order_completed_data();

    $data['admin_dynamic_menu_list']=get_admin_dynamic_menu_list_data();    

    $data['notification']=admin_notification($this->session->userdata('id'),'A');
    $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A'); 

    $this->load->view('layout/admin_header',$data);
    $this->load->view('layout/admin_sidebar');
    $this->load->view('admin/admin_user',$data);
  } 
}
public function admin_view()
{
   if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      $admin_id=$this->input->post('admin_id');

      if(!$admin_id)
      {
        $admin_id=$this->session->userdata('id');
        redirect(site_url('user/list'));
      }
      $data['admin_record']=$this->Admin_mdl->admin_data($admin_id);
      $data['order_data_all_count']=get_order_data_all_count();
      $data['order_pending_data']=get_order_pending_data();
      $data['order_onroute_data']=get_order_onroute_data();
      $data['order_onrent_data']=get_order_onrent_data();
      $data['order_fault_data']=get_order_fault_data();
      $data['order_on_fault_data']=get_order_on_fault_data();
      $data['order_pickup_data']=get_order_pickup_data();
      $data['order_onpickup_data']=get_order_onpickup_data();
      $data['order_draft_data']=get_order_draft_data();
      $data['order_completed_data']=get_order_completed_data();
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');

      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('admin/admin_view');
    } 
}
public function admin_update()
{
   if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      $admin_id=$this->input->post('admin_id');
      if(!$admin_id)
      {
        $admin_id=$this->session->userdata('id');
        redirect(site_url('user/list'));
      }
      $data['admin_record']=$this->Admin_mdl->admin_data($admin_id);
      $data['order_data_all_count']=get_order_data_all_count();
      $data['order_pending_data']=get_order_pending_data();
      $data['order_onroute_data']=get_order_onroute_data();
      $data['order_onrent_data']=get_order_onrent_data();
      $data['order_fault_data']=get_order_fault_data();
      $data['order_on_fault_data']=get_order_on_fault_data();
      $data['order_pickup_data']=get_order_pickup_data();
      $data['order_onpickup_data']=get_order_onpickup_data();
      $data['order_draft_data']=get_order_draft_data();
      $data['order_completed_data']=get_order_completed_data();
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A'); 
      
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('admin/admin_update');
    } 
}
public function admin_user_profile()
{
  $admin_email=$this->input->post('admin_email');
  
  $admin_email_data= $this->Admin_mdl->admin_email_data($admin_email);
  $email_data_table_main= $this->Admin_mdl->check_email_data_table_main($admin_email);

    if(!$admin_email_data=="")
    {
      $admin_email_data = 1; 
      echo json_encode($admin_email_data);
    }
    else if(!$email_data_table_main=="")
    {
      $admin_email_data = 1; 
      echo json_encode($admin_email_data);
    }
    else
    {
      $password=$this->input->post('password');
      $encode_password = $this->encrypt->encode($password);
      $admin_data=array("admin_name"    =>  $this->input->post('admin_name'),
                       "admin_email"    =>  $this->input->post('admin_email'),
                       "admin_phone"    =>  $this->input->post('admin_contact'),
                       "admin_password" =>  $encode_password,
                       "roles_json"     =>  $this->input->post('json_menu_final'),
                       "json_action"    =>  $this->input->post('json_action_ary_1'));

      $email_id_main=$this->input->post('admin_email');

      $this->Admin_mdl->admin_profile_add($admin_data,$email_id_main);
    }
  }
  public function admin_user_delete()
  {
    $delete_id=$this->input->post('delete_id');
    $this->Admin_mdl->admin_delete($delete_id);
  }
  public function ForgotPassword()
  {
    $email_id = $this->input->post('email_id');      
    $returned_email_data = $this->Admin_mdl->ForgotPassword($email_id);  
    if(!$returned_email_data=="")
    { 
      $new_email_id=$returned_email_data['email_id'];
      $new_table_id=$returned_email_data['table_id'];
      $new_table_name=$returned_email_data['table_name'];
      $data=$this->Admin_mdl->sendpassword($new_email_id,$new_table_id,$new_table_name);
    }
    else
    {
      $returned_email_data=1;
      echo json_encode($returned_email_data);   
    }
  }
  public function admin_user_list()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      $data['order_data_all_count']=get_order_data_all_count();
      $data['order_pending_data']=get_order_pending_data();
      $data['order_onroute_data']=get_order_onroute_data();
      $data['order_onrent_data']=get_order_onrent_data();
      $data['order_fault_data']=get_order_fault_data();
      $data['order_on_fault_data']=get_order_on_fault_data();
      $data['order_pickup_data']=get_order_pickup_data();
      $data['order_onpickup_data']=get_order_onpickup_data();
      $data['order_draft_data']=get_order_draft_data();
      $data['order_completed_data']=get_order_completed_data();
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A'); 

      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('admin/admin_user_list');
    } 
  }
  public function test()
  {
    $pass=$this->encrypt->encode("admin#4545");
    print_r($pass);
  }
  public function adminuser_order_transfer_modal_cntrl($str=NULL)
  {
     if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      $str=explode("_",$str);
      $hospital_id=$str[1];
      $order_id=$str[0];
      $Ward_id=$str[2];
      $data['ward_data']=$this->Admin_mdl->get_ward_para_data($hospital_id);
      $data['order_row']=$this->Warduser_mdl->get_all_order_By_Id($Ward_id,$hospital_id,$order_id);
      $data['hospital_id']=$hospital_id;
      $data['Ward_id']=$Ward_id;
      $data['order_id']=$order_id;
   
      $this->load->view('admin/adminuser_order_transfer_modal',$data);

    }  
  }
}
?>