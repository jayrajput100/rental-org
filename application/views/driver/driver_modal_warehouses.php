<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close"> <i class="font-icon-close-2"></i> </button>
      <h4 class="modal-title" id="myModalLabel">Warehouse Master</h4>
    </div>
    <div class="modal-body">
      <form method="post" enctype="multipart-form/data">
        <div class="row">
        <div class="col-lg-12" style="margin-bottom:10px;">
          <input type="hidden" name="id_<?php echo $driver_row[0]['id']; ?>" id="id_<?php echo $driver_row[0]['id']; ?>" value="<?php echo $driver_row[0]['id']; ?>">
          <div class="col-lg-4"> <b>Assign Warehouse</b> </div>
          <div class="col-lg-8">
            <select id="warehouse_name_<?php echo $driver_row[0]['id']; ?>" name="warehouse_name_<?php echo $driver_row[0]['id']; ?>" class="form-control" style="width:100%;" onChange="cabnumberdetails(this.value)">
              <option  value="">--Select Warehouse--</option>
              <?php foreach ($warehouse_data as $warehouse) { ?>
              <option <?php if($driver_row[0]['warehouse_id']==$warehouse['id']){ echo "Selected"; } else { echo ""; } ?> value="<?php echo $warehouse['id']; ?>"> <?php echo $warehouse['warehouse_name']; ?> </option>
              <?php } ?>
            </select>
          </div>
        </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">Close</button>
      <button type="button"  name="update_<?php echo $driver_row[0]['id']; ?>" id="update_<?php echo $driver_row[0]['id']; ?>" class="btn btn-rounded btn-primary">Save Changes</button>
    </div>
  </div>
</div>
<script type="text/javascript">

$( document ).on( "click", "#update_<?php echo $driver_row[0]['id']; ?>", function(e) 
{
  var id = $("#id_<?php echo $driver_row[0]['id']; ?>").val();
  
  var warehouse_name= $("#warehouse_name_<?php echo $driver_row[0]['id']; ?>").val();
 
  $.ajax(
  {
    type: "POST",
    url: "<?php echo base_url();?>Driver_cntrl/assign_warehouse", 
    data: {id:id,warehouse_name: warehouse_name},
    
    success:function(data)
    {
      if(data==2)
      {
        swal(
        {
          title: "Warehouse already assigned, Please change!!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        }); 
      }
      else
      {
        swal(
        {
          title: "Warehouse assigned successfully!!",
          text: "",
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
}); 
</script>