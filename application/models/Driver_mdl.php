<?php 
class Driver_mdl extends CI_Model 
{
  function __construct()
  {
  	parent::__construct();
	  $this->load->helper('data_load');
  }
  //insert driver
  public function insert_driver($data,$email_unique_main)
  {
    $this->db->insert('driver_tbl', $data);
    
    $insert_id = $this->db->insert_id();
    
    $email_array_data=array("email_id"    => $email_unique_main,
                            "table_id"    => $insert_id,
                            "table_name"  => 'driver_tbl');

    $this->db->insert('unique_emailid_data', $email_array_data);
    return $insert_id;
  }
  public function insert_driver_available_log($data)
  {
      $this->db->insert('driver_available_log', $data);
      $insert_id = $this->db->insert_id();
      return  $insert_id;
  }
  public function Fetch_Last_Inserted_ID()
  {
     $sql = "select max(id) as id  from driver_tbl";
    $query=$this->db->query($sql);
    $result=$query->result_array();
    return isset($result[0]['id'])?$result[0]['id']:'0';
  } 
	//view driver data
	public function view_driver_data()
	{
    $sql = "select d.id,d.warehouse_id,d.driver_first_name,d.driver_last_name,d.cab_number,d.contact_number,d.driver_email,d.password,d.status,d.driver_availble,d.photo,w.id as wid,w.warehouse_name from driver_tbl as d left join warehouses as w on d.warehouse_id=w.id";
    $query=$this->db->query($sql);
    $result= $query->result_array();
	  foreach($result as $key=>$value)
    { 
  	 $result[$key]['total_delivery']=driver_wise_completed_delivery_count($value['id']);
  	 $result[$key]['total_pickup']=driver_wise_completed_pickup_count($value['id']);
  	 $result[$key]['total_faulty']=driver_wise_completed_faulty($value['id']);
	  }
	  return $result;
  }
  public function view_driver_data_by_id($id)
  {
    $sql = "select d.id,d.warehouse_id,d.driver_first_name,d.driver_last_name,d.cab_number,d.contact_number,d.driver_email,d.password,d.status,d.driver_availble,d.photo,w.id as wid,w.warehouse_name from driver_tbl as d left join warehouses as w on d.warehouse_id=w.id where d.id='$id'";
    $query=$this->db->query($sql);
    $result= $query->result_array();
    foreach($result as $key=>$value)
    { 
     $result[$key]['total_delivery']=driver_wise_completed_delivery_count($value['id']);
     $result[$key]['total_pickup']=driver_wise_completed_pickup_count($value['id']);
     $result[$key]['total_faulty']=driver_wise_completed_faulty($value['id']);
    }
    return $result;
  }
  //single driver data
	public function driver_single_data($driver_id)
  {
    $this->db->where("id",$driver_id);
    $query=$this->db->get("driver_tbl");
    return $query->result_array();
  }
  //edit driver
  public function edit_driver($driver_id,$driver_data,$email_id_main_table)
  {
    $this->db->where("id",$driver_id);
    $this->db->update("driver_tbl",$driver_data);

    $this->db->where("table_id=", $driver_id);
    $this->db->where("table_name=",'driver_tbl');
    $this->db->set("email_id",$email_id_main_table);
    $this->db->update("unique_emailid_data");
  }
  public function update_driver_available_log($driver_log_id,$driver_data)
  {
      $this->db->where("id",$driver_log_id);
      $this->db->update("driver_available_log",$driver_data);
  }
  //edit wards driver profile
  public function edit_driver_user_profile($driver_id,$driver_data)
  {
    $this->db->where("id",$driver_id);
    $this->db->update("driver_tbl",$driver_data);
  }
  //edit driver assign warehouse
  public function driver_assign_warehouse($id,$warehouse_item)
  {
    $this->db->where("id",$id);
    $this->db->update("driver_tbl",$warehouse_item);
  }
  //edit driver discharge warehouse
  public function driver_warehouse_discharge($id,$warehouse_item)
  {
    $this->db->where("id",$id);
    $this->db->update("driver_tbl",$warehouse_item);
  }
     //update status driver
  //update status driver
    public function status_update($id,$data)
    {

         $this->db->where('id', $id);
		 $this->db->update('driver_tbl', $data);  

    }

    //driver delete
    public function driver_delete($delete_id)
    {
      $this->db->where('id', $delete_id);
      $this->db->delete('driver_tbl'); 
      
      $this->db->where('order_id', $delete_id);
      $this->db->delete('notification'); 
        
      $this->db->where('table_id', $delete_id);
      $this->db->where('table_name','driver_tbl');
      $this->db->delete('unique_emailid_data');  
    }
     //count the number of rows driver id in driver_tbl
     public function count_driver_in_order($driver_id)
     {
       $sql="select count(driver_id) as count from orders where (driver_id='$driver_id' or pickup_driver_id='$driver_id')";
       $query=$this->db->query($sql);
       return $query->result_array();
     } 

    
    //select warehouse//select warehouse
    
    
	public function warehouse_data()
	{

       $this->db->where("status",1);
       $this->db->order_by("id","DESC");
	     $query=$this->db->get("warehouses");
	     return $query->result_array();

	}

	//get warehouse
	public function getwarehouse($warehouse_id)
	{
		 $this->db->where("id",$warehouse_id);
	     $query=$this->db->get("warehouses");
	     return $query->result_array();
	}

   //driver login
   public function select_logger_data($chk_name)
  { 
    $sql="select d.*,(select w.warehouse_name from warehouses as w where w.id=d.warehouse_id) as warehouse_name,(select id from driver_available_log where job_start_datetime=date('Y-m-d') and driver_id=d.id ) as driver_available_log_id from driver_tbl as d where d.driver_email='$chk_name'";
   
    $query=$this->db->query($sql);
    return $query -> result_array();
  }
  public function Insert_Driver_Log_Mdl($data)
  {
    $this->db->insert('jbm_user_log_tbl', $data);

    //----------id------------
    $insert_id = $this->db->insert_id();
    return $insert_id;
    //----------id------------
  }
  public function get_driver_action($driver_sub)
  {
    $this->db->where("menu_id",$driver_sub);
    $query=$this->db->get("menu_driver");
    return $query -> result_array();
  }
  public function Update_Driver_Log_Mdl($id,$data)
  {
    $this->db->where('id', $id);
    $this->db->update('jbm_user_log_tbl', $data);    
  } 

  public function get_driver_email_data($driver_email)
  {
    $this->db->where("driver_email",$driver_email);
    $query=$this->db->get("driver_tbl");
    return $query -> result_array();
  }
  public function get_email_main_data_table($driver_email)
  {
    $this->db->where("email_id",$driver_email);
    $query=$this->db->get("unique_emailid_data");
    return $query -> result_array();
  }
  public function get_driver_warehouse_data($driver_warehouse_id)
  {
    $this->db->select("*");
    $this->db->where('warehouse_id', $driver_warehouse_id);
    $query=$this->db->get("driver_tbl");
    
    return $query->num_rows();
  }
  public function get_driver_warehouse_update_data($driver_id,$warehouse_name)
  {
    $this->db->select("warehouse_id");
    $this->db->where("id!=", $driver_id);
    $this->db->where('warehouse_id', $warehouse_name);
    $query=$this->db->get("driver_tbl");
    return $query->num_rows();
  }
  public function get_driver_email_update_data($driver_id,$driver_email)
  {
    $this->db->where("id!=", $driver_id);
    $this->db->where("driver_email",$driver_email);
    $query=$this->db->get("driver_tbl");
    return $query -> result_array();
  }
  public function get_email_main_data_check($driver_id,$driver_email)
  {
    $this->db->where("table_id!=", $driver_id);
    $this->db->where("email_id",$driver_email);
    $query=$this->db->get("unique_emailid_data");
    return $query -> result_array();
  }

