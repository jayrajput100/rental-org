<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>Hospital Ward</h4>
        </div>
        <div class="tbl-cell col-lg-6"> </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill"> <a data-toggle="collapse"
	   data-parent="#accordion"
	   href="#collapseOne"
	   aria-expanded="true"
	   aria-controls="collapseOne" class="headerlink">
      <header class="card-header" role="tab" id="headingOne">Add Hospital Ward <i class="font-icon font-icon-arrow-down"></i> </header>
      </a>
      <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
        <div class="card-block"> 
          <form  method="post" action="" enctype="multipart/form-data">
            <div class="row">
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <input type="text" class="form-control"  placeholder="Hospital Ward Name" name="txt_ward_name"  id="txt_ward_name" onkeypress="return onlyAlphaNumeric(event)">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <input type="text" class="form-control"  placeholder="Ward Sort Name" name="sort_name"  id="sort_name" onkeypress="return onlyAlphaNumeric(event)">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <textarea rows="4" class="form-control" placeholder="Remarks" name="txt_ramarks" id="txt_ramarks"></textarea>
                </fieldset>
              </div>
              <div class="col-lg-10">
                <div class="checkbox-toggle -large">
                  <input type="checkbox" class="input" name="status" id="status" checked >
                  <label for="status">Status</label>
                </div>
              </div>
              <div class="col-lg-2">
                <input type="button" id="submit" value="Save" class="btn btn-success btn-block">
              </div>
            </div>
          </form>
        </div>
      </div>
    </section>
    <section class="card card-blue-fill">
      <header class="card-header"> List Hospital Ward </header>
      <div class="card-block">
       <div class="table-responsive">

            <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#hospitalwardlist', {type: 'excel',fileName:'Hospital Wards', ignoreColumn:[4,5]});">  XLS </a>
      
       <a class="btn" href="#" data-toggle="modal" onClick="doExport('#hospitalwardlist',
                      {type: 'pdf',fileName:'Hospital Wards',ignoreColumn:[4,5],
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
          
        <table id="hospitalwardlist" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th>Hospital Ward Name</th>
              <th>Ward Code</th>
              <th>Remarks</th>
              <th>Status</th>
              <th style="display: none;"></th>
              <th>Action</th>
            </tr>
          </thead>
         <thead class="filters">
            <tr>
             <th></th>
             <th></th>
             <th></th>
             <th></th>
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
      </div></div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script>
$(document).ready(function()
{ 
  //----Start----Submit Data--------------------- 
  $("#submit").click(function()
  { 
    var ward_name    = $("#txt_ward_name").val();
    var sort_name    = $("#sort_name").val();
    var remarks      = $("#txt_ramarks").val();
             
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

      if(ward_name=="")
      {
        swal({
        title: "Enter Ward Name...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      else if(sort_name=="")
      {
        swal({
        title: "Enter Ward Sort Name...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
        });
        return true;
      }
      else
      {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url();?>Hospital_cntrl/Insert_Hospital_Ward_Cntrl_HW", 
            data: {a_ward_name: ward_name,sort_name:sort_name,a_remarks: remarks, a_status:value },
            success:function(data)
            {
              if(data==1)
              {
                swal(
                {
                  title: "Ward Name Already Exist...",
                  text: "You clicked the button!",
                  type: "error",
                  confirmButtonClass: "btn-danger",
                  confirmButtonText: "Ok"
                });
              }
              else if(data==2)
              {
                swal(
                {
                  title: "Ward Code Already Exist...",
                  text: "You clicked the button!",
                  type: "error",
                  confirmButtonClass: "btn-danger",
                  confirmButtonText: "Ok"
                });
              }
              else 
              {
                swal(
                {
                  title: "Record added successfully!!",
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
   });
   //----End----Submit Data---------------------
 }); 
  
  $( document ).on( "click", ".status_update_ward", function(e) {
  var id           =  $("#delete_id_"+$(this).attr('data-id')).val();
  var status_field =  $("#status_"+$(this).attr('data-id')).val(); 
   <?php foreach ($hospital_ward_record as $hospital_ward_row){ ?>
  var hospital_ward = "<?php echo $hospital_ward_row['ward_id']; ?>";

  if(hospital_ward==id && status_field==1)
  {  
    swal(
    {
      title: "Ward already allocated in Hospital !!",
      text: "You Can Not Delete this Ward.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    }); 
    return true;
  }
  <?php } ?>

  <?php foreach ($order_ward_record as $OWR){ ?>
  var order_ward = "<?php echo $OWR['ward_id']; ?>";

  if(order_ward==id  && status_field==1)
  {  
    swal(
    {
      title: "Ward already allocated in Order !!",
      text: "You Can Not Delete this Ward.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    }); 
    return true;
  }
  <?php } ?>
  if(status_field==1)
  {
    swal(
    {
      title: "Are you sure, want to inactive status!",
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
          url: "<?php echo base_url();?>Hospital_cntrl/Status_Update_Hospital_Ward_Cntrl_HW", 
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
              text: "Status Inactive",
              type: "success",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm) 
            {
                location.reload();   
            }); 
          },
        });
      } 
    });
  }
  else if(status_field==0)
  {
    swal(
    {
      title: "Are you sure, want to active status!",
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
          url: "<?php echo base_url();?>Hospital_cntrl/Status_Update_Hospital_Ward_Cntrl_HW", 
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
              text: "Status Active.",
              type: "success",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm) 
            {
              location.reload();   
            }); 
          },
        });
      } 
    });
  }
});

 $( document ).on( "click", ".delete_ward", function(e) {
  var hospital_ward_id=$(this).attr('data-id');

  <?php foreach ($hospital_ward_record as $hospital_ward_row){ ?>
  var hospital_ward = "<?php echo $hospital_ward_row['ward_id']; ?>";

  if(hospital_ward==hospital_ward_id)
  {  
    swal(
    {
      title: "Ward already allocated in Hospital !!",
      text: "You Can Not Delete this Ward.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    }); 
    return true;
  }
  <?php } ?>

  <?php foreach ($order_ward_record as $OWR){ ?>
  var order_ward = "<?php echo $OWR['ward_id']; ?>";

  if(order_ward==hospital_ward_id)
  {  
    swal(
    {
      title: "Ward already allocated in Order !!",
      text: "You Can Not Delete this Ward.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    }); 
    return true;
  }
  <?php } ?>

  swal(
  {
    title: "Are you sure Want To Delete The Record?",
    text: "",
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
        url: "<?php echo base_url(); ?>Hospital_cntrl/Delete_Hospital_Ward_Cntrl_HW",
        type: "POST",
        data: 
        {
          "delete_id":hospital_ward_id
        },
        success: function (data) 
        { 

          swal(
          {
            title: "Deleted!",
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
var oTable;
$(document).ready(function () 
{
  oTable =   $('#hospitalwardlist').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_hospital_ward_index_admin'; ?>',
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
                  {"mRender": get_hospital_ward_name},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": Active_Inactive_Status,"bSearchable":false},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": action_hospital_ward_index_admin,"bSearchable":false}
                  ],
    })
    .dtFilter([
      {column_number: 0, filter_default_label: "Search WardName", filter_type: "text", data: []},
      {column_number: 1, filter_default_label: "Search Ward Code", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Search Remarks", filter_type: "text", data: []},
      {column_number: 3, filter_default_label: "All",filter_type: "select", data: ['Active','Inactive'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'}
      ], "header")
  });
</script>



