<?php if(!isset($products_single_data[0]['product_id']))
        redirect(site_url('product/faultyproducts'));
?>
<div class="page-content">
<header class="page-content-header"><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <div class="tbl">
   
    <div class="tbl-row">
      <div class="tbl-cell col-lg-6">
        <h4>Repair Faulty Product</h4>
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
          <div class="form-group alert alert-info alert-border-left "> <strong>Product Name  :</strong> <?php echo $products_single_data[0]['product_name']; ?> </div>
        </div>
        <div class="col-lg-12">
          <div class="form-group alert alert-info alert-border-left "> <strong>Product Barcode/Serial : </strong> <?php echo $products_single_data[0]['product_barcode']; ?> </div>
        </div>
      
      </div>
      <div class="row">
      <div class="col-lg-4">
          <div class="form-group alert alert-info alert-border-left "> <strong>Primary Category : </strong>
            <?php foreach ($product_data as $primary) { ?>
            <?php if($products_single_data[0]['category_id']==$primary['cat_id']){ echo  $primary['cat_name'];} ?>
            <?php } ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group alert alert-info alert-border-left"> <strong>Secondary Category : </strong>
            <?php foreach ($secondary_data as $secondary) { ?>
            <?php if($products_single_data[0]['subcategory_id']==$secondary['scat_id']) { echo $secondary['scat_name']; } ?>
            <?php } ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group alert alert-info alert-border-left"> <strong>Product Code : </strong> <?php echo $products_single_data[0]['product_barcode']; ?> </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-4">
          <div class="form-group alert alert-info alert-border-left"> <strong>Company INC : </strong> <?php echo $products_single_data[0]['product_inc']; ?> </div>
        </div>
    
        <div class="col-lg-4">
          <div class="form-group alert alert-info alert-border-left"> <strong>WareHouse Name : </strong> <?php echo $products_single_data[0]['warehouse_name']; ?> </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group alert alert-info alert-border-left"> <strong>Product Status : </strong> <?php echo $products_single_data[0]['product_item_status']; ?> </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <div class="alert alert-warning alert-border-left   fade in" role="alert"> <strong>Product Remarks : </strong> <?php echo $products_single_data[0]['remarks']; ?> </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <div class="alert alert-warning alert-border-left   fade in" role="alert"> <strong>Ward User Faulty Remarks : </strong> <?php echo $products_single_data[0]['faulty_remarks']; ?> </div>
        </div>
      </div>
    <div class="row">
        <div class="col-lg-12">
          <div class="alert alert-warning alert-border-left   fade in" role="alert"> <strong>Driver Remarks : </strong> <?php echo $products_single_data[0]['driver_remarks']; ?> </div>
        </div>
      </div>
    </div>
  </section>
  <section class="card card-blue-fill">
    <header class="card-header">
      <div class="col-lg-8">Repair Process</div>
    </header>
    <div class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
      <div class="row">
        <?php 
        foreach($dynamic_data as $dy_data)
        { 
        ?>
          <div class="col-lg-12">
            <fieldset class="form-group">
            <label class="form-label"><?php echo $dy_data['repair_process_name']; ?></label>
              <textarea rows="3" class="form-control" name="repair_detail_<?php echo $dy_data['id']; ?>" id="repair_detail_<?php echo $dy_data['id']; ?>" placeholder="<?php echo $dy_data['repair_process_name']; ?>" data-autosize><?php foreach($prd_repair_log as $kls => $prl){if($prl['id']==$dy_data['id']){print_r(trim($prl['value']));}}?></textarea>
            </fieldset>
          </div>
        <?php 
        }
        ?>
      </div>
      <div class="row">
        <div class="col-lg-6">
          <fieldset class="form-group">
            <select id="repair_type" name="repair_type" class="form-control" required="true">
              <option value="0" selected="true"> Repair </option>
              <option value="1"> Completed </option>
            </select>  
          </fieldset>
        </div>
        <div class="col-lg-2 right">
          <fieldset class="form-group">
            <button type="button" name="submit" class="btn btn-success btn-block" id="submit">Save</button>
          </fieldset>
        </div>
      </div>
    </div>
  </section>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
$("#submit").click(function()
{
  product_id='<?php echo $products_single_data[0]['product_id']; ?>';
  product_item_id='<?php echo $products_single_data[0]['prd_item_id']; ?>';
  faulty_id='<?php echo $products_single_data[0]['faulty_id']; ?>';
  order_id='<?php echo $products_single_data[0]['order_id']; ?>';
  item_status=$("#repair_type").val();

  var scalable_value_json = [];
  data={}; 
  var scalable_value1=[];
  <?php foreach($dynamic_data as $dy_data){  
    ?>
    scalable_value    = $("#repair_detail_<?php echo $dy_data['id']; ?>").val();
    if(!scalable_value=="")
    {
      scalable_value1.push(scalable_value);
    }
    data[<?php echo $dy_data['id']; ?>] = scalable_value.trim();
    /*if(scalable_value=="")
    {
     swal(
     {
      title: "Invalid Data <?php echo $dy_data['repair_process_name']; ?>!",
      text: "!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
     });
         return true;
     }*/
  <?php } ?>
 
  scalable_value_json.push(data);
  var json_value = JSON.stringify(scalable_value_json);
  
  if(item_status=="")
  {
    swal(
    {
      title: "Select Item Status!",
      text: "Item Status Not Found!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(scalable_value1=="")
  {
    swal(
    {
      title: "Invalid Data Found!",
      text: "Invalid Data Found!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else if(json_value=="")
  {
    swal(
    {
      title: "Invalid Data Found!",
      text: "Invalid Data Found!",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
  }
  else
  {
    $.ajax(
    {
      url: "<?php echo base_url(); ?>Product_cntrl/product_repair_cntrl",
      type: "POST",
      data: 
      {
        product_id:product_id,product_item_id:product_item_id,faulty_id:faulty_id,order_id:order_id,json_value:json_value,item_status:item_status,
      },
      success: function (data) 
      { 
        swal(
        {
          title: "Record repaired!",
          text: "record is removed.",
          type: "success",
          showConfirmButton: false,
          timer: 1500
        },
        function(isConfirm) 
        {
          window.location = "<?php echo base_url();?>product/faultyproducts";
        });
      },
      error:function()
      {
        
      }
    });
  }
});

</script>