<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row"> 
      </div>
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>Faulty Orders</h4>
        </div>
        <div class="tbl-cell col-lg-6 right"> <a href="<?php echo base_url()."order/add"; ?>" class="header-button btn btn-inline btn-success"><i class="glyphicon glyphicon-plus-sign"></i> Add Order</a></div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header"> Faulty Orders List </header>
      <div class="card-block">
        <div class="table-responsive">
           <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#faultorderlist', {type: 'excel',fileName:'Order Faulty', ignoreColumn:[0,10,12,14,16,17,18,19,20]});">  XLS </a>
      
       <a class="btn" href="#" data-toggle="modal" onClick="doExport('#faultorderlist',
                      {type: 'pdf',fileName:'Order Faulty',ignoreColumn:[0,10,12,14,16,17,18,19,20],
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
          <table id="faultorderlist" class="display table table-bordered" cellspacing="0" width="100%">
            <thead>
              <tr>
                <th style="display: none;"></th>
                <th>Order Id</th>
                <th>Faulty Id</th>
                <th>Order Date</th>
                <th>Rent Date</th>
                <th>Request Date</th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th data-tableexport-display="always" style="display: none;" >Hospital</th>
                <th>Hospital</th>
                <th data-tableexport-display="always" style="display: none;" >Ward</th>
                <th>Ward</th>
                <th data-tableexport-display="always" style="display: none;" >Bed</th>
                <th>Bed</th>
                <th>Qty</th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th>Action</th>
              </tr>
            </thead>
            <thead class="filters">
            <tr>
              <th style="display: none;"></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th data-tableexport-display="always" style="display: none;" ></th>
              <th></th>
              <th data-tableexport-display="always" style="display: none;" ></th>
              <th></th>
              <th data-tableexport-display="always" style="display: none;" ></th>
              <th></th>
              <th></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th ></th>
            </tr>
          </thead>
            <tbody>
              <tr>
                <td colspan="15" class="dataTables_empty">loading data from server</td>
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
  oTable =   $('#faultorderlist').dataTable(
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

    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_faulty_order_admin'; ?>',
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
      
       "aoColumns":[{"mRender": '',"sClass":'hide',"bSearchable":false},
                    {"mRender": view_faulty_order_id},
                    {"mRender": view_faulty_id},
                    {"mRender": order_alldatetime},
                    {"mRender": order_alldatetime},
                    {"mRender": order_alldatetime},
                    {"mRender": '',"sClass":'hide'},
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
                    {"mRender": ''},
                    {"mRender": '',"sClass":'hide',"bSearchable":false},
                    {"mRender": '',"sClass":'hide',"bSearchable":false},
                    {"mRender": '',"sClass":'hide',"bSearchable":false},
                    {"mRender": '',"sClass":'hide',"bSearchable":false},
                    {"mRender": action_faulty_admin,"bSearchable":false}],
    })
    .dtFilter([
        {column_number: 1, filter_default_label: "Order Id", filter_type: "text", data: []},
        {column_number: 2, filter_default_label: "Faulty Id", filter_type: "text", data: []},
        {column_number: 3, filter_default_label: ["Order Date"], filter_type: "text",data: []},
        {column_number: 4, filter_default_label: ["Rent Date"], filter_type: "text",data: []},
        {column_number: 5, filter_default_label: ["Request Date"], filter_type: "text",data: []},
        {column_number: 10, filter_default_label: "Hospital", filter_type: "text", data: []},
        {column_number: 12, filter_default_label: "Ward", filter_type: "text", data: []},
        {column_number: 14, filter_default_label: "Bed", filter_type: "text", data: []}, 
        {column_number: 15, filter_default_label: "Qty", filter_type: "text", data: []},
    ], "header")
    $('#dtFilter-filter--faultorderlist-3').prop('readonly',true); 
    $('#dtFilter-filter--faultorderlist-4').prop('readonly',true);
    $('#dtFilter-filter--faultorderlist-5').prop('readonly',true);
    $("#dtFilter-filter--faultorderlist-3").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--faultorderlist-4").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--faultorderlist-5").datepicker({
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
      var iStartDateCol = 5;
      var dtFilter_date =$('#dtFilter-filter--faultorderlist-3').val();
      var datofini=moment(aData[iStartDateCol]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_rent = 6;
      var dtFilter_date_rent =$('#dtFilter-filter--faultorderlist-4').val();
      var datofini_rent=moment(aData[iStartDateCol_rent]).format("YYYY-MM-DD");
      //End Required Date

       //Start Required Date
       var iStartDateCol_request = 7;
      var dtFilter_date_request =$('#dtFilter-filter--faultorderlist-5').val();
      var datofini_request=moment(aData[iStartDateCol_request]).format("YYYY-MM-DD");
      //End Required Date

      if(dtFilter_date=="" && dtFilter_date_rent=="" && dtFilter_date_request=="")
      {
        return true;
      }
      // Start dtFilter_date
      else if(dtFilter_date==datofini)
      {
        if(dtFilter_date_rent=="" || dtFilter_date_rent==datofini_rent)
        {
          if(dtFilter_date_request=="" || dtFilter_date_request==datofini_request)
          {
            return true;
          }
        }
        
      }
      // End dtFilter_date
      // Start dtFilter_date_required
      else if(dtFilter_date_rent==datofini_rent)
      {
        if(dtFilter_date=="" || dtFilter_date==datofini)
        {
          if(dtFilter_date_request=="" || dtFilter_date_request==datofini_request)
          {
            return true;
          }
        }
      }
      // End dtFilter_date_required
      // Start dtFilter_date_required
      else if(dtFilter_date_request==datofini_request)
      {
        if(dtFilter_date=="" || dtFilter_date==datofini)
        {
         if(dtFilter_date_rent=="" || dtFilter_date_rent==datofini_rent)
         {
          return true;
         }
        }
      }
      // End dtFilter_date_accept
      return false;
    });

  }); 
</script>