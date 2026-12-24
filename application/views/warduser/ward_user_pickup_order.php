<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>PickUp Order</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header"> Order Details </header>
      <div class="card-block">
        <div class="row">
          <div class="col-lg-4">
            <fieldset class="form-group">
              <label class="form-label" >Hospital</label>
              <input type="hidden" name="status_id" id="status_id" value="1">
              <select id="hospital_id" name="hospital_id" class="form-control" disabled="true">
                <option value="">Select Hospital</option>
                <?php foreach ($hospital_id as $key => $hospital) { ?>
                       <option <?php if($main_order[0]['hospital_id']==$hospital['id']){ echo "Selected"; } else { echo ""; } ?> value="<?php echo $hospital['id']; ?>"><?php echo $hospital['sort_name']; ?></option>
                <?php } ?>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-4" id="ward">
            <fieldset class="form-group">
              <label class="form-label" >Ward</label>
              <select id="ward_id" name="ward_id" class="form-control" disabled="true">
                <option value="">Select Ward</option>
                <?php foreach ($ward_data as $key => $ward) { ?>
                       <option <?php if($main_order[0]['ward_id']==$ward['id']){ echo "Selected"; } else { echo ""; } ?> value="<?php echo $ward['id']; ?>"><?php echo $ward['sort_name']; ?></option>
                <?php }  ?>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group">
              <label class="form-label" >Bed Number</label>
              <select id="bed_id" name="bed_id" class="form-control"  disabled="true">
                <option value="">Select Bed Number</option>
                 <?php foreach ($bed_data as $bed) { ?>
          <option <?php if($main_order[0]['bed_id']==$bed['id']){ echo "Selected"; } else { echo ""; } ?> value="<?php echo $bed['id']; ?>">
                <?php echo $bed['bed_name']; ?>
          </option>
           <?php }  ?>
              </select>
            </fieldset>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-4">
            <div class="form-group">
              <label class="form-label" >Order Delivery Date & Time </label>
              <div class='input-group date datetimepicker-1'>
                <input type='text' name="order_delivery_datetime" id="order_delivery_datetime" class="form-control" data-date-format="<?php echo $date_format[0]['option_value'].' hh:mm A' ;?>" onkeypress="date_only(event)"  disabled="true"/>
                <span class="input-group-addon"> <i class="font-icon font-icon-calend"></i> </span> </div>
            </div>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group">
              <label class="form-label">Patient First Name</label>
              <input type="text" class="form-control" name="p_firstname" id="p_firstname" placeholder="Patient First Name" value="<?php echo $main_order[0]['p_firstname']; ?>" onkeypress="return onlyAlphabets(event)"  disabled="true">
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group">
              <label class="form-label">Patient Last Name</label>
              <input type="text" class="form-control" name="p_lastname" id="p_lastname" placeholder="Patient Last Name" value="<?php echo $main_order[0]['p_lastname']; ?>" onkeypress="return onlyAlphabets(event)"  disabled="true">
            </fieldset>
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
            <fieldset class="form-group">
              <div class="input-group">
                <div class="input-group-addon"> <span class="glyphicon glyphicon-barcode"></span> </div>
                <!--onkeypress="product_details(event); " -->
                <input type="text" list="products" name="order_product" id="order_product" class="form-control" placeholder="Please add products to order list" autocomplete="off" onkeypress="product_details(event); return onlyAlphaNumeric(event)" oninput="order_product();">
                  <datalist id="products"> 
                  </datalist>
              </div>
            </fieldset>
          </div>
          <div class="col-lg-12">
          <table id="product_table_order" class="table table-bordered table-hover">
            <thead>
               <tr>
                <th width="05%">#</th>
                <th width="45%">Product Name</th>
                <th width="10%" style="display: none;">Quantity </th>
                <th width="30%">Barcode</th>
                <th width="10%">Remaining/Total</th>
              </tr>
            </thead>
            <tbody id="data">
              <?php 
              $key=0;
              foreach ($order_item_unique as $order_item_row) 
              {
                $qty=0;
                $key++;
              ?>
              <tr id="product_item_<?php echo $order_item_row['product_id']; ?>">
                <td class="order_id"><?php echo $key; ?></td>
                <td class="product_name"><?php echo $order_item_row['product_name']; ?></td>
                <td class="product_qty" style="display: none;"><?php echo ''; ?></td>
                <td class="product_barcode"><?php echo ''; ?></td>
                <td class="prd_qty" style="display:none;"><?php echo $order_item_row['order_qty']; ?></td>
                <td class="prd_barcode" style="display:none;"><?php echo $order_item_row['product_id']; ?></td>
                <td class="prd_barcode" ><?php echo '0 / '.$order_item_row['order_qty']; ?></td>
              </tr>
              <?php } ?>  
            </tbody>
          </table>
          </div>
        </div>
        <div class="col-lg-12" style="margin-top: 10px;">
          <div class="form-group">
            <div class="input-group">
              <textarea rows="4" class="form-control" name="remarks" id="remarks" placeholder="Remarks"><?php echo $main_order[0]['remarks']; ?></textarea>
            </div>
          </div>
        </div>
        <div class="col-lg-10">
          <div class="checkbox-toggle -large">
            <?php if($main_order[0]['status']==1){ ?>
              <input type="checkbox" class="input" name="status" id="status" checked >
              <label for="">Status</label>
            <?php } else { ?>
              <input type="checkbox" class="input" name="status" id="status" >
              <label for="">Status</label> 
            <?php } ?>
          </div>
        </div>
        <div class="col-lg-10"> &nbsp; </div>
        <div class="col-lg-2">
        <input type="button" id="submit" value="Save" class="btn btn-success btn-block">
        </div>
        </div>
      </div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script>
