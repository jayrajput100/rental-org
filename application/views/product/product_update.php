<?php
$json_value     = $products_single_data[0]['scalable_value_json'];
$myarray        = json_decode($json_value, true);

?>
<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-6">
        <h4>Update Product</h4>
        <span class="label label-primary"><?php echo $products_single_data[0]['product_name']; ?>
        </span>
        <?php if ($products_single_data[0]['status'] == 1) {?>
          <span class="label label-success">Active</span>
          <?php } else { ?>
         <span class="label label-danger">Inactive</span>
          <?php } ?>
      </div>
      <div class="tbl-cell col-lg-6">
        <div class="right">
          <form method="post" action="<?php echo base_url(); ?>product/view" target="_self" style="display: inline-block;">
            <input type="hidden" name="product_id" id="product_id" value="<?php echo $products_single_data[0]['id']; ?>">
            <input type="hidden" name="category" id="category" value="<?php echo $products_single_data[0]['category_id']; ?>">
            <input type="hidden" name="all_parent_id" id="all_parent_id" value="2">
            <input type="hidden" name="all_menu_id" id="all_menu_id" value="3">
            <button type="submit" class="header-button btn btn-inline btn-secondary" ><span class="glyphicon glyphicon-eye-open"></span> View Product</button>
          </form>
          <a href="<?php echo base_url() . "product/index"; ?>" class="btn btn-primary right"><i class="glyphicon glyphicon-list"></i> List All Products</a>
        </div>
      </div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill ">
    <header class="card-header"  id="headingOne">Product Details</header>
    <div  class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
      <!--Scalable value-->
      <input type="hidden" name="scalable_id" id="scalable_id" value="<?php echo $products_single_data[0]['is_scalable']; ?>">
      <!--product Item Xero Response -->

      <!--statusvalue-->
      <input type="hidden" name="status_id" id="status_id" value="<?php echo $products_single_data[0]['status']; ?>">


      <div class="row alert alert-info alert-border-left">
        <div class="col-lg-2">
          <fieldset class="form-group required">
            <label class="form-label" >Primary Category</label>
            <select id="category_id" name="category_id" class="select2 form-control" onChange="secondarydetails(this.value)" >
              <option value="">Primary Category</option>
              <?php foreach ($product_data1 as $primary) {?>
              <option <?php if ($products_single_data[0]['category_id'] == $primary['cat_id']) {echo "Selected";} else {echo "";}?> value="<?php echo $primary['cat_id']; ?>"> <?php echo $primary['cat_name']; ?> </option>
              <?php } ?>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-2" >
          <fieldset class="form-group required">
            <label class="form-label" >Secondary Category</label>
            <select id="subcategory_id" name="subcategory_id" class="select2 form-control" >
              <option value="">Secondary Category</option>
              <?php foreach ($secondary_data as $secondary) {?>
              <option <?php if ($products_single_data[0]['subcategory_id'] == $secondary['scat_id']) {echo "Selected";} else {echo "";}?> value="<?php echo $secondary['scat_id']; ?>"> <?php echo $secondary['scat_name']; ?> </option>
              <?php }?>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-4">
          <fieldset class="form-group required">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name" id="product_name" class="form-control"  placeholder="Product Name" value="<?php echo $products_single_data[0]['product_name']; ?>" onkeypress="return onlyAlphaNumeric(event)">
          </fieldset>
        </div>
      <div class="col-lg-2" >
              <fieldset class="form-group required">
                <label class="form-label" >Unit Price</label>
                <div class="input-group">
                  <div class="input-group-addon">$</div>
                  <input type="text" class="form-control" name="rent_cost"  id="rent_cost" placeholder="Amount" onkeypress="return validateFloatKeyPress(this,event);" value="<?php echo $products_single_data[0]['rent_cost'] ?>" maxlength="7">
                </div>
              </fieldset>
            </div>


        <div class="col-lg-2">
          <fieldset class="form-group">
            <label class="form-label" >Is Scalable?</label>
            <div class="checkbox-toggle -large">
              <?php if ($products_single_data[0]['is_scalable'] == 1) {?>
              <input type="checkbox" class="is_scalable" id="chkScalable" checked />
              <label for="chkScalable"></label>
              <?php } else {?>
              <input type="checkbox" class="is_scalable" id="chkScalable" />
              <label for="chkScalable"></label>
              <?php }?>
            </div>
          </fieldset>
        </div>
      </div>
        <?php if ($products_single_data[0]['is_scalable'] == 1) {
    ?>
        <div id="dvScalable" class="row alert alert-info alert-border-left" >
          <?php foreach ($product_data2 as $key => $scalable) {
          
            ?>

          <div class="col-lg-2">
            <fieldset class="form-group">
              <label class="form-label"><?php echo $scalable['scalable_name']; ?> :</label>
              <input type="text" class="form-control" name="<?php echo $scalable['id']; ?>" id="<?php echo $scalable['id']; ?>" placeholder="<?php echo $scalable['scalable_name']; ?> " value="<?php if (!isset($myarray[$scalable['id']]) == "") { echo $myarray[$scalable['id']];} else { echo "0"; } ?>" onkeypress="return onlyNumbers(event)">     </fieldset>
          </div>
          <?php } ?>
        </div>
        <?php
        } else { ?>

        <div id="dvScalable" style="display:none;" class="row alert alert-info alert-border-left">
          <?php foreach ($product_data2 as $key => $scalable) {?>
          <div class="col-lg-2">
            <fieldset class="form-group">
              <label class="form-label"><?php echo $scalable['scalable_name']; ?> :</label>
              <input type="text" class="form-control" name="<?php echo $scalable['scalable_name']; ?>" id="<?php echo $scalable['id']; ?>" placeholder="<?php echo $scalable['id']; ?> " value="<?php if (!isset($myarray[$scalable['id']]) == "") { echo $myarray[$scalable['id']];} else { echo "0"; } ?>" onkeypress="return onlyNumbers(event)">
            </fieldset>
          </div>
          <?php } ?>
        </div>
        <?php } ?>

  <!--Start Product OnRent and Faulty Items-->
   <table id="product_list_view" class="table table-striped table-bordered display nowrap" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th>Barcode / Serial</th>
              <th>Company INC</th>
              <th>Warehouse</th>
              <th>Product Status</th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th>Hospital Name</th>
              <th>Action</th>
              
            </tr>
          </thead>
            <thead class="filters">
              <tr>
                 <th></th>
                 <th></th>
                 <th></th>
                 <th></th>
                 <th style="display: none;"></th>
                 <th style="display: none;"></th>
                 <th style="display: none;"></th> 
                 <th></th>
                 <th></th>
              </tr>  
          <tbody>
            <tr>
              <td colspan="10" class="dataTables_empty">loading data from server</td>
            </tr>
          </tbody>
        </table>
  

  <!-- Add textboxes container  -->
      <div id="TextBoxContainer" > </div>
      <div class="row">
        <div class="col-lg-12">
          <fieldset class="form-group">
            <button type="button" id="btnAdd" class="btn btn-inline btn-secondary btn-sm ladda-button" ><span class="glyphicon glyphicon-plus-sign"></span> Add more</button>
          </fieldset>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12 form-group">
