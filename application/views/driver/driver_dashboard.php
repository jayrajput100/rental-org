<div class="page-content">

  <div class="container-fluid">
  <div class="row">
     
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row pink">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-hourglass-1"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>Pending Delivery</p>
                  <?php if(!isset($driver_pending_order_all)==""){ echo $driver_pending_order_all; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr> 
              <div class="stats">  <a href="<?php echo base_url(); ?>driver_user/orderpending" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row purple">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-road"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>My Delivery</p>
                  <?php if(!isset($driver_onroute_order_count)==""){ echo $driver_onroute_order_count; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
             
              <div class="stats">  <a href="<?php echo base_url(); ?>driver_user/orderonroute" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row green">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-check-circle"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>Completed Delivery</p>
                   <?php if(!isset($driver_completed_delivery_count)==""){ echo $driver_completed_delivery_count; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              
              <div class="stats">  <a href="<?php echo base_url(); ?>driver_user/completedelivery" > <i class="fa fa-arrow-circle-right"></i> Go</a></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
     
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row pink">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-hourglass-1"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>Pending Pickups</p>
                  <?php if(!isset($driver_pending_pickup_all)==""){ echo $driver_pending_pickup_all; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr> 
              <div class="stats">  <a href="<?php echo base_url(); ?>driver_user/pendingpickup" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row purple">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-road"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>My Pickups</p>
                   <?php if(!isset($driver_my_pickup_count)==""){ echo $driver_my_pickup_count; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
             
              <div class="stats">  <a href="<?php echo base_url(); ?>driver_user/mypickup" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row green">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-check-circle"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>Completed Pickups</p>
                  <?php if(!isset($driver_completed_pickup_count)==""){ echo $driver_completed_pickup_count; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              
              <div class="stats">  <a href="<?php echo base_url(); ?>driver_user/completedpickup" > <i class="fa fa-arrow-circle-right"></i> Go</a></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
     
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row pink">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-hourglass-1"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>Pending Faulty</p>
                  <?php if(!isset($driver_faulty_order_all)==""){ echo $driver_faulty_order_all; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr> 
              <div class="stats">  <a href="<?php echo base_url(); ?>driver_user/pendingfaulty" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row purple">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-road"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>My Faulty</p>
                  <?php if(!isset($driver_my_faulty_count)==""){ echo $driver_my_faulty_count; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
             
              <div class="stats">  <a href="<?php echo base_url(); ?>driver_user/myfaulty" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row green">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-check-circle"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>Completed Faulty</p>
                  <?php if(!isset($driver_faulty_completed_count)==""){ echo $driver_faulty_completed_count; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              
              <div class="stats">  <a href="<?php echo base_url(); ?>driver_user/completedfaulty" > <i class="fa fa-arrow-circle-right"></i> Go</a></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    
    <!--.row-->
    
    
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
 
</body>
</html>