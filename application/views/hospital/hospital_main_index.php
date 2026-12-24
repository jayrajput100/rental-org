<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-2">
          <h4>Hospitals</h4>
        </div>
        <div class="tbl-cell col-lg-10"> </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill "> <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="headerlink">
      <header class="card-header" role="tab" id="headingOne">Add Hospital  </header>
      </a>
      <div id="collapseOne" class="card-block panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
        <div class="row">
          <section class="tabs-section">
            <div class="tabs-section-nav tabs-section-nav-inline">
              <ul class="nav" role="tablist">
                <li class="nav-item"> <a class="nav-link active" href="#tabs-2-tab-1" role="tab" data-toggle="tab"> Hospital Details </a> </li>
                <li class="nav-item"> <a class="nav-link" href="#tabs-2-tab-2" role="tab" data-toggle="tab" > Ward Details </a> </li>
                <li class="nav-item"> <a class="nav-link" href="#tabs-2-tab-3" role="tab" data-toggle="tab"> Admin Details </a> </li>
                <li class="nav-item"> <a class="nav-link" href="#tabs-2-tab-4" role="tab" data-toggle="tab"> Contact Person Details </a> </li>
              </ul>
            </div>
            <div class="tab-content"> 
              <!--Start Tab Panel 1-->
              <div role="tabpanel" class="tab-pane fade in active" id="tabs-2-tab-1">
                <div class="row">
                  <div class="col-lg-12">
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <label class="form-label">Hospital Category</label>
                      <select id="hospital_category_id" name="hospital_category_id" class="select2 form-control" required="true">
                        <option value="">Select Category</option>
                        <?php foreach ($Hospital_Category_Array as $HCA) { ?>
                        <option value="<?php echo $HCA['id']; ?>"> <?php echo $HCA['hospital_category_name']; ?> </option>
                        <?php } ?>
                      </select>
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <label class="form-label">Hospital Name</label>
                      <input type="text" class="form-control" placeholder="Hospital Name" name="txt_hospital_name"  id="txt_hospital_name" required="true" >
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <label class="form-label">Hospital Sort Name</label>
                      <input type="text" class="form-control" placeholder="Hospital Code Name" name="sort_name"  id="sort_name" required="true" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                </div>
                  <div class="col-lg-12">
                  <div class="col-lg-6">
                    <fieldset class="form-group required">
                      <label class="form-label">Payment Terms</label>
                      <input type="text" class="form-control" placeholder="Payment Terms in Days" name="payment_terms"  id="payment_terms" required="true" value="<?php echo $options ?>" maxlength="7">
                    </fieldset>
                  </div>
                  <div class="col-lg-6">
                    <fieldset class="form-group required">
                      <label class="form-label">Invoice Terms</label>
                      <select id="invoice_terms" name="invoice_terms" class="form-control" required="true">
                        <option value="H">Hospital Wise </option>
                        <option value="W">Ward Wise </option>
                      </select>
                    </fieldset>
                  </div>
                </div>
                  <div class="col-lg-12">
                     <div class="col-lg-12">
                      <fieldset class="form-group required">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" placeholder="Address" name="txt_hospital_address"  id="txt_hospital_address" required="true" autocomplete="nope">
                        <input type="hidden" class="form-control"  name="txt_hospital_street_name"  id="txt_hospital_street_name" >
                        <input type="hidden" class="form-control"  name="txt_hospital_city_name"  id="txt_hospital_city_name" >
                        <input type="hidden" class="form-control"  name="txt_hospital_region_code"  id="txt_hospital_region_code" >
                        <input type="hidden" class="form-control"  name="txt_hospital_country_code"  id="txt_hospital_country_code" >
                        <input type="hidden" class="form-control"  name="txt_hospital_postal_code"  id="txt_hospital_postal_code" >
                      </fieldset>
                  </div>
                  </div>
                   <div class="col-lg-12">
                  <div class="col-sm-12">
                    <div class="form-group">
                      <textarea rows="4" class="form-control" placeholder="Remarks" name="txt_remarks" id="txt_remarks"></textarea>
                    </div>
                  </div>
                </div>
                </div>
              </div>
              <!--End Tab Panel 1--> 
              <!--Start Tab Panel 2--> 
              <div role="tabpanel" class="tab-pane fade" id="tabs-2-tab-2">
                <div class="row">
                  <div class="card-block">
                    <div class="row alert alert-info alert-border-left" id="discount_row_0">
                      <div class="col-lg-6">
                        <select id="main_ward_id_0" name="main_ward_id" class="select2 form-control" required="true" onchange="ward_generation(0)">
                          <?php foreach ($Ward_Array as $WA) { ?>
                          <option value="<?php echo $WA['id']; ?>"> <?php echo $WA['hospital_ward_name']; ?> </option>
                          <?php } ?>
                        </select>
                      </div>
                      <div class="col-lg-2">
                        <input type="text" id="txt_main_no_of_ward_0" name="txt_main_no_of_ward[]" class="form-control"  placeholder="No. of Beds" required="true" onblur="ward_generation(0)" onkeypress="return onlyNumbers(event)" maxlength="2">
                      </div>
                      <div class="col-lg-2">
                        <input type="text" id="nums_name_0" name="nums_name[]" class="form-control"  placeholder="Name of Nums " required="true" autocomplete="nope">
                      </div>
                      <div class="col-lg-12">
                        <div id="Ward_Dyn_Tbl0" class="row bedbox"></div>
                      </div>
                      <button type="button" id="minus_0" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="0"><span class="glyphicon glyphicon-minus-sign"></span> Remove</button>

                    </div>
                    <div id="Dynamic_Ward"></div>
                    <div class="row">
                      <div class="col-lg-2">
                        <fieldset class="form-group">
                          <button type="button" id="btnAdd" class="btn btn-inline btn-secondary btn-sm ladda-button" ><span class="glyphicon glyphicon-plus-sign"></span> Add more</button>
                        </fieldset>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!---End from here new ward insertion--> 
              <!--End Tab Panel 2--> 
              <!--Start Tab Panel 3-->
              <div role="tabpanel" class="tab-pane fade" id="tabs-2-tab-3">
                <div class="row">
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <label class="form-label">First Name</label>
                      <input type="text" class="form-control"  placeholder="First Name" name="txt_admin_fname" id="txt_admin_fname" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <label class="form-label">Last Name</label>
                      <input type="text" class="form-control"  placeholder="Last Name" name="txt_admin_lname" id="txt_admin_lname" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <label class="form-label">Contact Number</label>
                      <input type="text" class="form-control"  placeholder="Contact Number" name="txt_admin_contact" id="txt_admin_contact" onkeypress="return onlyNumbers(event)" maxlength="10">
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <label class="form-label">Email</label>
                      <input type="text" class="form-control"  placeholder="Email" name="txt_admin_email" id="txt_admin_email">
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <label class="form-label" for="show-password">Password</label>
                      <input id="show-password" name="show-password" type="password" class="form-control">
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset class="form-group ">
                      <label class="form-label" for="show-password">Hospital Attn Name</label>
                     <input type="text" class="form-control"  placeholder="Hospital Attn Name" name="txt_attn_name" id="txt_attn_name">
                    </fieldset>
                  </div>
                </div>
              </div>
              <!--End Tab Panel 3--> 
              <!--Start Tab Panel 4-->
              <div role="tabpanel" class="tab-pane fade" id="tabs-2-tab-4">
                <div class="row">
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="form-control" placeholder="First Name" name="txt_person_firstname[]" id="txt_person_firstname" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="form-control" placeholder="Last Name" name="txt_person_lastname[]" id="txt_person_lastname" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="form-control" placeholder="Designation" name="txt_person_designation[]" id="txt_person_designation" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="form-control" placeholder="Email" name="txt_person_email[]" id="txt_person_email">
                    </fieldset>
                  </div>
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="form-control" placeholder="Mobile" name="txt_person_mobile[]" id="txt_person_mobile" onkeypress="return onlyNumbers(event)" maxlength="10">
                    </fieldset>
                  </div>
                </div>
                <div id="Dynamic_Table" class="row"> </div>
                <div class="row">
                  <div class="col-lg-12">
                    <fieldset class="form-group">
                      <button type="button" id="btn_add_person" class="btn btn-inline btn-secondary btn-sm ladda-button" ><span class="glyphicon glyphicon-plus-sign"></span> Add more</button>
                    </fieldset>
                  </div>
                </div>
              </div>
            </div>
            <!--End Tab Panel 4--> 
          </section>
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
    </section>
  <section class="card card-blue-fill">
  <header class="card-header"> List Hospitals </header>
  <div class="right row col-sm-12" style="margin:10px"> <span class="label label-primary">On Rent</span>&nbsp;&nbsp; <span class="label label-warning">Pending</span>&nbsp;&nbsp; <span class="label label-success">Completed</span>&nbsp;&nbsp; <span class="label label-info">Total</span> </div>
  <div class="card-block">
    <div class="table-responsive">
      <div class="exp_buttons" style="float:right;">    
        <a class="btn" href="#" data-toggle="modal" onClick="doExport('#hospitallist', {type: 'excel',fileName:'Hospitals',ignoreColumn:[0,6,11,12,13]});">  XLS </a>
        <a class="btn" href="#" data-toggle="modal" onClick="doExport('#hospitallist',
                      {type: 'pdf',fileName:'Hospitals',ignoreColumn:[0,6,11,12,13],
                        jspdf: {orientation: 'l',
                          margins: {right: 10, left: 10, top: 40, bottom: 40},
                          autotable: {styles: {fillColor: 'inherit',
                                               textColor: 'inherit',
                                               fillStyle: 'DF',
                                               lineColor: 200,
                                               lineWidth: 0.1},
                                      tableWidth: 'auto'}}});">PDF </a>
          </div>   
          <br><br>
          <table id="hospitallist" class="table table-bordered table-condensed table-hover table-striped" cellspacing="0" width="100%">
            <thead>
              <tr>
                <th style="display:none;"></th>
                <th>Hospital Name</th>
                <th>Hospital Code</th>
                <th>Category</th>
                <th>Contact Name</th>
                <th>Contact Email</th>
                <th style="display:none;"></th>
                <th>Contact Phone</th>
                <th>Beds</th>
                <th>Order</th>
                <th>Status</th>
                <th>Action </th>
                <th style="display:none;"></th>
                <th style="display:none;"></th>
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
                <th style="display:none;"></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th style="display:none;"></th>
                <th style="display:none;"></th>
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
    </section>
  </div>
