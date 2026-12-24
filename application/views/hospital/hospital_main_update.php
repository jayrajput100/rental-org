<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-6">
          <h4>Edit Hospital</h4>
          <span class="label label-primary"><?php print_r($Hospital_Main[0]['hospital_name']) ?></span> </div>
        <div class="tbl-cell col-lg-6">
          <div class="right">
            <form method="post" action ="<?php echo base_url();?>hospital/view" style="display: inline-block;" >
              <input type="hidden" name="id" value="<?php echo $Hospital_Main[0]['id']; ?>" />
              <input type="hidden" name="all_menu_id" id="all_menu_id" value="11">
              <input type="hidden" name="all_parent_id" id="all_parent_id" value="10">
              <button type="submit" class="header-button btn btn-inline btn-secondary" data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-eye-open"></span> View Hospital</button>
            </form>
            <a href="<?php echo base_url()."hospital/index"; ?>" class="btn btn-primary right"><i class="glyphicon glyphicon-list"></i> List All Hospitals</a> </div>
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
    <section class="card card-blue-fill ">
      <header class="card-header" role="tab" id="headingOne">Hospital Details</header>
      <input type="hidden" name="contact_id" id="contact_id" value="<?php print_r($Hospital_Main[0]['contact_id']) ?>" />
      <div id="" class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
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
            <!--.tabs-section-nav-->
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
                        <?php foreach($Hospital_Category_Array as $HCA)
                              {  
                                $selected=($Hospital_Main[0]['hospital_category_id'] == $HCA['id'])?"selected" : " ";
                                echo '<option value="'.$HCA['id'].'" '.$selected.'>'.$HCA['hospital_category_name'].'</option>';
                              }
                        ?>
                      </select>
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <input type="hidden" name="my_id"  id="my_id" value="<?php print_r($Hospital_Main[0]['id']) ?>">
                      <label class="form-label">Hospital Name</label>
                      <input type="text" class="myvalidation form-control" placeholder="Hospital Name" name="txt_hospital_name"  id="txt_hospital_name" required="true" value="<?php print_r($Hospital_Main[0]['hospital_name']) ?>" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                   <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <label class="form-label">Hospital Sort Name</label>
                      <input type="text" class="form-control" placeholder="Hospital Sort Name" name="sort_name"  id="sort_name" value="<?php print_r($Hospital_Main[0]['sort_name']) ?>" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                </div>
                 <div class="col-lg-12">
                  <div class="col-lg-6">
                    <fieldset class="form-group required">
                      <label class="form-label">Payment Terms</label>
                      <input type="text" class="myvalidation form-control" placeholder="Hospital Name" name="payment_terms"  id="payment_terms" required="true" value="<?php print_r($Hospital_Main[0]['payment_terms']) ?>" maxlength="7">
                    </fieldset>
                  </div>
                  <div class="col-lg-6">
                    <fieldset class="form-group required">
                      <label class="form-label">Invoice Terms</label>
                      <select id="invoice_terms" name="invoice_terms" class="select2 form-control" required="true">
                        <option value="H" <?php if($Hospital_Main[0]['invoice_terms']=="H"){ echo "Selected"; } else { echo ""; } ?>>Hospital Wise </option>
                        <option <?php if($Hospital_Main[0]['invoice_terms']=="W"){ echo "Selected"; } else { echo ""; } ?> value="W" >Ward Wise </option>
                      </select>
                    </fieldset>
                  </div>
                </div>
                  <div class="col-lg-12">
                    <fieldset class="form-group required">
                       <label class="form-label">Address</label>
                       <input type="text" class="form-control" placeholder="Address" name="txt_hospital_address"  id="txt_hospital_address" required="true" value="<?php print_r($Hospital_Main[0]['address']) ?>" autocomplete="nope">
                       <input type="hidden" class="form-control"  name="txt_hospital_street_name"  id="txt_hospital_street_name"  value="">
                       <input type="hidden" class="form-control"  name="txt_hospital_city_name"  id="txt_hospital_city_name" value="">
                       <input type="hidden" class="form-control"  name="txt_hospital_region_code"  id="txt_hospital_region_code"  value="">
                       <input type="hidden" class="form-control"  name="txt_hospital_country_code"  id="txt_hospital_country_code" value="">
                       <input type="hidden" class="form-control"  name="txt_hospital_postal_code"  id="txt_hospital_postal_code" value="">
                    </fieldset>
                  </div>
                  <div class="col-sm-12">
                    <div class="form-group">
                      <textarea rows="4" class="form-control" placeholder="Remarks" name="txt_remarks" id="txt_remarks"><?php echo $Hospital_Main[0]['remarks']?></textarea>
                    </div>
                  </div>
                </div>
              </div>
              <!--End Tab Panel 1--> 
              
