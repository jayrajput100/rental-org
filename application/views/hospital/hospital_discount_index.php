<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-4">
        <h4>Discount Method</h4>
      </div>
      <div class="tbl-cell col-lg-10"> </div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill"> <a data-toggle="collapse"
									 data-parent="#accordion"
									 href="#collapseOne"
									 aria-expanded="true"
									 aria-controls="collapseOne" class="headerlink">
    <header class="card-header" role="tab" id="headingOne">Add Discount Method<i class="font-icon font-icon-arrow-down"></i> </header>
    </a>
    <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne"> 
      <!--Add Hospital Discount Method  Start Here -->
      <div class="card-block">
        <div class="row">
          <div class="col-lg-12">
            <fieldset class="form-group required">
              <label class="form-label">Discount Method Name</label>
              <input type="text" id="method_name" name="method_name" class="form-control"  placeholder="Discount Method Name" required="true" onkeypress="return onlyAlphaNumeric(event)">
            </fieldset>
          </div>
        </div>
        <div class="row alert alert-info alert-border-left" id="discount_row_0">
          <div class="col-lg-2">
            <fieldset class="form-group">
              <label class="form-label">Primary Category</label>
              <select id="p_category_id" name="p_category_id" class="form-control" required="true">
                <option value="">Primary Category</option>
                <?php foreach ($P_Category_Array as $p_cat) { ?>
                <option value="<?php echo $p_cat['cat_id']; ?>"> <?php echo $p_cat['cat_name']; ?> </option>
                <?php } ?>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-2">
            <fieldset class="form-group">
              <label class="form-label">All Categories</label>
              <select id="s_category_id" name="s_category_id" class="form-control" required="true">
                <option value="0">All Categories</option>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-2">
            <fieldset class="form-group">
              <label class="form-label">All Products</label>
              <select id="product_id" name="product_id" class="form-control" required="true">
                <option value="0">All Products</option>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-2">
            <fieldset class="form-group">
              <label class="form-label">Discount Type</label>
              <select id="discounttype_0" name="discounttype" class="form-control" required="true" onChange="discount_type_function(this,'0')">
                <option value="" selected="true">Discount Type</option>
                <option value="0">Flat</option>
                <option value="1">Percentage</option>
              </select>
            </fieldset>
          </div>
          <div class="col-lg-2" id="discount_value_0">
            <fieldset class="form-group">
              <label class="form-label">Discount Value</label>
              <input type="text" id="discountvalue_0" name="discountvalue[]" class="form-control"  placeholder="Discount Value" required="true" 
              onkeypress="return validateFloatKeyPress(this,event);" maxlength="7">
            </fieldset>
          </div>
        </div>
        
        <!-- Add textboxes container  add in-->
        <div id="Dynamic_Table" > </div>
        <div class="row">
          <div class="col-lg-12">
            <fieldset class="form-group">
              <button type="button" id="btnAdd" class="btn btn-inline btn-secondary btn-sm ladda-button" ><span class="glyphicon glyphicon-plus-sign"></span> Add more</button>
            </fieldset>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12">
            <div class="form-group">
              <textarea rows="4" id="remarks" name="remarks" class="form-control" placeholder="Remarks"></textarea>
            </div>
          </div>
        </div>
        <div class="row">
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
      </div>
      <!--Add Hospital Discount Method  End Here --> 
    </div>
  </section>
  <section class="card card-blue-fill">
    <header class="card-header"> List Discount Method </header>
    <!--View Hospital Discount Method  Start Here -->
    <div class="card-block">
      <div class="table-responsive">
        <div class="exp_buttons" style="float:right;">    
      <a class="btn" href="#" data-toggle="modal" onClick="doExport('#hospitaldiscountmethod', {type: 'excel',fileName:'Hospitals Discount Method', ignoreColumn:[5]});">  XLS </a>
      
       <a class="btn" href="#" data-toggle="modal" onClick="doExport('#hospitaldiscountmethod',
                      {type: 'pdf',fileName:'Hospitals Discount Method',ignoreColumn:[5],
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
          
        <table id="hospitaldiscountmethod" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th style="display: none;"></th>
              <th>Discount Methods</th>
              <th>No. of Methods</th>
              <th>Remarks</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <thead class="filters">
            <tr>
              <th style="display: none;"></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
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
    <!--View Hospital Discount Method  End Here --> 
  </section>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<!--container-fluid--> 
<script type="text/javascript">
	$(document).ready(function()
	{   
		$('#p_category_id').change(function()
		{
			var cat_id=$('#p_category_id').val();
			var html='';
				
			$.ajax({"method":"POST",
				"url":"onchange_p_category",
				"data":"s_category="+cat_id,
				
				success:function(data)
					{
						$("#s_category_id").val();  
							var result=$.parseJSON(data);
							html='<option value="0">All Categories</option>'

						$( result ).each(function(k,v ) 
						{
								html +='<option value='+v['scat_id']+'>'+v['scat_name']+'</option>';           
						});
						$("#s_category_id").empty().append(html);
						$("#product_id").empty().append('<option value="0">All Products</option>');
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
							"url":"onchange_s_category",
							"data":"product_val="+p_id,
							
							success:function(data)
							{
								$("#product_id").val();  
								var result=$.parseJSON(data);
								html='<option value="0">All Products</option>'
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
	$(document).ready(function()
	{  
		$("#btnAdd").bind("click", function () 
  	{
  	  rowNum++;
  	  var div = $("<div />");
  	  div.html(Get_Dynamic_Controls(""));
  	  $("#Dynamic_Table").append(div);
  	});
  	$("body").on("click", ".remove", function () 
  	{
  	  $(this).closest("div").remove();
      rowNum--;
      var primary_cat2 = $("select[name*='p_category_id']");

  		var id=$(this).data('id');
      for(var p=id;p<=primary_cat2.length;p++) 
      {

          var r=p-1;
          $('#minus_'+p).attr('data-id', r);
          $('#minus_'+p).attr('id', 'minus_'+r);
          $('#discount_row_'+p).attr('id', 'discount_row_'+r);

      }
  	});
	});
	var rowNum = 0;
	function Get_Dynamic_Controls(value) 
	{
		
		return  '<div class="row alert alert-info alert-border-left" id="discount_row_'+rowNum+'">'+
				'<div class="col-lg-2">'+
				'<select id="p_category_id_'+rowNum+'" name="p_category_id[]" class="form-control" required="true" onchange="depend(this,'+rowNum+')"><option value="">Primary Category</option><?php foreach ($P_Category_Array as $p_cat) { ?><option value="<?php echo $p_cat['cat_id']; ?>"><?php echo $p_cat['cat_name']; ?></option><?php } ?></select>'+
				'</div>'+

				'<div class="col-lg-2">'+
				'<select id="s_category_id_'+rowNum+'" name="s_category_id[]" class="form-control" required="true" onchange="depend_second(this,'+rowNum+')"><option value="0">All Categories</option></select>'+
				'</div>'+

				'<div class="col-lg-2">'+
				'<select id="product_id_'+rowNum+'" name="product_id[]" class="form-control" required="true"><option value="0">All Products</option></select>'+
				'</div>'+
				'<div class="col-lg-2">'+
				'<select id="discounttype_'+rowNum+'" name="discounttype[]" class="form-control" onChange="discount_type_function(this,'+rowNum+')"><option value="" selected="true">Discount Type</option><option value="0">Flat</option><option value="1">Percentage</option></select>'+
				'</div>'+
				'<div class="col-lg-2" id="discount_value_'+rowNum+'">'+
				'<input type="text" id="discountvalue_'+rowNum+'" name="discountvalue[]" class="form-control " placeholder="Discount Value" required="true" onkeypress="return validateFloatKeyPress(this,event);" maxlength="7">'+
				'</div>'+
				
			 '<button type="button" id="minus_'+rowNum+'" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="'+rowNum+'"><span class="glyphicon glyphicon-minus-sign"></span> Remove</button>' +
			
			 '</div>'+
			 '</div>'
	}
    
  function discount_type_function(v,id)
	{
		 html='';
		 var discount_type=$('#discounttype_'+id).val();

     if(id<1)
     {
        html+='<label class="form-label">Discount Value</label>';
     }
		 if(discount_type==0)
		 {
		 	 html+='<input type="text" id="discountvalue_'+id+'" name="discountvalue[]" class="form-control" placeholder="Discount Value" required="true" onkeypress="return validateFloatKeyPress(this,event);" maxlength="7">';
		 }
		 else
		 {
		 	html+='<input type="text" id="discountvalue_'+id+'" name="discountvalue[]" class="form-control" placeholder="Discount Value" required="true" onkeypress="check(event,value,'+id+'); return validateFloatKeyPress(this,event);" onInput="checkLength('+id+')" maxlength="7">';
		 }
		 $('#discount_value_'+id).html(html);
	}
  //for percentage data
  //for percentage data
	var point=false;
  var count=0;
  function check(e,value,id)
  {
  
    //Check Charater
    debugger;
    if(count==3)return false;
        var unicode=e.charCode? e.charCode : e.keyCode;
        
        if( unicode == 46 && point==true)
               return false;
        if( unicode == 46 && point==false)
        {
        		point=true;
        }
        if (unicode!=8)if((unicode<48||unicode>57)&&unicode!=46)return false;
        if(point==true)count++;
    }
    function checkLength(id){
    var fieldVal = document.getElementById('discountvalue_'+id).value;
    //Suppose u want 3 number of character
    if(fieldVal <= 100){
        return true;
    }
    else
    {
        var str = document.getElementById('discountvalue_'+id).value;
         if(str.length > 2)
        { 
           str ="";
        }
        else
        {
            str = str.substring(0, str.length - 1);
        }
    document.getElementById('discountvalue_'+id).value = str;
    }
    }


	function depend(v,id)
	{
		var cat_id=$('#p_category_id_'+id).val();
		var html='';
		
		$.ajax({"method":"POST",
						"url":"onchange_p_category",
						"data":"s_category="+cat_id,
							
			success:function(data)
			{
							 $("#s_category_id_"+id).val();  
								var result=$.parseJSON(data);
								html='<option value="0">All Categories</option>';
							$( result ).each(function(k,v ) 
							{
									html +='<option value='+v['scat_id']+'>'+v['scat_name']+'</option>';           
							});
							$("#s_category_id_"+id).empty().append(html);
							$("#product_id_"+id).empty().append('<option value="0">All Products</option>');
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
							"url":"onchange_s_category",
							"data":"product_val="+p_id,
							
							success:function(data)
							{
								$("#product_id_"+id).val();  
								var result=$.parseJSON(data);
								html='<option value="0">Select Product</option>'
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
  //---------------------------------------------------------------------------------
  $("#submit").click(function()
  { 
    var method_name = $("#method_name").val();
    var p_category_id = $("#p_category_id").val();
    var s_category_id = $("#s_category_id").val();
    var product_id = $("#product_id").val();
    var discounttype = $("#discounttype_0").val();
    var discountvalue = $("#discountvalue_0").val();
    var remarks     = $("#remarks").val();
    
    //primary category
    var n1 = $("select[name^='p_category_id']").length;
    var array1 = $("select[name^='p_category_id']");
    var primary_cat=[];
    for(i=0;i<n1;i++)
    {
       primary_cat.push(array1.eq(i).val()); 
    }
      
    //secondry category
    var n2 = $("select[name^='s_category_id']").length;
    var array2 = $("select[name^='s_category_id']");
    var secondry_cat=[];
    for(i=0;i<n2;i++)
    {
       secondry_cat.push(array2.eq(i).val()); 
    }

    //Product Type
    var n3 = $("select[name^='product_id']").length;
    var array3 = $("select[name^='product_id']");
    var product_type=[];

    for(i=0;i<n3;i++)
    {
       product_type.push(array3.eq(i).val()); 
    }

    //Discount Type
    var n4 = $("select[name^='discounttype']").length;
    var array4 = $("select[name^='discounttype']");
    var discount_type=[];
    for(i=0;i<n4;i++)
    {
       discount_type.push(array4.eq(i).val()); 
    }

    //Discount Value
    var n5 = $("input[name^='discountvalue']").length;
    var array5 = $("input[name^='discountvalue']");
    var discount_value=[];
    for(i=0;i<n5;i++)
    {
       discount_value.push(array5.eq(i).val()); 
    }
    //-----Start-----for check null method --------------------------------
    var validate_null=0;
    if(n1==n4 && n1==n5)
    {
      for(i=0;i<n1;i++)
      {
        if(primary_cat[i]==null || primary_cat[i].length==0)
        {
          validate_null=1;            
        }
       
        else if(discount_type[i]==null || discount_type[i].length==0)
        {
          validate_null=1;
        }
        else if(discount_value[i]=="" || discount_value[i].length==0)
        {
          validate_null=1;            
        }
      }
    }
    //-----End-----for check null method --------------------------------
    inputs = $('.input');
    inputs.each(function() 
    {
      var status_value;
      
      if( $( this ).attr( 'type' ) === 'checkbox' ) 
      {
        status_value = $(this).is( ':checked' ) ? 1: 0;
      }
      else
      {
        status_value = $(this).val();
      }

      if(validate_null==0)
      {
        //Start-----for check unique methos selected-----
        var validate_unique=0;
        var data = {};
        var newValues = [];
        for(i=0;i<n1;i++)
        {
          data = primary_cat[i]+secondry_cat[i]+product_type[i];
          newValues.push(data);
        }

        var uniqueval = newValues.filter(function (itm, i, newValues) 
        {// array of unique elements
          return i == newValues.indexOf(itm);
        });
        
        if (newValues.length > uniqueval.length) 
        {
          validate_unique=1;
        }
        else
        {
          validate_unique=0;
          
        }
        //-End-----for check unique method selected-----
          
        //--Start ----- Right row colouring for duplication-----------------------------------
        var duplicate=[];
        for(var p=0;p<primary_cat.length;p++) 
        {
          var p_cat1                = primary_cat[p];
          var p_sec1                = secondry_cat[p];
          var p_product_type1       = product_type[p];
           
          for(var q=p+1; q<primary_cat.length;q++) 
          {
            var p_cat2   = primary_cat[q];
            var p_sec2 = secondry_cat[q];
            var p_product_type2   =product_type[q];
                  
            if(p_cat1==p_cat2 && p_sec1==p_sec2  && p_product_type1==p_product_type2 )
            {
              if(!p==0)
              {
                duplicate.push(p);
                duplicate.push(q);
              }
              else
              {
                duplicate.push(0);
                duplicate.push(q);
              }
              }
          }
        }
        //unique arraty in javascript    
        var unique = duplicate.filter(function(elem, index, self) 
        {
          return index == self.indexOf(elem);
        });
        unique.sort();

        if(unique.length >0)
        {
          for(var k=0;k<primary_cat.length;k++)
          {
          if (unique.indexOf(k) != -1) 
          {
            $('#discount_row_'+ k).attr('style',  'background-color:red'); 
          }
          else
          {
             $('#discount_row_'+ k).attr('style',  'background-color:white');
          }  
          }  
        } 
        else
        { 
          for(var k=0;k<primary_cat.length;k++)
          {
          $('#discount_row_'+ k).attr('style',  'background-color:white');
          }  
        }
        //--End ----- Right row colouring for duplication-----------------------------------
      }

    if(method_name=="")
    {
      swal({
      title: "Enter Method Name...",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }
    else if(p_category_id=="")
    {
      swal({
      title: "Enter Primary Category...",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }    
    else if(discounttype=="")
    {
      swal({
      title: "Enter Discount Type...",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }
    else if(discountvalue=="")
    {
      swal({
      title: "Enter Discount Value...",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }
    else if(validate_null==1)
    {
      swal(
      {
        title: "Insert Proper Data...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      });
    }
    else if(validate_unique==1)
    {
      swal(
      {
        title: "Duplicate Method Found...",
        text: "",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      });
    }
      else 
      {
        //------Start--From---Current--Record------------------------------------------------------
        $.ajax(
        {
          type: "POST",
          url: "<?php echo base_url();?>Hospital_cntrl/Insert_Discount_Methos_Cntrl_HDM1", 
          data: {method_name: method_name,remarks: remarks, status_value:status_value,primary_cat: primary_cat,secondry_cat: secondry_cat, product_type:product_type,discount_type: discount_type, discount_value:discount_value},
            success:function(data)
            {
              if(data==0)
              {
                swal(
                {
                  title: "Method Name Already Exists...",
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
//End Insert Discount Method & Items
</script> 
<script type="text/javascript">
$( document ).on( "click", ".delete_hospital_discount", function(e) {
  var hospital_category_id=$(this).attr("data-id"); 
  <?php foreach ($hospital_category as $hospital_category_row){ ?>
    var hospital_discount_category = "<?php echo $hospital_category_row['hospital_discount_method_id']; ?>";

      if(hospital_category_id==hospital_discount_category)
      {  
          swal({title: "Method already allocated in Category !!",
              text: "You Can Not Delete This Method.",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"}); 

        return true;
      }
      <?php } ?>
      //close foreach
      else
      {
        swal({title: "Are you sure Want To Delete The Record?",
              text: "",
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
          

            $.ajax({url: "<?php echo base_url(); ?>Hospital_cntrl/Delete_Hospital_Ward_Cntrl_HDM1",
                    type: "POST",
                    data: {"id":hospital_category_id},

            success: function (data) 
            { 
              swal(
              {
                title: "Deleted!",
                text: "record is removed.",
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
//Start Delete Discount Method & Items
		
$( document ).on( "click", ".status_update_hospital_discount", function(e) {
      
      var id=$("#delete_id_"+$(this).attr("data-id")).val(); 
      var status_field =  $("#status_"+$(this).attr("data-id")).val(); 
    
      if(status_field==1)
      {
        swal({title: "Are you sure to inactive status!",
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
                    url: "<?php echo base_url();?>Hospital_cntrl/Status_Update_Hospital_Discount_Method_Cntrl_HDM1", 
                    data: {id:id, status_field:status_field},
                  
            success:function(data)
            {
              swal({title: "Inactive!",
                    text: "Status Inactive",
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
      else if(status_field==0)
      {
        swal({title: "Are you sure to active status!",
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
                    url: "<?php echo base_url();?>Hospital_cntrl/Status_Update_Hospital_Discount_Method_Cntrl_HDM1", 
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
 
//End Delete Discount Method & Items
	
</script> 


<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  oTable =   $('#hospitaldiscountmethod').dataTable(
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
    
   'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_hospital_discount_index_admin'; ?>',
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
                  {"mRender": '',"sClass":'hide',"bSearchable":false},
                  {"mRender": get_discount_method_name},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": Active_Inactive_Status,"bSearchable":false},
                  {"mRender": action_hospital_discount_index_admin}
                  ],
    })
    .dtFilter([
      {column_number: 1, filter_default_label: "Search WardName", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Search No Of Method", filter_type: "text", data: []},
      {column_number: 3, filter_default_label: "Search Remarks", filter_type: "text", data: []},
      {column_number: 4, filter_default_label: "All",filter_type: "select", data: ['Active','Inactive'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'}
    ], "header")
  });
</script>



