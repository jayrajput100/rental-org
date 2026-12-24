<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-3">
          <h4>Secondary Category</h4>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill"> <a data-toggle="collapse"
                   data-parent="#accordion"
                   href="#collapseOne"
                   aria-expanded="true"
                   aria-controls="collapseOne" class="headerlink">
      <header class="card-header" role="tab" id="headingOne">Add Secondary Category <i class="font-icon font-icon-arrow-down"></i> </header>
      </a>
      <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
        <div class="card-block">
          <form method="post" id="secondary Category" enctype="multipart-form/data" action="">
            <div class="row">
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <input type="text" class="form-control" name="cat_name" id="cat_name"  placeholder="Secondary Category Name" onkeypress="return onlyAlphaNumeric(event)">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <select class="select2 form-control" name="category" id="category">
                    <option value="">--Select Primary Category--</option>
                    <?php foreach($primary_cat as $category){ ?>
                    <option value="<?php echo $category['cat_id']; ?>"> <?php echo $category['cat_name']; ?> </option>
                    <?php } ?>
                  </select>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <textarea rows="4" class="form-control" placeholder="Remarks" name="remarks" id="remarks"></textarea>
                </fieldset>
              </div>
              <div class="col-lg-10">
                <div class="checkbox-toggle -large">
                  <input type="checkbox" class="input" name="status" id="status" checked >
                  <label for="status">Status</label>
                </div>
              </div>
              <div class="col-lg-2">
                <input type="button" class="btn btn-success btn-block swal-btn-success" style="width:80%;" name="submit" id="submit" Value="Save">
              </div>
            </div>
          </form>
        </div>
      </div>
    </section>
    <section class="card card-blue-fill">
      <header class="card-header"> List Secondary Category </header>
      <div class="card-block">
        <div class="table-responsive">
          <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#secondarylist', {type: 'excel',fileName:'Secondry Category',ignoreColumn:[0,5]});">  XLS </a>
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#secondarylist',
                      {type: 'pdf',fileName:'Secondry Category',ignoreColumn:[0,5],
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
          <br><br>
          
          
          <table id="secondarylist" class="table table-bordered table-condensed table-hover table-striped" cellspacing="0" width="100%">
            <thead>
              <tr>
                <th style="display:none;"></th>
                <th>Secondary Category Name</th>
                <th>Primary Category Name</th>
                <th>Remarks</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
              </thead> 
              <thead class="filters">
               <tr>
                <th style="display:none;"></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
              </tr> 
            </thead>
            <tbody>
              <tr>
                  <td colspan="5" class="dataTables_empty">loading data from server</td>
               </tr>
            </tbody>
           
          </table>
        </div>
      </div>
    </section>
  </div>
  <!--.container-fluid--> 
</div>
<!--.page-content-->
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/Javascript">
$(document).ready(function()
{   
  $("#submit").click(function()
  { 
    var cat_name = $("#cat_name").val();
    var category = $("#category").val();
    var remarks = $("#remarks").val();

    inputs = $('.input');
    inputs.each(function() 
    {
      var value;

      if( $( this ).attr( 'type' ) === 'checkbox' ) 
      {
        value = $(this).is( ':checked' ) ? 1: 0;
      }
      else
      {
        value = $(this).val();
      }
      if(cat_name=="")
      {
        swal(
        {
          title: "Please Enter Category Name!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });
      } 
      else if(category=="")
      {
        swal(
        {
          title: "Please Select Primary Category!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });
      } 
      else
      {
        $.ajax(
        {
          type: "POST",
          url: "<?php echo base_url();?>Category_cntrl/Secondry_Category_Add_Cntrl", 
          data: 
          {
            cat_name: cat_name,
            category: category,
            remarks: remarks,
            status:value 
          },
          success:function(data)
          {
            if(data==1)
            {
              swal(
              {
                title: "Category Name Already Exist...",
                type: "error",
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Ok"
              });
              return true;
            }
            else 
            {
              swal(
              {
                title: "Secondary category added successfully!!",
                type: "success",
                showConfirmButton: false,
                timer: 1500
              },
              function(isConfirm)
              {
                window.location="<?php echo base_url(); ?>secondarycategory/index";
              });
            }
          },
          error:function(data)
          {
          }
        });
      }
    });
  });
});
</script> 

<script type="text/Javascript">
  $( document ).on( "click", ".status_update", function(e) {
     var S_Cat_ID=$(this).attr('data-id');
     <?php foreach($Check_Products as $CP){ ?> 
  var CP_S_Cat_Id="<?php echo $CP['subcategory_id']; ?>";

  if(S_Cat_ID==CP_S_Cat_Id)
  {  
    swal(
    {
      title: "Already allocated in Products!",
      text: "You Can Not Delete This Category.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
    
  <?php foreach($Check_Discount_Method as $CDM){ ?> 
  var CDM_S_Cat_Id="<?php echo $CDM['sub_category_id']; ?>";

  if(S_Cat_ID==CDM_S_Cat_Id)
  {  
    swal(
    {
      title: "Already allocated in Discount Method!",
      text: "You Can Not Delete This Category.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
    var id           =  $("#delete_id_"+$(this).attr('data-id')).val();
    var status_field =  $("#status_"+$(this).attr('data-id')).val();
    if(status_field==1)
  {
    swal(
    {
      title:"Do you want to inactive it?",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-success",
      confirmButtonText: "Yes",
      cancelButtonText: "No",
      closeOnConfirm: false,
      closeOnCancel: true
    },
    function(isConfirm) 
    {
      if (isConfirm) 
      {
        $.ajax(
        {
          type: "POST",
          url: "<?php echo base_url();?>Category_cntrl/secondary_status_update", 
          data: 
          {
            cat_id:id,
            status_field:status_field
          },
          success:function(data)
          {
            swal(
            {
              title: "Inactive!",
              text: "Secondary category is inactive.",
              type: "success",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm) 
            {
              location.reload();   
            }); 
          },
          error:function()
          {
            
          }
        });
      } 
    });
  }
  else if(status_field==0)
  {
    swal(
    {
      title:"Do you want to Active it?",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-success",
      confirmButtonText: "Yes",
      cancelButtonText: "No",
      closeOnConfirm: false,
      closeOnCancel: true
    },
    function(isConfirm) 
    {
      if (isConfirm) 
      {
        $.ajax(
        {
          type: "POST",
          url: "<?php echo base_url();?>Category_cntrl/secondary_status_update", 
          data: 
          {
            cat_id:id,
            status_field:status_field
          },
          success:function(data)
          {
            swal(
            {
              title: "Active!",
              text: "Secondary category is active.",
              type: "success",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm) 
            {
              location.reload();   
            }); 
          },
          error:function()
          {
            
          }
        });
      } 
    });
  } 
  });

 $( document ).on( "click", ".delete", function(e) {
  var S_Cat_ID=$(this).attr('data-id');
  <?php foreach($Check_Products as $CP){ ?> 
  var CP_S_Cat_Id="<?php echo $CP['subcategory_id']; ?>";

  if(S_Cat_ID==CP_S_Cat_Id)
  {  
    swal(
    {
      title: "Already allocated in Products!",
      text: "You Can Not Delete This Category.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
    
  <?php foreach($Check_Discount_Method as $CDM){ ?> 
  var CDM_S_Cat_Id="<?php echo $CDM['sub_category_id']; ?>";

  if(S_Cat_ID==CDM_S_Cat_Id)
  {  
    swal(
    {
      title: "Already allocated in Discount Method!",
      text: "You Can Not Delete This Category.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  <?php } ?>
  swal(
  {
    title: "Are you sure?",
    text: "want to delete secondary category!!",
    type: "warning",
    showCancelButton: true,
    confirmButtonClass: "btn-success",
    confirmButtonText: "Yes",
    cancelButtonText: "No",
    closeOnConfirm: false,
    closeOnCancel: true
  },
  function(isConfirm) 
  {
    if (isConfirm) 
    {
      
      $.ajax(
      {
        url: "<?php echo base_url(); ?>Category_cntrl/secondary_delete",
        type: "POST",
        data: 
        {
          "delete_id":S_Cat_ID
        },
        success: function (data) 
        { 
          swal(
          {
            title: "Deleted!",
            text: "Secondary category is deleted",
            type: "success",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm) 
          {
            location.reload(); 
          }); 
        },
        error:function()
        {
          
        }
      });
    } 
  });
 });

var oTable;
$(document).ready(function () {
  oTable =   $('#secondarylist').dataTable({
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
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_secondary_category'; ?>',
    'fnServerData': function (sSource, aoData, fnCallback) 
    {
                
      $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
    },
            
    "aoColumns": [
      {"mRender":'',"sClass":'hide',"bSearchable": false}, 
      {"mRender":secondary_cat_id},
      {"mRender":''},
      {"mRender":''},
      {"mRender":Active_Inactive_Status,"bSearchable": false},
      {"mRender":secondary_cat_action,"bSearchable": false},
    ],

  })
  .dtFilter([
    {column_number: 1, filter_default_label: "Secondary Category Name", filter_type: "text", data: []},
    {column_number: 2, filter_default_label: "Primary Category Name", filter_type: "text", data: []},
    {column_number: 3, filter_default_label: "Remarks", filter_type: "text", data: []},
    {column_number: 4, filter_default_label: "All",filter_type: "select", data: ['Active','Inactive'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'}
    ], "header")
  }); 
</script>
</body>
</html>