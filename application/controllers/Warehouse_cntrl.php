<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Warehouse_cntrl extends CI_Controller 
{
  function __construct() 
  {
    parent::__construct();

    $this->load->helper('data_load');
    //Model
    $this->load->model('Warehouse_mdl');
    $this->load->model('Notification_mdl');
    //Database
    $this->load->database();
  }
  //Insert warehouse
  public function warehouse()
  {
    $warehouse_name=$this->input->post('warehouse_name');
    $data= $this->Warehouse_mdl->select_warehouse_name($warehouse_name);

    if(!$this->input->post('warehouse_name')=="" && !$this->input->post('cab_number')=="" && !$this->input->post('warehouse_address')=="")
    {
          if(!$data=="")
          {
            $data = 1; 
            echo json_encode($data);
          }
           else
           {

               if($this->input->post('status')==1)
               {
               
                   $status=1;

               }
               else
               {

                   $status=0;

               }

            $data=array(
              

                  "merchant_id"       => 1,
                  "user_id"           => $this->session->userdata('id'),
                  "warehouse_name"    => $this->input->post('warehouse_name'),
                  "warehouse_address" => $this->input->post('warehouse_address'),
                  "cab_number"        => $this->input->post('cab_number'),
                  "remarks"           => $this->input->post('remarks'),
                  "status"            => $status,
                  "date_created"      => date('Y-m-d H:i:s'),
                  "ip_address"        => $this->input->ip_address());

            $this->Warehouse_mdl->add_warehouse($data);

            redirect("warehouse/index");
          }
          
      }
      else
      {

         if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
         {

              redirect("");

         }
         else
         {  
              unset($_SESSION['current_user']);
              $_SESSION["current_user"] = "admin";

              $data['warehouse_data'] = $this->Warehouse_mdl->select_warehouse();
              $data['product_warehouse_id'] = $this->Warehouse_mdl->product_warehouse_id();
              $data['driver_warehouse_id'] = $this->Warehouse_mdl->driver_warehouse_id();
              
              //---Validation of Delete/Update--------------------------------------
              $data['Check_Driver_Table'] = $this->Warehouse_mdl->Check_Driver_Table_Mdl();
              $data['Check_Product_Item'] = $this->Warehouse_mdl->Check_Product_Item_Mdl();
              //---Validation of Delete/Update--------------------------------------
              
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
      
              $this->load->view('warehouse/warehouse_index',$data);
         }
      }  
    }
    public function warehouses_view_modal_cntrl($id = NULL)
    {
      if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
      {
        redirect("");
      }
      else
      {  
        unset($_SESSION['current_user']);
        $_SESSION["current_user"] = "admin";

        $data['warehouse'] = $this->Warehouse_mdl->select_warehouse_by_id($id);

        $this->load->view('warehouse/warehouse_view_modal',$data);
      }
    }
    public function warehouses_edit_modal_cntrl($id = NULL)
    {
      if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
      {
        redirect("");
      }
      else
      {  
        unset($_SESSION['current_user']);
        $_SESSION["current_user"] = "admin";

        $data['warehouse'] = $this->Warehouse_mdl->select_warehouse_by_id($id);

        $this->load->view('warehouse/warehouse_edit_modal',$data);
      }
    }
    //warehouse update
    public function warehouse_update()
    {
           $id              = $this->input->post('id');
           $warehouse_name  = $this->input->post('warehouse_name');

           $data= $this->Warehouse_mdl->select_warehouse_data($id,$warehouse_name);
           if(!$data=="")
           {
            $data = 1; 
            echo json_encode($data);
           }
           else
           {
                $data=array(

                      "merchant_id"       => 1,
                      "warehouse_name"    => $this->input->post('warehouse_name'),
                      "warehouse_address" => $this->input->post('warehouse_address'),
                      "cab_number"        => $this->input->post('cab_number'),
                      "remarks"           => $this->input->post('remarks'),
                      "status"            => $this->input->post('status'),
                      "date_modified"     => Date('Y-m-d H:i:s'),
                      "ip_address"        => $this->input->ip_address());
               
                $this->Warehouse_mdl->update_warehouse($id,$data);
                redirect("warehouse/index");
          }

   }

   //Warehouse status update
  public function warehouse_status_update()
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
          
         $data=array(

           "status"=> $status1

         );
        
        $this->Warehouse_mdl->status_update($id,$data);

        redirect('warehouse/index'); 
  }

  //Warehouse status delete
  public function warehouse_status_delete()
  {
    $delete_id=$this->input->post('delete_id');
    $this->Warehouse_mdl->warehouse_delete($delete_id);
  }
}

?>