<!--Start Tab Panel 2-->
<div role="tabpanel" class="tab-pane fade" id="tabs-2-tab-2">
  <div class="row">
    <div class="card-block">
    <?php 
    $ward_data = json_decode($Hospital_Main[0]['ward_json']);
    $hide_val=0;
    
    foreach ($ward_data as $key => $Get_Ward_Data) 
    { 
      $hide_val++;
    ?>
    <div class="row alert alert-info alert-border-left" id="discount_row_<?php echo $key; ?>">
      <?php $main_remove_disabled=''; ?>
      <div class="col-lg-6" >
        <select id="main_ward_id_<?php echo $key; ?>" name="main_ward_id[]" class="select2 form-control" required="true" disabled>
        <?php 
        foreach($Ward_Array as $WA)
        {  
          if($Get_Ward_Data->ward_id == $WA['id'])
          {
            echo '<option value="'.$WA['id'].'">'.$WA['hospital_ward_name'].'</option>';  
          }
        }
        ?>
        </select>
      </div>
      <div class="col-lg-3">
        <input type="text" id="nums_name_<?php echo $key; ?>" name="nums_name[]" class="form-control"  placeholder="Name Of Nums" required="true"  value="<?php echo $Get_Ward_Data->nums_name; ?>" autocomplete="nope">
        <input type="hidden" id="txt_main_no_of_ward_<?php echo $key; ?>" name="txt_main_no_of_ward[]" value="<?php echo $Get_Ward_Data->no_of_beds; ?>">
      </div>
      <div class="col-lg-12">
        <div id="Ward_Dyn_Tbl<?php echo $key; ?>" class="bedbox">
          <?php
          $last_id;
          $i=0;
          foreach($Ward_Items_Array as $k=>$WI)
          {  
            if($Get_Ward_Data->ward_id == $WI['ward_id'])
            {
              $last_id=  ++$i;
          ?>
          <div class="col-lg-3" id="bed_remove_<?php echo $key; ?><?php echo $i; ?>">
            <div class="input-group">
              <?php 
              foreach($Check_Bed_Use_Status as $CPI)
              { 
                if($CPI['bed_id']==$WI['id'])
                {
                   //$readonly = 'readonly';
                   $btn_disabled='disabled';
                   $main_remove_disabled='disabled';
                  break;
                }
                else
                {
                  //$readonly ='';
                   $btn_disabled='';
                }
              }
              ?>
              <input type="text" id="<?php echo $WI['id']; ?>" name="txt_textvalue[]" value="<?php echo $WI['bed_name']; ?>" class="form-control " style="display: inline-block;" <?php //echo $readonly; ?>>
              <input type="text" id="<?php echo $WI['id']; ?><?php echo $key; ?>" name="txt_textvalutid[]" value="<?php echo $WI['id']; ?>" class="form-control " style="display: none;" visible="false">
              <div class="input-group-btn">
                <button type="button" class="btn btn-inline btn-danger" id="minus_bed_<?php echo $i; ?>" style="margin-top:10px" onclick="new_bed_remove(<?php echo $key; ?>,<?php echo $i; ?>)" <?php echo $btn_disabled; ?>><i class="fa fa-minus-square"></i></button>
              </div>
            </div>
          </div>
          <?php 
            }
          }
          ?>
        </div>
        <?php 
        $my_ward_name;
        foreach($Ward_Array as $WA)
        {  
          if($Get_Ward_Data->ward_id == $WA['id'])
          {
            $my_ward_name=$WA['hospital_ward_name'];
          }
        }
        ?>
      
      <div id="Dynamic_Bed_Main_<?php echo $key; ?>" class="bedbox"></div>

    </div>
    <div class="col-md-12" id="div_Add_Bed_<?php echo $key; ?>"><button type="button" id="btn_Add_Bed_<?php echo $key; ?>" onclick="new_bed_add(<?php echo @$last_id; ?>,<?php echo @$key; ?>,'<?php echo @$my_ward_name; ?>')" class="btn btn-inline btn-secondary btn-sm ladda-button" style="margin-top:10px"><span class="glyphicon glyphicon-plus-sign"></span> Add more bed</button></div>

      <button type="button" id="minus_<?php echo $key; ?>" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="1" <?php echo $main_remove_disabled; ?>><span class="glyphicon glyphicon-minus-sign"></span> Remove ward</button>  

    
    </div>
    <?php } ?>
        <!-----Start-----Add More Ward---------------->
        <input type="hidden" id="hide_key" name="hide_key" value="<?php echo $hide_val; ?>" >
        <div id="Dynamic_Ward" ></div>
        <div class="row">
          <div class="col-lg-2">
            <fieldset class="form-group">
              <button type="button" id="btnAdd" class="btn btn-inline btn-secondary btn-sm ladda-button" ><span class="glyphicon glyphicon-plus-sign"></span> Add more</button>
            </fieldset>
          </div>
        </div>
        <!-----End-----Add More Ward---------------->
      </div>
    </div>
  </div>
              <!--End Tab Panel 2--> 
              
              <!--Start Tab Panel 3-->
              <div role="tabpanel" class="tab-pane fade" id="tabs-2-tab-3">
                <div class="row">
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <input type="hidden" name="hospital_admin_id"  id="hospital_admin_id" value="<?php print_r($Hospital_Admin[0]['id']) ?>">
                      <label class="form-label">First Name</label>
                      <input type="text" class="myvalidation form-control"  placeholder="Admin Email" name="txt_admin_fname" id="txt_admin_fname" value="<?php print_r($Hospital_Admin[0]['hospital_admin_fname']) ?>" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <input type="hidden" name="hospital_admin_id"  id="hospital_admin_id" value="<?php print_r($Hospital_Admin[0]['id']) ?>">
                      <label class="form-label">Last Name</label>
                      <input type="text" class="myvalidation form-control"  placeholder="Admin Email" name="txt_admin_lname" id="txt_admin_lname" value="<?php print_r($Hospital_Admin[0]['hospital_admin_lname']) ?>" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <label class="form-label">Contact Number</label>
                      <input type="text" class="myvalidation_no form-control"  placeholder="Admin Contact Number" name="txt_admin_contact" id="txt_admin_contact" value="<?php print_r($Hospital_Admin[0]['hospital_admin_contact']) ?>" onkeypress="return onlyNumbers(event)" maxlength="10">
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset class="form-group required">
                      <label class="form-label">Email</label>
                      <input type="text" class="form-control"  placeholder="Admin Email" name="txt_admin_email" id="txt_admin_email" value="<?php print_r($Hospital_Admin[0]['hospital_admin_email']) ?>">
                    </fieldset>
                  </div>
                  <?php 
                @$password12 = $this->encrypt->decode($Hospital_Admin[0]['hospital_admin_password']);
                //echo $password12;
              ?>
                  <div class="col-lg-4">
                  <fieldset class="form-group required">
                    <label class="form-label" for="">Password</label>
                    <input id="hide-show-password" name="hide-show-password" type="password" class="form-control" value="<?php print_r($password12) ?>" >
                     </fieldset>
                  </div>
                   <div class="col-lg-4">
                    <fieldset class="form-group ">
                      <label class="form-label" for="show-password">Hospital Attn Name</label>
                     <input type="text" class="form-control"  placeholder="Hospital Attn Name" name="txt_attn_name" id="txt_attn_name" value="<?php print_r($Hospital_Admin[0]['hospital_attn_name']) ?>">
                    </fieldset>
                  </div>
                  </form>
                </div>
              </div>
              <!--End Tab Panel 3--> 
              
              <!--Start Tab Panel 4-->
              <div role="tabpanel" class="tab-pane fade" id="tabs-2-tab-4">
                <?php  
            $Contact_data = json_decode($Hospital_Main[0]['contact_json']); 
            foreach ($Contact_data as $key => $Get_Contct) 
            { 
               if($key==0)
               {
            ?>
                <div class="row">
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="myvalidation form-control" placeholder="First Name" name="txt_person_firstname[]" id="txt_person_firstname" value="<?php echo $Get_Contct->firstname; ?>" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="myvalidation form-control" placeholder="Last Name" name="txt_person_lastname[]" id="txt_person_lastname" value="<?php echo $Get_Contct->lastname; ?>" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-2" >
                    <fieldset class="form-group">
                      <input type="text" class="myvalidation form-control" placeholder="Designation" name="txt_person_designation[]" id="txt_person_designation" value="<?php echo $Get_Contct->designation; ?>" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="form-control" placeholder="Email" name="txt_person_email[]" id="txt_person_email" value="<?php echo $Get_Contct->email; ?>" >
                    </fieldset>
                  </div>
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="myvalidation_no form-control" placeholder="Mobile" name="txt_person_mobile[]" id="txt_person_mobile" value="<?php echo $Get_Contct->mobile; ?>" onkeypress="return onlyNumbers(event)" maxlength="10">
                    </fieldset>
                  </div>
                </div>
                <?php }
            else
            { ?>
                <div class="row" >
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="myvalidation form-control" placeholder="First Name" name="txt_person_firstname[]" id="txt_person_firstname" value="<?php echo $Get_Contct->firstname; ?>" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="myvalidation form-control" placeholder="Last Name" name="txt_person_lastname[]" id="txt_person_lastname" value="<?php echo $Get_Contct->lastname; ?>" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="myvalidation form-control" placeholder="Designation" name="txt_person_designation[]" id="txt_person_designation" value="<?php echo $Get_Contct->designation; ?>" onkeypress="return onlyAlphaNumeric(event)">
                    </fieldset>
                  </div>
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="form-control" placeholder="Email" name="txt_person_email[]" id="txt_person_email" value="<?php echo $Get_Contct->email; ?>" >
                    </fieldset>
                  </div>
                  <div class="col-lg-2">
                    <fieldset class="form-group">
                      <input type="text" class="myvalidation_no form-control" placeholder="Mobile" name="txt_person_mobile[]" id="txt_person_mobile" value="<?php echo @$Get_Contct->mobile; ?>" onkeypress="return onlyNumbers(event)" maxlength="10">
                    </fieldset>
                  </div>
                  <fieldset class="form-group">
                    <a href="#" id="btnAdd" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-toggle="modal"><span class="glyphicon glyphicon-minus-sign"></span> Remove ward</a>
                  </fieldset>
                </div>
                <?php }
          } ?>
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
            <?php if($Hospital_Main[0]['status']==1){ ?>
            <input type="checkbox" name="status"  class="input" id="check-toggle-2" checked>
            <label for="check-toggle-2"></label>
            <?php } else { ?>
            <input type="checkbox" name="status" class="input" id="check-toggle-2" >
            <label for="check-toggle-2"></label>
            <?php } ?>
          </div>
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
//----Start Insert Category Master----
$("#submit").click(function()
{ 
  var is_Unique_BedName=true
  var json_ward=[];
  var json_ward_final=[];

  var ward_item_array=[];
  var ward_items_id=[];
  var bed_id_array=[];

  var mwi_3=[];
  var Mnow_3=[];
  var bedval_3=[];
  var nums_array=[];

  var obj_ward = {};
  var is_null_bed=0;

  var mwi_1 = $("select[name^='main_ward_id']").length;
  var mwi_2 = $("select[name^='main_ward_id']");
  
  for(i=0;i<mwi_1;i++)
  {
    mwi_3.push(mwi_2.eq(i).val()); 
  }

  //---Start----Check Ward Array Has Duplicate Value------------
  var ward_counts = [];
  var chk_duplicate_ward_ary=0;

  for(var i = 0; i <= mwi_3.length; i++) 
  {
    if(ward_counts[mwi_3[i]] === undefined) 
    {
      ward_counts[mwi_3[i]] = 1;
    } 
    else 
    {
      chk_duplicate_ward_ary=1;
    }
  }
  //---End----Check Ward Array Has Duplicate Value------------

  var Mnow_1 = $("input[name^='txt_main_no_of_ward']").length;
  var Mnow_2 = $("input[name^='txt_main_no_of_ward']");
  for(i=0;i<Mnow_1;i++)
  {
    if(Mnow_2.eq(i).val()>0)
    {
      Mnow_3.push(Mnow_2.eq(i).val());   
    }
    else
    {
      is_null_bed=1;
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

  var bedval_id_1 = $("input[name^='txt_textvalutid']").length;
  var bedval_id_2 = $("input[name^='txt_textvalutid']");
  var bedval_id_3=[];
  for(i=0;i<bedval_id_1;i++)
  {
    bedval_id_3.push(bedval_id_2.eq(i).val()); 
  }

  
  
  var chk_duplicate_bed_ary=0;
    
  //---Start---Value Insertion Ward--------------------------------------------------
  if(chk_duplicate_ward_ary=="0" && chk_duplicate_bed_ary=="0")
  {
    if(mwi_1!="" && mwi_1>0 && Mnow_1!="" && Mnow_1>0 && nums_length!="" && nums_length>0)
    {
      for(i1=0;i1<mwi_1;i1++)
      {
        obj_ward[i1] = {};
        obj_ward[i1].ward_id=mwi_3[i1];
        obj_ward[i1].no_of_beds=Mnow_3[i1];
        obj_ward[i1].nums_name=nums_array[i1];
        json_ward.push(obj_ward[i1]);
      }
      json_ward_final=JSON.stringify(json_ward);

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

      for(i3=0;i3<ward_items_id.length;i3++)
      {
        bed_id_array.push(bedval_id_3[i3]);
      }

      var bedlist_id_db=[];
      var bedlist_name_db=[];

      //---Start---Remove Duplicate Bed from already inserted Array---------------------
      var chk_bed_duplicate=0;
      var bed_name=[];
      
      var jsonStringify = '<?= json_encode($Ward_Items_Array)?>';
      var Wrd_Ary =  JSON.parse(jsonStringify);

      for(var i4 = 0; i4 < Wrd_Ary.length; i4++)
      {
        bed_name.push(Wrd_Ary[i4]['bed_name']);

        bedlist_id_db.push(Wrd_Ary[i4]['id']);
        bedlist_name_db.push(Wrd_Ary[i4]['bed_name']);
      }
      
      //---Start-----Check For Deleted Record at Update Time--------------------------------
      var deleted_bed_list=[];
      var deleted_bed_id_list=[];

      deleted_bed_list = bedlist_name_db.filter(x => !ward_item_array.includes(x));

      for(x1=0;x1<bedlist_name_db.length;x1++)
      {
        for(x2=0;x2<deleted_bed_list.length;x2++)
        {
          if(deleted_bed_list[x2]==bedlist_name_db[x1])
          {
            var index = bedlist_name_db.lastIndexOf(bedlist_name_db[x1]);
            deleted_bed_id_list.push(bedlist_id_db[x1]);
          }
        }
      }
      //---End-----Check For Deleted Record at Update Time-------------------
      
      //---Start-----Check For Update Record --------------------------------
      var updated_bed_list=[];
      var updated_bed_id_list=[];

      for(p1=0;p1<deleted_bed_id_list.length;p1++)
      {
       for(p2=0;p2<bed_id_array.length;p2++)
       {
          if(bed_id_array[p2]==deleted_bed_id_list[p1])
          {
            var index = bed_id_array.lastIndexOf(bed_id_array[p2]);

            if(index!=-1)
            {
              updated_bed_list.push(ward_item_array[index]);
              updated_bed_id_list.push(bed_id_array[index]);

              ward_item_array.splice(index, 1);
              ward_items_id.splice(index, 1);  
              bed_id_array.splice(index, 1);  
            }
          }
        } 
      }

      for(p1=0;p1<deleted_bed_id_list.length;p1++)
      {
        for(p2=0;p2<updated_bed_id_list.length;p2++)
        {
          if(deleted_bed_id_list[p1]==updated_bed_id_list[p2])
          {
            var index = deleted_bed_id_list.lastIndexOf(deleted_bed_id_list[p1]);

            if(index!=-1)
            {
              deleted_bed_id_list.splice(index, 1);
              deleted_bed_list.splice(index, 1);  
            }
          }
        }
      }
      //---End-----Check For Update Record --------------------------------

      //---Start-----Check For Add Record --------------------------------
      for(i6=0;i6<bed_name.length;i6++)
      {
        for(i5=0;i5<ward_item_array.length;i5++)
        {
          if(ward_item_array[i5]==bed_name[i6])
          {
            var index = ward_item_array.lastIndexOf(ward_item_array[i5]);

            if(index!=-1)
            {
              ward_item_array.splice(index, 1);
              ward_items_id.splice(index, 1);  
              bed_id_array.splice(index, 1);  

              chk_bed_duplicate=1;
            }
          }
        }
      }
     
      //---End-----Remove Duplicate Bed from already inserted Array---------------------
    }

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

  }
  //---End-----Value Insertion Ward-----------------------------------------------------
  
  var id=$("#my_id").val();
  var hosp_admin_id=$("#hospital_admin_id").val();
  
  var hospital_category   = $("#hospital_category_id").val();
  var hospital_name       = $("#txt_hospital_name").val();
  var sort_name           = $("#sort_name").val();
  var hospital_address    = $("#txt_hospital_address").val();
  var remarks             = $("#txt_remarks").val();
  var admin_fname         = $("#txt_admin_fname").val();
  var admin_lname         = $("#txt_admin_lname").val();
  var admin_contact       = $("#txt_admin_contact").val();
  var admin_email         = $("#txt_admin_email").val();
  var admin_password      = $("#hide-show-password").val();
  var hospital_attn_name  = $("#txt_attn_name").val();
  var contact_id          = $("#contact_id").val();
  var street_name         = $("#txt_hospital_street_name").val();
  var city_name           = $("#txt_hospital_city_name").val();
  var state_name          = $("#txt_hospital_region_code").val();
  var country_name        = $("#txt_hospital_country_code").val();
  var postal_code         = $("#txt_hospital_postal_code").val();
  var payment_terms       = $("#payment_terms").val();
  var invoice_terms       = $("#invoice_terms").val();
 
  //----Start----Check For Email Validation------------------------------
  var chk_email_Valid=0;
  var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
  if (reg.test(admin_email) == false) 
  {
      chk_email_Valid=1;
  }
  else
  {
    if ($.isNumeric(admin_email.slice(0, 1))) 
    {
      chk_email_Valid=1;
    }
  }
  //---Start of Contact Person Detail multi insertion array-----------------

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
  var validate_contact_person=0;
  for(i=0;i<fn_val;i++)
  {
    if(p_firstname[i]=="")
    {
      validate_contact_person=1;            
    }
    else if(p_lastname[i]=="")
    {
      validate_contact_person=1;            
    }
    else if(designation_text[i]=="")
    {
      validate_contact_person=1;            
    }
    else if(email_text[i]=="")
    {
      validate_contact_person=1;            
    }
    else if(mobile_text[i]=="")
    {
      validate_contact_person=1;            
    }
  }
  //End--check null Contact Person Detail  -------------

  //---End of Contact Person Detail multi insertion array-----------------------------
  inputs = $('.input');
  var status=0;
  inputs.each(function() 
  {
    if( $( this ).attr( 'type' ) === 'checkbox' ) 
    {
      status = $(this).is( ':checked' ) ? 1: 0;
    }
    else
    {
      status = $(this).val();
    }
  });
  
 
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
     title: "Enter Hospital Address !!",
     text: "",
     type: "error",
     confirmButtonClass: "btn-danger",
     confirmButtonText: "Ok"
     });
     return true;
  }
  else if(chk_duplicate_ward_ary==1)
  {
    swal({
      title: "Same Ward !!",
      text: "Please select different ward.",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
      });
    return true;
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
    return true;
  }
  else if(is_null_bed==1)
  {
    swal({
    title: "Null Bed Found !!",
    text: "",
    type: "error",
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Ok"
    });
    return true;
  }
  else if((ward_items_id=="" && chk_bed_duplicate==0)|| (ward_item_array=="" && chk_bed_duplicate==0))
  {
    swal(
    {
      title: "Invalid Bed Detail Found !!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
     return true;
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
  else if(chk_email_Valid==1)
  {
    swal({
    title: "Invalid Admin Email !!",
    text: "",
    type: "error",
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Ok"
    });
    return true;
  }
  else if(admin_password=="")
  {
    swal(
    {
      title: "Enter Password !!",
      text: "",
      type: "error",
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Ok"
    });
    return true;
  }
  else if(validate_contact_person==1)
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
      url: "<?php echo base_url();?>Hospital_cntrl/Update_Hospital_Tbl_Cntrl_ER", 
      data: 
      {
        id:id,
        hosp_admin_id:hosp_admin_id,
        hospital_category: hospital_category,
        hospital_name: hospital_name,
        sort_name:sort_name,
        hospital_address: hospital_address,
        remarks:remarks, 
        status:status,
        json_ward_final:json_ward_final,
        ward_item_array:ward_item_array,
        nums_name:nums_array,
        ward_items_id:ward_items_id,
        deleted_bed_id_list:deleted_bed_id_list,
        updated_bed_id_list:updated_bed_id_list,
        updated_bed_list:updated_bed_list,
        admin_fname:admin_fname,
        admin_lname:admin_lname,
        admin_contact:admin_contact,
        admin_email:admin_email,
        json_contact_final:json_contact_final,
        admin_password:admin_password,
        contact_id:contact_id,
        street_name:street_name,
        city_name:city_name,
        state_name:state_name,
        country_name:country_name,
        postal_code:postal_code,
        payment_terms:payment_terms,
        invoice_terms:invoice_terms,
        hospital_attn_name:hospital_attn_name
      },
      success:function(data)
      {
        if(data==1)
        {
          swal(
          {
             title: "Email Already Exist !!",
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
             title: "Hospital Name Already Exist !!",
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
             title: "Hospital Code Already Exist !!",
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
            title: "Hospital Update Succesfully !!",
            text: "",
            type: "success",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            window.location = "<?php echo base_url();?>hospital/index";
          });
        }
      },
      error:function(data)
      {
      }
    });
  }
});
//----End Insert Category Master----

