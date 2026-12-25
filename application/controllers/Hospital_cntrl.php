<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/*require BASEPATH  . '/vendor/autoload.php';
require BASEPATH .'/storage.php';*/
class Hospital_cntrl extends CI_Controller 
{
  public function __construct()
  {
    parent::__construct();

    $this->load->helper('data_load');

    $this->load->model('Hospital_mdl');
    $this->load->model('Order_mdl');
    $this->load->model('Notification_mdl');
    $this->load->model('Driver_mdl');
    $this->load->model('Order_mdl');
    $this->load->model('Invoice_mdl');
    $this->load->library('xero');

    $this->load->database();
  }

  public function Load_Hospital()
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
        redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['Hospital_Main'] = $this->Hospital_mdl->Get_Hospital_Record();
      $data['Hospital_Category_Array'] = $this->Hospital_mdl->Get_Hospital_Category_Record();
      $data['Ward_Array'] = $this->Hospital_mdl->Get_Ward_Record();
      
      //-----validation delete/update-----------------------------------------
      $data['order_hospital_data'] = $this->Hospital_mdl->Get_Order_Hospital();
      $data['ward_user_data'] = $this->Hospital_mdl->get_ward_user();
      //-----validation delete/update-----------------------------------------

      $data['options']=fetch_optins('Hospital Payment Terms');
    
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

      $this->load->view('hospital/hospital_main_index',$data);
    }
  }
  public function Insert_Hospital_Cntrl()
  {
    $chk_email= $this->input->post('admin_email');
    
    $chk_email_in= $this->Hospital_mdl->select_email_from($chk_email);
    $chk_email_main_table= $this->Hospital_mdl->select_chk_email_main_table($chk_email);

    $chk_first_name= $this->input->post('hospital_name');
    $chk_first_name_in= $this->Hospital_mdl->select_hospital_name_from($chk_first_name);

    $code_name= $this->input->post('sort_name');
    $chk_code_name_in= $this->Hospital_mdl->select_hospital_code_from($code_name);

    if(!$chk_email_in=="")
    { 
      $chk_email_in=1;
      echo json_encode($chk_email_in);
    }
    else if(!$chk_email_main_table=="")
    { 
      $chk_email_in=1;
      echo json_encode($chk_email_in);
    }
    else if(!$chk_first_name_in=="")
    { 
      $chk_first_name_in=2;
      echo json_encode($chk_first_name_in);
    }
    else if(!$chk_code_name_in=="")
    { 
      $chk_code_name_in=3;
      echo json_encode($chk_code_name_in);
    }
    else
    {
      //-----Start Here Hospital Detail Add Array----------------------
      $array_Hospital_Detail=array("merchant_id"        => 1,
                                  "hospital_category_id"=> $this->input->post('hospital_category'),
                                  "hospital_name"       => $this->input->post('hospital_name'),
                                  "invoice_terms"       => $this->input->post('invoice_terms'),
                                  "address"             => $this->input->post('hospital_address'),
                                  "remarks"             => $this->input->post('remarks'),
                                  "status"              => $this->input->post('status'),
                                  "ward_json"           => $this->input->post('json_ward_final'),
                                  "contact_json"        => $this->input->post('json_contact_final'),
                                  "payment_terms"       => $this->input->post('payment_terms'),
                                  "date_created"        => Date('Y-m-d H:i:s'),
                                  "date_modified"       => Date('Y-m-d H:i:s'),
                                  "user_id"             => $this->session->userdata('id'),
                                  "ip_address"          => $this->input->ip_address(),
                                  "xero_sync"           =>0,
                                  "sort_name"           => $this->input->post('sort_name'));
      $this->Hospital_mdl->Insert_Hospital_Mdl($array_Hospital_Detail);
      //-----End Here Hospital Detail Add Array----------------------

      //-----Start Here Ward Items Detail Add Array----------------------
      $array_Ward_Detail=array( "merchant_id"  => 1,
                                "hospital_id"  => $this->db->insert_id(),
                                "ward_id"      => $this->input->post('ward_items_id'),
                                "bed_name"     => $this->input->post('ward_items_array'),
                                "nums_name"    => $this->input->post('nums_name'),
                                "date_created" => Date('Y-m-d H:i:s'),
                                "date_modified"=> Date('Y-m-d H:i:s'),
                                "user_id"      => $this->session->userdata('id'),
                                "ip_address"   => $this->input->ip_address());
      
      $array_Ward_Item_Detail=array();
       
      $ward_match;$nums_value='';
      $key_fixer=count($array_Ward_Detail['nums_name']);
      $length=0; 
        
      foreach ($array_Ward_Detail['ward_id'] as $key => $value) 
      {  
        $array_Ward_Item_Detail[$key]['merchant_id']=$array_Ward_Detail['merchant_id'];
        $array_Ward_Item_Detail[$key]['hospital_id']=$array_Ward_Detail['hospital_id'];
        $array_Ward_Item_Detail[$key]['ward_id']=$value;
        $array_Ward_Item_Detail[$key]['bed_name']=$array_Ward_Detail['bed_name'][$key];
        $array_Ward_Item_Detail[$key]['date_created']=$array_Ward_Detail['date_created'];
        $array_Ward_Item_Detail[$key]['date_modified']=$array_Ward_Detail['date_modified'];
        $array_Ward_Item_Detail[$key]['user_id']=$array_Ward_Detail['user_id'];
        
        if($key==0)
        {
          $ward_match=$value;
          $array_Ward_Item_Detail[$key]['nums_name']= $array_Ward_Detail['nums_name'][$length]; 
          $nums_value=$array_Ward_Detail['nums_name'][$length]; 
        }
        else
        {
          if($ward_match==$value)
          {
            $array_Ward_Item_Detail[$key]['nums_name']= $nums_value;
          }
          else
          {
            $ward_match=$value; 
                
            if($length<=$key_fixer)
            {
              $length++;  
              $array_Ward_Item_Detail[$key]['nums_name']= $array_Ward_Detail['nums_name'][$length]; 
              $nums_value=$array_Ward_Detail['nums_name'][$length];
            }
          }  
        } 
        $array_Ward_Item_Detail[$key]['ip_address']=$array_Ward_Detail['ip_address'];
      }
      $this->Hospital_mdl->Insert_Ward_Items_Mdl($array_Ward_Item_Detail);
      //-----End Here Ward Items Detail Add Array----------------------------

      //-----Start Here Hospital Admin Detail Add Array----------------------
      $password = $this->encrypt->encode($this->input->post('admin_password'));
      
      $array_Hospital_Admin=array("merchant_id"            => 1,
                                  "hospital_id"            =>  $array_Ward_Detail['hospital_id'],
                                  "hospital_admin_fname"   => $this->input->post('admin_fname'),
                                  "hospital_admin_lname"   => $this->input->post('admin_lname'),
                                  "hospital_admin_contact" => $this->input->post('admin_contact'),
                                  "hospital_admin_email"   => $this->input->post('admin_email'),
                                  "hospital_admin_password"=> $password,
                                  "hospital_attn_name"     =>$this->input->post('hospital_attn_name'),
                                  "date_created"           => Date('Y-m-d H:i:s'),
                                  "date_modified"          => Date('Y-m-d H:i:s'),
                                  "user_id"                => $this->session->userdata('id'),
                                  "ip_address"             => $this->input->ip_address());

      $email_id_table_main=$this->input->post('admin_email');

      $this->Hospital_mdl->Insert_Hospital_Admin_Mdl($array_Hospital_Admin,$email_id_table_main);
      
      //exit();

      $contact_decode[]=json_decode($this->input->post('json_contact_final'),true);
      //create contact person array for additional users in contact json 
      foreach ($contact_decode as $key => $v) 
      {
        foreach ($v as $k => $value) 
        {
          if($k<5)
          {
            $ContactPerson[$k]=array( 'FirstName'=>$value['firstname'],
                                      'LastName'=>$value['lastname'],
                                      'EmailAddress'=>$value['email'],
                                      'IncludeInEmails'=>true);   
          }
        }
      }
      //insert hospital details in xero code 
      if(XERO==1)
      {
         $access_token=$_SESSION['oauth2']['token'];
         $tenant_id=$_SESSION['oauth2']['tenant_id'];
         if($access_token!='' && $tenant_id!='')
         {
             $config = XeroAPI\XeroPHP\Configuration::getDefaultConfiguration()->setAccessToken($access_token);
             $apiInstance = new XeroAPI\XeroPHP\Api\AccountingApi(
               
               new GuzzleHttp\Client(),
               $config
              );
              $xero_tenant_id = $tenant_id;
              // Contact Person
              /*$person = new XeroAPI\XeroPHP\Models\Accounting\ContactPerson;
              $person->setFirstName("John")
                  ->setLastName("Smith")
                  ->setEmailAddress("user@example.com")
                  ->setIncludeInEmails(true);

              $arr_persons = [];
              array_push($arr_persons, $person); */ 


              // Hospital

              $contact = new XeroAPI\XeroPHP\Models\Accounting\Contact;
              $contact->setName($this->input->post('hospital_name'))
                ->setFirstName($this->input->post('admin_fname'))
                ->setLastName($this->input->post('admin_lname'))
                ->setEmailAddress($this->input->post('admin_email'))
                ->setContactPersons($ContactPerson);
            
            $arr_contacts = [];
            array_push($arr_contacts, $contact);
            $contacts = new XeroAPI\XeroPHP\Models\Accounting\Contacts;
            $contacts->setContacts($arr_contacts);
            try 
            {
              $apiResponse = $apiInstance->createContacts($xero_tenant_id,$contacts);
              if(is_object($apiResponse))
                {
                  // use this to see the source code if the $format option is "xml"
                     $data=json_decode($apiResponse,true);
                     $contact_id=$data['Contacts']['0']['ContactID'];
                     $contact_array=array('contact_id'=>(string)$contact_id, "xero_sync"=>1);
                     $this->Hospital_mdl->Update_Xero_Response($array_Ward_Detail['hospital_id'],$contact_array);
                     echo json_encode($contact_id);
                }
            }
             catch (Exception $e) 
            {
                echo json_encode('Exception when calling AccountingApi->createContacts: '.$e->getMessage() );
            }  
         }  
      } 
    //-----End Here Hospital Admin Detail Add Array----------------------
    }
  }
   //Status Update Hospital_Ward
    public function Status_Update_Hospital_Tbl_Cntrl()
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
      
      $this->Hospital_mdl->Status_Update_Hospital_Tbl_Mdl($id,$data);
      redirect("hospital/index");
    }
    //Delete Hospital_Ward
    public function Delete_Hospital_Tbl_Cntrl()
    {
      $id=$this->input->post('id');
      $this->Hospital_mdl->Delete_Hospital_Tbl_Mdl($id);
      redirect("hospital/index");
    }
