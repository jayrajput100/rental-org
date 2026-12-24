<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
      <h4 class="modal-title" id="myModalLabel">Warehouse Master</h4>
    </div>
    <div class="modal-body">
      <form method="post" enctype="multipart-form/data">
        <div class="row">
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Warehouse Name</b> </div>
            <div class="col-lg-7" style="margin-bottom:10px;">
              <fieldset class="form-group">
                <input type="text" class="form-control" style="min-width:270px;" name="warehouse_name" id="warehouse_name" Placeholder="Please Enter Warehouse Name" value="<?php echo $warehouse[0]['warehouse_name']; ?>" readonly onkeypress="return onlyAlphaNumeric(event)">
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Cab Number</b> </div>
            <div class="col-lg-7" style="margin-bottom:10px;">
              <fieldset class="form-group">
                <input type="text" class="form-control" style="min-width:270px;"  name="cab_number" id="cab_number" Placeholder="Please enter cab number" value="<?php echo $warehouse[0]['cab_number']; ?>" readonly onkeypress="return onlyAlphaNumeric(event)" maxlength="20">
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Warehouse Address</b> </div>
            <div class="col-lg-7" style="margin-bottom:10px;">
              <fieldset class="form-group">
                <input type="text" class="form-control" style="min-width:270px;"  name="warehouse_address" id="warehouse_address" Placeholder="Please Enter warehouse address" value="<?php echo $warehouse[0]['warehouse_address']; ?>" readonly>
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Remarks</b> </div>
            <div class="col-lg-7">
              <fieldset class="form-group">
                <textarea rows="4" class="form-control" style="min-width:270px;"  placeholder="Please enter remarks" name="remarks" id="remarks" readonly><?php echo $warehouse[0]['remarks']; ?></textarea>
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Status</b> </div>
            <div class="col-lg-7">
              <div class="checkbox-toggle -large">
                <?php if($warehouse[0]['status']==1){ ?>
                <input type="checkbox" name="status" id="check-toggle-2" checked  readonly>
                <label for="check-toggle"></label>
                <?php } else { ?>
                <input type="checkbox" name="status" id="check-toggle-2" readonly >
                <label for="check-toggle"></label>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
    
    <button class="btn btn-rounded btn-success warehouse_edit_mdl" id="myBtn_<?php echo $warehouse[0]['id']; ?>" href="#" data-toggle="modal" data-target="#edit_<?php echo $warehouse[0]['id']; ?>" data-dismiss="modal" data-id="<?php echo $warehouse[0]['id']; ?>"><span class="glyphicon glyphicon-pencil"></span> Edit</button>
        
    <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close </button>
    </div>
  </div>
</div>