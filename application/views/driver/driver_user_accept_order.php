<?php 
  if(!isset($main_order[0]['id']))
    redirect(site_url('driver_user/orderonroute'));
?>
<style>
  #Overlay{position:absolute;height:100%;width:100%;}
  #Overlay{background:black;opacity:.7;z-index:999;display:none;}
  #loader {
  position: absolute;
  left: 50%;
  top: 50%;
  z-index: 1;
  width: 150px;
  height: 150px;
  margin-left:0%;
  border: 4px solid #f3f3f3;
  border-radius: 50%;
  border-top: 4px solid #000;
  width: 60px;
  height: 60px;
  -webkit-animation: spin 2s linear infinite;
  animation: spin 2s linear infinite;
}

@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Add animation to "page content" */
.animate-bottom {
  position: relative;
  -webkit-animation-name: animatebottom;
  -webkit-animation-duration: 1s;
  animation-name: animatebottom;
  animation-duration: 1s
}

@-webkit-keyframes animatebottom {
  from { bottom:-100px; opacity:0 } 
  to { bottom:0px; opacity:1 }
}

@keyframes animatebottom { 
  from{ bottom:-100px; opacity:0 } 
  to{ bottom:0; opacity:1 }
}
.sign_pad_border
{
  width:443px;
  border:#ccc 1px solid;
}
</style>
<div id="Overlay"><div id="loader"></div>
</div>
<div class="page-content">
  <header class="page-content-header"><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>Accept Order #<?php echo $main_order[0]['id']; ?></h4>
          <span class="label label-primary"><?php echo $main_order[0]['order_status']; ?></span> </div>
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
        </div>  
       </div>
       </header>
      <div class="card-block">
          
        <div class="row">
          <div class="col-lg-12">
            <div class="form-group alert alert-info alert-border-left "> <strong>Hospital:</strong>
              <?php foreach ($hospital_id as $key => $hospital) { ?>
              <?php if($main_order[0]['hospital_id']==$hospital['id']){ echo  $hospital['hospital_name']." (".$hospital['sort_name'].")";} ?>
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
            <div class="form-group alert alert-info alert-border-left "> <strong>MRN:</strong> <?php echo $main_order[0]['p_contactno'] ?> </div>
          </div>
        </div>
        <div class="row">
          
          <div class="col-lg-6">
            <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Order By:</strong> <br />
               <?php echo $main_order[0]['order_person_name'] ?> 
            </div>
          </div>
          <?php if($main_order[0]['order_deliver_datetime'] != ""){  ?>
          <div class="col-lg-6">
            <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Rent Start Date:</strong> <br />
              <?php echo $main_order[0]['order_deliver_datetime'] ?> </div>
          </div>
          <?php } ?>
          <?php if($main_order[0]['order_pickup_datetime'] != ""){  ?>
          <div class="col-lg-6">
            <div class="form-group alert alert-aquamarine alert-border-left "> <strong>Rent Completed Date:</strong> <br />
              <?php echo $main_order[0]['order_pickup_datetime'] ?> </div>
          </div>
          <?php } ?>
          <?php if($main_order[0]['pickup_driver_id'] != "0"){  ?>
          <div class="col-lg-6">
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
              <fieldset class="form-group">
                <div class="input-group">
                  <div class="input-group-addon"> <span class="glyphicon glyphicon-barcode"></span> </div>
                  <select id="order_product" name="order_product" class="form-control select2 required" onChange="order_product(this.value);">
                     <option value="">Select Barcode</option>
                     <?php foreach ($driver_product_data as $key => $products) { ?>
                         <option value="<?php echo $products['product_barcode']; ?>"><?php echo $products['product_barcode']; ?></option>
                      <?php } ?>
                  </select>
                </div>
              </fieldset>
            </div>
          <div class="col-lg-12 table-responsive">
          <table id="product_table_order" class="table table-bordered table-hover">
            <thead>
               <tr>
                <th width="05%">#</th>
                <th width="45%">Product Name</th>
                <th width="10%" style="display: none;">Quantity </th>
                <th width="30%">Barcode</th>
                <th width="10%">Added / Total</th>
              </tr>
            </thead>
            <tbody id="data">
              <?php 
              $key=0;
              $prd_ids_ary=array();
              foreach ($order_item_unique as $order_item_row) 
              {
                $qty=0;

                $prd_ids_ary[$key]=$order_item_row['product_id'];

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
              <textarea rows="4" class="form-control" name="remarks" id="remarks" placeholder="Remarks" style="display:none;"><?php echo $main_order[0]['remarks']; ?></textarea>
            </div>
          </div>
        </div>
        <div class="col-lg-10"> &nbsp; </div>
        <div class="col-lg-2">
        <input type="button" id="submit" value="Delivered" class="btn btn-success btn-block">
        </div>
        </div>
      </div>
    </section>

    <div id="sign_div">
    <section class="card card-blue-fill" >
      <header class="card-header"> Signature </header>
        <div class="card-block">
          <!--Start Agreement Process--->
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
                    <div class="col-lg-6">
                      <div id="signArea1" >
                        <div class="sig sigWrapper">
                          
                        <div class="typed"></div>
                        <div class="sign_pad_border">

                          <canvas id="sign-pad1" class="sign-pad " width="440"></canvas>
                          <input type="hidden" name="img_data1" id="img_data1">
                       </div>
                          <button class="btn btn-warning btn-block" id="resetCanvas1" style="margin:5px;">Reset Sign</button>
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
                        <div class="sig sigWrapper">
                          <div class="typed"></div>
                          <div class="sign_pad_border">

                          <canvas id="sign-pad" class="sign-pad " width="440"></canvas>
                          <input type="hidden" name="img_data" id="img_data">
              </div>
                          <button class="btn btn-warning btn-block" id="resetCanvas" style="margin:5px;">Reset Sign</button>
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
          <!--End Agreement Process--->
        </div>
      </section>
    </div>
    </div>
  </div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script>
 
var order_delivery_date='<?php echo $main_order[0]['order_requested_datetime']; ?>'.split(" ");
var order_ddate = moment(order_delivery_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");
var order_format_date=order_ddate+" "+ order_delivery_date[1]+" "+order_delivery_date[2];
  
$("#order_requested_datetime").val(order_format_date);

var j=<?php echo $key; ?>;

var json_Brcd_final=[];
var json_Brcd=[];

var array =[];

function order_product(id)
{
  var html='<option value="">Select Barcode</option>';
  <?php foreach ($driver_product_data as $key => $products) { ?>
    html+='<option value="<?php echo $products['product_barcode']; ?>"><?php echo $products['product_barcode']; ?></option>';
  <?php } ?>
  var product_id=id;
  var hospital_id=$("#hospital_id").val();

     $.ajax({
      type: "POST",
      url: "<?php echo base_url();?>Driver_cntrl/get_Available_Product_Cntrl", 
      data: 
      {
        product_id:product_id,
      },
      success:function(data)
      {
        
        json_decode=$.parseJSON(data);
        
        if(json_decode[0].product_item_status=='Available')
        {
          
          var product_id=id;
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
                    prd_brcd_old =$(this).find('td:eq(3)').html()+'<span class="label label-success" style="margin-right: 5px;" >'+js_data[i]['product_barcode']+'</span">';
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
                    }
                    else
                    {
                      swal(
                      {
                        title: "Item Already Added...!",
                        text: "Item already added !!",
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
          $("#order_product").html(html);
        }
      },
      error:function(data)
      {
        
      }
    });
}
    

var json_pii_final=[];
var json_pii=[];

var json_pii_final_chk=[];
var json_pii_chk=[];

$("#sign_div").hide();
$("#submit").show();

$("#submit").click(function()
{
  if(json_Brcd_final.length < 1 || json_Brcd_final == undefined)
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
    var obj_pii_chk = {};
    var Val_Check_chk=[];
    var js_main_data_chk = <?php echo json_encode($order_item_unique); ?>;

    for (var i1_chk = 0; i1_chk < js_main_data_chk.length; i1_chk++) 
    {
      var stringify_chk = JSON.parse(json_Brcd_final);
      
      for (var i2_chk = 0; i2_chk < stringify_chk.length; i2_chk++) 
      {
        obj_pii_chk[i2_chk] = {};

        if(stringify_chk[i2_chk]['product_id']==js_main_data_chk[i1_chk]['product_id'] && js_main_data_chk[i1_chk]['order_qty']==stringify_chk[i2_chk]['get_qty'])
        {
          Val_Check_chk.push(stringify_chk[i2_chk]['product_id']);
          
          obj_pii_chk[i2_chk].order_id=stringify_chk[i2_chk]['order_id'];
          obj_pii_chk[i2_chk].product_id=stringify_chk[i2_chk]['product_id'];
          obj_pii_chk[i2_chk].Product_item_id=stringify_chk[i2_chk]['Product_item_id'];

          json_pii_chk.push(obj_pii_chk[i2_chk]);   
        }
        else if(stringify_chk[i2_chk]['product_id']==js_main_data_chk[i1_chk]['product_id'] && js_main_data_chk[i1_chk]['order_qty']>=stringify_chk[i2_chk]['get_qty'])
        {
          obj_pii_chk[i2_chk].order_id=stringify_chk[i2_chk]['order_id'];
          obj_pii_chk[i2_chk].product_id=stringify_chk[i2_chk]['product_id'];
          obj_pii_chk[i2_chk].Product_item_id=stringify_chk[i2_chk]['Product_item_id'];

          json_pii_chk.push(obj_pii_chk[i2_chk]);   
        }
      } 
    }

    json_pii_final_chk=JSON.stringify(json_pii_chk);

    if(Val_Check_chk.length!=js_main_data_chk.length)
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
    else if(json_pii_final_chk=="")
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
      $("#sign_div").hide();
      $("#submit").show();

      swal(
      {
        title: "Are you sure?",
        text: "Want to create agreement!!",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-success",
        confirmButtonText: "Yes",
        cancelButtonText: "No",
        closeOnConfirm: true,
        closeOnCancel: true
      },
      function(isConfirm) 
      {
        if (isConfirm) 
        {
          $("#sign_div").show();
          $("#submit").hide();
        }
        else
        {
          $("#sign_div").hide();
          $("#submit").show();
        }
      });
    }
  }
});
</script>
<script type="text/javascript">

$("#Save").click(function(e)
{ 
  var stat_rec=0;

  var hospital_id='<?php print_r($main_order[0]['hospital_id']); ?>';
  var warehouse_id='<?php print_r($order_item_unique[0]['warehouse_id']); ?>';
  var ward_id='<?php print_r($main_order[0]['ward_id']); ?>' 
  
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
        async:false,
        type: "POST",
        url: "<?php echo base_url();?>Driver_cntrl/Update_Product_Item_Id_Cntrl", 
        data: 
        {
          ajx_order_id:ajx_order_id,ajx_product_id:ajx_product_id,json_ajx_final:json_ajx_final,hospital_id:hospital_id,warehouse_id:warehouse_id,
        },
        success:function(data)
        {
          stat_rec=1;
        },
        error:function(data)
        {
          stat_rec=0;
        }
      });
    }
  }
  
  if(stat_rec==1)
  {
    //---Start---driver agreement---------------------------------------------------------
    var order_id,person_taking_delivery_name,person_taking_delivery_contact_number;
    var img_data1='';
    var img_data='';

    order_id="<?php echo $main_order[0]['id']; ?>";
    person_taking_delivery_name=$("#person_taking_delivery_name").val();
    person_taking_delivery_contact_number=$("#person_taking_delivery_contact_number").val();

    //---Start----check for blank canvas----------------
    var mycan=document.getElementById('sign-pad');
    var mycan1=document.getElementById('sign-pad1');

    //---End----check for blank canvas------------------
    if(mycan.toDataURL().length == "1742")
    {
      swal(
      {
        title: "Receiver Signature.",
        text: "Invalid Receiver Signature.",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      });
    }
    if(mycan1.toDataURL().length == "1742")
    {
      swal(
      {
        title: "Representative Signature.",
        text: "Invalid Representative Signature.",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      });
    }
    else if(person_taking_delivery_name=="")
    {
      swal(
      {
        title: "Receiver Name.",
        text: "Insert Receiver Name.",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      });
    }
    else if(person_taking_delivery_contact_number=="")
    {
      swal(
      {
        title: "Receiver Contact Number.",
        text: "Insert Receiver Contact Number.",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      });
    }
    else
    {

      html2canvas([document.getElementById('sign-pad')], 
      {
        onrendered: function (canvas) 
        {
          var canvas_img_data = canvas.toDataURL('image/png');

          img_data = canvas_img_data.replace(/^data:image\/(png|jpg);base64,/, "");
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
      $('#Overlay').show();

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
             
           // alert(data);
           //console.log(data);
             window.location.href = "<?php echo base_url();?>driver_user/completedelivery";
             window.open(data, '_blank');  
      
            
          },
          error:function(data)
          {
          }
        });
      }, 500);
    }
    //---End---driver agreement---------------------------------------------------------
  }
});
$(document).ready(function() 
{
  $('#signArea').signaturePad({drawOnly:true, drawBezierCurves:true, lineWidth: 0});
  $('#signArea1').signaturePad({drawOnly:true, drawBezierCurves:true, lineWidth: 0});
});
$("#resetCanvas").click(function()
{
  var api = $('#signArea').signaturePad({displayOnly:true})
  api.clearCanvas();
});
$("#resetCanvas1").click(function()
{
  var api = $('#signArea1').signaturePad({displayOnly:true})
  api.clearCanvas();
});
</script>
</body>
</html>