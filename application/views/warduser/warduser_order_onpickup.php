<div class="page-content">
<header class="page-content-header">
<div class="tbl">
  <div class="tbl-row">
    <div class="tbl-cell col-lg-4">
      <h4>On Pickup Orders</h4>
    </div>
  </div>
</div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      On Pickup Orders List
    </header>
    <div class="card-block"> 
      <div class="table-responsive">
       
      <br>
      <br>
        <table id="warduserorderonpickup" class="display table table-bordered" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Order Id</th>
            <th>Pickup<br>Request Date</th>
            <th>Pickup<br>Acccept Date</th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th data-tableexport-display="always" style="display: none;" >Hospital</th>
            
            <th data-tableexport-display="always" style="display: none;" >Bed</th>
            <th>Bed</th>
            <th data-tableexport-display="always" style="display: none;" >Patient</th>
            <th>Patient</th>
            <th data-tableexport-display="always" style="display: none;" >Pickup By</th>
            <th>Pickup By</th>
            <th data-tableexport-display="always" style="display: none;" >MRN</th>
            <th>MRN</th>
            
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th width="10%">Action</th>
          </tr>
        </thead>
        <thead class="filters">
          <tr>
            <th></th>
            <th></th>
            <th></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th data-tableexport-display="always" style="display: none;" ></th>
           
            <th data-tableexport-display="always" style="display: none;" ></th>
            <th></th>
            <th data-tableexport-display="always" style="display: none;" ></th>
            <th></th>
            <th data-tableexport-display="always" style="display: none;" ></th>
            <th></th>
            <th data-tableexport-display="always" style="display: none;" ></th>
            <th></th>
           
            <th style="display: none;"></th>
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
  oTable =   $('#warduserorderonpickup').dataTable(
  {
   "sDom": 'lfrtipT',
    "aaSorting": [[16, "desc"]],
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_warduser_order_onpickup_admin'; ?>',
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
                  {"sType": "natural","mRender": onpickup_warduser_view_order},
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
                  {"mRender": '' },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": '' },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender": '' },
                 
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": action_warduser_order_onpickup_admin,"bSearchable": false}
                  ],
    })
    .dtFilter([
            {column_number: 0, filter_default_label: "Order Id", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: "Pickup Request", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "Pickup Accept", filter_type: "text", data: []},
          
            {column_number: 7, filter_default_label: "Bed", filter_type: "text", data: []}, 
            {column_number: 9, filter_default_label: "Patient", filter_type: "text", data: []}, 
            {column_number: 11, filter_default_label: "Pickup By", filter_type: "text", data: []}, 
            {column_number: 13, filter_default_label: "MRN", filter_type: "text", data: []}, 
           
            ], "header")

$('#dtFilter-filter--warduserorderonpickup-1').prop('readonly',true); 
$('#dtFilter-filter--warduserorderonpickup-2').prop('readonly',true);    
      $("#dtFilter-filter--warduserorderonpickup-1").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--warduserorderonpickup-2").datepicker({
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
      var dtFilter_date_request =$('#dtFilter-filter--warduserorderonpickup-1').val();
      var datofini_request=moment(aData[iStartDateCol_request]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_accept = 4;
      var dtFilter_date_accept =$('#dtFilter-filter--warduserorderonpickup-2').val();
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