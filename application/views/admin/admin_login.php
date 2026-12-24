<!DOCTYPE html>
<html>
<head lang="en">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>JB Medical</title>
<link href="<?php echo base_url(); ?>asset/img/favicon.144x144.png" rel="apple-touch-icon" type="image/png" sizes="144x144">
<link href="<?php echo base_url(); ?>asset/img/favicon.114x114.png" rel="apple-touch-icon" type="image/png" sizes="114x114">
<link href="<?php echo base_url(); ?>asset/img/favicon.72x72.png" rel="apple-touch-icon" type="image/png" sizes="72x72">
<link href="<?php echo base_url(); ?>asset/img/favicon.57x57.png" rel="apple-touch-icon" type="image/png">
<link href="<?php echo base_url(); ?>asset/img/favicon.png" rel="icon" type="image/png">
<link href="<?php echo base_url(); ?>asset/img/favicon.ico" rel="shortcut icon">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/separate/pages/login.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/font-awesome/font-awesome.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/lib/bootstrap-sweetalert/sweetalert.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>asset/css/main.css">
</head>

<body>
<div class="page-center">
  <div class="page-center-in">
    <div class="container-fluid">
      <form class="sign-box" method="post" >
        <div class="sign-avatar"> <img src="<?php echo base_url(); ?>asset/img/logo_web.png" alt=""> </div>
        <header class="sign-title"></header>
        <div class="form-group">
          <input type="text" class="form-control" name="username" id="username" placeholder="email / username"/>
        </div>
        <div class="form-group">
          <input type="password" class="form-control" name="password" id="password" placeholder="password"/>
        </div>
        <div class="form-group">
          <select id="dd_user_type" class="form-control">
            <option value="0">User Type</option>
            <option value="1">Admin</option>
            <option value="2">Driver</option>
            <option value="3">Hospital</option>
            <option value="4">Ward</option>
          </select>
        </div>
		   <div class="form-group">
                        <div class="float-left">
                            
                            
                        </div>
                        <div class="float-right reset">
                            <a  data-toggle="modal" data-target="#myModal">Forgot Password</a>
                        </div>
                    </div>
        <button type="button" name="submit" id="submit" class="btn btn-rounded">Sign in</button>
        <?php /*?><div class="container" style="text-align: center">
          <label >JBMedical Rental Web App V2.2</label>
			
        </div>
		   <p class="sign-note">Powered by <a href="https://web99.com" target="_blank">Web99</a></p><?php */?>
      </form>
      <!-- ----------------------Modal Start-------------------------------------------- -->
      <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <form id="resetPassword" name="resetPassword" method="post" action="<?php echo base_url();?>user/ForgotPassword" onsubmit ='return validate()'>
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
              <h1 class="text-center">Reset Password</h1>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-2">
                </div>
                           </div>
              <div class="row">
                
                <div class="col-md-12">
                  <fieldset>
                    <div class="form-group">
                      <input type="email" id="email_id" name="email_id" class="form-control input-lg" placeholder="E-mail Address"  required="true">
                    </div>
                  </fieldset>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
              <button type="button" name="reset_password" id="reset_password" class="btn btn-rounded btn-primary">Reset</button>
            </div>
          </form>
          </div>
        </div>
      </div>
      <!-- ----------------------Modal End---------------------------------------------->
    </div>
  </div>
</div>

<!--.page-center--> 
<script src="<?php echo base_url(); ?>asset/js/lib/jquery/jquery.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/tether/tether.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap/bootstrap.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap-sweetalert/sweetalert.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/plugins.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/match-height/jquery.matchHeight.min.js"></script> 
<script>

