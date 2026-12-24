<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function side_bar_menu_counting($hospital_id,$ward_id,$order_status)
{ 
  $ci=& get_instance();
  $ci->load->database();  
  $ci->db->where('hospital_id',$hospital_id);
  $ci->db->where('ward_id',$ward_id);

  $ord_stat='OnRent';
  if($order_status=='Faulty')
  {
    $ci->db->where('order_status',$ord_stat);
    $ci->db->where('faulty_status',1);
  }
  else
  {
    if($order_status)
    {
      $ci->db->where('order_status',$order_status);
      $ci->db->where('faulty_status',0);
    }
  }
  $query=$ci->db->get("orders");
  return $query->num_rows();
}
 function get_pending_request_data()
  {
     $ci=& get_instance();
     $ci->load->database();
     $sql="select * from order_transfer_request_log where order_transfer_request_status='Pending' ";
     $query=$ci->db->query($sql);
     return $query->num_rows();
  }
function fetch_optins($option_name)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $ci->db->select('option_value');
  $ci->db->where('option_name',$option_name);
  $query=$ci->db->get("option_tbl");
  $result = $query->result_array();
  return $result[0]['option_value'];
}
function GOOGLE_API_KEY()
{
  $ci=& get_instance();
  $ci->load->database(); 
  $ci->db->select('option_value');
  $ci->db->where('option_name',"GOOGLE_API_KEY");
  $query=$ci->db->get("option_tbl");
  $result = $query->result_array();
  return $result[0]['option_value'];
}
//----Start Admin Order Counting--------------------------------------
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
    $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.total_amount,o.order_created_datetime,o.order_requested_datetime,o.order_deliver_datetime,o.p_firstname,o.p_lastname,o.order_status,o.driver_agreement_pdf_file,o.faulty_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name,dtbl.cab_number,hwts.nums_name,o.total_qty from orders as o LEFT JOIN hospital_tbl as ht  ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt  ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id LEFT JOIN driver_tbl as dtbl ON o.driver_id=dtbl.id where o.order_status='OnRent' order by o.id asc";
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
//----End Admin Order Counting--------------------------------------

