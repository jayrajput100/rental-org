<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-5">
        <h4>Products</h4>
      </div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill"> <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="headerlink">
    <header class="card-header" role="tab" id="headingOne"> Add Product <i class="font-icon font-icon-arrow-down"></i> </header>
    </a>
    <div id="collapseOne" class="card-block panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
      <div class="row alert alert-info alert-border-left">
        <div class="col-lg-2">
          <fieldset class="form-group required">
            <label class="form-label" >Primary Category</label>
            <select id="category_id" name="category_id" class="select2 form-control" onChange="secondarydetails(this.value)">
              <option value="">Primary Category</option>
              <?php foreach ($product_data1 as $primary) { ?>
              <option value="<?php echo $primary['cat_id']; ?>"> <?php echo $primary['cat_name']; ?> </option>
              <?php } ?>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-2" >
          <fieldset class="form-group required">
            <label class="form-label" >Secondary Category</label>
            <select id="subcategory_id" name="subcategory_id" class="select2 form-control">
              <option value="">Secondary Category</option>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-4">
          <fieldset class="form-group required">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name" id="product_name" class="form-control maxlength-simple"  placeholder="Product Name"  maxlength="50">
          </fieldset>
        </div>
        <div class="col-lg-2" >
          <fieldset class="form-group required">
            <label class="form-label" >Rent Cost </label>
            <div class="input-group">
              <div class="input-group-addon">$</div>
              <input type="text" class="form-control" name="rent_cost"  id="rent_cost" placeholder="Amount" onkeypress="return validateFloatKeyPress(this,event);" maxlength="7">
            </div>
          </fieldset>
        </div>
        <div class="col-lg-2">
          <fieldset class="form-group">
            <label class="form-label" >Is Scalable?</label>
            <div class="checkbox-toggle -large">
              <input type="checkbox" class="is_scalable" id="chkScalable" />
              <label for="chkScalable"></label>
            </div>
          </fieldset>
        </div>
      </div>
      <div id="dvScalable" style="display: none" class="row alert alert-info alert-border-left">
        <?php foreach($product_data2 as $scalable){ ?>
        <div class="col-lg-2">
          <fieldset class="form-group">
            <label class="form-label"><?php echo $scalable['scalable_name']; ?> :</label>
          
            <input type="text" class="form-control" name="<?php echo $scalable['id']; ?>" id="<?php echo $scalable['id']; ?>" placeholder="<?php echo $scalable['scalable_name']; ?> " onkeypress="return onlyDecimalAllow(event,this)" value="0">
          </fieldset>
        </div>
        <?php } ?>
      </div>
      <div class="row alert alert-aquamarine alert-border-left" id="product_item_0">
        <div class="col-lg-3" >
          <input type="text"  name="product_barcode[]" id="product_barcode[]" class="form-control product_barcode" placeholder="Barcode / Serial">
          <span id="error2" style="color:red;"></span> </div>
        <div class="col-lg-3">
          <input type="text" class="form-control product_inc" name="product_inc[]" id="product_inc[]" placeholder="Company INC">
        </div>
        <div class="col-lg-3">
          <select id="warehouse_id[]" name="warehouse_id[]" class="select2 form-control">
            <option value="">Warehouse</option>
            <?php foreach ($product_data3 as $warehouse) { ?>
            <option value="<?php echo $warehouse['id']; ?>"> <?php echo $warehouse['warehouse_name']; ?> </option>
            <?php } ?>
          </select>
        </div>
      </div>
      
      <!-- Add textboxes container -->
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
          <textarea rows="2" class="form-control" name="remarks" id="remarks" placeholder="Remarks"></textarea>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-10">
          <div class="checkbox-toggle -large">
            <input type="checkbox" class="status_val" id="check-toggle-2" checked>
            <label for="check-toggle-2">Status</label>
          </div>
        </div>
        <div class="col-lg-2">
          <button type="button" name="submit" class="btn btn-success btn-block" id="submit">Save</button>
        </div>
      </div>
    </div>
  </section>
  <section class="card card-blue-fill">
    <header class="card-header"> List Products </header>
    <div class="right row col-sm-12" style="margin:10px"> <span class="label label-primary">On Rent</span>&nbsp;&nbsp;<span class="label label-info">Available</span>&nbsp;&nbsp; <span class="label label-warning">Faulty</span>&nbsp;&nbsp;<span class="label label-success">Total</span> </div>
    <div class="card-block">
      <div class="table-responsive">
      <div class="exp_buttons" style="float:right;">    
     <a class="btn" href="#" id="export" data-toggle="modal" onClick="doExport('#productlist', {type: 'excel',fileName:'Products List', ignoreColumn:[0,6,7,8]});">  XLS </a>
       <a class="btn" id="export" href="#" data-toggle='modal' onClick="doExport('#productlist',{type: 'pdf',fileName:'Products List',ignoreColumn:[0,6,7,8],jspdf: {orientation: 'l',margins: {right: 10, left: 10, top: 40, bottom: 40},autotable: {styles: {fillColor: 'inherit',textColor: 'inherit',fillStyle: 'DF',lineColor: 200,lineWidth: 0.1},tableWidth: 'auto'}}});">
         PDF </a>
      </div>   
      <br>
      <br>
          
        <table id="productlist" class="table table-striped table-bordered display nowrap" cellspacing="0" width="100%">
          <thead>
            <tr>
             <th style="display: none;"></th>
              <th>Product Name</th>
              <th>Primary Category</th>
              <th>Secondary Category</th>
              <th>Rent</th>
              <th >Stocks</th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th>Action</th>
            </tr>
          </thead>
       <thead class="filters">
            <tr>
              <th style="display: none;"></th>
              <th ></th>
              <th ></th>
              <th ></th>
              <th ></th>
              <th ></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="10" class="dataTables_empty">loading data from server</td>
            </tr>
          </tbody>
        </table>


      </div>
    </div>
  </section>