<textarea rows="2" class="form-control" name="remarks" id="remarks" placeholder="Remarks"><?php echo $products_single_data[0]['remarks']; ?></textarea>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-10">
          <div class="checkbox-toggle -large">
            <?php if ($products_single_data[0]['status'] == 1) {?>
            <input type="checkbox" id="status_value" checked>
            <label for="status_value">Status</label>
            <?php } else if ($products_single_data[0]['status'] == 0) {?>
            <input type="checkbox"  id="status_value">
            <label for="status_value">Status</label>
            <?php }?>
          </div>
        </div>
        <div class="col-lg-2">
          <button type="button" name="update" class="btn btn-success btn-block" id="update">Update</button>
        </div>
      </div>
    </div>
  </section>
</div>
<!--.container-fluid-->
<!--.page-content-->
<script src="<?php echo base_url(); ?>asset/js/lib/jquery/jquery.min.js"></script>
<script type="text/javascript">
$(function ()
{
  $("#chkScalable").click(function ()
  {
    if ($(this).is(":checked"))
    {
      $("#dvScalable").show();
    }
    else
    {
      $("#dvScalable").hide();
    }
  });
});
$(function ()
{
  $("#chkScalable").on("click", function ()
  {
    if($(this).prop("checked") == true)
    {
      $("#scalable_id").val(1);
    }
    else
    {
      $("#scalable_id").val(0);
    }
  });

  $("#status_value").on("click", function ()
  {
    if($(this).prop("checked") == true)
    {
      $("#status_id").val(1);
    }
    else
    {
      $("#status_id").val(0);
    }
  });

  $("#update").click(function()
  {
    var product_id="<?php echo $products_single_data[0]['id']; ?>";
    var record_id = $("input[name*='record_id']");
    
    $.each(record_id, function(i, record_id)
    {
      record_id=$(record_id).val();
      
    });
   
    //multiple insert start
    var record_id_new = $("input[name*='record_id']").length;
    var record_id_array = $("input[name*='record_id']");
    var record_id_array_final=[];

    for(i=0;i<record_id_new;i++)
    {
      record_id_array_final.push(record_id_array.eq(i).val());
    }
    //---------------------------------------------------------------------------------

    var product_barcode = $("input[name*='product_barcode']");
    $.each(product_barcode, function(i, product_barcode)
    {
      product_barcode=$(product_barcode).val();
    });
   
 
    //multiple insert start
    var product_barcode1 = $("input[name*='product_barcode']").length;
    
    var barcode_array1 = $("input[name*='product_barcode']");
    
    var product_barcode11=[];

    for(i=0;i<product_barcode1;i++)
    {
        product_barcode11.push(barcode_array1.eq(i).val());
         
    }

    var product_inc = $("input[name*='product_inc']");
    $.each(product_inc, function(i, product_inc)
    {
      product_inc=$(product_inc).val();
    });

    var product_inc1 = $("input[name*='product_inc']").length;
    var inc_array1 = $("input[name*='product_inc']");
    var product_inc11=[];

    for(i=0;i<product_inc1;i++)
    {
        product_inc11.push(inc_array1.eq(i).val());
    }

    var warehouse_id = $("select[name*='warehouse_id']");
    $.each(warehouse_id, function(i, warehouse_id)
    {
      warehouse_id=$(warehouse_id).val();
    });

    var warehouse_id1 = $("select[name*='warehouse_id']").length;
    var warehouse_array1 = $("select[name*='warehouse_id']");
    var warehouse_id11=[];

    for(i=0;i<warehouse_id1;i++)
    {
        warehouse_id11.push(warehouse_array1.eq(i).val());
    }
    var Prd_with_onrent=<?php echo json_encode($products_onrnt); ?>;
    //---Start---Check For Updation Already Exists Record OnRent or other-----------------------------------
    


    var Prd_Old_Arry= <?php echo json_encode($products_item); ?>;
    
    //---Start---Check For Updation Already Exists Record -----------------------------------
    var Updt_prd_item_id=[];
    var Updt_prd_item_ibrcd=[];
    var Updt_prd_item_inc=[];
    var Updt_prd_item_warehouse=[];
     
    if(!Prd_with_onrent=="")
    {

      for (var i=0;i<Prd_with_onrent.length; i++)
    {
      for (var j=0;j<record_id_array_final.length; j++)
      {
        if(Prd_with_onrent[i]['id']==record_id_array_final[j])
        {
          Updt_prd_item_id.push(record_id_array_final[j])
          Updt_prd_item_ibrcd.push(product_barcode11[j])
          Updt_prd_item_inc.push(product_inc11[j])
          Updt_prd_item_warehouse.push(warehouse_id11[j])
        }
      }
    }

   
    //---End---Check For Updation Already Exists Record ----------------------------------------

    //---Start---Check For New Insertion Arrar--------------------------------------------------
    for (var i = Prd_with_onrent.length - 1; i >= 0; i--)
    {
      for (var j=0;j<record_id_array_final.length; j++)
      {
        if(Prd_with_onrent[i]['id']==record_id_array_final[j])
        {
          record_id_array_final.splice(j, 1);
          product_barcode11.splice(j, 1);
          product_inc11.splice(j, 1);
          warehouse_id11.splice(j, 1);
        }
      }
    }
      
    }


    for (var i=0;i<Prd_Old_Arry.length; i++)
    {
      for (var j=0;j<record_id_array_final.length; j++)
      {
        if(Prd_Old_Arry[i]['id']==record_id_array_final[j])
        {
          Updt_prd_item_id.push(record_id_array_final[j])
          Updt_prd_item_ibrcd.push(product_barcode11[j])
          Updt_prd_item_inc.push(product_inc11[j])
          Updt_prd_item_warehouse.push(warehouse_id11[j])
        }
      }
    }

   
    //---End---Check For Updation Already Exists Record ----------------------------------------

    //---Start---Check For New Insertion Arrar--------------------------------------------------
    for (var i = Prd_Old_Arry.length - 1; i >= 0; i--)
    {
      for (var j=0;j<record_id_array_final.length; j++)
      {
        if(Prd_Old_Arry[i]['id']==record_id_array_final[j])
        {
          record_id_array_final.splice(j, 1);
          product_barcode11.splice(j, 1);
          product_inc11.splice(j, 1);
          warehouse_id11.splice(j, 1);
        }
      }
    }
   
    //---End---Check For New Insertion Arrar--------------------------------------------------------------------
    //Duplicate entry time red colour start
    var duplicate=[];

    for(var p=0;p<product_barcode.length;p++)
    {
      var p_barcode1   = $(product_barcode[p]).val();

      var p_warehouse1 = $(warehouse_id[p]).val();
      
      <?php foreach ($select_product_item as $key => $products_item) {?>

      var products_barcode="<?php echo $products_item['product_barcode']; ?>";

      if(p_barcode1.toUpperCase()==products_barcode.toUpperCase())
      {
        duplicate.push(p);
      }
      <?php } ?>

      if(!p_barcode1=="")
      {
        for(var q=p+1; q<product_barcode.length;q++)
        {
          var p_barcode2   = $(product_barcode[q]).val();
          var p_warehouse2 = $(warehouse_id[q]).val();

          if(p_barcode1.toUpperCase()==p_barcode2.toUpperCase())
          {
            if(!p==0)
            {
              duplicate.push(p);
              duplicate.push(q);
            }
                 else
                 {

                      duplicate.push(0);
                      duplicate.push(q);

                 }

                }

            }

          }

         }

        var unique = duplicate.filter(function(elem, index, self)
        {
           return index == self.indexOf(elem);
        });
        unique.sort();

        if(unique.length >0)
         {

          for(var k=0;k<product_barcode.length;k++)
          {

            if (unique.indexOf(k) != -1)
            {

              $('#product_item_'+ k).attr('class',  'row alert alert-danger alert-border-left');

            }
            else
            {

               $('#product_item_'+ k).attr('class',  'row alert alert-aquamarine alert-border-left');

            }

          }

         }
         else
         {
            for(var k=0;k<product_barcode.length;k++)
            {

              $('#product_item_'+ k).attr('class',  'row alert alert-aquamarine alert-border-left');

            }

         }

         //duplicate colour end

      var category_id    = $("#category_id").val();
      var subcategory_id = $("#subcategory_id").val();
      var product_name   = $("#product_name").val();
      var rent_cost      = $("#rent_cost").val();
      var remarks        = $("#remarks").val();
      var is_scalable_value=$("#scalable_id").val();

      var status_value=$("#status_id").val();
      var product_barcode1 = $("input[name*='product_barcode']").length;
      
      //Start Json value for scalable
      var scalable_value_json = [];
      data={};
      <?php foreach ($product_data2 as $scalable) {?>
        scalable_value    = $("#<?php echo $scalable['id']; ?>").val();
        data.scalable_<?php echo $scalable['id']; ?> = scalable_value;
      <?php }?>

      scalable_value_json.push(data);
      
      if(is_scalable_value==1)
      {
        var json_value = JSON.stringify(scalable_value_json);
      }
      else
      {
        var json_value ="";
      }
   
       if(category_id=="")
       {

            swal({
              title: "Please Enter Primary Category!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
            });

       }
       else if(subcategory_id=="")
       {

          swal({
              title: "Please Enter Secondary Category!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
          });

       }
       else if(product_name=="")
       {

          swal({
              title: "Please Enter Product Name!",
             type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
          });

       }
       else if(rent_cost=="")
       {

          swal({
              title: "Please Enter Monthly Rent Cost!",

              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
          });

       }

       else
       {
        
        for(var i=0;i<product_barcode1;i++)
        {
          var p_barcode   = $(product_barcode[i]).val();
        
          var p_income    = $(product_inc[i]).val();
          var p_warehouse = $(warehouse_id[i]).val();
        <?php foreach ($select_product_item as $key => $products_item) {?>
              
              var products_barcode="<?php echo $products_item['product_barcode']; ?>";
              
              if(p_barcode.toUpperCase()==products_barcode.toUpperCase())
              {

                   swal({
                   title: "Product barcode is already used, Please change!!",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                   });
                   return true;

              }

          <?php }?>

            if(p_barcode=="")
            {

                swal({
                title: "Enter Product Barcode!",
                type: "error",
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Ok",
                });
                return true;

            }
            else if(p_warehouse=="")
            {

                 swal({
                 title: "Please Enter Warehouse!",
                 type: "error",
                 confirmButtonClass: "btn-danger",
                 confirmButtonText: "Ok",
                 });
                 return true;

            }
            else
            {

             for(var j=i+1; j<product_barcode.length;j++)
             {

                 var pp_barcode   = $(product_barcode[j]).val();
                 var pp_income    = $(product_inc[j]).val();
                 var pp_warehouse = $(warehouse_id[j]).val();


               if(p_barcode.toUpperCase()==pp_barcode.toUpperCase())
               {
                   swal({
                   title: "Barcode is same!!",
                   type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
                   });
                   return true;
               }

             }

            }

          }

           var product_qty    = i;
           if(product_qty==0 && product_barcode==0)
           {

              swal({
                   title: "Please Add Product item!",
                    type: "error",
                   confirmButtonClass: "btn-danger",
                   confirmButtonText: "Ok"
              });
              return true;

           }
           else
           {
              $.ajax(
              {
                type: "POST",
                url: "<?php echo base_url(); ?>Product_cntrl/update_products",
                data:
                {
                  product_id:product_id,
                  category_id: category_id,
                  subcategory_id: subcategory_id,
                  product_name:product_name,
                  rent_cost:rent_cost,
                  is_scalable_value:is_scalable_value,
                  scalable_value_json:json_value,
                  remarks: remarks,
                  status_value:status_value,
                  product_qty:product_qty,

                  product_barcode:product_barcode11,
                  product_inc:product_inc11,
                  warehouse_id:warehouse_id11,

                  Updt_prd_item_id:Updt_prd_item_id,
                  Updt_prd_item_ibrcd:Updt_prd_item_ibrcd,
                  Updt_prd_item_inc:Updt_prd_item_inc,
                  Updt_prd_item_warehouse:Updt_prd_item_warehouse,

                  Delete_Record_id:Delete_Record_id
                },
                success:function(data)
                {
                  
                  if(data==1)
                  {
                    swal(
                    {
                      title: "Product name is already used, Please Change!!",
                      text: "",
                      type: "error",
                      confirmButtonClass: "btn-danger",
                      confirmButtonText: "Ok"
                    });
                  }
                  else
                  {
                    swal(
                    {
                      title: "Product updated successfully!!",
                      type: "success",
                      showConfirmButton: false,
                      timer: 1500
                    },

                        function(isConfirm)
                        {
                          window.location="<?php echo base_url(); ?>product/index";
                        });
                    }
                   },
                   error:function(data)
                   {
                   }

                });

           }

                //Ajax End

       }

    });

});

