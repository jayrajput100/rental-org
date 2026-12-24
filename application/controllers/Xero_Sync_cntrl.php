<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Xero_Sync_cntrl extends MY_Controller 
{
  public function __construct()
  {
    parent::__construct();
    $this->load->library('xero');
    $this->load->model('Xero_Sync_mdl');
    $this->load->model('Hospital_mdl');
    $this->load->helper('data_load');
    $this->load->database();
  }
  public function xero_index()
  {
  	if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
    {
        redirect("");
    }
    else
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";
      $data['Hospital_Main'] = $this->Hospital_mdl->Get_Hospital_Record();
      $data['Hospital_Category_Array'] = $this->Hospital_mdl->Get_Hospital_Category_Record();
      $data['Ward_Array'] = $this->Hospital_mdl->Get_Ward_Record();
      $data['order_hospital_data'] = $this->Hospital_mdl->Get_Order_Hospital();
      $data['ward_user_data'] = $this->Hospital_mdl->get_ward_user();
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('xero_sync/xero_index',$data);
    }
  }


  public function xero_account_sync()
  {      
      if(XERO==1)
      {   
         // get details of all accounts
		$all_accounts = $this->xero->Accounts;
	
		// echo the results back
		if (is_object($all_accounts)) 
		{
			// use this to see the source code if the $format option is "xml"
			 $xml =simplexml_load_string($all_accounts->asXML());
			 //fetch the accounts details in accounts array
		 	 $accounts[]=$xml->Accounts;
		     foreach ($accounts as $k => $v) 
		     {
		     	//make the array of all record which is used in Account
		     	$i=0;
		     	foreach ($v->Account as $key => $value) 
		     	{       

				        $account[$i]['account_id'] =(string)$value->AccountID;
		                $account[$i]['account_code'] =(string)$value->Code;
		                $account[$i]['account_name'] =(string)$value->Name;
		                $account[$i]['account_status'] =(string)$value->Status;
		                $account[$i]['account_type'] =(string)$value->Type;
		                $account[$i]['tax_type'] =(string)$value->TaxType; 
		                $account[$i]['date_created'] =Date('Y-m-d H:i:s'); 
		                $account[$i]['xero_sync'] =1; 
		                $account[$i]['ip_address'] =$this->input->ip_address(); 
		     	        $i++;
		     	}
		        
                
		     } 
		     //complete foreach loop
		     //pass the record inserted in the xero_sync_account table 
             $this->Xero_Sync_mdl->Xero_Account_Sync_Details($account); 
            
            
             
		} 
	}
     

  }
  
  public function xero_tax_rate_sync()
  {  
  	  if(XERO==1)
      {
      	$all_tax_rates = $this->xero->TaxRates;
      	// echo the results back
		if (is_object($all_tax_rates)) 
		{
			// use this to see the source code if the $format option is "xml"
			 $xml =simplexml_load_string($all_tax_rates->asXML());
			 //fetch the accounts details in accounts array
		 	 $tax_rates[]=$xml->TaxRates;
		     foreach ($tax_rates as $k => $v) 
		     {
		     	//make the array of all record which is used in Account
		     	$i=0;
		     	foreach ($v->TaxRate as $key => $value) 
		     	{       
                     $tax_rate[$i]['tax_rate_name']=(string)$value->Name;
                     $tax_rate[$i]['tax_type']=(string)$value->TaxType;
                     $tax_rate[$i]['report_tax_type']=(string)$value->ReportTaxType;
                     $tax_rate[$i]['can_apply_to_assets']=(string)$value->CanApplyToAssets;
                     $tax_rate[$i]['can_apply_to_expenses']=(string)$value->CanApplyToExpenses;
                     $tax_rate[$i]['can_apply_to_equity']=(string)$value->CanApplyToEquity;
                     $tax_rate[$i]['can_apply_to_liabilities']=(string)$value->CanApplyToLiabilities;
                     $tax_rate[$i]['can_apply_to_revenue']=(string)$value->CanApplyToRevenue;
                     $tax_rate[$i]['display_tax_rate']=(string)$value->DisplayTaxRate;
                     $tax_rate[$i]['effective_rate']=(string)$value->EffectiveRate;
                     $tax_rate[$i]['tax_rate_status']=(string)$value->Status;
                     $tax_rate[$i]['date_created']=Date('Y-m-d H:i:s'); 
                     $tax_rate[$i]['ip_address']=$this->input->ip_address();
                     $tax_rate[$i]['xero_sync']='1';  
				     $i++;   
		     	}
		        
                
		     } 
		     //complete foreach loop
		     //pass the record inserted in the xero_sync_account table 
             $this->Xero_Sync_mdl->Xero_TaxRate_Sync_Details($tax_rate); 
            
		} 
      }	

  }
 }//end class 
  