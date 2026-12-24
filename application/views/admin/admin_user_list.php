<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-3">
          <h4>Admin User</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header"> List Admin User </header>
      <div class="card-block">
       <div class="table-responsive">
         <table id="userlist" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th style="display:none;"></th>
              <th>User Name</th>
              <th>Contact Number</th>
              <th>Email</th>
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
  oTable =   $('#userlist').dataTable(
  {
   "sDom": 'lfrtipT',
    "aaSorting": [[0, "desc"]],
    "aLengthMenu":[[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
    'bProcessing': true, 
    'bServerside': true,
    'sPaginationType':'full_numbers',
    'responsive': true,
    "scrollX": true,
    "bFilter": true,
    "bSortCellsTop": true,
    "iDisplayLength": 15,
    
    "oLanguage": 
    {
      "sProcessing": "<img src='<?= base_url() ?>asset/img/loaderIcon.gif'>",
      "deferLoading": 57,
    },
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_admin_user'; ?>',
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
                  {"mRender":''},
                  {"mRender":''},
                  {"mRender":''},
                  {"mRender": admin_action,"bSearchable":false}
                  ],
    })
    .dtFilter([
      {column_number: 1, filter_default_label: "Search Admin User", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Search Contact Number", filter_type: "text", data: []},
      {column_number: 3, filter_default_label: "Search Email", filter_type: "text", data: []}
      
      ], "header")
  });    
$( document ).on( "click", ".delete_admin", function(e) 
{
  var id=$(this).attr('data-id');
  swal(
  {
    title: "Are you sure?",
    text: "want to delete User !!",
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
        url: "<?php echo base_url(); ?>Admin_cntrl/admin_user_delete",
        type: "POST",
        data: 
        {
          "delete_id":id
        },
        success: function (data) 
        { 

          swal(
          {
            title: "Deleted!",
            text: "Admin User is deleted.",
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
