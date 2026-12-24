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
                  <?php if(!isset($order_data_all_count)==""){ echo $order_data_all_count; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              <div class="stats"> <a href="<?php echo base_url(); ?>order/index" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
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
                  <?php if(!isset($order_pending_data)==""){ echo $order_pending_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              <div class="stats"> <a href="<?php echo base_url(); ?>order/pendinglist" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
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
                  <?php if(!isset($order_onroute_data)==""){ echo $order_onroute_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              <div class="stats"> <a href="<?php echo base_url(); ?>order/onroutelist" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row blue">
              <div class="col-xs-5">
                <div class="icon-big text-center"> <i class="fa fa-hotel"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>On Rent Orders</p>
                  <?php if(!isset($order_onrent_data)==""){ echo $order_onrent_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              <div class="stats"> <a href="<?php echo base_url(); ?>order/onrentlist" > <i class="fa fa-arrow-circle-right"></i> Go</a></div>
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
                  <?php if(!isset($order_on_fault_data)==""){ echo $order_on_fault_data; } else { echo 0; } ?> / <?php if(!isset($order_fault_data)==""){ echo $order_fault_data + $order_on_fault_data ; } else { echo 0; } ?>  
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              <div class="stats"> <a href="<?php echo base_url(); ?>order/faultlist" > <i class="fa fa-arrow-circle-right"></i> Go</a>  <span style="float: right !important;" class="label label-warning"> On Faulty / Faulty </span></div>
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
                 <?php if(!isset($order_onpickup_data)==""){ echo $order_onpickup_data; } else { echo 0; } ?> /  <?php if(!isset($order_pickup_data)==""){ echo $order_pickup_data + $order_onpickup_data; } else { echo 0; } ?> 
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              <div class="stats"> <a href="<?php echo base_url(); ?>order/pickuplist" > <i class="fa fa-arrow-circle-right"></i> Go</a> <span style="float: right !important;" class="label label-grey"> On Pickup / Pickup </span> </div>
            </div>
          </div>
        </div>
      </div>
     <!-- <div class="col-lg-3 col-sm-6">
        <div class="dashboard-box">
          <div class="content">
            <div class="row red">
              <div class="col-xs-5">
                <div class="icon-big  text-center"> <i class="fa fa-stop-circle-o"></i> </div>
              </div>
              <div class="col-xs-7">
                <div class="numbers">
                  <p>Draft Orders</p>
                  <?php if(!isset($order_draft_data)==""){ echo $order_draft_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              <div class="stats"> <a href="<?php echo base_url(); ?>order/draftlist" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
            </div>
          </div>
        </div>
      </div>-->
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
                  <?php if(!isset($order_completed_data)==""){ echo $order_completed_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
            <div class="footer">
              <hr>
              <div class="stats"> <a href="<?php echo base_url(); ?>order/completedlist" > <i class="fa fa-arrow-circle-right"></i> Go</a> </div>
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
                  <?php if(!isset($pending_request_data)==""){ echo $pending_request_data; } else { echo 0; } ?>
                </div>
              </div>
            </div>
             <div class="footer">
              <hr>
              <div class="stats">  <a href="#" > <i class="fa fa-arrow-circle-right"></i> </a> <span style="float: right !important;" class="label label-danger"> Pending Approval </span> </div>
            </div>
          </div>
        </div>
    </div>

    </div>
    <div class="row">
      <div class="col-lg-4">
        <section class="card dashboard-box">
          <header class="card-header"> Product Status Chart </header>
          <div class="card-block">
            <div id="product-status-chart"></div>
          </div>
        </section>
      </div>
      <div class="col-lg-4">
        <section class="card dashboard-box">
          <header class="card-header"> Order Delivery Status Chart </header>
          <div class="card-block">
            <div id="order-delivery-status-chart"></div>
          </div>
        </section>
      </div>
		
		
		
		
      <div class="col-lg-4"> 
      <section class="widget widget-time green">
						<header class="widget-header-dark">
							Average Delivery Time / Order
						
						</header>
						<div class="widget-time-content">
							<div class="count-item">
								<div class="count-item-number"><?php if(is_nan($deleivery_average_time['hours'])) { echo '00';  } else { echo $deleivery_average_time['hours']; } ?></div>
								<div class="count-item-caption">hour</div>
							</div>
							<div class="count-item divider">:</div>
							<div class="count-item">
								<div class="count-item-number"><?php if(is_nan($deleivery_average_time['minutes'])){ echo '00'; } else { echo $deleivery_average_time['minutes']; } ?></div>
								<div class="count-item-caption">min</div>
							</div>
							<div class="count-item divider">:</div>
							<div class="count-item">
								<div class="count-item-number"><?php if(is_nan($deleivery_average_time['seconds'])){ echo '00'; } else { echo $deleivery_average_time['seconds']; } ?></div>
								<div class="count-item-caption">sec</div>
							</div>
						</div>
					</section>
      
      <section class="widget widget-time">
						<header class="widget-header-dark">
							Average Pickup Time / Order
							
						</header>
						<div class="widget-time-content">
							<div class="count-item">
								<div class="count-item-number"><?php if(is_nan($pickup_average_time['hours'])) { echo '00'; } else { echo $pickup_average_time['hours']; } ?></div>
								<div class="count-item-caption">hour</div>
							</div>
							<div class="count-item divider">:</div>
							<div class="count-item">
								<div class="count-item-number"><?php if(is_nan($pickup_average_time['minutes'])){ echo '00'; } else { echo $pickup_average_time['minutes']; } ?></div>
								<div class="count-item-caption">min</div>
							</div>
							<div class="count-item divider">:</div>
							<div class="count-item">
								<div class="count-item-number"><?php if(is_nan($pickup_average_time['seconds'])){ echo '00'; } else { echo $pickup_average_time['seconds']; } ?></div>
								<div class="count-item-caption">sec</div>
							</div>
						</div>
					</section>
		  
		      <div >
       <a href="<?php echo base_url(); ?>hospital/index" class="btn btn-inline btn-primary btn-block" style="text-align:right"><span><i class="fa fa-hospital-o" style="float: left;"></i> Hospitals</span> <span class="label label-custom label-pill label-danger">
        <?php if(!isset($hospital_data)==""){ echo $hospital_data; } else { echo 0; } ?>
        </span> </a> <a href="<?php echo base_url(); ?>warduser/index" class="btn btn-inline btn-success btn-block" style="text-align:right"><span ><i class="fa fa-users" style="float: left;"></i> Ward Users</span> <span class="label label-custom label-pill label-danger">
        <?php if(!isset($ward_data)==""){ echo $ward_data; } else { echo 0; } ?>
        </span> </a> <a href="<?php echo base_url(); ?>driver/index" class="btn btn-inline btn-info btn-block" style="text-align:right"><span><i class="fa fa-automobile" style="float: left;"></i> Drivers</span> <span class="label label-custom label-pill label-danger">
        <?php if(!isset($driver_data)==""){ echo $driver_data; } else { echo 0; } ?>
        </span></a>
       
    </div>
      
    </div>
    </div>
  </div>
  <!--.container-fluid--> 
</div>
<!--.page-content-->

<?php $this->load->view('layout/admin_js.php'); ?>
<script src="<?php echo base_url(); ?>asset/js/lib/d3/d3.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/charts-c3js/c3.min.js"></script> 
<script>
	$(document).ready(function() 
  {
	  var donutChart = c3.generate(
    {
      bindto: '#product-status-chart',
      data: 
      {
        columns: [
        ['Available : <?php if(!isset($item_available_data)==""){ echo $item_available_data; } else { echo 0; } ?> ', <?php if(!isset($item_available_data)==""){ echo $item_available_data; } else { echo 0; } ?>],
        ['On Rent : <?php if(!isset($item_onrent_data)==""){ echo $item_onrent_data; } else { echo 0; } ?>', <?php if(!isset($item_onrent_data)==""){ echo $item_onrent_data; } else { echo 0; } ?>],
				['Faulty : <?php if(!isset($item_faulty_data)==""){ echo $item_faulty_data; } else { echo 0; } ?>', <?php if(!isset($item_faulty_data)==""){ echo $item_faulty_data; } else { echo 0; } ?>]],
            type : 'donut',
      },
      donut: 
      {
        title: "<?php echo $item_available_data + $item_onrent_data + $item_faulty_data ?> Products "
      }
    });
    var donutChart = c3.generate(
    {
        bindto: '#order-delivery-status-chart',
        data: {
            columns: [
			     
                ['Pending : <?php if(!isset($order_pending_data)==""){ echo $order_pending_data; } else { echo 0; } ?>', <?php if(!isset($order_pending_data)==""){ echo $order_pending_data; } else { echo 0; } ?>],
                ['On Route :  <?php if(!isset($order_onroute_data)==""){ echo $order_onroute_data; } else { echo 0; } ?>', <?php if(!isset($order_onroute_data)==""){ echo $order_onroute_data; } else { echo 0; } ?>],
				['Draft : <?php if(!isset($order_draft_data)==""){ echo $order_draft_data; } else { echo 0; } ?>', <?php if(!isset($order_draft_data)==""){ echo $order_draft_data; } else { echo 0; } ?>]
            ],
            type : 'donut'
        },
        donut: {
            title: "<?php echo $order_pending_data + $order_onroute_data + $order_draft_data ?> Orders "
        }
    });
			
			
			
			$('.panel').lobiPanel({
				sortable: true
			});
			$('.panel').on('dragged.lobiPanel', function(ev, lobiPanel){
				$('.dahsboard-column').matchHeight();
			});
      
			$(window).resize(function(){
				drawChart();
				setTimeout(function(){
				}, 1000);
			});
		});
	</script>
</body></html>