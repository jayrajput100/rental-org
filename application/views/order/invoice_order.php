<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>Invoice Order</h4>
        </div>
        
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header">All Orders</header>
      <div class="card-block">
      <div class="table-responsive">
        <table id="invoice_order" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th>Order #</th>
              <th>Invoice Number</th>
              <th>Invoice Date</th>
              <th>Invoice Due Date</th>
              <th>Bill Duration </th>
              <th>Total Amount(Included Tax)</th>
              <th>Action</th>
            </tr>
          </thead>
          <thead class="filters">
            <tr>
               <td class="search">Order #</td>
              <td class="search">Invoice Number</td>
              <td class="search">Invoice Date</td>
              <td class="search">Invoice Due Date</td>
              <td class="search" >Bill Duration </td>
              <td class="search">Total Amount(Included Tax)</td>
              
              <td></td>
            </tr>
          </thead>
          <tbody>
            <?php 
           
            foreach ($invoice_order as $key => $order_row) { ?>
            <tr>
              
              <td><?php echo $order_row['order_id']; ?></td>
              <td><?php echo $order_row['invoice_no']; ?></td>
              <td><?php echo $order_row['invoice_date']; ?></td>
              <td><?php echo $order_row['invoice_duedate']; ?></td>
              <td><?php echo $order_row['bill_duration_from']."  to".' '. $order_row['bill_duration_to'] ?></td>
              <td style="text-align: right;"><?php echo $this->fetchdataview->get_currency_format().$order_row['grand_total']; ?></td>
              <td>
                
                <form method="post" action="<?php echo base_url(); ?>order/view_invoice" target="_self" id="frm<?php echo $order_row['id']; ?>" >
                  <input type="hidden" name="invoice_id" id="invoice_id" value="<?php echo $order_row['id']; ?>">
                  
                

                  <button class="dropdown-item" type="submit"><span class="glyphicon glyphicon-eye-open"></span> View Invoice</button>
                </form></td>


              
              
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div></div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>

