 <style>
  #sortable { list-style-type: none; margin: 0; padding: 0; width: 50%; float:left; }
 #sortable li { margin: 0 3px 3px 3px; padding: 0.4em; padding-left: 1.5em; font-size: 1em; }
  </style>
<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-3">
          <h4>Product Scalable</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
   
    <section class="card card-blue-fill">
      <header class="card-header"> List Sequence Scalable</header>
      <div class="card-block">
       <div class="table-responsive">
        <div class="exp_buttons" style="float:right;">    
          
           <a class="btn" href="<?php echo base_url(); ?>product/scalable"> Product scalable </a>
         
        </div>
        <br></br>
       
       <div id="sortable" class="col-lg-2" >

         <?php $i=0; 
         foreach($product_scalable as $scalable){ ?>
             <li style="border:#00a8ff 1px dashed;margin:5px;"> 

              <span class="ui-icon" style="float:left;margin-top:3px;"></span><input type="hidden" name="scalable_name" id="scalable_name" value="<?php echo $scalable['scalable_name'] ?>">

               <?php echo $scalable['scalable_name']; ?></li>
        
         <?php } ?> 
        </div>
        <div class="col-lg-12">
           <div class="col-lg-2">
                <input type="button" class="btn btn-success btn-block swal-btn-success" style="width:80%;" name="update" id="update" Value="Update">
              </div>
        </div>
      </div>
    </div>
    </section>
  </div>
</div>

<?php $this->load->view('layout/admin_js.php'); ?>

<script type="text/javascript">    

 $( function() {
    $( "#sortable" ).sortable();
    $( "#sortable" ).disableSelection();
 });

$( document ).on( "click", "#update", function(e) 
{    
    var scalable_name = $("input[name*='scalable_name']");
    var scalable_value=[];
    $.each(scalable_name, function(i, scalable_name) 
    {
      scalable_name=$(scalable_name).val();
      scalable_value.push(scalable_name);
    });
   $.ajax(
      {
        type: "POST",
        url: "<?php echo base_url();?>Product_cntrl/scalable_sequence_id", 
        data: 
        {
          scalable_value: scalable_value,
        },
        success:function(data)
        {
           
            swal(
            {
              title: "Product Scalable Sequence Changed!!",
              type: "success",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm)
            {
              
              window.location="<?php echo base_url(); ?>product/scalable";
            
            });
          
        },
        error:function(data)
        {
        }
      });

     
});
</script>

 

 
 




