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
          <span class="label label-primary"><?php echo $main_order[0]['order_status']; ?></span> </div>
      </div>
    </div>
  </header>
  <!--start here-->
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header">
        <div class="col-lg-8"> Order Details </div>
        <div class="right">
          Order Date:  <?php echo date("d-m-Y H:i:s", strtotime($main_order[0]['order_created_datetime'])); ?>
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
            <div class="form-group alert alert-info alert-border-left "> <strong>Patient Name:</strong> <?php echo $main_order[0]['p_firstname']; ?>&nbsp;<?php echo $main_order[0]['p_lastname']; ?> </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group alert alert-info alert-border-left "> <strong>MRN:</strong> <?php echo $main_order[0]['p_contactno'] ?> </div>
          </div>
        </div>
      </div>
  </section>
  <section class="card card-blue-fill">
      <header class="card-header"> Order Items </header>
      <div class="card-block">
        <div class="row">
          <div id="product_data">
            <div class="col-lg-12">
              <table id="product_table_order" class="table table-bordered table-hover"  data-mobile-responsive="true">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Product Name & Barcode</th>
                   <!-- <th style="text-align:right">Unit Rate</th>-->
                    <th style="text-align:center">Quantity</th>
                   <!-- <th style="text-align:right">Subtotal</span></th>-->
                  </tr>
                </thead>
                <tbody id="data">
                  <?php 
              $key=0;
        $r=1;
              foreach ($order_item as $order_item_row) 
              {
                $qty=$order_item_row['order_qty'];
                $rent_cost=$order_item_row['order_rent']; 
                $rate=$rent_cost/$qty;
                $key++;
                @$total_qty=$total_qty+$qty;
                @$total_rate=$total_rate+$rent_cost;
                $this->db->where('id', $order_item_row['product_id']);
                $query=$this->db->get("products");
                $product_data=$query->result_array();
               ?>
                  <tr id="product_item_<?php echo $order_item_row['product_id']; ?>">
                    <td  style="text-align:center; width:40px; vertical-align:middle;"><?php echo $r; ?></td>
                    <td>
                    <?php echo $product_data[0]['product_name']; ?><br />
                    <?php 
                      $data_product_item = array();
                      $product_item_id=$order_item_row['product_item_id'];
                      $p_item_id=json_decode($product_item_id);

                      if($p_item_id!="")
                      {
                        foreach ($p_item_id as $key => $PII) 
                        {
                          $data_product_item[] = $PII;
                        }

                        $Final_data=array();
                      
                        foreach ($data_product_item as $key => $PIIF) 
                        {
                          foreach ($data_prd_avail as $keys => $values) 
                          {
                            if($PIIF==$values['id'])
                            {
                              $Final_data[]=$values['product_barcode'];
                            }
                          }

                          //$sql="select product_barcode from products_item where id='$PIIF'";
                          //$query=$this->db->query($sql);
                          //$Final_data[]=$query->result_array();
                        }
                      
                        foreach ($Final_data as $value) 
                        {
                          if (!empty($value)) 
                          {
                        ?>
                          <span class="label label-success"><?php print_r($value); ?></span>
                        <?php
                        }
                        }
                      }
                    ?>
                    <?php 
                      $data_product_item = array();
                      $product_item_id=$order_item_row['faulty_product_item_id'];
                      $p_item_id=json_decode($product_item_id);

                      if($p_item_id!="")
                      {
                        foreach ($p_item_id as $key => $PII) 
                        {
                          $data_product_item[] = $PII;
                        }

                        $Final_data=array();
                      
                        foreach ($data_product_item as $key => $PIIF) 
                        {
                          foreach ($data_prd_flty as $keys => $values) 
                          {
                            if($PIIF==$values['id'])
                            {
                              $Final_data[]=$values['product_barcode'];
                            }
                          }

                          //$sql="select product_barcode from products_item where id='$PIIF'";
                          //$query=$this->db->query($sql);
                          //$Final_data[]=$query->result_array();
                        }
                      
                        foreach ($Final_data as $value) 
                        {
                        ?>
                        
                        <span class="label label-warning "><?php print_r($value); ?></span>
                         
                        <?php
                        }
                      }
                    ?>
                  </td>
                   <!--<td style="text-align:right; width:120px; padding-right:10px;"> <?php echo $this->fetchdataview->get_currency_format().sprintf ("%.2f", $rate ); ?></td>-->
                    <td style="width: 100px; text-align:center; vertical-align:middle;"><?php echo $qty; ?></td>
                    <!--<td style="text-align:right; width:120px; padding-right:10px;"> <?php echo $this->fetchdataview->get_currency_format().sprintf ("%.2f", $rent_cost ); ?></td>-->
                  </tr>
                  <?php $r++; }
          
                      
           ?>
                </tbody>
                <tbody id="total_item_amount">
                <th colspan=2 style="text-align:right">Total</th>
                <th id="qty" style="text-align:center"><?php echo $total_qty; ?></th>
                  <!--<th id="total" style="text-align:right"> <?php echo $this->fetchdataview->get_currency_format().sprintf ("%.2f",$total_rate); ?></th>-->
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
