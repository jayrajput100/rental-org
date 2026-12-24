<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>MyPickup Order</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header">MyPickup Order</header>
      <div class="card-block">
        <div class="row">
          <div class="col-lg-5">
            <fieldset class="form-group">
              <label class="form-label" >Hospital</label>
              <input type="hidden" name="status_id" id="status_id" value="1">
              <?php 
                foreach ($hospital_id as $key => $hospital) 
                { 
                  if($main_order[0]['hospital_id']==$hospital['id']) 
                  {
              ?>
                <input type="text" id="hospital_id" name="hospital_id" class="form-control"  value="<?php print_r($hospital['hospital_name']) ?>" readonly>
              <?php 
                  }
                }
              ?>
            </fieldset>
          </div>
          <div class="col-lg-2" id="ward">
            <fieldset class="form-group">
              <label class="form-label" >Ward</label>
              <?php 
              foreach ($ward_data as $key => $ward) 
              { 
                if($main_order[0]['ward_id']==$ward['id'])
                  { 
              ?>
                  <input type="text" id="ward_id" name="ward_id" class="form-control"  value="<?php print_r($ward['hospital_ward_name']) ?>" readonly>
              <?php 
                  }
                }
              ?>

            </fieldset>
          </div>
          <div class="col-lg-2">
            <fieldset class="form-group">
              <label class="form-label" >Bed Number</label>
              <select id="bed_id" name="bed_id" class="form-control" disabled>
                <option value="">Select Bed Number</option>
                 <?php foreach ($bed_data as $bed) { ?>

          <option <?php if($main_order[0]['bed_id']==$bed['id']){ echo "Selected"; } else { echo ""; } ?> value="<?php echo $bed['id']; ?>">

                <?php echo $bed['bed_name']; ?>
      
          </option>
    
           <?php }  ?>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label class="form-label" >Order Delivery Date & Time </label>
              <div class='input-group date datetimepicker-1'>
                <input type='text' name="order_delivery_datetime" id="order_delivery_datetime" class="form-control" data-date-format="<?php echo $date_format[0]['option_value'].' hh:mm A' ;?>" onkeypress="date_only(event)" disabled/>
                <span class="input-group-addon"> <i class="font-icon font-icon-calend"></i> </span> </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label">Patient First Name</label>
              <input type="text" class="form-control" name="p_firstname" id="p_firstname" placeholder="Patient First Name" value="<?php echo $main_order[0]['p_firstname']; ?>" onkeypress="return onlyAlphabets(event)" disabled>
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label">Patient Last Name</label>
              <input type="text" class="form-control" name="p_lastname" id="p_lastname" placeholder="Patient Last Name" value="<?php echo $main_order[0]['p_lastname']; ?>" onkeypress="return onlyAlphabets(event)" disabled>
            </fieldset>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label class="form-label">Date of Birth</label>
              <div class='input-group date'>
                <input  type="text" name="p_dob" id="p_dob" class="form-control" onkeypress="date_only(event)" disabled>
                <span class="input-group-addon"> <i class="font-icon font-icon-calend"></i> </span> </div>
            </div>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label">Contact Number</label>
              <div class="input-group">
                <div class="input-group-addon"> <span class="glyphicon glyphicon-earphone"></span> </div>
                <input type="text" class="form-control" name="contact_number" id="contact_number" placeholder="Contact Number" value="<?php echo $main_order[0]['p_contactno'] ?>" onkeypress="return onlyNumbers(event)" maxlength="10" disabled>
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
              <table id="product_table_order" class="table table-bordered table-hover" disabled>
              <thead>
                 <tr>
                  <th>#</th>
                  <th>Product Name</th>
                  <th>Rate</th>
                  <th width="10%"> Quantity </th>
                  <th><span id="amount" class="amount">Total Rate</span></th>
                  <th>Product Barcode</th>
                </tr>
              
              </thead>
              <tbody id="data" disabled>

              <?php 
              $key=0;
              foreach ($order_item as $order_item_row) 
              {
                $qty=$order_item_row['order_qty'];
                $rent_cost=$order_item_row['order_rent'];  
                $rate=$rent_cost/$qty;
                $key++;
                
              @$total_rate=$total_rate+$rent_cost;
                
                 
               ?>
               <tr id="product_item_<?php echo $order_item_row['product_id']; ?>">
                     <td class="order_id"><?php echo $key; ?></td>
                   <td class="product_name"><?php echo $order_item_row['product_name']; ?></td>
                    <td id="product_rate_<?php echo $order_item_row['product_id']; ?>"><input type="text" name="rate[]" id="rate_<?php echo $order_item_row['product_id']; ?>" class="form-control product_rate" value="<?php echo round($rate,2); ?>" onkeyup="rent_value(this,'<?php echo $order_item_row['product_id']; ?>')" onkeypress="return validateFloatKeyPress(this,event);" disabled></td>
                     <td><input type="text" name="qty[]" id="qty_<?php echo $order_item_row['product_id']; ?>" class="form-control quantity" value="<?php echo $qty; ?>" onkeyup="quantity_value(this,'<?php echo $order_item_row['product_id']; ?>')" onkeypress="return onlyNumbers(event)" disabled></td>
                   <td id="total_rent_<?php echo $order_item_row['product_id']; ?>" class="discount_rate"><b><?php echo sprintf ("%.2f", $rent_cost ); ?></b></td>
                   <td>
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

                        //$sql="select product_barcode from products_item where id='$PIIF'";
                        //$query=$this->db->query($sql);
                        //$Final_data[]=$query->result_array();
                      }
                      
                      foreach ($Final_data as $value) 
                      {
                        print_r($value);
                        echo ", ";
                      }
                    }
                  ?>
                  </td>
                 </tr>
              <?php } ?>  
                 
              </tbody>
              <tbody id="total_item_amount">
                <th colspan=3></th><th>Total</th><th id="total"><?php echo sprintf ("%.2f",$total_rate); ?></th>
              </tbody>
            </table>
          </div>
         
        </div>
          <div class="col-lg-12" style="margin-top: 10px;">
            <div class="form-group">
              <div class="input-group">
                <textarea rows="4" class="form-control" name="remarks" id="remarks" placeholder="Remarks" disabled><?php echo $main_order[0]['remarks']; ?></textarea>
              </div>
            </div>
          </div>
          <!--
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
            -->
        </div>
      </div>
    </section>
  
  </div>
  <!--.container-fluid--> 
