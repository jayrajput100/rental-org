<?php 
class Warehousestock_mdl extends CI_Model 
{
  //-----------------
  function __construct()
  {
    parent::__construct();
  }
  public function warehouse_data()
  {
    
    $this->db->where("status",1);
    $this->db->order_by("warehouse_name","ASC");
    $query=$this->db->get("warehouses");
    return $query->result_array();
  }
  public function select_warehouse_stock_product($warehouse_id)
  {
    if($warehouse_id=="0")
    {
      $sql = "select distinct(prd.id),prd.product_name,pc.cat_name,sc.scat_name,prdi.warehouse_id,wrh.warehouse_name,(select count(pr1.id) from products pr1, products_item pri1 where pr1.id=pri1.product_id and pri1.product_item_status='Available' and prd.id=pr1.id and pri1.warehouse_id=prdi.warehouse_id) as product_qty from products prd,primary_category pc,secondary_category sc,products_item prdi,warehouses wrh where prd.category_id=pc.cat_id and prd.subcategory_id=sc.scat_id and prd.id=prdi.product_id and prdi.warehouse_id=wrh.id group by prdi.product_id,prdi.warehouse_id order by prd.id asc";
    }
    else
    {
      $sql = "select distinct(prd.id),prd.product_name,pc.cat_name,sc.scat_name,prdi.warehouse_id,wrh.warehouse_name,(select count(pr1.id) from products pr1, products_item pri1 where pr1.id=pri1.product_id and pri1.product_item_status='Available' and prd.id=pr1.id and pri1.warehouse_id='$warehouse_id') as product_qty from products prd,primary_category pc,secondary_category sc,products_item prdi,warehouses wrh 
where prd.category_id=pc.cat_id and prd.subcategory_id=sc.scat_id and prd.id=prdi.product_id and prdi.warehouse_id='$warehouse_id' and prdi.warehouse_id=wrh.id order by prd.id asc";
    }

    $query  = $this->db->query($sql);
    $data   = $query->result();
    return $query->result_array();
  }
  public function view_stock_by_product($prd_id,$wrh_id)
  {
    if($wrh_id==0)
    {
      $sql = "select prd.id,prd.product_name,pc.cat_name,sc.scat_name,(select count(pr1.id) from products pr1, products_item pri1 where pr1.id=pri1.product_id and pri1.product_item_status='Available' and pr1.id='$prd_id' and pri1.warehouse_id=prdi.warehouse_id) as product_qty,prdi.warehouse_id,wrh.warehouse_name,prdi.product_barcode,prdi.product_inc,prdi.product_item_status from products prd,primary_category pc,secondary_category sc,products_item prdi,warehouses wrh where prd.category_id=pc.cat_id and prd.subcategory_id=sc.scat_id and prd.id=prdi.product_id and prdi.product_id='$prd_id' and prdi.warehouse_id=wrh.id  and prdi.product_item_status='Available' order by prdi.product_barcode asc";
    }
    else
    {
      $sql = "select prd.id,prd.product_name,pc.cat_name,sc.scat_name,(select count(pr1.id) from products pr1, products_item pri1 where pr1.id=pri1.product_id and pri1.product_item_status='Available' and pr1.id='$prd_id' and pri1.warehouse_id='$wrh_id') as product_qty,prdi.warehouse_id,wrh.warehouse_name,prdi.product_barcode,prdi.product_inc,prdi.product_item_status from products prd,primary_category pc,secondary_category sc,products_item prdi,warehouses wrh where prd.category_id=pc.cat_id and prd.subcategory_id=sc.scat_id and prd.id=prdi.product_id and prdi.warehouse_id='$wrh_id' and prdi.product_id='$prd_id' and prdi.warehouse_id=wrh.id  and prdi.product_item_status='Available' order by prdi.product_barcode asc";
    }
    $query  = $this->db->query($sql);
    $data   = $query->result();
    return $query->result_array();
  }
  public function Search_By_Name_and_Barcode_Mdl($from_warehouse_id)
  {
    if(!$from_warehouse_id=="")
    { 
      $sql = "select concat(prd.product_name,' [',prdi.product_barcode,']') as  product_info,prd.product_name,prdi.product_id,prdi.product_barcode,prdi.warehouse_id,prdi.id as product_item_id FROM products as prd, products_item as prdi where prd.id=prdi.product_id and prdi.product_item_status='Available' and prd.status=1 and prdi.warehouse_id='$from_warehouse_id'";
      $query  = $this->db->query($sql);
      $data   = $query->result();
      return $query->result_array();
    }
  }
  public function get_product_data($product_name,$product_barcode,$from_warehouse_id)
  { 
    $sql = "select prd.product_name,prdi.product_id,prdi.product_barcode,prdi.warehouse_id,prdi.id as product_item_id FROM products as prd, products_item as prdi where prd.id=prdi.product_id and prdi.product_item_status='Available' and prd.status=1 and  prdi.product_barcode='$product_barcode' and prdi.warehouse_id='$from_warehouse_id' and prd.product_name='$product_name'";
    $query  = $this->db->query($sql);
    return $query->result_array();
  }
  public function stock_transfer_update_mdl($wrhus_from_id,$wrhus_to_id,$prd_brcd_id_ary)
  {
    $this->db->trans_start();
    
    foreach ($prd_brcd_id_ary as $key => $value) 
    {
      $this->db->set('warehouse_id',$wrhus_to_id);
      $this->db->where('product_barcode', $value);
      $this->db->where('warehouse_id', $wrhus_from_id);
      $this->db->where('product_item_status','Available');
      $this->db->update('products_item');
    }
    //---Start----Insert----Warehouse Transfer Log-------------------------------------
    $get_ary=array();

    foreach ($prd_brcd_id_ary as $key1 => $value1) 
    {
      $this->db->select('*');
      $this->db->where('product_barcode', $value1);
      $this->db->where('product_item_status','Available');
      $this->db->from('products_item');
      $query = $this->db->get();
      $prd_item_data=$query->result_array();

      if(!empty($prd_item_data))
      {
        foreach ($prd_item_data as $key2 => $value_json) 
        {
          $stock_transfer_log_tbl = array(
            'product_id'      => $value_json['product_id'],
            'product_item_id' => $value_json['id'],
            'from_warehouse'  => $wrhus_from_id,
            'to_warehouse'    => $wrhus_to_id,
            'creation_date'   => Date('Y-m-d H:i:s'),
            'ip_address'      => $this->input->ip_address(),
            'user_id'         => $this->session->userdata('id'));

          $this->db->insert('warehouse_stock_transfer_log',$stock_transfer_log_tbl);
        }
      }
    }
    //---End----Insert----Warehouse Transfer Log---------------------------------------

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
}
?>