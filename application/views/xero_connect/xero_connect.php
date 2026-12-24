<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-4">
          <h4>Xero Connect</h4>
        </div>
      </div>
    </div>
  </header>
<div class="container-fluid">
<section class="card card-blue-fill">
  <header class="card-header">Xero Connect</header>
    <div class="card-block">
      <?php 
       //isset($_SESSION['oauth2'])?print_r($_SESSION['oauth2']):'';
       ?>

      <div class="row">
      <form method="post" action="<?php echo base_url()?>xero_connect_start">  
        <div class="col-lg-3">
          <button type="submit" class="btn btn-success btn-block">Connect to XERO</button>
        </div>
      </form>  
      </div>
    </div>
  </section>
    
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
/*$("#xero_connect").click(function()
{
  //alert('start');
  $.ajax(
  { 
    type: "POST",
    url: '<?php echo base_url();?>Xero_Connect_cntrl/xero_connect_start',
    success:function(data)
    {
      alert(data); 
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
});*/
  
</script>