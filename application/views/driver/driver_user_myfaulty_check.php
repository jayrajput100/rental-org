<?php 
  if(!isset($main_order[0]['id']))
     redirect(site_url('driver_user/myfaulty'));
?>
<div class="page-content">
<header class="page-content-header"><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-6">
        <h4>Faulty Order #<?php echo $main_order[0]['id']; ?></h4>
        <span class="label label-primary">Faulty</span> </div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
  <header class="card-header">
  <div class="col-lg-8"> Order Details </div>
  <div class="col-lg-4">
    <div class="right">
    Order Date:  <?php echo date("d-m-Y H:i:s", strtotime($main_order[0]['order_created_datetime'])); ?>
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
        <div class="col-lg-6"  id="ward">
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
        <div class="col-lg-6">
          <div class="form-group alert alert-info alert-border-left "> <strong>Patient Name:</strong> <?php echo $main_order[0]['p_firstname']; ?>&nbsp;<?php echo $main_order[0]['p_lastname']; ?> </div>
        </div>
        <div class="col-lg-6">
          <div class="form-group alert alert-info alert-border-left "> <strong>Contact:</strong> <?php echo $main_order[0]['p_contactno'] ?> </div>
        </div>
      </div>
      <div class="row">
        
        <div class="col-lg-6">
          <div class="form-group alert alert-aquamarine alert-border-left ">
            <strong>Order By:</strong>
            <br />
            <?php echo $main_order[0]['user_type_name'] ?> </div>
        </div>
        <?php if($main_order[0]['order_deliver_datetime'] != ""){  ?>
        <div class="col-lg-4">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Rent Start Date:</strong> <br />
           <?php echo date("d-m-Y H:i:s", strtotime($main_order[0]['order_deliver_datetime'])); ?> </div>
        </div>
        <?php } ?>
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
      <header class="card-header"> Faulty Items </header>
      <div class="card-block">
        <div class="row">
          <div id="product_data">
          <div class="col-lg-12">
            <table id="product_table_order" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Product Name</th>
                  <th>Product Barcode</th>
                  <th>Product Remarks</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="data">
                <?php 
                $key=0;
                foreach ($order_item as $order_item_row) 
                {
                ?>
                 <tr id="product_item_<?php echo $order_item_row['product_item_id']; ?>">
                  <td class="order_id"><?php echo $key+1; ?></td>
                  <td><?php echo $order_item_row['product_name']; ?></td>
                  <td class="product_barcode"><?php echo $order_item_row['product_barcode']; ?></td>
                  <td class="product_barcode"><?php echo $order_item_row['faulty_remarks']; ?></td>
                  <td>
                    <div class="dropdown dropdown-typical">
                      <a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span>Action</span>
                      </a>
                      <div class="dropdown-menu" aria-labelledby="dd-header-form-builder">
                        <input type="hidden" name="ord_id_<?php echo $order_item_row['product_item_id']; ?>" id="ord_id_<?php echo $order_item_row['product_item_id']; ?>" value="<?php echo $order_item_row['order_id']; ?>">
                       
                        <input type="hidden" name="flt_id_<?php echo $order_item_row['product_item_id']; ?>" id="flt_id_<?php echo $order_item_row['product_item_id']; ?>" value="<?php echo $order_item_row['faulty_id']; ?>">

                        <input type="hidden" name="p_id_<?php echo $order_item_row['product_item_id']; ?>" id="p_id_<?php echo $order_item_row['product_item_id']; ?>" value="<?php echo $order_item_row['product_id']; ?>">

                        <input type="hidden" name="p_name_<?php echo $order_item_row['product_item_id']; ?>" id="p_name_<?php echo $order_item_row['product_item_id']; ?>" value="<?php echo $order_item_row['product_name']; ?>">

                        <input type="hidden" name="p_barcode_<?php echo $order_item_row['product_item_id']; ?>" id="p_barcode_<?php echo $order_item_row['product_item_id']; ?>" value="<?php echo $order_item_row['product_barcode']; ?>">

                        <input type="hidden" name="p_itemid_<?php echo $order_item_row['product_item_id']; ?>" id="p_itemid_<?php echo $order_item_row['product_item_id']; ?>" value="<?php echo $order_item_row['product_item_id']; ?>">
                        
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#testing_ok_<?php echo $order_item_row['product_item_id']; ?>">
                          <span class="glyphicon glyphicon-trash"></span>
                          Tested Ok
                        </a>

                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#replace_faulty_<?php echo $order_item_row['product_item_id']; ?>" >
                          <span class="fa fa-automobile"></span>
                          Replace Faulty
                        </a>
                      </div>
                    </div>
                    <!-- Start Testing ok modal -->
                    <div class="modal fade" id="testing_ok_<?php echo $order_item_row['product_item_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
                            <h4 class="modal-title" id="myModalLabel">Testing Ok Faulty</h4>
                          </div>
                          <div class="modal-body">
                            <form method="post" enctype="multipart-form/data">
                              <div class="row">
                                <div class="col-lg-12" style="margin-bottom:10px;">
                                  <div class="col-lg-4"> <b>Driver Remarks</b> </div>
                                  <div class="col-lg-8">
                                    <textarea id="testing_remarks" name="testing_remarks" rows="2" class="form-control" placeholder="Driver Remarks" onkeydown="if (event.keyCode == 13) return false;" value=""></textarea>
                                  </div>
                                </div>
                              </div>
                            </form>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
                            <button type="button"  name="testing_ok_confirm_<?php echo $order_item_row['product_item_id']; ?>" id="testing_ok_confirm_<?php echo $order_item_row['product_item_id']; ?>" class="btn btn-rounded btn-primary">Save Changes</button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- End Testing Ok Modal -->

                    <!-- Start Replace Faulty Items Modal -->
                    <div class="modal fade" id="replace_faulty_<?php echo $order_item_row['product_item_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
                            <h4 class="modal-title" id="myModalLabel">Replace Faulty Items</h4>
                          </div>
                          <div class="modal-body">
                            <form method="post" enctype="multipart-form/data">
                              <div class="row">
                                <div class="col-lg-12" style="margin-bottom:10px;">
                                  <div class="col-lg-4"> <b>Item Barcode</b> </div>
                                  <div class="col-lg-8">
                                    <input type="hidden" name="prd_m_id_<?php echo $order_item_row['product_item_id']; ?>" id="prd_m_id_<?php echo $order_item_row['product_item_id']; ?>" value="<?php echo $order_item_row['product_id']; ?>">
                                    <input type="text" list="products" name="item_barcode" id="item_barcode" class="form-control" placeholder="Item Barcode" autocomplete="off" oninput="order_product(<?php echo $order_item_row['product_item_id']; ?>);" onkeydown="if (event.keyCode == 13) return false;" value="">
                                    <datalist id="products"> 
                                    </datalist>
                                  </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-lg-12" style="margin-bottom:10px;">
                                  <div class="col-lg-4"> <b>Item Remarks</b> </div>
                                  <div class="col-lg-8">
                                    <textarea id="item_remarks" name="item_remarks" rows="2" class="form-control" placeholder="Item Remarks" onkeydown="if (event.keyCode == 13) return false;" value=""></textarea>
                                  </div>
                                </div>
                              </div>
                            </form>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
                            <button type="button"  name="replace_item_confirm_<?php echo $order_item_row['product_item_id']; ?>" id="replace_item_confirm_<?php echo $order_item_row['product_item_id']; ?>" class="btn btn-rounded btn-primary">Save Changes</button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- End Replace Faulty Items Modal -->
                  </td>
                </tr>
                <?php $key++; } ?>  
              </tbody>
            </table>
          </div>
        </div>
        </div>
      </div>
    </section>
  </div>
