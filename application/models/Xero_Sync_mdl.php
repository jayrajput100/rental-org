<?php
 class Xero_Sync_mdl extends CI_Model
 {
	function __construct() 
	{
  	parent::__construct();
	}

	public function Xero_Account_Sync_Details($acc_arr)
	{
      $this->db->truncate('xero_account_type');
       $this->db->insert_batch('xero_account_type', $acc_arr);
       //----------id------------
	   $insert_id = $this->db->insert_id();
	   return $insert_id;
    }
    public function Xero_TaxRate_Sync_Details($tax_rate_arr)
	{
       $this->db->truncate('xero_tax_rate_type');
       $this->db->insert_batch('xero_tax_rate_type', $tax_rate_arr);
       //----------id------------
	   $insert_id = $this->db->insert_id();
	   return $insert_id;
    }
     
}
