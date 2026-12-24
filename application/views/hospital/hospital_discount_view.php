<?php 
if(!isset($discount_Data[0]['id']))
      redirect(site_url('hospitaldiscount/index'));
?>
<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-6">
        <h4>View Discount Method</h4>
        <span class="label label-primary"><?php print_r($discount_Data[0]['mehotd_name']) ?></span>
        <?php if($discount_Data[0]['status']==1){ ?>
        <span class="label label-success">Active</span>
        <?php } else { ?>
        <span class="label label-danger">Inactive</span>
        <?php } ?>
      </div>
      <div class="tbl-cell col-lg-6">
        <div class="right">
          <input type="hidden" name="my_discount_id" value="<?php echo $discount_Data[0]['id']; ?>" />
          <form method="post" action ="<?php echo base_url();?>hospitaldiscount/update" style="display: inline-block;" >
            <input type="hidden" name="id" value="<?php echo $discount_Data[0]['id']; ?>" />
            <input type="hidden" name="all_menu_id" id="all_menu_id" value="13">
            <input type="hidden" name="all_parent_id" id="all_parent_id" value="10">
            <button type="submit" class="header-button btn btn-inline btn-secondary" data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-pencil"></span> Edit Method</button>
          </form>
          <a href="<?php echo base_url()."hospitaldiscount/index"; ?>" class="btn btn-primary right"><i class="glyphicon glyphicon-list"></i> List All Methods</a> </div>
      </div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill">
    <header class="card-header" role="tab" id="headingOne">
      <div class="col-lg-8"> <?php print_r($discount_Data[0]['mehotd_name']) ?> </div>
      <div class="col-lg-4">
        <div class="right"> </div>
      </div>
    </header>
    <div id="" class="panel-collapse " role="tabpanel" aria-labelledby="headingOne"> 
      <div class="card-block">
        <div class="row">
          <div class="col-lg-12">
            <table id="discountmethodviewlist" class="table table-striped table-bordered display nowrap" cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th>Primary Category</th>
                  <th>Secondary Category</th>
                  <th>Product</th>
                  <th>Discount Type</th>
                  <th>Discount Value</th>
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
        <div class="row" style="margin-top:10px;">
          <div class="col-lg-12">
            <div class="alert alert-warning alert-border-left   fade in" role="alert"> <strong>Remarks:</strong> <?php echo $discount_Data[0]['remarks']; ?> </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script type="text/javascript">
  $(document).ready(function()
  {   
      $('#p_category_id').change(function()
      {
        var cat_id=$('#p_category_id').val();
        var html='';
        $.ajax({"method":"POST",
              "url":"onchange_p_category_HDM_ADD",
              "data":"s_category="+cat_id,
              
              success:function(data)
              {
                $("#s_category_id").val();  
                  var result=$.parseJSON(data);
                  html='<option value=>Select Category</option>'
                $( result ).each(function(k,v ) 
                {
                    html +='<option value='+v['scat_id']+'>'+v['scat_name']+'</option>';           
                });
                $("#s_category_id").empty().append(html);
                $("#product_id").empty().append(html);
              },
              
              error:function(data)
              {
              }
        });
      }); 
  });

  $(document).ready(function()
  {  
      $('#s_category_id').change(function()
      {
        var p_id=$('#s_category_id').val();
        var html='';
        $.ajax({"method":"POST",
              "url":"onchange_s_category_HDM_ADD",
              "data":"product_val="+p_id,
              
              success:function(data)
              {
                $("#product_id").val();  
                var result=$.parseJSON(data);
                html='<option value=>Select Product</option>'
                $( result ).each(function(k,v ) 
                {
                    html +='<option value='+v['id']+'>'+v['product_name']+'</option>';           
                });
                $("#product_id").empty().append(html);
              },
              
              error:function(data)
              {
              }
        });
      }); 
  });
