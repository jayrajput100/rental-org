<div class="page-content">
<header class="page-content-header">
<div class="tbl">
  <div class="tbl-row">
    <div class="tbl-cell col-lg-4">
      <h4>My Delivery Orders</h4>
    </div>
  </div>
</div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      My Delivery Orders List
    </header>
    <div class="card-block"> 
      <div class="table-responsive">
        <!--<div class="exp_buttons" style="float:right;">    
           <a class="btn" href="#"  data-toggle="modal" onClick="doExport('#driver_user_order_onroute', {type: 'excel',fileName:'Driver OnRoute Order',ignoreColumn:[0,11]});">  XLS </a>

           <a class="btn" href="#"  data-toggle="modal" onClick="doExport('#driver_user_order_onroute',
           {type: 'pdf',fileName:'Driver OnRoute Order',ignoreColumn:[0,11],jspdf: {orientation: 'l', margins: {right: 10, left: 10, top: 40, bottom: 40}, autotable: {styles: {fillColor: 'inherit',textColor: 'inherit',fillStyle: 'DF',lineColor: 200,lineWidth:0.1},tableWidth: 'auto'}}});">PDF </a>

      </div>   <br><br>-->
    <table id="driver_user_order_onroute" class="display table table-bordered" cellspacing="0" width="100%">
    <thead>
      <tr>
        <th style="display:none;"></th>
        <th>Order No.</th>
        <th>Order Date</th>
       
        <th>Order Accept Date</th>
        <th style="display: none;"></th>
        <th style="display: none;"></th>
        <th style="display: none;"></th>
        <th>Hospital</th>
        <th>Ward</th>
        <th>Bed</th>
        <th>Patient</th>
        <th>MRN</th>
        <th>Ordering Person</th>
        <th>Item Name</th>
        <th>Action</th>
      </tr>
    </thead>
    <thead class="filters">
      <tr>
        <th style="display:none;"></th>
        <th></th>
      
        <th></th>
        <th></th>
        <th style="display: none;"></th>
        <th style="display: none;"></th>
        <th style="display: none;"></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
      </tr>
    </thead>
    <tbody>
       <tr>
          <tr>
              <td colspan="11" class="dataTables_empty">loading data from server</td>
          </tr>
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

<script>
 $( document ).on( "click", ".actionbtn1", function(e)
 {
  var order_id=$("#ord_id_"+$(this).attr('data-id')).val();
  var hospital_id=$("#hosp_id_"+$(this).attr('data-id')).val();
  var ward_id=$("#wrd_id_"+$(this).attr('data-id')).val();
  var driver_available="<?php print_r($driver_available); ?>";
  if(driver_available==0)
  {
    swal({
          title: "Driver Not Available",
          text: "Order Not Delivered",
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
              $.ajax(
              {
                url: "<?php echo base_url(); ?>Driver_cntrl/Confirmation_Deliver_Order_Cntrl",
                type: "POST",
                data: 
                {
                  "order_id":order_id,"hospital_id":hospital_id,"ward_id":ward_id
                },
                success: function (data) 
                { 
                  if(data==1)
                  {
                    swal({
                      title: "Ordered items are not available in your warehouse.",
                      type: "error",
                      confirmButtonClass: "btn-danger",
                      confirmButtonText: "Ok"
                    });
                  }
                  else
                  {
                    var url = '<?php echo base_url();?>driver_user/acceptorder';
                    var form = $('<form action="' + url + '" method="post">' +
                    '<input type="hidden" name="order_id" value="' + order_id + '" />' +
                    '<input type="hidden" name="hospital_id" value="' + hospital_id + '" />' +
                    '<input type="hidden" name="ward_id" value="' + ward_id + '" />' +
                    '<input type="hidden" name="all_menu_id" id="all_menu_id" value="4"/>'+
                    '<input type="hidden" name="all_parent_id" id="all_parent_id" value="2"/>'+
                    '</form>');
                    $('body').append(form);
                    $(form).submit();
                  }
                },
                error:function()
                {
                  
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
var driver_available="<?php print_r($driver_available); ?>";
$(document).ready(function () 
{
  oTable =   $('#driver_user_order_onroute').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Driver_serverside_cntrl/fetch_driver_user_onroute_order'; ?>',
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
                  {"mRender": driver_user_onroute,"sType": "natural"},
                  {"mRender": order_alldatetime},
                 
                  {"mRender": order_alldatetime},
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": '',"sClass":'hide'},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},  
                  {"mRender": ''},
                  {"mRender": ''}, 
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender":driver_user_onroute_action,"bSearchable": false}
                 ]  
    })  
    .dtFilter([
      {column_number: 1, filter_default_label: "Search Order", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Search Order Date",filter_type: "date",date_format: "dd-mm-yyyy", data: []},
      {column_number: 3, filter_default_label: "Search Order Accept Date",filter_type: "text", data: []},
      {column_number: 4, filter_default_label: "Search Required Date", filter_type: "text", data: []},
      {column_number: 7, filter_default_label: "Search Hospital", filter_type: "text", data: []},
      {column_number: 8, filter_default_label: "Search Ward", filter_type: "text", data: []},
      {column_number: 9, filter_default_label: "Search Bed ", filter_type: "text", data: []}, 
      {column_number: 10, filter_default_label: "Search Patient", filter_type: "text", data: []},
      {column_number: 11, filter_default_label: "Search MRN", filter_type: "text", data: []},
      {column_number: 12, filter_default_label: "Search Ordering Person", filter_type: "text", data: []},
      {column_number: 13, filter_default_label: "Search Item Name", filter_type: "text", data: []},
      ], "header")

    $('#dtFilter-filter--driver_user_order_onroute-2').prop('readonly',true); 
    $('#dtFilter-filter--driver_user_order_onroute-3').prop('readonly',true);
    $('#dtFilter-filter--driver_user_order_onroute-4').prop('readonly',true);
    $("#dtFilter-filter--driver_user_order_onroute-2").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--driver_user_order_onroute-3").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--driver_user_order_onroute-4").datepicker({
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
      var dtFilter_date =$('#dtFilter-filter--driver_user_order_onroute-2').val();
      var datofini=moment(aData[iStartDateCol]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_required = 5;
      var dtFilter_date_required =$('#dtFilter-filter--driver_user_order_onroute-3').val();
      var datofini_required=moment(aData[iStartDateCol_required]).format("YYYY-MM-DD");
      //End Required Date

       //Start Required Date
       var iStartDateCol_accept = 6;
      var dtFilter_date_accept =$('#dtFilter-filter--driver_user_order_onroute-4').val();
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
  $( document ).on( "click", ".unaccept_deliver", function(e)
  {
    var order_id=$(this).attr('data-id');
    var driver_available="<?php print_r($driver_available); ?>";
    var warehouse_name="<?php echo $_SESSION['drivers']['warehouse_name']; ?>";
    /*alert(order_id);
    alert(driver_available);
    alert(warehouse_name);*/
    if(warehouse_name=="")
    {
      swal({
        title: "Order Not UnAccepted!",
        text: "Warehouse Not Found",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      });
    }
    else if(driver_available==0)
    {
      swal({
        title: "Driver Not Available!",
        text: "Order Not Accepted",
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
                title: "Are you sure?",
                text: "want to unaccept order!!",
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
                    url: "<?php echo base_url(); ?>Driver_cntrl/Get_Order_Unaccepted",
                    type: "POST",
                    data: 
                    {
                      "order_id":order_id
                    },
                    success: function (data) 
                    { 
                      
                      
                    
                     
                        swal(
                        {
                          title: "Order Unaccepted!",
                          text: "Your order Unaccepted",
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