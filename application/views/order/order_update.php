<?php 
 $date_format =  $this->fetchdataview->get_date_format();
?>
<style type="text/css">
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
</style>
<div id="Overlay"><div id="loader"></div>
</div>
<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-12">
          <h4>Update Order #<?php echo $main_order[0]['id']; ?></h4>
        </div>
        
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
    <header class="card-header">   
     <div class="col-lg-8"> Order Details </div>
     <div class="col-lg-4">
     <div class="right">
       Order Date: <?php echo date("d-m-Y H:i:s", strtotime($main_order[0]['order_created_datetime'])); ?>
     </div>
     </div>
     </header> 
   
      <div class="card-block">
        <div class="row">
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label" >Hospital</label>
              <input type="hidden" name="status_id" id="status_id" value="1">
              <select id="hospital_id" name="hospital_id" class="form-control select2" onChange="hospitaldetails(this.value);product_details_hospital();">
                <option value="">Select Hospital</option>
                <?php foreach ($hospital_id as $key => $hospital) { ?>

                       <option <?php if($main_order[0]['hospital_id']==$hospital['id']){ echo "Selected"; } else { echo ""; } ?> value="<?php echo $hospital['id']; ?>"><?php echo $hospital['hospital_name']." (".$hospital['sort_name'].")"; ?></option>

                <?php } ?>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-4" id="ward">
            <fieldset class="form-group required">
              <label class="form-label" >Ward</label>
              <select id="ward_id" name="ward_id" class="form-control select2" onChange="beddetails(this.value)" >
                <option value="">Select Ward</option>
                <?php foreach ($ward_data as $key => $ward) { ?>

                       <option <?php if($main_order[0]['ward_id']==$ward['id']){ echo "Selected"; } else { echo ""; } ?> value="<?php echo $ward['id']; ?>"><?php echo $ward['hospital_ward_name']." (".$ward['sort_name'].")"; ?></option>

                <?php } ?>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-4">
            <fieldset class="form-group required">
              <label class="form-label" >Bed Number</label>
              <select id="bed_id" name="bed_id" class="form-control select2" >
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
          <div class="col-lg-3">
            <fieldset class="form-group required">
              <label class="form-label">Patient First Name</label>
              <input type="text" class="form-control" name="p_firstname" id="p_firstname" placeholder="Patient First Name" value="<?php echo $main_order[0]['p_firstname']; ?>" required="required" onkeypress="return onlyAlphaNumeric(event)">
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group required">
              <label class="form-label">Patient Last Name</label>
              <input type="text" class="form-control" name="p_lastname" id="p_lastname" placeholder="Patient Last Name" value="<?php echo $main_order[0]['p_lastname']; ?>" required="required" onkeypress="return onlyAlphaNumeric(event)">
            </fieldset>
          </div>
         
          <div class="col-lg-3">
            <fieldset class="form-group  required">
              <label class="form-label">MRN</label>
              
                <input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="MRN" value="<?php echo $main_order[0]['p_contactno'] ?>" onkeypress="return onlyNumbers(event)" maxlength="10">
             
            </fieldset>
          </div>
           <div class="col-lg-3">
            <fieldset class="form-group required">
              <label class="form-label">Ordering Person</label>
              <div class="input-group">
                <input type="text" class="form-control" name="order_person_name" id="order_person_name" placeholder="Ordering Person" value="<?php echo $main_order[0]['order_person_name'] ?>">
              </div>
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
        
                <select id="order_product" name="order_product" class="form-control select2 required" onChange="order_product(this.value);" disabled="true">
                     <option value="">Select Product</option>
                     <?php foreach ($product_data as $key => $products) { ?>
                         <option value="<?php echo $products['product_name']; ?>"><?php echo $products['product_name']; ?></option>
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
                    <th>Unit Rent</th>
                    <th width="10%"> Quantity </th>
                    <th><span id="amount" class="amount">Sub Total</span></th>
                    <th style="width: 30px !important; text-align: center;"><span class="glyphicon glyphicon-trash" style="opacity:0.5; filter:alpha(opacity=50);"></span> </th>
                  </tr>
              
              </thead>
              <tbody id="data">
              <?php 
              $key=0;
              foreach ($order_item as $order_item_row) {
               $qty=$order_item_row['order_qty'];
               $rent_cost=$order_item_row['order_rent'];  
               $rate=$rent_cost/$qty;
                $key++;
              @$total_rate=$total_rate+$rent_cost;
               ?>
               <tr id="product_item_<?php echo $order_item_row['product_id']; ?>">
                     <td class="order_id"><?php echo $key; ?></td>
                   <td class="product_name"><?php echo $order_item_row['product_name']; ?></td>
                    <td id="product_rate_<?php echo $order_item_row['product_id']; ?>" ><input type="text" name="rate[]" id="rate_<?php echo $order_item_row['product_id']; ?>" class="form-control product_rate" value="<?php echo round($rate,2); ?>" onkeyup="rent_value(this,'<?php echo $order_item_row['product_id']; ?>')" onkeypress="return validateFloatKeyPress(this,event);" maxlength="7" ></td>
                     <td><input type="text" name="qty[]" id="qty_<?php echo $order_item_row['product_id']; ?>" class="form-control quantity" value="<?php echo $qty; ?>" onkeyup="quantity_value(this,'<?php echo $order_item_row['product_id']; ?>')" onkeypress="return onlyNumbers(event)" maxlength="4" readonly="true"></td>
                   <td id="total_rent_<?php echo $order_item_row['product_id']; ?>" class="discount_rate" style="text-align:right;"><b><?php echo sprintf ("%.2f", $rent_cost ); ?></b></td>
                   <td><div class="btn-group btn-group-sm" style="float: none;"><button type="button" data-id="<?php echo $key; ?>" id="minus_<?php echo $key; ?>" class="remove tabledit-delete-button btn btn-sm btn-default" style="float: none;" ><span class="glyphicon glyphicon-trash"></span></button></div></td>
                 </tr>
              <?php } ?>  
              </tbody>
              <tbody id="total_item_amount">
                <th colspan=4 style="text-align:right;">Total</th><th id="total"style="text-align:right;" ><?php echo sprintf ("%.2f",$total_rate); ?></th><th></th> 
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
          <div class="col-lg-10"> &nbsp; </div>
          <div class="col-lg-2">
            <button type="button" class="btn btn-success btn-block" id="update">Update Order</button>
          </div>
        
        </div>
      </div>
    </section>
  
  </div>
  <!--.container-fluid--> 
</div>
<!--.page-content--> 
<?php $this->load->view('layout/admin_js.php'); ?>
<script>

  //For Actual order_delivery_datetime Date Format
  var order_delivery_date='<?php echo $main_order[0]['order_requested_datetime']; ?>'.split(" ");

  var order_ddate = moment(order_delivery_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");

  var order_format_date=order_ddate+" "+ order_delivery_date[1]+" "+order_delivery_date[2];
  //End Actual date_of_birth Date Format

  $("#order_delivery_datetime").val(order_format_date);

    

    function hospitaldetails(id)
    {
       var html='';
        var html1='';
        var hospital_id=id;
        $.ajax({
            type: "POST",
            url: '<?php echo base_url();?>Order_cntrl/hospital_list',
            data: "hospital_id="+hospital_id,
            success: function(data){
              
               var result=$.parseJSON(data);
                  html1='<option value="">Select Ward</option>'
                $( result ).each(function(k,v ) 
                {
                    html1 +='<option value='+v['id']+'>'+v['hospital_ward_name']+'('+v['sort_name']+')</option>';           
                });
                html='<option value="">Select Bed Number</option>';

               $('#ward_id').empty().append(html1);
               $('#bed_id').empty().append(html);
            },
        });
    }

    function beddetails(id)
    {
        var ward_id=id;
        var hospital_id=$("#hospital_id").val();
         var html='';
        $.ajax({
            type: "POST",
            url: '<?php echo base_url();?>Order_cntrl/bed_list',
            data:{hospital_id:hospital_id,ward_id:ward_id},
            success: function(data){
             
               var result=$.parseJSON(data);
                  html='<option value="">Select Bed Number</option>'
                $( result ).each(function(k,v ) 
                {
                    html +='<option value='+v['id']+'>'+v['bed_name']+'</option>';           
                });
               $('#bed_id').empty().append(html);

            },
        });
    }

  var j=<?php echo $key; ?>;
  var sum=<?php echo sprintf ("%.2f",$total_rate,2); ?>;
 
function product_details_hospital()
 {
    var html ='';
    var html1='';
    var hospital_id=$("#hospital_id").val();

    var product_table_array=[];
    
    $("#product_table_order tr").each(function(rowIndex) 
    {

      var product_table_name=$(this).find('td:eq(1)').html();

      product_table_array.push(product_table_name);  

    });
    $.ajax({
            type: "POST",
            url: '<?php echo base_url();?>order_cntrl/hospital_product_list',
            data:{hospital_id:hospital_id,product_table_array:product_table_array},
            success: function(data){
             
              result=$.parseJSON(data);
              $.each(result,function(k,v)
              {
               var discount_type=v['discount_type'];
         
               if(discount_type==1)
               {
                 var product_main_id=v['product_id'];
                 var discount_percent=(v['rent_cost']*v['discount_value'])/100;
                 var discount_value=v['rent_cost']-discount_percent;
                 var qty=$('#qty_'+product_main_id).val();
                 if(qty==undefined)
                 {
                     var qty=1;
                 }
                
                 var discount_rate=discount_value*qty;
                 
               }
               else if(discount_type==0)
               {
                  var product_main_id=v['product_id'];
                  var discount_value=v['rent_cost']-v['discount_value'];
                  var qty=$('#qty_'+product_main_id).val();
                  if(qty==undefined)
                  {
                      var qty=1;
                  }
                 
                  var discount_rate=discount_value*qty;
                  
                  
               }
               else
               {

                  var product_main_id=v['id'];
                  var qty=$('#qty_'+product_main_id).val();
                  if(qty==undefined)
                  {
                       var qty=1;
                  }
                  var discount_value=v['rent_cost']*1;
                  var discount_rate=v['rent_cost']*qty;
                  
               }

        var total_previous_value=[];      
        $("#product_table_order tr").each(function(rowIndex) 
        {
                 var product_name=v['product_name'];
                 var product_name_column=$(this).find('td:eq(1)').html();
                 if(product_name==product_name_column)
                 {
                   var table_total_rate=$(this).find('td:eq(4)').text();
                   total_previous_value.push(table_total_rate);
                   
                 }
        });

               
               html='<input type="text" name="rate[]" id="rate_'+product_main_id+'" class="form-control product_rate" value="'+discount_value+'" onkeyup="rent_value(this,'+product_main_id+')" onkeypress="return validateFloatKeyPress(this,event);"  maxlength="7">';

              html1='<b>'+discount_rate.toFixed(2)+'</b>';
              sum+=-total_previous_value;
              sum+=+discount_rate.toFixed(2);
              $('#product_rate_'+product_main_id).html(html);

              $('#total_rent_'+product_main_id).html(html1);
              
              });

            $("#total").html(sum.toFixed(2));

            }

          });

 }
 function quantity_value(v,id)
 {
   var html='';
   var product_id=+id;
   var hospital_id=$("#hospital_id").val();
   var qty=$('#qty_'+ product_id).val();
    
   $.ajax({
     type: "POST",
     url: '<?php echo base_url();?>Order_cntrl/total_rent',
     data:{hospital_id:hospital_id,product_id:product_id},
     success: function(data){

        result=$.parseJSON(data);
        $.each(result,function(k,v)
        {
        var total_previous_value=[];      
        $("#product_table_order tr").each(function(rowIndex) 
        {
                 var product_name=v['product_name'];
                 var product_name_column=$(this).find('td:eq(1)').html();
                 if(product_name==product_name_column)
                 {
                   var table_total_rate=$(this).find('td:eq(4)').text();
                   total_previous_value.push(table_total_rate);
                   
                 }
        });
  
               var discount_type=v['discount_type'];
               if(discount_type==1)
               {
                 var product_main_id=v['product_id'];
                 var discount_percent=(v['rent_cost']*v['discount_value'])/100;
                 var discount_value=v['rent_cost']-discount_percent;
                 
                 var product_rate=$('#rate_'+product_main_id).val();
                 if(product_rate==discount_value)
                 {
                    var discount_rate=discount_value*qty;
                 } 
                 else
                 {
                    var discount_rate=product_rate*qty;
                 }
               }
               else if(discount_type==0)
               {

                  var product_main_id=v['product_id'];
                  var discount_value=v['rent_cost']-v['discount_value'];

                  var product_rate=$('#rate_'+product_main_id).val();
                  if(product_rate==discount_value)
                  {
                    var discount_rate=discount_value*qty;
                  } 
                  else
                  {
                    var discount_rate=product_rate*qty;
                  }
                  
               }
               else
               {
                  var product_main_id=v['id'];

                  var discount_value=v['rent_cost']*1;
                  
                 var product_rate=$('#rate_'+product_main_id).val();
                 if(product_rate==discount_value)
                 {
                    var discount_rate=discount_value*qty;
                 } 
                 else
                 {
                    var discount_rate=product_rate*qty;
                 }
      
               }
               
               html+='<b>'+discount_rate.toFixed(2)+'</b>';
               sum+=-total_previous_value;
               sum+=+discount_rate.toFixed(2);
               
        });
        $("#total").html(sum.toFixed(2));
        $("#total_rent_"+product_id).empty().append(html);
     }
   });             
 }

 function rent_value(v,id)
 {
   var html='';
   var product_id=+id;
   var hospital_id=$("#hospital_id").val();
   var product_rate=$('#rate_'+product_id).val();
   var qty=$('#qty_'+ product_id).val();

   $.ajax({
     type: "POST",
     url: '<?php echo base_url();?>Order_cntrl/total_rent',
     data:{hospital_id:hospital_id,product_id:product_id},
     success: function(data){
        result=$.parseJSON(data);
        $.each(result,function(k,v)
        {
        var total_previous_value=[];      
        $("#product_table_order tr").each(function(rowIndex) 
        {
                 var product_name=v['product_name'];
                 var product_name_column=$(this).find('td:eq(1)').html();
                 if(product_name==product_name_column)
                 {

                   var table_total_rate=$(this).find('td:eq(4)').text();
                   total_previous_value.push(table_total_rate);
                   
                 }
        });
  
             var discount_rate=product_rate*qty;  
               html+='<b>'+discount_rate.toFixed(2)+'</b>';
               sum+=-total_previous_value;
               sum+=+discount_rate.toFixed(2);
               
        });
        $("#total").html(sum.toFixed(2));
        $("#total_rent_"+product_id).empty().append(html);
     }
   }); 
   
 }

$('table').on('click','.remove',function(e){
        e.preventDefault();
        j--;

        var html1='';
        $(this).parents('tr').remove();
        
       var current_id=$(this).parents('tr').find('td:eq(0)').html();
        
       var total_rate=$(this).parents('tr').find('td:eq(4)').text();

       sum+=-parseFloat(total_rate);

       if(j==0)
       {
         $("#total_item_amount").html(html1);
       }
       $("#total").html(sum.toFixed(2));

        $("#product_table_order tr").each(function(rowIndex) 
        { 
          var after_id=$(this).find('td:eq(0)').html();
          if(current_id<after_id)
          {
            var actual_id=after_id-1;    
            $(this).find('td:eq(0)').html(actual_id);
          }
        });
        $("#order_product").removeAttr('disabled');
 });
//Status Value
      $("#status").on("click", function () 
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



 //Insert order
$("#update").click(function()
{
  var order_id="<?php echo $this->input->post("order_id"); ?>";
  var hospital_id=$("#hospital_id").val();
  var ward_id=$("#ward_id").val();
  var bed_id=$("#bed_id").val();
  var order_person_name=$("#order_person_name").val();
  var p_firstname=$("#p_firstname").val();
  var p_lastname=$("#p_lastname").val();
  $('#Overlay').show();
  var contact_number=$("#contact_number").val();
  //product_name
  var product_name = [];
  $('.product_name').each(function()
  {
    product_name.push($(this).text());
  });

   //total_rate
  var quantity = [];
  $('.quantity').each(function(){
    quantity.push($(this).val());
  });

  //total_rate
  var total_rate = [];
  $('.discount_rate').each(function(){
    total_rate.push($(this).text());
  });

  //total_quantity
  var total_quantity = 0;
  $('.quantity').each(function(){
    total_quantity += parseFloat($(this).val());
  });
 
  //total_amount
  var total_amount = 0;
  $('.discount_rate').each(function(){
    total_amount += parseFloat($(this).text());
  });

  var remarks=$("#remarks").val();

  var status_value=$("#status_id").val();
  //---------------------------Order Quantity Validation Start----------------------------------//
  var order_quantity = $("input[name*='qty']");
  $.each(order_quantity, function(i, order_quantity) 
  {
    order_quantity=$(order_quantity).val();
  });

  for(var p=0;p<order_quantity.length;p++) 
  {
    var o_quantity   = $(order_quantity[p]).val();
    if(o_quantity=="")
    {

        swal({
          title: "enter order quantity!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok",
          });
          $('#Overlay').hide(); 
          return true;

    }
    if(o_quantity==0)
    {

        swal({
          title: "enter proper order quantity!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok",
          });
          $('#Overlay').hide(); 
          return true;

    }

  } 
  //---------------------------Order Quantity Validation End----------------------------------//

  //---------------------------Order Rate Validation Start----------------------------------//
  var order_rate = $("input[name*='rate']");
  $.each(order_rate, function(i, order_rate) {
            
    order_rate=$(order_rate).val();

  });

  for(var p=0;p<order_rate.length;p++) 
  {
    var o_rate   = $(order_rate[p]).val();
    if(o_rate=="")
    {

        swal({
          title: "Please Enter Product Rate!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok",
          });
          $('#Overlay').hide(); 
          return true;

    }
    if(o_rate==0)
    {

        swal({
          title: "Please Enter Proper Product Rate!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok",
          });
          $('#Overlay').hide(); 
          return true;

    }

  } 
  //---------------------------Order Quantity Validation End----------------------------------//

  if(hospital_id=="")
  {
      swal({
                    title: "Select Hospital !!",
                    type: "error",
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Ok"
      });
        $('#Overlay').hide(); 
  }
  else if(ward_id=="")
  {
     swal({
                    title: "Select Ward !!",
                    type: "error",
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Ok"
          });
     $('#Overlay').hide(); 
  }
  else if(bed_id=="")
  {
     swal({
                    title: "Select Bed !!",
                    type: "error",
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Ok"
          });
       $('#Overlay').hide();      
  }
 
  else if(p_firstname=="")
  {
     swal({
                    title: "Enter First Name !!",
                    type: "error",
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Ok"
          });
       $('#Overlay').hide();      
  }
  else if(p_lastname=="")
  {
     swal({
                    title: "Enter Last Name !!",
                    type: "error",
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Ok"
          });
     $('#Overlay').hide();      
  }
  else if(contact_number=="")
  {
     swal({
                    title: "Enter Contact Number !!",
                    type: "error",
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Ok"
          });
     $('#Overlay').hide();      
  }
  else if(product_name=="")
  {
     swal({
                    title: "Enter Order Items !!",
                    type: "error",
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Ok"
          });
     $('#Overlay').hide();     
  }
  else if(order_person_name=="")
  {
     swal({
                    title: "Enter Ordering Person Name !!",
                    type: "error",
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Ok"
          });
        $('#Overlay').hide();     
  }
  else
  {
    $.ajax(
    {
      type: "POST",
      url: '<?php echo base_url();?>Order_cntrl/update_orders_data',
      data:
      {
        order_id:order_id,
        hospital_id:hospital_id,
        ward_id:ward_id,
        bed_id:bed_id,
        order_person_name:order_person_name,
        p_firstname:p_firstname,
        p_lastname:p_lastname,
        contact_number:contact_number,
        product_name:product_name,
        quantity:quantity,
        total_rate:total_rate,
        total_quantity:total_quantity,
        total_amount:total_amount,
        remarks:remarks
      },
      success: function(data)
      {
        var result=$.parseJSON(data);
        $('#Overlay').hide(); 
        if(result==1)
        {
         swal({
            type: 'error',
            title: 'Oops...',
            text: 'Only One Product Allowed For Order Update !',
            padding: '2em'
          });
        }
        else if(result==0)
        {
          swal(
            {
              title: "Order update successfully!",
              type: "success",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm)
            {
              window.location="<?php echo base_url(); ?>order/index";
            });     
        }
          
     }
   });  
  }
 }); 
</script>

<script type="text/javascript">

function order_product(id)
{
  var html ='';
  var html1='';
  var html2='<option value="">Select Product</option>';
  <?php foreach ($product_data as $key => $products) { ?>
      html2+='<option value="<?php echo $products['product_name']; ?>"><?php echo $products['product_name']; ?></option>';
  <?php } ?>  
  
  var product_id_array=[];
  var product_id=id;
  product_id_array.push(product_id); 
  var hospital_id=$("#hospital_id").val();
  var product_table_array=[];
  var total_rate_array=[];
  $("#product_table_order tr").each(function(rowIndex) 
  {
    var product_table_name=$(this).find('td:eq(1)').html();
    product_table_array.push(product_table_name); 
  });
  var product_quantity_update = _.intersection(product_table_array, product_id_array);
  var product_main_id_array=[];
  if(hospital_id=="")
  {
    swal({
      title: "Select Hospital !!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    $('#order_product').html(html2);

  }
  else if(product_quantity_update=="")
  {
    $.ajax({
      type: "POST",
      url: '<?php echo base_url();?>Order_cntrl/product_list',
      data:{hospital_id:hospital_id,product_id:product_id},
      success: function(data){
        if(data==1)
        {
          swal({
            title: "Product is not available!",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"
          });
          $('#order_product').html(html2);
        }
        else
        {
          result=$.parseJSON(data);
          $.each(result,function(k,v)
          {
            if(product_id==v['product_name'])
            {
              j++; 
              var discount_type=v['discount_type'];

              if(discount_type==1)
              {
                 var product_main_id=v['product_id'];
                 var discount_percent=(v['rent_cost']*v['discount_value'])/100;
                 var discount_value=v['rent_cost']-discount_percent;
                 var qty=$('#qty_'+product_main_id).val();
                 if(qty==undefined)
                 {
                     var qty=1;
                 }
                 var discount_rate=discount_value*qty;
              }
              else if(discount_type==0)
              {
                  var product_main_id=v['product_id'];
                  var discount_value=v['rent_cost']-v['discount_value'];
                  var qty=$('#qty_'+product_main_id).val();
                  if(qty==undefined)
                  {
                      var qty=1;
                  }
                  var discount_rate=discount_value*qty;
              }
              else
              {
                  var product_main_id=v['id'];
                  var qty=$('#qty_'+product_main_id).val();
                  if(qty==undefined)
                  {
                       var qty=1;
                  }
                  var discount_value=v['rent_cost']*1;
                  var discount_rate=v['rent_cost']*qty;
              }
            
               html+='<tr id="product_item_'+product_main_id+'">';
               html+='<td class="order_id">'+j+'</td>';
               html+='<td class="product_name">'+v['product_name'];+'</td>';
               html+='<td id="product_rate_'+product_main_id+'"><input type="text" name="rate[]" id="rate_'+product_main_id+'" class="form-control product_rate" value="'+discount_value+'" onkeyup="rent_value(this,'+product_main_id+')" onkeypress="return validateFloatKeyPress(this,event);"  maxlength="7" ></td>';
               html+='<td><input type="text" name="qty[]" id="qty_'+product_main_id+'" class="form-control quantity" value="'+qty+'" onkeyup="quantity_value(this,'+product_main_id+')" onkeypress="return onlyNumbers(event);" maxlength="4" readonly="true"></td>';
               html+='<td id="total_rent_'+product_main_id+'" class="discount_rate"><b>'+discount_rate.toFixed(2)+'</b></td>';
               html+='<td><div class="btn-group btn-group-sm" style="float: none;"><button type="button" data-id="'+j+'" id="minus_'+j+'" class="remove tabledit-delete-button btn btn-sm btn-default" style="float: none;"><span class="glyphicon glyphicon-trash"></span></button></div></td>';
               html+='</tr>';
               sum+=discount_rate;

               html1+='<tr><th colspan=3></th><th>Total</th><th id="total">'+sum.toFixed(2)+'</th><th></th></tr>';
               
            }
            else
            {
              swal({
              title: "Product is not available!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
              });
            }
          });
          $("#order_product").attr('disabled',true);
          $('#order_product').html(html2);
          $("#total_item_amount").html(html1);           
            //$("#total").html(sum.toFixed(2));
          $("#data").append(html);
         
         
        }
             
      },  
    });
  }
  else
  {
    $.ajax({
      type: "POST",
      url: '<?php echo base_url();?>Order_cntrl/product_list',
      data:{hospital_id:hospital_id,product_id:product_id},
      success: function(data){
        if(data==1)
        {
          swal({
            title: "Product is not available!",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"
          });
          $('#order_product').html(html2);
        }
        else
        {
          result=$.parseJSON(data);
          $.each(result,function(k,v)
          {
            var discount_type=v['discount_type'];
            if(discount_type==1)
            {
              var product_main_id=v['product_id'];
              product_main_id_array.push(product_main_id);
              var discount_percent=(v['rent_cost']*v['discount_value'])/100;
                  
              var discount_value=v['rent_cost']-discount_percent;
              var qty=$('#qty_'+product_main_id).val();
              if(qty=="")
              {
                qty=0;
              }
              if(product_quantity_update==product_id)
              {
                var qty=parseFloat(qty)+parseFloat(1);
              }
              var product_rate=$('#rate_'+product_main_id).val();
              if(product_rate==discount_value)
              {
                var discount_rate=discount_value*qty;
              } 
              else
              {
                  var discount_rate=product_rate*qty;
              }
                    
            }
            else if(discount_type==0)
            {
              var product_main_id=v['product_id'];
              product_main_id_array.push(product_main_id);
                  
              var discount_value=v['rent_cost']-v['discount_value'];
              var qty=$('#qty_'+product_main_id).val();
              if(qty=="")
              {
                qty=0;
              }
              if(product_quantity_update==product_id)
              {
                var qty=parseFloat(qty)+parseFloat(1);
              }
                  
              var product_rate=$('#rate_'+product_main_id).val();
              if(product_rate==discount_value)
              {
                var discount_rate=discount_value*qty;
              } 
              else
              {
                var discount_rate=product_rate*qty;   
              }
                    
            }
            else
            {
              var product_main_id=v['id'];
              product_main_id_array.push(product_main_id);
              var qty=$('#qty_'+product_main_id).val();
              if(qty=="")
              {
                qty=0;
              }
              if(product_quantity_update==product_id)
              {
                var qty=parseFloat(qty)+parseFloat(1);
              }

              var discount_value=v['rent_cost']*1;
                    
              var product_rate=$('#rate_'+product_main_id).val();

              if(product_rate==discount_value)
              {
                var discount_rate=v['rent_cost']*qty;
              } 
              else
              {
                var discount_rate=product_rate*qty;
              }
                    
            }
                
            var order_id=[];
            $("#product_table_order tr").each(function(rowIndex) 
            {
              var product_name=v['product_name'];
              var product_name_column=$(this).find('td:eq(1)').html();
              if(product_name==product_name_column)
              {
                var auto_id=$(this).find('td:eq(0)').html();
                order_id.push(auto_id);
              }
            });
            var order_id=[];
            $("#product_table_order tr").each(function(rowIndex) 
            {
              var product_name=v['product_name'];
              var product_name_column=$(this).find('td:eq(1)').html();
              if(product_name==product_name_column)
              {
                var auto_id=$(this).find('td:eq(0)').html();
                order_id.push(auto_id);
              }
            });

          var total_previous_value=[];      
          $("#product_table_order tr").each(function(rowIndex) 
          {
            var product_name=v['product_name'];
            var product_name_column=$(this).find('td:eq(1)').html();
            if(product_name==product_name_column)
            {
                    
                var table_total_rate=$(this).find('td:eq(4)').text();
                total_previous_value.push(table_total_rate);
                    
            }
          });
              html+='<td class="order_id">'+order_id+'</td>';
              html+='<td class="product_name">'+v['product_name'];+'</td>';
              html+='<td id="product_rate_'+product_main_id+'"><input type="text" name="rate[]" id="rate_'+product_main_id+'" class="form-control product_rate" value="'+product_rate+'" onkeyup="rent_value(this,'+product_main_id+')" onkeypress="return validateFloatKeyPress(this,event);"  maxlength="7"></td>';
              html+='<td><input type="text" name="qty[]" id="qty_'+product_main_id+'" class="form-control quantity" value="'+qty+'" onkeyup="quantity_value(this,'+product_main_id+')" onkeypress="onkeypress="return onlyNumbers(event);" maxlength="4"></td>';
              html+='<td id="total_rent_'+product_main_id+'" class="discount_rate"><b>'+discount_rate.toFixed(2)+'</b></td>';
              html+='<td><div class="btn-group btn-group-sm" style="float: none;"><button type="button" data-id="'+j+'" id="minus_'+j+'" class="remove tabledit-delete-button btn btn-sm btn-default" style="float: none;"><span class="glyphicon glyphicon-trash"></span></button></div></td>';
            
              //sum+=+product_rate;
              sum+=-total_previous_value;
              sum+=+discount_rate.toFixed(2);
          });
          $('#order_product').html(html2);    
          $("#total").html(sum.toFixed(2));
          $('#product_item_'+product_main_id_array).empty().append(html);
         
        }
                
      },  
    });
  }
}
</script>
<!--end here////-->
</body>
</html>