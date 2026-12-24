<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-2">
        <h4>Cancel Orders</h4>
      </div>
      <div class="tbl-cell col-lg-10 right">
          <a href="<?php echo base_url(); ?>order/pendinglist" class="btn btn-secondary btn-sm"><i class="glyphicon glyphicon-list"></i> Pending Orders </a>
          <a href="<?php echo base_url(); ?>order/onroutelist" class="btn btn-info btn-sm"><i class="glyphicon glyphicon-list"></i> On Route</a>
          <a href="<?php echo base_url(); ?>order/onrentlist" class="btn btn-primary btn-sm"><i class="glyphicon glyphicon-list"></i> On Rent</a>
          <a href="<?php echo base_url(); ?>order/faultlist" class="btn btn-warning btn-sm"><i class="glyphicon glyphicon-list"></i> Fault Orders</a>
          <a href="<?php echo base_url(); ?>order/pickuplist" class="btn btn-secondary-outline btn-sm"><i class="glyphicon glyphicon-list"></i> Pickup Orders</a>
          <a href="<?php echo base_url(); ?>order/completedlist" class="btn btn-success btn-sm"><i class="glyphicon glyphicon-list"></i> Completed Orders</a>
      </div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
	  <header class="card-header">
	   All Orders
    </header>
    
    <div class="card-block">                         
      <table id="example" class="display table table-bordered" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Order #</th>
            <th>Order<br>Date</th>
            <th>Cancel<br>Date</th>
            <th>Hospital Name</th>
            <th>Ward</th>
            <th>Bed</th>
            <th width="10%">Action</th>
          </tr>
        </thead>
        <tfoot>
          <tr>
            <th>Order #</th>
            <th>Order<br>Date</th>
            <th>Cancel<br>Date</th>
            <th>Hospital Name</th>
            <th>Ward</th>
            <th>Bed</th>
            <th>Action</th>
          </tr>
        </tfoot>
        <tbody>
        <?php foreach ($order_list as $key => $order_row) 
        { 
        ?>
       <tr>
        <td><?php echo $order_row['id']; ?></td>
        <td><?php echo $order_row['order_datetime']; ?></td>
        <td><?php echo $order_row['order_datetime']; ?></td>
        <td><?php echo $order_row['hospital_name']; ?></td>
        <td><?php echo $order_row['hospital_ward_name']; ?></td>
        <td><?php echo $order_row['bed_name']; ?></td>
        <td>
          <input type="hidden" name="delete_id_<?php echo $order_row['id']; ?>" id="delete_id_<?php echo $order_row['id']; ?>" value="<?php echo $order_row['id']; ?>">
          <div class="dropdown dropdown-typical">
            <a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a>
          
          <div class="dropdown-menu" aria-labelledby="dd-header-form-builder">
            <form method="post" action="<?php echo base_url(); ?>order/view" target="_self">
              <input type="hidden" name="order_id" id="order_id" value="<?php echo $order_row['id']; ?>">
              <input type="hidden" name="hospital_id" id="hospital_id" value="<?php echo $order_row['hospital_id']; ?>">
              <input type="hidden" name="ward_id" id="ward_id" value="<?php echo $order_row['ward_id']; ?>">
              <button class="dropdown-item" type="submit"><span class="glyphicon glyphicon-eye-open"></span> View Order</button>
            </form>
            <!--<a class="dropdown-item" href="#" ><span class="glyphicon glyphicon-repeat"></span> Restore Order</a>-->
            
            <a class="dropdown-item" href="#"  data-toggle="modal" id="RestoreOrder_<?php echo $order_row['id'] ?>"><span class="glyphicon glyphicon-repeat"></span> Restore Order</a>
            
            <div class="dropdown-divider"></div>
              <a class="dropdown-item swal-btn-warning" href="#" data-toggle="modal" id="delete_<?php echo $order_row['id'] ?>"><span class="glyphicon glyphicon-trash"></span> Delete Order</a> 
            </div>
          </div>
        </td>
      </tr>
      <?php } ?>          
      </tbody>
    </table>
  </div>
</section>
</div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>

<script type="text/javascript">

<?php foreach ($order_list as $key => $order_row) {  ?>

//---Start-----------Restore-Order--------------------------------------
$( document ).on( "click", "#RestoreOrder_<?php echo $order_row['id']; ?>", function(e) {

  swal(
  {
    title: "Are you sure?",
    text: "want to Restore Order!!",
    type: "warning",
    showCancelButton: true,
    confirmButtonClass: "btn-success",
    confirmButtonText: "Yes",
    cancelButtonText: "No",
    closeOnConfirm: false,
    closeOnCancel: true
  },
  function(isConfirm) 
  {
    if (isConfirm) 
    {
      var order_id=$("#delete_id_<?php echo $order_row['id']; ?>").val();
      
      $.ajax(
      {
        url: "<?php echo base_url(); ?>Order_cntrl/Restore_Order",
        type: "POST",
        data: 
        {
          "order_id":order_id
        },
        success: function (data) 
        { 
          swal(
          {
            title: "Order Restore!",
            text: "Your order is Restored",
            type: "success",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm) 
          {
            location.reload();
          });
        },
        error:function()
        {
          
        }
      });
    } 
  });
});
//---End-----------Restore-Order--------------------------------------

//--------------- start delete -------------------
$( document ).on( "click", "#delete_<?php echo $order_row['id']; ?>", function(e) {

      swal({
             title: "Are you sure?",
              text: "want to delete orders!!",
              type: "warning",
              showCancelButton: true,
              confirmButtonClass: "btn-success",
              confirmButtonText: "Yes",
              cancelButtonText: "No",
              closeOnConfirm: false,
              closeOnCancel: true
            },
            function(isConfirm) 
            {
              if (isConfirm) 
              {
                  var delete_id=$("#delete_id_<?php echo $order_row['id']; ?>").val();
                    $.ajax({
                          url: "<?php echo base_url(); ?>Order_cntrl/order_delete",
                          type: "POST",
                          data: {"delete_id":delete_id},
                          //dataType:"HTML",
                          success: function (data) 
                          { 

                              swal({
                                title: "Deleted!",
                                text: "record is removed.",
                                type: "success",
                                showConfirmButton: false,
                                timer: 1500
                              },

                              function(isConfirm) 
                              {
                                
                                 location.reload();

                              });
                              
                          },
                          error:function()
                          {
                          }
                        });
                        //end ajax

              } 
            });

});
//--------------- end delete ---------------------

<?php } ?>

</script>