function unique(list) 
{
  var result = [];
  $.each(list, function(i, e) 
  {
    if ($.inArray(e, result) == -1) result.push(e);
  });
  return result;
}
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
});
function Get_Dynamic_Controls(value) 
{
  rowNum++;
  return  '<div class="row" style="margin: 0px;">'+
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
            '<a href="#" id="btnAdd" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-toggle="modal"><span class="glyphicon glyphicon-minus-sign"></span> Remove ward</a>' +
          '</div>'
}
</script> 
<script type="text/javascript">
google.maps.event.addDomListener(window, 'load', function () 
{
  var places = new google.maps.places.Autocomplete( $("#txt_hospital_address")[0], {});
   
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
$("input[name='firstname']").keyup(function()
{
  if(this.value.charAt(0) === '0')
  this.value = this.value.slice(1);
});
</script> 

<script type="text/javascript">
var Rows_No=$('#hide_key').val();
$("#btnAdd").bind("click", function () 
{
  Rows_No++;

  var div = $("<div />");
  div.html(Get_Dynamic_Method(""));

  $("#Dynamic_Ward").append(div);

  $(".select2").each(function() 
  {
    $(this).select2(
    {
      width: "80%",
      tags: true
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
var primary_cat2 = $("select[name*='main_ward_id']").length;
        
var Rows_No=primary_cat2-1;
var my_row_id=primary_cat2-1;

function Get_Dynamic_Method(value) 
{
  my_row_id++;

  return  '<div class="row alert alert-info alert-border-left" id="discount_row_'+Rows_No+'">'+
            
              '<div class="col-lg-6">'+
               '<select id="main_ward_id_'+my_row_id+'" name="main_ward_id[]" class="select2 form-control" required="true"><?php foreach ($Ward_Array as $WA) { ?><option value="<?php echo $WA['id']; ?>"><?php echo $WA['hospital_ward_name']; ?></option><?php } ?></select>'+
               '</div>'+
               '<div class="col-lg-3">'+
                 '<input type="text" id="nums_name_'+my_row_id+'" name="nums_name[]" class="form-control"  placeholder="Name Of Nums" required="true" autocomplete="nope">'+
                 '<input type="hidden" id="txt_main_no_of_ward_'+my_row_id+'" name="txt_main_no_of_ward[]" value="0">'+
               '</div>'+
            
            //--start------------add part here----------------------------------------------
            '<div class="col-lg-12"><div id="Dynamic_Bed_Main_'+my_row_id+'" class="bedbox"></div></div>'+
           

            '<div class="col-md-12" id="div_Add_Bed_'+my_row_id+'">'+
              '<button type="button" id="btn_Add_Bed_'+my_row_id+'" onclick="new_bed_add(<?php echo 0; ?>,'+my_row_id+',\'tempbed\')" class="btn btn-inline btn-secondary btn-sm ladda-button" style="margin-top:10px"><span class="glyphicon glyphicon-plus-sign"></span> Add more bed</button>'+
            '</div>'+
            '<button type="button" id="minus_'+Rows_No+'" style="margin-top: 5px;margin-left:16px" class="remove btn btn-inline btn-danger btn-sm ladda-button" data-id="'+Rows_No+'"><span class="glyphicon glyphicon-minus-sign"></span> Remove ward</button>' +
         //--end------------add part here--------------------------------------------------
         '</div>'
}
</script> 

<!--------------new start from here------------------>
<script type="text/javascript">
function new_bed_add(new_bed_id,row_id,my_ward_name)
{
  var my_row_id= +new_bed_id + 1; 

  var ward_name=$.trim($('select#main_ward_id_'+row_id+' option:selected').html());
  
  var html= '<div class="col-lg-3" id="bed_remove_'+row_id+my_row_id+'"><div class="input-group">'+
	'<input type="text" id="txt_dyna_'+row_id+my_row_id+'" value="'+ward_name+my_row_id+'" name="txt_textvalue[]" class="form-control " placeholder="Bed Name" required="true" style="display: inline-block;">'+
  '<input type="text" id="txt_bedid_'+row_id+my_row_id+'" name="txt_textvalutid[]" value="00" class="form-control " style="display: none;" visible="false">'+
	'<div class="input-group-btn">'+
	'<button type="button" class="btn btn-inline btn-danger" id="minus_bed_'+my_row_id+'" style="margin-top:10px" onclick="new_bed_remove('+row_id+','+my_row_id+')"><i class="fa fa-minus-square"></i></button>'+
	'</div></div></div>';

  var html1='<button type="button" id="btn_Add_Bed_'+row_id+'" onclick="new_bed_add('+my_row_id+','+row_id+',\'' + my_ward_name + '\')" class="btn btn-inline btn-secondary btn-sm ladda-button" style="margin-top:10px"><span class="glyphicon glyphicon-plus-sign"></span> Add more bed</button>';
 
  $("#div_Add_Bed_"+row_id).html(html1); 
  $("#Dynamic_Bed_Main_"+row_id).append(html);         

 var sum_1=+document.getElementById("txt_main_no_of_ward_"+row_id).value+1;
 document.getElementById("txt_main_no_of_ward_"+row_id).value=sum_1;
}
function new_bed_remove(row_id,my_row_id)
{
  $("#bed_remove_"+row_id+my_row_id).remove();  
  
  var sum_1=+document.getElementById("txt_main_no_of_ward_"+row_id).value-1;
  document.getElementById("txt_main_no_of_ward_"+row_id).value=sum_1;
}
</script>
<!--------------new start from here------------------>