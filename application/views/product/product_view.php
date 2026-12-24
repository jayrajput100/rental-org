<?php
  $json_value=$products_single_data[0]['scalable_value_json'];
  $myarray=json_decode($json_value,TRUE);
  if(!isset($products_single_data[0]['id']))
      redirect(site_url('product/index'));
?>
<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-6">
        <h4>View Product</h4>
        <span class="label label-primary"><?php echo $products_single_data[0]['product_name']; ?></span>
        <?php if($products_single_data[0]['status']==1){ ?>
        <span class="label label-success">Active</span>
        <?php } else { ?>
        <span class="label label-danger">Inactive</span>
        <?php } ?>
      </div>
      <div class="tbl-cell col-lg-6">
        <div class="right">
          <form method="post" action="<?php echo base_url(); ?>product/update" target="_self" style="display: inline-block;">
            <input type="hidden" name="product_id" id="product_id" value="<?php echo $products_single_data[0]['id']; ?>">
            <input type="hidden" name="category" id="category" value="<?php echo $products_single_data[0]['category_id']; ?>">
            <input type="hidden" name="all_parent_id" id="all_parent_id" value="2">
            <input type="hidden" name="all_menu_id" id="all_menu_id" value="3">
            <button type="submit" class="header-button btn btn-inline btn-secondary" ><span class="glyphicon glyphicon-pencil"></span> Edit Product</button>
          </form>
          <form method="post" action="<?php echo base_url(); ?>product/addmore" target="_self" style="display: inline-block;">
            <input type="hidden" name="product_id" id="product_id" value="<?php echo $products_single_data[0]['id']; ?>">
            <input type="hidden" name="category" id="category" value="<?php echo $products_single_data[0]['category_id']; ?>">
            <input type="hidden" name="all_parent_id" id="all_parent_id" value="2">
            <input type="hidden" name="all_menu_id" id="all_menu_id" value="3">
            <button class="header-button btn btn-inline btn-success" href="#"><span class="glyphicon glyphicon-plus-sign"></span> Add more Items</button>
          </form>
          <a href="<?php echo base_url()."product/index"; ?>" class="btn btn-primary right"><i class="glyphicon glyphicon-list"></i> List All Products</a> </div>
      </div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill ">
    <header class="card-header"  id="headingOne">
      <div class="col-lg-8"> Product Details </div>
    </header>
    <div class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
      <div class="row">
        <div class="col-lg-12">
          <div class="form-group alert alert-info alert-border-left "> <strong>Product Name:</strong> <?php echo $products_single_data[0]['product_name']; ?> </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group alert alert-info alert-border-left "> <strong>Primary Category:</strong>
            <?php foreach ($product_data1 as $primary) { ?>
            <?php if($products_single_data[0]['category_id']==$primary['cat_id']){ echo  $primary['cat_name'];} ?>
            <?php } ?>
          </div>
        </div>
   
        <div class="col-lg-4">
          <div class="form-group alert alert-info alert-border-left"> <strong>Secondary Category:</strong>
            <?php foreach ($secondary_data as $secondary) { ?>
            <?php if($products_single_data[0]['subcategory_id']==$secondary['scat_id']) { echo $secondary['scat_name']; } ?>
            <?php } ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="alert alert-info alert-border-left form-group"> <strong>Rent Cost:</strong>  <?php echo $this->fetchdataview->get_currency_format().$products_single_data[0]['rent_cost']; ?> </div>
        </div>
        
      </div>
      <?php if($products_single_data[0]['is_scalable']==1){ ?>
      <div class="form-group alert alert-info alert-border-left"> <strong>Scalable:</strong>
        <div id="dvScalable" >
          <?php foreach($product_data2 as $key => $scalable){ ?>
            <?php if (!isset($myarray[$scalable['id']]) == "") { ?>
               <span class="label label-primary"> <strong> <?php echo $scalable['scalable_name']; ?> :</strong><?php echo $myarray[$scalable['id']]; ?></span> <?php }
               else
               { ?>
                   <span class="label label-primary"> <strong> <?php echo $scalable['scalable_name']; ?> :</strong><?php echo 0; ?></span>
               <?php } 
             } ?>
        </div>
      </div>
      <?php } ?>
      <div class="row">
        <div class="col-lg-12">
          <div class="alert alert-warning alert-border-left   fade in" role="alert"><strong>Remarks:</strong><?php echo $products_single_data[0]['remarks'];?></div>
        </div>
      </div>
    </div>
  </section>
  <section class="card card-blue-fill">
    <header class="card-header"> List Product Items </header>
    <div class="card-block">
      <div class="table-responsive">
        <table id="product_list_view" class="table table-striped table-bordered display nowrap" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th>Barcode / Serial</th>
              <th>Company INC</th>
              <th>Warehouse</th>
              <th>Product Status</th>
              <th>Hospital Name</th>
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
<?php $this->load->view('layout/admin_js.php'); ?>

<script type="text/javascript">
var oTable;
var tableTools;
var my_id='<?php echo $_POST["product_id"]; ?>';
$(document).ready(function () 
{
  oTable =   $('#product_list_view').dataTable(
  {
    "sDom": 'lfrtipT',
    "aaSorting": [[3, "ASC"]],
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_product_detail_view_admin'; ?>',

    'fnServerParams': function ( aoData ) 
    {
      aoData.push(
      {
        "name": "my_id",
        "value": my_id
      });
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
                  {"mRender": ''},
                  {"mRender": product_status},
                  {"mRender": product_hospital_name},
                  ],
    })
  });

</script>
