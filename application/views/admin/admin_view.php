<?php if(!isset($admin_record[0]['admin_id']))
        redirect(site_url('order/index'));
?>
<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>View Admin User</h4>
          <span class="label label-primary"><?php echo $admin_record[0]['admin_name']; ?></span>
        </div>
        <div class="tbl-cell col-lg-6 right">
          <form method="post" action ="<?php echo base_url();?>user/update" >
           <input type="hidden" name="admin_id" id="admin_id" value="<?php echo $admin_record[0]['admin_id']; ?>" />
           <button type="submit" class="header-button btn btn-inline btn-secondary"  data-toggle="modal" data-target=".bd-example-modal-lg2"><span class="glyphicon glyphicon-pencil"></span> Edit User</button>
          </form>
        </div>
    </div>
  </header>
  <!-- Start from here-->
  <div class="container-fluid">
    <section class="card card-blue-fill ">
    
      <header class="card-header">
        <div class="col-lg-8"> Admin User Details </div>
      </header>

      <div class="card-block">
        <div class="row">
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Ward User Name: </strong>
               <?php echo $admin_record[0]['admin_name']; ?>
            </div>
          </div>
       
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Contact No: </strong>
              <?php echo $admin_record[0]['admin_phone']; ?>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group alert alert-info alert-border-left "> <strong>Email: </strong>
              <?php echo $admin_record[0]['admin_email']; ?>
            </div>
          </div>
        </div> 
      </div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>


  