$('#reset_password').click(function(e)
{
  $email_id = $("#email_id").val();
  if($email_id=="")
  {
    swal({
                   title: "Please Enter Email!",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
  }
  else
  {
  $.ajax(
  {
    type: "POST",
    url: "<?php echo base_url();?>Admin_cntrl/ForgotPassword", 
    data: 
    {
      email_id:$email_id
    },
    success:function(data)
    { 
      if(data==1)
      {
        swal(
        {
          title: "Enter Valid Email Address!",
          text: "",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });
      }
      else
      {
        swal(
        {
          title: "Password Reset Successfully!",
          type: "success",
          showConfirmButton: false,
          timer: 1500
        },
        function(isConfirm)
        {
          location.reload();
        });
      }
    },
    error:function(data)
    {
    }
  });
}
});

$(function() 
{
  $('.page-center').matchHeight(
  {
    target: $('html')
  });

  $(window).resize(function()
  {
    setTimeout(function()
    {
        $('.page-center').matchHeight({ remove: true });
        $('.page-center').matchHeight({target: $('html')});
    },
    100);
  });
});
//----------Start Login Here---On Mouse Button Click---------------------------------------
$('#submit').click(function(e)
{
  $u_name = $("#username").val();
  $p_word = $("#password").val();
  $UserType=$('#dd_user_type').val();

  if($u_name !="" && $p_word!="" && $UserType!=0)
  {
    if($UserType==1)
    {
      $.ajax({type: "POST",
            url: "<?php echo base_url();?>Admin_cntrl/login", 
            data: {u_name:$u_name ,p_word:$p_word},

            success:function(data)
            { 
                
              if(data==0)
              {
                swal({
                   title: "Username or Password is invalid !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==1)
              {
                swal({
                   title: "No record found!",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==2)
              {
                swal({title: "Login Successfully !",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500
                    },
                    function(isConfirm)
                    {
                      location.reload();
                    });
              }
            },
            error:function(data)
            {

            }
          });
         return true; 
    }
    else if($UserType==2)
    {
      $.ajax({type: "POST",
            url: "<?php echo base_url();?>Driver_cntrl/Login_Check_Point", 
            data: {u_name:$u_name ,p_word:$p_word},

            success:function(data)
            {
              if(data==0)
              {
                swal({
                   title: "Username or Password is invalid !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==1)
              {
                swal({
                   title: "User is inactive !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==2)
              {
                swal({title: "Login Successfully !",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500
                    },
                    function(isConfirm)
                    {
                      window.location = "<?php echo base_url();?>driver_user";
                    });
              }
            },
            error:function(data)
            {
            }
          });
         return true;
    }
    else if($UserType==3)
    {
      $.ajax({type: "POST",
            url: "<?php echo base_url();?>Hospital_cntrl/Login_Check_Point_HAL", 
            data: {u_name:$u_name ,p_word:$p_word},

            success:function(data)
            {
              if(data==0)
              {
                swal({
                   title: "Username or Password is invalid !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==1)
              {
                swal({
                   title: "User is inactive !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==2)
              {
                swal({title: "Login Successfully !",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500
                    },
                    function(isConfirm)
                    {
                      window.location = "<?php echo base_url();?>hospitals";
                    });
              }
            },
            error:function(data)
            {
            }
          });
         return true;
    }
    else if($UserType==4)
    {
      $.ajax({type: "POST",
            url: "<?php echo base_url();?>Warduser_cntrl/Login_Check_Point", 
            data: {u_name:$u_name ,p_word:$p_word},

            success:function(data)
            {
              
              if(data==0)
              {
                swal({
                   title: "Username or Password is invalid !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==1)
              {
                swal({
                   title: "User is inactive !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==2)
              {
                swal({title: "Login Successfully !",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500
                    },
                    function(isConfirm)
                    {
                      window.location = "<?php echo base_url();?>wards";
                    });
              }
            },
            error:function(data)
            {
            }
          });
         return true;
    }
  }
  else if($UserType==0)
  {
    swal({title: "Select User Type!",
          text: "",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
          },
          function(isConfirm)
          {
            //location.reload();
          });
  }
  else
  {
    swal({title: "Enter Username or Password !",
          text: "",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
          },
          function(isConfirm)
          {
            //location.reload();
          });
  }
});
//------------End Login Here------On Mouse Button Click---------------------------------------

//------------Start Login Here------On Enter Key Press----------------------------------
$(document).keypress(function(e) 
{
  if(e.which == 13) 
  {
    $u_name = $("#username").val();
  $p_word = $("#password").val();
  $UserType=$('#dd_user_type').val();

  if($u_name !="" && $p_word!="" && $UserType!=0)
  {
    if($UserType==1)
    {
      $.ajax({type: "POST",
            url: "<?php echo base_url();?>admin_cntrl/login", 
            data: {u_name:$u_name ,p_word:$p_word},

            success:function(data)
            { 
              if(data==0)
              {
                swal({
                   title: "Username or Password is invalid !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==1)
              {
                swal({
                   title: "No record found!",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==2)
              {
                swal({title: "Login Successfully !",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500
                    },
                    function(isConfirm)
                    {
                      location.reload();
                    });
              }
            },
            error:function(data)
            {
            }
          });
         return true; 
    }
    else if($UserType==2)
    {
      $.ajax({type: "POST",
            url: "<?php echo base_url();?>Driver_cntrl/Login_Check_Point", 
            data: {u_name:$u_name ,p_word:$p_word},

            success:function(data)
            {
              if(data==0)
              {
                swal({
                   title: "Username or Password is invalid !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==1)
              {
                swal({
                   title: "User is inactive !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==2)
              {
                swal({title: "Login Successfully !",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500
                    },
                    function(isConfirm)
                    {
                      window.location = "<?php echo base_url();?>driver_user";
                    });
              }
            },
            error:function(data)
            {
            }
          });
         return true;
    }
    else if($UserType==3)
    {
      $.ajax({type: "POST",
            url: "<?php echo base_url();?>Hospital_cntrl/Login_Check_Point_HAL", 
            data: {u_name:$u_name ,p_word:$p_word},

            success:function(data)
            {
              if(data==0)
              {
                swal({
                   title: "Username or Password is invalid !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==1)
              {
                swal({
                   title: "User is inactive !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==2)
              {
                swal({title: "Login Successfully !",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500
                    },
                    function(isConfirm)
                    {
                      window.location = "<?php echo base_url();?>hospitals";
                    });
              }
            },
            error:function(data)
            {
            }
          });
         return true;
    }
    else if($UserType==4)
    {
      $.ajax({type: "POST",
            url: "<?php echo base_url();?>Warduser_cntrl/Login_Check_Point", 
            data: {u_name:$u_name ,p_word:$p_word},

            success:function(data)
            {
              
              if(data==0)
              {
                swal({
                   title: "Username or Password is invalid !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==1)
              {
                swal({
                   title: "User is inactive !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==2)
              {
                swal({title: "Login Successfully !",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500
                    },
                    function(isConfirm)
                    {
                      window.location = "<?php echo base_url();?>wards";
                    });
              }
            },
            error:function(data)
            {
            }
          });
         return true;
    }
  }
  else if($UserType==0)
  {
    swal({title: "select user type!",
          text: "",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
          },
          function(isConfirm)
          {
            //location.reload();
          });
  }
  else
  {
    swal({title: "Enter Username or Password!",
          text: "",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
          },
          function(isConfirm)
          {
            //location.reload();
          });
  }
  }
}); 
//------------End Login Here------On Enter Key Press----------------------------------
</script> 

<script src="<?php echo base_url(); ?>asset/js/app.js"></script>

</body>
</html>