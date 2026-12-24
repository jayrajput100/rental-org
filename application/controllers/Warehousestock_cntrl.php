<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warehousestock_cntrl extends CI_Controller 
{
  public function __construct()
  {
    parent::__construct();

    $this->load->helper('data_load');
    $this->load->model('Warehousestock_mdl');
    $this->load->model('Notification_mdl');
    $this->load->database();
  }

  public function Load_Warehouse_Stock_Index()
  { 
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      if($_POST)
      {
        $warehouse_id = $_POST['dd_warehouse_id'];

        $data['selected_warehouse']=$warehouse_id;
        $data['DB_warehouse']= $this->Warehousestock_mdl->select_warehouse_stock_product($warehouse_id);  
        $data['WareHouse_Record'] = $this->Warehousestock_mdl->warehouse_data();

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

        $this->load->view('warehousestock/warehousestock_index',$data);
      }
      else
      {
        $data['selected_warehouse']='';
        $data['DB_warehouse']= $this->Warehousestock_mdl->select_warehouse_stock_product(-1);  
        
        $data['WareHouse_Record'] = $this->Warehousestock_mdl->warehouse_data();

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

        $this->load->view('warehousestock/warehousestock_index',$data);
      }
    }
  }
  public function View_Warehouse_Stock()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      $prd_id=$this->input->post('prd_id');
      $wrh_id=$this->input->post('wrh_id');
      if(!isset($prd_id) || !isset($wrh_id) )
       redirect(site_url('warehousestock/index'));
       
      $data['Product_Record'] = $this->Warehousestock_mdl->view_stock_by_product($prd_id,$wrh_id);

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

      $this->load->view('warehousestock/warehousestock_view',$data);
    }
  }
  
  public function Load_Warehouse_Stock_Transfer()
  {
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
      redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      
      if($_POST)
      {
        $warehouse_from = $_POST['dd_from_warehouse_id'];
        $warehouse_to = $_POST['dd_to_warehouse_id'];

        $data['selected_from']=$warehouse_from;
        $data['selected_to']=$warehouse_to;

        $data['DB_from']= $this->Warehousestock_mdl->select_warehouse_stock_product($warehouse_from);
        $data['DB_to']= $this->Warehousestock_mdl->select_warehouse_stock_product($warehouse_to);  
        $data['WareHouse_Record'] = $this->Warehousestock_mdl->warehouse_data();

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

        $this->load->view('warehousestock/warehousestock_transfer',$data);
      }
      else
      {
        $data['WareHouse_Record'] = $this->Warehousestock_mdl->warehouse_data();
        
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

        $this->load->view('warehousestock/warehousestock_transfer',$data);
      }
    }
  }
  public function Search_By_Name_and_Barcode_Cntrl()
  {
    $from_warehouse_id=$this->input->post('from_warehouse_id');
    
    $data['product_data']=$this->Warehousestock_mdl->Search_By_Name_and_Barcode_Mdl($from_warehouse_id);
    echo json_encode($data['product_data']);
  
  }
  public function product_list()
  {
    $product_name=$this->input->post('product_name');
    $product_barcode=$this->input->post('product_barcode');
    $from_warehouse_id=$this->input->post('from_warehouse_id');

    $product_list=$this->Warehousestock_mdl->get_product_data($product_name,$product_barcode,$from_warehouse_id);
    echo json_encode($product_list);
   
  }
  public function stock_transfer_update_cntrl()
  {
    $wrhus_from_id=$this->input->post('wrhus_from_id');
    $wrhus_to_id=$this->input->post('wrhus_to_id');
    $prd_brcd_id_ary=$this->input->post('prd_item_id_ary');

    $data=$this->Warehousestock_mdl->stock_transfer_update_mdl($wrhus_from_id,$wrhus_to_id,$prd_brcd_id_ary);

  }
}
?>
