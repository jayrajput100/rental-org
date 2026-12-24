<script>
//driver login start
  function driver_user_pending(x)
  {
     var y=x.split(",");
     var driver_user_pending='<form method="post" action="<?php echo base_url(); ?>driver_user/pendingview" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="3"><input type="hidden" name="all_parent_id" id="all_parent_id" value="2"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form"> '+y[0]+'</a></form>';
     return driver_user_pending;
  }
  function driver_user_pending_action(x)
  {
     var y=x.split(",");
     var driver_user_pending_action='<input type="hidden" name="accept_order_id'+y[0]+'" id="accept_order_id'+y[0]+'" value="'+y[0]+'">';
     driver_user_pending_action+='<form method="post" action="<?php echo base_url(); ?>driver_user/pendingview" target="_self">';
     driver_user_pending_action+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"></form>';
     driver_user_pending_action+='<a class="actionbtn accept_order" data-toggle="modal" id="accept_order_'+y[0]+'" data-id='+y[0]+'><span class="fa fa-automobile"></span> Accept Order</a>';
     return driver_user_pending_action;
  }
  function driver_user_onroute(x)
  {
    var y=x.split(",");
    var onroute_order='<form method="post" action="<?php echo base_url(); ?>driver_user/detailview" target="_self" id="frm'+y[0]+'"> <input type="hidden" name="order_id" id="order_id" value="'+y[0]+'">';
      onroute_order+='<input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="4"><input type="hidden" name="all_parent_id" id="all_parent_id" value="2">';
      onroute_order+='<a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form"> '+y[0]+'</a></form>';
      return onroute_order;
  }