//---------------START HOSPITAL EDIT PART HERE-------------------------------------------
    public function Load_Hospital_Edit_Record_ER()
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
          redirect(site_url('hospital/index'));
        
          $id=$this->input->post('id');

          $data['Hospital_Main']=$this->Hospital_mdl->Get_Hospital_View_Record_ER($id);
          $data['Hospital_Admin']=$this->Hospital_mdl->Get_Hospital_View_Admin_ER($id);
          $data['Hospital_Category_Array'] = $this->Hospital_mdl->Get_Hospital_Category_Record_ER();
          $data['Ward_Array'] = $this->Hospital_mdl->Get_Ward_Record_ER();
          $data['Ward_Items_Array'] = $this->Hospital_mdl->Get_Ward_Items_Record_ER($id);
          $data['All_Order_Data'] = $this->Hospital_mdl->Get_All_Order_Data($id);

          $data['Check_Bed_Use_Status']  = $this->Hospital_mdl->Check_Bed_Use_Status_Mdl();

          //-----validation delete/update-----------------------------------------
          $data['order_hospital_data'] = $this->Hospital_mdl->Get_Order_Hospital();
          $data['ward_user_data'] = $this->Hospital_mdl->get_ward_user();
          //-----validation delete/update-----------------------------------------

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

          $this->load->view('hospital/hospital_main_update',$data);
       }
    }
    //Update Hospital Tbl
    public function Update_Hospital_Tbl_Cntrl_ER()
    {
      $admin_id = $this->input->post('hosp_admin_id');
      $chk_email= $this->input->post('admin_email');

      $chk_email_in= $this->Hospital_mdl->select_email_from_ER($admin_id,$chk_email);
      $chk_email_id_main_data= $this->Hospital_mdl->select_chk_email_id_main_data($admin_id,$chk_email);

      $hosp_id = $this->input->post('id');
      $chk_first_name= $this->input->post('hospital_name');
      $chk_first_name_in= $this->Hospital_mdl->select_hospital_name_for_update($hosp_id,$chk_first_name);

      $hosp_id = $this->input->post('id');
      $hospital_code= $this->input->post('sort_name');
      $code= $this->Hospital_mdl->select_hospital_code_for_update($hosp_id,$hospital_code);

      if(!$chk_email_in=="")
      { 
        $chk_email_in=1;
        echo json_encode($chk_email_in);
      }
      else if(!$chk_email_id_main_data=="")
      { 
        $chk_email_in=1;
        echo json_encode($chk_email_in);
      }
      else if(!$chk_first_name_in=="")
      { 
        $chk_first_name_in=2;
        echo json_encode($chk_first_name_in);
      }
      else if(!$code=="")
      { 
        $code=3;
        echo json_encode($code);
      }
      else
      {
        $id = $this->input->post('id');
        //-----Start Hospital Table Record Array--------------------------------
        $array_Hospial_Main=array("merchant_id"             => 1,
                                  "hospital_category_id"    => $this->input->post('hospital_category'),
                                  "hospital_name"           => $this->input->post('hospital_name'),
                                  "invoice_terms"           => $this->input->post('invoice_terms'),
                                  "address"                 => $this->input->post('hospital_address'),
                                  "remarks"                 => $this->input->post('remarks'),
                                  "status"                  => $this->input->post('status'),
                                  "ward_json"               => $this->input->post('json_ward_final'),
                                  "contact_json"            => $this->input->post('json_contact_final'),
                                  "payment_terms"           => $this->input->post('payment_terms'),             
                                  "date_modified"           => Date('Y-m-d H:i:s'),
                                  "user_id"                 => $this->session->userdata('id'),
                                  "ip_address"              => $this->input->ip_address(),
                                  "sort_name"               => $this->input->post('sort_name'));
        $this->Hospital_mdl->Update_Hospital_Tbl_Mdl_ER($id,$array_Hospial_Main);
        //-----End Hospital Table Record Array-----------------------------

        //-----Start Hospital Admin Record Array----------------------------
        $password = $this->encrypt->encode($this->input->post('admin_password'));
        $array_Hospital_Admin=array("merchant_id"               => 1,
                                    "hospital_admin_fname"      => $this->input->post('admin_fname'),
                                    "hospital_admin_lname"      => $this->input->post('admin_lname'),
                                    "hospital_admin_contact"    => $this->input->post('admin_contact'),
                                    "hospital_admin_email"      => $this->input->post('admin_email'),
                                    "hospital_admin_password"   => $password,
                                    "hospital_attn_name"        => $this->input->post('hospital_attn_name'),
                                    "date_modified"             => Date('Y-m-d H:i:s'),
                                    "user_id"                   => $this->session->userdata('id'),
                                    "ip_address"                => $this->input->ip_address());

        $email_id_main_table_data=$this->input->post('admin_email');

        $data = $this->Hospital_mdl->Update_Hospital_Admin_Mdl_ER($id,$array_Hospital_Admin,$email_id_main_table_data);
        //-----End Hospital Admin Record Array-----------------------------

        //-----Start Here Ward Items Detail Add Array-----------------------
        if($this->input->post('ward_items_id')!="" && $this->input->post('ward_item_array')!="")
        {
          $array_Ward_Detail = array("merchant_id"               => 1,
                                    "ward_id"                   => $this->input->post('ward_items_id'),
                                    "bed_name"                  => $this->input->post('ward_item_array'),
                                    "nums_name"                 => $this->input->post('nums_name'),
                                    "date_created"              => Date('Y-m-d H:i:s'),
                                    "date_modified"             => Date('Y-m-d H:i:s'),
                                    "user_id"                   => $this->session->userdata('id'),
                                    "ip_address"                => $this->input->ip_address());
          
          $array_Ward_Item_Detail = array();
          $ward_match;
          $nums_value='';
          $key_fixer=count($array_Ward_Detail['nums_name']);
          $length=0; 

          foreach($array_Ward_Detail['ward_id'] as $key => $value) 
          {  
            $array_Ward_Item_Detail[$key]['merchant_id']    = 1;
            $array_Ward_Item_Detail[$key]['hospital_id']    = $this->input->post('id');
            $array_Ward_Item_Detail[$key]['ward_id']        = $value;
            $array_Ward_Item_Detail[$key]['bed_name']       = $array_Ward_Detail['bed_name'][$key];
            $array_Ward_Item_Detail[$key]['date_created']   = Date('Y-m-d H:i:s');
            $array_Ward_Item_Detail[$key]['date_modified']  = Date('Y-m-d H:i:s');
            $array_Ward_Item_Detail[$key]['user_id']        = $this->session->userdata('id');
            $array_Ward_Item_Detail[$key]['ip_address']     = $this->input->ip_address();
            
            if($key==0)
            {
              $ward_match=$value;
              $array_Ward_Item_Detail[$key]['nums_name']= $array_Ward_Detail['nums_name'][$length]; 
              $nums_value=$array_Ward_Detail['nums_name'][$length]; 
            }
            else
            {
              if($ward_match==$value)
              {
                $array_Ward_Item_Detail[$key]['nums_name']= $nums_value;
              }
              else
              {
                $ward_match=$value; 

                if($length<=$key_fixer)
                {
                  $length++;  
                  $array_Ward_Item_Detail[$key]['nums_name']= $array_Ward_Detail['nums_name'][$length]; 
                  $nums_value=$array_Ward_Detail['nums_name'][$length];
                }
              }  
            } 
          }
          $this->Hospital_mdl->Update_Ward_Items_Mdl_ER($id,$array_Ward_Item_Detail);
        }
        $deleted_bed_id_list=$this->input->post('deleted_bed_id_list');
        $this->Hospital_mdl->Delete_Ward_Items_Mdl_ER($deleted_bed_id_list);

        $updated_bed_id=$this->input->post('updated_bed_id_list');
        $updated_bed_name=$this->input->post('updated_bed_list');
        $this->Hospital_mdl->Update_Bed_Items_Name_Mdl_ER($updated_bed_id,$updated_bed_name);
        //-----End Here Ward Items Detail Add Array------------------------------

        // xero coding start for update records particular with contact id     
        $contact_decode[]=json_decode($this->input->post('json_contact_final'),true);
        //create contact person array for additional users in contact json 
        foreach ($contact_decode as $key => $v) 
        {
          foreach ($v as $k => $value) 
          {
            if($k<5)
            {
              $ContactPerson[$k]=array( 'FirstName'=>$value['firstname'],
                                        'LastName'=>$value['lastname'],
                                        'EmailAddress'=>$value['email'],
                                        'IncludeInEmails'=>true);   
            }
          }
        }
        //update records  hospital details in xero code 
        if(XERO==1)
        {
          if(!$this->input->post('street_name')=="")
          {
            $update_contact = array(array(
            "Name" => $this->input->post('hospital_name'),
            "FirstName" => $this->input->post('admin_fname'),
            "ContactID" =>$this->input->post('contact_id'),
            "LastName" => $this->input->post('admin_lname'),
            "EmailAddress"=>$this->input->post('admin_email'),
            "Addresses" => array(
            "Address" => array(array(
                "AddressType" => "POBOX",
                "AddressLine1" => $this->input->post('street_name'),
                "City" => $this->input->post('city_name'),
                "Region"=>$this->input->post('state_name'),
                "Country"=>$this->input->post('country_name'),
                "PostalCode" => $this->input->post('postal_code'),),
              array(
                "AddressType" => "STREET",
                "AddressLine1" => $this->input->post('street_name'),
                "City" => $this->input->post('city_name'),
                "Region"=>$this->input->post('state_name'),
                "Country"=>$this->input->post('country_name'),
                "PostalCode" => $this->input->post('postal_code'),))),
            "ContactPersons"=>array("ContactPerson"=>$ContactPerson)));
          }
          else
          {
            $update_contact = array(array(
            "Name" => $this->input->post('hospital_name'),
            "FirstName" => $this->input->post('admin_fname'),
            "ContactID" =>$this->input->post('contact_id'),
            "LastName" => $this->input->post('admin_lname'),
            "EmailAddress"=>$this->input->post('admin_email'),
            "ContactPersons"=>array("ContactPerson"=>$ContactPerson)));
          }
          $contact_result = $this->xero->Contacts($update_contact);  
          //xero response,save response in db 
        }  
      }
    }
    //---------------END HOSPITAL EDIT PART HERE-------------------------------------------

  //---------------START HOSPITAL HOSPITAL PART HERE-------------------------------------------
  public function Load_Hospital_Ward_HW()
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
        redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      $data['WardArray'] = $this->Hospital_mdl->Get_Ward_Record_HW();

      $data['hospital_ward_record'] = $this->Hospital_mdl->hospital_ward_record_HW();
      $data['order_ward_record'] = $this->Hospital_mdl->order_ward_record_HW();
      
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

      $this->load->view('hospital/hospital_ward_index',$data);
    }
  }
  public function hospital_ward_view_modal_cntrl($id = NULL)
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['ward_tbl'] = $this->Hospital_mdl->Get_Ward_Record_By_Id($id);

      $this->load->view('hospital/hospital_ward_view_modal',$data);
    }
  }
  public function hospital_ward_edit_modal_cntrl($id = NULL)
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      $data['hospital_ward_record'] = $this->Hospital_mdl->hospital_ward_record_HW();
      $data['order_ward_record'] = $this->Hospital_mdl->order_ward_record_HW();
      
      $data['ward_tbl'] = $this->Hospital_mdl->Get_Ward_Record_By_Id($id);

      $this->load->view('hospital/hospital_ward_edit_modal',$data);
    }
  }
  
  //Insert Hospital_Ward
  public function Insert_Hospital_Ward_Cntrl_HW()
  {
    $a_ward_name= $this->input->post('a_ward_name');
    $ward_data= $this->Hospital_mdl->select_ward_name_HW($a_ward_name);

    $a_ward_code= $this->input->post('sort_name');
    $ward_code= $this->Hospital_mdl->select_ward_code_HW($a_ward_code);
    
    if(!$ward_data=="")
    { 
       $ward_data=1;
       echo json_encode($ward_data);
    }  
    else if(!$ward_code=="")
    { 
       $ward_code=2;
       echo json_encode($ward_code);
    }  
    else
    {
      $array_data=array("merchant_id"       => 1,
                        "hospital_ward_name"=> $this->input->post('a_ward_name'),
                        "sort_name"         => $this->input->post('sort_name'),
                        "remarks"           => $this->input->post('a_remarks'),
                        "status"            => $this->input->post('a_status'),
                        "date_created"      => Date('Y-m-d H:i:s'),
                        "date_modified"     => Date('Y-m-d H:i:s'),
                        "user_id"           => $this->session->userdata('id'),
                        "ip_address"        => $this->input->ip_address());
      $this->Hospital_mdl->Insert_Hospital_Ward_Mdl_HW($array_data);
    }
  }

  //Update Hospital_Ward
  public function Update_Hospital_Ward_Cntrl_HW()
  {
    $id = $this->input->post('u_id');
    
    $u_ward_name = $this->input->post('u_ward_name');
    $ward_update_data = $this->Hospital_mdl->update_ward_name_HW($id,$u_ward_name);
    
    $u_ward_code = $this->input->post('sort_name');
    $ward_update_code = $this->Hospital_mdl->update_ward_code_HW($id,$u_ward_code);
    
    if(!$ward_update_data=="")
    {
       $ward_update_data=1;
       echo json_encode($ward_update_data);
    }
    else if(!$ward_update_code=="")
    {
       $ward_update_code=2;
       echo json_encode($ward_update_code);
    }
    else
    {
      $updated_data=array("hospital_ward_name"  => $this->input->post('u_ward_name'),
                          "sort_name"           => $this->input->post('sort_name'),
                          "remarks"             => $this->input->post('u_remarks'),
                          "status"              => $this->input->post('u_status'),
                          "date_modified"       => Date('Y-m-d H:i:s'),
                          "ip_address"          => $this->input->ip_address());
         
      $this->Hospital_mdl->Update_Hospital_Ward_Mdl_HW($id,$updated_data);
      redirect("hospitalward/index");
    }
  
  }

  //Delete Hospital_Ward
  public function Delete_Hospital_Ward_Cntrl_HW()
  {
    $delete_id=$this->input->post('delete_id');
    $this->Hospital_mdl->Delete_Hospital_Ward_Mdl_HW($delete_id);
    redirect("hospitalward/index");
  }

  //Status Update Hospital_Ward
  public function Status_Update_Hospital_Ward_Cntrl_HW()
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
      
      $this->Hospital_mdl->Status_Update_Hospital_Ward_Mdl_HW($id,$data);
      
      redirect("hospitalward/index");
  }
  //---------------END HOSPITAL HOSPITAL PART HERE-------------------------------------------

  //---------------START HOSPITAL VIEW ONLY PART HERE-------------------------------------------
  public function Load_Hospital_View_Record_VR()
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
            redirect(site_url('hospital/index'));

            $id=$this->input->post('id');

            $data['Hospital_Main']=$this->Hospital_mdl->Get_Hospital_View_Record_VR($id);
            $data['Hospital_Admin']=$this->Hospital_mdl->Get_Hospital_View_Admin_VR($id);
            $data['Hospital_Category_Array'] = $this->Hospital_mdl->Get_Hospital_Category_Record_VR();
            $data['Ward_Array'] = $this->Hospital_mdl->Get_Ward_Record_VR();
            $data['Ward_Items_Array'] = $this->Hospital_mdl->Get_Ward_Items_Record_VR($id);
            $data['List_Invoice']=$this->Invoice_mdl->Fetch_Hospital_Invoice($id);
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

            $this->load->view('hospital/hospital_main_view',$data);
         }
  }
  //---------------END HOSPITAL VIEW ONLY PART HERE-------------------------------------------

  //---------------START HOSPITAL CATEGORY PART HERE-------------------------------------------
  public function Load_Hospital_Category_HCAT()
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['Hospital_Category_Array'] = $this->Hospital_mdl->Get_Category_Record_HCAT();
      $data['Discount_Method_Array'] = $this->Hospital_mdl->Get_Discount_Method_Record_HCAT();
      
      //----Validate--Delete/Update-----------------------------------------------------
      $data['hospital_record'] = $this->Hospital_mdl->hospital_record_HCAT();
      //----Validate--Delete/Update-----------------------------------------------------
      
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

      $this->load->view('hospital/hospital_category_index',$data);
    }
  }
  public function hospital_category_view_modal_cntrl($id = NULL)
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['cat_tbl'] = $this->Hospital_mdl->Get_Category_Record_By_Id($id);
      $data['Discount_Method_Array'] = $this->Hospital_mdl->Get_Discount_Method_Record_HCAT();

      $this->load->view('hospital/hospital_category_view_modal',$data);
    }
  }
  public function hospital_category_edit_modal_cntrl($id = NULL)
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['cat_tbl'] = $this->Hospital_mdl->Get_Category_Record_By_Id($id);
      $data['Discount_Method_Array'] = $this->Hospital_mdl->Get_Discount_Method_Record_HCAT();

      $this->load->view('hospital/hospital_category_edit_modal',$data);
    }
  }
  //Insert Hospital_Category
  public function Insert_Hospital_Category_Cntrl_HCAT()
  {
    $category_name=$this->input->post('category_name');
    $category_data= $this->Hospital_mdl->select_category_name_HCAT($category_name);
   
    if(!$category_data=="")
    { 
       $category_data=1;
       echo json_encode($category_data);
    }
    else
    {
      $array_data=array("merchant_id"                 => 1,
                        "hospital_category_name"      => $this->input->post('category_name'),
                        "hospital_discount_method_id" => $this->input->post('method_name'),
                        "remarks"                     => $this->input->post('remarks'),
                        "status"                      => $this->input->post('status'),
                        "date_created"                => Date('Y-m-d H:i:s'),
                        "date_modified"               => Date('Y-m-d H:i:s'),
                        "user_id"                     => $this->session->userdata('id'),
                        "ip_address"                  => $this->input->ip_address());
      $this->Hospital_mdl->Insert_Hospital_Category_Mdl_HCAT($array_data);
    } 
  }
  //Update Hospital Category
  public function Update_Hospital_Category_Cntrl_HCAT()
  {
    $id=$this->input->post('id_updt');
    
    $category_name=$this->input->post('category_name_updt');
    $category_data= $this->Hospital_mdl->update_category_name_HCAT($id,$category_name);
    if(!$category_data=="")
    { 
      $category_data=1;
      echo json_encode($category_data);
    }
    else
    {
      $updated_data=array("hospital_category_name"  => $this->input->post('category_name_updt'),
                          "hospital_discount_method_id"  => $this->input->post('method_name_updt'),
                          "remarks"             => $this->input->post('remarks_updt'),
                          "status"              => $this->input->post('status_updt'),
                          "date_modified"       => Date('Y-m-d H:i:s'),
                          "ip_address"          => $this->input->ip_address());
             
      $this->Hospital_mdl->Update_Hospital_Category_Mdl_HCAT($id,$updated_data);
      redirect("hospitalcategory/index");
    }
  }
  //Status Update Hospital_Ward
  public function Status_Update_Hospital_Category_Cntrl_HCAT()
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
      
      $this->Hospital_mdl->Status_Update_Hospital_Category_Mdl_HCAT($id,$data);
      
      redirect("hospitalcategory/index");
  }
  //Delete Hospital Category
  public function Delete_Hospital_Category_Cntrl_HCAT()
  {
    $delete_id=$this->input->post('delete_id');
    $this->Hospital_mdl->Delete_Hospital_Category_Mdl_HCAT($delete_id);
    redirect("hospitalcategory/index");
  }
  //---------------END HOSPITAL CATEGORY PART HERE-------------------------------------------

  //---START--------HOSPITAL DISCOUNT METHOD INDEX VIEW -------------------------------------------
    public function Load_Hospital_Discount_HDM1()
  { 
        if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
        {
            redirect("");
        }
        else
        {

          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "admin";

          $data['DiscountArray'] = $this->Hospital_mdl->Get_Discount_Method_Record_HDM1();
          $data['P_Category_Array'] = $this->Hospital_mdl->Get_Primary_Category_Record_HDM1();

          $data['discount_item'] = $this->Hospital_mdl->get_discount_item_record_HDM1();
          $data['hospital_category'] = $this->Hospital_mdl->get_hospital_category();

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

          $this->load->view('hospital/hospital_discount_index',$data);
         }
  }
    //on change primary category value
    public function onchange_p_category() 
    {
        $cat_id=$this->input->post('s_category');

        if(isset($cat_id))
        {
            $data['s_cat_list']=$this->Hospital_mdl->Get_Secondary_Category_Record_HDM1($cat_id);
            echo json_encode($data['s_cat_list']);
        }   
    }
    //on change secondry category value
    public function onchange_s_category() 
    {
        $prod_id=$this->input->post('product_val');

        if(isset($prod_id))
        {
            $data['product_list']=$this->Hospital_mdl->Get_Products_Record_HDM1($prod_id);
            echo json_encode($data['product_list']);
        }
    }

    //Add Discount Method & Items
    public function Insert_Discount_Methos_Cntrl_HDM1()
    {
      $method_name=$this->input->post('method_name');

      $method_data=$this->Hospital_mdl->select_method_name_HDM1($method_name);

      if(!$method_data=="")
      {
        $method_data = 0;
        echo json_encode($method_data);
      }
      else
      {
        $data=array("merchant_id"         => 1,
                    "mehotd_name"         => $this->input->post('method_name'),
                    "remarks"             => $this->input->post('remarks'),
                    "status"              => $this->input->post('status_value'),
                    "date_created"        => Date('Y-m-d H:i:s'),
                    "date_modified"       => Date('Y-m-d H:i:s'),
                    "user_id"             => $this->session->userdata('id'),
                    "ip_address"          => $this->input->ip_address());

        $insert_id=$this->Hospital_mdl->Insert_Discount_Method_HDM1($data);

        $data1=array("merchant_id"       => 1,
                      "method_id"         => $this->db->insert_id(),
                      "category_id"       => $this->input->post('primary_cat'),
                      "sub_category_id"   => $this->input->post('secondry_cat'),
                      "product_id"        => $this->input->post('product_type'),
                      "discount_type"     => $this->input->post('discount_type'),
                      "discount_value"    => $this->input->post('discount_value'),
                      "date_created"      => Date('Y-m-d H:i:s'),
                      "date_modified"     => Date('Y-m-d H:i:s'),
                      "user_id"           => $this->session->userdata('id'),
                      "ip_address"        => $this->input->ip_address());
          
        $discount_method_item_array=array();
        
        foreach ($data1['category_id'] as $key => $value) 
        {  
           $discount_method_item_array[$key]['merchant_id']=$data1['merchant_id'];
           $discount_method_item_array[$key]['method_id']=$data1['method_id'];
           $discount_method_item_array[$key]['category_id']=$value;
           $discount_method_item_array[$key]['sub_category_id']=$data1['sub_category_id'][$key];
           $discount_method_item_array[$key]['product_id']=$data1['product_id'][$key];
           $discount_method_item_array[$key]['discount_type']=$data1['discount_type'][$key];
           $discount_method_item_array[$key]['discount_value']=$data1['discount_value'][$key];
           $discount_method_item_array[$key]['date_created']=$data1['date_created'];
           $discount_method_item_array[$key]['date_modified']=$data1['date_modified'];
           $discount_method_item_array[$key]['user_id']=$data1['user_id'];
           $discount_method_item_array[$key]['ip_address']=$data1['ip_address'];
        }
        //print_r($discount_method_item_array);
        $this->Hospital_mdl->Insert_Discount_Method_Items_HDM1($discount_method_item_array);
        redirect("hospitaldiscount/index");
      }
    }

    //Delete Hospital_Ward
    public function Delete_Hospital_Ward_Cntrl_HDM1()
    {
      $id=$this->input->post('id');
      $this->Hospital_mdl->Delete_Discount_Method_Mdl_HDM1($id);
      redirect("hospitaldiscount/index");
    }
    //Delete Hospital_Ward
    public function Status_Update_Hospital_Discount_Method_Cntrl_HDM1()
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
      
      $this->Hospital_mdl->Status_Update_Hospital_Method_Mdl_HDM1($id,$data);
      redirect("hospitaldiscount/index");
    }
  //---END--------HOSPITAL DISCOUNT METHOD INDEX VIEW -------------------------------------------
  //---START--------HOSPITAL DISCOUNT METHOD ADD VIEW -------------------------------------------
    public function Load_Hospital_Discount_Modal_HDM_ADD()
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
            redirect(site_url('hospitaldiscount/index'));

            $id=$this->input->post('id');
            $data['discount_Data']=$this->Hospital_mdl->Get_Discount_Method_Record_HDM_ADD($id);
            
            $data['P_Category_Array'] = $this->Hospital_mdl->Get_Primary_Category_Record_HDM_ADD();
            $data['S_Category_Array'] = $this->Hospital_mdl->Get_Secondary_Category_Record_HDM_ADD();

            $data['Product_Array'] = $this->Hospital_mdl->Get_Products_Record_HDM_ADD();
            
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

            $this->load->view('hospital/hospital_discount_view',$data);
         }
  }
    //on change primary category value
    public function onchange_p_category_edit() 
    {
        $cat_id=$this->input->post('s_category');

        if(isset($cat_id))
        {
            $data['s_cat_list']=$this->Hospital_mdl->Get_Secondary_Category_Record_HDM_ADD($cat_id);
            echo json_encode($data['s_cat_list']);
        }   
    }
    //on change secondry category value
    public function onchange_s_category_edit() 
    {
        $prod_id=$this->input->post('product_val');

        if(isset($prod_id))
        {
            $data['product_list']=$this->Hospital_mdl->Get_Products_Record_HDM_ADD($prod_id);
            echo json_encode($data['product_list']);
        }
    }  
    

  //---END--------HOSPITAL DISCOUNT METHOD ADD VIEW -------------------------------------------

