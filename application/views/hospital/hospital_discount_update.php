<div class="page-content">
<header class="page-content-header">
  <div class="tbl">
    <div class="tbl-row">
      <div class="tbl-cell col-lg-6">
        <h4>Edit Discount Method</h4>
        <span class="label label-primary"><?php print_r($discount_Data[0]['mehotd_name']) ?></span> </div>
      <div class="tbl-cell col-lg-6">
        <div class="right">
          <form method="post" action ="<?php echo base_url();?>hospitaldiscount/view" style="display: inline-block;" >
            <input type="hidden" name="id" value="<?php echo $discount_Data[0]['id']; ?>" />
            <input type="hidden" name="all_menu_id" id="all_menu_id" value="13">
            <input type="hidden" name="all_parent_id" id="all_parent_id" value="10">
            <button type="submit" class="header-button btn btn-inline btn-secondary" data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-eye-open"></span> View Method</button>
          </form>
          <a href="<?php echo base_url()."hospitaldiscount/index"; ?>" class="btn btn-primary right"><i class="glyphicon glyphicon-list"></i> List All Methods</a> </div>
      </div>
    </div>
  </div>
</header>
<div class="container-fluid">
  <section class="card card-blue-fill"> 
    <header class="card-header" role="tab" id="headingOne">Discount Method Details </header>
    <div id="" class="panel-collapse " role="tabpanel" aria-labelledby="headingOne"> 
      <!--Add Hospital Discount Method  Start Here -->
      <div class="card-block">
        <div class="row">
          <div class="col-lg-12">
            <fieldset class="form-group">
              <input type="hidden" name="my_id"  id="my_id" value="<?php if(isset($discount_Data[0]['id'])) { print_r($discount_Data[0]['id']); } ?>">
              <input type="hidden" name="status_id" id="status_id" value="<?php echo $discount_Data[0]['status']; ?>">
              <label class="form-label">Discount Method Name</label>
              <input type="text" id="method_name" name="method_name" class="form-control"  placeholder="Discount Method Name" required="true" value="<?php print_r($discount_Data[0]['mehotd_name']) ?>" onkeypress="return onlyAlphaNumeric(event)">
            </fieldset>
          </div>
        </div>
    <?php 
    foreach ($discount_Data as $key=>$cat_key) 
    {
      if($key==0)
      { 
    ?>
      <div class="row alert alert-info alert-border-left" id="discount_row_<?php echo $key; ?>">
        <div class="col-lg-2">
          <fieldset class="form-group">
            <label class="form-label">Primary Category</label>
            <input type="hidden" name="discount_method_id" id="discount_method_id_<?php echo $key; ?>" value="<?php echo $cat_key['id']; ?>">
            <input type="hidden" name="discount_product_id" id="discount_product_id_<?php echo $key; ?>" value="<?php echo $cat_key['product_id']; ?>">
            <select id="p_category_id_<?php echo $key; ?>" name="p_category_id" class="form-control" onchange="depend(this,'<?php echo $key; ?>')" required="true" >
              <option value="">All Category</option>
              <?php
                  foreach($P_Category_Array as $p_cat)
                  {  
                    $selected=($cat_key['category_id'] == $p_cat['cat_id'])?"selected" : " ";
                    echo '<option value="'.$p_cat['cat_id'].'" '.$selected.'>'.$p_cat['cat_name'].'</option>';
                  }
                ?>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-2">
          <fieldset class="form-group">
            <label class="form-label">Second Category</label>
            <select id="s_category_id_<?php echo $key; ?>" name="s_category_id" class="form-control" required="true" onchange="depend_second(this,'<?php echo $key; ?>')">
              <option value="0">All Category</option>
              <?php
                  $this->db->where('cat_id', $cat_key['category_id']); 
                  $this->db->where('status', "1");
                  $query=$this->db->get("secondary_category");
                  $S_Category_Array1=$query->result_array();
                  foreach($S_Category_Array1 as $s_cat)
                  {
                    $selected=($cat_key['sub_category_id'] == $s_cat['scat_id'])?"selected" : " ";
                    echo '<option value="'.$s_cat['scat_id'].'" '.$selected.'>'.$s_cat['scat_name'].'</option>';
                  }
                ?>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-2">
          <fieldset class="form-group">
            <label class="form-label">Select Product</label>
            <select id="product_id_<?php echo $key; ?>" name="product_id[]" class="form-control" required="true" >
              <option value="0">All Product</option>
              <?php
                $this->db->where('subcategory_id', $cat_key['sub_category_id']); 
                $this->db->where('status', "1");
                $query=$this->db->get("products");
                $Product_Array1=$query->result_array();
                  foreach($Product_Array1 as $prod_cat)
                  {  
                    $selected=($cat_key['product_id'] == $prod_cat['id'])?"selected" : " ";
                    echo '<option value="'.$prod_cat['id'].'" '.$selected.'>'.$prod_cat['product_name'].'</option>';
                  }
                ?>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-2">
          <fieldset class="form-group">
            <label class="form-label">Discount Type</label>
            <select id="discounttype_<?php echo $key; ?>" name="discounttype" class="form-control" required="true" onChange="discount_type_function(this,'<?php echo $key; ?>')">
              <option value="">Select Discount</option>
              <option <?php if ($cat_key['discount_type'] == 0 ) echo 'selected' ; ?> value="0">Flat</option>
              <option <?php if ($cat_key['discount_type'] == 1 ) echo 'selected' ; ?> value="1">Percentage</option>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-2" id="discount_value_<?php echo $key; ?>">
          <fieldset class="form-group">
            <label class="form-label">Discount Value</label>
            <?php if($cat_key['discount_type']==0){ ?>
            <input type="text" id="discountvalue_<?php echo $key; ?>" name="discountvalue[]" class="form-control"  placeholder="Discount Value" required="true" value="<?php print_r(round($cat_key['discount_value'],2)); ?>" onkeypress="return validateFloatKeyPress(this,event);" maxlength="7">
            <?php } 
            else
            { ?>
            <input type="text" id="discountvalue_<?php echo $key; ?>" name="discountvalue[]" class="form-control"  placeholder="Discount Value" required="true" value="<?php print_r($cat_key['discount_value']); ?>" onkeypress="check(event,value,'<?php echo $key; ?>');return validateFloatKeyPress(this,event);" onInput="checkLength('<?php echo $key; ?>')" maxlength="7">
            <?php } ?>
          </fieldset>
        </div>
      </div>
      <?php 
        } 
        else
        { 
      ?>
      <div class="row alert alert-info alert-border-left" id="discount_row_<?php echo $key; ?>">
        <div class="col-lg-2">
          <fieldset class="form-group">
            <input type="hidden" name="discount_method_id" id="discount_method_id_<?php echo $key; ?>" value="<?php echo $cat_key['id']; ?>">
            <input type="hidden" name="discount_product_id" id="discount_product_id_<?php echo $key; ?>" value="<?php echo $cat_key['product_id']; ?>">
            <select id="p_category_id_<?php echo $key; ?>" name="p_category_id" class="form-control" onchange="depend(this,'<?php echo $key; ?>')" required="true" >
              <option value="">All Category</option>
              <?php
                  foreach($P_Category_Array as $p_cat)
                  {  
                    $selected=($cat_key['category_id'] == $p_cat['cat_id'])?"selected" : " ";
                    echo '<option value="'.$p_cat['cat_id'].'" '.$selected.'>'.$p_cat['cat_name'].'</option>';
                  }
                ?>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-2">
          <fieldset class="form-group">
            <select id="s_category_id_<?php echo $key; ?>" name="s_category_id" class="form-control" required="true" onchange="depend_second(this,'<?php echo $key; ?>')">
              <option value="0">All Category</option>
              <?php
                  $this->db->where('cat_id', $cat_key['category_id']); 
                  $this->db->where('status', "1");
                  $query=$this->db->get("secondary_category");
                  $S_Category_Array1=$query->result_array();
                  foreach($S_Category_Array1 as $s_cat)
                  {
                    $selected=($cat_key['sub_category_id'] == $s_cat['scat_id'])?"selected" : " ";
                    echo '<option value="'.$s_cat['scat_id'].'" '.$selected.'>'.$s_cat['scat_name'].'</option>';
                  }
                ?>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-2">
          <fieldset class="form-group">
            <select id="product_id_<?php echo $key; ?>" name="product_id[]" class="form-control" required="true" >
              <option value="0">All Product</option>
              <?php
                $this->db->where('subcategory_id', $cat_key['sub_category_id']); 
                $this->db->where('status', "1");
                $query=$this->db->get("products");
                $Product_Array1=$query->result_array();
                  foreach($Product_Array1 as $prod_cat)
                  {  
                    $selected=($cat_key['product_id'] == $prod_cat['id'])?"selected" : " ";
                    echo '<option value="'.$prod_cat['id'].'" '.$selected.'>'.$prod_cat['product_name'].'</option>';
                  }
                ?>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-2">
          <fieldset class="form-group">
            <select id="discounttype_<?php echo $key; ?>" name="discounttype" class="form-control" required="true" onChange="discount_type_function(this,'<?php echo $key; ?>')">
              <option value="">Select Discount</option>
              <option <?php if ($cat_key['discount_type'] == 0 ) echo 'selected' ; ?> value="0">Flat</option>
              <option <?php if ($cat_key['discount_type'] == 1 ) echo 'selected' ; ?> value="1">Percentage</option>
            </select>
          </fieldset>
        </div>
        <div class="col-lg-2" id="discount_value_<?php echo $key; ?>">
          <fieldset class="form-group">
            <?php if($cat_key['discount_type']==0){ ?>
            <input type="text" id="discountvalue_<?php echo $key; ?>" name="discountvalue[]" class="form-control"  placeholder="Discount Value" required="true" value="<?php print_r(round($cat_key['discount_value'],2)); ?>" onkeypress="return validateFloatKeyPress(this,event);" maxlength="7">
            <?php } 
            else
            { ?>
            <input type="text" id="discountvalue_<?php echo $key; ?>" name="discountvalue[]" class="form-control"  placeholder="Discount Value" required="true" value="<?php print_r($cat_key['discount_value']); ?>" onkeypress="check(event,value,'<?php echo $key; ?>');return validateFloatKeyPress(this,event);" onInput="checkLength('<?php echo $key; ?>')" maxlength="7">
            <?php } ?>
          </fieldset>
        </div>
        <button type="button" id="minus_<?php echo $key; ?>" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="<?php echo $key; ?>"><span class="glyphicon glyphicon-minus-sign"></span> Remove</button>  
      </div>
      <?php
        }  
      } 
      ?>
        <div id="Dynamic_Table"> </div>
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
              <textarea rows="4" id="remarks" name="remarks" class="form-control" placeholder="Remarks" ><?php echo $discount_Data[0]['remarks']?></textarea>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-10">
            <div class="checkbox-toggle -large">
              <?php if($discount_Data[0]['status']==1){ ?>
              <input type="checkbox" name="status" id="status_value" checked>
              <label for="status_value">Status</label>
              <?php } else { ?>
              <div class="col-lg-10">
                <div class="checkbox-toggle-large">
                  <input type="checkbox" name="status" id="status_value">
                  <label for="status_value">Status</label>
                </div>
              </div>
              <?php } ?>
            </div>
          </div>
          <div class="col-lg-2">
            <input type="button" id="submit" value="Save" class="btn btn-success btn-block" >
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
  $("#status_value").on("click", function () 
  { 
    if($(this).prop("checked") == true)
    {
      $("#status_id").val(1);
    }
    else
    {
      $("#status_id").val(0);
     }
  });

  //---Start --- Update Discount Method --------------------------------------
  $("#submit").click(function()
  { 
    var id=$("#my_id").val();
    var method_name = $("#method_name").val();
    var remarks     = $("#remarks").val();
    var status_value=$("#status_id").val();
    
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

    if(validate_null==0)
    {
      //Start-----for check unique methos selected----------------------------
      var validate_unique=0;
      var data = {};
      var newValues = [];
      for(i=0;i<n1;i++)
      {
        data = primary_cat[i]+secondry_cat[i]+product_type[i];
        newValues.push(data);
      }

      var uniqueval = newValues.filter(function (itm, i, newValues) 
      {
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

      //----Start----Row Coloring Duplicate-------------------------------------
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
             $('#discount_row_'+ k).attr('style',  '');
          }  
        }  
      } 
      else
      { 
        for(var k=0;k<primary_cat.length;k++)
        {
          $('#discount_row_'+ k).attr('style',  '');
        }  
      }
      //----End----Row Coloring Duplicate-------------------------------------
      //----End----Row Coloring Duplicate-------------------------------------
    }
    
    
    if(method_name=="")
    {
      swal({title: "Enter Method Name...",
            text: "",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"});
    }
    else if(validate_null==1)
    {
      swal({title: "Insert Proper Data...",
            text: "",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"});
    }
    else if(validate_unique==1)
    {
      swal({title: "Duplicate Method Found...",
            text: "",
            type: "error",
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Ok"});
    }
    else
    {
      $.ajax(
      {
        type: "POST",
        url: "<?php echo base_url();?>Hospital_cntrl/Update_Discount_Method_Cntrl_HDM_UPDATE", 
        data: 
        {
          id:id,
          method_name: method_name,
          remarks: remarks,
          status_value:status_value,
          primary_cat: primary_cat,
          secondry_cat: secondry_cat,
          product_type:product_type,
          discount_type: discount_type,
          discount_value:discount_value
        },
        success:function(data)
        {
          if(data==0)
          {
            swal(
            {
              title: "Already Exist Method Name, Please Change...",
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
              title: "Record update succesfully !",
              type: "success",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm)
            {
              window.location = "<?php echo base_url();?>hospitaldiscount/index";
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
//---End --- Update Discount Method --------------------------------------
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
    rowNum--;
    $(this).closest("div").remove();
     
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

var primary_cat2 = $("select[name*='p_category_id']").length;
var rowNum=primary_cat2-1;

function Get_Dynamic_Controls(value) 
{
  return  '<div class="row alert alert-info alert-border-left" id="discount_row_'+rowNum+'">'+
          '<div class="col-lg-2">'+
          '<fieldset class="form-group"><select id="p_category_id_'+rowNum+'" name="p_category_id[]" class="form-control" required="true" onchange="depend(this,'+rowNum+')"><option value="">Select Primary</option><?php foreach ($P_Category_Array as $p_cat) { ?><option value="<?php echo $p_cat['cat_id']; ?>"><?php echo $p_cat['cat_name']; ?></option><?php } ?></select></fieldset>'+
          '</div>'+

          '<div class="col-lg-2">'+
          '<fieldset class="form-group"><select id="s_category_id_'+rowNum+'" name="s_category_id[]" class="form-control" required="true" onchange="depend_second(this,'+rowNum+')"><option value="">Select Secondry</option></select></fieldset>'+
          '</div>'+

          '<div class="col-lg-2">'+
          '<fieldset class="form-group"><select id="product_id_'+rowNum+'" name="product_id[]" class="form-control" required="true"><option value="0">All Product</option></select></fieldset>'+
          '</div>'+
          '<div class="col-lg-2">'+
          '<fieldset class="form-group"><select id="discounttype_'+rowNum+'" name="discounttype[]" class="form-control" onChange="discount_type_function1(this,'+rowNum+')"><option value="">Select Type</option><option value="0">Flat</option><option value="1">Percentage</option></select></fieldset>'+
          '</div>'+
          '<div class="col-lg-2" id="discount_value_'+rowNum+'">'+
          '<fieldset class="form-group"><input type="text" id="discountvalue_'+rowNum+'" name="discountvalue[]" class="form-control" placeholder="Discount Value" required="true" onkeypress="return validateFloatKeyPress(this,event);" maxlength="7"></fieldset>'+
          '</div>'+
         ' <button type="button" id="minus_'+rowNum+'" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="'+rowNum+'"><span class="glyphicon glyphicon-minus-sign"></span> Remove</button>' +
         '</div>'+
         '</div>'
}

function discount_type_function(v,id)
{
  html='';
    
  var discount_type=$('#discounttype_'+id).val();
  var discount_method_id=$('#discount_method_id_'+id).val();
  var discount_product_id=$('#discount_product_id_'+id).val();
  $.ajax(
  {
    type: "POST",
    url: '<?php echo base_url();?>Hospital_cntrl/discount_method_type_HDM_UPDATE',
    data:
    {
      discount_method_id:discount_method_id,
      discount_product_id:discount_product_id
    },
    success: function(data)
    {
      result=$.parseJSON(data);

      $.each(result,function(k,v)
      {
        var discount_value=v['discount_value']*1;
        var d_value=discount_value.toFixed(2);

       if(v['discount_type']==0 && discount_type==1)
       { 
          if(discount_value>100)
          {
            var dval=0;
          } 
       }
       else 
       {
          var dval=d_value*1;
       }
        
        if(v['discount_type']==discount_type)
        {
          if(id==0)
          {
            html+='<label class="form-label">Discount Value</label>';
          }
          if(v['discount_type']==0)
          {
               html+='<input type="text" id="discountvalue_'+id+'" name="discountvalue[]" class="form-control" placeholder="Discount Value" required="true" onkeypress="return validateFloatKeyPress(this,event);" value="'+dval+'" maxlength="7">';
          }
          else
          {
            html+='<input type="text" id="discountvalue_'+id+'" name="discountvalue[]" class="form-control" placeholder="Discount Value" required="true" onkeypress="check(event,value,'+id+'); return validateFloatKeyPress(this,event);" onInput="checkLength('+id+')" maxlength="7" value="'+dval+'" maxlength="7">';
          }
        }
        else
        {
          if(id==0)
          {
            html+='<label class="form-label">Discount Value</label>';
          }
          if(discount_type==0)
          {
            html+='<input type="text" id="discountvalue_'+id+'" name="discountvalue[]" class="form-control" placeholder="Discount Value" required="true" onkeypress="return validateFloatKeyPress(this,event);" maxlength="7" value="'+dval+'">';
          }
          else
          {
            html+='<input type="text" id="discountvalue_'+id+'" name="discountvalue[]" class="form-control" placeholder="Discount Value" required="true" onkeypress="check(event,value,'+id+'); return validateFloatKeyPress(this,event);" onInput="checkLength('+id+')" maxlength="7" value="'+dval+'">';
          }
        }
      });
      $('#discount_value_'+id).html(html);
    }
  });
}
function discount_type_function1(v,id)
{
  html='';
  var discount_type=$('#discounttype_'+id).val();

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

var point=false;
var count=0;

function check(e,value,id)
{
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

function checkLength(id)
{
  var fieldVal = document.getElementById('discountvalue_'+id).value;
    
  if(fieldVal <= 100)
  {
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
  
  $.ajax(
  {
    "method":"POST",
    "url":"onchange_p_category",
    "data":"s_category="+cat_id,
        
    success:function(data)
    {
      $("#s_category_id_"+id).val();  
      var result=$.parseJSON(data);
      html='<option value="0">All Category</option>'
      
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
  
  $.ajax(
  {
    "method":"POST",
    "url":"onchange_s_category",
    "data":"product_val="+p_id,

    success:function(data)
    {
      $("#product_id_"+id).val();  
      var result=$.parseJSON(data);

      html='<option value="0">All Product</option>'
      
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

<script type="text/javascript">
$('#p_category_id').each(function()
{
  var $pcat_val = $(this).find('option:selected');
});
$('#s_category_id').each(function()
{
  var $scat_val = $(this).find('option:selected');
});
</script> 
