<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>Pending Orders</h4>
        </div>
        <div class="tbl-cell col-lg-6 right"> <a href="<?php echo base_url()."order/add"; ?>" class="header-button btn btn-inline btn-success"><i class="glyphicon glyphicon-plus-sign"></i> Add Order</a></div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header">Pending Orders List</header>
      <div class="card-block">
      <div class="table-responsive">
         <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#pendingorderlist', {type: 'excel',fileName:'Order Pending',ignoreColumn:[0,4,5,7,9,11,13,15,17,18,19,20]});">  XLS </a>
      
       <a class="btn" href="#" data-toggle="modal" onClick="doExport('#pendingorderlist',
                      {type: 'pdf',fileName:'Order Pending',ignoreColumn:[0,4,5,7,9,11,13,15,17,18,19,20],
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
      <table id="pendingorderlist" data-export-title="test" class="display table table-bordered" cellspacing="0" width="100%" >
          <thead>
            <tr>
              <th style="display: none;"></th>
              <th>Order Id</th>
              <th>Order Date</th>
            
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
              <th>Ordering Person</th>
              <th>Item Name</th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th style="display: none;"></th>
              <th>Action</th>
            </tr>
          </thead>
          <thead class="filters" id="filtersclass">
            <tr>
              <th style="display: none;"></th>
              <th></th>
              <th></th>
              
              <th style="display:none;"></th> 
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
            var delete_id=$("#order_id_pending"+id).val();
          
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

<?php foreach ($order_list as $key => $order_row) {  ?>


//--Start-------------Allocate Driver Pending Order---------------------------------------
$( document ).on( "click", "#allocate_done_pending_order_<?php echo $order_row['id']; ?>", function(e) {

  var order_id="<?php echo $order_row['id']; ?>";
  var driver_id=$("#driver_name_<?php echo $order_row['id']; ?>").val();

  if(driver_id=="")
  {
    swal({
      title: "Please Select Driver...",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else
  {
    $.ajax(
    {
      type: "POST",
      url: '<?php echo base_url();?>order_cntrl/driver_allocate_order',
      data:{order_id:order_id,driver_id:driver_id},

      success: function(data)
      {
        if(data==1)
        {
          //--Start-------is confirm allocation-----------------------------------
          swal(
          {
            title: "Are you sure Allocate Order?",
            text: "Items are not available in your warehouse !",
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
                type: "POST",
                url: '<?php echo base_url();?>order_cntrl/driver_allocate_confirm',
                data:
                {
                  order_id:order_id,
                  driver_id:driver_id
                },
                success: function (data) 
                { 
                  swal(
                  {
                    title: "Order Allocate!",
                    text: "Your order is allocated",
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
          //--End-------is confirm allocation-----------------------------------
        }
        else
        {
          swal(
          {
            title: "Order allocate to driver successfully!",
            type: "success",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          });
         } 
       },
       error:function(data)
       {
       }
    });
  }
});
//--End-------------Allocate Driver Pending Order---------------------------------------
<?php } ?>

var oTable;
$(document).ready(function () 
{
  oTable =   $('#pendingorderlist').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_pending_order_admin'; ?>',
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
                  {"mRender":pending_view_order,"sType": "natural"},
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
                  {"mRender": ''},   
                  {"mRender": '',"sClass":'hide',"bSearchable":false}, 
                  {"mRender": '',"sClass":'hide',"bSearchable":false}, 
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender":action_pending_admin,"bSearchable":false}],
    })
    .dtFilter([
      {column_number: 1, filter_default_label: "Order Id", filter_type: "text", data: []},
      {column_number: 2, filter_default_label:  ["Order Date"],filter_type: "date",date_format: "dd-mm-yyyy",data: []},
      {column_number: 3, filter_default_label: "Hospital", filter_type: "text", data: []},
      {column_number: 4, filter_default_label: "Ward", filter_type: "text", data: []},
    
      {column_number: 6, filter_default_label: "Hospital", filter_type: "text", data: []},
      {column_number: 8, filter_default_label: "Ward", filter_type: "text", data: []},
      {column_number: 10, filter_default_label: "Bed", filter_type: "text", data: []}, 
      {column_number: 12, filter_default_label: "Patient", filter_type: "text", data: []},
      {column_number: 14, filter_default_label: "MRN", filter_type: "text", data: []},
      {column_number: 15, filter_default_label: "Ordering Person Name", filter_type: "text", data: []},
      {column_number: 16, filter_default_label: "Item Name", filter_type: "text", data: []}
      ,], "header")


$('#dtFilter-filter--pendingorderlist-2').prop('readonly',true); 
$('#dtFilter-filter--pendingorderlist-3').prop('readonly',true);    
      $("#dtFilter-filter--pendingorderlist-2").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--pendingorderlist-3").datepicker({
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
      var dtFilter_date =$('#dtFilter-filter--pendingorderlist-2').val();
      var datofini=moment(aData[iStartDateCol]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_required = 4;
      var dtFilter_date_required =$('#dtFilter-filter--pendingorderlist-3').val();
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
