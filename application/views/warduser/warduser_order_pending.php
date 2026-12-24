<div class="page-content">
<header class="page-content-header">
<div class="tbl">
  <div class="tbl-row">
    <div class="tbl-cell col-lg-2">
      <h4>Pending Orders</h4>
    </div>
  </div>
</div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      Pending Orders
    </header>
    <div class="card-block"> 
      <div class="table-responsive">
       
      <br>
      <br>
        <table id="warduserorderpending" class="display table table-bordered" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Order Id</th>
            <th>Order Date</th>
           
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
            <th width="10%">Action</th>
          </tr>
        </thead>
        <thead class="filters">
          <tr>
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

//--Start-------------Delete Pending Order-----------------------------------------
$( document ).on( "click", ".pending_order_id", function(e) 
{ 
  var pending_order_id=$(this).attr('data-id');
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":pending_order_id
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
                "delete_id":pending_order_id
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
//--End-------------Delete Pending Order-----------------------------------------

//--Start-------------Draft Order------------------------------------------------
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
                  text: "Your order is drafted",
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
//--End-------------Draft Order-----------------------------------
</script>

<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  oTable =   $('#warduserorderpending').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_warduser_order_pending_admin'; ?>',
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
                  {"sType": "natural","mRender": pending_warduser_view_order},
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
                  {"mRender": function (data,type) { return common(data,8,type); } },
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
                  {"mRender": action_warduser_order_pending_admin,"bSearchable": false}],
    })
    .dtFilter([
            {column_number: 0, filter_default_label: "Order Id", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: ["Order Date"], filter_type: "text", data: []},
            {column_number: 2, filter_default_label: ["Required Date"], filter_type: "text", data: []},
           
            {column_number: 6, filter_default_label: "Bed", filter_type: "text", data: []}, 
            {column_number: 8, filter_default_label: "Patient", filter_type: "text", data: []}, 
            {column_number: 10, filter_default_label: "MRN", filter_type: "text", data: []}, 
           
            ], "header")

$('#dtFilter-filter--warduserorderpending-1').prop('readonly',true); 
$('#dtFilter-filter--warduserorderpending-2').prop('readonly',true);    
      $("#dtFilter-filter--warduserorderpending-1").datepicker({
        dateFormat: 'yy-mm-dd',
        numberOfMonths: 1,
        maxDate: new Date(),
        "onSelect": function(date) {
         oTable.fnDraw();
      },
    
     }).keyup(function() {
        oTable.fnDraw();
     });

     $("#dtFilter-filter--warduserorderpending-2").datepicker({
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
      var dtFilter_date =$('#dtFilter-filter--warduserorderpending-1').val();
      var datofini=moment(aData[iStartDateCol]).format("YYYY-MM-DD");
      // End order_Date

      //Start Required Date
      var iStartDateCol_required = 4;
      var dtFilter_date_required =$('#dtFilter-filter--warduserorderpending-2').val();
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