</script> 
<script type="text/javascript">
  var rowNum = 1;
  $(document).ready(function()
  {  
    $("#btnAdd").bind("click", function () 
    {
      var div = $("<div />");
      div.html(Get_Dynamic_Controls(""));
      $("#Dynamic_Table").append(div);
    });

    $("body").on("click", ".remove", function () 
    {
      $(this).closest("div").remove();
     rowNum--;
    });
  });
  function Get_Dynamic_Controls(value) 
  {
    rowNum++;
    return  '<div class="row">'+
            '<div class="col-lg-2">'+
            '<fieldset class="form-group"><select id="p_category_id_'+rowNum+'" name="p_category_id[]" class="form-control" required="true" onchange="depend(this,'+rowNum+')"><option value="">Select Category</option><?php foreach ($P_Category_Array as $p_cat) { ?><option value="<?php echo $p_cat['cat_id']; ?>"><?php echo $p_cat['cat_name']; ?></option><?php } ?></select></fieldset>'+
            '</div>'+

            '<div class="col-lg-2">'+
            '<fieldset class="form-group"><select id="s_category_id_'+rowNum+'" name="s_category_id[]" class="form-control" required="true" onchange="depend_second(this,'+rowNum+')"><option value="">Select Category</option></select></fieldset>'+
            '</div>'+

            '<div class="col-lg-2">'+
            '<fieldset class="form-group"><select id="product_id_'+rowNum+'" name="product_id[]" class="form-control" required="true"><option value="">Select Product</option></select></fieldset>'+
            '</div>'+
            '<div class="col-lg-2">'+
            '<fieldset class="form-group"><select id="discounttype_'+rowNum+'" name="discounttype[]" class="form-control"><option value="">Select Type</option><option value="0">Flat</option><option value="1">Percentage</option></select></fieldset>'+
            '</div>'+
            '<div class="col-lg-2">'+
            '<fieldset class="form-group"><input type="text" id="discountvalue_'+rowNum+'" name="discountvalue[]" class="form-control" placeholder="Discount Value" required="true"></fieldset>'+
            '</div>'+
           '<a href="#" id="btnAdd" class="remove" data-toggle="modal"><i class="fa fa-minus-square"></i></a>' +
           '</div>'+
           '</div>'
  }
  function depend(v,id)
  {
    var cat_id=$('#p_category_id_'+id).val();
    var html='';
    $.ajax({"method":"POST",
          "url":"onchange_p_category_HDM_ADD",
          "data":"s_category="+cat_id,
          
          success:function(data)
          {
                   $("#s_category_id_"+id).val();  
                    var result=$.parseJSON(data);
                    html='<option value="">Select Category</option>'
                  $( result ).each(function(k,v ) 
                  {
                      html +='<option value='+v['scat_id']+'>'+v['scat_name']+'</option>';           
                  });
                  $("#s_category_id_"+id).empty().append(html);
                  $("#product_id_"+id).empty().append(html);
          },
          
          error:function(data)
          {
          }
    });
 }

  function depend_second(v,id)
  {
     var p_id=$('#s_category_id_'+id).val();
        var html='';
        $.ajax({"method":"POST",
              "url":"onchange_s_category_HDM_ADD",
              "data":"product_val="+p_id,
              
              success:function(data)
              {
                $("#product_id_"+id).val();  
                var result=$.parseJSON(data);
                html='<option value="">Select Product</option>'
                $( result ).each(function(k,v ) 
                {
                    html +='<option value='+v['id']+'>'+v['product_name']+'</option>';           
                });
                $("#product_id_"+id).empty().append(html);
              },
              
              error:function(data)
              {
              }
        });
  }
</script> 
<script language="Javascript" type="text/javascript">
  function onlyAlphabets(e, t) 
  {
      try {
          if (window.event) 
          {
              var charCode = window.event.keyCode;
          }
          else if (e) 
          {
              var charCode = e.which;
          }
          else { return true; }
          if ((charCode > 64 && charCode < 91) || (charCode > 96 && charCode < 123))
              return true;
          else
              return false;
      }
      catch (err) 
      {
      }
  }
  function onlynumber(ee, tt) 
  {
      try {
          if (window.event) 
          {
              var charCode = window.event.keyCode;
          }
          else if (ee) 
          {
              var charCode = ee.which;
          }
          else { return true; }
          if (charCode == 46 || charCode > 31&& (charCode < 48 || charCode > 57)) 
              return false;
          else
              return true;
      }
      catch (err) 
      {
      }
  }
</script>

<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  var my_id='<?php echo $_POST["id"]; ?>';

  oTable =   $('#discountmethodviewlist').dataTable(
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_discount_method_detail_view_admin'; ?>',

    'fnServerParams': function ( aoData ) 
    {
      aoData.push(
        {"name": "my_id","value": my_id}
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
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  ],
    })
  });
</script>
