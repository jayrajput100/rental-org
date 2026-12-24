<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Driver_cntrl extends CI_Controller 
{
  public function __construct()
 	{
    parent::__construct();

    $this->load->helper(array('form', 'url'));
    $this->load->helper('Notification');
    
    $this->load->helper('data_load');
    $this->load->model('Invoice_mdl');
    $this->load->model('Driver_mdl');
    $this->load->model('Order_mdl');
    $this->load->model('Warduser_mdl');
    $this->load->model('Admin_mdl');
    $this->load->database();
 	}
  public function driver_user_add()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      $data['driver_data'] = $this->Driver_mdl->view_driver_data();
      $data['warehouse_data'] = $this->Driver_mdl->warehouse_data();
      $data['date_format']=$this->Driver_mdl->get_date_format();

      //-----Validate---for---Delete/Update---------------------------------
      $data['Check_Order_Table'] = $this->Driver_mdl->Check_Order_Table_Mdl();
      //-----Validate---for---Delete/Update---------------------------------
      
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
      $data['driver_single_data']=$this->Driver_mdl->Fetch_Last_Inserted_ID();

      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');

      $this->load->view('driver/driver_add',$data);
    }
  }
  public function driver_view()
  {
   	if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      $data['driver_data'] = $this->Driver_mdl->view_driver_data();
      $data['warehouse_data'] = $this->Driver_mdl->warehouse_data();
      $data['date_format']=$this->Driver_mdl->get_date_format();

      //-----Validate---for---Delete/Update---------------------------------
      $data['Check_Order_Table'] = $this->Driver_mdl->Check_Order_Table_Mdl();
      //-----Validate---for---Delete/Update---------------------------------
      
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
      $data['driver_single_data']=$this->Driver_mdl->Fetch_Last_Inserted_ID();

      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');

      $this->load->view('driver/driver_index',$data);
    }
  }
  
  public function add_driver()
  {
    $array_menu=$this->input->post("array_menu");
    $array_action=$this->input->post("array_action");
   
    $driver_email=$this->input->post('d_email');
        
    $driver_email_data=$this->Driver_mdl->get_driver_email_data($driver_email);

    $email_main_data_table=$this->Driver_mdl->get_email_main_data_table($driver_email);

    $actual_format_dob=$this->input->post('actual_date_of_birth');
    
    $driver_warehouse_id=$this->input->post('warehouse_id');

    $driver_warehouse_data="0";

    if($driver_warehouse_id!='')
    {
      $driver_warehouse_data=$this->Driver_mdl->get_driver_warehouse_data($driver_warehouse_id);
    }

    if($driver_warehouse_data>0)
    {
      $driver_warehouse_data=2;
      echo json_encode($driver_warehouse_data);
    }
    else if(!$driver_email_data=="")
    {
      $driver_email_data=0;
      echo json_encode($driver_email_data);
    }
    else if(!$email_main_data_table=="")
    {
      $driver_email_data=0;
      echo json_encode($driver_email_data);
    }
    else
    {
      $password=$this->input->post('password');
      $encrypt_password = $this->encrypt->encode($password);
      $emergency_contact_detail = [array( "Name"          => $this->input->post('name'),
                                          "Mobile_number" => $this->input->post('mobile_number'),
                                          "Email"         => $this->input->post('email'),
                                          "Address"       => $this->input->post('address1'))];
    
      if($this->input->post('name')=="" && $this->input->post('mobile_number')=="" && $this->input->post('email')=="" && $this->input->post('address1')=="")
      {
        $json_contact_detail="";
      }
      else
      {
        $json_contact_detail=json_encode($emergency_contact_detail); 
      }

      $driver_main=$this->input->post('driver_main');
    
      $driver_data=array("merchant_id"             => 1,
                        "user_id"                  => $this->session->userdata('id'),
                        "driver_first_name"        => $this->input->post('d_first_name'),
                        "driver_last_name"         => $this->input->post('d_last_name'),
                        "driver_birth_date"        => $actual_format_dob,
                        "contact_number"           => $this->input->post('contact_number'),
                        "license_number"           => $this->input->post('license_number'),
                        "warehouse_id"             => $this->input->post('warehouse_id'),
                        "cab_number"               => $this->input->post('cab_number'),
                        "photo"                    => $_POST['img_path'],
                        "address"                  => $this->input->post('address'),
                        "driver_email"             => $this->input->post('d_email'),
                        "driver_availble"          => 0,
                        "password"                 =>  $encrypt_password,
                        "remarks"                  => $this->input->post('remarks'),
                        "emergency_contact_detail" => $json_contact_detail,
                        "status"                   => $this->input->post('status_id'),
                        "date_created"             => Date('Y-m-d H:i:s'),
                        "ip_address"               => $this->input->ip_address(),
                        "driver_roles"             => $array_menu[0],
                        "driver_action"            => $array_action[0]
                      );
      
      $email_unique_main=$this->input->post('d_email');
     
      $driver_name=$driver_data['driver_first_name']." ".$driver_data['driver_last_name'];
      $driver_id=$this->Driver_mdl->insert_driver($driver_data,$email_unique_main);
    
      $description="Driver #".$driver_id." <span class='label label-primary' style='display: inline-block;'>Welcome ".$driver_name." </span>";
      
      driver_main_notification($this->session->userdata('id'),'A',$driver_id,$description);
      redirect("driver/index");
    }
  }
  //add driver
  public function update_driver()
  {
     $array_menu=$this->input->post("array_menu");
     $array_action=$this->input->post("array_action");
    
    $driver_id=$this->input->post('driver_id');
    $driver_email=$this->input->post('d_email');
    $driver_warehouse_id=$this->input->post('warehouse_id');

    $driver_email_update_data=$this->Driver_mdl->get_driver_email_update_data($driver_id,$driver_email);

    $email_main_data_check=$this->Driver_mdl->get_email_main_data_check($driver_id,$driver_email);

    if($driver_warehouse_id!='')
    {
      $driver_warehouse_data=$this->Driver_mdl->get_driver_warehouse_update_data($driver_id,$driver_warehouse_id);  
    }  
    
    if($driver_warehouse_data>0)
    {
      $driver_warehouse_data=2;
      echo json_encode($driver_warehouse_data);
    }
    else if(!$driver_email_update_data=="")
    {
      $driver_email_update_data=1;
      echo json_encode($driver_email_update_data);
    }
    else if(!$email_main_data_check=="")
    {
      $driver_email_update_data=1;
      echo json_encode($driver_email_update_data);
    }
    else
    { 
      $is_scalable_value = $this->input->post('scale');

      $actual_format_dob=$this->input->post('actual_date_of_birth');

      $emergency_contact_detail = [array
        ("Name"          => $this->input->post('name'),
         "Mobile_number" => $this->input->post('mobile_number'),
         "Email"         => $this->input->post('email'),
         "Address"       => $this->input->post('address1'))];

      if($this->input->post('name')=="" && $this->input->post('mobile_number')=="" && $this->input->post('email')=="" && $this->input->post('address1')=="")
      {
        $json_contact_detail="";
      }
      else
      {
        $json_contact_detail=json_encode($emergency_contact_detail); 
      }

      if($is_scalable_value==1)
      {
        $password = $this->input->post('mypassnew');
        $encrypt_password = $this->encrypt->encode($password);

        $driver_data=array( "merchant_id"              => 1,
                            "user_id"                  => $this->session->userdata('id'),
                            "driver_first_name"        => $this->input->post('d_first_name'),
                            "driver_last_name"         => $this->input->post('d_last_name'),
                            "driver_birth_date"        => $actual_format_dob,
                            "contact_number"           => $this->input->post('contact_number'),
                            "license_number"           => $this->input->post('license_number'),
                            "warehouse_id"             => $this->input->post('warehouse_id'),
                            "cab_number"               => $this->input->post('cab_number'),
                            "photo"                    => $this->input->post('img_path'),
                            "address"                  => $this->input->post('address'),
                            "driver_email"             => $this->input->post('d_email'),
                            "password"                 => $encrypt_password,
                            "remarks"                  => $this->input->post('remarks'),
                            "emergency_contact_detail" => $json_contact_detail,
                            "status"                   => $this->input->post('status_id'),
                            "date_modified"            => Date('Y-m-d H:i:s'),
                            "ip_address"               => $this->input->ip_address(),
                            "driver_roles"             => $array_menu[0],
                        "driver_action"            => $array_action[0]
                          );

        $email_id_main_table=$this->input->post('d_email');

        $this->Driver_mdl->edit_driver($driver_id,$driver_data,$email_id_main_table);

      }
      else
      {
        $driver_data=array( "merchant_id"              => 1,
                            "user_id"                  => $this->session->userdata('id'),
                            "driver_first_name"        => $this->input->post('d_first_name'),
                            "driver_last_name"         => $this->input->post('d_last_name'),
                            "driver_birth_date"        => $actual_format_dob,
                            "contact_number"           => $this->input->post('contact_number'),
                            "license_number"           => $this->input->post('license_number'),
                            "warehouse_id"             => $this->input->post('warehouse_id'),
                            "cab_number"               => $this->input->post('cab_number'),
                            "photo"                    => $this->input->post('img_path'),
                            "address"                  => $this->input->post('address'),
                            "driver_email"             => $this->input->post('d_email'),
                            "remarks"                  => $this->input->post('remarks'),
                            "emergency_contact_detail" => $json_contact_detail,
                            "status"                   => $this->input->post('status_id'),
                            "date_modified"            => Date('Y-m-d H:i:s'),
                            "ip_address"               => $this->input->ip_address(),
                          "driver_roles"             => $array_menu[0],
                        "driver_action"            => $array_action[0]
                      );
        
        $email_id_main_table=$this->input->post('d_email');

        $this->Driver_mdl->edit_driver($driver_id,$driver_data,$email_id_main_table);
        redirect("driver/index");

      }
    }
  }
   
  public function update_driver_user_profile()
  {
    //---Start---------for emergency contact detail--------------------------------------------
    $emergency_contact_detail = [array( "Name"          => $this->input->post('name'),
                                        "Mobile_number" => $this->input->post('mobile_number'),
                                        "Email"         => $this->input->post('email'),
                                        "Address"       => $this->input->post('address1'))];

    if($this->input->post('name')=="" && $this->input->post('mobile_number')=="" && $this->input->post('email')=="" && $this->input->post('address1')=="")
    {
       $json_contact_detail="";
    }
    else
    {
       $json_contact_detail=json_encode($emergency_contact_detail); 
    }
    //---End---------for emergency contact detail---------------------------------------------

    $is_scalable_value = $this->input->post('scale');

    $driver_id=$this->input->post('driver_id');
    $actual_format_dob=$this->input->post('actual_date_of_birth');

    if($is_scalable_value==1)
    {
      $password = $this->input->post('mypassnew');

      $encrypt_password = $this->encrypt->encode($password);

      $driver_data=array("merchant_id"             => 1,
                        "user_id"                  => $this->session->userdata('id'),
                        "driver_first_name"        => $this->input->post('d_first_name'),
                        "driver_last_name"         => $this->input->post('d_last_name'),
                        "driver_birth_date"        => $actual_format_dob,
                        "contact_number"           => $this->input->post('contact_number'),
                        "license_number"           => $this->input->post('license_number'),
                        "photo"                    => $this->input->post('img_path'),
                        "address"                  => $this->input->post('address'),
                        "password"                 => $encrypt_password,
                        "remarks"                  => $this->input->post('remarks'),
                        "emergency_contact_detail" => $json_contact_detail,
                        "date_modified"            => Date('Y-m-d H:i:s'),
                        "ip_address"               => $this->input->ip_address());
      $this->Driver_mdl->edit_driver_user_profile($driver_id,$driver_data);
    }
    else
    {
      $driver_data=array( "merchant_id"            => 1,
                        "user_id"                  => $this->session->userdata('id'),
                        "driver_first_name"        => $this->input->post('d_first_name'),
                        "driver_last_name"         => $this->input->post('d_last_name'),
                        "driver_birth_date"        => $actual_format_dob,
                        "contact_number"           => $this->input->post('contact_number'),
                        "license_number"           => $this->input->post('license_number'),
                        "photo"                    => $this->input->post('img_path'),
                        "address"                  => $this->input->post('address'),
                        "remarks"                  => $this->input->post('remarks'),
                        "emergency_contact_detail" => $json_contact_detail,
                        "date_modified"            => Date('Y-m-d H:i:s'),
                        "ip_address"               => $this->input->ip_address());
      $this->Driver_mdl->edit_driver_user_profile($driver_id,$driver_data);
    }
  } 
  //Warehouse status update
  public function driver_status_update()
  {
       $id=$this->input->post('id');

      if($this->input->post('status_field')==1)
      {

         $status1=0;

      }
      else
      {

         $status1=1;

      }
      
         $data=array(

           "status"=> $status1

         );
        
        $this->Driver_mdl->status_update($id,$data);

        redirect('driver/index'); 
  }
  //Warehouse status delete
  public function assign_warehouse()
  {
    $driver_id=$this->input->post('driver_id');
    $warehouse_name=$this->input->post('warehouse_name');
   
    $driver_warehouse_data=$this->Driver_mdl->get_driver_warehouse_update_data($driver_id,$warehouse_name);

    if(!$driver_warehouse_data=="")
    {
      $driver_warehouse_data=2;
      echo json_encode($driver_warehouse_data);
    }
    else
    {
      $id=$this->input->post('id');
      $this->db->where("id",$warehouse_name); 
      $query=$this->db->get("warehouses");
      $cab_number=$query->result_array();

      $warehouse_item=array("warehouse_id"=>$this->input->post('warehouse_name'),
                          "cab_number"=>$cab_number[0]['cab_number']);
      $this->Driver_mdl->driver_assign_warehouse($id,$warehouse_item);
    }
  }
  //Warehouse status delete
  public function driver_status_delete()
  {

         $delete_id=$this->input->post('delete_id');
         $count=$this->Driver_mdl->count_driver_in_order($delete_id);
       
         if($count[0]['count']<=0)
          {
           $this->Driver_mdl->driver_delete($delete_id);
            echo "0";  
          }
          else 
          {
            echo "1";
          }
          
  }

   //Warehouse status delete
  public function driver_discharge()
  {
    $id=$this->input->post('delete_id');
    $warehouse_item=array("warehouse_id"=>NULL,  
                          "cab_number"=>NULL);
    $this->Driver_mdl->driver_warehouse_discharge($id,$warehouse_item);
  }



    //driver view page
   public function driver_single_view()
   {
     if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
         {

              redirect("");

         }
         else
         {
           unset($_SESSION['current_user']);
           $_SESSION["current_user"] = "admin";

          if(!isset($_POST['driver_id']))
          redirect(site_url('driver/index'));

           $driver_id=$this->input->post('driver_id');

          $data['driver_single_data'] = $this->Driver_mdl->driver_single_data($driver_id);
          $data['warehouse_data'] = $this->Driver_mdl->warehouse_data();
          $data['date_format']=$this->Driver_mdl->get_date_format();
          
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

          $this->load->view('driver/driver_view',$data);
         }
   }

   //driver view page
   public function driver_edit_view()
   {
        if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
        {

              redirect("");

        }
        else
        {
           unset($_SESSION['current_user']);
           $_SESSION["current_user"] = "admin";

          if(!isset($_POST['driver_id']))
          redirect(site_url('driver/index'));

           $driver_id=$this->input->post('driver_id');
           $data['driver_single_data'] = $this->Driver_mdl->driver_single_data($driver_id);
           $data['warehouse_data'] = $this->Driver_mdl->warehouse_data();
           $data['date_format']=$this->Driver_mdl->get_date_format();
           
          //-----Validate---for---Delete/Update---------------------------------
          $data['Check_Order_Table_Id'] = $this->Driver_mdl->Check_Order_Table_Mdl_Id($driver_id);
          //-----Validate---for---Delete/Update---------------------------------
          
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

          $this->load->view('driver/driver_update',$data);
        }
   }

   //warehouse cabnumber
   public function warehouse_cabnumber()
   {

   	   $warehouse_id=$this->input->post('warehouse_id');
       $data['warehouse_cab_number'] = $this->Driver_mdl->getwarehouse($warehouse_id);
       echo json_encode($data['warehouse_cab_number']);
       
   }	


   //driver login
   public function Load_Driver_LogIn()
  {
    if(isset($_SESSION['drivers']['driver_name'])=="" && isset($_SESSION['drivers']['driver_email'])=="")
    { 
      $this->load->view('driver/driver_login');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";

      $driver_id=$_SESSION['drivers']['driver_id'];
      
      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);      

      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id); 

      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');

      $this->load->view('driver/driver_dashboard');
    } 
  }
  public function Login_Check_Point()
  {

    $chk_name= $this->input->post('u_name');
    $chk_pswrd= $this->input->post('p_word');
 
    $chk_db_result= $this->Driver_mdl->select_logger_data($chk_name);

    if(!$chk_db_result=="")
    { 
      $Get_id       = $chk_db_result[0]['id'];
      $Get_Name     = $chk_db_result[0]['driver_first_name'];
      $Get_Email     = $chk_db_result[0]['driver_email'];
      $Get_Password = $chk_db_result[0]['password'];
      $Get_Status   = $chk_db_result[0]['status'];
      $Get_Image     =$chk_db_result[0]['photo'];
      $Get_warehouse_name    = $chk_db_result[0]['warehouse_name'];
      $Get_driver_available = $chk_db_result[0]['driver_availble'];
      $driver_available_log_id = $chk_db_result[0]['driver_available_log_id'];
      $Temp_Get_Password = $chk_db_result[0]['temp_driver_password'];
      
      if($Get_Status==1)
      {
        $decoded_pswrd = $this->encrypt->decode($Get_Password);
        $Temp_decoded_pswrd = $this->encrypt->decode($Temp_Get_Password);

        if($decoded_pswrd==$chk_pswrd)
        {
          $sesson_array = array('driver_id'    => $Get_id,
                                'driver_name'  => $Get_Name,
                                'driver_email' => $Get_Email,
                                'driver_img'   => $Get_Image,  
                                'user_type'    => "driver",
                                'warehouse_name'=>$Get_warehouse_name,
                                'driver_available'=>$Get_driver_available,
                                'driver_available_log_id'=>$driver_available_log_id
                              );
          $_SESSION['drivers'] = $sesson_array;
          
          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "driver";

          $server=$_SERVER['HTTP_USER_AGENT'];
          $browser_name=explode("/",$server);

          $array_data=array("merchant_id"       => 1,
                            "user_type"         => $_SESSION['drivers']['user_type'],
                            "user_id"           => $_SESSION['drivers']['driver_id'],
                            "log_in_date_time"  => Date('Y-m-d H:i:s'),
                            "log_out_date_time" => Date('Y-m-d H:i:s'),
                            "browser_name"      => $browser_name[2],
                            "device_id"         => $_SERVER['HTTP_USER_AGENT'] . "\n\n",
                            "ip"                => $this->input->ip_address());

          $insert_id=$this->Driver_mdl->Insert_Driver_Log_Mdl($array_data);
          $update_temp_driver_password=$this->Driver_mdl->update_temp_driver_password($Get_id);

          unset($_SESSION['driver_log_id_now']);
          $_SESSION["driver_log_id_now"] = $insert_id;
          
          $chk_db_result=2;
          echo json_encode($chk_db_result);
        }
        else if($Temp_decoded_pswrd==$chk_pswrd)
        {
          $sesson_array = array('driver_id'    => $Get_id,
                                'driver_name'  => $Get_Name,
                                'driver_email' => $Get_Email,
                                'driver_img'   => $Get_Image,  
                                'user_type'    => "driver",
                                'warehouse_name'=>$Get_warehouse_name,
                                'driver_available'=>$Get_driver_available,
                                'driver_available_log_id'=>$driver_available_log_id
                              );
          $_SESSION['drivers'] = $sesson_array;
          
          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "driver";

          $server=$_SERVER['HTTP_USER_AGENT'];
          $browser_name=explode("/",$server);

          $array_data=array("merchant_id"       => 1,
                            "user_type"         => $_SESSION['drivers']['user_type'],
                            "user_id"           => $_SESSION['drivers']['driver_id'],
                            "log_in_date_time"  => Date('Y-m-d H:i:s'),
                            "log_out_date_time" => Date('Y-m-d H:i:s'),
                            "browser_name"      => $browser_name[2],
                            "device_id"         => $_SERVER['HTTP_USER_AGENT'] . "\n\n",
                            "ip"                => $this->input->ip_address());

          $insert_id=$this->Driver_mdl->Insert_Driver_Log_Mdl($array_data);
          $encrypt_password=$this->encrypt->encode($chk_pswrd);
          $update_driver_password=$this->Driver_mdl->update_driver_password($Get_id,$encrypt_password);

          unset($_SESSION['driver_log_id_now']);
          $_SESSION["driver_log_id_now"] = $insert_id;
          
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
        $chk_db_result=1;
        echo json_encode($chk_db_result);  
      }
    }
    else
    {
      $chk_db_result=0;
      echo json_encode($chk_db_result);    
    }
  }
  public function view_Profile()
  {
    unset($_SESSION['current_user']);
    $_SESSION["current_user"] = "driver";

    redirect("driver_user/profile");
  }
  public function logout()
  {

    $log_id=$_SESSION["driver_log_id_now"];
    
    $data=array("log_out_date_time" => Date('Y-m-d H:i:s'));

    $this->Driver_mdl->Update_Driver_Log_Mdl($log_id,$data);
    
    unset($_SESSION['drivers']);
    redirect("driver_user");
  }

   public function Load_Driver_User_Profile()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];

      $data['driver_single_data'] = $this->Driver_mdl->driver_single_data($driver_id);
      $data['warehouse_data'] = $this->Driver_mdl->warehouse_data();
      $data['date_format']=$this->Driver_mdl->get_date_format();
      
      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_profile_view');
    }
  }
  //---Start-----Load_Driver_User_Order_List-----------------------------------
  public function Load_Driver_User_Order_Pending()
  { 
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];
      $data['driver_available']=$this->Driver_mdl->Driver_Availability($driver_id);

      $data['order_list']=$this->Driver_mdl->get_all_order_Pending($driver_id);
      $data['driver_data']=$this->Driver_mdl->get_driver_data_by_driver($driver_id);

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);
      
      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id); 
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_order_pending');
    }
  }
  public function Load_Driver_User_Order_onrent_all_order()
  {
      if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];
      $data['driver_available']=$this->Driver_mdl->Driver_Availability($driver_id);

      $data['order_list']=$this->Driver_mdl->get_all_order_Pending($driver_id);
      $data['driver_data']=$this->Driver_mdl->get_driver_data_by_driver($driver_id);

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);
      
      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id); 
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_all_onrent_order');
    }
  }
  public function Load_Driver_User_Order_OnRoute()
  { 
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];
      $data['driver_available']=$this->Driver_mdl->Driver_Availability($driver_id);

      $data['order_list']=$this->Driver_mdl->get_all_order_OnRoute_by_driver($driver_id);
      $data['driver_data']=$this->Driver_mdl->get_driver_data_by_driver($driver_id);

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_order_onroute');
    }
  }
  //---End-----Load_Driver_User_Order_List-----------------------------------

  //---Start-----View_Driver_User_Order_List-----------------------------------
  public function Driver_User_Pending_Order_View()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']))
      redirect(site_url('driver_user'));

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");

      $driver_id=$_SESSION['drivers']['driver_id'];

      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Driver_mdl->get_order_item($order_id);
      $data['main_order'] = $this->Driver_mdl->get_main_order($order_id);
      $data['date_format']=$this->Driver_mdl->get_date_format();
        
       //------Start----for barcode---------------------------------------------------
      $get_PII=array();
      foreach ($data['order_item'] as $key_11 => $oi_11) 
      {
        if($oi_11['product_item_id']!="")
        {
          foreach(json_decode($oi_11['product_item_id']) as $key_12 => $oi_12) 
          {
            $get_PII[]=$oi_12;
          }
        }
      }
      $data['data_prd_avail'] = $this->Order_mdl->get_prd_avail_barcode($get_PII);
      //------End----for barcode----------------------------------------------------------
      
      //------Start----for barcode---------------------------------------------------
      $get_PFI=array();
      foreach ($data['order_item'] as $key_21 => $oi_21) 
      {
        if($oi_21['faulty_product_item_id']!="")
        {
          foreach(json_decode($oi_21['faulty_product_item_id']) as $key_22 => $oi_22) 
          {
            $get_PFI[]=$oi_22;
          }
        }
      }
      $data['data_prd_flty'] = $this->Order_mdl->get_prd_avail_barcode($get_PFI);
      //------End----for barcode----------------------------------------------------------
      
      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_pending_order_view');
    }
  }

  public function Driver_User_OnRoute_Order_View()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
       if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']))
      redirect(site_url('driver_user'));
    
      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");

      $driver_id=$_SESSION['drivers']['driver_id'];

      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Driver_mdl->get_order_item($order_id);
      $data['main_order'] = $this->Driver_mdl->get_main_order($order_id);
      $data['date_format']=$this->Driver_mdl->get_date_format();
      
      //------Start----for barcode---------------------------------------------------
      $get_PII=array();
      foreach ($data['order_item'] as $key_11 => $oi_11) 
      {
        if($oi_11['product_item_id']!="")
        {
          foreach(json_decode($oi_11['product_item_id']) as $key_12 => $oi_12) 
          {
            $get_PII[]=$oi_12;
          }
        }
      }
      $data['data_prd_avail'] = $this->Order_mdl->get_prd_avail_barcode($get_PII);
      //------End----for barcode----------------------------------------------------------
      
      //------Start----for barcode---------------------------------------------------
      $get_PFI=array();
      foreach ($data['order_item'] as $key_21 => $oi_21) 
      {
        if($oi_21['faulty_product_item_id']!="")
        {
          foreach(json_decode($oi_21['faulty_product_item_id']) as $key_22 => $oi_22) 
          {
            $get_PFI[]=$oi_22;
          }
        }
      }
      $data['data_prd_flty'] = $this->Order_mdl->get_prd_avail_barcode($get_PFI);
      //------End----for barcode----------------------------------------------------------
      
      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_onroute_order_view');
    }
  }
  public function Driver_User_OnRoute_Order_View_Sign()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");

      $driver_id=$_SESSION['drivers']['driver_id'];

      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Driver_mdl->get_order_item($order_id);
      $data['main_order'] = $this->Driver_mdl->get_main_order($order_id);
      $data['date_format']=$this->Driver_mdl->get_date_format();

      //------Start----for barcode---------------------------------------------------
      $get_PII=array();
      foreach ($data['order_item'] as $key_11 => $oi_11) 
      {
        if($oi_11['product_item_id']!="")
        {
          foreach(json_decode($oi_11['product_item_id']) as $key_12 => $oi_12) 
          {
            $get_PII[]=$oi_12;
          }
        }
      }
      $data['data_prd_avail'] = $this->Order_mdl->get_prd_avail_barcode($get_PII);
      //------End----for barcode----------------------------------------------------------
      
      //------Start----for barcode---------------------------------------------------
      $get_PFI=array();
      foreach ($data['order_item'] as $key_21 => $oi_21) 
      {
        if($oi_21['faulty_product_item_id']!="")
        {
          foreach(json_decode($oi_21['faulty_product_item_id']) as $key_22 => $oi_22) 
          {
            $get_PFI[]=$oi_22;
          }
        }
      }
      $data['data_prd_flty'] = $this->Order_mdl->get_prd_avail_barcode($get_PFI);
      //------End----for barcode----------------------------------------------------------

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);
      $data['driver_name']=$this->Driver_mdl->getdrivername($driver_id);
      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);

      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');

      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_onroute_order_view_sign');
    }
  }
  //---End-----View_Driver_User_Order_List-----------------------------------
  public function Auto_Login_Check_Point()
  {
    $chk_name= $this->input->post('u_name');
    $chk_pswrd= $this->encrypt->decode($this->input->post('p_word'));

    $chk_db_result= $this->Driver_mdl->select_logger_data($chk_name);

    if(!$chk_db_result=="")
    { 
      $Get_id       = $chk_db_result[0]['id'];
      $Get_Name     = $chk_db_result[0]['driver_first_name'];
      $Get_Email     = $chk_db_result[0]['driver_email'];
      $Get_Password = $chk_db_result[0]['password'];
      $Get_Status   = $chk_db_result[0]['status'];
      $Get_Image    = $chk_db_result[0]['photo'];
      $Get_warehouse_name = $chk_db_result[0]['warehouse_name'];
      $Get_driver_available = $chk_db_result[0]['driver_availble'];
      $driver_available_log_id = $chk_db_result[0]['driver_available_log_id'];

      if($Get_Status==1)
      {
        $decoded_pswrd = $this->encrypt->decode($Get_Password);

        if($decoded_pswrd==$chk_pswrd)
        {
          $sesson_array = array('driver_id'    => $Get_id,
                                'driver_name'  => $Get_Name,
                                'driver_email' => $Get_Email,
                                'driver_img'   =>$Get_Image,
                                'user_type'    => "driver",
                                'warehouse_name'=>$Get_warehouse_name,
                                'driver_available'=>$Get_driver_available,
                                'driver_available_log_id'=>$driver_available_log_id
                              );
          $_SESSION['drivers'] = $sesson_array;
          
          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "driver";

          $server=$_SERVER['HTTP_USER_AGENT'];
          $browser_name=explode("/",$server);

          $array_data=array("merchant_id"       => 1,
                            "user_type"         => $_SESSION['drivers']['user_type'],
                            "user_id"           => $_SESSION['drivers']['driver_id'],
                            "log_in_date_time"  => Date('Y-m-d H:i:s'),
                            "log_out_date_time" => Date('Y-m-d H:i:s'),
                            "browser_name"      => $browser_name[2],
                            "device_id"         => $_SERVER['HTTP_USER_AGENT'] . "\n\n",
                            "ip"                => $this->input->ip_address());

          $insert_id=$this->Driver_mdl->Insert_Driver_Log_Mdl($array_data);
          $update_temp_driver_password=$this->Driver_mdl->update_temp_driver_password($Get_id);

          unset($_SESSION['driver_log_id_now']);
          $_SESSION["driver_log_id_now"] = $insert_id;
          
          redirect("driver_user");
        }
      }
    }
  }
  public function Driver_User_Accept_Order()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";

      $driver_id=$_SESSION['drivers']['driver_id'];

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
      if(!isset($order_id) || !isset($driver_id))
      redirect(site_url('driver_user/orderonroute'));

      $data['main_order']=$this->Driver_mdl->get_main_order($order_id);
      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      if($data['main_order'][0]['id'])
      {
       $data['driver_product_data']=$this->Driver_mdl->get_order_product_barcode($order_id,$driver_id);
      }
      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Driver_mdl->get_order_item_by_driver($order_id,$driver_id);
      $data['order_item_unique'] = $this->Driver_mdl->get_order_item_unique_by_driver($order_id,$driver_id);
      $data['date_format']=$this->Driver_mdl->get_date_format();
      $data['driver_name']=$_SESSION['drivers']['driver_name'];

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_accept_order');
    }
  }

  public function accept_order_barcode_list()
  {
    $barcode=$this->input->post('barcode');
    $data['barcode_product_data']=$this->Driver_mdl->get_order_barcode_data($barcode);
    echo json_encode($data['barcode_product_data']);
  }

  public function Load_Driver_Stock_Index()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";

      $driver_id=$_SESSION['drivers']['driver_id'];
      
      $data['DB_warehouse']= $this->Driver_mdl->select_warehouse_stock_product($driver_id);

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_stock_index',$data);
    }
  }
  public function Driver_Stock_Detail_View()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";

      $driver_id=$_SESSION['drivers']['driver_id'];

      if(!isset($_POST['prd_id']))
      redirect(site_url('driver_user/warehousestock'));

      $prd_id=$this->input->post('prd_id');
      
      $data['Product_Record'] = $this->Driver_mdl->view_stock_by_driver_product($prd_id,$driver_id);

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_stock_view');
    }
  }
  //-------------------06-02-2018---------------------------------------------------------------
  public function hospital_list()
  {
    $hospital_id=$this->input->post('hospital_id');
    $data['hospital_list'] = $this->Driver_mdl->gethospital($hospital_id);
    if(isset($data['hospital_list'] ))
    {
      echo json_encode($data['hospital_list']);
    }
  }
  public function bed_list()
  {
    $ward_id=$this->input->post('ward_id');
    $hospital_id=$this->input->post('hospital_id');
    $data['bed_list'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
    echo json_encode($data['bed_list']);  
  }

  public function order_product_by_product_id_Cntrl()
  {
    $driver_id=$_SESSION['drivers']['driver_id'];

    $order_product=$this->input->post('order_product');
    $prd_m_id=$this->input->post('prd_m_id');


    $data['product_data']=$this->Driver_mdl->order_product_by_product_id_Mdl($driver_id,$order_product,$prd_m_id);
    echo json_encode($data['product_data']);
  }
  public function product_list()
  {
    $product_id=$this->input->post('product_id');
    $hospital_id=$this->input->post('hospital_id');
    
    $product_list=$this->Driver_mdl->get_product_data($hospital_id,$product_id);
    
    if(!$product_list=="")
    {
      echo json_encode($product_list);
    }
    else
    {
      $product_list=1;
      echo json_encode($product_list);
    }
  }
  public function hospital_product_list()
  {
    $hospital_id=$this->input->post('hospital_id');
    $product_array=$this->input->post('product_table_array'); 
    $this->Driver_mdl->get_hospital_product_data($hospital_id,$product_array);
  }
  public function total_rent()
  {
    $product_id=$this->input->post('product_id');
    $hospital_id=$this->input->post('hospital_id');
    $product_rent_list=$this->Driver_mdl->get_product_rent_data($hospital_id,$product_id);
    echo json_encode($product_rent_list);
  }
  public function Update_Product_Item_Id_Cntrl()
  {
    $hospital_id=$this->input->post('hospital_id');
    $warehouse_id=$this->input->post('warehouse_id');

    $driver_id=$_SESSION['drivers']['driver_id'];

    $my_order_id = $this->input->post('ajx_order_id');
    $my_product_id = $this->input->post('ajx_product_id');
    $my_json_data = $this->input->post('json_ajx_final');

    $update_Order_data=array( "order_status"  => "OnRent",
      "order_deliver_datetime"  => Date('Y-m-d H:i:s'));
    $update_Order_Item_data=array( "product_item_id"  => $my_json_data);
    $update_products_item_data=array( "product_item_status"  => "OnRent");
    
    
    $Produt_Item_ID_Array=array();
    //--------------------------------------------------------------------------------------------
    $Produt_Item_ID_Array = json_decode($my_json_data);
    
    $data_DPL=array();

    foreach ($Produt_Item_ID_Array as $key => $value) 
    {
       $data_DPL[$key]['merchant_id']=1;
       $data_DPL[$key]['order_id']=$my_order_id;
       $data_DPL[$key]['product_id']=$my_product_id;
       $data_DPL[$key]['product_item_id']=$value;
       $data_DPL[$key]['driver_id']=$driver_id;
       $data_DPL[$key]['order_pickup_delivery_datetime']=Date('Y-m-d H:i:s');
       $data_DPL[$key]['warehouse_id']=$warehouse_id;
       $data_DPL[$key]['hospital_id']=$hospital_id;
       $data_DPL[$key]['order_type']='Delivery';
       $data_DPL[$key]['user_id']=$this->session->userdata('id');
       $data_DPL[$key]['ip_address']=$this->input->ip_address();
    }
    //--------------------------------------------------------------------------------------------

    $this->Driver_mdl->Update_Product_Item_Id_Mdl($my_order_id,$my_product_id,$update_Order_Item_data,$update_Order_data,$update_products_item_data,$my_json_data,$data_DPL);
  }
  public function Get_Order_Accepted_Confirm()
  {
     $order_id=$this->input->post('order_id');

     $driver_id=$_SESSION['drivers']['driver_id'];
     
     $order_status=array("order_status" => 'OnRoute',
                        "order_deliver_accepted_datetime" => Date('Y-m-d H:i:s'),
                        "driver_id"=>$driver_id);
     
     $this->Driver_mdl->get_allocation_record_confirm($order_id,$driver_id,$order_status);
     
    
  }
  public function Get_Order_Unaccepted()
  {
     $order_id=$this->input->post('order_id');

     $driver_id=$_SESSION['drivers']['driver_id'];
     
     $order_status=array("order_status" => 'Pending',
                        "order_deliver_accepted_datetime" => null,
                        "driver_id"=>null);
     
     $this->Driver_mdl->get_allocation_record_confirm($order_id,$driver_id,$order_status);
     
    
  }

  public function Get_Order_Accepted()
  {
    $order_id=$this->input->post('order_id');

    $driver_id=$_SESSION['drivers']['driver_id'];

    $order_status=array("order_status" => 'OnRoute',
                        "order_deliver_accepted_datetime" => Date('Y-m-d H:i:s'),
                        "driver_id"=>$driver_id);
    
    $data=$this->Driver_mdl->get_allocation_record($order_id,$driver_id,$order_status);
    
    $driver_name=$this->Driver_mdl->getdrivername($driver_id);
    $hospital_id=$this->Driver_mdl->gethospitalid($order_id);
    $ward_id=$this->Driver_mdl->getwardid($order_id);

    $hospital_name=$this->Driver_mdl->gethospitalname($hospital_id);
    $ward_name=$this->Driver_mdl->gethospitalwardname($ward_id);
    $ward_user_id=$this->Driver_mdl->getwarduserid($order_id);
    $description='Order #'.$order_id.' <span class="label label-pink" style="display: inline-block;">Delivery Accepted</span> <br> <span style="display: inline-block;" class="pink"> '.$driver_name.' </span> : '.$hospital_name.' ('.$ward_name.')';
    
    $link=$order_id.','.$hospital_id.','.$ward_id;  
     
    create_notification($order_id,$driver_id,'D',$hospital_id,$ward_id.','.$ward_user_id,$description,$link);
    echo json_encode($data);
    //$fcm_body="Order #".$order_id." New ".$hospital_name." : ".$ward_name;
    //$firebase=FireBase_Send_Notification($fcm_body);
    
  }
  public function Load_Driver_Pending_Faulty()
  { 
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];
      $data['driver_available']=$this->Driver_mdl->Driver_Availability($driver_id);

      $data['order_list']=$this->Driver_mdl->get_all_Pending_Faulty();
      $data['driver_data']=$this->Driver_mdl->get_driver_data_by_driver($driver_id);


      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_pending_faulty');
    }
  }
  public function Load_Driver_My_Faulty()
  { 
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];

      $data['order_list']=$this->Driver_mdl->get_all_My_Faulty($driver_id);
      $data['driver_data']=$this->Driver_mdl->get_driver_data_by_driver($driver_id);

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_myfaulty');
    }
  }
  public function Load_Driver_Completed_Faulty()
  { 
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];

      $data['order_list']=$this->Driver_mdl->get_My_Completed_Faulty($driver_id);
      $data['driver_data']=$this->Driver_mdl->get_driver_data_by_driver($driver_id);

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_completed_myfaulty');
    }
  }
  public function Load_Driver_Pending_Pickup_View()
  { 
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];
      $data['driver_available']=$this->Driver_mdl->Driver_Availability($driver_id);

      $data['All_Pending_Pickup']=$this->Driver_mdl->get_all_Pending_Pickup();
      $data['driver_data']=$this->Driver_mdl->get_driver_data_by_driver($driver_id);

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_pending_pickup');
    }
  }
  //---End-----Load_Driver_User_Order_List-----------------------------------
  
  public function Driver_My_PickUP_View()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];

      $data['order_list']=$this->Driver_mdl->get_MyPickup_order_By_Driver($driver_id);
      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_mypickup');
    }
  }

  
  public function Driver_User_MyPickup_Order_View()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");

      $driver_id=$_SESSION['drivers']['driver_id'];
      
      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Driver_mdl->get_order_item($order_id);
      $data['main_order'] = $this->Driver_mdl->get_main_order($order_id);
      $data['date_format']=$this->Driver_mdl->get_date_format();
      
      //------Start----for barcode---------------------------------------------------
      $get_PII=array();
      foreach ($data['order_item'] as $key_11 => $oi_11) 
      {
        if($oi_11['product_item_id']!="")
        {
          foreach(json_decode($oi_11['product_item_id']) as $key_12 => $oi_12) 
          {
            $get_PII[]=$oi_12;
          }
        }
      }
      $data['data_prd_avail'] = $this->Order_mdl->get_prd_avail_barcode($get_PII);
      //------End----for barcode----------------------------------------------------------

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_mypickup_view');
    }
  }
  public function Pickup_Unaccept_by_Driver_Cntrl()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      $order_id=$this->input->post('order_id');
      $driver_id=$_SESSION['drivers']['driver_id'];

      $order_status=array("order_pickup_accept_datetime" => null,
                          "order_status"=>'Pickup',
                          "pickup_driver_id"=>null);
      $this->Driver_mdl->get_Pickup_Accept_by_Driver_Mdl($order_id,$order_status);
      //call the notification 
      $driver_name=$this->Driver_mdl->getdrivername($driver_id);
     
      $hosipital_id=$this->Driver_mdl->gethospitalid($order_id);
      $ward_id=$this->Driver_mdl->getwardid($order_id);
      $hospital_name=$this->Driver_mdl->gethospitalname($hosipital_id);
      $ward_name=$this->Driver_mdl->gethospitalwardname($ward_id);
      $ward_user_id=$this->Driver_mdl->getwarduserid($order_id);


      $description='Order #'.$order_id.' <span class="label label-info" style="display: inline-block;">Pickup Unaccepted</span> <br> <span style="display: inline-block;" class="purple">'.$driver_name.' </span> : '.$hospital_name.' ('.$ward_name.')';

      $link=$order_id.','.$hosipital_id.','.$ward_id;  
      $data['order_detail']=$this->Driver_mdl->getorderdetail($order_id);
      create_notification($order_id,$driver_id,'D',$data['order_detail'][0]['hospital_id'],$ward_id.','.$ward_user_id,$description,$link); 
    }  

  }
  public function Pickup_Accept_by_Driver_Cntrl()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      $order_id=$this->input->post('order_id');
      $driver_id=$_SESSION['drivers']['driver_id'];

      $order_status=array("order_pickup_accept_datetime" => Date('Y-m-d H:i:s'),
                          "order_status"=>'OnPickup',
                          "pickup_driver_id"=>$driver_id);
      $this->Driver_mdl->get_Pickup_Accept_by_Driver_Mdl($order_id,$order_status);
      //call the notification 
      $driver_name=$this->Driver_mdl->getdrivername($driver_id);
     
      $hosipital_id=$this->Driver_mdl->gethospitalid($order_id);
      $ward_id=$this->Driver_mdl->getwardid($order_id);
      $hospital_name=$this->Driver_mdl->gethospitalname($hosipital_id);
      $ward_name=$this->Driver_mdl->gethospitalwardname($ward_id);
      $ward_user_id=$this->Driver_mdl->getwarduserid($order_id);


      $description='Order #'.$order_id.' <span class="label label-info" style="display: inline-block;">Pickup Accepted</span> <br> <span style="display: inline-block;" class="purple">'.$driver_name.' </span> : '.$hospital_name.' ('.$ward_name.')';

      $link=$order_id.','.$hosipital_id.','.$ward_id;  
      $data['order_detail']=$this->Driver_mdl->getorderdetail($order_id);
      create_notification($order_id,$driver_id,'D',$data['order_detail'][0]['hospital_id'],$ward_id.','.$ward_user_id,$description,$link); 

    }
  }
  public function Driver_User_Pickup_Order()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";

      $driver_id=$_SESSION['drivers']['driver_id'];
      $data['driver_available']=$this->Driver_mdl->Driver_Availability($driver_id);

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']) || $data['driver_available']==0)
      redirect(site_url('driver_user/mypickup'));
    
      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
      $data['main_order']=$this->Driver_mdl->get_main_order($order_id);
      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      
      if($data['main_order'][0]['id'])
      {
        $data['driver_product_data']=$this->Driver_mdl->get_order_product_for_Pickup_Order($order_id);
      }

      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);

      $data['order_item'] = $this->Driver_mdl->get_order_item_for_pickup_order($order_id);
      $data['order_item_unique'] = $this->Driver_mdl->get_order_item_unique_for_pickup_order($order_id);

      $data['date_format']=$this->Driver_mdl->get_date_format();

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);

      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_pickup_order');
    }
  }
  public function order_product_for_Pickup_Order()
  {
    $order_product=$this->input->post('order_product');
    $order_id=$this->input->post('order_id');

    $data['product_data']=$this->Driver_mdl->get_order_product_for_Pickup_Order($order_product,$order_id);
    echo json_encode($data['product_data']);
  }
  public function Pickup_Order_Completed_By_Driver_Cntrl()
  {
    $hospital_id=$this->input->post('hospital_id');
    $warehouse_id=$this->input->post('warehouse_id');

    $driver_id=$_SESSION['drivers']['driver_id'];

    $my_order_id = $this->input->post('ajx_order_id');
    $my_product_id = $this->input->post('ajx_product_id');
    $my_json_data = $this->input->post('json_ajx_final');

    //---Start--------Order Table Updation-----------------------------------------
    $update_Order_data=array( "order_status"  => "Completed",
                              "order_pickup_datetime"  => Date('Y-m-d H:i:s'),
                            );
    //---End--------Order Table Updation-----------------------------------------
    //---Start--------Product_Item Table Updation--------------------------------
    $update_products_item_data=array( "warehouse_id"  => $warehouse_id,
                                      "product_item_status"  => "Available");
    //---End--------Product_Item Table Updation----------------------------------

    //---Start-----delivery_pickup_log----Table---Updation-----------------------
    $Produt_Item_ID_Array=array();

    $Produt_Item_ID_Array = json_decode($my_json_data);

    $data_DPL=array();


    foreach ($Produt_Item_ID_Array as $key => $value) 
    {
       $data_DPL[$key]['merchant_id']=1;
       $data_DPL[$key]['order_id']=$my_order_id;
       $data_DPL[$key]['product_id']=$my_product_id;
       $data_DPL[$key]['product_item_id']=$value;
       $data_DPL[$key]['driver_id']=$driver_id;
       $data_DPL[$key]['order_pickup_delivery_datetime']=Date('Y-m-d H:i:s');
       $data_DPL[$key]['warehouse_id']=$warehouse_id;
       $data_DPL[$key]['hospital_id']=$hospital_id;
       $data_DPL[$key]['order_type']='Pickup';
       $data_DPL[$key]['user_id']=$this->session->userdata('id');
       $data_DPL[$key]['ip_address']=$this->input->ip_address();
    }
    //---End-----delivery_pickup_log----Table---Updation--------------------------
    

    $this->Driver_mdl->Pickup_Order_Completed_By_Driver_Mdl($my_order_id,$update_Order_data,$Produt_Item_ID_Array,$update_products_item_data,$data_DPL,$driver_id);
     
    $driver_name=$this->Driver_mdl->getdrivername($driver_id);

    $hosipital_id=$this->Driver_mdl->gethospitalid($my_order_id);
    $ward_id=$this->Driver_mdl->getwardid($my_order_id);
    
    $hospital_name=$this->Driver_mdl->gethospitalname($hosipital_id);
    $ward_name=$this->Driver_mdl->gethospitalwardname($ward_id);
    $link=$my_order_id.','.$hosipital_id.','.$ward_id;  
    $ward_user_id=$this->Driver_mdl->getwarduserid($order_id);
    $description='Order #'.$my_order_id.' <span class="label label-coral" style="display: inline-block;">Pickup Completed</span> <br> <span style="display: inline-block;" class="coral"> '.$driver_name.' </span> : '.$hospital_name.' ('.$ward_name.')';  
    $data['order_detail']=$this->Driver_mdl->getorderdetail($my_order_id);
    create_notification($my_order_id,$driver_id,'D',$data['order_detail'][0]['hospital_id'],$ward_id.','.$ward_user_id,$description,$link); 

  }
  public function Load_Driver_Completed_Pickup_Cntrl()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];

      $data['order_list']=$this->Driver_mdl->get_Completed_Pickup_by_driver($driver_id);
      $data['driver_data']=$this->Driver_mdl->get_driver_data_by_driver($driver_id);

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_completed_pickup');
    }
  }
  public function Load_Driver_Completed_Delivery_Cntrl()
  { 
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];

      $data['order_list']=$this->Driver_mdl->get_Completed_Delivery_by_driver($driver_id);
      $data['driver_data']=$this->Driver_mdl->get_driver_data_by_driver($driver_id);

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_completed_delivery');
    }
  }

  public function get_Available_Product_Cntrl()
  {
    $barcode=$this->input->post('product_id');
    $data['barcode_product_data']=$this->Driver_mdl->get_Available_Product_Mdl($barcode);
    if($data['barcode_product_data'])
    {
        echo json_encode($data['barcode_product_data']);  
    }
    else
    {
        $data['barcode_product_data'][0]['product_item_status']='0'; 
        echo json_encode($data['barcode_product_data']);
    } 
      
  }

  //driver Location Display In Google Map By Jay
  public function driver_location()
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
    $location['order_data_all_count']=get_order_data_all_count();
    $location['order_pending_data']=get_order_pending_data();
    $location['order_onroute_data']=get_order_onroute_data();
    $location['order_onrent_data']=get_order_onrent_data();
    $location['order_fault_data']=get_order_fault_data();
    $location['order_on_fault_data']=get_order_on_fault_data();
    $location['order_pickup_data']=get_order_pickup_data();
    $location['order_onpickup_data']=get_order_onpickup_data();
    $location['order_draft_data']=get_order_draft_data();
    $location['order_completed_data']=get_order_completed_data();
     
    $location['notification']=admin_notification($this->session->userdata('id'),'A');
    $location['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
    $this->load->view('layout/admin_header',$location);
    $this->load->view('layout/admin_sidebar');
    $this->load->view('driver/driver_location',$location);
  }
  }
   public function driver_location_tracking()
  { 
    $google_api_key=GOOGLE_API_KEY();
    $id=$this->input->post('id');
    $lat=$this->input->post('lat');
    $lng=$this->input->post('lng');

    $data['select_driver_data']=$this->Driver_mdl->get_driver_data_id($id);
    
    $location=array();

    foreach ($data['select_driver_data'] as $key => $value) 
    {
           $geocode= @file_get_contents('https://maps.google.com/maps/api/geocode/json?key='.$google_api_key.'&latlng='.trim($lat).','.trim($lng).'&sensor=false');
           $output=json_decode($geocode);
           $status = $output->status;
           if($status=="OK")
           {
             $location['location'][$key]['address']=$output->results[0]->formatted_address;
             $location['location'][$key]['driver_name']=$value['name'];
             $location['location'][$key]['photo']=$value['photo'];
             $location['location'][$key]['lat']=$value['driver_current_lat'];
             $location['location'][$key]['lng']=$value['driver_current_lng'];
             $location_address=$location['location'][$key]['address'];
           }
    }
    if(isset($location_address))
    {
       $this->Driver_mdl->update_lat_lng($id,$lat,$lng,$location_address);

       echo json_encode($location['location']);
    }
}
 

 
  //Images Methods For Crop And Save In THe Database 
   public function change_pic()
   {
    $post = isset($_POST) ? $_POST: array();
    switch($post['action']) 
    {
      case 'save' :
      $this->saveProfilePicTmp();
      break;
      default:
      $this->changeProfilePic();
    }
   }
   function changeProfilePic() 
   {
      $post = isset($_POST) ? $_POST: array();
      $max_width = "500"; 
      $userId = isset($post['hdn-profile-id']) ? intval($post['hdn-profile-id']) : 0;
      $path = 'uploads/driver_pic';
      $path1 = '../uploads/driver_pic';
      $valid_formats = array("jpg");
      if(isset($_FILES['profile-pic']['name']))
      {
        $name = $_FILES['profile-pic']['name'];
        $size = $_FILES['profile-pic']['size'];
      if(strlen($name)) 
      {
         list($txt, $ext) = explode(".", $name);
        if(in_array($ext,$valid_formats)) 
        {
          if($size<(1024*1024)) 
          { 
            $rand=rand(0,109090);
            $actual_image_name = 'driver'.'_'.$_POST['id'].'.'.$ext;
            $filePath = $path .'/'.$actual_image_name;
            $filePath1 = $path1 .'/'.$actual_image_name;
            $tmp = $_FILES['profile-pic']['tmp_name'];
             if (file_exists($filePath)) 
             {
              unlink($filePath);
              
            }
            if(move_uploaded_file($tmp, $filePath)) 
            {
              $width = $this->getWidth($filePath);
              $height = $this->getHeight($filePath);
              //Scale the image if it is greater than the width set above
              if ($width > $max_width)
              {
                $scale = $max_width/$width;
                $uploaded = $this->resizeImage($filePath,$width,$height,$scale, $ext);
              } 
              else 
              {
                $scale = 1;
                $uploaded = $this->resizeImage($filePath,$width,$height,$scale, $ext);
              }         
              echo "<img id='photo' file-name='".$actual_image_name."' class='' src='".$filePath1.'?'.time()."' class='preview'/>";
            }
            else
            echo "failed";
          }
          else
          echo "Image file size max 1 MB"; 
        }
        else
        echo "Invalid file format.."; 
      }
      else
      echo "Please select image..!";
   exit;
}

}
 function saveProfilePicTmp() 
 {
  $post = isset($_POST) ? $_POST: array();
  $userId = isset($post['id']) ? intval($post['id']) : 0;
  $path ='\\../uploads\driver_pic';
  $t_width = 300; // Maximum thumbnail width
  $t_height = 300;    // Maximum thumbnail height 
  
  if(isset($_POST['t']) and $_POST['t'] == "ajax") 
  {
    extract($_POST);    
    $imagePath = 'uploads/driver_pic/'.$_POST['image_name'];
    $ratio = ($t_width/$w1); 
    $nw = ceil($w1 * $ratio);
    $nh = ceil($h1 * $ratio);
    $nimg = imagecreatetruecolor($nw,$nh);
    $im_src = imagecreatefromjpeg($imagePath);
    imagecopyresampled($nimg,$im_src,0,0,$x1,$y1,$nw,$nh,$w1,$h1);
    imagejpeg($nimg,$imagePath,90);   
  }
  echo $imagePath.'?'.time();;
  exit(0);    
}    
/* Function  to resize image */
function resizeImage($image,$width,$height,$scale, $ext) 
{
  $newImageWidth = ceil($width * $scale);
  $newImageHeight = ceil($height * $scale);
  $newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
  ini_set("memory_limit", "1024M");
  switch ($ext) 
  {
    case 'jpg':
    case 'jpeg':
      $source = @imagecreatefromjpeg($image);
    break;
    case 'gif':
      $source = imagecreatefromgif($image);
    break;
    case 'png':
      $source = imagecreatefrompng($image);
    break;
    default:
      $source = false;
    break;
  } 
 
  imagecopyresampled($newImage,$source,0,0,0,0,$newImageWidth,$newImageHeight,$width,$height);
  imagejpeg($newImage,$image,90);
  chmod($image, 0777);
  return $image;
}
/*  Function to get image height. */
function getHeight($image) {
    $sizes = getimagesize($image);
    $height = $sizes[1];
    return $height;
}
/* Function to get image width */
  function getWidth($image) 
  {
    $sizes = getimagesize($image);
    $width = $sizes[0];
    return $width;
  }
  public function Confirmation_Deliver_Order_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $hospital_id=$this->input->post('hospital_id');
    $driver_id=$_SESSION['drivers']['driver_id'];
    print_r($this->Driver_mdl->Confirmation_Deliver_Order_Mdl($order_id,$hospital_id,$driver_id));
  }
  public function view_faulty_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";

      $driver_id=$_SESSION['drivers']['driver_id'];

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']) || !isset($_POST['faulty_id']))
      redirect(site_url('driver_user'));

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
      $faulty_id=$this->input->post("faulty_id");

      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Driver_mdl->get_faulty_order_item($order_id,$faulty_id);
      $data['main_order'] = $this->Driver_mdl->get_faulty_main_order($order_id);
      $data['date_format']=$this->Driver_mdl->get_date_format();

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_pending_faulty_view');
    }
  }
  public function driver_user_view_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";

      $driver_id=$_SESSION['drivers']['driver_id'];

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']) || !isset($_POST['faulty_id']))
      redirect(site_url('driver_user'));

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
      $faulty_id=$this->input->post("faulty_id");

      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
      
      $data['order_item'] = $this->Driver_mdl->get_order_item($order_id);
      $data['main_order'] = $this->Driver_mdl->get_faulty_main_order($order_id);
      $data['date_format']=$this->Driver_mdl->get_date_format();

      //------Start----for barcode---------------------------------------------------
      $get_PII=array();
      foreach ($data['order_item'] as $key_11 => $oi_11) 
      {
        if($oi_11['product_item_id']!="")
        {
          foreach(json_decode($oi_11['product_item_id']) as $key_12 => $oi_12) 
          {
            $get_PII[]=$oi_12;
          }
        }
      }
      $data['data_prd_avail'] = $this->Order_mdl->get_prd_avail_barcode($get_PII);
      //------End----for barcode----------------------------------------------------------
      
      //------Start----for barcode---------------------------------------------------
      $get_PFI=array();
      foreach ($data['order_item'] as $key_21 => $oi_21) 
      {
        if($oi_21['faulty_product_item_id']!="")
        {
          foreach(json_decode($oi_21['faulty_product_item_id']) as $key_22 => $oi_22) 
          {
            $get_PFI[]=$oi_22;
          }
        }
      }
      $data['data_prd_flty'] = $this->Order_mdl->get_prd_avail_barcode($get_PFI);
      //------End----for barcode----------------------------------------------------------



      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_order_view');
    }
  }
  public function driver_user_completed_view_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";

      $driver_id=$_SESSION['drivers']['driver_id'];

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']) || !isset($_POST['faulty_id']))
      redirect(site_url('driver_user'));

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
      $faulty_id=$this->input->post("faulty_id");

      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
      
      $data['order_item'] = $this->Driver_mdl->get_order_item($order_id);
      $data['main_order'] = $this->Driver_mdl->get_faulty_main_order($order_id);
      $data['date_format']=$this->Driver_mdl->get_date_format();

      //------Start----for barcode---------------------------------------------------
      $get_PII=array();
      foreach ($data['order_item'] as $key_11 => $oi_11) 
      {
        if($oi_11['product_item_id']!="")
        {
          foreach(json_decode($oi_11['product_item_id']) as $key_12 => $oi_12) 
          {
            $get_PII[]=$oi_12;
          }
        }
      }
      $data['data_prd_avail'] = $this->Order_mdl->get_prd_avail_barcode($get_PII);
      //------End----for barcode----------------------------------------------------------
      
      //------Start----for barcode---------------------------------------------------
      $get_PFI=array();
      foreach ($data['order_item'] as $key_21 => $oi_21) 
      {
        if($oi_21['faulty_product_item_id']!="")
        {
          foreach(json_decode($oi_21['faulty_product_item_id']) as $key_22 => $oi_22) 
          {
            $get_PFI[]=$oi_22;
          }
        }
      }
      $data['data_prd_flty'] = $this->Order_mdl->get_prd_avail_barcode($get_PFI);
      //------End----for barcode----------------------------------------------------------



      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_order_completed_view');
    }
  }
  public function view_completed_faulty_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";

      $driver_id=$_SESSION['drivers']['driver_id'];

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']) || !isset($_POST['faulty_id']))
      redirect(site_url('driver_user'));

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
      $faulty_id=$this->input->post("faulty_id");

      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Driver_mdl->get_completed_faulty_order_item($order_id,$faulty_id);
      $data['old_product_barcode']=array();
      foreach($data['order_item'] as $key=>$product_replace_item_id)
      {
        $old_product_item_id=$product_replace_item_id['product_replace_item_id'];
        @$old_product_data = $this->Driver_mdl->get_completed_old_product_barcode($old_product_item_id);
        array_push($data['old_product_barcode'],@$old_product_data);
      }
     
 
      $data['main_order'] = $this->Driver_mdl->get_faulty_main_order($order_id);
      $data['date_format']=$this->Driver_mdl->get_date_format();

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');

      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_completed_faulty_view');
    }
  }
  public function check_faulty_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";

      $driver_id=$_SESSION['drivers']['driver_id'];
      $data['driver_available']=$this->Driver_mdl->Driver_Availability($driver_id);
      
      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']) || !isset($_POST['faulty_id']) || $data['driver_available']==0)
      redirect(site_url('driver_user'));
    
      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
      $faulty_id=$this->input->post("faulty_id");

      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
      $data['orderfaulty'] =$faulty_id;
      $data['order_item'] = $this->Driver_mdl->get_faulty_order_item($order_id,$faulty_id);
      $data['main_order'] = $this->Driver_mdl->get_faulty_main_order($order_id);
      $data['date_format']=$this->Driver_mdl->get_date_format();

      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);
      
      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_myfaulty_check');
    }
  }

  public function Faulty_Order_Accept_Driver_Cntrl()
  {
    unset($_SESSION['current_user']);
    $_SESSION["current_user"] = "driver";

    $driver_id=$_SESSION['drivers']['driver_id'];

    $order_id=$this->input->post('order_id');
    $faulty_id=$this->input->post('faulty_id');
    
    $faulty_order_data=array( "driver_id"                => $driver_id,
                              "driver_accepted_datetime" => Date('Y-m-d H:i:s'));
    
    $this->Driver_mdl->Faulty_Order_Accept_Driver_Mdl($order_id,$faulty_id,$faulty_order_data);
  }
  public function Faulty_Product_TestOk_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $faulty_id=$this->input->post('faulty_id');
    $prd_id=$this->input->post('prd_id');
    $prd_itemid=$this->input->post('prd_itemid');
    $driver_remarks=$this->input->post('driver_remarks');

    $this->Driver_mdl->Faulty_Product_TestOk_Mdl($order_id,$faulty_id,$prd_id,$prd_itemid,$driver_remarks);
  }
  public function Faulty_Product_Replace_Now_Cntrl()
  {
    $driver_id=$_SESSION['drivers']['driver_id'];

    $order_id=$this->input->post('order_id');
    $faulty_id=$this->input->post('faulty_id');
    $prd_id=$this->input->post('prd_id');
    $old_prd_itemid=$this->input->post('old_prd_itemid');

    $new_item_barcode=$this->input->post('new_item_barcode');
    $new_item_remarks=$this->input->post('new_item_remarks');

    $data=$this->Driver_mdl->Faulty_Product_Replace_Now_Mdl($order_id,$faulty_id,$prd_id,$old_prd_itemid,$new_item_barcode,$new_item_remarks,$driver_id);
    
    echo json_encode($data);  
  }
  public function save_deleiver_order()
  {
    $order_id=$_POST['order_id'];
    $deliver_taken_person_name=$_POST['person_taking_delivery_name'];
    $deliver_taken_person_contact_no=$_POST['person_taking_delivery_contact_number'];
    $result = array();

    $imagedata = base64_decode($_POST['img_data']);
    $filename = md5(date("dmYhisA"));
    
    //Location to where you want to created sign image
    $file_name = 'uploads/signature/'.$filename.'.png';
    file_put_contents($file_name,$imagedata);

    $imagedata1 = base64_decode($_POST['img_data1']);
    $filename1 = rand(0,100).md5(date("dmYhisA"));
    
    //Location to where you want to created sign image
    $file_name1 = 'uploads/signature/'.$filename1.'.png';
    file_put_contents($file_name1,$imagedata1);
    
    
    $data_order_update=array('deliver_taken_person_name'=>$deliver_taken_person_name,
                             'deliver_taken_person_contact_no'=>$deliver_taken_person_contact_no,
                             'deliver_taken_person_signature'=>$file_name,
                             'deliver_driver_signature'=>$file_name1);

    $this->Driver_mdl->Order_Update($order_id,$data_order_update);
    
    //fetch the data for making pdf of order record
    $data['order_detail']=$this->Driver_mdl->fetch_order_details($order_id); 
   
    foreach ($data['order_detail'] as $key => $v1) 
    {
      foreach ($v1['order_item'] as $k1 => $v7) 
      {
        foreach(json_decode($v7['product_item_id']) as $k2 => $v123) 
        {      
          $fetch_barcode=$this->Invoice_mdl->order_barcode($v123);   
          
          if($k2==0)
          {
            $str=isset($fetch_barcode)?$fetch_barcode:'';  
          }
          else 
          {
            $str .=',';
            $str .=isset($fetch_barcode)?$fetch_barcode:'';
          } 
        }
        $data['order_detail'][$key]['order_item'][$k1]['product_barcode']  =$str;
      }
    }


    //pdf generate 
    $header ='
	
	<table width="100%" border="0">
  <tr>
    <td style="width:20%"><img  src="'.base_url('asset/img/pdf_logo.png').'" style="height:70px"> </td>
    <td style="text-align:right"> <h1>JB Medical Equipment PTY LTD</h1></td>
  </tr>
</table>'; 
                      
            $html   = $this->load->view('pdf/agreement_report',$data,true);
            $params = array("","A4",0,"",5,5,30,20,5,5,10);
           
            $this->load->library('m_pdf',$params);
            $this->m_pdf->pdf->useSubstitutions = false; 
            $this->m_pdf->pdf->SetHTMLHeader($header);

            $this->m_pdf->pdf->WriteHTML($html);
            $this->m_pdf->pdf->SetWatermarkImage(base_url('asset/img/pdf_watermark.png'));
            $this->m_pdf->pdf->showWatermarkImage =true;
            $rand_name=randomstring(15);
             
            $pdf_path='pdffiles/'.$rand_name.'_'.$order_id.'_agreement.pdf';
           
    //update pdf path 

            $data_update=array('driver_agreement_pdf_file'=>$pdf_path,
                             

                              );
            $this->Driver_mdl->Order_Update($order_id,$data_update);



            $this->m_pdf->pdf->Output($pdf_path,'F'); 
            $data['order_detail']=$this->Driver_mdl->getorderdetail($order_id); 
            $driver_id=$_SESSION['drivers']['driver_id'];

            $driver_name=$this->Driver_mdl->getdrivername($driver_id);
           
            
            $hosipital_id=$this->Driver_mdl->gethospitalid($order_id);
            $ward_id=$this->Driver_mdl->getwardid($order_id);
            $link=$order_id.','.$hosipital_id.','.$ward_id;  

            $hospital_name=$this->Driver_mdl->gethospitalname($hosipital_id);
            $ward_name=$this->Driver_mdl->gethospitalwardname($ward_id);
            $ward_user_id=$this->Driver_mdl->getwarduserid($order_id);
            $description='Order #'.$order_id.' <span class="label label-success" style="display: inline-block;">Delivered</span> <br> <span style="display: inline-block;" class="green"> '.$driver_name.'</span> : '.$hospital_name.' ('.$ward_name.')';

            create_notification($order_id,$driver_id,'D',$data['order_detail'][0]['hospital_id'],$ward_id.','.$ward_user_id,$description,$link); 
           
        
        $pdf_path1=base_url().$pdf_path;
       print_r($pdf_path1);

  }
  //view order from the notification
  public function vieworder()
  {
    
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $order_id=$this->uri->segment(3);
      //fetch the hospital id and 

      $hospital_id=$this->Driver_mdl->gethospitalid($order_id);
      $ward_id=$this->Driver_mdl->getwardid($order_id);

      $driver_id=$_SESSION['drivers']['driver_id'];
     
      $data['hospital_id'] = $this->Driver_mdl->view_hospital_data();
      $data['ward_data'] = $this->Driver_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Driver_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Driver_mdl->get_order_item($order_id);
      $data['main_order'] = $this->Driver_mdl->get_main_order($order_id);
      $data['date_format']=$this->Driver_mdl->get_date_format();
      
      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/driver_user_pending_order_view');
    }
  }
  public function all_admin_notification()
  {
    if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
    {
      redirect('driver_user');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      
      $driver_id=$_SESSION['drivers']['driver_id'];
     
      $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
      $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
      $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
      $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
      $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
      $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
      $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
      $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
      $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

      $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
      $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
      $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
      $this->load->view('layout/driver_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('driver/all_admin_notification');
  } 
}
public function all_driver_notification()
{
  if($_SESSION['drivers']['driver_name']=="" && $_SESSION['drivers']['driver_email']=="")
  {
    redirect('driver_user');
  }
  else
  {
    unset($_SESSION['current_user']);
    $_SESSION["current_user"] = "driver";
    
    $driver_id=$_SESSION['drivers']['driver_id'];
   
    $data['driver_pending_order_all']=driver_wise_order_pending_count($driver_id);
    $data['driver_onroute_order_count']=driver_wise_order_onroute_count($driver_id);
    $data['driver_completed_delivery_count']=driver_wise_completed_delivery_count($driver_id);
    $data['driver_pending_pickup_all']=driver_wise_pending_pickup_count($driver_id);
    $data['driver_my_pickup_count']=driver_wise_my_pickup_count($driver_id);
    $data['driver_completed_pickup_count']=driver_wise_completed_pickup_count($driver_id);
    $data['driver_faulty_order_all']=driver_wise_faulty_pending_all($driver_id);
    $data['driver_my_faulty_count']=driver_wise_my_faulty($driver_id);
    $data['driver_faulty_completed_count']=driver_wise_completed_faulty($driver_id);

    $data['driver_img']=$this->Driver_mdl->driver_img($driver_id);
    $data['notification']=driver_user_hospital_notification($_SESSION['drivers']['driver_id'],'D');
    $data['admin_driver_notification']=driver_user_notification($_SESSION['drivers']['driver_id'],'D');
    $this->load->view('layout/driver_header',$data);
    $this->load->view('layout/admin_sidebar');
    $this->load->view('driver/all_driver_notification');
} 
}

public function load_more_hospital_notification()
{ 
   $driver_id=$_SESSION['drivers']['driver_id'];
   $data['load_notification']=load_more_hospital_notification($driver_id,'D',$_POST['id']);
        $final_count;
       foreach ($data['load_notification'] as $key => $value) 
       { 
         
         $start_date = new DateTime($value['date']);
         $date=date('Y-m-d H:i:s');
         $since_start = $start_date->diff(new DateTime($date));
                                     
         $last_id=$value['id'];
         $final_count=isset($value['cnt'])?$value['cnt']:'0'; 
           if($value['is_read']==0)
              { ?>
      
        <div class="alert alert-success alert-dismissible fade in notification" role="alert" id="change_<?php echo $value['id'] ?>">
          
            <a href="#" data-toggle="modal" class="mess-item" onclick="click_notification(<?php echo $value['id'] ?>,'<?php echo $value['link']?>')" >
		  <?php echo $value['description'] ?> <br>
         <span class=" text-has-action" data-toggle="tooltip" data-title="<?php echo $value['date'] ?>" data-original-title="" title="">
          
          <?php  
                                                
             echo  $this->fetchdataview->time_ago($value['date']);
                                        ?>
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
        <span class=" text-has-action" data-toggle="tooltip" data-title="<?php echo $value['date'] ?>" data-original-title="" title="">
          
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
           <div class="show_more_main" id="show_more_main<?php echo $last_id; ?>">
             <span id="<?php echo $last_id; ?>" class="show_more" title="Load more posts">Show more</span>
             <span class="loding" style="display: none;"><span class="loding_txt">Loading...</span></span>
          </div>
    <?php } 

}

public function load_more_driver_user_notification()
  {
    $driver_id=$_SESSION['drivers']['driver_id'];
    $data['load_notification']=load_more_driver_user_notification($driver_id,'D',$_POST['id']);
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

  public function driver_start_job()
  { 
     $driver_id=$_POST['driver_id'];
     //insert the data in driver available
     $driver_data_available=array(
                                  'merchant_id'=>1,
                                  'driver_id'=>$driver_id,
                                  'job_start_datetime'=>date('Y-m-d H:i:s'),  
                                  'ip_address'=>$this->input->ip_address() 

                                 ); 
    $last_id=$this->Driver_mdl->insert_driver_available_log($driver_data_available);
    $driver_update=array('driver_availble'=>1);
    unset($_SESSION['drivers']['driver_available_log_id']);
    unset($_SESSION['drivers']['driver_available']);
   
    $_SESSION['drivers']['driver_available_log_id']=$last_id;
    $_SESSION['drivers']['driver_available']=1; 
    $this->Driver_mdl->edit_driver($driver_id,$driver_update); 

  }
  public function driver_end_job()
  {
     $driver_id=$_POST['driver_id'];
     //insert the data in driver available
     $driver_log_id=$_POST['driver_log_id'];
     if(isset($driver_log_id)!='')
     { 
       $driver_data_available=array(
                                    
                                    
                                    'job_end_datetime'=>date('Y-m-d H:i:s'),  
                                    

                                   ); 
      $this->Driver_mdl->update_driver_available_log($driver_log_id,$driver_data_available);
     }
     else 
     {
      //fetch the driver log id from driver id'
      $driver_l_id= $this->Driver_mdl->fetch_driver_log_id($driver_id);
      $driver_data_available=array(
                                    
                                    
                                    'job_end_datetime'=>date('Y-m-d H:i:s'),  
                                    

                                   ); 
      $this->Driver_mdl->update_driver_available_log($driver_l_id,$driver_data_available);
     } 

    $driver_update=array('driver_availble'=>0);
    $this->Driver_mdl->edit_driver($driver_id,$driver_update); 
    unset($_SESSION['drivers']['driver_available_log_id']);
    unset($_SESSION['drivers']['driver_available']);

  }
  public function driver_modal_warehouses_view($id = NULL)
  {

    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['driver_row'] = $this->Driver_mdl->view_driver_data_by_id($id);
      $data['warehouse_data'] = $this->Driver_mdl->warehouse_data();
      $data['date_format']=$this->Driver_mdl->get_date_format();

      $this->load->view('driver/driver_modal_warehouses',$data);
    }
  } 
  public function driver_modal_view($id = NULL)
  {

    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['driver_location'] = $this->Order_mdl->get_driver_data_id($id);

      $this->load->view('driver/driver_modal',$data);
    }
  } 

  

  public function driver_forgot_password()
  {
    $driver_email=$this->input->post("driver_email");

    $search_driver_email = $this->Driver_mdl->forgot_password_driver_email($driver_email);

    if(!$search_driver_email=="")
    {
      $this->Driver_mdl->driver_email_send_password($search_driver_email);
    }
    else
    {
      $search_driver_email=1;
      echo json_encode($search_driver_email);
    }
  }
  public function app_pdf_create()
  {
      $json = file_get_contents('php://input');
      $obj = json_decode($json,true);
      $order_id=$obj['order_id'];
      $data['order_detail']=$this->Driver_mdl->fetch_order_details($order_id); 
   
    foreach ($data['order_detail'] as $key => $v1) 
    {
      foreach ($v1['order_item'] as $k1 => $v7) 
      {
        foreach(json_decode($v7['product_item_id']) as $k2 => $v123) 
        {      
          $fetch_barcode=$this->Invoice_mdl->order_barcode($v123);   
          
          if($k2==0)
          {
            $str=isset($fetch_barcode)?$fetch_barcode:'';  
          }
          else 
          {
            $str .=',';
            $str .=isset($fetch_barcode)?$fetch_barcode:'';
          } 
        }
        $data['order_detail'][$key]['order_item'][$k1]['product_barcode']  =$str;
      }
    }


    //pdf generate 
    $header ='
	
	<table width="100%" border="0">
  <tr>
    <td style="width:20%"><img  src="'.base_url('asset/img/pdf_logo.png').'" style="height:70px"> </td>
    <td style="text-align:right"> <h1>JB Medical Equipment PTY LTD</h1></td>
  </tr>
</table>'; 
                      

         
            $html   = $this->load->view('pdf/agreement_report',$data,true);
            $params = array("","A4",0,"",5,5,30,20,5,5,10);
            $this->load->library('m_pdf',$params);
            //$mpdf=new M_pdf($params); 
            $this->m_pdf->pdf->useSubstitutions = false; 
            $this->m_pdf->pdf->SetHTMLHeader($header);

            $this->m_pdf->pdf->WriteHTML($html);
             $this->m_pdf->pdf->SetWatermarkImage(base_url('asset/img/pdf_watermark.png'));
            $this->m_pdf->pdf->showWatermarkImage =true;
            $rand_name=randomstring(15);
            $pdf_path='pdffiles/'.$rand_name.'_'.$order_id.'_agreement.pdf';
            //update pdf path 

            $data_update=array('driver_agreement_pdf_file'=>$pdf_path,
                             

                              );
            $this->Driver_mdl->Order_Update($order_id,$data_update);



            $this->m_pdf->pdf->Output($pdf_path,'F'); 
          echo  json_encode("done");
  }      
   public function driveruser_order_transfer_modal_cntrl($str=NULL)
  {
   if(isset($_SESSION['drivers']['driver_name'])=="" && isset($_SESSION['drivers']['driver_email'])=="")
    { 
      $this->load->view('driver/driver_login');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "driver";
      $str=explode("_",$str);
      $hospital_id=$str[1];
      $order_id=$str[0];
      $Ward_id=$str[2];
      $data['ward_data']=$this->Admin_mdl->get_ward_para_data($hospital_id);
      $data['order_row']=$this->Warduser_mdl->get_all_order_By_Id($Ward_id,$hospital_id,$order_id);
      $data['hospital_id']=$hospital_id;
      $data['Ward_id']=$Ward_id;
      $data['order_id']=$order_id;
     // print_r($hospital_id);
      $this->load->view('driver/driveruser_order_transfer_modal',$data);


     /* $ids=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($ids);*/
    }  
  }
  public function onchange_driver_user_fetch_bed() 
  {
    $order_id=$this->input->post('order_id');
    $hospital_id=$this->input->post('hospital_id');
    $ward_id=$this->input->post('ward_id');


    if(isset($order_id))
    {
      $data['ward_bed_list']=$this->Driver_mdl->fetch_bed($order_id,$hospital_id,$ward_id);
      echo json_encode($data['ward_bed_list']);
    }   
  }       
  
}
?>