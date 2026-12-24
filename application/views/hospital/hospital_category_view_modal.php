<div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close">X </button>
        <h4 class="modal-title" id="myModalLabel" rel="record">View Hospital Category<span class="label label-success"></span></h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-lg-12">
            <div class="col-lg-4"> <b>Hospital Category Name</b> </div>
            <div class="col-lg-8" style="margin-bottom:10px;">
              <fieldset class="form-group">
                <input type="text" class="form-control"  placeholder="Hospital Category Name" value="<?php echo $cat_tbl[0]['hospital_category_name'] ?>"  readonly >
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-4"> <b>Discount Method</b> </div>
            <div class="col-lg-8" style="margin-bottom:10px;">
              <fieldset class="form-group">
                <select id="method_name_add" name="method_name_add" class="select2 form-control" required="true" disabled="true">
                  <option value="">Select Discount Method</option>
                  <?php
                    foreach($Discount_Method_Array as $d_method)
                    {  
                      $selected=($cat_tbl[0]['hospital_discount_method_id'] == $d_method['id'])?"selected" : " ";
                      echo '<option value="'.$d_method['id'].'" '.$selected.'>'.$d_method['mehotd_name'].'</option>';
                    }
                  ?>
                </select>
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-4"> <b>Remarks</b> </div>
            <div class="col-lg-8" style="margin-bottom:10px;">
              <fieldset class="form-group">
                <textarea rows="4" class="form-control" style="min-width:270px;" placeholder="Remarks" name="remarks" id="remarks" readonly><?php echo $cat_tbl[0]['remarks']; ?></textarea>
              </fieldset>
            </div>
          </div>
          <div class="col-lg-12">
            <div class="col-lg-4"> <b>Status</b> </div>
            <div class="col-lg-8">
              <div class="checkbox-toggle -large">
                <?php if($cat_tbl[0]['status']==1){ ?>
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
      </div>
      <div class="modal-footer">
        
        <button class="btn btn-rounded btn-success hospital_category_edit_mdl" href="#" data-toggle="modal" data-target="#edit_<?php echo $cat_tbl[0]['id'] ?>" data-dismiss="modal" data-id="<?php echo $cat_tbl[0]['id'] ?>"><span class="glyphicon glyphicon-pencil"></span> Edit</button>

        <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close </button>
      </div>
    </div>
  </div>
