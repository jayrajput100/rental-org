<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-3">
          <h4>Faulty Scalable</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill"> <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="headerlink">
      <header class="card-header" role="tab" id=" headingOne">Add Faulty Scalable <i class="font-icon font-icon-arrow-down"></i> </header>
      </a>
      <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
        <div class="card-block">
          <form method="post" id="primary_category" enctype="multipart-form/data">
            <div class="row">
              <div class="col-lg-12">
                <fieldset class="form-group required">
                  <label class="form-label">Faulty Scalable Name</label>
                  <input type="hidden" name="status_id" id="status_id" value="1">
                  <input type="text" class="form-control"  placeholder="Faulty Scalable Name" name="faulty_scalable_name" id="faulty_scalable_name" onkeypress="return onlyAlphaNumeric(event)">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <textarea rows="4" class="form-control" placeholder="Remarks" name="remarks" id="remarks"></textarea>
                </fieldset>
              </div>
              <div class="col-lg-9">
                <div class="checkbox-toggle -large">
                  <input type="checkbox" class="input" name="status" id="status" checked >
                  <label for="status">Status</label>
                </div>
              </div>
              <div class="col-lg-3">
                <input type="button" class="btn btn-success btn-block swal-btn-success" style="width:80%;" name="submit" id="submit" Value="Save">
              </div>
            </div>
          </form>
        </div>
    </div>
    </section>
    <section class="card card-blue-fill">
      <header class="card-header"> List Faulty Scalable </header>
      <div class="card-block">
        <div class="table-responsive">
          <div class="exp_buttons" style="float:right;">    
            <a class="btn" href="<?php echo base_url(); ?>product/faultysequence">Sorting Faulty Scalable</a>
          </div>
          <br>
          <br>
          <table id="product_faulty_scalable_list" class="display table table-bordered" cellspacing="0" width="100%">
            <thead>
              <tr>
                <th>Faulty Scalable Name</th>
                <th>Remarks</th>
                <th>Status</th>
                <th style="display:none;"></th>
                <th>Action</th>
              </tr>
            </thead>
          <thead class="filters">
            <tr>
              <th></th>
              <th></th>
              <th></th>
              <th style="display:none;"></th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="3" class="dataTables_empty">loading data from server</td>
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
  oTable =   $('#product_faulty_scalable_list').dataTable(
  {
   "sDom": 'lfrtipT',
    "aaSorting": [[0, "asc"]],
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_faulty_scalable'; ?>',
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
                  {"mRender":view_faulty_scalable},
                  {"mRender":''},
                  {"mRender":Active_Inactive_Status,"bSearchable": false},
                  {"mRender":'',"sClass":'hide',"bSearchable": false},
                  {"mRender": faulty_scalable_action,"bSearchable":false}
                  ],
    })
    .dtFilter([
      {column_number: 0, filter_default_label: "Search Scalable Name", filter_type: "text", data: []},
      {column_number: 1, filter_default_label: "Search Remarks", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "All",filter_type: "select", data: ['Active','Inactive'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'}
    ], "header")
  });    
</script>

<script type="text/javascript">
$("#status").on("click", function () 
{ 
  if($(this).prop("checked") == true)
  {
     $("#status_id").val(1);
  }
  else
  {
     $("#status_id").val(0);
  }
});

$( document ).on( "click", "#submit", function(e) 
{ 
  var scalable_name=$("#faulty_scalable_name").val();
  var remarks=$("#remarks").val();
  var status=$("#status_id").val();
    if(scalable_name=="")
    {
      swal(
      {
        title: "Please Enter Faulty Scalable Name!",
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
        url: "<?php echo base_url();?>Product_cntrl/add_faulty_scalable_data", 
        data: 
        {
          scalable_name: scalable_name,
          remarks: remarks,
          status:status
        },
        success:function(data)
        {
          if(data==1)
          {
            swal(
            {
              title: "Faulty Scalable Name Already Exist...",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
            });
            return true;
          }
          else 
          {
            swal(
            {
              title: "Faulty Scalable added successfully!!",
              type: "success",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm)
            {
              window.location="<?php echo base_url(); ?>product/faultyscalable";
            }); 
          }
        },
        error:function(data)
        {
        }
      });
    }
  });
//---Start---------Status Update------------------------------------

$( document ).on( "click", ".faulty_status_update", function(e) 
{ 
  var id = $(this).attr('data-id');
  var status_field = $("#status_"+$(this).attr('data-id')).val();
    
  if(status_field==1)
  {
    swal(
    {
      title:"Do you want to inactive it?",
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
          url: "<?php echo base_url();?>Product_cntrl/Faulty_status_update", 
          data: 
          {
            id:id,
            status_field:status_field
          },
          success:function(data)
          { 
            swal(
            {
              title: "Inactive!",
              text: "Faulty Scalable is inactive.",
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
  else if(status_field==0)
  {
    swal(
    {
      title:"Do you want to Active it?",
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
          url: "<?php echo base_url();?>Product_cntrl/Faulty_status_update", 
          data: 
          {
            id:id,
            status_field:status_field
          },
          success:function(data)
          {

            swal(
            {
              title: "Active!",
              text: "Faulty Scalable is active.",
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
}); 
//---End---------Status Update------------------------------------
$( document ).on( "click", ".delete", function(e) 
{   
  var P_Cat_ID=$(this).attr('data-id');
  
  swal(
  {
    title: "Are you sure?",
    text: "want to delete faulty scalable name!!",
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
        url: "<?php echo base_url(); ?>Product_cntrl/faulty_scalable_delete",
        type: "POST",
        data: 
        {
          "delete_id":P_Cat_ID
        },
        success: function (data) 
        { 
          if(data==2)
          {
            swal(
            {
              title: "Faulty scalable name already in used!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
            });
          }
          else
          {
            swal(
            {
              title: "Deleted!",
              text: "faulty scalable name is deleted.",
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
});
</script>