//----Start Ward Wise Record Counting--------------------------------------
function ward_wise_order_all_count($hospital_id,$ward_id)
{ 
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o LEFT JOIN hospital_tbl as ht ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function ward_wise_order_pending_count($hospital_id,$ward_id)
{
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='Pending' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function ward_wise_order_onroute_count($hospital_id,$ward_id)
{
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='OnRoute' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function ward_wise_order_onrent_count($hospital_id,$ward_id)
{
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o LEFT JOIN hospital_tbl as ht ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='OnRent' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function ward_wise_order_faulty_count($hospital_id,$ward_id)
{
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.p_contactno,o.order_status,o.order_created_datetime,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as total_qty from orders as o LEFT JOIN hospital_tbl as ht ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id LEFT JOIN order_faulty ordf ON o.id=ordf.order_id where o.order_status='OnRent' and o.faulty_status='1' and o.hospital_id='$hospital_id' and o.ward_id='$ward_id' and ordf.driver_id='0' and ordf.faulty_status='faulty' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function ward_wise_order_onfaulty_count($hospital_id,$ward_id)
{
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.p_contactno,o.order_status,o.order_created_datetime,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as total_qty from orders as o LEFT JOIN hospital_tbl as ht ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id LEFT JOIN order_faulty as ordf ON o.id=ordf.order_id where o.order_status='OnRent' and o.faulty_status='1' and o.hospital_id='$hospital_id' and o.ward_id='$ward_id' and ordf.driver_id!='0' and ordf.faulty_status='faulty' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function ward_wise_order_pickup_count($hospital_id,$ward_id)
{
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='Pickup' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function ward_wise_order_onpickup_count($hospital_id,$ward_id)
{
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='OnPickup' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function ward_wise_order_draft_count($hospital_id,$ward_id)
{
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='Draft' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function ward_wise_order_completed_count($hospital_id,$ward_id)
{
  $ci=& get_instance();
  $ci->load->database(); 
  
  $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='Completed' order by o.id asc";
      
  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function ward_wise_order_pending_approval_count($hospital_id,$ward_id,$my_id)
{
  $ci=& get_instance();
  $ci->load->database(); 
  
   $sql="select otrl.id,otrl.old_order_id,otrl.hospital_id,otrl.from_ward_id,otrl.to_ward_id,otrl.user_id,otrl.to_user_id,ht.hospital_name,(hwt_1.hospital_ward_name) as from_ward_name,(hwt_2.hospital_ward_name) as to_ward_name,(hwi_from.bed_name) as from_bed_name,(hwi_to.bed_name) as to_bed_name,CONCAT(wut.firstname,' ', wut.lastname) as warduser_name,otrl.order_transfer_request_status,otrl.transfer_request_datetime,otrl.from_bed_id,otrl.to_bed_id from order_transfer_request_log as otrl left join hospital_tbl as ht on otrl.hospital_id=ht.id left join hospital_ward_tbl as hwt_1 on otrl.from_ward_id=hwt_1.id left join hospital_ward_tbl as hwt_2 on otrl.to_ward_id=hwt_2.id left join hospital_ward_items as hwi_from on hwi_from.id=otrl.from_bed_id left join hospital_ward_items as hwi_to on hwi_to.id=otrl.to_bed_id left join ward_user_tbl as wut on otrl.hospital_id=wut.hospital_id and otrl.to_ward_id=wut.ward_id and wut.id=otrl.to_user_id where otrl.hospital_id='$hospital_id' and otrl.to_ward_id='$ward_id' and otrl.to_user_id='$my_id' and otrl.order_transfer_request_status='Pending' order by otrl.old_order_id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function ward_wise_order_my_request_count($hospital_id,$ward_id,$my_id)
{
  $ci=& get_instance();
  $ci->load->database(); 
  
  $sql="select otrl.id as id,otrl.old_order_id,ht.hospital_name,(hwt_1.hospital_ward_name) as from_ward_name,(hwt_2.hospital_ward_name) as to_ward_name,(hwi_from.bed_name) as from_bed_name,(hwi_to.bed_name) as to_bed_name,CONCAT(wut.firstname,' ', wut.lastname) as warduser_name,otrl.order_transfer_request_status as request_status,otrl.transfer_request_datetime,otrl.hospital_id as hospital_id,otrl.from_ward_id as from_ward_id,otrl.to_ward_id as to_ward_id,otrl.from_bed_id as from_bed_id,otrl.to_bed_id as to_bed_id from order_transfer_request_log as otrl left join hospital_tbl as ht on otrl.hospital_id=ht.id left join hospital_ward_tbl as hwt_1 on otrl.from_ward_id=hwt_1.id left join hospital_ward_tbl as hwt_2 on otrl.to_ward_id=hwt_2.id left join hospital_ward_items as hwi_from on hwi_from.id=otrl.from_bed_id left join hospital_ward_items as hwi_to on hwi_to.id=otrl.to_bed_id left join ward_user_tbl as wut on otrl.hospital_id=wut.hospital_id and otrl.to_ward_id=wut.ward_id and wut.id=otrl.to_user_id where otrl.hospital_id='$hospital_id' and otrl.from_ward_id='$ward_id' and otrl.user_id='$my_id'";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
//----End Ward Wise Record Counting-------------------------------------- 

//----Start Driver Wise Record Counting--------------------------------------
function driver_wise_order_pending_count($driver_id)
{ 
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select * from orders where driver_id='0' and pickup_driver_id='0' and order_status='Pending'";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function driver_wise_order_onroute_count($driver_id)
{ 
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select * from orders where pickup_driver_id='0' and driver_id='$driver_id' and order_status='OnRoute'";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function driver_wise_completed_delivery_count($driver_id)
{ 
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select o.id,o.driver_id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_deliver_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,hwts.nums_name,o.driver_agreement_pdf_file from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where o.order_status='OnRent' and o.driver_id='$driver_id' order by o.id asc";

  //$sql="select * from orders where pickup_driver_id='0' and driver_id='$driver_id' and order_status='OnRent'";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function driver_wise_pending_pickup_count($driver_id)
{ 
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select * from orders where pickup_driver_id='0' and order_status='Pickup'";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function driver_wise_my_pickup_count($driver_id)
{ 
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select * from orders where pickup_driver_id='$driver_id' and order_status='OnPickup'";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function driver_wise_completed_pickup_count($driver_id)
{ 
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select * from orders where pickup_driver_id='$driver_id' and order_status='Completed'";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function driver_wise_faulty_pending_all($driver_id)
{ 
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.p_contactno,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty from orders as o,hospital_tbl as ht,hospital_ward_tbl as hwt,hospital_ward_items as hwts,order_faulty ordf where o.id=ordf.order_id and o.bed_id=hwts.id and o.ward_id=hwt.id and o.hospital_id=ht.id and o.order_status='OnRent' and ordf.faulty_status='Faulty' and o.faulty_status='1' and ordf.driver_id='0' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function driver_wise_my_faulty($driver_id)
{ 
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.p_contactno,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id left join order_faulty ordf on o.id=ordf.order_id where o.order_status='OnRent' and ordf.faulty_status='Faulty' and o.faulty_status='1' and ordf.driver_id='$driver_id' order by o.id asc";

  //$sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.p_contactno,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty from orders as o,hospital_tbl as ht,hospital_ward_tbl as hwt,hospital_ward_items as hwts,order_faulty ordf where o.id=ordf.order_id and o.bed_id=hwts.id and o.ward_id=hwt.id and o.hospital_id=ht.id and o.order_status='OnRent' and ordf.faulty_status='Faulty' and o.faulty_status='1' and ordf.driver_id='$driver_id' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
function driver_wise_completed_faulty($driver_id)
{ 
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.p_contactno,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id left join order_faulty as ordf on o.id=ordf.order_id where ordf.faulty_status='Completed' and o.order_status='OnRent' and o.faulty_status='0' and ordf.driver_id='$driver_id' order by o.id asc";

  $query=$ci->db->query($sql);
  return $query->num_rows();
}
//----End Driver Wise Record Counting--------------------------------------

//Load Admin Notification 
function admin_notification($to_user_id,$to_user_type)
{
  
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id) from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type'  and to_user_type!='D' and to_user_type!='W' and from_user_type!='D' and is_read='0' order by id desc limit 10) as cnt from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type'  and to_user_type!='D' and to_user_type!='W' and from_user_type!='D' order by id desc limit 10";
  $query=$ci->db->query($sql);
  $cnt=$query->num_rows();
  if($cnt>0)
  {
       $result= $query->result_array();
       $sql1="select id from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and to_user_type!='D' and to_user_type!='W' and from_user_type!='D' and is_read='0' order by id desc ";
       $query1=$ci->db->query($sql1);
       $result[0]['all']= $query1->result_array();  
       return $result; 
  }
  else 
  {
     $result= $query->result_array();   
     return $result; 
  } 
}
function admin_driver_notification($to_user_id,$to_user_type)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id) from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and is_read='0' and from_user_type='D' order by id ) as cnt  from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type'  and from_user_type='D' order by id desc limit 10";
  $query=$ci->db->query($sql);
  $result= $query->result_array();
  $cnt=$query->num_rows();
  if($cnt>0)
  {
      $result= $query->result_array();
      $sql1="select id from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type'  and from_user_type='D' and is_read='0' order by id desc ";
      $query1=$ci->db->query($sql1);
      $result[0]['all']= $query1->result_array();
      return $result;
  }
  else 
  {
     $result= $query->result_array();   
     return $result; 
  }  
}

function driver_user_hospital_notification($to_user_id,$to_user_type)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id) from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and is_read='0' and description Not LIKE '%Delivery%' and description Not LIKE '%Welcome%' and description Not LIKE '%Pickup Accepted%' order by id ) as cnt  from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and description Not LIKE '%Delivery%' and description Not LIKE '%Welcome%' and description Not LIKE '%Pickup Accepted%' order by id desc limit 10";
  $query=$ci->db->query($sql);
  $result= $query->result_array();
  $cnt=$query->num_rows();
  if($cnt>0)
  {
      $result= $query->result_array();
      $sql1="select id from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and is_read='0' and description Not LIKE '%Delivery%' and description Not LIKE '%Welcome%' and description Not LIKE '%Pickup Accepted%' order by id desc ";
      $query1=$ci->db->query($sql1);
      $result[0]['all']= $query1->result_array();
      return $result;
  }
  else 
  {
     $result= $query->result_array();   
     return $result; 
  }  
}
function driver_user_notification($to_user_id,$to_user_type)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id) from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and is_read='0' and from_user_type='A' and description Not LIKE '%New%' and description Not LIKE '%Welcome%' order by id ) as cnt  from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and from_user_type='A' and description Not LIKE '%New%' and description Not LIKE '%Welcome%' order by id desc limit 10";
  $query=$ci->db->query($sql);
  $result= $query->result_array();
  $cnt=$query->num_rows();
  if($cnt>0)
  {
      $result= $query->result_array();
      $sql1="select id from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type'  and from_user_type='A' and is_read='0' and description Not LIKE '%New%' and description Not LIKE '%Welcome%' order by id desc ";
      $query1=$ci->db->query($sql1);
      $result[0]['all']= $query1->result_array();
      return $result;
  }
  else 
  {
     $result= $query->result_array();   
     return $result; 
  }  
}

function warduser_driver_notification($to_user_id,$to_user_type)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id) from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and is_read='0' and description Not LIKE '%New%' and description Not LIKE '%Transfer Request%' order by id ) as cnt  from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and description Not LIKE '%New%' and description Not LIKE '%Transfer Request%' order by id desc limit 10";
  $query=$ci->db->query($sql);
  $result= $query->result_array();
  $cnt=$query->num_rows();
  if($cnt>0)
  {
      $result= $query->result_array();
      $sql1="select id from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and is_read='0' and description Not LIKE '%New%' and description Not LIKE '%Transfer Request%' order by id desc ";
      $query1=$ci->db->query($sql1);
      $result[0]['all']= $query1->result_array();
      return $result;
  }
  else 
  {
     $result= $query->result_array();   
     return $result; 
  }  
}

function warduser_hospital_notification($to_user_id,$to_user_type)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id) from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and is_read='0' and (description Not LIKE '%Deliver%' and description Not LIKE '%Pickup%') order by id desc limit 10) as cnt from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and (description Not LIKE '%Deliver%' and description Not LIKE '%Pickup%') order by id desc limit 10";
  $query=$ci->db->query($sql);
  $cnt=$query->num_rows();
  if($cnt>0)
  {
       $result= $query->result_array();
       $sql1="select id from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and is_read='0' and (description Not LIKE '%Deliver%' and description Not LIKE '%Pickup%') order by id desc ";
       $query1=$ci->db->query($sql1);
       $result[0]['all']= $query1->result_array();  
       return $result; 
  }
  else 
  {
     $result= $query->result_array();   
     return $result; 
  } 
}
function randomstring($len)
{
$string = "";
$chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
for($i=0;$i<$len;$i++)
$string.=substr($chars,rand(0,strlen($chars)),1);
return $string;
}

function load_more_driver_notification($to_user_id,$to_user_type,$id)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id)  from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and from_user_type='D' and id < '$id' order by id desc limit 10) as cnt  from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type'  and from_user_type='D' and id < '$id' order by id desc limit 10";
  $query=$ci->db->query($sql);
  return $query->result_array();

}
function load_more_admin_notification($to_user_id,$to_user_type,$id)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id) from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and to_user_type!='D' and to_user_type!='W' and from_user_type!='D' and id < '$id' order by id desc limit 10) as cnt  from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and to_user_type!='D' and to_user_type!='W' and from_user_type!='D' and id < '$id' order by id desc limit 10";
  $query=$ci->db->query($sql);
  return $query->result_array();

}