/*  function driver_user_onroute_action(x)
  {
    var y=x.split(",");
     
    var driver_user_action='<input type="hidden" name="ord_id_'+y[0]+'; ?>" id="ord_id_'+y[0]+'" value="'+y[0]+'">';
       driver_user_action+='<input type="hidden" name="hosp_id_'+y[0]+'" id="hosp_id_'+y[0]+'" value="'+y[1]+'">';
       driver_user_action+='<input type="hidden" name="wrd_id_'+y[0]+'" id="wrd_id_'+y[0]+'" value="'+y[2]+'">';
       driver_user_action+='<form method="post" action="<?php echo base_url(); ?>driver_user/detailview" target="_self"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'">';
       driver_user_action+='<input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'">';
       driver_user_action+='<input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"></form>';
       driver_user_action+='<a class="dropdown-item actionbtn" href="#"  data-toggle="modal" id="deliver_order_'+y[0]+'" data-id='+y[0]+'><span class="fa fa-road"></span> Deliver Order</a>';
     return  driver_user_action;
    
  }*/
  function driver_user_onroute_action(x)
  {
     var y=x.split(",");
      var driver_user_action='<input type="hidden" name="ord_id_'+y[0]+'; ?>" id="ord_id_'+y[0]+'" value="'+y[0]+'">';
     driver_user_action+='<input type="hidden" name="hosp_id_'+y[0]+'" id="hosp_id_'+y[0]+'" value="'+y[1]+'">';
     driver_user_action+='<input type="hidden" name="wrd_id_'+y[0]+'" id="wrd_id_'+y[0]+'" value="'+y[2]+'">';
      driver_user_action+='<div class="dropdown dropdown-typical"><a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a><div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
    
     driver_user_action+='<form method="post" action="<?php echo base_url(); ?>driver_user/detailview" target="_self"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'">';
     driver_user_action+='<input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'">';
     driver_user_action+='<input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'">';
     driver_user_action+='<a class="dropdown-item actionbtn1" href="#"  data-toggle="modal" id="deliver_order_'+y[0]+'" data-id='+y[0]+'><span class="fa fa-road"></span> Deliver Order</a></form>';
     driver_user_action+='<a class="dropdown-item unaccept_deliver" data-toggle="modal" id="unaccept_deliver_'+y[0]+' " data-id='+y[0]+'><span class="fa fa-automobile" ></span> Unaccept Order</a>';
     driver_user_action+="</div></div>"; 
     return  driver_user_action;
  }
 function driver_user_complete_delivery(x)
  { 
     var y=x.split(",");
     
     var completed_delivery='<form method="post" action="<?php echo base_url(); ?>driver_user/detailview" target="_self" id="frm'+y[0]+'" >';
        completed_delivery+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="5"><input type="hidden" name="all_parent_id" id="all_parent_id" value="2">';
        completed_delivery+='<a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form"> '+y[0]+'</a></form>';
    return completed_delivery;
  }
 
 function completed_action(x)
  {
    var y=x.split(",");
    
    var completed_action='<a class="swal-btn-warning actionbtn" href="../'+y[1]+'" id="Get_Agreement_'+y[0]+'" target="_blank"><span class="fa fa-file-text"></span> Aggrement</a>';
    return completed_action;    

  }
  function pending_pickup_id(x)
  { 
    var y=x.split(",");
    var pending_pickup='<form method="post" action="<?php echo base_url(); ?>driver_user/detailview" target="_self" id="frm'+y[0]+'" >';
        pending_pickup+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="7"><input type="hidden" name="all_parent_id" id="all_parent_id" value="6">';
        pending_pickup+='<a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form"> '+y[0]+'</a></form>';
        return pending_pickup;
  }
  function pending_pickup_action(x)
  {
    var y=x.split(",");
    var pending_pickup_action='<input type="hidden" name="accept_pickup_id'+y[0]+'" id="accept_pickup_id'+y[0]+'" value="'+y[0]+'">';
      pending_pickup_action+='<div class="dropdown dropdown-typical"><a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a><div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
      pending_pickup_action+='<form method="post" action="<?php echo base_url(); ?>driver_user/detailview" target="_self" id="frm'+y[0]+'">';
      pending_pickup_action+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="7"><input type="hidden" name="all_parent_id" id="all_parent_id" value="6">';
      pending_pickup_action+='<a href="#" data-toggle="modal" class="dropdown-item" onclick="submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form><a class="dropdown-item accept_pickup" data-toggle="modal" id="accept_pickup_'+y[0]+' " data-id='+y[0]+'><span class="fa fa-automobile" ></span> Accept Pickup</a></div></div>';
    return pending_pickup_action;
  }
  function my_pickup(x)
  {
     var y=x.split(",");
     var my_pickup ='<form method="post" action="<?php echo base_url(); ?>driver_user/detailview" target="_self" id="frm'+y[0]+'" > <input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"> <input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="8"><input type="hidden" name="all_parent_id" id="all_parent_id" value="6"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form"> '+y[0]+'</a> </form>';
     return my_pickup;
  }
  function my_pickup_action(x)
  {
    var y=x.split(",");
    <?php $driver_id=$_SESSION['drivers']['driver_id'];
     $data['driver_available']=$this->Driver_mdl->Driver_Availability($driver_id);
    ?>
    var action='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">'
      action+='<div class="dropdown dropdown-typical">';
      action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a>';
      action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
      action+='<form method="post" action="<?php echo base_url(); ?>driver_user/detailview" target="_self" id="frm'+y[0]+'">';
      action+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="8"><input type="hidden" name="all_parent_id" id="all_parent_id" value="6">';
      action+='<a href="#" data-toggle="modal" class="dropdown-item" onclick="submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form>';
      <?php if($data['driver_available']==1){ ?>
      action+='<form method="post" action="<?php echo base_url(); ?>driver_user/pickuporder" target="_self" id="pickup_frm'+y[0]+'">';
      action+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="8"><input type="hidden" name="all_parent_id" id="all_parent_id" value="6">';
     action+='<a href="#" data-toggle="modal" class="dropdown-item" onclick="unaccept_pickup('+y[0]+')" id="submit_form"><span class="fa fa-automobile"></span> Unaccept Pickup</button> </form>';
      action+='<a href="#" data-toggle="modal" class="dropdown-item" onclick="pickup_submit('+y[0]+')" id="submit_form"><span class="fa fa-automobile"></span> Pickup Order</button> </form>';
      <?php } ?>
      action+='</div></div>';
   return action;
  }
  function completed_pickup(x)
  {
     var y=x.split(",");
     var completed_pickup='<form method="post" action="<?php echo base_url(); ?>driver_user/detailview" target="_self" id="frm'+y[0]+'" >';
        completed_pickup+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="9"><input type="hidden" name="all_parent_id" id="all_parent_id" value="6">';
        completed_pickup+='<a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form"> '+y[0]+'</a></form>';
    return completed_pickup;   
  }
  function completed_pickup_duration(x)
  { 
    var y=x.split(",");
    var oneDay = 24*60*60*1000; // hours*minutes*seconds*milliseconds
    var firstDate = new Date(y[0]);
    var secondDate = new Date(y[1]);
    var diffDays = Math.round(Math.abs((firstDate.getTime() - secondDate.getTime())/(oneDay)));
    
    if(diffDays=='0')
    {
      diffDays='1';
    }
    return diffDays;
  }
  function completed_pickup_action(x)
  {
     var y=x.split(",");
     var completed_pickup_action='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';
      completed_pickup_action+='<div class="dropdown dropdown-typical">';
      completed_pickup_action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a>';
      completed_pickup_action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
      completed_pickup_action+='<form method="post" action="<?php echo base_url(); ?>driver_user/detailview" target="_self" id="frm'+y[0]+'">';
      completed_pickup_action+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="9"><input type="hidden" name="all_parent_id" id="all_parent_id" value="6">';
      completed_pickup_action+='<a href="#" data-toggle="modal" class="dropdown-item" onclick="submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form></div></div>';
      return completed_pickup_action;
  }
  function pending_faulty(x)
  {
    var y=x.split(", ");
    var pending_faulty='<form method="post" action="<?php echo base_url(); ?>driver_user/faultyview" target="_self" id="faulty_frm'+y[0]+'">';
       pending_faulty+='<input type="hidden" name="order_id" id="order_id" value="'+y[1]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[2]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[3]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[0]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="11"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10">';
       pending_faulty+='<a href="#" data-toggle="modal" onclick="faulty_submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a> </form>';
    return pending_faulty;       
  }
  function pending_faulty_order(x)
  {
    var y=x.split(", ");
    var pending_faulty='<form method="post" action="<?php echo base_url(); ?>driver_user/orderview" target="_self" id="frm'+y[1]+'">';
    pending_faulty+='<input type="hidden" name="order_id" id="order_id" value="'+y[1]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[2]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[3]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[0]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="11"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10">';
    pending_faulty+='<a href="#" data-toggle="modal" onclick="submit('+y[1]+')" target="_self"  id="submit_form">'+y[1]+'</a> </form>';
    return pending_faulty;       
  }
  function pending_faulty_action(x)
  {
     var y=x.split(", ");
    var pending_faulty_action='<input type="hidden" name="my_order_id'+y[0]+'" id="my_order_id'+y[0]+'" value="'+y[0]+'">';
    pending_faulty_action+='<input type="hidden" name="my_faulty_id'+y[0]+'" id="my_faulty_id'+y[0]+'" value="'+y[3]+'">';
    pending_faulty_action+='<div class="dropdown dropdown-typical">';
    pending_faulty_action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';
    pending_faulty_action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
    pending_faulty_action+='<form method="post" action="<?php echo base_url(); ?>driver_user/faultyview" target="_self" id="faulty_frm'+y[3]+'">';
    pending_faulty_action+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="11"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10">';
    pending_faulty_action+='<a href="#" data-toggle="modal" class="dropdown-item" onclick="faulty_submit('+y[3]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a> </form>';
    pending_faulty_action+='<a class="dropdown-item accept_faulty" data-toggle="modal" id="accept_faulty_'+y[0]+'" data-id='+y[0]+'><span class="fa fa-automobile"></span> Accept Faulty</a></div></div>';
    return pending_faulty_action;              
  }
  function myfaulty(x)
  {
    var y=x.split(", ");
    var myfaulty='<form method="post" action="<?php echo base_url(); ?>driver_user/faultyview" target="_self" id="faulty_frm'+y[3]+'" >';
    myfaulty+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="12"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10">';
    myfaulty+='<a href="#" data-toggle="modal" onclick="faulty_submit('+y[3]+')" target="_self"  id="submit_form">'+y[3]+'</a></form>';
   return myfaulty;
  }
  function myfaulty_order(x)
  {
    var y=x.split(",");
      var myfaulty_order='<form method="post" action="<?php echo base_url(); ?>driver_user/orderview" target="_self" id="frm'+y[0]+'" >';
        myfaulty_order+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'">';
        myfaulty_order+='<input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="12"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10">';
        myfaulty_order+='<a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';
        return myfaulty_order;
  }
  function myfaulty_action(x)
  {
    var y=x.split(", ");
    <?php $driver_id=$_SESSION['drivers']['driver_id'];
     $data['driver_available']=$this->Driver_mdl->Driver_Availability($driver_id);
    ?>
    var myfaulty_action='<input type="hidden" name="my_order_id'+y[0]+'" id="my_order_id'+y[0]+'" value="'+y[0]+'">';
    myfaulty_action+='<input type="hidden" name="my_faulty_id'+y[0]+'" id="my_faulty_id'+y[0]+'" value="'+y[3]+'">';
    myfaulty_action+='<div class="dropdown dropdown-typical"><a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';
    myfaulty_action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
    myfaulty_action+='<form method="post" action="<?php echo base_url(); ?>driver_user/faultyview" target="_self" id="faulty_frm'+y[3]+'">';
    myfaulty_action+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'">';
    myfaulty_action+='<input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'">';
    myfaulty_action+='<input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'">';
    myfaulty_action+='<input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="12"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10">';
    myfaulty_action+='<a href="#" data-toggle="modal" class="dropdown-item" onclick="faulty_submit('+y[3]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form>';
    <?php if($data['driver_available']==1){ ?>
    myfaulty_action+='<form method="post" action="<?php echo base_url(); ?>driver_user/checkfaulty" target="_self" id="check_faulty_frm'+y[3]+'">';
    myfaulty_action+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'">';
    myfaulty_action+='<input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'">';
    myfaulty_action+='<input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'">';
    myfaulty_action+='<input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="12"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10">';
    myfaulty_action+='<a href="#" data-toggle="modal" class="dropdown-item" onclick="check_faulty_submit('+y[3]+')" id="submit_form"><span class="glyphicon glyphicon-pencil"></span> Check Faulty</button></form>';
    <?php } ?>
    myfaulty_action+='</div></div>';
    return myfaulty_action;
  }
  function completed_faulty(x) 
  {
     var y=x.split(", ");
     var completed_faulty='<form method="post" action="<?php echo base_url(); ?>driver_user/completefaultyview" target="_self" id="faulty_frm'+y[3]+'" >';
      completed_faulty+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'">';
      completed_faulty+='<input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'">';
      completed_faulty+='<input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'">';
      completed_faulty+='<input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="13"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10">';
      completed_faulty+='<a href="#" data-toggle="modal" onclick="faulty_submit('+y[3]+')" target="_self"  id="submit_form">'+y[3]+'</a></form>';
    return completed_faulty;
  }
  function completed_faulty_order(x)
  {
    var y=x.split(",");
    var completed_faulty_order='<form method="post" action="<?php echo base_url(); ?>driver_user/completedorderview" target="_self" id="frm'+y[0]+'" >';
    completed_faulty_order+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'">';
    completed_faulty_order+='<input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'">';
    completed_faulty_order+='<input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'">';
    completed_faulty_order+='<input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="13"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10">';
    completed_faulty_order+='<a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';  
    return completed_faulty_order;       
  }
  function completed_faulty_action(x)
  {
      var y=x.split(", ");
      var action='<input type="hidden" name="my_order_id'+y[0]+'" id="my_order_id'+y[0]+'" value="'+y[0]+'">';
      action+='<input type="hidden" name="my_faulty_id'+y[0]+'" id="my_faulty_id'+y[0]+'" value="'+y[3]+'">';
      action+='<div class="dropdown dropdown-typical">';
      action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';
      action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
      action+='<form method="post" action="<?php echo base_url(); ?>driver_user/completefaultyview" target="_self" id="faulty_frm'+y[3]+'">';
      action+='<input type="hidden" name="order_id" id="order_id" value="'+y[0]+'">';
      action+='<input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'">';
      action+='<input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'">';
      action+='<input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="13"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10">';
      action+='<a href="#" data-toggle="modal" class="dropdown-item" onclick="faulty_submit('+y[3]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form></div></div>';
      return action;
  }
  function warehouse_stock_action(x)
  {
    
    var warehouse_action='<form method="post" target="_self" action ="<?php echo base_url();?>driver_user/warehousestockview">';
     warehouse_action+='<input type="hidden" name="prd_id" value="'+x+'" /><input type="hidden" name="all_menu_id" id="all_menu_id" value="14">';
     warehouse_action+='<div class="btn-group btn-group-sm" style="float: none;">';
     warehouse_action+='<button type="submit" class="btn btn-sm btn-default" style="float: none;"><span class="fa fa-eye"></span></button></div></form>';
     return warehouse_action;
  }

