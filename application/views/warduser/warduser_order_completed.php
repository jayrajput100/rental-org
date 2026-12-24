<div class="page-content">
<header class="page-content-header">
<div class="tbl">
  <div class="tbl-row">
    <div class="tbl-cell col-lg-4">
      <h4>Completed Orders</h4>
    </div>
  </div>
  <div class="tbl-row">
  </div>
</div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      Cpmpleted Orders
    </header>
    <div class="card-block">
      <div class="table-responsive"> 
         
      <br>
      <br>
        <table id="warduserordercompleted" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th>Order Id</th>
              <th>Rent Start</th>
              <th>Rent Finish</th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th>Days</th>
              <th data-tableexport-display="always" style="display: none;" >Hospital</th>
              
              <th data-tableexport-display="always" style="display: none;" >Bed</th>
              <th>Bed</th>
              <th data-tableexport-display="always" style="display: none;" >Patient</th>
              <th>Patient</th>
              <th data-tableexport-display="always" style="display: none;" >Deliver By</th>
              <th>Deliver By</th>
              <th data-tableexport-display="always" style="display: none;" >Pickup By</th>
              <th>Pickup By</th>
              <th data-tableexport-display="always" style="display: none;" >MRN</th>
              <th>MRN</th>
             
              <th style="display: none;"></th>
              <th style="display: none;"></th>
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
              <th></th>
              <th data-tableexport-display="always" style="display: none;" ></th>
             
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
             
              <th style="display: none;"></th>
              <th style="display: none;"></th>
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
  oTable =   $('#warduserordercompleted').dataTable(
  {
    "sDom": 'lfrtipT',
    "aaSorting": [[19, "desc"]],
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_warduser_order_completed_admin'; ?>',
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
                  {"sType": "natural","mRender": completed_warduser_view_order},
                  {"mRender": order_alldatetime},
                  {"mRender": order_alldatetime},
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": ''},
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
                  {"mRender": ''},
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
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": action_warduser_order_completed_admin,"bSearchable": false}
                  ],
    })
    .dtFilter([
            {column_number: 0, filter_default_label: "Order Id", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: ["Rent Start"], filter_type: "text", data: []},
            {column_number: 2, filter_default_label: ["Rent Finish"], filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "Days", filter_type: "text", data: []},
           
            {column_number: 8, filter_default_label: "Bed", filter_type: "text", data: []}, 
            {column_number: 10, filter_default_label: "Patient", filter_type: "text", data: []}, 
            {column_number: 12, filter_default_label: "Deliver By", filter_type: "text", data: []}, 
            {column_number: 14, filter_default_label: "Pickup By", filter_type: "text", data: []}, 
            {column_number: 16, filter_default_label: "MRN", filter_type: "text", data: []}, 
           
            ], "header")
      
      $('#dtFilter-filter--warduserordercompleted-1').prop('readonly',true); 
      $('#dtFilter-filter--warduserordercompleted-2').prop('readonly',true); 

      $("#dtFilter-filter--warduserordercompleted-1").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--warduserordercompleted-2").datepicker({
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
      var dtFilter_onrent_start =$('#dtFilter-filter--warduserordercompleted-1').val();
      var datofini_onrent_start=moment(aData[iStartDateCol_onrent_start]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_onrent_end = 4;
      var dtFilter_onrent_end =$('#dtFilter-filter--warduserordercompleted-2').val();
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