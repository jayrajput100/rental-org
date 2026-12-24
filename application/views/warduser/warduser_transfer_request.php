<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-4">
          <h4>Pending Approval</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header">
        Pending Approval
      </header>
      <div class="card-block">
        <div class="table-responsive"> 
             
      <br>
      <br>
      
          <table id="wardusertransferrequest" class="display table table-bordered" cellspacing="0" width="100%">
            <thead>
              <tr>
                <th style="display: none;"></th>
                <th>Order Id</th>
               
                <th>From Ward</th>
                <th>To Ward</th>
                <th>From Bed</th>
                <th>To Bed</th>
                <th>To User</th>
                <th>Status</th>
                <th>Request Date</th>
                <th style="display: none;"></th>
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
              <th style="display: none;"></th>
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
$( document ).on( "click", ".cancel_order_id", function(e) 
{ 
  var order_id=$("#order_id_"+$(this).attr('data-id')).val(); 
  var hospital_id=$("#hospital_id_"+$(this).attr('data-id')).val(); 
  var from_ward_id=$("#from_ward_id_"+$(this).attr('data-id')).val(); 
  var to_ward_id=$("#to_ward_id_"+$(this).attr('data-id')).val();
  $.ajax({
    url: "<?php echo base_url(); ?>Warduser_cntrl/view_transfer_order",
    type: "POST",
    data: 
    {
      "id":$(this).attr('data-id')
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
              text: "want to reject request!!",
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
                  url: "<?php echo base_url(); ?>Warduser_cntrl/order_transfer_Reject_Cntrl",
                  type: "POST",
                  data: 
                  {
                    order_id:order_id,
                    hospital_id:hospital_id,
                    from_ward_id:from_ward_id,
                    to_ward_id:to_ward_id
                  },
                  success: function (data) 
                  { 
                    swal(
                    {
                      title: "Reject Request!",
                      text: "Your request is rejected",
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
</script>

<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  oTable =   $('#wardusertransferrequest').dataTable(
  {
   "sDom": 'lfrtipT',
    "aaSorting": [[0, "desc"]],
    "aLengthMenu":[[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
    "bProcessing": true, 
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_warduser_transfer_approval_admin'; ?>',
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
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": warduser_view_pending_approval,"sType": "natural"},
                 
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                 // {"mRender": warduser_request_datetime},
                  {"mRender": order_alldatetime},
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": action_warduser_transfer_approval_admin,"bSearchable": false}
                  ],
    })
    .dtFilter([
            {column_number: 1, filter_default_label: "Order Id", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "From Ward", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "To Ward", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "From Bed", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "To Bed", filter_type: "text", data: []},
            {column_number: 6, filter_default_label: "To User", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "Status", filter_type: "text", data: []},
            {column_number: 8, filter_default_label: "Request Date", filter_type: "text", data: []},
            {column_number: 9, filter_default_label: "Request Date", filter_type: "text", data: []}
            ], "header")
      
      $('#dtFilter-filter--wardusertransferrequest-9').prop('readonly',true); 
      $("#dtFilter-filter--wardusertransferrequest-9").datepicker({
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
      var iStartDateCol = 9;
      var dtFilter_date =$('#dtFilter-filter--wardusertransferrequest-9').val();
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