  //date format
  public function get_date_format()
  {
      $this->db->where('id', 1);
      $query=$this->db->get("option_tbl");
      return $query->result_array();
  }
  
  //Driver Avaialable or Not
  public function Driver_Availability($driver_id)
  {
    $this->db->where("id", $driver_id);
    $this->db->where("driver_availble",1);
    $query=$this->db->get("driver_tbl");
    $driver_available=$query -> result_array();
    if(@$driver_available[0]['driver_availble']==1)
    { 
       return 1; 
    }
    else 
    {
       return 0;
    }
  }
//---Start Driver User All Order List-------------------------------------------------------------
  public function get_all_order_Pending($driver_id)
  {
    $sql="select o.id,o.hospital_id,(SELECT address FROM driver_tbl WHERE id='$driver_id') as driver_address,ht.address as hospital_address,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,o.bed_name,hwts.nums_name,o.total_qty,o.total_amount from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where o.order_status='Pending' order by o.id asc";
  
      $query=$this->db->query($sql);
      return $query->result_array();
  }
  public function get_all_order_OnRoute_by_driver($driver_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.order_deliver_accepted_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,o.bed_name,hwts.nums_name,o.total_qty,o.total_amount,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id LEFT JOIN driver_tbl as dtbl ON o.driver_id=dtbl.id where o.order_status='OnRoute' and o.driver_id='$driver_id' order by o.id asc";
      $query=$this->db->query($sql);
      return $query->result_array();
  }
  public function get_all_Pending_Pickup()
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.order_pickup_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,o.bed_name,hwts.nums_name,o.total_qty,o.total_amount from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='Pickup' order by o.id asc";
     
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_MyPickup_order_By_Driver($driver_id)
  {
    $sql="select o.id,o.hospital_id,(SELECT address FROM driver_tbl WHERE id='$driver_id') as driver_address,ht.address as hospital_address,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.order_pickup_requested_datetime,o.order_pickup_accept_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,o.bed_name,hwts.nums_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id LEFT JOIN driver_tbl as dtbl ON o.driver_id=dtbl.id where o.order_status='OnPickup' and pickup_driver_id='$driver_id' order by o.id asc";
  
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_Completed_Pickup_by_driver($driver_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.order_pickup_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_deliver_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,o.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name,concat(dtbl_p.driver_first_name, ' ', dtbl_p.driver_last_name) as pickup_driver_name,hwts.nums_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id LEFT JOIN driver_tbl as dtbl ON o.driver_id=dtbl.id LEFT JOIN driver_tbl as dtbl_p ON o.pickup_driver_id=dtbl_p.id where o.order_status='Completed' and o.pickup_driver_id='$driver_id' order by o.id asc";
     
      $query=$this->db->query($sql);
      return $query->result_array();
  }
  public function get_Completed_Delivery_by_driver($driver_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_deliver_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,o.bed_name,hwts.nums_name,o.driver_agreement_pdf_file from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where o.order_status='OnRent' and o.driver_id='$driver_id' order by o.id asc";
     
      $query=$this->db->query($sql);
      return $query->result_array();
  }
  public function get_all_order_OnRoute()
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,o.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='OnRoute' order by o.id asc";
     
      $query=$this->db->query($sql);
      return $query->result_array();
  }
  public function get_driver_data()
  {
    $this->db->where("status",1);
    $query=$this->db->get("driver_tbl");
    return $query->result_array();
  }
//---End Driver User All Order List-------------------------------------------------------------

//---Start Driver User View Order-------------------------------------------------------------
  public function view_hospital_data()
  {
   $this->db->where('status', "1");
   $this->db->order_by("id","ASC");
   $query=$this->db->get("hospital_tbl");
   return $query->result_array();  
  }
  public function gethospital($hospital_id)
  {
    $this->db->join('hospital_ward_tbl as hward','hward.id=h.ward_id');
    $this->db->where('h.hospital_id', $hospital_id);
    $this->db->group_by('h.ward_id');
    $query=$this->db->get("hospital_ward_items as h");
    return $query->result_array();
  }
  public function getbed($hospital_id,$ward_id)
  { 
    $this->db->where('hospital_id', $hospital_id);
    $this->db->where('ward_id', $ward_id);
    $query=$this->db->get("hospital_ward_items");
    return $query->result_array();
  }
  /*public function get_order_item($order_id)
  {
    $sql="select *,o.product_qty as order_qty,o.rent_cost as order_rent from order_item as o ,products as prd,products_item pi WHERE o.product_id=prd.id and prd.id=pi.product_id and o.product_id=pi.product_id and o.order_id='$order_id' group by prd.id ORDER BY order_id ASC";
    $query=$this->db->query($sql);
    return $query->result_array();
  }*/
  public function get_order_item($order_id)
  {
    $sql="select *,o.product_qty as order_qty,o.rent_cost as order_rent from order_item as o join products as prd on o.product_id=prd.id where o.order_id=$order_id";
    $query=$this->db->query($sql);
    return $query->result_array();
  }

  public function get_main_order($order_id)
  {
    $sql="select ord.*,(CASE WHEN order_created_user_type='admin' THEN (select admin_name from admin where admin_id=ord.order_created_user_id) WHEN order_created_user_type='Ward' THEN (select concat(firstname,' ',lastname) as name from ward_user_tbl where id=ord.order_created_user_id) END) as user_type_name from orders as ord where id='$order_id'";
    $query=$this->db->query($sql);
    return $query->result_array();

  }
//---End Driver User View Order-------------------------------------------------------------
  //get driver id
    public function get_driver_id($accept_order_id,$driver_id)
    {
      $this->db->where("status",1);
      $this->db->where("id",$driver_id);
      $query=$this->db->get("driver_tbl");
      $driver_row=$query->result_array();
      
      $this->db->where("order_id",$accept_order_id);
      $query=$this->db->get("order_item");
      $order_item_row=$query->result_array(); 

      foreach ($order_item_row as $keys => $order_row) 
      {
         $this->db->where("product_id",$order_row['product_id']);
         $this->db->where("warehouse_id",$driver_row[0]['warehouse_id']);
         $query=$this->db->get("products_item");
         $product_item=$query->result_array();

         if(isset($driver_row[0]['warehouse_id'])!==isset($product_item[0]['warehouse_id']))
         {
            $data=1;
            return true;            
         }
      }
    }
    public function get_order_barcode_data($barcode)
    {
       $sql="select * from products_item as prd_item left join products as prd on prd_item.product_id=prd.id where prd_item.product_barcode='$barcode'";
       $query=$this->db->query($sql);
       return $query->result_array();
    }
  public function select_warehouse_stock_product($driver_id)
  {

    $sql = "select distinct(prd.id),prd.product_name,pc.cat_name,sc.scat_name,prd.product_qty,prdi.warehouse_id,(select count(product_id) from products_item pi where pi.product_item_status='Available' and pi.product_id=prdi.product_id and pi.warehouse_id=(SELECT warehouse_id FROM driver_tbl WHERE id='$driver_id'))as product_qty from products prd,primary_category pc,secondary_category sc,products_item prdi where prd.category_id=pc.cat_id and prd.subcategory_id=sc.scat_id and prd.id=prdi.product_id and prdi.warehouse_id=(SELECT warehouse_id FROM driver_tbl WHERE id='$driver_id') and prdi.product_item_status='Available' order by prd.id asc";

    $query  = $this->db->query($sql);
    $data   = $query->result();
    return $query->result_array();
  }
  public function view_stock_by_driver_product($prd_id,$driver_id)
  {
    $sql = "select prd.id,prd.product_name,pc.cat_name,sc.scat_name,prd.product_qty,prdi.warehouse_id,prdi.product_barcode,prdi.product_inc,prdi.product_item_status from products prd,primary_category pc,secondary_category sc,products_item prdi where prd.category_id=pc.cat_id and prd.subcategory_id=sc.scat_id and prd.id=prdi.product_id and prdi.warehouse_id=(SELECT warehouse_id FROM driver_tbl WHERE id='$driver_id') and prdi.product_id='$prd_id' and prdi.product_item_status='Available' order by prd.id asc";
    $query  = $this->db->query($sql);
    $data   = $query->result();
    return $query->result_array();
  }
  //-------------------06-02-2018---------------------------------------------------------------
  
