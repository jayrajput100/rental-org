<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>Drivers</h4>
        </div>
        <div class="tbl-cell col-lg-6 right"> 
           <a href="<?php echo base_url()."driver/add"; ?>" class="header-button btn btn-inline btn-success"><i id="date-data" class="glyphicon glyphicon-plus-sign"></i> Add Driver</a>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
  
    <section class="card card-blue-fill">
    <header class="card-header"> List Drivers </header>
    
    <div class="card-block">
 
    <div class="table-responsive">

     <div class="exp_buttons" style="float:right;">    
        <a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_index_page', {type: 'excel',fileName:'Drivers',ignoreColumn:[0,9,10,11],title: 'Data export'});">  XLS </a>

        <a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_index_page',
                      {type: 'pdf',fileName:'Drivers',ignoreColumn:[0,9,10,11],
                        jspdf: {orientation: 'l',
                          margins: {right: 10, left: 10, top: 40, bottom: 40},
                          autotable: {styles: {fillColor: 'inherit',
                                               textColor: 'inherit',
                                               fillStyle: 'DF',
                                               lineColor: 200,
                                               lineWidth: 0.1},
                                      tableWidth: 'auto'}}});">PDF </a>
      </div>   
          <br><br>


    <table id="driver_index_page" class="display table table-bordered" cellspacing="0" width="100%">
      <thead>
        <tr>
          <th style="display: none;"></th>
          <th></th>
          <th>Driver Name</th>
          <th>Warehouse</th>
          <th>Cab No</th>
          <th>Mobile</th>
          <th>Email</th>
          <th>Job Status</th>
          <th>Status</th>
          <th style="display: none;"></th>
          <th style="display: none;"></th>
          <th>Active</th>
        </tr>
      </thead>
      <thead class="filters">
        <tr>
          <th style="display: none;"></th>
          <th ></th>
          <th ></th>
          <th ></th>
          <th ></th>
          <th ></th>
          <th ></th>
          <th ></th>
          <th ></th>
          <th style="display: none;"></th>
          <th style="display: none;"></th>
          <th ></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td colspan="10" class="dataTables_empty">loading data from server</td>
        </tr>
      </tbody>
    </table>
  </div>
  </div>
  </section>
</div>
</div>
<?php 
    $this->load->view('layout/admin_js.php');
    $this->load->view('driver/driver_user_js.php'); 
?>

