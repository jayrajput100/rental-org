<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Fetchdataview
{ 
    
    function time_ago($time_ago)
   {
    $time_ago     = strtotime($time_ago);
    $cur_time     = time();
    $time_elapsed = $cur_time - $time_ago;
    $seconds      = $time_elapsed;
    $minutes      = round($time_elapsed / 60);
    $hours        = round($time_elapsed / 3600);
    $days         = round($time_elapsed / 86400);
    $weeks        = round($time_elapsed / 604800);
    $months       = round($time_elapsed / 2600640);
    $years        = round($time_elapsed / 31207680);
    // Seconds
    if ($seconds <= 60) 
    {
        return 'Just now';
    }
    //Minutes
    elseif ($minutes <= 60) 
    {
        if ($minutes == 1) {
            return ' 1 minute ago';
        } else {
            return $minutes.' minutes ago';
        }
    }
    //Hours
    elseif ($hours <= 24)
     {
        if ($hours == 1) {
            return ' 1 hour ago';
        } else {
            return $hours.' hours ago' ;
        }
    }
    //Days
    elseif ($days <= 7)
     {
        if ($days == 1) {
            return ' yesterday';
        } 
        else 
        {
            return $days.' days ago' ;
        }
    }
    //Weeks
    elseif ($weeks <= 4.3) 
    {
        if ($weeks == 1) {
            return ' week ago';
        } else {
            return $weeks.' weeks ago';
        }
    }
    //Months
    elseif ($months <= 12) 
    {
        if ($months == 1) {
            return ' month ago';
        } else {
            return $months.' months ago';
        }
    }
    //Years
    else {
        if ($years == 1) 
        {
            return ' year ago';
        } else {
            return $years.' year ago';
        }
    }

}

function get_date_format()
  { 
     $ci=& get_instance();
     $ci->load->database(); 
     $ci->db->where('id', 1);
     $query=$ci->db->get("option_tbl");
     return $query->result_array();
  }
  function get_currency_format()
  { 
     $ci=& get_instance();
     $ci->load->database(); 
     $ci->db->where('id', 13);
     $query=$ci->db->get("option_tbl");
     $result=$query->result_array();
     foreach ($result  as $key => $value) 
     { 
        $currency_short_form=$value['option_value'];
        $sql="select currency_symbol from currency where currency_short_form='$currency_short_form'";
        $query1=$ci->db->query($sql);
        $currency=$query1->result_array();

     }
     return $currency[0]['currency_symbol'];
  }
  function get_hospital_name($id)
  { 
     $ci=& get_instance();
     $ci->load->database(); 
     $ci->db->select('hospital_name');
     $ci->db->where('id', $id);
     $query=$ci->db->get("hospital_tbl");
     $result= $query->result_array();
     return $result[0]['hospital_name'];
  }
  function get_ward_name($id)
  { 
     $ci=& get_instance();
     $ci->load->database(); 
     $sql="(SELECT concat(w.firstname,' ',w.lastname) as name,h.hospital_name,h.sort_name as hsort_name,hw.hospital_ward_name,hw.sort_name as hwsort_name FROM ward_user_tbl as w 
      join hospital_tbl as h on h.id=w.hospital_id
      join hospital_ward_tbl as hw on hw.id=w.ward_id
      where w.id='$id')" ;
     $query=$ci->db->query($sql); 
     $result= $query->result_array();
     return $result;
  }
  function get_driver_name($id)
  { 
     $ci=& get_instance();
     $ci->load->database(); 
     $ci->db->select('concat(driver_first_name," ",driver_last_name) as driver_name');
     $ci->db->where('id', $id);
     $query=$ci->db->get("driver_tbl");
     $result= $query->result_array();
     return $result[0]['driver_name'];
  }
  function fetch_user_type_name($order_created_user_id,$user_type)
  { 
     $ci=& get_instance();
     $ci->load->database();
     if($user_type=="admin")
     {  
        $sql="select admin_name user_type_name from admin where admin_id='$order_created_user_id'";
     }
     else if($user_type=="Ward" || $user_type=="ward")
     {
       $sql="select concat(firstname,' ',lastname) as user_type_name from ward_user_tbl where id='$order_created_user_id'";
     } 
     $query=$ci->db->query($sql); 
     $result= $query->result_array();     
     return $result[0]['user_type_name'];
  }
}