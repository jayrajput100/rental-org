<div class="page-content">
<header class="page-content-header">
<div class="tbl">
  <div class="tbl-row">
    <div class="tbl-cell col-lg-12">
      <h4>Completed Pickup</h4>
    </div>
  </div>
</div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      Completed Pickup
    </header>
    <div class="card-block"> 
       <div class="table-responsive">
       <!-- <div class="exp_buttons" style="float:right;">    
<a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_user_completed_pickup', {type: 'excel',fileName:'Driver Completed Pickup', ignoreColumn:[11]});">  XLS </a>

<a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_user_completed_pickup',
{type: 'pdf',fileName:'Driver Completed Pickup',ignoreColumn:[11],
jspdf: {orientation: 'l',
margins: {right: 10, left: 10, top: 40, bottom: 40},
autotable: {styles: {fillColor: 'inherit',
textColor: 'inherit',
fillStyle: 'DF',
lineColor: 200,
lineWidth: 0.1},
tableWidth: 'auto'}}});">
PDF </a>

      </div>   <br><br>-->
        <table id="driver_user_completed_pickup" class="display table table-bordered" cellspacing="0" width="100%">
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
                  <th>Rental Start Date</th>
                  <th>Rental End Date</th>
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
<?php 
      $this->load->view('layout/admin_js.php');  
      $this->load->view('driver/driver_user_js.php');
?>

<script>
var oTable;
$(document).ready(function () 
{
  oTable =   $('#driver_user_completed_pickup').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Driver_serverside_cntrl/fetch_driver_user_completed_pickup'; ?>',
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
                  {"mRender":completed_pickup,"sType": "natural"},
                  {"mRender":order_alldatetime},
                  
                  {"mRender":'',"sClass":'hide'},
                  {"mRender":'',"sClass":'hide'},
                 
                  {"mRender":''},
                  {"mRender":''},
                  {"mRender":''},  
                  {"mRender":''},
                  {"mRender":''}, 
                  {"mRender":''}, 
                  {"mRender":''},
                  {"mRender":''},
                  {"mRender":order_alldatetime},
                  {"mRender":order_alldatetime},
                  {"mRender":''},
                  {"mRender":completed_pickup_action,"bSearchable": false}, 
                 ]  
      })  
    .dtFilter([
      {column_number: 1, filter_default_label: "Search Order", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Search Order Date",filter_type: "date",date_format: "dd-mm-yyyy", data: []},
      {column_number: 3, filter_default_label: "Search Rent Finish Date",filter_type: "text", data: []},
     
      {column_number: 5, filter_default_label: "Search Hospital", filter_type: "text", data: []},
      {column_number: 6, filter_default_label: "Search Ward", filter_type: "text", data: []},
      {column_number: 7, filter_default_label: "Search Bed", filter_type: "text", data: []}, 
      {column_number: 8, filter_default_label: "Search Patient", filter_type: "text", data: []},
      {column_number: 9, filter_default_label: "Search MRN", filter_type: "text", data: []},
      {column_number: 10, filter_default_label: "Search Ordering Person Name", filter_type: "text", data: []},
      {column_number: 11, filter_default_label: "Search Item Name", filter_type: "text", data: []},
      {column_number: 12, filter_default_label: "Search Serial Number", filter_type: "text", data: []},
      {column_number: 13, filter_default_label: "Search Rental Start Date", filter_type: "date",date_format: "dd-mm-yyyy", data: []},
      {column_number: 14, filter_default_label: "Search Rental End Date", filter_type: "date",date_format: "dd-mm-yyyy", data: []},
      {column_number: 15, filter_default_label: "Search Rental Days", filter_type: "text", data: []},
      ], "header")

      $('#dtFilter-filter--driver_user_completed_pickup-2').prop('readonly',true); 
      $('#dtFilter-filter--driver_user_completed_pickup-3').prop('readonly',true); 

      $("#dtFilter-filter--driver_user_completed_pickup-2").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--driver_user_completed_pickup-3").datepicker({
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
      var iStartDateCol_onrent_start = 3;
      var dtFilter_onrent_start =$('#dtFilter-filter--driver_user_completed_pickup-2').val();
      var datofini_onrent_start=moment(aData[iStartDateCol_onrent_start]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_onrent_end = 4;
      var dtFilter_onrent_end =$('#dtFilter-filter--driver_user_completed_pickup-3').val();
      var datofini_onrent_end=moment(aData[iStartDateCol_onrent_end]).format("YYYY-MM-DD");

      //End Required Date
      if(dtFilter_onrent_start=="" && dtFilter_onrent_end=="")
      {
        return true;
      }
      else if(dtFilter_onrent_start==datofini_onrent_start)
      {
        if(dtFilter_onrent_end=="" || dtFilter_onrent_end==datofini_onrent_end)
        {
          return true;
        }
      }
      else if(dtFilter_onrent_end==datofini_onrent_end)
      {
        if(dtFilter_onrent_start=="" || dtFilter_onrent_start==datofini_onrent_start)
        {
          return true;
        }
      }
      return false;
    });
  }); 
</script>