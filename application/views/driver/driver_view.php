<?php
   if(!isset($driver_single_data[0]['id']))
       redirect(site_url('driver/index'));
   $json_value=$driver_single_data[0]['emergency_contact_detail'];
   $myarray=json_decode($json_value,TRUE);
   @$value=implode(",",$myarray[0]);
   $emergency_contact_detail=explode(",",$value);
?>
<div class="page-content">
  <header class="page-content-header"><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>View Driver # <?php echo $driver_single_data[0]['driver_first_name'].' '.$driver_single_data[0]['driver_last_name']; ?></h4>
        </div>
        <div class="tbl-cell col-lg-6 right">
          <form method="post" action="<?php echo base_url(); ?>driver/update">
           <input type="hidden" name="driver_id" id="driver_id" value="<?php echo $driver_single_data[0]['id']; ?>">
           <input type="hidden" name="all_menu_id" id="all_menu_id" value="29">
           <input type="hidden" name="all_parent_id" id="all_parent_id" value="27">
           <button type="submit" class="header-button btn btn-inline btn-secondary"  data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-pencil"></span> Edit Driver</button>
          </form>
        </div>
      </div>
  </header>

  <div class="container-fluid">
   <div class="row">
      <div class="col-lg-2">
       <div class="row">
          <div class="col-lg-12">
          <form id="uploadForm" method="post" enctype="multipart/form-data">
    
        <input type="hidden" name="status_id" id="status_id" value="1">
       
        
          <?php if($driver_single_data[0]['photo']==""){ ?>
    
            <img src="../asset/img/avatar-sign.png" style="width:250px;height:250px;padding:5px;border: 2px solid #00a8ff;border-radius: 10px;">
         
          <?php } else { ?>

            <img src="../<?php echo $driver_single_data[0]['photo']; ?>" style="width:250px;height:250px;padding:5px;border: 2px solid #00a8ff;border-radius: 10px;">
          
          <?php } ?>
    </form>
          </div>  
    </div>
  </div>
  
   <div class="col-lg-10">
  
  <section class="card card-blue-fill ">
    
      <header class="card-header">
        <div class="col-lg-6"> Driver Details </div>
        <div class="col-lg-6">
          <div class="right">
            Joining Date : <input type="text" name="order_created_datetime" id="order_created_datetime" value="" style="border:none;background:#00a8ff;color:#fff;" readonly>
          </div>
        </div>
      </header>

      <div class="card-block">

       <div class="row">
          
          <div class="col-lg-12">
          
          <div class="row">
          <div class="col-lg-12">
            <div class="form-group alert alert-info alert-border-left "> <strong>Driver Name: </strong>
               <?php echo $driver_single_data[0]['driver_first_name'].' '.$driver_single_data[0]['driver_last_name']; ?>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Date of Birth: </strong>
              <?php echo $driver_single_data[0]['driver_birth_date']; ?>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Contact No: </strong>
              <?php echo $driver_single_data[0]['contact_number']; ?>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Driving Licence No: </strong> <?php echo $driver_single_data[0]['license_number']; ?></div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Assign WareHouse: </strong>
                <?php foreach ($warehouse_data as $warehouse) 
                { 
                  if($driver_single_data[0]['warehouse_id']==$warehouse['id'])
                  { 
                    echo $warehouse['warehouse_name']; 
                  } 
                } ?>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Cab No: </strong>
              <?php echo $driver_single_data[0]['cab_number']; ?>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Driver Email: </strong> <?php echo $driver_single_data[0]['driver_email']; ?></div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="form-group alert alert-info alert-border-left "> <strong>Address: </strong>
               <?php echo $driver_single_data[0]['address']; ?>
            </div>
          </div>
        </div>
        <div class="row">
        <div class="col-lg-12">
          <div class="alert alert-warning alert-border-left   fade in" role="alert"> <strong>Remarks:</strong> <?php echo $driver_single_data[0]['remarks']; ?> </div>
        </div>
      </div>
          </div>
          
          </div>
    </div>
    </section>
  
  </div>
  
  </div>
    
  </div>
  <div class="container-fluid">
    <section class="card card-blue-fill ">
      <header class="card-header">
        <div class="col-lg-8">Emergency Contact Details</div>
        <div class="col-lg-4">
          <div class="right">
          </div>
        </div>
      </header>

      <div class="card-block">
        <div class="row">
          <div class="col-lg-12">
            <table id="driver_view_table" class="table table-bordered table-hover"  data-mobile-responsive="true">
              <thead>
                <tr>
                  <th>Name.</th>
                  <th>Mobile No.</th>
                  <th>Email</th>
                  <th>Address.</th>
                </tr>
              </thead>
              <tbody id="data">
                <tr>
                  <td><?php if(isset($emergency_contact_detail[0])){ echo $emergency_contact_detail[0]; } ?></td>
                  <td><?php if(isset($emergency_contact_detail[1])){  echo $emergency_contact_detail[1]; } ?></td>
                  <td><?php if(isset($emergency_contact_detail[2])){  echo $emergency_contact_detail[2]; } ?></td>
                  <td><?php if(isset($emergency_contact_detail[3])){  echo $emergency_contact_detail[3]; } ?></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </div>

  <div  class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne"> 
    
  </div>

</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script>
  // order_created_datetime start
  var order_created_date_time=new Date('<?php echo $driver_single_data[0]['date_created']; ?>');
  var created_newDate = new Date(order_created_date_time.getTime()+order_created_date_time.getTimezoneOffset()*60*1000);
  var offset = order_created_date_time.getTimezoneOffset() / 60;
  var hours = order_created_date_time.getHours()+1;

  created_newDate.setHours(hours - offset);
  var actual_created_date_time=moment(created_newDate).format('Y-MM-DD hh:mm:ss');
  $("#order_created_datetime").val(actual_created_date_time);
 // order_created_datetime end
</script>