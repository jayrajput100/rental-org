<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

	function create_notification($order_id,$from_user_id,$from_user_type,$hospital_id,$ward_id,$description,$link)
	{
         // For Placing Order Notication Logics Here 

         // check the from usertype first then we will decide this notification who sees
         // if order is placed usertype=="admin" then  ward 
         // notification shows Particular Hospital Particular Wards and All its Wards and All the driver and  Admin User
         
         // else if order is placed usertype=="warduser" then
         //Admin Shows Its Notification and 
         //Particular Ward Shows Its Order
         //And Its Hospital Shows Its Order
		 //And All The Driver Shows Its Order As Notification


		// else if Driver Accept order  then
		// Admin Receives The Notification 
		// Particular ward shows Recives The Notification 
		// Hospital Receives the notification

         $notify=& get_instance();
         $notify->load->model('Notification_mdl'); 	
         //step:1 Admin Place Order notification
		 //fetch all the Driver For The notication
		 $data['driver']=$notify->Notification_mdl->All_Driver();
		 $data['admin']=$notify->Notification_mdl->All_Admin();
		 if($from_user_type=="A")
		 { 
	             //create the array of Admin Notification
			 	 $hospital_notification=array(
					                        'order_id'=>$order_id,
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$hospital_id,
			 	 	                        'to_user_type'=>'H',
			 	 	                        'link'=>$link.',hospital',
			 	 	                        'merchant_id'=>'1'
			 	);
	            //insert it ok
			 	$notify->Notification_mdl->insert_notification($hospital_notification); 

				$ward_user_data=explode(',',$ward_id);

				if($ward_user_data[1]!='')
				{
					$ward_id=$ward_user_data[0];
					$data['ward_user']=$notify->Notification_mdl->All_Ward_User($ward_id);

					if(isset($data['ward_user']))
					{ 
					   
					 foreach ($data['ward_user'] as $key => $value) 
					 {
							$ward_notification=array(
								'order_id'=>$order_id,
								'is_read'=>0,
								'date'=>date('Y-m-d H:i:s'),
								'description'=>$description,
								'from_user_id'=>$from_user_id,
								'from_user_type'=>$from_user_type,
								'to_user_id'=>$value['id'],
								'to_user_type'=>'W',
								'link'=>$link.',ward',
								'merchant_id'=>'1'
	                        );
					  //insert it ok
					  $notify->Notification_mdl->insert_notification($ward_notification);
					 } 	
					   
					}	 

	             foreach ($data['driver'] as $key => $value) 
	             {
	            	   $driver_notification=array(
						                    'order_id'=>$order_id,
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$value['id'],
											'to_user_type'=>'D',
			 	 	                        'link'=>$link.',driver',
			 	 	                        'merchant_id'=>'1',
			 	 	                        'driver_img_path'=>$value['photo']

										  );
	                $notify->Notification_mdl->insert_notification($driver_notification); 

				 }
				}
				else
				{
					$data['ward_user']=$notify->Notification_mdl->All_Ward_User($ward_id);

					if(isset($data['ward_user']))
                { 
                   
                 foreach ($data['ward_user'] as $key => $value) 
                 {
                  		$ward_notification=array(
							                'order_id'=>$order_id,
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$value['id'],
			 	 	                        'to_user_type'=>'W',
			 	 	                        'link'=>$link.',ward',
			 	 	                        'merchant_id'=>'1'
                                            
			 	                         );
	              //insert it ok
	              $notify->Notification_mdl->insert_notification($ward_notification);
                 } 	
			       
				}
					foreach ($data['driver'] as $key => $value) 
					{
						  $driver_notification=array(
							                     'order_id'=>$order_id,
												 'is_read'=>0,
												 'date'=>date('Y-m-d H:i:s'),
												 'description'=>$description,
												 'from_user_id'=>$from_user_id,
												 'from_user_type'=>$from_user_type,
												 'to_user_id'=>$value['id'],
												 'to_user_type'=>'D',
												 'link'=>$link.',driver',
												 'merchant_id'=>'1',
												 'driver_img_path'=>$value['photo']
   
											 ); 
					   $notify->Notification_mdl->insert_notification($driver_notification); 
   
					}	
				}

		 } //complete notification Admin
		 elseif ($from_user_type=="W") 
		 {

		 	  $hospital_notification=array(
				                            'order_id'=>$order_id,
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$hospital_id,
			 	 	                        'to_user_type'=>'H',
			 	 	                        'link'=>$link.',hospital',
			 	 	                        'merchant_id'=>'1'
			 	 	                    );
		 	 $notify->Notification_mdl->insert_notification($hospital_notification); 	
             
             foreach ($data['admin'] as $key => $value) 
	         {
		             $admin_notification=array( 
						                            'order_id'=>$order_id,
					 	 	                        'is_read'=>0,
					 	 	                        'date'=>date('Y-m-d H:i:s'),
					 	 	                        'description'=>$description,
					 	 	                        'from_user_id'=>$from_user_id,
					 	 	                        'from_user_type'=>$from_user_type,
					 	 	                        'to_user_id'=>$value['admin_id'],
					 	 	                        'to_user_type'=>'A',
					 	 	                        'link'=>$link.',admin',
													'merchant_id'=>'1'
													  
					 	                         );
            

                  $notify->Notification_mdl->insert_notification($admin_notification); 

			}
			$ward_user_data=explode(',',$ward_id);
		    if($ward_user_data[1]!='')
			{
             foreach ($data['driver'] as $key => $value) 
	         {
	            	    $driver_notification=array(
							'order_id'=>$order_id,
			 	 	        'is_read'=>0,
			 	 	        'date'=>date('Y-m-d H:i:s'),
			 	 	        'description'=>$description,
			 	 	        'from_user_id'=>$from_user_id,
			 	 	        'from_user_type'=>$from_user_type,
			 	 	        'to_user_id'=>$value['id'],
			 	 	        'to_user_type'=>'D',
			 	 	        'link'=>$link.',driver',
			 	 	        'merchant_id'=>'1',
			 	 	        'driver_img_path'=>$value['photo']
						 );
	  
	                $notify->Notification_mdl->insert_notification($driver_notification); 
			 }
			}
			else
			{
			 foreach ($data['driver'] as $key => $value) 
	         {
	            	    $driver_notification=array(
							'order_id'=>$order_id,
			 	 	        'is_read'=>0,
			 	 	        'date'=>date('Y-m-d H:i:s'),
			 	 	        'description'=>$description,
			 	 	        'from_user_id'=>$from_user_id,
			 	 	        'from_user_type'=>$from_user_type,
			 	 	        'to_user_id'=>$value['id'],
			 	 	        'to_user_type'=>'D',
			 	 	        'link'=>$link.',driver',
			 	 	        'merchant_id'=>'1',
			 	 	        'driver_img_path'=>$value['photo']
						 );
						  
	                $notify->Notification_mdl->insert_notification($driver_notification); 

			 }
			} 


		 }//complete notification ward
		 elseif ($from_user_type=="D") 
		 {
		 	    //create the array of Admin Notification
			 	 $hospital_notification=array(
					                        'order_id'=>$order_id,
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$hospital_id,
			 	 	                        'to_user_type'=>'H',
			 	 	                        'link'=>$link.',hospital',
			 	 	                        'merchant_id'=>'1'
			 	 	                    );
	            //insert it ok
			 	$notify->Notification_mdl->insert_notification($hospital_notification); 
                
                 $driver_image=$notify->Notification_mdl->Fetch_Driver_Image($from_user_id);
                 foreach ($data['admin'] as $key => $value) 
		         {
			              
			             $admin_notification=array(
							                            'order_id'=>$order_id,
						 	 	                        'is_read'=>0,
						 	 	                        'date'=>date('Y-m-d H:i:s'),
						 	 	                        'description'=>$description,
						 	 	                        'from_user_id'=>$from_user_id,
						 	 	                        'from_user_type'=>$from_user_type,
						 	 	                        'to_user_id'=>$value['admin_id'],
						 	 	                        'to_user_type'=>'A',
						 	 	                        'link'=>$link.',admin',
						 	 	                        'merchant_id'=>'1',
						 	 	                        'driver_img_path'=>$driver_image

						 	                         );
	            

	                  $notify->Notification_mdl->insert_notification($admin_notification); 

	            }
              
              $ward_or_user_id=explode(',',$ward_id);
              
              if($ward_or_user_id[1]!='')
              {
                 $ward_notification=array(
					                        'order_id'=>$order_id,
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$ward_or_user_id[1],
			 	 	                        'to_user_type'=>'W',
			 	 	                        'link'=>$link.',ward',
			 	 	                        'merchant_id'=>'1',
			 	 	                        'driver_img_path'=>$driver_image

			 	                         );
	              //insert it ok
	            $notify->Notification_mdl->insert_notification($ward_notification);

              }
              else
              { 
              	 $data['ward_user']=$notify->Notification_mdl->All_Ward_User($ward_or_user_id[0]);
              	if(isset($data['ward_user']))
                { 
                   
                 foreach ($data['ward_user'] as $key => $value) 
                 {
                  		$ward_notification=array(
							                'order_id'=>$order_id,
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$value['id'],
			 	 	                        'to_user_type'=>'W',
			 	 	                        'link'=>$link.',ward',
			 	 	                        'merchant_id'=>'1',
			 	 	                        'driver_img_path'=>$driver_image

			 	                         );
	              //insert it ok
	              $notify->Notification_mdl->insert_notification($ward_notification);
                 } 	
			       //return $data['ward_user'];
	            }
              }	
		 }	

	}
	
	function create_driver_user_notification($order_id,$from_user_id,$from_user_type,$hospital_id,$ward_id,$driver_id,$description,$link)
	{
		
	    $notify=& get_instance();
		$notify->load->model('Notification_mdl'); 	
		$data['driver_user']=$notify->Notification_mdl->All_Driver_User($driver_id);
		if($from_user_type=="A")
		{ 
		    $data['ward_user']=$notify->Notification_mdl->All_Ward_User($ward_id);
                 
                if(isset($data['ward_user']))
                { 
                   
                 foreach ($data['ward_user'] as $key => $value) 
                 {
                  		$ward_notification=array(
							                'order_id'=>$order_id,
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$value['id'],
			 	 	                        'to_user_type'=>'W',
			 	 	                        'link'=>$link.',ward',
			 	 	                        'merchant_id'=>'1',
											'driver_img_path'=>$data['driver_user'][0]['photo']

			 	                         );
	              //insert it ok
	              $notify->Notification_mdl->insert_notification($ward_notification);
                 } 	
			       
	            }
	            foreach ($data['driver_user'] as $key => $value) 
	            {
	            	   $driver_notification=array(
						                    'order_id'=>$order_id,						                    
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$value['id'],
			 	 	                        'to_user_type'=>'D',
			 	 	                        'link'=>$link.',driver',
			 	 	                        'merchant_id'=>'1',
			 	 	                        'driver_img_path'=>$value['photo']

			 	                         );
			 	                        
	                $notify->Notification_mdl->insert_notification($driver_notification); 

	            }	 
		}
	}

	function driver_main_notification($from_user_id,$from_user_type,$driver_id,$description)
	{
		
	    $notify=& get_instance();
		$notify->load->model('Notification_mdl'); 	
		$data['driver_user']=$notify->Notification_mdl->main_Driver_User($driver_id);
		if($from_user_type=="A")
		{ 
		    foreach ($data['driver_user'] as $key => $value) 
	        {
	            	   $driver_notification=array(
						                    'order_id'=>$driver_id,
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$value['id'],
			 	 	                        'to_user_type'=>'D',
			 	 	                        'link'=>$driver_id.',driver',
			 	 	                        'merchant_id'=>'1',
			 	 	                        'driver_img_path'=>$value['photo']

			 	                         );
			 	                        
	                $notify->Notification_mdl->insert_notification($driver_notification); 

	        }	 
		}
	}

	function ward_transfer_notification($order_id,$from_user_id,$from_user_type,$hospital_id,$ward_id,$description,$link)  
    {
         	$notify=& get_instance();
            $notify->load->model('Notification_mdl');
            $data['admin']=$notify->Notification_mdl->All_Admin();
            if ($from_user_type=="W") 
		   {

		 	  $hospital_notification=array(
				                            'order_id'=>$order_id,
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$hospital_id,
			 	 	                        'to_user_type'=>'H',
			 	 	                        'link'=>$link.',hospital',
			 	 	                        'merchant_id'=>'1'
			 	 	                    );
		 	 $notify->Notification_mdl->insert_notification($hospital_notification); 	
             
             foreach ($data['admin'] as $key => $value) 
	         {
		        $admin_notification=array(
                                                    'order_id'=>$order_id,
                                                    'is_read'=>0,
					 	 	                        'date'=>date('Y-m-d H:i:s'),
					 	 	                        'description'=>$description,
					 	 	                        'from_user_id'=>$from_user_id,
					 	 	                        'from_user_type'=>$from_user_type,
					 	 	                        'to_user_id'=>$value['admin_id'],
					 	 	                        'to_user_type'=>'A',
					 	 	                        'link'=>$link.',admin',
					 	 	                        'merchant_id'=>'1'

					 	                         );
            

                  $notify->Notification_mdl->insert_notification($admin_notification); 

            }
            $ward_notification=array(
				                            'order_id'=>$order_id,
			 	 	                        'is_read'=>0,
			 	 	                        'date'=>date('Y-m-d H:i:s'),
			 	 	                        'description'=>$description,
			 	 	                        'from_user_id'=>$from_user_id,
			 	 	                        'from_user_type'=>$from_user_type,
			 	 	                        'to_user_id'=>$ward_id,
			 	 	                        'to_user_type'=>'W',
			 	 	                        'link'=>$link.',ward',
			 	 	                        'merchant_id'=>'1'

			 	                         );
	              //insert it ok
	              $notify->Notification_mdl->insert_notification($ward_notification);
            


		   }//complete notification ward 	

    }  