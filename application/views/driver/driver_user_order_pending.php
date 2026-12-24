
<div class="page-content">
<header class="page-content-header">
<div class="tbl">
  <div class="tbl-row">
    <div class="tbl-cell col-lg-4">
      <h4>Pending Delivery Orders</h4>
    </div>
  </div>
</div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      Pending Delivery Orders List
    </header>
   
    <div class="card-block">
      <div class="table-responsive">
        <!--<div class="exp_buttons" style="float:right;">    
           
           <a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_user_order_pending', {type: 'excel',fileName:'Driver Pending Order',ignoreColumn:[0,11,12,13,14]});">  XLS </a>
           
           <a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_user_order_pending',
           {type: 'pdf',fileName:'Driver Pending Order',ignoreColumn:[0,11,12,13,14],jspdf: {orientation: 'l',margins: {right: 10, left: 10, top: 40, bottom: 40},autotable: {styles: {fillColor: 'inherit',textColor: 'inherit',fillStyle: 'DF',lineColor: 200,lineWidth: 0.1},
           tableWidth: 'auto'}}});">PDF </a>
    </div>
    <br>
    <br>-->
    <table id="driver_user_order_pending" class="display table table-bordered" cellspacing="0" width="100%">
    <thead>
      <tr>
          <th style="display:none;"></th>
              <th>Order #</th>
              <th>Order Date</th>
             
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th>Hospital Name</th>
              <th>Ward</th>
              <th>Bed</th>
              <th>Patient</th>
              <th>MRN</th>
              <th>Ordering Person</th>
              <th>Item Name</th>
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th>Action</th>
      </tr>
    </thead>
    <thead class="filters">
      <tr>
              <th style="display:none;"></th>
              <th></th>
              <th></th>
           
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th></th>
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

$( document ).on( "click", ".accept_order", function(e) 
{
  var order_id=$(this).attr('data-id');
  var driver_available="<?php print_r($driver_available); ?>";
  var warehouse_name="<?php echo $_SESSION['drivers']['warehouse_name']; ?>";
  if(warehouse_name=="")
  {
    swal({
      title: "Order Not Accepted!",
      text: "Warehouse Not Found",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(driver_available==0)
  {
    swal({
      title: "Driver Not Available!",
      text: "Order Not Accepted",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else
  {
      $.ajax({
        url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
        type: "POST",
        data: 
        {
          "id":order_id
        },
        success: function (data) 
        {
            if(data==0)
            {
              swal(
                {
                  title: "Order Not Found!",
                  type: "error",
                  showConfirmButton: false,
                  timer: 1500
                },
                function(isConfirm)
                {
                  location.reload();
                }
              );
            }
            else
            {
              swal(
              {
                title: "Are you sure?",
                text: "want to accept order!!",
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
                    url: "<?php echo base_url(); ?>Driver_cntrl/Get_Order_Accepted",
                    type: "POST",
                    data: 
                    {
                      "order_id":order_id
                    },
                    success: function (data) 
                    { 
                      
                      data=$.parseJSON(data);
                    
                      if(data==1)
                      {
                        //--Start-------is confirm allocation-----------------------------------
                        swal(
                        {
                          title: "Are you sure?",
                          text: "Items are not available in your warehouse !",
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
                              url: '<?php echo base_url();?>Driver_cntrl/Get_Order_Accepted_Confirm',
                              data:
                              {
                                "order_id":order_id
                              },
                              success: function (data) 
                              { 
                                swal(
                                {
                                  title: "Order Accept!",
                                  text: "Your order accepted",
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
                        //--End-------is confirm allocation-----------------------------------
                      }
                      else
                      {
                        
                        swal(
                        {
                          title: "Order Accepted!",
                          text: "Your order accepted",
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
                    error:function()
                    {
                      
                    }
                  });
                } 
              });
            }
        }
    });
  }
});
</script>

<script>
var oTable;
$(document).ready(function () 
{
  oTable =   $('#driver_user_order_pending').dataTable(
  {
   "sDom": 'lfrtipT',
    "aaSorting": [[0, "desc"]],
    "aLengthMenu":[[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
    'bProcessing': true, 
    "bServerside": true,
    "sPaginationType":"full_numbers",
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
    
    'sAjaxSource': '<?php echo base_url() . 'Driver_serverside_cntrl/fetch_driver_user_pending_order'; ?>',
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
                  {"mRender":'',"sClass":'hide',"bSearchable": false},
                  {"mRender":driver_user_pending,"sType": "natural"},
                  {"mRender": order_alldatetime},
                 
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},  
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},  
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender":'',"sClass":'hide',"bSearchable": false},
                  {"mRender":'',"sClass":'hide',"bSearchable": false},
                  {"mRender":'',"sClass":'hide',"bSearchable": false},
                  {"mRender":driver_user_pending_action,"bSearchable": false}],
    })
    .dtFilter([
      {column_number: 1, filter_default_label: "Search Order", filter_type: "text", data: []},
       {column_number: 2, filter_default_label: ["Order Date"],filter_type: "date",date_format: "dd-mm-yyyy",data: []},
      {column_number: 3, filter_default_label: "Search Order Date",filter_type: "text", data: []},
      {column_number: 5, filter_default_label: "Search Hospital Name", filter_type: "text", data: []},
      {column_number: 6, filter_default_label: "Search Ward Name", filter_type: "text", data: []},
      {column_number: 7, filter_default_label: "Search Bed Name", filter_type: "text", data: []}, 
      {column_number: 8, filter_default_label: "Search Patient", filter_type: "text", data: []},
      {column_number: 9, filter_default_label: "Search MRN", filter_type: "text", data: []},
      {column_number: 10, filter_default_label: "Search Ordering Person", filter_type: "text", data: []},
      {column_number: 11, filter_default_label: "Search Item Name", filter_type: "text", data: []},
      ], "header")

      $('#dtFilter-filter--driver_user_order_pending-2').prop('readonly',true); 
      $('#dtFilter-filter--driver_user_order_pending-3').prop('readonly',true);    
      $("#dtFilter-filter--driver_user_order_pending-2").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--driver_user_order_pending-3").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $.fn.dataTableExt.afnFiltering.push(
    function( oSettings, aData, iDataIndex ) {
     //Start Order Date
      var iStartDateCol = 3;
      var dtFilter_date =$('#dtFilter-filter--driver_user_order_pending-2').val();
      var datofini=moment(aData[iStartDateCol]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_required = 4;
      var dtFilter_date_required =$('#dtFilter-filter--driver_user_order_pending-3').val();
      var datofini_required=moment(aData[iStartDateCol_required]).format("YYYY-MM-DD");

      //End Required Date
      if(dtFilter_date=="" && dtFilter_date_required=="")
      {
        return true;
      }
      else if(dtFilter_date==datofini)
      {
        if(dtFilter_date_required=="" || dtFilter_date_required==datofini_required)
        {
          return true;
        }
      }
      else if(dtFilter_date_required==datofini_required)
      {
        if(dtFilter_date=="" || dtFilter_date==datofini)
        {
          return true;
        }
      }
      return false;
    });

  });
</script>
