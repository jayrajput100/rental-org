<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-4">
        <h4>On Pickup Orders</h4>
      </div>
        <div class="tbl-cell col-lg-6 right"> <a href="<?php echo base_url()."order/add"; ?>" class="header-button btn btn-inline btn-success"><i class="glyphicon glyphicon-plus-sign"></i> Add Order</a></div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
     On Pickup List 
    </header>
    <div class="card-block">
    <div class="table-responsive"> 
     <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#orderonpickup', {type: 'excel',fileName:'Order OnPickup', ignoreColumn:[0,7,9,11,13,15,17,19,20,21,22]});">  XLS </a>
      
       <a class="btn" href="#" data-toggle="modal" onClick="doExport('#orderonpickup',
                      {type: 'pdf',fileName:'Order OnPickup',ignoreColumn:[0,7,9,11,13,15,17,19,20,21,22],
                        jspdf: {orientation: 'l',
                          margins: {right: 10, left: 10, top: 40, bottom: 40},
                          autotable: {styles: {fillColor: 'inherit',
                                               textColor: 'inherit',
                                               fillStyle: 'DF',
                                               lineColor: 200,
                                               lineWidth: 0.1},
                                      tableWidth: 'auto'}}});">
         PDF </a>
         
      </div>   <br><br>                        
      <table id="orderonpickup" class="display table table-bordered" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th style="display: none;"></th>
            <th>Order Id</th>
            <th>Pickup<br>Request Date</th>
            <th>Pickup<br>Acccept Date</th>
            <th style="display:none;"></th> 
            <th style="display:none;"></th> 
            <th data-tableexport-display="always" style="display: none;" >Hospital</th>
            <th>Hospital</th>
            <th data-tableexport-display="always" style="display: none;" >Ward</th>
            <th>Ward</th>
            <th data-tableexport-display="always" style="display: none;" >Bed</th>
            <th>Bed</th>
            <th data-tableexport-display="always" style="display: none;" >Patient</th>
            <th>Patient</th>
            <th data-tableexport-display="always" style="display: none;" >Pickup By</th>
            <th>Pickup By</th>
            <th data-tableexport-display="always" style="display: none;" >MRN</th>
            <th>MRN</th>
            <th>Ordering Person</th>
            <th>Item Name</th>
            <th>Serial Number</th>
            <th>Rental Date</th>
            <th>Rental Day</th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th>Action</th>
          </tr>
        </thead>
        <thead class="filters">
            <tr>
              <th style="display: none;"></th>
              <th ></th>
              <th ></th>
              <th ></th>
              <th style="display:none;"></th> 
              <th style="display:none;"></th> 
              <th data-tableexport-display="always" style="display: none;" ></th>
              <th ></th>
              <th data-tableexport-display="always" style="display: none;" ></th>
              <th ></th>
              <th data-tableexport-display="always" style="display: none;" ></th>
              <th ></th>
              <th data-tableexport-display="always" style="display: none;" ></th>
              <th ></th>
              <th data-tableexport-display="always" style="display: none;" ></th>
              <th ></th>
              <th data-tableexport-display="always" style="display: none;" ></th>
              <th ></th>
              <th ></th>
              <th ></th>
              <th ></th>
              <th ></th>
              <th ></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th ></th>
            </tr>
          </thead>
        <tbody>
          <tr>
            <td colspan="14" class="dataTables_empty">loading data from server</td>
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
  oTable =   $('#orderonpickup').dataTable(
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

    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_onpickup_order_admin'; ?>',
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
                  {"mRender": '',"sClass":'hide',"bSearchable":false}, 
                  {"mRender":onpickup_view_order,"sType": "natural"},
                  {"mRender": order_alldatetime},
                  {"mRender": order_alldatetime},
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": function (data,type) { return common(data,8,type); } },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": function (data,type) { return common(data,8,type); } },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": function (data,type) { return common(data,8,type); } },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": function (data,type) { return common(data,7,type); } },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": function (data,type) { return common(data,7,type); } },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": function (data,type) { return common(data,7,type); } },
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": order_alldatetime},
                  {"mRender": ''},
                  {"mRender": '',"sClass":'hide',"bSearchable":false}, 
                  {"mRender": '',"sClass":'hide',"bSearchable":false}, 
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender":action_onpickup_admin,"bSearchable":false}],
    })
    .dtFilter([
        {column_number: 1, filter_default_label: "Order Id", filter_type: "text", data: []},
        {column_number: 2, filter_default_label: "Pickup Request",filter_type: "date",date_format: "dd-mm-yyyy",data: []},
        {column_number: 3, filter_default_label: "Pickup Accept", filter_type: "date",date_format: "dd-mm-yyyy",data: []},
        {column_number: 7, filter_default_label: "Hospital", filter_type: "text", data: []},
        {column_number: 9, filter_default_label: "Ward", filter_type: "text", data: []},
        {column_number: 11, filter_default_label: "Bed", filter_type: "text", data: []}, 
        {column_number: 13, filter_default_label: "Patient", filter_type: "text", data: []},
        {column_number: 15, filter_default_label: "Pickup By", filter_type: "text", data: []},
        {column_number: 17, filter_default_label: "MRN", filter_type: "text", data: []},
        {column_number: 18, filter_default_label: "Ordering Person", filter_type: "text", data: []},
        {column_number: 19, filter_default_label: "Item Name", filter_type: "text", data: []},
        {column_number: 20, filter_default_label: "Serial Number", filter_type: "text", data: []},
        {column_number: 21, filter_default_label: "Rental Date", filter_type: "date",date_format: "dd-mm-yyyy", data: []},
        {column_number: 22, filter_default_label: "Rental Day", filter_type: "text", data: []},
    ], "header")

$('#dtFilter-filter--orderonpickup-2').prop('readonly',true); 
$('#dtFilter-filter--orderonpickup-3').prop('readonly',true);    
      $("#dtFilter-filter--orderonpickup-2").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--orderonpickup-3").datepicker({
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
      var iStartDateCol_request = 3;
      var dtFilter_date_request =$('#dtFilter-filter--orderonpickup-2').val();
      var datofini_request=moment(aData[iStartDateCol_request]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_accept = 4;
      var dtFilter_date_accept =$('#dtFilter-filter--orderonpickup-3').val();
      var datofini_accept=moment(aData[iStartDateCol_accept]).format("YYYY-MM-DD");

      //End Required Date
      if(dtFilter_date_request=="" && dtFilter_date_accept=="")
      {
        return true;
      }
      else if(dtFilter_date_request==datofini_request)
      {
        if(dtFilter_date_accept=="" || dtFilter_date_accept==datofini_accept)
        {
          return true;
        }
      }
      else if(dtFilter_date_accept==datofini_accept)
      {
        if(dtFilter_date_request=="" || dtFilter_date_request==datofini_request)
        {
          return true;
        }
      }
      return false;
    });
  });
</script>