<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>Order # <?php echo $main_order[0]['id']; ?></h4>
          <span class="label label-primary"><?php echo $main_order[0]['order_status']; ?></span> 
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header">
        <div class="col-lg-8">Faulty Product Request</div>
        <div class="col-lg-4">
          <div class="right">
             Order Date: <?php echo date("d-m-Y H:i:s", strtotime($main_order[0]['order_created_datetime'])); ?>
          </div>
        </div>
      </header>
      <div class="card-block">
        <div class="row">
          <div class="col-lg-12">
            <div class="form-group alert alert-info alert-border-left "> <strong>Hospital:</strong>
              <input type="hidden" name="status_id" id="status_id" value="1">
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
              <?php foreach ($bed_data as $bed) { ?>
              <?php if($main_order[0]['bed_id']==$bed['id']){ echo  $bed['bed_name'];} ?>
              <?php } ?>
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
                  <th>Barcode</th>
                  <th>Remarks</th>
                  <th><span class="glyphicon glyphicon-trash"></span> </th>
                </tr>
              </thead>
              <tbody id="data">
              </tbody>
            </table>      
          </div>
        </div>
        <div class="col-lg-12" style="margin-top: 10px;">
        </div>
        <div class="col-lg-10"> &nbsp; </div>
        <div class="col-lg-2">
          <button type="button" class="btn btn-success btn-block" id="submit">Save</button>
        </div>
        </div>
      </div>
    </section>
    
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">

var birth_date = '<?php echo $main_order[0]['p_dob']; ?>';
var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");
$("#p_dob").val(date_of_birth);

var order_delivery_date='<?php echo $main_order[0]['order_created_datetime']; ?>'.split(" ");
var order_ddate = moment(order_delivery_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");
var order_format_date=order_ddate+" "+ order_delivery_date[1]+" "+order_delivery_date[2];
$("#order_delivery_datetime").val(order_format_date);

var j=0;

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
            var prd_name=v['product_name'];
            
            if($.trim(product_name)==$.trim(prd_name))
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
                html+='<td class="product_name">'+v['product_name'];+'</td>';
                html+='<td class="product_name">'+v['product_barcode'];+'</td>';
                html+='<td class="product_barcode"><textarea id="txt_ramarks_'+j+'" name="txt_ramarks[]" rows="2" class="form-control" placeholder="Remarks"></textarea></td>';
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

$("#submit").click(function()
{
  var order_id='<?php echo $main_order[0]['id'] ?>';

  //---Start------------Get Remarks---------------------------------------------------
  var remarks_data = $("textarea[name^='txt_ramarks']").length;
  var remarks_array = $("textarea[name^='txt_ramarks']");
  var remarks_final_ary=[];

  for(i=0;i<remarks_data;i++)
  {
    remarks_final_ary.push(remarks_array.eq(i).val()); 
  }
  //---End------------Get Remarks-------------------------------------------------------

  var cnt=-1;
  $("#product_table_order tr").each(function(rowIndex) 
  { 
    cnt++
  });

  if(prd_item_id_ary=="" && cnt!=prd_item_id_ary.length)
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
  else if(cnt==0)
  {
    swal(
    {
      title: "Please Select Product For Faulty !",
      text: "Select Product",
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
      url: "<?php echo base_url();?>Warduser_cntrl/Faulty_Product_Request_Cntrl", 
      data: 
      {
        order_id:order_id,prd_id_ary:prd_id_ary,brcd_id_ary:brcd_id_ary,prd_item_id_ary:prd_item_id_ary,remarks_final_ary:remarks_final_ary,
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
          window.location = "<?php echo base_url();?>wards/onrentorder";
        });
      },
      error:function(data)
      {
      }
    });
  }
});
</script>