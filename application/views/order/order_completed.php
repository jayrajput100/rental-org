<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-6">
        <h4>Completed Orders</h4>
      </div>
       <div class="tbl-cell col-lg-6 right"> <a href="<?php echo base_url()."order/add"; ?>" class="header-button btn btn-inline btn-success"><i class="glyphicon glyphicon-plus-sign"></i> Add Order</a></div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      Completed Order List
    </header>
    <div class="card-block">
    <div class="table-responsive">
      <div class="exp_buttons" style="float:right;">    
        <a class="btn" href="#" data-toggle="modal" onClick="doExport('#ordercompleted', {type: 'excel',fileName:'Order Completed', ignoreColumn:[0,8,10,12,14,16,18,20,22,23,24,25,26,27]});">XLS</a>
      
        <a class="btn" data-toggle="modal" href="#" onClick="doExport('#ordercompleted',
                      {type: 'pdf',fileName:'Order Completed',ignoreColumn:[0,8,10,12,14,16,18,20,22,23,24,25,26,27],
                        jspdf: {orientation: 'l',
                          margins: {right: 10, left: 10, top: 40, bottom: 40},
                          autotable: {styles: {fillColor: 'inherit',
                                               textColor: 'inherit',
                                               fillStyle: 'DF',
                                               lineColor: 200,
                                               lineWidth: 0.1},
                                      tableWidth: 'auto'}}});">PDF</a>
      </div>
      <br>
      <br>
      <table id="ordercompleted" class="display table table-bordered" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th style="display: none;"></th>
            <th>Order Id</th>
            <th>Order Date</th>
            
            <th style="display: none;"></th>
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
            <th>Ordering Person</th>
            <th data-tableexport-display="always" style="display: none;" >Pickup By</th>
            <th>Item Name</th>
            <th data-tableexport-display="always" style="display: none;" >MRN</th>
            <th>MRN</th>
            <th>Serial Number</th>
            <th>Rental Start Date</th>
            <th>Rental End Date</th>
            <th>Rental Days</th>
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
           
            <th style="display: none;"></th>
            <th style="display: none;"></th>
          
            <th data-tableexport-display="always" style="display: none;" ></th>
            <th></th>
            <th data-tableexport-display="always" style="display: none;" ></th>
            <th></th>
            <th data-tableexport-display="always" style="display: none;" ></th>
            <th></th>
            <th data-tableexport-display="always" style="display: none;" ></th>
            <th></th>
            <th data-tableexport-display="always" style="display: none;" ></th>
            <th></th>
            <th data-tableexport-display="always" style="display: none;" ></th>
            <th></th>
            <th data-tableexport-display="always" style="display: none;" ></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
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
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  oTable=$('#ordercompleted').dataTable(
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

    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_completed_order_admin'; ?>',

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
                  {"mRender": completed_view_order,"sType": "natural"},
                  {"mRender": order_alldatetime},
                 
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": '',"sClass":'hide'},
                 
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
                  {"mRender": order_alldatetime},
                  {"mRender": order_alldatetime},
                  {"mRender": ''},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender":action_completed_admin,"bSearchable":false},
                  ],
    })
    .dtFilter([
        {column_number: 1, filter_default_label: "Order Id", filter_type: "text", data: []},
        {column_number: 2, filter_default_label: "Order Date", filter_type: "date",date_format: "dd-mm-yyyy", data: []},
        {column_number: 3, filter_default_label: "OnRent Finish", filter_type: "text", data: []},
      
        {column_number: 6, filter_default_label: "Hospital", filter_type: "text", data: []},
        {column_number: 8, filter_default_label: "Ward", filter_type: "text", data: []}, 
        {column_number: 10, filter_default_label: "Bed", filter_type: "text", data: []},
        {column_number: 12, filter_default_label: "Patient", filter_type: "text", data: []},
        {column_number: 14, filter_default_label: "Ordering Person", filter_type: "text", data: []},
        {column_number: 16, filter_default_label: "Item Name", filter_type: "text", data: []},
        {column_number: 18, filter_default_label: "MRN", filter_type: "text", data: []},
        {column_number: 19, filter_default_label: "Serial Number", filter_type: "text", data: []},
        {column_number: 20, filter_default_label: "Rental Start Date", filter_type: "date",date_format: "dd-mm-yyyy", data: []},
        {column_number: 21, filter_default_label: "Rental End Date", filter_type: "date",date_format: "dd-mm-yyyy", data: []},
        {column_number: 22, filter_default_label: "Rental Days", filter_type: "text", data: []},

        ], "header")

      $('#dtFilter-filter--ordercompleted-2').prop('readonly',true); 
      $('#dtFilter-filter--ordercompleted-3').prop('readonly',true); 

      $("#dtFilter-filter--ordercompleted-2").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--ordercompleted-3").datepicker({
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
      var dtFilter_onrent_start =$('#dtFilter-filter--ordercompleted-2').val();
      var datofini_onrent_start=moment(aData[iStartDateCol_onrent_start]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_onrent_end = 4;
      var dtFilter_onrent_end =$('#dtFilter-filter--ordercompleted-3').val();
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