function load_more_ward_user_driver_notification($to_user_id,$to_user_type,$id)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id) from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and id < '$id' and description Not LIKE '%New%' and description Not LIKE '%Transfer Request%' order by id desc limit 10) as cnt  from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and id < '$id' and description Not LIKE '%New%' and description Not LIKE '%Transfer Request%' order by id desc limit 10";
  $query=$ci->db->query($sql);
  return $query->result_array();

}
function load_more_ward_user_hospital_notification($to_user_id,$to_user_type,$id)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id) from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and id < '$id' and description Not LIKE '%Deliver%' and description Not LIKE '%Pickup%' order by id desc limit 10) as cnt  from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and id < '$id' and description Not LIKE '%Deliver%' and description Not LIKE '%Pickup%' order by id desc limit 10";
  $query=$ci->db->query($sql);
  return $query->result_array();
}
function load_more_driver_user_notification($to_user_id,$to_user_type,$id)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id) from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type' and from_user_type='D' and id < '$id' order by id desc limit 10) as cnt  from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type'  and from_user_type='D' and id < '$id' and description Not LIKE '%New%' and description Not LIKE '%Welcome%' order by id desc limit 10";

  $query=$ci->db->query($sql);
  return $query->result_array();

}
function load_more_hospital_notification($to_user_id,$to_user_type,$id)
{
  $ci=& get_instance();
  $ci->load->database(); 
  $sql="select *,(select count(id) from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type'  and from_user_type!='D' and id < '$id' and description Not LIKE '%Delivery%' and description Not LIKE '%Welcome%' and description Not LIKE '%Pickup Accepted%' order by id desc limit 10) as cnt  from notification where to_user_id='$to_user_id' and to_user_type='$to_user_type'  and from_user_type!='D' and id < '$id' and description Not LIKE '%Delivery%' and description Not LIKE '%Welcome%' and description Not LIKE '%Pickup Accepted%' order by id desc limit 10";
  $query=$ci->db->query($sql);
  return $query->result_array();

}