//---START---HOSPITAL DISCOUNT METHOD UPDATE VIEW -------------------------------------------

    public function Load_Hospital_Discount_Modal_HDM_UPDATE()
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
            redirect(site_url('hospitaldiscount/index'));

            $id=$this->input->post('id');
            
            $data['discount_Data']=$this->Hospital_mdl->Get_Discount_Method_Record_HDM_UPDATE($id);

            $data['P_Category_Array'] = $this->Hospital_mdl->Get_Primary_Category_Record_HDM_UPDATE();
            $data['S_Category_Array'] = $this->Hospital_mdl->Get_Secondary_Category_Record_HDM_UPDATE();
            $data['Product_Array'] = $this->Hospital_mdl->Get_Products_Record_HDM_UPDATE();
            $data['select_discount_item']=$this->Hospital_mdl->select_discount_item_HDM_UPDATE($id);
            $data['hospital_category'] = $this->Hospital_mdl->get_hospital_category();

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

            $this->load->view('hospital/hospital_discount_update',$data);
         }
  }
    //on change primary category value
    public function onchange_p_category_HDM_UPDATE() 
    {
        $cat_id=$this->input->post('s_category');

        if(isset($cat_id))
        {
            $data['s_cat_list']=$this->Hospital_mdl->Get_Secondary_Category_Record_OnChng_HDM_UPDATE($cat_id);
            echo json_encode($data['s_cat_list']);
        }   
    }
    //on change secondry category value
    public function onchange_s_category_HDM_UPDATE() 
    {
        $prod_id=$this->input->post('product_val');

        if(isset($prod_id))
        {
            $data['product_list']=$this->Hospital_mdl->Get_Products_Record_OnChng_HDM_UPDATE($prod_id);
            echo json_encode($data['product_list']);
        }
    }

   //discount method type
  public function discount_method_type_HDM_UPDATE()
  {

      $discount_method_id=$this->input->post('discount_method_id');
      $discount_product_id=$this->input->post('discount_product_id');
      $discount_type_data=$this->Hospital_mdl->get_method_type_HDM_UPDATE($discount_method_id,$discount_product_id);
      echo json_encode($discount_type_data);
  }  
    //Update Hospital_Ward
  public function Update_Discount_Method_Cntrl_HDM_UPDATE()
  {
    $id=$this->input->post('id');
    
    $method_name=$this->input->post('method_name');

    $method_data=$this->Hospital_mdl->Update_method_name_HDM_UPDATE($id,$method_name);
    if(!$method_data=="")
    {
        $method_data=0;
        echo json_encode($method_data);
    }
    else
    {
      $data_tbl_1 = array("mehotd_name"  => $this->input->post('method_name'),
                          "remarks"             => $this->input->post('remarks'),
                          "status"              => $this->input->post('status_value'),
                          "date_modified"       => Date('Y-m-d H:i:s'),
                          "ip_address"          => $this->input->ip_address());
 
      $this->Hospital_mdl->Update_Discount_Method_mdl_HDM_UPDATE($id,$data_tbl_1);

      $data_tbl_2 = array("merchant_id"       => 1,
                          "method_id"         => $id,
                          "category_id"      => $this->input->post('primary_cat'),
                          "sub_category_id"  => $this->input->post('secondry_cat'),
                          "product_id"       => $this->input->post('product_type'),
                          "discount_type"    => $this->input->post('discount_type'),
                          "discount_value"   => $this->input->post('discount_value'),
                          "date_created"      => Date('Y-m-d H:i:s'),
                          "date_modified"     => Date('Y-m-d H:i:s'),
                          "user_id"           => $this->session->userdata('id'),
                          "ip_address"        => $this->input->ip_address());

      $discount_method_item_array=array();
        
      foreach ($data_tbl_2['category_id'] as $key => $value) 
      {  
         $discount_method_item_array[$key]['method_id']=$id;
         $discount_method_item_array[$key]['category_id']=$value;
         $discount_method_item_array[$key]['sub_category_id']=$data_tbl_2['sub_category_id'][$key];
         $discount_method_item_array[$key]['product_id']=$data_tbl_2['product_id'][$key];
         $discount_method_item_array[$key]['discount_type']=$data_tbl_2['discount_type'][$key];
         $discount_method_item_array[$key]['discount_value']=$data_tbl_2['discount_value'][$key];
         $discount_method_item_array[$key]['date_modified']=$data_tbl_2['date_modified'];
         $discount_method_item_array[$key]['ip_address']=$data_tbl_2['ip_address'];
      }

      $this->Hospital_mdl->Update_Discount_Method_Items_mdl_HDM_UPDATE($id,$discount_method_item_array);
      redirect("hospitaldiscount/index");
    }
  }

