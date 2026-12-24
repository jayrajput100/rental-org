<?php
 class Report_mdl extends CI_Model
 {
	function __construct() 
	{
  	parent::__construct();
	}
	public function Fetch_Date_To_Date_Deliver_Pickup_Report($from_date,$to_date,$report_type)
	{
        if($report_type=="All")
        {
            $sql_one = "select o.*,concat(d.driver_first_name, ' ',d.driver_last_name) as driver_name,h.hospital_name,oi.order_requested_datetime,oi.order_requested_datetime,oi.order_pickup_accept_datetime,oi.order_deliver_accepted_datetime,oi.order_deliver_datetime,oi.order_pickup_datetime
               from delivery_pickup_log as o 
		       join driver_tbl as d on o.driver_id=d.id
           join orders as oi on oi.id=o.order_id
		       join hospital_tbl as h on h.id=o.hospital_id
               where o.order_pickup_delivery_datetime >= '$from_date'  and o.order_pickup_delivery_datetime <='$to_date' 
               and order_type='Delivery' group by o.order_id
               Union All
               select o.*,concat(d.driver_first_name, ' ',d.driver_last_name) as driver_name,h.hospital_name,oi.order_requested_datetime,oi.order_requested_datetime,oi.order_pickup_accept_datetime,oi.order_deliver_accepted_datetime,oi.order_deliver_datetime,oi.order_pickup_datetime
               from delivery_pickup_log as o 
               join orders as oi on oi.id=o.order_id
		       join driver_tbl as d on o.driver_id=d.id
		       join hospital_tbl as h on h.id=o.hospital_id
               where 
               o.order_pickup_delivery_datetime >= '$from_date'  and o.order_pickup_delivery_datetime <='$to_date' 
               and order_type='Pickup' group by o.order_id
               
		      ";
            
        }
        elseif($report_type=="1") //delivery
        {
          $sql_one = "select o.*,concat(d.driver_first_name, ' ',d.driver_last_name) as driver_name,h.hospital_name,oi.order_requested_datetime,oi.order_requested_datetime,oi.order_pickup_accept_datetime,oi.order_deliver_accepted_datetime,oi.order_deliver_datetime,oi.order_pickup_datetime
               from delivery_pickup_log as o 
		       join driver_tbl as d on o.driver_id=d.id
               join orders as oi on oi.id=o.order_id
		       join hospital_tbl as h on h.id=o.hospital_id
               where o.order_pickup_delivery_datetime >= '$from_date'  and o.order_pickup_delivery_datetime <='$to_date'  and order_type='Delivery' group by o.order_id";	 
         	
        }
        elseif($report_type=="2") //Pickup
        {
         	 $sql_one = "select o.*,concat(d.driver_first_name, ' ',d.driver_last_name) as driver_name,h.hospital_name,oi.order_requested_datetime,oi.order_requested_datetime,oi.order_pickup_accept_datetime,oi.order_deliver_accepted_datetime,oi.order_deliver_datetime,oi.order_pickup_datetime
               from delivery_pickup_log as o 
               join orders as oi on oi.id=o.order_id
		       join driver_tbl as d on o.driver_id=d.id
		       join hospital_tbl as h on h.id=o.hospital_id
               where o.order_pickup_delivery_datetime >= '$from_date'  and o.order_pickup_delivery_datetime <='$to_date'  and order_type='Pickup' group by o.order_id";
        }
       $query_one  = $this->db->query($sql_one);
       return $query_one->result_array();

	}
  public function Fetch_Date_To_Date_Average_Deliver_Pickup_Report($from_date,$to_date)
  {
    $ci=& get_instance();
    $ci->load->database(); 
    
    $sql="select  d.id,d.photo,o.order_deliver_accepted_datetime , o.order_deliver_datetime ,TIMESTAMPDIFF(SECOND, o.order_deliver_accepted_datetime, o.order_deliver_datetime)   as diff,
      concat(d.driver_first_name,' ',d.driver_last_name) as driver_name
               from orders as o 
               join driver_tbl as d on o.driver_id=d.id 
               
               join hospital_tbl as h on h.id=o.hospital_id
               where if(o.order_deliver_datetime IS NOT NULL, o.order_deliver_accepted_datetime >= '$from_date'  and o.order_deliver_accepted_datetime <='$to_date', '') ";

    $query=$ci->db->query($sql);
    $result=$query->result_array();
    //$cnt=$query->num_rows();
   
    $arr = array();
    //group the array by specefic driver id 
    foreach($result as $key => $item)
    {
       $arr[$item['id']][$key] = $item;
    }
     
    foreach ($arr as $key => $value) 
    {
       $total_seconds=0;$i=0;$driver_name='';$driver_image='';
       foreach ($value as $k => $v) 
       {
         $total_seconds +=$v['diff'];
         $driver_name=$v['driver_name'];
         $driver_image=$v['photo'];
         $i++;
       }
       $total_seconds = $total_seconds/$i;

       $hours = floor($total_seconds / 3600);
       if($hours<10){$hours='0'.$hours; }


       $total_seconds -= $hours * 3600;
       $minutes =floor(($total_seconds / 60) % 60);
       if($minutes<10){$minutes='0'.$minutes; }
       $total_seconds -= $minutes * 60;
       if(floor($total_seconds)<10){$total_seconds='0'.floor($total_seconds); }else{$total_seconds=floor($total_seconds);}
       $data['deleivery_average_time'][$key]['hours']=$hours;
       $data['deleivery_average_time'][$key]['minutes']=$minutes;
       $data['deleivery_average_time'][$key]['seconds']=$total_seconds;
       $data['deleivery_average_time'][$key]['cnt']=$i;
       $data['deleivery_average_time'][$key]['driver_name']=$driver_name;
       $data['deleivery_average_time'][$key]['driver_img']=$driver_image;
       
    } 
    //pick up driver date delivery
    $sql1="select  d.photo,d.id,o.order_pickup_accept_datetime , o.order_pickup_datetime ,TIMESTAMPDIFF(SECOND, o.order_pickup_accept_datetime, o.order_pickup_datetime)   as diff,
      concat(d.driver_first_name,' ',d.driver_last_name) as driver_name
               from orders as o 
               join driver_tbl as d on o.driver_id=d.id 
               
               join hospital_tbl as h on h.id=o.hospital_id
               where 
               
               if(o.order_pickup_datetime IS NOT NULL, o.order_pickup_accept_datetime >= '$from_date'  and o.order_pickup_accept_datetime <='$to_date', '0')";

    $query1=$ci->db->query($sql1);
    $result_pickup=$query1->result_array();
    $arr_pickup=array();
    foreach($result_pickup as $key => $item)
    {
       $arr_pickup[$item['id']][$key] = $item;
    }
    foreach ($arr_pickup as $key => $value) 
    {
       $seconds=0;$j=0;$driver_name='';$driver_image='';
       foreach ($value as $k => $v) 
       {
         $seconds +=$v['diff'];
         $driver_name=$v['driver_name'];
         $driver_image=$v['photo'];
         $j++;
       }
       $seconds = $seconds/$j;

       $h = floor($seconds / 3600);
       if($h<10){$h='0'.$h; }


       $seconds -= $h * 3600;
       $min =floor(($seconds / 60) % 60);
       if($min<10){$min='0'.$min; }
       $seconds -= $min * 60;
       if(floor($seconds)<10){$seconds='0'.floor($seconds); }else{$seconds=floor($seconds);}
       $data['pickup_average_time'][$key]['hours']=$h;
       $data['pickup_average_time'][$key]['minutes']=$min;
       $data['pickup_average_time'][$key]['seconds']=$seconds;
       $data['pickup_average_time'][$key]['cnt']=$j;
       $data['pickup_average_time'][$key]['driver_name']=$driver_name;
       
    } 
    
    return isset($data)?$data:''; 
    
  }


  public function Fetch_Date_To_Date_Faulty_Report($from_date,$to_date)
  {
      $sql_one="select pc.cat_name as primary_cat,sc.scat_name as secondary_cat,p.product_name,f.*,pi.product_barcode from 
        products_item_repair_log as f
        join products as p on p.id=f.product_id
        join products_item as pi on f.product_item_id=pi.id
        join primary_category as pc on pc.cat_id=p.category_id
        join secondary_category as sc on pc.cat_id=sc.cat_id
        where f.modified_datetime >='$from_date' and  f.modified_datetime <='$to_date'  and f.product_item_status='Completed'
        ";
      $query_one  = $this->db->query($sql_one);
      $result=$query_one->result_array();  
      foreach ($result as $key => $value) 
      {
          $json_repair=json_decode($value['repair_json']);
          //return $json_repair;
          foreach ($json_repair[0] as $k => $v) 
          {
              $repair_process_name=$this->fetch_repair_portion_name($k);
              $result[$key]['repair_process_name'][$k]=$repair_process_name;
              $result[$key]['repair_process_value'][$k]=$v;


          }  

      }
      return $result; 

  }
  public function fetch_repair_portion_name($id)
  {
      $sql_one="select repair_process_name from products_item_repair_process where id='$id'";
      
      $query_one  = $this->db->query($sql_one);
      $result=$query_one->result_array();  
      return isset($result[0]['repair_process_name'])?$result[0]['repair_process_name']:'';
  }
  public function Fetch_Repair_Process_Name()
  {
     $sql_one="select repair_process_name from products_item_repair_process ";
      
      $query_one  = $this->db->query($sql_one);
      $result=$query_one->result_array();  
      return $result; 

  }
}
