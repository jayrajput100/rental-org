
<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>All Orders</h4>
        </div>
        <div class="tbl-cell col-lg-6 right"> <a href="<?php echo base_url()."order/add"; ?>" class="header-button btn btn-inline btn-success"><i id="date-data" class="glyphicon glyphicon-plus-sign"></i> Add Order</a></div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
  <section class="card card-blue-fill"> <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="headerlink">
    <header class="card-header" role="tab" id="headingOne"> Order Report <i class="font-icon font-icon-arrow-down"></i> </header>
    </a>
    <div id="collapseOne" class="card-block panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
      <div class="col-md-4">
    <input class="form-control" type="text" Placeholder="From Date" name="from_date" id="from_date" value="" style="background:#fff;" autocomplete="off" onkeypress="date_only(event)" readonly/>
  </div>
   <div class="col-md-4">
     <input class="form-control table-filter" type="text" Placeholder="To Date" name="to_date" id="to_date" value=""  style="background:#fff;" autocomplete="off" onkeypress="date_only(event)" readonly/>
  </div>
    </div>
  </section>
    <section class="card card-blue-fill">
      <header class="card-header"> All Orders </header>
      <div class="card-block">

      <div class="table-responsive">

      <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#orderlist', {type: 'excel',fileName:'All Order',ignoreColumn:[0,3,5,7,9,11,13,17,18,19,20,21]});">  XLS </a>
      
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#orderlist',
        {type: 'pdf',fileName:'All Order',ignoreColumn:[0,3,5,7,9,11,13,17,18,19,20,21],jspdf: {orientation: 'l',
        margins: {right: 10, left: 10, top: 40, bottom: 40},autotable: {styles: {fillColor: 'inherit',textColor: 'inherit',fillStyle: 'DF',lineColor: 200,
        lineWidth: 0.1},tableWidth: 'auto'}}});">PDF </a>
      </div>   
          <br><br>
         
            <table id="orderlist" class="table table-bordered table-condensed table-hover table-striped" data-export-title="test" cellspacing="0" width="100%">
            <thead>
              <tr>
                <th style="display: none;"></th>
                <th>Order Id</th>
                <th>Order Date</th>
                <th style="display:none;"></th>                
                <th data-tableexport-display="always" style="display: none;" >Hospital</th>
                <th>Hospital</th>
                <th data-tableexport-display="always" style="display: none;" >Ward</th>
                <th>Ward</th>
                <th data-tableexport-display="always" style="display: none;" >Bed</th>
                <th>Bed</th>
                <th data-tableexport-display="always" style="display: none;" >Patient</th>
                <th>Patient</th>
                <th data-tableexport-display="always" style="display: none;" >MRN</th>
                <th>MRN</th>
                <th>Ordering Person</th>
                <th>Item Name</th>
                <th>Serial Number</th>
                <th>Rent Start Date</th>
                <th>Rent End Date</th>
                <th>Rental Day</th>
                
                <th>Status</th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th>Actions</th>
              </tr>
            </thead>
            <thead class="filters">
              <tr>
              <th style="display: none;"></th>
                <th></th>
                <th></th>
                <th style="display:none;"></th>                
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
            <tbody id="loading">
              <tr>
                  <td colspan="10" class="dataTables_empty">loading data from server</td>
               </tr>
            </tbody>
    </table>
      </div>
    </section>
  </div>
  </div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">

function draft(id)
{
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":id
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        swal(
        {
          title: "Are you sure?",
          text: "want to Draft order!!",
          type: "warning",
          showCancelButton: true,
          confirmButtonClass: "btn-success",
          confirmButtonText: "Yes",
          cancelButtonText: "No",
          closeOnConfirm: false,
          closeOnCancel: true
        },
        function(isConfirm) 
        {
          if (isConfirm) 
          {
            var delete_id=$("#delete_id_"+id).val();
          
            $.ajax(
            {
              url: "<?php echo base_url(); ?>Order_cntrl/draft_order",
              type: "POST",
              data: 
              {
                "delete_id":delete_id
              },
              success: function (data) 
              { 
                swal(
                {
                  title: "Draft Order!",
                  text: "Your order is Drafted",
                  type: "success",
                  showConfirmButton: false,
                  timer: 1500
                },
                function(isConfirm) 
                {
                  location.reload();
                });
              },
              error:function()
              {
                
              }
            });
          } 
        });
      }
    }
  }); 
}


//---Start-----------Publish-Order--------------------------------------
function publish_order(id)
{
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":id
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        swal(
        {
          title: "Are you sure?",
          text: "want to Publish order!!",
          type: "warning",
          showCancelButton: true,
          confirmButtonClass: "btn-success",
          confirmButtonText: "Yes",
          cancelButtonText: "No",
          closeOnConfirm: false,
          closeOnCancel: true
        },
        function(isConfirm) 
        {
          if (isConfirm) 
          {
            var order_id=$("#delete_id_"+id).val();
            
            $.ajax(
            {
              url: "<?php echo base_url(); ?>Order_cntrl/Publish_Order",
              type: "POST",
              data: 
              {
                "order_id":order_id
              },
              success: function (data) 
              { 
                swal(
                {
                  title: "Publish Order!",
                  text: "Your order is Published",
                  type: "success",
                  showConfirmButton: false,
                  timer: 1500
                },
                function(isConfirm) 
                {
                  location.reload();
                });
              },
              error:function()
              {
              }
            });
          } 
        });
      }
    }
  })
}
//---End-----------Publish-Order--------------------------------------
</script>