var order_delivery_date='<?php echo $main_order[0]['order_delivery_datetime']; ?>'.split(" ");
var order_ddate = moment(order_delivery_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");
var order_format_date=order_ddate+" "+ order_delivery_date[1]+" "+order_delivery_date[2];
  
$("#order_delivery_datetime").val(order_format_date);

function order_product()
{
  var html='';
  var order_product=$("#order_product").val();
  
  $.ajax(
  {
    type: "POST",
    url: '<?php echo base_url();?>Warduser_cntrl/order_product',
    data:{order_product:order_product},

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

var j=<?php echo $key; ?>;

json_Brcd_final=[];
json_Brcd=[];

var array =[];

function product_details(e)
{
  if(e.keyCode === 13)
  {
    e.preventDefault();

    var html ='';
    var html1='';
    var html2='';
    
    var product_id=$("#order_product").val();
    var hospital_id=$("#hospital_id").val();

    var js_data = <?php echo json_encode($order_item); ?>;

    var obj_Brcd = {};

    for (var i = 0; i < js_data.length; i++) 
    {
      if(product_id==js_data[i]['product_barcode'])
      {
        $("#product_table_order tr:not(:first)").each(function(rowIndex) 
        {
          var prd_id=$(this).find('td:eq(5)').html();

          if(js_data[i]['product_id']==prd_id)
          {
            var prd_Qty=$(this).find('td:eq(4)').html();

            var prd_Qty_main=$(this).find('td:eq(2)').html();

            if(prd_Qty_main=="")
            {
              prd_Qty_main=0;
            }

            var prd_brcd_old=$(this).find('td:eq(3)').html();
          
            if(prd_brcd_old == " " || prd_brcd_old == null) 
            {
              prd_brcd_old=js_data[i]['product_barcode'];      
            }
            else
            {
              prd_brcd_old =$(this).find('td:eq(3)').html()+', '+js_data[i]['product_barcode'];
            }

            var trid = $(this).closest('tr').attr('id');
            var prd_qty_total= +prd_Qty_main+1;

            if(prd_qty_total <= prd_Qty)
            {
              if(array.indexOf(js_data[i]['product_barcode']) === -1 )
              {
                array.push(js_data[i]['product_barcode']);

                $("#"+trid).find('td:eq(2)').html(prd_qty_total);
                $("#"+trid).find('td:eq(3)').html(prd_brcd_old);
                $("#"+trid).find('td:eq(6)').html(prd_qty_total+' / '+js_data[i]['order_qty']);

                obj_Brcd[j] = {};
                obj_Brcd[j].order_id=js_data[i]['order_id'];
                obj_Brcd[j].product_id=js_data[i]['product_id'];
                obj_Brcd[j].Product_item_id=js_data[i]['Product_item_id'];
                obj_Brcd[j].product_name=js_data[i]['product_name'];
                obj_Brcd[j].product_barcode=js_data[i]['product_barcode'];
                obj_Brcd[j].order_qty=js_data[i]['order_qty'];
                obj_Brcd[j].get_qty=prd_qty_total;
                json_Brcd.push(obj_Brcd[j]);

                swal(
                { 
                  title: "Product Added!",
                  text: "Product Added Successfully",
                  type: "success",
                  confirmButtonClass: "btn-success"
                });
              }
              else
              {
                swal(
                {
                  title: "already added!",
                  text: "Product already added!",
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
                title: "No More Order Found !",
                text: "No Order Items Found !",
                type: "error",
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Ok"
              });
            }
          }
        });  
      }
    }
    json_Brcd_final=JSON.stringify(json_Brcd);
    $("#order_product").val('');
  }
}

var json_pii_final=[];
var json_pii=[];

$("#submit").click(function()
{
  var hospital_id='<?php print_r($main_order[0]['hospital_id']); ?>';
  var warehouse_id='<?php print_r($order_item_unique[0]['warehouse_id']); ?>';

  json_pii_final=[];
  json_pii=[];

  var obj_pii = {};

  var Val_Check=[];

  var js_main_data = <?php echo json_encode($order_item_unique); ?>;
  for (var i1 = 0; i1 < js_main_data.length; i1++) 
  {
    var stringify = JSON.parse(json_Brcd_final);
    for (var i2 = 0; i2 < stringify.length; i2++) 
    {
      obj_pii[i2] = {};

      if(stringify[i2]['product_id']==js_main_data[i1]['product_id'] && js_main_data[i1]['order_qty']==stringify[i2]['get_qty'])
      {
        Val_Check.push(stringify[i2]['product_id']);
        
        obj_pii[i2].order_id=stringify[i2]['order_id'];
        obj_pii[i2].product_id=stringify[i2]['product_id'];
        obj_pii[i2].Product_item_id=stringify[i2]['Product_item_id'];

        json_pii.push(obj_pii[i2]);   
      }
      else if(stringify[i2]['product_id']==js_main_data[i1]['product_id'] && js_main_data[i1]['order_qty']>=stringify[i2]['get_qty'])
      {
        obj_pii[i2].order_id=stringify[i2]['order_id'];
        obj_pii[i2].product_id=stringify[i2]['product_id'];
        obj_pii[i2].Product_item_id=stringify[i2]['Product_item_id'];

        json_pii.push(obj_pii[i2]);   
      }
    } 
  }

  json_pii_final=JSON.stringify(json_pii);

  if(Val_Check.length!=js_main_data.length)
  {
    swal(
    {
      title: "Order verification",
      text: "Insert proper items.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(json_pii_final=="")
  {
    swal(
    {
      title: "Order Details ?",
      text: "Please enter Order details properly.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else
  {
    var lookup = {};
    var items = JSON.parse(json_pii_final);
    var result = [];

    for (var item, i = 0; item = items[i++];) 
    {
      var name = item.product_id;

      if (!(name in lookup)) 
      {
        lookup[name] = 1;
        result.push(name);
      }
    }

    for (var j1 = 0; j1 < result.length; j1++) 
    {
      var ajx_order_id;
      var ajx_product_id;

      var json_ajx_final=[];
      var json_ajx=[];

      for (var j2 = 0; j2 < items.length; j2++) 
      {
        if(result[j1]==items[j2]['product_id'])
        {
          ajx_order_id=items[j2]['order_id'];
          ajx_product_id=items[j2]['product_id'];

          json_ajx.push(items[j2]['Product_item_id']);   
        }
      }

      json_ajx_final=JSON.stringify(json_ajx);

      $.ajax(
      {
        type: "POST",
        url: "<?php echo base_url();?>Warduser_cntrl/Update_Product_Item_Id_Cntrl", 
        data: 
        {
          ajx_order_id:ajx_order_id,ajx_product_id:ajx_product_id,json_ajx_final:json_ajx_final,hospital_id:hospital_id,warehouse_id:warehouse_id,
        },
            
        success:function(data)
        {
          swal(
          {
            title: "Record Saved !",
            text: "",
            type: "success",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            //location.reload();
            window.location = "<?php echo base_url();?>driver_user";
          });     
        },
        error:function(data)
        {
        }
      });
    }
  }
});
</script>
</body>
</html>