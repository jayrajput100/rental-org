<?php
$json_value = $products_single_data[0]['scalable_value_json'];
$myarray    = json_decode($json_value, true);
?>

<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-6">
        <h4>Add more Items </h4>
        <span class="label label-primary"><?php echo $products_single_data[0]['product_name']; ?></span>
          <?php if ($products_single_data[0]['status'] == 1) {?>
            <span class="label label-success">Active</span>
            <?php } else {?>
           <span class="label label-danger">Inactive</span>
            <?php }?>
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
  <section class="card card-blue-fill">
    <header class="card-header" role="tab" id="headingOne">
      Product Details
    </header>
    <div  class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
      <div class="row">
       <div class="col-lg-12">
          <div class="form-group alert alert-info alert-border-left "> <strong>Product Name:</strong>
            <?php echo $products_single_data[0]['product_name']; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="alert alert-info alert-border-left form-group "> <strong>Primary Category: </strong>
            <?php foreach ($product_data1 as $primary) {?>
            <?php if ($products_single_data[0]['category_id'] == $primary['cat_id']) {echo $primary['cat_name'];}?>
            <?php }?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="alert alert-info alert-border-left form-group"> <strong>Secondary Category:</strong>
            <?php foreach ($secondary_data as $secondary) {?>
            <?php if ($products_single_data[0]['subcategory_id'] == $secondary['scat_id']) {echo $secondary['scat_name'];}?>
            <?php }?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="alert alert-info alert-border-left form-group"> <strong>Monthly Rent Cost:</strong> $ <?php echo $products_single_data[0]['rent_cost'] * 1; ?> </div>
        </div>
      </div>
      <?php if ($products_single_data[0]['is_scalable'] == 1) {?>
      <div class="form-group alert alert-info alert-border-left"> <strong>Scalable:</strong>
        <div id="dvScalable" >
          <?php foreach ($product_data2 as $key => $scalable) {?>
          <?php if (@$myarray[$scalable['id']] != "") {?>
          <span class="label label-primary"> <strong> <?php echo $scalable['scalable_name']; ?> :</strong>
         <?php if (!isset($myarray[$scalable['id']]) == "") { echo $myarray[$scalable['id']];} else { echo "0"; } ?>
          </span>
          <?php } ?>
          <?php } ?>
        </div>
      </div>
      <?php } ?>
      
      <!-- Add textboxes container  -->
      <div id="TextBoxContainer" > </div>
      <div class="row" >
        <div class="col-lg-12">
          <fieldset class="form-group">
            <button type="button" id="btnAdd" class="btn btn-inline btn-secondary btn-sm ladda-button" ><span class="glyphicon glyphicon-plus-sign"></span> Add more</button>
          </fieldset>
        </div>
      </div>
      <div class="row" style="display:none">
        <div class="col-sm-12 form-group ">
          <textarea rows="2" class="form-control" name="remarks" id="remarks" placeholder="Remarks" readonly><?php echo $products_single_data[0]['remarks']; ?></textarea>
        </div>
      </div>
      <div class="row" style="display:none" >
        <div class="col-lg-10" >
          <div class="checkbox-toggle -large">
            <?php if ($products_single_data[0]['status'] == 1) {?>
            <input type="checkbox" class="status_val" id="status_value" checked>
            <label for="status_value1">Status</label>
            <?php } else {?>
            <input type="checkbox" class="status_val" id="status_value">
            <label for="status_value1">Status</label>
            <?php }?>
          </div>
        </div>
      </div>
      <div class="row"  >
        <div class="col-lg-10" > </div>
        <div class="col-lg-2">
          <button type="button" name="update" class="btn btn-success btn-block" id="update">Add Items</button>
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
        $("#chkScalable").click(function () {
            if ($(this).is(":checked")) {
                $("#dvScalable").show();
            } else {
                $("#dvScalable").hide();
            }
        });
    });


