<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>View Ward User</h4>
          <span class="label label-primary"><?php print_r($Ward_User_Record[0]['firstname'].' '.$Ward_User_Record[0]['lastname']) ?></span>
          <?php if($Ward_User_Record[0]['status']==1){ ?>
          <span class="label label-success">Active</span>
          <?php } else { ?>
          <span class="label label-danger">Inactive</span>
          <?php } ?>
        </div>
        <div class="tbl-cell col-lg-6 right">
          <form method="post" action ="<?php echo base_url();?>warduser/update" >
           <input type="hidden" name="id" value="<?php echo $Ward_User_Record[0]['id']; ?>" />
          <input type="hidden" name="hospital_id" id="hospital_id" value="<?php echo $Ward_User_Record[0]['hospital_id']; ?>" />
          <input type="hidden" name="all_menu_id" id="all_menu_id" value="51"><input type="hidden" name="all_parent_id" id="all_parent_id" value="30">
           <button type="submit" class="header-button btn btn-inline btn-secondary"  data-toggle="modal" data-target=".bd-example-modal-lg2"><span class="glyphicon glyphicon-pencil"></span> Edit User</button>
          </form>
        </div>
    </div>
  </header>
  <!-- Start from here-->
  <div class="container-fluid">
    <section class="card card-blue-fill ">
    
      <header class="card-header">
        <div class="col-lg-8"> Ward User Details </div>
        <div class="col-lg-4">
          <div class="right">
           Joining Date :  <input type="text" name="order_created_datetime" id="order_created_datetime" value="" style="border:none;background:#00a8ff;color:#fff;" readonly>
          </div>
        </div>
      </header>

      <div class="card-block">
        <div class="row">
          <div class="col-lg-12">
            <div class="form-group alert alert-info alert-border-left "> <strong>Ward User Name: </strong>
               <?php print_r($Ward_User_Record[0]['firstname'].' '.$Ward_User_Record[0]['lastname']) ?>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Hospital Name: </strong>
              <?php echo $Ward_User_Record[0]['hospital_name']." (".$Ward_User_Record[0]['htsort_name'].")"; ?>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Ward Name: </strong>
              <?php echo $Ward_User_Record[0]['hospital_ward_name']." (".$Ward_User_Record[0]['hwtsort_name'].")" ?>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Date of Birth: </strong>
              <?php echo $Ward_User_Record[0]['dob']; ?>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>MRN: </strong>
              <?php print_r($Ward_User_Record[0]['contact']) ?>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Email: </strong>
              <?php print_r($Ward_User_Record[0]['email']) ?>
            </div>
          </div>
          <div class="col-lg-4">
          </div>
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="form-group alert alert-info alert-border-left "> <strong>Address: </strong>
              <?php print_r($Ward_User_Record[0]['address']) ?>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="alert alert-warning alert-border-left   fade in" role="alert"> <strong>Remarks:</strong>
              <?php print_r($Ward_User_Record[0]['remarks']) ?>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>

<script type="text/javascript">
  var birth_date = '<?php echo $Ward_User_Record[0]['dob']; ?>';
  var date_of_birth = moment(birth_date, "YYYY-MM-DD").format("<?php echo $date_format[0]['option_value']; ?>");

  $("#txt_user_dob").val(date_of_birth);
    $(function() {
      
      $('#txt_user_dob').daterangepicker({
       singleDatePicker: true,
    showDropdowns: true,
    locale: 
    {
      format:'<?php echo $date_format[0]['option_value']; ?>'
    },
    maxDate:current_value,
      });

     
    });


  // order_created_datetime start
  var order_created_date_time=new Date('<?php echo $Ward_User_Record[0]['date_created']; ?>');
  var created_newDate = new Date(order_created_date_time.getTime()+order_created_date_time.getTimezoneOffset()*60*1000);
  var offset = order_created_date_time.getTimezoneOffset() / 60;
  var hours = order_created_date_time.getHours()+1;

  created_newDate.setHours(hours - offset);
  var actual_created_date_time=moment(created_newDate).format('Y-MM-DD hh:mm:ss');
  $("#order_created_datetime").val(actual_created_date_time);
 // order_created_datetime end

  </script>