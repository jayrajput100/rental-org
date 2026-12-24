<div class="page-content">
<header class="page-content-header">
<div class="tbl">
  <div class="tbl-row">
    <div class="tbl-cell col-lg-2">
      <h4>On Route Orders</h4>
    </div>
  </div>
</div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      On Route Orders List
    </header>
    <div class="card-block"> 
      <div class="table-responsive">
        
      <br>
      <br>
        <table id="warduserorderonroute" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th>Order Id</th>
              <th>Order Date</th>
            
              <th>Accept Date</th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th data-tableexport-display="always" style="display: none;" >Hospital</th>
             
              <th data-tableexport-display="always" style="display: none;" >Bed</th>
              <th>Bed</th>
              <th data-tableexport-display="always" style="display: none;" >Patient</th>
              <th>Patient</th>
              <th data-tableexport-display="always" style="display: none;" >Driver</th>
              <th>Driver</th>
              <th data-tableexport-display="always" style="display: none;" >MRN</th>
              <th>MRN</th>
             
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th width="8%">Action</th>
            </tr>
          </thead>
          <thead class="filters">
            <tr>
              <th></th>
             
              <th></th>
              <th></th>
              <th style="display: none;"></th>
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
  oTable =   $('#warduserorderonroute').dataTable(
  {
    "sDom": 'lfrtipT',
    "aaSorting": [[18, "desc"]],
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_warduser_order_onroute_admin'; ?>',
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
                  {"sType": "natural","mRender": onroute_warduser_view_order},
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
                  {"mRender": action_warduser_order_onroute_admin,"bSearchable": false}],
    })
    .dtFilter([
            {column_number: 0, filter_default_label: "Order Id", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: "Order Date", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "Accept Date", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "Accept Date", filter_type: "text", data: []},
           
            {column_number: 8, filter_default_label: "Bed", filter_type: "text", data: []}, 
            {column_number: 10, filter_default_label: "Patient", filter_type: "text", data: []}, 
            {column_number: 12, filter_default_label: "Driver", filter_type: "text", data: []}, 
            {column_number: 14, filter_default_label: "MRN", filter_type: "text", data: []}, 
            
            ], "header")

            $('#dtFilter-filter--warduserorderonroute-1').prop('readonly',true); 
    $('#dtFilter-filter--warduserorderonroute-2').prop('readonly',true);
    $('#dtFilter-filter--warduserorderonroute-3').prop('readonly',true);
    $("#dtFilter-filter--warduserorderonroute-1").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--warduserorderonroute-2").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--warduserorderonroute-3").datepicker({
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
      var iStartDateCol = 4;
      var dtFilter_date =$('#dtFilter-filter--warduserorderonroute-1').val();
      var datofini=moment(aData[iStartDateCol]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_required = 5;
      var dtFilter_date_required =$('#dtFilter-filter--warduserorderonroute-2').val();
      var datofini_required=moment(aData[iStartDateCol_required]).format("YYYY-MM-DD");
      //End Required Date

       //Start Required Date
       var iStartDateCol_accept = 6;
      var dtFilter_date_accept =$('#dtFilter-filter--warduserorderonroute-3').val();
      var datofini_accept=moment(aData[iStartDateCol_accept]).format("YYYY-MM-DD");
      //End Required Date

      if(dtFilter_date=="" && dtFilter_date_required=="" && dtFilter_date_accept=="")
      {
        return true;
      }
      // Start dtFilter_date
      else if(dtFilter_date==datofini)
      {
        if(dtFilter_date_required=="" || dtFilter_date_required==datofini_required)
        {
          if(dtFilter_date_accept=="" || dtFilter_date_accept==datofini_accept)
          {
            return true;
          }
        }
        
      }
      // End dtFilter_date
      // Start dtFilter_date_required
      else if(dtFilter_date_required==datofini_required)
      {
        if(dtFilter_date=="" || dtFilter_date==datofini)
        {
          if(dtFilter_date_accept=="" || dtFilter_date_accept==datofini_accept)
          {
            return true;
          }
        }
      }
      // End dtFilter_date_required
      // Start dtFilter_date_required
      else if(dtFilter_date_accept==datofini_accept)
      {
        if(dtFilter_date=="" || dtFilter_date==datofini)
        {
         if(dtFilter_date_required=="" || dtFilter_date_required==datofini_required)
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