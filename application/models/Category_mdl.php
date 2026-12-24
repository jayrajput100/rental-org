<?php
class Category_mdl extends CI_Model
{
	function __construct() 
	{
		parent::__construct();
	}
	public function Primary_Category_Add_Mdl($data)
	{
	  $this->db->insert('primary_category', $data);
	}
	public function Select_P_Category_Name($p_cat_name)
	{
		$this->db->where("cat_name",$p_cat_name);
		$query=$this->db->get("primary_category");
		return $query -> result_array();
	}
	public function Select_P_Category_Name_Update($p_cat_id,$p_cat_name)
	{
   	$this->db->where("cat_id!=", $p_cat_id);
		$this->db->where("cat_name",$p_cat_name);
		$query=$this->db->get("primary_category");
		return $query -> result_array();
	}
	public function Select_S_Category_Name($s_cat_name)
	{
		$this->db->where("scat_name",$s_cat_name);
		$query=$this->db->get("secondary_category");
		return $query -> result_array();
	}
	public function Select_S_Category_Name_Update($s_cat_id,$s_cat_name)
	{
   	$this->db->where("scat_id!=", $s_cat_id);
		$this->db->where("scat_name",$s_cat_name);
		$query=$this->db->get("secondary_category");
		return $query -> result_array();
	}
	public function display_category()
	{
		$this->db->order_by("cat_id","DESC");
		$query=$this->db->get("primary_category");
		return $query->result_array();
	}

	//Select All Secondary Category
	public function product_category()
	{
         
         $this->db->order_by("prd.id","DESC");
	     $query=$this->db->get("products as prd");
	     return $query->result_array();

	}

	//Select All Secondary Category
	public function discount_category()
	{
         
         $this->db->order_by("id","DESC");
	     $query=$this->db->get("hospital_discount_method_items as d");
	     return $query->result_array();

	}

	//Select Category name
	public function category_name($category_name)
	{
         $this->db->where("cat_name",$category_name);
	     $query=$this->db->get("primary_category");
	     return $query->result_array();

	}

	public function select_category_name($cat_id,$cat_name)
	{
		 $this->db->where("cat_id!=", $cat_id);
         $this->db->where("cat_name", $cat_name);
	     $query=$this->db->get("primary_category");
	     return $query->result_array();

	}

	public function Primary_Category_Update_Mdl($cat_id,$data)
	{
		$this->db->where('cat_id', $cat_id);
		$this->db->update('primary_category', $data);
	}

	//Update Status Primary Category
	public function pcategory_status($cat_id,$data)
	{
	 
	     $this->db->where('cat_id', $cat_id);
	     $this->db->update('primary_category', $data);

	}

	public function pcategory_delete($delete_id)
	{
		$this->db->where('cat_id', $delete_id);
		$this->db->delete('primary_category');
	}
    //End Primary Category
    //Start Secondary Category
    //Add Secondary Category
	public function Secondry_Category_Add_Mdl($data)
	{
		$this->db->insert('secondary_category', $data);
	}

	//Select Secondary Category name
	public function secondary_category_name($category_name)
	{

         $this->db->where("scat_name",$category_name);
	     $query=$this->db->get("secondary_category");
	     return $query->result_array();

	}

    //Select Secondary Category name
	public function s_category_name($cat_id,$cat_name)
	{
		 $this->db->where("scat_id!=", $cat_id);
         $this->db->where("scat_name", $cat_name);
	     $query=$this->db->get("secondary_category");
	     return $query->result_array();

	}

    //Select Primary Category
    public function select_category()
	{
		 $this->db->where('status', "1"); 
	     $query=$this->db->get("primary_category");
	     return $query->result_array();

	}


    //Select All Secondary Category
	public function select_secondary()
	{
         
	  $sql = "select s.scat_id,s.scat_name,s.cat_id,s.remarks,s.status,p.cat_id,p.cat_name from secondary_category as s left join primary_category as p on p.cat_id=s.cat_id";
      $query  = $this->db->query($sql);
      return $query->result_array();

	}

	//display Products
    public function product_secondary_category()
    {

         $this->db->order_by("id","DESC");
	     $query=$this->db->get("products as prd");
	     return $query->result_array();
         
    }
    
    //Select All Secondary Category
	public function discount_secondary_category()
	{
         
         $this->db->order_by("id","DESC");
	     $query=$this->db->get("hospital_discount_method_items as d");
	     return $query->result_array();

	}

	//Update Secondary Category 
	public function Secondry_Category_Update_Mdl($cat_id,$secondary_data)
	{
		$this->db->where('scat_id', $cat_id);
	  $this->db->update('secondary_category', $secondary_data);
	}

    //Secondary category status update
    public function secondary_category_status($cat_id,$data)
    {

    	 $this->db->where('scat_id', $cat_id);
	     $this->db->update('secondary_category', $data);
    
    }

	public function secondary_category_delete($delete_id)
	{
		$this->db->where('scat_id', $delete_id);
		$this->db->delete('secondary_category');
	}
    //End Secondary Category
  public function Check_Secondary_Category_Mdl()
	{
		$sql = "select * from secondary_category";
    $query  = $this->db->query($sql);
    return $query->result_array();
	}
	public function Check_Products_Mdl()
	{
		$sql = "select * from products";
    $query  = $this->db->query($sql);
    return $query->result_array();
	}
	public function Check_Discount_Method_Mdl()
	{
		$sql = "select * from hospital_discount_method_items";
    $query  = $this->db->query($sql);
    return $query->result_array();
	}
	public function primary_category_name($id)
	{
		$this->db->where("cat_id",$id);
		$query=$this->db->get("primary_category");
		return $query -> result_array();
	}
	public function secondary_cat_name($id)
	{
		
	$sql = "select s.scat_id,s.cat_id,s.status,s.remarks,p.cat_name,s.scat_name from secondary_category as s left join primary_category as p on s.cat_id=p.cat_id where scat_id=$id";
    $query  = $this->db->query($sql);
    return $query->result_array();
	}
}
?>