$(function () {



    //Json value array
   //Status Value
      $("#chkScalable").on("click", function () {

       if($(this).prop("checked") == true)
       {

           $("#scalable_id").val(1);

       }
       else
       {

           $("#scalable_id").val(0);

       }
     });

      $("#status_value").on("click", function () {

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
    var product_barcode = $("input[name*='product_barcode']");
    $.each(product_barcode, function(i, product_barcode)
    {
      product_barcode=$(product_barcode).val();
    });
    var duplicate=[];

    for(var p=0;p<product_barcode.length;p++)
    {
      var p_barcode1   = $(product_barcode[p]).val();
      
      <?php foreach ($Product_Item_Data as $key => $products_item) {?>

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
    var product_id="<?php echo $products_single_data[0]['id']; ?>";

    var product_barcode1 = $("input[name*='product_barcode']").length;
    var barcode_array1 = $("input[name*='product_barcode']");
    var product_barcode11=[];

    for(i=0;i<product_barcode1;i++)
    {
      product_barcode11.push(barcode_array1.eq(i).val());
    }

    var product_inc1 = $("input[name*='product_inc']").length;
    var inc_array1 = $("input[name*='product_inc']");
    var product_inc11=[];

    for(i=0;i<product_inc1;i++)
    {
      product_inc11.push(inc_array1.eq(i).val());
    }

    var warehouse_id1 = $("select[name*='warehouse_id']").length;
    var warehouse_array1 = $("select[name*='warehouse_id']");
    var warehouse_id11=[];

    for(i=0;i<warehouse_id1;i++)
    {
      warehouse_id11.push(warehouse_array1.eq(i).val());
    }

    for(var i=0;i<product_barcode11.length;i++) 
    {
      var p_barcode   = product_barcode11[i];
      var p_income    = product_inc11[i];
      var p_warehouse = warehouse_id11[i];

      <?php foreach ($Product_Item_Data as $key => $products_item) {?>
      var products_barcode="<?php echo $products_item['product_barcode']; ?>";

      if(p_barcode.toUpperCase()==products_barcode.toUpperCase())
      {
        swal(
        {
          title: "Product barcode is already used, Please change!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });
        return true;
      }
      <?php } ?>

      if(p_barcode=="")
      {
        swal(
        {
          title: "Please enter product barcode!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok",
        });
        return true;
      }
      else if(p_warehouse=="")
      {
        swal(
        {
          title: "Please enter warehouse!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok",
        });
        return true;
      }
      else
      {

        for(var j=i+1; j<product_barcode11.length;j++) 
        {
          var pp_barcode   = product_barcode11[j];
          var pp_income    = product_inc11[j];
          var pp_warehouse = warehouse_id11[j];
         
          if(p_barcode.toUpperCase()==pp_barcode.toUpperCase())
          {
            swal({
              title: "Same barcode is not allow!!",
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
             
           if(product_qty==0)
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
      url: "<?php echo base_url(); ?>Product_cntrl/more_products_item",
      data:
      {
        product_id:product_id,
        product_barcode:product_barcode11,
        product_inc:product_inc11,
        warehouse_id:warehouse_id11
      },
      success:function(data)
      {
        swal(
        {
          title: "Product update successfully!",
          type: "success",
          showConfirmButton: false,
          timer: 1500
        },
        function(isConfirm)
        {
          window.location="<?php echo base_url(); ?>product/index";
        });
      },
    });
  }
  });
});

 //For Primary category thrugh fetch secondary category
    function secondarydetails(id)
    {
        var cat_id=id;
        $.ajax({
            type: "POST",
            url: '<?php echo base_url(); ?>Product_cntrl/secondary_list',
            data: "cat_id="+cat_id,
            success: function(data){

               $('#subcategory_id').html(data);

            },
        });
    }

//textbox container start
    $("#btnAdd").bind("click", function () 
    {
        num_rows++;
        var div = $("<div />");
        div.html(GetDynamicTextBox(""));

        $("#TextBoxContainer").append(div);
         $(".select2").each(function()
          {
             $(this).select2({
              width: "80%",

            });
       });

    });



    $("body").on("click", ".remove", function () {
        num_rows--;
        $(this).closest("div").remove();
        var product_barcode1 = $("input[name*='product_barcode']");
        var id=$(this).data('id');
        for(var p=id;p<=product_barcode1.length;p++)
        {

            var r=p-1;
            $('#minus_'+p).attr('data-id', r);
            $('#minus_'+p).attr('id', 'minus_'+r);
            $('#product_item_'+p).attr('id', 'product_item_'+r);

        }

    });
    //textbox container end

var product_barcode1 = $("input[name*='product_barcode']").length;

var num_rows=product_barcode1-1;

 $(document).ready(function() {
  //function to initialize select2
  function initializeSelect2(selectElementObj) {
    selectElementObj.select2({
      width: "80%",

    });
  }


 //onload: call the above function
  $(".select2").each(function() {
    initializeSelect2($(this));
  });


 });

function GetDynamicTextBox(value)
{
  return  '<div class="row alert alert-aquamarine alert-border-left" id="product_item_'+num_rows+'">' +
          '<div class="col-lg-3" >' +
          '<input  name ="product_barcode[]" id="product_barcode[]" type="text" onkeypress="onlyAlphaNumeric(event)" class=" form-control product_barcode"  placeholder="Barcode / Serial" />' +
          '</div>'+
          '<div class="col-lg-3">'+
          '<input type="text" class="form-control product_inc" name="product_inc[]" id="product_inc[]" placeholder="Company INC" >'+
          '</div>'+
          '<div class="col-lg-3">'+
          '<select id="warehouse_id[]" name="warehouse_id[]" class="select2 form-control product_warehouse">'+
          '<option value="">Warehouse</option>'+
          <?php foreach ($product_data3 as $warehouse) {?>
          '<option value="<?php echo $warehouse['id']; ?>"><?php echo $warehouse['warehouse_name']; ?></option>'+
          <?php }?>
          '</select>'+
          '</div>'+
          '<button type="button" id="minus_'+num_rows+'" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="'+num_rows+'"><span class="glyphicon glyphicon-minus-sign"></span> Remove</button>' +
          '</div>'
}

function numberonly(evt)
 {
   var theEvent = evt || window.event;
   var key = theEvent.keyCode || theEvent.which;
   key = String.fromCharCode( key );
   var regex = /[0-9]/;
    if( !regex.test(key) )
    {
      theEvent.returnValue = false;
      if(theEvent.preventDefault) theEvent.preventDefault();
    }
 }
</script>
<?php $this->load->view('layout/admin_js.php');?>

</body>
</html>
