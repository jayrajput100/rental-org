<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice_cntrl extends CI_Controller 
{

  function __construct() 
  {
      parent::__construct();
       //Model
      $this->load->model('Invoice_mdl');
      $this->load->library('xero');
      $this->load->library('xerooauth');
      $this->load->library('oauthsimple');
      $this->load->database();
    //load the library of excel 
  
    //Database
    
  }

  public function xero_invoice_auto_generate()
  {
    $invoice_all_data=$this->Invoice_mdl->invoice_all_data();
    
    $count_invoice=$this->db->count_all('invoice');
    //stpe: 1 fetch the bill date from setting table
   
    
    $bill_day=$this->Invoice_mdl->fetch_bill_date();

    $bill_month=date('m');
    $bill_year=date('Y');
    $bill_date=$bill_year.'-'.$bill_month.'-'.$bill_day; 
    $fetch_all_settings=$this->Invoice_mdl->fetch_all_settings();      
    $xero_key=$this->Invoice_mdl->fetch_key_data();
    $xero_secret=$this->Invoice_mdl->fetch_secret_data();

    //stpe:2 fetch the from date to to date 
    $d = new DateTime($bill_date);
    $d->modify('-1 month');
    $c_date=$d->format('Y-m-d');
    $c = new DateTime($c_date);
    $c->modify('-1 day'); 
    $d = new DateTime($bill_date);
    $d->modify('-2 days');

    $from_date=$c->format('Y-m-d');
    $to_date=$d->format('Y-m-d');
    
    $all_invoice_order=$this->Invoice_mdl->fetch_all_order_between_two_dates($from_date,$to_date); 
    
    foreach ($all_invoice_order as $key => $value) 
    { 

      //hospital wise condition 
      if($value['invoice_terms']=='H')
      {
        //invoice due date
        $payment_terms=$value['payment_terms']; 
         
        if($value['order_status']=='OnRent')
        { 
          $inv_due = new DateTime($bill_date);
        }
        else
        {
          $inv_due = new DateTime($bill_date);
        }

        //step:5 how many day takes for rent  calculation 
        
        $inv_due->modify('+'.$payment_terms.' days');
        $inv_due_date=$inv_due->format('Y-m-d');   

        $hospital_array[$value['hospital_id']][$key]['order_id']=$value['id'];
        $hospital_array[$value['hospital_id']][$key]['ward_id']=$value['ward_id'];
        $hospital_array[$value['hospital_id']][$key]['patient_name']=$value['p_firstname'].' '.$value['p_lastname'];

        $hospital_array[$value['hospital_id']][$key]['invoice_no']=$fetch_all_settings[7]['option_value'].rand(0,9090909);
        $hospital_array[$value['hospital_id']][$key]['hospital_id']=$value['hospital_id']; 
        $hospital_array[$value['hospital_id']][$key]['patient_mrn_number']=$value['p_contactno'];
        $hospital_array[$value['hospital_id']][$key]['xero_customer_id']=$value['contact_id'];
        $hospital_array[$value['hospital_id']][$key]['invoice_date']=$bill_date;
        $hospital_array[$value['hospital_id']][$key]['invoice_duedate']=$inv_due_date;
        $hospital_array[$value['hospital_id']][$key]['invoice_type']=$fetch_all_settings[2]['option_value'];
        $hospital_array[$value['hospital_id']][$key]['invoice_line_amount_types']=$fetch_all_settings[6]['option_value'];
        $hospital_array[$value['hospital_id']][$key]['order_item']=$value['order_item'];

        $hospital_array[$value['hospital_id']][$key]['order_status']=$value['order_status'];
        $hospital_array[$value['hospital_id']][$key]['order_deliver_datetime']=$value['order_deliver_datetime'];
        $hospital_array[$value['hospital_id']][$key]['order_pickup_datetime']=$value['order_pickup_datetime'];
        // add new three column in invoice table

        $hospital_array[$value['hospital_id']][$key]['hospital_invoice_terms']=$value['invoice_terms'];
        $hospital_array[$value['hospital_id']][$key]['hospital_address']=$value['address'];
        $hospital_array[$value['hospital_id']][$key]['hospital_attn_name']=$value['hospital_attn_name'];
      }
      //else condition for ward wise conditions 
      elseif ($value['invoice_terms']=='W') 
      {
        //invoice due date
        $payment_terms=$value['payment_terms']; 

        if($value['order_status']=='OnRent')
        { 
          $inv_due = new DateTime($bill_date);
        }
        else
        {
          $inv_due = new DateTime($bill_date);
        }
          //step:5 how many day takes for rent  calculation 
          $order_id =$value['id'];
         
          if($value['order_status']=='OnRent')
          {
            $rent_date=$value['order_deliver_datetime'];
            
            // check the rent date  if date rent date is smaller then from date
            $s_date=new DateTime($from_date);
            $s_date= $s_date->format('Y-m-d');
            $s_date=new DateTime($s_date);
            
            $createDate = new DateTime($rent_date);
            $date1 = $createDate->format('Y-m-d');
            $date1 = new DateTime($date1);
            $date2 = new DateTime($to_date);
            if($date1 < $s_date)
            {
              $rent_date=$from_date; 
            } 
            $createDate = new DateTime($rent_date);
            $date1 = $createDate->format('Y-m-d');
            $date1 = new DateTime($date1); 
            $days  = $date2->diff($date1)->format('%a');
            $order_status='OnRent';
          }
          else
          {
            $rent_date=$value['order_pickup_datetime'];
            $createDate = new DateTime($rent_date);
            $com_date = $createDate->format('Y-m-d');
            $date1 = new DateTime($from_date);
            $date2 = new DateTime($com_date);
            $days  = $date2->diff($date1)->format('%a');
            $order_status='Completed';
          }    

          $inv_due->modify('+'.$payment_terms.' days');
          $inv_due_date=$inv_due->format('Y-m-d');   

          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['order_id']=$value['id'];
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['ward_id']=$value['ward_id'];
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['patient_name']=$value['p_firstname'].' '.$value['p_lastname'];
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['invoice_no']=$fetch_all_settings[7]['option_value'].rand(0,9090909);
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['hospital_id']=$value['hospital_id']; 
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['xero_customer_id']=$value['contact_id'];
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['invoice_date']=$bill_date;
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['invoice_duedate']=$inv_due_date;
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['invoice_type']=$fetch_all_settings[2]['option_value'];
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['invoice_line_amount_types']=$fetch_all_settings[6]['option_value'];
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['patient_mrn_number']=$value['p_contactno'];
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['days']=$days;
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['order_item']=$value['order_item'];

          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['bill_duration_from']=($value['order_status']=='OnRent')?$rent_date:$from_date;
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['bill_duration_to']=($value['order_status']=='OnRent')?$to_date:$com_date;

          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['hospital_invoice_terms']=$value['invoice_terms'];
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['hospital_address']=$value['address'];
          $ward_array[$value['hospital_id']][$value['ward_id']][$key]['ward_nums_name']= $value['nums_name'];
        }
     }
     $i=0;
     
     //hospital wise order in db
     foreach ($hospital_array as $key => $value) 
     {
      $hospital_invoice[$i]['invoice_no']=$fetch_all_settings[7]['option_value'].rand(0,9090909);
      
      foreach ($value as $k => $v) 
      {
        $hospital_invoice[$i]['hospital_id']=$v['hospital_id'];
        $hospital_invoice[$i]['xero_customer_id']=$v['xero_customer_id'];
        $hospital_invoice[$i]['invoice_date']=$v['invoice_date'];
        $hospital_invoice[$i]['invoice_duedate']=$v['invoice_duedate'];
        $hospital_invoice[$i]['invoice_type']=$v['invoice_type'];
        $hospital_invoice[$i]['invoice_line_amount_types']=$v['invoice_line_amount_types'];

        // Add New 3 Column After New Invoice generation
        $hospital_invoice[$i]['hospital_invoice_terms']=$v['hospital_invoice_terms']; 
        $hospital_invoice[$i]['hospital_address']=$v['hospital_address'];
        $hospital_invoice[$i]['hospital_attn_name']=$v['hospital_attn_name'];

        $hospital_invoice[$i]['subtotal']='';
        $hospital_invoice[$i]['r_tax_amount']='';
        $hospital_invoice[$i]['grand_total']='';
        $hospital_invoice[$i]['xero_sync_status']=0;
      }
      $hospital_invoice_id=$this->Invoice_mdl->insert_invoice_data($hospital_invoice[$i]);
      
      $product_subtotal1=0;
      
      foreach ($value as $k2 => $v5) 
      {
        if($v5['order_status']=='OnRent')
         {
            $rent_date=$v5['order_deliver_datetime'];
            
            // check the rent date  if date rent date is smaller then from date
            $s_date=new DateTime($from_date);
            $s_date= $s_date->format('Y-m-d');
            $s_date=new DateTime($s_date);
              
            $createDate = new DateTime($rent_date);
            $date1 = $createDate->format('Y-m-d');
            $date1 = new DateTime($date1);
            $date2 = new DateTime($to_date);
            
            if($date1 < $s_date)
            {
              $rent_date=$from_date; 
            } 

            $createDate = new DateTime($rent_date);
            $date1 = $createDate->format('Y-m-d');
            $date1 = new DateTime($date1); 
            $days  = $date2->diff($date1)->format('%a');
            $order_status='OnRent';
          }
          else
          {
            $rent_date=$v5['order_pickup_datetime'];
            $createDate = new DateTime($rent_date);
            $com_date = $createDate->format('Y-m-d');
            $date1 = new DateTime($from_date);
            $date2 = new DateTime($com_date);
            $days  = $date2->diff($date1)->format('%a');
            $order_status='Completed';
          } 
          foreach ($v5['order_item'] as $k5 => $v2) 
          {
            foreach (json_decode($v2['product_item_id']) as $key => $v34) 
             {      
                $fetch_barcode=$this->Invoice_mdl->order_barcode($v34);   
               
                if($key==0)
                {

                  if(isset($fetch_barcode))
                  {
                    $str=$fetch_barcode;
                  }  
                  else
                  {
                     $str="";
                  }
                  
                }
                else
                {
                  $str.=','.$fetch_barcode;
                } 
              }

              $hospital_invoice_item['invoice_id']=$hospital_invoice_id;
              $hospital_invoice_item['order_id']=$v5['order_id'];
              $hospital_invoice_item['ward_id']=$v5['ward_id'];
              $hospital_invoice_item['patient_name']=$v5['patient_name'];
              $hospital_invoice_item['bill_duration_from']=($v5['order_status']=='OnRent')?$rent_date:$from_date;
              $hospital_invoice_item['bill_duration_to']=($v5['order_status']=='OnRent')?$to_date:$com_date;
              $hospital_invoice_item['product_id']=$v2['product_id'];
              $hospital_invoice_item['product_name']=$v2['product_name'];
              $hospital_invoice_item['rent_days']=$days;
              $hospital_invoice_item['product_code']=$v2['product_code'];
              $hospital_invoice_item['product_barcode']=$str;
              $hospital_invoice_item['product_qty']=$v2['product_qty'];
              $hospital_invoice_item['product_price']=$v2['rent_cost'];
              $hospital_invoice_item['patient_mrn_number']=$v5['patient_mrn_number'];
              $hospital_invoice_item['product_subtotal']=($v2['rent_cost'] * $v2['product_qty'] * $days);
              $product_subtotal1 +=($v2['rent_cost'] * $v2['product_qty'] * $days);
              $hospital_invoice_items=$this->Invoice_mdl->insert_invoice_items_data($hospital_invoice_item);

             
            }
            $update_array=array('subtotal'=>$product_subtotal1,'grand_total'=>$product_subtotal1);
            $this->Invoice_mdl->Update_Xero_Response($hospital_invoice_id,$update_array); 
            //update hospital invoice subtotal and grand total
          }   
        $i++;
      }
      //completed hospital wise array 

      //ward wise array started 
      $j=0;
      foreach ($ward_array as $key => $v3) 
      { 
         
       $wad_subtotal=0; 
      
        foreach ($v3 as $k => $v) 
        {
          foreach ($v as $key => $value) 
          {
            $ward_invoice[$j]['invoice_no']=$fetch_all_settings[7]['option_value'].rand(0,9090909);
            $ward_invoice[$j]['hospital_id']=$value['hospital_id'];
            $ward_invoice[$j]['xero_customer_id']=$value['xero_customer_id'];
            $ward_invoice[$j]['invoice_date']=$value['invoice_date'];
            $ward_invoice[$j]['invoice_duedate']=$value['invoice_duedate'];
            $ward_invoice[$j]['invoice_type']=$value['invoice_type'];
            $ward_invoice[$j]['invoice_line_amount_types']=$value['invoice_line_amount_types'];
            $ward_invoice[$j]['hospital_invoice_terms']=$value['hospital_invoice_terms'];
            $ward_invoice[$j]['hospital_address']=$value['hospital_address'];
            $ward_invoice[$j]['ward_nums_name']= $value['ward_nums_name'];
            $ward_invoice[$j]['subtotal']='';
            $ward_invoice[$j]['r_tax_amount']='';
            $ward_invoice[$j]['grand_total']='';
            $ward_invoice[$j]['xero_sync_status']=0;
          }

          $ward_invoice_id=$this->Invoice_mdl->insert_invoice_data($ward_invoice[$j]);  
          
          //ward invoice items 
 
          foreach ($v as $key => $value) 
          {

            foreach ($value['order_item'] as $WI => $WIV) 
            { 

              foreach (json_decode($WIV['product_item_id']) as $key => $v123) 
              {      
                $fetch_barcode=$this->Invoice_mdl->order_barcode($v123);   
                   
                if($key==0)
                {

                 // $str=isset($fetch_barcode)?$fetch_barcode:'';
                  if(isset($fetch_barcode))
                  {
                    $str=$fetch_barcode;
                  }  
                  else
                  {
                     $str="";
                  }
                }
                else
                {
                  $str.=','.$fetch_barcode;
                } 
              }

              $ward_invoice_item['invoice_id']=$ward_invoice_id;
              $ward_invoice_item['order_id']=$value['order_id'];
              $ward_invoice_item['ward_id']=$value['ward_id'];
              $ward_invoice_item['patient_name']=$value['patient_name'];
              $ward_invoice_item['bill_duration_from']=$value['bill_duration_from'];
              $ward_invoice_item['bill_duration_to']=$value['bill_duration_to'];
              $ward_invoice_item['product_id']=$WIV['product_id'];
              $ward_invoice_item['product_name']=$WIV['product_name'];
              $ward_invoice_item['rent_days']=$value['days'];
              $ward_invoice_item['product_code']=$WIV['product_code'];
              $ward_invoice_item['product_barcode']=$str;
              $ward_invoice_item['product_qty']=$WIV['product_qty'];
              $ward_invoice_item['product_price']=$WIV['rent_cost'];
              $ward_invoice_item['patient_mrn_number']=$value['patient_mrn_number'];
              
              $ward_invoice_item['product_subtotal']=($WIV['rent_cost'] * $WIV['product_qty'] * $value['days']);

              $ward_invoice_items=$this->Invoice_mdl->insert_invoice_items_data($ward_invoice_item);
             
              $wad_subtotal += $ward_invoice_item['product_subtotal'];
              
            }
             
          }
          $update_array=array('subtotal'=>$wad_subtotal,'grand_total'=>$wad_subtotal);
          
             $this->Invoice_mdl->Update_Xero_Response($ward_invoice_id,$update_array); 
             $wad_subtotal=0; 
             $j++;
       
      }
    }
    //completed ward wise array 
    
    $this->load->library('excel');

    //load our new PHPExcel library
    $invoice_all_data=$this->Invoice_mdl->Fetch_All_Record_In_Invoice_For_Xero($bill_date);
   
    foreach ($invoice_all_data as $key => $value) 
    {
      
          $objPHPExcel = new Excel();
          $grand_total=0;              
          $objPHPExcel->setActiveSheetIndex(0);
          $final_rowcount;
          $date = date_create($value['invoice_date']);
          $date1=date_create($value['invoice_duedate']);
          $objDrawing = new PHPExcel_Worksheet_Drawing();
          $objDrawing->setName('Logo');
          $objDrawing->setDescription('Logo');
          $logo1 = 'asset/img/logo_web.png'; // Provide path to your logo file
          $objDrawing->setPath($logo1);
          //setOffsetY has no effect
          $objPHPExcel->getActiveSheet()->mergeCells('A1:B1');
          $objPHPExcel->getActiveSheet()->mergeCells('A2:B2');
          $objPHPExcel->getActiveSheet()->mergeCells('A3:B3');
          $objPHPExcel->getActiveSheet()->mergeCells('A4:B4');
          $objPHPExcel->getActiveSheet()->mergeCells('A1:A4');
          $objPHPExcel->getActiveSheet()->mergeCells('B1:B4');
          $objDrawing->setCoordinates('A1');
          $objDrawing->setHeight(75); // logo height
          $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
          
              
           $phpColor = new PHPExcel_Style_Color();
           $phpColor->setRGB('FF0000'); 
           $objPHPExcel->getActiveSheet()->setTitle('Invoice Summery');
           $objPHPExcel->getActiveSheet()->setCellValue('C1', 'JB Medical Equipment');
           $objPHPExcel->getActiveSheet()->mergeCells('C1:K1');
           $objPHPExcel->getActiveSheet()->getStyle('C1')->getFont()->setBold(true);
           $objPHPExcel->getActiveSheet()->getStyle('C1')->getFont()->setSize(14);
           $objPHPExcel->getActiveSheet()->getStyle('C1')->getFont()->setColor($phpColor);
           $objPHPExcel->getActiveSheet()->setCellValue('H2', 'Invoice No:');
           $objPHPExcel->getActiveSheet()->getStyle('H2')->getFont()->setBold(true);
           $objPHPExcel->getActiveSheet()->mergeCells('H2:I2');
           $objPHPExcel->getActiveSheet()->setCellValue('J2', $value['invoice_no']);
           $objPHPExcel->getActiveSheet()->mergeCells('J2:K2');
           $objPHPExcel->getActiveSheet()->setCellValue('H3', 'Invoice Date:');
           $objPHPExcel->getActiveSheet()->getStyle('H3')->getFont()->setBold(true);
           $objPHPExcel->getActiveSheet()->mergeCells('H3:I3');
           $objPHPExcel->getActiveSheet()->setCellValue('J3', date_format($date,"d-M-Y"));
           $objPHPExcel->getActiveSheet()->mergeCells('J3:K3');
           $objPHPExcel->getActiveSheet()->setCellValue('H4', 'Invoice Due Date:');
           $objPHPExcel->getActiveSheet()->getStyle('H4')->getFont()->setBold(true);
           $objPHPExcel->getActiveSheet()->mergeCells('H4:I4');
           $objPHPExcel->getActiveSheet()->setCellValue('J4', date_format($date1,"d-M-Y"));
           $objPHPExcel->getActiveSheet()->mergeCells('J4:K4');
           
           //apply border for hospital Name Or Hospital Name
           $border_up = array(

                    'borders' => array(
                        'bottom' => array(
                            'style' => PHPExcel_Style_Border::BORDER_MEDIUM             
                        ),
                         'left'=>array(
                          'style' => PHPExcel_Style_Border::BORDER_MEDIUM             
                          ),
                         'top'=>array(
                          'style' => PHPExcel_Style_Border::BORDER_MEDIUM             
                          ),
                         'right'=>array(
                          'style' => PHPExcel_Style_Border::BORDER_MEDIUM             
                          ),


                    )
                );

              $objPHPExcel->getActiveSheet()->mergeCells('A5:F5');
              $objPHPExcel->getActiveSheet()->mergeCells('A6:F6');
              $objPHPExcel->getActiveSheet()->mergeCells('A7:F7');
              $objPHPExcel->getActiveSheet()->mergeCells('A5:A7');
              $objPHPExcel->getActiveSheet()->mergeCells('B5:B7');
              $objPHPExcel->getActiveSheet()->mergeCells('C5:C7');
              $objPHPExcel->getActiveSheet()->mergeCells('D5:D7');
              $objPHPExcel->getActiveSheet()->mergeCells('E5:E7');
              $objPHPExcel->getActiveSheet()->mergeCells('F5:F7');    
              $objPHPExcel->getActiveSheet()->getStyle('A5:F5')->applyFromArray($border_up);
              $objPHPExcel->getActiveSheet()->getStyle('A6:F6')->applyFromArray($border_up);
              $objPHPExcel->getActiveSheet()->getStyle('A7:F7')->applyFromArray($border_up);
              $objPHPExcel->getActiveSheet()->setCellValue('A5', 'Hospital Name :'.$value['hospital_name']);
              $objPHPExcel->getActiveSheet()->setCellValue('A6', 'Hospital Address :'.$value['hospital_address']);
              $objPHPExcel->getActiveSheet()->getStyle('A6')->getFont()->setBold(true);
              //condition for cretaing H Or W Wise 
              //If This Is Hospital Wise Then
              if($value['hospital_invoice_terms']=="H")
              {
                  $objPHPExcel->getActiveSheet()->mergeCells('G5:K5');
                  $objPHPExcel->getActiveSheet()->mergeCells('G6:K6');
                  $objPHPExcel->getActiveSheet()->mergeCells('G7:K7');
                  
                  $objPHPExcel->getActiveSheet()->mergeCells('G5:G7');
                  $objPHPExcel->getActiveSheet()->mergeCells('H5:H7');
                  $objPHPExcel->getActiveSheet()->mergeCells('I5:I7');
                  $objPHPExcel->getActiveSheet()->mergeCells('J5:J7');
                  $objPHPExcel->getActiveSheet()->mergeCells('K5:K7');
                  $objPHPExcel->getActiveSheet()->getStyle('G5:K5')->applyFromArray($border_up);
                  $objPHPExcel->getActiveSheet()->getStyle('G6:K6')->applyFromArray($border_up);
                  $objPHPExcel->getActiveSheet()->getStyle('G7:K7')->applyFromArray($border_up);
                  $objPHPExcel->getActiveSheet()->setCellValue('G5', 'Attn:'.$value['hospital_attn_name']);
                  
              }
              else 
              {
                  $objPHPExcel->getActiveSheet()->mergeCells('G5:K5');
                  $objPHPExcel->getActiveSheet()->mergeCells('G6:K6');
                  $objPHPExcel->getActiveSheet()->mergeCells('G7:K7');
                  $objPHPExcel->getActiveSheet()->getStyle('G5:K5')->applyFromArray($border_up);
                  $objPHPExcel->getActiveSheet()->getStyle('G6:K6')->applyFromArray($border_up);
                  $objPHPExcel->getActiveSheet()->getStyle('G7:K7')->applyFromArray($border_up);
                  $objPHPExcel->getActiveSheet()->setCellValue('G5', 'NUM`s Name:'.$value['ward_nums_name']);
                  $objPHPExcel->getActiveSheet()->setCellValue('G6', 'Ward:'.$v['hospital_ward_name']);
                  
              }

        
          
            
          //start table for data   heading 
          if($value['hospital_invoice_terms']=="H") 
          {

              
               $objPHPExcel->getActiveSheet()->setCellValue('A8', 'Order#'); 
               $objPHPExcel->getActiveSheet()->getStyle('A8')->getFont()->setBold(true);
               $objPHPExcel->getActiveSheet()->getStyle('A8')->getFill()->getStartColor()->setARGB('#333'); 
                
               $objPHPExcel->getActiveSheet()->setCellValue('B8', 'Ward'); 
               $objPHPExcel->getActiveSheet()->getStyle('B8')->getFont()->setBold(true);
               $objPHPExcel->getActiveSheet()->getStyle('B8')->getFill()->getStartColor()->setARGB('#333'); 

               $objPHPExcel->getActiveSheet()->setCellValue('C8', 'Patient Name'); 
               $objPHPExcel->getActiveSheet()->getStyle('C8')->getFont()->setBold(true);
               $objPHPExcel->getActiveSheet()->getStyle('C4')->getFill()->getStartColor()->setARGB('#333');
               

               $objPHPExcel->getActiveSheet()->setCellValue('D8', 'MRN'); 
               $objPHPExcel->getActiveSheet()->getStyle('D8')->getFont()->setBold(true);
               $objPHPExcel->getActiveSheet()->getStyle('D4')->getFill()->getStartColor()->setARGB('#333');

               $objPHPExcel->getActiveSheet()->setCellValue('E8', 'Start Date'); 
               $objPHPExcel->getActiveSheet()->getStyle('E8')->getFont()->setBold(true);
             
               $objPHPExcel->getActiveSheet()->getStyle('E8')->getFill()->getStartColor()->setARGB('#333');

               $objPHPExcel->getActiveSheet()->setCellValue('F8', 'Finish Date'); 
               $objPHPExcel->getActiveSheet()->getStyle('F8')->getFont()->setBold(true);
                
               $objPHPExcel->getActiveSheet()->getStyle('F8')->getFill()->getStartColor()->setARGB('#333');
                
               $objPHPExcel->getActiveSheet()->setCellValue('G8', 'Item Name'); 
               $objPHPExcel->getActiveSheet()->getStyle('G8')->getFont()->setBold(true);
          
               $objPHPExcel->getActiveSheet()->getStyle('G8')->getFill()->getStartColor()->setARGB('#333');
                
               $objPHPExcel->getActiveSheet()->setCellValue('H8', 'Item Code'); 
               $objPHPExcel->getActiveSheet()->getStyle('H8')->getFont()->setBold(true);
               
               $objPHPExcel->getActiveSheet()->getStyle('H8')->getFill()->getStartColor()->setARGB('#333');
                
               $objPHPExcel->getActiveSheet()->setCellValue('I8', 'Days'); 
               $objPHPExcel->getActiveSheet()->getStyle('I8')->getFont()->setBold(true);
               
               $objPHPExcel->getActiveSheet()->getStyle('I8')->getFill()->getStartColor()->setARGB('#333');

               $objPHPExcel->getActiveSheet()->setCellValue('J8', 'Price'); 
               $objPHPExcel->getActiveSheet()->getStyle('J8')->getFont()->setBold(true);
               
               $objPHPExcel->getActiveSheet()->getStyle('J8')->getFill()->getStartColor()->setARGB('#333');
                
               $objPHPExcel->getActiveSheet()->setCellValue('K8', 'Total'); 
               $objPHPExcel->getActiveSheet()->getStyle('K8')->getFont()->setBold(true);
               
               $objPHPExcel->getActiveSheet()->getStyle('K8')->getFill()->getStartColor()->setARGB('#333');  
          
          }
          else
          { 
               $objPHPExcel->getActiveSheet()->setCellValue('A8', 'Order#'); 
               $objPHPExcel->getActiveSheet()->getStyle('A8')->getFont()->setBold(true);
               $objPHPExcel->getActiveSheet()->getStyle('A8')->getFill()->getStartColor()->setARGB('#333'); 
                
               

               $objPHPExcel->getActiveSheet()->setCellValue('B8', 'Patient Name'); 
               $objPHPExcel->getActiveSheet()->getStyle('B8')->getFont()->setBold(true);
               $objPHPExcel->getActiveSheet()->getStyle('B8')->getFill()->getStartColor()->setARGB('#333');
               

               $objPHPExcel->getActiveSheet()->setCellValue('C8', 'MRN'); 
               $objPHPExcel->getActiveSheet()->getStyle('C8')->getFont()->setBold(true);
               $objPHPExcel->getActiveSheet()->getStyle('C8')->getFill()->getStartColor()->setARGB('#333');

               $objPHPExcel->getActiveSheet()->setCellValue('D8', 'Start Date'); 
               $objPHPExcel->getActiveSheet()->getStyle('D8')->getFont()->setBold(true);
               
               $objPHPExcel->getActiveSheet()->getStyle('D8')->getFill()->getStartColor()->setARGB('#333');

               $objPHPExcel->getActiveSheet()->setCellValue('E8', 'Finish Date'); 
               $objPHPExcel->getActiveSheet()->getStyle('E8')->getFont()->setBold(true);
                
               $objPHPExcel->getActiveSheet()->getStyle('E8')->getFill()->getStartColor()->setARGB('#333');
                
               $objPHPExcel->getActiveSheet()->setCellValue('F8', 'Item Name'); 
               $objPHPExcel->getActiveSheet()->getStyle('F8')->getFont()->setBold(true);
               
               $objPHPExcel->getActiveSheet()->getStyle('F8')->getFill()->getStartColor()->setARGB('#333');
                
               $objPHPExcel->getActiveSheet()->setCellValue('G8', 'Item Code'); 
               $objPHPExcel->getActiveSheet()->getStyle('G8')->getFont()->setBold(true);
               
               $objPHPExcel->getActiveSheet()->getStyle('G8')->getFill()->getStartColor()->setARGB('#333');
                
               $objPHPExcel->getActiveSheet()->setCellValue('H8', 'Days'); 
               $objPHPExcel->getActiveSheet()->getStyle('H8')->getFont()->setBold(true);
               
               $objPHPExcel->getActiveSheet()->getStyle('H8')->getFill()->getStartColor()->setARGB('#333');

               $objPHPExcel->getActiveSheet()->setCellValue('I8', 'Price'); 
               $objPHPExcel->getActiveSheet()->getStyle('I8')->getFont()->setBold(true);
                
               $objPHPExcel->getActiveSheet()->getStyle('I8')->getFill()->getStartColor()->setARGB('#333');
                
               $objPHPExcel->getActiveSheet()->setCellValue('J8', 'Total'); 
               $objPHPExcel->getActiveSheet()->getStyle('J8')->getFont()->setBold(true);
               
               $objPHPExcel->getActiveSheet()->getStyle('J8')->getFill()->getStartColor()->setARGB('#333');
               
               $objPHPExcel->getActiveSheet()->mergeCells('J8:K8');  
          } 
            
                   $border_up = array(

                    'borders' => array(
                        'bottom' => array(
                            'style' => PHPExcel_Style_Border::BORDER_MEDIUM             
                        ),
                         'left'=>array(
                          'style' => PHPExcel_Style_Border::BORDER_MEDIUM             
                          ),
                         'top'=>array(
                          'style' => PHPExcel_Style_Border::BORDER_MEDIUM             
                          ),
                         'right'=>array(
                          'style' => PHPExcel_Style_Border::BORDER_MEDIUM             
                          ),
                    )
                );

           $objPHPExcel->getActiveSheet()->getStyle('A8:K8')->applyFromArray($border_up);     


            //set auto width to all column


       
          for ($col = 'A'; $col != 'K'; $col++) 
          {
               $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
          }
          //inner loop data 
          $row_counter=9;
          $ward_match;
       
          
      
          $max_count=max(array_keys($value['order_item']));
         
          foreach ($value['order_item'] as $k => $v) 
          {
                //Apply Border 
       
             $border_bottom = array(

              'borders' => array(
                  'bottom' => array(
                      'style' => PHPExcel_Style_Border::BORDER_THIN
                  ),
                   'left'=>array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                    ),
                   'top'=>array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                    ),
                   'right'=>array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                    ),
               )
            );
        
        if($k==0)
        {
         $ward_sub_total=0; 

         $objPHPExcel->getActiveSheet()->getStyle('A'.$row_counter)->applyFromArray($border_bottom);
         $objPHPExcel->getActiveSheet()->getStyle('B'.$row_counter)->applyFromArray($border_bottom);
         $objPHPExcel->getActiveSheet()->getStyle('C'.$row_counter)->applyFromArray($border_bottom);
         $objPHPExcel->getActiveSheet()->getStyle('D'.$row_counter)->applyFromArray($border_bottom);
         $objPHPExcel->getActiveSheet()->getStyle('E'.$row_counter)->applyFromArray($border_bottom);
         $objPHPExcel->getActiveSheet()->getStyle('F'.$row_counter)->applyFromArray($border_bottom);
         $objPHPExcel->getActiveSheet()->getStyle('G'.$row_counter)->applyFromArray($border_bottom);
         $objPHPExcel->getActiveSheet()->getStyle('H'.$row_counter)->applyFromArray($border_bottom);
         $objPHPExcel->getActiveSheet()->getStyle('I'.$row_counter)->applyFromArray($border_bottom);
         $objPHPExcel->getActiveSheet()->getStyle('J'.$row_counter)->applyFromArray($border_bottom);
         $objPHPExcel->getActiveSheet()->getStyle('k'.$row_counter)->applyFromArray($border_bottom);
          
        $ward_sub_total += $v['product_subtotal'];
        $grand_total += $v['product_subtotal'];
        

        $date2 = date_create($v['bill_duration_from']); 
        $date3 = date_create($v['bill_duration_to']); 

        if($value['hospital_invoice_terms']=="H") 
        {
            
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row_counter, $v['order_id']);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row_counter, $v['hospital_ward_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row_counter, $v['patient_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row_counter, $v['patient_mrn_number']);
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row_counter, date_format($date2,"d/m/Y"));
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row_counter, date_format($date3,"d/m/Y"));
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row_counter, $v['product_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row_counter, $v['product_barcode']);
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row_counter, $v['rent_days']);
            $objPHPExcel->getActiveSheet()->setCellValue('J'.$row_counter,number_format($v['product_price'],2) );
            $objPHPExcel->getActiveSheet()->setCellValue('K'.$row_counter,number_format($v['product_subtotal'],2));
            $final_rowcount=$row_counter++; 
          }
          else 
          {
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row_counter, $v['order_id']);
          
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row_counter, $v['patient_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row_counter, $v['patient_mrn_number']);
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row_counter, date_format($date2,"d/m/Y"));
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row_counter, date_format($date3,"d/m/Y"));
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row_counter, $v['product_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row_counter, $v['product_barcode']);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row_counter, $v['rent_days']);
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row_counter,number_format($v['product_price'],2) );
            $objPHPExcel->getActiveSheet()->setCellValue('J'.$row_counter,number_format($v['product_subtotal'],2));
            $objPHPExcel->getActiveSheet()->mergeCells('J'.$row_counter.':K'.$row_counter); 
            $final_rowcount=$row_counter++;  
            
          }  
        }
        else 
        {
         
             $objPHPExcel->getActiveSheet()->getStyle('A'.$row_counter)->applyFromArray($border_bottom);
             $objPHPExcel->getActiveSheet()->getStyle('B'.$row_counter)->applyFromArray($border_bottom);
             $objPHPExcel->getActiveSheet()->getStyle('C'.$row_counter)->applyFromArray($border_bottom);
             $objPHPExcel->getActiveSheet()->getStyle('D'.$row_counter)->applyFromArray($border_bottom);
             $objPHPExcel->getActiveSheet()->getStyle('E'.$row_counter)->applyFromArray($border_bottom);
             $objPHPExcel->getActiveSheet()->getStyle('F'.$row_counter)->applyFromArray($border_bottom);
             $objPHPExcel->getActiveSheet()->getStyle('G'.$row_counter)->applyFromArray($border_bottom);
             $objPHPExcel->getActiveSheet()->getStyle('H'.$row_counter)->applyFromArray($border_bottom);
             $objPHPExcel->getActiveSheet()->getStyle('I'.$row_counter)->applyFromArray($border_bottom);
             $objPHPExcel->getActiveSheet()->getStyle('J'.$row_counter)->applyFromArray($border_bottom);
             $objPHPExcel->getActiveSheet()->getStyle('K'.$row_counter)->applyFromArray($border_bottom);
  
            $ward_sub_total += $v['product_subtotal'];
            $grand_total += $v['product_subtotal'];
           

            $date2 = date_create($v['bill_duration_from']); 
            $date3 = date_create($v['bill_duration_to']); 

            
          if($value['hospital_invoice_terms']=="H") 
          {
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row_counter, $v['order_id']);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row_counter, $v['hospital_ward_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row_counter, $v['patient_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row_counter, $v['patient_mrn_number']);
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row_counter, date_format($date2,"d/m/Y"));
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row_counter, date_format($date3,"d/m/Y"));
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row_counter, $v['product_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row_counter, $v['product_barcode']);
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row_counter, $v['rent_days']);
            $objPHPExcel->getActiveSheet()->setCellValue('J'.$row_counter,number_format($v['product_price'],2) );
            $objPHPExcel->getActiveSheet()->setCellValue('K'.$row_counter,number_format($v['product_subtotal'],2));
            $final_rowcount=$row_counter++;
            
            $invoice_id=$v['invoice_id'];
            $id=intval($v['id']);
            $main_id=$id+1;

         $invoice_item_main_id=$this->Invoice_mdl->invoice_item_main_id($invoice_id,$main_id);
         foreach ($invoice_item_main_id as $key => $invoice_value) {

           if($v['ward_id']!==$invoice_value['ward_id']){
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row_counter, 'Sub Total'); 
                   $objPHPExcel->getActiveSheet()->mergeCells('A'.$row_counter.':J'.$row_counter);
                   $objPHPExcel->getActiveSheet()->setCellValue('K'.$row_counter,number_format($ward_sub_total,2)); 
                   $objPHPExcel->getActiveSheet()->getStyle('A'.$row_counter.':J'.$row_counter)->applyFromArray($border_bottom);
                   $objPHPExcel->getActiveSheet()->getStyle('A'.$row_counter.':J'.$row_counter)->getFont()->setBold(true);
                   $objPHPExcel->getActiveSheet()->getStyle('K'.$row_counter)->getFont()->setBold(true);
                   $ward_match=$v['ward_id']; 
                   $ward_sub_total=0;
                   $final_rowcount=$row_counter++; 
           } 
          }
          }
          else 
          {
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row_counter, $v['order_id']);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row_counter, $v['hospital_ward_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row_counter, $v['patient_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row_counter, $v['patient_mrn_number']);
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row_counter, date_format($date2,"d/m/Y"));
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row_counter, date_format($date3,"d/m/Y"));
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row_counter, $v['product_name']);
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row_counter, $v['product_barcode']);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row_counter, $v['rent_days']);
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row_counter,number_format($v['product_price'],2) );
            $objPHPExcel->getActiveSheet()->setCellValue('J'.$row_counter,number_format($v['product_subtotal'],2));
            $objPHPExcel->getActiveSheet()->mergeCells('J'.$row_counter.':K'.$row_counter); 
            $final_rowcount=$row_counter++;

           }
        }  

       }

        //Add the Grand TOtal in Excel sheets and its css
        $border_center = array('borders' => array(
        'bottom' => array('style' => PHPExcel_Style_Border::BORDER_THIN),
        'left'=>array('style' => PHPExcel_Style_Border::BORDER_THIN),
        'top'=>array('style' => PHPExcel_Style_Border::BORDER_THIN),
        'right'=>array('style' => PHPExcel_Style_Border::BORDER_THIN),));

        if($ward_sub_total!==$grand_total)
        { 
          if($value['hospital_invoice_terms']!=="H") 
          {
            $objPHPExcel->getActiveSheet()->setCellValue('A'.($final_rowcount+1), 'Sub Total'); 
            $objPHPExcel->getActiveSheet()->mergeCells('A'.($final_rowcount+1).':I'.($final_rowcount+1));
            $objPHPExcel->getActiveSheet()->setCellValue('J'.($final_rowcount+1),number_format($ward_sub_total,2)); 
            $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+1).':I'.($final_rowcount+1))->applyFromArray($border_bottom);
            $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+1).':I'.($final_rowcount+1))->getFont()->setBold(true);
            $objPHPExcel->getActiveSheet()->getStyle('J'.($final_rowcount+1))->getFont()->setBold(true);



            $objPHPExcel->getActiveSheet()->setCellValue('A'.($final_rowcount+2), 'Grand Total'); 
            $objPHPExcel->getActiveSheet()->mergeCells('A'.($final_rowcount+2).':I'.($final_rowcount+2));
            $objPHPExcel->getActiveSheet()->setCellValue('J'.($final_rowcount+2),number_format($grand_total ,2)); 
            $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+2).':I'.($final_rowcount+2))->applyFromArray($border_center);
            $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+2).':I'.($final_rowcount+2))->getFont()->setBold(true);
            $objPHPExcel->getActiveSheet()->getStyle('J'.($final_rowcount+2))->getFont()->setBold(true);
          }
          else
          {
            $objPHPExcel->getActiveSheet()->setCellValue('A'.($final_rowcount+1), 'Sub Total'); 
            $objPHPExcel->getActiveSheet()->mergeCells('A'.($final_rowcount+1).':J'.($final_rowcount+1));
            $objPHPExcel->getActiveSheet()->setCellValue('K'.($final_rowcount+1),number_format($ward_sub_total,2)); 
            $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+1).':J'.($final_rowcount+1))->applyFromArray($border_bottom);
            $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+1).':J'.($final_rowcount+1))->getFont()->setBold(true);
            $objPHPExcel->getActiveSheet()->getStyle('K'.($final_rowcount+1))->getFont()->setBold(true);

            $objPHPExcel->getActiveSheet()->setCellValue('A'.($final_rowcount+2), 'Grand Total'); 
            $objPHPExcel->getActiveSheet()->mergeCells('A'.($final_rowcount+2).':J'.($final_rowcount+2));
            $objPHPExcel->getActiveSheet()->setCellValue('K'.($final_rowcount+2),number_format($grand_total ,2)); 
            $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+2).':J'.($final_rowcount+2))->applyFromArray($border_center);
            $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+2).':J'.($final_rowcount+2))->getFont()->setBold(true);
            $objPHPExcel->getActiveSheet()->getStyle('K'.($final_rowcount+2))->getFont()->setBold(true);
          } 
        }
        else 
        {  
          if($value['hospital_invoice_terms']!=="H") 
          {
             $objPHPExcel->getActiveSheet()->setCellValue('A'.($final_rowcount+1), 'Grand Total'); 
             $objPHPExcel->getActiveSheet()->mergeCells('A'.($final_rowcount+1).':I'.($final_rowcount+1));
             $objPHPExcel->getActiveSheet()->setCellValue('J'.($final_rowcount+1),number_format($grand_total ,2)); 
             $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+1).':I'.($final_rowcount+1))->applyFromArray($border_center);
             $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+1).':I'.($final_rowcount+1))->getFont()->setBold(true);
             $objPHPExcel->getActiveSheet()->getStyle('J'.($final_rowcount+1))->getFont()->setBold(true);
          }
          else
          {
             $objPHPExcel->getActiveSheet()->setCellValue('A'.($final_rowcount+1), 'Grand Total'); 
             $objPHPExcel->getActiveSheet()->mergeCells('A'.($final_rowcount+1).':J'.($final_rowcount+1));
             $objPHPExcel->getActiveSheet()->setCellValue('K'.($final_rowcount+1),number_format($grand_total ,2)); 
             $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+1).':J'.($final_rowcount+1))->applyFromArray($border_center);
             $objPHPExcel->getActiveSheet()->getStyle('A'.($final_rowcount+1).':J'.($final_rowcount+1))->getFont()->setBold(true);
             $objPHPExcel->getActiveSheet()->getStyle('K'.($final_rowcount+1))->getFont()->setBold(true);
          }  
        } 

        $inv_no=$value['invoice_no'];

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_end_clean();
        ob_start();

        $objWriter->save(str_replace(__FILE__,'excelfiles/'.$inv_no.'.xls',__FILE__));  
        $attachment_excel_array=array('attchment_path_excel'=>str_replace(__FILE__,'excelfiles/'.$inv_no.'.xls',__FILE__));
        $this->Invoice_mdl->Update_Xero_Response($value['id'],$attachment_excel_array);

        $objPHPExcel->disconnectWorksheets(); 
        //excel completed here 
        // do not delete the code below
        //xero code starts here 
        if(XERO==1)
        {
          $new_invoice= array(
                        array(
                        "Type" =>$fetch_all_settings[2]['option_value'],
                        "Status"=>$fetch_all_settings[3]['option_value'],
                        "InvoiceNumber"=>$value['invoice_no'],
                        "Contact" => array( 
                        "ContactID" =>$value['xero_customer_id'],),
                        "Date"=>$bill_date,
                        "DueDate"=>$value['invoice_duedate'],
                        "LineAmountTypes"=>$fetch_all_settings[6]['option_value'],
                        "LineItems"=>array( 
                        "LineItem"=>array("ItemCode"   =>$fetch_all_settings[11]['option_value'],
                                          "Quantity"   =>1,
                                          "UnitAmount" =>$value['subtotal'],
                                          "LineAmount" =>$value['subtotal'],)),));
         

          $invoice_result = $this->xero->Invoices($new_invoice);
                   
          //xero response,save response in db     
          if(is_object($invoice_result)) 
          {

            // use this to see the source code if the $format option is "xml"
            $xml =simplexml_load_string($invoice_result->asXML());

            $inv_id=$xml->Invoices->Invoice->InvoiceID;
            $total_tax =$xml->Invoices->Invoice->TotalTax;

            $invoice_array=array('r_invoice_id'=>(string)$inv_id[0], "xero_sync_status"=>1,'xero_syncdatetime'=>Date('Y-m-d H:i:s'),'r_tax_amount'=>(string)$total_tax[0],'grand_total'=>$value['subtotal'] + (string)$total_tax[0]);
            
            $this->Invoice_mdl->Update_Xero_Response($value['id'],$invoice_array);     
            
            //Attachment Code With The USe Of XEROOAUTh Not Xero-php Api 
            $inv_id =(string)$inv_id[0];
            $path=str_replace(__FILE__,'excelfiles/'.$inv_no.'.xls',__FILE__);
            
            /*$xero_key=$this->Invoice_mdl->fetch_key_data();
            $xero_secret=$this->Invoice_mdl->fetch_secret_data();

            $signatures = array ('consumer_key' => $xero_key,
                                'shared_secret' => $xero_secret,
                                'core_version' => '2.0',
                                'payroll_version' => '1.0',
                                'file_version' => '1.0');*/

            $signatures = array ('consumer_key' => $fetch_all_settings[4]['option_value'],
                                'shared_secret' => $fetch_all_settings[5]['option_value'],
                                'core_version' => '2.0',
                                'payroll_version' => '1.0',
                                'file_version' => '1.0');         
           
            // Public And Private Key For Xerooauth Api 
            $signatures['rsa_private_key'] = 'C:\xampp\htdocs\XeroOAuth-PHP-master/certs/privatekey.pem';
            $signatures['rsa_public_key'] =  'C:\xampp\htdocs\XeroOAuth-PHP-master/certs/publickey.cer';
            
            //create the object of it
            $XeroOAuth = new XeroOAuth ( array_merge ( array (
                'application_type' => 'Private',
                'oauth_callback' => 'oob',
                'user_agent' => 'JbMedical Demo'), $signatures ) );  

            //Access Token For XERO
           
            //$XeroOAuth->config['access_token'] =$xero_key;
           // $XeroOAuth->config['access_token_secret'] =$xero_secret;

            $XeroOAuth->config['access_token']=$fetch_all_settings[4]['option_value'];
            $XeroOAuth->config['access_token_secret']=$fetch_all_settings[5]['option_value'];
           
            //Make An Attachment For Xero 
            $attachmentFile = file_get_contents($path);
           
            //send the attachment to xero invoices through   xerooauth
            $response = $XeroOAuth->request('PUT', $XeroOAuth->url('Invoices/'.$inv_id.'/Attachments/'.$inv_no.'summaryreport.xls', 'core'), array('IncludeOnline' => 'True'), $attachmentFile, 'file');

            if ($XeroOAuth->response['code'] == 200) 
            {
              //take xero response and update the db with attchment id 
              $xmlResponse = new SimpleXMLElement($XeroOAuth->response['response']);
              $r_attachment_id=$xmlResponse->Attachments->Attachment->AttachmentID;
              $attachment_array=array('r_attchment_id'=>$r_attachment_id);

              $this->Invoice_mdl->Update_Xero_Response($value['id'],$attachment_array); 
            } 
          }   
        }
      }//main loop of $data['xero_invoice'] completed
    }//code completed 
  }