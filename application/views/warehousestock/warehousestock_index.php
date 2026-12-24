<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-12">
          <h4>Warehouse Stock</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid"> 
    <section class="card card-blue-fill">
      <form method="post" action ="<?php echo base_url();?>warehousestock/index">
        <header class="card-header">Select Warehouse </header>
        <div  class="card-block">
        <div class="col-lg-12">
        <div class="row">
          <div class="col-lg-3">
            <fieldset class="form-group">
              <select id="dd_warehouse_id"  name="dd_warehouse_id" class="form-control">
                <option value="-1">Select Warehouse</option>
                <option 
                  <?php 
                  if(isset($_POST['dd_warehouse_id']))
                  {
                    if($selected_warehouse == '0')
                    {
                      echo("selected");
                    }
                  }
                  ?> 
                  value="0">All
                </option>
                
                <?php
                foreach($WareHouse_Record as $WHR)
                {  
                  if($selected_warehouse!='0')
                  {
                    if (!empty($DB_warehouse[0]) || isset($DB_warehouse[0]))
                    {
                      $selected=($DB_warehouse[0]['warehouse_id'] == $WHR['id'])?"selected" : " ";
                    }
                    else
                    {
                      $selected="";
                    }
                  }
                  echo '<option value="'.$WHR['id'].'" '.$selected.'>'.$WHR['warehouse_name'].'</option>';
                }
                ?>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-2">
            <input type="submit" id="submit" value="Go" class="btn btn-success btn-block">
          </div>
        </div>
        </div>
        </div>
      </form>
    </section>
    <?php  if(isset($DB_warehouse)) 
          {  
            ?>
    <section class="card card-blue-fill">
      <header class="card-header">Warehouse Stock List</header>
      <div class="card-block">
        <div class="table-responsive">

            <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#warehousestocklist', {type: 'excel',fileName:'Warehouse Stock',ignoreColumn:[0,6,7]});">  XLS </a>
      
       <a class="btn" href="#" data-toggle="modal" onClick="doExport('#warehousestocklist',
                      {type: 'pdf',fileName:'Warehouse Stock',ignoreColumn:[0,6,7],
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
      <br>
    <br>
        <table id="warehousestocklist" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th style="display: none;"></th>
              <th>Product Name</th>
              <th>Primary Category</th>
              <th>Secondry Category</th>
              <th>Product Quantity</th>
              <th>WareHouse</th>
              <th style="display: none;"></th>
              <th width="10%">Action</th>
            </tr>
          </thead>
          <thead class="filters">
            <th style="display: none;"></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th style="display: none;"></th>
            <th></th>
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
    <?php } ?>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>

<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  var sel_dd_val=$("#dd_warehouse_id").val();

  oTable =   $('#warehousestocklist').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_warehouse_stock_search_admin'; ?>',

    'fnServerParams': function ( aoData ) 
    {
      aoData.push( 
      { 
        "name": "warehouse_id", 
        "value": sel_dd_val 
      } );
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
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": '',"sClass":'hide',"bSearchable": false},
                  {"mRender": action_warehouse_stock_search_admin,"bSearchable": false}
                  ],
    })
    .dtFilter([
      {column_number: 1, filter_default_label: "Product Name", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Primary Category", filter_type: "text", data: []},
      {column_number: 3, filter_default_label: "Secondry Category", filter_type: "text", data: []},
      {column_number: 4, filter_default_label: "Qty", filter_type: "text", data: []},
      {column_number: 5, filter_default_label: "WareHouse", filter_type: "text", data: []}
      ], "header")
  });    
</script>



