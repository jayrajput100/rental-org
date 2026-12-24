<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-4">
          <h4>Warehouse Stock Transfer</h4>
        </div>
      </div>
    </div>
  </header>
<div class="container-fluid">
<section class="card card-blue-fill">
  <header class="card-header">Warehouse Stock Transfer</header>
    <div class="card-block">
      <div class="row">
        <div class="col-lg-3">
          <fieldset class="form-group">
            <label class="form-label" >From Warehouse</label>
            <select id="dd_from_warehouse_id"  name="dd_from_warehouse_id" class="form-control" required="true" onchange="first(this.value)">
              <option value="">Select WareHouse</option>
              <?php 
                foreach($WareHouse_Record as $WHR)
                {  
                  if($selected_from!='0')
                  {
                    $selected=($DB_from[0]['warehouse_id'] == $WHR['id'])?"selected" : " ";
                  }
                  echo '<option value="'.$WHR['id'].'" '.$selected.'>'.$WHR['warehouse_name'].'</option>';
                }
              ?>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-3">
          <fieldset class="form-group">
            <label class="form-label" >To Warehouse</label>
            <select id="dd_to_warehouse_id"  name="dd_to_warehouse_id" class="form-control" required="true">
              <option value="">Select WareHouse</option>
              <?php 
                if(isset($_POST['dd_to_warehouse_id']))
                {
                  if($selected_warehouse == '0')
                  {
                    echo("selected");
                  }
                }
                foreach($WareHouse_Record as $WHR)
                {  
                  if($selected_to!='0')
                  {
                    $selected=($DB_to[0]['warehouse_id'] == $WHR['id'])?"selected" : " ";
                  }
                  echo '<option value="'.$WHR['id'].'" '.$selected.'>'.$WHR['warehouse_name'].'</option>';
                }
                ?>
            </select>
          </fieldset>
        </div>
      </div>
    </div>
  </section>
    <section class="card card-blue-fill">
      <header class="card-header"> Products / Barcode </header>
      <div class="card-block">
        <div class="row">
          <div id="product_data">
            <div class="col-lg-12">
              <fieldset class="form-group">
                <div class="input-group">
                  <div class="input-group-addon"> <span class="glyphicon glyphicon-barcode"></span> </div>
                 <!--<input type="text" list="products" name="order_product" id="order_product" class="form-control" placeholder="Please add products to order list" autocomplete="off" data-selection-required="required" oninput="order_product(this.value);" onkeypress="product_details(event); return onlyAlphaNumeric(event)">
                   <datalist id="products">
                   </datalist>-->
                   <select id="order_product" name="order_product" class="form-control select2 required" onChange="order_product(this.value);">
                     <option value="">Select Product</option>
                     <?php /*foreach ($product_data as $key => $products) { ?>
                         <option value="<?php echo $products['product_name']; ?>"><?php echo $products['product_name']; ?></option>
                      <?php }*/ ?>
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
                    <th><span class="glyphicon glyphicon-trash"></span> </th>
                  </tr>
                </thead>
                <tbody id="data">
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-10">
            <br/>
          </div>
          <div class="col-lg-2">
            <br/>
            <input type="button" id="submit" value="Transfer Now" class="btn btn-success btn-block">
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
function first(id)
{
  var from_warehouse_id=id;
  $("#dd_to_warehouse_id option").show(); 
  $("#dd_to_warehouse_id option[value=" + from_warehouse_id + "]").hide();

  $("#data").empty();

  j=0;

    prd_item_id_ary=[];
    wrhus_from_id=0;
    wrhus_to_id=0;
    var html1='<option>Select Product</option>';
    $.ajax(
    {
      type: "POST",
      url: '<?php echo base_url();?>Warehousestock_cntrl/Search_By_Name_and_Barcode_Cntrl',
      data:{from_warehouse_id:from_warehouse_id},
      success: function(data)
      {
        var result=$.parseJSON(data);

        $( result ).each(function(k,v ) 
        {
          html1 +='<option value="'+v['product_info']+'">'+v['product_info']+'</option>';
        });
        $('#order_product').html(html1);

      }
    });


}

var j=0;
var prd_item_id_ary=[];

var wrhus_from_id=0;
var wrhus_to_id=0;
function order_product(id)
{
    var html ='';
    
    var html1='<option>Select Product</option>';
    var from_warehouse_id=$("#dd_from_warehouse_id").val();
    var to_warehouse_id=$("#dd_to_warehouse_id").val();
    $.ajax(
    {
      type: "POST",
      url: '<?php echo base_url();?>Warehousestock_cntrl/Search_By_Name_and_Barcode_Cntrl',
      data:{from_warehouse_id:from_warehouse_id},
      success: function(data)
      {
        var result=$.parseJSON(data);

        $( result ).each(function(k,v ) 
        {
          html1 +='<option value="'+v['product_info']+'">'+v['product_info']+'</option>';
        });
        $('#order_product').html(html1);

      }
    });
    var product_id_array=[];
    var input=id;
    var fields = input.split('[');
    var product_name = fields[0];
    var street = fields[1];
    var fi = street.split(']');
    var product_barcode = fi[0];

    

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
        url: '<?php echo base_url();?>Warehousestock_cntrl/product_list',
        data:
        {
          product_name:product_name,
          product_barcode:product_barcode,
          from_warehouse_id:from_warehouse_id,
        },
        
        success: function(data)
        {
          result=$.parseJSON(data);

          $.each(result,function(k,v)
          {
            var prd_name=v['product_name']

            if($.trim(product_name)==$.trim(prd_name))
            {
              if(prd_item_id_ary.indexOf(v['product_barcode']) === -1 )
              {
                wrhus_from_id=from_warehouse_id;
                wrhus_to_id=to_warehouse_id;
                prd_item_id_ary.push(v['product_barcode']);

                j++; 
                var product_main_id=v['product_item_id'];
                
                html+='<tr id="product_item_'+product_main_id+'">';
                html+='<td class="order_id">'+j+'</td>';
                html+='<td class="product_name">'+v['product_name'];+'</td>';
                html+='<td class="product_name">'+v['product_barcode'];+'</td>';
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
          $("#order_product").html(html1); 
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
  wrhus_to_id=$("#dd_to_warehouse_id").val();

  var cnt=-1;
  var row_cnt=0;
  $("#product_table_order tbody tr").each(function(rowIndex) 
  { 
    cnt++;
    row_cnt++;
  });
 

  if(wrhus_from_id==wrhus_to_id)
  {
    swal(
        {
          title: "Select proper warehouse!",
          text: "Duplicate warehouse selected!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });
  }
  else if(row_cnt==0 || row_cnt=="")
  {
    swal(
        {
          title: "Data is improper!",
          text: "improper data found!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });
  }
  else if(wrhus_to_id==0 || wrhus_to_id=="")
  {
    swal(
        {
          title: "Data is improper!",
          text: "improper data found!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });
  }
  else if(prd_item_id_ary=="" && cnt!=prd_item_id_ary.length)
  {
    swal(
        {
          title: "Data is improper!",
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
      url: '<?php echo base_url();?>Warehousestock_cntrl/stock_transfer_update_cntrl',
      data:
      {
        wrhus_from_id:wrhus_from_id,
        wrhus_to_id:wrhus_to_id,
        prd_item_id_ary:prd_item_id_ary
      },
      success: function(data)
      {
        swal(
        {
          title: "Stocks transfer successfully!",
          type: "success",
          showConfirmButton: false,
          timer: 1500
        },
        function(isConfirm)
        {
          location.reload();
        });
      }
    });
  }
});
</script>
