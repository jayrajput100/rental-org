<div class="page-content">
<header class="page-content-header">
<div class="tbl">
  <div class="tbl-row">
    <div class="tbl-cell col-lg-2">
      <h4>On Rent Orders</h4>
    </div>
  </div>
</div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
     On Rent Orders List
    </header>
    <div class="card-block">
      <div class="table-responsive"> 
        
      <br>
      <br>
        <table id="warduserorderonrent" class="display table table-bordered" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Order Id</th>
            <th>OnRent Date</th>
            <th style="display: none;"></th>
            <th data-tableexport-display="always" style="display: none;" >Hospital</th>
            
            <th data-tableexport-display="always" style="display: none;" >Bed</th>
            <th>Bed</th>
            <th data-tableexport-display="always" style="display: none;" >Patient</th>
            <th>Patient</th>
            <th data-tableexport-display="always" style="display: none;" >Deliver By</th>
            <th>Deliver By</th>
            <th data-tableexport-display="always" style="display: none;" >MRN</th>
            <th>MRN</th>
           
            <th style="display: none;"></th>
            <th style="display: none;"></th>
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
            title: "Confirm lodge Pickup Request ?",
            text: "Are You Sure !!",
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
              $.ajax({url: "<?php echo base_url(); ?>Warduser_cntrl/pickup_order_request_cntrl",
                      type: "POST",
                      data: {"Order_id":pickup_order_id},
                              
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
//--End-------------PickUp Order Request Order-----------------------------------

//--Start-------------PickUp Order Request-----------------------------------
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

var old_bd_id;
$(document).on("click",".warduser_order_transfer_mdl", function(e)   
{
  old_bd_id =  $("#old_bed_id_"+$(this).attr('data-id')).val();
});

<?php foreach ($order_list as $key => $order_row) {  ?>
/*$(document).on("change","#transfer_ward_id<?php echo $order_row['id']; ?>", function(e)   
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
  var bed_id=old_bd_id;
  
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
}); */

<?php } ?>

</script>

<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  oTable =   $('#warduserorderonrent').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_warduser_order_onrent_admin'; ?>',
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
                  {"sType": "natural","mRender": warduser_view_order},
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
                  {"mRender": function (data,type) { return common(data,8,type); } },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender":'' },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender":'' },
                  {"mRender": '',"sClass":'hide',"bSearchable":false,
                    "fnCreatedCell": function (nTd, sData, oData, iRow, iCol) 
                    {
                      $(nTd).attr('data-tableexport-display','always');
                    },
                  },
                  {"mRender":'' },
                 
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": action_warduser_order_onrent_admin,"bSearchable": false}
                  ],
    })
    .dtFilter([
            {column_number: 0, filter_default_label: "Order Id", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: "Order Date", filter_type: "text", data: []},
           
            {column_number: 5, filter_default_label: "Bed", filter_type: "text", data: []}, 
            {column_number: 7, filter_default_label: "Patient", filter_type: "text", data: []}, 
            {column_number: 9, filter_default_label: "Deliver By", filter_type: "text", data: []}, 
            {column_number: 11, filter_default_label: "MRN", filter_type: "text", data: []}, 
            
            ], "header")
      $('#dtFilter-filter--warduserorderonrent-1').prop('readonly',true); 
      $("#dtFilter-filter--warduserorderonrent-1").datepicker({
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
      var iStartDateCol = 2;
      var dtFilter_date =$('#dtFilter-filter--warduserorderonrent-1').val();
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