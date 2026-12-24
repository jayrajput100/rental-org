<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>Hospital Category</h4>
        </div>
        <div class="tbl-cell col-lg-6"> 
       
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
      <header class="card-header" role="tab" id="headingOne">Add Hospital Category <i class="font-icon font-icon-arrow-down"></i> </header>
      </a>
      <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
        <div class="card-block"> 
          <!--Start Add New Hospital Category -->
          <form  method="post" action="" enctype="multipart/form-data">
            <div class="row">
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <input type="text" class="form-control"  placeholder="Hospital Category Name" name="txt_category_name"  id="txt_category_name" required="true" onkeypress="return onlyAlphaNumeric(event)">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <select id="discount_method_id" name="discount_method_id" class="select2 form-control" required="true">
                    <option value="">Select Discount Method</option>
                    <?php foreach ($Discount_Method_Array as $d_method) { ?>
                    <option value="<?php echo $d_method['id']; ?>"> <?php echo $d_method['mehotd_name']; ?> </option>
                    <?php } ?>
                  </select>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset class="form-group">
                  <textarea rows="4" class="form-control" placeholder="Remarks" name="txt_remarks" id="txt_remarks"></textarea>
                </fieldset>
              </div>
              <div class="col-lg-10">
                <div class="checkbox-toggle -large">
                  <input type="checkbox" class="input" name="status" id="status" checked >
                  <label for="status">Status</label>
                </div>
              </div>
              <div class="col-lg-2">
                <input type="button" id="submit" value="Save" class="btn btn-success btn-block">
              </div>
            </div>
          </form>
          <!--End Add New Hospital Category --> 
        </div>
      </div>
    </section>
    
    <!--Start Table View Hospital Category -->
    <section class="card card-blue-fill">
      <header class="card-header"> List Hospital Category </header>
      <div class="card-block">
      <div class="table-responsive">
         <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#hospitalcatlist', {type: 'excel',fileName:'Hospitals Category',ignoreColumn:[0,5]});">  XLS </a>
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#hospitalcatlist',
                      {type: 'pdf',fileName:'Hospitals Category',ignoreColumn:[0,5],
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
          
        <table id="hospitalcatlist" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th style="display: none;"></th>
              <th>Hospital Category</th>
              <th>Discount Method</th>
              <th>Remarks</th>
              <th>Status</th>
              <th >Action</th>
            </tr>
          </thead>
          <thead class="filters">
            <tr>
              <th style="display: none;"></th>
              <th ></th>
              <th ></th>
              <th ></th>
              <th ></th>
              <th ></th>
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
    <!--End Table View Hospital Category --> 
  </div>
  <!--.container-fluid--> 
</div>
<!--.page-content-->
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
  $(document).ready(function()
    {  
      //----Start Insert Category Master----
      $("#submit").click(function()
        { 
          var category_name    = $("#txt_category_name").val();
          var method_name    = $("#discount_method_id").val();
          var remarks      = $("#txt_remarks").val();
          
          inputs = $('.input');

          inputs.each(function() 
          {
            var status=0;
            if( $( this ).attr( 'type' ) === 'checkbox' ) 
            {
              status = $(this).is( ':checked' ) ? 1: 0;
            }
            else
            {
              status = $(this).val();
            }

            if(category_name=="")
            {
              swal({
              title: "enter category name!",
              text: "",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
              });
            }
            else if(method_name=="")
            {
              swal(
              {
                title: "select discount method! ",
                text: "",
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
                url: "<?php echo base_url();?>Hospital_cntrl/Insert_Hospital_Category_Cntrl_HCAT", 
                data: 
                {
                  category_name: category_name,
                  method_name: method_name,
                  remarks:remarks, status:status
                },
                success:function(data)
                {
                  if(data==1)
                  {
                    swal(
                    {
                       title: "Category Name Already Exist...",
                       text: "You clicked the button!",
                       type: "error",
                       confirmButtonClass: "btn-danger",
                       confirmButtonText: "Ok"
                    });
                  }
                  else 
                  {
                    swal(
                     {
                      title: "Record Saved !",
                      text: "",
                      type: "success",
                      showConfirmButton: false,
                      timer: 1500
                     },
                     function(isConfirm)
                     {

                       location.reload();  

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
  //----End Insert Category Master----

//----Start Status Update Hospital Category ----- --------------------------
 $( document ).on( "click", ".status_update_hospital_category", function(e) 
  { 
      var id=$("#delete_id_"+$(this).attr('data-id')).val();
      var status_field =  $("#status_"+$(this).attr('data-id')).val(); 
      //--------------------------------------------------------------------------------------------------------------
    if(status_field==1)
    {
      swal({title: "Are you sure to inactive status!",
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
          $.ajax({type: "POST",
                  url: "<?php echo base_url();?>Hospital_cntrl/Status_Update_Hospital_Category_Cntrl_HCAT", 
                  data: {id:id, status_field:status_field},
                  
                  success:function(data)
                  {
                    swal({title: "Inactive!",
                          text: "Status Inactive",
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
        swal({title: "Are you sure to active status!",
              type: "warning",
              showCancelButton: true,
              confirmButtonClass: "btn-success",
              confirmButtonText: "Yes",
              cancelButtonText: "No",
              closeOnConfirm: false,
              closeOnCancel: true},
        function(isConfirm) 
        {
          if (isConfirm) 
          {
            $.ajax({type: "POST",
                    url: "<?php echo base_url();?>Hospital_cntrl/Status_Update_Hospital_Category_Cntrl_HCAT", 
                    data: {id:id, status_field:status_field},
            success:function(data)
            {
              swal({title: "Active!",
                    text: "Status Active.",
                    type: "success",
                    showConfirmButton: false,
                    timer: 1500},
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
$( document ).on( "click", ".delete_hospital_category", function(e) {
  var hospital_id=$(this).attr('data-id');
  var validate_check;

  <?php foreach ($hospital_record as $hospital_row){ ?>
  var hospital_category = "<?php echo $hospital_row['hospital_category_id']; ?>";

  if(hospital_category==hospital_id)
  {  
    validate_check=hospital_category;
  }
  <?php } ?>
          //close foreach
  if(validate_check==hospital_id)
  {
    swal(
    {
      title: "Category Already Allocated to Hospital!!",
      text: "You can not delete this Category.",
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
      title: "Are you sure Want To Delete The Record?",
      text: "",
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
            url: "<?php echo base_url();?>Hospital_cntrl/Delete_Hospital_Category_Cntrl_HCAT", 
            type: "POST",
            data: 
            {
              "delete_id":hospital_id
            },
            success: function (data) 
            { 
              swal(
              {
                title: "Deleted!",
                text: "record is removed.",
                type: "success",
                confirmButtonClass: "btn-success"
              },
              function(isConfirm) 
              {
                location.reload();
              });
            },
          });
        } 
      });
    }    
});


</script> 

<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  oTable =   $('#hospitalcatlist').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_hospital_category_index_admin'; ?>',
    'fnServerData': function (sSource, aoData, fnCallback) 
    {
      $.ajax(
      {
        'dataType': 'json',
        'type': 'POST',
        'url': sSource,
        'data': aoData,
        'success': fnCallback
      });
    },
    "aoColumns":[
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": get_hospital_category_name},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": Active_Inactive_Status,"bsearchable":false},
                  {"mRender": action_hospital_category_index_admin,"bSearchable":false}
                  ],
  })
  .dtFilter([
    {column_number: 1, filter_default_label: "Search Category", filter_type: "text", data: []},
    {column_number: 2, filter_default_label: "Search Method", filter_type: "text", data: []},
    {column_number: 3, filter_default_label: "Search Remarks", filter_type: "text", data: []},
    {column_number: 4, filter_default_label: "All",filter_type: "select", data: ['Active','Inactive'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'}
    ], "header")
  }); 
</script>



