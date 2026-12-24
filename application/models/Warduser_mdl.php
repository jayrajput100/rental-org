<?php
class Warduser_mdl extends CI_Model 
{
  function __construct()
  {
  	parent::__construct();
  }
  function all_admin_data()
  {
    $query  = $this->db->query("select * from admin");
    $a_query=$query->result_array();
    $all_admin_data_array=[]; 
     foreach ($a_query as $key => $admin_data) 
     {
      $all_admin_data_array[$key]['admin_id']=$admin_data["admin_id"];  
     }
     return $all_admin_data_array;
  }
  function Get_Ward_User_Record() 
	{
    $sql="select WUT.id,HT.id as HT_id,HWT.id as HWT_id,HT.hospital_name,WUT.hospital_id,HWT.hospital_ward_name,WUT.ward_id,WUT.firstname,WUT.lastname,WUT.address,WUT.dob,WUT.contact,WUT.email,WUT.password,WUT.remarks,WUT.status FROM ward_user_tbl as WUT LEFT JOIN hospital_ward_tbl as HWT ON WUT.ward_id=HWT.id LEFT JOIN hospital_tbl as HT ON WUT.hospital_id=HT.id order by WUT.id asc";
	
    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
	}
  public function Get_Hospital_Record()
  {
    $this->db->select('*');
    $this->db->from('hospital_tbl');
    $this->db->where('status', "1");
    $this->db->order_by("hospital_name", "asc");

    $query = $this -> db -> get();

    if($query -> num_rows() > 0)
    {
      $result = $query->result_array();
      return $result;
    }
    else
    {
      return false;
    }
  }
  public function Get_Hospital_Wards($hosp_id)
  {
    $sql = "select HWT.id,HWT.hospital_ward_name as ward_name,HWT.sort_name from hospital_ward_items HWI,hospital_ward_tbl HWT where HWI.ward_id=HWT.id and HWI.hospital_id=$hosp_id group by HWT.id";
    
    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }
  //Insert Into Ward_User_Tbl
  public function Insert_Ward_User_Mdl($data,$email_unique_main)
  {
    $this->db->insert('ward_user_tbl', $data);

    $insert_id = $this->db->insert_id();

    $email_array_data=array("email_id"    => $email_unique_main,
                            "table_id"    => $insert_id,
                            "table_name"  => 'ward_user_tbl');

    $this->db->insert('unique_emailid_data', $email_array_data);
  }
  //Status Update Ward_User_Tbl
  public function Status_Update_Ward_User_Mdl($id,$data)
  {
      $this->db->where('id', $id);
      $this->db->update('ward_user_tbl', $data);    
  }
  //Delete Ward_User_Tbl
  public function Delete_Ward_User_Mdl($delete_id)
  {
    $this->db->where('id', $delete_id);
    $this->db->delete('ward_user_tbl');  

    $this->db->where('table_id', $delete_id);
    $this->db->where('table_name','ward_user_tbl');
    $this->db->delete('unique_emailid_data');  
  }
  public function select_email_from($chk_email)
  {
    $this->db->where("email",$chk_email);
    $query=$this->db->get("ward_user_tbl");
    return $query -> result_array();
  }
  public function select_email_data($chk_email)
  {
    $this->db->where("email_id",$chk_email);
    $query=$this->db->get("unique_emailid_data");
    return $query -> result_array();
  }
  public function select_first_name_from($chk_first_name)
  {
       //
       $this->db->where("firstname",$chk_first_name);
       $query=$this->db->get("ward_user_tbl");
       return $query -> result_array();
  }
  function Get_Ward_User_Record_Update($id) 
  {
      $sql = "select *,wst.id,wst.firstname,wst.lastname,wst.contact,wst.dob,wst.address,wst.remarks,ht.hospital_name,hwt.hospital_ward_name,wst.hospital_id,wst.ward_id,wst.email,wst.status,wst.date_created,ht.sort_name as htsort_name,hwt.sort_name as hwtsort_name FROM ward_user_tbl as wst left join hospital_tbl as ht on wst.hospital_id=ht.id left join hospital_ward_tbl as hwt on wst.ward_id=hwt.id WHERE wst.id='$id' order by wst.id ASC";

      $query  = $this->db->query($sql);
      $data   = $query->result();
      $result = $query->result_array();
      return $result;
  }
  public function Get_Hospital_Record_Update()
  {
      $this->db->select('*');
      $this->db->from('hospital_tbl');
      $this->db->where('status', "1");
      $this->db->order_by("hospital_name", "asc");

      $query = $this -> db -> get();

      if($query -> num_rows() > 0)
      {
          $result = $query->result_array();
          return $result;
      }
      else
      {
       return false;
      }
  }
 
  public function Get_Wards_Record_Update($hospital_id)
  {
   $sql = "select distinct(HWI.ward_id)as ward_id,HWT.id,HWT.hospital_ward_name as ward_name,HWT.sort_name as sort_name from hospital_ward_items HWI,hospital_ward_tbl HWT where HWI.ward_id=HWT.id and HWI.hospital_id=$hospital_id";
    
    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }
  public function Get_Hospital_Wards_Update($hosp_id)
  {
    $sql = "select distinct(HWI.ward_id)as ward_id,HWT.id,HWT.hospital_ward_name as ward_name,HWT.sort_name as sort_name from hospital_ward_items HWI,hospital_ward_tbl HWT where HWI.ward_id=HWT.id and HWI.hospital_id=$hosp_id";
    
    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }
  