function get_hospital_data()
  {
    $ci=& get_instance();
    $ci->load->database(); 
    
    $sql="select * from hospital_tbl";

    $query=$ci->db->query($sql);
    return $query->num_rows();
  }
  
  function get_ward_data()
  {
    $ci=& get_instance();
    $ci->load->database(); 
    
    $sql="select * from ward_user_tbl";

    $query=$ci->db->query($sql);
    return $query->num_rows();
  }
  
  function get_driver_data()
  {
    $ci=& get_instance();
    $ci->load->database(); 
    
    $sql="select * from driver_tbl";

    $query=$ci->db->query($sql);
    return $query->num_rows();
  }
  
  
  function get_item_onrent_data()
  {
    $ci=& get_instance();
    $ci->load->database(); 
    
    $sql="select * from products_item where product_item_status ='OnRent'";

    $query=$ci->db->query($sql);
    return $query->num_rows();
  }
  
  function get_item_available_data()
  {
    $ci=& get_instance();
    $ci->load->database(); 
    
    $sql="select * from products_item where product_item_status ='Available'";

    $query=$ci->db->query($sql);
    return $query->num_rows();
  }
  
  function get_item_faulty_data()
  {
    $ci=& get_instance();
    $ci->load->database(); 
    
    $sql="select * from products_item where product_item_status ='Faulty'";

    $query=$ci->db->query($sql);
    return $query->num_rows();
  }
   function delivery_average_time()
  {
    $ci=& get_instance();
    $ci->load->database(); 
    
    $sql="select  oi.order_created_datetime , o.order_pickup_delivery_datetime,TIMESTAMPDIFF(SECOND, oi.order_created_datetime, o.order_pickup_delivery_datetime)   as diff
               from delivery_pickup_log as o 
         join driver_tbl as d on o.driver_id=d.id
               join orders as oi on oi.id=o.order_id
         join hospital_tbl as h on h.id=o.hospital_id
               where  order_type='Delivery' group by o.order_id";

    $query=$ci->db->query($sql);
    $result=$query->result_array();
    $result['cnt']=$query->num_rows();
    return $result;
  }
  function pickup_average_time()
  {
     $ci=& get_instance();
     $ci->load->database(); 
    
    $sql="select oi.order_created_datetime , o.order_pickup_delivery_datetime ,TIMESTAMPDIFF(SECOND, oi.order_created_datetime, o.order_pickup_delivery_datetime)   as diff
               from delivery_pickup_log as o 
         join driver_tbl as d on o.driver_id=d.id
               join orders as oi on oi.id=o.order_id
         join hospital_tbl as h on h.id=o.hospital_id
               where  order_type='Pickup' group by o.order_id";

    $query=$ci->db->query($sql);
    $result=$query->result_array();
    $result['cnt']=$query->num_rows();
    return $result;


  }
function fetch_all_currency()
{
  $ci=& get_instance();
  $ci->load->database(); 

  $sql="select * from currency";

  $query=$ci->db->query($sql);
  $result=$query->result_array();

  return $result;
}

