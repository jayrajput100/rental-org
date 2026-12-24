<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>Manage Ward</h4>
        </div>
        <div class="tbl-cell col-lg-10">
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
  <section class="card card-blue-fill ">
     <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="headerlink">  <header class="card-header" role="tab" id="headingOne">Manage Ward <i class="font-icon font-icon-arrow-down"></i> </header></a>
    <div id="" class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
    <div class="col-lg-12">
     <section class="tabs-section">
        <div class="tabs-section-nav">
          <div class="tbl">
            <ul class="nav" role="tablist">
              <li class="nav-item">
                <a class="nav-link" href="#tabs-2-tab-2" role="tab" data-toggle="tab" >
                  <span class="nav-link-in">
                    Ward Details
                  </span>
                </a>
              </li>
            </ul>
          </div>
        </div>
        <div class="tab-content">
          <!--Start Tab Panel 2-->
          <input type="hidden" name="my_id"  id="my_id" value="<?php print_r($Hospital_Main[0]['id']) ?>">
          <div role="tabpanel" class="tab-pane fade in active" id="">
          <?php  
          $ward_data = json_decode($Hospital_Main[0]['ward_json']);
          $hide_val=0;
          foreach ($ward_data as $key => $Get_Ward_Data) 
          { 
            $hide_val++;

            if($key==0)
            {  
            ?>
          <div class="row alert alert-info alert-border-left" id="discount_row_<?php echo $key; ?>">   
            <div class="col-lg-2">
              <select id="main_ward_id_<?php echo $key; ?>" name="main_ward_id[]" class="form-control" required="true" onchange="ward_generation('<?php echo $key; ?>')">
                <?php
                  foreach($Ward_Array as $WA)
                  {  
                    $selected=($Get_Ward_Data->ward_id == $WA['id'])?"selected" : " ";
                    echo '<option value="'.$WA['id'].'" '.$selected.'>'.$WA['hospital_ward_name'].'</option>';
                  }
                ?>
              </select>
            </div>
            <div class="col-lg-2">
              <input type="text" id="txt_main_no_of_ward_<?php echo $key; ?>" name="txt_main_no_of_ward[]" class="form-control"  placeholder="Enter No Of Ward" required="true" onblur="ward_generation('<?php echo $key; ?>')" onkeypress="return onlyNumbers(event)" maxlength="2" value="<?php echo $Get_Ward_Data->no_of_beds; ?>">
            </div> 
            <div id="Ward_Dyn_Tbl<?php echo $key; ?>">
            <?php
              foreach($Ward_Items_Array as $WI)
              {  
                if($Get_Ward_Data->ward_id == $WI['ward_id'])
                {
            ?>
              <div class="col-lg-2">
                <input type="text" name="txt_textvalue[]" id="txt_dyna_<?php echo $WI['bed_name']; ?>" class="form-control"  placeholder="Enter Bed Name" required="true" value="<?php echo $WI['bed_name']; ?>">      
              </div> 
            <?php 
                }
              }
            ?>
            </div>    
          </div>
          <?php 
            }
            else
            { 
          ?>
            <div class="row alert alert-info alert-border-left" id="discount_row_<?php echo $key; ?>">   
            <div class="col-lg-2">
              <select id="main_ward_id_<?php echo $key; ?>" name="main_ward_id[]" class="form-control" required="true" onchange="ward_generation('<?php echo $key; ?>')">
                <?php
                  foreach($Ward_Array as $WA)
                  {  
                    $selected=($Get_Ward_Data->ward_id == $WA['id'])?"selected" : " ";
                    echo '<option value="'.$WA['id'].'" '.$selected.'>'.$WA['hospital_ward_name'].'</option>';
                  }
                ?>
              </select>
            </div>
            <div class="col-lg-2">
              <input type="text" id="txt_main_no_of_ward_<?php echo $key; ?>" name="txt_main_no_of_ward[]" class="form-control"  placeholder="Enter No Of Ward" required="true" onblur="ward_generation('<?php echo $key; ?>')" onkeypress="return onlyNumbers(event)" maxlength="2" value="<?php echo $Get_Ward_Data->no_of_beds; ?>">
            </div> 
            <div id="Dynamic_db_Tbl<?php echo $key; ?>">
            <?php
              foreach($Ward_Items_Array as $WI)
              {  
                if($Get_Ward_Data->ward_id == $WI['ward_id'])
                {
            ?>
              <div class="col-lg-2">
                <input type="text" name="txt_textvalue[]" id="txt_dyna_<?php echo $WI['bed_name']; ?>" class="form-control"  placeholder="Enter Bed Name" required="true" value="<?php echo $WI['bed_name']; ?>">      
              </div> 
            <?php 
                }
              }
            ?>
            </div>
            <div id="Ward_Dyn_Tbl<?php echo $key; ?>" class="row" ></div>
            <button type="button" id="minus_<?php echo $key; ?>" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="<?php echo $key; ?>"><span class="glyphicon glyphicon-minus-sign"></span> Remove</button> 
          </div>
          <?php 
            }
          } 
          ?>
          <input type="hidden" id="hide_key" name="hide_key" value="<?php echo $hide_val; ?>" >
          <div id="Dynamic_Ward" ></div>
          <div class="row">
            <div class="col-lg-2">
              <fieldset class="form-group">
                <button type="button" id="btnAdd" class="btn btn-inline btn-secondary btn-sm ladda-button" ><span class="glyphicon glyphicon-plus-sign"></span> Add more</button>
              </fieldset>
            </div>
          </div>
        </div>
      </section>
    </div>
    <div class="col-lg-2">
      <input type="button" id="submit" value="Save Record" class="btn btn-success btn-block">
    </div>
    </div>
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>
 

