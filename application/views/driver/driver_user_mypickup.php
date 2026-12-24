<div class="page-content">
<header class="page-content-header">
<div class="tbl">
  <div class="tbl-row">
    <div class="tbl-cell col-lg-2">
      <h4>My Pickup Order</h4>
    </div>
  </div>
</div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      My Pickup Orders
    </header>
    <div class="card-block"> 
      <div class="table-responsive">
       <!-- <div class="exp_buttons" style="float:right;">    
<a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_user_mypickup', {type: 'excel',fileName:'Driver My Pickup',ignoreColumn:[0,11]});">  XLS </a>

<a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_user_mypickup',
{type: 'pdf',fileName:'Driver My Pickup',ignoreColumn:[0,11],jspdf: {orientation: 'l',margins: {right: 10, left: 10, top: 40, bottom: 40},autotable: {styles: {fillColor: 'inherit',textColor: 'inherit',fillStyle: 'DF',lineColor: 200,lineWidth: 0.1},
tableWidth: 'auto'}}});">PDF </a>

      </div>   <br><br>-->
    <table id="driver_user_mypickup" class="display table table-bordered" cellspacing="0" width="100%">
    <thead>
      <tr>
        <th style="display:none;"></th>
        <th>Order No.</th>
        <th>Order Date</th>
        
        <th style="display:none;"></th>
        <th style="display:none;"></th>
        <th>Hospital</th>
        <th>Ward</th>
        <th>Bed</th>
        <th>Patient</th>
        <th>MRN</th>
        <th>Ordering Person Name</th>
        <th>Item Name</th>
        <th>Serial Number</th>
        <th>Rental Date</th>
        <th>Rental Days</th>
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
        <th></th>
        <th></th>
        <th></th>
        <th></th>
      </tr>
    </thead>
    <tbody>
              <tr>
                  <td colspan="11" class="dataTables_empty">loading data from server</td>
               </tr>
            </tbody>
        </table>
      </div>
      </div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php');
      $this->load->view('driver/driver_user_js.php');
  ?>

<script>
var oTable;

$(document).ready(function () 
{
  oTable =   $('#driver_user_mypickup').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Driver_serverside_cntrl/fetch_driver_user_mypickup'; ?>',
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
                  {"mRender":my_pickup,"sType": "natural"},
                  {"mRender": order_alldatetime},
                 
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},  
                  {"mRender": ''},
                  {"mRender": ''}, 
                  {"mRender":''}, 
                  {"mRender":''},
                  {"mRender": order_alldatetime}, 
                  {"mRender":''},
                  {"mRender":my_pickup_action,"bSearchable": false}, 
                 ]  
    })  
    .dtFilter([
      {column_number: 1, filter_default_label: "Search Order", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Search Order Date",filter_type: "date",date_format: "dd-mm-yyyy", data: []},
      {column_number: 3, filter_default_label: "Search Pickup Accept Datetime",filter_type: "text", data: []},
      {column_number: 5, filter_default_label: "Search Hospital", filter_type: "text", data: []},
      {column_number: 6, filter_default_label: "Search Ward", filter_type: "text", data: []},
      {column_number: 7, filter_default_label: "Search Bed", filter_type: "text", data: []}, 
      {column_number: 8, filter_default_label: "Search Patient", filter_type: "text", data: []},
      {column_number: 9, filter_default_label: "Search MRN", filter_type: "text", data: []},
      {column_number: 10, filter_default_label: "Search Ordering Person Name", filter_type: "text", data: []},
      {column_number: 11, filter_default_label: "Search Item Name", filter_type: "text", data: []},
      {column_number: 12, filter_default_label: "Search Serial Number", filter_type: "text", data: []},
      {column_number: 13, filter_default_label: "Search Rental Date", filter_type: "date",date_format: "dd-mm-yyyy", data: []},
      {column_number: 14, filter_default_label: "Search Rental Days", filter_type: "text", data: []},
      ], "header")

      $('#dtFilter-filter--driver_user_mypickup-2').prop('readonly',true); 
      $('#dtFilter-filter--driver_user_mypickup-3').prop('readonly',true);    
      $("#dtFilter-filter--driver_user_mypickup-2").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--driver_user_mypickup-3").datepicker({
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
      var dtFilter_date =$('#dtFilter-filter--driver_user_mypickup-2').val();
      var datofini=moment(aData[iStartDateCol]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_required = 4;
      var dtFilter_date_required =$('#dtFilter-filter--driver_user_mypickup-3').val();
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
  function unaccept_pickup(order_id)
  {
      var driver_available="<?php print_r($driver_available); ?>";
      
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
            title: "Are you sure Unaccept Pickup?",
            text: "want to unaccept order!!",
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
                url: "<?php echo base_url(); ?>Driver_cntrl/Pickup_Unaccept_by_Driver_Cntrl",
                type: "POST",
                data: 
                {
                  "order_id":order_id
                },

                success: function (data) 
                { 
                  swal(
                  {
                    title: "Pickup Accepted!",
                    text: "Your Pickup request is Unaccepted",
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
        }
      }
    })
  
 } 
</script>

