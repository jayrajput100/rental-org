<div class="page-content">
  <header class="page-content-header">
          <div class="tbl">
            <div class="tbl-row">
              <div class="tbl-cell col-lg-12">
                <h4>Transfer Order</h4>
                
              <div class="tbl-cell col-lg-1 right"> 
             
             <a href="javascript:window.history.go(-1);" class="header-button btn btn-inline btn-info" style="float:right"><i class="fa fa-arrow-left"></i> Go Back</a>
              </div>
            </div>
          </div>
        </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header">Transfer Details</header>
      <div class="card-block">
        <div class="row">
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label" >Hospital</label>
              <input type="hidden" name="status_id" id="status_id" value="1">
              <?php 
                foreach ($hospital_id as $key => $hospital) 
                { 
                  if($main_order[0]['hospital_id']==$hospital['id'])
                  {
              ?>
                <input type="text" id="hospital_id" name="hospital_id" class="form-control"  value="<?php echo $hospital['hospital_name']." (".$hospital['sort_name'].")"; ?>" readonly> 
              <?php 
                  } 
                } 
              ?>
            </fieldset>
          </div>
          <div class="col-lg-4" id="ward">
            <fieldset class="form-group required">
              <label class="form-label" >Ward</label>
              <?php 
                foreach($ward_data as $key => $ward) 
                  { 
                    if($to_ward_id==$ward['id']) 
                    {
              ?>
                <input type="text" id="ward_id" name="ward_id" class="form-control"  value="<?php echo $ward['hospital_ward_name']." (".$ward['sort_name'].")"; ?>" readonly> 
              <?php 
                    } 
                }  
              ?>
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group">
              <label class="form-label required" >Bed Number</label>
                <input type="text" id="bed_id" name="bed_id" class="form-control" value="<?php echo $main_order[0]['to_bed_name']; ?>" readonly> 
            </fieldset>
          </div>
          
        </div>
        <div class="row">
          <div class="col-lg-3">
            <fieldset class="form-group required">
              <label class="form-label">Patient First Name</label>
              <input type="text" class="form-control" name="p_firstname" id="p_firstname" placeholder="Patient First Name" onkeypress="return onlyAlphaNumeric(event)"  value="<?php echo $order[0]['p_firstname'] ?>">
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group required">
              <label class="form-label">Patient Last Name</label>
              <input type="text" class="form-control" name="p_lastname" id="p_lastname" placeholder="Patient Last Name"  onkeypress="return onlyAlphaNumeric(event)" value="<?php echo $order[0]['p_lastname'] ?>">
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group required">
              <label class="form-label">MRN</label>
              <div class="input-group">
                <input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="MRN" onkeypress="return onlyNumbers(event)" maxlength="10" value="<?php echo $order[0]['p_contactno']?>">
              </div>
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group required">
              <label class="form-label">Ordering Person</label>
              <div class="input-group">
                <input type="text" class="form-control" name="order_person_name" id="order_person_name" placeholder="Ordering Person"  >
              </div>
            </fieldset>
          </div>
        </div>
      </div>
    </section>
    <section class="card card-blue-fill">
      <header class="card-header"> Transfer Items </header>
      <div class="card-block">
        <div class="row">
          <div id="product_data">
            <div class="col-lg-12">
              <table id="product_table_order" class="table table-bordered table-hover"  data-mobile-responsive="true">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Product Name & Barcode</th>
                    <th style="text-align:center">Quantity</th>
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
                    <td style="width: 100px; text-align:center; vertical-align:middle;"><?php echo $qty; ?></td>
                  </tr>
                  <?php $r++; }
          
                      
           ?>
                </tbody>
                <tbody id="total_item_amount">
                <th colspan=2 style="text-align:right">Total</th>
                <th id="qty" style="text-align:center"><?php echo $total_qty; ?></th>
                    </tbody>
              </table>
            </div>
          </div>
          <div class="col-lg-12" style="margin-top: 10px;">
            <div class="form-group">
              <div class="input-group">
                <textarea rows="4" class="form-control" name="remarks" id="remarks" placeholder="Remarks"></textarea>
              </div>
            </div>
          </div>
          <div class="col-lg-6">  </div>
          <div class="col-lg-3">
            <button type="button" class="btn btn-success btn-block" id="update">Approve</button></div>
          <div class="col-lg-3">  
            <button type="button" class="btn btn-warning btn-block" id="reject" onclick="reject_transfer(<?php echo $order[0]['id'] ?>,<?php echo $order[0]['hospital_id'] ?>,<?php echo $from_ward_id ?>,<?php echo $to_ward_id ?>)">Reject</button>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script>