<script type="text/javascript">
var json_ward=[];
var json_ward_final=[];

var ward_item_array=[];
var ward_items_id=[];

$("#submit").click(function()
{ 
  <?php foreach ($ward_data as $key => $Get_Ward_Data) { ?>
  var current_ward = "<?php echo $Get_Ward_Data->ward_id; ?>";
    
    <?php foreach ($order_ward_record as $OWR){ ?>
    var order_ward = "<?php echo $OWR['ward_id']; ?>";

    if(order_ward==current_ward)
    {  
      swal(
      {
        title: "Ward already allocated in Order !!",
        text: "You Can Not Delete this Ward.",
        type: "error",
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok"
      }); 
      return true;
    }
    <?php } ?>
    <?php foreach ($hospital_ward_record as $hospital_ward_row){ ?>
      var hospital_ward = "<?php echo $hospital_ward_row['ward_id']; ?>";

      if(hospital_ward==current_ward)
      {  
        swal(
        {
          title: "Ward already allocated to the hospital !!",
          text: "You cannot delete this ward.",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        }); 
        return true;
    }
    <?php } ?>
  <?php } ?>

  json_ward_final=[];
  ward_items_id=[];
  ward_item_array=[];
  json_ward=[];

  var id=$("#my_id").val();

  var mwi_3=[];
  var Mnow_3=[];
  var bedval_3=[];

  var validate_null=0;
  var is_Proper_Wardname=0;
  var is_Unique_WardName=true
  var is_Proper_WardID=0;
  var is_Unique_WardID=true

  var obj_ward = {};

  var mwi_1 = $("select[name^='main_ward_id']").length;
  var mwi_2 = $("select[name^='main_ward_id']");
  for(i=0;i<mwi_1;i++)
  {
     mwi_3.push(mwi_2.eq(i).val()); 
  }

  var Mnow_1 = $("input[name^='txt_main_no_of_ward']").length;
  var Mnow_2 = $("input[name^='txt_main_no_of_ward']");
  for(i=0;i<Mnow_1;i++)
  {
    if(Mnow_2.eq(i).val()>0)
    {
      Mnow_3.push(Mnow_2.eq(i).val());   
    }
  }

  var bedval_1 = $("input[name^='txt_textvalue']").length;
  var bedval_2 = $("input[name^='txt_textvalue']");
  for(i=0;i<bedval_1;i++)
  {
     bedval_3.push(bedval_2.eq(i).val()); 
  }

  //-----Start-----for check null method --------------------------------
  if(mwi_3.length==Mnow_3.length)
  {
    for(i=0;i<Mnow_1;i++)
    {
      if(mwi_3[i]==null || mwi_3[i].length==0)
      {
        validate_null=1;
      }
      else if(Mnow_3[i]=="" || Mnow_3[i].length==0)
      {
        validate_null=1;            
      }
    }
  }
  else
  {
    validate_null=1;    
  }
  //-----End-----for check null method --------------------------------
  if(validate_null==0)
  {
    //------Start--Ward---Json Part------------------------
    for(i1=0;i1<mwi_1;i1++)
    {
      obj_ward[i1] = {};
      obj_ward[i1].ward_id=mwi_3[i1];
      obj_ward[i1].no_of_beds=Mnow_3[i1];
      json_ward.push(obj_ward[i1]);
    }
    json_ward_final=JSON.stringify(json_ward);
    //------End--Ward---Json Part------------------------

    //------Start--WardId & Bed Names---------------------------
    for(i1=0;i1<mwi_1;i1++)
    {
      for(i2=0;i2<Mnow_3[i1];i2++)
      {
        ward_items_id.push(mwi_3[i1]);
      }
    }

    for(i3=0;i3<ward_items_id.length;i3++)
    {
      ward_item_array.push(bedval_3[i3]);
    }
    //------End--WardId & Bed Names-----------------------------
  
    //Start--Ward Name Check In TextBox -----------------------------
    var textbox_val = $("input[name^='txt_textvalue']").length;
    var textbox_array = $("input[name^='txt_textvalue']");
    var t_textbox=[];

    for(i=0;i<textbox_val;i++)
    {
      t_textbox.push(textbox_array.eq(i).val());

      if(t_textbox[i]=="")
      {
        is_Proper_Wardname=1;            
      } 
    }
    //----start----textbox duplicate value check---------------------

    for (var i = 0; i < t_textbox.length; i++) 
    {
      for (var j = 0; j < t_textbox.length; j++) 
      {
        if (i != j) 
        {
          if (t_textbox[i] == t_textbox[j]) 
          {
              is_Unique_WardName=false
          }
        }
      }
    }
    //----end----textbox duplicate value check---------------------

    //Start--Check For Duplicate Ward ID-----------------------------
    var WardID_val = $("select[name^='main_ward_id']").length;
    var WardID_array = $("select[name^='main_ward_id']");
    var t_WardID=[];

    for(i=0;i<WardID_val;i++)
    {
      t_WardID.push(WardID_array.eq(i).val());

      if(t_WardID[i]=="")
      {
        is_Proper_WardID=1;            
      } 
    }
    //----Start----WardID duplicate value check---------------------

    for (var i = 0; i < t_WardID.length; i++) 
    {
      for (var j = 0; j < t_WardID.length; j++) 
      {
        if (i != j) 
        {
          if (t_WardID[i] == t_WardID[j]) 
          {
              is_Unique_WardID=false
          }
        }
      }
    }
    //----End----WardID duplicate value check---------------------
    //End--Check For Duplicate Ward ID-----------------------------
  }
  //-----start----for main ward name duplicate-------------------------------------

    var main_ward_id1 = $("select[name^='main_ward_id']");
    $.each(main_ward_id1, function(i, main_ward_id1) {
            
            main_ward_id1=$(main_ward_id1).val();

    });
    var ward_duplicate=[];
    for(var p=0;p<main_ward_id1.length;p++) 
    {
        var main_ward_duplicate_id1   = $(main_ward_id1[p]).val();
         if(!main_ward_duplicate_id1=="")
         {
            for(var q=p+1; q<main_ward_id1.length;q++) {
              
               var main_ward_duplicate_id2   = $(main_ward_id1[q]).val();
               if(main_ward_duplicate_id1==main_ward_duplicate_id2)
               {
                 if(!p==0)
                 {
                      
                      ward_duplicate.push(p);
                      ward_duplicate.push(q);

                 }
                 else
                 {
                     
                      ward_duplicate.push(0);
                      ward_duplicate.push(q);

                 }

               }
            } 
         }

    }
    var ward_unique = ward_duplicate.filter(function(elem, index, self) {
           return index == self.indexOf(elem);
    }); 
    ward_unique.sort();    
    if(ward_unique.length >0)
    {
     
        for(var k=0;k<main_ward_id1.length;k++)
        {
           if (ward_unique.indexOf(k) != -1) 
            {
 
              $('#discount_row_'+ k).attr('class',  'row alert alert-danger alert-border-left'); 
              
            }
            else
            {

               $('#discount_row_'+ k).attr('class',  'row alert alert-aquamarine alert-border-left');
             
            }  
        }
      }
        else
        {
           for(var k=0;k<main_ward_id1.length;k++)
           {

               $('#discount_row_'+ k).attr('class',  'row alert alert-aquamarine alert-border-left'); 
             
           }
        }

  //-----end----main ward name duplicate---------------------------------

  if(validate_null==1)
  {
    swal({
    title: "Insert Ward Detail Properly...",
    text: "",
    type: "error",
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Ok"
    });
  }
  else if(is_Proper_WardID==1)
  {
    swal({
    title: "Select Proper Ward...",
    text: "",
    type: "error",
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Ok"
    });
  }
  else if(is_Unique_WardID==false)
  {
    swal({
    title: "Duplicate Ward Selection Found...",
    text: "",
    type: "error",
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Ok"
    });
  }
  else if(is_Proper_Wardname==1)
  {
    swal({
    title: "Insert Proper WardName...",
    text: "",
    type: "error",
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Ok"
    });
  }
  else if(is_Unique_WardName==false)
  {
    swal({
    title: "Duplicate WardName Found...",
    text: "",
    type: "error",
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Ok"
    });
  }
  else if(json_ward_final=="")
  {
     swal({
     title: "Insert Ward Detail Properly...",
     text: "",
     type: "error",
     confirmButtonClass: "btn-danger",
     confirmButtonText: "Ok"
     });
  }
  else if(ward_item_array=="")
  {
     swal({
     title: "Ward Items Not Found...",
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
      url: "<?php echo base_url();?>Hospital_cntrl/Update_Hospital_Tbl_Cntrl_LHMWsss", 
      data: {id:id,json_ward_final:json_ward_final,ward_item_array:ward_item_array,ward_items_id:ward_items_id},

          success:function(data)
          {
            swal({title: "Record Saved !",
                text: "",
                type: "success",
                confirmButtonClass: "btn-success",
                confirmButtonText: "Success"
                },
              function(isConfirm)
              {
                window.location = "<?php echo base_url();?>hospitals/manageward";
              });      
          },
          error:function(data)
          {
          }
    });
  }
});
//----End Insert Category Master----
</script>