</div>

         
<?php $this->load->view('layout/admin_js.php'); ?>

<script type="text/javascript">
$( document ).on( "click", ".delete_product", function(e) 
{ 
  var product_id=$(this).attr('data-id');

  //---Check In Product_Item_Table---------------------------  
  <?php foreach($Check_Product_Item as $CPI){ ?> 
  var CPI_product_id="<?php echo $CPI['product_id']; ?>";  
  
  if(product_id==CPI_product_id)
  {  
    swal(
    {
      title: "Product is OnRent Now !!",
      text: "You can not delete this product.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }   
  <?php } ?> 

  //---Check In Order_Item_Table---------------------------  
  <?php foreach($Check_Order_Item as $COI){ ?> 
  var COI_product_id="<?php echo $COI['product_id']; ?>";  
  
  if(product_id==COI_product_id)
  {  
    swal(
    {
      title: "Product Order Already Registered!!",
      text: "You can not delete this product.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }   
  <?php } ?> 

  //---Check In Hospital_Discount_Method_Item_Table---------------------------  
  <?php foreach($Check_Discount_Method_Item as $DMI){ ?> 
  var DMI_product_id="<?php echo $DMI['product_id']; ?>";  
  
  if(product_id==DMI_product_id)
  {  
    swal(
    {
      title: "Product Discount Method Found!!",
      text: "You can not delete this product.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }   
  <?php } ?> 
  
  swal(
  {
    title: "Are you sure?",
    text: "want to delete products!!",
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
        url: "<?php echo base_url(); ?>Product_cntrl/product_delete_cntrl",
        type: "POST",
        data: 
        {
          "delete_id":product_id
        },
        success: function (data) 
        { 
          swal(
          {
            title: "Deleted!",
            text: "record is removed.",
            type: "success",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm) 
          {
            location.reload();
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
  $("#chkPurchase").click(function () 
  {
    if ($(this).is(":checked")) 
    {
      $("#purchase_unit_price").removeAttr("disabled");
      $("#purchase_unit_price").focus();
      $("#purchases_account").removeAttr("disabled");
      $("#purchases_taxrate").removeAttr("disabled");
    } 
    else 
    {
      $("#purchase_unit_price").attr("disabled", "disabled");
      $("#purchases_account").attr("disabled", "disabled");
      $("#purchases_taxrate").attr("disabled", "disabled");
    }
  });
});
	 
$(function () 
{
  $("#chkSell").click(function () 
  {
    if ($(this).is(":checked")) 
    {
      $("#dvSell").show();
    } 
    else 
    {
      $("#dvSell").show();
    }
  });
});

$(function () 
{ 
  $("#submit").click(function()
  {
    var product_barcode = $("input[name*='product_barcode']");
    $.each(product_barcode, function(i, product_barcode) 
    {
      product_barcode=$(product_barcode).val();
    });
       
    var product_inc = $("input[name*='product_inc']");
    $.each(product_inc, function(i, product_inc) 
    {
      product_inc=$(product_inc).val();
    });

    var warehouse_id = $("select[name*='warehouse_id']");
    $.each(warehouse_id, function(i, warehouse_id) 
    {
      warehouse_id=$(warehouse_id).val();
    });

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

        //duplicae record code
        var duplicate=[];
        for(var p=0;p<product_barcode.length;p++) 
        {
            
        var p_barcode1   = $(product_barcode[p]).val();
        
        var p_warehouse1 = $(warehouse_id[p]).val();

         if(!p_barcode1=="")
         {

          <?php foreach ($display_product_item as $key => $products_item){ ?>
    
          var products_barcode="<?php echo $products_item['product_barcode']; ?>";

           if(p_barcode1.toUpperCase()==products_barcode.toUpperCase())
           {

              duplicate.push(p);
             
           }

         <?php } ?>

            for(var q=p+1; q<product_barcode.length;q++) {
            
              var p_barcode2   = $(product_barcode[q]).val();
              var p_warehouse2 = $(warehouse_id[q]).val();
                
                if(p_barcode1.toUpperCase()==p_barcode2.toUpperCase() )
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

       var unique = duplicate.filter(function(elem, index, self) {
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

       var category_id    = $("#category_id").val();
       var subcategory_id = $("#subcategory_id").val();
       var product_name   = $("#product_name").val();
       var rent_cost      = $("#rent_cost").val();
       var remarks        = $("#remarks").val();
       
        var is_scalable_value;

        is_scalable = $('.is_scalable');
        is_scalable.each(function() 
        {
          if( $( this ).attr( 'type' ) === 'checkbox' ) 
          {
            is_scalable_value = $(this).is( ':checked' ) ? 1: 0;
          }
          else
          {
            is_scalable_value = $(this).val();
          }
        });

       is_scalable.each(function() 
       {
 
        if( $( this ).attr( 'type' ) === 'checkbox' ) 
        {

             is_scalable_value = $(this).is( ':checked' ) ? 1: 0;

        }
        else
        {

             is_scalable_value = $(this).val();

        }

       });      

      //Start Json value for scalable
      var scalable_value_json = [];
       data={}; 
      <?php foreach($product_data2 as $key => $scalable) { 

        ?> 
          
           scalable_value    = $("#<?php echo $scalable['id']; ?>").val();

           data.scalable_<?php echo $scalable['id']; ?> = scalable_value; 
           
      <?php } ?>

      scalable_value_json.push(data);
     
       if(is_scalable_value==1)
       {

          var json_value = JSON.stringify(scalable_value_json);
          
       }
       else
       {

         var json_value ="";

       }
       
      //Is status value
      var status_value;
      status_val = $('.status_val');
      status_val.each(function() {
      
        if( $( this ).attr( 'type' ) === 'checkbox' ) 
        {

            status_value = $(this).is( ':checked' ) ? 1: 0;

        }
        else
        {

            status_value = $(this).val();

        }

      });
      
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

         for(var i=0;i<product_barcode.length;i++) {
          
           var p_barcode   = $(product_barcode[i]).val();
           var p_income    = $(product_inc[i]).val();
           var p_warehouse = $(warehouse_id[i]).val();
            
            <?php foreach ($display_product_item as $key => $products_item){ ?>
              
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
            <?php } ?>        
            
            if(p_barcode=="")
            {

                swal({
                title: "Please Enter Product Barcode!",
                type: "error",
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Ok",
                });
                return true;

            }
            else if(p_warehouse=="")
            {
                 
                 swal({
                 title: "Please Select Warehouse!",
               
                 type: "error",
                 confirmButtonClass: "btn-danger",
                 confirmButtonText: "Ok",
                 });
                 return true;
                 
            }
            else 
            {

             for(var j=i+1; j<product_barcode.length;j++) {

                 var pp_barcode   = $(product_barcode[j]).val();
                 var pp_income    = $(product_inc[j]).val();
                 var pp_warehouse = $(warehouse_id[j]).val();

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
           $.ajax({
                   type: "POST",
                   url: "<?php echo base_url();?>Product_cntrl/add_products", 
                   data: 
                   {category_id: category_id,subcategory_id: subcategory_id, product_name:product_name,rent_cost:rent_cost,is_scalable_value:is_scalable_value,scalable_value_json:json_value, remarks: remarks, status_value:status_value, product_qty:product_qty,product_barcode:product_barcode11, product_inc:product_inc11, warehouse_id:warehouse_id11},

                  success:function(data)
                  { 
                    if(data==1)
                    {
                      swal(
                      {
                        title: "Product name is already used, Please change!!",
                        type: "error",
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Ok"
                      });
                    }
                    else 
                    {  
                      
                      swal(
                      {
                        title: "Product added successfully!",
                        type: "success",
                        showConfirmButton: false,
						            timer: 1500
                      },
                      function(isConfirm)
                      {

                            location.reload();

                      });
                    } 
                       
                   },
                   error:function(data)
                   {
                   }

                });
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
    url: '<?php echo base_url();?>Product_cntrl/secondary_list',
    data: "cat_id="+cat_id,
    
    success: function(data)
    {
      var result=$.parseJSON(data);
      html='<option value="">Secondary Category</option>'
      
      $( result ).each(function(k,v ) 
      {
        html +='<option value='+v['scat_id']+'>'+v['scat_name']+'</option>';           
      });
      
      $('#subcategory_id').empty().append(html);
    },
  });
}

//textbox container start
var num_rows=0;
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

$("body").on("click", ".remove", function () 
{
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




</script> 
<script type="text/javascript">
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
  var ne1= '<div class="row alert alert-aquamarine alert-border-left" id="product_item_'+num_rows+'">' ; 

   var ne2='<div class="col-lg-3" >' +

              '<input  name = "product_barcode[]" id="product_barcode[]" type="text" class=" form-control product_barcode"  placeholder="Barcode / Serial" />' +

            '</div>';

    var ne3= '<div class="col-lg-3">'+

                '<input type="text" class="form-control product_inc" name="product_inc[]" id="product_inc[]"   placeholder="Company INC" >'+

           '</div>';

    var ne4 ='<div class="col-lg-3" id="warehouse_id">';

    var ne41= '<select id="warehouse_id1" name="warehouse_id[]" class="select2 form-control">'+'<option value="">Warehouse</option>'+

      <?php foreach ($product_data3 as $warehouse) { ?>

                    '<option value="<?php echo $warehouse['id']; ?>"><?php echo $warehouse['warehouse_name']; ?></option>'+
                 
      <?php } ?>'</select>';
   
       
    
      var ne42='</div>';

            
 var ne5='<button type="button" id="minus_'+num_rows+'" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="'+num_rows+'"><span class="glyphicon glyphicon-minus-sign"></span> Remove</button>' +

            '</div>';
           

return ne1 + ne2 + ne3 + ne4 + ne41 + ne42 + ne5; 

}

</script> 

<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  oTable =   $('#productlist').dataTable(
  {
    "sDom": 'lfrtipT',   
    "aaSorting": [[0, "desc"]],
    "aLengthMenu":[[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
    'bProcessing': true, 
    "bServerside":true,
    "sPaginationType":'full_numbers',
    "responsive": true,
    "scrollX": true,
    "bFilter": true,
    "bSortCellsTop": true,
    "iDisplayLength": 15,
    
    "oLanguage": 
    {
      "sProcessing": "<img src='<?= base_url() ?>asset/img/loaderIcon.gif'>",
      "deferLoading": 57,
    },
   
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_product_index_admin'; ?>',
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
      {"mRender":'',"sClass":'hide',"bSearchable": false},
      {"mRender": get_product_name},
      {"mRender": ''},
      {"mRender": ''},
      {"mRender": ''},
      {"mRender": Display_Stock_Status},
      {"mRender": '',"sClass":'hide',"bSearchable": false}, 
      {"mRender": '',"sClass":'hide',"bSearchable": false}, 
      {"mRender": action_product_index_admin,"bSearchable": false}],
    })

    .dtFilter([
      {column_number: 1, filter_default_label: "Search Product", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Search Category", filter_type: "text", data: []},
      {column_number: 3, filter_default_label: "Search Category", filter_type: "text", data: []},
      {column_number: 4, filter_default_label: "Search Rent", filter_type: "text", data: []}], "header");
  } ); 
onMsoNumberFormat = function(cell, row, col) {
 if (row > 0 && col == 3) {
  return "#\\##0\\.00";
 }
 
};


</script>