$(function() 
{ 
  $('.datetimepicker-1').datetimepicker(
  {
    widgetPositioning: 
    {
      horizontal: 'right',
    },
    minDate:current_value,
    sideBySide: true,
    debug: false,
    allowInputToggle:true,
  });
});

$("#update").click(function()
{
  var order_id="<?php echo $this->input->post("order_id"); ?>";
  var hospital_id='<?php echo($main_order[0]['hospital_id']) ?>';
  var ward_id='<?php echo($to_ward_id) ?>';
  var bed_id='<?php echo($to_bed_id) ?>';
  var p_firstname=$("#p_firstname").val();
  var p_lastname=$("#p_lastname").val();
  var from_ward_id='<?php echo($from_ward_id) ?>';

  var from_user_id='<?php echo($from_user_id) ?>';
  var to_user_id='<?php echo($to_user_id) ?>';

  var contact_number=$("#contact_number").val();
  var remarks=$("#remarks").val();
  var order_person_name=$("#order_person_name").val();
  if(bed_id=="")
  {
    swal(
    {
      title: "Select Bed !!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(p_firstname=="")
  {
    swal(
    {
      title: "Enter First Name !!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(p_lastname=="")
  {
    swal(
    {
      title: "Enter Last Name !!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(contact_number=="")
  {
    swal(
    {
      title: "Enter MRN !!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(order_person_name=="")
  {
    swal(
    {
      title: "Enter Ordering Person Name !!",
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
      url: '<?php echo base_url();?>Warduser_cntrl/Order_Transfer_Accepted_Cntrl',
      data:
      {
        order_id:order_id,
        hospital_id:hospital_id,
        ward_id:ward_id,
        bed_id:bed_id,
        p_firstname:p_firstname,
        p_lastname:p_lastname,
        contact_number:contact_number,
        remarks:remarks,
        from_ward_id:from_ward_id,
        from_user_id:from_user_id,
        to_user_id:to_user_id,
        order_person_name:order_person_name
      },
      success: function(data)
      {
        swal(
        {
          title: "Order approved successfully!",
          type: "success",
          showConfirmButton: false,
          timer: 1500
        },
        function(isConfirm)
        {
          window.location="<?php echo base_url(); ?>wards/transferrequest";
        });  
      }
    });  
  }
}); 
function reject_transfer(order_id,hospital_id,from_ward_id,to_ward_id)
{ 
 
  $.ajax({
    url: "<?php echo base_url(); ?>Warduser_cntrl/view_transfer_order",
    type: "POST",
    data: 
    {
      "id":order_id,
    },
    success: function (data) 
    {
      
       
        swal(
        {
              title: "Are you sure?",
              text: "want to reject request!!",
              type: "warning",
              showCancelButton: true,
              confirmButtonClass: "btn-success",
              confirmButtonText: "Yes",
              cancelButtonText: "No",
              closeOnConfirm: false,
              closeOnCancel: true
        },
        function(isConfirm) 
        {
              if (isConfirm) 
              {
                $.ajax(
                {
                  url: "<?php echo base_url(); ?>Warduser_cntrl/order_transfer_Reject_Cntrl",
                  type: "POST",
                  data: 
                  {
                    order_id:order_id,
                    hospital_id:hospital_id,
                    from_ward_id:from_ward_id,
                    to_ward_id:to_ward_id
                  },
                  success: function (data) 
                  { 
                    swal(
                    {
                      title: "Reject Request!",
                      text: "Your request is rejected",
                      type: "success",
                      showConfirmButton: false,
                      timer: 1500
                    },
                    function(isConfirm) 
                    {
                       window.location="<?php echo base_url(); ?>wards/myrequest";
                    });
                  },
                  error:function()
                  {
                    
                  }
                });
              } 
        });
     
    }
  });

}
</script>