function get_Action($order_id,$order_status,$hospital_id,$ward_id,$agreement)
{ 
  return $order_status.','.$order_id.','.$hospital_id.','.$ward_id.','.$agreement;
}
function get_Action_Pending_Admin($order_id,$hospital_id,$ward_id)
{ 
  return $order_id.','.$hospital_id.','.$ward_id;
}
function get_Action_OnRoute_Admin($order_id,$hospital_id,$ward_id)
{ 
  return $order_id.','.$hospital_id.','.$ward_id;
}
function get_Action_OnRent_Admin($order_id,$hospital_id,$ward_id,$agreement,$faulty_status)
{ 
  return $order_id.','.$hospital_id.','.$ward_id.','.$agreement.','.$faulty_status;
}
function get_Action_Faulty_Admin($order_id,$faulty_id,$hospital_id,$ward_id)
{ 
  return $order_id.','.$faulty_id.','.$hospital_id.','.$ward_id;
}
function get_primary_category_action($cat_id,$status,$cat_name)
{
    return $cat_id.','.$status.','.$cat_name;
}
function get_secondary_category_action($scat_id,$status,$scat_name)
{
    return $scat_id.','.$status.','.$scat_name;
}
function get_Action_warduser_index_Admin($id,$status,$email,$password,$hosp_id)
{
  return $id.','.$status.','.$email.','.$password.','.$hosp_id;
}
function get_Action_faulty_product_Admin($id,$product_id,$warehouse_id,$category_id)
{
  return $id.','.$product_id.','.$warehouse_id.','.$category_id;
}
function get_Action_product_index_Admin($id,$category_id)
{
  return $id.','.$category_id;
}
function get_Action_driver_index_Admin($id,$status,$email,$password)
{
  return $id.','.$status.','.$email.','.$password;
}
function get_Action_warehouse_index_Admin($id,$status)
{
  return $id.','.$status;
}
function get_Action_warduser_orderlist($id,$hospital_id,$ward_id,$bed_id,$order_status,$faulty_status,$agreement)
{
  return $id.','.$hospital_id.','.$ward_id.','.$bed_id.','.$order_status.','.$faulty_status.','.$agreement;
}
function get_Action_product_detail_view($id,$status,$item_count,$delete_barcode)
{
   return $id.','.$status.','.$item_count.','.$delete_barcode;
}
function get_hospital_action($id,$status,$onrent_order,$pending_order,$total_order,$hospital_admin_email,$hospital_admin_password)
{
  return $id.','.$status.','.$onrent_order.','.$pending_order.','.$total_order.','.$hospital_admin_email.','.$hospital_admin_password;
}
function get_Action_warduser_order_pending($id,$hospital_id,$ward_id,$bed_id,$order_status)
{
  return $id.','.$hospital_id.','.$ward_id.','.$bed_id.','.$order_status;
}
function get_completed_delivery_action($id,$pdffile)
{
  return $id.','.$pdffile;
}
function get_Action_warduser_orderOnRent($id,$hospital_id,$ward_id,$bed_id,$order_status,$faulty_status,$agreement)
{
  return $id.','.$hospital_id.','.$ward_id.','.$bed_id.','.$order_status.','.$faulty_status.','.$agreement;
}
function get_Action_warduser_order_Faulty($id,$hospital_id,$ward_id,$faulty_id,$driver_id)
{
  return $id.','.$hospital_id.','.$ward_id.','.$faulty_id.','.$driver_id;
}

function get_Action_warduser_order_transfer_myrequest($id,$hospital_id,$from_ward_id,$to_ward_id,$from_bed_id,$to_bed_id,$request_status)
{
  return $id.','.$hospital_id.','.$from_ward_id.','.$to_ward_id.','.$from_bed_id.','.$to_bed_id.','.$request_status;
}

function get_Action_warduser_transfer_approval($id,$old_order_id,$hospital_id,$from_ward_id,$to_ward_id,$from_bed_id,$to_bed_id,$from_user_id,$to_user_id)
{
  return $id.','.$old_order_id.','.$hospital_id.','.$from_ward_id.','.$to_ward_id.','.$from_bed_id.','.$to_bed_id.','.$from_user_id.','.$to_user_id;
}

function get_Action_hospital_user_dashboard($id,$hospital_id,$ward_id)
{
  return $id.','.$hospital_id.','.$ward_id;
}

function get_Action_warehouse_stock_search($id,$warehouse_id,$product_qty)
{
  return $id.','.$warehouse_id.','.$product_qty;
}
function get_admin_dynamic_menu_list_data()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_admin");
  $ci->db->where("menu_parent_id", "0");
  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    foreach ($parent_result->result() as $child_row) 
    {
      $ci->db->select("*");
      $ci->db->from("menu_admin");
      $ci->db->where("menu_parent_id", $child_row->menu_id);
      $child_result = $ci->db->get();

      if ($child_result->num_rows() > 0) 
      {
        foreach ($child_result->result() as $sub_child_row) 
        {
          $ci->db->select("*");
          $ci->db->from("menu_admin");
          $ci->db->where("menu_parent_id", $sub_child_row->menu_id);
          $sub_child_result = $ci->db->get();

          if ($sub_child_result->num_rows() > 0) 
          {
            $sub_child_row->sub_children = $sub_child_result->result();  
          }
        }
        $child_row->children = $child_result->result();
      }
      array_push($final, $child_row);
    }
  }
  return $final;
}
function get_admin_dynamic_menu_parent_id($main_parent_id)
{
   $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_admin");
  $ci->db->where("menu_id", $main_parent_id);
  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    foreach ($parent_result->result() as $child_row) 
    {
      array_push($final, $child_row);
    }
  }
  return $final;
}
function get_admin_dynamic_menu_url()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_admin");
  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    foreach ($parent_result->result() as $child_row) 
    {
      array_push($final, $child_row);
    }
  }
  return $final;
}
function fetch_admin_roles_json()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("roles_json");
  $ci->db->from("admin");
  $ci->db->where("admin_id", $_SESSION['id']);
  $parent_result = $ci->db->get();
  //$parent_result->result()
  //$parent_result->result()
  return $parent_result->result();
}

