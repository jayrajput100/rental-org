<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-4">
          <h4>Warehouse Stock</h4>
        </div>
        <div class="tbl-cell col-lg-10">
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill">
      <header class="card-header">Warehouse Stock List</header>
        <div class="card-block">
          <!--<div class="exp_buttons" style="float:right;">    
            <a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_warehousestock', {type: 'excel',fileName:'Driver WareHouse Stock',ignoreColumn:[4]});">XLS</a>
            <a class="btn" href="#" data-toggle="modal" onClick="doExport('#driver_warehousestock',
{type: 'pdf',fileName:'Driver WareHouse Stock',ignoreColumn:[4],jspdf: {orientation: 'l',margins: {right: 10, left: 10, top: 40, bottom: 40},autotable: {styles: {fillColor: 'inherit',textColor: 'inherit',fillStyle: 'DF',lineColor: 200,lineWidth: 0.1},
tableWidth: 'auto'}}});">PDF</a>
          </div><br><br>-->
        <table id="driver_warehousestock" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
             <!-- <th>Sr.No</th>-->
              <th>Product Name</th>
              <th>Primary Category</th>
              <th>Secondry Category</th>
              <th>Product Quantity</th>
              <th>Action</th>

            </tr>
          </thead>
          <thead class="filters">
            <tr>
             <!-- <th></th>-->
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
              <td colspan="6" class="dataTables_empty">loading data from server</td>
          </tr>
       </tr>
    </tbody>
      </table>
    </div>
  </section>
 
</div>
</div>
<?php 
    $this->load->view('layout/admin_js.php');
    $this->load->view('driver/driver_user_js.php');
 ?>

<script>
   var oTable;
$(document).ready(function () 
{
  oTable =   $('#driver_warehousestock').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Driver_serverside_cntrl/fetch_driver_user_warehouse_stock'; ?>',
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
                   {"mRender": ''},
                   {"mRender": ''},
                   {"mRender": ''},
                   {"mRender": ''},
                   {"mRender":warehouse_stock_action,"bsearchable":false},
                 ]  
    })
    .dtFilter([
     
       {column_number: 0, filter_default_label: "Search Product Name", filter_type: "text", data: []},
       {column_number: 1, filter_default_label: "Search Pimary Category", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Search Secondary Category", filter_type: "text", data: []},
      {column_number: 3, filter_default_label: "Search Product Quantity", filter_type: "text", data: []},
      ], "header")
  }); 
</script> 
