<?php
 class Warehouse_mdl extends CI_Model
 {

	function __construct() 
	{

	     parent::__construct();

	}

	//Add warehouse
	public function add_warehouse($data)
	{
     	
	     $this->db->insert('warehouses', $data);

	}

	//select warehouse
	public function select_warehouse()
	{

         
         $this->db->order_by("id","DESC");
	     $query=$this->db->get("warehouses");
	     return $query->result_array();

	}
	public function select_warehouse_by_id($id)
	{
		$this->db->where("id=", $id);
   		$query=$this->db->get("warehouses");
    	return $query -> result_array();
	}
	//view warehouse product id
	public function product_warehouse_id()
	{

         $this->db->join('warehouses as w','w.id=p.warehouse_id');
	     $query=$this->db->get("products_item as p");
	     return $query->result_array();

	}

	//view warehouse product id
	public function driver_warehouse_id()
	{
         $this->db->join('warehouses as w','w.id=d.warehouse_id');
	     $query=$this->db->get("driver_tbl as d");
	     return $query->result_array();

	}

	//select warehouse
	public function select_warehouse_data($id,$warehouse_name)
	{

         $this->db->where("id!=", $id);
         $this->db->where("warehouse_name",$warehouse_name);
	     $query=$this->db->get("warehouses");
         return $query -> result_array();

	}

	//select warehouse name
	public function select_warehouse_name($warehouse_name)
	{

         $this->db->where("warehouse_name",$warehouse_name);
	     $query=$this->db->get("warehouses");
         return $query -> result_array();

	}

	//update warehouse
    public function update_warehouse($id,$data)
    {

         $this->db->where('id', $id);
		 $this->db->update('warehouses', $data);  

    }

    //update warehouse
    public function status_update($id,$data)
    {

         $this->db->where('id', $id);
		 $this->db->update('warehouses', $data);  

    }

    //warehouse delete
    public function warehouse_delete($delete_id)
    {
      $this->db->where('id', $delete_id);
		  $this->db->delete('warehouses');  
    }
  public function Check_Driver_Table_Mdl()
	{
		$sql = "select * from driver_tbl";
    $query  = $this->db->query($sql);
    return $query->result_array();
	}
	public function Check_Product_Item_Mdl()
	{
		$sql = "select * from products_item";
    $query  = $this->db->query($sql);
    return $query->result_array();
	}
}
?>