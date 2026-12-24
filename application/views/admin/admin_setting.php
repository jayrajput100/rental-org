<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>Setting</h4>
        </div>
        <div class="tbl-cell col-lg-10">
          
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
  <section class="card card-blue-fill ">
    <header class="card-header" role="tab" id="headingOne">Change setting  </header>
    <div  class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne"> 
      <div class="col-lg-12">
        <div class="row">
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <label class="form-label" >Date Picker Format</label>
                  <select id="date_format" name="date_format" class="form-control" >
                    <option <?php if($admin_setting[0]['option_value']=="Y-MM-DD"){ echo "Selected"; } else { echo ""; } ?> value="Y-MM-DD">yy-mm-dd - default</option>
                 
                  </select>
                </fieldset>
              </div>
              <div class="col-lg-8">
                <fieldset class="form-group">
                  <label class="form-label" >Bill Date</label>
                  <select id="bill_date" name="bill_date" class="form-control" onchange="bill_duration(this.value)">
                   
                     <?php for($i=1;$i<=31;$i++)
                           { ?>
                            <option <?php if($admin_setting[1]['option_value']==$i){ echo "Selected"; } else { echo ""; } ?> value="<?php echo $i ?>"><?php echo $i ?></option>

                         <?php } ?>
         
                  </select>
                </fieldset>
              </div>
              <div class="col-lg-4">
               <div id="bill_duration" style="margin-top: 39px;"></div> 
              </div>  
               <div class="col-lg-12">
                <fieldset class="form-group">
                  <label class="form-label" >Invoice Type</label>
                  <select id="invoice_type" name="invoice_type" class="form-control">
                    
                    <option <?php if($admin_setting[2]['option_value']=="ACCREC"){ echo "Selected"; } else { echo ""; } ?> value="ACCREC">ACCREC</option>
                    <option <?php if($admin_setting[2]['option_value']=="ACCPAY"){ echo "Selected"; } else { echo ""; } ?> value="ACCPAY">ACCPAY</option>
                    
        
                  </select>
                </fieldset>
              </div>
               <div class="col-lg-12">
                <fieldset class="form-group">
                  <label class="form-label" >Invoice Status</label>
                  <select id="invoice_status" name="invoice_status" class="form-control">
                    
                    <option <?php if($admin_setting[3]['option_value']=="DRAFT"){ echo "Selected"; } else { echo ""; } ?> value="DRAFT">DRAFT</option>
                    <option <?php if($admin_setting[3]['option_value']=="SUBMITTED"){ echo "Selected"; } else { echo ""; } ?> value="SUBMITTED">SUBMITTED</option>
                    <option <?php if($admin_setting[3]['option_value']=="DELETED"){ echo "Selected"; } else { echo ""; } ?> value="DELETED">DELETED</option>
                    <option <?php if($admin_setting[3]['option_value']=="AUTHORISED"){ echo "Selected"; } else { echo ""; } ?> value="AUTHORISED">AUTHORISED</option>
                    <option <?php if($admin_setting[3]['option_value']=="PAID"){ echo "Selected"; } else { echo ""; } ?>  value="PAID">PAID</option>
                    <option <?php if($admin_setting[3]['option_value']=="VOIDED"){ echo "Selected"; } else { echo ""; } ?> value="VOIDED">VOIDED</option>
                    
                  </select>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <label class="form-label" >Xero Consumer Key</label>
                   <input type="text" name="xero_consumer_key"  id="xero_consumer_key" value="<?php echo $admin_setting[4]['option_value'] ?>" class="form-control">
                </fieldset>
              </div>
               <div class="col-lg-12">
                <fieldset class="form-group">
                  <label class="form-label" > Xero Consumer Secret</label>
                   <input type="text" id="xero_consumer_secret" name="xero_consumer_secret" value="<?php echo $admin_setting[5]['option_value'] ?>" class="form-control">
                </fieldset>
              </div>
             <div class="col-lg-12">
                <fieldset class="form-group">
                  <label class="form-label" >Line Amount Type</label>
                  <select id="line_amount_type" name="line_amount_type" class="form-control">
                    
                    <option <?php if($admin_setting[3]['option_value']=="Exclusive"){ echo "Selected"; } else { echo ""; } ?>  value="Exclusive">Exclusive</option>
                    <option <?php if($admin_setting[3]['option_value']=="Inclusive"){ echo "Selected"; } else { echo ""; } ?>   value="Inclusive">Inclusive</option>
                    
                    <option <?php if($admin_setting[3]['option_value']=="NoTax"){ echo "Selected"; } else { echo ""; } ?>  value="NoTax">NoTax</option>
        
                  </select>
                </fieldset>
              </div>
            <div class="col-lg-12">
                <fieldset class="form-group">
                  <label class="form-label" >Invoice Prefix</label>
                   <input type="text" name="invoice_prefix" id="invoice_prefix" value="<?php echo $admin_setting[7]['option_value'] ?>" class="form-control">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <label class="form-label" >Hospital Payment Terms</label>
                   <input type="text" name="hospital_payment_terms" id="hospital_payment_terms" value="<?php echo $admin_setting[8]['option_value'] ?>" class="form-control">
                </fieldset>
              </div>
        
          <div class="col-lg-12">
           <fieldset class="form-group">
            <label class="form-label" >Default XERO Product </label>
             <select id="default_product_code"  class="select2 form-control" name="default_product_code" >
                <option value="none">None</option>
                <?php 
               
                foreach ($default_product as $key => $value) 
                { 
                  if($admin_setting[11]['option_value']==$value['Code'])
                    { ?>
                    
                    <option value="<?php echo $value['Code'] ?>" selected><?php echo $value['Name'] ?></option>        
                 <?php  }
                 else
                 { 
                  ?>
                   <option value="<?php echo $value['Code'] ?>"><?php echo $value['Name'] ?></option>
                <?php 
                   }
              } ?>  
              </select>
          </fieldset>
      </div>
      <div class="col-lg-12">
           <fieldset class="form-group">
            <label class="form-label" >Default Currency </label>
             <select id="default_currency_code"  class="select2 form-control" name="default_currency_code" >
                <option value="none">None</option>
                <?php 
               
                foreach ($currency as $key => $value) 
                { 
                  if($admin_setting[12]['option_value']==$value['currency_short_form'])
                    { ?>
                    
                    <option value="<?php echo $value['currency_short_form'] ?>" selected><?php echo $value['currency_name'] ?></option>        
                 <?php  }
                 else
                 { 
                  ?>
                   <option value="<?php echo $value['currency_short_form'] ?>"><?php echo $value['currency_name'] ?></option>
                <?php 
                   }
              } ?>  
              </select>
          </fieldset>
      </div>
      
        <div class="col-lg-2">
           <fieldset class="form-group">
            <button type="button" class="btn btn-success btn-block" id="submit">Save Changes</button>
          </fieldset>
      </div>
   
    </div>
    </section>
  
    
  </div>
  <!--.container-fluid--> 
