<?php
 class Admin_mdl extends CI_Model
 {
	function __construct() 
	{
  	parent::__construct();
	}
  public function select_logger_data($chk_name)
  {
    $this->db->where("admin_email",$chk_name);
    $query=$this->db->get("admin");
    return $query -> result_array();
  }
  public function get_admin_data($chk_id)
  {
    $this->db->where("admin_id",$chk_id);
    $query=$this->db->get("admin");
    return $query -> result_array();
  }
  public function Insert_Admin_Log_Mdl($data)
  {
    $this->db->insert('jbm_user_log_tbl', $data);

    //----------id------------
    $insert_id = $this->db->insert_id();
    return $insert_id;
    //----------id------------
  }
  public function Update_Admin_Log_Mdl($id,$data)
  {
    $this->db->where('id', $id);
    $this->db->update('jbm_user_log_tbl', $data);    
  }
   //date format
  public function get_setting()
  {
    $this->db->select('*');
    $query=$this->db->get("option_tbl");
    return $query->result_array();
  }
  public function update_date_format($data,$val_key,$val_secret)
  { 
    $updateData=array();
    
    foreach ($data as $key => $value) 
    {
      $this->db->where('id',$key+1);  
      $this->db->update('option_tbl',$value);
      $id[]=$value;
    }

    $_SESSION['SECRET_KEY'] = $val_key;
    $_SESSION['SECRET_VALUE'] = $val_secret;

    return $id;

  }
  function Get_Admin_Data_Mdl($id) 
  {
    $sql = "select * from admin where admin_id='$id'";
    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }
  public function Update_Admin_Profile_Mdl($id,$array_Admin)
  {
    $this->db->where('admin_id',$id);
    $this->db->update('admin',$array_Admin); 
  }

  public function admin_profile_add($admin_data,$email_id_main)
  {
    $this->db->insert('admin', $admin_data);

    $insert_id = $this->db->insert_id();

    $email_array_data=array("email_id"    => $email_id_main,
                            "table_id"    => $insert_id,
                            "table_name"  => 'admin');

    $this->db->insert('unique_emailid_data', $email_array_data);
  }
  public function admin_email_data($admin_email)
  {
    $this->db->where("admin_email",$admin_email);
    $query=$this->db->get("admin");
    return $query -> result_array();
  }
  public function check_email_data_table_main($admin_email)
  {
    $this->db->where("email_id",$admin_email);
    $query=$this->db->get("unique_emailid_data");
    return $query -> result_array();
  }
  public function admin_email_data_id($id,$admin_email)
  {
    $this->db->where("admin_id!=",$id);
    $this->db->where("admin_email",$admin_email);
    $query=$this->db->get("admin"); 
    return $query -> result_array();
  }
   public function admin_data($admin_id)
  {
    $this->db->where("admin_id",$admin_id);
    $query=$this->db->get("admin");
    return $query -> result_array();
  }
  public function admin_delete($delete_id)
  {
    $this->db->where('admin_id',$delete_id);
    $this->db->delete('admin'); 

    $this->db->where('table_id', $delete_id);
    $this->db->where('table_name','admin');
    $this->db->delete('unique_emailid_data');  
  }

  //funtion to get email of user to send password
  public function ForgotPassword($email_id)
  {
    $this->db->select('*');
    $this->db->from('unique_emailid_data'); 
    $this->db->where('email_id', $email_id); 
    $query=$this->db->get();
    return $query->row_array();
  }
  
  public function send_mail($to, $subject, $msg, $attechment = '')
  {
    // SMTP GMAIL
    $ci = &get_instance();
    $ci->load->library('email');
    $config = array();
    
    $query=$this->db->get("option_tbl"); 
    $option_tbl=$query -> result_array();

    $config['smtp_user'] = $option_tbl[13]['option_value'];
    $config['smtp_pass'] = $option_tbl[14]['option_value'];
    $config['smtp_host'] = $option_tbl[15]['option_value'];
    $config['smtp_port'] = $option_tbl[16]['option_value'];

    $config['newline'] = "\r\n";
    $config['charset'] = "utf-8";
    $config['mailtype'] = "html";

    $ci->email->clear();
    $ci->email->initialize($config);
    $ci->email->set_newline("\r\n");
    $ci->email->from($config['smtp_user'], SITE_TITLE);
    $ci->email->to($to);
    $this->email->reply_to($config['smtp_user'], SITE_TITLE);
    $ci->email->subject($subject);
    $ci->email->message($msg);

    if ($attechment) 
    {
      $ci->email->attach($attechment);
    }

    if (!$ci->email->send()) 
    {
      return false;
    } 
    else 
    {
      return true;
    }
  }
  public function sendpassword($new_email_id,$new_table_id,$new_table_name)
  {
    $passwordplain = "";
    $passwordplain  = rand(999999999,[REDACTED_PHONE]);
    
    $send_mail_status=0;

    if($new_table_name=="admin")
    {
      $newpass['temp_admin_password'] = $this->encrypt->encode($passwordplain);
      
      $this->db->where('admin_email', $new_email_id);
      $this->db->where('admin_id', $new_table_id);
      $this->db->update('admin', $newpass); 
      $send_mail_status=1;
    }
    else if($new_table_name=="driver_tbl")
    {
      $newpass['temp_driver_password'] = $this->encrypt->encode($passwordplain);
       
      $this->db->where('driver_email', $new_email_id);
      $this->db->where('id', $new_table_id);
      $this->db->update('driver_tbl', $newpass); 

      $send_mail_status=1;
    }
    else if($new_table_name=="hospitsal_user")
    {
      $newpass['temp_hospital_admin_password'] = $this->encrypt->encode($passwordplain);

      $this->db->where('hospital_admin_email', $new_email_id);
      $this->db->where('id', $new_table_id);
      $this->db->update('hospitsal_user', $newpass); 

      $send_mail_status=1;
    }
    else if($new_table_name=="ward_user_tbl")
    {
      $newpass['temp_warduser_password'] = $this->encrypt->encode($passwordplain);

      $this->db->where('email', $new_email_id);
      $this->db->where('id', $new_table_id);
      $this->db->update('ward_user_tbl', $newpass); 

      $send_mail_status=1;
    }
    
    if($send_mail_status==1)
    {
      $subject_to='Mail Of JB_Medical;';

      $mail_message='Dear User,'. "\r\n";
      $mail_message.='Thanks for contacting regarding to forgot password,<br> Your <b>Password</b> is <b>'.$passwordplain.'</b>'."\r\n";
      $mail_message.='<br>Please Update your password.';
      $mail_message.='<br>Thanks & Regards';
      
      $this->send_mail($new_email_id,$subject_to,$mail_message);
    }
  }
  public function update_temp_admin_password($Get_id)
  {
    return $this->db->where('admin_id',$Get_id) ->update('admin',array('temp_admin_password' =>""));
  }

  public function update_admin_password($Get_id,$encrypt_password)
  {
    return $this->db->where('admin_id',$Get_id) ->update('admin',array('temp_admin_password' =>"",'admin_password'=>$encrypt_password));
  }
  public function get_ward_para_data($hospital_id)
  {
    $sql = "select hw.*,hwt.hospital_ward_name FROM hospital_ward_items as hw 
            left join hospital_ward_tbl as hwt on hw.ward_id=hwt.id
            where hw.hospital_id='$hospital_id' group by hw.ward_id";

    $query  = $this->db->query($sql);
    $data   = $query->result();
    $result = $query->result_array();
    return $result;
  }
}
?>