function secondarydetails(id)
{
  var cat_id=id;
  var html='';

  $.ajax(
  {
    type: "POST",
    url: '<?php echo base_url(); ?>Product_cntrl/secondary_list',
    data: "cat_id="+cat_id,

    success: function(data)
    {
      var result=$.parseJSON(data);
      html='<option value=>--Select Secondary category</option>'

      $( result ).each(function(k,v )
      {
        html +='<option value='+v['scat_id']+'>'+v['scat_name']+'</option>';
      });

      $('#subcategory_id').empty().append(html);
    },
  });
}
$("#btnAdd").bind("click", function ()
{
  num_rows++;
  var div = $("<div />");
  div.html(GetDynamicTextBox(""));

  $("#TextBoxContainer").append(div);

  $(".select2").each(function()
  {
    $(this).select2(
    {
      width: "80%",
      tags: true
    });
  });
});

var Delete_Record_id = [];
$("body").on("click", ".remove", function ()
{
  num_rows--;
  $(this).closest("div").remove();
   
  var product_barcode1 = $("input[name*='product_barcode']");
  var id=$(this).data('id');

  //---Start---its for remove record-----------------
  var rcd=$(this).data('record');
  Delete_Record_id.push(rcd);
  //---End---its for remove record-----------------

  for(var p=id;p<=product_barcode1.length;p++)
  {
    var r=p-1;
    $('#minus_'+p).attr('data-id', r);
    $('#minus_'+p).attr('id', 'minus_'+r);
    $('#product_item_'+p).attr('id', 'product_item_'+r);
  }
});

