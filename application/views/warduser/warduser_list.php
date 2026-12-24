<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>WardUser - List</h4>
        </div>
        <div class="tbl-cell col-lg-10">
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">WardUser - List</header>
    <div class="card-block">
      <div class="table-responsive">
        <div class="exp_buttons" style="float:right;">    
          <a class="btn" href="#" data-toggle="modal" onClick="doExport('#wardindexpage', {type: 'excel',fileName:'WardUsers', ignoreColumn:[6,7,8,9]});">  XLS </a>
        
          <a class="btn" href="#" data-toggle="modal" onClick="doExport('#wardindexpage',
                        {type: 'pdf',fileName:'WardUsers',ignoreColumn:[6,7,8,9],
                          jspdf: {orientation: 'l',
                            margins: {right: 10, left: 10, top: 40, bottom: 40},
                            autotable: {styles: {fillColor: 'inherit',
                                                 textColor: 'inherit',
                                                 fillStyle: 'DF',
                                                 lineColor: 200,
                                                 lineWidth: 0.1},
                                        tableWidth: 'auto'}}});">
            PDF 
          </a>
        </div>   
      <br>
      <br>
      <table id="wardindexpage" class="display table table-bordered" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>WardUser Name</th>
            <th>Hospital Name</th>
            <th>Ward Name</th>
            <th>Contact No</th>
            <th>Email</th>
            <th>Status</th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th>Action</th>
          </tr>
        </thead>
        <thead class="filters">
          <tr>
            <th ></th>
            <th ></th>
            <th ></th>
            <th ></th>
            <th ></th>
            <th ></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th ></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="10" class="dataTables_empty">loading data from server</td>
          </tr>
        </tbody>
        <tfoot>
        </tfoot>
      </table>
      </div>
    </div>
  </section>
</div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
  $( document ).on("click", ".status_update", function(e) 
  { 
    
    var id=$("#delete_id_"+$(this).attr('data-id')).val(); 
    var status_field =  $("#status_"+$(this).attr('data-id')).val(); 
    
    if(status_field==1)
    {
      swal(
        {
          title: "Are you sure to inactive status!",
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
          $.ajax({type: "POST",
                  url: "<?php echo base_url();?>Warduser_cntrl/Status_Update_Ward_User_Cntrl", 
                  data: {id:id, status_field:status_field},
                  
                  success:function(data)
                  {
                    swal({title: "Inactive!",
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
                  error:function()
                  {
                  }
                });
          } 
        });
      }
      else if(status_field==0)
      {
        swal({title: "Are you sure to active status!",
              type: "warning",
              showCancelButton: true,
              confirmButtonClass: "btn-success",
              confirmButtonText: "Yes",
              cancelButtonText: "No",
              closeOnConfirm: false,
              closeOnCancel: true},
        function(isConfirm) 
        {
          if (isConfirm) 
          {
              $.ajax({type: "POST",
                      url: "<?php echo base_url();?>Warduser_cntrl/Status_Update_Ward_User_Cntrl", 
                      data: {id:id, status_field:status_field},
              success:function(data)
              {
                swal({title: "Active!",
                      text: "Status Active.",
                      type: "success",
                      showConfirmButton: false,
                      timer: 1500},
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
   </script>
  <script type="text/javascript">
  $( document ).on( "click", ".delete_warehouse", function(e) 
  { 
    var Current_User_Id=$(this).attr('data-id');

  <?php 
   if(is_array($WardUser_Validate))
   {
   foreach ($WardUser_Validate as $key => $WUV){ ?>
    var Avail_User_Id="<?php echo $WUV['order_created_user_id']; ?>";

    if(Current_User_Id==Avail_User_Id)
    {
      swal(
      {
        title: "WardUser is already used !!",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      });
      return true;
    }
    <?php } } ?>

    swal(
        {
          title: "Are you sure to delete this record??",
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
              url: "<?php echo base_url(); ?>Warduser_cntrl/Delete_Ward_User_Cntrl",
              type: "POST",
              data: 
              {
                "id":Current_User_Id
              },

              success: function (data) 
              { 
                swal(
                {
                  title: "Deleted!",
                  text: "record is removed.",
                  type: "success",
                  //confirmButtonClass: "btn-success"
                  showConfirmButton: false,
                  timer: 1000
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
          else 
          {
            swal({
              title: "Cancelled",
              text: "Cancelled",
              type: "error",
              confirmButtonClass: "btn-danger"
            });
          }
        });
      });
  
    function submit(name)
    {
      $("#frm"+name).submit();
    }
    </script>

<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  oTable =   $('#wardindexpage').dataTable(
  {
   "sDom": 'lfrtipT',
    "aaSorting": [[6, "desc"]],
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_warduser_index_admin'; ?>',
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
      "aoColumns":[{"mRender":get_warduser_name},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": Active_Inactive_Status,"bSearchable":false},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender":action_warduser_index_admin,"bSearchable":false}],
    })
    .dtFilter([
            {column_number: 0, filter_default_label: "Search WardUser", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: "Search Hospital", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "Search Ward", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "Search Contact No", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "Search EMail", filter_type: "text", data: []}, 
            {column_number: 5, filter_default_label: "All",filter_type: "select", data: ['Active','Inactive'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'}
             ], "header")
    });
</script>
