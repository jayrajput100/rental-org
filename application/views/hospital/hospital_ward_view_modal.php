<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
      <h4 class="modal-title" id="myModalLabel">View Hospital Ward</h4>
    </div>
    <div class="modal-body">
      <form method="post" enctype="multipart-form/data">
        <div class="row">
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Ward Name</b> </div>
            <div class="col-lg-7" style="margin-bottom:10px;">
              <fieldset class="form-group">
                <input type="text" class="form-control" style="min-width:270px;" name="cat_name" id="cat_name" Placeholder="Primary Category" value="<?php echo $ward_tbl[0]['hospital_ward_name'] ?>"  readonly>
              </fieldset>
            </div>
          </div>
           <div class="col-lg-12">
            <div class="col-lg-5"> <b>Ward Code</b> </div>
            
            <div class="col-lg-7" style="margin-bottom:10px;">
              <fieldset class="form-group">
                <input type="text" class="form-control" style="min-width:270px;" name="sort_name_<?php echo $ward_tbl[0]['id']; ?>" id="sort_name_<?php echo $ward_tbl[0]['id']; ?>" Placeholder="Primary Category" value="<?php echo $ward_tbl[0]['sort_name'] ?>"  readonly>
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Remarks</b> </div>
            <div class="col-lg-7">
              <fieldset class="form-group">
                <textarea rows="4" class="form-control" style="min-width:270px;" placeholder="Remarks" name="remarks" id="remarks" readonly><?php echo $ward_tbl[0]['remarks']; ?></textarea>
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-5"> <b>Status</b> </div>
            <div class="col-lg-7">
              <div class="checkbox-toggle -large">
                <?php if($ward_tbl[0]['status']==1){ ?>
                <input type="checkbox" name="status" id="check-toggle-2" checked value="1" readonly>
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
     <button class="btn btn-rounded btn-success hospital_ward_edit_mdl" href="#" data-toggle="modal" data-target="#edit_<?php echo $ward_tbl[0]['id']; ?>" data-dismiss="modal" data-id="<?php echo $ward_tbl[0]['id']; ?>"><span class="glyphicon glyphicon-pencil"></span> Edit</button>
      <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
    </div>
  </div>
</div>