function get_ward_dynamic_menu_list_data()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_ward");
  $ci->db->where("menu_parent_id", "0");
  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    foreach ($parent_result->result() as $child_row) 
    {
      $ci->db->select("*");
      $ci->db->from("menu_ward");
      $ci->db->where("menu_parent_id", $child_row->menu_id);
      $child_result = $ci->db->get();

      if ($child_result->num_rows() > 0) 
      {
        $child_row->children = $child_result->result();
      }
      array_push($final, $child_row);
    }
  }
  return $final;
}
function get_ward_dynamic_menu_url()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_ward");
  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    foreach ($parent_result->result() as $child_row) 
    {
      array_push($final, $child_row);
    }
  }
  return $final;
}
function get_driver_dynamic_menu_list_data()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_driver");
  $ci->db->where("menu_parent_id", "0");
  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    foreach ($parent_result->result() as $child_row) 
    {
      $ci->db->select("*");
      $ci->db->from("menu_driver");
      $ci->db->where("menu_parent_id", $child_row->menu_id);
      $child_result = $ci->db->get();

      if ($child_result->num_rows() > 0) 
      {
        $child_row->children = $child_result->result();
      }
      array_push($final, $child_row);
    }
  }
  return $final;
}
function get_driver_dynamic_menu_url()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_driver");
  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    foreach ($parent_result->result() as $child_row) 
    {
      array_push($final, $child_row);
    }
  }
  return $final;
}
function get_hospital_dynamic_menu_list_data()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_hospital");
  $ci->db->where("menu_parent_id", "0");
  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    foreach ($parent_result->result() as $child_row) 
    {
      array_push($final, $child_row);
    }
  }
  return $final;
}

function get_admin_menu_roles_allocation_data()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_admin");
  $ci->db->where("menu_parent_id", "0");
  $ci->db->where("menu_id!=", "36");
  $ci->db->where("menu_id!=", "37");

  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    $parent_result=$parent_result->result();

    foreach ($parent_result as $main_key => $child_row) 
    {
      $ci->db->select("*");
      $ci->db->from("menu_admin");
      $ci->db->where("menu_parent_id", $child_row->menu_id);
       
      $child_result = $ci->db->get();

      if ($child_result->num_rows() > 0) 
      {
        $child_result=$child_result->result();

        foreach ($child_result as $sub_main_key => $sub_child_row) 
        {
          $ci->db->select("*");
          $ci->db->from("menu_admin");
          $ci->db->where("menu_parent_id", $sub_child_row->menu_id);
          $sub_child_result = $ci->db->get();

          if ($sub_child_result->num_rows() > 0) 
          {
            $sub_child_result=$sub_child_result->result();
           
            $sub_child_row->sub_children = $sub_child_result;  
          }
        }
        $child_row->children = $child_result;
      }
      array_push($final, $child_row);
    }
  }
  return $final;
}
function get_menu_action_name_data()
{
  $ci=& get_instance();
  $ci->load->database(); 
  $ci->db->select('*');
  $query=$ci->db->get("menu_action");
  $result = $query->result_array();
  return $result;
}
function on_page_load_authorization_by_admin()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("roles_json,json_action");
  $ci->db->from("admin");
  $ci->db->where("admin_id", $_SESSION['id']);
  $parent_result = $ci->db->get();
  $admin_menu_json=$parent_result->result_array();

  $main_json_ary=array();
  foreach ($admin_menu_json as $value_json) 
  {
    $arr_roles_json = json_decode($value_json['roles_json']);
    $arr_json_action = json_decode($value_json['json_action'],true);

    foreach ($arr_roles_json as $key_1=> $arj) 
    {
      if(!is_null($arr_json_action))
      {
        if(array_key_exists($arj,$arr_json_action))
        {
          $main_json_ary[$key_1]["menu_id"] = $arj;
          $main_json_ary[$key_1]["menu_action_id"] = $arr_json_action[$arj];;
        }
        else
        {
          $main_json_ary[$key_1]["menu_id"] = $arj;
          $main_json_ary[$key_1]["menu_action_id"] = ""; 
        }
      }
      else
      {
        $main_json_ary[$key_1]["menu_id"] = $arj;
        $main_json_ary[$key_1]["menu_action_id"] = ""; 
      }
    }
  }
  
  if(isset($main_json_ary))
  {
    foreach ($main_json_ary as $key_1 => $MJA) 
    {
      $ci->db->select("menu_link");
      $ci->db->from("menu_admin");
      $ci->db->where("menu_id", $MJA['menu_id']);
      $admin_menu_url_result = $ci->db->get();

      if ($admin_menu_url_result->num_rows() > 0) 
      {
        foreach ($admin_menu_url_result->result_array() as $child_row) 
        {
          $main_json_ary[$key_1]["menu_link"] = $child_row['menu_link'];
        }
      }
    } 
    $tempary=array();
    $get_i_val=0;
    foreach ($main_json_ary as $key_1 => $MJA) 
    {
      if($MJA['menu_link']!="")
      { 
        $tempary[$get_i_val]['menu_link']=$MJA['menu_link'];
        $get_i_val++;
      }

      if((isset($MJA["menu_action_id"])) && ($MJA["menu_action_id"]!=""))
      {
        foreach ($MJA["menu_action_id"] as $key_2 => $MJA_2) 
        {
          $ci->db->select("action_name");
          $ci->db->from("menu_action");
          $ci->db->where("action_id", $MJA_2);
          $action_name_result = $ci->db->get();

          if ($action_name_result->num_rows() > 0) 
          {
            foreach ($action_name_result->result_array() as $action_row) 
            {
              $input = $MJA['menu_link'];
              $result = explode('/',$input);
              $tempary[$get_i_val]['menu_link']=$result[0].'/'.$action_row['action_name'];
              $get_i_val++;
            }
          }
        }
      }
    } 

    foreach ($tempary as $keys_5 => $value_5) 
    {
      if($value_5['menu_link']==$ci->uri->uri_string())
      {
        return 0;
      }
    }
  }
  if($_SESSION['id']=="1" &&current_url()==base_url()."profile")
  {
    return 0;
  }
  return 1;
}

