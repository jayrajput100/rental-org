<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>View User</h4>
        </div>
        <div class="tbl-cell col-lg-10">
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
  <section class="card card-blue-fill ">
     <header class="card-header" role="tab" id="headingOne">
      <div class="col-lg-8"><h4>View User</h4></div>
      <div class="col-lg-4">
          <div class="right">
              <form method="post" action ="<?php echo base_url();?>hospitals/updateuser" >
                  <input type="hidden" name="id" value="<?php echo $Ward_User_Record[0]['id']; ?>" />
                  <button type="submit" class="header-button btn btn-inline btn-secondary"  data-toggle="modal" data-target=".bd-example-modal-lg2"><span class="glyphicon glyphicon-eye-open"></span> Edit User</button>
                </form>
          </div>
      </div>
     </header>
     <div id="" class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
    <div class="col-lg-12">
    <div class="row">
          <div class="col-lg-3">
            <fieldset class="form-group">
              <input type="hidden" name="my_id"  id="my_id" value="<?php print_r($Ward_User_Record[0]['id']) ?>">
              <input type="hidden" name="status_id" id="status_id" value="<?php echo $Ward_User_Record[0]['status']; ?>">
              <label class="form-label">Hospital</label>
              <select id="dd_hospital_id" class="form-control" disabled>
                <option value="">Select Hospital</option>
                <?php
                  foreach($Hospital_Record as $HCA)
                  {  
                    $selected=($Ward_User_Record[0]['hospital_id'] == $HCA['id'])?"selected" : " ";
                    echo '<option value="'.$HCA['id'].'" '.$selected.'>'.$HCA['hospital_name'].'</option>';
                  }
                ?>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label">Ward</label>
              <select id="dd_ward_id" class="form-control" disabled>
                <option selected="" value="0" >Select Ward</option>
                <?php
                $QURVAL=$Ward_User_Record[0]['hospital_id'];

                $Select = "select distinct(HWI.ward_id)as ward_id,HWT.hospital_ward_name as ward_name,hwi.hospital_id from    hospital_ward_items HWI,hospital_ward_tbl HWT where hwi.ward_id=HWT.id and hwi.hospital_id='$QURVAL'";
                  $query = $this->db->query($Select);
                  $Local_Query_Ary  = $query->result_array();
                  
                  foreach($Local_Query_Ary as $LQA)
                  {
                    $selected=($Ward_User_Record[0]['ward_id'] == $LQA['ward_id'])?"selected" : " ";
                    echo '<option value="'.$LQA['ward_id'].'" '.$selected.'>'.$LQA['ward_name'].'</option>';
                  }
                ?>
              </select>
            </fieldset>
          </div>
          
         <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label">User First Name</label>
              <input type="text" id="txt_user_first_name" name="txt_user_first_name" class="form-control"  placeholder="User First Name" value="<?php print_r($Ward_User_Record[0]['firstname']) ?>" disabled>
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset class="form-group">
              <label class="form-label">User Last Name</label>
              <input type="text" id="txt_user_last_name" name="txt_user_last_name"  class="form-control"  placeholder="User Last Name" value="<?php print_r($Ward_User_Record[0]['lastname']) ?>" disabled>
            </fieldset>
          </div>
        </div>
    <div class="row">
      <div class="col-lg-6">
        <fieldset class="form-group">
          <label class="form-label">Address</label>
          <input type="text" id="txt_user_address" name="txt_user_address" class="form-control"  placeholder="Address" value="<?php print_r($Ward_User_Record[0]['address']) ?>" disabled>
        </fieldset>
      </div>
      <div class="col-md-3">
        <div class="form-group">
          <label class="form-label">Date of Birth</label>
          <div class='input-group date'>
            <input id="txt_user_dob" name="txt_user_dob" type="text" class="form-control" disabled>
            <span class="input-group-addon"> <i class="font-icon font-icon-calend"></i> </span> </div>
        </div>
      </div>
      <div class="col-lg-3">
        <fieldset class="form-group">
          <label class="form-label">Contact Number</label>
          <div class="input-group">
            <div class="input-group-addon"> <span class="glyphicon glyphicon-earphone"></span> </div>
            <input type="text" id="txt_user_contact" name="txt_user_contact" class="form-control" placeholder="Contact Number" maxlength="10" value="<?php print_r($Ward_User_Record[0]['contact']) ?>" disabled>
          </div>
        </fieldset>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4">
        <fieldset class="form-group">
          <label class="form-label">User Email</label>
          <input type="text" id="txt_user_email" name="txt_user_email" class="form-control"  placeholder="User Email" value="<?php print_r($Ward_User_Record[0]['email']) ?>" disabled>
        </fieldset>
      </div>
      <!--<?php print_r($Ward_User_Record[0]['password']) ?>-->
      <div class="col-lg-4" disabled>
        <label >Password</label>
        <input id="mypass" type="password" class="form-control" value="********" disabled>
      </div>
      <div class="col-lg-4">
        <label class="form-label" >&nbsp;</label>
      </div>
    </div>
    <div class="form-group row">
      <div class="col-sm-12">
        <textarea rows="2" id="txt_user_remarks" name="txt_user_remarks" class="form-control" placeholder="Remarks" disabled><?php print_r($Ward_User_Record[0]['remarks']) ?></textarea>
      </div>
    </div>
  </div>
  <div class="col-lg-10">
    <div class="checkbox-toggle -large">
      <?php if($Ward_User_Record[0]['status']==1){ ?>
      <input type="checkbox" name="status" id="status_value" checked >
      <label for="status">Status</label>
     <?php } else { ?>
       <div class="col-lg-10">
         <div class="checkbox-toggle-large">
            <input type="checkbox" name="status" id="status_value">
            <label for="status">Status</label>
          </div>
        </div>
     <?php } ?>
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
  </script>

  

