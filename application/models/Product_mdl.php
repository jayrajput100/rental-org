<?php
class Product_mdl extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }
    public function insert_products($data)
    {
        $this->db->insert('products', $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function insert_products_item($product_item_array)
    {
        $this->db->insert_batch('products_item', $product_item_array);
    }
    public function select_product_name($product_name)
    {
        $this->db->where("product_name", $product_name);
        $query = $this->db->get("products");
        return $query->result_array();
    }
    public function select_products($product_id, $product_name)
    {
        $this->db->where("id!=", $product_id);
        $this->db->where("product_name", $product_name);
        $query = $this->db->get("products");
        return $query->result_array();
    }
    public function display_products()
    {
        $sql = "select *,(select count(prd_itm.product_id) from products_item prd_itm where prd.id=prd_itm.product_id and product_item_status='OnRent') as onrent_record,(select count(prd_itm.product_id) from products_item prd_itm where prd.id=prd_itm.product_id and product_item_status='Faulty') as faulty_record,(select count(prd_itm.product_id) from products_item prd_itm where prd.id=prd_itm.product_id) as record,(select GROUP_CONCAT(prdi.product_barcode) as barcodes from products_item as prdi where prd.id=prdi.product_id GROUP BY prdi.product_id) as prd_barcode  from products as prd left join primary_category p on p.cat_id=prd.category_id left join secondary_category as s on s.scat_id=prd.subcategory_id";

        

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function discount_method_item()
    {
        $this->db->order_by("id", "DESC");
        $query = $this->db->get("hospital_discount_method_items");
        return $query->result_array();
    }
    public function warehouse_data()
    {
        $this->db->where("status", 1);
        $this->db->order_by("id", "DESC");
        $query = $this->db->get("warehouses");
        return $query->result_array();
    }
    public function xero_purchase_account_data()
    {
        $sql   = "select * from xero_account_type where account_status='ACTIVE' and (account_type!='TERMLIAB' and account_type!='OTHERINCOME' and account_type!='INVENTORY' and account_type!='DIRECTCOSTS' and account_type!='BANK' and account_type!='DEPRECIATN' and account_type!='CURRENT')  order by account_code";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function xero_tax_rate_data()
    {
        $sql   = "select * from xero_tax_rate_type where tax_rate_status='ACTIVE'  order by tax_rate_name";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function fetch_barcode_value($product_item_id)
    {
        $sql   = "select product_barcode from products_item where id='$product_item_id' ";
        $query = $this->db->query($sql);
        $result= $query->result_array();
        return isset($result[0]['product_barcode'])?$result[0]['product_barcode']:'';
    }

    public function primary_data()
    {
        $this->db->where('status', "1");
        $query = $this->db->get("primary_category");
        return $query->result_array();
    }

    public function getsecondary($cat_id)
    {
        $this->db->where('cat_id', $cat_id);
        $this->db->where('status', "1");
        $query = $this->db->get("secondary_category");
        return $query->result_array();
    }
    public function secondary_data($category_id)
    {
        $this->db->where('cat_id', $category_id);
        $this->db->where('status', "1");
        $query = $this->db->get("secondary_category");
        return $query->result_array();
    }
    public function select_scalable()
    {
        $this->db->order_by("sequence", "asc");
        $this->db->where('status', 1);
        $query = $this->db->get("products_scalable");
        return $query->result_array();
    }
    public function select_faulty_sequence_name()
    {
        $this->db->order_by("sequence", "asc");
        $this->db->where('status', 1);
        $query = $this->db->get("products_item_repair_process");
        return $query->result_array();
    }
    public function select_scalable_name($scalable_name)
    {
        $this->db->where('scalable_name',$scalable_name);
        $query = $this->db->get("products_scalable");
        return $query->result_array(); 
    }
    public function insert_product_scalable($scalable_data)
    {
        $this->db->insert("products_scalable",$scalable_data);

    }
    public function update_product_scalable($id,$scalable_data)
    {
        $this->db->where('id',$id);
        $this->db->update("products_scalable",$scalable_data);
    }
    public function select_scalable_last_sequence()
    {
        $this->db->order_by("sequence", "DESC");
        $this->db->limit(1);
        $query=$this->db->get('products_scalable');
        return $query->result_array(); 
    }
    public function scalable_sequence_update($scalable_value)
    {  
        $i=0;
        foreach($scalable_value as $key => $value)
        {
          $sequence_data = array(
            'sequence' => $i=$i+1,
          );
        $this->db->where('scalable_name', $value);
        $this->db->update('products_scalable', $sequence_data);
      }
    }



    public function faulty_scalable_sequence_update($scalable_value)
    {  
      foreach($scalable_value as $key => $value)
      {
        $this->db->set('repair_process_name', $value);
        $this->db->set('sequence', $key+1);

        $this->db->where('repair_process_name', $value);
        $this->db->update('products_item_repair_process');
      }
    }

    public function select_faulty_scalable_name($scalable_name)
    {
        $this->db->where('repair_process_name',$scalable_name);
        $query = $this->db->get("products_item_repair_process");
        return $query->result_array(); 
    }
    public function select_max_sequence_faulty_scalable()
    {
        $sql   = "select (max(id)+1) as id from products_item_repair_process";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
   public function select_product_scalable_data($scalable_id)
    {
       return $scalalbe_id[0];
    }
    public function insert_faulty_scalable($scalable_data)
    {
        $this->db->insert("products_item_repair_process",$scalable_data);
    }
    public function faulty_scalable_name($id)
    {
      $this->db->where('id',$id);
      $query = $this->db->get("products_item_repair_process");
      return $query->result_array(); 
    }
    public function select_faulty_scalable_name_id($id,$scalable_name)
    {
        $this->db->where('id!=',$id);
        $this->db->where('repair_process_name',$scalable_name);
        $query = $this->db->get("products_item_repair_process");
        return $query->result_array(); 
    }
    public function update_faulty_scalable_tbl($id,$scalable_data)
    {
        $this->db->where('id',$id);
        $this->db->update("products_item_repair_process",$scalable_data);
    }
    public function faulty_scalable_status_update($id,$data)
    {
        $this->db->where('id', $id);
        $this->db->update('products_item_repair_process', $data); 
    }
    public function faulty_scalable_delete($delete_id)
    {
      $del_stat=0;

      $sql = "select repair_json from products_item_repair_log;";
      $query = $this->db->query($sql);
      $repair_json_data=$query->result_array();

      foreach ($repair_json_data as $value_faulty) 
      {
        foreach ($value_faulty as $kl => $ps) 
        {
          foreach (json_decode($ps,true) as $k1 => $p1) 
          {
            foreach ($p1 as $k2 => $p2) 
            {
              if($k2==$delete_id)
              {
                $del_stat=1;
                return 2;
              }
            }
          }
        }
      }

      if($del_stat==0)
      {
        $this->db->where('id', $delete_id);
        $this->db->delete('products_item_repair_process'); 
      }
    }
    public function product_scalable_name($id)
    {
      $this->db->where('id',$id);
      $query = $this->db->get("products_scalable");
      return $query->result_array(); 
    }

    public function select_scalable_name_id($id,$scalable_name)
    {
        $this->db->where('id!=',$id);
        $this->db->where('scalable_name',$scalable_name);
        $query = $this->db->get("products_scalable");
        return $query->result_array(); 
    }
    public function product_scalable_status($id,$data)
    {
         $this->db->where('id', $id);
         $this->db->update('products_scalable', $data); 
    }

    public function select_product_data()
    {   
        $this->db->where('is_scalable',1);
        $query = $this->db->get("products");
        return $query->result_array();    
    }
    public function scalable_delete($delete_id)
    {
         $this->db->where('id', $delete_id);
         $this->db->delete('products_scalable'); 
    }
    
    
   
    //select single record products
    public function products_single_data_view($product_id)
    {
        $this->db->where('products.id', $product_id);
        //$this->db->where('status',1);
        $query = $this->db->get("products");
        return $query->result_array();
    }
    public function products_single_data_view1($product_id)
    {
       

        $sql_4 = "select p.*,xt.tax_rate_name,x.account_name,x.account_code,if(p.is_purchased=1,(select tax_rate_name from xero_tax_rate_type where tax_type=p.purchase_tax_type) ,'')  as purchase_tax_rate,if(p.is_purchased=1,(select account_name from xero_account_type where account_id=SUBSTRING_INDEX(p.purchase_account_code,',',-1)) ,'')  as purchase_account_name,if(p.is_purchased=1,(select account_code from xero_account_type where account_id=SUBSTRING_INDEX(p.purchase_account_code,',',-1)) ,'')  as purchase_account_code from products as p
      join  xero_tax_rate_type as xt on xt.tax_type=sale_tax_type
      join  xero_account_type  as x on x.account_id=SUBSTRING_INDEX(p.sale_account_code,',',-1)
      where p.id='$product_id' and p.status='1'";
        $query_4      = $this->db->query($sql_4);
        $available_id = $query_4->result_array();
        return $available_id;
    }

    //select products item record
    public function products_item_update($product_id)
    {
        $this->db->where('product_id', $product_id);
        $this->db->where('product_item_status', "Available");
        $query = $this->db->get("products_item");
        return $query->result_array();
    }
    public function products_faultyandonrent($product_id)
    {
        $sql   = "select * from products_item where product_id='$product_id' and (product_item_status='Faulty' OR product_item_status='OnRent') order by product_item_status asc";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function products_item_view($product_id)
    {
        //-------------------------------------------------------------------------------------------------------------------
        $sql_41        = "select id from products_item where product_item_status='Faulty' and product_id='$product_id'";
        $query_41      = $this->db->query($sql_41);
        $available_id1 = $query_41->result_array();

        foreach ($available_id1 as $value41) {
            $myids1 = $value41['id'];

            $sql_31   = "select *,'' as hospital_name,''as order_ids  from products_item where product_item_status='Faulty' and product_id='$product_id' and id='$myids1'";
            $query_31 = $this->db->query($sql_31);

            if ($query_31->num_rows() > 0) {
                $available_items_data1 = $query_31->result_array();
                $fnl_ary[]             = $available_items_data1;
            }
        }
        //-------------------------------------------------------------------------------------------------------------------

        //-------------------------------------------------------------------------------------------------------------------
        $sql_4        = "select id from products_item where product_item_status='Available' and product_id='$product_id'";
        $query_4      = $this->db->query($sql_4);
        $available_id = $query_4->result_array();

        foreach ($available_id as $value4) {
            $myids = $value4['id'];

            $sql_3   = "select *,'' as hospital_name,''as order_ids  from products_item where product_item_status='Available' and product_id='$product_id' and id='$myids'";
            $query_3 = $this->db->query($sql_3);

            if ($query_3->num_rows() > 0) {
                $available_items_data = $query_3->result_array();
                $fnl_ary[]            = $available_items_data;
            }
        }
        //-------------------------------------------------------------------------------------------------------------------

        $sql_2          = "select ord.id as order_id,ord.hospital_id,ordi.product_id,ordi.product_item_id from orders ord,order_item ordi where ord.id=ordi.order_id and ord.order_status!='Completed' and ord.order_status!='Pending' and ordi.product_id='$product_id'";
        $query_2        = $this->db->query($sql_2);
        $ord_items_data = $query_2->result_array();

        $ary_tmp = array();
        foreach ($ord_items_data as $pl => $value_json) {
            if ($value_json['product_item_id'] != "") {
                $temper_pii = $value_json['product_item_id'];
                $ary_tmp    = json_decode($temper_pii, true);

                foreach ($ary_tmp as $value) {
                    $order_ids    = $value_json['order_id'];
                    $hospital_ids = $value_json['hospital_id'];
                    $prd_item_ids = $value;

                    $sql_1   = "select *,hspt.hospital_name,'$order_ids' as order_ids from products_item as prdi,hospital_tbl hspt where hspt.status='1' and prdi.product_item_status='OnRent' and prdi.product_id='$product_id' and prdi.id='$value' and hspt.id='$hospital_ids'";
                    $query_1 = $this->db->query($sql_1);

                    if ($query_1->num_rows() > 0) {
                        $prd_items_data = $query_1->result_array();
                        $fnl_ary[]      = $prd_items_data;
                        //return $prd_items_data;
                    }
                }
            }
        }
        if(isset($fnl_ary))
        {
            return $fnl_ary;
        }
    }
    //select products barcode same record
    public function select_barcode_name($barcode)
    {
        $this->db->where('product_barcode', $barcode);
        $this->db->where('product_item_status', "Available");
        $query = $this->db->get("products_item");
        return $query->result_array();
    }

    //display_product_item
    public function display_product_item()
    {
        $query = $this->db->get("products_item");
        return $query->result_array();
    }

    //Select Primary Category
    public function select_product_item($product_id)
    {
        $this->db->where('product_id!=', $product_id);
        $query = $this->db->get("products_item");
        return $query->result_array();
    }
    public function Get_Product_Item_Data_Mdl()
    {
      $query = $this->db->get("products_item");
      return $query->result_array();
    }
   
    public function delete_product_item($product_id, $product_item_array)
    {
        $this->db->where('product_id', $product_id);
        $this->db->delete('products_item');
        $this->db->insert_batch('products_item', $product_item_array);
    }

    //update product data
    public function product_qty_update($product_id, $product_data)
    {
        $this->db->where('id', $product_id);
        $this->db->update('products', $product_data);
    }
    public function Addmore_Products_Mdl($product_id, $product_item_array)
    { 
      $this->db->trans_start();

      $this->db->select('product_qty');
      $this->db->where('id', $product_id);
      $this->db->from('products');
      $query=$this->db->get();
      $product_qty_data = $query->result_array();

      $sum_1=0;      
      $sum_2=0;      
      $sum_3=0;

      foreach ($product_qty_data as $PQD) 
      {
        $sum_1=$PQD['product_qty'];
      }
      $sum_2=sizeof($product_item_array);
      $sum_3=$sum_1+$sum_2;

      $Update_Data = array("product_qty" => $sum_3);

      $this->db->where('id', $product_id);
      $this->db->update('products', $Update_Data);


      $this->db->insert_batch('products_item', $product_item_array);

      $this->db->trans_complete();

      if ($this->db->trans_status() === false) 
      {
        $this->db->trans_rollback();
      } 
      else 
      {
        $this->db->trans_commit();
      }
    }
    
    public function products_delete_mdl($delete_id)
    {
        $this->db->trans_start();

        $this->db->where('product_id', $delete_id);
        $this->db->delete('products_item');

        $this->db->where('id', $delete_id);
        $this->db->delete('products');

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }
    }
    public function get_order_item_product()
    {
        $query = $this->db->get("order_item");
        return $query->result_array();
    }
    public function Products_Check_On_Rent_Status($product_id)
    {
        $sql   = "select product_item_id from order_item where product_id='$product_id'";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function update_product_data($product_id, $data, $product_item_array, $Prd_Item_Update_Data, $Delete_Record_id)
    {
       
      $this->db->trans_start();

      $this->db->where('id', $product_id);
      $this->db->update('products', $data);

      foreach ($Prd_Item_Update_Data as $keys => $PIUD) 
      {
        $Update_Data = array( "product_barcode" => $PIUD['product_barcode'],
                              "product_inc"     => $PIUD['product_inc'],
                              "warehouse_id"    => $PIUD['warehouse_id']);
          
          $this->db->where('id', $PIUD['id']);
          $this->db->where('product_id', $product_id);
          $this->db->update('products_item', $Update_Data);
      }

      //---Start-----Check For Updation is Made or Not---------------
      if(!empty($product_item_array))
      {
        $EmptyTestArray_update = array_filter($product_item_array);
        if (!empty($EmptyTestArray_update)) 
        {
          $this->db->where('product_id', $product_id);
          $this->db->insert_batch('products_item', $product_item_array);
        }
      }
      //---End-----Check For Updation is Made or Not---------------

      //---Start-----Check For Delete is Made or Not---------------
      if(!empty($Delete_Record_id))
      {
        $EmptyTestArray_delete = array_filter($Delete_Record_id);
        if (!empty($EmptyTestArray_delete)) 
        {
          foreach ($Delete_Record_id as $DRI) 
          {
            $this->db->where('id', $DRI);
            $this->db->delete('products_item');
          }
        }
      }
      //---End-----Check For Delete is Made or Not---------------

      $this->db->trans_complete();

      if ($this->db->trans_status() === false) 
      {
        $this->db->trans_rollback();
      } 
      else 
      {
        $this->db->trans_commit();
      }
    }

    // xero tax type from account type
    public function xero_fetch_tax_rate_from_account_type($key)
    {
        if ($key == "REVENUE") {
            $this->db->where('can_apply_to_revenue', 'true');

        } elseif ($key == "EXPENSE") {
            $this->db->where('can_apply_to_expenses', 'true');
        } elseif ($key == "FIXED") {
            $this->db->where('can_apply_to_assets', 'true');
        } elseif ($key == "CURRLIAB") {
            $this->db->where('can_apply_to_liabilities', 'true');
        } elseif ($key == "EQUITY") {
            $this->db->where('can_apply_to_equity', 'true');
        }
        $this->db->where('tax_rate_status', 'ACTIVE');
        $query = $this->db->get("xero_tax_rate_type");
        return $query->result_array();

    }
    public function Update_Xero_Response($id, $arr)
    {
        $this->db->where('id', $id);
        $this->db->update('products', $arr);
    }
    public function display_faulty_products()
    {
        $sql   = "select prdi.id,prdi.product_id,prdi.product_barcode,prdi.warehouse_id,prdi.product_item_status,prd.product_name,wrh.warehouse_name,prd.category_id,prd.subcategory_id from products as prd, products_item as prdi, warehouses as wrh where prd.id=prdi.product_id and wrh.id=prdi.warehouse_id and prdi.product_item_status='Faulty' order by prd.product_name asc";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function Make_Product_Available_Mdl($order_id, $product_id, $prd_item_id, $prd_barcode)
    {
        $this->db->trans_start();

        $data_prd_item_status = array('product_item_status' => 'OnRent');

        //--Start-----Make Faulty Array------------------------------------------
        $this->db->select('faulty_product_item_id');
        $this->db->where('order_id', $order_id);
        $this->db->where('product_id', $product_id);
        $this->db->from('order_item');
        $query       = $this->db->get();
        $faulty_json = $query->result_array();

        $ary_faulty = array();
        foreach ($faulty_json as $FJ) {
            foreach ($FJ as $kl => $ps) {
                $ary_faulty = json_decode($ps);
            }
        }
        $arr            = array($prd_item_id);
        $ary_falty_json = array_diff($ary_faulty, $arr);

        $get_Faulty_ary = array();
        if (sizeof($ary_falty_json) > 0) {
            $io_faulty = array();
            foreach ($ary_falty_json as $key2 => $value2) {
                $io_faulty[] = $value2;
            }
            $get_Faulty_ary = json_encode($io_faulty);
        } else {
            $get_Faulty_ary = null;
        }
        //--End-----Make Faulty Array------------------------------------------------

        //--Start-----Make Active Array----------------------------------------------
        $this->db->select('product_item_id');
        $this->db->where('order_id', $order_id);
        $this->db->where('product_id', $product_id);
        $this->db->from('order_item');
        $query       = $this->db->get();
        $active_json = $query->result_array();

        $ary = array();
        foreach ($active_json as $AJ) {
            foreach ($AJ as $kl1 => $ps1) {
                $ary = json_decode($ps1);
            }
        }
        $ary_active = $ary;
        array_push($ary_active, $prd_item_id);

        $io_active = array();
        foreach ($ary_active as $key3 => $value3) {
            $io_active[] = $value3;
        }

        $get_Active_ary = array();
        $get_Active_ary = json_encode($io_active);
        //--End-----Make Active Array------------------------------------------------------

        //--Start-----Update order item ---------------------------------------------------
        $data_faluty_product_json = array('product_item_id' => $get_Active_ary,
            'faulty_product_item_id'                            => $get_Faulty_ary);
       
        //--End-----Update order item ------------------------------------------------------

        //---Start--------Order_Faulty_Log---------------------------------------
        $this->db->select('product_replace_item_id');
        $this->db->where('order_id', $order_id);
        $this->db->where('product_id', $product_id);
        $this->db->from('order_faulty_log');
        $query5          = $this->db->get();
        $prd_faulty_json = $query5->result_array();

        if (empty($prd_faulty_json[0]['product_replace_item_id'])) {
            $ary_tmp_brcd         = array();
            $get_final_json       = array();
            $order_faluty_log_tbl = array();

            $ary_tmp_brcd[0]['barcode']        = $prd_barcode;
            $ary_tmp_brcd[0]['solution']       = 'Repair on Location';
            $ary_tmp_brcd[0]['replacebarcode'] = $prd_barcode;

            $get_final_json = json_encode($ary_tmp_brcd);

            $this->db->set('product_replace_item_id', $get_final_json);
            $this->db->set('replace_order_datetime', Date('Y-m-d H:i:s'));
            $this->db->where('order_id', $order_id);
            $this->db->where('product_id', $product_id);
            $this->db->update('order_faulty_log');
        } else {
            $ary_tmp_11 = array();
            foreach ($prd_faulty_json as $value_json_1) {
                foreach ($value_json_1 as $kl1 => $ps1) {
                    $ary_tmp_11 = json_decode($ps1, true);
                }
            }

            $ary_tmp_brcd_11 = array();
            foreach ($ary_tmp_11 as $key_a => $value_son1) {
                $ary_tmp_brcd_11[$key_a]['barcode']        = $value_son1['barcode'];
                $ary_tmp_brcd_11[$key_a]['solution']       = $value_son1['solution'];
                $ary_tmp_brcd_11[$key_a]['replacebarcode'] = $value_son1['replacebarcode'];
            }
            $count = $key_a + 1;

            $ary_tmp_brcd_11[$count]['barcode']        = $prd_barcode;
            $ary_tmp_brcd_11[$count]['solution']       = 'Repair on Location';
            $ary_tmp_brcd_11[$count]['replacebarcode'] = $prd_barcode;

            $get_final_json1 = json_encode($ary_tmp_brcd_11);

            $this->db->set('product_replace_item_id', $get_final_json1);
            $this->db->set('replace_order_datetime', Date('Y-m-d H:i:s'));
            $this->db->where('order_id', $order_id);
            $this->db->where('product_id', $product_id);
            $this->db->update('order_faulty_log');
        }
        //---End--------Order_Faulty_Log---------------------------------------
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }
    }
    public function products_faulty_data_view($product_id, $product_item_id)
    {
        //$sql = "select max(ofi.id),of.faulty_id,of.order_id,prd.product_name,prd.category_id,prd.subcategory_id,prdi.product_barcode,prdi.product_inc,prd.remarks,prdi.id as prd_item_id,prdi.product_id,prdi.product_barcode,prdi.warehouse_id,prdi.product_item_status,wrh.warehouse_name,prdi.product_inc,ofi.faulty_remarks,ofi.driver_remarks from products as prd,products_item as prdi,warehouses as wrh,order_faulty as of,order_faulty_item as ofi where prd.id=prdi.product_id and wrh.id=prdi.warehouse_id and prdi.product_item_status='Faulty' and of.faulty_id=ofi.faulty_order_id and ofi.product_item_id=prdi.id and prd.id='$product_id' and prdi.id='$product_item_id'  and ofi.id=(SELECT MAX(flti.id) FROM order_faulty_item flti where flti.product_item_id=prdi.id)";
    $sql = "select max(ofi.id),ofau.faulty_id,ofau.order_id,prd.product_name,prd.category_id,prd.subcategory_id,prdi.product_barcode,prdi.product_inc,prd.remarks,prdi.id as prd_item_id,prdi.product_id,prdi.product_barcode,prdi.warehouse_id,prdi.product_item_status,wrh.warehouse_name,prdi.product_inc,ofi.faulty_remarks,ofi.driver_remarks from products as prd,products_item as prdi,warehouses as wrh,order_faulty as ofau,order_faulty_item as ofi where prd.id=prdi.product_id and wrh.id=prdi.warehouse_id and prdi.product_item_status='Faulty' and ofau.faulty_id=ofi.faulty_order_id and ofi.product_item_id=prdi.id and prd.id='$product_id' and prdi.id='$product_item_id' and ofi.id=(SELECT MAX(flti.id) FROM order_faulty_item flti where flti.product_item_id=prdi.id)";

        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function prd_repair_log_data($ord_id, $flt_id, $prd_id, $pii_id)
    {
        $this->db->select('repair_json');
        $this->db->where('faulty_id', $flt_id);
        $this->db->where('order_id', $ord_id);
        $this->db->where('product_id', $prd_id);
        $this->db->where('product_item_id', $pii_id);
        $this->db->where('product_item_status', 'Repair');
        $this->db->from('products_item_repair_log');
        $query     = $this->db->get();
        $json_data = $query->result_array();

        $ary_tmp  = array();
        $ary_main = array();

        foreach ($json_data as $value) {
            foreach ($value as $kl => $ps) {
                $ary_tmp = json_decode($ps);
            }
        }

        foreach ($ary_tmp as $key1 => $value1) {
            foreach ($value1 as $kl1 => $ps1) {
                $ary_main[$kl1]['id']    = $kl1;
                $ary_main[$kl1]['value'] = $ps1;
            }
        }

        return $ary_main;

    }
    public function select_dynamic_repair_process()
    {
        $this->db->order_by("sequence", "asc");
        $this->db->where('status', 1);
        $query = $this->db->get("products_item_repair_process");
        return $query->result_array();
    }
    public function product_repair_mdl($product_id, $product_item_id, $order_id, $faulty_id, $json_value, $item_status)
    {
      $this->db->trans_start();

      $status_val;

      if($item_status == '0') 
      {
        $status_val = 'Repair';
      } 
      else if ($item_status == '1') 
      {
        $status_val = 'Completed';

        $this->db->set('product_item_status', 'Available');
        $this->db->set('date_modified',Date('Y-m-d H:i:s'));
        $this->db->where('product_id', $product_id);
        $this->db->where('id', $product_item_id);
        $this->db->update('products_item');
      }
      //--------------------------------------------------------------------
      $this->db->select('*');
      $this->db->from('products_item_repair_log');
      $this->db->where('faulty_id',$faulty_id);
      $this->db->where('order_id',$order_id);
      $this->db->where('product_id',$product_id);
      $this->db->where('product_item_id',$product_item_id);
      $this->db->where('product_item_status',"Repair");

      $query = $this -> db -> get();

      if($query -> num_rows() > 0)
      {
        $this->db->set('repair_json',$json_value);
        $this->db->set('product_item_status',$status_val);
        $this->db->set('modified_datetime',Date('Y-m-d H:i:s'));
        $this->db->where('faulty_id',$faulty_id);
        $this->db->where('order_id',$order_id);
        $this->db->where('product_id',$product_id);
        $this->db->where('product_item_id',$product_item_id);
        $this->db->where('product_item_status',"Repair");
        $this->db->update('products_item_repair_log');
      }
      else
      {
        $data_log = array("merchant_id"                   => 1,
                        "faulty_id"                     => $faulty_id,
                        "order_id"                      => $order_id,
                        "product_id"                    => $product_id,
                        "product_item_id"               => $product_item_id,
                        "repair_json"                   => $json_value,
                        "product_item_status"           => $status_val,
                        "user_id"                       => $this->session->userdata('id'),
                        "user_type"                     => $this->session->userdata('user_type'),
                        "ip_address"                    => $this->input->ip_address(),
                        "modified_datetime"             => Date('Y-m-d H:i:s'),
                        "created_datetime"              => Date('Y-m-d H:i:s'));

        $this->db->insert('products_item_repair_log', $data_log);
      }
      //---------------------------------------------------------------------
      

      $this->db->trans_complete();

      if ($this->db->trans_status() === false) 
      {
          $this->db->trans_rollback();
      } 
      else 
      {
          $this->db->trans_commit();
      }
    }
    public function Check_Product_Item_Mdl()
    {
        $sql   = "select * from products_item where product_item_status!='Available'";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function Check_Order_Item_Mdl()
    {
        $sql   = "select * from order_item";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function Check_Discount_Method_Item_Mdl()
    {
        $sql   = "select * from hospital_discount_method_items";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
  public function Get_products_item_repair_process_Mdl()
  {
    $sql   = "select id,repair_process_name from products_item_repair_process";
    $query = $this->db->query($sql);
    return $query->result_array();
  }
  public function return_hosp_name_mdl($product_item_id)
  {
    $sql   = "select ord.id,ordi.product_item_id,ordi.faulty_product_item_id,hsp_tbl.hospital_name FROM order_item as ordi left join orders as ord on ord.id=ordi.order_id left join hospital_tbl as hsp_tbl on hsp_tbl.id=ord.hospital_id where ord.order_status='OnRent'";
    $query = $this->db->query($sql);
    $ord_items_data = $query->result_array();

    foreach ($ord_items_data as $pl => $value_json) 
    {
      if ($value_json['product_item_id'] != "") 
      {
        foreach (json_decode($value_json['product_item_id']) as $tmpr) 
        {
          if($product_item_id==$tmpr)
          {
            return $value_json['hospital_name'];
          }
        }
      }
      if ($value_json['faulty_product_item_id'] != "") 
      {
        foreach (json_decode($value_json['faulty_product_item_id']) as $tmpr_f) 
        {
          if($product_item_id==$tmpr_f)
          {
            return $value_json['hospital_name'];
          }
        }
      }
    }
  }
  public function update_item_count()
  {
    $sql   = "select pii.id,pii.product_barcode,count(oi.product_item_id) as item_count FROM jbmedica_v1.products_item  as pii
              left join order_item as oi on CASE WHEN JSON_VALID(oi.product_item_id) then JSON_UNQUOTE(JSON_EXTRACT(oi.product_item_id,'$[0]'))=pii.id ELSE null END where pii.product_item_status='Available' group by pii.product_barcode";
    $query = $this->db->query($sql);
    return $query->result_array(); 
  }
  public function All_Product_Item()
    {
        $sql   = "select * from products_item where product_item_status='Available'";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
  public function update_product($id)
  {
     $this->db->set('item_count','0');
     $this->db->where('id',$id);
     $this->db->update('products_item');
  }
  public function update_product_item_count($id,$count)
  {
     $this->db->set('item_count',$count);
     $this->db->where('id',$id);
     $this->db->update('products_item');
  }
  public function fetch_product_update_modal($product_item_id)
    {
        $sql   = "select * from products_item where id='$product_item_id'";
        $query = $this->db->query($sql);
        $result=$query->result_array();
        return isset($result)?$result[0]:'';
    }
     public function products_barcode_delete($delete_id)
    {
        $this->db->trans_start();

        $this->db->where('id', $delete_id);
        $this->db->delete('products_item');
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

    }
    public function Update_Product_Item($id, $arr)
    {
        $this->db->where('id', $id);
        $this->db->update('products_item',$arr);
    }
    public function check_duplicate_barcode($product_barcode,$product_item_id)
      {
         $sql   = "select count(id) as cnt from products_item where product_barcode='$product_barcode' and id!='$product_item_id'";
         $query = $this->db->query($sql);
         $result = $query->result_array();
         return isset($result[0]['cnt'])?$result[0]['cnt']:'0';
      }    
}