  public function Update_Ward_User_Mdl($id,$array_Ward_User)
  {
    $this->db->where('id', $id);
    $this->db->update('ward_user_tbl', $array_Ward_User); 
  }
  public function select_email_from_Update($id,$chk_email)
  {
    //
    $this->db->where("id!=", $id);
    $this->db->where("email",$chk_email);
    $query=$this->db->get("ward_user_tbl");
    return $query -> result_array();
  }
  public function select_first_name_from_Update($id,$chk_first_name)
  {
    //
    $this->db->where("id!=", $id);
    $this->db->where("firstname",$chk_first_name);
    $query=$this->db->get("ward_user_tbl");
    return $query -> result_array();
  }
  function Get_Ward_User_Record_View($id) 
  {

      $sql = "select wst.id,wst.firstname,wst.lastname,wst.contact,wst.dob,wst.address,wst.remarks,ht.hospital_name,hwt.hospital_ward_name,wst.hospital_id,wst.ward_id,wst.email,wst.status,wst.date_created,ht.sort_name as htsort_name,hwt.sort_name as hwtsort_name FROM ward_user_tbl as wst left join hospital_tbl as ht on wst.hospital_id=ht.id left join hospital_ward_tbl as hwt on wst.ward_id=hwt.id WHERE wst.id='$id' order by wst.id ASC";

      $query  = $this->db->query($sql);
      $data   = $query->result();
      $result = $query->result_array();
      return $result;
  }
  public function Get_Hospital_Record_View()
  {
      $this->db->select('*');
      $this->db->from('hospital_tbl');
      $this->db->where('status', "1");
      $this->db->order_by("hospital_name", "asc");

      $query = $this -> db -> get();

      if($query -> num_rows() > 0)
      {
          $result = $query->result_array();
          return $result;
      }
      else
      {
       return false;
      }
  }
  public function Get_Wards_Record_View()
  {
      $this->db->select('*');
      $this->db->from('hospital_ward_tbl');
      $this->db->where('status', "1");
      $this->db->order_by("id", "asc");

      $query = $this -> db -> get();

      if($query -> num_rows() > 0)
      {
          $result = $query->result_array();
          return $result;
      }
      else
      {
       return false;
      }
  }
  public function Get_Hospital_Wards_View($hosp_id)
  {
      $sql = "select distinct(HWI.ward_id)as ward_id,HWT.hospital_ward_name as ward_name from hospital_ward_items HWI,hospital_ward_tbl HWT where HWI.ward_id=HWT.id and HWI.hospital_id=$hosp_id";
      
      $query  = $this->db->query($sql);
      $data   = $query->result();
      $result = $query->result_array();
      return $result;
  }
  public function Update_Ward_User_Mdl_View($id,$array_Ward_User)
  {
      $this->db->where('id', $id);
      $this->db->update('ward_user_tbl', $array_Ward_User); 
  }
  function Get_Ward_User_Record_Profile($id) 
  {
    $sql = "select * FROM ward_user_tbl WHERE id=$id order by id ASC";

    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }
    public function Get_Hospital_Record_Profile()
    {
        $this->db->select('*');
        $this->db->from('hospital_tbl');
        $this->db->where('status', "1");
        $this->db->order_by("hospital_name", "asc");

        $query = $this -> db -> get();

        if($query -> num_rows() > 0)
        {
            $result = $query->result_array();
            return $result;
        }
        else
        {
         return false;
        }
    }
    public function Get_Wards_Record_Profile()
    {
        $this->db->select('*');
        $this->db->from('hospital_ward_tbl');
        $this->db->where('status', "1");
        $this->db->order_by("id", "asc");

        $query = $this -> db -> get();

        if($query -> num_rows() > 0)
        {
            $result = $query->result_array();
            return $result;
        }
        else
        {
         return false;
        }
    }
    public function Get_Hospital_Wards_Profile($hosp_id)
    {
        $sql = "select distinct(HWI.ward_id)as ward_id,HWT.hospital_ward_name as ward_name from hospital_ward_items HWI,hospital_ward_tbl HWT where HWI.ward_id=HWT.id and HWI.hospital_id=$hosp_id";
        
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
    }
    
    public function Update_Ward_User_Profile_Mdl_Profile($id,$array_Ward_User)
    {
        $this->db->where('id', $id);
        $this->db->update('ward_user_tbl', $array_Ward_User); 
    }
    public function select_email_from_Profile($id,$chk_email)
    {
      //
      $this->db->where("id!=", $id);
      $this->db->where("email",$chk_email);
      $query=$this->db->get("ward_user_tbl");
      return $query -> result_array();
    }
    public function select_first_name_from_Profile($id,$chk_first_name)
    {
      //
      $this->db->where("id!=", $id);
      $this->db->where("firstname",$chk_first_name);
      $query=$this->db->get("ward_user_tbl");
      return $query -> result_array();
    }
    
    public function select_logger_data_Login($chk_name)
    {
      
      //$this->db->where("(firstname='$chk_name' OR email='$chk_name')");
      $this->db->where("email",$chk_name);
      $query=$this->db->get("ward_user_tbl");
      return $query -> result_array();
    }
    public function Insert_Ward_Log_Mdl_Login($data)
    {
      $this->db->insert('jbm_user_log_tbl', $data);
      //----------id------------
      $insert_id = $this->db->insert_id();
      return $insert_id;
      //----------id------------
    }
    public function Update_Ward_Log_Mdl_Login($id,$data)
    {
      $this->db->where('id', $id);
      $this->db->update('jbm_user_log_tbl', $data);    
    }

    //date format
  public function get_date_format()
  {
      $this->db->where('id', 1);
      $query=$this->db->get("option_tbl");
      return $query->result_array();
  }
  public function view_hospital_data()
  {
   $this->db->order_by("id","ASC");
   $query=$this->db->get("hospital_tbl");
   return $query->result_array();  
  }

