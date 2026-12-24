<?php 
class Order_mdl extends CI_Model 
{
  function __construct()
  {
  	parent::__construct();
  }

  public function insert_order($orders)
  {
    $this->db->insert('orders', $orders);
    $insert_id = $this->db->insert_id();
    return $insert_id;
  }
  public function insert_order_item($order_item_array)
  {
    //$this->db->insert_batch('order_item', $order_item_array); 
    $this->db->insert('order_item', $order_item_array); 
  }
	public function view_hospital_data()
	{
    $this->db->where('status',1);
    $this->db->order_by("id","ASC");
    $query=$this->db->get("hospital_tbl");
    return $query->result_array();  
	}
 
	public function gethospital($hospital_id)
	{
	 $this->db->join('hospital_ward_tbl as hward','hward.id=h.ward_id');
    $this->db->where('h.hospital_id', $hospital_id);
    $this->db->where('hward.status',1);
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
	public function get_bed_name($bed_id)
	{ 
    $this->db->where('id', $bed_id);
    $query=$this->db->get("hospital_ward_items");
    return $query->result_array();
	}
  public function get_hospital_product_data($hospital_id,$product_array)
  { 
    $this->db->where('id', $hospital_id);
    $this->db->where('status',1);
    
    $query=$this->db->get("hospital_tbl");
    $hospital_data=$query->result_array();
     
    foreach ($hospital_data as $key => $hospital_category) 
    {
      $hospital_category_id=$hospital_category['hospital_category_id'];
    }

    $this->db->where('id', $hospital_category_id);
    $this->db->where('status',1);
    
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
    
    @$result = array_filter($product_array);
    @$diff_result=array_diff($product_array, $h_product_array);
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
  public function get_product_data($hospital_id,$product_id)
  { 
    //---Start Get Hospital Category ID----------------
    
    $this->db->where('id', $hospital_id);
    $query=$this->db->get("hospital_tbl");
    $hospital_data=$query->result_array();
	     
    foreach ($hospital_data as $key => $hospital_category) 
    {
      $hospital_category_id=$hospital_category['hospital_category_id'];
    }
    //---End Get Hospital Category ID----------------

    //---Start Get Hospital Discount Method ID----------------
    
    $this->db->where('id', $hospital_category_id);
    $query=$this->db->get("hospital_category_master");
    $category_data=$query->result_array();

    foreach ($category_data as $key => $hospital_category_master) 
    {
      $hospital_discount_method=$hospital_category_master['hospital_discount_method_id'];
    }
    //---End Get Hospital Discount Method ID----------------

    //---Start Get Product ID from Product Name----------------
    $this->db->where('product_name', $product_id);
    $query=$this->db->get("products");
    $product_data=$query->result_array();
    
    foreach ($product_data as $key => $products) 
    {
      $p_id=$products['id'];
    }
    //---End Get Product ID from Product Name----------------

    if(!isset($p_id)=="")
    {
      //-----Start---Get Category and SubCategory----------------------------
      $this->db->select('id,category_id,subcategory_id,product_name');
      $this->db->where("status",1);
        
      $this->db->where("id",$p_id);
      $query=$this->db->get("products");
      $Prod_Cat_Items=$query->result_array();

      foreach ($Prod_Cat_Items as $key => $PSI) 
      {
        $P_Cat_id=$PSI['category_id'];
        $S_Cat_id=$PSI['subcategory_id'];
      }
      //-----End---Get Category and SubCategory----------------------------

      //---Start check Product ID has Discount Method Available----------------
      
      $this->db->where("(method_id='$hospital_discount_method')");
	    $query=$this->db->get("hospital_discount_method_items");
	    $Product_Method_Rule=$query->result_array();
      
      if (!empty($Product_Method_Rule)) 
      {
        foreach ($Product_Method_Rule as $key => $methods) 
        {
          $m_category_id=$methods['category_id'];
          $m_sub_category_id=$methods['sub_category_id'];
          $m_product_id=$methods['product_id'];

          if($m_category_id==$P_Cat_id && $m_sub_category_id==$S_Cat_id && $m_product_id==$p_id)
          {
            $sql_one = "select prd.id,product_name,discount_type,(prd.id) as product_id,prd.rent_cost,discount_value from products as prd, hospital_discount_method_items as hdmi where prd.status='1' and prd.id='$p_id' and hdmi.product_id='$p_id' and hdmi.method_id='$hospital_discount_method' and hdmi.sub_category_id='$S_Cat_id' and hdmi.category_id='$P_Cat_id' group by prd.id";
            $query_one  = $this->db->query($sql_one);
            return $query_one->result_array();
          }
        }

        foreach ($Product_Method_Rule as $key => $methods) 
        {
          $m_category_id=$methods['category_id'];
          $m_sub_category_id=$methods['sub_category_id'];
          $m_product_id=$methods['product_id'];

          if($m_category_id==$P_Cat_id && $m_sub_category_id==$S_Cat_id && $m_product_id==0)
          {
            $sql_two = "select prd.id,product_name,discount_type,(prd.id) as product_id,prd.rent_cost,discount_value from products as prd, hospital_discount_method_items as hdmi where prd.status='1' and prd.id='$p_id' and hdmi.product_id='0' and hdmi.method_id='$hospital_discount_method' and hdmi.sub_category_id='$S_Cat_id' and hdmi.category_id='$P_Cat_id' group by prd.id";
            $query_two  = $this->db->query($sql_two);
            return $query_two->result_array();
          }
        }
        
        foreach ($Product_Method_Rule as $key => $methods) 
        {
          $m_category_id=$methods['category_id'];
          $m_sub_category_id=$methods['sub_category_id'];
          $m_product_id=$methods['product_id'];

          if($m_category_id==$P_Cat_id && $m_sub_category_id==0 && $m_product_id==0)
          {
            $sql_three = "select prd.id,product_name,discount_type,(prd.id) as product_id,prd.rent_cost,discount_value from products as prd, hospital_discount_method_items as hdmi where prd.status='1' and prd.id='$p_id' and hdmi.product_id='0' and hdmi.method_id='$hospital_discount_method' and hdmi.sub_category_id='0' and hdmi.category_id='$P_Cat_id' group by prd.id";
            $query_three  = $this->db->query($sql_three);
            return $query_three->result_array();
          }
        }

        foreach ($Product_Method_Rule as $key => $methods) 
        {
          $m_category_id=$methods['category_id'];
          $m_sub_category_id=$methods['sub_category_id'];
          $m_product_id=$methods['product_id'];

          if($m_category_id!=$P_Cat_id && $m_sub_category_id!=$S_Cat_id && $m_product_id!=$p_id)
          {
            $sql_four = "select prd.id,prd.product_name,'0' as discount_type,(prd.id) as product_id,prd.rent_cost,'0' as discount_value from products as prd where prd.status='1' and prd.product_name='$product_id'";
            $query_four  = $this->db->query($sql_four);
            return $query_four->result_array();
          }
          else if($m_category_id==$P_Cat_id && $m_sub_category_id!=$S_Cat_id && $m_product_id!=$p_id)
          {
            $sql_four = "select prd.id,prd.product_name,'0' as discount_type,(prd.id) as product_id,prd.rent_cost,'0' as discount_value from products as prd where prd.status='1' and prd.product_name='$product_id'";
            $query_four  = $this->db->query($sql_four);
            return $query_four->result_array();
          }
          else if($m_category_id!=$P_Cat_id && $m_sub_category_id==$S_Cat_id && $m_product_id!=$p_id)
          {
            $sql_four = "select prd.id,prd.product_name,'0' as discount_type,(prd.id) as product_id,prd.rent_cost,'0' as discount_value from products as prd where prd.status='1' and prd.product_name='$product_id'";
            $query_four  = $this->db->query($sql_four);
            return $query_four->result_array();
          }
          else if($m_category_id==$P_Cat_id && $m_sub_category_id==$S_Cat_id && $m_product_id!=$p_id)
          {
            $sql_four = "select prd.id,prd.product_name,'0' as discount_type,(prd.id) as product_id,prd.rent_cost,'0' as discount_value from products as prd where prd.status='1' and prd.product_name='$product_id'";
            $query_four  = $this->db->query($sql_four);
            return $query_four->result_array();
          }
        }          
      } 
    }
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
      //$this->db->where('hospital_discount.method_id', $hospital_discount_method);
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
  public function get_order_product()
  {
      $sql = "select id,product_name from products where status='1'";
      $query  = $this->db->query($sql);
      return $query->result_array();
  }
  
  public function get_all_order()
  {
    //----Second Driver Locatin Detail Added Query-------------------------------------
    $sql="select o.*,hospital_tbl.hospital_name,hospital_tbl.address as ht_address,hospital_ward_tbl.hospital_ward_name,hospital_ward_items.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name,dtbl.cab_number,dtbl.address from orders as o LEFT JOIN  hospital_tbl  ON o.hospital_id=hospital_tbl.id LEFT JOIN hospital_ward_tbl  ON o.ward_id=hospital_ward_tbl.id LEFT JOIN hospital_ward_items ON o.bed_id=hospital_ward_items.id LEFT JOIN driver_tbl as dtbl ON o.driver_id=dtbl.id order by o.id asc";

    //----First Original Query-------------------------------------
    //$sql="select o.*,hospital_tbl.hospital_name,hospital_tbl.address as ht_address,hospital_ward_tbl.hospital_ward_name,hospital_ward_items.bed_name from orders as o LEFT JOIN  hospital_tbl  ON o.hospital_id=hospital_tbl.id LEFT JOIN hospital_ward_tbl  ON o.ward_id=hospital_ward_tbl.id LEFT JOIN hospital_ward_items  ON o.bed_id=hospital_ward_items.id order by o.id asc";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_pending_order()
  {
    $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.total_amount,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,o.total_qty,hwts.nums_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='Pending' order by o.id asc";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_onroute_order()
  {
    $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.total_amount,o.order_created_datetime,o.order_requested_datetime,o.order_deliver_accepted_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name,dtbl.cab_number,dtbl.address,hwts.nums_name,o.total_qty from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id left join driver_tbl as dtbl on o.driver_id=dtbl.id where o.order_status='OnRoute' order by o.id asc";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_onrent_order()
  {
    $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.total_amount,o.order_created_datetime,o.order_requested_datetime,o.order_deliver_datetime,o.p_firstname,o.p_lastname,o.order_status,o.driver_agreement_pdf_file,o.faulty_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name,dtbl.cab_number,hwts.nums_name,o.total_qty from orders as o LEFT JOIN hospital_tbl as ht  ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt  ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id LEFT JOIN driver_tbl as dtbl ON o.driver_id=dtbl.id where o.order_status='OnRent' order by o.id asc";

    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_pickup_order()
  {
    $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.total_amount,o.order_created_datetime,o.order_requested_datetime,o.order_deliver_datetime,o.order_pickup_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,hwts.nums_name,o.total_qty from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='Pickup' order by o.id asc";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_onpickup_order()
  {
    $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.total_amount,o.order_created_datetime,o.order_requested_datetime,o.order_pickup_requested_datetime,o.order_pickup_accept_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,hwts.nums_name,o.total_qty,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name,dtbl.address from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id LEFT JOIN driver_tbl as dtbl ON o.pickup_driver_id=dtbl.id where o.order_status='OnPickup' order by o.id asc";
    
    //$sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,hwts.nums_name,o.total_qty from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where o.order_status='OnPickup' order by o.id asc";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_draft_order_data()
  {
    $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.total_amount,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,hwts.nums_name,o.total_qty from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='Draft' order by o.id asc";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_completed_order()
  {
    $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.total_amount,o.order_created_datetime,o.order_requested_datetime,o.order_deliver_datetime,o.order_pickup_datetime,o.p_firstname,o.p_lastname,o.order_status,o.driver_agreement_pdf_file,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,hwts.nums_name,o.total_qty,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name,concat(dtbl_p.driver_first_name, ' ', dtbl_p.driver_last_name) as pickup_driver_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id LEFT JOIN driver_tbl as dtbl ON o.driver_id=dtbl.id LEFT JOIN driver_tbl as dtbl_p ON o.pickup_driver_id=dtbl_p.id where  o.order_status='Completed' order by o.id asc";

    //$sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.order_deliver_datetime,o.order_pickup_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,hwts.nums_name,o.total_qty from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='Completed' order by o.id asc";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_fault_order()
  {
    $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty from orders as o LEFT JOIN hospital_tbl as ht  ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt  ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts  ON o.bed_id=hwts.id LEFT JOIN order_faulty as ordf  ON o.id=ordf.order_id where o.order_status='OnRent' and o.faulty_status='1' and ordf.driver_id='0' and ordf.faulty_status='Faulty' order by o.id asc";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_onfault_order()
  {
    $sql="select o.id,ordf.driver_id,ordf.faulty_id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as product_qty from orders as o LEFT JOIN hospital_tbl as ht ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id LEFT JOIN order_faulty as ordf ON o.id=ordf.order_id where o.order_status='OnRent' and o.faulty_status='1' and ordf.driver_id!='0' and ordf.faulty_status='Faulty' order by o.id asc";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  
  
  /*
  public function get_cancel_order_data()
  {
    $sql="select o.id,o.hospital_id,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,ht.id as ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.order_status='Cancel' order by o.id asc";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  */
  
  
  public function get_driver_data()
  {
    $this->db->where("status",1);
    $this->db->where("driver_availble",1);
    $query=$this->db->get("driver_tbl");
    return $query->result_array();
  }
  public function get_driver_data_id($driver_id)
  {
    $sql="select id,driver_current_lat,driver_current_lng,address,concat(driver_first_name,' ', driver_last_name) as name,photo,driver_availble,driver_current_lat,driver_current_lng FROM driver_tbl where id='$driver_id' and status='1' and driver_availble='1'";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function update_driver_data_id($driver_id,$lat,$lng,$location_address)
  {
    return $this->db->where('id',$driver_id) ->update('driver_tbl',array('driver_current_lat' =>$lat,'driver_current_lng' =>$lng,'address'=>$location_address));
  }
  public function get_driver_id($order_id,$driver)
  {
    $this->db->where("status",1);
    $this->db->where("id",$driver);
    $query=$this->db->get("driver_tbl");
    $driver_row=$query->result_array();
    
    $this->db->where("order_id",$order_id);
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
  public function get_main_order($order_id)
  {
    $sql="select ord.*,(CASE WHEN order_created_user_type='admin' THEN (select admin_name from admin where admin_id=ord.order_created_user_id) WHEN order_created_user_type='Ward' THEN (select concat(firstname,' ',lastname) as name from ward_user_tbl where id=ord.order_created_user_id) END) as user_type_name,IFNULL(concat(driv.driver_first_name,' ',driv.driver_last_name),'Not Available') as Driver_Name, IFNULL(concat(dri_pk.driver_first_name,' ',dri_pk.driver_last_name),'Not Available')as Driver_Name_Pickup from orders as ord LEFT JOIN driver_tbl as driv ON ord.driver_id=driv.id LEFT JOIN driver_tbl as dri_pk ON ord.pickup_driver_id=dri_pk.id where ord.id='$order_id'";
    
    //$sql="select ord.*,IFNULL(concat(driv.driver_first_name,' ',driv.driver_last_name),'Not Available')as Driver_Name, IFNULL(concat(dri_pk.driver_first_name,' ',dri_pk.driver_last_name),'Not Available')as Driver_Name_Pickup from orders as ord LEFT JOIN driver_tbl as driv ON ord.driver_id=driv.id LEFT JOIN driver_tbl as dri_pk ON ord.pickup_driver_id=dri_pk.id where ord.id='$order_id'";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_order_item($order_id)
  {
    $sql="select *,o.product_qty as order_qty,o.rent_cost as order_rent from order_item as o left join products as prd on o.product_id=prd.id where o.order_id=$order_id";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function update_order($order_id,$orders)
  {
    $this->db->where('id', $order_id);
    $this->db->update('orders', $orders);
  }
  public function edit_order_item($order_id,$order_item_array)
  {
    $this->db->where('order_id', $order_id);
    $this->db->delete('order_item');    
    $this->db->insert_batch('order_item',  $order_item_array);
  }
  public function get_order_delete($delete_id)
  {
    $this->db->select('order_id,product_item_id,faulty_product_item_id');
    $this->db->where('order_id', $delete_id);
    $this->db->from('order_item');
    $query = $this->db->get();
    $product_item_data=$query->result_array();
    $update_products_item_data=array("product_item_status"  => "Available");
    if(isset($product_item_data))
    {
      foreach ($product_item_data as $key => $value) 
      {
          $product_item[$key]=json_decode($value['product_item_id']);
          $faulty_product_item[$key]=json_decode($value['faulty_product_item_id']);
      }
      if(isset($product_item))
      {
        foreach ($product_item as $key1 => $value1) 
        {
          foreach ($value1 as $key2 => $value2) 
          {
            $this->db->where('id', $value2);
            $this->db->update('products_item',$update_products_item_data);
          }
        }
      }
      if(isset($faulty_product_item))
      {
        foreach ($faulty_product_item as $key1 => $value1) 
        {
          foreach ($value1 as $key2 => $value2) 
          {
            $this->db->where('id', $value2);
            $this->db->update('products_item',$update_products_item_data);
          }
        }
      }
    }
      $this->db->trans_start();

      $this->db->where('old_order_id', $delete_id);
      $this->db->delete('order_transfer_request_log');

      $this->db->where('order_id', $delete_id);
      $this->db->delete('order_item');

      $this->db->where('id', $delete_id);
      $this->db->delete('orders');
      
      $this->db->where('order_id', $delete_id);
      $this->db->delete('notification');
      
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
  public function get_draft_order($delete_id,$delete_item)
  {
    $this->db->where('id', $delete_id);
    $this->db->update('orders', $delete_item);
  }
  public function get_driver_allocate_order($order_id,$order_status)
  {
    $this->db->where('id', $order_id);
    $this->db->update('orders', $order_status);
  }
  public function allocate_pickup_to_driver_mdl($order_id,$order_status)
  {
    $this->db->where('id', $order_id);
    $this->db->update('orders', $order_status); 
  }
  public function get_driver_allocate_confirm($order_id,$driver_id,$order_status)
  {
    $this->db->where('id', $order_id);
    $this->db->update('orders', $order_status);
  }
  
  public function get_allocation_record($order_id,$driver_id,$order_status)
  {
    /*
    $this->db->where('id', $order_id);
    $this->db->update('orders', $order_status);
    */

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
  public function get_Restore_Order($order_id,$restore_item)
  {
    $this->db->where('id', $order_id);
    $this->db->update('orders', $restore_item);
  }
  public function get_Publish_Order($order_id,$restore_item)
  {
    $this->db->where('id', $order_id);
    $this->db->update('orders', $restore_item);
  }


  //distance calculation code in php model not use jquery for that 
    public function distance($lat1, $lon1, $lat2, $lon2, $unit) 
    {

    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    $unit = strtoupper($unit);

    if ($unit == "K") 
    {
      return ($miles * 1.609344);
    } 
    else if ($unit == "N") 
    {
        return ($miles * 0.8684);
    } 
    else 
    {
          return $miles;
    }
  }
  public function get_faulty_main_order($order_id)
  {
    $sql="select ord.*,(CASE WHEN order_created_user_type='admin' THEN (select admin_name from admin where admin_id=ord.order_created_user_id) WHEN order_created_user_type='Ward' THEN (select concat(firstname,' ',lastname) as name from ward_user_tbl where id=ord.order_created_user_id) END) as user_type_name,concat(driv.driver_first_name,' ',driv.driver_last_name)as Driver_Name from orders as ord LEFT JOIN driver_tbl as driv ON ord.driver_id=driv.id where ord.id='$order_id'";

    //$sql="select ord.*,IFNULL((select concat(driv.driver_first_name,' ',driv.driver_last_name) as Driver_Name from driver_tbl as driv where ord.driver_id=driv.id),'Not Available')as Driver_Name from orders as ord where ord.id='$order_id'";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_faulty_order_item($order_id,$faulty_id)
  {
    $sql="select af.faulty_id,af.order_id,afi.product_id,afi.product_item_id,prdi.product_barcode,afi.faulty_remarks,prd.id,prd.product_name from order_faulty as af,order_faulty_item as afi,order_item as ordi, products as prd,products_item as prdi where ordi.product_id=prd.id and afi.product_item_id=prdi.id and ordi.order_id=af.order_id and af.faulty_id=afi.faulty_order_id and afi.product_id=prd.id and af.faulty_id='$faulty_id' and af.order_id='$order_id'";
    $query=$this->db->query($sql);
    return $query->result_array();
    /*
    $sql="select *,o.product_qty as order_qty,o.rent_cost as order_rent from order_item as o left join products as prd on o.product_id=prd.id where o.order_id=$order_id";
    $query=$this->db->query($sql);
    return $query->result_array();
    */
  }
  public function Faulty_Order_Driver_Allocate_Mdl($order_id,$faulty_id,$faulty_order_data)
  {
    $this->db->where('faulty_id', $faulty_id);
    $this->db->where('order_id', $order_id);
    $this->db->update('order_faulty', $faulty_order_data);
  }

  // invoice order create by j
  public function InvoiceOrder($order_id)
  {
    $this->db->where('order_id',$order_id);
    $query=$this->db->get("invoice");
    return $query->result_array();
  }
  public function ViewInvoice($inv_id)
    {
      $order_sql="select i.*,
       concat(o.p_firstname,' ',o.p_lastname) as name,
       o.p_contactno,
       h.hospital_name,w.hospital_ward_name 
       from invoice as i 
     join orders as o on i.order_id=o.id 
     join hospital_tbl as h on o.hospital_id=h.id 
       join hospital_ward_tbl as w on o.ward_id=w.id
    where i.id='$inv_id' ";
      $query  = $this->db->query($order_sql);
        $result = $query->result_array();
        foreach ($result  as $key => $value) 
        {  
          $order_id=$value['id'];
            $order_item_sql="select it.*,p.product_name from invoice_items as it join products as p on p.id=it.product_id where invoice_id='$inv_id'";
          $query  = $this->db->query($order_item_sql);
            $result[$key]['invoice_item'] = $query->result_array();

        }  

        return $result;
    }
  //-------START ORDER FAULTY--------------------------------------------------------------------------------------------
  public function get_order_By_Product_Name_Mdl($order_id,$order_product)
  {
    if(!$order_product=="")
    { 
      $sql = "select concat(prd.product_name,' [',prdi.product_barcode,']') as  product_info,prd.product_name,prdi.product_id,prdi.product_barcode,prdi.warehouse_id,prdi.id as product_item_id FROM products as prd, products_item as prdi where prd.id=prdi.product_id and prdi.product_item_status='OnRent' and prd.status=1 and  CONCAT(prd.product_name, ' ', prdi.product_barcode) LIKE '%$order_product%'";

      $query  = $this->db->query($sql);
      $data   = $query->result();
      return $query->result_array();
    }
  }
  public function Product_Table_Data_Mdl($order_id,$product_name,$product_barcode)
  {
    $this->db->select('product_item_id');
    $this->db->where('order_id', $order_id);
    $this->db->from('order_item');
    $query = $this->db->get();
    $faulty_item_id_json=$query->result_array();

    $ary_tmp_faulty=array();
    foreach ($faulty_item_id_json as $value_json) 
    {
      foreach ($value_json as $kl => $ps) 
      {
        $ary_tmp_faulty[]=json_decode($ps);
      }
    }

    foreach ($ary_tmp_faulty as $value) 
    {
      foreach ($value as $kl1 => $ps1) 
      {
        $sql = "select prd.product_name,prdi.product_id,prdi.product_barcode,prdi.warehouse_id,prdi.id as product_item_id FROM products as prd, products_item as prdi where prdi.id='$ps1' and prd.id=prdi.product_id and prdi.product_item_status='OnRent' and prd.status=1 and prdi.product_barcode='$product_barcode' and prd.product_name='$product_name'";
        $query  = $this->db->query($sql);

        if(!empty($query->result()))
        {
          return $query->result_array();  
        } 
      }
    }
  }
  public function Faulty_Product_Update_Mdl($order_id,$faulty_id,$pid_final_ary,$pii_final_ary,$prd_remark_ary,$del_pid_ary,$del_pii_ary)
  {
    $this->db->trans_start();

    $this->db->where('faulty_order_id',$faulty_id);
    $this->db->delete('order_faulty_item');
    
    foreach($pii_final_ary as $index => $PIA ) 
    {
      $order_item_faluty_tbl = array(
          'merchant_id'         => 1,
          'faulty_order_id'     => $faulty_id,
          'product_id'          => $pid_final_ary[$index],
          'product_item_id'     => $PIA,
          'faulty_remarks'      => $prd_remark_ary[$index],
          'product_item_status' => 'Faulty');
      
      $this->db->insert('order_faulty_item',$order_item_faluty_tbl);

      //$this->db->set('product_item_status','Faulty');
      //$this->db->where('id',$PIA);
      //$this->db->update('products_item');
    }
    
    //---Start---Set New Added Array Items------------------
    foreach($pid_final_ary as $index => $PID ) 
    {
      $this->db->select('product_item_id');
      $this->db->where('order_id', $order_id);
      $this->db->where('product_id', $PID);
      $this->db->from('order_item');
      $query_active = $this->db->get();
      $prd_item_id_json=$query_active->result_array();

      $ary_tmp_active=array();
      foreach ($prd_item_id_json as $value_active) 
      {
        foreach ($value_active as $kl => $ps) 
        {
          $ary_tmp_active=json_decode($ps);
        }
      }
      
      $this->db->select('faulty_product_item_id');
      $this->db->where('order_id', $order_id);
      $this->db->where('product_id', $PID);
      $this->db->from('order_item');
      $query_1 = $this->db->get();
      $prd_faulty_item_id_json=$query_1->result_array();

      $ary_tmp_faulty=array();
      foreach ($prd_faulty_item_id_json as $value_faulty) 
      {
        foreach ($value_faulty as $kl => $ps) 
        {
          $ary_tmp_faulty=json_decode($ps);
        }
      }

      //---Start----remove from active array/push in faulty array----------------
      if (in_array($pii_final_ary[$index], $ary_tmp_active)) 
      {
        $ary_tmp_faulty[]=$pii_final_ary[$index];

        $val_ary=array();
        $val_ary[]=$pii_final_ary[$index];
        $ary_active=array_diff($ary_tmp_active,$val_ary);

        $io_active=array();
        foreach ($ary_active as $key => $value_active) 
        {
          $io_active[]=$value_active;
        }
        $get_Active_array=array();
        $get_Active_array=json_encode($io_active);
        
        $io_faulty=array();
        foreach ($ary_tmp_faulty as $key => $value_faulty) 
        {
          $io_faulty[]=$value_faulty;
        }
        $get_Faulty_array=array();
        $get_Faulty_array=json_encode($io_faulty);

        $this->db->set('product_item_id',$get_Active_array);
        $this->db->set('faulty_product_item_id',$get_Faulty_array);
        $this->db->where('order_id',$order_id);
        $this->db->where('product_id',$PID);
        $this->db->update('order_item');
      }
      //---End----remove from active array/push in faulty array-------------------
    }
    //---End---Set New Added Array Items------------------


    //---Start---Set Deleted Array Items----Order_Items Table--------------
    foreach($del_pid_ary as $index => $DPID ) 
    {
      //-------product item table status update---------
      //$this->db->set('product_item_status','OnRent');
      //$this->db->where('id',$del_pii_ary[$index]);
      //$this->db->update('products_item');
      //-------product item table status update---------

      $this->db->select('product_item_id');
      $this->db->where('order_id', $order_id);
      $this->db->where('product_id', $DPID);
      $this->db->from('order_item');
      $query_active1 = $this->db->get();
      $prd_item_id_json1=$query_active1->result_array();

      $ary_tmp_active1=array();
      foreach ($prd_item_id_json1 as $value_active1) 
      {
        foreach ($value_active1 as $kl => $ps1) 
        {
          $ary_tmp_active1=json_decode($ps1);
        }
      }
      
      $this->db->select('faulty_product_item_id');
      $this->db->where('order_id', $order_id);
      $this->db->where('product_id', $DPID);
      $this->db->from('order_item');
      $query_12 = $this->db->get();
      $prd_faulty_item_id_json1=$query_12->result_array();

      $ary_tmp_faulty1=array();
      foreach ($prd_faulty_item_id_json1 as $value_faulty2) 
      {
        foreach ($value_faulty2 as $kl2 => $ps2) 
        {
          $ary_tmp_faulty1=json_decode($ps2);
        }
      }

      if (in_array($del_pii_ary[$index], $ary_tmp_faulty1)) 
      {
        $ary_tmp_active1[]=$del_pii_ary[$index];

        $val_ary1=array();
        $val_ary1[]=$del_pii_ary[$index];
        $ary_flty=array_diff($ary_tmp_faulty1,$val_ary1);

        $io_active1=array();
        foreach ($ary_tmp_active1 as $key2 => $value_active3) 
        {
          $io_active1[]=$value_active3;
        }
        $get_Active_array1=array();
        $get_Active_array1=json_encode($io_active1);
        
        $io_faulty1=array();
        foreach ($ary_flty as $key4 => $value_faulty4) 
        {
          $io_faulty1[]=$value_faulty4;
        }
        $get_Faulty_array1=array();
        $get_Faulty_array1=json_encode($io_faulty1);

        $this->db->set('product_item_id',$get_Active_array1);
        $this->db->set('faulty_product_item_id',$get_Faulty_array1);
        $this->db->where('order_id',$order_id);
        $this->db->where('product_id',$DPID);
        $this->db->update('order_item');
      }
    }
    //---End---Set Deleted Array Items----Order_Items Table--------------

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
  public function Faulty_Product_Delete_Mdl($order_id,$faulty_id)
  {
    $sql="select ordf.faulty_id,ordf.order_id,ordfi.product_id,ordfi.product_item_id from order_faulty as ordf, order_faulty_item as ordfi where ordf.faulty_id=ordfi.faulty_order_id and ordf.faulty_status='Faulty' and ordf.faulty_id='$faulty_id' and ordf.order_id='$order_id'";
    $query=$this->db->query($sql);
    $faulty_data=$query->result_array();

    foreach ($faulty_data as $FD) 
    {
      $this->db->where('faulty_order_id',$FD['faulty_id']);
      $this->db->delete('order_faulty_item');

      $this->db->where('faulty_id',$FD['faulty_id']);
      $this->db->where('order_id',$FD['order_id']);
      $this->db->delete('order_faulty');   

      $this->db->set('faulty_status',0);
      $this->db->where('id',$FD['order_id']);
      $this->db->where('order_status','OnRent');
      $this->db->where('faulty_status',1);
      $this->db->update('orders');

      //---Start--Order_item Json-------------------
      $this->db->select('product_item_id');
      $this->db->where('order_id',$FD['order_id']);
      $this->db->where('product_id',$FD['product_id']);
      $this->db->from('order_item');
      $query_active = $this->db->get();
      $prd_item_id_json=$query_active->result_array();

      $ary_tmp_active=array();
      foreach ($prd_item_id_json as $value_active) 
      {
        foreach ($value_active as $kl => $ps) 
        {
          $ary_tmp_active=json_decode($ps);
        }
      }
      //--Start----insert in active json------------------
      $ary_tmp_active[]=$FD['product_item_id'];
      $io_active=array();
      foreach ($ary_tmp_active as $key_act => $value_active) 
      {
        $io_active[]=$value_active;
      }
      $get_Active_Ary=array();
      $get_Active_Ary=json_encode($io_active);
      //--End----insert in active json------------------

      $this->db->select('faulty_product_item_id');
      $this->db->where('order_id',$FD['order_id']);
      $this->db->where('product_id',$FD['product_id']);
      $this->db->from('order_item');
      $query_1 = $this->db->get();
      $prd_faulty_item_id_json=$query_1->result_array();

      $ary_tmp_faulty=array();
      foreach ($prd_faulty_item_id_json as $value_faulty) 
      {
        foreach ($value_faulty as $kl => $ps) 
        {
          $ary_tmp_faulty=json_decode($ps);
        }
      }
      //--Start----delete from faulty json------------------
      $ary_pii[]=$FD['product_item_id'];

      $ary_flt=array();
      $ary_flt=array_diff($ary_tmp_faulty,$ary_pii);
      
      $io_faulty=array();
      foreach ($ary_flt as $key_act => $value_faulty) 
      {
        $io_faulty[]=$value_faulty;
      }
      $get_Faulty_Ary=array();
      $get_Faulty_Ary=json_encode($io_faulty);
      //--End----delete from faulty json------------------

      $this->db->set('product_item_id',$get_Active_Ary);
      $this->db->set('faulty_product_item_id',$get_Faulty_Ary);
      $this->db->where('order_id',$FD['order_id']);
      $this->db->where('product_id',$FD['product_id']);
      $this->db->update('order_item');
      
      //---End--Order_item Json-------------------
    }
  }
   public function get_order_notification_field($order_id)
  {
    $query=$this->db->query(
      "select o.id,o.hospital_id,o.ward_id,o.order_created_user_id,h.id as hid,h.hospital_name,hwt.id as hwt_id,hwt.hospital_ward_name from orders as o join hospital_tbl as h on o.hospital_id=h.id join hospital_ward_tbl as hwt on o.ward_id=hwt.id where o.id=".$order_id);
    return $query->result_array();
  }
  public function get_driver_notification_field($driver_id)
  {
    $query=$this->db->query( 
      "select d.id,d.photo as driver_image,concat(d.driver_first_name,' ',d.driver_last_name) as driver_name from driver_tbl as d where d.id=".$driver_id);
    return $query->result_array();
  }
  public function Fetch_Order($order_id)
  {
      $this->db->select('hospital_id,ward_id');
      $this->db->where('id', $order_id);
     
      $this->db->from('orders');
      $query = $this->db->get();
      $result =$query->result_array();
      return $result;
  }
  public function hospital_address($order_id)
  {
    $sql="select h.address,o.order_status from orders as o join  hospital_tbl as h on o.hospital_id=h.id where o.id='$order_id'";
    $query=$this->db->query($sql);
    $result=$query->result_array();
    return $result;
  }
  public function driver_location($order_id)
  {
    $sql="select o.id as order_id,h.address,h.hospital_name,o.order_status,d.id as driver_id,concat(d.driver_first_name,' ', d.driver_last_name) as name,d.address as d_address from orders as o join  hospital_tbl as h on o.hospital_id=h.id join  driver_tbl as d on o.driver_id=d.id where o.id='$order_id'";
    $query=$this->db->query($sql);
    $result=$query->result_array();
    return $result;
  }

  public function get_prd_avail_barcode($get_PII)
  {
    $ary_tmp_avail_2=array();
    
    foreach ($get_PII as $kl) 
    {
      $sql = "select id,product_barcode FROM products_item where id='$kl'";
      $query  = $this->db->query($sql);

      if(!empty($query->result()))
      {
        $ary_tmp_avail_2[]=$query->result_array();  
      } 
    }
    
    $final_ary=array();
    foreach ($ary_tmp_avail_2 as $value) 
    {
      foreach ($value as $kl1 => $ps1) 
      {
        $final_ary[]=$ps1;  
      }
    }
    return $final_ary;  
  }
}
   