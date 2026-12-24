<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>All Orders</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">

    <section class="card card-blue-fill"> <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="headerlink">
    <header class="card-header" role="tab" id="headingOne"> Date to Date Report <i class="font-icon font-icon-arrow-down"></i> </header>
    </a>
    <div id="collapseOne" class="card-block panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
     <div class="col-md-4">
            <input class="form-control date_range_filter date" type="text" Placeholder="From Date" name="from_date" id="from_date" style="background:#fff;" onkeypress="date_only(event)"  autocomplete="off" readonly />
          </div>
          <div class="col-md-4">
            <input class="form-control date_range_filter date" type="text" Placeholder="To Date" name="to_date" id="to_date" autocomplete="off" style="background:#fff;" onkeypress="date_only(event)"  readonly/>
          </div>
    </div>
  </section>
    <section class="card card-blue-fill">
      <header class="card-header"> All Orders </header>
      <div class="card-block">
        <div class="table-responsive">

          

          
          <br>
          <br>
          <table id="warduserallorder" class="display table table-bordered" cellspacing="0" width="100%">
            <thead>
              <tr>
                <th>Order Id.</th>
                <th>Order Date</th>
                <th style="display:none;"></th>                
                <th data-tableexport-display="always" style="display: none;" >Hospital</th>
                
                <th data-tableexport-display="always" style="display: none;" >Bed</th>
                <th>Bed</th>
                <th data-tableexport-display="always" style="display: none;" >Patient</th>
                <th>Patient</th>
                <th data-tableexport-display="always" style="display: none;" >MRN</th>
                <th>MRN</th>
                
                <th>Status</th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th style="display: none;"></th>
                <th>Action</th>
              </tr>
            </thead>
            <thead class="filters">
              <tr>
                <th></th>
                <th></th>
                <th style="display:none;"></th>                
                <th data-tableexport-display="always" style="display: none;" ></th>
               
                <th data-tableexport-display="always" style="display: none;" ></th>
                <th></th>
                <th data-tableexport-display="always" style="display: none;" ></th>
                <th></th>
                <th data-tableexport-display="always" style="display: none;" ></th>
                <th></th>
                
                <th></th>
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
$( document ).on( "click", ".delete_order_id", function(e) 
{ 
  var delete_order_id=$(this).attr('data-id');
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":delete_order_id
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
              url: "<?php echo base_url(); ?>Warduser_cntrl/order_delete",
              type: "POST",
              data: 
              {
                "delete_id":delete_order_id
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

$( document ).on( "click", ".draft_order_id", function(e) 
{ 
  var draft_order_id=$(this).attr('data-id');
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":draft_order_id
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
          text: "want to draft order!!",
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
              url: "<?php echo base_url(); ?>Warduser_cntrl/draft_user_order",
              type: "POST",
              data: 
              {
                "delete_id":draft_order_id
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
});

$( document ).on( "click", ".publish_order_id", function(e) 
{ 
  var publish_order_id=$(this).attr('data-id');
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":publish_order_id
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
          text: "want to publish order!!",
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
              url: "<?php echo base_url(); ?>Warduser_cntrl/publish_user_order",
              type: "POST",
              data: 
              {
                "delete_id":publish_order_id
              },
              success: function (data) 
              { 
                swal(
                {
                  title: "Publish Order!",
                  text: "Your order is published",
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

$( document ).on( "click", ".pickup_order_id", function(e) 
{ 
  var pickup_order_id=$(this).attr('data-id');
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":pickup_order_id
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
          title: "Confirm Pickup Request!!",
          text: "Are you sure?",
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
              url: "<?php echo base_url(); ?>Warduser_cntrl/pickup_order_request_cntrl",
              type: "POST",
              data: 
              {
                "Order_id":pickup_order_id
              },
              success: function (data) 
              { 
                if(data==1)
                {
                  swal(
                  {
                    title: "You Can't Pickup This Order !",
                    text: "Transfer Request Registered.",
                    type: "error",
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Ok"
                  });
                }
                else
                {
                  swal(
                  {
                    title: "Order Pickup Request Lodge!",
                    text: "Your Request is Complated",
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
//---Start Send Faulty Request----------------------------------------------------------
$( document ).on( "click", ".faulty_request_id", function(e) 
{ 
  var order_id=$("#delete_id_"+$(this).attr('data-id')).val(); 
  var hospital_id=$("#hospital_id_"+$(this).attr('data-id')).val(); 
  var ward_id=$("#old_ward_id_"+$(this).attr('data-id')).val(); 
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
        $.ajax(
        {
          url: "<?php echo base_url(); ?>Warduser_cntrl/order_transfer_status_check_Cntrl",
          type: "POST",
          data: 
          {
            order_id:order_id
          },
          success: function (data) 
          { 
            if(data==1)
            {
              swal(
              {
                title: "You can`t fault this item!",
                text: "Transfer request already registered.",
                type: "error",
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Ok"
              });
            }
            else
            {
              var url = '<?php echo base_url();?>wards/falutyrequest';
              var form = $('<form action="' + url + '" method="post">' +
              '<input type="hidden" name="order_id" value="' + order_id + '" />' +
              '<input type="hidden" name="hospital_id" value="' + hospital_id + '" />' +
              '<input type="hidden" name="ward_id" value="' + ward_id + '" />' +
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
});
//---End - Send Faulty Request------------------------------------

<?php foreach ($order_list as $key => $order_row) {  ?>

$(document).on("change","#transfer_ward_id<?php echo $order_row['id']; ?>", function(e)   
{
  var ward_id=$('#transfer_ward_id<?php echo $order_row['id']; ?>').val();
  var hospital_id=$("#hospital_id_<?php echo $order_row['id']; ?>").val();

  var html='';
    
  $.ajax(
  {
    url: "<?php echo base_url(); ?>Warduser_cntrl/onchange_ward_name_cntrl",
    type: "POST",
    data: 
    {
      hospital_id:hospital_id,
      ward_id:ward_id    
    },
    success:function(data)
    {
      $("#transfer_user_id<?php echo $order_row['id']; ?>").val();  

      var result=$.parseJSON(data);

      html='<option value="-1">Select User</option>'

      $( result ).each(function(k,v ) 
      {
        html +='<option value='+v['id']+'>'+v['firstname']+' '+v['lastname']+'</option>';           
      });
      
      $("#transfer_user_id<?php echo $order_row['id']; ?>").empty().append(html);
      $("#transfer_bed_id<?php echo $order_row['id']; ?>").empty().append('<option value="-1">Select Bed</option>');
    },
    error:function(data)
    {
    }
  });
}); 

$(document).on("change","#transfer_user_id<?php echo $order_row['id']; ?>", function(e)   
{
  var bed_id=$('#bed_id').val();
  
  var user_id=$('#transfer_user_id<?php echo $order_row['id']; ?>').val();

  var html='';
    
  $.ajax(
  {
    url: "<?php echo base_url(); ?>Warduser_cntrl/onchange_ward_user_cntrl",
    type: "POST",
    data: 
    {
      user_id:user_id    
    },
    success:function(data)
    {
      $("#transfer_bed_id<?php echo $order_row['id']; ?>").val();  
      var result=$.parseJSON(data);
      html='<option value="-1">Select Bed</option>'

      $( result ).each(function(k,v ) 
      {
        if(bed_id!=v['id'])
        {
          html +='<option value='+v['id']+'>'+v['bed_name']+'</option>';             
        }
      });
      $("#transfer_bed_id<?php echo $order_row['id']; ?>").empty().append(html);
    },
    error:function(data)
    {
    }
  });
}); 

<?php } ?>
</script> 

<script type="text/javascript">
  var oTable; 
$(document).ready(function () 
{
  oTable =   $('#warduserallorder').dataTable(
  {
   "sDom": 'lfrtipT',
    "aaSorting": [[13, "desc"]],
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
      "deferLoading": 57
    },
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_warduser_orderlist_admin'; ?>',

    'fnServerData': function (sSource, aoData, fnCallback) 
    {
      $.ajax({
        'dataType': 'json',
        'type': 'POST',
        'url': sSource,
        'data': aoData,
        'success': fnCallback
      });
    },
    "aoColumns":[ {"mRender": warduser_view_order,"sType": "natural"},
                  {"mRender": order_alldatetime},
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
                  {"mRender": ''},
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
                  {"mRender": ''},
                 
                  {"mRender": row_status},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": action_warduser_orderlist_admin,"bSearchable": false}],
  })

  .dtFilter(
    [{column_number: 0, filter_default_label: "Order Id", filter_type: "text", data: []},
    {column_number: 1, filter_default_label: "Order Date", filter_type: "text", data: []},
   
    {column_number: 5, filter_default_label: "Bed", filter_type: "text", data: []},
    {column_number: 7, filter_default_label: "Patient", filter_type: "text", data: []},
    {column_number: 9, filter_default_label: "MRN", filter_type: "text", data: []}, 
    
    {column_number: 10, filter_default_label: "All",filter_type: "select", data: ['Pending','OnRoute','OnRent','Pickup','OnPickup','Completed','Deleted'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'}
    ], "header")


// Date range filter
minDateFilter = "";
maxDateFilter = "";
$('#dtFilter-filter--warduserallorder-1').prop('readonly',true);
  $("#dtFilter-filter--warduserallorder-1").datepicker({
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
     document.getElementById("dtFilter-filter--warduserallorder-1").value = "";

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
      var dtFilter_date =$('#dtFilter-filter--warduserallorder-1').val();

        if(minDateFilter=="" && maxDateFilter=="")
        {
           return true;
        }
        else if(iFini==="" && iFfin==="" &&  dtFilter_date==="")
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
</script>