//----Start WardUser Login Menu ---------
function get_warduser_dynamic_menu_list_data()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_ward");
  $ci->db->where("menu_parent_id", "0");
  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    foreach ($parent_result->result() as $child_row) 
    {
      $ci->db->select("*");
      $ci->db->from("menu_ward");
      $ci->db->where("menu_parent_id", $child_row->menu_id);
      $child_result = $ci->db->get();

      if ($child_result->num_rows() > 0) 
      {
        foreach ($child_result->result() as $sub_child_row) 
        {
          $ci->db->select("*");
          $ci->db->from("menu_ward");
          $ci->db->where("menu_parent_id", $sub_child_row->menu_id);
          $sub_child_result = $ci->db->get();

          if ($sub_child_result->num_rows() > 0) 
          {
            $sub_child_row->sub_children = $sub_child_result->result();  
          }
        }
        $child_row->children = $child_result->result();
      }
      array_push($final, $child_row);
    }
  }
  return $final;
}
/*function get_drivers_dynamic_menu_list_data()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_driver");
  $ci->db->where("menu_parent_id", "0");
  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    foreach ($parent_result->result() as $child_row) 
    {
      $ci->db->select("*");
      $ci->db->from("menu_driver");
      $ci->db->where("menu_parent_id", $child_row->menu_id);
      $child_result = $ci->db->get();

      if ($child_result->num_rows() > 0) 
      {
        foreach ($child_result->result() as $sub_child_row) 
        {
          $ci->db->select("*");
          $ci->db->from("menu_driver");
          $ci->db->where("menu_parent_id", $sub_child_row->menu_id);
          $sub_child_result = $ci->db->get();

          if ($sub_child_result->num_rows() > 0) 
          {
            $sub_child_row->sub_children = $sub_child_result->result();  
          }
        }
        $child_row->children = $child_result->result();
      }
      array_push($final, $child_row);
    }
  }
  return $final;
}*/
function fetch_warduser_roles_json()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("roles_json");
  $ci->db->from("ward_user_tbl");
  $ci->db->where("id", $_SESSION['Ward']['Ward_id']);
  $parent_result = $ci->db->get();
  //$parent_result->result()
  //$parent_result->result()
  return $parent_result->result();
}

