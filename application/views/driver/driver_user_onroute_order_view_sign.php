<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>Order Details #<?php echo $main_order[0]['id']; ?></h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header"> Order Details </header>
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
          <div class="col-lg-2"  id="ward">
            <div class="form-group alert alert-info alert-border-left "> <strong>Ward:</strong>
              <?php foreach ($ward_data as $key => $ward) { ?>
              <?php if($main_order[0]['ward_id']==$ward['id']){ echo $ward['hospital_ward_name']." (".$ward['sort_name'].")";} ?>
              <?php } ?>
            </div>
          </div>
          <div class="col-lg-2">
            <div class="form-group alert alert-info alert-border-left "> <strong>Bed:</strong>
             <?php echo $main_order[0]['bed_name']; ?>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Patient Name:</strong> <?php echo $main_order[0]['p_firstname']; ?>&nbsp;<?php echo $main_order[0]['p_lastname']; ?> </div>
          </div>
          <div class="col-lg-2">
            <div class="form-group alert alert-info alert-border-left "> <strong>Birthdate:</strong> <?php echo $main_order[0]['p_dob']; ?> </div>
          </div>
          <div class="col-lg-2">
            <div class="form-group alert alert-info alert-border-left "> <strong>MRN:</strong> <?php echo $main_order[0]['p_contactno'] ?> </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-2">
            <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Order Request Date:</strong> <br />
              <?php echo $main_order[0]['order_requested_datetime'] ?> </div>
          </div>
          <div class="col-lg-2">
            <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Order By:</strong>
              <br />
                <?php echo $main_order[0]['user_type_name'] ?>
            </div>
          </div>
          <?php if($main_order[0]['order_deliver_datetime'] != ""){  ?>
          <div class="col-lg-2">
            <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Rent Start Date:</strong> <br />
              <?php echo $main_order[0]['order_deliver_datetime'] ?> </div>
          </div>
          <?php } ?>
          <?php /*?> <?php if($main_order[0]['driver_id'] != "0"){  ?>
        <div class="col-lg-2">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Deliver By:</strong> <br />
            <?php echo $main_order[0]['Driver_Name'] ?> </div>
        </div>
        <?php } ?><?php */?>
          <?php if($main_order[0]['order_pickup_datetime'] != ""){  ?>
          <div class="col-lg-2">
            <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Rent Completed Date:</strong> <br />
              <?php echo $main_order[0]['order_pickup_datetime'] ?> </div>
          </div>
          <?php } ?>
          <?php if($main_order[0]['pickup_driver_id'] != "0"){  ?>
          <div class="col-lg-2">
            <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Pickup By:</strong> <br />
              <?php echo $main_order[0]['pickup_driver_id'] ?> </div>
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
          <div id="product_data">
            <div class="col-lg-12">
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
                    <td><?php echo $product_data[0]['product_name']; ?><br />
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
                    ?></td>
                    <td style="text-align:right; width:120px; padding-right:10px;"><?php echo $this->fetchdataview->get_currency_format().sprintf ("%.2f", $rate ); ?></td>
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
    <div class="row">
      <div class="col-lg-6">
        <section class="card card-blue-fill">
          <header class="card-header"> Representative Details </header>
          <div class="card-block">
            <div class="row">
              <div class="col-lg-12" style="margin-top: 0px;">
                <fieldset class="form-group">
                  <label class="form-label">Representative Name</label>
                  <input type="text" class="form-control" value="<?php echo $driver_name; ?>" disabled="disabled">
                </fieldset>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-6" >
                <div id="signArea1" >
                  <div class="sig sigWrapper" >
                    <div class="typed"></div>
                    <canvas class="sign-pad" id="sign-pad1" width='350'  ></canvas>
                    <input type="hidden" name="img_data1" id="img_data1">
                    <button class="btn btn-warning btn-block" id="resetCanvas1">Reset Sign</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
      <div class="col-lg-6">
        <section class="card card-blue-fill">
          <header class="card-header"> Received By Details </header>
          <div class="card-block">
            <div class="row">
              <div class="col-lg-6">
                <fieldset class="form-group">
                  <label class="form-label">Receiver Name</label>
                  <input type="text" class="form-control" name="person_taking_delivery_name" id="person_taking_delivery_name" placeholder="Receiver Name" value=""  >
                </fieldset>
              </div>
              <div class="col-lg-6">
                <fieldset class="form-group">
                  <label class="form-label">Receiver Contact Number</label>
                  <input type="text" class="form-control" name="person_taking_delivery_contact_number" id="person_taking_delivery_contact_number" placeholder="Receiver Contact Number" value="" onkeypress="return onlyNumbers(event)" maxlength="10">
                </fieldset>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-6" >
                <div id="signArea" >
                  <div class="sig sigWrapper" >
                    <div class="typed"></div>
                    <canvas class="sign-pad" id="sign-pad" ></canvas>
                    <input type="hidden" name="img_data" id="img_data">
                    <button class="btn btn-warning btn-block" id="resetCanvas">Reset Sign</button>
                  </div>
                </div>
              </div>
              
            </div>
          </div>
        </section>
      </div>
      <div class="col-lg-2 right" >
                <input type="button" id="Save" value="Save" class="btn btn-success btn-block">
              </div>
    </div>
    
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script>
var birth_date = '<?php echo $main_order[0]['p_dob']; ?>';

var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");
$("#p_dob").val(date_of_birth);

var order_delivery_date='<?php echo $main_order[0]['order_deliver_datetime']; ?>'.split(" ");

var order_ddate = moment(order_delivery_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");

var order_format_date=order_ddate+" "+ order_delivery_date[1]+" "+order_delivery_date[2];

$("#order_delivery_datetime").val(order_format_date);


$(document).ready(function() {
        $('#signArea').signaturePad({drawOnly:true, drawBezierCurves:true, lineWidth: 0});
        $('#signArea1').signaturePad({drawOnly:true, drawBezierCurves:true, lineWidth: 0});
      });
$("#resetCanvas").click(function(){
  var api = $('#signArea').signaturePad({displayOnly:true})
  api.clearCanvas();
});
$("#resetCanvas1").click(function(){
  var api = $('#signArea1').signaturePad({displayOnly:true})
  api.clearCanvas();
});

//---Start---driver agreement---------------------------------------------------------
$("#Save").click(function(e)
{ 
  var order_id,person_taking_delivery_name,person_taking_delivery_contact_number;
  var img_data1='';
  var img_data='';
  html2canvas([document.getElementById('sign-pad')], 
  {
    onrendered: function (canvas) 
    {
      var canvas_img_data = canvas.toDataURL('image/png');
      img_data = canvas_img_data.replace(/^data:image\/(png|jpg);base64,/, "");
      
      //ajax call to save image inside folder
      order_id="<?php echo $main_order[0]['id']; ?>";
      person_taking_delivery_name=$("#person_taking_delivery_name").val();
      person_taking_delivery_contact_number=$("#person_taking_delivery_contact_number").val();
      $("#img_data").val(img_data);
    }
  });
  html2canvas([document.getElementById('sign-pad1')], 
  {
    onrendered: function (canvas) 
    {
      var canvas_img_data1 = canvas.toDataURL('image/png');
      img_data1 = canvas_img_data1.replace(/^data:image\/(png|jpg);base64,/, "");
      $("#img_data1").val(img_data1);
    }
  });
  setTimeout(function() 
  {
    var img1=$("#img_data1").val();
    var img =$("#img_data").val();
    $.ajax(
    {
      url: '<?php echo base_url();?>Driver_cntrl/save_deleiver_order',
      data: 
      {
        img_data:img,
        order_id:order_id,
        person_taking_delivery_name:person_taking_delivery_name,
        person_taking_delivery_contact_number:person_taking_delivery_contact_number,
        img_data1:img1
      },
      type: 'post',
      success: function (data) 
      { 
        window.location.href = "<?php echo base_url();?>driver_user/completedelivery";
        window.open(data, '_blank');
      },
      error:function(data)
      {
      }
    });
  }, 1000);
});
//---End---driver agreement---------------------------------------------------------
</script> 