</div>
<!--.page-content--> 
<?php $this->load->view('layout/admin_js.php'); ?>
<script>

  //For Actual date_of_birth Date Format
  var birth_date = '<?php echo $main_order[0]['p_dob']; ?>';

  var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");

  $("#p_dob").val(date_of_birth);
  //End Actual date_of_birth Date Format

  //For Actual order_delivery_datetime Date Format
  var order_delivery_date='<?php echo $main_order[0]['order_delivery_datetime']; ?>'.split(" ");

  var order_ddate = moment(order_delivery_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");

  var order_format_date=order_ddate+" "+ order_delivery_date[1]+" "+order_delivery_date[2];
  //End Actual date_of_birth Date Format

  $("#order_delivery_datetime").val(order_format_date);

    $(function() {
     
      $('#p_dob').daterangepicker({
        singleDatePicker: true,
    showDropdowns: true,
    locale: 
    {
      format:'<?php echo $date_format[0]['option_value']; ?>'
    },
    maxDate:current_value,
        
      });
      /* ==========================================================================
      datepicker
       ========================================================================== */

      $('.datetimepicker-1').datetimepicker({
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

    function hospitaldetails(id)
    {
       var html='';
        var html1='';
        var hospital_id=id;
        $.ajax({
            type: "POST",
            url: '<?php echo base_url();?>Driver_cntrl/hospital_list',
            data: "hospital_id="+hospital_id,
            success: function(data){
              
               var result=$.parseJSON(data);
                  html1='<option value="">Select Ward</option>'
                $( result ).each(function(k,v ) 
                {
                    html1 +='<option value='+v['id']+'>'+v['hospital_ward_name']+'</option>';           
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
            url: '<?php echo base_url();?>Driver_cntrl/bed_list',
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

 function order_product()
 {
    var html='';
    var order_product=$("#order_product").val();
    $.ajax({
     type: "POST",
     url: '<?php echo base_url();?>Driver_cntrl/order_product',
     data:{order_product:order_product},
     success: function(data){
      
        var result=$.parseJSON(data);
        
         $( result ).each(function(k,v ) 
         {
            html +='<option value="'+v['product_name']+'"></option>';           
         });
        $("#products").empty().append(html);
      
     }
   }); 
 }

 var j=<?php echo $key; ?>;
 var sum=<?php echo sprintf ("%.2f",$total_rate,2); ?>;
     function product_details(e)
    {
       if(e.keyCode === 13)
       {
        e.preventDefault();
        var html ='';
        var html1='';
        var html2='';
      
       var product_id_array=[];
       var product_id=$("#order_product").val();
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
         $("#order_product").val('');
       }
       else if(product_quantity_update=="")
       {

          $.ajax({
            type: "POST",
            url: '<?php echo base_url();?>Driver_cntrl/product_list',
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
                 $("#order_product").val('');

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
               html+='<td id="product_rate_'+product_main_id+'"><input type="text" name="rate[]" id="rate_'+product_main_id+'" class="form-control product_rate" value="'+discount_value+'" onkeyup="rent_value(this,'+product_main_id+')" onkeypress="return validateFloatKeyPress(this,event);"></td>';
               html+='<td><input type="text" name="qty[]" id="qty_'+product_main_id+'" class="form-control quantity" value="'+qty+'" onkeyup="quantity_value(this,'+product_main_id+')" onkeypress="return onlyNumbers(event);"></td>';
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
            
            $("#total_item_amount").html(html1);
           
            //$("#total").html(sum.toFixed(2));
            $("#data").append(html);
            $("#order_product").val(''); 
            $("#products").html(html2);
             }
             
            },  
         });
       }
       else
       {
          
           $.ajax({
            type: "POST",
            url: '<?php echo base_url();?>Driver_cntrl/product_list',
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
                 $("#order_product").val('');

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
                html+='<td id="product_rate_'+product_main_id+'"><input type="text" name="rate[]" id="rate_'+product_main_id+'" class="form-control product_rate" value="'+product_rate+'" onkeyup="rent_value(this,'+product_main_id+')" onkeypress="return validateFloatKeyPress(this,event);"></td>';
               html+='<td><input type="text" name="qty[]" id="qty_'+product_main_id+'" class="form-control quantity" value="'+qty+'" onkeyup="quantity_value(this,'+product_main_id+')" onkeypress="onkeypress="return onlyNumbers(event);"></td>';
               html+='<td id="total_rent_'+product_main_id+'" class="discount_rate"><b>'+discount_rate.toFixed(2)+'</b></td>';
               html+='<td><div class="btn-group btn-group-sm" style="float: none;"><button type="button" data-id="'+j+'" id="minus_'+j+'" class="remove tabledit-delete-button btn btn-sm btn-default" style="float: none;"><span class="glyphicon glyphicon-trash"></span></button></div></td>';
           
             //sum+=+product_rate;
              sum+=-total_previous_value;
              sum+=+discount_rate.toFixed(2);
             });
            
             $("#total").html(sum.toFixed(2));

             $('#product_item_'+product_main_id_array).empty().append(html);
            
             $("#order_product").val(''); 
             $("#products").html(html2);
             }
              
            },  
         });
       }
        
     }
    }
 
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
            url: '<?php echo base_url();?>Driver_cntrl/hospital_product_list',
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

               
               html='<input type="text" name="rate[]" id="rate_'+product_main_id+'" class="form-control product_rate" value="'+discount_value+'" onkeyup="rent_value(this,'+product_main_id+')" onkeypress="return validateFloatKeyPress(this,event);">';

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
     url: '<?php echo base_url();?>Driver_cntrl/total_rent',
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
     url: '<?php echo base_url();?>Driver_cntrl/total_rent',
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

        $("#product_table_order tr").each(function(rowIndex) { 
          
            var after_id=$(this).find('td:eq(0)').html();
            if(current_id<after_id)
            {
                var actual_id=after_id-1;    
                $(this).find('td:eq(0)').html(actual_id);
            }

        });             
 });
//Status Value
      $("#status").on("click", function () { 
       
       if($(this).prop("checked") == true)
       {
         
           $("#status_id").val(1);

       }
       else
       {
        
           $("#status_id").val(0);

       }
     });


</script>