</div>
<?php 
   $this->load->view('layout/admin_js.php');
   $this->load->view('driver/driver_user_js.php');
 ?>

<script>
  //For Actual date_of_birth Date Format
  var birth_date = '<?php echo $main_order[0]['p_dob']; ?>';
  var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");
  $("#p_dob").val(date_of_birth);
  //End Actual date_of_birth Date Format

  //For Actual order_delivery_datetime Date Format
  var order_delivery_date='<?php echo $main_order[0]['p_dob']; ?>'.split(" ");
  var order_ddate = moment(order_delivery_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");
  var order_format_date=order_ddate+" "+ order_delivery_date[1]+" "+order_delivery_date[2];
  //End Actual date_of_birth Date Format
  $("#order_delivery_datetime").val(order_format_date);
</script>

<script type="text/javascript">
<?php foreach ($order_item as $key => $order_item_row) {  ?>
//--Start-------------Testing OK Items By Driver---------------------------------------
$( document ).on( "click", "#testing_ok_confirm_<?php echo $order_item_row['product_item_id']; ?>", function(e) 
{
  e.preventDefault();

  var order_id=$("#ord_id_<?php echo $order_item_row['product_item_id']; ?>").val();
  var faulty_id=$("#flt_id_<?php echo $order_item_row['product_item_id']; ?>").val();
  var prd_id=$("#p_id_<?php echo $order_item_row['product_item_id']; ?>").val();
  var prd_name=$("#p_name_<?php echo $order_item_row['product_item_id']; ?>").val();
  var prd_brcd=$("#p_barcode_<?php echo $order_item_row['product_item_id']; ?>").val();
  var prd_itemid=$("#p_itemid_<?php echo $order_item_row['product_item_id']; ?>").val();

  var driver_remarks=$("#testing_remarks").val();
  
  if(order_id=="" || faulty_id=="" || prd_id=="" || prd_name=="" || prd_brcd=="" || prd_itemid=="")
  {
    swal(
    {
      title: "Invalid Details !",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else
  {
    $.ajax(
    {
      type: "POST",
      url: "<?php echo base_url();?>Driver_cntrl/Faulty_Product_TestOk_Cntrl", 
      data: 
      {
        order_id:order_id,faulty_id:faulty_id,prd_id:prd_id,prd_itemid:prd_itemid,driver_remarks:driver_remarks,
      },
      success:function(data)
      {
        swal(
        {
          title: "Product Tested OK !!",
          type: "success",
          showConfirmButton: false,
          timer: 1500
        },
        function(isConfirm)
        {
          window.location ="<?php echo base_url();?>driver_user/myfaulty";
        });
      },
      error:function(data)
      {
      }
    });
  }
});
//--End-------------Testing OK Items By Driver---------------------------------------

//--Start-------------Replace Faulty Items By Driver---------------------------------------
$( document ).on( "click", "#replace_item_confirm_<?php echo $order_item_row['product_item_id']; ?>", function(e) 
{
  var order_id=$("#ord_id_<?php echo $order_item_row['product_item_id']; ?>").val();

  var faulty_id=$("#flt_id_<?php echo $order_item_row['product_item_id']; ?>").val();
  var prd_id=$("#p_id_<?php echo $order_item_row['product_item_id']; ?>").val();

  var prd_name=$("#p_name_<?php echo $order_item_row['product_item_id']; ?>").val();
  var prd_brcd=$("#p_barcode_<?php echo $order_item_row['product_item_id']; ?>").val();
  var old_prd_itemid=$("#p_itemid_<?php echo $order_item_row['product_item_id']; ?>").val();

  var new_item_barcode=$("#item_barcode").val();
  var new_item_remarks=$("#item_remarks").val();

  if(new_item_barcode=="")
  {
    swal(
    {
      title: "Invalid Barcode !",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else
  {
    $.ajax(
    {
      type: "POST",
      url: "<?php echo base_url();?>Driver_cntrl/Faulty_Product_Replace_Now_Cntrl", 
      data: 
      {
        order_id:order_id,faulty_id:faulty_id,prd_id:prd_id,old_prd_itemid:old_prd_itemid,new_item_barcode:new_item_barcode,new_item_remarks:new_item_remarks,
      },
      success:function(data)
      {
        if(data==2)
        {
          swal(
          {
            title: "Invalid Barcode !",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"
          });
        }
        else
        {
          swal(
          {
            title: "Product Replaced successfully !",
            type: "success",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            window.location ="<?php echo base_url();?>driver_user/myfaulty";
          });  
        }
      },
      error:function(data)
      {
      }
    });
  }
});
//--Start-------------Replace Faulty Items By Driver---------------------------------------
<?php } ?>
//--Start---------Search Barcode By Driver and Product Id----------------------------------
function order_product(id)
{
  var prd_m_id=$("#prd_m_id_"+id).val();

  var html='';
  var order_product=$("#item_barcode").val();

  $.ajax(
  {
    type: "POST",
    url: '<?php echo base_url();?>Driver_cntrl/order_product_by_product_id_Cntrl',
    data:
    {
      order_product:order_product,
      prd_m_id:prd_m_id
    },
     
    success: function(data)
    {
      var result=$.parseJSON(data);

      $( result ).each(function(k,v ) 
      {
        html +='<option value="'+v['product_barcode']+'"></option>'; 
      });
      $("#products").empty().append(html);
    }
  }); 
}
//--End---------Search Barcode By Driver and Product Id---------------------------------------
</script> 
</body>
</html>
