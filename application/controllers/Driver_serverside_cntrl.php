<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Driver_serverside_cntrl extends CI_Controller 
{
  function __construct() 
  {
    parent::__construct();

    $this->load->helper('data_load');
    $this->load->database();
    $this->load->library('datatables');
   }

  //driver login Module start
  public function fetch_driver_index_admin()
  {
    $this->datatables
    ->select("d.id as did,concat(d.id,',',d.photo,',',d.driver_first_name,',',d.driver_last_name) as driver_pic,concat(d.driver_first_name,' ',d.driver_last_name) as driver_name,w.warehouse_name,d.cab_number,d.contact_number,d.driver_email as email,d.driver_availble,d.status as status,d.id as id,d.password as password ", FALSE)

    ->from('driver_tbl as d')
    ->join('warehouses as w','w on d.warehouse_id=w.id','left');
  
    $this->datatables->add_column("Action",get_Action_driver_index_Admin('$1','$2','$3','$4'),"id,status,email,password");

    echo $this->datatables->generate();
  }

  public function fetch_driver_user_pending_order()
  {
      $driver_id=$_SESSION['drivers']['driver_id'];
      $this->datatables
    ->select("o.id as oid,concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view,o.order_created_datetime as order_created_datetime,o.order_created_datetime as order_created_date,o.order_requested_datetime as order_requested_date,ht.sort_name as htsort_name,hwt.sort_name as hwtsort_name,o.bed_name,concat(o.p_firstname,' ',o.p_lastname) as name,o.p_contactno ,o.order_person_name, pi.product_name,o.total_amount,o.id as id,o.hospital_id as hospital_id,o.ward_id as ward_id", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('hospital_ward_items as hwts','hwts on o.bed_id=hwts.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    ->where('o.order_status','Pending');
    
    $this->datatables->add_column("Actions",get_Action_Pending_Admin('$1','$2','$3'),"id,hospital_id,ward_id");
    
    echo $this->datatables->generate();
  }
 public function fetch_driver_user_onroute_order()
  {   
    $driver_id=$_SESSION['drivers']['driver_id'];
    $warehouse_name=$_SESSION['drivers']['warehouse_name'];
    if(!$warehouse_name=="")
    {
    $this->datatables
    ->select("o.id as oid,concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view,o.order_created_datetime,o.order_deliver_accepted_datetime,o.order_created_datetime as order_created_date,o.order_requested_datetime as order_requested_date,o.order_deliver_accepted_datetime as order_deliver_accepted_date,ht.sort_name as htsort_name,hwt.sort_name as hwtsort_name,o.bed_name,concat(o.p_firstname, ' ',o.p_lastname) as patient_name,o.p_contactno,o.order_person_name,pi.product_name,concat(o.id,',',o.hospital_id,',',o.ward_id) as hospital_data")

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('hospital_ward_items as hwts','hwts on o.bed_id=hwts.id','left')
    ->join('driver_tbl as dtbl','o.driver_id=dtbl.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    ->where('o.order_status','OnRoute')

    ->where('o.driver_id',$driver_id);
    echo $this->datatables->generate();
  }
    
  }
   public function fetch_driver_user_completed_delivery()
  {   
    $driver_id=$_SESSION['drivers']['driver_id'];
    $warehouse_name=$_SESSION['drivers']['warehouse_name'];
    $today_date=date('Y-m-d'); 
    if(!$warehouse_name=="")
    {
    $this->datatables
    ->select("o.id as oid,concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view,o.order_created_datetime,o.order_created_datetime as order_created_date,o.order_requested_datetime as order_requested_date,o.order_deliver_accepted_datetime as order_deliver_accepted_date,ht.sort_name as htsort_name,hwt.sort_name as hwtsort_name,o.bed_name,concat(o.p_firstname, ' ',o.p_lastname) as patient_name,o.p_contactno,o.order_person_name,pi.product_name,pii.product_barcode,o.order_deliver_datetime as order_deliver_date1,(case when (DATEDIFF('$today_date',o.order_deliver_datetime) = 0) then 0 else DATEDIFF('$today_date',o.order_deliver_datetime) end) as days, o.id,o.driver_agreement_pdf_file")

    ->from('orders as o') 
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('hospital_ward_items as hwts','hwts on o.bed_id=hwts.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    ->join('products_item as pii',"JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id,'$[0]'))=pii.id",'left')
    ->where('o.order_status=','OnRent')
    ->where('o.driver_id',$driver_id);
   
     $this->datatables->add_column("Actions",get_completed_delivery_action('$1','$2'),"o.id,o.driver_agreement_pdf_file");

    echo $this->datatables->generate();
    }
  }


 public function fetch_driver_user_pending_pickup()
  {  
   $warehouse_name=$_SESSION['drivers']['warehouse_name'];
   $today_date=date('Y-m-d');  
    if(!$warehouse_name=="")
    { 
    $this->datatables
    ->select("o.id as oid,concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view,o.order_created_datetime,o.order_created_datetime as order_created_date,o.order_pickup_requested_datetime as order_pickup_requested_date,ht.sort_name as htsort_name,hwt.sort_name as hwtsort_name,o.bed_name,concat(o.p_firstname, ' ',o.p_lastname) as patient_name,o.p_contactno,o.order_person_name,pi.product_name,pii.product_barcode,o.order_deliver_datetime as order_deliver_date1,o.order_pickup_requested_datetime,(case when (DATEDIFF('$today_date',o.order_deliver_datetime) = 0) then 0 else DATEDIFF('$today_date',o.order_deliver_datetime) end) as days,concat(o.id,',',o.hospital_id,',',o.ward_id)")

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('hospital_ward_items as hwts','hwts on o.bed_id=hwts.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    ->join('products_item as pii',"JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id,'$[0]'))=pii.id",'left')
    ->where('o.order_status','Pickup');
  
    echo $this->datatables->generate();
    }
  }

   public function fetch_driver_user_mypickup()
  {

    $driver_id=$_SESSION['drivers']['driver_id'];
    $warehouse_name=$_SESSION['drivers']['warehouse_name'];
    $today_date=date('Y-m-d');  
    if(!$warehouse_name=="")
    {
    $this->datatables
    ->select("o.id as oid,concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view,o.order_created_datetime,o.order_pickup_accept_datetime,o.order_pickup_accept_datetime as order_pickup_accept_date,ht.sort_name as htsort_name,hwt.sort_name as hwtsort_name,o.bed_name,concat(o.p_firstname, ' ',o.p_lastname) as patient_name,o.p_contactno,o.order_person_name,pi.product_name,pii.product_barcode,o.order_deliver_datetime as order_deliver_date1, (case when (DATEDIFF('$today_date',o.order_deliver_datetime) = 0) then 0 else DATEDIFF('$today_date',o.order_deliver_datetime) end) as days,concat(o.id,',',o.hospital_id,',',o.ward_id)")

    ->from('orders as o') 
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('hospital_ward_items as hwts','hwts on o.bed_id=hwts.id','left')
    ->join('driver_tbl as dtbl','o.driver_id=dtbl.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    ->join('products_item as pii',"JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id,'$[0]'))=pii.id",'left')
    ->where('o.order_status','OnPickup')
    ->where('o.pickup_driver_id',$driver_id);
    echo $this->datatables->generate();
    }
  }
 public function fetch_driver_user_completed_pickup()
  {   
    $driver_id=$_SESSION['drivers']['driver_id'];
    $warehouse_name=$_SESSION['drivers']['warehouse_name'];
    if(!$warehouse_name=="")
    { 
    $this->datatables
    ->select("o.id as oid,concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view,o.order_created_datetime,o.order_deliver_datetime as order_deliver_date,o.order_pickup_datetime as order_pickup_date,ht.sort_name as htsort_name,hwt.sort_name as hwtsort_name,o.bed_name,concat(o.p_firstname,' ',o.p_lastname) as patient_name,o.p_contactno,o.order_person_name,pi.product_name,pii.product_barcode, o.order_deliver_datetime as order_deliver_date1,o.order_pickup_datetime as order_pickup_datetime1,(case when (DATEDIFF(o.order_pickup_datetime,o.order_deliver_datetime) = 0) then 1 else DATEDIFF(o.order_pickup_datetime,o.order_deliver_datetime) end) as days,concat(o.id,',',o.hospital_id,',',o.ward_id)")

    ->from('orders as o') 
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('hospital_ward_items as hwts','hwts on o.bed_id=hwts.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    ->join('products_item as pii',"JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id,'$[0]'))=pii.id",'left')
    ->where('o.order_status','Completed')
    ->where('o.pickup_driver_id',$driver_id);
    echo $this->datatables->generate();
    }
  }
  public function fetch_driver_user_pending_faulty()
  {
    $warehouse_name=$_SESSION['drivers']['warehouse_name'];
    if(!$warehouse_name=="")
    { 
    $this->datatables
    ->select("o.id as oid,concat(ordf.faulty_id,',',o.id,',',o.hospital_id,',',o.ward_id) as normal_view,concat(ordf.faulty_id,',',o.id,',',o.hospital_id,',',o.ward_id) as order_data,o.order_created_datetime as order_datetime,o.order_created_datetime as rent_datetime,o.order_created_datetime as request_datetime,o.order_created_datetime as order_date,o.order_created_datetime as rent_date,o.order_created_datetime as request_date,ht.sort_name as htsort_name,hwt.sort_name as hwtsort_name,o.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty,concat(o.id,',',o.hospital_id,',',o.ward_id,',',ordf.faulty_id)")

    ->from('orders as o') 
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('hospital_ward_items as hwts','hwts on o.bed_id=hwts.id','left')
    ->join('order_faulty as ordf','ordf on o.id=ordf.order_id','left')
    ->where('o.order_status','OnRent')
    ->where('ordf.faulty_status','Faulty')
    ->where('o.faulty_status',1)
    ->where('ordf.driver_id',0);
    echo $this->datatables->generate();
    }
  }
  public function fetch_driver_user_myfaulty()
  {
     $driver_id=$_SESSION['drivers']['driver_id'];
     $warehouse_name=$_SESSION['drivers']['warehouse_name'];
    if(!$warehouse_name=="")
    {
    $this->datatables
    ->select("o.id as oid,concat(o.id,',',o.hospital_id,',',o.ward_id,',',ordf.faulty_id) as normal_view,concat(o.id,',',o.hospital_id,',',o.ward_id,',',ordf.faulty_id) as order_data,o.order_created_datetime as order_datetime,o.order_created_datetime as rent_datetime,o.order_created_datetime as request_datetime,o.order_created_datetime as order_date,o.order_created_datetime as rent_date,o.order_created_datetime as request_date,ht.sort_name as htsort_name,hwt.sort_name as hwtsort_name,o.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty,concat(o.id,',',o.hospital_id,',',o.ward_id,',',ordf.faulty_id)")

    ->from('orders as o') 
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('hospital_ward_items as hwts','hwts on o.bed_id=hwts.id','left')
    ->join('order_faulty as ordf','ordf on o.id=ordf.order_id','left')
    ->where('o.order_status','OnRent')
    ->where('ordf.faulty_status','Faulty')
    ->where('o.faulty_status',1)
    ->where('ordf.driver_id',$driver_id);
    echo $this->datatables->generate();
    }
  }
  public function fetch_driver_user_completed_faulty()
  {
    $driver_id=$_SESSION['drivers']['driver_id'];
    $warehouse_name=$_SESSION['drivers']['warehouse_name'];
    if(!$warehouse_name=="")
    {
    $this->datatables
    ->select("o.id as oid,concat(o.id,',',o.hospital_id,',',o.ward_id,',',ordf.faulty_id) as normal_view,concat(o.id,',',o.hospital_id,',',o.ward_id,',',ordf.faulty_id) as order_data,o.order_created_datetime as order_datetime,o.order_created_datetime as rent_datetime,o.order_created_datetime as request_datetime,o.order_created_datetime as order_date,o.order_created_datetime as rent_date,o.order_created_datetime as request_date,ht.sort_name as htsort_name,hwt.sort_name as hwtsort_name,o.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty,concat(o.id,',',o.hospital_id,',',o.ward_id,',',ordf.faulty_id)")

    ->from('orders as o') 
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('hospital_ward_items as hwts','hwts on o.bed_id=hwts.id','left')
    ->join('order_faulty as ordf','ordf on o.id=ordf.order_id','left')
    ->where('o.order_status','OnRent')
    ->where('ordf.faulty_status','Completed')
    ->where('o.faulty_status',0)
    ->where('ordf.driver_id',$driver_id);
    echo $this->datatables->generate();
    }
  }
  public function fetch_driver_user_warehouse_stock()
  {
    $driver_id=$_SESSION['drivers']['driver_id'];
    $warehouse_name=$_SESSION['drivers']['warehouse_name'];
    if(!$warehouse_name=="")
    {
    $this->datatables->select("prd.product_name,pc.cat_name,sc.scat_name,(SELECT count(product_id) FROM products_item as pi WHERE pi.product_id=prd.id and pi.warehouse_id=(SELECT warehouse_id FROM driver_tbl WHERE id='$driver_id') and pi.product_item_status='Available') as product_qty,prd.id as pid")
     ->from('products prd,primary_category pc,secondary_category sc,products_item prdi')
     ->where("prd.category_id=pc.cat_id and prd.subcategory_id=sc.scat_id and prd.id=prdi.product_id and  prdi.delete_barcode is null and prdi.warehouse_id=(SELECT warehouse_id FROM driver_tbl WHERE id='$driver_id') and prdi.product_item_status='Available' ")
     ->group_by('prdi.product_id,prdi.warehouse_id');
     echo $this->datatables->generate();
   }
  }
  //End driver login Module

}    