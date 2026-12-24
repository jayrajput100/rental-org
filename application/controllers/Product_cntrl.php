<?php
defined('BASEPATH') or exit('No direct script access allowed');
/*require BASEPATH  . '/vendor/autoload.php';
require BASEPATH .'/storage.php';*/
class Product_cntrl extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        //Model
        $this->load->model('Product_mdl');
        $this->load->library('xero');

        //Database
        $this->load->helper('data_load');
        $this->load->model('Notification_mdl');
        $this->load->database();
    }

    //Products Page
    public function products()
    {
        if ($this->session->userdata('username') == "" | $this->session->userdata('email') == "") {
            redirect("");
        } else {
            unset($_SESSION['current_user']);
            $_SESSION["current_user"] = "admin";
            //primary_data
            $data['product_data1'] = $this->Product_mdl->primary_data();
            //scalable value
            $data['product_data2'] = $this->Product_mdl->select_scalable();
            //warehouse data
            $data['product_data3'] = $this->Product_mdl->warehouse_data();
            //purchase account
            $data['purchase_account'] = $this->Product_mdl->xero_purchase_account_data();
            //taxrates
            $data['tax_rates']        = $this->Product_mdl->xero_tax_rate_data();
            $data['purchase_options'] = fetch_optins('Default Purchase Account');
            $data['sale_options']     = fetch_optins('Default Sale Account');

            //display products
            $data['display_data'] = $this->Product_mdl->display_products();

            $data['display_product_item'] = $this->Product_mdl->display_product_item();
            
            //-----Start---For Delete/Update Validation Check-----------------------------
            $data['Check_Product_Item']         = $this->Product_mdl->Check_Product_Item_Mdl();
            $data['Check_Order_Item']           = $this->Product_mdl->Check_Order_Item_Mdl();
            $data['Check_Discount_Method_Item'] = $this->Product_mdl->Check_Discount_Method_Item_Mdl();
            //-----End---For Delete/Update Validation Check-------------------------------

            $data['order_data_all_count'] = get_order_data_all_count();
            $data['order_pending_data']   = get_order_pending_data();
            $data['order_onroute_data']   = get_order_onroute_data();
            $data['order_onrent_data']    = get_order_onrent_data();
            $data['order_fault_data']     = get_order_fault_data();
            $data['order_on_fault_data']  = get_order_on_fault_data();
            $data['order_pickup_data']    = get_order_pickup_data();
            $data['order_onpickup_data']  = get_order_onpickup_data();
            $data['order_draft_data']     = get_order_draft_data();
            $data['order_completed_data'] = get_order_completed_data();
            $data['notification']=admin_notification($this->session->userdata('id'),'A');
            $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');  
            $this->load->view('layout/admin_header', $data);
            $this->load->view('layout/admin_sidebar');
            $this->load->view('product/product_index', $data);

        }
    }
     //Add Products
    public function add_products()
    {
        $product_name = $this->input->post('product_name');
        $data         = $this->Product_mdl->select_product_name($product_name);

        if (!$data == "") 
        {
          $data = 1;
          echo json_encode($data);
        } 
        else 
        {
            $is_scalable_value = $this->input->post('is_scalable_value');

            if ($is_scalable_value == "0") 
            {
              $scalable_value = "";
            }
            else 
            {
              $scalable_value = $this->input->post('scalable_value_json');
            }
             $scalable_id = json_decode($scalable_value, true);
             $scalable_key=array_keys($scalable_id[0]);
             $scalable_value=array_values($scalable_id[0]);
             $scalable_key_implode=implode(",",$scalable_key);
            
            $scalable_key_explode=explode(",",$scalable_key_implode);
            $scalable_key_id=implode("_", $scalable_key_explode);
            
            $scalable = preg_replace('/[^0-9]+/', '',$scalable_key_explode);
            $scalable_data=array_combine($scalable,$scalable_value); 

          
            
           
            $scalable=json_encode($scalable_data);
          
            $data = array("merchant_id" => 1,
                "user_id"                   => $this->session->userdata('id'),
                "category_id"               => $this->input->post('category_id'),
                "subcategory_id"            => $this->input->post('subcategory_id'),
                "product_name"              => $this->input->post('product_name'),
                "product_qty"               => $this->input->post('product_qty'),
                "rent_frequency"            => 30,
                "rent_cost"                 => $this->input->post('rent_cost'),
                "is_scalable"               => $is_scalable_value,
                "scalable_value_json"       => $scalable,
                "remarks"                   => $this->input->post('remarks'),
                "status"                    => $this->input->post('status_value'),
                "date_created"              => Date('Y-m-d H:i:s'),
                "ip_address"                => $this->input->ip_address(),
              
             );

          $insert_id = $this->Product_mdl->insert_products($data);

            $data1 = array("product_barcode" => $this->input->post('product_barcode'),
                "product_inc"                    => $this->input->post('product_inc'),
                "warehouse_id"                   => $this->input->post('warehouse_id'));

            $product_item_array = array();

            foreach ($data1['product_barcode'] as $key => $value) {
                $product_item_array[$key]['product_id']          = $insert_id;
                $product_item_array[$key]['merchant_id']         = 1;
                $product_item_array[$key]['user_id']             = $this->session->userdata('id');
                $product_item_array[$key]['product_barcode']     = $value;
                $product_item_array[$key]['product_inc']         = $data1['product_inc'][$key];
                $product_item_array[$key]['warehouse_id']        = $data1['warehouse_id'][$key];
                $product_item_array[$key]['product_item_status'] = "Available";
                $product_item_array[$key]['date_created']        = Date('Y-m-d H:i:s');
                $product_item_array[$key]['ip_address']          = $this->input->ip_address();
            }
            $this->Product_mdl->insert_products_item($product_item_array);

        if(XERO==1)
        {
            
        
         $access_token=$_SESSION['oauth2']['token'];
         $tenant_id=$_SESSION['oauth2']['tenant_id'];
         if($access_token!='' && $tenant_id!='')
         {
           $config = XeroAPI\XeroPHP\Configuration::getDefaultConfiguration()->setAccessToken($access_token);
           $apiInstance = new XeroAPI\XeroPHP\Api\AccountingApi(
             
            new GuzzleHttp\Client(),
            $config
            );
            $xero_tenant_id = $tenant_id;
           
            $summarize_errors = true; 
            $unitdp = 4; 
            $purchaseDetails = new XeroAPI\XeroPHP\Models\Accounting\Purchase;
            $purchaseDetails->setCoGSAccountCode('300');
            $purchaseDetails->setUnitPrice($this->input->post('rent_cost'));

            $item = new XeroAPI\XeroPHP\Models\Accounting\Item;
            $item->setCode('item_'.rand(0,9999));
            $item->setName($this->input->post('product_name'));
            $item->setDescription($this->input->post('remarks'));
            //
            $item->setInventoryAssetAccountCode('630');
            $item->setPurchaseDetails($purchaseDetails);
         

            $items = new XeroAPI\XeroPHP\Models\Accounting\Items;
            $arr_items = [];
            array_push($arr_items, $item);
            $items->setItems($arr_items);
            try {
                $result = $apiInstance->createItems($xero_tenant_id, $items, $summarize_errors, $unitdp);
               
                
                if(is_object($result))
                {
                  // use this to see the source code if the $format option is "xml"
                     $data=json_decode($result,true);
                     $item_id=$data['Items']['0']['ItemID'];
                     $item_array=array('item_id'=>(string)$item_id, "xero_sync"=>1);
                     $this->Product_mdl->Update_Xero_Response($insert_id,$item_array);
                     echo json_encode($item_id);
                }
               


            } 
            catch (Exception $e) 
            {
                echo json_encode('Exception when calling AccountingApi->createItems: '.$e->getMessage() );
            }  
         }
           

        
        }
      
        }
    }
    //view products
    public function products_view()
    {
        if ($this->session->userdata('username') == "" | $this->session->userdata('email') == "") 
        {
          redirect("");
        } 
        else 
        {
            unset($_SESSION['current_user']);
            $_SESSION["current_user"] = "admin";

            if(!isset($_POST['product_id']) || !isset($_POST['category']))
            redirect(site_url('product/index'));

            $product_id  = $this->input->post('product_id');
            $category_id = $this->input->post('category');

            $data['products_single_data'] = $this->Product_mdl->products_single_data_view($product_id);
            $data['products_item']        = $this->Product_mdl->products_item_view($product_id);
            $data['product_data1']        = $this->Product_mdl->primary_data();
            $data['secondary_data']       = $this->Product_mdl->secondary_data($category_id);
            //scalable value
            $data['product_data2'] = $this->Product_mdl->select_scalable();
            //warehouse data
            $data['product_data3'] = $this->Product_mdl->warehouse_data();
            //scalable value
            $data['product_data2'] = $this->Product_mdl->select_scalable();

            $data['order_data_all_count'] = get_order_data_all_count();
            $data['order_pending_data']   = get_order_pending_data();
            $data['order_onroute_data']   = get_order_onroute_data();
            $data['order_onrent_data']    = get_order_onrent_data();
            $data['order_fault_data']     = get_order_fault_data();
            $data['order_on_fault_data']  = get_order_on_fault_data();
            $data['order_pickup_data']    = get_order_pickup_data();
            $data['order_onpickup_data']  = get_order_onpickup_data();
            $data['order_draft_data']     = get_order_draft_data();
            $data['order_completed_data'] = get_order_completed_data();
            $data['notification']=admin_notification($this->session->userdata('id'),'A');
            $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
            $this->load->view('layout/admin_header', $data);
            $this->load->view('layout/admin_sidebar');
            $this->load->view('product/product_view', $data);

        }
    }

    public function product_add_more()
    {

        if ($this->session->userdata('username') == "" | $this->session->userdata('email') == "") 
        {
          redirect("");
        } 
        else 
        {
            unset($_SESSION['current_user']);
            $_SESSION["current_user"] = "admin";

            if(!isset($_POST['product_id']) || !isset($_POST['category']))
            redirect(site_url('product/index'));

            $product_id = $this->input->post('product_id');
            $category_id = $this->input->post('category');

            $data['products_single_data'] = $this->Product_mdl->products_single_data_view($product_id);

            $data['select_product_item'] = $this->Product_mdl->select_product_item($product_id);

            $data['products_item'] = $this->Product_mdl->products_item_view($product_id);

            //primary_data
            $data['product_data1'] = $this->Product_mdl->primary_data();

            $data['secondary_data'] = $this->Product_mdl->secondary_data($category_id);

            //scalable value
            $data['product_data2'] = $this->Product_mdl->select_scalable();

            //warehouse data
            $data['product_data3'] = $this->Product_mdl->warehouse_data();

            $data['Product_Item_Data'] = $this->Product_mdl->Get_Product_Item_Data_Mdl();

            $data['display_data'] = $this->Product_mdl->display_products();

            $data['order_data_all_count'] = get_order_data_all_count();
            $data['order_pending_data']   = get_order_pending_data();
            $data['order_onroute_data']   = get_order_onroute_data();
            $data['order_onrent_data']    = get_order_onrent_data();
            $data['order_fault_data']     = get_order_fault_data();
            $data['order_on_fault_data']  = get_order_on_fault_data();
            $data['order_pickup_data']    = get_order_pickup_data();
            $data['order_onpickup_data']  = get_order_onpickup_data();
            $data['order_draft_data']     = get_order_draft_data();
            $data['order_completed_data'] = get_order_completed_data();
            $data['notification']=admin_notification($this->session->userdata('id'),'A');
            $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
            $this->load->view('layout/admin_header', $data);
            $this->load->view('layout/admin_sidebar');
            $this->load->view('product/product_addmore', $data);
        }
    }

    //more products item
  public function more_products_item()
  {
    $product_id  = $this->input->post('product_id');

    $data1 = array( "product_barcode" => $this->input->post('product_barcode'),
                    "product_inc"     => $this->input->post('product_inc'),
                    "warehouse_id"    => $this->input->post('warehouse_id'));

    $product_item_array = array();
    
    foreach ($data1['product_barcode'] as $key => $value) 
    {
      $product_item_array[$key]['product_id']          = $product_id;
      $product_item_array[$key]['merchant_id']         = 1;
      $product_item_array[$key]['user_id']             = $this->session->userdata('id');
      $product_item_array[$key]['product_barcode']     = $value;
      $product_item_array[$key]['product_inc']         = $data1['product_inc'][$key];
      $product_item_array[$key]['warehouse_id']        = $data1['warehouse_id'][$key];
      $product_item_array[$key]['product_item_status'] = "Available";
      $product_item_array[$key]['date_created']        = Date('Y-m-d H:i:s');
      $product_item_array[$key]['date_modified']       = Date('Y-m-d H:i:s');
      $product_item_array[$key]['ip_address']          = $this->input->ip_address();
    }
    $data=$this->Product_mdl->Addmore_Products_Mdl($product_id, $product_item_array);
    echo json_encode($data);
  }
    //Secondary List Data
    public function secondary_list()
    {
        $cat_id              = $this->input->post('cat_id');
        $data['category_id'] = $this->Product_mdl->getsecondary($cat_id);
        echo json_encode($data['category_id']);
    }

  public function product_delete_cntrl()
  {
    $delete_id = $this->input->post('delete_id');
    $this->Product_mdl->products_delete_mdl($delete_id);
  }
  //---Start------Product Update Part------------------
  public function products_update()
  {
    if ($this->session->userdata('username') == "" | $this->session->userdata('email') == "") 
    {
      redirect("");
    } 
    else 
    {
      unset($_SESSION['current_user']);
      $_SESSION["current_user"] = "admin";

      if(!isset($_POST['product_id']) || !isset($_POST['category']))
      redirect(site_url('product/index'));

      $product_id  = $this->input->post('product_id');
      $category_id = $this->input->post('category');

      $data['Check_On_Rent'] = $this->Product_mdl->Products_Check_On_Rent_Status($product_id);

      $data['products_single_data'] = $this->Product_mdl->products_single_data_view($product_id);
      $data['products_item']        = $this->Product_mdl->products_item_update($product_id);
      $data['products_onrnt']       = $this->Product_mdl->products_faultyandonrent($product_id);

      //primary_data
      $data['product_data1']  = $this->Product_mdl->primary_data();
      $data['secondary_data'] = $this->Product_mdl->secondary_data($category_id);

      //scalable value
      $data['product_data2']    = $this->Product_mdl->select_scalable();
      $data['purchase_account'] = $this->Product_mdl->xero_purchase_account_data();
      //taxrates
      $data['tax_rates'] = $this->Product_mdl->xero_tax_rate_data();

      //warehouse data
      $data['product_data3']       = $this->Product_mdl->warehouse_data();
      $data['select_product_item'] = $this->Product_mdl->select_product_item($product_id);
      $data['display_data']        = $this->Product_mdl->display_products();

          //-----Start---For Delete/Update Validation Check-----------------------------
      $data['Check_Product_Item']         = $this->Product_mdl->Check_Product_Item_Mdl();
      $data['Check_Order_Item']           = $this->Product_mdl->Check_Order_Item_Mdl();
      $data['Check_Discount_Method_Item'] = $this->Product_mdl->Check_Discount_Method_Item_Mdl();
      //-----End---For Delete/Update Validation Check-------------------------------

      $data['order_data_all_count'] = get_order_data_all_count();
      $data['order_pending_data']   = get_order_pending_data();
      $data['order_onroute_data']   = get_order_onroute_data();
      $data['order_onrent_data']    = get_order_onrent_data();
      $data['order_fault_data']     = get_order_fault_data();
      $data['order_on_fault_data']  = get_order_on_fault_data();
      $data['order_pickup_data']    = get_order_pickup_data();
      $data['order_onpickup_data']  = get_order_onpickup_data();
      $data['order_draft_data']     = get_order_draft_data();
      $data['order_completed_data'] = get_order_completed_data();
      $data['notification']=admin_notification($this->session->userdata('id'),'A');
      $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A'); 

      $this->load->view('layout/admin_header', $data);
      $this->load->view('layout/admin_sidebar');
      $this->load->view('product/product_update', $data);
    }
  }
    public function update_products()
    {
        $product_id   = $this->input->post('product_id');
        $product_name = $this->input->post('product_name');

        $data = $this->Product_mdl->select_products($product_id, $product_name);

        if (!$data == "") 
        {
          $data = 1;
          echo json_encode($data);
        } 
        else 
        {
          $is_scalable_value = $this->input->post('is_scalable_value');

          if ($is_scalable_value == "0") 
          {
            $scalable_value = "";
          }
          else 
          {
            $scalable_value = $this->input->post('scalable_value_json');
          }

          $scalable_id = json_decode($scalable_value, true);
          $scalable_id = json_decode($scalable_value, true);
             $scalable_key=array_keys($scalable_id[0]);
             $scalable_value=array_values($scalable_id[0]);
             $scalable_key_implode=implode(",",$scalable_key);
            
            $scalable_key_explode=explode(",",$scalable_key_implode);
            $scalable_key_id=implode("_", $scalable_key_explode);
            
            $scalable = preg_replace('/[^0-9]+/', '',$scalable_key_explode);
            $scalable_data=array_combine($scalable,$scalable_value);   
            
           $scalable=json_encode($scalable_data);
         
            $data = array("merchant_id" => 1,
                "user_id"                   => $this->session->userdata('id'),
                "category_id"               => $this->input->post('category_id'),
                "subcategory_id"            => $this->input->post('subcategory_id'),
                "product_name"              => $this->input->post('product_name'),
                "product_qty"               => $this->input->post('product_qty'),
                "rent_frequency"            => 30,
                "rent_cost"                 => $this->input->post('rent_cost'),
                "is_scalable"               => $is_scalable_value,
                "scalable_value_json"       => $scalable,
                "remarks"                   => $this->input->post('remarks'),
                "status"                    => $this->input->post('status_value'),
                "date_modified"             => Date('Y-m-d H:i:s'),
                "ip_address"                => $this->input->ip_address());

            //----Start-------------Insert New Product_Item Record-----------------------------------------
            $product_item_array = array();

            if ($this->input->post('product_barcode') != "") 
            {
              $data1 = array( "product_barcode" => $this->input->post('product_barcode'),
                              "product_inc"     => $this->input->post('product_inc'),
                              "warehouse_id"    => $this->input->post('warehouse_id'));

              foreach ($data1['product_barcode'] as $key => $value) 
              {
                $product_item_array[$key]['product_id']          = $product_id;
                $product_item_array[$key]['merchant_id']         = 1;
                $product_item_array[$key]['user_id']             = $this->session->userdata('id');
                $product_item_array[$key]['product_barcode']     = $value;
                $product_item_array[$key]['product_inc']         = $data1['product_inc'][$key];
                $product_item_array[$key]['warehouse_id']        = $data1['warehouse_id'][$key];
                $product_item_array[$key]['product_item_status'] = "Available";
                $product_item_array[$key]['date_created']        = Date('Y-m-d H:i:s');
                $product_item_array[$key]['date_modified']       = Date('Y-m-d H:i:s');
                $product_item_array[$key]['ip_address']          = $this->input->ip_address();
              }
            }
            //----End-------------Insert New Product_Item Record-----------------------------------------
          
            
            //----Start-------------Update Product_Item Record-----------------------------------------
            $Prd_Item_Update_Data = array();

            $Updt_Ary = $this->input->post('Updt_prd_item_id');

            if ($Updt_Ary != "") {
                foreach ($this->input->post('Updt_prd_item_id') as $key => $value) {
                    $Prd_Item_Update_Data[$key]['id']              = $value;
                    $Prd_Item_Update_Data[$key]['product_barcode'] = $this->input->post('Updt_prd_item_ibrcd')[$key];
                    $Prd_Item_Update_Data[$key]['product_inc']     = $this->input->post('Updt_prd_item_inc')[$key];
                    $Prd_Item_Update_Data[$key]['warehouse_id']    = $this->input->post('Updt_prd_item_warehouse')[$key];
                }
            }
            //----End-------------Update Product_Item Record-----------------------------------------

            //----Start-------------Delete Product_Item Record-----------------------------------------
            $Delete_Record_id = $this->input->post('Delete_Record_id');
            //----End-------------Delete Product_Item Record-----------------------------------------
            
            $this->Product_mdl->update_product_data($product_id,$data,$product_item_array,$Prd_Item_Update_Data,$Delete_Record_id);

        }
    }
   //product scalable
    public function add_product_scalable()
    {
     if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
      {
          redirect("");
      }
      else
      {
          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "admin";
          
          $data['product_data']=$this->Product_mdl->select_product_data();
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
          $this->load->view('product/product_scalable');
     } 
    }
    public function add_product_scalable_data()
    {
        $scalable_name=$this->input->post('scalable_name');
        $scalable_name_data= $this->Product_mdl->select_scalable_name($scalable_name);
        $last_sequence= $this->Product_mdl->select_scalable_last_sequence();
       
        @$last_sequence_id=$last_sequence[0]['sequence']+1;
   
        if(!$scalable_name_data=="")
        {
          $scalable_name_data = 1; 
          echo json_encode($scalable_name_data);
        }
        else
        {  
           $scalable_data=array( 
             "merchant_id"   => 1,
             "scalable_name" =>$this->input->post("scalable_name"),
             "remarks"       =>$this->input->post("remarks"),
             "sequence"      =>$last_sequence_id,
             "status"        =>$this->input->post("status"),
             "date_created"  => Date('Y-m-d H:i:s'),
             "user_id"       => $this->session->userdata('id'),
             "ip_address"    => $this->input->ip_address()
           );
            $this->Product_mdl->insert_product_scalable($scalable_data);
         }
    }
    public function faulty_scalable_update()
    {
      $id=$this->input->post('id');
      $scalable_name=$this->input->post('scalable_name');
      $scalable_name_data= $this->Product_mdl->select_faulty_scalable_name_id($id,$scalable_name);

      if(!$scalable_name_data=="")
      {
        $scalable_name_data = 1; 
        echo json_encode($scalable_name_data);
      }
      else
      {
        $scalable_data=array("merchant_id"          => 1,
                             "repair_process_name"  =>$this->input->post("scalable_name"),
                             "remarks"              =>$this->input->post("remarks"),
                             "status"               =>$this->input->post("status"),
                             "date_modified"        => Date('Y-m-d H:i:s'),
                             "user_id"              => $this->session->userdata('id'),
                             "ip_address"           => $this->input->ip_address());
        
        $this->Product_mdl->update_faulty_scalable_tbl($id,$scalable_data);
      }
    }
   public function product_scalable_update()
    {
        $id=$this->input->post('id');
        $scalable_name=$this->input->post('scalable_name');
        $scalable_name_data= $this->Product_mdl->select_scalable_name_id($id,$scalable_name);

        if(!$scalable_name_data=="")
        {
          $scalable_name_data = 1; 
          echo json_encode($scalable_name_data);
        }
        else
        {
             $scalable_data=array( 
             "merchant_id"   => 1,
             "scalable_name" =>$this->input->post("scalable_name"),
             "remarks"       =>$this->input->post("remarks"),
             "status"        =>$this->input->post("status"),
             "date_modified"  => Date('Y-m-d H:i:s'),
             "user_id"       => $this->session->userdata('id'),
             "ip_address"    => $this->input->ip_address()
           );
         $this->Product_mdl->update_product_scalable($id,$scalable_data);
        }
    }
    public function Faulty_status_update()
    {
      if($this->input->post('status_field')==1)
      {
        $status1=0;
      }
      else
      {
        $status1=1;
      }

      $id=$this->input->post('id');
      
      $data=array("status"=> $status1);
  
      $this->Product_mdl->faulty_scalable_status_update($id,$data);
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

        $id=$this->input->post('id');
        $data=array("status"=> $status1);
    
        $this->Product_mdl->product_scalable_status($id,$data);
    } 
    public function product_scalable_delete()
    {
      
        $delete_id=$this->input->post('delete_id');
        $this->Product_mdl->scalable_delete($delete_id);
      
    }
    public function faulty_scalable_delete()
    {
      $delete_id=$this->input->post('delete_id');
      $data=$this->Product_mdl->faulty_scalable_delete($delete_id);

      echo json_encode($data);
    }

    public function product_scalable_sequence()
    {
       if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
      {
          redirect("");
      }
      else
      {
          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "admin";

          $data['product_scalable']=$this->Product_mdl->select_scalable();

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
          $this->load->view('product/scalable_sequence');
      }

    }
    public function faulty_scalable_sequence()
    {
       if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
      {
          redirect("");
      }
      else
      {
          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "admin";
          
          $data['faulty_scalable_name']=$this->Product_mdl->select_faulty_sequence_name();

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
          $this->load->view('product/faulty_sequence');
      }

    }
    public function view_faulty_scalable_modal($id)
    {
      $data['scalable_row'] = $this->Product_mdl->faulty_scalable_name($id);
      $this->load->view('product/faulty_scalable_view_modal',$data);
    }
    public function edit_faulty_scalable_modal($id)
    {
      $data['scalable_row'] = $this->Product_mdl->faulty_scalable_name($id);
      $this->load->view('product/faulty_scalable_edit_modal',$data);
    }

    public function view_product_scalable_modal($id)
    {
      $data['scalable_row'] = $this->Product_mdl->product_scalable_name($id);
      $this->load->view('product/product_scalable_view_modal',$data);
    }
    public function edit_product_scalable_modal($id)
    {
      $data['product_data']=$this->Product_mdl->select_product_data();
      $data['scalable_row'] = $this->Product_mdl->product_scalable_name($id);
      $this->load->view('product/product_scalable_edit_modal',$data);
    }
    public function product_faultyscalable_index()
    {
     if($this->session->userdata('username')=="" | $this->session->userdata('email')=="")
      {
          redirect("");
      }
      else
      {
          unset($_SESSION['current_user']);
          $_SESSION["current_user"] = "admin";
          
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
          $this->load->view('product/product_faultyscalable');
     } 
    }
    public function add_faulty_scalable_data()
    {
      $scalable_name=$this->input->post('scalable_name');
      $scalable_name_data= $this->Product_mdl->select_faulty_scalable_name($scalable_name);

      $max_sequence= $this->Product_mdl->select_max_sequence_faulty_scalable();

      if(!$scalable_name_data=="")
      {
        $scalable_name_data = 1; 
        echo json_encode($scalable_name_data);
      }
      else
      {  
         $scalable_data=array( 
           "merchant_id"    => 1,
           "repair_process_name" =>$this->input->post("scalable_name"),
           "sequence"       =>$max_sequence[0]['id'],
           "remarks"        =>$this->input->post("remarks"),
           "status"         =>$this->input->post("status"),
           "date_created"   => Date('Y-m-d H:i:s'),
           "date_modified"  => Date('Y-m-d H:i:s'),
           "user_id"        => $this->session->userdata('id'),
           "user_type"      => 'Admin',
           "ip_address"     => $this->input->ip_address()
         );
         $this->Product_mdl->insert_faulty_scalable($scalable_data);
       }
    }
    public function tax_rate()
    {
        $key  = $_POST['key1'];
        $json = $this->Product_mdl->xero_fetch_tax_rate_from_account_type($key);
        echo json_encode($json);

    }
    public function faulty_products_load()
    {
        if ($this->session->userdata('username') == "" | $this->session->userdata('email') == "") {
            redirect("");
        } else {
            unset($_SESSION['current_user']);
            $_SESSION["current_user"] = "admin";

            $data['display_faulty_data'] = $this->Product_mdl->display_faulty_products();

            $data['order_data_all_count'] = get_order_data_all_count();
            $data['order_pending_data']   = get_order_pending_data();
            $data['order_onroute_data']   = get_order_onroute_data();
            $data['order_onrent_data']    = get_order_onrent_data();
            $data['order_fault_data']     = get_order_fault_data();
            $data['order_on_fault_data']  = get_order_on_fault_data();
            $data['order_pickup_data']    = get_order_pickup_data();
            $data['order_onpickup_data']  = get_order_onpickup_data();
            $data['order_draft_data']     = get_order_draft_data();
            $data['order_completed_data'] = get_order_completed_data();
            $data['notification']=admin_notification($this->session->userdata('id'),'A');
            $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
            $this->load->view('layout/admin_header', $data);
            $this->load->view('layout/admin_sidebar');
            $this->load->view('product/products_faulty', $data);
        }
    }
    public function Make_Product_Available_Cntrl()
    {
        $order_id    = $this->input->post('order_id');
        $product_id  = $this->input->post('product_id');
        $prd_item_id = $this->input->post('prd_item_id');
        $prd_barcode = $this->input->post('prd_barcode');

        print_r($this->Product_mdl->Make_Product_Available_Mdl($order_id, $product_id, $prd_item_id, $prd_barcode));
    }
    public function products_faulty_view()
    {
        if ($this->session->userdata('username') == "" | $this->session->userdata('email') == "") 
        {
            redirect("");
        } 
        else 
        {
            unset($_SESSION['current_user']);
            $_SESSION["current_user"] = "admin";

            if(!isset($_POST['product_id']) || !isset($_POST['category_id']) || !isset($_POST['product_item_id']))
            redirect(site_url('product/faultyproducts'));


            $product_id      = $this->input->post('product_id');
            $category_id     = $this->input->post('category_id');
            $product_item_id = $this->input->post('product_item_id');

            //--------------------------------------------------------------------------------------
            $dt['TP_Record'] = $this->Product_mdl->products_faulty_data_view($product_id, $product_item_id);

            $ord_id = $dt['TP_Record'][0]['order_id'];
            $flt_id = $dt['TP_Record'][0]['faulty_id'];
            $prd_id = $dt['TP_Record'][0]['product_id'];
            $pii_id = $dt['TP_Record'][0]['prd_item_id'];

            $data['prd_repair_log'] = $this->Product_mdl->prd_repair_log_data($ord_id, $flt_id, $prd_id, $pii_id);
            //--------------------------------------------------------------------------------------

            $data['products_single_data'] = $this->Product_mdl->products_faulty_data_view($product_id, $product_item_id);
            $data['product_data']         = $this->Product_mdl->primary_data();
            $data['secondary_data']       = $this->Product_mdl->secondary_data($category_id);
            $data['dynamic_data']         = $this->Product_mdl->select_dynamic_repair_process();

            $data['order_data_all_count'] = get_order_data_all_count();
            $data['order_pending_data']   = get_order_pending_data();
            $data['order_onroute_data']   = get_order_onroute_data();
            $data['order_onrent_data']    = get_order_onrent_data();
            $data['order_fault_data']     = get_order_fault_data();
            $data['order_on_fault_data']  = get_order_on_fault_data();
            $data['order_pickup_data']    = get_order_pickup_data();
            $data['order_onpickup_data']  = get_order_onpickup_data();
            $data['order_draft_data']     = get_order_draft_data();
            $data['order_completed_data'] = get_order_completed_data();
            $data['notification']=admin_notification($this->session->userdata('id'),'A');
            $data['admin_driver_notification']=admin_driver_notification($this->session->userdata('id'),'A');
            $this->load->view('layout/admin_header', $data);
            $this->load->view('layout/admin_sidebar');
            $this->load->view('product/products_faulty_view', $data);
        }
    }
    public function product_repair_cntrl()
    {
        $product_id      = $this->input->post('product_id');
        $product_item_id = $this->input->post('product_item_id');
        $order_id        = $this->input->post('order_id');
        $faulty_id       = $this->input->post('faulty_id');
        $json_value      = $this->input->post('json_value');
        $item_status     = $this->input->post('item_status');

        $this->Product_mdl->product_repair_mdl($product_id, $product_item_id, $order_id, $faulty_id, $json_value, $item_status);
    }
    public function fetch_hospital_name()
    {
       $product_item_id = $this->input->post('product_item_id');
       $get_hosp_name=$this->Product_mdl->return_hosp_name_mdl($product_item_id);
       print_r($get_hosp_name); 
    }
    public function scalable_sequence_id()
    { 
       $scalable_value=$this->input->post('scalable_value');

       $this->Product_mdl->scalable_sequence_update($scalable_value);
    }
    public function faulty_scalable_sequence_id()
    { 
       $scalable_value=$this->input->post('scalable_value');
       $get_hosp_name=$this->Product_mdl->faulty_scalable_sequence_update($scalable_value);
    }
    public function fetch_barcode_value()
    {
         $product_item_id=$this->input->post('product_item_id');
         $fetch_barcode_value=$this->Product_mdl->fetch_barcode_value($product_item_id);
         echo $fetch_barcode_value;
         
    }
    public function update_item_count()
    {
        $product_count_item_data=$this->Product_mdl->update_item_count();
        $product_item_data=$this->Product_mdl->All_Product_Item();
        //Update All Value To Item_Count=0 First
        foreach ($product_item_data as $key => $value) 
        {
           $this->Product_mdl->update_product($value['id']);
        }
        foreach ($product_count_item_data as $key => $value) 
        {
          $this->Product_mdl->update_product_item_count($value['id'],$value['item_count']);   
        }

    }
     public function fetch_product_update_modal($id)
    {
      $data['item_row'] = $this->Product_mdl->fetch_product_update_modal($id);
      $data['product_data3'] = $this->Product_mdl->warehouse_data();
      $this->load->view('product/fetch_product_update_modal',$data);
    }
    public function update_product_barcode()
    {
        $product_item_id=$this->input->post('product_item_id');
        $data['product_barcode']=$this->input->post('product_barcode');
        $data['product_inc']=$this->input->post('product_inc');
        $data['warehouse_id']=$this->input->post('warehouse_id');
        // check the barcode first unique or not
        $duplicate_barcode_check=$this->Product_mdl->check_duplicate_barcode($data['product_barcode'],$product_item_id);
        if($duplicate_barcode_check==0)
        {
          $this->Product_mdl->Update_Product_Item($product_item_id,$data);
          echo json_encode('1');    
        }
        else
        {
            echo json_encode('0');
        }    
        


    }
    
   
     public function Delete_Product_Barcode()
      {
        $used_qty= $this->input->post('used_qty');
        $product_item_id=$this->input->post('product_item_id');
        if($used_qty>0)
        {
           $data = array("delete_barcode" => 1,"product_item_delete_status"=>"Removed");
           $this->Product_mdl->Update_Product_Item($product_item_id,$data);
           echo json_encode('1'); 

        }
        else
        { 
           $this->Product_mdl->products_barcode_delete($product_item_id);
           echo json_encode('1');  
        }   
      }
  public function Restore_Product_Barcode()
  {
     $product_item_id=$this->input->post('product_item_id');
     $data = array("delete_barcode" => 0,"product_item_delete_status"=>"Restored");
     $this->Product_mdl->Update_Product_Item($product_item_id,$data);
     echo json_encode('1'); 
  }  
}
