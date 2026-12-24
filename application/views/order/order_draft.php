<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-6">
        <h4>Draft Orders</h4>
      </div>
      <div class="tbl-cell col-lg-6 right"> <a href="<?php echo base_url()."order/add"; ?>" class="header-button btn btn-inline btn-success"><i class="glyphicon glyphicon-plus-sign"></i> Add Order</a></div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
	  <header class="card-header">
	   Draft Order List
    </header>
    <div class="card-block">
    <div class="table-responsive">     
     <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#orderdraft', {type: 'excel',fileName:'Order Draft', ignoreColumn:[0,7,9,11,13,15,17,18,19,20]});">  XLS </a>
      
       <a class="btn" href="#" data-toggle="modal" onClick="doExport('#orderdraft',
                      {type: 'pdf',fileName:'Order Draft',ignoreColumn:[0,7,9,11,13,15,17,18,19,20],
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
      <table id="orderdraft" class="display table table-bordered" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th style="display: none;"></th>
            <th>Order Id</th>
            <th>Order Date</th>
            <th>Require Date</th>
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
            <th data-tableexport-display="always" style="display: none;" >MRN</th>
            <th>MRN</th>
            <th>Qty</th>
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
              <th ></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th ></th>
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
  //---Start-----------Publish Order--------------------------------------
  $( document ).on( "click", ".publish_order", function(e) {
  var order_id=$(this).attr('data-id');  
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":order_id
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
          text: "want to Publish Order!!",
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
                  title: "Order Publish!",
                  text: "Your order is Now Published",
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
});

//---End-----------Publish Order--------------------------------------

//---Start-----------Delete Draft Order--------------------------------------
$( document ).on( "click", ".delete_draft", function(e) {
  var order_id=$(this).attr('data-id');
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":order_id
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
          text: "want to delete orders!!",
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
          
            $.ajax(
            {
              url: "<?php echo base_url(); ?>Order_cntrl/order_delete",
              type: "POST",
              data: 
              {
                "delete_id":order_id
              },
              success: function (data) 
              { 
                swal(
                {
                  title: "Deleted!",
                  text: "record is removed.",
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
});
//---End-----------Delete Draft Order--------------------------------------
</script>
<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  oTable =   $('#orderdraft').dataTable(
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

    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_draft_order_admin'; ?>',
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
                  {"mRender":draft_view_order},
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
                  {"mRender": ''},
                  {"mRender": '',"sClass":'hide',"bSearchable":false}, 
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender":action_draft_admin,"bSearchable":false}],
    })
    .dtFilter([
        {column_number: 1, filter_default_label: "Order Id", filter_type: "text", data: []},
        {column_number: 2, filter_default_label: ["Order Date"],filter_type: "text", data: []},
        {column_number: 3, filter_default_label: ["Require Date"],filter_type: "text",data: []},
        {column_number: 7, filter_default_label: "Hospital", filter_type: "text", data: []},
        {column_number: 9, filter_default_label: "Ward", filter_type: "text", data: []},
        {column_number: 11, filter_default_label: "Bed", filter_type: "text", data: []}, 
        {column_number: 13, filter_default_label: "Patient", filter_type: "text", data: []},
        {column_number: 15, filter_default_label: "MRN", filter_type: "text", data: []},
        {column_number: 16, filter_default_label: "Qty", filter_type: "text", data: []},
    ], "header")

    $('#dtFilter-filter--orderdraft-2').prop('readonly',true); 
    $('#dtFilter-filter--orderdraft-3').prop('readonly',true);    
      $("#dtFilter-filter--orderdraft-2").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--orderdraft-3").datepicker({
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
      var iStartDateCol = 3;
      var dtFilter_date =$('#dtFilter-filter--orderdraft-2').val();
      var datofini=moment(aData[iStartDateCol]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_required = 4;
      var dtFilter_date_required =$('#dtFilter-filter--orderdraft-3').val();
      var datofini_required=moment(aData[iStartDateCol_required]).format("YYYY-MM-DD");

      //End Required Date
      if(dtFilter_date=="" && dtFilter_date_required=="")
      {
        return true;
      }
      else if(dtFilter_date==datofini)
      {
        if(dtFilter_date_required=="" || dtFilter_date_required==datofini_required)
        {
          return true;
        }
      }
      else if(dtFilter_date_required==datofini_required)
      {
        if(dtFilter_date=="" || dtFilter_date==datofini)
        {
          return true;
        }
      }
      return false;
    });
  });  
</script>