<script type="text/javascript">
$( document ).on( "click", ".status_update", function(e)
{
  var Driver_Id=$(this).attr('data-id');
  <?php foreach($Check_Order_Table as $COT){ ?> 
  var COT_Driver_Id="<?php echo $COT['driver_id']; ?>";
  var COT_PickUp_Driver_Id="<?php echo $COT['pickup_driver_id']; ?>";

  if(Driver_Id==COT_Driver_Id || Driver_Id==COT_PickUp_Driver_Id)
  {  
    swal(
    {
      title: "Already allocated to Order!",
      text: "You Can't' Change Status.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
  var id           =  $("#delete_id_"+$(this).attr('data-id')).val();
  var status_field =  $("#status_"+$(this).attr('data-id')).val();
  if(status_field==1)
  {
    swal(
    {
      title:"Do you want to inactive it?",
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
        $.ajax(
        {
          type: "POST",
          url: "<?php echo base_url();?>Driver_cntrl/driver_status_update", 
          data: 
          {
            id:id, 
            status_field:status_field
          },
          success:function(data)
          {
            swal(
            {
              title: "Inactive!",
              text: "Driver is inactive.",
              type: "success",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm) 
            {
              location.reload();   
            }); 
          },
        });
      }
    });
  }   
  else if(status_field==0)
  {
    swal(
    {
      title:"Do you want to Active it?",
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
        $.ajax(
        {
          type: "POST",
          url: "<?php echo base_url();?>Driver_cntrl/driver_status_update", 
          data: 
          {
            id:id, 
            status_field:status_field
          },
          success:function(data)
          {
            swal(
            {
              title: "Active!",
              text: "Driver is active.",
              type: "success",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm) 
            {
              location.reload();   
            }); 
          },
        });
      }
    });
  } 
 }); 

$( document ).on( "click", ".delete", function(e) {
  var Driver_Id=$(this).attr("data-id");
    <?php foreach($Check_Order_Table as $COT){ ?> 
  var COT_Driver_Id="<?php echo $COT['driver_id']; ?>";
  var COT_PickUp_Driver_Id="<?php echo $COT['pickup_driver_id']; ?>";

  if(Driver_Id==COT_Driver_Id || Driver_Id==COT_PickUp_Driver_Id)
  {  
    swal(
    {
      title: "Already allocated to Order!",
      text: "You Can Not Delete this Driver.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
  swal(
  {
    title: "Are you sure?",
    text: "want to delete driver!!",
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

      $.ajax(
      {
        url: "<?php echo base_url(); ?>Driver_cntrl/driver_status_delete",
        type: "POST",
        data: 
        {
          "delete_id":Driver_Id
        },
        success: function (data) 
        {   
          if(data==0)
          {
            swal(
            {
              title: "Deleted!",
              text: "Driver is deleted",
              type: "success",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm) 
            {
              location.reload();
            });
          }
          else 
          {
            swal(
            {
              title: "Driver Can't Deleted!!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
            });     
          }  
        },
        error:function()
        {
          
        }
      });
    } 
  });
});
$( document ).on( "click", ".discharge", function(e) {    

  var Driver_Id=$(this).attr("data-id");
  <?php foreach($Check_Order_Table as $COT){ ?> 
  var COT_Driver_Id="<?php echo $COT['driver_id']; ?>";
  var COT_PickUp_Driver_Id="<?php echo $COT['pickup_driver_id']; ?>";

  if(Driver_Id==COT_Driver_Id || Driver_Id==COT_PickUp_Driver_Id)
  {  
    swal(
    {
      title: "Already allocated to Order!",
      text: "You Can Not Delete this Driver.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
  
  swal(
  {
    title: "Are you sure?",
    text: "want to discharge warehouse!!",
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
     

      $.ajax(
      {
        url: "<?php echo base_url(); ?>Driver_cntrl/driver_discharge",
        type: "POST",
        data: 
        {
          delete_id:Driver_Id,
        },
        success: function (data) 
        { 
          swal(
          {
            title: "Warehouse Discharge!",
            text: "",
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
//ending crop image section code 
</script> 

<script type="text/javascript">
var oTable;

$(document).ready(function () 
{
  oTable =   $('#driver_index_page').dataTable(
  {
    "sDom": 'lfrtipT',
    "aaSorting": [[0, "desc"]],
    "aLengthMenu":[[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
    'bProcessing': true, 
    "bServerside": true,
    "sPaginationType":'full_numbers',
    "responsive": true,
    "scrollX": true,
    "bFilter": true,
    "bSortCellsTop": true,
    "iDisplayLength": 15,
    
    "oLanguage": 
    {
      "sProcessing": "<img src='<?= base_url() ?>asset/img/loaderIcon.gif'>",
      "deferLoading": 57,
    },
    
    'sAjaxSource': '<?php echo base_url() . 'Driver_serverside_cntrl/fetch_driver_index_admin'; ?>',
    'fnServerData': function (sSource, aoData, fnCallback) 
    {
      $.ajax(
      {
        'dataType': 'json',
        'type': 'POST',
        'url': sSource,
        'data': aoData,
        'success': fnCallback});
      },
      
      "aoColumns":[
                  {"mRender": '',"sClass":'hide',"bSearchable": false}, 
                  {"mRender": Display_Driver_Image,"bSearchable": false},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": Available_or_not_Status},
                  {"mRender": Active_Inactive_Status,"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false}, 
                  {"mRender": '',"sClass":'hide',"bSearchable": false}, 
                  {"mRender": action_driver_index_admin,"bSearchable": false}
                  ],
    })
    
    .dtFilter([
      {column_number: 2, filter_default_label: "Search Driver", filter_type: "text", data: []},
      {column_number: 3, filter_default_label: "Search WareHouse", filter_type: "text", data: []},
      {column_number: 4, filter_default_label: "Search Cab.No", filter_type: "text", data: []},
      {column_number: 5, filter_default_label: "Search Mobile", filter_type: "text", data: []},
      {column_number: 6, filter_default_label: "Search E-Mail", filter_type: "text", data: []},
      {column_number: 7, filter_default_label: "All",filter_type: "select", data:['Available','Not Available'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'},
      {column_number: 8, filter_default_label: "All",filter_type: "select", data: ['Active','Inactive'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'}
      ], "header")
  });   
</script>
