<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-5">
        <h4>Stock View</h4> <span class="label label-primary"><?php echo $Product_Record[0]['product_name']; ?></span> 
      </div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <?php  if(isset($Product_Record)) {  ?>
  <section class="card card-blue-fill ">
    <header class="card-header"  id="headingOne">
      <div class="col-lg-8">
       <?php echo $Product_Record[0]['product_name']; ?>
      </div>
      <div class="col-lg-4">
        <div class="right">
        </div>
      </div>  
    </header>
    <div class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
      <div class="row">
        <div class="col-lg-4">
          <div class="form-group alert alert-info alert-border-left ">
            <strong>Primary Category:</strong>
            <?php echo $Product_Record[0]['cat_name']; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group alert alert-info alert-border-left">
            <strong>Secondary Category:</strong>
            <?php echo $Product_Record[0]['cat_name']; ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group alert alert-info alert-border-left">
            <strong>Item Status:</strong>
            <?php echo $Product_Record[0]['product_item_status']; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <section class="card card-blue-fill">
    <header class="card-header"><?php echo $Product_Record[0]['product_name']; ?> Stock List</header>
    <?php } ?>
    <div class="card-block">
      <table id="warehousestockdetailview" class="display table table-bordered" cellspacing="0" width="100%">
        <thead>
          <tr>
            <th>Barcode/Serial</th>
            <th>Company INC</th>
            <th>Warehouse</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="10" class="dataTables_empty">loading data from server</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  var wrh_id='<?php echo $_POST["wrh_id"]; ?>';
  var prd_id='<?php echo $_POST["prd_id"]; ?>';

  oTable =   $('#warehousestockdetailview').dataTable(
  {
    "sDom": 'lfrtipT',
    "aaSorting": [[0, "desc"]],
    "aLengthMenu":[[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
    'bProcessing': true, 
    'bServerSide': true,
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_Warehouse_Stock_detail_view_admin'; ?>',

    'fnServerParams': function ( aoData ) 
    {
      aoData.push( 
      {"name": "warehouse_id","value": wrh_id},
      {"name": "product_id","value": prd_id}
       );
    },
    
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
                  {"mRender": ''}
                  ],
    })
  });    
</script>