</div>
<?php $this->load->view('layout/admin_js.php'); ?>

<script type="text/javascript">
var json_ward_final=[];
var ward_items_id=[];
var ward_items_array=[];
var json_ward=[];

$("#submit").click(function()
{
  json_ward_final=[];
  ward_items_id=[];
  ward_items_array=[];
  json_ward=[];
  
  var mwi_3=[];
  var Mnow_3=[];
  var bedval_3=[];

  var nums_array=[];
  var validate_null=0;
  var is_Proper_Wardname=0;
  var is_Unique_BedName=true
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

  var  nums_length = $("input[name^='nums_name']").length;
  var nums_arr = $("input[name^='nums_name']");
  for(i=0;i<nums_length;i++)
  {
    
      nums_array.push(nums_arr.eq(i).val());   
   
  }

  var bedval_1 = $("input[name^='txt_textvalue']").length;
  var bedval_2 = $("input[name^='txt_textvalue']");
  for(i=0;i<bedval_1;i++)
  {
     bedval_3.push(bedval_2.eq(i).val()); 
  }

  //-----start----for main ward name duplicate-------------------------------------
  var main_ward_id1 = $("select[name^='main_ward_id']");
  $.each(main_ward_id1, function(i, main_ward_id1) 
  {
    main_ward_id1=$(main_ward_id1).val();
  });
  
  var ward_duplicate=[];
  for(var p=0;p<main_ward_id1.length;p++) 
  {
    var main_ward_duplicate_id1   = $(main_ward_id1[p]).val();
    if(!main_ward_duplicate_id1=="")
    {
      for(var q=p+1; q<main_ward_id1.length;q++) 
      {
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
  var ward_unique = ward_duplicate.filter(function(elem, index, self) 
  {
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
      obj_ward[i1].nums_name=nums_array[i1];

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
      ward_items_array.push(bedval_3[i3]);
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
          if (t_textbox[i].toUpperCase()===t_textbox[j].toUpperCase()) 
          {
            is_Unique_BedName=false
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

  var hospital_category   = $("#hospital_category_id").val();
  var hospital_name       = $("#txt_hospital_name").val();
  var sort_name=$("#sort_name").val();

  var hospital_address    = $("#txt_hospital_address").val();

  var remarks             = $("#txt_remarks").val();

  var admin_fname       =  $("#txt_admin_fname").val();
  var admin_lname       =  $("#txt_admin_lname").val();
  var admin_contact     =  $("#txt_admin_contact").val();
  var admin_email       =  $("#txt_admin_email").val();
  var admin_password    =  $("#show-password").val();
  var hospital_attn_name=  $("#txt_attn_name").val();
  // Adrress Different Value
  var street_name= $("#txt_hospital_street_name").val();
  var city_name= $("#txt_hospital_city_name").val();
  var state_name= $("#txt_hospital_region_code").val();
  var country_name= $("#txt_hospital_country_code").val();
  var postal_code= $("#txt_hospital_postal_code").val();
  var payment_terms=$("#payment_terms").val();
  var invoice_terms=$("#invoice_terms").val();

  //----Start----Check For admin Email Validation------------------------------

  var chk_admin_email_Valid=0;
  var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
  if (reg.test(admin_email) == false) 
  {
      chk_admin_email_Valid=1;
  }
  else
  {
    if ($.isNumeric(admin_email.slice(0, 1))) 
    {
      chk_admin_email_Valid=1;
    }
  }
  //----End----Check For admin Email Validation------------------------------

  //---Start of Contact Person Detail multi insertion array--------
  var fn_val = $("input[name^='txt_person_firstname']").length;
  var fn_array = $("input[name^='txt_person_firstname']");
  var p_firstname=[];

  for(i=0;i<fn_val;i++)
  {
     p_firstname.push(fn_array.eq(i).val()); 
  }

  var ln_val = $("input[name^='txt_person_lastname']").length;
  var ln_array = $("input[name^='txt_person_lastname']");
  var p_lastname=[];

  for(i=0;i<ln_val;i++)
  {
     p_lastname.push(ln_array.eq(i).val()); 
  }
  
  var desig_val = $("input[name^='txt_person_designation']").length;
  var desig_array = $("input[name^='txt_person_designation']");
  var designation_text=[];

  for(i=0;i<desig_val;i++)
  {
     designation_text.push(desig_array.eq(i).val()); 
  }

  var em_val = $("input[name^='txt_person_email']").length;
  var em_array = $("input[name^='txt_person_email']");
  var email_text=[];

  var chk_person_email_Valid=0;

  for(i=0;i<em_val;i++)
  {
    //----Start----Check For Person Email Validation------------------------------
    var regp = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
    if (regp.test(em_array.eq(i).val()) == false) 
    {
        chk_person_email_Valid=1;
    }
    else
    {
      if ($.isNumeric(em_array.eq(i).val().slice(0, 1))) 
      {
        chk_person_email_Valid=1;
      }
    }
    //----End----Check For Person Email Validation------------------------------
    email_text.push(em_array.eq(i).val()); 
  }

  var mob_val = $("input[name^='txt_person_mobile']").length;
  var mob_array = $("input[name^='txt_person_mobile']");
  var mobile_text=[];

  for(i=0;i<mob_val;i++)
  {
     mobile_text.push(mob_array.eq(i).val()); 
  }
  
  //------Start--Contact---Json Part------------------------
  var obj_contact = {};
  var json_contact=[];
  var json_contact_final=[];

  for(i=0;i<fn_val;i++)
  {
    obj_contact[i] = {};
    
    obj_contact[i].firstname=p_firstname[i];
    obj_contact[i].lastname=p_lastname[i];
    obj_contact[i].designation=designation_text[i];
    obj_contact[i].email=email_text[i];
    obj_contact[i].mobile=mobile_text[i];
    
    json_contact.push(obj_contact[i]);
  }
  json_contact_final=JSON.stringify(json_contact);
  //------End--Contact---Json Part------------------------

  //Start--check null Contact Person Detail  -------------
  var validate_contact_Person=0;
  for(i=0;i<fn_val;i++)
  {
    if(p_firstname[i]=="")
    {
      validate_contact_Person=1;            
    }
    else if(p_lastname[i]=="")
    {
      validate_contact_Person=1;            
    }
    else if(designation_text[i]=="")
    {
      validate_contact_Person=1;            
    }
    else if(email_text[i]=="")
    {
      validate_contact_Person=1;            
    }
    else if(mobile_text[i]=="")
    {
      validate_contact_Person=1;            
    }
  }
  //End--check null Contact Person Detail  -------------
  //---End of Contact Person Detail multi insertion array-----------------------------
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

    if(hospital_category=="")
    {
      swal({
      title: "Hospital Category ?",
      text: "Please select hospital category.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }
    else if(hospital_name=="")
    {
       swal({
       title: "Hospital Name ?",
       text: "Please enter hospital name.",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });
    }
    else if(sort_name=="")
    {
       swal({
       title: "Sort Name ?",
       text: "Please enter hospital sort name.",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });
    }
    else if(hospital_address=="")
    {
       swal({
       title: "Hospital Address ?",
       text: "Please enter hospital address.",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });
    }
    else if(validate_null==1)
    {
      swal({
      title: "Ward Details ?",
      text: "Please enter ward details.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }
    else if(is_Proper_WardID==1)
    {
      swal({
      title: "Ward ?",
      text: "Please select ward.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }
    else if(is_Unique_WardID==false)
    {
      swal({
      title: "Same Ward !!",
      text: "Please select different ward.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }
    else if(is_Proper_Wardname==1)
    {
      swal({
      title: "Ward Name ?",
      text: "Please select proper ward.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }
    else if(is_Unique_BedName==false)
    {
      swal({
      title: "Same Bed Name !!",
      text: "Please enter different bed name.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    }
    else if(json_ward_final=="")
    {
       swal({
       title: "Ward Details ?",
       text: "Please enter ward details properly.",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });
    }
    else if(admin_fname=="" || admin_lname=="")
    {
       swal({
       title: "Admin Name ?",
       text: "Please enter admin name.",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });
    }
    else if(admin_contact=="")
    {
       swal({
       title: "Admin Contact Number ?",
       text: "Please enter admin contact number.",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });
    }
    else if(admin_email=="")
    {
       swal({
       title: "Admin Email ?",
       text: "Please enter admin email.",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });
    }
    else if(chk_admin_email_Valid==1)
    {
      swal({
      title: "Admin Email ?",
      text: "Please enter valid admin email.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
      return true;
    }
    else if(admin_password=="")
    {
       swal({
       title: "Admin Password ?",
       text: "Please enter admin password.",
       type: "error",
       confirmButtonClass: "btn-danger",
       confirmButtonText: "Ok"
       });
    }
    else if(validate_contact_Person==1)
    {
      swal({
      title: "Check Contact Person Detail !!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
      return true;
    }
    else if(chk_person_email_Valid==1)
    {
      swal({
      title: "Invalid Person Email !!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
      return true;
    }
    else
    {
      $.ajax(
      {
          type: "POST",
          url: "<?php echo base_url();?>Hospital_cntrl/Insert_Hospital_Cntrl", 
          data: {hospital_category: hospital_category,hospital_name: hospital_name,sort_name:sort_name,hospital_address: hospital_address,remarks:remarks, status:status,json_ward_final:json_ward_final,json_contact_final:json_contact_final,ward_items_array:ward_items_array,ward_items_id:ward_items_id,nums_name:nums_array,admin_fname:admin_fname,admin_lname:admin_lname,admin_contact:admin_contact,admin_email:admin_email,admin_password:admin_password,street_name:street_name,city_name:city_name,state_name:state_name,country_name:country_name,postal_code:postal_code,payment_terms:payment_terms,invoice_terms:invoice_terms,hospital_attn_name:hospital_attn_name},
          
          success:function(data)
          {

            if(data==1)
            {
              swal({
                 title: "Email Already Exist...",
                 text: "",
                 type: "error",
                 confirmButtonClass: "btn-danger",
                 confirmButtonText: "Ok"
              });
            }
            else if(data==2)
            {
              swal(
              {
                title: "Hospital Name Already Exist...",
                text: "You clicked the button!",
                type: "error",
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Ok"
              });
            }
            else if(data==3)
            {
              swal(
              {
                title: "Hospital Code Already Exist...",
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
//----End Insert Category Master----
</script> 
<script type="text/javascript">
var rowNum = 1;
$(document).ready(function()
{  
  $("#btn_add_person").bind("click", function () 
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
  return  '<div class="row" style="margin:0px">'+
            '<div class="col-lg-2">'+
              '<fieldset class="form-group">'+
                '<input type="text" class="form-control" placeholder="First Name" name="txt_person_firstname[]" id="txt_person_firstname_'+rowNum+'" onkeypress="return onlyAlphaNumeric(event)">'+
              '</fieldset>'+
            '</div>'+
            '<div class="col-lg-2">'+
              '<fieldset class="form-group">'+
                '<input type="text" class="form-control" placeholder="Last Name" name="txt_person_lastname[]" id="txt_person_lastname_'+rowNum+'" onkeypress="return onlyAlphaNumeric(event)">'+
              '</fieldset>'+
            '</div>'+
            '<div class="col-lg-2">'+
              '<fieldset class="form-group">'+
                '<input type="text" class="form-control" placeholder="Designation" name="txt_person_designation[]" id="txt_person_designation_'+rowNum+'"  onkeypress="return onlyAlphaNumeric(event)">'+
              '</fieldset>'+
            '</div>'+
            '<div class="col-lg-2">'+
              '<fieldset class="form-group">'+
                '<input type="text" class="form-control" placeholder="Email" name="txt_person_email[]" id="txt_person_email_'+rowNum+'" >'+
              '</fieldset>'+
            '</div>'+
            '<div class="col-lg-2">'+
              '<fieldset class="form-group">'+
                '<input type="text" class="form-control" placeholder="Mobile" name="txt_person_mobile[]" id="txt_person_mobile_'+rowNum+'" onkeypress="return onlyNumbers(event)" maxlength="10">'+
              '</fieldset>'+
            '</div>'+
            '<fieldset class="form-group">'+
            '<a href="#" id="btnAdd" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-toggle="modal"><span class="glyphicon glyphicon-minus-sign"></span> Remove</a>' +
            '</fieldset>'+
          '</div>'
}
</script> 
<script type="text/javascript">
$("#gen_pass").click(function()
{
  var chars = "abcdefghijklmnopqrstuvwxyz!@#$%^&*()-+<>ABCDEFGHIJKLMNOP1234567890";
  var pass = "";

  for (var x = 0; x < 8; x++) 
  {
      var i = Math.floor(Math.random() * chars.length);
      pass += chars.charAt(i);
  }
  $("#show-password").val(pass) ;
});
</script> 
<script type="text/javascript">
$( document ).on( "click", ".status_update", function(e) {
 
    var id=$("#delete_id_"+$(this).attr('data-id')).val(); 
    var status_field =  $("#status_"+$(this).attr('data-id')).val(); 

    if(status_field==1)
    {
      swal(
      {
        title: "Are you sure to inactive status!!",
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
                  url: "<?php echo base_url();?>Hospital_cntrl/Status_Update_Hospital_Tbl_Cntrl", 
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
                      url: "<?php echo base_url();?>Hospital_cntrl/Status_Update_Hospital_Tbl_Cntrl", 
                      data: {id:id, status_field:status_field},
              success:function(data)
              {
                swal({
                      title: "Active!",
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

$( document ).on( "click", ".delete", function(e) {
   
var hospital_id=$(this).attr('data-id');

<?php foreach ($order_hospital_data as $order_hospital_row){ ?>
var order_hospital_id = "<?php echo $order_hospital_row['hospital_id']; ?>";

if(hospital_id==order_hospital_id)
{
  swal(
  {
    title: "Hospital already allocated in Order !!",
    text: "You can not delete this Hospital.",
    type: "error",
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Ok"
  });  
  return true;
}
<?php } ?>

<?php foreach ($ward_user_data as $ward_user_row){ ?>
var ward_user_hospital_id = "<?php echo $ward_user_row['hospital_id']; ?>";

if(hospital_id==ward_user_hospital_id)
{
  swal(
  {
    title: "Hospital already allocated in WardUser!!",
    text: "You can not delete this Hospital.",
    type: "error",
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Ok"
  });  
  return true;
}
<?php } ?>
    //end ward user 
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
                  url: "<?php echo base_url(); ?>Hospital_cntrl/Delete_Hospital_Tbl_Cntrl",
                  type: "POST",
                  data: {"id":hospital_id},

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

</script>
<script type="text/javascript">
  google.maps.event.addDomListener(window, 'load', function () 
  {
    var places = new google.maps.places.Autocomplete(document.getElementById('txt_hospital_address'));
    google.maps.event.addListener(places, 'place_changed', function () 
    {
       var place = places.getPlace();
       
       var address = place.formatted_address;
       var latitude = place.geometry.location.lat();
       var longitude = place.geometry.location.lng();
       $("#txt_hospital_street_name").val(place.address_components[0].long_name +' '+place.address_components[1].long_name);
       $("#txt_hospital_city_name").val(place.address_components[2].long_name);
       $("#txt_hospital_region_code").val(place.address_components[4].long_name);
       $("#txt_hospital_country_code").val(place.address_components[5].long_name);
       $("#txt_hospital_postal_code").val(place.address_components[6].long_name);


    });
});
</script> 
<script type="text/javascript">
var Rows_No = 0;

$("#btnAdd").bind("click", function () 
{
  Rows_No++;

  var div = $("<div />");
  div.html(Get_Dynamic_Method(""));
  $("#Dynamic_Ward").append(div);
  $(".select2").each(function() 
          {
             $(this).select2({
              width: "80%",
              
            });
       }); 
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

var my_row_id=0;
$(document).ready(function() {
  //function to initialize select2
  function initializeSelect2(selectElementObj) {
    selectElementObj.select2({
      width: "80%",
      
    });
  }


 //onload: call the above function 
  $(".select2").each(function() {
    initializeSelect2($(this));
  });

 });

function Get_Dynamic_Method(value) 
{
  my_row_id++;
  return  '<div class="row alert alert-info alert-border-left" id="discount_row_'+Rows_No+'">'+
            '<div class="col-lg-6">'+
              '<select id="main_ward_id_'+my_row_id+'" name="main_ward_id[]" class="select2 form-control" required="true" data-id="'+my_row_id+'" onchange="ward_generation('+my_row_id+')"><?php foreach ($Ward_Array as $WA) { ?><option value="<?php echo $WA['id']; ?>"><?php echo $WA['hospital_ward_name']; ?></option><?php } ?></select>'+
            '</div>'+
            '<div class="col-lg-2" id="discount_value_'+my_row_id+'">'+
              '<input type="text" id="txt_main_no_of_ward_'+my_row_id+'" name="txt_main_no_of_ward[]" class="form-control " placeholder="No. of Beds" required="true" data-id="'+my_row_id+'" onblur="ward_generation('+my_row_id+')" onkeypress="return onlyNumbers(event)" maxlength="2">'+
            '</div>'+
            '<div class="col-lg-2">'+
              '<input type="text" id="nums_name_'+my_row_id+'" name="nums_name[]" class="form-control " placeholder="Name of Nums" required="true" data-id="'+my_row_id+'" autocomplete="nope">'+
            '</div>'+ 
            '<div class="col-lg-12"><div id="Ward_Dyn_Tbl'+my_row_id+'" class="row bedbox" ></div></div>'+    
            '<button type="button" id="minus_'+Rows_No+'" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="'+Rows_No+'"><span class="glyphicon glyphicon-minus-sign"></span> Remove</button>' +
           '</div>'+
         '</div>'
}

function ward_generation(row_id) 
{
  var wardval = $("#txt_main_no_of_ward_"+row_id).val();
  var ward_name=$.trim($('select#main_ward_id_'+row_id+' option:selected').html());

  $("#Ward_Dyn_Tbl"+row_id).empty();
 var html = '<div class="col-lg-12"><strong>Bed Name & Number</strong></div>';
  if(wardval>0)
  {
   
   
    var j=1;
    for(var i=0;i<wardval;i++)
    {
      html +='<div class="col-lg-2"><input type="text" class="form-control" name="txt_textvalue[]" id="txt_dyna_'+ward_name+j+'" value="'+ward_name+j+'"></div>';
     j++;
    }
    $("#Ward_Dyn_Tbl"+row_id).empty().append(html);
  }
}
    
var oTable;
$(document).ready(function () {
  oTable =   $('#hospitallist').dataTable({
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
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_hospital_index'; ?>',
    'fnServerData': function (sSource, aoData, fnCallback) 
    {
                
      $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
    },
            
    "aoColumns": [
      {"mRender": '',"sClass":'hide',"bSearchable": false}, 
      {"mRender":hospital_name},
      {"mRender":''},
      {"mRender":''},
      {"mRender":''},
      {"mRender":''},
      {"mRender": '',"sClass":'hide',"bSearchable": false}, 
      {"mRender":''}, 
      {"mRender":''},
      {"mRender":hospital_order},
      {"mRender":hospital_status},
      {"mRender":hospital_action,"bSearchable": false},
    ],
  })
  .dtFilter([
    {column_number: 1, filter_default_label: "Hospital Name", filter_type: "text", data: []},
    {column_number: 2, filter_default_label: "Category", filter_type: "text", data: []},
    {column_number: 3, filter_default_label: "Category", filter_type: "text", data: []},
    {column_number: 4, filter_default_label: "Contact Name", filter_type: "text", data: []},
    {column_number: 5, filter_default_label: "Contact Email", filter_type: "text", data: []},
    {column_number: 7, filter_default_label: "Contact Phone", filter_type: "text", data: []},
    {column_number: 8, filter_default_label: "Beds", filter_type: "text", data: []},
    {column_number: 10, filter_default_label: "All",filter_type: "select", data: ['Active','Inactive'],filter_reset_button_text: false, style_class: 'select2',filter_match_mode:'exact'}
    ], "header");
});      
</script> 