  public function get_order_product($driver_id,$order_product,$prd_ids_ary)
  {
    if(!$prd_ids_ary=="")
    {
      $key = 0;
      $my_str_a = '';
      foreach($prd_ids_ary as $value1) 
      {
        $key++;
        $dd = strval($value1);
        $my_str_a .= 'product_id='.$dd;
        if($key<sizeof($prd_ids_ary))
        {
          $my_str_a .=' or ';
        }
      } 
      
      $this->db->where("status",1);
      $this->db->where('id', $driver_id);
      $query=$this->db->get("driver_tbl");
      $driver_data=$query->result_array();
      
      foreach ($driver_data as $key => $dd) 
      {
        $driver_warehouse_id=$dd['warehouse_id'];
      }

      if(!$order_product=="" && !isset($driver_warehouse_id)=='')
      {
        $sql = "select product_barcode from products_item where product_barcode like '%$order_product%' and warehouse_id='$driver_warehouse_id' and product_item_status='Available' and ($my_str_a) order by product_barcode asc";

        $query  = $this->db->query($sql);
        return $query->result_array();
      }
    }
  }

  public function get_order_product_barcode($order_id,$driver_id)
  {
    $this->db->where("status",1);
    $this->db->where('id', $driver_id);
    $query=$this->db->get("driver_tbl");
    $driver_data=$query->result_array();
       
    foreach ($driver_data as $key => $dd) 
    {
      $driver_warehouse_id=$dd['warehouse_id'];
    }
   
    if(!isset($driver_warehouse_id)=='')
    {

      $sql="select ordi.order_id,prdi.product_id,prd.product_name,ordi.product_qty as order_qty,prdi.product_barcode,prdi.warehouse_id FROM products_item prdi, order_item ordi,products prd where prd.id=prdi.product_id and ordi.product_id=prdi.product_id and prdi.warehouse_id='$driver_warehouse_id' and ordi.order_id='$order_id' and prdi.delete_barcode is null  group by prdi.product_id";
      $query=$this->db->query($sql);
      $product_id_data=$query->result_array();
      $key = 0;
      $my_str_a = '';
      foreach($product_id_data as $value1) 
      {
        $key++;
        $product_id = $value1['product_id'];
        $my_str_a .= 'product_id='.$product_id;
        if($key<sizeof($product_id_data))
        {
          $my_str_a .=' or ';
        }
      } 

      $sql = "select product_barcode from products_item where warehouse_id='$driver_warehouse_id' and product_item_status='Available' and ($my_str_a) order by product_barcode asc";

      $query  = $this->db->query($sql);
      return $query->result_array();
    }
  }

  public function order_product_by_product_id_Mdl($driver_id,$order_product,$prd_m_id)
  {
    $this->db->where("status",1);
    $this->db->where('id', $driver_id);
    $query=$this->db->get("driver_tbl");
    $driver_data=$query->result_array();
       
    foreach ($driver_data as $key => $dd) 
    {
      $driver_warehouse_id=$dd['warehouse_id'];
    }

    if(!$order_product=="" && !isset($driver_warehouse_id)=='')
    {
      $sql = "select product_barcode from products_item where product_barcode like '%$order_product%' and warehouse_id='$driver_warehouse_id' and product_id='$prd_m_id' and product_item_status='Available' order by product_barcode asc";
      $query  = $this->db->query($sql);
      return $query->result_array();
    }
  }

