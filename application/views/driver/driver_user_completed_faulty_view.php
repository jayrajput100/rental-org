<?php 
  if(!isset($main_order[0]['id']))
       redirect(site_url('driver_user'));
?>
<div class="page-content">
<header class="page-content-header"><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-6">
        <h4> Order #<?php echo $main_order[0]['id']; ?></h4>
      </div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
  <header class="card-header">
  <div class="col-lg-8"> Order Details </div>
  <div class="col-lg-4">
    <div class="right">
    Order Date:   <?php echo date("d-m-Y H:i:s", strtotime($main_order[0]['order_created_datetime'])); ?>
      <form method="" action="">
        <input type="hidden" name="order_id" id="order_id" value="<?php echo $main_order[0]['id']; ?>">
        <input type="hidden" name="hospital_id" id="hospital_id" value="<?php echo $main_order[0]['hospital_id']; ?>">
        <input type="hidden" name="ward_id" id="ward_id" value="<?php echo $main_order[0]['ward_id']; ?>">
      </form>
    </div>
    </header>
    <div class="card-block">
      <div class="row">
        <div class="col-lg-12">
          <div class="form-group alert alert-info alert-border-left "> <strong>Hospital:</strong>
            <?php foreach ($hospital_id as $key => $hospital) { ?>
            <?php if($main_order[0]['hospital_id']==$hospital['id']){ echo $hospital['hospital_name']." (".$hospital['sort_name'].")";} ?>
            <?php } ?>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6">
          <div class="form-group alert alert-info alert-border-left "> <strong>Ward:</strong>
            <?php foreach ($ward_data as $key => $ward) { ?>
            <?php if($main_order[0]['ward_id']==$ward['id']){ echo $ward['hospital_ward_name']." (".$ward['sort_name'].")";} ?>
            <?php } ?>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="form-group alert alert-info alert-border-left "> <strong>Bed:</strong>
            <?php echo $main_order[0]['bed_name']; ?>
          </div>
        </div>

      </div>
      <div class="row">
        <div class="col-lg-6">
          <div class="form-group alert alert-info alert-border-left "> <strong>Patient Name:</strong> <?php echo $main_order[0]['p_firstname']; ?>&nbsp;<?php echo $main_order[0]['p_lastname']; ?>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="form-group alert alert-info alert-border-left "> <strong>MRN:</strong> <?php echo $main_order[0]['p_contactno'] ?>
          </div>
        </div>
     
      </div>
      <div class="row">
        
        <div class="col-lg-4">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Order By:</strong> <?php echo $main_order[0]['user_type_name'] ?>
          </div>
        </div>
        <?php if($main_order[0]['order_deliver_datetime'] != ""){  ?>
        <div class="col-lg-4">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Rent Start Date:</strong> <?php echo date("d-m-Y H:i:s", strtotime($main_order[0]['order_deliver_datetime'])); ?> </div>
        </div>
        <?php } ?>
      </div>
      <div class="row">
        <?php if($main_order[0]['driver_id'] != "0"){  ?>
        <div class="col-lg-4">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Deliver By:</strong> <?php echo $main_order[0]['Driver_Name'] ?> </div>
        </div>
        <?php } ?>
        <?php if($main_order[0]['order_pickup_datetime'] != ""){  ?>
        <div class="col-lg-4">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Rent Completed Date:</strong> <?php echo date("d-m-Y H:i:s", strtotime($main_order[0]['order_pickup_datetime'])); ?> </div>
        </div>
        <?php } ?>
        <?php if($main_order[0]['pickup_driver_id'] != "0"){  ?>
        <div class="col-lg-4">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Pickup By:</strong> <?php echo $main_order[0]['pickup_driver_id'] ?> </div>
        </div>
        <?php } ?>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <div class="alert alert-warning alert-border-left   fade in" role="alert"> <strong>Remarks:</strong> <?php echo $main_order[0]['remarks']; ?> </div>
        </div>
      </div>
      <div class="row"> </div>
    </div>
    </section>
    <section class="card card-blue-fill">
      <header class="card-header"> Order Items </header>
      <div class="card-block">
        <div class="row">
          <div id="product_data" >
          <div class="col-lg-12 table-responsive">
            <table id="product_table_order" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Product Name</th>
                  <th>Product Barcode</th>
                  <th>Remarks</th>
                </tr>
              </thead>
              <tbody id="data">
              <?php 
              $key=0;
              foreach ($order_item as $keys=> $order_item_row) 
              {
                $key++;
              ?>
              <tr id="product_item_<?php echo $order_item_row['product_id']; ?>">
                  <td class="order_id"><?php echo $key; ?></td>
                  <td class="product_name"><?php echo $order_item_row['product_name']; ?></td>
                  <td class="product_name">
                  <?php if(@$order_item_row['product_item_status']=="Replace"){  ?>
                  <span class="label label-warning" ><?php echo $order_item_row['product_barcode']; ?></span><span class="label label-success" style="margin-left:5px;"><?php echo $old_product_barcode[$keys]["product_barcode"]; ?></span></td>
                  <?php } else { ?>
                    <span class="label label-success" ><?php echo $order_item_row['product_barcode']; ?></span></td>
                  <?php } ?>
                  <td class="product_name"><?php echo "<b>Faulty Remarks: </b>".$order_item_row['faulty_remarks']."</br> <b>Driver Remarks : </b> ".$order_item_row['driver_remarks']; ?></td>
              </tr>
              <?php } ?>  
              </tbody>
            </table>
          </div>
        </div>
        </div>
      </div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script>
  
  // order_deliver_datetime start
  var order_deliver_date_time=new Date('<?php echo $main_order[0]['order_deliver_datetime']; ?>');
  var deliver_newDate = new Date(order_deliver_date_time.getTime()+order_deliver_date_time.getTimezoneOffset()*60*1000);
  var offset = order_deliver_date_time.getTimezoneOffset() / 60;
  var hours = order_deliver_date_time.getHours()+1;

  deliver_newDate.setHours(hours - offset);
  var actual_deliver_date_time=moment(deliver_newDate).format('Y-MM-DD hh:mm:ss');
  $("#order_deliver_datetime").val(actual_deliver_date_time);
  // order_deliver_datetime end
   
    // order_pickup_datetime start
  var order_pickup_date_time=new Date('<?php echo $main_order[0]['order_pickup_datetime']; ?>');
  var pickup_newDate = new Date(order_pickup_date_time.getTime()+order_pickup_date_time.getTimezoneOffset()*60*1000);
  var offset = order_pickup_date_time.getTimezoneOffset() / 60;
  var hours = order_pickup_date_time.getHours()+1;

  pickup_newDate.setHours(hours - offset);
  var actual_pickup_date_time=moment(pickup_newDate).format('Y-MM-DD hh:mm:ss');
  $("#order_pickup_datetime").val(actual_pickup_date_time);
  // order_pickup_datetime end

   // order_created_datetime start
  var order_created_date_time=new Date('<?php echo $main_order[0]['order_created_datetime']; ?>');
  var created_newDate = new Date(order_created_date_time.getTime()+order_created_date_time.getTimezoneOffset()*60*1000);
  var offset = order_created_date_time.getTimezoneOffset() / 60;
  var hours = order_created_date_time.getHours()+1;

  created_newDate.setHours(hours - offset);
  var actual_created_date_time=moment(created_newDate).format('Y-MM-DD hh:mm:ss');
  $("#order_created_datetime").val(actual_created_date_time);
  // order_created_datetime end
</script>

</body>
</html>
