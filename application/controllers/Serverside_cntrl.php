<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Serverside_cntrl extends CI_Controller 
{
	function __construct() 
	{
    parent::__construct();

    $this->load->helper('data_load');
    $this->load->model('Order_mdl');
    $this->load->model('Product_mdl');
    $this->load->model('Category_mdl');
    $this->load->model('Warduser_mdl');
    $this->load->database();
    $this->load->library('datatables');
	}
  public function fetch_admin_user()
  {
     $this->datatables->select("a.admin_id,a.admin_name,admin_phone,a.admin_email,a.admin_id as id,")
     ->from('admin as a')
     ->where('a.admin_id Not In(1)');
     echo $this->datatables->generate();
  }
  public function fetch_all_order()
  {   
    $this->datatables->select("o.id as oid,
            concat(o.id,',',o.hospital_id,',',o.ward_id) as view,
            o.order_created_datetime as order_created_datetime,
            o.faulty_status as faulty_status, 
            ht.sort_name as htsort_name,
            ht.sort_name as hide_hospital,
            hwt.sort_name as hwtsort_name,  
            hwt.sort_name as hide_ward,
            o.bed_name,
            o.bed_name as hide_bed,
            concat(p_firstname,' ',p_lastname) as name,
            concat(p_firstname,' ',p_lastname) as hide_patient,
            o.p_contactno,
            o.p_contactno as hide_contact,
            o.order_person_name ,
            pi.product_name,
            (case when o.faulty_status=0 then (select pii1.product_barcode from products_item as pii1 where CASE WHEN JSON_VALID(oi.product_item_id) then JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id, '$[0]'))=pii1.id else null end) else (select pii1.product_barcode from products_item as pii1 where CASE WHEN JSON_VALID(oi.faulty_product_item_id) then JSON_UNQUOTE(JSON_EXTRACT(oi.faulty_product_item_id, '$[0]'))=pii1.id else null end) end) as bar_code , 
            o.order_deliver_datetime,
            o.order_pickup_datetime,
           (case when (DATEDIFF(o.order_deliver_datetime,o.order_created_datetime) = 0) then 1 else DATEDIFF(o.order_deliver_datetime,o.order_created_datetime) end) as days,
           
            order_status as status,
            o.hospital_id as hospital_id,
            o.ward_id as ward_id,
            o.driver_agreement_pdf_file as agreement,
            o.id as id", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    //->join('products_item as pii',"JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id,'$[0]'))=pii.id and o.order_status='OnRent'",'right')
    //->join('products_item as pii',"CASE WHEN JSON_VALID(oi.product_item_id) then JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id,'$[0]'))=pii.id ELSE null END",'left')
    ->join('hospital_ward_tbl as hwt','o.ward_id=hwt.id','left')
    ->join('driver_tbl as dtbl','o.driver_id=dtbl.id','left');
   
    $this->datatables->add_column("Actions",get_Action('$1','$2','$3','$4','$5','$6','$7','$8'),"id,status,hospital_id,ward_id,agreement,faulty_status");
    echo $this->datatables->generate();
 
  }
 public function fetch_pending_order_admin()
  {  
   
    $this->datatables
    ->select("o.id as oid,
            concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view,
            o.order_created_datetime as order_created_datetime, 
          
             o.order_created_datetime as order_created_date, 
            o.order_requested_datetime as order_requested_date,
            ht.sort_name as htsort_name, 
            ht.sort_name as hide_hospital, 
            hwt.sort_name as hwtsort_name, 
            hwt.sort_name as hide_ward, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname,' ',o.p_lastname) as name, 
            concat(o.p_firstname,' ',o.p_lastname) as hide_patient, 
            o.p_contactno, 
            o.p_contactno as hide_contact, 
            o.order_person_name, 
            pi.product_name,
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    ->join('driver_tbl as dtbl','o.driver_id=dtbl.id','left')
    ->where('o.order_status','Pending');

    $this->datatables->add_column("Actions",get_Action_Pending_Admin('$1','$2','$3'),"id,hospital_id,ward_id");
    
    echo $this->datatables->generate();
  }
 public function fetch_onroute_order_admin()
  {   
  
    $this->datatables
    ->select("o.id as oid, 
        concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view, 
        o.order_created_datetime as order_created_datetime, 
      
       
        o.order_created_datetime as order_created_date, 
        o.order_requested_datetime as order_requested_date, 
        o.order_deliver_accepted_datetime as order_deliver_accepted_date, 
            ht.sort_name as htsort_name, 
            ht.sort_name as hide_hospital, 
            hwt.sort_name as hwtsort_name, 
            hwt.sort_name as hide_ward, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname, ' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname, ' ',o.p_lastname) as hide_patient, 
            concat(dtbl.driver_first_name, ' ',dtbl.driver_last_name) as driver_name, 
            concat(dtbl.driver_first_name, ' ',dtbl.driver_last_name) as hide_driver, 
            o.p_contactno, 
            o.p_contactno as hide_concat, 
            o.order_person_name, 
            pi.product_name,
            o.order_deliver_accepted_datetime as order_deliver_accepted_date1, 
           
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    ->join('driver_tbl as dtbl','o.driver_id=dtbl.id','left')
    ->where('o.order_status','OnRoute');
    
    $this->datatables->add_column("Actions",get_Action_OnRoute_Admin('$1','$2','$3'),"oid,hospital_id,ward_id");

    echo $this->datatables->generate();
  }
  public function fetch_draft_order_admin()
  {
    $this->datatables
    ->select("o.id as oid, 
            concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view, 
            o.order_created_datetime as order_created_datetime, 
            o.order_requested_datetime as order_requested_datetime,
            o.order_created_datetime as order_created_date, 
            o.order_requested_datetime as order_requested_date, 
            ht.sort_name as htsort_name, 
            ht.sort_name as hide_hospital, 
            hwt.sort_name as hwtsort_name, 
            hwt.sort_name as hide_ward, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname, ' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname, ' ',o.p_lastname) as hide_patient, 
            o.p_contactno, 
            o.p_contactno as hide_concat, 
            o.total_qty, 
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->where('o.order_status','Draft');
    
    $this->datatables->add_column("Actions",get_Action_OnRoute_Admin('$1','$2','$3'),"id,hospital_id,ward_id");

    echo $this->datatables->generate();
  }
  public function fetch_onrent_order_admin()
  {
     $today_date=date('Y-m-d');   
    $this->datatables
    ->select("o.id as oid,
    concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view,
    o.order_created_datetime as order_deliver_datetime,
    o.faulty_status as faulty_status,
    ht.sort_name as htsort_name,
    ht.sort_name as hide_hospital, 
    hwt.sort_name as hwtsort_name,
    hwt.sort_name as hide_ward, 
    o.bed_name,
    o.bed_name as hide_bed, 
    concat(o.p_firstname, ' ', o.p_lastname) as patient_name,
    concat(o.p_firstname, ' ', o.p_lastname) as hide_patient, 
    concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name,
     
    o.p_contactno,
    o.p_contactno as hide_contact, 
    o.order_person_name,
    pi.product_name,
    (case when o.faulty_status=0 then (select pii1.product_barcode from products_item as pii1 where CASE WHEN JSON_VALID(oi.product_item_id) then JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id, '$[0]'))=pii1.id else null end) else (select pii1.product_barcode from products_item as pii1 where CASE WHEN JSON_VALID(oi.faulty_product_item_id) then JSON_UNQUOTE(JSON_EXTRACT(oi.faulty_product_item_id, '$[0]'))=pii1.id else null end) end) as bar_code , 
    o.order_deliver_datetime as order_deliver_date1,
    (case when (DATEDIFF('$today_date',o.order_deliver_datetime) = 0) then 0 else DATEDIFF('$today_date',o.order_deliver_datetime) end) as days,
    concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as hide_d_driver,
    o.id as id,
    o.hospital_id as hospital_id,
    o.ward_id as ward_id,
    o.driver_agreement_pdf_file as agreement", FALSE) 

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('driver_tbl as dtbl','o.driver_id=dtbl.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
   /* ->join('products_item as pii',"JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id,'$[0]'))=pii.id",'left')*/
    ->where('o.order_status','OnRent');
    
     $this->datatables->add_column("Actions",get_Action_OnRent_Admin('$1','$2','$3','$4','$5'),"id,hospital_id,ward_id,agreement,faulty_status");

    echo $this->datatables->generate();
  }
   public function fetch_completed_order_admin()
  {
    $this->datatables
    ->select("o.id as oid, 
            concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view, 
            o.order_created_datetime as order_deliver_datetime, 
           
            o.order_deliver_datetime as order_deliver_date, 
            o.order_pickup_datetime as order_pickup_date, 
         
            ht.sort_name as htsort_name, 
            ht.sort_name as hide_hospital, 
            hwt.sort_name as hwtsort_name, 
            hwt.sort_name as hide_ward, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname,' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname,' ',o.p_lastname) as hide_patient, 
            o.order_person_name,
            o.order_person_name as df,
            pi.product_name, 
            pi.product_name as fg,
            o.p_contactno, 
            o.p_contactno as hide_contact, 
            pii.product_barcode,
            o.order_deliver_datetime as order_deliver_date1,
            o.order_pickup_datetime as order_pickup_datetime1,
            (case when (DATEDIFF(o.order_pickup_datetime,o.order_deliver_datetime) = 0) then 1 else DATEDIFF(o.order_pickup_datetime,o.order_deliver_datetime) end) as days, 
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id, 
            o.driver_agreement_pdf_file as agreement", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('driver_tbl as dtbl','o.driver_id=dtbl.id','left')
    ->join('driver_tbl as dtbl_p','o.pickup_driver_id=dtbl_p.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
     ->join('products_item as pii',"JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id,'$[0]'))=pii.id",'left')
    ->where('o.order_status','Completed');
    
    $this->datatables->add_column("Actions",get_Action_OnRent_Admin('$1','$2','$3','$4'),"id,hospital_id,ward_id,agreement");
    
    echo $this->datatables->generate();
  }
  public function fetch_pickup_order_admin()
  {
    $today_date=date('Y-m-d');
    $this->datatables
    ->select("o.id as oid, 
            concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view, 
            o.order_created_datetime as order_created_datetime, 
            o.order_pickup_requested_datetime as order_pickup_requested_datetime,
            o.order_created_datetime as order_created_date, 
            o.order_pickup_requested_datetime as order_pickup_requested_date, 
            ht.sort_name as htsort_name, 
            ht.sort_name as hide_hospital, 
            hwt.sort_name as hwtsort_name, 
            hwt.sort_name as hide_ward, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname, ' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname, ' ',o.p_lastname) as hide_patient, 
            o.p_contactno, 
            o.p_contactno as hide_concat, 
            o.order_person_name , 
            pi.product_name, 
            pii.product_barcode,
            o.order_deliver_datetime as order_deliver_date1,
             (case when (DATEDIFF('$today_date',o.order_deliver_datetime) = 0) then 0 else DATEDIFF('$today_date',o.order_deliver_datetime) end) as days, 
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    ->join('products_item as pii',"JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id,'$[0]'))=pii.id",'left')
    ->where('o.order_status','Pickup');
    
    $this->datatables->add_column("Actions",get_Action_OnRoute_Admin('$1','$2','$3'),"id,hospital_id,ward_id");

    echo $this->datatables->generate();
  }
  public function fetch_onpickup_order_admin()
  {
    $today_date=date('Y-m-d');
    $this->datatables
    ->select("o.id as oid, 
            concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view, 
            o.order_pickup_requested_datetime as order_pickup_requested_datetime, 
            o.order_pickup_accept_datetime as order_pickup_accept_datetime, 
            o.order_pickup_requested_datetime as order_pickup_requested_date, 
            o.order_pickup_accept_datetime as order_pickup_accept_date, 
            ht.sort_name as htsort_name, 
            ht.sort_name as hide_hospital, 
            hwt.sort_name as hwtsort_name, 
            hwt.sort_name as hide_ward, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname,' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname,' ',o.p_lastname) as hide_patient, 
            concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as pickup_driver_name, 
            concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as hide_pickup_driver, 
            o.p_contactno, 
            o.p_contactno as hide_contact, 
            o.order_person_name,
            pi.product_name, 
            pii.product_barcode,
            o.order_deliver_datetime as order_deliver_date1,
            o.order_deliver_datetime as order_deliver_date1,
           (case when (DATEDIFF('$today_date',o.order_deliver_datetime) = 0) then 0 else DATEDIFF('$today_date',o.order_deliver_datetime) end) as days, 
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id", FALSE)
    
    ->from('orders as o')
    ->join('hospital_tbl as ht', 'o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    ->join('products_item as pii',"JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id,'$[0]'))=pii.id",'left')
    ->join('driver_tbl as dtbl','o.driver_id=dtbl.id','left')
    ->where('o.order_status','OnPickup');
    
    $this->datatables->add_column("Actions",get_Action_OnRoute_Admin('$1','$2','$3'),"id,hospital_id,ward_id");

    echo $this->datatables->generate();
  }
  public function fetch_faulty_order_admin()
  {

     $this->datatables
    ->select("o.id as oid,
            concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view, 
            concat(o.id,',',ordf.faulty_id,',',o.hospital_id,',',o.ward_id) as faulty_view, 
            o.order_created_datetime as order_created_datetime, 
            o.order_deliver_datetime as order_deliver_datetime, 
            o.order_requested_datetime as order_requested_datetime, 
            o.order_created_datetime as order_created_date, 
            o.order_deliver_datetime as order_deliver_date, 
            o.order_requested_datetime as order_requested_date, 
            ht.sort_name as htsort_name, 
            ht.sort_name as hide_hospital, 
            hwt.sort_name as hwtsort_name, 
            hwt.sort_name as hide_ward, 
            o.bed_name, 
            o.bed_name as hide_bed, (select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty, 
            o.id as id, 
            ordf.faulty_id as faulty_id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'ht on o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('order_faulty as ordf','o.id=ordf.order_id','left')
    
    ->where('o.order_status','OnRent')
    ->where('o.faulty_status','1')
    ->where('ordf.driver_id','0')
    ->where('ordf.faulty_status','Faulty');
    
    $this->datatables->add_column("Actions",get_Action_Faulty_Admin('$1','$2','$3','$4'),"id,faulty_id,hospital_id,ward_id");

    echo $this->datatables->generate();
  }
  public function fetch_onfaulty_order_admin()
  {

    $this->datatables
    ->select("o.id as oid,
            concat(o.id,',',o.hospital_id,',',o.ward_id) as normal_view, 
            concat(o.id,',',ordf.faulty_id,',',o.hospital_id,',',o.ward_id) as faulty_view, 
            o.order_created_datetime as order_created_datetime, 
            o.order_deliver_datetime as order_deliver_datetime, 
            o.order_requested_datetime as order_requested_datetime,
            o.order_created_datetime as order_created_date, 
            o.order_deliver_datetime as order_deliver_date, 
            o.order_requested_datetime as order_requested_date,
            ht.sort_name as htsort_name, 
            ht.sort_name as hide_hospital, 
            hwt.sort_name as hwtsort_name, 
            hwt.sort_name as hide_ward, 
            o.bed_name, 
            o.bed_name as hide_bed, (select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty, 
            o.id as id, 
            ordf.faulty_id as faulty_id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht', 'ht on o.hospital_id=ht.id', 'left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('order_faulty as ordf','o.id=ordf.order_id','left')
    
    ->where('o.order_status','OnRent')
    ->where('o.faulty_status','1') 
    ->where('ordf.driver_id!=','0')
    ->where('ordf.faulty_status','Faulty');
    
    $this->datatables->add_column("Actions",get_Action_Faulty_Admin('$1','$2','$3','$4'),"id,faulty_id,hospital_id,ward_id");

    echo $this->datatables->generate();
  }
 public function fetch_primary_category()
  {
      $this->datatables->select("cat_id,concat(cat_name,',',cat_id) as cat_name,remarks,status")->from('primary_category');
      $this->datatables->add_column("Actions",get_primary_category_action('$1','$2','$3'),"cat_id,status,cat_name");
      echo $this->datatables->generate();
      
  }
public function fetch_hospital_index()
  {
    $this->datatables->select("HT.id,concat(HT.id,',',HT.hospital_name),HT.sort_name,HCM.hospital_category_name,concat(HU.hospital_admin_fname,' ',HU.hospital_admin_lname) as contact_name,HU.hospital_admin_email,HU.hospital_admin_password,HU.hospital_admin_contact,(select count(CAS.ward_id) from hospital_ward_items as CAS where HT.id=CAS.hospital_id) as ward_no,concat(cast((SELECT count(id) FROM orders where hospital_id=HT.id and order_status='OnRent') as char(10)),'-',cast((SELECT count(id) FROM orders where hospital_id=HT.id  and order_status='Pending') as char(10)),'-',cast((SELECT count(id) FROM orders where hospital_id=HT.id and order_status!='Deleted') as char(10)),'-',cast((SELECT count(id) FROM orders where hospital_id=HT.id and order_status='Completed') as char(10))) as order_data,HT.status")
       ->from('hospital_tbl as HT')
       ->join('hospitsal_user as HU','on HT.id=HU.hospital_id','left')
       ->join('hospital_category_master as HCM','HT.hospital_category_id=HCM.id','left');
      $this->datatables->add_column("Action",get_hospital_action('$1','$2','$3','$4','$5','$6','$7'),"HT.id,HT.status,onrent_order,pending_order,total_order,HU.hospital_admin_email,HU.hospital_admin_password"); 
      echo $this->datatables->generate();
  }
  public function fetch_warduser_index_admin()
  {
    $this->datatables
    ->select("concat(WUT.id,',',concat (WUT.firstname,' ',WUT.lastname)) as ward_name,HT.sort_name as htsort_name,HWT.sort_name as HWTsort_name,WUT.contact,WUT.email as email,WUT.status as status,WUT.id as id,WUT.hospital_id as hosp_id,WUT.password as password", FALSE)

    ->from('ward_user_tbl as WUT')
    ->join('hospital_ward_tbl as HWT','HWT ON WUT.ward_id=HWT.id','left')
    ->join('hospital_tbl as HT','HT ON WUT.hospital_id=HT.id','left');
    
    $this->datatables->add_column("Actions",get_Action_warduser_index_Admin('$1','$2','$3','$4','$5'),"id,status,email,password,hosp_id");

    echo $this->datatables->generate();
  }
  public function fetch_faulty_product_admin()
  {
    $this->datatables
    ->select("prdi.id as prd_id,concat(prdi.id,',',prdi.product_id,',',prdi.warehouse_id,',',prd.category_id,',',prd.product_name) as faulty_view,prdi.product_barcode,wrh.warehouse_name,prdi.id as id,prdi.product_id as product_id,prdi.warehouse_id as warehouse_id,prd.category_id as category_id", FALSE)
    ->from('products as prd')
    ->join('products_item as prdi','prdi ON prd.id=prdi.product_id','left')
    ->join('warehouses as wrh','wrh ON wrh.id=prdi.warehouse_id','left')
    ->where('prdi.product_item_status','Faulty');
    $this->datatables->add_column("Repair",get_Action_faulty_product_Admin('$1','$2','$3','$4'),"id,product_id,warehouse_id,category_id");
    echo $this->datatables->generate();
  }
  public function fetch_product_index_admin()
  {
    $this->datatables
    ->select("prd.id as prd_id,concat(prd.id,',',prd.product_name,',',prd.category_id) as product_name,p.cat_name,s.scat_name,prd.rent_cost,concat(cast((select count(prd_itm.product_id) from products_item prd_itm where prd.id=prd_itm.product_id and product_item_status='OnRent') as char(10)),'-',(select count(prd_itm.product_id) from products_item prd_itm where prd.id=prd_itm.product_id)-(select count(prd_itm.product_id) from products_item prd_itm where prd.id=prd_itm.product_id and product_item_status='OnRent')-(select count(prd_itm.product_id) from products_item prd_itm where prd.id=prd_itm.product_id and product_item_status='Faulty'),'-',cast((select count(prd_itm.product_id) from products_item prd_itm where prd.id=prd_itm.product_id and product_item_status='Faulty') as char(10)),'-',cast((select count(prd_itm.product_id) from products_item prd_itm where prd.id=prd_itm.product_id) as char(10))) as stock_status,prd.id as id,prd.category_id as category_id", FALSE)
    ->from('products as prd')
    ->join('primary_category as p','p on p.cat_id=prd.category_id','left')
    ->join('secondary_category as s ','s on s.scat_id=prd.subcategory_id','left');
    
    $this->datatables->add_column("Action",get_Action_product_index_Admin('$1','$2'),"id,category_id");

    echo $this->datatables->generate();
  }
  
  public function fetch_secondary_category()
  {
    $this->datatables->select("s.scat_id,concat(s.scat_name,',',s.scat_id) as scat_name,p.cat_name,s.remarks,s.status")->from('secondary_category as s')->join('primary_category as p','p on s.cat_id=p.cat_id','left');
    $this->datatables->add_column("Action",get_secondary_category_action('$1','$2','$3'),"s.scat_id,s.status,scat_name");
    echo $this->datatables->generate(); 
  }

   public function fetch_hospital_main_index()
  {
      $this->datatables->select("HT.id,HT.hospital_name,HCM.hospital_category_name,concat(HU.hospital_admin_fname,' ',HU.hospital_admin_lname) as contact_name,HU.hospital_admin_email,HU.hospital_admin_password,HU.hospital_admin_contact,(select count(CAS.ward_id) from hospital_ward_items as CAS where HT.id=CAS.hospital_id) as ward_no,(SELECT count(id) FROM orders where hospital_id=HT.id and order_status='OnRent') as onrent_order,(SELECT count(id) FROM orders where hospital_id=HT.id  and order_status='Pending') as pending_order,(SELECT count(id) FROM orders where hospital_id=HT.id) as total_order,HT.status")
       ->from('hospital_tbl as HT')
       ->join('hospitsal_user as HU','on HT.id=HU.hospital_id','left')
       ->join('hospital_category_master as HCM','HT.hospital_category_id=HCM.id','left');
      $this->datatables->add_column("Action",get_hospital_action('$1','$2','$3','$4','$5','$6','$7'),"HT.id,HT.status,onrent_order,pending_order,total_order,HU.hospital_admin_email,HU.hospital_admin_password"); 
      echo $this->datatables->generate();
  }

  public function fetch_warehouse_index_admin()
  {
    $this->datatables
    ->select("id as warehouse_id,concat(id,',',warehouse_name) as warehouse_name,cab_number,warehouse_address,remarks,status as status,id as id", FALSE)

    ->from('warehouses');
    
    $this->datatables->add_column("Action",get_Action_warehouse_index_Admin('$1','$2'),"id,status");

    echo $this->datatables->generate();
  }
  public function fetch_hospital_ward_index_admin()
  {
    $this->datatables
    ->select("concat(id,',',hospital_ward_name) as hospital_ward_name,sort_name,remarks,status as status,id as id", FALSE)

    ->from('hospital_ward_tbl');
    
    $this->datatables->add_column("Action",get_Action_warehouse_index_Admin('$1','$2'),"id,status");

    echo $this->datatables->generate();
  }
  public function fetch_hospital_discount_index_admin()
  {
    $this->datatables
    ->select("HDM.ID as id,concat(HDM.ID,',',HDM.mehotd_name) as mehotd_name,(select count(DMI.method_id) from hospital_discount_method_items as DMI where DMI.method_id=HDM.id) as num_record,HDM.remarks,HDM.status as status", FALSE)

    ->from('hospital_discount_method as HDM')
    ->join('hospital_discount_method_items as HDMS','HDMS ON HDM.id = HDMS.method_id','left')
    ->group_by('HDM.ID');    

    $this->datatables->add_column("Action",get_Action_warehouse_index_Admin('$1','$2'),"id,status");

    echo $this->datatables->generate();
  }
  public function fetch_hospital_category_index_admin()
  {
    $this->datatables
    ->select("HCM.ID as id,concat(HCM.ID,',',HCM.hospital_category_name) as hospital_category_name,HDM.mehotd_name,HCM.remarks,HCM.status as status", FALSE)

    ->from('hospital_category_master as HCM')
    ->join('hospital_discount_method as HDM','HDM ON HCM.hospital_discount_method_id = HDM.ID','left');
        
    $this->datatables->add_column("Action",get_Action_warehouse_index_Admin('$1','$2'),"id,status");

    echo $this->datatables->generate();
  }
  
  public function fetch_warduser_orderlist_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
    
    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

    $this->datatables
    ->select("concat(o.id,',',o.hospital_id,',',o.ward_id) as view, 
            o.order_created_datetime as order_created_datetime,
            o.order_created_datetime as order_date,  
            ht.sort_name as htsort_name, 
         
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname,' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname,' ',o.p_lastname) as hide_patient, 
            o.p_contactno, 
            o.p_contactno as hide_contact, 
           
            o.order_status as order_status, 
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id, 
            o.bed_id as bed_id, 
            o.faulty_status as faulty_status, 
            o.driver_agreement_pdf_file as agreement", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht','ht ON o.hospital_id=ht.id','left')    
    ->where('o.ward_id',$ward_id)
    ->where('o.hospital_id', $hospital_id);
    
    $this->datatables->add_column("Actions",get_Action_warduser_orderlist('$1','$2','$3','$4','$5','$6','$7'),"id,hospital_id,ward_id,bed_id,order_status,faulty_status,agreement");

    echo $this->datatables->generate();
  }

  public function fetch_warduser_order_pending_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);

    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

     $this->datatables
    ->select("concat(o.id,',',o.hospital_id,',',o.ward_id) as view, 
            o.order_created_datetime as order_created_datetime, 
         
            o.order_created_datetime as order_created_date, 
            o.order_requested_datetime as order_requested_date,
           
            ht.sort_name as hide_hospital, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname,' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname,' ',o.p_lastname) as hide_patient, 
            o.p_contactno, 
            o.p_contactno as hide_contact, 
         
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id, 
            o.bed_id as bed_id, 
            o.order_status as order_status", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht','ht on o.hospital_id=ht.id','left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    
    ->where('o.ward_id',$ward_id)
    ->where('o.hospital_id',$hospital_id)
    ->where('o.order_status','Pending');

    $this->datatables->add_column("Actions",get_Action_warduser_order_pending('$1','$2','$3','$4','$5'),"id,hospital_id,ward_id,bed_id,order_status");

    echo $this->datatables->generate();
  }
  public function fetch_warduser_order_onroute_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
    
    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

     $this->datatables
    ->select("concat(o.id,',',o.hospital_id,',',o.ward_id) as view, 
            o.order_created_datetime as order_created_datetime, 
         
            o.order_deliver_accepted_datetime as order_deliver_accepted_datetime,
             o.order_created_datetime as order_created_date, 
            o.order_requested_datetime as order_requested_date, 
            o.order_deliver_accepted_datetime as order_deliver_accepted_date,
           
            ht.sort_name as hide_hospital, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname,' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname,' ',o.p_lastname) as hide_patient, 
            concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name, 
            concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as hide_driver, 
            o.p_contactno, 
            o.p_contactno as contact, 
            o.total_qty, 
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id, 
            o.bed_id as bed_id, 
            o.order_status as order_status", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht','ht on o.hospital_id=ht.id','left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('driver_tbl as dtbl','dtbl on o.driver_id=dtbl.id','left')
    
    ->where('o.ward_id',$ward_id)
    ->where('o.hospital_id',$hospital_id)
    ->where('o.order_status','OnRoute');

    $this->datatables->add_column("Actions",get_Action_warduser_order_pending('$1','$2','$3','$4','$5'),"id,hospital_id,ward_id,bed_id,order_status");

    echo $this->datatables->generate();
  }
  public function fetch_warduser_order_draft_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
    
    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

    $this->datatables
    ->select("concat(o.id,',',o.hospital_id,',',o.ward_id) as view, 
            o.order_created_datetime as order_created_datetime, 
            o.order_requested_datetime as order_requested_datetime,
            o.order_created_datetime as order_created_date, 
            o.order_requested_datetime as order_requested_date,
            ht.sort_name as htsort_name, 
            ht.sort_name as hide_hospital, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname,' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname,' ',o.p_lastname) as hide_patient, 
            o.p_contactno, 
            o.p_contactno as hide_contact, 
            o.total_qty, 
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id, 
            o.bed_id as bed_id, 
            o.order_status as order_status", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht','ht on o.hospital_id=ht.id','left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')    
    ->where('o.ward_id',$ward_id)
    ->where('o.hospital_id',$hospital_id)
    ->where('o.order_status','Draft');

    $this->datatables->add_column("Actions",get_Action_warduser_order_pending('$1','$2','$3','$4','$5'),"id,hospital_id,ward_id,bed_id,order_status");

    echo $this->datatables->generate();
  }
  
  public function fetch_warduser_order_onpickup_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
    
    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

    $this->datatables
    ->select("concat(o.id,',',o.hospital_id,',',o.ward_id) as view, 
            o.order_pickup_requested_datetime as order_pickup_requested_datetime, 
            o.order_pickup_accept_datetime as order_pickup_accept_datetime, 
             o.order_pickup_requested_datetime as order_pickup_requested_date, 
            o.order_pickup_accept_datetime as order_pickup_accept_date, 
           
            ht.sort_name as hide_hospital, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname,' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname,' ',o.p_lastname) as hide_patient, 
            concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name, 
            concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as hide_driver, 
            o.p_contactno, 
            o.p_contactno as hide_contact,  
           
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id, 
            o.bed_id as bed_id, 
            o.order_status as order_status", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht','ht on o.hospital_id=ht.id','left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('driver_tbl as dtbl','dtbl on o.driver_id=dtbl.id','left')
    
    ->where('o.ward_id',$ward_id)
    ->where('o.hospital_id',$hospital_id)
    ->where('o.order_status','OnPickup');

    $this->datatables->add_column("Actions",get_Action_warduser_order_pending('$1','$2','$3','$4','$5'),"id,hospital_id,ward_id,bed_id,order_status");

    echo $this->datatables->generate();
  }

 public function fetch_warduser_order_pickup_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
    
    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

    $this->datatables
    ->select("concat(o.id,',',o.hospital_id,',',o.ward_id) as view, 
            o.order_created_datetime as order_created_datetime, 
            o.order_pickup_requested_datetime as order_pickup_requested_datetime, 
            o.order_created_datetime as order_created_date, 
            o.order_pickup_requested_datetime as order_pickup_requested_date, 
           
            ht.sort_name as hide_hospital, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname,' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname,' ',o.p_lastname) as hide_patient, 
            o.p_contactno, 
            o.p_contactno as hide_contact,  
           
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id, 
            o.bed_id as bed_id, 
            o.order_status as order_status", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht','ht on o.hospital_id=ht.id','left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    
    ->where('o.ward_id',$ward_id)
    ->where('o.hospital_id',$hospital_id)
    ->where('o.order_status','Pickup');

    $this->datatables->add_column("Actions",get_Action_warduser_order_pending('$1','$2','$3','$4','$5'),"id,hospital_id,ward_id,bed_id,order_status");

    echo $this->datatables->generate();
  }
 public function fetch_warduser_order_onrent_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
    
    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

    $this->datatables
    ->select("concat(o.id,',',o.hospital_id,',',o.ward_id,',',bed_id) as view, 
            o.order_deliver_datetime as order_deliver_datetime,
            o.order_deliver_datetime as order_deliver_date,
           
            ht.sort_name as hide_hospital, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname,' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname,' ',o.p_lastname) as hide_patient, 
            concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name, 
            concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as hide_d_driver, 
            o.p_contactno, 
            o.p_contactno as hide_contact, 
           
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id, 
            o.bed_id as bed_id, 
            o.order_status as order_status, 
            o.faulty_status as faulty_status, 
            o.driver_agreement_pdf_file as agreement", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht','ht on o.hospital_id=ht.id','left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('driver_tbl as dtbl','dtbl on  o.driver_id=dtbl.id','left')
    
    ->where('o.ward_id',$ward_id)
    ->where('o.hospital_id',$hospital_id)
    ->where('o.order_status','OnRent');

    $this->datatables->add_column("Actions",get_Action_warduser_orderOnRent('$1','$2','$3','$4','$5','$6','$7'),"id,hospital_id,ward_id,bed_id,order_status,faulty_status,agreement");

    echo $this->datatables->generate();
  }
  public function fetch_warduser_order_completed_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
    
    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

    $this->datatables
    ->select("concat(o.id,',',o.hospital_id,',',o.ward_id) as view, 
            o.order_deliver_datetime as order_deliver_datetime, 
            o.order_pickup_datetime as order_pickup_datetime, 
            o.order_deliver_datetime as order_deliver_date, 
            o.order_pickup_datetime as order_pickup_date,
            (case when (DATEDIFF(o.order_pickup_datetime,o.order_deliver_datetime) = 0) then 1 else DATEDIFF(o.order_pickup_datetime,o.order_deliver_datetime) end) as days, 
          
            ht.sort_name as hide_hospital, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            concat(o.p_firstname,' ',o.p_lastname) as patient_name, 
            concat(o.p_firstname,' ',o.p_lastname) as hide_patient, 
            concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name, 
            concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as hide_d_driver, 
            concat(dtbl_p.driver_first_name, ' ', dtbl_p.driver_last_name) as pickup_driver_name, 
            concat(dtbl_p.driver_first_name, ' ', dtbl_p.driver_last_name) as hide_p_driver, 
            o.p_contactno, 
            o.p_contactno as hide_contact, 
            
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id, 
            o.bed_id as bed_id, 
            o.order_status as order_status, 
            o.faulty_status as faulty_status, 
            o.driver_agreement_pdf_file as agreement", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht','ht on o.hospital_id=ht.id','left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('driver_tbl as dtbl','dtbl on  o.driver_id=dtbl.id','left')
    ->join('driver_tbl as dtbl_p','dtbl_p on o.pickup_driver_id=dtbl_p.id','left')
    
    ->where('o.ward_id',$ward_id)
    ->where('o.hospital_id',$hospital_id)
    ->where('o.order_status','Completed');

    $this->datatables->add_column("Actions",get_Action_warduser_orderOnRent('$1','$2','$3','$4','$5','$6','$7'),"id,hospital_id,ward_id,bed_id,order_status,faulty_status,agreement");

    echo $this->datatables->generate();
  }
  public function fetch_warduser_order_faulty_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
    
    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

    $this->datatables
    ->select("concat(o.id,',',o.hospital_id,',',o.ward_id,',',ordf.faulty_id) as order_view, 
            concat(o.id,',',o.hospital_id,',',o.ward_id,',',ordf.faulty_id) as faulty_view, 
            o.order_created_datetime as order_created_datetime, 
            o.order_deliver_datetime as order_deliver_datetime, 
         
            o.order_created_datetime as order_created_date, 
            o.order_deliver_datetime as order_deliver_date, 
            o.order_requested_datetime as order_requested_date,
        
            ht.sort_name as hide_hospital, 
            o.bed_name, 
            o.bed_name as hide_bed, 
         
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id, 
            ordf.faulty_id as faulty_id, 
            ordf.driver_id as driver_id", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht','ht on o.hospital_id=ht.id','left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('order_faulty as ordf','ordf ON o.id=ordf.order_id','left')
    
    ->where('o.ward_id',$ward_id)
    ->where('o.hospital_id',$hospital_id)
    ->where('o.order_status','OnRent')
    ->where('ordf.driver_id','0')
    ->where('o.faulty_status','1')
    ->where('ordf.faulty_status','faulty');

    $this->datatables->add_column("Actions",get_Action_warduser_order_Faulty('$1','$2','$3','$4','$5'),"id,hospital_id,ward_id,faulty_id,driver_id");

    echo $this->datatables->generate();
  }
  public function fetch_warduser_order_onfaulty_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
    
    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

    $this->datatables
    ->select("concat(o.id,',',o.hospital_id,',',o.ward_id,',',ordf.faulty_id) as order_view, 
            concat(o.id,',',o.hospital_id,',',o.ward_id,',',ordf.faulty_id) as faulty_view, 
            o.order_created_datetime as order_created_datetime, 
            o.order_deliver_datetime as order_deliver_datetime, 
            
            o.order_created_datetime as order_created_date, 
            o.order_deliver_datetime as order_deliver_date, 
            o.order_requested_datetime as order_requested_date,
           
            ht.sort_name as hide_hospital, 
            o.bed_name, 
            o.bed_name as hide_bed, 
            
            o.id as id, 
            o.hospital_id as hospital_id, 
            o.ward_id as ward_id, 
            ordf.faulty_id as faulty_id, 
            ordf.driver_id as driver_id", FALSE)

    ->from('orders as o')
    ->join('hospital_tbl as ht','ht on o.hospital_id=ht.id','left')
    ->join('hospital_ward_tbl as hwt','hwt on o.ward_id=hwt.id','left')
    ->join('order_faulty as ordf','ordf ON o.id=ordf.order_id','left')
    
    ->where('o.ward_id',$ward_id)
    ->where('o.hospital_id',$hospital_id)
    ->where('o.order_status','OnRent')
    ->where('ordf.driver_id!=','0')
    ->where('o.faulty_status','1')
    ->where('ordf.faulty_status','faulty');

    $this->datatables->add_column("Actions",get_Action_warduser_order_Faulty('$1','$2','$3','$4','$5'),"id,hospital_id,ward_id,faulty_id,driver_id");

    echo $this->datatables->generate();
  }
  public function fetch_warduser_transfer_myrequest_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
    
    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

     $this->datatables->select("otrl.id as id,otrl.old_order_id,(hwt_1.sort_name) as from_ward_name,(hwt_2.sort_name) as to_ward_name,(hwi_from.bed_name) as from_bed_name,(hwi_to.bed_name) as to_bed_name,CONCAT(wut.firstname,' ', wut.lastname) as warduser_name,concat(o.p_firstname,' ',o.p_lastname) as patient_name,o.p_contactno,otrl.order_transfer_request_status as request_status,otrl.transfer_request_datetime as transfer_request_datetime,otrl.transfer_request_datetime as transfer_request_date,otrl.hospital_id as hospital_id,otrl.from_ward_id as from_ward_id,otrl.to_ward_id as to_ward_id,otrl.from_bed_id as from_bed_id,otrl.to_bed_id as to_bed_id", FALSE)

    ->from('order_transfer_request_log as otrl')
    ->join('hospital_tbl as ht','ht on otrl.hospital_id=ht.id','left')
    ->join('orders as o','o on otrl.old_order_id=o.id','left')
    
    ->join('hospital_ward_tbl as hwt_1','hwt_1 on otrl.from_ward_id=hwt_1.id','left')
    ->join('hospital_ward_tbl as hwt_2','hwt_2 on otrl.to_ward_id=hwt_2.id','left')
    ->join('hospital_ward_items as hwi_from','hwi_from on hwi_from.id=otrl.from_bed_id','left')
    ->join('hospital_ward_items as hwi_to','hwi_to on hwi_to.id=otrl.to_bed_id','left')
    ->join('ward_user_tbl as wut','wut on otrl.hospital_id=wut.hospital_id and otrl.to_ward_id=wut.ward_id and wut.id=otrl.to_user_id','left')
    
    ->where('otrl.hospital_id',$hospital_id)
    ->where('otrl.from_ward_id',$ward_id);
   // ->where('otrl.user_id',$id);

    $this->datatables->add_column("Actions",get_Action_warduser_order_transfer_myrequest('$1','$2','$3','$4','$5','$6','$7'),"id,hospital_id,from_ward_id,to_ward_id,from_bed_id,to_bed_id,request_status");

    echo $this->datatables->generate();
  }

  public function fetch_warduser_transfer_approval_admin()
  {
    $id=$_SESSION['Ward']['Ward_id'];

    $ward_record = $this->Warduser_mdl->Get_Ward_User_Record_Profile($id);
    
    $hospital_id=$ward_record[0]['hospital_id'];
    $ward_id=$ward_record[0]['ward_id'];

     $this->datatables->select("otrl.id as id,
                               otrl.old_order_id as old_order_id,(hwt_1.sort_name) as from_ward_name,
                               concat(o.p_firstname,' ',o.p_lastname) as patient_name,
                               o.p_contactno,
                               pi.product_name,
                               otrl.order_transfer_request_status,
                               otrl.transfer_request_datetime as transfer_request_datetime,
                               otrl.transfer_request_datetime as transfer_request_date,
                               otrl.hospital_id as hospital_id,
                               otrl.from_ward_id as from_ward_id,
                               otrl.to_ward_id as to_ward_id,
                               otrl.from_bed_id as from_bed_id,
                               otrl.to_bed_id as to_bed_id,
                               otrl.user_id as from_user_id,
                               otrl.to_user_id  as to_user_id,
                               otrl.to_user_id  as to_user_id1", FALSE)

    ->from('order_transfer_request_log as otrl')
    ->join('hospital_tbl as ht','ht on otrl.hospital_id=ht.id','left')
    ->join('orders as o','o on otrl.old_order_id=o.id','left')
    ->join('order_item as oi','oi.order_id=o.id','left')
    ->join('products as pi','oi.product_id=pi.id','left')
    ->join('hospital_ward_tbl as hwt_1','hwt_1 on otrl.from_ward_id=hwt_1.id','left')
    ->join('hospital_ward_tbl as hwt_2','hwt_2 on otrl.to_ward_id=hwt_2.id','left')
    ->join('hospital_ward_items as hwi_from','hwi_from on hwi_from.id=otrl.from_bed_id','left')
    ->join('hospital_ward_items as hwi_to','hwi_to on hwi_to.id=otrl.to_bed_id','left')
    ->join('ward_user_tbl as wut','wut on otrl.hospital_id=wut.hospital_id and otrl.to_ward_id=wut.ward_id and wut.id=otrl.to_user_id','left')
    
    ->where('otrl.hospital_id',$hospital_id)
    ->where('otrl.to_ward_id',$ward_id)
    ->where('otrl.to_user_id',$id)
    ->where('otrl.order_transfer_request_status','Pending');

    $this->datatables->add_column("Actions",get_Action_warduser_transfer_approval('$1','$2','$3','$4','$5','$6','$7','$8','$9'),"id,old_order_id,hospital_id,from_ward_id,to_ward_id,from_bed_id,to_bed_id,from_user_id,to_user_id");

    echo $this->datatables->generate();
  }
  public function fetch_hospital_user_dashboard_admin()
  {
    $id=$_SESSION['hospital']['hosp_id'];

    $this->datatables->select("concat(o.id,',',o.hospital_id,',',o.ward_id) as view_hospital,o.order_deliver_datetime as order_created_datetime,o.order_deliver_datetime as order_created_date,hwt.sort_name as hwtsorrt_name,hwi.bed_name,concat(p_firstname,' ',p_lastname) as patient_name, concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name,o.p_contactno,o.id as id,o.hospital_id as hospital_id,o.ward_id as ward_id", FALSE)

    ->from('orders as o')

    ->join('hospital_tbl as ht','ht ON o.hospital_id=ht.id','left')
    ->join('hospital_ward_tbl as hwt','hwt ON o.ward_id=hwt.id','left')
    ->join('hospital_ward_items as hwi','hwi ON o.bed_id=hwi.id','left')
    ->join('driver_tbl as dtbl','dtbl on  o.driver_id=dtbl.id','left')
    ->where('o.order_status','OnRent')
    ->where('o.faulty_status','0')
    ->where('o.hospital_id',$id);

    $this->datatables->add_column("Actions",get_Action_hospital_user_dashboard('$1','$2','$3'),"id,hospital_id,ward_id");

    echo $this->datatables->generate();
  }
  public function fetch_warehouse_stock_search_admin()
  {
    $warehouse_id=$_POST['warehouse_id'];
    
    if($warehouse_id=="0")
    {
      $this->datatables->select("distinct(prd.id) as id,prd.product_name,pc.cat_name,sc.scat_name,(select count(pr1.id) from products as pr1 left join products_item as pri1 on pr1.id=pri1.product_id where pri1.product_item_status='Available' and prd.id=pr1.id and pri1.warehouse_id=prdi.warehouse_id) as product_qty, wrh.warehouse_name,prdi.warehouse_id as warehouse_id", FALSE)

      ->from('products as prd')
     
      ->join('primary_category as pc','pc on prd.category_id=pc.cat_id','left')
      ->join('secondary_category as sc','sc on prd.subcategory_id=sc.scat_id','left')
      ->join('products_item as prdi','prdi on prd.id=prdi.product_id','left')
      ->join('warehouses as wrh','wrh on prdi.warehouse_id=wrh.id','left')
      ->where('prdi.delete_barcode',null)
      ->group_by('prdi.product_id,prdi.warehouse_id');   
    }
    else
    {
      $this->datatables->select("distinct(prd.id) as id,prd.product_name,pc.cat_name,sc.scat_name,(select count(pr1.id) from products as pr1 left join products_item as pri1 on pr1.id=pri1.product_id where pri1.product_item_status='Available' and prd.id=pr1.id and pri1.warehouse_id=prdi.warehouse_id) as product_qty,  wrh.warehouse_name,prdi.warehouse_id as warehouse_id", FALSE)

      ->from('products as prd')
     
      ->join('primary_category as pc','pc on prd.category_id=pc.cat_id','left')
      ->join('secondary_category as sc','sc on prd.subcategory_id=sc.scat_id','left')
      ->join('products_item as prdi','prdi on prd.id=prdi.product_id','left')
      ->join('warehouses as wrh','wrh on prdi.warehouse_id=wrh.id','left')
      
      ->where('prdi.warehouse_id',$warehouse_id)
      ->where('prdi.delete_barcode',null)
      ->group_by('prdi.product_id,prdi.warehouse_id');   
    }
    
    $this->datatables->add_column("Actions",get_Action_warehouse_stock_search('$1','$2','$3'),"id,warehouse_id,product_qty");

    echo $this->datatables->generate();
  }
 public function fetch_report_driver_delivery_pickup_admin()
  {
    $from_date=$_POST['from_date'];
    $to_date=$_POST['to_date'];
    $status_type=$_POST['status_type'];

    if($status_type=='All')
    {
      $this->datatables->select("o.order_id,concat(h.hospital_name,' (',h.sort_name,')') as hospital_name,oi.order_created_datetime,oi.order_deliver_accepted_datetime,concat(DATE_FORMAT(oi.order_deliver_datetime, '%d-%m-%Y'),' / ',DATE_FORMAT(oi.order_pickup_datetime, '%d-%m-%Y ')) as delivery_pickup_datetime,concat(d.driver_first_name,' ',d.driver_last_name) as driver_name,o.order_type", FALSE)

      ->from('delivery_pickup_log as o')

      ->join('driver_tbl as d','d on o.driver_id=d.id','left')
      ->join('orders as oi','oi on oi.id=o.order_id','left')
      ->join('hospital_tbl as h','h on h.id=o.hospital_id','left')
      
      ->where('o.order_pickup_delivery_datetime >=',$from_date)
      ->where('o.order_pickup_delivery_datetime <=',$to_date)
      
      ->group_by('o.order_id,o.order_type');  

      echo $this->datatables->generate();

    }
    else if($status_type=='Delivery')
    {
      $this->datatables->select("o.order_id,h.hospital_name,oi.order_created_datetime,oi.order_deliver_accepted_datetime,DATE_FORMAT(oi.order_deliver_datetime, '%d-%m-%Y'),concat(d.driver_first_name,' ',d.driver_last_name) as driver_name,o.order_type", FALSE)

      ->from('delivery_pickup_log as o')

      ->join('driver_tbl as d','d on o.driver_id=d.id','left')
      ->join('orders as oi','oi on oi.id=o.order_id','left')
      ->join('hospital_tbl as h','h on h.id=o.hospital_id','left')
      
      ->where('o.order_pickup_delivery_datetime >=',$from_date)
      ->where('o.order_pickup_delivery_datetime <=',$to_date)
      ->where('o.order_type',$status_type)

      ->group_by('o.order_id');  

      echo $this->datatables->generate();
    }
    else if($status_type=='Pickup')
    {
      $this->datatables->select("o.order_id,h.hospital_name,oi.order_requested_datetime,oi.order_deliver_accepted_datetime,DATE_FORMAT(oi.order_pickup_datetime, '%d-%m-%Y '),concat(d.driver_first_name,' ',d.driver_last_name) as driver_name,o.order_type", FALSE)

      ->from('delivery_pickup_log as o')

      ->join('driver_tbl as d','d on o.driver_id=d.id','left')
      ->join('orders as oi','oi on oi.id=o.order_id','left')
      ->join('hospital_tbl as h','h on h.id=o.hospital_id','left')
      
      ->where('o.order_pickup_delivery_datetime >=',$from_date)
      ->where('o.order_pickup_delivery_datetime <=',$to_date)
      ->where('o.order_type',$status_type)

      ->group_by('o.order_id');  

      echo $this->datatables->generate();
    }
  }

  
  public function fetch_products_item_repair_process()
  {
    $data['repair_data'] = $this->Product_mdl->Get_products_item_repair_process_Mdl();
    echo json_encode($data['repair_data']);  
  }
   public function fetch_average_delivery()
  {
      
    $from_date=$_POST['from_date'];
    $from_date =$from_date.' 00:00:00';

    $to_date=$_POST['to_date'];
    $to_date =$to_date.' 23:59:00';
$this->datatables->select("d.id,d.photo as driver_image,concat(d.driver_first_name,' ',d.driver_last_name) as driver_name,(select
  SEC_TO_TIME(FLOOR(SUM(TIMESTAMPDIFF(SECOND,ord.order_deliver_accepted_datetime, ord.order_deliver_datetime))/count(ord.driver_id))) from orders as ord where ord.driver_id=o.driver_id and ord.order_deliver_datetime IS NOT NULL and ord.order_deliver_accepted_datetime >='$from_date' and ord.order_deliver_accepted_datetime <='$to_date') as average_delivery_time,(select count(ord.driver_id) from orders as ord where ord.driver_id=o.driver_id and ord.order_deliver_datetime IS NOT NULL and ord.order_deliver_accepted_datetime >='$from_date' and ord.order_deliver_accepted_datetime <='$to_date') as deliver_count,(select IF(SEC_TO_TIME(FLOOR(SUM(TIMESTAMPDIFF(SECOND, ord.order_pickup_accept_datetime, ord.order_pickup_datetime))/count(ord.driver_id))), SEC_TO_TIME(FLOOR(SUM(TIMESTAMPDIFF(SECOND, ord.order_pickup_accept_datetime, ord.order_pickup_datetime))/count(ord.driver_id))),'00:00:00') as seconds from orders as ord where ord.driver_id=o.driver_id and o.order_pickup_datetime IS NOT NULL and ord.order_pickup_accept_datetime >='$from_date' and ord.order_pickup_accept_datetime <='$to_date') as average_pickup_time,(select IF(SEC_TO_TIME(FLOOR(SUM(TIMESTAMPDIFF(SECOND, ord.order_pickup_accept_datetime, ord.order_pickup_datetime))/count(ord.driver_id))), count(ord.driver_id),'0') from orders as ord where ord.driver_id=o.driver_id and ord.order_pickup_accept_datetime >='$from_date' and ord.order_pickup_accept_datetime <='$to_date') as pickup_count", FALSE)

    ->from('orders as o') 

    ->join('driver_tbl as d','d on o.driver_id=d.id')
    ->where('o.order_deliver_datetime IS NOT NULL')
    ->where('o.order_deliver_accepted_datetime >=',$from_date)
    ->where('o.order_deliver_accepted_datetime <=',$to_date)
    ->group_by('d.id');

    echo $this->datatables->generate();

  } 
  public function fetch_report_faulty_product_admin()
  {
    $from_date=$_POST['from_date'];
    $to_date=$_POST['to_date'];

    $this->datatables->select("prd.product_name,pi.product_barcode,concat(pc.cat_name,' / ',sc.scat_name) as category,pirl.modified_datetime,pirl.repair_json", FALSE)

    ->from('products_item_repair_log as pirl')

    ->join('products as prd','prd on prd.id=pirl.product_id','left')
    ->join('products_item as pi','pi on pirl.product_item_id=pi.id','left')
    ->join('primary_category as pc','pc.cat_id=prd.category_id','left')
    ->join('secondary_category as sc','sc on sc.scat_id=prd.subcategory_id','left')
    
    ->where('pirl.modified_datetime >=',$from_date)
    ->where('pirl.modified_datetime <=',$to_date)
    ->where('pirl.product_item_status','Completed');

    echo $this->datatables->generate();
  }
  public function fetch_discount_method_detail_view_admin()
  {
    $my_id=$_POST['my_id'];

    $this->datatables->select("pc.cat_name,sc.scat_name,prd.product_name,IF(hdms.discount_type='0','Flat','Percentage') as discount_type,hdms.discount_value ", FALSE)

    ->from('hospital_discount_method as hdm')

    ->join('hospital_discount_method_items as hdms','hdms ON hdm.id = hdms.method_id','left')
    ->join('primary_category as pc','pc on pc.cat_id=hdms.category_id','left')
    ->join('secondary_category as sc','sc on sc.scat_id=hdms.sub_category_id','left')
    ->join('products as prd','prd on prd.id=hdms.product_id','left')
    
    ->where('hdm.id',$my_id);

    echo $this->datatables->generate();
  }
  public function fetch_Warehouse_Stock_detail_view_admin()
  {
    $warehouse_id=$_POST['warehouse_id'];
    $product_id=$_POST['product_id'];
    
    if($warehouse_id=="0")
    {
      $this->datatables->select("prdi.product_barcode,prdi.product_inc,wrh.warehouse_name", FALSE)

      ->from('products_item as prdi')

      ->join('warehouses as wrh','wrh on wrh.id=prdi.warehouse_id','left')
      
      ->where('prdi.product_id',$product_id)
      ->where('prdi.product_item_status','Available');

      echo $this->datatables->generate();
    }
    else
    {
      $this->datatables->select("prdi.product_barcode,prdi.product_inc,wrh.warehouse_name", FALSE)

      ->from('products_item as prdi')

      ->join('warehouses as wrh','wrh on wrh.id=prdi.warehouse_id','left')
      
      ->where('prdi.warehouse_id',$warehouse_id)
      ->where('prdi.product_id',$product_id)
      ->where('prdi.product_item_status','Available');

      echo $this->datatables->generate();
    }
  }
  public function fetch_Driver_Stock_detail_view_admin()
  {
    $driver_id=$_POST['driver_id'];
    $product_id=$_POST['product_id'];

    $this->datatables->select("prdi.product_barcode,prdi.product_inc", FALSE)

    ->from('products_item as prdi')

    ->where('prdi.warehouse_id',"(select warehouse_id FROM driver_tbl WHERE id='".$driver_id."')",false)
    ->where('prdi.product_id',$product_id)
    ->where('prdi.delete_barcode is null')
    ->where('prdi.product_item_status','Available');

    echo $this->datatables->generate();
  }
 public function fetch_product_detail_view_admin()
  {
    $my_id=$_POST['my_id'];
    
     $this->datatables->select("prdi.product_barcode as barcode,prdi.product_inc as company_inc,w.warehouse_name as warehouse_name,prdi.product_item_status as status,prdi.id as id,IF(prdi.item_count!='',prdi.item_count,'0') as item,prdi.delete_barcode as delete_barcode,
       concat(IFNULL((SELECT concat(hsp_tbl.hospital_name,'-',hsp_tbl.sort_name) as hospital_name FROM order_item as ordi left join orders as ord on ord.id=ordi.order_id left join hospital_tbl as hsp_tbl on hsp_tbl.id=ord.hospital_id where prdi.product_item_status='OnRent' and (ordi.product_item_id LIKE CONCAT('%',prdi.id,'%') OR ordi.faulty_product_item_id LIKE CONCAT('%',prdi.id,'%')) ORDER BY INSTR(product_item_id,prdi.id) asc, product_item_id asc limit 1),'N/A')) as hospital_name", FALSE)

    ->from('products_item as prdi')

    ->join('warehouses as w','w on prdi.warehouse_id=w.id')
    
    ->where('prdi.product_id',$my_id);
     $this->datatables->add_column("Actions",get_Action_product_detail_view('$1','$2','$3','$4'),"id,status,item,delete_barcode"); 

     echo $this->datatables->generate();
  }
  //product scalable
 //product scalable
  public function fetch_product_scalable()
  {
     $this->datatables->select("concat(id,',',scalable_name),remarks,status,sequence,concat(id,'-',status)")
     ->from('products_scalable');
     echo $this->datatables->generate();
  }
  public function fetch_faulty_scalable()
  {
     $this->datatables->select("concat(id,',',repair_process_name),remarks,status,sequence,concat(id,'-',status)")
     ->from('products_item_repair_process');
     echo $this->datatables->generate();
  }
  public function fetch_product_update_modal($id)
    {
      $data['item_row'] = $this->Product_mdl->fetch_product_update_modal($id);
      $data['product_data3'] = $this->Product_mdl->warehouse_data();
      $this->load->view('product/fetch_product_update_modal',$data);
    }

}    