<script type="text/javascript">
var oTable;
$(document).ready(function() {

  oTable =   $('#orderlist').dataTable(
  {
    "sDom": 'lfrtipT',
    
    "aaSorting": [[0, "desc"]],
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_all_order'; ?>',
    'fnServerData': function (sSource, aoData, fnCallback) 
    {
       $.ajax(
       {
          'dataType': 'json',
          'type': 'POST',
          'url': sSource,
          'data': aoData,
          'success': fnCallback,
       });
    },
    

  "aoColumns":[ {"mRender": '',"sClass":'hide',"bSearchable": false},
                {"mRender": view_order,"sType": "natural"},
                {"mRender": order_alldatetime},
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
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": '' },
                  {"mRender": '' },
                  {"mRender": order_alldatetime,},
                  {"mRender": order_alldatetime},
                  {"mRender": ''},
                 
                  {"mRender": row_status},
                  {"mRender": '',"sClass":'hide',"bSearchable": false}, 
                  {"mRender": '',"sClass":'hide',"bSearchable": false}, 
                  {"mRender": '',"sClass":'hide',"bSearchable": false}, 
                  {"mRender": '',"sClass":'hide',"bSearchable": false}, 
                  {"mRender": action,"bSearchable": false}],
  })

  .dtFilter(
  [{column_number: 1, filter_default_label: "Order Id", filter_type: "text", data: []},
  {column_number: 2, filter_default_label: ["Order Date"],filter_type: "date",date_format: "dd-mm-yyyy",data: []},
  {column_number: 5, filter_default_label: "Hospital", filter_type: "text", data: []},
  {column_number: 7, filter_default_label: "Ward", filter_type: "text", data: []},
  {column_number: 9, filter_default_label: "Bed", filter_type: "text", data: []},
  {column_number: 11, filter_default_label: "Patient", filter_type: "text", data: []}, 
  {column_number: 13, filter_default_label: "MRN", filter_type: "text", data: []},
  {column_number: 14, filter_default_label: "Ordering Person", filter_type: "text", data: []}, 
  {column_number: 15, filter_default_label: "Item Name", filter_type: "text", data: []},
  {column_number: 16, filter_default_label: "Serial Number", filter_type: "text", data: []},
  {column_number: 17, filter_default_label: "Rent Start Date", filter_type: "date", date_format: "dd-mm-yyyy", data: []},
  {column_number: 18, filter_default_label: "Rent End Date", filter_type: "date",date_format: "dd-mm-yyyy", data: []},
  {column_number: 19, filter_default_label: "Rental Day", filter_type: "text", data: []},
  
  {column_number: 20, filter_default_label: "All",filter_type: "select", data: ['Pending','OnRoute','OnRent','Pickup','OnPickup','Completed','Deleted'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'}
    ], "header")
  
// Date range filter
minDateFilter = "";
maxDateFilter = "";
$('#dtFilter-filter--orderlist-2').prop('readonly',true);
  $("#dtFilter-filter--orderlist-2").datepicker({
   dateFormat: 'yy-mm-dd',
   numberOfMonths: 1,
   maxDate: new Date(),
   "onSelect": function(date) {
     minDateFilter = new Date(date).getTime();
     document.getElementById("from_date").value = "";
     document.getElementById("to_date").value = "";
     oTable.fnDraw();
    },
    
  }).keyup(function() {
    minDateFilter = new Date(this.value).getTime();
    oTable.fnDraw();
  });

 $("#from_date").datepicker({
   dateFormat: 'MM dd yy',
   numberOfMonths: 1,
   maxDate: new Date(),
   "onSelect": function(date) {
     minDateFilter = new Date(date).getTime();
     document.getElementById("to_date").value = "";
     document.getElementById("dtFilter-filter--orderlist-2").value = "";
     oTable.fnDraw();
    },
    "onClose": function( selectedDate ) {
     $( "#to_date" ).datepicker( "option", "minDate", selectedDate );
    }
  }).keyup(function() {
    minDateFilter = new Date(this.value).getTime();
    oTable.fnDraw();
  });

$("#to_date").datepicker({
   dateFormat: 'MM dd yy',
   numberOfMonths: 1,
   maxDate: new Date(),
    "onSelect": function(date) {
      maxDateFilter = new Date(date).getTime();
      if(minDateFilter=="" && !maxDateFilter=="")
        {
          swal({
              title: "Please Select From Date!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
            });
         document.getElementById("to_date").value = "";
         return true;
         }
      oTable.fnDraw();
    }
  }).keyup(function() {
    maxDateFilter = new Date(date).getTime();    
    oTable.fnDraw();
});


    
    $.fn.dataTableExt.afnFiltering.push(
    function( oSettings, aData, iDataIndex ) {

      var iFini =moment($('#from_date').val()).format("YYYY-MM-DD");
      var iFfin =moment($('#to_date').val()).format("YYYY-MM-DD");
      var iStartDateCol = 2;
      var iEndDateCol = 2;
      var datofini=moment(aData[iStartDateCol]).format("YYYY-MM-DD");
      var datoffin=moment(aData[iEndDateCol]).format("YYYY-MM-DD");
      var dtFilter_date =$('#dtFilter-filter--orderlist-2').val();

        if(minDateFilter=="" && maxDateFilter=="")
        {
           return true;
        }
        else if(iFini==="" && iFfin==="" && dtFilter_date==="")
        {
           return true;
        }
        else if ( iFini <= datofini && iFfin === "")
        {
           return true;
        }
        else if ( iFfin >= datoffin && iFini === "")
        {
           return true;
        }
        else if (iFini <= datofini && iFfin >= datoffin)
        {
           return true;
        }
        else if(dtFilter_date == datofini)
        {
          return true;
        }
        return false;
    }
);
});

onMsoNumberFormat = function(cell, row, col) {
 if (row > 0 && col == 8) {
  return "#\\##0\\.00";
 }
};
</script> 