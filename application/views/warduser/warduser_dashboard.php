<div class="page-content">

  <div class="container-fluid">
  <div class="row">
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row blue-sky ">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-list"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>All Orders</p>
                  <?php if(!isset($order_ward_data_all_count)==""){ echo $order_ward_data_all_count; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              <div class="stats"> <a href="<?php echo base_url(); ?>wards/orderlist" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row pink">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-hourglass-1"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>Pending Orders</p>
                  <?php if(!isset($order_ward_pending_data)==""){ echo $order_ward_pending_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr> 
              <div class="stats">  <a href="<?php echo base_url(); ?>wards/pendingorder" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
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
                  <p>On Route Orders</p>
                  <?php if(!isset($order_ward_onroute_data)==""){ echo $order_ward_onroute_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
             
              <div class="stats">  <a href="<?php echo base_url(); ?>wards/onrouteorder" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row blue">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-hotel"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>On Rent Orders</p>
                  <?php if(!isset($order_ward_onrent_data)==""){ echo $order_ward_onrent_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              
              <div class="stats">  <a href="<?php echo base_url(); ?>wards/onrentorder" > <i class="fa fa-arrow-circle-right"></i> Go</a></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row gold">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-warning"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>Faulty Orders</p>
                  <?php if(!isset($order_ward_fault_data)==""){ echo $order_ward_fault_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
            
              <div class="stats"> <a href="<?php echo base_url(); ?>wards/faultyorder" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row grey">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-ambulance"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>Pickup Orders</p>
                  <?php if(!isset($order_ward_pickup_data)==""){ echo $order_ward_pickup_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
             
              <div class="stats">  <a href="<?php echo base_url(); ?>wards/pickuporder" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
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
                  <p>Completed Orders</p>
                  <?php if(!isset($order_ward_completed_data)==""){ echo $order_ward_completed_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
             
              <div class="stats">  <a href="<?php echo base_url(); ?>wards/completeorder" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
          <div class="dashboard-box">
              <div class="content">
                <div class="row red">
                  <div class="col-xs-5">
                    <div class="icon-big  text-center"> <i class="fa fa-exchange" ></i> </div>
                  </div>
                  <div class="col-xs-7" >
                    <div class="numbers" >
                      <p>Transfer Orders</p>
                      <?php if(!isset($order_ward_pending_approval_data)==""){ echo $order_ward_pending_approval_data; } else { echo 0; } ?>
                    </div>
                  </div>
                </div>
            <div class="footer">
              <hr>
              <div class="stats"> <a href="<?php echo base_url() ?>wards/transferrequest" > <i class="fa fa-arrow-circle-right"></i> Go</a> <span style="float: right !important;" class="label label-danger"> Pending Approval </span></div>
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