//---END---HOSPITAL DISCOUNT METHOD UPDATE VIEW -------------------------------------------
  //---start---hospitals login page-------------------------------------------

  //-----------select * from table---------------------
  public function Load_Hospital_Admin_LogIn_HAL()
  {
    if(isset($_SESSION['hospital']['hospital_name'])=="" && isset($_SESSION['hospital']['hospital_email'])=="")
    { 
      $this->load->view('hospital/hospital_user_login');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "hospital";
      
      $id=$_SESSION['hospital']['hosp_id'];
      
      $data['order_list']=$this->Hospital_mdl->get_all_order($id);
      $data['driver_data']=$this->Hospital_mdl->get_driver_data();

      $data['order_hospital_data_all_count']=$this->Hospital_mdl->get_order_hospital_data_all_count($id);
      $data['order_hospital_pending_data']=$this->Hospital_mdl->get_order_hospital_pending_data($id);
      $data['order_hospital_onroute_data']=$this->Hospital_mdl->get_order_hospital_onroute_data($id);
      $data['order_hospital_onrent_data']=$this->Hospital_mdl->get_order_hospital_onrent_data($id);
      $data['order_hospital_fault_data']=$this->Hospital_mdl->get_order_hospital_fault_data($id);
      $data['order_hospital_pickup_data']=$this->Hospital_mdl->get_order_hospital_pickup_data($id);
      $data['order_hospital_cancel_data']=$this->Hospital_mdl->get_order_hospital_cancel_data($id);
      $data['order_hospital_completed_data']=$this->Hospital_mdl->get_order_hospital_completed_data($id);
      $data['notification']=admin_notification($_SESSION['hospital']['hosp_id'],'H');


      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('hospital/hospital_dashboard');
    }
  }

  public function Load_Hospital_Order_View()
  {
    if($_SESSION['hospital']['hospital_name']=="" && $_SESSION['hospital']['hospital_email']=="")
    { 
      redirect('hospitals');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "hospital";
      
      $id=$_SESSION['hospital']['hosp_id'];
      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']))
        redirect(site_url('hospitals'));
          
      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");

      $data['hospital_id'] = $this->Hospital_mdl->view_hospital_data();
      $data['ward_data'] = $this->Order_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Order_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Order_mdl->get_order_item($order_id);
      $data['main_order'] = $this->Order_mdl->get_main_order($order_id);
      $data['date_format']= $this->fetchdataview->get_date_format();
      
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

      $data['notification']=admin_notification($_SESSION['hospital']['hosp_id'],'H');
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('hospital/hospital_dashboard_view');
    }
  }

  public function Login_Check_Point_HAL()
  {
    
    
    $chk_name= $this->input->post('u_name');
    $chk_pswrd= $this->input->post('p_word');

    $chk_db_result= $this->Hospital_mdl->select_logger_data_HAL($chk_name);

    if(!$chk_db_result=="")
    { 
      $Get_Admin_id   = $chk_db_result[0]['admin_id'];
      $Get_Hosp_id    = $chk_db_result[0]['hosp_id'];
      $hosp_cat_id    = $chk_db_result[0]['hospital_category_id'];
      $Get_Name       = $chk_db_result[0]['hospital_admin_fname'];
      $Get_Email      = $chk_db_result[0]['hospital_admin_email'];
      $Get_Password   = $chk_db_result[0]['hospital_admin_password'];
      $Get_Status     = $chk_db_result[0]['status'];
      $Temp_Get_Password = $chk_db_result[0]['temp_hospital_admin_password'];
      if($Get_Status==1)
      {
        $decoded_pswrd = $this->encrypt->decode($Get_Password);
        $Temp_decoded_pswrd = $this->encrypt->decode($Temp_Get_Password);

        if($decoded_pswrd==$chk_pswrd)
        {
        //----start-------session code here----------------------------------
          $sesson_array = array('admin_id'      => $Get_Admin_id,
                                'hosp_id'       => $Get_Hosp_id,
                                'hosp_cat_id'   => $hosp_cat_id,
                                'hospital_name' => $Get_Name,
                                'hospital_email'=> $Get_Email,
                                'user_type'     => "hospital");
          $_SESSION['hospital'] = $sesson_array;

          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "hospital";
          
          $server=$_SERVER['HTTP_USER_AGENT'];
          $browser_name=explode("/",$server);

          $array_data=array("merchant_id"       => 1,
                            "user_type"         => $_SESSION['hospital']['user_type'],
                            "user_id"           => $_SESSION['hospital']['admin_id'],
                            "log_in_date_time"  => Date('Y-m-d H:i:s'),
                            "log_out_date_time" => Date('Y-m-d H:i:s'),
                            "browser_name"      => $browser_name[2],
                            "device_id"         => $_SERVER['HTTP_USER_AGENT'] . "\n\n",
                            "ip"                => $this->input->ip_address());

          $insert_id=$this->Hospital_mdl->Insert_Hospital_Log_Mdl_HAL($array_data);
          $update_temp_hospital_password=$this->Hospital_mdl->update_temp_hospital_password($Get_Admin_id);

          unset($_SESSION['hosp_User_log_id_now']);
          $_SESSION["hosp_User_log_id_now"] = $insert_id;

          //----end-------session code here----------------------------------
          $chk_db_result=2;
          echo json_encode($chk_db_result);
        }
        else if($Temp_decoded_pswrd==$chk_pswrd)
        {
        //----start-------session code here----------------------------------
          $sesson_array = array('admin_id'      => $Get_Admin_id,
                                'hosp_id'       => $Get_Hosp_id,
                                'hosp_cat_id'   => $hosp_cat_id,
                                'hospital_name' => $Get_Name,
                                'hospital_email'=> $Get_Email,
                                'user_type'     => "hospital");
          $_SESSION['hospital'] = $sesson_array;

          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "hospital";
          
          $server=$_SERVER['HTTP_USER_AGENT'];
          $browser_name=explode("/",$server);

          $array_data=array("merchant_id"       => 1,
                            "user_type"         => $_SESSION['hospital']['user_type'],
                            "user_id"           => $_SESSION['hospital']['admin_id'],
                            "log_in_date_time"  => Date('Y-m-d H:i:s'),
                            "log_out_date_time" => Date('Y-m-d H:i:s'),
                            "browser_name"      => $browser_name[2],
                            "device_id"         => $_SERVER['HTTP_USER_AGENT'] . "\n\n",
                            "ip"                => $this->input->ip_address());

          $insert_id=$this->Hospital_mdl->Insert_Hospital_Log_Mdl_HAL($array_data);

          $encrypt_password=$this->encrypt->encode($chk_pswrd);
          $update_temp_hospital_password=$this->Hospital_mdl->update_hospital_password($Get_Admin_id,$encrypt_password);

          unset($_SESSION['hosp_User_log_id_now']);
          $_SESSION["hosp_User_log_id_now"] = $insert_id;

          //----end-------session code here----------------------------------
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
  public function view_Profile_HAL()
  {
    unset($_SESSION['current_user']);
    $_SESSION["current_user"] = "hospital";

    redirect("hospitals/profile");
  }
  
  public function logout_HAL()
  {
    

    $log_id=$_SESSION["hosp_User_log_id_now"];
    
    $data=array("log_out_date_time" => Date('Y-m-d H:i:s'));

    $this->Hospital_mdl->Update_Hospital_Log_Mdl_HAL($log_id,$data);

    unset($_SESSION['hospital']);
    redirect("hospitals");
  }

  //---end---hospitals login page-------------------------------------------
  
//---start---hospitals Profile page-------------------------------------------
public function Load_Hospital_User_Profile_LHU()
  { 
    if($_SESSION['hospital']['hospital_name']=="" && $_SESSION['hospital']['hospital_email']=="")
    { 
      redirect('hospitals');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "hospital";
      
      $id=$_SESSION['hospital']['hosp_id'];

     $data['Hospital_Main']=$this->Hospital_mdl->Get_Hospital_View_Record_LHU($id);
     $data['Hospital_Admin']=$this->Hospital_mdl->Get_Hospital_View_Admin_LHU($id);
     $data['Hospital_Category_Array'] = $this->Hospital_mdl->Get_Hospital_Category_Record_LHU();
     $data['order_hospital_data'] = $this->Hospital_mdl->Get_Order_Hospital();
     $data['ward_user_data'] = $this->Hospital_mdl->get_ward_user();

     $data['Ward_Array'] = $this->Hospital_mdl->Get_Ward_Record_LHU();
     $data['Ward_Items_Array'] = $this->Hospital_mdl->Get_Ward_Items_Record_LHU($id);
     $data['notification']=admin_notification($_SESSION['hospital']['hosp_id'],'H');
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('hospital/hospital_user_profile');
    }
  }
  public function Update_Hospital_Tbl_Cntrl_LHU()
  {
    $is_scalable_value = $this->input->post('is_scalable_value');

    $Hospital_User_Id = $this->input->post('Hospital_User_Id');
    $Hospital_Id = $this->input->post('Hospital_Id');

    if($is_scalable_value==1)
    {
      $password = $this->encrypt->encode($this->input->post('new_password'));

      $array_Hospital_Admin=array(
        "merchant_id"               => 1,
        "hospital_admin_fname"      => $this->input->post('admin_f_name'),
        "hospital_admin_lname"      => $this->input->post('admin_l_name'),
        "hospital_admin_contact"    => $this->input->post('admin_contact'),
        "hospital_admin_password"   => $password,
        "hospital_attn_name"        => $this->input->post('admin_attn_name'),
        "date_modified"             => Date('Y-m-d H:i:s'),
        "user_id"                   => $_SESSION['hospital']['hosp_id'],
        "ip_address"                => $this->input->ip_address());

      $this->Hospital_mdl->Update_Hospital_Admin_Mdl_LHU($Hospital_User_Id,$Hospital_Id,$array_Hospital_Admin);

    }
    else
    {
      $array_Hospital_Admin=array(
        "merchant_id"               => 1,
        "hospital_admin_fname"      => $this->input->post('admin_f_name'),
        "hospital_admin_lname"      => $this->input->post('admin_l_name'),
        "hospital_admin_contact"    => $this->input->post('admin_contact'),
        "hospital_attn_name"        => $this->input->post('admin_attn_name'),
        "date_modified"             => Date('Y-m-d H:i:s'),
        "user_id"                   => $_SESSION['hospital']['hosp_id'],
        "ip_address"                => $this->input->ip_address());

      $this->Hospital_mdl->Update_Hospital_Admin_Mdl_LHU($Hospital_User_Id,$Hospital_Id,$array_Hospital_Admin);
    }
  }  

//---START---HOSPITAL MANAGE WARDS-------------------------------------------

public function Load_Hospital_Manage_Ward_LHMW()
  { 
    if($_SESSION['hospital']['hospital_name']=="" && $_SESSION['hospital']['hospital_email']=="")
    { 
      redirect('hospitals');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "hospital";
      
      $id=$_SESSION['hospital']['hosp_id'];

      $data['Hospital_Main']=$this->Hospital_mdl->Get_Hospital_View_Record_LHMW($id);
      $data['Hospital_Admin']=$this->Hospital_mdl->Get_Hospital_View_Admin_LHMW($id);
      $data['Hospital_Category_Array'] = $this->Hospital_mdl->Get_Hospital_Category_Record_LHMW();
      $data['Ward_Array'] = $this->Hospital_mdl->Get_Ward_Record_LHMW();
      $data['Ward_Items_Array'] = $this->Hospital_mdl->Get_Ward_Items_Record_LHMW($id);
      
      $data['hospital_ward_record'] = $this->Hospital_mdl->hospital_ward_record_HW();
      $data['order_ward_record'] = $this->Hospital_mdl->order_ward_record_HW();
      $data['notification']=admin_notification($_SESSION['hospital']['hosp_id'],'H');
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('hospital/hospital_user_manageward');
    }
  }
  //Update Hospital Tbl
  public function Update_Hospital_Tbl_Cntrl_LHMW()
  {
    $id = $this->input->post('id');

      //-----Start Hospital Table Record Array----------------------------------------------------
      $array_Hospial_Main=array(
                          "merchant_id"               => 1,
                          "ward_json"                 => $this->input->post('json_ward_final'),
                          "date_modified"             => Date('Y-m-d H:i:s'),
                          "user_id"                   => $this->session->userdata('id'),
                          "ip_address"                => $this->input->ip_address(),
                         );
      $this->Hospital_mdl->Update_Hospital_Tbl_Mdl_LHMW($id,$array_Hospial_Main);
      //-----End Hospital Table Record Array-----------------------------------------------------------

      //-----Start Here Ward Items Detail Add Array---------------------------------------------------
      $array_Ward_Detail = array(
                          "merchant_id"               => 1,
                          "ward_id"                   => $this->input->post('ward_items_id'),
                          "bed_name"                  => $this->input->post('ward_item_array'),
                          "date_modified"             => Date('Y-m-d H:i:s'),
                          "ip_address"                => $this->input->ip_address()
                         );
      $array_Ward_Item_Detail = array();
      
      foreach($array_Ward_Detail['ward_id'] as $key => $value) 
        {  
          $array_Ward_Item_Detail[$key]['merchant_id']    = 1;
          $array_Ward_Item_Detail[$key]['hospital_id']    = $this->input->post('id');
          $array_Ward_Item_Detail[$key]['ward_id']        = $value;
          $array_Ward_Item_Detail[$key]['bed_name']       = $array_Ward_Detail['bed_name'][$key];
          $array_Ward_Item_Detail[$key]['date_modified']  = Date('Y-m-d H:i:s');
          $array_Ward_Item_Detail[$key]['user_id']        = $this->session->userdata('id');
          $array_Ward_Item_Detail[$key]['ip_address']     = $this->input->ip_address();
        }
      $this->Hospital_mdl->Update_Ward_Items_Mdl_LHMW($id,$array_Ward_Item_Detail);
      //-----End Here Ward Items Detail Add Array-----------------------------------------------------    
  }
//---END---HOSPITAL MANAGE WARDS-------------------------------------------

//---START---HOSPITAL ADD USER-------------------------------------------


  //Insert Hospital
  //Insert Hospital
  public function Insert_Hospital_Cntrl_AU()
  {
    $chk_email= $this->input->post('admin_email');
    $chk_email_in= $this->Hospital_mdl->select_email_from_AU($chk_email);

    $chk_first_name= $this->input->post('admin_name');
    $chk_first_name_in= $this->Hospital_mdl->select_name_from_AU($chk_first_name);
    
    if(!$chk_email_in=="")
    { 
      $chk_email_in=1;
      echo json_encode($chk_email_in);
    }
    else if(!$chk_first_name_in=="")
    { 
      $chk_first_name_in=2;
      echo json_encode($chk_first_name_in);
    }
    else
    {
      
      //-----Start Here Hospital Detail Add Array----------------------
      $array_Hospital_Detail=array(
                "merchant_id"               => 1,
                "hospital_category_id"      => $this->input->post('hospital_category'),
                "hospital_name"             => $this->input->post('hospital_name'),
                "address"                   => $this->input->post('hospital_address'),
                "remarks"                   => $this->input->post('remarks'),
                "status"                    => $this->input->post('status'),
                "ward_json"                 => $this->input->post('json_ward_final'),
                "contact_json"              => $this->input->post('json_contact_final'),
                "date_created"              => Date('Y-m-d H:i:s'),
                "date_modified"             => Date('Y-m-d H:i:s'),
                "user_id"                   => $this->session->userdata('id'),
                "ip_address"                => $this->input->ip_address());
      
      //-------------------id---------------------------------------------
      //$this->hospital_mdl->Insert_Hospital_Mdl($array_Hospital_Detail);
      $insert_id=$this->Hospital_mdl->Insert_Hospital_Mdl_AU($array_Hospital_Detail);
      //-------------------id---------------------------------------------

      //-----End Here Hospital Detail Add Array----------------------

      //-----Start Here Ward Items Detail Add Array----------------------
      $array_Ward_Detail=array(
                "merchant_id"               => 1,
                "hospital_id"               => $this->db->insert_id(),
                "ward_id"                   => $this->input->post('ward_items_id'),
                "bed_name"                  => $this->input->post('ward_items_array'),
                "date_created"              => Date('Y-m-d H:i:s'),
                "date_modified"             => Date('Y-m-d H:i:s'),
                "user_id"                   => $this->session->userdata('id'),
                "ip_address"                => $this->input->ip_address());

        $array_Ward_Item_Detail=array();
      
        foreach ($array_Ward_Detail['ward_id'] as $key => $value) 
        {  
           $array_Ward_Item_Detail[$key]['merchant_id']=$array_Ward_Detail['merchant_id'];
           $array_Ward_Item_Detail[$key]['hospital_id']=$array_Ward_Detail['hospital_id'];
           $array_Ward_Item_Detail[$key]['ward_id']=$value;
           $array_Ward_Item_Detail[$key]['bed_name']=$array_Ward_Detail['bed_name'][$key];
           $array_Ward_Item_Detail[$key]['date_created']=$array_Ward_Detail['date_created'];
           $array_Ward_Item_Detail[$key]['date_modified']=$array_Ward_Detail['date_modified'];
           $array_Ward_Item_Detail[$key]['user_id']=$array_Ward_Detail['user_id'];
           $array_Ward_Item_Detail[$key]['ip_address']=$array_Ward_Detail['ip_address'];
        }
        $this->Hospital_mdl->Insert_Ward_Items_Mdl_AU($array_Ward_Item_Detail);
        //-----End Here Ward Items Detail Add Array----------------------------

        //-----Start Here Hospital Admin Detail Add Array----------------------
      $password = $this->encrypt->encode($this->input->post('admin_password'));
      
      $array_Hospital_Admin=array(
                "merchant_id"               => 1,
                "hospital_id"               => $array_Ward_Detail['hospital_id'],
                "hospital_admin_fname"       => $this->input->post('admin_name'),
                "hospital_admin_contact"    => $this->input->post('admin_contact'),
                "hospital_admin_email"      => $this->input->post('admin_email'),
                //"hospital_admin_password"   => $this->input->post('admin_password'),
                "hospital_admin_password"   => $password,
                "date_created"              => Date('Y-m-d H:i:s'),
                "date_modified"             => Date('Y-m-d H:i:s'),
                "user_id"                   => $this->session->userdata('id'),
                "ip_address"                => $this->input->ip_address());
      $this->Hospital_mdl->Insert_Hospital_Admin_Mdl_AU($array_Hospital_Admin);

      //-----End Here Hospital Admin Detail Add Array----------------------
      
      //---start For Decode Password-------------------------------------------
      //$key='REDACTED';
      //$password = $this->encrypt->decode($this->input->post('txt_password'),$key);
      //---start For Decode Password-------------------------------------------    
    }
  }
   //Status Update Hospital_Ward
    public function Status_Update_Hospital_Tbl_Cntrl_AU()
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
      
      $this->Hospital_mdl->Status_Update_Hospital_Tbl_Mdl_AU($id,$data);
      redirect("hospital/index");
    }
    //Delete Hospital_Ward
    public function Delete_Hospital_Tbl_Cntrl_AU()
    {
      $id=$this->input->post('id');

      $data=array("delete_item"=> 1);

      $this->Hospital_mdl->Delete_Hospital_Tbl_Mdl_AU($id,$data);
      redirect("hospital/index");
    }


    public function Load_Hospital_View_Record_AU()
  { 
       if($_SESSION['hospital']['hospital_name']=="" && $_SESSION['hospital']['hospital_email']=="")
       { 
            redirect('hospitals');
       }
        else
       {
            unset($_SESSION['current_user']);
            $_SESSION["current_user"] = "hospital";

            $id=$this->input->post('id');
              
            $data['Hospital_Main']=$this->Hospital_mdl->Get_Hospital_View_Record_VR($id);
            $data['Hospital_Admin']=$this->Hospital_mdl->Get_Hospital_View_Admin_VR($id);
            $data['Hospital_Category_Array'] = $this->Hospital_mdl->Get_Hospital_Category_Record_VR();
            $data['Ward_Array'] = $this->Hospital_mdl->Get_Ward_Record_VR();
            $data['Ward_Items_Array'] = $this->Hospital_mdl->Get_Ward_Items_Record_VR($id);
            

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
            $data['notification']=admin_notification($_SESSION['hospital']['hosp_id'],'H');
            
         }
  }


   public function Load_Hospital_Edit_Record_AU()
    { 
       if($_SESSION['hospital']['hospital_name']=="" && $_SESSION['hospital']['hospital_email']=="")
       { 
        redirect('hospitals');
       }
        else
       {
          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "hospital";
          
          if(!isset($_POST['id']))
          redirect(site_url('hospital/index'));

          $id=$this->input->post('id');

          $data['Hospital_Main']=$this->Hospital_mdl->Get_Hospital_View_Record_ER($id);
          $data['Hospital_Admin']=$this->Hospital_mdl->Get_Hospital_View_Admin_ER($id);
          $data['Hospital_Category_Array'] = $this->Hospital_mdl->Get_Hospital_Category_Record_ER();
          $data['Ward_Array'] = $this->Hospital_mdl->Get_Ward_Record_ER();
          $data['Ward_Items_Array'] = $this->Hospital_mdl->Get_Ward_Items_Record_ER($id);
          
          $data['Check_Bed_Use_Status']  = $this->Hospital_mdl->Check_Bed_Use_Status_Mdl();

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
          $data['notification']=admin_notification($_SESSION['hospital']['hosp_id'],'H');
          $this->load->view('layout/admin_header',$data);
          $this->load->view('layout/admin_sidebar');

          $this->load->view('hospital/hospital_main_update',$data);
       }
    }
  //---END---HOSPITAL ADD USER------------------------------------------------

  //---START---HOSPITAL UPDATE USER-------------------------------------------
  
  public function Update_Hospital_User_Update_Record()
  {
    $admin_id = $this->input->post('hosp_admin_id');

    $chk_email= $this->input->post('admin_email');
    $chk_email_in= $this->Hospital_mdl->select_email_from_ER($admin_id,$chk_email);

    $chk_first_name= $this->input->post('admin_name');
    $chk_first_name_in= $this->Hospital_mdl->select_name_from_ER($admin_id,$chk_first_name);
    
    if(!$chk_email_in=="")
    { 
      $chk_email_in=1;
      echo json_encode($chk_email_in);
    }
    else if(!$chk_first_name_in=="")
    { 
      $chk_first_name_in=2;
      echo json_encode($chk_first_name_in);
    }
    else
    {
      $id = $this->input->post('id');

      

      //-----Start Hospital Table Record Array----------------------------------------------------
      $array_Hospial_Main=array(
                          "merchant_id"               => 1,
                          "hospital_category_id"      => $this->input->post('hospital_category'),
                          "hospital_name"             => $this->input->post('hospital_name'),
                          "address"                   => $this->input->post('hospital_address'),
                          "remarks"                   => $this->input->post('remarks'),
                          "status"                    => $this->input->post('status'),
                          "ward_json"                 => $this->input->post('json_ward_final'),
                          "contact_json"              => $this->input->post('json_contact_final'),
                          "date_modified"             => Date('Y-m-d H:i:s'),
                          "user_id"                   => $this->session->userdata('id'),
                          "ip_address"                => $this->input->ip_address(),
                         );
      $this->Hospital_mdl->Update_Hospital_Tbl_Mdl_ER($id,$array_Hospial_Main);
      //-----End Hospital Table Record Array-----------------------------------------------------------

      //-----Start Hospital Admin Record Array---------------------------------------------------------
      $password = $this->encrypt->encode($this->input->post('admin_password'));
      $array_Hospital_Admin=array(
                "merchant_id"               => 1,
                "hospital_admin_fname"       => $this->input->post('admin_name'),
                "hospital_admin_contact"    => $this->input->post('admin_contact'),
                "hospital_admin_email"      => $this->input->post('admin_email'),
                "hospital_admin_password"   => $password,
                "date_modified"             => Date('Y-m-d H:i:s'),
                "user_id"                   => $this->session->userdata('id'),
                "ip_address"                => $this->input->ip_address(),
            );
      $data = $this->Hospital_mdl->Update_Hospital_Admin_Mdl_ER($id,$array_Hospital_Admin);
      //-----End Hospital Admin Record Array----------------------------

      //-----Start Here Ward Items Detail Add Array---------------------

      

      $array_Ward_Detail = array(
                          "merchant_id"               => 1,
                          "ward_id"                   => $this->input->post('ward_items_id'),
                          "bed_name"                  => $this->input->post('ward_item_array'),
                          "date_modified"             => Date('Y-m-d H:i:s'),
                          "ip_address"                => $this->input->ip_address()
                         );
      $array_Ward_Item_Detail = array();
      
      foreach($array_Ward_Detail['ward_id'] as $key => $value) 
      {  
        $array_Ward_Item_Detail[$key]['merchant_id']    = 1;
        $array_Ward_Item_Detail[$key]['hospital_id']    = $this->input->post('id');
        $array_Ward_Item_Detail[$key]['ward_id']        = $value;
        $array_Ward_Item_Detail[$key]['bed_name']       = $array_Ward_Detail['bed_name'][$key];
      }
      $this->Hospital_mdl->Update_Ward_Items_Mdl_ER($id,$array_Ward_Item_Detail);


      //-----End Here Ward Items Detail Add Array-----------------------------------------------------    
    }
  }
  
  //---END---HOSPITAL UPDATE USER-------------------------------------------
  public function Auto_Login_Check_Point_HAL()
  {
    $chk_name= $this->input->post('u_name');
    //$chk_pswrd= $this->input->post('p_word');
    $chk_pswrd= $this->encrypt->decode($this->input->post('p_word'));

    $chk_db_result= $this->Hospital_mdl->select_logger_data_HAL($chk_name);

    if(!$chk_db_result=="")
    { 
      $Get_Admin_id   = $chk_db_result[0]['admin_id'];
      $Get_Hosp_id    = $chk_db_result[0]['hosp_id'];
      $hosp_cat_id    = $chk_db_result[0]['hospital_category_id'];
      $Get_Name       = $chk_db_result[0]['hospital_admin_fname'];
      $Get_Email      = $chk_db_result[0]['hospital_admin_email'];
      $Get_Password   = $chk_db_result[0]['hospital_admin_password'];
      $Get_Status     = $chk_db_result[0]['status'];

     // if($Get_Status==1)
     // {
        $decoded_pswrd = $this->encrypt->decode($Get_Password);

        if($decoded_pswrd==$chk_pswrd)
        {
        //----start-------session code here----------------------------------
          $sesson_array = array('admin_id'      => $Get_Admin_id,
                                'hosp_id'       => $Get_Hosp_id,
                                'hosp_cat_id'   => $hosp_cat_id,
                                'hospital_name' => $Get_Name,
                                'hospital_email'=> $Get_Email,
                                'user_type'     => "hospital");
          $_SESSION['hospital'] = $sesson_array;

          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "hospital";
          
          $server=$_SERVER['HTTP_USER_AGENT'];
          $browser_name=explode("/",$server);

          $array_data=array("merchant_id"       => 1,
                            "user_type"         => $_SESSION['hospital']['user_type'],
                            "user_id"           => $_SESSION['hospital']['admin_id'],
                            "log_in_date_time"  => Date('Y-m-d H:i:s'),
                            "log_out_date_time" => Date('Y-m-d H:i:s'),
                            "browser_name"      => $browser_name[2],
                            "device_id"         => $_SERVER['HTTP_USER_AGENT'] . "\n\n",
                            "ip"                => $this->input->ip_address());

          $insert_id=$this->Hospital_mdl->Insert_Hospital_Log_Mdl_HAL($array_data);
          $update_temp_hospital_password=$this->Hospital_mdl->update_temp_hospital_password($Get_Admin_id);

          unset($_SESSION['hosp_User_log_id_now']);
          $_SESSION["hosp_User_log_id_now"] = $insert_id;

          //----end-------session code here----------------------------------

          redirect("hospitals");
       // }
      }
    }
  }
  public function Insert_Hospital_UserWise_Cntrl() 
  {
    $chk_email= $this->input->post('user_email');
    $chk_email_in= $this->Hospital_mdl->select_email_from_UserWise($chk_email);

    $chk_first_name= $this->input->post('user_first_name');
    $chk_first_name_in= $this->Hospital_mdl->select_first_name_from_UserWise($chk_first_name);
    
    if(!$chk_email_in=="")
    { 
      $chk_email_in=1;
      echo json_encode($chk_email_in);
    }
    else if(!$chk_first_name_in=="")
    { 
      $chk_first_name_in=2;
      echo json_encode($chk_first_name_in);
    }
    else
    {
      $password = $this->encrypt->encode($this->input->post('password_show'));
    
      $array_data=array(
              "hospital_id"       => $this->input->post('hospital_id'),
              "ward_id"           => $this->input->post('ward_id'),
              "firstname"         => $this->input->post('user_first_name'),
              "lastname"          => $this->input->post('user_last_name'),
              "address"           => $this->input->post('user_address'),
              "dob"               => $this->input->post('user_dob'),
              "contact"           => $this->input->post('user_contact'),
              "email"             => $this->input->post('user_email'),
              //"password"        => $this->input->post('password_show'),
              "password"          => $password,
              "remarks"           => $this->input->post('user_remarks'),
              "status"            => $this->input->post('a_status'),

              "date_created"      => Date('Y-m-d H:i:s'),
              "date_modified"     => Date('Y-m-d H:i:s'),
              "user_id"           => $_SESSION['hospital']['admin_id'],
              "merchant_id"       => 1,
              "ip_address"        => $this->input->ip_address());
      //print_r($array_data);

      $this->Hospital_mdl->Insert_Hospital_UserWise_Mdl($array_data);
    }
  }
  public function Load_Hospital_Add_User_AU()
  { 
    if($_SESSION['hospital']['hospital_name']=="" && $_SESSION['hospital']['hospital_email']=="")
    { 
      redirect('hospitals');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "hospital";

      $id=$_SESSION['hospital']['hosp_id'];
      
      $data['Get_Hospital_Wards'] = $this->Hospital_mdl->Get_Hospital_Wards($id);
      $data['Hospital_Record'] = $this->Hospital_mdl->Get_Hospital_Record_UserWise($id);
      $data['Ward_User_Record'] = $this->Hospital_mdl->Get_Ward_UserWise_Record($id) ;
      $data['date_format']=$this->Hospital_mdl->get_date_format();
      $data['notification']=admin_notification($_SESSION['hospital']['hosp_id'],'H');
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('hospital/hospital_user_add');
    }
  }
  public function Load_Hospital_User_Update_Record()
  {
    if($_SESSION['hospital']['hospital_name']=="" && $_SESSION['hospital']['hospital_email']=="")
    { 
      redirect('hospitals');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "hospital";
          
      $id=$this->input->post('id');

      $data['Ward_User_Record'] = $this->Hospital_mdl->Get_Ward_User_Record_Update($id);
      $data['Hospital_Record'] = $this->Hospital_mdl->Get_Hospital_Record_Update();
      $data['Ward_Record'] = $this->Hospital_mdl->Get_Wards_Record_Update();
      $data['date_format']=$this->Hospital_mdl->get_date_format();
      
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
      $data['notification']=admin_notification($_SESSION['hospital']['hosp_id'],'H');
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');

      $this->load->view('hospital/hospital_user_update',$data);
    }
  }
  public function Update_Hospital_UserWise_Cntrl() 
  {

    $id = $this->input->post('myid');
    
    $chk_email= $this->input->post('user_email');
    $chk_email_in= $this->Hospital_mdl->select_email_from_Update_Hospital_UserWise($id,$chk_email);

    $chk_first_name= $this->input->post('user_first_name');
    $chk_first_name_in= $this->Hospital_mdl->select_first_name_from_Update_Hospital_UserWise($id,$chk_first_name);
    
    if(!$chk_email_in=="")
    { 
      $chk_email_in=1;
      echo json_encode($chk_email_in);
    }
    else if(!$chk_first_name_in=="")
    { 
      $chk_first_name_in=2;
      echo json_encode($chk_first_name_in);
    }  
    else
    {
      $password = $this->encrypt->encode($this->input->post('password_show'));

      $array_Ward_User=array(
                        "hospital_id" => $this->input->post('hospital_id'),
                        "ward_id"     => $this->input->post('ward_id'),
                        "firstname"   => $this->input->post('user_first_name'),
                        "lastname"    => $this->input->post('user_last_name'),
                        "address"     => $this->input->post('user_address'),
                        "dob"         => $this->input->post('user_dob'),
                        "contact"     => $this->input->post('user_contact'),
                        "email"       => $this->input->post('user_email'),
                        "password"    => $password,
                        "remarks"     => $this->input->post('user_remarks'),
                        "status"      => $this->input->post('status_value'),
                        "date_modified" => Date('Y-m-d H:i:s'),
                        "user_id"     => $this->session->userdata('id'),
                        "merchant_id" => 1,
                        "ip_address"  => $this->input->ip_address(),
                       );
    $this->Hospital_mdl->Update_Hospital_UserWise_Mdl($id,$array_Ward_User); 
    }
  }
  public function View_Hospital_UserWise_Cntrl()
  { 
    if($_SESSION['hospital']['hospital_name']=="" && $_SESSION['hospital']['hospital_email']=="")
    { 
      redirect('hospitals');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "hospital";
          
      $id=$this->input->post('id');

      $data['Ward_User_Record'] = $this->Hospital_mdl->Get_Ward_User_Record_Update($id);
      $data['Hospital_Record'] = $this->Hospital_mdl->Get_Hospital_Record_Update();
      $data['Ward_Record'] = $this->Hospital_mdl->Get_Wards_Record_Update();
      $data['date_format']=$this->Hospital_mdl->get_date_format();
      $data['notification']=admin_notification($_SESSION['hospital']['hosp_id'],'H');
      
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      
      $this->load->view('hospital/hospital_user_view',$data);
    }
  }
  public function Status_Update_Hospital_UserWise_Cntrl()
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
      
      $this->Hospital_mdl->Status_Update_Hospital_UserWise_Mdl($id,$data);
      
  }
  public function Delete_Hospital_UserWise_Cntrl()
  {
    $delete_id=$this->input->post('id');
    $this->Hospital_mdl->Delete_Hospital_UserWise_Mdl($delete_id);
  }
  public function Auto_Login_Check_Point_Hospital_UserWise()
  {
    $chk_name= $this->input->post('u_name');
    $chk_pswrd= $this->encrypt->decode($this->input->post('p_word'));

    $chk_db_result= $this->Hospital_mdl->select_logger_data_Login_Hospital_UserWise($chk_name);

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
                            //"device_id"         => $browser_name[2],
                            "ip"                => $this->input->ip_address());

          $insert_id=$this->Hospital_mdl->Insert_Ward_Log_Mdl_Login_Hospital_UserWise($array_data);

          unset($_SESSION['ward_log_id_now']);
          $_SESSION["ward_log_id_now"] = $insert_id;
          //---end---session and log--------code here----------------------------------------
          redirect("wards");
        }
      }
    }
  }
  
  public function vieworder()
   {
    if($_SESSION['hospital']['hospital_name']=="" && $_SESSION['hospital']['hospital_email']=="")
    { 
      redirect('hospitals');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "hospital";
      
      $id=$_SESSION['hospital']['hosp_id'];

      $order_id=$this->uri->segment(3);
      $hospital_id=$this->Driver_mdl->gethospitalid($order_id);
      $ward_id=$this->Driver_mdl->getwardid($order_id);

      $data['hospital_id'] = $this->Hospital_mdl->view_hospital_data();
      $data['ward_data'] = $this->Order_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Order_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Order_mdl->get_order_item($order_id);
      $data['main_order'] = $this->Order_mdl->get_main_order($order_id);
      $data['date_format']=$this->fetchdataview->get_date_format();
      $data['notification']=admin_notification($_SESSION['hospital']['hosp_id'],'H');
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('hospital/hospital_dashboard_view');
    }
   }
   function all_admin_notification()
   { 
     if($_SESSION['hospital']['hospital_name']=="" && $_SESSION['hospital']['hospital_email']=="")
    { 
      redirect('hospitals');
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "hospital";
      $id=$_SESSION['hospital']['hosp_id'];
      $data['hospital_id'] = $this->Hospital_mdl->view_hospital_data();
      
      $data['date_format']=$this->fetchdataview->get_date_format();
      $data['notification']=admin_notification($_SESSION['hospital']['hosp_id'],'H');
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('hospital/all_admin_notification',$data);
    }

   }
    function load_more_admin_notification()
   {
    $id=$_SESSION['hospital']['hosp_id']; 
    $data['load_notification']=load_more_admin_notification($id,'H',$_POST['id']);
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
           <div class="show_more_main" id="show_more_main<?php echo $last_id; ?>">
             <span id="<?php echo $last_id; ?>" class="show_more" title="Load more posts">Show more</span>
             <span class="loding" style="display: none;"><span class="loding_txt">Loading...</span></span>
          </div>
    <?php } 
   }
  public function view_invoice()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
        redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $invoice_id=$_POST['invoice_id'];
    
      //fetch record of invoice using invoice id
      $data['hospital_invoice_id']=$invoice_id;
      $data['invoice_detail']=$this->Invoice_mdl->ViewInvoice($invoice_id);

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

      $this->load->view('hospital/view_invoice',$data);
    }
  }
  public function hospital_invoice_pdf_export()
  {
    $hosp_invoice_id= $this->input->post('hosp_invoice_id');
    $data['invoice_detail']=$this->Invoice_mdl->ViewInvoice($hosp_invoice_id);
    $header ='<table width="100%" border="0"><tr><td style="width:20%"><img  src="'.base_url('asset/img/pdf_logo.png').'" style="height:70px"> </td><td style="text-align:right"> <h1>Hospital Invoice</h1></td></tr></table>'; 
    $html=$this->load->view('pdf/hospital_invoice_report',$data,true);
    $params=array("","A4",0,"",5,5,30,20,5,5,10);

    $this->load->library('m_pdf',$params);
    $this->m_pdf->pdf->useSubstitutions = false; 
    
    $this->m_pdf->pdf->SetHTMLHeader($header);

    $this->m_pdf->pdf->WriteHTML($html);
    $this->m_pdf->pdf->output($data['invoice_detail'][0]['invoice_no'].'.pdf', 'D');
  }

  public function hospital_forgot_password()
  {
     $hospital_email=$this->input->post("hospital_email");

     $search_hospital_email = $this->Hospital_mdl->forgot_password_hospital_email($hospital_email);
    
     if(!$search_hospital_email=="")
     {
        $this->Hospital_mdl->hospital_email_send_password($search_hospital_email);
     }
     else
     {
        $search_hospital_email=1;
        echo json_encode($search_hospital_email);
     }
  }

  
} 