var product_barcode1 = $("input[name*='product_barcode']").length;
var num_rows=product_barcode1-1;

$(document).ready(function()
{
  function initializeSelect2(selectElementObj)
  {
    selectElementObj.select2(
    {
      width: "80%",
    });
  }
  $(".select2").each(function()
  {
    initializeSelect2($(this));
  });
});
function GetDynamicTextBox(value)
{

   return '<div class="row alert alert-aquamarine alert-border-left" id="product_item_'+num_rows+'">' +

            '<div class="col-lg-3" >' +

              '<input name = "product_barcode[]" id="product_barcode[]" type="text" class=" form-control product_barcode"  placeholder="Barcode / Serial" />' +

            '</div>'+

           '<div class="col-lg-3">'+

                '<input type="text" class="form-control product_inc" name="product_inc[]" id="product_inc[]"   placeholder="Company INC" >'+

           '</div>'+

          '<div class="col-lg-3">'+

                '<select id="warehouse_id[]" name="warehouse_id[]" class="select2 form-control">'+

                                   '<option value="">Warehouse</option>'+

      <?php foreach ($product_data3 as $warehouse) {?>

                    '<option value="<?php echo $warehouse['id']; ?>"><?php echo $warehouse['warehouse_name']; ?></option>'+

      <?php } ?>

                '</select>'+

            '</div>'+

                  '<button type="button" id="minus_'+num_rows+'" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="'+num_rows+'"><span class="glyphicon glyphicon-minus-sign"></span> Remove</button>' +

            '</div>'


}
function fetch_tax_rate(tax_value)
{
  var str = tax_value.split(",");

  $.ajax(
  {
    type: "POST",
    url: '<?php echo base_url(); ?>Product_cntrl/tax_rate',
    data: "key1="+str[1],

    success:function(data)
    {
      result=$.parseJSON(data);
      var html='';
      html+="<option value='none'>None</option>";

      $.each(result,function(k,v)
      {
        html+="<option value="+v['tax_type']+">"+v['tax_rate_name']+"</option>";
      });

      $('#purchases_taxrate').empty().append(html);
      $('#purchases_taxrate').val(str[0]).trigger('change');
    },
    error:function(data)
    {
    }
  });
}
function fetch_sale_tax_rate(tax_value)
{
  var str = tax_value.split(",");

  $.ajax(
  {
    type: "POST",
    url: '<?php echo base_url(); ?>Product_cntrl/tax_rate',
    data: "key1="+str[1],

    success:function(data)
    {
      result=$.parseJSON(data);
      var html='';
      html+="<option value='none'>None</option>";

      $.each(result,function(k,v)
      {
        html+="<option value="+v['tax_type']+">"+v['tax_rate_name']+"</option>";
      });

      $('#sale_tax_rate').empty().append(html);
      $('#sale_tax_rate').val(str[0]).trigger('change');
    },
    error:function(data)
    {
    }
  });
}