  public function get_product_data($hospital_id,$product_id)
  { 
    $this->db->where('id', $hospital_id);
    $query=$this->db->get("hospital_tbl");
    $hospital_data=$query->result_array();
       
    foreach ($hospital_data as $key => $hospital_category) 
    {
      $hospital_category_id=$hospital_category['hospital_category_id'];
    }
         
    $this->db->where('id', $hospital_category_id);
    $query=$this->db->get("hospital_category_master");
    $category_data=$query->result_array();

    foreach ($category_data as $key => $hospital_category_master) 
    {
      $hospital_discount_method=$hospital_category_master['hospital_discount_method_id'];
    }
    
    $sql = "select * from products as prd,products_item as prdi where prd.id=prdi.product_id and prdi.product_barcode='$product_id'";
    $query  = $this->db->query($sql);
    return $query->result_array();
  }

 
  public function get_hospital_product_data($hospital_id,$product_array)
  { 
    $this->db->where('id', $hospital_id);
    $query=$this->db->get("hospital_tbl");
    $hospital_data=$query->result_array();
       
    foreach ($hospital_data as $key => $hospital_category) 
    {
      $hospital_category_id=$hospital_category['hospital_category_id'];
    }
             
    $this->db->where('id', $hospital_category_id);
    $query=$this->db->get("hospital_category_master");
    $category_data=$query->result_array();

    foreach ($category_data as $key => $hospital_category_master) 
    {
      $hospital_discount_method=$hospital_category_master['hospital_discount_method_id'];
    }
          
    $h_product_array=array(); 
    $this->db->join('hospital_discount_method_items as hospital_discount','hospital_discount.product_id=prd.id'); 
    $this->db->where('hospital_discount.method_id',$hospital_discount_method);
    $query=$this->db->get("products as prd");
    $product_data=$query->result_array();
    
    foreach ($product_data as $key => $products) 
    {
      $h_product_id=$products['product_name'];
      array_push($h_product_array,$h_product_id);
    }
      
    $result = array_filter($product_array);
    $diff_result=array_diff($product_array, $h_product_array);
    $json2 = array();

    if(!$result=="")
    {
      foreach ($result as $key => $value) 
      {
        $this->db->where('product_name', $value);
        $query=$this->db->get("products");
        $product_data=$query->result_array();

        foreach ($product_data as $key => $products) 
        {
          $p_id=$products['id'];
          $this->db->join('hospital_discount_method_items as hospital_discount','hospital_discount.product_id=prd.id'); 
          $this->db->where("(product_id='$p_id' and method_id='$hospital_discount_method')");
          $query=$this->db->get("products as prd");
          $hospital_product_data=$query->result_array();
          
          foreach ($hospital_product_data as $key => $hospital_data) 
          {
            array_push($json2,$hospital_data);
          }
        }  
      }
    }
    if(!$diff_result=="")
    {
      foreach ($diff_result as $key => $value) 
      {
        $this->db->where('product_name', $value);
        $query=$this->db->get("products");
        $product_data=$query->result_array();
          
        foreach ($product_data as $key => $products) 
        {
          $p_id=$products['id'];
          $this->db->where("status",1);
          $this->db->where('id', $p_id);
          $query=$this->db->get("products");
          $hospital_product_data=$query->result_array();

          foreach ($hospital_product_data as $key => $hospital_data) 
          {
            array_push($json2,$hospital_data);
          }
        }
      }
    }
    echo json_encode($json2);  
  }
  public function get_product_rent_data($hospital_id,$product_id)
  { 
    $this->db->where('id', $hospital_id);
    $query=$this->db->get("hospital_tbl");
    $hospital_data=$query->result_array();
       
    foreach ($hospital_data as $key => $hospital_category) 
    {
      $hospital_category_id=$hospital_category['hospital_category_id'];
    }

    $this->db->where('id', $hospital_category_id);
    $query=$this->db->get("hospital_category_master");
    $category_data=$query->result_array();
    
    foreach ($category_data as $key => $hospital_category_master) 
    { 
      $hospital_discount_method=$hospital_category_master['hospital_discount_method_id'];
    }
        
    $this->db->where('id', $product_id);
    $query=$this->db->get("products");
    $product_data=$query->result_array();

    foreach ($product_data as $key => $products) 
    {
      $p_id=$products['id'];
    }

    if(!isset($p_id)=="")
    {
      $this->db->where("(product_id='$p_id' and method_id='$hospital_discount_method')");
      $query=$this->db->get("hospital_discount_method_items");
      $method_item=$query->result_array();
      
      foreach ($method_item as $key => $methods) 
      {
        $m_product_id=$methods['product_id'];
      } 
    }

    if(!isset($m_product_id)=='')
    {
      $this->db->where("prd.status",1); 
      $this->db->join('hospital_discount_method_items as hospital_discount','hospital_discount.product_id=prd.id'); 
      $this->db->where("(prd.id='$p_id' and hospital_discount.method_id='$hospital_discount_method')");
      $query=$this->db->get("products as prd");
      return $query->result_array();
    }
    else
    {
      $this->db->where("status",1);
      $this->db->where('id', $product_id);
      $query=$this->db->get("products");
      return $query->result_array();
    }
  } 
  public function get_order_onroute_data_by_driver($driver_id)
  {
    $this->db->where('driver_id',$driver_id);
    $this->db->where('order_status',"OnRoute");
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  
  public function get_driver_data_by_driver($driver_id)
  {
    $this->db->where("status",1);
    $this->db->where('id',$driver_id);
    $query=$this->db->get("driver_tbl");
    return $query->result_array();
  }
  public function get_order_data_all_count_by_driver($driver_id)
  { 
    $this->db->where('driver_id',$driver_id);
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_pending_data_by_driver($driver_id)
  {
    //$this->db->where('driver_id',$driver_id);
    $this->db->where('order_status',"Pending");
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_onrent_data_by_driver($driver_id)
  {
    $this->db->where('order_status',"OnRent");
    $this->db->where('driver_id',$driver_id);
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_fault_data_by_driver($driver_id)
  {
    $this->db->where('order_status',"Fault");
    $this->db->where('driver_id',$driver_id);
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_pickup_data_by_driver($driver_id)
  {
    $this->db->where('order_status',"Pickup");
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_mypickup_data_by_driver($driver_id)
  {
    $this->db->where('order_status',"OnPickup");
    $this->db->where('pickup_driver_id',$driver_id);
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_cancel_data_by_driver($driver_id)
  {
    $this->db->where('order_status',"Cancel");
    $this->db->where('driver_id',$driver_id);
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_completed_data_by_driver($driver_id)
  {
    $this->db->where('order_status',"Completed");
    $this->db->where('pickup_driver_id',$driver_id);
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function driver_img($driver_id)
  { 
    $this->db->select('photo');
    $this->db->where('id',$driver_id);
    $query=$this->db->get("driver_tbl");
    return $query->result_array();
  }

  public function get_order_item_by_driver($order_id,$driver_id)
  {
    $this->db->where("status",1);
    $this->db->where('id', $driver_id);
    $query=$this->db->get("driver_tbl");
    $driver_data=$query->result_array();
       
    foreach ($driver_data as $key => $dd) 
    {
      $driver_warehouse_id=$dd['warehouse_id'];
    }

    if(!isset($driver_warehouse_id)=='')
    {
      $sql="select ordi.order_id,prdi.product_id,prdi.id as Product_item_id,prd.product_name,ordi.product_qty as order_qty,prdi.product_barcode,prdi.warehouse_id FROM products_item prdi, order_item ordi,products prd where prd.id=prdi.product_id and ordi.product_id=prdi.product_id and prdi.warehouse_id='$driver_warehouse_id' and ordi.order_id='$order_id'";

     
      $query=$this->db->query($sql);
      return $query->result_array();
    }
  }
  public function get_order_item_unique_by_driver($order_id,$driver_id)
  {
    $this->db->where("status",1);
    $this->db->where('id', $driver_id);
    $query=$this->db->get("driver_tbl");
    $driver_data=$query->result_array();
       
    foreach ($driver_data as $key => $dd) 
    {
      $driver_warehouse_id=$dd['warehouse_id'];
    }

    if(!isset($driver_warehouse_id)=='')
    {
      $sql="select ordi.order_id,prdi.product_id,prd.product_name,ordi.product_qty as order_qty,prdi.product_barcode,prdi.warehouse_id FROM products_item prdi, order_item ordi,products prd where prd.id=prdi.product_id and ordi.product_id=prdi.product_id and prdi.warehouse_id='$driver_warehouse_id' and ordi.order_id='$order_id' group by prdi.product_id";
      $query=$this->db->query($sql);
      return $query->result_array();
    }
  }
  public function Update_Product_Item_Id_Mdl($my_order_id,$my_product_id,$update_Order_Item_data,$update_Order_data,$update_products_item_data,$my_json_data,$data_DPL)
  {
    $this->db->trans_start();
    
    $this->db->where('id', $my_order_id);
    $this->db->update('orders', $update_Order_data); 

    $this->db->where('order_id', $my_order_id);
    $this->db->where('product_id', $my_product_id);
    $this->db->update('order_item', $update_Order_Item_data);     

    $Produt_Item_ID_Array = json_decode($my_json_data);

    foreach ($Produt_Item_ID_Array as $key => $value) 
    {
      $this->db->where('id', $value);
      $this->db->update('products_item', $update_products_item_data);
    }
    $this->db->insert_batch('delivery_pickup_log', $data_DPL);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) 
    {
      $this->db->trans_rollback();
    } 
    else 
    {
      $this->db->trans_commit();
    }
  }
  public function get_allocation_record_confirm($order_id,$driver_id,$order_status)
  {
    $this->db->where('id', $order_id);
    $this->db->update('orders', $order_status);
  }
  public function get_allocation_record($order_id,$driver_id,$order_status)
  {
   

    
    //---Start-----For Get WareHouse Data----------------------
    $sql_wrh ="select warehouse_id from driver_tbl where status=1 and id='$driver_id'";
    $query_wrh  = $this->db->query($sql_wrh);
    $warehouse_ary=$query_wrh->result_array();

    foreach ($warehouse_ary as $key => $dr) 
    {
      $warehouse=$dr['warehouse_id'];
    }
    //---End-----For Get WareHouse Data----------------------

    //---Start-----For Get Product Data----------------------
    $sql_prd = "select pi.product_id,(select count(prdi.product_id) from products_item as prdi where prdi.product_item_status='Available' and prdi.warehouse_id='$warehouse' and pi.product_id=prdi.product_id)as total_product from products_item as pi group by pi.product_id order by pi.product_id asc;";
    $query_prd  = $this->db->query($sql_prd);
    $Product_Data_To_Compare=$query_prd->result_array();
    //---End-----For Get Product Data----------------------

    //---Start-----For Get Order Data----------------------
    $sql_ord = "select ord.id,ord.total_qty,ord.order_status,ordi.product_id,ordi.product_qty,ordi.product_item_id from orders as ord, order_item as ordi where ord.id=ordi.order_id and ord.id='$order_id' order by ord.id asc";
    $query_ord  = $this->db->query($sql_ord);
    $Order_Data_To_Compare=$query_ord->result_array();
    //---End-----For Get Order Data----------------------

    //--------------------------------------------------------------------
    $is_ary=array();
    $value1=1;
    $value0=0;

    foreach($Order_Data_To_Compare as $Odtc)
    {
      foreach($Product_Data_To_Compare as $Pdtc)
      {
        if($Pdtc["product_id"] === $Odtc["product_id"])
        {
          if($Pdtc["total_product"] >= $Odtc["product_qty"])
          {
            array_push($is_ary,$value1);
          }
          else
          {
            array_push($is_ary,$value0);
          }
        }
      }
    }
    //--------------------------------------------------------------------
    $is_Order_Available=0;
    
    if(implode(null,$is_ary)==null)
    {
      $is_Order_Available=0;
    }
    else
    {
      if (in_array("0", $is_ary))
      {
        $is_Order_Available=0;
      }
      else
      {
        $is_Order_Available=1;
      }
    }
    //--------------------------------------------------------------------
    if($is_Order_Available==1)
    {
      $this->db->where('id', $order_id);
      $this->db->update('orders', $order_status);
    }
    else
    {
      return '1';
    }
  }
  
  public function get_all_Pending_Faulty()
  {
    $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.p_contactno,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,o.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty from orders as o,hospital_tbl as ht,hospital_ward_tbl as hwt,hospital_ward_items as hwts,order_faulty ordf where o.id=ordf.order_id and o.bed_id=hwts.id and o.ward_id=hwt.id and o.hospital_id=ht.id and o.order_status='OnRent' and ordf.faulty_status='Faulty' and o.faulty_status='1' and ordf.driver_id='0' order by o.id asc";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_all_My_Faulty($driver_id)
  {
    $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.p_contactno,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,o.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id left join order_faulty ordf on o.id=ordf.order_id where o.order_status='OnRent' and ordf.faulty_status='Faulty' and o.faulty_status='1' and ordf.driver_id='$driver_id' order by o.id asc";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_My_Completed_Faulty($driver_id)
  {
    $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.p_contactno,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,o.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id left join order_faulty as ordf on o.id=ordf.order_id where ordf.faulty_status='Completed' and o.order_status='OnRent' and o.faulty_status='0' and ordf.driver_id='$driver_id' order by o.id asc";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  
  public function get_order_item_for_pickup_order($order_id)
  {
    $data_product_item = array();

    $this->db->where('order_id', $order_id);
    $query=$this->db->get("order_item");
    $Order_Item_data=$query->result_array();

    foreach ($Order_Item_data as $key => $OID) 
    {
      $product_item_id=$OID['product_item_id'];
      
      $p_item_id=json_decode($product_item_id);

      if($p_item_id!="")
      {
        foreach ($p_item_id as $key => $PII) 
        {
          $data_product_item[] = $PII;
        }
      }
    }
    
    //$Final_data=array();
    $new_array=array();
    foreach ($data_product_item as $key => $PIIF) 
    {
     
      $sql="select ordi.order_id,prdi.product_id,prdi.id as Product_item_id,prd.product_name,ordi.product_qty as order_qty,prdi.product_barcode,prdi.warehouse_id FROM products_item prdi, order_item ordi,products prd where prd.id=prdi.product_id and ordi.product_id=prdi.product_id and ordi.order_id='$order_id' and prdi.product_item_status='OnRent' and prdi.id='$PIIF'";

        $query=$this->db->query($sql);
        $Final_data[]=$query->result_array();
    }
    foreach ($Final_data as $key => $value) 
    {
      if(!empty($value))
      {
        $new_array[]=$value[0];
      }
    }

    return $new_array; 
   
  }
  
  public function get_order_item_unique_for_pickup_order($order_id)
  {
    $sql="select ordi.order_id,prdi.product_id,prd.product_name,ordi.product_qty as order_qty,prdi.product_barcode,prdi.warehouse_id FROM products_item prdi, order_item ordi,products prd where prd.id=prdi.product_id and ordi.product_id=prdi.product_id and ordi.order_id='$order_id' group by prdi.product_id";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  
  public function get_order_product_for_Pickup_Order($order_id)
  {
    
    $this->db->where('id', $order_id);
    $this->db->where('order_status','OnPickup');
    $query=$this->db->get("orders");
    $Order_data=$query->result_array();
    
    foreach ($Order_data as $key => $OD) 
    {
      $get_order_id=$OD['id'];
    }
    
    if(!$get_order_id=="")
    {
      $this->db->where('order_id', $get_order_id);
      $query=$this->db->get("order_item");
      $Order_Item_data=$query->result_array();
    }

    $get_tmp_ary = array();
    foreach ($Order_Item_data as $key => $OID) 
    {
      $product_item_id=$OID['product_item_id'];
      //$p_item_id[]=json_decode($product_item_id);
      $get_tmp_ary[]=json_decode($product_item_id);
    }
    
    $p_item_id = array();
    foreach ($get_tmp_ary as $vals) 
    {
      foreach ($vals as $vs) 
      {
        $p_item_id[]=$vs;
      }
    }

    $keya = 0;
    $my_str_a = '';
    foreach($p_item_id as $valuea1) 
    {
      $keya++;
      $dd = strval($valuea1);
      $my_str_a .= 'id='.$dd;
      if($keya<sizeof($p_item_id))
      {
        $my_str_a .=' or ';
      }
    } 

    
      $sql = "select product_barcode from products_item where product_item_status='OnRent' and ($my_str_a) order by product_barcode asc";

      $query  = $this->db->query($sql);
      return $query->result_array();
  }
  public function Pickup_Order_Completed_By_Driver_Mdl($my_order_id,$update_Order_data,$Produt_Item_ID_Array,$update_products_item_data,$data_DPL,$driver_id)
  {
    $this->db->trans_start();
    
    $this->db->where('id', $my_order_id);
    $this->db->update('orders', $update_Order_data); 

    foreach ($Produt_Item_ID_Array as $key => $value) 
    {
      $this->db->where('id', $value);
      $this->db->update('products_item', $update_products_item_data);
    }

    $this->db->insert_batch('delivery_pickup_log', $data_DPL);

    $this->db->select('warehouse_id');
    $this->db->where('id', $driver_id);
    $query=$this->db->get("driver_tbl");
    $Driver_data=$query->result_array();

    foreach ($Produt_Item_ID_Array as $key => $value) 
    {
      $this->db->select('item_count');
      $this->db->where('id', $value);
      $query=$this->db->get("products_item");
      $pi_data=$query->result_array();

      $this->db->set('item_count',$pi_data[0]['item_count'] + 1);  
      $this->db->set('warehouse_id',$Driver_data[0]['warehouse_id']);
      $this->db->where('id', $value);
      $this->db->update('products_item');
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) 
    {
      $this->db->trans_rollback();
    } 
    else 
    {
      $this->db->trans_commit();
    }
  }
  
  public function get_Pickup_Accept_by_Driver_Mdl($order_id,$order_status)
  {
    $this->db->trans_start();
    
    $this->db->where('id', $order_id);
    $this->db->update('orders', $order_status); 

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) 
    {
      $this->db->trans_rollback();
    } 
    else 
    {
      $this->db->trans_commit();
    }
  }
  
  
  public function get_Available_Product_Mdl($barcode)
  {
    $sql="select product_item_status FROM products_item where product_barcode='$barcode' and product_item_status='Available';";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_all_driver()
  {
    $sql="select driver_current_lat,driver_current_lng,address,concat(driver_first_name,' ', driver_last_name) as name,photo FROM driver_tbl where status='1'";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_driver_data_id($id)
  {
    $sql="select id,driver_current_lat,driver_current_lng,address,concat(driver_first_name,' ', driver_last_name) as name,photo FROM driver_tbl where id='$id' and status='1' and driver_availble='1'";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_all_hospital()
  {
    $sql="select address,hospital_name FROM hospital_tbl where status='1'";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function Confirmation_Deliver_Order_Mdl($order_id,$hospital_id,$driver_id)
  {
    //---Start-----For Get WareHouse Data----------------------
    $sql_wrh ="select warehouse_id from driver_tbl where status=1 and id='$driver_id'";
    $query_wrh  = $this->db->query($sql_wrh);
    $warehouse_ary=$query_wrh->result_array();

    foreach ($warehouse_ary as $key => $dr) 
    {
      $warehouse=$dr['warehouse_id'];
    }
    //---End-----For Get WareHouse Data----------------------

    //---Start-----For Get Product Data----------------------
    $sql_prd = "select pi.product_id,(select count(prdi.product_id) from products_item as prdi where prdi.product_item_status='Available' and prdi.warehouse_id='$warehouse' and pi.product_id=prdi.product_id)as total_product from products_item as pi group by pi.product_id order by pi.product_id asc;";
    $query_prd  = $this->db->query($sql_prd);
    $Product_Data_To_Compare=$query_prd->result_array();
    //---End-----For Get Product Data----------------------

    //---Start-----For Get Order Data----------------------
    $sql_ord = "select ord.id,ord.total_qty,ord.order_status,ordi.product_id,ordi.product_qty,ordi.product_item_id from orders as ord, order_item as ordi where ord.id=ordi.order_id and ord.id='$order_id' order by ord.id asc";
    $query_ord  = $this->db->query($sql_ord);
    $Order_Data_To_Compare=$query_ord->result_array();
    //---End-----For Get Order Data----------------------

    //--------------------------------------------------------------------
    $is_ary=array();
    $value1=1;
    $value0=0;
    foreach($Order_Data_To_Compare as $Odtc)
    {
      foreach($Product_Data_To_Compare as $Pdtc)
      {
        if($Pdtc["product_id"] === $Odtc["product_id"])
        {
          if($Pdtc["total_product"] >= $Odtc["product_qty"])
          {
            array_push($is_ary,$value1);
          }
          else
          {
            array_push($is_ary,$value0);
          }
        }
      }
    }
    //--------------------------------------------------------------------
    $is_Order_Available=0;
    
    if(implode(null,$is_ary)==null)
    {
      $is_Order_Available=0;
    }
    else
    {
      if (in_array("0", $is_ary))
      {
        $is_Order_Available=0;
      }
      else
      {
        $is_Order_Available=1;
      }
    }
    //--------------------------------------------------------------------
    if($is_Order_Available==1)
    {
      return '2';
    }
    else
    {
      return '1';
    }
  }
  public function get_completed_faulty_order_item($order_id,$faulty_id)
  {
   $sql="select af.faulty_id,af.order_id,afi.product_item_status,afi.product_id,afi.product_replace_item_id as product_replace_item_id,afi.product_item_id,prdi.product_barcode,afi.faulty_remarks,afi.driver_remarks,prd.id,prd.product_name from order_faulty as af,order_faulty_item as afi,order_item as ordi, products as prd,products_item as prdi where ordi.product_id=prd.id and afi.product_item_id=prdi.id and ordi.order_id=af.order_id and af.faulty_id=afi.faulty_order_id and afi.product_id=prd.id and af.faulty_id='$faulty_id' and af.order_id='$order_id' and (afi.product_item_status='OnRent' or afi.product_item_status='Replace') and af.faulty_status='Completed'";
   $query=$this->db->query($sql);
   return $query->result_array();
  }
  public function get_completed_old_product_barcode($old_product_item_id)
  {
      $this->db->where('id', $old_product_item_id);
      $query=$this->db->get("products_item");
      $old_product_barcode=$query->result_array();
      return $old_product_barcode[0];
  }
  public function get_faulty_order_item($order_id,$faulty_id)
  {
    $sql="select af.faulty_id,af.order_id,afi.product_id,afi.product_item_id,prdi.product_barcode,afi.faulty_remarks,prd.id,prd.product_name from order_faulty as af,order_faulty_item as afi,order_item as ordi, products as prd,products_item as prdi where ordi.product_id=prd.id and afi.product_item_id=prdi.id and ordi.order_id=af.order_id and af.faulty_id=afi.faulty_order_id and afi.product_id=prd.id and af.faulty_id='$faulty_id' and af.order_id='$order_id' and afi.product_item_status='Faulty'";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_faulty_main_order($order_id)
  {
    $sql="select ord.*,(CASE WHEN order_created_user_type='admin' THEN (select admin_name from admin where admin_id=ord.order_created_user_id) WHEN order_created_user_type='Ward' THEN (select concat(firstname,' ',lastname) as name from ward_user_tbl where id=ord.order_created_user_id) END) as user_type_name,IFNULL((select concat(driv.driver_first_name,' ',driv.driver_last_name) as Driver_Name from driver_tbl as driv where ord.driver_id=driv.id),'Not Available')as Driver_Name from orders as ord where ord.id='$order_id'";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function Faulty_Order_Accept_Driver_Mdl($order_id,$faulty_id,$faulty_order_data)
  {
    $this->db->where('faulty_id', $faulty_id);
    $this->db->where('order_id', $order_id);
    $this->db->update('order_faulty', $faulty_order_data);
  }

  public function Faulty_Product_TestOk_Mdl($order_id,$faulty_id,$prd_id,$prd_itemid,$driver_remarks)
  {
    $this->db->trans_start();

    //---Start--------order_faulty_item-------------------------
    $this->db->set('driver_remarks',$driver_remarks);
    $this->db->set('product_item_status','OnRent');
    $this->db->where('faulty_order_id',$faulty_id);
    $this->db->where('product_id',$prd_id);
    $this->db->where('product_item_id',$prd_itemid);
    $this->db->update('order_faulty_item');
    //---End--------order_faulty_item-------------------------

    //---Start--------order_faulty-------------------------
    $this->db->select('*');
    $this->db->where('product_item_status','Faulty');
    $this->db->where('faulty_order_id',$faulty_id);
    $this->db->from('order_faulty_item');
    $query_ofi = $this->db->get();

    if ($query_ofi->num_rows() > 0)
    {
      $this->db->set('total_faulty_qty',$query_ofi->num_rows());
      $this->db->set('faulty_status','Faulty');
      $this->db->where('order_id',$order_id);
      $this->db->where('faulty_id',$faulty_id);
      $this->db->update('order_faulty');
    }
    else
    {
      $this->db->set('total_faulty_qty',0);
      $this->db->set('faulty_status','Completed');
      $this->db->where('order_id',$order_id);
      $this->db->where('faulty_id',$faulty_id);
      $this->db->update('order_faulty');
     
    }
    //---End--------order_faulty-------------------------

    //---Start-----Active Item Array----------------
    $this->db->select('product_item_id');
    $this->db->where('order_id', $order_id);
    $this->db->where('product_id', $prd_id);
    $this->db->from('order_item');
    $query_pii = $this->db->get();
    $pii_json=$query_pii->result_array();

    $ary_pii=array();
    foreach ($pii_json as $value_pii) 
    {
      foreach ($value_pii as $key1 => $item_pii) 
      {
        $ary_pii=json_decode($item_pii);
      }
    }

    $ary_pii[]=$prd_itemid;

    $io_pii=array();
    foreach ($ary_pii as $key3 => $pii_items) 
    {
      $io_pii[]=$pii_items;
    }
    $get_PII_array=array();
    $get_PII_array=json_encode($io_pii);

    
    //---End-----Active Item Array----------------

    //---Start-----Faulty Item Array----------------
    $this->db->select('faulty_product_item_id');
    $this->db->where('order_id', $order_id);
    $this->db->where('product_id', $prd_id);
    $this->db->from('order_item');
    $query_fii = $this->db->get();
    $fii_json=$query_fii->result_array();

    $ary_fii=array();
    foreach ($fii_json as $value_fii) 
    {
      foreach ($value_fii as $key2 => $item_fii) 
      {
        $ary_fii=json_decode($item_fii);
      }
    }

    if(in_array($prd_itemid, $ary_fii)) 
    {
      $val_ary=array();
      $val_ary[]=$prd_itemid;
      $ary_tmp_fii=array_diff($ary_fii,$val_ary);

      $io_fii=array();
      foreach ($ary_tmp_fii as $key => $atf) 
      {
        $io_fii[]=$atf;
      }
      $get_FII_array=array();

      if(!empty($io_fii))
      {
        $get_FII_array=json_encode($io_fii);
      }
      else
      {
        $get_FII_array="";
      }
    }
    //---End-----Faulty Item Array----------------

    $this->db->set('product_item_id',$get_PII_array);
    $this->db->set('faulty_product_item_id',$get_FII_array);
    $this->db->where('order_id',$order_id);
    $this->db->where('product_id',$prd_id);
    $this->db->update('order_item');

    //--Start----order faulty status update start here-----
    $this->db->select('faulty_product_item_id');
    $this->db->where('order_id',$order_id);
    $this->db->from('order_item');
    $query_fualty = $this->db->get();
    $Faulty_Result=$query_fualty->result_array();

    $flt_status=0;
    if ($query_fualty->num_rows() > 0)
    {
      foreach ($Faulty_Result as $FR) 
      {
        if($FR['faulty_product_item_id']!="")
        {
          $flt_status=1;          
        }
      }
    }
    if($flt_status=="0")
    {
      $this->db->set('faulty_status',0);
      $this->db->where('id',$order_id);
      $this->db->where('order_status','OnRent');
      $this->db->update('orders');
    } 
    else if($flt_status=="1")
    {
      $this->db->set('faulty_status',1);
      $this->db->where('id',$order_id);
      $this->db->where('order_status','OnRent');
      $this->db->update('orders');
    }
    //--End------order faulty status update start here-----
      
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) 
    {
      $this->db->trans_rollback();
    } 
    else 
    {
      $this->db->trans_commit();
    }
  }
  public function Faulty_Product_Replace_Now_Mdl($order_id,$faulty_id,$prd_id,$old_prd_itemid,$new_item_barcode,$new_item_remarks,$driver_id)
  {
    $this->db->trans_start();
    
    $this->db->select('warehouse_id');
    $this->db->where('status',1);
    $this->db->where('id',$driver_id);
    $this->db->from('driver_tbl');
    $query_Drv = $this->db->get();

    if ($query_Drv->num_rows() > 0)
    {
      $drv_data=$query_Drv->result_array();
      $my_wrhouse_id=$drv_data[0]['warehouse_id'];
    }

    $this->db->select('id');
    $this->db->where('product_item_status','Available');
    $this->db->where('product_barcode',$new_item_barcode);
    $this->db->where('product_id',$prd_id);
    $this->db->where('warehouse_id',$my_wrhouse_id);
    $this->db->from('products_item');
    $query_PI = $this->db->get();

    if ($query_PI->num_rows() > 0)
    {
      $prd_data=$query_PI->result_array();
      $new_prd_itemid=$prd_data[0]['id'];
    
      //---Start--------order_faulty_item-------------------------
      $this->db->set('product_replace_item_id',$new_prd_itemid);
      $this->db->set('driver_remarks',$new_item_remarks);
      $this->db->set('product_item_status','Replace');
      $this->db->where('faulty_order_id',$faulty_id);
      $this->db->where('product_id',$prd_id);
      $this->db->where('product_item_id',$old_prd_itemid);
      $this->db->update('order_faulty_item');
      //---End--------order_faulty_item-------------------------

      //---Start--------order_faulty-------------------------
      $this->db->select('faulty_replace_qty');
      $this->db->where('order_id',$order_id);
      $this->db->where('faulty_id',$faulty_id);
      $this->db->from('order_faulty');
      $query_flty = $this->db->get();

      if ($query_flty->num_rows() > 0)
      {
        $flty_data=$query_flty->result_array();
        $rpls_qty=$flty_data[0]['faulty_replace_qty']+1;
      }
      else
      {
        $rpls_qty=0; 
      }

      $this->db->select('*');
      $this->db->where('product_item_status','Faulty');
      $this->db->where('faulty_order_id',$faulty_id);
      $this->db->from('order_faulty_item');
      $query_ofi = $this->db->get();

      if ($query_ofi->num_rows() > 0)
      {
        $this->db->set('total_faulty_qty',$query_ofi->num_rows());
        $this->db->set('faulty_status','Faulty');
        $this->db->set('faulty_replace_qty',$rpls_qty);
        $this->db->where('order_id',$order_id);
        $this->db->where('faulty_id',$faulty_id);
        $this->db->update('order_faulty');
      }
      else
      {
        $this->db->set('total_faulty_qty',0);
        $this->db->set('faulty_status','Completed');
        $this->db->set('faulty_replace_qty',$rpls_qty);
        $this->db->where('order_id',$order_id);
        $this->db->where('faulty_id',$faulty_id);
        $this->db->update('order_faulty');
       
      }
      //---End--------order_faulty-------------------
      //---Start-----Active Item Array---------------
      $this->db->select('product_item_id');
      $this->db->where('order_id', $order_id);
      $this->db->where('product_id', $prd_id);
      $this->db->from('order_item');
      $query_pii = $this->db->get();
      $pii_json=$query_pii->result_array();

      $ary_pii=array();
      foreach ($pii_json as $value_pii) 
      {
        foreach ($value_pii as $key1 => $item_pii) 
        {
          $ary_pii=json_decode($item_pii);
        }
      }

      $ary_pii[]=$new_prd_itemid;

      $io_pii=array();
      foreach ($ary_pii as $key3 => $pii_items) 
      {
        $io_pii[]=$pii_items;
      }
      $get_PII_array=array();
      $get_PII_array=json_encode($io_pii);
      //---End-----Active Item Array----------------
    
    
      //---Start-----Faulty Item Array----------------
      $this->db->select('faulty_product_item_id');
      $this->db->where('order_id', $order_id);
      $this->db->where('product_id', $prd_id);
      $this->db->from('order_item');
      $query_fii = $this->db->get();
      $fii_json=$query_fii->result_array();

      $ary_fii=array();
      foreach ($fii_json as $value_fii) 
      {
        foreach ($value_fii as $key2 => $item_fii) 
        {
          $ary_fii=json_decode($item_fii);
        }
      }

      if(in_array($old_prd_itemid, $ary_fii)) 
      {
        $val_ary=array();
        $val_ary[]=$old_prd_itemid;
        $ary_tmp_fii=array_diff($ary_fii,$val_ary);

        $io_fii=array();
        foreach ($ary_tmp_fii as $key => $atf) 
        {
          $io_fii[]=$atf;
        }
        $get_FII_array=array();

        if(!empty($io_fii))
        {
          $get_FII_array=json_encode($io_fii);
        }
        else
        {
          $get_FII_array="";
        }
      }
      //---End-----Faulty Item Array----------------
      
      //-----Start------Order_Item_Table-------------------
      $this->db->set('product_item_id',$get_PII_array);
      $this->db->set('faulty_product_item_id',$get_FII_array);
      $this->db->where('order_id',$order_id);
      $this->db->where('product_id',$prd_id);
      $this->db->update('order_item');
      //-----End------Order_Item_Table-------------------

      //-----Start------Product_Item_Table-------------------
      $this->db->set('product_item_status','OnRent');
      $this->db->where('product_item_status','Available');
      $this->db->where('product_barcode',$new_item_barcode);
      $this->db->where('id',$new_prd_itemid);
      $this->db->where('warehouse_id',$my_wrhouse_id);
      $this->db->update('products_item');

      $this->db->set('product_item_status','Faulty');
      $this->db->where('product_item_status','OnRent');
      $this->db->where('id',$old_prd_itemid);
      //$this->db->where('warehouse_id',$my_wrhouse_id);
      $this->db->update('products_item');
      //-----End------Product_Item_Table---------------------

      //--Start----order faulty status update start here-----
      $this->db->select('faulty_product_item_id');
      $this->db->where('order_id',$order_id);
      $this->db->from('order_item');
      $query_fualty = $this->db->get();
      $Faulty_Result=$query_fualty->result_array();

      $flt_status=0;
      if ($query_fualty->num_rows() > 0)
      {
        foreach ($Faulty_Result as $FR) 
        {
          if($FR['faulty_product_item_id']!="")
          {
            $flt_status=1;          
          }
        }
      }
      if($flt_status=="0")
      {
        $this->db->set('faulty_status',0);
        $this->db->where('id',$order_id);
        $this->db->where('order_status','OnRent');
        $this->db->update('orders');
      } 
      else if($flt_status=="1")
      {
        $this->db->set('faulty_status',1);
        $this->db->where('id',$order_id);
        $this->db->where('order_status','OnRent');
        $this->db->update('orders');
      }
      //--End------order faulty status update start here-----
    }
    else
    {
      return 2;
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) 
    {
      $this->db->trans_rollback();
    } 
    else 
    {
      $this->db->trans_commit();
    }
  }
  public function Check_Order_Table_Mdl()
  {
    $sql = "select * from orders";
    $query  = $this->db->query($sql);
    return $query->result_array();
  }
   public function Check_Order_Table_Mdl_Id($driver_id)
  {
    $sql = "select * from orders where driver_id=$driver_id";
    $query  = $this->db->query($sql);
    return $query->result_array();
  }
  public function Order_Update($id,$data)
  {
    $this->db->where('id',$id);
    $this->db->update('orders',$data);
  }
  public function fetch_order_details($id)
  {
        $order_sql="(select o.*,h.hospital_name,hw.hospital_ward_name,o.bed_name,h.address,concat(d.driver_first_name,' ',d.driver_last_name) as driver_name
        from orders as o 
        join hospital_tbl as h on h.id=o.hospital_id
        join hospital_ward_tbl as hw on hw.id=o.ward_id
        join hospital_ward_items as hwi on hwi.id=o.bed_id 
        join driver_tbl as d on o.driver_id=d.id
        where o.id='$id')";

        $query  = $this->db->query($order_sql);
        $result = $query->result_array();
        $i=0;
        foreach ($result  as $key => $value) 
        {  
            $order_id=$value['id'];
            $order_item_sql="select oi.*,p.product_name
              from order_item as oi 
              join products as p on p.id=oi.product_id 
              join products_item as pi on oi.product_id=pi.product_id 
              where order_id='$id' group by p.id ";
            $query  = $this->db->query($order_item_sql);
            $result[$key]['order_item'] = $query->result_array();
            $i++;
        } 
        //return "ABCd";
        return $result;
  }
  public function getorderdetail($order_id)
  {
       $order_sql="(select * from orders where id='$order_id')";

        $query  = $this->db->query($order_sql);
        $result = $query->result_array();
        return $result;
  }
  
  public function getdrivername($driver_id)
  {
       $order_sql="(select concat(driver_first_name,' ',driver_last_name) as name from driver_tbl where id='$driver_id')";

        $query  = $this->db->query($order_sql);
        $result = $query->result_array();
        return $result[0]['name'];
  }

   public function gethospitalid($order_id)
  {
       $order_sql="(select hospital_id from orders where id='$order_id')";

        $query  = $this->db->query($order_sql);
        $result = $query->result_array();
        return $result[0]['hospital_id'];
  }
  public function getwardid($order_id)
  {
       $order_sql="(select ward_id from orders where id='$order_id')";

        $query  = $this->db->query($order_sql);
        $result = $query->result_array();
        return $result[0]['ward_id'];
  }
  public function getwarduserid($order_id)
  {
       $order_sql="(select order_created_user_id from orders where id='$order_id' and order_created_user_type='Ward')";

        $query  = $this->db->query($order_sql);
        $result = $query->result_array();
        return isset($result[0]['order_created_user_id'])?$result[0]['order_created_user_id']:'';
  }
  public function gethospitalname($hospital_id)
  {
    $sql = "select hospital_name from hospital_tbl where id='$hospital_id'";

    $query  = $this->db->query($sql);
    
    $result = $query->result_array();
    return $result[0]['hospital_name'];
  }
  public function gethospitalwardname($ward_id)
  {
    $sql = "select * from hospital_ward_tbl where id='$ward_id'";

    $query  = $this->db->query($sql);
    
    $result = $query->result_array();
    return $result[0]['hospital_ward_name']; 
    
  }
  public function fetch_driver_log_id($driver_id)
  { 
     
     $sql = "select id from driver_available_log where driver_id='$driver_id' and job_end_datetime is  null ";

    $query  = $this->db->query($sql);
    
    $result = $query->result_array();
    return $result[0]['id']; 

  }
  //---------- Forgot Password Email ----------//
  public function forgot_password_driver_email($driver_email)
  {
    $this->db->where("driver_email",$driver_email);
    $query=$this->db->get("driver_tbl");
    return $query -> result_array();
  } 
  public function driver_email_send_password($search_driver_email)
  {
    $driver_email=$search_driver_email[0]['driver_email'];
    $this->db->where("driver_email",$driver_email);
    $query=$this->db->get("driver_tbl");
    $row=$query -> result_array();
     
    if ($query->num_rows()>0)
    {
      $passwordplain = "";
      $passwordplain  = rand(999999999,[REDACTED_PHONE]);  

      $newpass['password'] = array("temp_driver_password"  => @$this->encrypt->encode($passwordplain));
        
      $this->db->where('driver_email', $driver_email);
      $this->db->update('driver_tbl', $newpass['password']);

      $message='Dear '.$row[0]['driver_first_name'].' '.$row[0]['driver_last_name'].','. "\r\n";
      $message.='Thanks for contacting regarding to forgot password,<br> Your <b>Password</b> is <b>'.$passwordplain.'</b>'."\r\n";
      $message.='<br>Please Update your password.';
      $message.='<br>Thanks & Regards';
      //$message.='<br>Nextway technologies';

      $subject="Nextway Technologies";
      $to=$row[0]['driver_email'];

      $ci = &get_instance();
      $ci->load->library('email');
      
      $config = array();
       $query=$this->db->get("option_tbl"); 
    $option_tbl=$query -> result_array();

    $config['smtp_user'] = $option_tbl[13]['option_value'];
    $config['smtp_pass'] = $option_tbl[14]['option_value'];
    $config['smtp_host'] = $option_tbl[15]['option_value'];
    $config['smtp_port'] = $option_tbl[16]['option_value'];
    
      $config['newline'] = "\r\n";
      $config['charset'] = "utf-8";
      $config['mailtype'] = "html";

      $ci->email->clear();
      $ci->email->initialize($config);
      $ci->email->set_newline("\r\n");
      $ci->email->from($config['smtp_user'], SITE_TITLE);
      $ci->email->to($to);
      $this->email->reply_to($config['smtp_user'], SITE_TITLE);
      $ci->email->subject($subject);
      $ci->email->message($message);

      if ($attechment) 
      {
        $ci->email->attach($attechment);
      }

      if (!$ci->email->send()) 
      {
        return false;
      } 
      else 
      {
        return true;
      }
    }
  }

  public function update_temp_driver_password($Get_id)
  {
     return $this->db->where('id',$Get_id) ->update('driver_tbl',array('temp_driver_password' =>""));
  }
  public function update_lat_lng($id,$lat,$lng,$location_address)
  {
    return $this->db->where('id',$id) ->update('driver_tbl',array('driver_current_lat' =>$lat,'driver_current_lng' =>$lng,'address'=>$location_address));   
  }
  public function update_driver_password($Get_id,$encrypt_password)
  {
    return $this->db->where('id',$Get_id) ->update('driver_tbl',array('temp_driver_password' =>"",'password'=>$encrypt_password));
  }
  public function fetch_bed($order_id,$hospital_id,$ward_id)
  {
      $this->db->select('*');
      $this->db->from('hospital_ward_items');
      $this->db->where('hospital_id', $hospital_id); 
      $this->db->where('ward_id', $ward_id); 

      $query_1 = $this ->db->get();

      if($query_1 -> num_rows() > 0)
      {
        $result_1 = $query_1->result_array();
        return $result_1;
      }
      else
      {
        return false;
      }
  }
}
