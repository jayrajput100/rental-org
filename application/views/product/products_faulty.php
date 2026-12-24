<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-3">
          <h4>Faulty Products</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header">
      Faulty Product List
    </header>
    <div class="card-block">
    <div class="table-responsive">
       <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#faultyproductslist', {type: 'excel',fileName:'Faulty Products List',ignoreColumn:[0,4,5,6,7,8]});">  XLS </a>
      
       <a class="btn" href="#" data-toggle="modal" onClick="doExport('#faultyproductslist',
      {type: 'pdf',fileName:'Faulty Products List',ignoreColumn:[0,4,5,6,7,8],jspdf: {orientation: 'l',
      margins: {right: 10, left: 10, top: 40, bottom: 40},autotable: {styles: {fillColor: 'inherit',textColor: 'inherit',fillStyle: 'DF',lineColor: 200,lineWidth: 0.1},tableWidth: 'auto'}}});">
         PDF </a>
         
      </div>   
          <br><br>
          
      <table id="faultyproductslist" class="table table-striped table-bordered display nowrap" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th style="display: none;"></th>
            <th>Product Name</th>
            <th>Product Barcode</th>
            <th>Warehouse Name</th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
            <th style="display: none;"></th>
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
            <th style="display: none;"></th>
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
var oTable;

$(document).ready(function () 
{
  oTable =   $('#faultyproductslist').dataTable(
  {
   
    "sDom": 'lfrtipT',
    "aaSorting": [[3, "desc"]],
    "aLengthMenu":[[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
    'bProcessing': true, 
    "bServerside":true,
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_faulty_product_admin'; ?>',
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
        {"mRender": '',"sClass":'hide',"bSearchable": false}, 
        {"mRender":view_faulty_product},
        {"mRender": ''},
        {"mRender": ''},
        {"mRender": '',"sClass":'hide',"bSearchable": false}, 
        {"mRender": '',"sClass":'hide',"bSearchable": false},
        {"mRender": '',"sClass":'hide',"bSearchable": false}, 
        {"mRender": '',"sClass":'hide',"bSearchable": false}, 
        {"mRender": action_faulty_product_admin,"bSearchable": false}
        ],
     })
    .dtFilter([
      {column_number: 1, filter_default_label: "Search Product", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Search Barcode", filter_type: "text", data: []},
      {column_number: 3, filter_default_label: "Search WareHouse", filter_type: "text", data: []}], "header")
  });

  
</script>
