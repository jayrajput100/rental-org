<div class="page-content">
<header class="page-content-header">
<div class="tbl">
  <div class="tbl-row">
    <div class="tbl-cell col-lg-2">
      <h4>Cancel Orders</h4>
    </div>
  </div>
</div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      Cancel Orders
    </header>
    <div class="card-block"> 
    <table id="example" class="display table table-bordered" cellspacing="0" width="100%">
    <thead>
      <tr>
        <th>Order No.</th>
        <th>Hospital Name.</th>
        <th>Order Date</th>
        <th>Bed</th>
        <th>Patient Name</th>
        <th>MRN</th>
        <th>Delivery Date.</th>
        <th>Total Qty.</th>
        <th>Total Rate.</th>
        <th>Order Status</th>
        <th width="10%">Action</th>
      </tr>
    </thead>
    <tfoot>
      <tr>
        <th>Order No.</th>
        <th>Hospital Name.</th>
        <th>Order Date</th>
        <th>Bed</th>
        <th>Patient Name</th>
        <th>MRN</th>
        <th>Delivery Date.</th>
        <th>Total Qty.</th>
        <th>Total Rate.</th>
        <th>Order Status</th>
        <th>Action</th>
      </tr>
    </tfoot>
  <tbody>
  <?php foreach ($order_list as $key => $order_row) { ?>
   <tr>
    <td><?php echo $order_row['id']; ?></td>
    <td><?php echo $order_row['hospital_name']; ?></td>
    <td><?php echo $order_row['order_created_datetime']; ?></td>
    <td><?php echo $order_row['bed_name']; ?></td>
    <td><?php echo $order_row['p_firstname']." ". $order_row['p_lastname'] ?></td>
    <td><?php echo $order_row['p_contactno']; ?></td>
    <td><?php echo $order_row['order_requested_datetime']; ?></td>
    <td><?php echo $order_row['total_qty']; ?></td>
    <td style="text-align: right;"><?php echo $this->fetchdataview->get_currency_format().sprintf ("%.2f", $order_row['total_amount'] );?></td>
    <td><span 
      <?php 
      if($order_row['order_status']=="Pending") { echo "class='btn btn-secondary btn-sm'"; }  
      else if($order_row['order_status']=="OnRoute") { echo "class='btn btn-info btn-sm'"; } 
      else if($order_row['order_status']=="OnRent") { echo "class='btn btn-primary btn-sm'"; }
      else if($order_row['order_status']=="Fault") { echo "class='btn btn-warning btn-sm'"; } 
      else if($order_row['order_status']=="Pickup") { echo "class='btn btn-secondary-outline btn-sm'"; }
      else if($order_row['order_status']=="Cancel") { echo "class='btn btn-danger btn-sm'"; }
      else if($order_row['order_status']=="Completed") { echo "class='btn btn-success btn-sm'"; }
      ?> ><?php echo $order_row['order_status']; ?></span></td>
    <td>
      <div class="dropdown dropdown-typical">
        <a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a>
        <div class="dropdown-menu" aria-labelledby="dd-header-form-builder">
        
        <form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self">
          <input type="hidden" name="order_id" id="order_id" value="<?php echo $order_row['id']; ?>">
          <input type="hidden" name="hospital_id" id="hospital_id" value="<?php echo $order_row['hospital_id']; ?>">
          <input type="hidden" name="ward_id" id="ward_id" value="<?php echo $order_row['ward_id']; ?>">
          <button class="dropdown-item" type="submit"><span class="glyphicon glyphicon-eye-open"></span> View Order</button>
        </form>
      </div>
    </div>
  </td>
</tr>
<?php } ?>          
</tbody>
        </table>
      </div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
