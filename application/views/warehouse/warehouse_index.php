<style type="text/css">
div.pac-container 
{
	z-index: 1051 !important;
}
</style>

<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-3">
          <h4>Warehouse</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill"> <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="headerlink">
      <header class="card-header" role="tab" id=" headingOne">Add Warehouse <i class="font-icon font-icon-arrow-down"></i> </header>
      </a>
      <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
        <div class="card-block">
          <form method="post" id="Warehouse" enctype="multipart-form/data" action="">
            <div class="row">
              <div class="col-lg-6">
                <fieldset class="form-group required">
                  <label class="form-label">Warehouse Name</label>
                  <input type="text" class="form-control" name="warehouse_name" id="warehouse_name"  placeholder="Warehouse Name" onkeypress="return onlyAlphaNumeric(event)">
                </fieldset>
              </div>
              <div class="col-lg-6">
                <fieldset class="form-group required">
                  <label class="form-label">Cab Number</label>
                  <input type="text" class="form-control" name="cab_number" id="cab_number"  placeholder="Cab Number" onkeypress="return onlyAlphaNumeric(event)" maxlength="20">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <label class="form-label">Warehouse Address </label>
                  <input type="text" class="form-control google-address" name="warehouse_address" id="warehouse_address"  placeholder="Warehouse Address">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <textarea rows="4" class="form-control" name="remarks" id="remarks" placeholder="Remarks"></textarea>
                </fieldset>
              </div>
              <div class="col-lg-10">
                <div class="checkbox-toggle -large">
                  <input type="checkbox" class="input" name="status" id="status" checked >
                  <label for="status">Status</label>
                </div>
              </div>
              <div class="col-lg-2">
                <input type="button" class="btn btn-success swal-btn-success" style="width:80%;" name="submit" id="submit" Value="Save">
              </div>
            </div>
          </form>
        </div>
      </div>
    </section>
    <section class="card card-blue-fill">
      <header class="card-header"> List Warehouse </header>
      <div class="card-block">
       <div class="table-responsive">

         <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#warehouselist', {type: 'excel',fileName:'WareHouse', ignoreColumn:[0,6,7]});">  XLS </a>
      
       <a class="btn" href="#" data-toggle="modal" onClick="doExport('#warehouselist',
                      {type: 'pdf',fileName:'WareHouse',ignoreColumn:[0,6,7],
                        jspdf: {orientation: 'l',
                          margins: {right: 10, left: 10, top: 40, bottom: 40},
                          autotable: {styles: {fillColor: 'inherit',
                                               textColor: 'inherit',
                                               fillStyle: 'DF',
                                               lineColor: 200,
                                               lineWidth: 0.1},
                                      tableWidth: 'auto'}}});">
         PDF </a>
         
      </div>   
          <br><br>

          
        <table id="warehouselist" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th style="display: none;"></th>
              <th>Warehouse Name</th>
              <th>Cab Number</th>
              <th>Address</th>
              <th>Remarks</th>
              <th>Status</th>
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
              <th ></th>
              <th ></th>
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
<script type="text/Javascript"> 
$("#submit").click(function()
{ 
  var warehouse_name    = $("#warehouse_name").val();
  var cab_number        = $("#cab_number").val();
  var warehouse_address = $("#warehouse_address").val();
  var remarks           = $("#remarks").val();
              
  inputs = $('.input');
  inputs.each(function() 
  {
    var value;
      
    if( $( this ).attr( 'type' ) === 'checkbox' ) 
    {
      value = $(this).is( ':checked' ) ? 1: 0;
    }
    else
    {
      value = $(this).val();
    }
    if(warehouse_name=="")
    {
      swal({
      title: "Please Enter Warehouse Name!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }
    else if(cab_number=="")
    {
      swal({
      title: "Please Enter Cab Number!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }
    else if(warehouse_address=="")
    {
      swal({
      title: "Please Enter Warehouse Address!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });  
    }
    else
    {
      $.ajax({type: "POST",
              url: "<?php echo base_url();?>Warehouse_cntrl/warehouse", 
              data: {warehouse_name: warehouse_name,cab_number: cab_number, warehouse_address:warehouse_address, remarks: remarks, status:value },
              success:function(data)
              {
                if(data==1)
                {
                  swal(
                  {
                    title: "Warehouse Name Already Exist, Please Change...",
                    type: "error",
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Ok"
                  });
                }
                else 
                {
                  swal(
                  {
                    title: "Warehouse added successfully!!",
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
            //Ajax End
          }
        });
        //End Status Check box 
      });
      //End Submit 
</script> 
<script type="text/Javascript">


$( document ).on( "click", ".status_update_warehouse", function(e) {       

  var Warehouse_Id=$(this).attr('data-id');
/*
  <?php foreach($Check_Driver_Table as $CDT){ ?> 
  var CDT_Warehouse_Id="<?php echo $CDT['warehouse_id']; ?>";

  if(Warehouse_Id==CDT_Warehouse_Id)
  {  
    swal(
    {
      title: "Already allocated to Driver!",
      text: "You Can't update Status of this WareHouse'.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>

  <?php foreach($Check_Product_Item as $CPI){ ?> 
  var CPI_Warehouse_Id="<?php echo $CPI['warehouse_id']; ?>";

  if(Warehouse_Id==CPI_Warehouse_Id)
  {  
    swal(
    {
      title: "Already allocated to Products!",
      text: "You Can't update Status of this WareHouse'.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
*/
  var id           =  $("#delete_id_"+$(this).attr('data-id')).val();
  var status_field =  $("#status_"+$(this).attr('data-id')).val();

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
          url: "<?php echo base_url();?>Warehouse_cntrl/warehouse_status_update", 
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
              text: "Warehouse is inactive.",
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
          url: "<?php echo base_url();?>Warehouse_cntrl/warehouse_status_update", 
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
              text: "Warehouse is active.",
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
$( document ).on( "click", ".delete_warehouse", function(e) {

  var Warehouse_Id=$(this).attr('data-id');

  <?php foreach($Check_Driver_Table as $CDT){ ?> 
  var CDT_Warehouse_Id="<?php echo $CDT['warehouse_id']; ?>";

  if(Warehouse_Id==CDT_Warehouse_Id)
  {  
    swal(
    {
      title: "Already allocated to Driver!",
      text: "You Can Not Delete this WareHouse.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
    
  <?php foreach($Check_Product_Item as $CPI){ ?> 
  var CPI_Warehouse_Id="<?php echo $CPI['warehouse_id']; ?>";

  if(Warehouse_Id==CPI_Warehouse_Id)
  {  
    swal(
    {
      title: "Already allocated to Products!",
      text: "You Can Not Delete this WareHouse.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>

  swal(
  {
    title: "Are you sure?",
    text: "want to delete warehouse!!",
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
        url: "<?php echo base_url(); ?>Warehouse_cntrl/warehouse_status_delete",
        type: "POST",
        data: 
        {
          "delete_id":Warehouse_Id
        },
        success: function (data) 
        { 
          swal(
          {
            title: "Deleted!",
            text: "Warehouse is deleted",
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
});

</script> 
<script type="text/javascript">
google.maps.event.addDomListener(window, 'load', function () 
{
  var places = new google.maps.places.Autocomplete(document.getElementById('warehouse_address'));
  
  google.maps.event.addListener(places, 'place_changed', function () 
  {
     var place = places.getPlace();
     var address = place.formatted_address;
     var latitude = place.geometry.location.lat();
     var longitude = place.geometry.location.lng();
  });
});
//--------
</script> 

<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  oTable =   $('#warehouselist').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_warehouse_index_admin'; ?>',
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
                  {"mRender": get_warehouse_name},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": Active_Inactive_Status,"bSearchable":false},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": action_warehouse_index_admin,"bSearchable":false}
                  ],
    })
    .dtFilter([
      {column_number: 1, filter_default_label: "Search WareHouse", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Search Cab.No", filter_type: "text", data: []},
      {column_number: 3, filter_default_label: "Search Address", filter_type: "text", data: []},
      {column_number: 4, filter_default_label: "Search Remarks", filter_type: "text", data: []},
      {column_number: 5, filter_default_label: "All",filter_type: "select", data: ['Active','Inactive'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'}
    ], "header")
  });    
</script>



