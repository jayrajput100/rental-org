<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/*
 *
 *
 *

 - Fire Base Send Notification Throught Google Fcm Server 
 
 - Use  For Firebase Send Notification For Driver Notification
   in the Application.Which Notification Generates Here throught
   this Helper and Send IT.


 *
 *
 */
 
 function FireBase_Send_Notification($fcm_body,$order_id,$order_type)
 {
 	 // for sending a message u want device token and fcm server key
     
     //static token
      $notify=& get_instance();
      //$device_tokens_array=array();
      $notify->load->model('Notification_mdl'); 
      $data['driver']=$notify->Notification_mdl->Fetch_All_Driver();
      foreach ($data['driver'] as $key => $value) 
      {
         if($value['driver_device_token']!='' && $value['driver_device_token']!=null)
         {
          $device_tokens_array[]=$value['driver_device_token'];
         } 
      }
      $device_tokens = $device_tokens_array; 
     

     if($order_type=="NA")
     {
     //FCM Message 
     $fcm_msg = array
          (
		   'body' 	=>$fcm_body,
		   'title'	=>"JB Medical - New Order",
             	     'icon'	=> 'ic_launcher', /*Default android Icon / Change For Ur Requirments */
             	     "content_available"=>true,
             	     "badge"=>"1",
             	     "priority"=>"high",
              	     'sound' => 'default'      /*Default sound*/
          );
     }
     else if($order_type=="PO")
     {
          //FCM Message 
     $fcm_msg = array
          (
		   'body' 	=>$fcm_body,
		   'title'	=>"JB Medical - Pickup Order",
             	     'icon'	=> 'ic_launcher', /*Default android Icon / Change For Ur Requirments */
             	     "content_available"=>true,
             	     "badge"=>"1",
             	     "priority"=>"high",
              	     'sound' => 'default'      /*Default sound*/
          );
     }
     else if($order_type=="AD")
     {
              //FCM Message 
     $fcm_msg = array
          (
		   'body' 	=>$fcm_body,
		   'title'	=>"JB Medical - Allocate Order",
             	     'icon'	=> 'ic_launcher', /*Default android Icon / Change For Ur Requirments */
             	     "content_available"=>true,
             	     "badge"=>"1",
             	     "priority"=>"high",
              	     'sound' => 'default'      /*Default sound*/
          );
     }
      else if($order_type=="FR")
     {
              //FCM Message 
     $fcm_msg = array
          (
		   'body' 	=>$fcm_body,
		   'title'	=>"JB Medical - Faulty Order",
             	     'icon'	=> 'ic_launcher', /*Default android Icon / Change For Ur Requirments */
             	     "content_available"=>true,
             	     "badge"=>"1",
             	     "priority"=>"high",
              	     'sound' => 'default'      /*Default sound*/
          );
     }
     
     
     
     
     
     
     
    //data
    $fcm_data =[
                 'id'=>$order_id  
          
        ];
    // FCM Fields Combining Arrary
    $fcm_fields = [
                    'registration_ids' => $device_tokens,
                     'data'	    => $fcm_msg ,
                     'notification'=>$fcm_msg,
                  ];
    // FCM Header 

    $fcm_headers = array
		      (
				 'Authorization: key=' . FireBase_API_Key,
				 'Content-Type: application/json'
			  );

	//FCM Send Response To The Server for that intialize curl  
	    
	  $fcm_response = curl_init();
		curl_setopt( $fcm_response,CURLOPT_URL,FireBase_URL );
		curl_setopt( $fcm_response,CURLOPT_POST,true);
		curl_setopt( $fcm_response,CURLOPT_HTTPHEADER,$fcm_headers);
		curl_setopt( $fcm_response,CURLOPT_RETURNTRANSFER, true );
		curl_setopt( $fcm_response,CURLOPT_SSL_VERIFYPEER, false );
		curl_setopt( $fcm_response,CURLOPT_POSTFIELDS, json_encode($fcm_fields) );
		$result = curl_exec($fcm_response);
		curl_close($fcm_response);
        //Echo Result Of FireBase Server
        //echo $result;		                
        $result=(json_decode($result,true));
        //save the response in the database
       foreach ($data['driver'] as $key => $value) 
      {    

         if($value['driver_device_token']!='' && $value['driver_device_token']!=null)
         {
            $fcm_response =array(
        	                  'multicast_id'=>$result['multicast_id'],
                              'google_message_id'=>$result['results'][0]['message_id'],
                              'driver_id'=>$value['id'],
                              'driver_device_token'=>$value['driver_device_token'],
                              'notification_message_title'=>FireBase_Message_Title,
                              'notification_message_body' =>$fcm_body,
                              'notification_message_icon' =>'logo_web',
                              'notification_message_status'=>isset($result['success'])?1:0,
                              'notification_message_sound'=>'default',
                              'date_created'=>Date('Y-m-d H:i:s'),
                              'ip_address'  =>$_SERVER['REMOTE_ADDR']
                            ); 
        
           $notify->Notification_mdl->driver_notification_fcm($fcm_response);
        } 
 
    }
    
    
}

 function FireBase_Particular_Driver_Send_Notification($fcm_body,$driver_id)
{
     // for sending a message u want device token and fcm server key
     
      //static token
       $notify=& get_instance();
      //$device_tokens_array=array();
      $notify->load->model('Notification_mdl'); 
      $data['driver']=$notify->Notification_mdl->Particular_Driver($driver_id);  
       foreach ($data['driver'] as $key => $value) 
      {
         if($value['driver_device_token']!='' && $value['driver_device_token']!=null)
         {
          $device_tokens_array[]=$value['driver_device_token'];
         } 
      }
      $device_tokens = $device_tokens_array; 
               //FCM Message 
     $fcm_msg = array
          (
		   'body' 	=>$fcm_body,
		   'title'	=>"JB Medical - Allocate Order",
             	     'icon'	=> 'ic_launcher', /*Default android Icon / Change For Ur Requirments */
             	     "content_available"=>true,
             	     "badge"=>"1",
             	     "priority"=>"high",
              	     'sound' => 'default'      /*Default sound*/
          );
    
      //data
    $fcm_data =[
                 'id'=>$order_id  
          
        ];
    // FCM Fields Combining Arrary
    $fcm_fields = [
                    'registration_ids' => $device_tokens,
                     'data'	    => $fcm_msg ,
                     'notification'=>$fcm_msg,
                  ];
    // FCM Header 

    $fcm_headers = array
		      (
				 'Authorization: key=' . FireBase_API_Key,
				 'Content-Type: application/json'
			  );

	//FCM Send Response To The Server for that intialize curl  
	    
	  $fcm_response = curl_init();
		curl_setopt( $fcm_response,CURLOPT_URL,FireBase_URL );
		curl_setopt( $fcm_response,CURLOPT_POST,true);
		curl_setopt( $fcm_response,CURLOPT_HTTPHEADER,$fcm_headers);
		curl_setopt( $fcm_response,CURLOPT_RETURNTRANSFER, true );
		curl_setopt( $fcm_response,CURLOPT_SSL_VERIFYPEER, false );
		curl_setopt( $fcm_response,CURLOPT_POSTFIELDS, json_encode($fcm_fields) );
		$result = curl_exec($fcm_response);
		curl_close($fcm_response);
        //Echo Result Of FireBase Server
        //echo $result;		                
        $result=(json_decode($result,true));
        //save the response in the database
       foreach ($data['driver'] as $key => $value) 
      {    

         if($value['driver_device_token']!='' && $value['driver_device_token']!=null)
         {
            $fcm_response =array(
        	                  'multicast_id'=>$result['multicast_id'],
                              'google_message_id'=>$result['results'][0]['message_id'],
                              'driver_id'=>$value['id'],
                              'driver_device_token'=>$value['driver_device_token'],
                              'notification_message_title'=>"JB Medical - Allocate Order",
                              'notification_message_body' =>$fcm_body,
                              'notification_message_icon' =>'logo_web',
                              'notification_message_status'=>isset($result['success'])?1:0,
                              'notification_message_sound'=>'default',
                              'date_created'=>Date('Y-m-d H:i:s'),
                              'ip_address'  =>$_SERVER['REMOTE_ADDR']
                            ); 
        
           $notify->Notification_mdl->driver_notification_fcm($fcm_response);
        } 
 
    }
        
}

  






