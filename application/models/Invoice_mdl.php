<?php
 class Invoice_mdl extends CI_Model
 {
	function __construct() 
	{
  	parent::__construct();
	}
    // step:1 fetch bill date 
    public function fetch_bill_date()
    {
    	$this->db->select('option_value');
        $this->db->from('option_tbl');
        $this->db->order_by("id", "asc");
        $this->db->where('option_name', "Bill Date");
        $query = $this -> db -> get();

        if($query -> num_rows() > 0)
        {
            $result = $query->result_array();
            return $result[0]['option_value'];
        }
        else
        {
         return false;
        }
    }
     public function fetch_all_settings()
    {
    	$this->db->select('option_value');
        $this->db->from('option_tbl');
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
    public function fetch_all_order_between_two_dates($frm_date,$to_date)
    {
    	$order_sql="select o.*,h.contact_id,h.payment_terms,h.invoice_terms,h.address,hu.hospital_attn_name,(select nums_name from hospital_ward_items as  w where w.hospital_id=h.id and w.ward_id=o.ward_id limit 1 ) as nums_name from orders as o 
            join hospital_tbl as h on h.id=o.hospital_id 
    	    join hospitsal_user as hu on hu.hospital_id=o.hospital_id
           where  
           order_status='OnRent' or 
            IF(order_status='Completed',order_pickup_datetime between '$frm_date' and '$to_date',0 ) order by hospital_id";
    	$query  = $this->db->query($order_sql);
        $result = $query->result_array();
        foreach ($result  as $key => $value) 
        {  
        	$order_id=$value['id'];
          	$order_item_sql="select oi.*,p.product_code,p.product_name from order_item as oi join products as p on oi.product_id=p.id where order_id='$order_id'";
    	    $query  = $this->db->query($order_item_sql);
            $result[$key]['order_item'] = $query->result_array();

        }  

        return $result;
    }
   
    public function insert_invoice_data($invoice)
    {
    	$this->db->insert('invoice', $invoice);
    	$insert_id = $this->db->insert_id();
        return $insert_id;
    } 
    public function invoice_all_data()
    {
        $this->db->where("id",1);
        $query=$this->db->get("invoice");
        return $query -> result_array();
    }
    public function order_barcode($id)
    {
    	$order_sql="select product_barcode from products_item where id='$id'";
    	$query  = $this->db->query($order_sql);
        $result = $query->result_array();
        return isset($result[0]['product_barcode'])?$result[0]['product_barcode']:'';
    }

    public function insert_invoice_items_data($invoice_item)
    {
    	$this->db->insert('invoice_items', $invoice_item);
    	$insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function invoice_items_data_get($ward_invoice_id)
    {
        $hospital_invoice="select * from invoice_items where invoice_id='$ward_invoice_id'";

        $query  = $this->db->query($hospital_invoice);
        $result = $query->result_array();
        return $result;   

    }
     public function Update_Xero_Response($id,$arr)
	  {
	     $this->db->where('id', $id);
	     $this->db->update('invoice', $arr); 
	  }
     public function Fetch_All_Record_In_Invoice_For_Xero($invoice_date)
     {
        $order_sql="select i.*,h.hospital_name
        from invoice as i 
        join hospital_tbl as h on h.id=i.hospital_id
        where invoice_date='$invoice_date'";
        $query  = $this->db->query($order_sql);
        $result = $query->result_array();
        $i=0;
        foreach ($result  as $key => $value) 
        {  
            $invoice_id=$value['id'];
            $order_item_sql="select ii.*,w.id as wid,w.hospital_ward_name as hospital_ward_name from invoice_items as ii left join hospital_ward_tbl as w on w.id=ii.ward_id where invoice_id='$invoice_id'";
            $query  = $this->db->query($order_item_sql);
            $result[$key]['order_item'] = $query->result_array();
            $i++;
        } 
        return $result;
     }
     
     public function invoice_item_main_id($invoice_id,$main_id)
     {
         $invoice_ward_id="select ward_id from invoice_items where id='$main_id' and invoice_id='$invoice_id'";
         $query  = $this->db->query($invoice_ward_id);
         return $query->result_array();
     }
     public function Fetch_Hospital_Invoice($hospital_id)
     { 
        $hospital_invoice="select * from invoice  where hospital_id='$hospital_id'";

        $query  = $this->db->query($hospital_invoice);
        $result = $query->result_array();
        return $result; 
     }
     public function ViewInvoice($inv_id)
    {
       $order_sql="select i.*,h.hospital_name
        from invoice as i 
        join hospital_tbl as h on h.id=i.hospital_id
        
        where i.id='$inv_id'";
        $query  = $this->db->query($order_sql);
        $result = $query->result_array();
        $i=0;
        foreach ($result  as $key => $value) 
        {  
            $invoice_id=$value['id'];
            $order_item_sql="select ii.*,w.hospital_ward_name from invoice_items as ii join  hospital_ward_tbl as w on w.id=ii.ward_id where invoice_id='$invoice_id' order by w.id";
            $query  = $this->db->query($order_item_sql);
            $result[$key]['invoice_item'] = $query->result_array();
            $i++;
        } 
        return $result;
    }
     public function fetch_key_data()
  {
    $this->db->select('option_value');
    $this->db->from('option_tbl');
    $this->db->where('option_name', "Xero Consumer Key");
    $query = $this -> db -> get();

    if($query -> num_rows() > 0)
    {
        $result = $query->result_array();
        return $result[0]['option_value'];
    }
    else
    {
     return false;
    }
  }
  public function fetch_secret_data()
  {
    $this->db->select('option_value');
    $this->db->from('option_tbl');
    $this->db->where('option_name', "Xero Consumer Secret");
    $query = $this -> db -> get();

    if($query -> num_rows() > 0)
    {
        $result = $query->result_array();
        return $result[0]['option_value'];
    }
    else
    {
     return false;
    }
  }
}