function pickup_submit(name) 
{
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":name
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        $("#pickup_frm"+name).submit(); 
      }
    }
  }); 
}
function action_driver_user_onrent(x)
{
   var y=x.split(",");

  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<input type='hidden' name='draft_order_id_"+y[0]+"' id='draft_order_id_"+y[0]+"' value='"+y[0]+"'>";

  action+="<form method='post' action='<?php echo base_url(); ?>driver_user/detailview' target='_self' id='frm"+y[0]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[1]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[2]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='7'><input type='hidden' name='all_parent_id' id='all_parent_id' value='6'><a href='#' data-toggle='modal' class='dropdown-item' onclick='submit("+y[0]+")' id='submit_form'><span class='glyphicon glyphicon-eye-open'></span> View Order</a></form>";

  action+="<a class='dropdown-item' href='../"+y[3]+"' id='Get_Agreement_"+y[0]+"' target='_blank'><span class='fa fa-file-text'></span> Aggrement</a>";
  action+='<a class="dropdown-item " id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#order_transfer_'+y[0]+'" data-id="'+y[0]+'" data-ward-id="'+y[2]+'" data-hospital-id="'+y[1]+'" onclick="driveruser_order_transfer_mdl('+y[0]+','+y[1]+','+y[2]+')"><span class="fa fa-automobile"></span> Order Transfer</a>';   
  action+='<a class="dropdown-item pickup_order_id" href="#"  data-toggle="modal" onclick=pickup_request('+y[0]+')><span class="glyphicon glyphicon-thumbs-up"></span> PickUp Request</a>';
  return action;
}
function check_faulty_submit(name) 
{
 
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/faulty_order_detail",
    type: "POST",
    data: 
    {
      "id":name
    },
    success: function (data) 
    {
      
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        $("#check_faulty_frm"+name).submit(); 
      }
    }
  }); 
}
 //end driver login
</script>