  public function get_all_order($ward_id,$hospital_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_deliver_datetime,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,o.faulty_status,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name,dtbl.address from orders as o LEFT JOIN hospital_tbl as ht ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id left join driver_tbl as dtbl on o.driver_id=dtbl.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' order by o.id asc";
   

    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function driver_location($order_id)
  {
    $sql="select o.id as order_id,h.address,h.hospital_name,o.order_status,d.id as driver_id,concat(d.driver_first_name,' ', d.driver_last_name) as name,d.address as d_address from orders as o join hospital_tbl as h on o.hospital_id=h.id join driver_tbl as d on o.driver_id=d.id where o.id='$order_id'";
    $query=$this->db->query($sql);
    $result=$query->result_array();
    return $result;
  }
  public function get_all_order_By_Id($ward_id,$hospital_id,$id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_deliver_datetime,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,o.faulty_status,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name,dtbl.address from orders as o LEFT JOIN hospital_tbl as ht ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id left join driver_tbl as dtbl on o.driver_id=dtbl.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.id='$id' order by o.id asc";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_driver_data()
  {
    $this->db->where("status",1);
    $query=$this->db->get("driver_tbl");
    return $query->result_array();
  }
  public function warduser_insert_order($orders)
  {
    $this->db->insert('orders', $orders);
    $insert_id = $this->db->insert_id();
    return $insert_id;
  }
  public function warduser_insert_order_item($order_item_array)
  {
    $this->db->insert('order_item', $order_item_array); 
  }
  public function get_order_item($order_id)
  {
    $sql="select *,o.product_qty as order_qty,o.rent_cost as order_rent from order_item as o left join products as prd on o.product_id=prd.id where o.order_id=$order_id";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_main_order($order_id)
  {
    $sql="select ord.*,(CASE WHEN order_created_user_type='admin' THEN (select admin_name from admin where admin_id=ord.order_created_user_id) WHEN order_created_user_type='Ward' THEN (select concat(firstname,' ',lastname) as name from ward_user_tbl where id=ord.order_created_user_id) END) as user_type_name,IFNULL(concat(driv.driver_first_name,' ',driv.driver_last_name),'Not Available')as Driver_Name, IFNULL(concat(dri_pk.driver_first_name,' ',dri_pk.driver_last_name),'Not Available')as Driver_Name_Pickup from orders as ord LEFT JOIN driver_tbl as driv ON ord.driver_id=driv.id LEFT JOIN driver_tbl as dri_pk ON ord.pickup_driver_id=dri_pk.id where ord.id='$order_id'";
    
    $query=$this->db->query($sql);
    return $query->result_array();
   
  }
  //---Start-----Add Order Start Here inside Wards Login-----------------------------------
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
  
  
  public function get_order_By_Product_Name_Mdl($order_id)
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
    //return $ary_tmp_faulty;
    
    //----------------------------------------------------
    $ary_get_all=array();
    foreach ($ary_tmp_faulty as $val_son) 
    {
      foreach ($val_son as $ko => $kp) 
      {
        $ary_get_all[]=$kp;
      }
    }
    //return $ary_get_all;
    //----------------------------------------------------

    $key = 0;
    $my_str_a = '';
    foreach($ary_get_all as $value1) 
    {
      $key++;
      $dd = strval($value1);
      $my_str_a .= 'prdi.id='.$dd;
      if($key<sizeof($ary_get_all))
      {
        $my_str_a .=' or ';
      }
    } 

    if($my_str_a=="")
    {
      $my_str_a .= 'prdi.id=""';
    }

      $sql = "select concat(prd.product_name,' [',prdi.product_barcode,']') as  product_info,prd.product_name,prdi.product_id,prdi.product_barcode,prdi.warehouse_id,prdi.id as product_item_id FROM products as prd, products_item as prdi where prd.id=prdi.product_id and prdi.product_item_status='OnRent' and prd.status=1 and ($my_str_a)";

      $query  = $this->db->query($sql);
      $data   = $query->result();
      return $query->result_array();
    
  }
  public function warduse_add_Product_Name_Mdl()
  {
    $sql = "select id,product_name from products where status='1'";
    $query  = $this->db->query($sql);
    return $query->result_array(); 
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
    
    
    $this->db->where('product_name', $product_id);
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
      //return $query->result_array();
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
      if(!isset($p_id)=='')
      {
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

        $this->db->where("prd.status",1);
        $this->db->join('hospital_discount_method_items as HDMI','HDMI.sub_category_id=prd.subcategory_id'); 
        $this->db->where("(prd.id='$p_id' and HDMI.method_id='$hospital_discount_method' and HDMI.category_id='$P_Cat_id' and HDMI.sub_category_id='$S_Cat_id' and HDMI.product_id='0')");
        $S_Cat_Query=$this->db->get("products as prd");
        
        if($S_Cat_Query->num_rows() > 0)
        {
          return $S_Cat_Query->result_array();
        }
        else
        {
          $this->db->where("prd.status",1);
          $this->db->join('hospital_discount_method_items as HDMI','HDMI.category_id=prd.category_id'); 
          $this->db->where("(prd.id='$p_id' and HDMI.method_id='$hospital_discount_method' and HDMI.category_id='$P_Cat_id' and HDMI.sub_category_id='0' and HDMI.product_id='0')");
          $P_Cat_Query=$this->db->get("products as prd");

          if($P_Cat_Query->num_rows() > 0)
          {
            return $P_Cat_Query->result_array();
          }
          else
          {
            
            $this->db->where("status",1);
            $this->db->where('product_name', $product_id);
            $query=$this->db->get("products");
            return $query->result_array();
          }
        }
      }
    }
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
  //---End-----Add Order Start Here inside Wards Login-------------------------------------

  //---Start-----Update Order Start Here inside Wards Login-------------------------------------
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
  //---Update-----Update Order Start Here inside Wards Login-------------------------------------
  public function get_draft_user_order($delete_id,$delete_item)
  {
    $this->db->where('id', $delete_id);
    $this->db->update('orders', $delete_item);
  }
  public function get_publish_user_order($delete_id,$delete_item)
  {
    $this->db->where('id', $delete_id);
    $this->db->update('orders', $delete_item);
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
  public function get_order_product($order_product)
  {
    if(!$order_product=="")
    {
      $sql = "select product_name from products where product_name like '%$order_product%' order by product_name asc";
      $query  = $this->db->query($sql);
      return $query->result_array();
    }
  
  }
  public function get_pickup_request_detail_mdl($order_id)
  {
    $sql="select ord.id,ord.hospital_id,ord.ward_id,ht.hospital_name,hwt.hospital_ward_name from orders as ord left join hospital_tbl as ht on ord.hospital_id=ht.id left join hospital_ward_tbl as hwt on ord.ward_id=hwt.id where ord.id='$order_id'";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_pickup_order_request_mdl($order_id,$order_status)
  {
    $this->db->where('id', $order_id);
    $this->db->update('orders', $order_status);
  }
  public function get_warduser_pending_order_mdl($ward_id,$hospital_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,hwts.nums_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='Pending' order by o.id asc";

    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_warduser_onroute_order_mdl($ward_id,$hospital_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.order_deliver_accepted_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name,hwts.nums_name,dtbl.address from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id left join driver_tbl as dtbl on o.driver_id=dtbl.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='OnRoute' order by o.id asc";

    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_warduser_onrent_order_mdl($ward_id,$hospital_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.order_deliver_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,o.driver_agreement_pdf_file,o.faulty_status,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name,hwts.nums_name from orders as o LEFT JOIN hospital_tbl as ht ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id left join driver_tbl as dtbl on o.driver_id=dtbl.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='OnRent' order by o.id asc";

   
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_warduser_pickup_order_mdl($ward_id,$hospital_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.order_pickup_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.sort_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,hwts.nums_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where  o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='Pickup' order by o.id asc";

    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_warduser_onpickup_order_mdl($ward_id,$hospital_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.order_pickup_requested_datetime,o.order_pickup_accept_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name,dtbl.address,hwts.nums_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id left join driver_tbl as dtbl on o.driver_id=dtbl.id where  o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='OnPickup' order by o.id asc";

    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_warduser_draft_order_mdl($ward_id,$hospital_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.sort_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,hwts.nums_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='Draft' order by o.id asc";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_warduser_completed_order_mdl($ward_id,$hospital_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.order_deliver_datetime,o.order_pickup_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.driver_agreement_pdf_file,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_name,concat(dtbl_p.driver_first_name, ' ', dtbl_p.driver_last_name) as pickup_driver_name,hwts.nums_name  from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id left join driver_tbl as dtbl on o.driver_id=dtbl.id left join driver_tbl as dtbl_p on o.pickup_driver_id=dtbl_p.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='Completed' order by o.id asc";

    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_warduser_cancel_order_mdl($ward_id,$hospital_id)
  {
    $sql="select o.id,o.hospital_id,ht.hospital_name,o.ward_id,o.bed_id,o.order_created_datetime,o.p_firstname,o.p_lastname,o.order_status,o.p_contactno,o.order_requested_datetime,o.total_qty,o.total_amount,ht.id ht_id,ht.hospital_name,ht.status as ht_status,ht.address as ht_address,hwt.id as hwt_id,hwt.hospital_ward_name,hwt.status as hwt_status,hwts.id as hwts_id,hwts.bed_name from orders as o left join hospital_tbl as ht on o.hospital_id=ht.id left join hospital_ward_tbl as hwt on o.ward_id=hwt.id left join hospital_ward_items as hwts on o.bed_id=hwts.id where o.ward_id='$ward_id' and o.hospital_id='$hospital_id' and o.order_status='Cancel' order by o.id asc";

    $query=$this->db->query($sql);
    return $query->result_array();
  }
  
  
  public function get_warduser_faulty_order_mdl($ward_id,$hospital_id)
  {
    $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.p_contactno,o.order_status,o.order_created_datetime,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as total_qty from orders as o LEFT JOIN hospital_tbl as ht ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id LEFT JOIN order_faulty ordf ON o.id=ordf.order_id where o.order_status='OnRent' and o.faulty_status='1' and o.hospital_id='$hospital_id' and o.ward_id='$ward_id' and ordf.driver_id='0' and ordf.faulty_status='faulty' order by o.id asc";

    
    $query=$this->db->query($sql);
    return $query->result_array();
    //return $sql;
  }
  public function get_warduser_onfaulty_order_mdl($ward_id,$hospital_id)
  {
    $sql="select ordf.driver_id,ordf.faulty_id,o.id,o.hospital_id,o.ward_id,o.bed_id,o.p_contactno,o.order_status,o.order_created_datetime,o.order_deliver_datetime,o.order_requested_datetime,o.p_firstname,o.p_lastname,ht.hospital_name,ht.address as ht_address,hwt.hospital_ward_name,hwts.bed_name,(select count(id) from order_faulty_item as ordfi where ordfi.faulty_order_id=ordf.faulty_id) as total_qty from orders as o LEFT JOIN hospital_tbl as ht ON o.hospital_id=ht.id LEFT JOIN hospital_ward_tbl as hwt ON o.ward_id=hwt.id LEFT JOIN hospital_ward_items as hwts ON o.bed_id=hwts.id LEFT JOIN order_faulty as ordf ON o.id=ordf.order_id where o.order_status='OnRent' and o.faulty_status='1' and o.hospital_id='$hospital_id' and o.ward_id='$ward_id' and ordf.driver_id!='0' and ordf.faulty_status='faulty' order by o.id asc";
   
    $query=$this->db->query($sql);
    return $query->result_array();
    //return $sql;
  }
  
  
  public function Get_Barcode_By_Product_ID_Mdl($Order_Id,$Product_Id)
  {
    $sql="select product_item_id from order_item where order_id='$Order_Id' and product_id='$Product_Id'";
    $query=$this->db->query($sql);
    $order_item_row=$query->result_array();

    foreach ($order_item_row as $value) 
    {
      $p_item_id=json_decode($value['product_item_id']);
    }

    if($p_item_id!="")
    {
      foreach ($p_item_id as $key => $PII) 
      {
        $sql="select * from products_item where id='$PII' and product_id='$Product_Id'";
        $query=$this->db->query($sql);
        $Final_data[]=$query->result_array();
      }
      return $Final_data;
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
  public function Faulty_Product_Request_Mdl($order_id,$prd_id_ary,$prd_brcd_ary,$prd_remark_ary,$product_item_id,$user_id)
  {
    $this->db->trans_start();

    $this->db->set('faulty_status','1');
    $this->db->where('id',$order_id);
    $this->db->update('orders');

    $order_faluty_tbl = array(
          'order_id'              => $order_id,
          'total_faulty_qty'      => sizeof($prd_brcd_ary),
          'faulty_status'         => 'Faulty',
          'faulty_order_datetime' => Date('Y-m-d H:i:s'),
          'user_id'               => $_SESSION['Ward']['Ward_id'],
          'user_type'             => $_SESSION["current_user"],
          'merchant_id'           => 1,
          'ip_address'            => $this->input->ip_address());
    $this->db->insert('order_faulty',$order_faluty_tbl);
    $insert_id = $this->db->insert_id();


    foreach($prd_id_ary as $index => $PIA ) 
    {
      
      //--Start---Order_Item--Faulty Json Update------------------
      $this->db->select('id');
      $this->db->where('product_id', $PIA);
      $this->db->where('product_barcode',$prd_brcd_ary[$index]);
      $this->db->from('products_item');
      $query = $this->db->get();
      $item_id_row=$query->result_array();

      $ary_tmp_in=array();
      foreach ($item_id_row as $value_iir) 
      {
        foreach ($value_iir as $kb => $ks) 
        {
          $ary_tmp_in[]=$ks;
        }
      }
      //-----Start---Get Old Faulty Id-----------------------------------------------------
      $this->db->select('faulty_product_item_id');
      $this->db->where('order_id', $order_id);
      $this->db->where('product_id', $PIA);
      $this->db->from('order_item');
      $query4 = $this->db->get();
      $prd_faulty_item_id_json=$query4->result_array();

      $ary_tmp_faulty=array();
      foreach ($prd_faulty_item_id_json as $value_json) 
      {
        foreach ($value_json as $kl => $ps) 
        {
          $ary_tmp_faulty=json_decode($ps);
        }
      }

      foreach ($ary_tmp_in as $key1 => $value1) 
      {
        $ary_tmp_faulty[]=$value1;
      }

      $io_faulty=array();
      foreach ($ary_tmp_faulty as $key2 => $value2) 
      {
        $io_faulty[]=$value2;
      }
      
      $get_FPII=array();
      $get_FPII=json_encode($io_faulty);
      //-----End---Get Old Faulty Id-----------------------------------------------------

      $this->db->select('product_item_id');
      $this->db->where('order_id', $order_id);
      $this->db->where('product_id', $PIA);
      $this->db->from('order_item');
      $query3 = $this->db->get();
      $prd_item_id_json=$query3->result_array();

      $ary_tmp=array();
      foreach ($prd_item_id_json as $value_json) 
      {
        foreach ($value_json as $kl => $ps) 
        {
          $ary_tmp=json_decode($ps);
        }
      }

      $Get_Diff_Ary= array_diff($ary_tmp, $ary_tmp_in);

      $io=array();

      foreach ($Get_Diff_Ary as $key => $value) 
      {
        $io[]=$value;
      }

      $get_PII=array();
      $get_PII=json_encode($io);


      $data_faluty_product_json = array('product_item_id'  => $get_PII,
                                        'faulty_product_item_id'  => $get_FPII);
      $this->db->where('order_id', $order_id);
      $this->db->where('product_id', $PIA);
      $this->db->update('order_item',$data_faluty_product_json);
      //--End---Order_Item--Faulty Json Update------------------

      $this->db->select('id');
      $this->db->where('product_barcode',$prd_brcd_ary[$index]);
      $this->db->from('products_item');
      $query_pi = $this->db->get();
      $prd_item_id=$query_pi->result_array();

      $order_item_faluty_tbl = array(
          'merchant_id'         => 1,
          'faulty_order_id'     => $insert_id,
          'product_id'          => $PIA,
          'product_item_id'     => $prd_item_id[0]['id'],
          'faulty_remarks'      => $prd_remark_ary[$index],
          'product_item_status' => 'Faulty');
      $this->db->insert('order_faulty_item',$order_item_faluty_tbl);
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
  public function get_faulty_order_wardwise_mdl($order_id,$faulty_id)
  {
    $sql="select af.faulty_id,af.order_id,afi.product_id,afi.product_item_id,afi.faulty_remarks,prdi.product_barcode,afi.faulty_remarks,prd.id,prd.product_name from order_faulty as af,order_faulty_item as afi,order_item as ordi, products as prd,products_item as prdi where ordi.product_id=prd.id and afi.product_item_id=prdi.id and ordi.order_id=af.order_id and af.faulty_id=afi.faulty_order_id and afi.product_id=prd.id and af.faulty_id='$faulty_id' and af.order_id='$order_id'";
    
    
   
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_main_order_faulty_wardwise_mdl($order_id)
  {
    $sql="select ord.*,(CASE WHEN order_created_user_type='admin' THEN (select admin_name from admin where admin_id=ord.order_created_user_id) WHEN order_created_user_type='Ward' THEN (select concat(firstname,' ',lastname) as name from ward_user_tbl where id=ord.order_created_user_id) END) as user_type_name,concat(dvtbl.driver_first_name,' ',dvtbl.driver_last_name) as Driver_Name from orders as ord left join driver_tbl as dvtbl on ord.driver_id=dvtbl.id where ord.id='$order_id'";
    $query=$this->db->query($sql);
    return $query->result_array();
  
  }
  public function Faulty_Product_Update_Mdl($order_id,$faulty_id,$pid_final_ary,$pii_final_ary,$prd_remark_ary,$del_pid_ary,$del_pii_ary)
  {
    $this->db->trans_start();

    $this->db->set('faulty_order_modified_datetime',Date('Y-m-d H:i:s'));
    $this->db->where('faulty_id',$faulty_id);
    $this->db->where('order_id',$order_id);
    $this->db->update('order_faulty');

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
    $this->db->trans_start();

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
      if (!empty($io_faulty)) 
      {
        $get_Faulty_Ary=json_encode($io_faulty);
      }
      else
      {
        $get_Faulty_Ary="";
      }
      //--End----delete from faulty json------------------

      $this->db->set('product_item_id',$get_Active_Ary);
      $this->db->set('faulty_product_item_id',$get_Faulty_Ary);
      $this->db->where('order_id',$FD['order_id']);
      $this->db->where('product_id',$FD['product_id']);
      $this->db->update('order_item');
      //---End--Order_item Json-------------------

      //--Start----order faulty status update start here-----
      $this->db->select('faulty_product_item_id');
      $this->db->where('order_id',$FD['order_id']);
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
        $this->db->where('id',$FD['order_id']);
        $this->db->where('order_status','OnRent');
        $this->db->update('orders');
      } 
      else if($flt_status=="1")
      {
        $this->db->set('faulty_status',1);
        $this->db->where('id',$FD['order_id']);
        $this->db->where('order_status','OnRent');
        $this->db->update('orders');
      }
      //--End------order faulty status update start here-----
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
  public function get_ward_para_data($hospital_id)
  {
    $sql="select hwt.id,hwt.hospital_ward_name from hospital_ward_items as HWI, hospital_ward_tbl as hwt where HWI.ward_id=hwt.id and HWI.hospital_id='$hospital_id' group by hwt.hospital_ward_name order by hwt.hospital_ward_name asc";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_warduser_para_data($hospital_id)
  {
    $sql="select * from ward_user_tbl where hospital_id='$hospital_id'";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function onchange_ward_name_mdl($hospital_id,$ward_id)
  {
    $this->db->select('*');
    $this->db->from('ward_user_tbl');
    $this->db->where('hospital_id', $hospital_id); 
    $this->db->where('ward_id', $ward_id); 

    $query = $this -> db -> get();

    if($query -> num_rows() > 0)
    {
      $result = $query->result_array();
      return $result;
    }
    else
    {
      return false;
    }
  }
  public function onchange_ward_user_mdl($user_id)
  {
    $this->db->select('*');
    $this->db->from('ward_user_tbl');
    $this->db->where('id',$user_id); 
    $query = $this -> db -> get();

    if($query -> num_rows() > 0)
    {
      $prd_data=$query->result_array();
      
      //------------------------------------------
      $this->db->select('*');
      $this->db->from('hospital_ward_items');
      $this->db->where('hospital_id', $prd_data[0]['hospital_id']); 
      $this->db->where('ward_id', $prd_data[0]['ward_id']); 

      $query_1 = $this -> db -> get();

      if($query_1 -> num_rows() > 0)
      {
        $result_1 = $query_1->result_array();
        return $result_1;
      }
      else
      {
        return false;
      }
      //------------------------------------------
    }
    else
    {
      return false;
    }
  }
   public function order_transfer_request_mdl($order_id,$from_ward_id,$to_ward_id,$hospital_id,$from_bed_id,$to_bed_id,$to_user_id,$from_bed_name,$to_bed_name)
  {
    $order_transfer_req = array(
          'merchant_id'                   => 1,
          'old_order_id'                  => $order_id,
          'hospital_id'                   => $hospital_id,
          'from_ward_id'                  => $from_ward_id,
          'to_ward_id'                    => $to_ward_id,
          'from_bed_id'                   => $from_bed_id,
          'to_bed_id'                     => $to_bed_id,
          'to_user_id'                    => $to_user_id,
          'from_bed_name'                 => $from_bed_name,
          'to_bed_name'                   => $to_bed_name,
          'order_transfer_request_status' => 'Pending',
          'transfer_request_datetime'     => Date('Y-m-d H:i:s'),
          'user_id'                       => $_SESSION['Ward']['Ward_id'],
          'user_type'                     => $_SESSION["current_user"],
          'ip_address'                    => $this->input->ip_address());
      
    $this->db->insert('order_transfer_request_log',$order_transfer_req);
  }
  public function get_transfer_status_data()
  {
    $this->db->select('old_order_id');
    $this->db->from('order_transfer_request_log');
    $this->db->where('order_transfer_request_status','Pending');
    $query = $this -> db -> get();
    return $query->result_array();
  }
  
  //public function get_mytransfer_data()
  public function get_mytransfer_data($ward_para,$hospital_para,$id)
  {
    $sql="select otrl.id,otrl.old_order_id,otrl.hospital_id,otrl.from_ward_id,otrl.to_ward_id,otrl.user_id,otrl.to_user_id,ht.hospital_name,(hwt_1.hospital_ward_name) as from_ward_name,(hwt_2.hospital_ward_name) as to_ward_name,(hwi_from.bed_name) as from_bed_name,(hwi_to.bed_name) as to_bed_name,CONCAT(wut.firstname,' ', wut.lastname) as warduser_name,otrl.order_transfer_request_status,otrl.transfer_request_datetime,otrl.from_bed_id,otrl.to_bed_id from order_transfer_request_log as otrl left join hospital_tbl as ht on otrl.hospital_id=ht.id left join hospital_ward_tbl as hwt_1 on otrl.from_ward_id=hwt_1.id left join hospital_ward_tbl as hwt_2 on otrl.to_ward_id=hwt_2.id left join hospital_ward_items as hwi_from on hwi_from.id=otrl.from_bed_id left join hospital_ward_items as hwi_to on hwi_to.id=otrl.to_bed_id left join ward_user_tbl as wut on otrl.hospital_id=wut.hospital_id and otrl.to_ward_id=wut.ward_id and wut.id=otrl.to_user_id where otrl.hospital_id='$hospital_para' and otrl.to_ward_id='$ward_para' and otrl.to_user_id='$id' and otrl.order_transfer_request_status='Pending' order by otrl.old_order_id asc";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  
  public function get_transfer_request_data($order_id)
  {
    $sql="select otrl.id,otrl.old_order_id,otrl.hospital_id,otrl.from_ward_id,otrl.to_ward_id,otrl.user_id,otrl.to_user_id,otrl.remarks,ht.hospital_name,ht.sort_name,(hwt_1.hospital_ward_name) as from_ward_name,hwt_1.sort_name as hwt_sort_name,(hwt_2.hospital_ward_name) as to_ward_name,(hwi_from.bed_name) as from_bed_name,(hwi_to.bed_name) as to_bed_name,CONCAT(wut.firstname,' ', wut.lastname) as warduser_name,wut.dob,otrl.order_transfer_request_status,otrl.transfer_request_datetime,otrl.approve_request_datetime,otrl.from_bed_id,otrl.to_bed_id from order_transfer_request_log as otrl left join hospital_tbl as ht on otrl.hospital_id=ht.id left join hospital_ward_tbl as hwt_1 on otrl.from_ward_id=hwt_1.id left join hospital_ward_tbl as hwt_2 on otrl.to_ward_id=hwt_2.id left join hospital_ward_items as hwi_from on hwi_from.id=otrl.from_bed_id left join hospital_ward_items as hwi_to on hwi_to.id=otrl.to_bed_id left join ward_user_tbl as wut on otrl.hospital_id=wut.hospital_id and otrl.to_ward_id=wut.ward_id and wut.id=otrl.to_user_id where otrl.old_order_id='$order_id'";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  
  public function Order_Transfer_Accepted_Mdl($order_id,$hospital_id,$ward_id,$bed_id,$bed_name,$p_firstname,$p_lastname,$contact_number,$remarks,$order_person_name)
  {
    $this->db->trans_start();
    //-----Insert New Transfer Order---order table--------------
    $this->db->select('*');
    $this->db->where('id',$order_id);
    $this->db->where('order_status','OnRent');
    $this->db->where('faulty_status',0);
    $this->db->from('orders');
    $query = $this->db->get();
    $order_item_row=$query->result_array();
    
    foreach ($order_item_row as $OIR) 
    {
      $orders_data=array("merchant_id"            => 1,
                        "hospital_id"             => $hospital_id,
                        "ward_id"                 => $ward_id,
                        "bed_id"                  => $bed_id,
                        "bed_name"                => $bed_name,
                        "p_firstname"             => $p_firstname,
                        "p_lastname"              => $p_lastname,
                        "p_contactno"             => $contact_number,
                        "total_qty"               => $OIR['total_qty'],
                        "total_amount"            => $OIR['total_amount'],
                        "order_status"            => 'OnRent',
                        "order_created_datetime"  => Date('Y-m-d H:i:s'),
                        "order_deliver_datetime"  => Date('Y-m-d H:i:s'),
                        "remarks"                 => $remarks,
                        'order_person_name'       => $order_person_name, 
                        "order_created_user_id"   => $_SESSION['Ward']['Ward_id'],
                        "order_created_user_type" => $_SESSION["current_user"],
                        "ip_address"              => $this->input->ip_address());
    }
    
    $this->db->insert('orders',$orders_data);
    $insert_order_id = $this->db->insert_id();
    //-----Insert New Transfer Order---order table--------------

    //---Start-----Insert Order_Item--------------
    $sql1="select ordi.order_id,ordi.product_id,ordi.product_qty,ordi.product_item_id,ordi.rent_cost from orders as ord, order_item as ordi where ord.id=ordi.order_id and ord.id='$order_id'";
    $query1=$this->db->query($sql1);
    $order_sub_data= $query1->result_array();

    $ary_sub=array();
    foreach ($order_sub_data as $key => $OSD) 
    {
      $ary_sub[$key]['merchant_id']     = 1;
      $ary_sub[$key]['order_id']        = $insert_order_id;
      $ary_sub[$key]['product_id']      = $OSD['product_id'];
      $ary_sub[$key]['product_qty']     = $OSD['product_qty'];
      $ary_sub[$key]['product_item_id'] = $OSD['product_item_id'];
      $ary_sub[$key]['rent_cost']       = $OSD['rent_cost'];
      $ary_sub[$key]['date_created']    = Date('Y-m-d H:i:s');
      $ary_sub[$key]['user_id']         = $_SESSION['Ward']['Ward_id'];
      $ary_sub[$key]['ip_address']      = $this->input->ip_address();
    }
    $this->db->insert_batch('order_item',$ary_sub);
    //---End-----Insert Order_Item--------------

    //---Start Completed Transfered Order--------------------    
    $this->db->set('order_status','Completed');
    $this->db->set('order_pickup_datetime',Date('Y-m-d H:i:s'));
    $this->db->where('id',$order_id);
    $this->db->where('order_status','OnRent');
    $this->db->where('faulty_status',0);
    $this->db->update('orders');
    //---End Completed Transfered Order--------------------    

    //---Start Update order_transfer_request_log--------------------    
    $this->db->set('order_transfer_request_status','Approved');
    $this->db->set('approve_request_datetime',Date('Y-m-d H:i:s'));
    $this->db->set('new_oder_id',$insert_order_id);
    $this->db->where('old_order_id',$order_id);
    $this->db->where('hospital_id',$hospital_id);
    $this->db->where('to_ward_id',$ward_id);
    $this->db->where('order_transfer_request_status','Pending');
    $this->db->update('order_transfer_request_log');
    //---End Update order_transfer_request_log--------------------    

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) 
    {
      $this->db->trans_rollback();
    } 
    else 
    {
      $this->db->trans_commit();
    }
    return $insert_order_id;
  }
  public function get_myrequest_data_by_id($ward_para,$hospital_para,$id_login,$id_main)
  {
    $sql="select otrl.id,otrl.old_order_id,otrl.hospital_id,otrl.from_ward_id,otrl.to_ward_id,otrl.from_bed_id,otrl.to_bed_id,otrl.to_user_id,ht.hospital_name,(hwt_1.hospital_ward_name) as from_ward_name,(hwt_2.hospital_ward_name) as to_ward_name,(hwi_from.bed_name) as from_bed_name,(hwi_to.bed_name) as to_bed_name,CONCAT(wut.firstname,' ', wut.lastname) as warduser_name,otrl.order_transfer_request_status,otrl.transfer_request_datetime,otrl.from_bed_id,otrl.to_bed_id from order_transfer_request_log as otrl left join hospital_tbl as ht on otrl.hospital_id=ht.id left join hospital_ward_tbl as hwt_1 on otrl.from_ward_id=hwt_1.id left join hospital_ward_tbl as hwt_2 on otrl.to_ward_id=hwt_2.id left join hospital_ward_items as hwi_from on hwi_from.id=otrl.from_bed_id left join hospital_ward_items as hwi_to on hwi_to.id=otrl.to_bed_id left join ward_user_tbl as wut on otrl.hospital_id=wut.hospital_id and otrl.to_ward_id=wut.ward_id and wut.id=otrl.to_user_id where otrl.hospital_id='$hospital_para' and otrl.from_ward_id='$ward_para' and otrl.user_id='$id_login' and otrl.id='$id_main' order by otrl.old_order_id asc";
    
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_myrequest_data($ward_para,$hospital_para,$id)
  {
    $sql="select otrl.id,otrl.old_order_id,otrl.hospital_id,otrl.from_ward_id,otrl.to_ward_id,otrl.from_bed_id,otrl.to_bed_id,otrl.to_user_id,ht.hospital_name,(hwt_1.hospital_ward_name) as from_ward_name,(hwt_2.hospital_ward_name) as to_ward_name,(hwi_from.bed_name) as from_bed_name,(hwi_to.bed_name) as to_bed_name,CONCAT(wut.firstname,' ', wut.lastname) as warduser_name,otrl.order_transfer_request_status,otrl.transfer_request_datetime,otrl.from_bed_id,otrl.to_bed_id from order_transfer_request_log as otrl left join hospital_tbl as ht on otrl.hospital_id=ht.id left join hospital_ward_tbl as hwt_1 on otrl.from_ward_id=hwt_1.id left join hospital_ward_tbl as hwt_2 on otrl.to_ward_id=hwt_2.id left join hospital_ward_items as hwi_from on hwi_from.id=otrl.from_bed_id left join hospital_ward_items as hwi_to on hwi_to.id=otrl.to_bed_id left join ward_user_tbl as wut on otrl.hospital_id=wut.hospital_id and otrl.to_ward_id=wut.ward_id and wut.id=otrl.to_user_id where otrl.hospital_id='$hospital_para' and otrl.from_ward_id='$ward_para' and otrl.user_id='$id' order by otrl.old_order_id asc";
    
  
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function order_transfer_cancel_Mdl($order_id,$hospital_id,$from_ward_id,$to_ward_id)
  {
    $this->db->trans_start();

    $this->db->set('order_transfer_request_status','Cancel');
    $this->db->where('id',$order_id);
    $this->db->where('hospital_id',$hospital_id);
    $this->db->where('from_ward_id',$from_ward_id);
    $this->db->where('to_ward_id',$to_ward_id);
    $this->db->where('order_transfer_request_status','Pending');
    $this->db->update('order_transfer_request_log');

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
    public function order_transfer_edit_Mdl($record_id,$order_id,$hospital_id,$from_ward_id,$to_ward_id,$from_bed_id,$to_bed_id,$updated_ward_id,$updated_user_id,$updated_bed_id,$from_bed_name,$to_bed_name)
  {
    $this->db->trans_start();

    $this->db->set('to_ward_id',$updated_ward_id);
    $this->db->set('to_user_id',$updated_user_id);
    $this->db->set('to_bed_id',$updated_bed_id);
    $this->db->set('to_bed_name',$to_bed_name);

    $this->db->where('id',$record_id);
    $this->db->where('old_order_id',$order_id);
    $this->db->where('hospital_id',$hospital_id);

    $this->db->where('from_ward_id',$from_ward_id);
    $this->db->where('to_ward_id',$to_ward_id);

    $this->db->where('from_bed_id',$from_bed_id);
    $this->db->where('to_bed_id',$to_bed_id);

    $this->db->where('order_transfer_request_status','Pending');
    
    $this->db->update('order_transfer_request_log');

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
  public function order_transfer_Reject_Mdl($order_id,$hospital_id,$from_ward_id,$to_ward_id)
  {
    $this->db->trans_start();

    $this->db->set('order_transfer_request_status','Reject');
    $this->db->where('old_order_id',$order_id);
    $this->db->where('hospital_id',$hospital_id);
    $this->db->where('from_ward_id',$from_ward_id);
    $this->db->where('to_ward_id',$to_ward_id);
    $this->db->where('order_transfer_request_status','Pending');
    $this->db->update('order_transfer_request_log');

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
  public function Get_Transfer_Request_Status($order_id)
  {
    $sql="select * from order_transfer_request_log where old_order_id='$order_id' and order_transfer_request_status NOT IN ('Cancel','Reject')";
    $query=$this->db->query($sql);
    return $query->result_array();

   
  }
  public function Publish_Order_Mdl($order_id,$restore_item)
  {
    $this->db->where('id', $order_id);
    $this->db->update('orders', $restore_item);
  }
  public function Get_Ward_User_Validate()
  {
    $this->db->select('order_created_user_id');
    $this->db->from('orders');
    $this->db->where('order_created_user_type',"Ward");

    $query = $this -> db -> get();

    if($query -> num_rows() > 0)
    {
      $result = $query->result_array();
      return $result;
    }
    else
    {
      return false;
    }
  }
  public function get_order_delete($delete_id)
  {
    $this->db->trans_start();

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
  public function forgot_password_warduser_email($warduser_email)
  {
    $this->db->where("email",$warduser_email);
    $query=$this->db->get("ward_user_tbl");
    return $query -> result_array();
  } 
  public function warduser_email_send_password($search_warduser_email)
  {
    $warduser_email=$search_warduser_email[0]['email'];
    $this->db->where("email",$warduser_email);
    $query=$this->db->get("ward_user_tbl");
    $row=$query -> result_array();
     
    if ($query->num_rows()>0)
    {
      $passwordplain = "";
      $passwordplain  = rand(999999999,[REDACTED_PHONE]);
       
      $newpass['password'] = array("temp_warduser_password"  => @$this->encrypt->encode($passwordplain)); 
        
      $this->db->where('email', $warduser_email);
      $this->db->update('ward_user_tbl', $newpass['password']);

      $message='Dear '.$row[0]['firstname'].' '.$row[0]['lastname'].','. "\r\n";
      $message.='Thanks for contacting regarding to forgot password,<br> Your <b>Password</b> is <b>'.$passwordplain.'</b>'."\r\n";
      $message.='<br>Please Update your password.';
      $message.='<br>Thanks & Regards';
      //$message.='<br>Nextway Technologies';

      $subject="Nextway Technologies";
      $to=$row[0]['email'];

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
  public function update_temp_warduser_password($Get_id)
  {
    return $this->db->where('id',$Get_id) ->update('ward_user_tbl',array('temp_warduser_password' =>""));
  }
  public function update_warduser_password($Get_id,$encrypt_password)
  {
    return $this->db->where('id',$Get_id) ->update('ward_user_tbl',array('temp_warduser_password' =>"",'password'=>$encrypt_password));
  }

}
?>