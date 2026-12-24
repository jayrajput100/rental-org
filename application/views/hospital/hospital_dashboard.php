<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>Hospital Orders</h4>
        </div>
      </div>
    </div>  
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header">On Rent Orders</header>
      <div class="card-block">
      <div class="table-responsive">
       
      <br>
      <br>
        <table id="hospitaluserdashboard" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th>Order No.</th>
              <th>OnRent Date</th>
              <th style="display: none;"></th>
       
              <th>Ward</th>
              <th>Bed</th>
              <th>Patient</th>
              <th>Deliver By</th>
              <th>MRN</th>
              
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
            </tr>
          </thead>
         <thead class="filters">
            <tr>
              <th></th>
              <th></th>
              <th style="display: none;"></th>
             
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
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
<?php $this->load->view('layout/admin_js.php'); ?>


<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  oTable =   $('#hospitaluserdashboard').dataTable(
  {
    "sDom": 'lfrtipT',
    "aaSorting": [[10, "desc"]],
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_hospital_user_dashboard_admin'; ?>',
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
                  {"sType": "natural","mRender": view_user_hospital},
                  {"mRender": order_alldatetime},
                  {"mRender": '',"sClass":'hide'},
                 
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                 
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false}
                  ],
    })
    .dtFilter([
            {column_number: 0, filter_default_label: "Search Order.No", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: "Search OnRent Date", filter_type: "date", data: []},
         
            {column_number: 3, filter_default_label: "Search Ward", filter_type: "text", data: []}, 
            {column_number: 4, filter_default_label: "Search Bed", filter_type: "text", data: []}, 
            {column_number: 5, filter_default_label: "Search Patient", filter_type: "text", data: []}, 
            {column_number: 6, filter_default_label: "Search Deliver By", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "Search MRN", filter_type: "text", data: []},
            
    ], "header")

    $('#dtFilter-filter--hospitaluserdashboard-1').prop('readonly',true); 
      $("#dtFilter-filter--hospitaluserdashboard-1").datepicker({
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
      var iStartDateCol = 2;
      var dtFilter_date =$('#dtFilter-filter--hospitaluserdashboard-1').val();
      var datofini=moment(aData[iStartDateCol]).format("YYYY-MM-DD");
      // End order_Date
      if(dtFilter_date=="" || dtFilter_date==datofini)
      {
        return true;
      }
      return false;
    });

    }); 
</script>