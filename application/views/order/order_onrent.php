<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>On Rent Orders</h4>
        </div>
        <div class="tbl-cell col-lg-6 right"> <a href="<?php echo base_url()."order/add"; ?>" class="header-button btn btn-inline btn-success"><i class="glyphicon glyphicon-plus-sign"></i> Add Order</a></div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header"> On Rent Orders List</header>
      <div class="card-block">
      <div class="table-responsive">
         <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#onrentorderlist', {type: 'excel',fileName:'Order OnRent', ignoreColumn:[0,5,7,9,11,13,15,17,18,19,20,21]});">  XLS </a>
      
       <a class="btn" href="#" data-toggle="modal" onClick="doExport('#onrentorderlist',
                      {type: 'pdf',fileName:'Order OnRent',ignoreColumn:[0,5,7,9,11,13,15,17,18,19,20,21],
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
        <table id="onrentorderlist" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th style="display: none;"></th>
              <th>Order Id</th>
              <th>Order Date</th>
              <th style="display: none;"></th>
              <th data-tableexport-display="always" style="display: none;" >Hospital</th>
              <th>Hospital</th>
              <th data-tableexport-display="always" style="display: none;" >Ward</th>
              <th>Ward</th>
              <th data-tableexport-display="always" style="display: none;" >Bed</th>
              <th>Bed</th>
              <th data-tableexport-display="always" style="display: none;" >Patient</th>
              <th>Patient</th>
              <th data-tableexport-display="always" style="display: none;" >Deliver By</th>
              <th>MRN </th>
              <th data-tableexport-display="always" style="display: none;" >MRN</th>
              <th>Ordering Person</th>
              <th>Item Name</th>
              <th>Serial Number</th>
              <th>Rental Date</th>
              <th>Rental Day </th>
              <th>Deliver By</th>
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
                <th ></th>
                <th ></th>
                <th style="display: none;"></th>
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
  oTable =   $('#onrentorderlist').dataTable(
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

    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_onrent_order_admin'; ?>',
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
                  {"mRender":'',"sClass":'hide',"bSearchable":false}, 
                  {"sType": "natural","mRender": onrent_view_order},
                  {"mRender": order_alldatetime},
                  {"mRender":'',"sClass":'hide'},
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": 
                    function ( data, type, full ) 
                    {
                      return common(data,8,type);
                    }
                  },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": function ( data, type, full ) { return common(data,8,type); } },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": 
                    function ( data, type, full ) 
                    {
                      return common(data,8,type);
                    }
                  },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": 
                    function ( data, type, full ) 
                    {
                      return common(data,8,type);
                    }
                  },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": 
                    function ( data, type, full ) 
                    {
                      return common(data,8,type);
                    }
                  },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": 
                    function ( data, type, full ) 
                    {
                      return common(data,8,type);
                    }
                  },
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": order_alldatetime},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": '',"sClass":'hide',"bSearchable":false}, 
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender":action_onrent_admin,"bSearchable":false}],
    })
    .dtFilter([
        {column_number: 1, filter_default_label: "Order Id", filter_type: "text", data: []},
        {column_number: 2, filter_default_label: "Order Date", filter_type: "date",date_format: "dd-mm-yyyy",data: []},
        {column_number: 5, filter_default_label: "Hospital", filter_type: "text", data: []},
        {column_number: 7, filter_default_label: "Ward", filter_type: "text", data: []}, 
        {column_number: 9, filter_default_label: "Bed", filter_type: "text", data: []},
        {column_number: 11, filter_default_label: "Patient", filter_type: "text", data: []},
       
        {column_number: 13, filter_default_label: "MRN", filter_type: "text", data: []},
        {column_number: 15, filter_default_label: "Ordering Person", filter_type: "text", data: []},
        {column_number: 16, filter_default_label: "Item Name", filter_type: "text", data: []},
        {column_number:17 , filter_default_label: "Serial Number", filter_type: "text", data: []},
        {column_number:18 , filter_default_label: "Rental Date", filter_type: "date",date_format: "dd-mm-yyyy", data: []},
        {column_number: 19, filter_default_label: "Rental Day", filter_type: "text", data: []},
        {column_number: 20, filter_default_label: "Deliver By", filter_type: "text", data: []},
    ], "header")

    $('#dtFilter-filter--onrentorderlist-2').prop('readonly',true); 
      $("#dtFilter-filter--onrentorderlist-2").datepicker({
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
      var dtFilter_date =$('#dtFilter-filter--onrentorderlist-2').val();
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