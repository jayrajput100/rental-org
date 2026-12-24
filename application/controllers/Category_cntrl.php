<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Category_cntrl extends CI_Controller 
{
	function __construct() 
	{
    parent::__construct();

    $this->load->helper('data_load');

    $this->load->model('Category_mdl');
	$this->load->database();
	$this->load->model('Notification_mdl');

	}
	public function primary_category()
	{
		if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
		{
			redirect("");
		}
		else
		{
			unset($_SESSION['current_user']);
			$_SESSION["current_user"] = "admin";

			$data['secondary_cat'] = $this->Category_mdl->select_secondary();
			$data['product_cat'] = $this->Category_mdl->product_category();
			$data['discount_cat'] = $this->Category_mdl->discount_category();
			$data['pri_cat'] = $this->Category_mdl->display_category();

			//---Start---Validate Delete/Update Items-------------------------
			$data['Check_Secondary_Category'] = $this->Category_mdl->Check_Secondary_Category_Mdl();
			$data['Check_Products'] = $this->Category_mdl->Check_Products_Mdl();
			$data['Check_Discount_Method'] = $this->Category_mdl->Check_Discount_Method_Mdl();
			//---End---Validate Delete/Update Items---------------------------
			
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

			$this->load->view('category/primarycategory_index',$data);
		}
	}
	public function Primary_Category_Add_Cntrl()
	{
		$p_cat_name=$this->input->post('cat_name');
	    $p_cat_data= $this->Category_mdl->Select_P_Category_Name($p_cat_name);

	    if(!$p_cat_data=="")
	    {
	      $p_cat_data = 1; 
	      echo json_encode($p_cat_data);
	    }
	    else
	    {
	    	if($this->input->post('status')==1)
		  	{
		  		$status=1;
		  	}
		  	else
		  	{
		  		$status=0;
		  	}

				$data=array("merchant_id"   => 1,
					   				"cat_name"      => $this->input->post('cat_name'),
					   				"remarks"       => $this->input->post('remarks'),
					   				"status"        => $status,
		                "date_created"  => Date('Y-m-d H:i:s'),
		                "user_id"       => $this->session->userdata('id'),
		                "ip_address"    => $this->input->ip_address());

		   	$this->Category_mdl->Primary_Category_Add_Mdl($data);
	    }
	}

	public function Primary_Category_Update_Cntrl()
	{
		$p_cat_id = $this->input->post('cat_id');
 		$p_cat_name  = $this->input->post('cat_name1');
		$p_cat_data= $this->Category_mdl->Select_P_Category_Name_Update($p_cat_id,$p_cat_name);

		if(!$p_cat_data=="")
		{
			$p_cat_data = 1; 
			echo json_encode($p_cat_data);
		}
		else
		{
			$data=array("merchant_id"   => 1,	  		
									"cat_name"      => $this->input->post('cat_name1'),
									"remarks"       => $this->input->post('remarks1'),
									"status"        => $this->input->post('status1'),
									"date_modified" => Date('Y-m-d H:i:s'),
									"user_id"       => $this->session->userdata('id'),
									"ip_address"    => $this->input->ip_address());

			$this->Category_mdl->Primary_Category_Update_Mdl($p_cat_id,$data);
		}
	}
	public function status_update()
	{
		if($this->input->post('status_field')==1)
		{
			$status1=0;
		}
		else
		{
			$status1=1;
		}

		$cat_id=$this->input->post('cat_id');
		$data=array("status"=> $status1);

		$primary['secondary_cat'] = $this->Category_mdl->select_secondary();

		$this->Category_mdl->pcategory_status($cat_id,$data);

		redirect('primarycategory/index'); 
	}
	public function primary_delete()
	{
		$delete_id=$this->input->post('delete_id');
		$this->Category_mdl->pcategory_delete($delete_id);
	}
	public function secondary_category()
	{
		if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
		{
			redirect("");
		}
		else
		{
			unset($_SESSION['current_user']);
			$_SESSION["current_user"] = "admin";

			$data['secondary_cat'] = $this->Category_mdl->select_secondary();
			$data['primary_cat']   = $this->Category_mdl->select_category();
			$data['product_secondary_cat']=$this->Category_mdl->product_secondary_category();
			$data['discount_secondary_cat']=$this->Category_mdl->discount_secondary_category();

			//---Start---Validate Delete/Update Items-------------------------
			$data['Check_Secondary_Category'] = $this->Category_mdl->Check_Secondary_Category_Mdl();
			$data['Check_Products'] = $this->Category_mdl->Check_Products_Mdl();
			$data['Check_Discount_Method'] = $this->Category_mdl->Check_Discount_Method_Mdl();
			//---End---Validate Delete/Update Items---------------------------
		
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

			$this->load->view('category/secondarycategory_index',$data);
		}
	}
	public function Secondry_Category_Add_Cntrl()
	{
	  $s_cat_name=$this->input->post('cat_name');
      $s_cat_data= $this->Category_mdl->Select_S_Category_Name($s_cat_name);

	    if(!$s_cat_data=="")
	    {
	      $s_cat_data = 1; 
	      echo json_encode($s_cat_data);
	    }
	    else
	    {
	    	if($this->input->post('status')==1)
			{
				$status=1;
			}
			else
			{
				$status=0;
			}

			$data=array("merchant_id"   => 1,
				        "scat_name" 	=> $this->input->post('cat_name'),
						"cat_id"    	=> $this->input->post('category'),
						"remarks"  		=> $this->input->post('remarks'),
						"status"   		=> $status,
						"date_created"  => Date('Y-m-d H:i:s'),
						"user_id" 		=> $this->session->userdata('id'),
						"ip_address"    => $this->input->ip_address());

				$this->Category_mdl->Secondry_Category_Add_Mdl($data);
	    }
	}
	public function Secondry_Category_Update_Cntrl()
	{
		$s_cat_id = $this->input->post('s_cat_id');	
   	    $s_cat_name  = $this->input->post('s_cat_name');

		$s_cat_data= $this->Category_mdl->Select_S_Category_Name_Update($s_cat_id,$s_cat_name);

		if(!$s_cat_data=="")
		{
			$s_cat_data = 1; 
			echo json_encode($s_cat_data);
		}
		else
		{
		    $secondary_data=array("merchant_id"    => 1,	  		
								  "scat_name"      => $this->input->post('s_cat_name'),
								  "cat_id"         => $this->input->post('category'),
								  "remarks"        => $this->input->post('remarks1'),
								  "status"         => $this->input->post('status1'),
								  "date_modified"  => Date('Y-m-d H:i:s'),
								  "user_id"        => $this->session->userdata('id'),
								  "ip_address"     => $this->input->ip_address());

			$this->Category_mdl->Secondry_Category_Update_Mdl($s_cat_id,$secondary_data);
		}
	}
	public function secondary_status_update()
	{
		if($this->input->post('status_field')==1)
		{
			$status1=0;
		}
		else
		{
			$status1=1;
		}

		$cat_id=$this->input->post('cat_id');

		$data=array("status"=> $status1);

		$this->Category_mdl->secondary_category_status($cat_id,$data);
		redirect('secondarycategory/index');
	}
	public function secondary_delete()
	{
		$delete_id=$this->input->post('delete_id');
		$this->Category_mdl->secondary_category_delete($delete_id);
	}
	public function primary_category_modal($id)
	{
	  $data['cat_row'] = $this->Category_mdl->primary_category_name($id);
	  $this->load->view('category/primarycategory_modal',$data);
	}
	public function primary_category_edit_modal($id)
	{
	  $data['cat_row'] = $this->Category_mdl->primary_category_name($id);
	  $this->load->view('category/primarycategory_edit_modal',$data);
	}
	public function secondary_category_modal($id)
	{
	  $data['cat_row'] = $this->Category_mdl->secondary_cat_name($id);
	  $this->load->view('category/secondarycategory_modal',$data); 
	}
	public function secondary_category_edit_modal($id)
	{	  
	    $data['cat_row'] = $this->Category_mdl->secondary_cat_name($id);
	    $data['primary_cat']   = $this->Category_mdl->select_category();
	    $this->load->view('category/secondarycategory_edit_modal',$data);
	}
}	
?>