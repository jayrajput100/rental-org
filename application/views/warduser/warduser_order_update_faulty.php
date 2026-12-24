<?php 
  if(!isset($main_order[0]['id']))
     redirect(site_url('wards/faultyorder'));
?>
<div class="page-content">
<header class="page-content-header"><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-6">
        <h4>View Faulty Order #<?php echo $main_order[0]['id']; ?></h4>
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
    Order Date:  <?php echo $main_order[0]['order_created_datetime'] ?>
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
            <?php if($main_order[0]['hospital_id']==$hospital['id']){ echo  $hospital['hospital_name'];} ?>
            <?php } ?>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6"  id="ward">
          <div class="form-group alert alert-info alert-border-left "> <strong>Ward:</strong>
            <?php foreach ($ward_data as $key => $ward) { ?>
            <?php if($main_order[0]['ward_id']==$ward['id']){ echo  $ward['hospital_ward_name'];} ?>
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
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Order Request Date:</strong> <br />
            <?php echo $main_order[0]['order_requested_datetime'] ?> </div>
        </div>
        <div class="col-lg-6">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Order By:</strong>
            <br />
            <?php 
              $u_id=$main_order[0]['order_created_user_id'];
              $u_type=$main_order[0]['order_created_user_type'];

              if($u_type=="admin")
              {
                $Final_data=array();

                $sql1="select admin_name from admin where admin_id='$u_id'";
                $query1=$this->db->query($sql1);
                $Final_data[]=$query1->result_array();  

                foreach ($Final_data as $value) 
                {
                  print_r($value[0]['admin_name']);
                }
              }
              else if($u_type=="Ward")
              {
                $Final_data=array();

                $sql1="select concat(firstname,' ',lastname) as name from ward_user_tbl where id='$u_id'";
                $query1=$this->db->query($sql1);
                $Final_data[]=$query1->result_array();  

                foreach ($Final_data as $value) 
                {
                  print_r($value[0]['name']);
                }
              }
            ?>
          </div>
        </div>
        <?php if($main_order[0]['order_deliver_datetime'] != ""){  ?>
        <div class="col-lg-6">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Rent Start Date:</strong>
            <?php echo $main_order[0]['order_deliver_datetime']; ?> </div>
        </div>
        <?php } ?>
        <?php if($main_order[0]['driver_id'] != "0"){  ?>
        <div class="col-lg-6">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Deliver By:</strong> 
            <?php echo $main_order[0]['Driver_Name']; ?> </div>
        </div>
        <?php } ?>
        <?php if($main_order[0]['order_pickup_datetime'] != ""){  ?>
        <div class="col-lg-6">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Rent Completed Date:</strong>
            <?php echo $main_order[0]['order_pickup_datetime']; ?> </div>
        </div>
        <?php } ?>
        <?php if($main_order[0]['pickup_driver_id'] != "0"){  ?>
        <div class="col-lg-6">
          <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Pickup By:</strong>
            <?php echo $main_order[0]['pickup_driver_id']; ?> </div>
        </div>
        <?php } ?>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <div class="alert alert-warning alert-border-left fade in" role="alert"> <strong>Remarks:</strong> <?php echo $main_order[0]['remarks']; ?> </div>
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
            <fieldset class="form-group">
              <div class="input-group">
                <div class="input-group-addon"> <span class="glyphicon glyphicon-barcode"></span> </div>
                <select id="order_product" name="order_product" class="form-control select2 required" onChange="order_product(this.value);">
                     <option value="">Select Product Barcode</option>
                     <?php foreach ($warduser_product_data as $key => $products) { ?>
                         <option value="<?php echo $products['product_info']; ?>"><?php echo $products['product_info']; ?></option>
                      <?php } ?>
                </select>
              </div>
            </fieldset>
          </div>
          <div class="col-lg-12">
            <table id="product_table_order" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Product Name</th>
                  <th>Product Barcode</th>
                  <th>Remarks</th>
                  <th><span class="glyphicon glyphicon-trash"></span> </th>
                </tr>
              </thead>
              <tbody id="data">
                <?php 
                $key=0;
                $ary_pid=array();
                $ary_pii=array();
                foreach ($order_item as $order_item_row) 
                {
                  $ary_pid[$key]=$order_item_row['product_id'];
                  $ary_pii[$key]=$order_item_row['product_item_id'];
                ?>
                 <tr id="product_item_<?php echo $order_item_row['product_item_id']; ?>">
                  <td class="order_id"><?php echo $key+1; ?></td>
                  <td class="product_name"><?php echo $order_item_row['product_name']; ?>
                    <input type="hidden" id="ord_id_ary_<?php echo $key; ?>"  name="ord_id_ary[]" value="<?php echo $order_item_row['order_id']; ?>">
                    <input type="hidden" id="fault_id_ary_<?php echo $key; ?>"  name="fault_id_ary[]" value="<?php echo $order_item_row['faulty_id']; ?>">

                    <input type="hidden" id="product_id_ary_<?php echo $key; ?>"  name="product_id_ary[]" value="<?php echo $order_item_row['product_id']; ?>">

                    <input type="hidden" id="item_id_ary_<?php echo $key; ?>"  name="item_id_ary[]" value="<?php echo $order_item_row['product_item_id']; ?>">

                    <input type="hidden" id="pid_ary_<?php echo $key; ?>"  name="pid_ary[]" value="<?php echo $order_item_row['product_id']; ?>">

                    <input type="hidden" id="pii_ary_<?php echo $key; ?>"  name="pii_ary[]" value="<?php echo $order_item_row['product_item_id']; ?>">
                  </td>
                  <td class="product_barcode"><?php echo $order_item_row['product_barcode']; ?></td>
                  <td class="product_remarks">
                    <textarea id="txt_ramarks_<?php echo $key; ?>" name="txt_ramarks[]" rows="2" class="form-control" placeholder="Remarks"><?php echo $order_item_row['faulty_remarks']; ?></textarea>
                  </td>
                  <td>
                    <div class="btn-group btn-group-sm" style="float: none;">
                      <button type="button" data-id="<?php echo $key; ?>" id="minus_<?php echo $key; ?>" class="remove tabledit-delete-button btn btn-sm btn-default" style="float: none;">
                        <span class="glyphicon glyphicon-trash"></span>
                      </button>
                    </div>
                  </td>
                </tr>
                <?php $key++; } ?>  
              </tbody>
            </table>
          </div>
        </div>
          <div class="col-lg-12" style="margin-top: 10px;">
          </div>
          <div class="col-lg-8"> &nbsp; </div>
          <div class="col-lg-2">
            <button type="button" class="btn btn-success btn-block" id="delete">Delete Record</button>
          </div>
          <div class="col-lg-2">
            <button type="button" class="btn btn-success btn-block" id="update">Save Changes</button>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
var j=<?php echo $key;?>;

var prd_id_ary=[];
var brcd_id_ary=[];
var prd_item_id_ary=[];

function order_product(id)
{  
    var html ='';
    var html2='<option value="">Select Product Barcode</option>';
    <?php foreach ($warduser_product_data as $key => $products) { ?>
      html2+='<option value="<?php echo $products['product_info']; ?>"><?php echo $products['product_info']; ?></option>';
    <?php } ?> 
    var product_id_array=[];
    
    var order_id='<?php echo $main_order[0]['id'] ?>';

    var input = id;
    var fields = input.split('[');
    var product_name = fields[0];
    var street = fields[1];
    var fi = street.split(']');
    var product_barcode = fi[0];

    var from_warehouse_id=$("#dd_from_warehouse_id").val();
    var to_warehouse_id=$("#dd_to_warehouse_id").val();

    product_id_array.push(product_name);  
    
    var product_table_array=[];
    var total_rate_array=[];
      
    $("#product_table_order tr").each(function(rowIndex) 
    {
      var product_table_name=$(this).find('td:eq(1)').html();
      product_table_array.push(product_table_name); 
    });

    var product_quantity_update = _.intersection(product_table_array, product_id_array);
    var product_main_id_array=[];
      
    if(product_quantity_update=="")
    {
      $.ajax(
      {
        type: "POST",
        url: '<?php echo base_url();?>Warduser_cntrl/Product_Table_Data_Cntrl',
        data:
        {
          order_id:order_id,
          product_name:product_name,
          product_barcode:product_barcode,
        },
        success: function(data)
        {
          result=$.parseJSON(data);

          $.each(result,function(k,v)
          {
            if($.trim(product_name)==v['product_name'])
            {
              if(prd_item_id_ary.indexOf(v['product_barcode']) === -1 )
              {
                brcd_id_ary.push(v['product_item_id']);
                prd_item_id_ary.push(v['product_barcode']);
                prd_id_ary.push(v['product_id']);

                j++; 
                var product_main_id=v['product_item_id'];
                
                html+='<tr id="product_item_'+product_main_id+'">';
                html+='<td class="order_id">'+j+'</td>';
                html+='<td class="product_name">'+v['product_name']+'<input type="hidden" id="product_id_ary_'+j+'"  name="product_id_ary[]" value="'+v['product_id']+'"><input type="hidden" id="item_id_ary_'+j+'"  name="item_id_ary[]" value="'+v['product_item_id']+'"></td>';
                html+='<td class="product_barcode">'+v['product_barcode'];+'</td>';
                html+='<td class="product_remarks"><textarea id="txt_ramarks_'+j+'" name="txt_ramarks[]" rows="2" class="form-control" placeholder="Remarks"></textarea></td>';
                html+='<td><div class="btn-group btn-group-sm" style="float: none;"><button type="button" data-id="'+j+'" id="minus_'+j+'" class="remove tabledit-delete-button btn btn-sm btn-default" style="float: none;"><span class="glyphicon glyphicon-trash"></span></button></div></td>';
                html+='</tr>';
              }
              else
              {
                swal(
                {
                  title: "Item Alert!",
                  text: "Barcode already added!",
                  type: "error",
                  confirmButtonClass: "btn-danger",
                  confirmButtonText: "Ok"
                });
              }
            }
            else
            {
              swal(
                {
                  title: "Product is not available!",
                  type: "error",
                  confirmButtonClass: "btn-danger",
                  confirmButtonText: "Ok"
                });
            }
          });
          $("#data").append(html);
          $("#order_product").html(html2); 
        },  
      });
    }
}

 
$('table').on('click','.remove',function(e)
{
  e.preventDefault();
  j--;

  var cur_brcd=$(this).parents('tr').find('td:eq(2)').text();
  
  var index = prd_item_id_ary.indexOf(cur_brcd);
  
  if (index > -1) 
  {
    prd_item_id_ary.splice(index, 1);
    prd_id_ary.splice(index, 1);    
    brcd_id_ary.splice(index, 1);    
  }

  var html1='';
  $(this).parents('tr').remove();
        
  var current_id=$(this).parents('tr').find('td:eq(0)').html();
  
  $("#product_table_order tr").each(function(rowIndex) 
  { 
    var after_id=$(this).find('td:eq(0)').html();

    if(current_id<after_id)
    {
      var actual_id=after_id-1;    
      $(this).find('td:eq(0)').html(actual_id);
    }
  }); 
});

$("#update").click(function()
{
  //-------Start for deleted items calculate----------------------
  var J_Pid= <?php echo json_encode($ary_pid); ?>;
  var J_Pii= <?php echo json_encode($ary_pii); ?>;

  var pid1_data = $("input[name^='pid_ary']").length;
  var pid1_array = $("input[name^='pid_ary']");
  var pid1_final_ary=[];

  for(i=0;i<pid1_data;i++)
  {
    pid1_final_ary.push(pid1_array.eq(i).val()); 
  }

  var pii1_data = $("input[name^='pii_ary']").length;
  var pii1_array = $("input[name^='pii_ary']");
  var pii1_final_ary=[];

  for(i=0;i<pii1_data;i++)
  {
    pii1_final_ary.push(pii1_array.eq(i).val()); 
  }

  var del_pid_ary=[];
  var del_pii_ary=[];

  if(pii1_final_ary.length>0)
  {
    var diff = $(J_Pii).not(pii1_final_ary).get();
  
    for(i1=0;i1<diff.length;i1++)
    {
      const index = J_Pii.indexOf(diff[i1]);
      
      if (index > -1) 
      {
        del_pid_ary.push(J_Pid[index]);
        del_pii_ary.push(J_Pii[index]);
      }
    }
  }
  //-------End for deleted items calculate----------------------

  var order_id='<?php echo $order_item[0]['order_id'] ?>';
  var faulty_id='<?php echo $order_item[0]['faulty_id'] ?>';

  //---Start------------Get Product Item ID---------------------------------------------------
  var pid_data = $("input[name^='product_id_ary']").length;
  var pid_array = $("input[name^='product_id_ary']");
  var pid_final_ary=[];

  for(i=0;i<pid_data;i++)
  {
    if(pid_array.eq(i).val()!="")
    {
      pid_final_ary.push(pid_array.eq(i).val()); 
    }
    
  }
  //---End------------Get Product Item ID-------------------------------------------------------

  //---Start------------Get Product Item ID---------------------------------------------------
  var pii_data = $("input[name^='item_id_ary']").length;
  var pii_array = $("input[name^='item_id_ary']");
  var pii_final_ary=[];

  for(i=0;i<pii_data;i++)
  {
    if(pii_array.eq(i).val()!="")
    {
      pii_final_ary.push(pii_array.eq(i).val()); 
    }
  }
  //---End------------Get Product Item ID-------------------------------------------------------
  
  //---Start------------Get Remarks---------------------------------------------------
  var remarks_data = $("textarea[name^='txt_ramarks']").length;
  var remarks_array = $("textarea[name^='txt_ramarks']");
  var remarks_final_ary=[];

  for(i=0;i<pii_data;i++)
  {
    remarks_final_ary.push(remarks_array.eq(i).val()); 
  }
  //---End------------Get Remarks-------------------------------------------------------
  
  if(order_id=="" || faulty_id=="" || pid_final_ary=="" || pii_final_ary=="")
  {
    swal(
    {
      title: "improper data found!",
      text: "improper data found!",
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
      url: "<?php echo base_url();?>Warduser_cntrl/Faulty_Product_Update_Cntrl", 
      data: 
      {
        order_id:order_id,faulty_id:faulty_id,pid_final_ary:pid_final_ary,pii_final_ary:pii_final_ary,remarks_final_ary:remarks_final_ary,del_pid_ary:del_pid_ary,del_pii_ary:del_pii_ary,
      },
      success:function(data)
      {
        swal(
        {
          title: "Faulty product request added successfully!",
          type: "success",
          showConfirmButton: false,
          timer: 1500
        },
        function(isConfirm)
        {
          window.location ="<?php echo base_url();?>wards/faultyorder";
        });
      },
      error:function(data)
      {
      }
    });
  }
});
$("#delete").click(function()
{
  swal(
  {
    title: "Delete Faulty Order ?",
    text: "Are you sure!!",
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
      var order_id='<?php echo $order_item[0]['order_id'] ?>';
      var faulty_id='<?php echo $order_item[0]['faulty_id'] ?>';

      $.ajax(
      {
        url: "<?php echo base_url(); ?>Warduser_cntrl/Faulty_Product_Delete_Cntrl",
        type: "POST",
        data: 
        {
          order_id:order_id,faulty_id:faulty_id,
        },
        success: function (data) 
        { 
          swal(
          {
            title: "Faulty Order Deleted!",
            text: "Faulty record is deleted",
            type: "success",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm) 
          {
            window.location ="<?php echo base_url();?>wards/faultyorder";
          });
        },
        error:function()
        {
          
        }
      });
    } 
  });

});
</script>
</body>
</html>
