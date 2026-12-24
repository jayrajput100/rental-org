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
          <div class="sign-avatar">
            <img src="<?php echo base_url(); ?>asset/img/avatar-sign.png" alt="">
          </div>
          <header class="sign-title">Hospital Log In.</header>
          <div class="form-group">
             <input type="text" class="form-control" name="drv_username" id="drv_username" placeholder="E-mail Or User Name"/>
          </div>
          <div class="form-group">
              <input type="password" class="form-control" name="drv_password" id="drv_password" placeholder="Password"/>
          </div>
          <div class="form-group">
          </div>
        <button type="button" name="submit" id="submit" class="btn btn-rounded">Sign in</button>
        <div class="container">
          <a  data-toggle="modal" data-target="#hospital_forgot_password"> Forgot my password </a>
        </div>
        </form>

      <!------------------------Modal Start---------------------------------------------->
      <div class="modal fade" id="hospital_forgot_password" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <form id="resetPassword" name="resetPassword" method="post">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
              <h1 class="text-center">Forgot/Reset Password?</h1>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-2">
                </div>
                <div class="col-md-10">
                  <p>If you have forgot or reset Password enter email..</p>
                </div>
              </div>
              <div class="row">
                <div class="col-md-2">
                </div>
                <div class="col-md-10">
                  <fieldset>
                    <div class="form-group">
                      <input class="form-control input-lg"  name="hospital_email" id="hospital_email" type="email" placeholder="E-mail Address">
                    </div>
                  </fieldset>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="btn btn-rounded btn-primary" id="send_password">Send My Password</button>
            </div>
          </form>
      </div>
    </div>
  </div>
<!--<div>
</div>-->
<!--<div>
</div>-->
<script src="<?php echo base_url(); ?>asset/js/lib/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/tether/tether.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap/bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap-sweetalert/sweetalert.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/plugins.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/match-height/jquery.matchHeight.min.js"></script>
<script>
$(function() 
{
  $('.page-center').matchHeight({target: $('html')});

  $(window).resize(function()
  {
    setTimeout(function()
    {
        $('.page-center').matchHeight({ remove: true });
        $('.page-center').matchHeight({target: $('html')});
    },100);
  });
});

//----------Start Login Here---On Mouse Button Click---------------------------------------
$('#submit').click(function(e)
{
  $u_name = $("#drv_username").val();
  $p_word = $("#drv_password").val();

  if($u_name !="" && $p_word!="")
  {
    $.ajax({type: "POST",
            url: "<?php echo base_url();?>Hospital_cntrl/Login_Check_Point_HAL", 
            data: {u_name:$u_name ,p_word:$p_word},

            success:function(data)
            {
              if(data==0)
              {
                swal({
                   title: "username or password is invalid !",
                   text: "",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                });
              }
              else if(data==1)
              {
                swal({
                   title: "user is inactive !",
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
  else
  {
    swal({title: "username or password is empty !",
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
    $u_name = $("#drv_username").val();
    $p_word = $("#drv_password").val();

    if($u_name !="" && $p_word!="")
    {
      $.ajax({type: "POST",
              url: "<?php echo base_url();?>Hospital_cntrl/Login_Check_Point_HAL", 
              data: {u_name:$u_name ,p_word:$p_word},

              success:function(data)
              {

                if(data==0)
                {
                  swal({
                     title: "username or password is invalid !",
                     text: "",
                     type: "error",
                     confirmButtonClass: "btn-danger",
                     confirmButtonText: "Ok"
                  });
                }
                else if(data==1)
                {
                  swal({
                     title: "user is inactive !",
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
    else
    {
      swal({title: "username or password is empty !",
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


//------------------------------- Start Forgot Password --------------------------------------
$('#send_password').click(function(e)
{
   var hospital_email=$("#hospital_email").val();
   if(driver_email=="")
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
    $.ajax({type: "POST",
              url: "<?php echo base_url();?>Hospital_cntrl/hospital_forgot_password", 
              data: {hospital_email:hospital_email},

              success:function(data)
              {
                if(data==1)
                {
                  swal({
                     title: "Email Not Found, please Enter correct email id!",
                     text: "",
                     type: "error",
                     confirmButtonClass: "btn-danger",
                     confirmButtonText: "Ok"
                  });
                }
                else
                {
                  swal({
                   title: "Password reset Successfully !",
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
//------------------------------- End Forgot Password ----------------------------------------
</script>
<script src="<?php echo base_url(); ?>asset/js/app.js"></script>
</body>
</html>
