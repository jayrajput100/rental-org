<?php
class MY_Controller extends CI_Controller
{   
	public function __construct()
	{
		parent::__construct();

		// Your own constructor code
		$data['order_data_all_count']=$this->get_order_data_all_count();
		$data['order_pending_data']=$this->get_order_pending_data();
		$data['order_onroute_data']=$this->get_order_onroute_data();
		$data['order_onrent_data']=$this->get_order_onrent_data();
		$data['order_fault_data']=$this->get_order_fault_data();
		$data['order_on_fault_data']=$this->get_order_on_fault_data();
		$data['order_pickup_data']=$this->get_order_pickup_data();
		$data['order_onpickup_data']=$this->get_order_onpickup_data();
		$data['order_draft_data']=$this->get_order_draft_data();
		$data['order_completed_data']=$this->get_order_completed_data();

		$this->load->view('layout/admin_header',$data);
		$this->load->view('layout/admin_sidebar');

		
	}

	//---Start----Order Menu Data Counting--------------------------- 
	function get_order_data_all_count()
	{ 
	  $ci=& get_instance();
	  $ci->load->database(); 

	  $sql="select o.*,hospital_tbl.hospital_name,hospital_tbl.address as ht_address,hospital_ward_tbl.hospital_ward_name,hospital_ward_items.bed_name from orders as o LEFT JOIN  hospital_tbl  ON o.hospital_id=hospital_tbl.id LEFT JOIN hospital_ward_tbl  ON o.ward_id=hospital_ward_tbl.id LEFT JOIN hospital_ward_items  ON o.bed_id=hospital_ward_items.id order by o.id asc";

	  $query=$ci->db->query($sql);
	  return $query->num_rows();
	}
	function get_order_pending_data()
	{
	  $ci=& get_instance();
	  $ci->load->database(); 

	  $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='Pending' order by o.id asc";

	  $query=$ci->db->query($sql);
	  return $query->num_rows();
	}
	function get_order_onroute_data()
	{
	  $ci=& get_instance();
	  $ci->load->database(); 

	  $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name,dtbl.cab_number,dtbl.address from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id left join driver_tbl as dtbl on o.driver_id=dtbl.id where o.order_status='OnRoute' order by o.id asc";

	  $query=$ci->db->query($sql);
	  return $query->num_rows();
	}
	function get_order_onrent_data()
	{
	  $ci=& get_instance();
	  $ci->load->database(); 

	  $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name,dtbl.cab_number from orders as o LEFT JOIN hospital_tbl as ht  ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt  ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id LEFT JOIN driver_tbl as dtbl ON o.driver_id=dtbl.id where o.order_status='OnRent' and o.faulty_status='0' order by o.id asc";
	  
	  $query=$ci->db->query($sql);
	  return $query->num_rows();
	}
	function get_order_fault_data()
	{
	  $ci=& get_instance();
	  $ci->load->database(); 

	  $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty from orders as o LEFT JOIN hospital_tbl as ht  ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt  ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts  ON o.bed_id=hwts.id LEFT JOIN order_faulty as ordf  ON o.id=ordf.order_id where o.order_status='OnRent' and o.faulty_status='1' and ordf.faulty_status='Faulty' and ordf.driver_id='0' order by o.id asc";

	  $query=$ci->db->query($sql);
	  return $query->num_rows();
	}
	function get_order_on_fault_data()
	{
	  $ci=& get_instance();
	  $ci->load->database(); 

	  $sql="select o.id,ordf.driver_id,ordf.faulty_id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty from orders as o LEFT JOIN hospital_tbl as ht ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id LEFT JOIN order_faulty as ordf ON o.id=ordf.order_id where o.order_status='OnRent' and o.faulty_status='1' and ordf.driver_id!='0' and ordf.faulty_status='Faulty' order by o.id asc";

	  $query=$ci->db->query($sql);
	  return $query->num_rows();
	}
	function get_order_pickup_data()
	{
	  $ci=& get_instance();
	  $ci->load->database(); 

	  $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='Pickup' order by o.id asc";
	  $query=$ci->db->query($sql);
	  return $query->num_rows();
	}
	function get_order_onpickup_data()
	{
	  $ci=& get_instance();
	  $ci->load->database(); 

	  $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='OnPickup' order by o.id asc";

	  $query=$ci->db->query($sql);
	  return $query->num_rows();
	}
	function get_order_draft_data()
	{
	  $ci=& get_instance();
	  $ci->load->database(); 

	  $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='Draft' order by o.id asc";
	  $query=$ci->db->query($sql);
	  return $query->num_rows();
	}
	function get_order_completed_data()
	{
	  $ci=& get_instance();
	  $ci->load->database(); 
	  
	  $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.order_deliver_datetime,o.order_pickup_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='Completed' order by o.id asc";

	  $query=$ci->db->query($sql);
	  return $query->num_rows();
	}
	
	//---End----Order Menu Data Counting--------------------------- 
}