<script type="text/javascript">
var Rows_No=$('#hide_key').val();

$("#btnAdd").bind("click", function () 
{
  Rows_No++;

  var div = $("<div />");
  div.html(Get_Dynamic_Method(""));
  $("#Dynamic_Ward").append(div);
});
$("body").on("click", ".remove", function () 
{
  $(this).closest("div").remove();
  
  Rows_No--;

  var primary_cat2 = $("select[name*='main_ward_id']");

  

  var id=$(this).data('id');
  for(var p=id;p<=primary_cat2.length;p++) 
  {
    var r=p-1;
    $('#minus_'+p).attr('data-id', r);
    $('#minus_'+p).attr('id', 'minus_'+r);
    $('#discount_row_'+p).attr('id', 'discount_row_'+r);
  }
});
var primary_cat2 = $("select[name*='main_ward_id']").length;
        
var Rows_No=primary_cat2-1;
var my_row_id=primary_cat2-1;
function Get_Dynamic_Method(value) 
{
  my_row_id++;
  return  '<div class="row alert alert-info alert-border-left" id="discount_row_'+Rows_No+'">'+
          
            '<div class="col-lg-2">'+
            '<select id="main_ward_id_'+my_row_id+'" name="main_ward_id[]" class="form-control" required="true" onchange="ward_generation('+my_row_id+')"><?php foreach ($Ward_Array as $WA) { ?><option value="<?php echo $WA['id']; ?>"><?php echo $WA['hospital_ward_name']; ?></option><?php } ?></select>'+
            '</div>'+

            '<div class="col-lg-2" id="discount_value_'+my_row_id+'">'+
            '<input type="text" id="txt_main_no_of_ward_'+my_row_id+'" name="txt_main_no_of_ward[]" class="form-control " placeholder="Enter No Of Ward" required="true" onblur="ward_generation('+my_row_id+')" onkeypress="return onlyNumbers(event)" maxlength="2">'+
            '</div>'+

            '<div id="Ward_Dyn_Tbl'+my_row_id+'" class="row" ></div>'+    
            '<button type="button" id="minus_'+Rows_No+'" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="'+Rows_No+'"><span class="glyphicon glyphicon-minus-sign"></span> Remove</button>' +
           '</div>'+

         '</div>'
}
function ward_generation(row_id) 
{
  var wardval = $("#txt_main_no_of_ward_"+row_id).val();
  var ward_name=$.trim($('select#main_ward_id_'+row_id+' option:selected').html());

  $("#Ward_Dyn_Tbl"+row_id).empty();
  $("#Dynamic_db_Tbl"+row_id).empty();

  if(wardval>0)
  {
    var html = '';
   
    var j=1;
    for(var i=0;i<wardval;i++)
    {
      html +='<div class="col-lg-2"><input type="text" class="form-control" name="txt_textvalue[]" id="txt_dyna_'+ward_name+j+'" value="'+ward_name+j+'"></div>';
     j++;
    }
    $("#Ward_Dyn_Tbl"+row_id).empty().append(html);
  }
}
</script>
