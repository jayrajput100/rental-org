<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_cntrl extends CI_Controller 
{
  public function __construct()
 	{
    parent::__construct();

    $this->load->helper('data_load');
    $this->load->helper('Notification');
    $this->load->helper('firebase_notification');
    $this->load->model('Order_mdl');
    $this->load->model('Hospital_mdl');
    $this->load->model('Driver_mdl'); 
	  $this->load->database();
 	}
  public function add_order()
  {
 	  if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      
      redirect("");
      
    }
    else
    {

      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['hospital_id'] = $this->Order_mdl->view_hospital_data();
      $data['product_data']=$this->Order_mdl->get_order_product();
       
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

      $this->load->view('order/order_add',$data);
    }
  }
  
    
 
  public function add_orders_data_cntrl()
  {
    $ward_user_id=$this->input->post('hospital_id');

    if($ward_user_id==null)
    {
      $ward_user_id=$this->session->userdata('id');  
    }
	  
     $hospital_attn_name=$this->Hospital_mdl->gethospitalattnname($this->input->post('hospital_id'));
     $ward_nums_name=$this->Hospital_mdl->get_ward_nums_name($this->input->post('hospital_id'),$this->input->post('ward_id'));
    
     $bed_name=$this->Order_mdl->get_bed_name($this->input->post('bed_id'));


     $order_item_array=array();
     $order_item=array("product_id"      => $this->input->post('product_name'),
                      "product_qty"     => $this->input->post('quantity'),
                      "rent_cost"       => $this->input->post('total_rate'),); 
     
    foreach ($order_item['product_id'] as $key => $value) 
    { 
      $count=$order_item['product_qty'][$key];
      for ($i=0; $i < $count; $i++) 
      { 
       
     
      $this->db->where('product_name', $value);
      $query=$this->db->get("products");
      $product_data=$query->result_array();
      $orders=array(
                  "merchant_id"             => 1,
                  "hospital_attn_name"      =>$hospital_attn_name,
                  "nums_name"               =>$ward_nums_name,
                  'order_person_name'       =>$this->input->post('order_person_name'),
                  "hospital_id"             => $this->input->post('hospital_id'),
                  "ward_id"                 => $this->input->post('ward_id'),
                  "bed_id"                  => $this->input->post('bed_id'),
                  "bed_name"                => $bed_name[0]['bed_name'],
                  "p_firstname"             => $this->input->post('p_firstname'),
                  "p_lastname"              => $this->input->post('p_lastname'),
                  "p_contactno"             => $this->input->post('contact_number'),
                  "total_qty"               => 1,
                  "total_amount"            => $order_item['rent_cost'][$key],
                  "order_status"            => 'Pending',
                  "order_created_datetime"  => Date('Y-m-d H:i:s'),
                  
                  "remarks"                 => $this->input->post('remarks'),
                  "order_created_user_id"   => $this->session->userdata('id'),
                  "order_created_user_type" => $this->session->userdata('user_type'),
                  "ip_address"              => $this->input->ip_address(),
                  );
                  
   
    $main_order_id=$this->Order_mdl->insert_order($orders);
    
   

      $order_item_array['order_id']=$main_order_id;
      $order_item_array['merchant_id']=1;
      $order_item_array['user_id']=$ward_user_id;
      $order_item_array['product_id']=$product_data[0]['id'];
      $order_item_array['product_qty']=1;
      $order_item_array['rent_cost']=$order_item['rent_cost'][$key];
      $order_item_array['date_created']=Date('Y-m-d H:i:s');
      $order_item_array['ip_address']=$this->input->ip_address();
      $order_id=$this->Order_mdl->insert_order_item($order_item_array); 
     }

    }
    

     //Call Notification Helper Function
     
     // create the description 
     $hospital_name=$this->Hospital_mdl->gethospitalname($this->input->post('hospital_id'));
     $ward_name=$this->Hospital_mdl->gethospitalwardname($this->input->post('ward_id'));
     $description="Order Has been ".$hospital_name." With  ".$ward_name." New Order -".$main_order_id;
     $description="Order #".$main_order_id." <span class='label label-primary' style='display: inline-block;'>New</span> <br> <span style='display: inline-block;' class='blue'>".$hospital_name."</span> :".$ward_name ;

     $link=$main_order_id.','.$this->input->post('hospital_id').','.$this->input->post('ward_id');

     create_notification($main_order_id,$this->session->userdata('id'),'A',$this->input->post('hospital_id'),$this->input->post('ward_id').",D",$description,$link);
    
    //call a firebase messages 
    
    $fcm_body="Order #".$main_order_id." New ".$hospital_name." : ".$ward_name;
    $firebase=FireBase_Send_Notification($fcm_body,$order_id,'NA');  
  }
  //Secondary List Data
  public function hospital_list()
  {
    $hospital_id=$this->input->post('hospital_id');
    $data['hospital_list'] = $this->Order_mdl->gethospital($hospital_id);
    if(isset($data['hospital_list'] ))
    {
      echo json_encode($data['hospital_list']);
    }
  }
  //Secondary List Data
  public function bed_list()
  {
       $ward_id=$this->input->post('ward_id');
       $hospital_id=$this->input->post('hospital_id');
       $data['bed_list'] = $this->Order_mdl->getbed($hospital_id,$ward_id);
       echo json_encode($data['bed_list']);  
  }

     //Secondary List Data
    public function hospital_product_list()
    {

       $hospital_id=$this->input->post('hospital_id');
       $product_array=$this->input->post('product_table_array'); 
       $this->Order_mdl->get_hospital_product_data($hospital_id,$product_array);
       
    }

  //Secondary List Data
  public function product_list()
  {
    $product_id=$this->input->post('product_id');
    $hospital_id=$this->input->post('hospital_id');
    
    $product_list=$this->Order_mdl->get_product_data($hospital_id,$product_id);
    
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
  //Secondary List Data
  public function total_rent()
  {
       $product_id=$this->input->post('product_id');
       $hospital_id=$this->input->post('hospital_id');
       $product_rent_list=$this->Order_mdl->get_product_rent_data($hospital_id,$product_id);
       echo json_encode($product_rent_list);
    }

    //order_product
    public function order_product()
    {

    $order_product=$this->input->post('order_product');
    $data['product_data']=$this->Order_mdl->get_order_product($order_product);
    echo json_encode($data['product_data']);
        
    }
  //all order
  public function all_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {

          redirect("");

    }
    else
    {

      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      $data['driver_data']=$this->Order_mdl->get_driver_data();
      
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
      $this->load->view('order/order_index');
    
    }
  } 
  public function pending_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['order_list']=$this->Order_mdl->get_pending_order();
      $data['driver_data']=$this->Order_mdl->get_driver_data();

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

      $this->load->view('order/order_pending',$data);
    }
  }
  public function onroute_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {

          redirect("");

    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      $data['order_list']=$this->Order_mdl->get_onroute_order();
      $data['driver_data']=$this->Order_mdl->get_driver_data();
        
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
      $this->load->view('order/order_onroute',$data);
    }
  }
  //onrent order
  public function onrent_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {

          redirect("");

    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['order_list']=$this->Order_mdl->get_onrent_order();
      $data['driver_data']=$this->Order_mdl->get_driver_data();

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

          $this->load->view('order/order_onrent',$data);
    }
  }
  //fault order
  public function fault_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {

          redirect("");

    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['order_list']=$this->Order_mdl->get_fault_order();
      $data['driver_data']=$this->Order_mdl->get_driver_data();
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

      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');

      $this->load->view('order/order_fault',$data);
    }
  }
  public function onfault_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['order_list']=$this->Order_mdl->get_onfault_order();
      $data['driver_data']=$this->Order_mdl->get_driver_data();
      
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
      $this->load->view('order/order_onfault',$data);
    }
  }
  //Pickup order
  public function pickup_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['order_list']=$this->Order_mdl->get_pickup_order();
      $data['driver_data']=$this->Order_mdl->get_driver_data();
      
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

      $this->load->view('order/order_pickup',$data);
    }
  }
  public function onpickup_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['order_list']=$this->Order_mdl->get_onpickup_order();
      $data['driver_data']=$this->Order_mdl->get_driver_data();
      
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

      $this->load->view('order/order_onpickup',$data);
    }
  }
 
  //Draft order
  public function draft_order_data()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['order_list']=$this->Order_mdl->get_draft_order_data();
      $data['driver_data']=$this->Order_mdl->get_driver_data();
      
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

      $this->load->view('order/order_draft',$data);
    }
  }
   //Completed order
  public function completed_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $data['order_list']=$this->Order_mdl->get_completed_order();
      $data['driver_data']=$this->Order_mdl->get_driver_data();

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

      $this->load->view('order/order_completed',$data);
    }
  }
  //only view order
  public function view_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']))
      
      redirect(site_url('order/index'));

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");

      $data['hospital_id'] = $this->Order_mdl->view_hospital_data();
      $data['ward_data'] = $this->Order_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Order_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Order_mdl->get_order_item($order_id);
      $data['main_order'] = $this->Order_mdl->get_main_order($order_id);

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

      $this->load->view('order/order_view',$data);
    }
  }
  //update order page
  public function edit_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']))
      redirect(site_url('order/index'));

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
   
      $data['hospital_id'] = $this->Order_mdl->view_hospital_data();
      $data['product_data']=$this->Order_mdl->get_order_product();
      $data['ward_data'] = $this->Order_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Order_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Order_mdl->get_order_item($order_id);
      $data['main_order']=$this->Order_mdl->get_main_order($order_id);
     // $data['date_format']=$this->Order_mdl->get_date_format();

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

      $this->load->view('order/order_update',$data);
    }
  }
  //update order
  public function update_orders_data()
  {
    $order_id=$this->input->post('order_id');

    $bed_name=$this->Order_mdl->get_bed_name($this->input->post('bed_id'));
    $order_item_array=array();
    $order_item=array("product_id"      => $this->input->post('product_name'),
                          "product_qty"     => $this->input->post('quantity'),
                          "rent_cost"       => $this->input->post('total_rate'));
    $cnt=count($order_item['product_id']);
    if($cnt>1)
    {
      echo json_encode('1');  
    }
    else
    {
        $orders=array(
              "merchant_id"             => 1,
              "hospital_id"             => $this->input->post('hospital_id'),
              "ward_id"                 => $this->input->post('ward_id'),
              "bed_id"                  => $this->input->post('bed_id'),
              "bed_name"                => $bed_name[0]['bed_name'],
              "p_firstname"             => $this->input->post('p_firstname'),
              "p_lastname"              => $this->input->post('p_lastname'),
              "p_contactno"             => $this->input->post('contact_number'),
              "total_qty"               => $this->input->post('total_quantity'),
              "total_amount"            => $this->input->post('total_amount'),
              'order_person_name'       =>$this->input->post('order_person_name'),
              "remarks"                 => $this->input->post('remarks'),
              "date_modified"           => Date('Y-m-d H:i:s'),
              "order_created_user_id"   => $this->session->userdata('id'),
              "ip_address"              => $this->input->ip_address());
    
    
        $main_order_id=$this->Order_mdl->update_order($order_id,$orders);
    
       
    
       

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
      $this->Order_mdl->edit_order_item($order_id,$order_item_array); 
      echo json_encode('0'); 
    }
        
    }
  //order delete
  public function order_delete()
  {
    $order_id=$this->input->post('delete_id');
    $remark=$this->input->post('remark');
    $data=array(
       'deleted_by'=> isset($_SESSION['Ward']['Ward_id'])?$_SESSION['Ward']['Ward_id']:$this->session->userdata('id'),
       'deleted_user_type' =>isset($_SESSION['Ward']['user_type'])?$_SESSION['Ward']['user_type']:'admin',
       'deleted_datetime'=>Date('Y-m-d H:i:s'),
       'deleted_ip'=>$this->input->ip_address(),
       'order_status'=>'Deleted',
       'deleted_remarks'=>$remark
    );
    $this->Order_mdl->update_order($order_id,$data);
    echo json_encode($data); 
    //$this->Order_mdl->get_order_delete($delete_id);

  }
  //cancel order
  public function draft_order()
  {
      $delete_id=$this->input->post('delete_id');
      $delete_item=array( "order_status" => 'Draft' );
      $this->Order_mdl->get_draft_order($delete_id,$delete_item);
  }
 
  public function allocate_pickup_to_driver_cntrl()
  {
    $order_id=$this->input->post('order_id');
    $driver_id=$this->input->post('driver_id');
    
    $order_status=array(  "order_status"                  => 'OnPickup',
                          "order_pickup_accept_datetime"  => Date('Y-m-d H:i:s'),
                          "pickup_driver_id"              =>$driver_id);
    
    $order_notification_field=$this->Order_mdl->get_order_notification_field($order_id);
    $driver_notification_field=$this->Order_mdl->get_driver_notification_field($driver_id);
                          
    $driver_name=$driver_notification_field[0]['driver_name'];
                          
    $hospital_id=$order_notification_field[0]['hid'];
    $ward_id=$order_notification_field[0]['hwt_id'];
    $hospital_name=$order_notification_field[0]['hospital_name'];
    $ward_name=$order_notification_field[0]['hospital_ward_name']; 
                          
    $description='Order #'.$order_id.' <span class="label label-info" style="display: inline-block;">Pickup Accepted</span> <br> <span style="display: inline-block;" class="purple"> '.$driver_name.' </span> : '.$hospital_name.' ('.$ward_name.')';
                       
    $link=$order_id.','.$hospital_id.','.$ward_id;
                          
    create_driver_user_notification($order_id,$this->session->userdata('id'),'A',$hospital_id,$ward_id,$driver_id,$description,$link);
    
    print_r($this->Order_mdl->allocate_pickup_to_driver_mdl($order_id,$order_status));
    
    
     $fcm_body="Order #".$order_id."  Order allocate to you.  ";
     $firebase=FireBase_Particular_Driver_Send_Notification($fcm_body,$driver_id);    
  }

 public function driver_allocate_order()
  {
    $order_id=$this->input->post('order_id');
    $driver_id=$this->input->post('driver_id');
    
    $order_status=array(  "order_status"                    => 'OnRoute',
                          "order_deliver_accepted_datetime" => Date('Y-m-d H:i:s'),
                          "driver_id"                       =>$driver_id);
                          
    print_r($this->Order_mdl->get_allocation_record($order_id,$driver_id,$order_status));
  
    
  }
   public function driver_allocate_confirm()
  {
    $order_id=$this->input->post('order_id');
    $driver_id=$this->input->post('driver_id');
   
    $order_status=array(  "order_status" => 'OnRoute',
                          "order_deliver_accepted_datetime" => Date('Y-m-d H:i:s'),
                          "driver_id"=>$driver_id);
  
     $order_notification_field=$this->Order_mdl->get_order_notification_field($order_id);
     $driver_notification_field=$this->Order_mdl->get_driver_notification_field($driver_id);
     
     $driver_name=$driver_notification_field[0]['driver_name'];
     
     $hospital_id=$order_notification_field[0]['hid'];
     $ward_id=$order_notification_field[0]['hwt_id'];
     $hospital_name=$order_notification_field[0]['hospital_name'];
     $ward_name=$order_notification_field[0]['hospital_ward_name']; 
     
     $description='Order #'.$order_id.' <span class="label label-pink" style="display: inline-block;">Delivery Allocated</span> <br> <span style="display: inline-block;" class="pink"> '.$driver_name.' </span> : '.$hospital_name.' ('.$ward_name.')';
  
     $link=$order_id.','.$hospital_id.','.$ward_id;
     
     create_driver_user_notification($order_id,$this->session->userdata('id'),'A',$hospital_id,$ward_id,$driver_id,$description,$link);
     
     $fcm_body="Order #".$order_id."  Order allocate to you.  ";
     $firebase=FireBase_Particular_Driver_Send_Notification($fcm_body,$driver_id);  
    
     print_r($this->Order_mdl->get_driver_allocate_confirm($order_id,$driver_id,$order_status));
     
  }
  public function Restore_Order()
  {
    $order_id=$this->input->post('order_id');
    $restore_item=array( "order_status" => 'Pending' );
    $this->Order_mdl->get_Restore_Order($order_id,$restore_item);
  }
  public function Publish_Order()
  {
    $order_id=$this->input->post('order_id');
    $restore_item=array( "order_status" => 'Pending');
    $this->Order_mdl->get_Publish_Order($order_id,$restore_item);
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
      $_SESSION["current_user"] = "admin";
      if(!isset($_POST['order_id']) || !isset($_POST['hospital_id']) || !isset($_POST['ward_id']) || !isset($_POST['faulty_id']))
      
      redirect(site_url('order/index'));
    
      $order_id=$this->input->post("order_id");

      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
      $faulty_id=$this->input->post("faulty_id");
      

      $data['hospital_id'] = $this->Order_mdl->view_hospital_data();
      $data['ward_data'] = $this->Order_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Order_mdl->getbed($hospital_id,$ward_id);
      $data['orderfaulty'] =$faulty_id;
      $data['order_item'] = $this->Order_mdl->get_faulty_order_item($order_id,$faulty_id);
      $data['main_order'] = $this->Order_mdl->get_faulty_main_order($order_id);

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

      $this->load->view('order/order_faulty_view',$data);
    }
  }
  public function edit_faulty_order()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $order_id=$this->input->post("order_id");
      $hospital_id=$this->input->post("hospital_id");
      $ward_id=$this->input->post("ward_id");
      $faulty_id=$this->input->post("faulty_id");

      $data['hospital_id'] = $this->Order_mdl->view_hospital_data();
      $data['ward_data'] = $this->Order_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Order_mdl->getbed($hospital_id,$ward_id);
      $data['orderfaulty'] =$faulty_id;
      $data['order_item'] = $this->Order_mdl->get_faulty_order_item($order_id,$faulty_id);
      $data['main_order'] = $this->Order_mdl->get_faulty_main_order($order_id);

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

      $this->load->view('order/order_faulty_update',$data);
    }
  }
  public function Faulty_Order_Driver_Allocate_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $faulty_id=$this->input->post('faulty_id');
    $driver_id=$this->input->post('driver_id');
    
    $faulty_order_data=array( "driver_id"                => $driver_id,
                              "driver_accepted_datetime" => Date('Y-m-d H:i:s'));
    
    $this->Order_mdl->Faulty_Order_Driver_Allocate_Mdl($order_id,$faulty_id,$faulty_order_data);
  }

  // invoice order created by j
  public function invoice_order()
  {
    $order_id=$_POST['order_id'];

    //fetch the all order of this order_id in the invoice table 
      $data['invoice_order']= $this->Order_mdl->InvoiceOrder($order_id);
    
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

      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');

      $this->load->view('order/invoice_order',$data); 
  }
  public function view_invoice()
  {
    $invoice_id=$_POST['invoice_id'];
    //fetch record of invoice using invoice id
      $data['invoice_detail']=$this->Order_mdl->ViewInvoice($invoice_id);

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

      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');

      $this->load->view('order/view_invoice',$data); 
  }
  //-------START ORDER FAULTY------------------------------------------------------------------
  public function order_By_Product_Name_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $order_product=$this->input->post('order_product');
    $data['product_data']=$this->Order_mdl->get_order_By_Product_Name_Mdl($order_id,$order_product);
    echo json_encode($data['product_data']);
  }
  public function Product_Table_Data_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $product_name=$this->input->post('product_name');
    $product_barcode=$this->input->post('product_barcode');

    $product_list=$this->Order_mdl->Product_Table_Data_Mdl($order_id,$product_name,$product_barcode);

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
  public function Faulty_Product_Update_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $faulty_id=$this->input->post('faulty_id');
    $pid_final_ary=$this->input->post('pid_final_ary');
    $pii_final_ary=$this->input->post('pii_final_ary');
    $prd_remark_ary=$this->input->post('remarks_final_ary');
    $del_pid_ary=$this->input->post('del_pid_ary');
    $del_pii_ary=$this->input->post('del_pii_ary');

    print_r($data=$this->Order_mdl->Faulty_Product_Update_Mdl($order_id,$faulty_id,$pid_final_ary,$pii_final_ary,$prd_remark_ary,$del_pid_ary,$del_pii_ary));
  }
  public function Faulty_Product_Delete_Cntrl()
  {
    $order_id=$this->input->post('order_id');
    $faulty_id=$this->input->post('faulty_id');

    $this->Order_mdl->Faulty_Product_Delete_Mdl($order_id,$faulty_id);
  }

  public function vieworder()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      $order_id=$this->uri->segment(3);

      $hospital_id=$this->Driver_mdl->gethospitalid($order_id);
      $ward_id=$this->Driver_mdl->getwardid($order_id);
     
      $data['hospital_id'] = $this->Order_mdl->view_hospital_data();
      $data['ward_data'] = $this->Order_mdl->gethospital($hospital_id);
      $data['bed_data'] = $this->Order_mdl->getbed($hospital_id,$ward_id);
      $data['order_item'] = $this->Order_mdl->get_order_item($order_id);
      $data['main_order'] = $this->Order_mdl->get_main_order($order_id);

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

      $this->load->view('order/order_view',$data);
  
   
   }
  }
 public function modal_view($id = NULL)
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      $data['driver_data']=$this->Order_mdl->get_driver_data();
      $data['driver_data'][0]['order_id']=$id;
      $data['driver_data'][0]['hospital_address']=$this->Order_mdl->hospital_address($id);
      
      $this->load->view('order/modal_view',$data);

    }

  }
  public function modal_view_driver_address()
  {
    $google_api_key=GOOGLE_API_KEY();
    $driver_id=$this->input->post('id');
    $lat=$this->input->post('lat');
    $lng=$this->input->post('lng');
    $location=array();
    $data['select_driver_data']=$this->Order_mdl->get_driver_data_id($driver_id);

    foreach ($data['select_driver_data'] as $key => $value) 
    {
        $geocode= @file_get_contents('https://maps.google.com/maps/api/geocode/json?key='.$google_api_key.'&latlng='.trim($lat).','.trim($lng).'&sensor=false');
        $output=json_decode($geocode);
        $status = $output->status;
        if($status=="OK")
        {
          $location[$key]['id']=$value['id'];
          $location[$key]['address']=$output->results[0]->formatted_address;
          $location[$key]['driver_name']=$value['name'];
          $location_address=$location[$key]['address'];
        }
    }
    $this->Order_mdl->update_driver_data_id($driver_id,$lat,$lng,$location_address);

    echo json_encode($location);
 
  }
   public function modal_view_driver_map()
  {
    $google_api_key=GOOGLE_API_KEY();
    $driver_id=$this->input->post('id');
    $lat=$this->input->post('lat');
    $lng=$this->input->post('lng');
    $location=array();
    $data=$this->Order_mdl->get_driver_data_id($driver_id);
    $location['location'][0]['lat']=$data[0]['driver_current_lat']; 
    $location['location'][0]['lng']=$data[0]['driver_current_lng']; 
    $location['location'][0]['d_address']=$data[0]['address']; 

        
         $geocode= @file_get_contents('https://maps.google.com/maps/api/geocode/json?key='.$google_api_key.'&latlng='.trim($lat).','.trim($lng).'&sensor=false');
           $output=json_decode($geocode);
           $status = $output->status;
           if($status=="OK")
           {
            
            $location['location'][0]['address']=$output->results[0]->formatted_address;
            $location_address=$location['location'][0]['address'];

           }
           $this->Order_mdl->update_driver_data_id($driver_id,$lat,$lng,$location_address);
           echo json_encode($location['location']);
 
  }

  public function modal_view_driver_location($id = NULL)
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {

          redirect("");

    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      $data['driver_location']=$this->Order_mdl->driver_location($id);
      
      $this->load->view('order/driver_location_modal_view',$data);
    }

  }
   
} 	