var oTable;
var tableTools;
var my_id='<?php echo $products_single_data[0]['id']; ?>';
$(document).ready(function () 
{
  oTable =   $('#product_list_view').dataTable(
  {
    "sDom": 'lfrtipT',
    "aaSorting": [[3, "ASC"]],
    "aLengthMenu":[[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
    'bProcessing': true, 
    'bServerSide': true,
    'sPaginationType':'full_numbers',
    'responsive': true,
    "scrollX": true,
    "bFilter": true,
    "bSortCellsTop": true,
    "iDisplayLength": 15,
    
    "oLanguage": 
    {
      "sProcessing": "<img src='<?= base_url() ?>asset/img/loaderIcon.gif'>",
      "deferLoading": 57,
    },
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_product_detail_view_admin'; ?>',

    'fnServerParams': function ( aoData ) 
    {
      aoData.push(
      {
        "name": "my_id",
        "value": my_id
      });
    },

    'fnServerData': function (sSource, aoData, fnCallback) 
    {
      $.ajax(
      {
        'dataType': 'json',
        'type': 'POST',
        'url': sSource,
        'data': aoData,
        'success': fnCallback});
      },
      "aoColumns":[
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": product_status},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": product_hospital_name},
                  {"mRender": product_view_action,"bSearchable": false},
                 
                  ],
    })
  .dtFilter(
  [
      {column_number: 0, filter_default_label: "Barcode / Serial", filter_type: "text", data: []},
      {column_number: 1, filter_default_label: "Company INC", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Warehouse", filter_type: "text", data: []},
      {column_number: 3, filter_default_label: "Product Status", filter_type: "text", data: []},
      {column_number: 7, filter_default_label: "Hospital Name", filter_type: "text", data: []}

  ], "header")
});
</script>
<?php $this->load->view('layout/admin_js.php');?>
</body>
</html>
