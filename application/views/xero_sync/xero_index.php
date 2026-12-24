<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-4">
          <h4>Xero Sync</h4>
        </div>
      </div>
    </div>
  </header>
<div class="container-fluid">
<section class="card card-blue-fill">
  <header class="card-header">Xero Account Sync</header>
    <div class="card-block">
      <div class="row">
        <div class="col-lg-3">
          <button type="button" name="xero_acc_sync" class="btn btn-success btn-block" id="xero_acc_sync">Account Sync</button>
        </div>
        
      </div>
    </div>
  </section>
    <section class="card card-blue-fill">
      <header class="card-header"> Xero TaxRates Sync </header>
      <div class="card-block">
        <div class="row">
          <div class="col-lg-3">
          <button type="button" name="xero_tax_rate_sync" class="btn btn-warning btn-block" id="xero_tax_rate_sync">TaxRates Sync</button>
        </div>
       </div>
      </div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
$("#xero_acc_sync").click(function()
{
  $.ajax(
  { 
    type: "POST",
    url: '<?php echo base_url();?>Xero_Sync_cntrl/xero_account_sync',
    success:function(data)
    {
      swal(
      {
        title: "Accounts Are Sync Successfully!",
        type: "success",
        showConfirmButton: false,
        timer: 1500
      },
      function(isConfirm)
      {
        
      });
    },
    error:function(data)
    {
      
    }
  });  
});
$("#xero_tax_rate_sync").click(function()
{
  $.ajax(
  { 
    type: "POST",
    url: '<?php echo base_url();?>Xero_Sync_cntrl/xero_tax_rate_sync',
    success:function(data)
    {
      swal(
      {
        title: "Tax Rates Are Sync Successfully!",
        type: "success",
        showConfirmButton: false,
        timer: 1500
      },
      function(isConfirm)
      {
        location.reload();
      });
    },
    error:function(data)
    {
      
    }
  });  
});  
</script>