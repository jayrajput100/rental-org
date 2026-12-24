<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
      <h4 class="modal-title" id="myModalLabel">Product Barcode Update</h4>
    </div>
  <div class="modal-body">
    <form method="post" enctype="multipart-form/data">
      <div class="row">
            <input type="hidden" name="product_item_id" id="product_item_id_<?php echo $item_row['id']; ?>" value="<?php echo $item_row['id']; ?>">
            <div class="col-lg-4">
              <input type="text" name="product_barcode[]" id="product_barcode_<?php echo $item_row['id']; ?>" class="form-control product_barcode"  placeholder="Barcode / Serial" value="<?php echo $item_row['product_barcode']; ?>" >
              <span id="error2" style="color:red;"></span>
            </div>
            <div class="col-lg-4">
              <input type="text" class="form-control product_inc" name="product_inc[]" id="product_inc_<?php echo $item_row['id']; ?>" placeholder="Company INC" value="<?php echo $item_row['product_inc']; ?>" >
            </div>
            <div class="col-lg-4">
                <select id="warehouse_id_<?php echo $item_row['id']; ?>" name="warehouse_id[]" class="select2 form-control" >
                    <option value="-1">Warehouse--</option>
                    <?php foreach ($product_data3 as $warehouse) {?>
                    <option <?php if ($item_row['warehouse_id'] == $warehouse['id']) {echo "Selected";} else {echo "";}?> value="<?php echo $warehouse['id']; ?>"> <?php echo $warehouse['warehouse_name']; ?> </option>
                    <?php } ?>
                </select>
            </div>  
        
          
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" name="update" class="btn btn-rounded btn-success" id="update_barcode_<?php echo $item_row['id']; ?>">Update</button>
        <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
  <script>
  $( document ).on( "click", "#update_barcode_<?php echo $item_row['id']; ?>", function(e) 
  {
    var product_item_id=$("#product_item_id_<?php echo $item_row['id']; ?>").val();
    var product_barcode=$("#product_barcode_<?php echo $item_row['id']; ?>").val();
    var product_inc =$("#product_inc_<?php echo $item_row['id']; ?>").val();
    var warehouse_id=$("#warehouse_id_<?php echo $item_row['id']; ?>").val();

    if(product_barcode=="")
    {
      swal(
      {
        title: "Please enter product barcode!!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      });
      return true;
    }
    else if(warehouse_id=="-1")
    {
      swal(
      {
        title: "Please select warehouse!!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      });
      return true;
    }
    else
    {
        $.ajax(
        {
          type: "POST",
          url: "<?php echo base_url();?>Product_cntrl/update_product_barcode", 
          data: 
          {
            product_item_id:product_item_id,
            product_barcode:product_barcode,
            product_inc:product_inc,
            warehouse_id:warehouse_id
          },
          success:function(data)
          {
            var result=$.parseJSON(data);
           
            if(result==0)
            {
               swal(
                {
                  title: "Product barcode is already used, Please change",
                  type: "error",
                  confirmButtonClass: "btn-danger",
                  confirmButtonText: "Ok"
                });
            }
            else
            {
               swal(
                {
                  title: "Product Barcode Updated Successfully!!",
                  type: "success",
                  showConfirmButton: false,
                  timer: 1500
                },
                function(isConfirm)
                {
                   location.reload();
                });  
            }  
          },
          error:function(data) 
          {
           
          } 
        });   
    }  
  });  
  </script>  