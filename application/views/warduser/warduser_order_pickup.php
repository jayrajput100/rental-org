<div class="page-content">
<header class="page-content-header">
<div class="tbl">
  <div class="tbl-row">
    <div class="tbl-cell col-lg-2">
      <h4>Pickup Orders</h4>
    </div>
  </div>
</div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      Pickup Orders List
    </header>
    <div class="card-block"> 
      <div class="table-responsive">
         
      <br>
      <br>
        <table id="warduserorderpickup" class="display table table-bordered" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Order Id</th>
            <th>OnRent Date</th>
            <th>Pickup<br>Request Date</th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th data-tableexport-display="always" style="display: none;" >Hospital</th>
           
            <th data-tableexport-display="always" style="display: none;" >Bed</th>
            <th>Bed</th>
            <th data-tableexport-display="always" style="display: none;" >Patient</th>
            <th>Patient</th>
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
            <th data-tableexport-display="always" style="display: none;" ></th>
          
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
  oTable =   $('#warduserorderpickup').dataTable(
  {
    "sDom": 'lfrtipT',
    "aaSorting": [[14, "desc"]],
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_warduser_order_pickup_admin'; ?>',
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
                  {"sType": "natural","mRender": pickup_warduser_view_order},
                  {"mRender":order_alldatetime},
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
                  {"mRender": action_warduser_order_pickup_admin,"bSearchable": false}
                  ],
    })
    .dtFilter([
            {column_number: 0, filter_default_label: "Order Id", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: ["OnRent Date"], filter_type: "text", data: []},
            {column_number: 2, filter_default_label: ["Pickup Request"], filter_type: "text", data: []},
          
            {column_number: 7, filter_default_label: "Bed", filter_type: "text", data: []}, 
            {column_number: 9, filter_default_label: "Patient", filter_type: "text", data: []}, 
            {column_number: 11, filter_default_label: "MRN", filter_type: "text", data: []}, 
          
            ], "header")
    
    $('#dtFilter-filter--warduserorderpickup-1').prop('readonly',true); 
    $('#dtFilter-filter--warduserorderpickup-2').prop('readonly',true);    
      $("#dtFilter-filter--warduserorderpickup-1").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--warduserorderpickup-2").datepicker({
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
      var iStartDateCol_onrent = 3;
      var dtFilter_date_onrent =$('#dtFilter-filter--warduserorderpickup-1').val();
      var datofini_onrent=moment(aData[iStartDateCol_onrent]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_pickup= 4;
      var dtFilter_date_pickup =$('#dtFilter-filter--warduserorderpickup-2').val();
      var datofini_pickup=moment(aData[iStartDateCol_pickup]).format("YYYY-MM-DD");

      //End Required Date
      if(dtFilter_date_onrent=="" && dtFilter_date_pickup=="")
      {
        return true;
      }
      else if(dtFilter_date_onrent==datofini_onrent)
      {
        if(dtFilter_date_pickup=="" || dtFilter_date_pickup==datofini_pickup)
        {
          return true;
        }
      }
      else if(dtFilter_date_pickup==datofini_pickup)
      {
        if(dtFilter_date_onrent=="" || dtFilter_date_onrent==datofini_onrent)
        {
          return true;
        }
      }
      return false;
    });   
    }); 
</script>