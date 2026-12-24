<?php
 class Notification_mdl extends CI_Model
 {
	function __construct() 
	{
  	parent::__construct();

	}
	 public function All_Driver()
	 {
	    $this->db->select('id,photo');
		$this->db->where('status','1');
		$this->db->where('driver_availble','1');
	    $query=$this->db->get("driver_tbl");
	    $result=$query->result_array();
	    return $result;
	 }
	 public function All_Driver_User($driver_id)
	 {
		$this->db->select('id,photo');
		$this->db->where('id',$driver_id);
		$this->db->where('status','1');
		$this->db->where('driver_availble','1');
	    $query=$this->db->get("driver_tbl");
	    $result=$query->result_array();
	    return $result;
	 }
	 public function main_Driver_User($driver_id)
	 {
		 $this->db->select('id,photo');
		 $this->db->where('id',$driver_id);
		 $this->db->where('status','1');
		 $this->db->where('driver_availble','0');
	     $query=$this->db->get("driver_tbl");
	     $result=$query->result_array();
	     return $result;
	 }
	 public function Fetch_Driver_Image($driver_id)
	 {
		$this->db->select('photo');
		$this->db->where('id',$driver_id);
	    $this->db->where('status','1');
		$this->db->where('driver_availble','1');
	    $query=$this->db->get("driver_tbl");
        $result=$query->result_array();
	    return $result[0]['photo'];
	 }
	 public function All_Admin()
	 {
	    $this->db->select('admin_id');
	    $query=$this->db->get("admin");
	    $result=$query->result_array();
	    return $result;
	 }
	 public function insert_notification($data)
	 {
	 	$this->db->insert('notification',$data);
	 }
	 public function All_Ward_User($ward_id)
	 {
	    $this->db->select('id');
	    $this->db->where('status','1');
	    $this->db->where('ward_id',$ward_id);
	    $query=$this->db->get("ward_user_tbl");
	    $result=$query->result_array();
	    return $result;
	 }
	 public function update_notification($id,$data)
	 {
		$this->db->select('id,order_id');
	    $this->db->where('id',$id);
	    $query=$this->db->get("notification");
		$nid=$query->result_array();

		$this->db->select('id');
	    $this->db->where('id',$nid[0]['order_id']);
		$query1=$this->db->get("orders");
		$order_id=$query1->result_array();

		if($order_id[0]['id']==$nid[0]['order_id'])
		{
			$this->db->where('id',$id);
			$this->db->update('notification',$data);
			print_r($order_id[0]['id']);
		}
		else
		{
			 print_r(0);
		}
	 }
	 public function get_order_detail($id)
	 {
		$this->db->select('id');
	    $this->db->where('id',$id);
		$query=$this->db->get("orders");
		$order_id=$query->result_array();
        
		if($order_id[0]['id']==$id)
		{
			print_r($order_id[0]['id']);
		}
		else
		{
			 print_r(0);
		}
	 }
	 public function get_faulty_detail($id)
	 {
		$this->db->select('faulty_id');
	    $this->db->where('faulty_id',$id);
		$query=$this->db->get("order_faulty");
		$order_id=$query->result_array();
        
		if($order_id[0]['faulty_id']==$id)
		{
			print_r($order_id[0]['faulty_id']);
		}
		else
		{
			 print_r(0);
		}
	 }
	 public function get_transfer_order_detail($id)
	 {
		$this->db->select('id');
	    $this->db->where('id',$id);
		$query=$this->db->get("order_transfer_request_log");
		$order_transfer_id=$query->result_array();
        
		if($order_transfer_id[0]['id']==$id)
		{
			print_r($order_transfer_id[0]['id']);
		}
		else
		{
			 print_r(0);
		}
	 }
	 public function Fetch_Status($order_status)
	 {
	    $this->db->select('order_status');
	    $this->db->where('order_status',$order_status);
	    
	    $query=$this->db->get("orders");
	    $result=$query->result_array();
	    return isset($result[0]['order_status'])?$result[0]['order_status']:'';
	 }
    public function driver_notification_fcm($data)
    {
    	 $this->db->insert('driver_notification_fcm',$data);
    }
    public function Fetch_All_Driver()
	 {
	    $this->db->select('id,driver_device_token');
		$this->db->where('status','1');
		$this->db->where('driver_availble','1');
	    $query=$this->db->get("driver_tbl");
	    $result=$query->result_array();
	    return $result;
	 } 
	 public function Particular_Driver($driver_id)
	 {
	    $this->db->select('id,driver_device_token');
		$this->db->where('status','1');
		$this->db->where('driver_availble','1');
		$this->db->where('id',$driver_id);
	    $query=$this->db->get("driver_tbl");
	    $result=$query->result_array();
	    return $result;
	 } 
}	