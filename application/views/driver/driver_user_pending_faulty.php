<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>Pending Faulty</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header">Pending Faulty</header>
      <div class="card-block">
        <div class="table-responsive">
          <!--<div class="exp_buttons" style="float:right;">    
           
<a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_user_pending_faulty', {type: 'excel',fileName:'Driver Pending Faulty',ignoreColumn:[0,10]});">  XLS </a>

<a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_user_pending_faulty',
{type: 'pdf',fileName:'Driver Pending Faulty',ignoreColumn:[0,10],jspdf: {orientation: 'l',margins: {right: 10, left: 10, top: 40, bottom: 40},autotable: {styles: {fillColor: 'inherit',textColor: 'inherit',fillStyle: 'DF',lineColor: 200,lineWidth: 0.1},
tableWidth: 'auto'}}});">PDF </a>
      </div>   <br><br>-->
        <table id="driver_user_pending_faulty" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th style="display:none;"></th>
              <th>Faulty<br>
                Order No</th>
              <th>Order No.</th>
              <th>Order Date</th>
              <th>Rent Date</th>
              <th>Request Date</th>
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th>Hospital Name</th>
              <th>Ward</th>
              <th>Bed</th>
              <th>Qty</th>
              <th>Action</th>
            </tr>
          </thead>
          <thead class="filters">
            <tr>
              <th style="display:none;"></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th style="display:none;"></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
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
<?php 
  $this->load->view('layout/admin_js.php');
  $this->load->view('driver/driver_user_js.php');
 ?>
<script type="text/javascript">
 $( document ).on( "click", ".accept_faulty", function(e) {
  var order_id=$(this).attr('data-id');
  var faulty_id=$("#my_faulty_id"+$(this).attr('data-id')).val();
  var driver_available="<?php print_r($driver_available); ?>";
  if(driver_available==0)
  {
    swal({
          title: "Driver Not Available",
          text: "Faulty Not Accepted",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });
  }
  else
  {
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
            title: "Are you sure Accept Faulty?",
            text: "want to accept Faulty!!",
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
                url: "<?php echo base_url(); ?>Driver_cntrl/Faulty_Order_Accept_Driver_Cntrl",
                type: "POST",
                data: 
                {
                  order_id:order_id,faulty_id:faulty_id
                },

                success: function (data) 
                { 
                  swal(
                  {
                    title: "Faulty Accepted!",
                    text: "Your Faulty request is Accepted",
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
 }); 
</script>

<script>
var oTable;
$(document).ready(function () 
{
  oTable =   $('#driver_user_pending_faulty').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Driver_serverside_cntrl/fetch_driver_user_pending_faulty'; ?>',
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
                  {"mRender":'',"sClass":'hide',"bSearchable": false},
                  {"mRender":pending_faulty,"sType": "natural"},
                  {"mRender":pending_faulty_order,"sType": "natural"},
                  {"mRender":order_alldatetime},
                  {"mRender":order_alldatetime},
                  {"mRender":order_alldatetime},
                  {"mRender":'',"sClass":'hide'},
                  {"mRender":'',"sClass":'hide'},
                  {"mRender":'',"sClass":'hide'},
                  {"mRender":''},
                  {"mRender":''},  
                  {"mRender":''},
                  {"mRender":''}, 
                  {"mRender":pending_faulty_action,"bSearchable": false},  
                 ]  
      })  
    .dtFilter([
      {column_number: 1, filter_default_label: "Search Order", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Search Order", filter_type: "text", data: []},
      {column_number: 3, filter_default_label: "Search Order Date",filter_type: "text", data: []},
      {column_number: 4, filter_default_label: "Search Rent Date",filter_type: "text", data: []},
      {column_number: 5, filter_default_label: "Search Request Date",filter_type: "text", data: []},
      {column_number: 9, filter_default_label: "Search Hospital Name", filter_type: "text", data: []},
      {column_number: 10, filter_default_label: "Search Ward Name", filter_type: "text", data: []},
      {column_number: 11, filter_default_label: "Search Bed Name", filter_type: "text", data: []}, 
      {column_number: 12, filter_default_label: "Search Quantity", filter_type: "text", data: []},
      ], "header")

    $('#dtFilter-filter--driver_user_pending_faulty-3').prop('readonly',true); 
    $('#dtFilter-filter--driver_user_pending_faulty-4').prop('readonly',true);
    $('#dtFilter-filter--driver_user_pending_faulty-5').prop('readonly',true);
    $("#dtFilter-filter--driver_user_pending_faulty-3").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--driver_user_pending_faulty-4").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--driver_user_pending_faulty-5").datepicker({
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
      var iStartDateCol = 5;
      var dtFilter_date =$('#dtFilter-filter--driver_user_pending_faulty-3').val();
      var datofini=moment(aData[iStartDateCol]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_rent = 6;
      var dtFilter_date_rent =$('#dtFilter-filter--driver_user_pending_faulty-4').val();
      var datofini_rent=moment(aData[iStartDateCol_rent]).format("YYYY-MM-DD");
      //End Required Date

       //Start Required Date
       var iStartDateCol_request = 7;
      var dtFilter_date_request =$('#dtFilter-filter--driver_user_pending_faulty-5').val();
      var datofini_request=moment(aData[iStartDateCol_request]).format("YYYY-MM-DD");
      //End Required Date

      if(dtFilter_date=="" && dtFilter_date_rent=="" && dtFilter_date_request=="")
      {
        return true;
      }
      // Start dtFilter_date
      else if(dtFilter_date==datofini)
      {
        if(dtFilter_date_rent=="" || dtFilter_date_rent==datofini_rent)
        {
          if(dtFilter_date_request=="" || dtFilter_date_request==datofini_request)
          {
            return true;
          }
        }
      }
      // End dtFilter_date
      // Start dtFilter_date_required
      else if(dtFilter_date_rent==datofini_rent)
      {
        if(dtFilter_date=="" || dtFilter_date==datofini)
        {
          if(dtFilter_date_request=="" || dtFilter_date_request==datofini_request)
          {
            return true;
          }
        }
      }
      // End dtFilter_date_required
      // Start dtFilter_date_required
      else if(dtFilter_date_request==datofini_request)
      {
        if(dtFilter_date=="" || dtFilter_date==datofini)
        {
         if(dtFilter_date_rent=="" || dtFilter_date_rent==datofini_rent)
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