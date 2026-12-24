<?php 
class Hospital_mdl extends CI_Model 
{
  function __construct()
  {
  	parent::__construct();
  }
  function Get_Hospital_Record() 
	{
    $sql="select HT.id,HT.hospital_name,
    HT.sort_name,HT.status,HCM.hospital_category_name,HU.hospital_admin_fname,HU.hospital_admin_lname,HU.hospital_admin_email,HU.hospital_admin_password,HU.hospital_admin_contact ,(select count(CAS.ward_id) from hospital_ward_items as CAS where HT.id=CAS.hospital_id)as ward_no,(SELECT count(id) FROM orders where hospital_id=HT.id and order_status='OnRent')as onrent_order,(SELECT count(id) FROM orders where hospital_id=HT.id  and order_status='Pending')as pending_order,(SELECT count(id) FROM orders where hospital_id=HT.id)as total_order from hospital_tbl as HT join hospitsal_user as HU on HT.id=HU.hospital_id join hospital_category_master as HCM on HT.hospital_category_id=HCM.id order by HT.id asc";

      $query  = $this->db->query($sql);
      $data   = $query->result();
      $result = $query->result_array();
      return $result;
	}

  public function Get_Hospital_Category_Record()
	{
		$this->db->select('*');
		$this->db->from('hospital_category_master');
		$this->db->where('status', "1");
		 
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
	//Get Ward Data
    public function Get_Ward_Record()
	{
		$this->db->select('*');
		$this->db->from('hospital_ward_tbl');
		$this->db->where('status', "1");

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
	//Add Hospital Detail
	public function Insert_Hospital_Mdl($data1)
	{
    
   	$this->db->insert('hospital_tbl', $data1);
   	//----------id------------
   	$insert_id = $this->db->insert_id();
  	return $insert_id;
  	//----------id------------
	}
	//Add Ward Items Detail
	public function Insert_Ward_Items_Mdl($data2)
	{
    
	  $this->db->insert_batch('hospital_ward_items', $data2);
	}
	//Add Admin Detail
	public function Insert_Hospital_Admin_Mdl($data3,$email_id_table_main)
	{
  	$this->db->insert('hospitsal_user', $data3);

    $insert_id = $this->db->insert_id();

    $email_array_data=array("email_id"    => $email_id_table_main,
                            "table_id"    => $insert_id,
                            "table_name"  => 'hospitsal_user');

    $this->db->insert('unique_emailid_data', $email_array_data);    
	}
	//Status Update Hospital Table
    public function Status_Update_Hospital_Tbl_Mdl($id,$data)
    {
      $this->db->where('id', $id);
      $this->db->update('hospital_tbl', $data);    
    }
    //Delete Hospital Table
    public function Delete_Hospital_Tbl_Mdl($id)
    {
      $this->db->trans_start();

      $this->db->where('hospital_id', $id);
      $this->db->delete('hospitsal_user');

      $this->db->where('table_id', $id);
      $this->db->where('table_name','hospitsal_user');
      $this->db->delete('unique_emailid_data');  
      
      $this->db->where('hospital_id', $id);
      $this->db->delete('hospital_ward_items');

      $this->db->where('id', $id);
      $this->db->delete('hospital_tbl');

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
    public function select_email_from($chk_email)
    {
      $this->db->where("hospital_admin_email",$chk_email);
      $query=$this->db->get("hospitsal_user");
      return $query -> result_array();
    }
    public function select_chk_email_main_table($chk_email)
    {
      $this->db->where("email_id",$chk_email);
      $query=$this->db->get("unique_emailid_data");
      return $query -> result_array();
    }

    public function select_name_from($chk_name)
    {
      $this->db->where("hospital_admin_fname",$chk_name);
      $query=$this->db->get("hospitsal_user");
      return $query -> result_array();
    }
    public function select_hospital_name_from($chk_name)
    {
      $this->db->where("hospital_name",$chk_name);
      $query=$this->db->get("hospital_tbl");
      return $query -> result_array();
    }
     public function select_hospital_code_from($code_name)
    {
      $this->db->where("sort_name",$code_name);
      $query=$this->db->get("hospital_tbl");
      return $query -> result_array();
    }
    public function select_hospital_name_for_update($hosp_id,$chk_first_name)
    {
      $this->db->where("id!=", $hosp_id);
      $this->db->where("hospital_name",$chk_first_name);
      $query=$this->db->get("hospital_tbl");
      return $query -> result_array();
    }
     public function select_hospital_code_for_update($hosp_id,$code_name)
    {
      $this->db->where("id!=", $hosp_id);
      $this->db->where("sort_name",$code_name);
      $query=$this->db->get("hospital_tbl");
      return $query -> result_array();
    }
    //---START --EDIT HOSPITAL HERE-----------
    function Get_Hospital_View_Record_ER($id) 
	{
		$sql = "select * from hospital_tbl WHERE id=$id order by id asc";
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
	}
    function Get_Hospital_View_Admin_ER($id) 
    {
        $sql = "select * FROM hospitsal_user WHERE hospital_id=$id order by id asc";
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
    }


    
    //Get Hospital Category Data
    public function Get_Hospital_Category_Record_ER()
    {
        $this->db->select('*');
        $this->db->from('hospital_category_master');
        $this->db->order_by("id", "asc");
        $this->db->where('status', "1");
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
    //Get Ward Data
    public function Get_Ward_Record_ER()
    {
        $this->db->select('*');
        $this->db->from('hospital_ward_tbl');
        $this->db->order_by("id", "asc");
        $this->db->where('status', "1");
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


    //get orders data
  public function Get_Order_Hospital()
  {
      $query=$this->db->get("orders");
      return $query->result_array();
  }

  //get hospital discount method
  public function get_hospital_category()
  {
      $query=$this->db->get("hospital_category_master");
      return $query->result_array();
  }

  //get hospital discount method
  public function get_ward_user()
  {
      $query=$this->db->get("ward_user_tbl");
      return $query->result_array();
  }

    //Get Ward Data
    public function Get_Ward_Items_Record_ER($id)
    {
        $sql = "select id,hospital_id,ward_id,bed_name from hospital_ward_items where hospital_id=$id order by id asc";
        $query  = $this->db->query($sql);
       
        $result = $query->result_array();
        return $result;
    }
    public function Get_All_Order_Data($id)
    {
      $sql = "select hospital_id,ward_id,bed_id from orders where hospital_id='$id'";
      $query  = $this->db->query($sql);
      $result = $query->result_array();
      return $result;
    }
    
 
    //Update Hospital Tbl Main
    public function Update_Hospital_Tbl_Mdl_ER($id,$data)
    {
        $this->db->where('id', $id);
        $this->db->update('hospital_tbl', $data);
    }
    //Update Hospital Ward Items
    public function Update_Ward_Items_Mdl_ER($id,$data)
    {
      $this->db->insert_batch('hospital_ward_items', $data);
    }
    public function Delete_Ward_Items_Mdl_ER($deleted_bed_id_list)
    {
      $this->db->trans_start();

      foreach ($deleted_bed_id_list as $keys => $value) 
      {
        $this->db->where('id', $value);
        $this->db->delete('hospital_ward_items');  
      }

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE) 
      {
        $this->db->trans_rollback();

        return false;
      } 
      else 
      {
        $this->db->trans_commit();

        return true;
      }
    }
    public function Update_Bed_Items_Name_Mdl_ER($updated_bed_id,$updated_bed_name)
    {
      $this->db->trans_start();

      foreach ($updated_bed_id as $keys => $id) 
      {

        $this->db->set('bed_name',$updated_bed_name[$keys]);
        $this->db->where('id', $id);
        $this->db->update('hospital_ward_items');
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
    //Update Hospital Admin
    public function Update_Hospital_Admin_Mdl_ER($id,$data,$email_id_main_table_data)
    {
        $this->db->where('hospital_id', $id);
        $this->db->update('hospitsal_user', $data); 

        $this->db->where("table_id=", $id);
        $this->db->where("table_name=",'hospitsal_user');
        $this->db->set("email_id",$email_id_main_table_data);
        $this->db->update("unique_emailid_data");
    }
    public function select_email_from_ER($id,$chk_email)
    {
      $this->db->where("id!=", $id);
      $this->db->where("hospital_admin_email",$chk_email);
      $query=$this->db->get("hospitsal_user");
      return $query -> result_array();
    }
    public function select_chk_email_id_main_data($id,$chk_email)
    {
      $this->db->where("table_id!=", $id);
      $this->db->where("email_id",$chk_email);
      $query=$this->db->get("unique_emailid_data");
      return $query -> result_array();
    }

    public function select_name_from_ER($id,$chk_name)
    {
      $this->db->where("id!=", $id);
      $this->db->where("hospital_admin_fname",$chk_name);
      $query=$this->db->get("hospitsal_user");
      return $query -> result_array();
    }
    //---END --EDIT HOSPITAL HERE-----------

    //------------START --HOSPITAL WARD HERE--------------------------------
  function Get_Ward_Record_HW() 
	{
		$this->db->select('*');
		$this->db->from('hospital_ward_tbl');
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
	public function Get_Ward_Record_By_Id($id)
  {
    $this->db->where("id=", $id);
    $query=$this->db->get("hospital_ward_tbl");
    return $query -> result_array();
  }
	//Add Hospital Ward
	public function Insert_Hospital_Ward_Mdl_HW($data)
	{
	   $this->db->insert('hospital_ward_tbl', $data);
	}
	
	//Update Hospital Ward
	public function Update_Hospital_Ward_Mdl_HW($id,$data)
	{
		$this->db->where('id', $id);
		$this->db->update('hospital_ward_tbl', $data); 
	}

	//Delete Hospital Ward
	public function Delete_Hospital_Ward_Mdl_HW($delete_id,$delete_item)
	{
		$this->db->where('id', $delete_id);
		$this->db->delete('hospital_ward_tbl');  
	}

	//Status Update Hospital Ward
	public function Status_Update_Hospital_Ward_Mdl_HW($id,$data)
	{
		$this->db->where('id', $id);
		$this->db->update('hospital_ward_tbl', $data);    
	}

	//select ward name
	public function select_ward_name_HW($a_ward_name)
	{
         $this->db->where("hospital_ward_name",$a_ward_name);
	     $query=$this->db->get("hospital_ward_tbl");
         return $query -> result_array();
	}

  //select ward code
  public function select_ward_code_HW($a_ward_code)
  {
      $this->db->where("sort_name",$a_ward_code);
      $query=$this->db->get("hospital_ward_tbl");
      return $query -> result_array();
  }

	//update ward name
	public function update_ward_name_HW($id,$u_ward_name)
	{
      $this->db->where("id!=", $id);
      $this->db->where("hospital_ward_name",$u_ward_name);
	  $query=$this->db->get("hospital_ward_tbl");
      return $query -> result_array();
	}

    //update ward name
  public function update_ward_code_HW($id,$u_ward_code)
  {
      $this->db->where("id!=", $id);
      $this->db->where("sort_name",$u_ward_code);
      $query=$this->db->get("hospital_ward_tbl");
      return $query -> result_array();
  }

	//hospital table record
	public function hospital_ward_record_HW()
	{
	  $query=$this->db->get("hospital_ward_items");
      return $query -> result_array();
	}
  public function order_ward_record_HW()
  {
    $query=$this->db->get("orders");
    return $query -> result_array();
  }

  

	//------------END --HOSPITAL WARD HERE--------------------------------
  //---------------START HOSPITAL VIEW ONLY PART HERE-------------------------------------------
  function Get_Hospital_View_Record_VR($id) 
  {
    $sql = "select id,hospital_category_id,hospital_name,sort_name,payment_terms,invoice_terms,address,remarks,status,ward_json,contact_json,date_created from hospital_tbl WHERE id=$id";
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
  }
    function Get_Hospital_View_Admin_VR($id) 
    {
        $sql = "select id,hospital_id,hospital_admin_fname,hospital_admin_lname,hospital_admin_contact,hospital_admin_email,hospital_admin_password FROM hospitsal_user WHERE hospital_id=$id";
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
    }
    
    //Get Hospital Category Data
    public function Get_Hospital_Category_Record_VR()
    {
        $this->db->select('*');
        $this->db->from('hospital_category_master');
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
    //Get Ward Data
    public function Get_Ward_Record_VR()
    {
        $this->db->select('*');
        $this->db->from('hospital_ward_tbl');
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
    //Get Ward Data
    public function Get_Ward_Items_Record_VR($id)
    {
        $sql = "select id,hospital_id,ward_id,bed_name from hospital_ward_items where hospital_id=$id order by id asc";
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
    }
  //---------------END HOSPITAL VIEW ONLY PART HERE-------------------------------------------
  //---------------START HOSPITAL CATEGORY PART HERE-------------------------------------------
  function Get_Category_Record_HCAT() 
  {
    $sql = "select distinct(HCM.ID) as id,HCM.hospital_category_name,HCM.status,HCM.remarks,HCM.hospital_discount_method_id,HDM.id AS HDM_ID,HDM.mehotd_name from hospital_category_master as HCM join hospital_discount_method as HDM ON HCM.hospital_discount_method_id = HDM.ID where HCM.hospital_discount_method_id=HDM.id order by HCM.id desc";

        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
  }
  function Get_Category_Record_By_Id($id) 
  {
    $sql = "select distinct(HCM.ID) as id,HCM.hospital_category_name,HCM.status,HCM.remarks,HCM.hospital_discount_method_id,HDM.id AS HDM_ID,HDM.mehotd_name from hospital_category_master as HCM join hospital_discount_method as HDM ON HCM.hospital_discount_method_id = HDM.ID where HCM.ID='$id' order by HCM.id desc";

        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
  }
  //Get Primary Category Data
    public function Get_Discount_Method_Record_HCAT()
  {
    $this->db->select('*');
    $this->db->from('hospital_discount_method');
    $this->db->where('status', "1");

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
  //Add Hospital Category
  public function Insert_Hospital_Category_Mdl_HCAT($data)
  {
     $this->db->insert('hospital_category_master', $data);
  }
  //Update Hospital Category
  public function Update_Hospital_Category_Mdl_HCAT($id,$data)
  {
    $this->db->where('id', $id);
    $this->db->update('hospital_category_master', $data); 
  }
  //Status Update Hospital Category
  public function Status_Update_Hospital_Category_Mdl_HCAT($id,$data)
  {
    $this->db->where('id', $id);
    $this->db->update('hospital_category_master', $data);    
  }
  //Delete Hospital Category
  public function Delete_Hospital_Category_Mdl_HCAT($delete_id)
  {
    $this->db->where('id', $delete_id);
    $this->db->delete('hospital_category_master');  
  }

  //select category
  public function select_category_name_HCAT($category_name)
  {
    $this->db->where("status",1);
    $this->db->where("hospital_category_name",$category_name);
    $query=$this->db->get("hospital_category_master");
    return $query -> result_array();
  }

  //update category
  public function update_category_name_HCAT($id,$category_name)
  {
     $this->db->where("id!=", $id);
         $this->db->where("hospital_category_name",$category_name);
       $query=$this->db->get("hospital_category_master");
         return $query -> result_array();
  }

  //hospital table record
  public function hospital_record_HCAT()
  {
    $query=$this->db->get("hospital_tbl");
    return $query -> result_array();
  }
  //---------------END HOSPITAL CATEGORYPART HERE-------------------------------------------

  //---START--------HOSPITAL DISCOUNT METHOD VIEW -------------------------------------------
  function Get_Discount_Method_Record_HDM1() 
  {
    $sql = "select distinct(HDM.ID) as id,HDM.mehotd_name,HDM.status,HDM.remarks,(select count(DMI.method_id) from hospital_discount_method_items as DMI where DMI.method_id=HDM.id) as num_record from hospital_discount_method as HDM join hospital_discount_method_items as HDMS ON HDM.id = HDMS.method_id where HDM.id=HDMS.method_id order by HDM.id asc";

    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }

  //Get Primary Category Data
    public function Get_Primary_Category_Record_HDM1()
  {
    $this->db->select('*');
    $this->db->from('primary_category');
    $this->db->where('status', "1");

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

  //Get Secondary Category Data
  public function Get_Secondary_Category_Record_HDM1($cat_id)
  {
    $this->db->select('*');
    $this->db->from('secondary_category');
    $this->db->where('cat_id', $cat_id); 
    $this->db->where('status', "1");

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

  //Get Products Data
  public function Get_Products_Record_HDM1($cat_id)
  {
    $this->db->select('*');
    $this->db->from('products');
    $this->db->where('subcategory_id', $cat_id); 
    $this->db->where('status', "1");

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
  //Add Discount Method & Items
  public function Insert_Discount_Method_HDM1($data)
  {
      $this->db->insert('hospital_discount_method', $data);
      $insert_id = $this->db->insert_id();
      return $insert_id;
  }

  //Add Discount Method & Items
  public function Insert_Discount_Method_Items_HDM1($data1)
  {
      $this->db->insert_batch('hospital_discount_method_items', $data1);
      $insert_id = $this->db->insert_id();
      return $insert_id;
  }

  //Delete Discount Method & Items
  public function Delete_Discount_Method_Mdl_HDM1($id)
  {
    $this->db->trans_start();
    
    $this->db->where('method_id', $id);
    $this->db->delete('hospital_discount_method_items');  

    $this->db->where('id', $id);
    $this->db->delete('hospital_discount_method');  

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
  //Status Update Discount Method & Items
  public function Status_Update_Hospital_Method_Mdl_HDM1($id,$data)
  {
    $this->db->where('id', $id);
    $this->db->update('hospital_discount_method', $data);    
  }
    //select product name
    public function select_method_name_HDM1($method_name)
    {
       $this->db->where("mehotd_name",$method_name);
       $query=$this->db->get("hospital_discount_method");
       return $query->result_array();
    }
    public function get_discount_item_record_HDM1()
    {
       $query=$this->db->get("hospital_discount_method_items");
       return $query->result_array(); 
    }

  //---END--------HOSPITAL DISCOUNT METHOD VIEW ---------------------------------------------
  //---START--------HOSPITAL DISCOUNT METHOD ADD VIEW -------------------------------------------
  
  function Get_Discount_Method_Record_HDM_ADD($id) 
  {
    $sql = "select distinct(HDM.ID) as id,HDM.mehotd_name,HDM.status,HDM.remarks,HDMS.category_id,HDMS.sub_category_id,HDMS.product_id,HDMS.discount_type,HDMS.discount_value from hospital_discount_method as HDM join hospital_discount_method_items as HDMS ON HDM.id = HDMS.method_id where HDM.id=HDMS.method_id and HDM.id=$id order by HDM.id asc";
    
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
  }
  //Get Primary Category Data
    public function Get_Primary_Category_Record_HDM_ADD()
  {
    $this->db->select('*');
    $this->db->from('primary_category');
    $this->db->where('status', "1");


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

  //Get Secondary Category Data
  public function Get_Secondary_Category_Record_HDM_ADD()
  {
    $this->db->select('*');
    $this->db->from('secondary_category');
        $this->db->where('status', "1");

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

  //Get Products Data
  public function Get_Products_Record_HDM_ADD()
  {
    $this->db->select('*');
    $this->db->from('products');
        $this->db->where('status', "1");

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
  //Add Discount Method & Items
  public function Insert_Discount_Method_HDM_ADD($data)
  {
      $this->db->insert('hospital_discount_method', $data);
      $insert_id = $this->db->insert_id();
      return $insert_id;
  }    
    
  //---END--------HOSPITAL DISCOUNT METHOD ADD VIEW -------------------------------------------

  //---START---HOSPITAL DISCOUNT METHOD UPDATE VIEW -------------------------------------------

  public function Get_Discount_Method_Record_HDM_UPDATE($id) 
  {

    $sql = "select distinct(HDM.ID) as id,HDM.mehotd_name,HDM.status,HDM.remarks,HDMS.category_id,HDMS.sub_category_id,HDMS.product_id,HDMS.discount_type,HDMS.discount_value from hospital_discount_method as HDM join hospital_discount_method_items as HDMS ON HDM.id = HDMS.method_id where HDM.id=HDMS.method_id and HDM.id=$id order by HDM.id asc";

    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }
  

  //Get Primary Category Data
    public function Get_Primary_Category_Record_HDM_UPDATE()
  {
    $this->db->select('*');
    $this->db->from('primary_category');
    $this->db->where('status', "1");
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

  //Get Secondary Category Data
  public function Get_Secondary_Category_Record_HDM_UPDATE()
  {
    $this->db->select('*');
    $this->db->from('secondary_category');
    $this->db->where('status', "1");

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

  //Get Products Data
  public function Get_Products_Record_HDM_UPDATE()
  {
    $this->db->select('*');
    $this->db->from('products');
        $this->db->where('status', "1");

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
  
  //Update Discount Method
  public function Update_Discount_Method_mdl_HDM_UPDATE($id,$data)
  {
    $this->db->where('id', $id);
    $this->db->update('hospital_discount_method', $data); 
  }
  //Update Discount Method Items
  public function Update_Discount_Method_Items_mdl_HDM_UPDATE($id,$data)
  {
    $this->db->where('method_id', $id);
        $this->db->delete('hospital_discount_method_items'); 
    $this->db->insert_batch('hospital_discount_method_items', $data);
  }

  //select product name
    public function update_method_name_HDM_UPDATE($id,$method_name)
    {
         $this->db->where('id!=', $id);
       $this->db->where("mehotd_name",$method_name);
       $query=$this->db->get("hospital_discount_method");
       return $query->result_array();
    }
    //Get Secondary Category Data
  public function Get_Secondary_Category_Record_OnChng_HDM_UPDATE($cat_id)
  {
    $this->db->select('*');
    $this->db->from('secondary_category');
    $this->db->where('cat_id', $cat_id); 
        $this->db->where('status', "1");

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

  //Get Products Data
  public function Get_Products_Record_OnChng_HDM_UPDATE($cat_id)
  {
    $this->db->select('*');
    $this->db->from('products');
    $this->db->where('subcategory_id', $cat_id); 
        $this->db->where('status', "1");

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

  //discount method item
  public function select_discount_item_HDM_UPDATE($id)
    {
       $this->db->where("method_id!=",$id);
       $query=$this->db->get("hospital_discount_method_items");
       return $query->result_array();
    }

    //discount method item
  public function get_method_type_HDM_UPDATE($discount_method_id,$discount_product_id)
    {
       $this->db->where("method_id",$discount_method_id);
       $this->db->where("product_id",$discount_product_id);
       $query=$this->db->get("hospital_discount_method_items");
       return $query->result_array();
    }

  //---END---HOSPITAL DISCOUNT METHOD UPDATE VIEW -------------------------------------------

//---start---hospitals login page-------------------------------------------

  public function select_logger_data_HAL($chk_name)
  {
    $sql = "select HU.id as admin_id,HT.id as hosp_id,HT.hospital_category_id,HU.hospital_admin_fname,HU.hospital_admin_email,HU.hospital_admin_password,HU.temp_hospital_admin_password,HT.status from hospitsal_user as HU, hospital_tbl HT where HT.id=HU.hospital_id and HU.hospital_admin_email='$chk_name'";
    
    $query  = $this->db->query($sql);
    $data   = $query->result();
    return $query->result_array();
  }

  public function Insert_Hospital_Log_Mdl_HAL($data)
  {
    $this->db->insert('jbm_user_log_tbl', $data);

    //----------id------------
    $insert_id = $this->db->insert_id();
    return $insert_id;
    //----------id------------
  } 
  public function Update_Hospital_Log_Mdl_HAL($id,$data)
  {
    $this->db->where('id', $id);
    $this->db->update('jbm_user_log_tbl', $data);    
  } 

//---end---hospitals login page-------------------------------------------

//---start---hospitals Profile page-------------------------------------------
function Get_Hospital_View_Record_LHU($id) 
  {
    $sql = "select id,hospital_category_id,hospital_name,address,remarks,status,ward_json,contact_json from hospital_tbl WHERE id=$id";
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
  }
    function Get_Hospital_View_Admin_LHU($id) 
    {
        $sql = "select id,hospital_id,hospital_admin_fname,hospital_admin_lname,hospital_admin_contact,hospital_admin_email,hospital_admin_password,hospital_attn_name,date_created FROM hospitsal_user WHERE hospital_id=$id";
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
    }
    
    //Get Hospital Category Data
    public function Get_Hospital_Category_Record_LHU()
    {
        $this->db->select('*');
        $this->db->from('hospital_category_master');
        //$this->db->where('status', "1");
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
    //Get Ward Data
    public function Get_Ward_Record_LHU()
    {
        $this->db->select('*');
        $this->db->from('hospital_ward_tbl');
        //$this->db->where('status', "1");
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
    //Get Ward Data
    public function Get_Ward_Items_Record_LHU($id)
    {
        $sql = "select id,hospital_id,ward_id,bed_name from hospital_ward_items where hospital_id=$id order by id asc";
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
    }
    //Update Hospital Tbl Main
    public function Update_Hospital_Tbl_Mdl_LHU($id,$data)
    {
        $this->db->where('id', $id);
        $this->db->update('hospital_tbl', $data); 
    }
    //Update Hospital Ward Items
    public function Update_Ward_Items_Mdl_LHU($id,$data)
    {
        $this->db->where('hospital_id', $id);
        $this->db->delete('hospital_ward_items'); 
        
        $this->db->insert_batch('hospital_ward_items', $data);
    }
    //Update Hospital Admin
    public function Update_Hospital_Admin_Mdl_LHU($Hospital_User_Id,$Hospital_Id,$array_Hospital_Admin)
    {
      $this->db->where('id',$Hospital_User_Id);
      $this->db->where('hospital_id',$Hospital_Id);
      $this->db->update('hospitsal_user',$array_Hospital_Admin); 
    }
    public function select_email_from_LHU($id,$chk_email)
    {
      $this->db->where("id!=", $id);
      $this->db->where("hospital_admin_email",$chk_email);
      $query=$this->db->get("hospitsal_user");
      return $query -> result_array();
    }
    public function select_name_from_LHU($id,$chk_name)
    {
      $this->db->where("id!=", $id);
      $this->db->where("hospital_admin_fname",$chk_name);
      $query=$this->db->get("hospitsal_user");
      return $query -> result_array();
    }  
//---end---hospitals Profile page-------------------------------------------


//---START---HOSPITAL MANAGE WARDS-------------------------------------------

function Get_Hospital_View_Record_LHMW($id) 
  {
    $sql = "select id,hospital_category_id,hospital_name,address,remarks,status,ward_json,contact_json from hospital_tbl WHERE id=$id";
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
  }
    function Get_Hospital_View_Admin_LHMW($id) 
    {
        $sql = "select id,hospital_id,hospital_admin_fname,hospital_admin_contact,hospital_admin_email,hospital_admin_password FROM hospitsal_user WHERE hospital_id=$id";
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
    }
    
    //Get Hospital Category Data
    public function Get_Hospital_Category_Record_LHMW()
    {
        $this->db->select('*');
        $this->db->from('hospital_category_master');
        //$this->db->where('status', "1");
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
    //Get Ward Data
    public function Get_Ward_Record_LHMW()
    {
        $this->db->select('*');
        $this->db->from('hospital_ward_tbl');
        //$this->db->where('status', "1");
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
    //Get Ward Data
    public function Get_Ward_Items_Record_LHMW($id)
    {
        $sql = "select id,hospital_id,ward_id,bed_name from hospital_ward_items where hospital_id=$id order by id asc";
        $query  = $this->db->query($sql);
        $data   = $query->result();
        $result = $query->result_array();
        return $result;
    }
    //Update Hospital Tbl Main
    public function Update_Hospital_Tbl_Mdl_LHMW($id,$data)
    {
        $this->db->where('id', $id);
        $this->db->update('hospital_tbl', $data); 
    }
    //Update Hospital Ward Items
    public function Update_Ward_Items_Mdl_LHMW($id,$data)
    {
        $this->db->where('hospital_id', $id);
        $this->db->delete('hospital_ward_items'); 
        
        $this->db->insert_batch('hospital_ward_items', $data);
    }
    //Update Hospital Admin
    public function Update_Hospital_Admin_Mdl_LHMW($id,$data)
    {
        $this->db->where('hospital_id', $id);
        $this->db->update('hospitsal_user', $data); 
    }
    public function select_email_from_LHMW($id,$chk_email)
    {
      $this->db->where("id!=", $id);
      $this->db->where("hospital_admin_email",$chk_email);
      $query=$this->db->get("hospitsal_user");
      return $query -> result_array();
    }
    public function select_name_from_LHMW($id,$chk_name)
    {
      $this->db->where("id!=", $id);
      $this->db->where("hospital_admin_fname",$chk_name);
      $query=$this->db->get("hospitsal_user");
      return $query -> result_array();
    }  
//---END---HOSPITAL MANAGE WARDS-------------------------------------------

//---START---HOSPITAL ADD USER-------------------------------------------

function Get_Hospital_Record_AU($id) 
  {
    $sql = "select HT.id,HT.hospital_name,HT.status,HCM.hospital_category_name,HU.hospital_admin_fname,HU.hospital_admin_email,HU.hospital_admin_contact ,(select count(CAS.ward_id) from hospital_ward_items as CAS where HT.id=CAS.hospital_id)as ward_no from hospital_tbl as HT join hospitsal_user as HU on HT.id=HU.hospital_id join hospital_category_master as HCM on HT.hospital_category_id=HCM.id and HT.id=$id order by HT.id asc";
    
    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }

  //Get Hospital Category Data
    public function Get_Hospital_Category_Record_AU()
  {
    $this->db->select('*');
    $this->db->from('hospital_category_master');
    $this->db->where('status', "1");
     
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
  //Get Ward Data
    public function Get_Ward_Record_AU()
  {
    $this->db->select('*');
    $this->db->from('hospital_ward_tbl');
    $this->db->where('status', "1");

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
  //Add Hospital Detail
  public function Insert_Hospital_Mdl_AU($data1)
  {
    $this->db->insert('hospital_tbl', $data1);
    //----------id------------
    $insert_id = $this->db->insert_id();
    return $insert_id;
    //----------id------------
  }
  //Add Ward Items Detail
  public function Insert_Ward_Items_Mdl_AU($data2)
  {
    $this->db->insert_batch('hospital_ward_items', $data2);
  }
  //Add Admin Detail
  public function Insert_Hospital_Admin_Mdl_AU($data3)
  {
    $this->db->insert('hospitsal_user', $data3);


  }
  //Status Update Hospital Table
    public function Status_Update_Hospital_Tbl_Mdl_AU($id,$data)
    {
      $this->db->where('id', $id);
      $this->db->update('hospital_tbl', $data);    
    }
    //Delete Hospital Table
    public function Delete_Hospital_Tbl_Mdl_AU($id,$data)
    {
      $this->db->where('id', $id);
      $this->db->update('hospital_tbl', $data);

      $this->db->where('hospital_id', $id);
      $this->db->update('hospitsal_user', $data);
    }
    public function select_email_from_AU($chk_email)
    {
      $this->db->where("hospital_admin_email",$chk_email);
      $query=$this->db->get("hospitsal_user");
      return $query -> result_array();
    }
    public function select_name_from_AU($chk_name)
    {
      $this->db->where("hospital_admin_fname",$chk_name);
      $query=$this->db->get("hospitsal_user");
      return $query -> result_array();
    }
//---END---HOSPITAL ADD USER-------------------------------------------
  function Get_Ward_User_Record() 
  {
    $sql = "select WUT.id,HT.id as HT_id,HWT.id as HWT_id,HT.hospital_name,WUT.hospital_id,HWT.hospital_ward_name,WUT.ward_id,WUT.firstname,WUT.lastname,WUT.address,WUT.dob,WUT.contact,WUT.email,WUT.password,WUT.remarks,WUT.status FROM ward_user_tbl WUT,hospital_ward_tbl HWT,hospital_tbl HT where WUT.hospital_id=HT.id and WUT.ward_id=HWT.id order by WUT.id asc";
    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }
  function Get_Ward_User_Record_Add($id) 
  {
    $sql = "select HWT.hospital_ward_name,HUT.ward_id,HUT.hospital_id FROM hospital_ward_tbl HWT, ward_user_tbl HUT WHERE HUT.ward_id=HWT.id and HUT.hospital_id=$id";

    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }
  public function Get_Hospital_Record_UserWise($id)
  {
    $this->db->select('*');
    $this->db->from('hospital_tbl');
    $this->db->where('status', "1");
    $this->db->where('id', "$id");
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
  public function get_date_format()
  {
      $this->db->where('id', 1);
      $query=$this->db->get("option_tbl");
      return $query->result_array();
  }
  public function Get_Hospital_Wards($hosp_id)
  {
      $sql = "select distinct(HWI.ward_id)as ward_id,HWT.hospital_ward_name as ward_name from hospital_ward_items HWI,hospital_ward_tbl HWT where hwi.ward_id=HWT.id and hwi.hospital_id=$hosp_id";
      
      $query  = $this->db->query($sql);
      $data   = $query->result();
      $result = $query->result_array();
      return $result;
  }
  
  public function Insert_Hospital_UserWise_Mdl($data)
  {
      $this->db->insert('ward_user_tbl', $data);
  }

  function Get_Ward_UserWise_Record($hosp_id) 
  {
    $sql = "select WUT.id,HT.id as HT_id,HWT.id as HWT_id,HT.hospital_name,WUT.hospital_id,HWT.hospital_ward_name,WUT.ward_id,WUT.firstname,WUT.lastname,WUT.address,WUT.dob,WUT.contact,WUT.email,WUT.password,WUT.remarks,WUT.status FROM ward_user_tbl WUT,hospital_ward_tbl HWT,hospital_tbl HT where WUT.hospital_id=HT.id and WUT.ward_id=HWT.id and WUT.hospital_id=$hosp_id order by WUT.id asc";
    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }
  public function select_email_from_UserWise($chk_email)
  {
       $this->db->where("email",$chk_email);
       $query=$this->db->get("ward_user_tbl");
       return $query -> result_array();
  }
  public function select_first_name_from_UserWise($chk_first_name)
  {
       $this->db->where("firstname",$chk_first_name);
       $query=$this->db->get("ward_user_tbl");
       return $query -> result_array();
  }

//--START ------ update hospital user start here---------------
  public function view_hospital_data()
  {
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
  public function get_order_item($order_id)
  {
    $sql="select *,o.product_qty as order_qty,o.rent_cost as order_rent from order_item as o left join products as prd on o.product_id=prd.id where o.order_id=$order_id";
    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_main_order($order_id)
  {
    $sql = "select ord.*,(CASE WHEN order_created_user_type='admin' THEN (select admin_name from admin where admin_id=ord.order_created_user_id) WHEN order_created_user_type='Ward' THEN (select concat(firstname,' ',lastname) as name from ward_user_tbl where id=ord.order_created_user_id) END) as user_type_name FROM orders as ord where id='$order_id' order by id desc";

    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }
  //--END ------ update hospital user start here---------------
  function Get_Ward_User_Record_Update($id) 
  {
    $sql = "select * FROM ward_user_tbl WHERE id=$id order by id ASC";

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
  public function Get_Wards_Record_Update()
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
  public function select_email_from_Update_Hospital_UserWise($id,$chk_email)
  {
    $this->db->where("id!=", $id);
    $this->db->where("email",$chk_email);
    $query=$this->db->get("ward_user_tbl");
    return $query -> result_array();
  }
  public function select_first_name_from_Update_Hospital_UserWise($id,$chk_first_name)
  {
    $this->db->where("id!=", $id);
    $this->db->where("firstname",$chk_first_name);
    $query=$this->db->get("ward_user_tbl");
    return $query -> result_array();
  }
  public function Update_Hospital_UserWise_Mdl($id,$array_Ward_User)
  {
      $this->db->where('id', $id);
      $this->db->update('ward_user_tbl', $array_Ward_User); 
  }
  public function Status_Update_Hospital_UserWise_Mdl($id,$data)
  {
      $this->db->where('id', $id);
      $this->db->update('ward_user_tbl', $data);    
  }
  public function Delete_Hospital_UserWise_Mdl($delete_id)
  {
    $this->db->where('id', $delete_id);
    $this->db->delete('ward_user_tbl');  
  }

  public function select_logger_data_Login_Hospital_UserWise($chk_name)
  {
    $this->db->where("email",$chk_name);
    $query=$this->db->get("ward_user_tbl");
    return $query -> result_array();
  }
  public function Insert_Ward_Log_Mdl_Login_Hospital_UserWise($data)
  {
    $this->db->insert('jbm_user_log_tbl', $data);
    //----------id------------
    $insert_id = $this->db->insert_id();
    return $insert_id;
    //----------id------------
  }
  public function Update_Xero_Response($id,$arr)
  {
     $this->db->where('id', $id);
     $this->db->update('hospital_tbl', $arr); 
  }
  public function gethospitalattnname($hospital_id)
  {
    $sql = "select hospital_attn_name FROM hospitsal_user WHERE hospital_id='$hospital_id' ";

    $query  = $this->db->query($sql);
    
    $result = $query->result_array();
    return $result[0]['hospital_attn_name'];
  } 
  public function get_ward_nums_name($hospital_id,$ward_id)
  {
    $sql = "select nums_name FROM hospital_ward_items WHERE hospital_id='$hospital_id' and ward_id='$ward_id' limit 1";

    $query  = $this->db->query($sql);
    
    $result = $query->result_array();
    return $result[0]['nums_name'];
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
   //order count values
  public function get_order_hospital_data_all_count($id)
  { 
    $this->db->where('hospital_id',$id);
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_hospital_pending_data($id)
  {
    $this->db->where('hospital_id',$id);
    $this->db->where('order_status',"Pending");
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_hospital_onroute_data($id)
  {
    $this->db->where('hospital_id',$id);
    $this->db->where('order_status',"OnRoute");
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_hospital_onrent_data($id)
  {
    $this->db->where('hospital_id',$id);
    $this->db->where('order_status',"OnRent");
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_hospital_fault_data($id)
  {
    $this->db->where('hospital_id',$id);
    $this->db->where('order_status',"Fault");
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_hospital_pickup_data($id)
  {
    $this->db->where('hospital_id',$id);
    $this->db->where('order_status',"Pickup");
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_hospital_cancel_data($id)
  {
    $this->db->where('hospital_id',$id);
    $this->db->where('order_status',"Cancel");
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_order_hospital_completed_data($id)
  {
    $this->db->where('hospital_id',$id);
    $this->db->where('order_status',"Completed");
    $query=$this->db->get("orders");
    return $query->num_rows();
  }
  public function get_all_order($hospital_id)
  {
    $sql="select o.*,hospital_tbl.hospital_name,hospital_tbl.address as ht_address,hospital_ward_tbl.hospital_ward_name,hospital_ward_items.bed_name,concat(dtbl.driver_first_name, ' ', dtbl.driver_last_name) as driver_first_name,dtbl.cab_number,dtbl.address from orders as o LEFT JOIN  hospital_tbl  ON o.hospital_id=hospital_tbl.id LEFT JOIN hospital_ward_tbl  ON o.ward_id=hospital_ward_tbl.id LEFT JOIN hospital_ward_items ON o.bed_id=hospital_ward_items.id LEFT JOIN driver_tbl as dtbl ON o.driver_id=dtbl.id  where o.order_status='OnRent' and o.faulty_status='0' and o.hospital_id='$hospital_id' order by o.id asc";

    $query=$this->db->query($sql);
    return $query->result_array();
  }
  public function get_driver_data()
  {
    $this->db->where("status",1);
    $query=$this->db->get("driver_tbl");
    return $query->result_array();
  }
  public function Check_Bed_Use_Status_Mdl()
  {
    $sql   = "select distinct(bed_id) from orders";
    $query = $this->db->query($sql);
    return $query->result_array();
  }

   //---------- Forgot Password Email ----------//
  public function forgot_password_hospital_email($hospital_email)
  {

    $this->db->where("hospital_admin_email",$hospital_email);
    $query=$this->db->get("hospitsal_user");
    return $query -> result_array();
  } 
  public function hospital_email_send_password($search_hospital_email)
  {
     
     $hospital_email=$search_hospital_email[0]['hospital_admin_email'];

     $this->db->where("hospital_admin_email",$hospital_email);
     $query=$this->db->get("hospitsal_user");
     $row=$query -> result_array();
     if ($query->num_rows()>0)
     {
      $passwordplain = "";
      $passwordplain  = rand(999999999,[REDACTED_PHONE]);
      $newpass['password'] = array("temp_hospital_admin_password"  => @$this->encrypt->encode($passwordplain));
       
      $this->db->where('hospital_admin_email', $hospital_email);
      $this->db->update('hospitsal_user', $newpass['password']);

      $message='Dear '.$row[0]['hospital_admin_fname'].' '.$row[0]['hospital_admin_lname'].','. "\r\n";
      $message.='Thanks for contacting regarding to forgot password,<br> Your <b>Password</b> is <b>'.$passwordplain.'</b>'."\r\n";
      $message.='<br>Please Update your password.';
      $message.='<br>Thanks & Regards';
      //$message.='<br>Nextway technologies';

      $subject="Nextway Technologies";
      $to=$row[0]['hospital_admin_email'];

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

  public function update_temp_hospital_password($Get_Admin_id)
  {
    return $this->db->where('id',$Get_Admin_id) ->update('hospitsal_user',array('temp_hospital_admin_password' =>""));
  }
  public function update_hospital_password($Get_Admin_id,$encrypt_password)
  {
    return $this->db->where('id',$Get_Admin_id) ->update('hospitsal_user',array('temp_hospital_admin_password' =>"",'hospital_admin_password'=>$encrypt_password));
  }
}
?>