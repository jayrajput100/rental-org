<?php 
if(!isset($Hospital_Main[0]['id']))
      redirect(site_url('hospital/index'));
?>
<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>View Hospital</h4>
          <span class="label label-primary"><?php print_r($Hospital_Main[0]['hospital_name']) ?></span>
          <?php if($Hospital_Main[0]['status']==1){ ?>
          <span class="label label-success">Active</span>
          <?php } else { ?>
          <span class="label label-danger">Inactive</span>
          <?php } ?>
        </div>
        <div class="tbl-cell col-lg-6">
          <div class="right">
            <form method="post" action ="<?php echo base_url();?>hospital/update" style="display: inline-block;" >
              <input type="hidden" name="id" value="<?php echo $Hospital_Main[0]['id']; ?>" />
              <input type="hidden" name="all_menu_id" id="all_menu_id" value="11">
              <input type="hidden" name="all_parent_id" id="all_parent_id" value="10">
              <button type="submit" class="header-button btn btn-inline btn-secondary" data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-pencil"></span> Edit Hospital</button>
            </form>
            <a href="<?php echo base_url()."hospital/index"; ?>" class="btn btn-primary right"><i class="glyphicon glyphicon-list"></i> List All Hospitals</a> </div>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill ">
      <header class="card-header" role="tab" id="headingOne">
        <div class="col-lg-6">Hospital Details</div>
        <div class="col-lg-6">
          <div class="right">
          Date Created :  <input type="text" name="order_created_datetime" id="order_created_datetime" value="" style="border:none;background:#00a8ff;color:#fff;" readonly>
          </div>
        </div>
      </header>
      <div class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
        <div class="row ">
          <div class="col-lg-6">
            <div class="form-group alert alert-info alert-border-left "> <strong>Hospital Name:</strong> <?php echo $Hospital_Main[0]['hospital_name']; ?> </div>
          </div>
           <div class="col-lg-6">
            <div class="form-group alert alert-info alert-border-left "> <strong>Hospital Sort Name:</strong> <?php echo @$Hospital_Main[0]['sort_name']; ?> </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Hospital Category:</strong>
              <?php foreach ($Hospital_Category_Array as $HCA) { ?>
              <?php if($Hospital_Main[0]['hospital_category_id'] == $HCA['id']){ echo  $HCA['hospital_category_name'];} ?>
              <?php } ?>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Payment Terms:</strong> <?php echo $Hospital_Main[0]['payment_terms']; ?> Days </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Invoice Terms:</strong>
              <?php if($Hospital_Main[0]['invoice_terms']=="H"){ echo "Hospital Wise"; }  ?>
              <?php  if($Hospital_Main[0]['invoice_terms']=="W"){ echo "Ward Wise"; } ?>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="form-group alert alert-info alert-border-left "> <strong>Address:</strong> <?php echo $Hospital_Main[0]['address']; ?> </div>
          </div>
          <div class="col-lg-12">
            <div class="alert alert-warning alert-border-left   fade in" role="alert"> <strong>Remarks:</strong> <?php echo $Hospital_Main[0]['remarks']?> </div>
          </div>
        </div>
      </div>
    </section>
     <?php 
      $localwarditemarray= array();
      $ward_data = json_decode($Hospital_Main[0]['ward_json']);
      if(is_array($ward_data))
      { ?>
        <section class="card card-blue-fill ">
          <header class="card-header" role="tab" id="headingOne">
            <div class="col-lg-8">Ward Details</div>
            <div class="col-lg-4"> </div>
          </header>
          <div class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
           
            <?php  
              foreach ($ward_data as $key => $Get_Ward_Data) 
              { 
              ?>
            <div class="col-lg-12">
              <div class="row alert alert-info alert-border-left" id="discount_row_<?php echo $key; ?>">
                <div class="col-lg-12">
                  <?php foreach ($Ward_Array as $WA) { ?>
                  <?php if($Get_Ward_Data->ward_id == $WA['id']){ echo  $WA['hospital_ward_name'];} ?>
                  <?php } ?>
                  ( <?php echo $Get_Ward_Data->no_of_beds; ?> Beds ) </div>
                <div class="col-lg-12">
                  <div id="Ward_Dyn_Tbl<?php echo $key; ?>" >
                    <?php
                  foreach($Ward_Items_Array as $WI)
                  {  
                    if($Get_Ward_Data->ward_id == $WI['ward_id'])
                    {
                ?>
                    <span class="label label-warning "><?php echo $WI['bed_name']; ?></span>
                    <?php 
                    }
                  }
                ?>
                  </div>
                </div>
              </div>
            </div>
            <?php } ?>
          </div>
        </section>
      <?php } ?>
    <section class="card card-blue-fill ">
      <header class="card-header" role="tab" id="headingOne">
        <div class="col-lg-8">Admin Details</div>
        <div class="col-lg-4"> </div>
      </header>
      <div class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
        <div class="row">
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Name:</strong> <?php echo $Hospital_Admin[0]['hospital_admin_fname']; ?> <?php echo $Hospital_Admin[0]['hospital_admin_lname']; ?></div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Contact Number:</strong> <?php echo $Hospital_Admin[0]['hospital_admin_contact']; ?> </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Email:</strong> <?php echo $Hospital_Admin[0]['hospital_admin_email']; ?> </div>
          </div>
        </div>
      </div>
    </section>
    <section class="card card-blue-fill ">
      <header class="card-header" role="tab" id="headingOne">
        <div class="col-lg-8">Contact Person Details</div>
        <div class="col-lg-4"> </div>
      </header>
      <div class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
        <table id="hospitalcontactlist" class="table table-striped table-bordered display nowrap" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th>Name</th>
              <th>Designation</th>
              <th>Email</th>
              <th>Mobile</th>
            </tr>
          </thead>
          <tbody>
            <?php  
            $Contact_data = json_decode($Hospital_Main[0]['contact_json']); 
            foreach ($Contact_data as $Get_Contct) 
            { ?>
            <tr>
              <td ><?php echo $Get_Contct->firstname; ?> <?php echo $Get_Contct->lastname; ?></td>
              <td ><?php echo $Get_Contct->designation; ?></td>
              <td><?php echo $Get_Contct->email; ?></td>
              <td ><?php echo $Get_Contct->mobile; ?></td>
            </tr>
            <?php }?>
          </tbody>
        </table>
      </div>
    </section>
    <section class="card card-blue-fill ">
      <header class="card-header" role="tab" id="headingOne">
        <div class="col-lg-8">Hospital Invoice</div>
        <div class="col-lg-4"> </div>
      </header>
      <div class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
        <table id="hospitalcontactlist" class="table table-striped table-bordered display nowrap" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th>Sr No.</th>
              <th>Invoice Number</th>
              <th>Invoice Date</th>
              <th>Invoice Due Date</th>
              <th>Sub Total</th>
              <th>Tax Amount</th>
              <th>Grand Total</th>
              <th>Actions</th>

            </tr>
          </thead>
          <tbody>
            <?php

           $i=1;
            foreach ($List_Invoice as $invoice) 
            { 
               $inv_date = date_create($invoice['invoice_date']);
               $inv_due_date=date_create($invoice['invoice_duedate']);  
              ?>
            <tr>
              <td><?php  echo $i++; ?></td>
              <td><?php  echo $invoice['invoice_no'] ?></td>
              <td><?php  echo date_format($inv_date,"d/m/Y") ?></td>
              <td><?php  echo date_format($inv_due_date,"d/m/Y")?></td>
              <td><?php  echo $invoice['subtotal'] ?></td>
              <td><?php  echo $invoice['r_tax_amount'] ?></td>
              <td><?php  echo $invoice['grand_total'] ?></td>
              <td>
                
                <form method="post" action="<?php echo base_url(); ?>hospital/view_invoice" target="_self" id="frm<?php echo $invoice['id']; ?>" >
                  <input type="hidden" name="invoice_id" id="invoice_id" value="<?php echo $invoice['id']; ?>">
                  
                

                  <button class="dropdown-item" type="submit"><span class="glyphicon glyphicon-eye-open"></span> View Invoice</button>
                </form></td>
            </tr>
            <?php }?>
          </tbody>
        </table>
      </div>
    </section>


  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script>
 // order_created_datetime start
  var order_created_date_time=new Date('<?php echo $Hospital_Main[0]['date_created']; ?>');
  var created_newDate = new Date(order_created_date_time.getTime()+order_created_date_time.getTimezoneOffset()*60*1000);
  var offset = order_created_date_time.getTimezoneOffset() / 60;
  var hours = order_created_date_time.getHours()+1;

  created_newDate.setHours(hours - offset);
  var actual_created_date_time=moment(created_newDate).format('Y-MM-DD hh:mm:ss');
  $("#order_created_datetime").val(actual_created_date_time);
  // order_created_datetime end
</script>