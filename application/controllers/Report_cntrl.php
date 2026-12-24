<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_cntrl extends CI_Controller 
{
	function __construct() 
	{
		parent::__construct();
		
		$this->load->model('Report_mdl');
		$this->load->model('Admin_mdl');
		$this->load->library('fetchdataview');
        $this->load->helper('data_load');
		$this->load->database();
	}
	public function delivery_or_pickup_report()
	{
		if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
		{
		  redirect("");
    }
    else
    {
			unset($_SESSION['current_user']);
			$_SESSION["current_user"] = "admin";
          
			if($_POST)
			{ 
				$from_date=$_POST['from_date'];
				$from_date =$from_date.' 00:00:00';
				$to_date  =$_POST['to_date'];
				$to_date =$to_date.' 23:59:00';
				$report_type=$_POST['type'];
				$data['report']=$this->Report_mdl->Fetch_Date_To_Date_Deliver_Pickup_Report($from_date,$to_date,$report_type); 
				$data['from_date'] =$_POST['from_date'];
				$data['to_date']   =$_POST['to_date'];
				$data['type']      =$_POST['type'];

				$data['date_format'] = $this->fetchdataview->get_date_format();
			}	
			else 
			{
				$data['date_format'] = $this->fetchdataview->get_date_format();
			} 

      $data['order_data_all_count']=get_order_data_all_count();
      $data['order_pending_data']=get_order_pending_data();
      $data['order_onroute_data']=get_order_onroute_data();
      $data['order_onrent_data']=get_order_onrent_data();
      $data['order_fault_data']=get_order_fault_data();
      $data['order_on_fault_data']=get_order_on_fault_data();
      $data['order_pickup_data']=get_order_pickup_data();
      $data['order_onpickup_data']=get_order_onpickup_data();
      $data['order_draft_data']=get_order_draft_data();
      $data['order_completed_data']=get_order_completed_data();
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
      
      $this->load->view('layout/admin_header',$data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('report/driver_deliver_or_pickup');
    }
 }
	public function average_deliver_or_pickup_driver()
 	{
    if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
		{
			redirect("");
    }
    else
    {
			unset($_SESSION['current_user']);
			$_SESSION["current_user"] = "admin";
          
			if($_POST)
			{ 
				$from_date=$_POST['from_date'];
				$from_date =$from_date.' 00:00:00';
				$to_date  =$_POST['to_date'];
				$to_date =$to_date.' 23:59:00';
				
				$data['report']=$this->Report_mdl->Fetch_Date_To_Date_Average_Deliver_Pickup_Report($from_date,$to_date); 
				$data['from_date'] =$_POST['from_date'];
				$data['to_date']   =$_POST['to_date'];
				$data['date_format'] = $this->fetchdataview->get_date_format();
			}	
			else 
			{
				$data['date_format'] = $this->fetchdataview->get_date_format();
			} 

			$data['order_data_all_count']=get_order_data_all_count();
			$data['order_pending_data']=get_order_pending_data();
			$data['order_onroute_data']=get_order_onroute_data();
			$data['order_onrent_data']=get_order_onrent_data();
			$data['order_fault_data']=get_order_fault_data();
			$data['order_on_fault_data']=get_order_on_fault_data();
			$data['order_pickup_data']=get_order_pickup_data();
			$data['order_onpickup_data']=get_order_onpickup_data();
			$data['order_draft_data']=get_order_draft_data();
			$data['order_completed_data']=get_order_completed_data();
			$data['notification']=admin_notification($this->session->userdata('id'),'A');
			$data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');

			$this->load->view('layout/admin_header',$data);
			$this->load->view('layout/admin_sidebar');
			$this->load->view('report/average_deliver_or_pickup_driver',$data);
    }  
	}
	public function faulty_report()
	{
	  if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
		{
		  redirect("");
	  }
	  else
	  {
			unset($_SESSION['current_user']);
			$_SESSION["current_user"] = "admin";
	      
			if($_POST)
			{ 
				$from_date=$_POST['from_date'];
				$from_date =$from_date.' 00:00:00';
				$to_date  =$_POST['to_date'];
				$to_date =$to_date.' 23:59:00';
				
				$data['report']=$this->Report_mdl->Fetch_Date_To_Date_Faulty_Report($from_date,$to_date);
	      $data['repair_process_name']=$this->Report_mdl->Fetch_Repair_Process_Name();
				$data['from_date'] =$_POST['from_date'];
				$data['to_date']   =$_POST['to_date'];
				$data['date_format'] = $this->fetchdataview->get_date_format();
			}	
			else 
			{
				$data['date_format'] = $this->fetchdataview->get_date_format();
			} 
			
			$data['order_data_all_count']=get_order_data_all_count();
			$data['order_pending_data']=get_order_pending_data();
			$data['order_onroute_data']=get_order_onroute_data();
			$data['order_onrent_data']=get_order_onrent_data();
			$data['order_fault_data']=get_order_fault_data();
			$data['order_on_fault_data']=get_order_on_fault_data();
			$data['order_pickup_data']=get_order_pickup_data();
			$data['order_onpickup_data']=get_order_onpickup_data();
			$data['order_draft_data']=get_order_draft_data();
			$data['order_completed_data']=get_order_completed_data();
			$data['notification']=admin_notification($this->session->userdata('id'),'A');
			$data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
			$data['repair_process_name']=$this->Report_mdl->Fetch_Repair_Process_Name();
			
			$this->load->view('layout/admin_header',$data);
			$this->load->view('layout/admin_sidebar');
			$this->load->view('report/faulty_report',$data);
	  }  
	}
}	