</div>
<!--.page-content--> 
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
  $("#submit").click(function(){

      var date_format=$('#date_format').val();
      
      var bill_date=$('#bill_date').val();
      var invoice_type=$('#invoice_type').val();
      var invoice_status=$('#invoice_status').val();
      var xero_consumer_key=$('#xero_consumer_key').val();
      var xero_consumer_secret=$('#xero_consumer_secret').val();
      var line_amount_type=$('#line_amount_type').val();
      var invoice_prefix=$('#invoice_prefix').val();
      var hospital_payment_terms=$("#hospital_payment_terms").val();
      var purchases_account =$("#purchases_account").val();
      var sale_account_list =$("#sale_account_list").val();
      var default_product_code=$("#default_product_code").val();
      var default_currency_code=$("#default_currency_code").val();
      if(date_format=="")
      {
        swal({
              title: "Please Enter Date format!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
            });
      }
      else
      {
           $.ajax({
                   type: "POST",
                   url: "<?php echo base_url();?>Admin_cntrl/update_setting", 
                   data: {date_format_value:date_format,bill_date:bill_date,invoice_type:invoice_type,invoice_status:invoice_status,xero_consumer_key:xero_consumer_key,xero_consumer_secret:xero_consumer_secret,line_amount_type:line_amount_type,invoice_prefix:invoice_prefix,hospital_payment_terms:hospital_payment_terms,purchases_account:purchases_account,sale_account_list:sale_account_list,default_product_code:default_product_code,default_currency_code:default_currency_code},
                   success:function(data)
                   {   
                         swal({
                              title: "Format Change successfully!",
                              type: "success",
                              showConfirmButton: false,
                              timer: 1500
                              },

                            function(isConfirm)
                            {

                                 location.reload();

                            });
                          
                       
                   },
                   error:function(data)
                   {
                   }

                });
      }

  });
   $(document).ready(function() {
      
   var day=$("#bill_date").val();
   bill_duration(day);
    });

  function bill_duration(value)
  {
     $.ajax({
             type: "POST",
                   url: "<?php echo base_url();?>Admin_cntrl/bill_duration", 
                   data: 
                   { 
                    bill_date:value,
                   },
                   success:function(data)
                   {
                    var html=''
                    var result=$.parseJSON(data);
                    
                    $("#bill_duration").html("Bill Duration From : "+result['from_date']+" To :" +result['to_date']); 
                   },
                   error:function(data)
                   {

                   }
                   
     });
      
  }
</script>