function get_warduser_dynamic_menu_url()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("*");
  $ci->db->from("menu_ward");
  $parent_result = $ci->db->get();

  $final = array();

  if ($parent_result->num_rows() > 0) 
  {
    foreach ($parent_result->result() as $child_row) 
    {
      array_push($final, $child_row);
    }
  }
  return $final;
}
function on_page_load_authorization_by_warduser()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("roles_json,json_action");
  $ci->db->from("ward_user_tbl");
  $ci->db->where("id", $_SESSION['Ward']['Ward_id']);
  $parent_result = $ci->db->get();
  $admin_menu_json=$parent_result->result_array();

  $main_json_ary=array();
  foreach ($admin_menu_json as $value_json) 
  {
    $arr_roles_json = json_decode($value_json['roles_json']);
    $arr_json_action = json_decode($value_json['json_action'],true);

    foreach ($arr_roles_json as $key_1=> $arj) 
    {
      if(!is_null($arr_json_action))
      {
        if(array_key_exists($arj,$arr_json_action))
        {
          $main_json_ary[$key_1]["menu_id"] = $arj;
          $main_json_ary[$key_1]["menu_action_id"] = $arr_json_action[$arj];;
        }
        else
        {
          $main_json_ary[$key_1]["menu_id"] = $arj;
          $main_json_ary[$key_1]["menu_action_id"] = ""; 
        }
      }
      else
      {
        $main_json_ary[$key_1]["menu_id"] = $arj;
        $main_json_ary[$key_1]["menu_action_id"] = ""; 
      }
    }
  }
  
  if(isset($main_json_ary))
  {
    foreach ($main_json_ary as $key_1 => $MJA) 
    {
      $ci->db->select("menu_link");
      $ci->db->from("menu_ward");
      $ci->db->where("menu_id", $MJA['menu_id']);
      $admin_menu_url_result = $ci->db->get();

      if ($admin_menu_url_result->num_rows() > 0) 
      {
        $child_row=$admin_menu_url_result->result_array();
        $main_json_ary[$key_1]["menu_link"] = $child_row[0]['menu_link'];
      }
    } 

    $tempary=array();
    $get_i_val=0;

    foreach ($main_json_ary as $key_1 => $MJA) 
    {
      if($MJA['menu_link']!="")
      { 
        $tempary[$get_i_val]['menu_link']=$MJA['menu_link'];
        $get_i_val++;
      }

      if((isset($MJA["menu_action_id"])) && ($MJA["menu_action_id"]!=""))
      {
        foreach ($MJA["menu_action_id"] as $key_2 => $MJA_2) 
        {
          $ci->db->select("action_name");
          $ci->db->from("menu_action");
          $ci->db->where("action_id", $MJA_2);
          $action_name_result = $ci->db->get();

          if ($action_name_result->num_rows() > 0) 
          {
            foreach ($action_name_result->result_array() as $action_row) 
            {
              $input = $MJA['menu_link'];
              $result = explode('/',$input);
              $tempary[$get_i_val]['menu_link']=$result[0].'/'.$action_row['action_name'];
              $get_i_val++;
            }
          }
        }
      }
    } 

    foreach ($tempary as $keys_5 => $value_5) 
    {
     
      if($value_5['menu_link']==$ci->uri->uri_string())
      {
        return 0;
      }

    }
  }
  return 1;
}
//----End WardUser Login Menu ---------

//----Start DriverUser Login Menu--------
function on_page_load_authorization_by_driver()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("driver_roles,driver_action");
  $ci->db->from("driver_tbl");
  $ci->db->where("id", $_SESSION['drivers']['driver_id']);
  $parent_result = $ci->db->get();
  $admin_menu_json=$parent_result->result_array();

  $main_json_ary=array();
  foreach ($admin_menu_json as $value_json) 
  {
    $arr_roles_json = json_decode($value_json['driver_roles']);
    $arr_json_action = json_decode($value_json['driver_action'],true);

    foreach ($arr_roles_json as $key_1=> $arj) 
    {
      if(!is_null($arr_json_action))
      {
        if(array_key_exists($arj,$arr_json_action))
        {
          $main_json_ary[$key_1]["menu_id"] = $arj;
          $main_json_ary[$key_1]["menu_action_id"] = $arr_json_action[$arj];
        }
        else
        {
          $main_json_ary[$key_1]["menu_id"] = $arj;
          $main_json_ary[$key_1]["menu_action_id"] = ""; 
        }
      }
      else
      {
        $main_json_ary[$key_1]["menu_id"] = $arj;
        $main_json_ary[$key_1]["menu_action_id"] = ""; 
      }
    }
  }
  
  if(isset($main_json_ary))
  {
    foreach ($main_json_ary as $key_1 => $MJA) 
    {
      $ci->db->select("menu_link");
      $ci->db->from("menu_driver");
      $ci->db->where("menu_id", $MJA['menu_id']);
      $admin_menu_url_result = $ci->db->get();

      if ($admin_menu_url_result->num_rows() > 0) 
      {
        $child_row=$admin_menu_url_result->result_array();
        $main_json_ary[$key_1]["menu_link"] = $child_row[0]['menu_link'];
      }
    } 

    $tempary=array();
    $get_i_val=0;

    foreach ($main_json_ary as $key_1 => $MJA) 
    {
      if($MJA['menu_link']!="")
      { 
        $tempary[$get_i_val]['menu_link']=$MJA['menu_link'];
        $get_i_val++;
      }

      if((isset($MJA["menu_action_id"])) && ($MJA["menu_action_id"]!=""))
      {
        foreach ($MJA["menu_action_id"] as $key_2 => $MJA_2) 
        {
          $ci->db->select("action_name");
          $ci->db->from("menu_action");
          $ci->db->where("action_id", $MJA_2);
          $action_name_result = $ci->db->get();

          if ($action_name_result->num_rows() > 0) 
          {
            foreach ($action_name_result->result_array() as $action_row) 
            {
              $input = $MJA['menu_link'];
              $result = explode('/',$input);
              $tempary[$get_i_val]['menu_link']=$result[0].'/'.$action_row['action_name'];
              $get_i_val++;
            }
          }
        }
      }
    } 

    foreach ($tempary as $keys_5 => $value_5) 
    {
      if($value_5['menu_link']==$ci->uri->uri_string())
      {
        return 0;
      }
    }
  }
  return 1;
}

function fetch_driver_roles_json()
{
  $ci=& get_instance();
  $ci->load->database();  
  
  $ci->db->select("driver_roles");
  $ci->db->from("driver_tbl");
  $ci->db->where("id", $_SESSION['drivers']['driver_id']);
  $parent_result = $ci->db->get();
  return $parent_result->result();
}

//----End DriverUser Login Menu ---------