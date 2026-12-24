<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warduser_cntrl extends CI_Controller 
{
  public function __construct()
  {
    parent::__construct();
    $this->load->helper('data_load');
    $this->load->helper('Notification');
    $this->load->model('Hospital_mdl');
    $this->load->model('Warduser_mdl');
    $this->load->model('Order_mdl');
    $this->load->model('Driver_mdl');
    $this->load->helper('firebase_notification');
    $this->load->model('Notification_mdl');
    $this->load->model('Invoice_mdl');

    $this->load->database();
  }

  public function Load_Ward_User_Index()
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      $data['Ward_User_Record'] = $this->Warduser_mdl->Get_Ward_User_Record();
      $data['Hospital_Record'] = $this->Warduser_mdl->Get_Hospital_Record();
      $data['date_format']=$this->Warduser_mdl->get_date_format();
      $data['WardUser_Validate']=$this->Warduser_mdl->Get_Ward_User_Validate();
      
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

      $this->load->view('warduser/warduser_index',$data);
    }
  }
  public function Load_Ward_User_List()
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      $data['Ward_User_Record'] = $this->Warduser_mdl->Get_Ward_User_Record();
      $data['Hospital_Record'] = $this->Warduser_mdl->Get_Hospital_Record();
      $data['date_format']=$this->Warduser_mdl->get_date_format();
      $data['WardUser_Validate']=$this->Warduser_mdl->Get_Ward_User_Validate();
      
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

      $this->load->view('warduser/warduser_list',$data);
    }
  }
  public function onchange_hospital_dd() 
  {
    $hosp_id = $this->input->post('hosp_val');
    
    if(isset($hosp_id))
    {
      $data['watd_list']=$this->Warduser_mdl->Get_Hospital_Wards($hosp_id);
      echo json_encode($data['watd_list']);
    }   
  }
  //start
  public function Insert_Ward_User_Cntrl() 
  {
    $chk_email= $this->input->post('user_email');
    $chk_email_in= $this->Warduser_mdl->select_email_from($chk_email);

    $chk_email_data= $this->Warduser_mdl->select_email_data($chk_email);

    if(!$chk_email_in=="")
    { 
      $chk_email_in=1;
      echo json_encode($chk_email_in);
    }
    else if(!$chk_email_data=="")
    { 
      $chk_email_in=1;
      echo json_encode($chk_email_in);
    }
    else
    {
      $password = $this->encrypt->encode($this->input->post('password_show'));
      if($this->input->post('user_dob')=="Invalid date")
      {
          $array_data=array(
              "hospital_id"       => $this->input->post('hospital_id'),
              "ward_id"           => $this->input->post('ward_id'),
              "firstname"         => $this->input->post('user_first_name'),
              "lastname"          => $this->input->post('user_last_name'),
              "address"           => $this->input->post('user_address'),
              "contact"           => $this->input->post('user_contact'),
              "email"             => $this->input->post('user_email'),
              "password"          => $password,
              "remarks"           => $this->input->post('user_remarks'),
              "status"            => $this->input->post('a_status'),
              "roles_json"        => $this->input->post('json_menu_final'),
              "json_action"       => $this->input->post('json_action_ary'),
              "date_created"      => Date('Y-m-d H:i:s'),
              "date_modified"     => Date('Y-m-d H:i:s'),
              "user_id"           => $this->session->userdata('id'),
              "merchant_id"       => 1,
              "ip_address"        => $this->input->ip_address());
      }
      else 
      {
           $array_data=array(
              "hospital_id"       => $this->input->post('hospital_id'),
              "ward_id"           => $this->input->post('ward_id'),
              "firstname"         => $this->input->post('user_first_name'),
              "lastname"          => $this->input->post('user_last_name'),
              "address"           => $this->input->post('user_address'),
              "dob"               => $this->input->post('user_dob'),
              "contact"           => $this->input->post('user_contact'),
              "email"             => $this->input->post('user_email'),
              "password"          => $password,
              "remarks"           => $this->input->post('user_remarks'),
              "status"            => $this->input->post('a_status'),
              "roles_json"        => $this->input->post('json_menu_final'),
              "json_action"       => $this->input->post('json_action_ary'),
              "date_created"      => Date('Y-m-d H:i:s'),
              "date_modified"     => Date('Y-m-d H:i:s'),
              "user_id"           => $this->session->userdata('id'),
              "merchant_id"       => 1,
              "ip_address"        => $this->input->ip_address());
      }
     

      $email_unique_main=$this->input->post('user_email');
      
      $this->Warduser_mdl->Insert_Ward_User_Mdl($array_data,$email_unique_main);
    }
  }
  //Delete Ward_User_Table
  public function Delete_Ward_User_Cntrl()
  {
    $delete_id=$this->input->post('id');
    $this->Warduser_mdl->Delete_Ward_User_Mdl($delete_id);
  }
  //Status Update Hospital_Ward
  public function Status_Update_Ward_User_Cntrl()
  {
    if($this->input->post('status_field')==1)
      {
         $status1=0;
      }
      else
      {
         $status1=1;
      }
      
      $id=$this->input->post('id');
      
      $data=array("status"=> $status1);
      
      $this->Warduser_mdl->Status_Update_Ward_User_Mdl($id,$data);
  }
  public function Load_Ward_User_Update()
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
        redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      if(!isset($_POST['id']))
      redirect(site_url('warduser/index'));
    
      $id=$this->input->post('id');
      $hospital_id=$this->input->post('hospital_id');
      
      $data['Ward_User_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Update($id);
      
      $data['Hospital_Record'] = $this->Warduser_mdl->Get_Hospital_Record_Update();
      $data['Ward_Record'] = $this->Warduser_mdl->Get_Wards_Record_Update($hospital_id);
      $data['date_format']=$this->Warduser_mdl->get_date_format();
      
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

      $this->load->view('warduser/warduser_update',$data);
    }
  }
  public function onchange_hospital_dd_edit() 
  {
    $hosp_id=$this->input->post('hosp_val');

    if(isset($hosp_id))
    {
      $data['ward_list']=$this->Warduser_mdl->Get_Hospital_Wards_Update($hosp_id);
      echo json_encode($data['ward_list']);
    }   
  }
  public function Update_Ward_User_Cntrl() 
  {
    $id = $this->input->post('myid');
    
    $is_scalable_value = $this->input->post('is_scalable_value');

    if($is_scalable_value==1)
    {
      $password = $this->encrypt->encode($this->input->post('new_password'));
       if($this->input->post('user_dob')=="Invalid date")
       {
        $array_Ward_User=array("hospital_id"  => $this->input->post('hospital_id'),
                            "ward_id"       => $this->input->post('ward_id'),
                            "firstname"     => $this->input->post('user_first_name'),
                            "lastname"      => $this->input->post('user_last_name'),
                            "address"       => $this->input->post('user_address'),
                            "contact"       => $this->input->post('user_contact'),
                            "password"      => $password,
                            "remarks"       => $this->input->post('user_remarks'),
                            "status"        => $this->input->post('status_value'),
                            "roles_json"    => $this->input->post('json_menu_final'),
                            "json_action"   => $this->input->post('json_action_ary'),
                            "date_modified" => Date('Y-m-d H:i:s'),
                            "user_id"       => $this->session->userdata('id'),
                            "merchant_id"   => 1,
                            "ip_address"    => $this->input->ip_address());
       }
       else
       {
           $array_Ward_User=array("hospital_id"  => $this->input->post('hospital_id'),
                            "ward_id"       => $this->input->post('ward_id'),
                            "firstname"     => $this->input->post('user_first_name'),
                            "lastname"      => $this->input->post('user_last_name'),
                            "address"       => $this->input->post('user_address'),
                            "dob"           => $this->input->post('user_dob'),
                            "contact"       => $this->input->post('user_contact'),
                            "password"      => $password,
                            "remarks"       => $this->input->post('user_remarks'),
                            "status"        => $this->input->post('status_value'),
                            "roles_json"    => $this->input->post('json_menu_final'),
                            "json_action"   => $this->input->post('json_action_ary'),
                            "date_modified" => Date('Y-m-d H:i:s'),
                            "user_id"       => $this->session->userdata('id'),
                            "merchant_id"   => 1,
                            "ip_address"    => $this->input->ip_address());
       }
      
      $this->Warduser_mdl->Update_Ward_User_Mdl($id,$array_Ward_User);
    }
    else
    {
       if($this->input->post('user_dob')=="Invalid date")
       {  
         $array_Ward_User=array("hospital_id"  => $this->input->post('hospital_id'),
                            "ward_id"       => $this->input->post('ward_id'),
                            "firstname"     => $this->input->post('user_first_name'),
                            "lastname"      => $this->input->post('user_last_name'),
                            "address"       => $this->input->post('user_address'),
                            "contact"       => $this->input->post('user_contact'),
                            "remarks"       => $this->input->post('user_remarks'),
                            "status"        => $this->input->post('status_value'),
                            "roles_json"    => $this->input->post('json_menu_final'),
                            "json_action"   => $this->input->post('json_action_ary'),
                            "date_modified" => Date('Y-m-d H:i:s'),
                            "user_id"       => $this->session->userdata('id'),
                            "merchant_id"   => 1,
                            "ip_address"    => $this->input->ip_address());
       }
       else
       {
          $array_Ward_User=array("hospital_id"  => $this->input->post('hospital_id'),
                            "ward_id"       => $this->input->post('ward_id'),
                            "firstname"     => $this->input->post('user_first_name'),
                            "lastname"      => $this->input->post('user_last_name'),
                            "address"       => $this->input->post('user_address'),
                            "dob"           => $this->input->post('user_dob'),
                            "contact"       => $this->input->post('user_contact'),
                            "remarks"       => $this->input->post('user_remarks'),
                            "status"        => $this->input->post('status_value'),
                            "roles_json"    => $this->input->post('json_menu_final'),
                            "json_action"   => $this->input->post('json_action_ary'),
                            "date_modified" => Date('Y-m-d H:i:s'),
                            "user_id"       => $this->session->userdata('id'),
                            "merchant_id"   => 1,
                            "ip_address"    => $this->input->ip_address()); 
       }

        $this->Warduser_mdl->Update_Ward_User_Mdl($id,$array_Ward_User);
    }
  }
  public function Load_Ward_User_View()
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
        redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      if(!isset($_POST['id']))
      redirect(site_url('warduser/index'));

      $id=$this->input->post('id');

      $data['Ward_User_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_View($id);
      $data['Hospital_Record'] = $this->Warduser_mdl->Get_Hospital_Record_View();
      $data['Ward_Record'] = $this->Warduser_mdl->Get_Wards_Record_View();
      $data['date_format']=$this->Warduser_mdl->get_date_format();
      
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
      
      $this->load->view('warduser/warduser_view',$data);
    }
  }
  public function onchange_hospital_dd_edit_View() 
  {
      $hosp_id=$this->input->post('hosp_val');

      if(isset($hosp_id))
      {
        $data['ward_list']=$this->Warduser_mdl->Get_Hospital_Wards_View($hosp_id);
        echo json_encode($data['ward_list']);
      }   
  }
  public function Update_Ward_User_Cntrl_View() 
  {

    $id = $this->input->post('myid');
    
    $array_Ward_User=array(
                        "hospital_id" => $this->input->post('hospital_id'),
                        "ward_id"     => $this->input->post('ward_id'),
                        "firstname"   => $this->input->post('user_first_name'),
                        "lastname"    => $this->input->post('user_last_name'),
                        "address"     => $this->input->post('user_address'),
                        "dob"         => $this->input->post('user_dob'),
                        "contact"     => $this->input->post('user_contact'),
                        "email"       => $this->input->post('user_email'),
                        "password"    => $this->input->post('password_show'),
                        "remarks"     => $this->input->post('user_remarks'),
                        "status"      => $this->input->post('status_value'),
                        "date_modified" => Date('Y-m-d H:i:s'),
                        "user_id"     => $this->session->userdata('id'),
                        "merchant_id" => 1,
                        "ip_address"  => $this->input->ip_address(),
                       );
    $this->Warduser_mdl->Update_Ward_User_Mdl_View($id,$array_Ward_User);
  }
  public function Load_Ward_User_Profile()
  { 
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";
      
      $id=$_SESSION['Ward']['Ward_id'];

      $data['Ward_User_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      $data['Hospital_Record'] = $this->Warduser_mdl->Get_Hospital_Record_Profile();
      $data['Ward_Record'] = $this->Warduser_mdl->Get_Wards_Record_Profile();
      $data['date_format']=$this->Warduser_mdl->get_date_format();

      //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $data['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $data['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $data['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $data['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $data['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $data['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $data['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $data['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $data['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $data['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $data['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $data['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $data['admin_driver_notification']=warduser_driver_notification($id,'W');
      $data['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar',$data);
      $this->load->view('warduser/warduser_profile',$data);
    }
  }
  public function onchange_hospital_dd_edit_Profile() 
  {
      $hosp_id=$this->input->post('hosp_val');

      if(isset($hosp_id))
      {
        $data['ward_list']=$this->Warduser_mdl->Get_Hospital_Wards_Profile($hosp_id);
        echo json_encode($data['ward_list']);
      }   
  }
  public function Update_Ward_User_Profile_Cntrl_Profile() 
  {
    $id = $this->input->post('myid');
    
    $chk_first_name= $this->input->post('user_first_name');
    $chk_first_name_in= $this->Warduser_mdl->select_first_name_from_Profile($id,$chk_first_name);
    
    if(!$chk_first_name_in=="")
    { 
      $chk_first_name_in=1;
      echo json_encode($chk_first_name_in);
    }  
    else
    {
      $is_scalable_value = $this->input->post('is_scalable_value');

      if($is_scalable_value==1)
      {
        $password = $this->encrypt->encode($this->input->post('new_password'));

        $array_Ward_User=array("firstname"   => $this->input->post('user_first_name'),
                              "lastname"    => $this->input->post('user_last_name'),
                              "address"     => $this->input->post('user_address'),
                              "dob"         => $this->input->post('user_dob'),
                              "contact"     => $this->input->post('user_contact'),
                              "password"    => $password,
                              "remarks"     => $this->input->post('user_remarks'),
                              "date_modified" => Date('Y-m-d H:i:s'),
                              "user_id"     => $this->session->userdata('id'),
                              "merchant_id" => 1,
                              "ip_address"  => $this->input->ip_address());
        $this->Warduser_mdl->Update_Ward_User_Profile_Mdl_Profile($id,$array_Ward_User); 
      }
      else
      {
        $array_Ward_User=array("firstname"   => $this->input->post('user_first_name'),
                              "lastname"    => $this->input->post('user_last_name'),
                              "address"     => $this->input->post('user_address'),
                              "dob"         => $this->input->post('user_dob'),
                              "contact"     => $this->input->post('user_contact'),
                              "remarks"     => $this->input->post('user_remarks'),
                              "date_modified" => Date('Y-m-d H:i:s'),
                              "user_id"     => $this->session->userdata('id'),
                              "merchant_id" => 1,
                              "ip_address"  => $this->input->ip_address());
        $this->Warduser_mdl->Update_Ward_User_Profile_Mdl_Profile($id,$array_Ward_User); 
      }
    }
  }
  public function Load_Ward_LogIn()
  {
    if(isset($_SESSION['Ward']['Ward_name'])=="" && isset($_SESSION['Ward']['Ward_email'])=="")
    { 
      $this->load->view('warduser/warduser_login');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      //---Start-------Menu ounting Start Here--------------------------------
      $id=$_SESSION['Ward']['Ward_id'];
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);
      
      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      //---End-------Menu ounting Start Here--------------------------------

      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_dashboard');
    } 
  }

  public function Login_Check_Point()
  {
    $chk_name= $this->input->post('u_name');
    $chk_pswrd= $this->input->post('p_word');

    $chk_db_result= $this->Warduser_mdl->select_logger_data_Login($chk_name);

    if(!$chk_db_result=="")
    { 
      $Get_id         = $chk_db_result[0]['id'];
      $Get_Name       = $chk_db_result[0]['firstname'];
      $Get_Email      = $chk_db_result[0]['email'];
      $Get_Password   = $chk_db_result[0]['password'];
      $Get_Status     = $chk_db_result[0]['status'];
      $Temp_Get_Password = $chk_db_result[0]['temp_warduser_password'];

      if($Get_Status==1)
      {
        $decoded_pswrd = $this->encrypt->decode($Get_Password);
        $Temp_decoded_pswrd = $this->encrypt->decode($Temp_Get_Password);

        if($decoded_pswrd==$chk_pswrd)
        {
        //---Start---session and log--------code here-----------------------------------------
          $sesson_array = array('Ward_id'    => $Get_id,
                                'Ward_name'  => $Get_Name,
                                'Ward_email' => $Get_Email,
                                'user_type'  => "Ward");
          $_SESSION['Ward'] = $sesson_array;

          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "Ward";

          $server=$_SERVER['HTTP_USER_AGENT'];
          $browser_name=explode("/",$server);

          $array_data=array("merchant_id"       => 1,
                            "user_type"         => $_SESSION['Ward']['user_type'],
                            "user_id"           => $_SESSION['Ward']['Ward_id'],
                            "log_in_date_time"  => Date('Y-m-d H:i:s'),
                            "log_out_date_time" => Date('Y-m-d H:i:s'),
                            "browser_name"      => $browser_name[2],
                            "device_id"         => $_SERVER['HTTP_USER_AGENT'] . "\n\n",
                            //"device_id"         => $browser_name[2],
                            "ip"                => $this->input->ip_address());

          $insert_id=$this->Warduser_mdl->Insert_Ward_Log_Mdl_Login($array_data);
          $update_temp_warduser_password=$this->Warduser_mdl->update_temp_warduser_password($Get_id);

          unset($_SESSION['ward_log_id_now']);
          $_SESSION["ward_log_id_now"] = $insert_id;
          
          //---end---session and log--------code here-------------------------------------------
          
          $chk_db_result=2;
          echo json_encode($chk_db_result);
        }
        else if($Temp_decoded_pswrd==$chk_pswrd)
        {
        //---Start---session and log--------code here-----------------------------------------
          $sesson_array = array('Ward_id'    => $Get_id,
                                'Ward_name'  => $Get_Name,
                                'Ward_email' => $Get_Email,
                                'user_type'  => "Ward");
          $_SESSION['Ward'] = $sesson_array;

          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "Ward";

          $server=$_SERVER['HTTP_USER_AGENT'];
          $browser_name=explode("/",$server);

          $array_data=array("merchant_id"       => 1,
                            "user_type"         => $_SESSION['Ward']['user_type'],
                            "user_id"           => $_SESSION['Ward']['Ward_id'],
                            "log_in_date_time"  => Date('Y-m-d H:i:s'),
                            "log_out_date_time" => Date('Y-m-d H:i:s'),
                            "browser_name"      => $browser_name[2],
                            "device_id"         => $_SERVER['HTTP_USER_AGENT'] . "\n\n",
                            //"device_id"         => $browser_name[2],
                            "ip"                => $this->input->ip_address());

          $insert_id=$this->Warduser_mdl->Insert_Ward_Log_Mdl_Login($array_data);
          $encrypt_password=$this->encrypt->encode($chk_pswrd);
          $update_warduser_password=$this->Warduser_mdl->update_warduser_password($Get_id,$encrypt_password);
          
          unset($_SESSION['ward_log_id_now']);
          $_SESSION["ward_log_id_now"] = $insert_id;
          
          //---end---session and log--------code here-------------------------------------------
          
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
    $_SESSION["current_user"] = "Ward";

    redirect("wards/profile");
  }

  public function logout()
  {

    $log_id=$_SESSION["ward_log_id_now"];
    
    $data=array("log_out_date_time" => Date('Y-m-d H:i:s'));

    $this->Warduser_mdl->Update_Ward_Log_Mdl_Login($log_id,$data);

    unset($_SESSION['Ward']);
    redirect("wards");

  }
  //---Start-----Add Order Start Here inside Wards Login-----------------------------------
  public function Load_Ward_User_Add_Order()
  { 
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];

      $Get_Record['hospital_id'] = $this->Warduser_mdl->view_hospital_data();
      $Get_Record['warduser_product_data']=$this->Warduser_mdl->warduse_add_Product_Name_Mdl();

      $Get_Record['date_format']=$this->Warduser_mdl->get_date_format();

      $Get_Record['Ward_User_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
  
      $Get_Record['Ward_Record'] = $this->Warduser_mdl->Get_Wards_Record_Profile();

      //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W'); 
      $Get_Record['notification']=warduser_hospital_notification($id,'W');  
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_add',$Get_Record);
    }
  }
  public function hospital_list()
  {
    $hospital_id=$this->input->post('hospital_id');
    $data['hospital_list'] = $this->Warduser_mdl->gethospital($hospital_id);
    
    if(isset($data['hospital_list'] ))
    {
      echo json_encode($data['hospital_list']);
    }
  }
  public function bed_list()
  {
    $ward_id=$this->input->post('ward_id');
    $hospital_id=$this->input->post('hospital_id');
    $data['bed_list'] = $this->Warduser_mdl->getbed($hospital_id,$ward_id);
    echo json_encode($data['bed_list']);  
  }
  public function product_list()
  {
    $product_id=$this->input->post('product_id');
    $hospital_id=$this->input->post('hospital_id');
    $product_list=$this->Warduser_mdl->get_product_data($hospital_id,$product_id);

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
    $this->Warduser_mdl->get_hospital_product_data($hospital_id,$product_array);
  }
  public function total_rent()
  {
    $product_id=$this->input->post('product_id');
    $hospital_id=$this->input->post('hospital_id');
    $product_rent_list=$this->Warduser_mdl->get_product_rent_data($hospital_id,$product_id);
    echo json_encode($product_rent_list);
  }
  //---End-----Add Order Start Here inside Wards Login-----------------------------------

  //---Start-----Load_Ward_User_Order_List-----------------------------------
  public function Load_Ward_User_Order_List()
  { 
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['ward_para']=$ward_para;
      $Get_Record['hospital_para']=$hospital_para;

      $Get_Record['order_list']=$this->Warduser_mdl->get_all_order($ward_para,$hospital_para);
      $Get_Record['driver_data']=$this->Warduser_mdl->get_driver_data();
      
      $Get_Record['ward_data']=$this->Warduser_mdl->get_ward_para_data($hospital_para);
      $Get_Record['transfer_status']=$this->Warduser_mdl->get_transfer_status_data();

      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);

      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      //---Start-------Menu ounting Start Here--------------------------------
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_list',$Get_Record);
    }
  }
  public function warduser_driver_location_modal_cntrl($id = NULL)
  { 
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";
      
      $Get_Record['driver_location']=$this->Warduser_mdl->driver_location($id);

      $this->load->view('warduser/warduser_driver_location_modal',$Get_Record);
    }
  }
  public function warduser_order_transfer_modal_cntrl($id = NULL)
  { 
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $ids=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($ids);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['order_row']=$this->Warduser_mdl->get_all_order_By_Id($ward_para,$hospital_para,$id);
      
      $Get_Record['ward_data']=$this->Warduser_mdl->get_ward_para_data($hospital_para);
           
      $this->load->view('warduser/warduser_order_transfer_modal',$Get_Record);
    }
  }
  //---End-----Load_Ward_User_Order_List-----------------------------------
  public function WardUser_orders_data()
  {
    unset($_SESSION['current_user']);
    $_SESSION["current_user"] = "Ward";

    $ward_user_id=$this->input->post('hospital_id');
    $all_admin_data=$this->Warduser_mdl->all_admin_data();
    $bed_name=$this->Order_mdl->get_bed_name($this->input->post('bed_id'));

    
    $order_item=array("product_id"      => $this->input->post('product_name'),
                      "product_qty"     => $this->input->post('quantity'),
                      "rent_cost"       => $this->input->post('total_rate'),);

    $order_item_array=array();

    foreach ($order_item['product_id'] as $key => $value) 
    {
      $this->db->where('product_name', $value);
      $query=$this->db->get("products");
      $product_data=$query->result_array();
      $count=$order_item['product_qty'][$key];
      for ($i=0; $i < $count; $i++) 
      {
          $orders=array("merchant_id"             => 1,
                      "hospital_id"             => $this->input->post('hospital_id'),
                      "ward_id"                 => $this->input->post('ward_id'),
                      "bed_id"                  => $this->input->post('bed_id'),
                      "bed_name"                => $bed_name[0]['bed_name'],
                      "p_firstname"             => $this->input->post('p_firstname'),
                      "p_lastname"              => $this->input->post('p_lastname'),
                      "p_contactno"             => $this->input->post('contact_number'),
                      'order_person_name'       =>$this->input->post('order_person_name'),
                      "total_qty"               => 1,
                      "total_amount"            => $order_item['rent_cost'][$key],
                      "order_status"            => 'Pending',
                      "order_created_datetime"  => Date('Y-m-d H:i:s'),
                     
                      "remarks"                 => $this->input->post('remarks'),
                      "order_created_user_id"   => $_SESSION['Ward']['Ward_id'],
                      "order_created_user_type" => $_SESSION['current_user'],
                      "ip_address"              => $this->input->ip_address());

     $main_order_id=$this->Warduser_mdl->warduser_insert_order($orders);

      $order_item_array['order_id']=$main_order_id;
      $order_item_array['merchant_id']=1;
      $order_item_array['user_id']=$ward_user_id;
      $order_item_array['product_id']=$product_data[0]['id'];
      $order_item_array['product_qty']=1;
      $order_item_array['rent_cost']=$order_item['rent_cost'][$key];
      $order_item_array['date_created']=Date('Y-m-d H:i:s');
      $order_item_array['ip_address']=$this->input->ip_address();
      $this->Warduser_mdl->warduser_insert_order_item($order_item_array);
     }
    }
     
     
     //calls the notification
      
     $hospital_name=$this->Hospital_mdl->gethospitalname($this->input->post('hospital_id'));
     $ward_name=$this->Hospital_mdl->gethospitalwardname($this->input->post('ward_id'));
     
     $description="Order #".$main_order_id." <span class='label label-primary' style='display: inline-block;'>New</span> <br> <span style='display: inline-block;' class='blue'>".$hospital_name."</span> :".$ward_name ;
     $link=$main_order_id.','.$this->input->post('hospital_id').','.$this->input->post('ward_id');
     
     create_notification($main_order_id,$this->input->post('ward_id'),'W',$this->input->post('hospital_id'),$all_admin_data["admin_id"],$description,$link); 
    //call a firebase messages 
    
     $fcm_body="Order #".$main_order_id." New ".$hospital_name." : ".$ward_name;
     $firebase=FireBase_Send_Notification($fcm_body,$order_id,"NA");  

  }
  public function Ward_User_Order_Update()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']))
      redirect(site_url('wards/pendingorder'));

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");

      $Get_Record['hospital_id'] = $this->Warduser_mdl->view_hospital_data();
      $Get_Record['warduser_product_data']=$this->Warduser_mdl->warduse_add_Product_Name_Mdl();

      $Get_Record['ward_data'] = $this->Warduser_mdl->gethospital($hospital_id);
      $Get_Record['bed_data'] = $this->Warduser_mdl->getbed($hospital_id,$ward_id);
      $Get_Record['order_item'] = $this->Warduser_mdl->get_order_item($order_id);
      $Get_Record['main_order']=$this->Warduser_mdl->get_main_order($order_id);
      $Get_Record['date_format']=$this->Warduser_mdl->get_date_format();

      //---Start-------Menu ounting Start Here--------------------------------
      $id=$_SESSION['Ward']['Ward_id'];
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_update', $Get_Record);
    }
  }
   public function update_orders_data()
  {
    $order_id=$this->input->post('order_id');
    $bed_name=$this->Order_mdl->get_bed_name($this->input->post('bed_id'));
    $order_item=array("product_id"      => $this->input->post('product_name'),
                      "product_qty"     => $this->input->post('quantity'),
                      "rent_cost"       => $this->input->post('total_rate'),);

    $order_item_array=array();
    $cnt=count($order_item['product_id']);
    if($cnt>1)
    {
      echo json_encode('1');  
    }
    else
    {
    $orders=array("merchant_id"             => 1,
                  "hospital_id"             => $this->input->post('hospital_id'),
                  "ward_id"                 => $this->input->post('ward_id'),
                  "bed_id"                  => $this->input->post('bed_id'),
                  "bed_name"                => $bed_name[0]['bed_name'],
                  "p_firstname"             => $this->input->post('p_firstname'),
                  "p_lastname"              => $this->input->post('p_lastname'),
                  "p_contactno"             => $this->input->post('contact_number'),
                  "total_qty"               => $this->input->post('total_quantity'),
                  "total_amount"            => $this->input->post('total_amount'),
                  "order_status"            =>'Pending',
                  "order_person_name" => $this->input->post('order_person_name'),
                  "remarks"                 => $this->input->post('remarks'),
                  "date_modified"           => Date('Y-m-d H:i:s'));
    $main_order_id=$this->Warduser_mdl->update_order($order_id,$orders);
    
    
    
    foreach ($order_item['product_id'] as $key => $value) 
    {
      $this->db->where('product_name', $value);
      $query=$this->db->get("products");
      $product_data=$query->result_array();

      $order_item_array[$key]['order_id']      = $order_id;
      $order_item_array[$key]['merchant_id']   = 1;
      $order_item_array[$key]['user_id']       = $this->session->userdata('id');
      $order_item_array[$key]['product_id']    = $product_data[0]['id'];
      $order_item_array[$key]['product_qty']   = 1;
      $order_item_array[$key]['rent_cost']     = $order_item['rent_cost'][$key];
      $order_item_array[$key]['date_modified'] = Date('Y-m-d H:i:s');
      $order_item_array[$key]['ip_address']    = $this->input->ip_address();
    }
    $this->Warduser_mdl->edit_order_item($order_id,$order_item_array);
    echo json_encode('0'); 
    } 
  }
 
   

  public function Ward_User_Order_View()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']))
      redirect(site_url('wards/orderlist'));

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");

      $Get_Record['hospital_id'] = $this->Warduser_mdl->view_hospital_data();
      $Get_Record['ward_data'] = $this->Warduser_mdl->gethospital($hospital_id);
      $Get_Record['bed_data'] = $this->Warduser_mdl->getbed($hospital_id,$ward_id);
      $Get_Record['order_item'] = $this->Warduser_mdl->get_order_item($order_id);
      $Get_Record['main_order'] = $this->Warduser_mdl->get_main_order($order_id);
      $Get_Record['date_format']=$this->Warduser_mdl->get_date_format();
      
      //------Start----for barcode-----------------------------------------------
      $get_PII=array();
      foreach ($Get_Record['order_item'] as $key_11 => $oi_11) 
      {
        if($oi_11['product_item_id']!="")
        {
          foreach(json_decode($oi_11['product_item_id']) as $key_12 => $oi_12) 
          {
            $get_PII[]=$oi_12;
          }
        }
      }
      $Get_Record['data_prd_avail'] = $this->Order_mdl->get_prd_avail_barcode($get_PII);
      //------End----for barcode----------------------------------------------
      
      //------Start----for barcode--------------------------------------------
      $get_PFI=array();
      foreach ($Get_Record['order_item'] as $key_21 => $oi_21) 
      {
        if($oi_21['faulty_product_item_id']!="")
        {
          foreach(json_decode($oi_21['faulty_product_item_id']) as $key_22 => $oi_22) 
          {
            $get_PFI[]=$oi_22;
          }
        }
      }
      $Get_Record['data_prd_flty'] = $this->Order_mdl->get_prd_avail_barcode($get_PFI);
      //------End----for barcode-------------------------------------------

      //---Start-------Menu ounting Start Here--------------------------------
      $id=$_SESSION['Ward']['Ward_id'];
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_view',$Get_Record);
    }
  }
  //public function cancel_order()
  public function draft_user_order()
  {
    $delete_id=$this->input->post('delete_id');
    $delete_item=array("order_status" => "Draft");
    $this->Warduser_mdl->get_draft_user_order($delete_id,$delete_item);
  }
  public function publish_user_order()
  {
    $delete_id=$this->input->post('delete_id');
    $delete_item=array("order_status" => "Pending");
    $this->Warduser_mdl->get_publish_user_order($delete_id,$delete_item);
  }
  public function Auto_Login_Check_Point()
  {
    $chk_name= $this->input->post('u_name');
    $chk_pswrd= $this->encrypt->decode($this->input->post('p_word'));

    $chk_db_result= $this->Warduser_mdl->select_logger_data_Login($chk_name);

    if(!$chk_db_result=="")
    { 
      $Get_id         = $chk_db_result[0]['id'];
      $Get_Name       = $chk_db_result[0]['firstname'];
      $Get_Email      = $chk_db_result[0]['email'];
      $Get_Password   = $chk_db_result[0]['password'];
      $Get_Status     = $chk_db_result[0]['status'];

      if($Get_Status==1)
      {
        $decoded_pswrd = $this->encrypt->decode($Get_Password);

        if($decoded_pswrd==$chk_pswrd)
        {
        //---Start---session and log--------code here----------------------------------------
          $sesson_array = array('Ward_id'    => $Get_id,
                                'Ward_name'  => $Get_Name,
                                'Ward_email' => $Get_Email,
                                'user_type'  => "Ward");
          $_SESSION['Ward'] = $sesson_array;

          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "Ward";

          $server=$_SERVER['HTTP_USER_AGENT'];
          $browser_name=explode("/",$server);

          $array_data=array("merchant_id"       => 1,
                            "user_type"         => $_SESSION['Ward']['user_type'],
                            "user_id"           => $_SESSION['Ward']['Ward_id'],
                            "log_in_date_time"  => Date('Y-m-d H:i:s'),
                            "log_out_date_time" => Date('Y-m-d H:i:s'),
                            "browser_name"      => $browser_name[2],
                            "device_id"         => $_SERVER['HTTP_USER_AGENT'] . "\n\n",
                            "ip"                => $this->input->ip_address());

          $insert_id=$this->Warduser_mdl->Insert_Ward_Log_Mdl_Login($array_data);
          $update_temp_warduser_password=$this->Warduser_mdl->update_temp_warduser_password($Get_id);

          unset($_SESSION['ward_log_id_now']);
          $_SESSION["ward_log_id_now"] = $insert_id;
      //---end---session and log--------code here-------------------------------
          redirect("wards");
        }
      }
    }
  }
  public function Ward_User_PickUp_Order()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";
      
      $Ward_id=$_SESSION['Ward']['Ward_id'];

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");

      $data['hospital_id'] = $this->Warduser_mdl->view_hospital_data();
      $data['ward_data'] = $this->Warduser_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Warduser_mdl->getbed($hospital_id,$Ward_id);
      $data['order_item_unique'] = $this->Warduser_mdl->get_order_item($order_id);
      
      $data['main_order']=$this->Warduser_mdl->get_main_order($order_id);
      $data['date_format']=$this->Warduser_mdl->get_date_format();

      $data['order_pending_data']=$this->Warduser_mdl->get_order_pending_data();
      $data['order_onroute_data']=$this->Warduser_mdl->get_order_onroute_data();
      $data['notification']=admin_driver_notification($Ward_id,'W');     
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('warduser/ward_user_pickup_order');
    }
  }
  public function order_product()
  {
    $order_product=$this->input->post('order_product');

    $data['product_data']=$this->Warduser_mdl->get_order_product($order_product);
    echo json_encode($data['product_data']);
  }
  public function pickup_order_request_cntrl()
  {
    $order_id=$this->input->post('Order_id');  
    
    $all_admin_data=$this->Warduser_mdl->all_admin_data();

    $chk_request_status= $this->Warduser_mdl->Get_Transfer_Request_Status($order_id);

    if(!$chk_request_status=="")
    { 
      $chk_request_status=1;
      echo json_encode($chk_request_status);
    }
    else
    {
      
       $order_status=array( "order_status" => 'Pickup','order_pickup_requested_datetime'=>Date('Y-m-d H:i:s'));

       $this->Warduser_mdl->get_pickup_order_request_mdl($order_id,$order_status);
       
       $pickup_request=$this->Warduser_mdl->get_pickup_request_detail_mdl($order_id);

       $description="Order #".$order_id." <span class='label label-grey' style='display: inline-block;'>Pickup Request</span> <br> <span style='display: inline-block;' class='grey'>".$pickup_request[0]['hospital_name']."</span> :".$pickup_request[0]['hospital_ward_name'];
       $link=$order_id.','.$pickup_request[0]['hospital_id'].','.$pickup_request[0]['ward_id'];
       create_notification($order_id,$pickup_request[0]['ward_id'],'W',$pickup_request[0]['hospital_id'],$all_admin_data["admin_id"],$description,$link); 
       //call a firebase messages 
       $fcm_body="Order #".$order_id." New Pickup Request ";
       $firebase=FireBase_Send_Notification($fcm_body,$order_id,'PO');  
    }
  }
  public function Load_Ward_User_Order_Pending()
  { 
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['order_list']=$this->Warduser_mdl->get_warduser_pending_order_mdl($ward_para,$hospital_para);
      $Get_Record['driver_data']=$this->Warduser_mdl->get_driver_data();
      
      //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);

      $this->load->view('warduser/warduser_order_pending',$Get_Record);
    }
  }
  public function Load_Ward_User_Order_OnRoute()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['order_list']=$this->Warduser_mdl->get_warduser_onroute_order_mdl($ward_para,$hospital_para);
      $Get_Record['driver_data']=$this->Warduser_mdl->get_driver_data();

     //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_onroute',$Get_Record);
    }
  }
  public function Load_Ward_User_Order_OnRent()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['order_list']=$this->Warduser_mdl->get_warduser_onrent_order_mdl($ward_para,$hospital_para);
      $Get_Record['driver_data']=$this->Warduser_mdl->get_driver_data();
      $Get_Record['ward_data']=$this->Warduser_mdl->get_ward_para_data($hospital_para);
      $Get_Record['warduser_data']=$this->Warduser_mdl->get_warduser_para_data($hospital_para);
      $Get_Record['transfer_status']=$this->Warduser_mdl->get_transfer_status_data();
      
      //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_onrent',$Get_Record);
    }
  }
  public function onchange_ward_name_cntrl() 
  {
    $hospital_id=$this->input->post('hospital_id');
    $ward_id=$this->input->post('ward_id');

    if(isset($ward_id))
    {
      $data['warduser_list']=$this->Warduser_mdl->onchange_ward_name_mdl($hospital_id,$ward_id);
      echo json_encode($data['warduser_list']);
    }   
  }
  public function onchange_ward_user_cntrl() 
  {
    $user_id=$this->input->post('user_id');

    if(isset($user_id))
    {
      $data['ward_bed_list']=$this->Warduser_mdl->onchange_ward_user_mdl($user_id);
      echo json_encode($data['ward_bed_list']);
    }   
  }
  public function Load_Ward_User_Order_Cancel()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['order_list']=$this->Warduser_mdl->get_warduser_cancel_order_mdl($ward_para,$hospital_para);
      $Get_Record['driver_data']=$this->Warduser_mdl->get_driver_data();

      //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_cancel',$Get_Record);
    }
  }
  public function Load_Ward_User_Order_Draft()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['order_list']=$this->Warduser_mdl->get_warduser_draft_order_mdl($ward_para,$hospital_para);
      $Get_Record['driver_data']=$this->Warduser_mdl->get_driver_data();

      //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_draft',$Get_Record);
    }
  }
  public function Load_Ward_User_Order_Completed()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['order_list']=$this->Warduser_mdl->get_warduser_completed_order_mdl($ward_para,$hospital_para);
      $Get_Record['driver_data']=$this->Warduser_mdl->get_driver_data();

      //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_completed',$Get_Record);
    }
  }
  public function Load_Ward_User_Order_Faulty()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['order_list']=$this->Warduser_mdl->get_warduser_faulty_order_mdl($ward_para,$hospital_para);
      $Get_Record['driver_data']=$this->Warduser_mdl->get_driver_data();

      //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_faulty',$Get_Record);
    }
  }
  public function Load_Ward_User_Order_OnFaulty()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['order_list']=$this->Warduser_mdl->get_warduser_onfaulty_order_mdl($ward_para,$hospital_para);
      $Get_Record['driver_data']=$this->Warduser_mdl->get_driver_data();

      //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
     $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
     $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_onfaulty',$Get_Record);
    }
  }
  public function Load_Ward_User_Order_Pickup()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['order_list']=$this->Warduser_mdl->get_warduser_pickup_order_mdl($ward_para,$hospital_para);
      $Get_Record['driver_data']=$this->Warduser_mdl->get_driver_data();

      //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_pickup',$Get_Record);
    }
  }
  public function Load_Ward_User_Order_OnPickup()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];
      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['order_list']=$this->Warduser_mdl->get_warduser_onpickup_order_mdl($ward_para,$hospital_para);
      $Get_Record['driver_data']=$this->Warduser_mdl->get_driver_data();

      //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_onpickup',$Get_Record);
    }
  }
  
  public function Get_Barcode_By_Product_ID_Cntrl()
  {
    $Product_Id=$this->input->post('Product_Id');
    $Order_Id=$this->input->post('Order_Id');

    $data=$this->Warduser_mdl->Get_Barcode_By_Product_ID_Mdl($Order_Id,$Product_Id);
    echo json_encode($data);
  }
  
  public function Ward_User_Order_View_Faulty()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']) || !isset($_POST['faulty_id']))
      redirect(site_url('wards/orderlist'));

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
      $faulty_id=$this->input->post("faulty_id");

      $Get_Record['hospital_id'] = $this->Warduser_mdl->view_hospital_data();
      $Get_Record['ward_data'] = $this->Warduser_mdl->gethospital($hospital_id);
      $Get_Record['bed_data'] = $this->Warduser_mdl->getbed($hospital_id,$ward_id);
      $Get_Record['order_item'] = $this->Warduser_mdl->get_faulty_order_wardwise_mdl($order_id,$faulty_id);
      $Get_Record['main_order'] = $this->Warduser_mdl->get_main_order_faulty_wardwise_mdl($order_id);
      $Get_Record['date_format']=$this->Warduser_mdl->get_date_format();
     
      //---Start-------Menu ounting Start Here--------------------------------
      $id=$_SESSION['Ward']['Ward_id'];
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_view_faulty',$Get_Record);
    }
  }
  public function Load_Ward_Faulty_Order_Request()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']))
      redirect(site_url('wards/onrentorder'));
    
      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");

      $Get_Record['hospital_id'] = $this->Warduser_mdl->view_hospital_data();
      $Get_Record['ward_data'] = $this->Warduser_mdl->gethospital($hospital_id);
      $Get_Record['bed_data'] = $this->Warduser_mdl->getbed($hospital_id,$ward_id);
      $Get_Record['order_item'] = $this->Warduser_mdl->get_order_item($order_id);
      $Get_Record['main_order'] = $this->Warduser_mdl->get_main_order($order_id);
      $Get_Record['date_format']=$this->Warduser_mdl->get_date_format();
     
      //---Start-------Menu ounting Start Here--------------------------------
      $id=$_SESSION['Ward']['Ward_id'];
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];

      $ward_id=$ward_record[0]['ward_id'];

      $Get_Record['warduser_product_data']=$this->Warduser_mdl->get_order_By_Product_Name_Mdl($order_id);

      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
     $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
     $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_faulty_request',$Get_Record);
    }
  }
  
  public function Product_Table_Data_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $product_name=$this->input->post('product_name');
    $product_barcode=$this->input->post('product_barcode');

    $product_list=$this->Warduser_mdl->Product_Table_Data_Mdl($order_id,$product_name,$product_barcode);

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
  public function Faulty_Product_Request_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $prd_id_ary=$this->input->post('prd_id_ary');
    $product_item_id=$this->input->post('brcd_id_ary');
    $prd_brcd_ary=$this->input->post('prd_item_id_ary');
    $prd_remark_ary=$this->input->post('remarks_final_ary');
    $user_id=$this->session->userdata('id');

    $data=$this->Warduser_mdl->Faulty_Product_Request_Mdl($order_id,$prd_id_ary,$prd_brcd_ary,$prd_remark_ary,$product_item_id,$user_id);
    $fcm_body="Order #".$order_id." New Faulty Request";
    $firebase=FireBase_Send_Notification($fcm_body,$order_id,'FR'); 
    
    
    
    //print_r($data);
  }
  public function Ward_User_Order_Update_Faulty()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']) || !isset($_POST['faulty_id']))
      redirect(site_url('wards/faultyorder'));

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
      $faulty_id=$this->input->post("faulty_id");

      $Get_Record['hospital_id'] = $this->Warduser_mdl->view_hospital_data();
      $Get_Record['warduser_product_data']=$this->Warduser_mdl->get_order_By_Product_Name_Mdl($order_id);

      $Get_Record['ward_data'] = $this->Warduser_mdl->gethospital($hospital_id);
      $Get_Record['bed_data'] = $this->Warduser_mdl->getbed($hospital_id,$ward_id);
      $Get_Record['order_item'] = $this->Warduser_mdl->get_faulty_order_wardwise_mdl($order_id,$faulty_id);
      $Get_Record['main_order'] = $this->Warduser_mdl->get_main_order_faulty_wardwise_mdl($order_id);
      $Get_Record['date_format']=$this->Warduser_mdl->get_date_format();
     
      //---Start-------Menu ounting Start Here--------------------------------
      $id=$_SESSION['Ward']['Ward_id'];
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_update_faulty',$Get_Record);
    }
  }
  public function Faulty_Product_Update_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $faulty_id=$this->input->post('faulty_id');
    $pid_final_ary=$this->input->post('pid_final_ary');
    $pii_final_ary=$this->input->post('pii_final_ary');
    $prd_remark_ary=$this->input->post('remarks_final_ary');
    $del_pid_ary=$this->input->post('del_pid_ary');
    $del_pii_ary=$this->input->post('del_pii_ary');

    print_r($data=$this->Warduser_mdl->Faulty_Product_Update_Mdl($order_id,$faulty_id,$pid_final_ary,$pii_final_ary,$prd_remark_ary,$del_pid_ary,$del_pii_ary));
  }
  public function Faulty_Product_Delete_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $faulty_id=$this->input->post('faulty_id');

    $this->Warduser_mdl->Faulty_Product_Delete_Mdl($order_id,$faulty_id);
  }
  public function order_transfer_request_cntrl()
  {
    $order_id=$this->input->post('order_id');
    $from_user_id=$_SESSION['Ward']['Ward_id'];
    $from_ward_id=$this->input->post('from_ward_id');
    $to_ward_id=$this->input->post('to_ward_id');
    $hospital_id=$this->input->post('hospital_id');
    $from_bed_id=$this->input->post('from_bed_id');
    $to_bed_id=$this->input->post('to_bed_id');
    $to_user_id=$this->input->post('to_user_id');
    $from_bed_name=$this->Order_mdl->get_main_order($order_id);
    $to_bed_name=$this->Order_mdl->get_bed_name($to_bed_id);
    
    $chk_request_status= $this->Warduser_mdl->Get_Transfer_Request_Status($order_id);

    if(!$chk_request_status=="")
    { 
      $chk_request_status=1;
      echo json_encode($chk_request_status);
    }
    else
    {
      $this->Warduser_mdl->order_transfer_request_mdl($order_id,$from_ward_id,$to_ward_id,$hospital_id,$from_bed_id,$to_bed_id,$to_user_id,$from_bed_name[0]['bed_name'],$to_bed_name[0]['bed_name']);  
       


     $hospital_name=$this->Hospital_mdl->gethospitalname($hospital_id);
     $from_ward_name=$this->Hospital_mdl->gethospitalwardname($this->input->post('from_ward_id'));
     $to_ward_name=$this->Hospital_mdl->gethospitalwardname($this->input->post('to_ward_id'));
     $description="Order #".$order_id." <span class='label label-pink' style='display: inline-block;'>Transfer Request</span> <br> <span style='display: inline-block;' class='blue'>".$hospital_name."</span><br> ".$from_ward_name." <i class='fa fa-hand-o-right pink'></i> ". $to_ward_name ;
     $link=$order_id.','.$this->input->post('hospital_id').','.$this->input->post('ward_id');
     
     ward_transfer_notification($order_id,$from_user_id,'W',$this->input->post('hospital_id'),$to_user_id,$description,$link);
      
    }
  }

  public function Load_WardUser_Transfer_Request()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";
         
      $id=$_SESSION['Ward']['Ward_id'];

      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];
      //$Get_Record['order_list']=$this->Warduser_mdl->get_warduser_pending_order_mdl($ward_para,$hospital_para);

      $Get_Record['mytransfer_data']=$this->Warduser_mdl->get_mytransfer_data($ward_para,$hospital_para,$id);

     //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_transfer_request',$Get_Record);

    }
  }
  public function Load_WardUser_Request_Accept()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";
      if(!isset($_POST['order_id']))
      redirect(site_url('wards/transferrequest'));
    
      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("to_ward_id");
      $from_ward_id=$this->input->post("from_ward_id");
      $bed_id=$this->input->post("to_bed_id");

      $from_user_id=$this->input->post("from_user_id");
      $to_user_id=$this->input->post("to_user_id");

      $Get_Record['to_ward_id'] = $ward_id;
      $Get_Record['from_ward_id'] = $from_ward_id;
      $Get_Record['to_bed_id'] = $bed_id;

      $Get_Record['from_user_id'] = $from_user_id;
      $Get_Record['to_user_id'] = $to_user_id;

      $Get_Record['hospital_id'] = $this->Warduser_mdl->view_hospital_data();
      $Get_Record['ward_data'] = $this->Warduser_mdl->gethospital($hospital_id);
      $Get_Record['bed_data'] = $this->Warduser_mdl->getbed($hospital_id,$ward_id);
      $Get_Record['order_item'] = $this->Warduser_mdl->get_order_item($order_id);
      $Get_Record['order']=$this->Warduser_mdl->get_main_order($order_id);
      $Get_Record['main_order']  = $this->Warduser_mdl->get_transfer_request_data($order_id);

      $Get_Record['date_format']=$this->Warduser_mdl->get_date_format();

      //------Start----for barcode---------------------------------------------------
      $get_PII=array();
      foreach ($Get_Record['order_item'] as $key_11 => $oi_11) 
      {
        if($oi_11['product_item_id']!="")
        {
          foreach(json_decode($oi_11['product_item_id']) as $key_12 => $oi_12) 
          {
            $get_PII[]=$oi_12;
          }
        }
      }
      $Get_Record['data_prd_avail'] = $this->Order_mdl->get_prd_avail_barcode($get_PII);
      //------End----for barcode--------------------------------------------
      
      //---Start-------Menu ounting Start Here------------------------------
      $id=$_SESSION['Ward']['Ward_id'];
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_transfer_accept');
    }
  }
  
  public function Ward_User_transfer_Request_View()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }  
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";
      if(!isset($_POST['order_id']))
      redirect(site_url('wards/transferrequest'));
       //---Start-------Menu ounting Start Here------------------------------
       $id=$_SESSION['Ward']['Ward_id'];
       $order_id=$this->input->post('order_id');
       $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
         
       $hospital_id=$ward_record[0]['hospital_id'];
       $ward_id=$ward_record[0]['ward_id'];
        
        //------Start----for barcode---------------------------------------------------
     
       $Get_Record['order_item'] = $this->Warduser_mdl->get_order_item($order_id);
       $Get_Record['main_order']  = $this->Warduser_mdl->get_transfer_request_data($order_id);
       $Get_Record['date_format'] = $this->Warduser_mdl->get_date_format();

       $get_PII=array();
       foreach ($Get_Record['order_item'] as $key_11 => $oi_11) 
       {
         if($oi_11['product_item_id']!="")
         {
           foreach(json_decode($oi_11['product_item_id']) as $key_12 => $oi_12) 
           {
             $get_PII[]=$oi_12;
           }
         }
       }
       $Get_Record['data_prd_avail'] = $this->Order_mdl->get_prd_avail_barcode($get_PII);
       //------End----for barcode--------------------------------------------

       $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
       $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
       $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
       $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
       $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
       $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
       $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
       $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
       $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
       $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

       $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
       $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

       $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
       $Get_Record['notification']=warduser_hospital_notification($id,'W');
       
       $this->load->view('layout/admin_header',$Get_Record);
       $this->load->view('layout/admin_sidebar',$Get_Record);
       $this->load->view('warduser/warduser_transfer_view');

    }
  }
  public function Order_Transfer_Accepted_Cntrl()
  {
    $order_id = $this->input->post('order_id');
    $hospital_id = $this->input->post('hospital_id');
    $to_ward_id= $this->input->post('ward_id');
    $from_ward_id= $this->input->post('from_ward_id');
    $from_user_id= $this->input->post('from_user_id');
    $to_user_id= $this->input->post('to_user_id');
    $bed_id= $this->input->post('bed_id');
    $p_firstname=$this->input->post('p_firstname');
    $p_lastname=$this->input->post('p_lastname');
    $contact_number=$this->input->post('contact_number');
    $remarks=$this->input->post('remarks');
    $bed_name=$this->Order_mdl->get_bed_name($bed_id);
    $order_person_name=$this->input->post('order_person_name');
    $new_order_id=$this->Warduser_mdl->Order_Transfer_Accepted_Mdl($order_id,$hospital_id,$to_ward_id,$bed_id,$bed_name[0]['bed_name'],$p_firstname,$p_lastname,$contact_number,$remarks,$order_person_name);
     //--- Fetch All Data From Previous Order --- //
    $old_order_data=$this->Warduser_mdl->old_order_data($order_id);
    $deliver_taken_person_name=$old_order_data[0]['deliver_taken_person_name'];
    $deliver_taken_person_contact_no=$old_order_data[0]['deliver_taken_person_contact_no'];
    $deliver_taken_person_signature=$old_order_data[0]['deliver_taken_person_signature'];
    $deliver_driver_signature=$old_order_data[0]['deliver_driver_signature'];
    $driver_id=$old_order_data[0]['driver_id'];
    $data_order_update=array('deliver_taken_person_name'=>$deliver_taken_person_name,
                             'deliver_taken_person_contact_no'=>$deliver_taken_person_contact_no,
                             'deliver_taken_person_signature'=>$deliver_taken_person_signature,
                             'deliver_driver_signature'=>$deliver_driver_signature,
                             'driver_id'=>$driver_id 
                           );


    $this->Driver_mdl->Order_Update($new_order_id,$data_order_update);
    // ----- Update Data -------------------//
     //fetch the data for making pdf of order record
    $data['order_detail']=$this->Driver_mdl->fetch_order_details($new_order_id); 
    if(is_array($data['order_detail']) && count($data['order_detail'])>0)
    {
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
        if(is_array($data['order_detail']) && count($data['order_detail'])>0)
        {              
            $html   = $this->load->view('pdf/agreement_report',$data,true);
            $params = array("","A4",0,"",5,5,30,20,5,5,10);
           
            $this->load->library('m_pdf',$params);
            $this->m_pdf->pdf->useSubstitutions = false; 
            $this->m_pdf->pdf->SetHTMLHeader($header);

            $this->m_pdf->pdf->WriteHTML($html);
            $this->m_pdf->pdf->SetWatermarkImage(base_url('asset/img/pdf_watermark.png'));
            $this->m_pdf->pdf->showWatermarkImage =true;
            $rand_name=randomstring(15);
             
            $pdf_path='pdffiles/'.$rand_name.'_'.$new_order_id.'_agreement.pdf';
           
    //update pdf path 

            $data_update=array('driver_agreement_pdf_file'=>$pdf_path,
                             

                              );
            $this->Driver_mdl->Order_Update($new_order_id,$data_update);

 

            $this->m_pdf->pdf->Output($pdf_path,'F'); 
        }        
    } 
     
    $hospital_name=$this->Hospital_mdl->gethospitalname($this->input->post('hospital_id'));
    $from_ward_name=$this->Hospital_mdl->gethospitalwardname($from_ward_id);
    $to_ward_name=$this->Hospital_mdl->gethospitalwardname($to_ward_id);
    $description="Order #".$new_order_id." <span class='label label-success' style='display: inline-block;'>Transfer Request Approved</span> <br> <span style='display: inline-block;' class='blue'>".$hospital_name."</span><br> ".$from_ward_name." <i class='fa fa fa-thumbs-o-up green'></i> ". $to_ward_name ;
    $link=$new_order_id.','.$this->input->post('hospital_id').','.$this->input->post('ward_id');
    ward_transfer_notification($new_order_id,$to_user_id,'W',$this->input->post('hospital_id'),$from_user_id,$description,$link);
  }
  public function Load_WardUser_MyRequest()
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];

      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['mytransfer_data']=$this->Warduser_mdl->get_myrequest_data($ward_para,$hospital_para,$id);
      $Get_Record['ward_data']=$this->Warduser_mdl->get_ward_para_data($hospital_para);
     //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_myrequest',$Get_Record);
    }
  }
  public function change_transfer_myrequest_modal_cntrl($id = NULL)
  {
    if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id_login=$_SESSION['Ward']['Ward_id'];

      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id_login);
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];

      $Get_Record['mytransfer_data']=$this->Warduser_mdl->get_myrequest_data_by_id($ward_para,$hospital_para,$id_login,$id);

      $tmp_to_ward_id=$Get_Record['mytransfer_data'][0]['to_ward_id'];
      $tmp_to_beds_id=$Get_Record['mytransfer_data'][0]['to_bed_id'];
      $tmp_to_user_id=$Get_Record['mytransfer_data'][0]['to_user_id'];

      $Get_Record['ward_data']=$this->Warduser_mdl->get_ward_para_data($hospital_para);
      $Get_Record['user_data']=$this->Warduser_mdl->onchange_ward_name_mdl($hospital_para,$tmp_to_ward_id);
      $Get_Record['beds_data']=$this->Warduser_mdl->onchange_ward_user_mdl($tmp_to_user_id);

      $this->load->view('warduser/warduser_myrequest_modal',$Get_Record);
    }
  }
  public function view_transfer_order()
  {
      $id=$_POST['id'];
      $data=$this->Notification_mdl->get_transfer_order_detail($id);
  }
  public function order_transfer_cancel_Cntrl()
  {
    $order_id = $this->input->post('order_id');
    $hospital_id = $this->input->post('hospital_id');
    $from_ward_id = $this->input->post('from_ward_id');
    $to_ward_id = $this->input->post('to_ward_id');

    $this->Warduser_mdl->order_transfer_cancel_Mdl($order_id,$hospital_id,$from_ward_id,$to_ward_id);
  }
  public function order_transfer_edit_Cntrl()
  {
    $record_id = $this->input->post('record_id');
    $order_id = $this->input->post('order_id');
    $hospital_id = $this->input->post('hospital_id');
    
    $from_ward_id = $this->input->post('from_ward_id');
    $to_ward_id = $this->input->post('to_ward_id');

    $from_bed_id = $this->input->post('from_bed_id');
    $to_bed_id = $this->input->post('to_bed_id');

   
    $updated_ward_id = $this->input->post('updated_ward_id');
    $updated_user_id = $this->input->post('updated_user_id');
    $updated_bed_id = $this->input->post('updated_bed_id');
    $from_bed_name=$this->Order_mdl->get_main_order($order_id);
    $to_bed_name=$this->Order_mdl->get_bed_name($updated_bed_id);

    $this->Warduser_mdl->order_transfer_edit_Mdl($record_id,$order_id,$hospital_id,$from_ward_id,$to_ward_id,$from_bed_id,$to_bed_id,$updated_ward_id,$updated_user_id,$updated_bed_id,$from_bed_name[0]['bed_name'],$to_bed_name[0]['bed_name']);
  }
  public function order_transfer_Reject_Cntrl()
  {
    $order_id = $this->input->post('order_id');
    $hospital_id = $this->input->post('hospital_id');
    $from_ward_id = $this->input->post('from_ward_id');
    $to_ward_id = $this->input->post('to_ward_id');

    $this->Warduser_mdl->order_transfer_Reject_Mdl($order_id,$hospital_id,$from_ward_id,$to_ward_id);
  }
  public function order_transfer_status_check_Cntrl()
  {
    $order_id=$this->input->post('order_id');  
    
    $chk_request_status= $this->Warduser_mdl->Get_Transfer_Request_Status($order_id);

    if(!$chk_request_status=="")
    { 
      $chk_request_status=1;
      echo json_encode($chk_request_status);
    }
  }
  public function Publish_Order_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $restore_item=array( "order_status" => 'Pending');
    $this->Warduser_mdl->Publish_Order_Mdl($order_id,$restore_item);
  }
  public function order_delete()
  {
    $delete_id=$this->input->post('delete_id');
    $this->Warduser_mdl->get_order_delete($delete_id);
  }
  public function vieworder()
  {
     if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

     

      $order_id=$this->uri->segment(3);
      $hospital_id=$this->Driver_mdl->gethospitalid($order_id);
      $ward_id=$this->Driver_mdl->getwardid($order_id);

      $Get_Record['hospital_id'] = $this->Warduser_mdl->view_hospital_data();
      $Get_Record['ward_data'] = $this->Warduser_mdl->gethospital($hospital_id);
      $Get_Record['bed_data'] = $this->Warduser_mdl->getbed($hospital_id,$ward_id);
      $Get_Record['order_item'] = $this->Warduser_mdl->get_order_item($order_id);
      $Get_Record['main_order'] = $this->Warduser_mdl->get_main_order($order_id);
      $Get_Record['date_format']=$this->Warduser_mdl->get_date_format();
     
      //---Start-------Menu ounting Start Here--------------------------------
      $id=$_SESSION['Ward']['Ward_id'];
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/warduser_order_view',$Get_Record);
    }

  }
  public function all_driver_notification()
  {
     if($_SESSION['Ward']['Ward_name']=="" && $_SESSION['Ward']['Ward_email']=="")
    {
      redirect("wards");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];

      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];
      //$Get_Record['order_list']=$this->Warduser_mdl->get_warduser_pending_order_mdl($ward_para,$hospital_para);

      $Get_Record['mytransfer_data']=$this->Warduser_mdl->get_myrequest_data($ward_para,$hospital_para,$id);
      $Get_Record['ward_data']=$this->Warduser_mdl->get_ward_para_data($hospital_para);
     //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);

      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/all_driver_notification',$Get_Record); 
        

   }
  }

  public function load_more_ward_user_driver_notification()
  {
    $data['load_notification']=load_more_ward_user_driver_notification($_SESSION['Ward']['Ward_id'],'W',$_POST['id']);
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
      $_SESSION["current_user"] = "Ward";

      $id=$_SESSION['Ward']['Ward_id'];

      $data['WUser_Record'] = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
      $ward_para=$data['WUser_Record'][0]['ward_id'];
      $hospital_para=$data['WUser_Record'][0]['hospital_id'];
     

      $Get_Record['mytransfer_data']=$this->Warduser_mdl->get_myrequest_data($ward_para,$hospital_para,$id);
      $Get_Record['ward_data']=$this->Warduser_mdl->get_ward_para_data($hospital_para);
     //---Start-------Menu ounting Start Here--------------------------------
      $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
        
      $hospital_id=$ward_record[0]['hospital_id'];
      $ward_id=$ward_record[0]['ward_id'];
      
      $Get_Record['order_ward_data_all_count']=ward_wise_order_all_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pending_data']=ward_wise_order_pending_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onroute_data']=ward_wise_order_onroute_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onrent_data']=ward_wise_order_onrent_count($hospital_id,$ward_id);
      $Get_Record['order_ward_fault_data']=ward_wise_order_faulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onfault_data']=ward_wise_order_onfaulty_count($hospital_id,$ward_id);
      $Get_Record['order_ward_pickup_data']=ward_wise_order_pickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_onpickup_data']=ward_wise_order_onpickup_count($hospital_id,$ward_id);
      $Get_Record['order_ward_draft_data']=ward_wise_order_draft_count($hospital_id,$ward_id);
      $Get_Record['order_ward_completed_data']=ward_wise_order_completed_count($hospital_id,$ward_id);

      $Get_Record['order_ward_pending_approval_data']=ward_wise_order_pending_approval_count($hospital_id,$ward_id,$id);
      $Get_Record['order_ward_my_request_data']=ward_wise_order_my_request_count($hospital_id,$ward_id,$id);
      
      //---End-------Menu ounting Start Here--------------------------------
      $Get_Record['admin_driver_notification']=warduser_driver_notification($id,'W');
      $Get_Record['notification']=warduser_hospital_notification($id,'W');
      $this->load->view('layout/admin_header',$Get_Record);
      $this->load->view('layout/admin_sidebar',$Get_Record);
      $this->load->view('warduser/all_admin_notification',$Get_Record); 
        
    }     
    
  }


  function load_more_ward_user_hospital_notification()
  {
       $data['load_notification']=load_more_ward_user_hospital_notification($_SESSION['Ward']['Ward_id'],'W',$_POST['id']);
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
<div class="show_more_main" id="show_more_main<?php echo $last_id; ?>"> <span id="<?php echo $last_id; ?>" class="show_more" title="Load more posts">Show more</span> <span class="loding" style="display: none;"><span class="loding_txt">Loading...</span></span> </div>
<?php } 
  }
  


  public function warduser_forgot_password()
  {
    $warduser_email=$this->input->post("warduser_email");

    $search_warduser_email = $this->Warduser_mdl->forgot_password_warduser_email($warduser_email);

    if(!$search_warduser_email=="")
    {
      $this->Warduser_mdl->warduser_email_send_password($search_warduser_email);
    }
    else
    {
      $search_warduser_email=1;
      echo json_encode($search_warduser_email);
    }
  }
}
?>
