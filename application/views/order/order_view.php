<?php if(!isset($main_order[0]['id']))
        redirect(site_url('order/index'));
?>
<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-4">
        <h4>View Order #<?php echo $main_order[0]['id']; ?></h4>
        <span class="label label-primary"><?php echo $main_order[0]['order_status']; ?></span> </div>
      <div class="tbl-cell col-lg-8 right"> 
        <a href="javascript:window.history.go(-1);" class="header-button btn btn-inline btn-info right"><i class="fa fa-arrow-left"></i> Go Back</a>
      <a href="<?php echo base_url()."order/add"; ?>" class="header-button btn btn-inline btn-success right"><i class="glyphicon glyphicon-plus-sign"></i> Add Order</a> 
     <?php 
     if($main_order[0]['order_status']=="Pending")
     { ?>
       <form method="post" action="<?php echo base_url()."order/update"; ?>" target="_self" id="update_frm<?php echo $main_order[0]['id']; ?>">
          <input type="hidden" name="order_id" id="order_id" value="<?php echo $main_order[0]['id']; ?>">
          <input type="hidden" name="hospital_id" id="hospital_id" value="<?php echo $main_order[0]['hospital_id']; ?>">
          <input type="hidden" name="ward_id" id="ward_id" value="<?php echo $main_order[0]['ward_id']; ?>">
          <input type="hidden" name="all_menu_id" id="all_menu_id" value="17">
          <input type="hidden" name="all_parent_id" id="all_parent_id" value="15">
          
             
              </form>  
   
      
      <a href="#" class="header-button btn btn-inline btn-warning right" onclick="update_submit(<?php echo $main_order[0]['id']; ?>)"><i class="fa fa-pencil"></i> Edit Order</a>
     <?php } ?>  
      <a href="<?php echo base_url()."order/index"; ?>" class="btn btn-primary right"><i class="glyphicon glyphicon-list"></i> List All Orders</a></div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
  <header class="card-header">
  <div class="col-lg-8"> Order Details </div>
  <div class="col-lg-4">
    <div class="right">
    Order Date: <?php echo date("d-m-Y H:i:s", strtotime($main_order[0]['order_created_datetime'])); ?>
     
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
      <div class="row">
        
        
        <div class="col-lg-4">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Order By:</strong> <br />
            <?php echo $main_order[0]['order_person_name'] ?> 
          </div>
        </div>
        <?php if($main_order[0]['order_deliver_datetime'] != ""){  ?>
        <div class="col-lg-4">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Rent Start Date:</strong> <br />
              <?php echo date("d-m-Y H:i:s", strtotime($main_order[0]['order_deliver_datetime'])); ?> </div>
        </div>
        <?php } ?>
        </div>
        <div class="row">
        <?php if($main_order[0]['driver_id'] != "0"){  ?>
        <div class="col-lg-4">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Deliver By:</strong> <br />
            <?php echo $main_order[0]['Driver_Name'] ?> </div>
        </div>
        <?php } ?>
        <?php if($main_order[0]['order_pickup_datetime'] != ""){  ?>
        <div class="col-lg-4">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Rent Completed Date:</strong> <br />
             <?php echo date("d-m-Y H:i:s", strtotime($main_order[0]['order_pickup_datetime'])); ?> </div>
        </div>
        <?php } ?>
        <?php if($main_order[0]['pickup_driver_id'] != "0"){  ?>
        <div class="col-lg-4">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Pickup By:</strong> <br />
            <?php echo $main_order[0]['Driver_Name_Pickup'] ?> </div>
        </div>
        <?php } ?>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <div class="alert alert-warning alert-border-left fade in" role="alert"> <strong>Remarks:</strong> <?php echo $main_order[0]['remarks']; ?> </div>
        </div>
      </div>
     <?php if($main_order[0]['deleted_by'] != ""){  ?> 
      <div class="row">
         <div class="col-lg-6">
          <div class="alert alert-aquamarine alert-border-left fade in" role="alert"> <strong>Deleted By:</strong> <?php echo $this->fetchdataview->fetch_user_type_name($main_order[0]['deleted_by'],$main_order[0]['deleted_user_type']); ?> </div>
        </div>
        <div class="col-lg-6">
          <div class="alert alert-warning alert-border-left fade in" role="alert"> <strong>Deleted Remarks:</strong> <?php echo $main_order[0]['deleted_remarks']; ?> </div>
        </div>
      </div>
     <?php } ?> 
    </div>
    </section>
    <section class="card card-blue-fill">
      <header class="card-header"> Order Items </header>
      <div class="card-block">
        <div class="row">
          <div id="product_data">
            <div class="col-lg-12 table-responsive">
              <table id="product_table_order" class="table table-bordered table-hover"  data-mobile-responsive="true">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Product Name & Barcode</th>
                    <th style="text-align:right">Unit Rate</th>
                    <th style="text-align:center">Quantity</th>
                    <th style="text-align:right">Subtotal</span></th>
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
                   
                    <?php echo @$product_data[0]['product_name']; ?><br />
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
                        } 
                        ?>
                       <?php 
                        foreach ($Final_data as $key=> $value) 
                        {
                          if (!empty($value)) 
                          { ?>
                           <span class="label label-success"  style="padding-right: 10px;"><?php print_r($value); ?></span>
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
                    <td style="text-align:right; width:120px; padding-right:10px;"> <?php echo $this->fetchdataview->get_currency_format().sprintf ("%.2f", $rate ); ?></td>
                    <td style="width: 100px; text-align:center; vertical-align:middle;"><?php echo $qty; ?></td>
                    <td style="text-align:right; width:120px; padding-right:10px;"> <?php echo $this->fetchdataview->get_currency_format().sprintf ("%.2f", $rent_cost ); ?></td>
                  </tr>
                  <?php $r++; } 
           ?>
                </tbody>
                <tbody id="total_item_amount">
                <th colspan=3 style="text-align:right">Total</th>
                <th id="qty" style="text-align:center"><?php echo $total_qty; ?></th>
                  <th id="total" style="text-align:right"> <?php echo $this->fetchdataview->get_currency_format().sprintf ("%.2f",$total_rate); ?></th>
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
 
function update_submit(name) 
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
        $("#update_frm"+name).submit(); 
      }
    }
  }); 
}

  </script>

</body>
</html>
