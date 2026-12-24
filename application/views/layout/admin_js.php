<?php 
  $google_api_key=GOOGLE_API_KEY();
?>
<div class="modal fade" id="adminuser_order_transfer_mdl" tabindex="-1"
role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="driveruser_order_transfer_mdl" tabindex="-1"
role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="change_transfer_myrequest_modal" tabindex="-1"
role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="WardUser_Order_Transfer_Modal" tabindex="-1"
role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="WardUser_Driver_Location_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="Hospital_Category_View_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="Hospital_Category_Edit_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="Hospital_Ward_View_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="Hospital_Ward_Edit_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="WareHouse_View_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="WareHouse_Edit_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="Driver_Warehouse_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade in" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" ></div>
<div class="modal fade" id="Driver_Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade in" id="drivermyModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" ></div>
<div class="modal fade" id="view_primary_category" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="edit_primary_category" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="view_secondary_category" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="edit_secondary_category" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="view_faulty_scalable_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="edit_faulty_scalable_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="view_product_scalable_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="edit_product_scalable_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>

<div class="modal fade" id="update_product_barcode_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>


<!--All start pages normal Js  --> 
<script src="<?php echo base_url(); ?>asset/js/lib/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/tether/tether.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap/bootstrap.min.js"></script>

<script src="<?php echo base_url(); ?>asset/js/plugins.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/app.js"></script>

<!--All End pages normal Js File-->
<script src="<?php echo base_url(); ?>asset/dist_files/jquery.imgareaselect.js"></script>
<script src="<?php echo base_url(); ?>asset/dist_files/jquery.form.js"></script>
<script src="<?php echo base_url(); ?>asset/js/functions.js"></script>

<!-- Dashboard Js File Start -->
<script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/jqueryui/jquery-ui.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/jqueryui/jquery-ui-datepicker.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/lobipanel/lobipanel.min.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/match-height/jquery.matchHeight.min.js"></script> 

<!--Master page js file start-->
<script src="<?php echo base_url(); ?>asset/js/lib/datatables-net/datatables.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/datatables-net/responsive-2.1.0/js/dataTables.responsive.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/datatables-net/jquery.dataTables.dtFilter.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/datatables-net/responsive-2.1.0/js/responsive.bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/jquery-tag-editor/jquery.caret.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/jquery-tag-editor/jquery.tag-editor.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap-select/bootstrap-select.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/select2/select2.full.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap-sweetalert/sweetalert.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/hide-show-password/bootstrap-show-password.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/hide-show-password/bootstrap-show-password-init.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/autosize/autosize.min.js"></script>

<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap-maxlength/bootstrap-maxlength.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap-maxlength/bootstrap-maxlength-init.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/moment/moment-with-locales.min.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/eonasdan-bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/clockpicker/bootstrap-clockpicker.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/clockpicker/bootstrap-clockpicker-init.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/daterangepicker/daterangepicker.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap-select/bootstrap-select.min.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/validation/validation.js"></script> 
<script src="<?php echo base_url(); ?>asset/js/lib/html5-form-validation/jquery.validation.min.js"></script> 
 
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap-table/bootstrap-table.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap-table/bootstrap-table-mobile.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/bootstrap-table/bootstrap-table-mobile-init.js"></script>
<!--signature js-->
<script src="<?php echo base_url(); ?>asset/js/lib/signature/numeric.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/signature/bezier.js"></script>
<script src="<?php echo base_url(); ?>asset/js/lib/signature/signature_pad.min.js"></script>
<script type='text/javascript' src="<?php echo base_url(); ?>asset/js/lib/signature/html2canvas.js"></script>

  <script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/tableExport.jquery.plugin-master/libs/js-xlsx/xlsx.core.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/tableExport.jquery.plugin-master/libs/FileSaver/FileSaver.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/tableExport.jquery.plugin-master/libs/jsPDF/jspdf.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/tableExport.jquery.plugin-master/libs/jsPDF-AutoTable/jspdf.plugin.autotable.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/tableExport.jquery.plugin-master/libs/html2canvas/html2canvas.min.js"></script>
  <!--<![endif]-->
  <script type="text/javascript" src="<?php echo base_url(); ?>asset/js/lib/tableExport.jquery.plugin-master/tableExport.js"></script>
  <script src="<?php echo base_url(); ?>asset/js/clipboard.min.js"></script>
  <!-- end signature js-->

<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=<?php echo $google_api_key; ?>&libraries=places"></script>

<script type='text/javascript' src='<?php echo base_url(); ?>asset/js/gmaps.js'></script>

<script type="text/javascript" src="<?php echo base_url(); ?>asset/js/natural.js"></script>


<!-- Firebase -->
<script src="https://www.gstatic.com/firebasejs/4.12.1/firebase.js"></script>
         <script>
            // Replace your Configuration here..
          
            var config = {
                apiKey: "[REDACTED]",
                authDomain: "jb-medical-driver-app-217206.firebaseapp.com",
                databaseURL: "https://jb-medical-driver-app-217206.firebaseio.com/",
                projectId: "jb-medical-driver-app-217206",
                storageBucket: "",
                messagingSenderId: "851837622908"
            };
            firebase.initializeApp(config);
</script>                              
<script>
onMsoNumberFormat = function(cell, row, col) {
 if (row > 0 && col == "null") {
  return "#\\##0\\.00";
 }
};

function doExport(selector, params) 
{
  $('thead.filters').hide();
  var oSettings = oTable.fnSettings();
  oSettings._iDisplayLength = 10000000000000000;
  oTable.fnDraw();
  $('div[id^=hide_div]').remove();
  var options = 
  {
    fileName:'',
  };
  jQuery.extend(true, options, params);
   
  $(selector).tableExport(options);
  setTimeout(function() {
  
    $('thead.filters').show();
    $('div[id^=hide_div]').show();

     var oSettings = oTable.fnSettings();
     oSettings._iDisplayLength = 15;
     oTable.fnDraw();
     
  },0);
} 

$(document).click(function (event) 
{
  $('.dropdown-menu[data-parent]').hide();

});

$(document).on('click', '.table-responsive [data-toggle="dropdown"]', function () 
{
  if ($('body').hasClass('modal-open')) 
  {
    throw new Error("This solution is not working inside a responsive table inside a modal, you need to find out a way to calculate the modal Z-index and add it to the element")
    return true;
  }
  $('.dropdown-menu[data-parent]').hide();
  $buttonGroup = $(this).parent();
  
  if (!$buttonGroup.attr('data-attachedUl')) 
  {
    var ts = +new Date;
    $ul = $(this).siblings('div');
    $ul.attr('data-parent', ts);
    $buttonGroup.attr('data-attachedUl', ts);
    $(window).resize(function () 
    {
      $ul.css('display', 'none').data('top');
    });
  } 
  else 
  {
    $ul = $('[data-parent=' + $buttonGroup.attr('data-attachedUl') + ']');
  }
  if (!$buttonGroup.hasClass('open')) 
  {
    $ul.css('display', 'none');
    return;
  }
  dropDownFixPosition($(this).parent(), $ul);
  
  function dropDownFixPosition(button, dropdown) 
  {
    var dropDownTop = button.offset().top + button.outerHeight();
    dropdown.css('top', dropDownTop + "px");
    dropdown.css('left', button.offset().left + "px");
    dropdown.css('position', "absolute");

    dropdown.css('width', dropdown.width());
    dropdown.css('heigt', dropdown.height());
    dropdown.css('display', 'block');
    dropdown.appendTo('body');
  }
});
</script>

<script type="text/javascript">
$('body').on('click', '.product_link', function() 
{
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":$(this).attr('data-id')
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {  
        $("#myModal").load("<?php echo base_url() ?>Order_cntrl/modal_view/"+data,function(result)
        {
          $('#myModal').modal({show:true});
        });
      }
    }
  });
});

$('body').on('click', '.driver_location', function() 
{
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":$(this).attr('data-id')
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {   
        $("#drivermyModal").load("<?php echo base_url() ?>Order_cntrl/modal_view_driver_location/"+data,function(result)
        {
          $('#drivermyModal').modal({
             show:true
          });
        });
      }
    }
  });
});
  
function click_notification(id,link)
{  
  $.ajax(
      {
        url: "<?php echo base_url(); ?>Admin_cntrl/update_notification",
        type: "POST",
        data: 
        {
          "id":id
        },
        success: function (data) 
        { 
          if(data==0)
          {
            swal(
            {
              title: "Order Not Found!",
              type: "error",
              showConfirmButton: false,
              timer: 1500
            },
            function(isConfirm)
            {
              location.reload();
            });
          }
          else
          {
              var link1=link.split(',');
            
              if(link1[3]=="admin")
              {
                var url = '<?php echo base_url();?>order/view';
              }
              else if(link1[3]=="ward")
              {
                  var url = '<?php echo base_url();?>wards/orderview';     
              }
              else if(link1[3]=="hospital")
              {
                  var url = '<?php echo base_url();?>hospitals/orderview';     
              }
              else if(link1[3]=="driver")
              {
                  var url = '<?php echo base_url();?>driver_user/pendingview';     
              }
              
                var form = $('<form action="' + url + '" method="post">' +
                    '<input type="hidden" name="order_id" value="' + link1[0] + '" />' +
                    '<input type="hidden" name="hospital_id" value="' + link1[1] + '" />' +
                    '<input type="hidden" name="ward_id" value="' + link1[2] + '" />' +
                    '</form>');
                    $('body').append(form);
                    $(form).submit(); 
          }
                
        },
        error:function()
        {
        }
      });
    
  }
  function ReadAllNotification()
  {
    var ids=$("#mark_read_ids").val();
     $.ajax(
      {
        url: "<?php echo base_url(); ?>Admin_cntrl/update_all_notification",
        type: "POST",
        data: 
        {
          "id":ids
        },
        success: function (data) 
        { 
         location.reload();

        },
        error:function()
        {
        }
      });

  }
  function ReadAllNotificationDriver()
  {
    var ids=$("#mark_read_ids_driver").val();

     $.ajax(
      {
        url: "<?php echo base_url(); ?>Admin_cntrl/update_all_notification",
        type: "POST",
        data: 
        {
          "id":ids
        },
        success: function (data) 
        { 
         location.reload();

        },
        error:function()
        {
          
        }
      });

  }
  function ReadAllNotificationDriver1()
  {
    var ids=$("#mark_read_ids_driver_1").val();
 
     $.ajax(
      {
        url: "<?php echo base_url(); ?>Admin_cntrl/update_all_notification",
        type: "POST",
        data: 
        {
          "id":ids
        },
        success: function (data) 
        { 
         location.reload();

        },
        error:function()
        {
          
        }
      });

  }
  function see_more()
  {
      var url='<?php echo base_url(); ?>all_driver_notification'
      var form = $('<form action="' + url + '" method="post">' +
              
              '</form>');
              $('body').append(form);
              $(form).submit();   
  }
  function see_more_admin()
  {
      var url='<?php echo base_url(); ?>all_admin_notification'
      var form = $('<form action="' + url + '" method="post">' +
              
              '</form>');
              $('body').append(form);
              $(form).submit();   
  }
  function see_more_ward()
  {
    var url='<?php echo base_url(); ?>wards/all_driver_notification'
      var form = $('<form action="' + url + '" method="post">' +
              
              '</form>');
              $('body').append(form);
              $(form).submit();  
  }
  function see_more_hospital()
  { 
     var url='<?php echo base_url(); ?>hospitals/all_admin_notification'
      var form = $('<form action="' + url + '" method="post">' +
              
              '</form>');
              $('body').append(form);
              $(form).submit(); 

  }
  function see_more_ward_transfer()
  { 
     var url='<?php echo base_url(); ?>wards/all_admin_notification'
      var form = $('<form action="' + url + '" method="post">' +
              
              '</form>');
              $('body').append(form);
              $(form).submit(); 

  }
  function see_more_driver()
  {
    var url='<?php echo base_url(); ?>driver_user/all_admin_notification'
      var form = $('<form action="' + url + '" method="post">' +
              
              '</form>');
              $('body').append(form);
              $(form).submit();  
  }
   function see_more_driver_user()
  {
    var url='<?php echo base_url(); ?>driver_user/all_driver_notification'
      var form = $('<form action="' + url + '" method="post">' +
              
              '</form>');
              $('body').append(form);
              $(form).submit();  
  }
  function particular_read(id,type)
  {
   $.ajax(
      {
        url: "<?php echo base_url(); ?>Admin_cntrl/update_notification",
        type: "POST",
        data: 
        {
          "id":id
        },
        success: function (data) 
        { 
          if(type=="admin")
          { 
            $("div #change_"+id).removeAttr('class');
            $("div #change_"+id).attr('class','alert alert-grey-darker  alert-close alert-dismissible fade in');
            $("#btn_"+id).css('display','none');
          }
          else 
          {
            $("div #change_"+id).removeAttr('class');
            $("div #change_"+id).attr('class','alert alert-grey-darker alert-avatar alert-close alert-dismissible fade in');
            $("#btn_"+id).css('display','none');
          }  
        },
        error:function(data)
        {

        }
     });      
  }
  
  function formatDate(date) 
  {
    var hours = date.getHours();
    var minutes = date.getMinutes();
    var ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12; // the hour '0' should be '12'
    minutes = minutes < 10 ? '0'+minutes : minutes;
    
    var strTime = (hours) + ':' + minutes + ' ' + ampm;
    
    return date.getFullYear() + "/" + (date.getMonth()+1) + "/" + date.getDate() + " " + strTime;
  }

var d = new Date();
var current_value = formatDate(d);
var current_date = new Date(Date.parse(current_value));
function driver_start_jb(driver_id)
{
   $.ajax(
      {
        url: "<?php echo base_url(); ?>Driver_cntrl/driver_start_job",
        type: "POST",
        data: 
        {
          "driver_id":driver_id
        },
        success: function (data) 
        { 
           location.reload();
        },
        error:function(data)
        {
        }
     }); 
}
function driver_end_jb(driver_id,driver_log_id)
{
    $.ajax(
      {
        url: "<?php echo base_url(); ?>Driver_cntrl/driver_end_job",
        type: "POST",
        data: 
        {
          "driver_id":driver_id,"driver_log_id":driver_log_id
        },
        success: function (data) 
        { 
          location.reload();
        },
        error:function(data)
        {
        }
     });
}
function serial_number(x)
{   
    if(x)
    {
    var data=x.split('"');
    var product_item_id='';
    $.ajax(
      {
        url: "<?php echo base_url(); ?>Product_cntrl/fetch_barcode_value",
        type: "POST",
        async:false,
        data: 
        {
          "product_item_id":data[1],
        },
        success: function (data) 
        { 
          product_item_id=data;
          
       
        },
        error:function(data)
        {
        }
          
     });
   return product_item_id;
    }
    else
    {
        return '';
    }
}

$(function() 
{ 
<?php 
 $date_format =  $this->fetchdataview->get_date_format();
?>

  $('.datepicker').daterangepicker(
  {
    singleDatePicker: true,
    showDropdowns: true,
    locale: 
    {
      format:'<?php echo $date_format[0]['option_value']; ?>'
    },
    maxDate:current_value
  });
  
  $('.datetimepicker').datetimepicker(
  {
    widgetPositioning: 
    {
      horizontal: 'right',
    },
    minDate:current_value,
    sideBySide: true,
    debug: false,
    allowInputToggle:true,
  
  
  });
});
//Admin User Add
function admin_action(x)
{
  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<form method='post' action='<?php echo base_url(); ?>user/view' target='_self'><input type='hidden' name='admin_id' id='admin_id' value='"+x+"'><button class='dropdown-item' type='submit'><span class='glyphicon glyphicon-eye-open'></span> View User</button></form>";
  
  action+="<form method='post' action='<?php echo base_url(); ?>user/update' target='_self'><input type='hidden' name='admin_id' id='admin_id' value='"+x+"'><button class='dropdown-item'><span class='glyphicon glyphicon-pencil'></span> Edit User</button></form>";

  action+="<div class='dropdown-divider'></div><a class='dropdown-item swal-btn-warning delete_admin' href='#' data-toggle='modal' id='delete_admin_"+x+"' onclick='delete_admin("+x+")' data-id='"+x+"'><span class='glyphicon glyphicon-trash'></span> Delete User</a>";


 return action;
}
//for server side scripting row statsus
function row_status(x) 
{
    if(x == null) 
    {
        return '';
    } 
    else if(x == 'Pending') 
    {
        return "<span class='label label-pink label-sm' >Pending</span>";
    } 
    else if(x == 'OnRoute') 
    {
        return "<span class='label label-info label-sm' >OnRoute</span>";
    } 
    else if(x == 'OnRent') 
    {
        return "<span class='label label-primary label-sm'>OnRent</span>";
    } 
    else if(x == 'Pickup' ) 
    {
        return "<span class='label label-grey label-sm' >Pickup</span>";
    } 
   else if(x == 'OnPickup' ) 
    {
        return "<span class='label label-coral label-sm' >OnPickup</span>";
    } 
     else if(x == 'Draft' ) 
    {
        return "<span class='label label-danger label-sm' >Draft</span>";
    } 
     else if(x == 'Completed' ) 
    {
        return "<span class='label label-success label-sm' >Completed</span>";
    }
    else if(x == 'Deleted' ) 
    {
        return "<span class='label label-danger label-sm' >Deleted</span>";
    }
}
function action(x)
{ 
  var y=x.split(",");
  var ward_id='';
  var hospital_id='';
  
  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";
      action +="<input type='hidden' name='delete_id_"+y[1]+"' id='delete_id_"+y[1]+"' value='"+y[1]+"'> <div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";
      action += "<form method='post' action='<?php echo base_url() ?>order/view' target='_self' id='frm"+y[1]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[1]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[2]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[3]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='17'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><a href='#' data-toggle='modal' class='dropdown-item' onclick='submit("+y[1]+")' id='submit_form'><span class='glyphicon glyphicon-eye-open'></span> View Order</a></form>";
  
  
  if(y[0]=="Pending")
   {
   /* action +="<a class='dropdown-item' href='#'  data-toggle='modal' id='draft_"+y[1]+"'  onclick='draft("+y[1]+")'><span class='glyphicon glyphicon-remove-circle'></span> Draft Order</a>";*/
    action += "<form method='post' action='<?php echo base_url() ?>order/update' target='_self' id='update_frm"+y[1]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[1]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[2]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[3]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='17'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><a href='#' data-toggle='modal' class='dropdown-item' onclick='update_submit("+y[1]+")' id='submit_form'><span class='glyphicon glyphicon-pencil'></span> Edit Order</a></form>";
   }
   if(y[0]!="Deleted" && y[0]=="Pending")
   { 
    action +="<a class='dropdown-item swal-btn-warning' href='#' data-toggle='modal' id='delete_"+y[1]+"' onclick='delete_order("+y[1]+")'><span><span class='glyphicon glyphicon-trash'></span> Delete Order</a>";
   }

   if(y[0]=="Pending" || y[0]=="Pickup") 
   {
    action +="<div class='dropdown-divider'></div><a class='dropdown-item product_link' href='#' data-toggle='modal' id='allocate_driver_url_"+y[1]+"' data-target='#allocate_driver_"+y[1]+"' data-id='"+y[1]+"' ><span class='fa fa-automobile'></span> Allocate Driver</a>";
   }

  if(y[0]=="Draft")
  {
    action +="<a class='dropdown-item' href='#'  data-toggle='modal' id='publishorder_"+y[1]+"' onclick='publish_order("+y[1]+")'><span class='glyphicon glyphicon-remove-circle'></span> Publish Order</a>";
  }

  if(y[0]=="OnRoute" || y[0]=="OnPickup")
  {
    action +="<a class='dropdown-item driver_location' id='myBtn_"+y[1]+"' href='#' data-toggle='modal' data-target='#view"+y[1]+"' data-id='"+y[1]+"'><span class='fa fa-automobile' ></span> Driver Location</a>";
  } 

  if(y[0]=="Completed" || y[0]=="OnRent")
  {
    action +="<a class='dropdown-item swal-btn-warning' href='../"+y[4]+"' id='Get_Agreement_"+y[1]+"' target='_blank'> <span class='fa fa-file-text'></span> Aggrement </a>";
  }
  if(y[0]=="OnRent")
  { 

    action+='<a class="dropdown-item " id="myBtn_'+y[1]+'" href="#" data-toggle="modal" data-target="#order_transfer_'+y[1]+'" data-id="'+y[1]+'" data-ward-id="'+y[3]+'" data-hospital-id="'+y[2]+'" onclick="adminuser_order_transfer_mdl('+y[1]+','+y[2]+','+y[3]+')"><span class="fa fa-automobile"></span> Order Transfer</a>';  
     action+='<a class="dropdown-item pickup_order_id" href="#"  data-toggle="modal" onclick=pickup_request('+y[1]+')><span class="glyphicon glyphicon-thumbs-up"></span> PickUp Request</a>';
      
  }  


  action +="</div>"; 
  action +="</div>";
   
  return action;
}
function adminuser_order_transfer_mdl(order_id,hospital_id,ward_id)
{
  /*alert(order_id);
  alert(hospital_id);
  alert(ward_id);*/
   $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":order_id
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        //alert($(""));
        var str=order_id+'_'+hospital_id+'_'+ward_id;
        $("#adminuser_order_transfer_mdl").load("<?php echo base_url() ?>Admin_cntrl/adminuser_order_transfer_modal_cntrl/"+str,function(result)
        {
          $('#adminuser_order_transfer_mdl').modal({show:true});
        });
      }
    }
  });
}
function view_order(x)
{ 
  var y=x.split(",");
  
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/view" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="17"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return order_link;
}
function pending_view_order(x)
{ 
  var y=x.split(",");
  
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/view" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="39"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><input type="hidden" name="all_sub_parent_id" id="all_sub_parent_id" value="18"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return order_link;
}

function onroute_view_order(x)
{ 
  var y=x.split(",");
  
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/view" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="40"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><input type="hidden" name="all_sub_parent_id" id="all_sub_parent_id" value="18"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return order_link;
}

function draft_view_order(x)
{ 
  var y=x.split(",");
  
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/view" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="41"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><input type="hidden" name="all_sub_parent_id" id="all_sub_parent_id" value="18"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return order_link;
}

function pickup_view_order(x)
{ 
  var y=x.split(",");
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/view" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="42"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><input type="hidden" name="all_sub_parent_id" id="all_sub_parent_id" value="19"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';
  return order_link;
}
function onpickup_view_order(x)
{ 
  var y=x.split(",");
  
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/view" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="43"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><input type="hidden" name="all_sub_parent_id" id="all_sub_parent_id" value="19"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return order_link;
}
function view_faulty_order_id(x)
{ 
  var y=x.split(",");
  
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/view" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="44"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><input type="hidden" name="all_sub_parent_id" id="all_sub_parent_id" value="20"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return order_link;
}
function view_faulty_id(x)
{
  var y=x.split(",");
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/faultyview" target="_self" id="faulty_frm'+y[1].trim()+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[1]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[2]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="44"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><input type="hidden" name="all_sub_parent_id" id="all_sub_parent_id" value="20"><a href="#" data-toggle="modal" onclick="faulty_submit('+y[1].trim()+')" target="_self"  id="submit_form">'+y[1].trim()+'</a></form>';
  
  return order_link;
}

function view_onfaulty_order_id(x)
{ 
  var y=x.split(",");
  
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/view" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="45"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><input type="hidden" name="all_sub_parent_id" id="all_sub_parent_id" value="20"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return order_link;
}
function view_onfaulty_id(x)
{
  var y=x.split(",");
  
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/faultyview" target="_self" id="faulty_frm'+y[1].trim()+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[1]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[2]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="45"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><input type="hidden" name="all_sub_parent_id" id="all_sub_parent_id" value="20"><a href="#" data-toggle="modal" onclick="faulty_submit('+y[1].trim()+')" target="_self"  id="submit_form">'+y[1].trim()+'</a></form>';

  return order_link;
}
function onrent_view_order(x)
{ 
  var y=x.split(",");
  
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/view" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="21"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return order_link;
}
function completed_view_order(x)
{ 
  var y=x.split(",");
  
  var order_link='<form method="post" action="<?php echo base_url(); ?>order/view" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="22"><input type="hidden" name="all_parent_id" id="all_parent_id" value="15"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return order_link;
}
function action_pending_admin(x)
{ 
  var y=x.split(",");

  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<input type='hidden' name='delete_id_"+y[1]+"' id='delete_id_"+y[0]+"' value='"+y[0]+"'> <input type='hidden' name='order_id_pending"+y[0]+"' id='order_id_pending"+y[0]+"' value='"+y[0]+"'><div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<form method='post' action='<?php echo base_url(); ?>order/view' target='_self' id='frm"+y[0]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[1]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[2]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='39'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><input type='hidden' name='all_sub_parent_id' id='all_sub_parent_id' value='18'><a href='#' data-toggle='modal' class='dropdown-item' onclick='submit("+y[0]+")' id='submit_form'><span class='glyphicon glyphicon-eye-open'></span> View Order</a></form>";

  action+="<form method='post' action='<?php echo base_url(); ?>order/update' target='_self' id='update_frm"+y[0]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[1]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[2]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='39'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><input type='hidden' name='all_sub_parent_id' id='all_sub_parent_id' value='18'><a href='#' data-toggle='modal' class='dropdown-item' onclick='update_submit("+y[0]+")' id='submit_form'><span class='glyphicon glyphicon-pencil'></span> Edit Order</a></form>";

  //action+="<a class='dropdown-item' href='#'  data-toggle='modal' id='draft_pending_order_"+y[0]+"' onclick='draft("+y[0]+")'><span class='glyphicon glyphicon-remove-circle'></span> Draft Order</a>";

  action+="<div class='dropdown-divider'></div><a class='dropdown-item swal-btn-warning' href='#' data-toggle='modal' id='delete_pending_order_"+y[0]+"' onclick='delete_order("+y[0]+")'><span class='glyphicon glyphicon-trash'></span> Delete Order</a>";

  action +="<div class='dropdown-divider'></div><a class='dropdown-item product_link' href='#' data-toggle='modal' id='allocate_driver_pending_order_"+y[0]+"' data-target='#allocate_driver_"+y[0]+"' data-id='"+y[0]+"' ><span class='fa fa-automobile'></span> Allocate Driver</a>";

 return action;
}
function action_onroute_admin(x)
{ 
  var y=x.split(",");

  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<form method='post' action='<?php echo base_url(); ?>order/view' target='_self' id='frm"+y[0]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[1]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[2]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='40'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><input type='hidden' name='all_sub_parent_id' id='all_sub_parent_id' value='18'><a href='#' data-toggle='modal' class='dropdown-item' onclick='submit("+y[0]+")' id='submit_form'><span class='glyphicon glyphicon-eye-open'></span> View Order</a></form>";

  action +="<a class='dropdown-item driver_location' id='myBtn_"+y[0]+"' href='#' data-toggle='modal' data-target='#view"+y[0]+"' data-id='"+y[0]+"'><span class='fa fa-automobile' ></span> Driver Location</a>";

  return action;
}
function action_draft_admin(x)
{
  var y=x.split(",");

  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<input type='hidden' name='draft_order_id_"+y[0]+"' id='draft_order_id_"+y[0]+"' value='"+y[0]+"'>";

  action+="<form method='post' action='<?php echo base_url(); ?>order/view' target='_self' id='frm"+y[0]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[1]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[2]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='41'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><input type='hidden' name='all_sub_parent_id' id='all_sub_parent_id' value='18'><a href='#' data-toggle='modal' class='dropdown-item' onclick='submit("+y[0]+")' id='submit_form'><span class='glyphicon glyphicon-eye-open'></span> View Order</a></form>";

  action+="<a class='dropdown-item publish_order' href='#' data-toggle='modal' id='PublishOrder_"+y[0]+"' data-id='"+y[0]+"'><span class='glyphicon glyphicon-off'></span> Re-Order</a>";

  action+="<div class='dropdown-divider'></div><a class='dropdown-item swal-btn-warning delete_draft' href='#' data-toggle='modal' id='delete_draft_order_"+y[0]+"' data-id='"+y[0]+"'><span class='glyphicon glyphicon-trash'></span> Delete Order</a>";

  return action;
}
function action_onrent_admin(x)
{
  var y=x.split(",");
 

  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<input type='hidden' name='draft_order_id_"+y[0]+"' id='draft_order_id_"+y[0]+"' value='"+y[0]+"'>";

  action+="<form method='post' action='<?php echo base_url(); ?>order/view' target='_self' id='frm"+y[0]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[1]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[2]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='21'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><a href='#' data-toggle='modal' class='dropdown-item' onclick='submit("+y[0]+")' id='submit_form'><span class='glyphicon glyphicon-eye-open'></span> View Order</a></form>";

  action+="<a class='dropdown-item' href='../"+y[3]+"' id='Get_Agreement_"+y[0]+"' target='_blank'><span class='fa fa-file-text'></span> Aggrement</a>";
 
   if(y[4]=="0")
  {
    action+='<a class="dropdown-item pickup_order_id" href="#"  data-toggle="modal" onclick=pickup_request('+y[0]+')><span class="glyphicon glyphicon-thumbs-up"></span> PickUp Request</a>';
  }

  return action;
}
function action_completed_admin(x)
{
  var y=x.split(",");

  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<form method='post' action='<?php echo base_url(); ?>order/view' target='_self' id='frm"+y[0]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[1]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[2]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='22'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><a href='#' data-toggle='modal' class='dropdown-item' onclick='submit("+y[0]+")' id='submit_form'><span class='glyphicon glyphicon-eye-open'></span> View Order</a></form>";

  action+="<a class='dropdown-item' href='../"+y[3]+"' id='Get_Agreement_"+y[0]+"' target='_blank'><span class='fa fa-file-text'></span> Aggrement</a>";

  return action;
}
function action_pickup_admin(x)
{ 
  var y=x.split(",");

  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<input type='hidden' name='delete_id_"+y[0]+"' id='delete_id_"+y[0]+"' value='"+y[0]+"'>";

  action+="<form method='post' action='<?php echo base_url(); ?>order/view' target='_self' id='frm"+y[0]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[1]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[2]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='42'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><input type='hidden' name='all_sub_parent_id' id='all_sub_parent_id' value='19'><a href='#' data-toggle='modal' class='dropdown-item' onclick='submit("+y[0]+")' target='_self'  id='submit_form'><span class='glyphicon glyphicon-eye-open'></span> View Order</a></form>";
  
  action +="<div class='dropdown-divider'></div><a class='dropdown-item product_link' href='#' data-toggle='modal' id='allocate_driver_url_"+y[0]+"' data-target='#allocate_driver_"+y[0]+"' data-id='"+y[0]+"' ><span class='fa fa-automobile'></span> Pickup Allocate</a>";

  return action;
}
function action_onpickup_admin(x)
{ 
  var y=x.split(",");

  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<input type='hidden' name='delete_id_"+y[0]+"' id='delete_id_"+y[0]+"' value='"+y[0]+"'>";

  action+="<form method='post' action='<?php echo base_url(); ?>order/view' target='_self' id='frm"+y[0]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[1]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[2]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='43'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><input type='hidden' name='all_sub_parent_id' id='all_sub_parent_id' value='19'><a href='#' data-toggle='modal' class='dropdown-item' onclick='submit("+y[0]+")' id='submit_form'><span class='glyphicon glyphicon-eye-open'></span> View Order</a></form>";
  
  action +="<a class='dropdown-item driver_location' id='myBtn_"+y[0]+"' href='#' data-toggle='modal' data-target='#view"+y[0]+"' data-id='"+y[0]+"'><span class='fa fa-automobile' ></span> Driver Location</a>";

  return action;
}
function action_faulty_admin(x)
{ 
  var y=x.split(",");

  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'>";  
  action+="<input type='hidden' name='faulty_id' id='faulty_id' value='"+y[1]+"'>";  

  action+="<form method='post' action='<?php echo base_url(); ?>order/faultyview' target='_self' id='faulty_frm"+y[1]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'><input type='hidden' name='faulty_id' id='faulty_id' value='"+y[1]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[2]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[3]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='44'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><input type='hidden' name='all_sub_parent_id' id='all_sub_parent_id' value='20'><a href='#' data-toggle='modal' class='dropdown-item' onclick='faulty_submit("+y[1]+")' id='submit_form'><span class='glyphicon glyphicon-eye-open'></span> View Order</a></form>";  

  action+="</div>";
  
  action+="</div>";
  
  return action;
}
function action_onfaulty_admin(x)
{ 
  var y=x.split(",");

  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'>";  
  action+="<input type='hidden' name='faulty_id' id='faulty_id' value='"+y[1]+"'>";  

  action+="<form method='post' action='<?php echo base_url(); ?>order/faultyview' target='_self' id='faulty_frm"+y[1]+"'><input type='hidden' name='order_id' id='order_id' value='"+y[0]+"'><input type='hidden' name='faulty_id' id='faulty_id' value='"+y[1]+"'><input type='hidden' name='hospital_id' id='hospital_id' value='"+y[2]+"'><input type='hidden' name='ward_id' id='ward_id' value='"+y[3]+"'><input type='hidden' name='all_menu_id' id='all_menu_id' value='45'><input type='hidden' name='all_parent_id' id='all_parent_id' value='15'><input type='hidden' name='all_sub_parent_id' id='all_sub_parent_id' value='20'><a href='#' data-toggle='modal' class='dropdown-item' onclick='faulty_submit("+y[1]+")' id='submit_form'><span class='glyphicon glyphicon-eye-open'></span> View Order</a></form>";  

  action+="</div>";
  
  action+="</div>";
  
  return action;
}


  //----------------Primary category----------------//
 function primary_category_status(status)
 { 
    if(status==1)
    {
       return '<span class="label label-success">Active</span>';
    }
    else
    {
       return '<span class="label label-default">Inactive</span>';
    }
 }

 
 function primary_cat_action(x)
 {
   
  var y=x.split(",");
  var primary_category_action='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'"><input type="hidden" name="status_'+y[0]+'" id="status_'+y[0]+'" value="'+y[1]+'">';

    primary_category_action+='<div class="dropdown dropdown-typical" > <a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a>';
    primary_category_action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder"> <a class="dropdown-item view_category" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-id='+y[0]+' data-target="#view_'+y[0]+'"> <span class="glyphicon glyphicon-eye-open"></span> View Category </a>'; 
    primary_category_action+='<a class="dropdown-item edit_category" href="#" data-toggle="modal" data-target="#edit_'+y[0]+'" data-id='+y[0]+'> <span class="glyphicon glyphicon-pencil"></span> Edit Category </a>'; 
     primary_category_action+='<a class="dropdown-item status_update" href="#" data-toggle="modal" id="status_update_'+y[0]+'" data-id='+y[0]+'> <span class="glyphicon glyphicon-off"></span> Active / Inactive </a>';
      primary_category_action+='<div class="dropdown-divider"></div><a class="dropdown-item swal-btn-warning delete" href="#" data-toggle="modal" id="delete_'+y[0]+'" data-id='+y[0]+'><span class="glyphicon glyphicon-trash"></span> Delete Category</a> </div></div>'; 

    return primary_category_action; 

 }

 
 $('body').on('click', '.view_category', function() 
{
  
  $("#view_primary_category").load("<?php echo base_url() ?>Category_cntrl/primary_category_modal/"+$(this).attr('data-id'),function(result)
  {
     
      $("#view_primary_category").modal({show:true});

  });
});

$('body').on('click', '.edit_category', function() 
{
 
 $("#edit_primary_category").load("<?php echo base_url() ?>Category_cntrl/primary_category_edit_modal/"+$(this).attr('data-id'),function(result)
  {
     
      $("#edit_primary_category").modal({show:true});

  });
}); 

//End Primary Category

//Secondary Category
function secondary_cat_id(x)
 {
   var y=x.split(",");
   var secondary_category_action='<a class="view_secondary_category" href="#" data-toggle="modal" data-id='+y[1]+' data-target="#view_'+y[1]+'">'+y[0]+'</a>';
   return secondary_category_action;
 }

$('body').on('click', '.view_secondary_category', function() 
{

  $("#view_secondary_category").load("<?php echo base_url() ?>Category_cntrl/secondary_category_modal/"+$(this).attr('data-id'),function(result)
  {
     
      $("#view_secondary_category").modal({show:true});

  });
});

$('body').on('click', '.edit_secondary_category', function() 
{

  $("#edit_secondary_category").load("<?php echo base_url() ?>Category_cntrl/secondary_category_edit_modal/"+$(this).attr('data-id'),function(result)
  {
     
      $("#edit_secondary_category").modal({show:true});

  });
});

function secondary_cat_action(x)
 {
    var y=x.split(",");

    var secondary_category_action='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'"><input type="hidden" name="status_'+y[0]+'" id="status_'+y[0]+'" value="'+y[1]+'">';

   secondary_category_action+='<div class="dropdown dropdown-typical"><a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a>';

   secondary_category_action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
   secondary_category_action+='<a class="dropdown-item view_secondary_category" href="#" data-toggle="modal" data-target="#view_'+y[0]+'" data-id='+y[0]+'><span class="glyphicon glyphicon-eye-open"></span> View Category</a>'; 
   secondary_category_action+='<a class="dropdown-item edit_secondary_category" href="#" data-toggle="modal" data-target="#edit_'+y[0]+'" data-id='+y[0]+'><span class="glyphicon glyphicon-pencil"></span> Edit Category</a>'; 
   secondary_category_action+='<a class="dropdown-item status_update" href="#" data-toggle="modal" id="status_update_'+y[0]+'" data-id='+y[0]+'><span class="glyphicon glyphicon-off"></span> Active / Inactive</a>';
   secondary_category_action+='<div class="dropdown-divider"></div><a class="dropdown-item swal-btn-warning delete" href="#" data-toggle="modal" id="delete_'+y[0]+'" data-id='+y[0]+'><span class="glyphicon glyphicon-trash"></span> Delete Category</a></div></div>';
    return secondary_category_action;
 }
//End Secondary Category

function get_warduser_name(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>warduser/view" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="id" value="'+y[0]+'" /><input type="hidden" name="all_menu_id" id="all_menu_id" value="51"><input type="hidden" name="all_parent_id" id="all_parent_id" value="30"><button class="dropdown-item" type="submit" style="color:#0082c6">'+y[1]+'</button></form>';

  return action;
}
function action_warduser_index_admin(x)
{ 
  var y=x.split(",");
  
  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'> <span>Action</span> </a>";

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';
  action+='<input type="hidden" name="status_'+y[0]+'" id="status_'+y[0]+'" value="'+y[1]+'">';
  
  action+='<form method="post" target="_self" action ="<?php echo base_url();?>warduser/view" ><input type="hidden" name="id" value="'+y[0]+'" /><input type="hidden" name="all_menu_id" id="all_menu_id" value="51"><input type="hidden" name="all_parent_id" id="all_parent_id" value="30"><button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg2"><span class="glyphicon glyphicon-eye-open"></span> View User</button></form>';
  
  action+='<form method="post" target="_self" action ="<?php echo base_url();?>warduser/update"><input type="hidden" name="id" id="id" value="'+y[0]+'" /><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[4]+'" /><input type="hidden" name="all_menu_id" id="all_menu_id" value="51"><input type="hidden" name="all_parent_id" id="all_parent_id" value="30"><button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-pencil"></span> Edit User</button></form>';
                
  action+='<a class="dropdown-item status_update" href="#" data-toggle="modal" id="status_update_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-off"></span> Active / Inactive</a>';

  action+='<a class="dropdown-item delete_warehouse swal-btn-warning" href="#" data-toggle="modal" id="delete_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-trash"></span> Delete User</a>';

  if(y[1]==1)
    action+='<form method="post" target="_blank" action ="<?php echo base_url();?>wards/autologin"><input type="hidden" name="u_name" value="'+y[2]+'" /><input type="hidden" name="p_word" value="'+y[3]+'" /><button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-log-in"></span> Auto Login</button></form>';


  action+="</div>";
  
  action+="</div>";
  
  return action;
}
function Active_Inactive_Status(x) 
{
  if(x == null) 
  {
    return '';
  } 
  else if(x==1) 
  {
    return '<span class="label label-success">Active</span>';
  } 
  else if(x==0) 
  {
    return '<span class="label label-default">Inactive</span>';
  } 
}

function action_faulty_product_admin(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>product/faultyview" target="_self"><input type="hidden" name="product_item_id" id="product_item_id" value="'+y[0]+'"><input type="hidden" name="product_id" id="product_id" value="'+y[1]+'"><input type="hidden" name="warehouse_id" id="warehouse_id" value="'+y[2]+'"><input type="hidden" name="category_id" id="category_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="4"><input type="hidden" name="all_parent_id" id="all_parent_id" value="2"><button type="submit" class="btn btn-inline btn-success btn-sm" data-toggle="modal" data-target=".bd-example-modal-lg2" ><i class="fa fa-gears"></i>  Repair </button></form>';
  return action;
}
function view_faulty_product(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>product/faultyview" target="_self"><input type="hidden" name="product_item_id" id="product_item_id" value="'+y[0]+'"><input type="hidden" name="product_id" id="product_id" value="'+y[1]+'"><input type="hidden" name="warehouse_id" id="warehouse_id" value="'+y[2]+'"><input type="hidden" name="category_id" id="category_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="4"><input type="hidden" name="all_parent_id" id="all_parent_id" value="2"><button class="dropdown-item" type="submit" style="color:#0082c6">'+y[4]+'</button></form>';

  return action;
}

function action_product_index_admin(x)
{ 
  var y=x.split(",");

  var action='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<div class="dropdown dropdown-typical">';

  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span></a>';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';

  action+='<form method="post" action="<?php echo base_url(); ?>product/view" target="_self"><input type="hidden" name="product_id" id="product_id" value="'+y[0]+'"><input type="hidden" name="category" id="category" value="'+y[1]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="3"><input type="hidden" name="all_parent_id" id="all_parent_id" value="2"><button type="submit" class="dropdown-item" data-toggle="modal" data-target=".bd-example-modal-lg2" > <span class="glyphicon glyphicon-eye-open"></span> View Product </button></form>';

  action+='<form method="post" action="<?php echo base_url(); ?>product/update" target="_self"><input type="hidden" name="product_id" id="product_id" value="'+y[0]+'"><input type="hidden" name="category" id="category" value="'+y[1]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="3"><input type="hidden" name="all_parent_id" id="all_parent_id" value="2"><button type="submit" class="dropdown-item" data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-pencil"></span> Edit Product</button></form>';

  action+='<form method="post" action="<?php echo base_url(); ?>product/addmore" target="_self"><input type="hidden" name="product_id" id="product_id" value="'+y[0]+'"><input type="hidden" name="category" id="category" value="'+y[1]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="3"><input type="hidden" name="all_parent_id" id="all_parent_id" value="2"><button class="dropdown-item" href="#"><span class="glyphicon glyphicon-plus-sign"></span> Add more</button></form>';

  action+='<a class="dropdown-item delete_product"  href="#" data-toggle="modal" id="delete_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-trash"></span> Delete Product</a>';
  
  action+='</div>';

  action+='</div>';
  
  return action;
}

function Display_Stock_Status(x) 
{
  var y=x.split("-");

  if(y[0]!="")
  {
    return '<a href="#" data-toggle="tooltip" data-placement="top" title="On Rent"> <span class="label label-primary">'+y[0]+'</span></a> <a href="#" data-toggle="tooltip" data-placement="top" title="Available"><span class="label label-info">'+y[1]+'</span></a> <a href="#" data-toggle="tooltip" data-placement="top" title="Faulty"><span class="label label-warning">'+y[2]+'</span></a> <a href="#" data-toggle="tooltip" data-placement="top" title="Total"><span class="label label-success">'+y[3]+'</span></a>';
  }
}
function Available_or_not_Status(x) 
{
  var y=x.split(" ");
  var Available="Available";
  var Not_available="Not Available";
  var not=Not_available.split(" ");
  if(y==1) 
  {
    return '<td class="nowrap label-primary" style="text-align:center;"><span class="label label-primary">'+Available+'</span></td>';
  } 
  if(y==0) 
  {
    return '<td class="nowrap label-primary" style="text-align:center;"><span class="label label-danger">'+not[0]+" "+not[1]+'</span></td>';
  } 
}
function action_warehouse_index_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical"><a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';
    
  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<input type="hidden" name="status_'+y[0]+'" id="status_'+y[0]+'" value="'+y[1]+'">';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';

  action+='<a class="dropdown-item warehouse_view_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#view_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-eye-open"></span> View Warehouse</a>';

  action+='<a class="dropdown-item warehouse_edit_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#edit_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-pencil"></span> Edit Warehouse</a>';

  action+='<a class="dropdown-item status_update_warehouse" href="#" data-toggle="modal" id="status_update_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-off"></span> Active / Inactive</a>';

  action+='<a class="dropdown-item swal-btn-warning delete_warehouse" href="#" data-toggle="modal" id="delete_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-trash"></span> Delete Warehouse</a> ';

  action+='</div>';

  action+='</div>';
  
  return action;
}

function get_warehouse_name(x)
{
  var y=x.split(",");

  var action='<a class="warehouse_view_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#view_'+y[0]+'" data-id="'+y[0]+'">'+y[1]+'</a>';

  return action;
}

$('body').on('click', '.warehouse_view_mdl', function() 
{
  $("#WareHouse_View_Modal").load("<?php echo base_url() ?>Warehouse_cntrl/warehouses_view_modal_cntrl/"+$(this).attr('data-id'),function(result)
  {
    $('#WareHouse_View_Modal').modal({show:true});
  });
});

$('body').on('click', '.warehouse_edit_mdl', function() 
{
  $("#WareHouse_Edit_Modal").load("<?php echo base_url() ?>Warehouse_cntrl/warehouses_edit_modal_cntrl/"+$(this).attr('data-id'),function(result)
  {
    $('#WareHouse_Edit_Modal').modal({show:true});
  });
});

function action_hospital_ward_index_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical"><a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';

  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<input type="hidden" name="status_'+y[0]+'" id="status_'+y[0]+'" value="'+y[1]+'">';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';

  action+='<a class="dropdown-item hospital_ward_view_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#view_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-eye-open"></span> View Ward</a>';

  action+='<a class="dropdown-item hospital_ward_edit_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#edit_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-pencil"></span> Edit Ward</a>';

  action+='<a class="dropdown-item status_update_ward" href="#" data-toggle="modal" id="status_update_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-off"></span> Active / Inactive</a>';

  action+='<a class="dropdown-item swal-btn-warning delete_ward" data-toggle="modal" href="#" id="delete_'+y[0]+'" onclick="delete_ward('+y[0]+')" data-id="'+y[0]+'"><span class="glyphicon glyphicon-trash" ></span> Delete Ward</a>';

  action+='</div>';

  action+='</div>';
  
  return action;
}
function get_hospital_ward_name(x)
{ 
  var y=x.split(",");

  var action='<a class="hospital_ward_view_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#view_'+y[0]+'" data-id="'+y[0]+'">'+y[1]+'</a>';

  return action;
}

$('body').on('click', '.hospital_ward_view_mdl', function() 
{
  $("#Hospital_Ward_View_Modal").load("<?php echo base_url() ?>Hospital_cntrl/hospital_ward_view_modal_cntrl/"+$(this).attr('data-id'),function(result)
  {
    $('#Hospital_Ward_View_Modal').modal({show:true});
  });
});

$('body').on('click', '.hospital_ward_edit_mdl', function() 
{
  $("#Hospital_Ward_Edit_Modal").load("<?php echo base_url() ?>Hospital_cntrl/hospital_ward_edit_modal_cntrl/"+$(this).attr('data-id'),function(result)
  {
    $('#Hospital_Ward_Edit_Modal').modal({show:true});
  });
});

function action_hospital_discount_index_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical"><a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
  
  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';
  
  action+='<input type="hidden" name="status_'+y[0]+'" id="status_'+y[0]+'" value="'+y[1]+'">';  

  action+='<form method="post" target="_self" action ="<?php echo base_url();?>hospitaldiscount/view" ><input type="hidden" name="id" id="id" value="'+y[0]+'" /><input type="hidden" name="all_menu_id" id="all_menu_id" value="13"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10"><button type="submit" class="dropdown-item" data-toggle="modal" data-target=".bd-example-modal-lg2" > <span class="glyphicon glyphicon-eye-open"></span> View Method </button></form>';
  
  action+='<form method="post" target="_self" action ="<?php echo base_url();?>hospitaldiscount/update" ><input type="hidden" name="id" id="id" value="'+y[0]+'" /><input type="hidden" name="all_menu_id" id="all_menu_id" value="13"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10"><button type="submit" class="dropdown-item" data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-pencil"></span> Edit Method</button></form>';

  action+='<a class="dropdown-item status_update_hospital_discount" href="#" data-toggle="modal" id="status_update_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-off"></span> Active / Inactive</a>';

  action+='<a class="dropdown-item swal-btn-warning delete_hospital_discount" href="#" data-toggle="modal" id="delete_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-trash"></span> Delete Method</a>';
  
  action+='</div>';
  
  action+='</div>';
  
  return action;
}
function get_discount_method_name(x)
{
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>hospitaldiscount/view" id="frm'+y[0]+'" ><input type="hidden" name="id" id="id" value="'+y[0]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="13"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10"><button class="dropdown-item" type="submit" style="color:#0082c6">'+y[1]+'</button></form>';

  return action;
}

function action_hospital_category_index_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical">';

  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';
  
  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';
  
  action+='<input type="hidden" name="status_'+y[0]+'" id="status_'+y[0]+'" value="'+y[1]+'">';
  
  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
  
  
  action+='<a class="dropdown-item hospital_category_view_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#view_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-eye-open"></span> View Category</a>';

  action+='<a class="dropdown-item hospital_category_edit_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#edit_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-pencil"></span> Edit Category</a>';
  
  action+='<a class="dropdown-item status_update_hospital_category" href="#" data-toggle="modal" id="status_update_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-off"></span> Active / Inactive</a>';

  action+='<a class="dropdown-item swal-btn-warning delete_hospital_category" href="#" data-toggle="modal" id="delete_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-trash"></span> Delete Category</a>';
  
  action+='</div>';

  action+='</div>';

  return action;
}
function get_hospital_category_name(x)
{
  var y=x.split(",");

  var action='<a class="hospital_category_view_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#view_'+y[0]+'" data-id="'+y[0]+'">'+y[1]+'</a>';

  return action;
}

function primary_cat_id(x)
 {
   var y=x.split(",");
   var primary_category_action='<form><a class="view_category" href="#" data-toggle="modal" data-id='+y[1]+' data-target="#view_'+y[1]+'">'+y[0]+'</a>';
   return primary_category_action;
 
 }
$('body').on('click', '.hospital_category_view_mdl', function() 
{
  $("#Hospital_Category_View_Modal").load("<?php echo base_url() ?>Hospital_cntrl/hospital_category_view_modal_cntrl/"+$(this).attr('data-id'),function(result)
  {
    $('#Hospital_Category_View_Modal').modal({show:true});
  });
});

$('body').on('click', '.hospital_category_edit_mdl', function() 
{
  $("#Hospital_Category_Edit_Modal").load("<?php echo base_url() ?>Hospital_cntrl/hospital_category_edit_modal_cntrl/"+$(this).attr('data-id'),function(result)
  {
    $('#Hospital_Category_Edit_Modal').modal({show:true});
  });
});

function action_warduser_orderlist_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical">';
  
  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span></a>';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';

  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<input type="hidden" name="hospital_id_'+y[0]+'" id="hospital_id_'+y[0]+'" value="'+y[1]+'">';
  
  action+='<input type="hidden" name="old_ward_id_'+y[0]+'" id="old_ward_id_'+y[0]+'" value="'+y[2]+'">';

  action+='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="3"><input type="hidden" name="all_parent_id" id="all_parent_id" value="0"><a href="#" data-toggle="modal" class="dropdown-item" onclick="submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form>';

  if(y[4]=='Draft' || y[4]=='Pending')
  {
    action +="<a class='dropdown-item swal-btn-warning' href='#' data-toggle='modal' id='delete_"+y[0]+"' onclick='delete_order("+y[0]+")'><span><span class='glyphicon glyphicon-trash'></span> Delete Order</a>";
  }
  if(y[4]=='OnRoute' || y[4]=='OnPickup')
  {
    action+='<a class="dropdown-item warduser_driver_location_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#view'+y[0]+'" data-id="'+y[0]+'"><span class="fa fa-automobile" onclick="initialize('+y[0]+');"></span> Driver Location</a>';
  }
  if(y[4]=='OnRent' && y[5]=='0')
  {
    action+='<a class="dropdown-item pickup_order_id" href="#"  data-toggle="modal" id="pickup_order_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-thumbs-up"></span> PickUp Request</a>';
  }
  if(y[4]=='OnRent')
  {
    action+='<a class="dropdown-item faulty_request_id" href="#"  data-toggle="modal" id="transfer_request_status_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-alert"></span> Faulty Request</a>';
  }
  if(y[4]=='Pending')
  {
    action+='<form method="post" action="<?php echo base_url(); ?>wards/orderupdate" target="_self" id="update_frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><a href="#" data-toggle="modal" class="dropdown-item" onclick="update_submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-pencil"></span> Edit Order</a></form>';
  }
  if(y[4]=='Pending')
  {
    //action+='<a class="dropdown-item draft_order_id" href="#"  data-toggle="modal" id="draft_order_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-remove-circle"></span> Draft Order</a>';
  }
  if(y[4]=='Draft')
  {
    //action+='<a class="dropdown-item publish_order_id" href="#"  data-toggle="modal" id="publish_order_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-remove-circle"></span> Publish Order</a>';
  }
  if(y[4]=='OnRent' && y[5]=='0')
  {
    action+='<a class="dropdown-item warduser_order_transfer_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#order_transfer_'+y[0]+'" data-id="'+y[0]+'"><span class="fa fa-automobile"></span> Order Transfer</a>';
  }
  if(y[4]=="OnRent" || y[4]=="Completed")
  {
    action+='<a class="dropdown-item swal-btn-warning" href="../'+y[6]+'" id="Get_Agreement_'+y[0]+'" target="_blank"><span class="fa fa-file-text"></span> Aggrement</a>';  
  }
  
  action+='</div>';

  action+='</div>';                  

  return action;
}
function warduser_view_order(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="3"><input type="hidden" name="all_parent_id" id="all_parent_id" value="0"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';
  
  return action;
}

function pending_warduser_view_order(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="5"><input type="hidden" name="all_parent_id" id="all_parent_id" value="4"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return action;
}

function onroute_warduser_view_order(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="6"><input type="hidden" name="all_parent_id" id="all_parent_id" value="4"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return action;
}
function draft_warduser_view_order(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="7"><input type="hidden" name="all_parent_id" id="all_parent_id" value="4"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">#'+y[0]+'</a></form>';

  return action;
}

function pickup_warduser_view_order(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="9"><input type="hidden" name="all_parent_id" id="all_parent_id" value="8"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return action;
}
function onpickup_warduser_view_order(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="10"><input type="hidden" name="all_parent_id" id="all_parent_id" value="8"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return action;
}
function faulty_warduser_view_order(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="12"><input type="hidden" name="all_parent_id" id="all_parent_id" value="11"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return action;
}
function onfaulty_warduser_view_order(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="13"><input type="hidden" name="all_parent_id" id="all_parent_id" value="11"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return action;
}
function onrent_warduser_view_order(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="14"><input type="hidden" name="all_parent_id" id="all_parent_id" value="0"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">#'+y[0]+'</a></form>';

  return action;
}
function completed_warduser_view_order(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="15"><input type="hidden" name="all_parent_id" id="all_parent_id" value="0"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+'</a></form>';

  return action;
}
$('body').on('click', '.warduser_driver_location_mdl', function() 
{
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":$(this).attr('data-id')
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
          $("#WardUser_Driver_Location_Modal").load("<?php echo base_url() ?>Warduser_cntrl/warduser_driver_location_modal_cntrl/"+data,function(result)
          {
            $('#WardUser_Driver_Location_Modal').modal({show:true});
          });
      }
    }
  });
});

$('body').on('click', '.warduser_order_transfer_mdl', function() 
{
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":$(this).attr('data-id')
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        $("#WardUser_Order_Transfer_Modal").load("<?php echo base_url() ?>Warduser_cntrl/warduser_order_transfer_modal_cntrl/"+data,function(result)
        {
          $('#WardUser_Order_Transfer_Modal').modal({show:true});
        });
      }
    }
  });
});
//hospital module
function hospital_order(x)
{
  var y=x.split("-");
  return '<span class="label label-primary" data-toggle="tooltip" data-placement="top" title="" data-original-title="On Rent">'+y[0]+'</span> <span class="label label-warning" data-toggle="tooltip" data-placement="top" title="" data-original-title="Pending">'+y[1]+'</span> <span class="label label-success"  data-toggle="tooltip" data-placement="top" title="" data-original-title="Completed">'+y[3]+'</span>  <span class="label label-info"  data-toggle="tooltip" data-placement="top" title="" data-original-title="Total">'+y[2]+'</span>';
}
function hospital_name(x)
{
  var y=x.split(",");
  return '<form method="post" id="frm'+y[0]+'"  action ="<?php echo base_url();?>hospital/view"><input type="hidden" name="id" value="'+y[0]+'" /><input type="hidden" name="all_menu_id" id="all_menu_id" value="11"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10"><button class="dropdown-item" type="submit" style="color:#0082c6">'+y[1]+'</button></form>';
}

function hospital_status(status)
 {
    if(status==1)
    {
       return '<span class="label label-success">Active</span>';
    }
    else
    {
       return '<span class="label label-default">Inactive</span>';
    }
 }
 function hospital_action(x)
 {
    var y=x.split(",");

    var hospital_action='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'"><input type="hidden" name="status_'+y[0]+'" id="status_'+y[0]+'" value="'+y[1]+'">';
    
      hospital_action+='<div class="dropdown dropdown-typical"> <a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a><div class="dropdown-menu" aria-labelledby="dd-header-form-builder"><form method="post" target="_self" action ="<?php echo base_url();?>hospital/view"><input type="hidden" name="id" value="'+y[0]+'" /><input type="hidden" name="all_menu_id" id="all_menu_id" value="11"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10"><button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg2"><span class="glyphicon glyphicon-eye-open"></span> View Hospital</button></form><form method="post" target="_self" action ="<?php echo base_url();?>hospital/update" ><input type="hidden" name="id" value="'+y[0]+'" /><input type="hidden" name="all_menu_id" id="all_menu_id" value="11"><input type="hidden" name="all_parent_id" id="all_parent_id" value="10"><button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-pencil"></span> Edit Hospital</button></form><a class="dropdown-item status_update" href="#" data-toggle="modal" id="status_update_'+y[0]+'" data-id='+y[0]+'> <span class="glyphicon glyphicon-off" > </span> Active / Inactive </a><div class="dropdown-divider"></div><a class="dropdown-item swal-btn-warning delete" href="#" data-toggle="modal" id="delete_'+y[0]+'" data-id='+y[0]+'> <span class="glyphicon glyphicon-trash"></span> Delete Hospital </a>';
      //if(y[1]==1)
     // { 
        hospital_action+='<div class="dropdown-divider"></div><form method="post" target="_blank" action ="<?php echo base_url();?>hospitals/autologin"><input type="hidden" name="u_name" value="'+y[5]+'" /><input type="hidden" name="p_word" value="'+y[6]+'" /><button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-log-in"></span> Auto Login</button></form>'; 
      //}  
      hospital_action+='</div></div>';
      return hospital_action;
 }

function action_warduser_order_pending_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical">';
  
  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';

  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="5"><input type="hidden" name="all_parent_id" id="all_parent_id" value="4"><a href="#" data-toggle="modal" class="dropdown-item" onclick="submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form>';
  if(y[4]=='Pending')
  {
    action+='<form method="post" action="<?php echo base_url(); ?>wards/orderupdate" target="_self" id="update_frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="5"><input type="hidden" name="all_parent_id" id="all_parent_id" value="4"><a href="#" data-toggle="modal" class="dropdown-item" onclick="update_submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-pencil"></span> Edit Order</a></form>';
  }
  
  if(y[4]=='Pending')
  {
   // action+='<a class="dropdown-item draft_order_id" href="#"  data-toggle="modal" id="draft_order_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-remove-circle"></span> Draft Order</a>';  
  }
  
  //action+='<a class="dropdown-item pending_order_id swal-btn-warning" href="#" data-toggle="modal" id="delete_pending_order_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-trash"></span> Delete Order</a>';
   action +="<a class='dropdown-item swal-btn-warning' href='#' data-toggle='modal' id='delete_"+y[0]+"' onclick='delete_order("+y[0]+")'><span><span class='glyphicon glyphicon-trash'></span> Delete Order</a>";
  action+='</div>';

  action+='</div>';
  
  return action;
}

function action_warduser_order_onroute_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical">';

  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a>';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';

  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="6"><input type="hidden" name="all_parent_id" id="all_parent_id" value="4"><a href="#" data-toggle="modal" class="dropdown-item" onclick="submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form>';

  action+='<a class="dropdown-item warduser_driver_location_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#view'+y[0]+'" data-id="'+y[0]+'"><span class="fa fa-automobile" onclick="initialize('+y[0]+');"></span> Driver Location</a>';
  action+='</div>';

  action+='</div>';

  return action;
}

function action_warduser_order_draft_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical">';

  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';

  action+='<input type="hidden" name="draft_order_id_'+y[0]+'" id="draft_order_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="7"><input type="hidden" name="all_parent_id" id="all_parent_id" value="4"><a href="#" data-toggle="modal" class="dropdown-item" onclick="submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form>';

  action+='<a class="dropdown-item publish_order_id" href="#"  data-toggle="modal" id="PublishOrder_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-off"></span> Publish Order</a>';

  action+='<a class="dropdown-item delete_order_id swal-btn-warning" href="#" data-toggle="modal" id="delete_pending_order_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-trash"></span> Delete Order</a>';

  action+='</div>';

  action+='</div>';

  return action;
}

function action_warduser_order_onpickup_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical">';

  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';

  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="10"><input type="hidden" name="all_parent_id" id="all_parent_id" value="8"><a href="#" data-toggle="modal" class="dropdown-item" onclick="submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form>';

  action+='<a class="dropdown-item warduser_driver_location_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#view'+y[0]+'" data-id="'+y[0]+'"><span class="fa fa-automobile" onclick="initialize('+y[0]+');"></span> Driver Location</a>';
  
  action+='</div>';

  action+='</div>';

  return action;
}

function get_product_name(x)
{
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>product/view" id="frm'+y[0]+'" ><input type="hidden" name="product_id" id="product_id" value="'+y[0]+'"><input type="hidden" name="category" id="category" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="3"><input type="hidden" name="all_parent_id" id="all_parent_id" value="2"> <button class="dropdown-item" type="submit" style="color:#0082c6">'+y[1]+'</button></form>';
  return action;
}

function action_warduser_order_pickup_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical">';
        
  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
      
  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';
          
  action+='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="9"><input type="hidden" name="all_parent_id" id="all_parent_id" value="8"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><a href="#" data-toggle="modal" class="dropdown-item" onclick="submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form>';

  action+='</div>';

  action+='</div>';

  return action;
}

function action_warduser_order_onrent_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical">';

  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';
        
  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
        
  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<input type="hidden" name="hospital_id_'+y[0]+'" id="hospital_id_'+y[0]+'" value="'+y[1]+'">'

  action+='<input type="hidden" name="old_ward_id_'+y[0]+'" id="old_ward_id_'+y[0]+'" value="'+y[2]+'">';

  action+='<input type="hidden" name="old_bed_id_'+y[0]+'" id="old_bed_id_'+y[0]+'" value="'+y[3]+'">';

  action+='<form method="post" action="<?php echo base_url(); ?>wards/orderview" target="_self" id="frm'+y[0]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="14"><input type="hidden" name="all_parent_id" id="all_parent_id" value="0"><a href="#" data-toggle="modal" class="dropdown-item" onclick="submit('+y[0]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form>';

  if(y[4]=="OnRent" && y[5]=="0")
  {
    action+='<a class="dropdown-item pickup_order_id" href="#"  data-toggle="modal" id="pickup_order_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-thumbs-up"></span> PickUp Request</a>';
  }

  if(y[4]=="OnRent")
  {
    action+='<a class="dropdown-item faulty_request_id" href="#"  data-toggle="modal" id="transfer_request_status_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-alert"></span> Faulty Request</a>';
  }

  if(y[4]=="OnRent" && y[5]=="0")
  {
    action+='<a class="dropdown-item warduser_order_transfer_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#order_transfer_'+y[0]+'" data-id="'+y[0]+'"><span class="fa fa-automobile"></span> Order Transfer</a>';  
  }

  if(y[4]=="OnRent")
  {
    action+='<a class="dropdown-item swal-btn-warning" href="../'+y[6]+'" id="Get_Agreement_'+y[0]+'" target="_blank"><span class="fa fa-file-text"></span> Aggrement</a>';  
  }

  action+='</div>';

  action+='</div>';
        
  return action;
}

function action_warduser_order_completed_admin(x)
{ 
  var y=x.split(",");

  var action='<a class="swal-btn-warning actionbtn" href="../'+y[6]+'" id="Get_Agreement_'+y[0]+'" target="_blank"><span class="fa fa-file-text"></span> Aggrement</a>';

  return action;
}
function action_warduser_order_faulty_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical">';

  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
        
  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<form method="post" action="<?php echo base_url(); ?>wards/orderviewfaulty" target="_self" id="faulty_frm'+y[3]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="12"><input type="hidden" name="all_parent_id" id="all_parent_id" value="11"><a href="#" data-toggle="modal" class="dropdown-item" onclick="faulty_submit('+y[3]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form>';

  if(y[4]==0)
  {
    action+='<form method="post" action="<?php echo base_url(); ?>wards/faultyupdate" target="_self" id="faulty_update_frm'+y[3]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="12"><input type="hidden" name="all_parent_id" id="all_parent_id" value="11"><a href="#" data-toggle="modal" class="dropdown-item" onclick="faulty_update_submit('+y[3]+')" id="submit_form"><span class="glyphicon glyphicon-pencil"></span> Edit Order</a></form>';
  }
      
  action+='</div>';
  
  action+='</div>';

  return action;
}
function warduser_view_faulty_order(x)
{ 
  var y=x.split(", ");
 
  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderviewfaulty" target="_self" id="faulty_frm'+y[3]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="12"><input type="hidden" name="all_parent_id" id="all_parent_id" value="11"><a href="#" data-toggle="modal" onclick="faulty_submit('+y[3]+')" target="_self"  id="submit_form">'+y[3]+'</a></form>';

  return action;
}
function warduser_view_onfaulty_order(x)
{ 
  var y=x.split(", ");

  var action='<form method="post" action="<?php echo base_url(); ?>wards/orderviewfaulty" target="_self" id="faulty_frm'+y[3]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="13"><input type="hidden" name="all_parent_id" id="all_parent_id" value="11"><a href="#" data-toggle="modal" onclick="faulty_submit('+y[3]+')" target="_self"  id="submit_form">'+y[3]+'</a></form>';

  return action;
}
function action_warduser_order_onfaulty_admin(x)
{ 
  var y=x.split(",");

  var action='<div class="dropdown dropdown-typical">';

  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
        
  action+='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<form method="post" action="<?php echo base_url(); ?>wards/orderviewfaulty" target="_self" id="faulty_frm'+y[3]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="faulty_id" id="faulty_id" value="'+y[3]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="13"><input type="hidden" name="all_parent_id" id="all_parent_id" value="11"><a href="#" data-toggle="modal" class="dropdown-item" onclick="faulty_submit('+y[3]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> View Order</a></form>';

  action+='</div>';
  
  action+='</div>';

  return action;
}

function action_warduser_order_transfer_myrequest_admin(x)
{ 
  var y=x.split(",");

  var action='<input type="hidden" name="order_id_'+y[0]+'" id="order_id_'+y[0]+'" value="'+y[0]+'">';

  action+='<input type="hidden" name="hospital_id_'+y[0]+'" id="hospital_id_'+y[0]+'" value="'+y[1]+'">';
  
  action+='<input type="hidden" name="from_ward_id_'+y[0]+'" id="from_ward_id_'+y[0]+'" value="'+y[2]+'">';

  action+='<input type="hidden" name="to_ward_id_'+y[0]+'" id="to_ward_id_'+y[0]+'" value="'+y[3]+'">';

  action+='<input type="hidden" name="from_bed_id" id="from_bed_id" value="'+y[4]+'">';

  if(y[6]=="Pending")
  {
    action+='<div class="dropdown dropdown-typical">';
            
    action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';
            
    action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
              
    action+='<a class="dropdown-item warduser_change_transfer_mdl" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#order_transfer_'+y[0]+'" data-id="'+y[0]+'"><span class="fa fa-automobile"></span> Edit Transfer</a>';

    action+='<a class="dropdown-item cancel_pending_id swal-btn-warning" href="#" data-toggle="modal" id="cancel_pending_order_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-trash"></span> Cancel Transfer</a>';

    action+='</div>';

    action+='</div>';
  }
  else
  {
    //action+='<a class="label label-success" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span> '+y[6]+' </span></a>';
     var str='';
    if(y[6]=="Pending")
    {
      str='Pending';
    }
    else if(y[6]=="Approved")
    {
      str='Approved';
    }
    else if(y[6]=="Reject")
    {
      str="Rejected";
    }
    else if(y[6]=="Cancel")
    {
      str="Cancelled";
    }  
    action+='<a class="label label-success" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span> '+str+' </span></a>';
  }
          
  return action;
}
$('body').on('click', '.warduser_change_transfer_mdl', function() 
{
  $.ajax({
    url: "<?php echo base_url(); ?>Warduser_cntrl/view_transfer_order",
    type: "POST",
    data: 
    {
      "id":$(this).attr('data-id')
    },
    success: function (data) 
    {
      
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      { 
        $("#change_transfer_myrequest_modal").load("<?php echo base_url() ?>Warduser_cntrl/change_transfer_myrequest_modal_cntrl/"+data,function(result)
        {
          $('#change_transfer_myrequest_modal').modal({show:true});
        });
      }
    }
  });
});
function action_warduser_transfer_approval_admin(x)
{
  var y=x.split(",");

  var action='<input type="hidden" name="order_id_'+y[0]+'" id="order_id_'+y[0]+'" value="'+y[1]+'">';

  action+='<input type="hidden" name="hospital_id_'+y[0]+'" id="hospital_id_'+y[0]+'" value="'+y[2]+'">';

  action+='<input type="hidden" name="from_ward_id_'+y[0]+'" id="from_ward_id_'+y[0]+'" value="'+y[3]+'">';

  action+='<input type="hidden" name="to_ward_id_'+y[0]+'" id="to_ward_id_'+y[0]+'" value="'+y[4]+'">';

  action+='<div class="dropdown dropdown-typical">';

  action+='<a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span>Action</span></a>';
            
  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';
              
  action+='<form method="post" action="<?php echo base_url(); ?>wards/requestaccept" target="_self" id="frm_request'+y[1]+'"><input type="hidden" name="order_id" id="order_id" value="'+y[1]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[2]+'"><input type="hidden" name="from_ward_id" id="from_ward_id" value="'+y[3]+'"><input type="hidden" name="to_ward_id" id="to_ward_id" value="'+y[4]+'"><input type="hidden" name="to_bed_id" id="to_bed_id" value="'+y[6]+'"><input type="hidden" name="from_user_id" id="from_user_id" value="'+y[7]+'"><input type="hidden" name="to_user_id" id="to_user_id" value="'+y[8]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="17"><input type="hidden" name="all_parent_id" id="all_parent_id" value="16"><a href="#" data-toggle="modal" class="dropdown-item" onclick="request_submit('+y[1]+')" id="submit_form"><span class="glyphicon glyphicon-eye-open"></span> Accept Request</a></form>';

  action+='<a class="dropdown-item cancel_order_id swal-btn-warning" href="#" data-toggle="modal" id="cancel_pending_order_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-trash"></span> Reject Transfer</a>';

  action+='</div>';
  
  action+='</div>';

  return action;
}
function view_user_hospital(x)
{ 
  var y=x.split(",");

  var action='<form method="post" action="<?php echo base_url(); ?>hospitals/orderview" target="_self" id="frm'+y[0]+'" ><input type="hidden" name="order_id" id="order_id" value="'+y[0]+'"><input type="hidden" name="hospital_id" id="hospital_id" value="'+y[1]+'"><input type="hidden" name="ward_id" id="ward_id" value="'+y[2]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="1"><input type="hidden" name="all_parent_id" id="all_parent_id" value="0"><a href="#" data-toggle="modal" onclick="submit('+y[0]+')" target="_self"  id="submit_form">'+y[0]+' </a></form>';

  return action;

}

function action_warehouse_stock_search_admin(x)
{ 
  var y=x.split(",");

  var action='<form method="post" target="_self" action ="<?php echo base_url();?>warehousestock/view"><input type="hidden" name="prd_id" value="'+y[0]+'" /><input type="hidden" name="wrh_id" value="'+y[1]+'" /><input type="hidden" name="all_menu_id" id="all_menu_id" value="33"><input type="hidden" name="all_parent_id" id="all_parent_id" value="31">';
                  
  action+='<div class="btn-group btn-group-sm" style="float: none;">';
  
  if(y[2] > 0) 
  {
    action+='<button type="submit" class="btn btn-sm btn-default" style="float: none;"><span class="fa fa-eye"></span></button></div>';
  }
  else 
  {
    action+='<button type="button" class="btn btn-sm btn-default" style="float: none;"><span class="fa fa-eye"></span></button></div>';
  }
  
  action+='</form>';
  
  return action;
}
function warduser_view_pending_approval(x)
{ 
  var action='<form method="post" action="<?php echo base_url(); ?>wards/transferrequestview" target="_self" id="frm'+x+'">';
  action+='<input type="hidden" name="order_id" id="order_id" value="'+x+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="17"><input type="hidden" name="all_parent_id" id="all_parent_id" value="16">';
  action+='<a href="#" data-toggle="modal" onclick="submit('+x+')" target="_self"  id="submit_form">'+x+'</a></form>'; 
  return action;
}
function warduser_view_my_request(x)
{ 
  var action='<form method="post" action="<?php echo base_url(); ?>wards/transferrequestview" target="_self" id="frm'+x+'">';
  action+='<input type="hidden" name="order_id" id="order_id" value="'+x+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="18"><input type="hidden" name="all_parent_id" id="all_parent_id" value="16">';
  action+='<a href="#" data-toggle="modal" onclick="submit('+x+')" target="_self"  id="submit_form">'+x+'</a></form>'; 
  return action;
}
function get_faulty_json(x)
{
  
  $.ajax(
  {
    'async': false,
    'type': "POST",
    'global': false,
    'dataType': 'html',
    'url': "<?php echo base_url(); ?>Serverside_cntrl/fetch_products_item_repair_process",
    'success': function (data) 
    {
        myVariable = data;
    }
  });

  json_decode=$.parseJSON(myVariable);

  for (var ias = 0; ias < json_decode.length; ias++) 
  { 
    var tblHeadObj = document.getElementById('faulty_report').tHead;

    for (var h=0; h<tblHeadObj.rows.length; h++) 
    {
      var newTH = document.createElement('th');
      tblHeadObj.rows[h].appendChild(newTH);
      newTH.innerHTML = json_decode[ias].repair_process_name;
    }
  }
  
  //-----Start-----This is Json Part------------------------
  var jsonObj = x.slice(1, -1);
  var obj = $.parseJSON(jsonObj);

  var action='';
  for (var prop in obj) 
  {
    action+='<td>'+obj[prop]+'</td>';
    
  }
  return action; 
}
function driver_image_view(x)
{
  if(!x=="")
  {
    var driver_image='<div class="table-photo"><img src="../'+x+'" alt="" data-toggle="tooltip" data-placement="bottom" ></div>';
  }
  else
  {
    var driver_image='<div class="table-photo"><img src="<?php echo base_url(); ?>asset/img/avatar-sign.png" alt="" data-toggle="tooltip" data-placement="bottom" ></div>';
  }
  return driver_image;  
}
function product_status(x) 
{
  if(x == null) 
  {
    return '';
  } 
  else if(x == 'OnRent') 
  {
    return "<span class='label label-primary'> On Rent </span>";
  } 
  else if(x == 'Faulty' ) 
  {
    return "<span class='label label-warning'> Faulty </span>";
  } 
  else if(x == 'Available' ) 
  {
    return "<span class='label label-info' > Available </span>";
  } 
}
function product_hospital_name(x)
{
   var y=x.split("-");
   if(!y[0]=="" &&  !y[1]=="")
   {
     return y[0]+"("+y[1]+")"; 
   } 
   else if(y[0]=="" ||  y[1]=="")
   {
     return "N/A";
   }
   else
   {
     return "N/A";
   }
  
}
//product scalable
function product_scalable_action(x)
{
  var y=x.split("-");

  
  var scalable_action='<input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'"><input type="hidden" name="status_'+y[0]+'" id="status_'+y[0]+'" value="'+y[1]+'"><div class="dropdown dropdown-typical"> <a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a>';
   
   scalable_action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder"> <a class="dropdown-item view_scalable" href="#" data-toggle="modal" data-id='+y[0]+' data-target="#view_'+y[0]+'"> <span class="glyphicon glyphicon-eye-open"></span> View Scalable </a>'; 
  
   scalable_action+='<a class="dropdown-item edit_scalable" href="#" data-toggle="modal" data-target="#edit_'+y[0]+'" data-id='+y[0]+'> <span class="glyphicon glyphicon-pencil"></span> Edit Scalable </a>'; 
  
   scalable_action+='<a class="dropdown-item status_update" href="#" data-toggle="modal" id="status_update_'+y[0]+'" data-id='+y[0]+'> <span class="glyphicon glyphicon-off"></span> Active / Inactive </a>';
  
   scalable_action+='<div class="dropdown-divider"></div><a class="dropdown-item swal-btn-warning delete" href="#" data-toggle="modal" id="delete_'+y[0]+'" data-id='+y[0]+'><span class="glyphicon glyphicon-trash"></span> Delete scalable</a> </div></div>'; 

 return scalable_action;
}

function view_product_scalable(x)
{
  var y=x.split(",");
  var scalable_action='<a class="view_scalable" href="#" data-toggle="modal" data-id='+y[0]+' data-target="#view_'+y[0]+'"> '+y[1]+' </a>'; 
  return scalable_action;
}

$('body').on('click', '.view_scalable', function() 
{
   $("#view_product_scalable_modal").load("<?php echo base_url() ?>Product_cntrl/view_product_scalable_modal/"+$(this).attr('data-id'),function(result)
  {
      $("#view_product_scalable_modal").modal({show:true});
  });
});

$('body').on('click', '.edit_scalable', function() 
{
  $("#edit_product_scalable_modal").load("<?php echo base_url() ?>Product_cntrl/edit_product_scalable_modal/"+$(this).attr('data-id'),function(result)
  {
    $('#edit_product_scalable_modal').modal({show:true});
  });
});
function faulty_scalable_action(x)
{
  var y=x.split("-");

  var action="<div class='dropdown dropdown-typical'> <a class='dropdown-toggle actionbtn' id='dd-header-form-builder' data-target='#'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'><span>Action</span></a>";

  action+='<input type="hidden" name="status_'+y[0]+'" id="status_'+y[0]+'" value="'+y[1]+'">';

  action+="<div class='dropdown-menu' aria-labelledby='dd-header-form-builder'>";

  action+="<a class='dropdown-item view_faulty_scalable' href='#' data-toggle='modal' data-id="+y[0]+" data-target=#view_"+y[0]+"> <span class='glyphicon glyphicon-eye-open'></span> View Scalable</a>"; 

  action+="<a class='dropdown-item edit_faulty_scalable' href='#' data-toggle='modal' data-target='#edit_"+y[0]+"' data-id="+y[0]+"> <span class='glyphicon glyphicon-pencil'></span> Edit Scalable</a>"; 

  action+='<a class="dropdown-item faulty_status_update" href="#" data-toggle="modal" id="status_update_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-off"></span> Active / Inactive</a>';

  action+='<a class="dropdown-item swal-btn-warning delete" href="#" data-toggle="modal" id="delete_'+y[0]+'" data-id='+y[0]+'><span class="glyphicon glyphicon-trash"></span> Delete scalable</a>'; 
  
  return action;
}

function view_faulty_scalable(x)
{
  var y=x.split(",");
  var action="<a class='view_faulty_scalable' href='#' data-toggle='modal' data-id="+y[0]+" data-target=#view_"+y[0]+">"+y[1]+"</a>"; 
  return action;
}

$('body').on('click', '.view_faulty_scalable', function() 
{
  $("#view_faulty_scalable_modal").load("<?php echo base_url() ?>Product_cntrl/view_faulty_scalable_modal/"+$(this).attr('data-id'),function(result)
  {
    $("#view_faulty_scalable_modal").modal({show:true});
  });
});

$('body').on('click', '.edit_faulty_scalable', function() 
{
  $("#edit_faulty_scalable_modal").load("<?php echo base_url() ?>Product_cntrl/edit_faulty_scalable_modal/"+$(this).attr('data-id'),function(result)
  {
    $('#edit_faulty_scalable_modal').modal({show:true});
  });
});

function common(x,length,type)
{
  if(x!=null)
  {  
    if(x.length > length)
    {
      return type === 'display' ?
      '<div data-toggle="tooltip"  title= \"' + x +'\">' + x.substr( 0, length ) + '...</div>' : x; 
    }
    else
    {
      return x;
    } 
  }
  else
  {
    return null;
  } 
} 
function order_alldatetime(x) 
{
   if(x!=null)
   {
    var y=x.split(" ");
   
   
    
      var date=new Date(y);
      var newDate = new Date(date.getTime()+date.getTimezoneOffset()*60*1000);
      
      var offset = date.getTimezoneOffset() / 60;
      var hours = date.getHours()+1;
      newDate.setHours(hours - offset);
      /*alert(newDate);*/
      var all_order_date=moment(date).format('DD-MM-YYYY HH:mm:ss');
      if(all_order_date==='Invalid date')
      {
        var all_order_date="";
      }
      return "<div id='hide_div' style='display:none;'>"+y[0]+"</div>" + all_order_date;
   }
   else
   {
       return "";
   }
}
function warduser_request_datetime(x) 
{

    var y=x.split(" ");
    var date=new Date(y[0]+" "+y[1]);

    var newDate = new Date(date.getTime()+date.getTimezoneOffset()*60*1000);
    var offset = date.getTimezoneOffset() / 60;
    var hours = date.getHours()+1;

    newDate.setHours(hours - offset);
    var all_order_date=moment(newDate).format('MMMM DD YYYY hh:mm:ss');

    if(all_order_date==='Invalid date')
    {
     var all_order_date="";
    }
    return "<div id='hide_div' style='display:none;'>"+y[0]+"</div>" +all_order_date;   
}

function accept_datetime(x) {

    var y=x.split(" ");
    var date2=new Date(y[0]+" "+y[1]);

    var newDate2 = new Date(date2.getTime()+date2.getTimezoneOffset()*60*1000);
    var offset = date2.getTimezoneOffset() / 60;
    var hours = date2.getHours()+1;

    newDate2.setHours(hours - offset);
    var accept_date=moment(newDate2).format('Y-MM-DD hh:mm:ss');
    if(accept_date==='Invalid date')
    {
      var accept_date="";
    }
    return accept_date;    
}

function delivery_pickup_datetime(x) {

    var y=x.split("/");
    var date3=new Date(y[0]);
 
    var newDate3 = new Date(date3.getTime()+date3.getTimezoneOffset()*60*1000);
    var offset = date3.getTimezoneOffset() / 60;
    var hours = date3.getHours()+1;

    newDate3.setHours(hours - offset);

    var date3_1=new Date(y[1]);
 
    var newDate3_1 = new Date(date3_1.getTime()+date3_1.getTimezoneOffset()*60*1000);
    var offset = date3_1.getTimezoneOffset() / 60;
    var hours = date3_1.getHours()+1;

    newDate3_1.setHours(hours - offset);
    var deliver_date=moment(newDate3).format('Y-MM-DD hh:mm:ss');
    var pickup_date=moment(newDate3_1).format('Y-MM-DD hh:mm:ss');

    if(deliver_date==='Invalid date')
    {
     var deliver_date="";
    }
    if(pickup_date==='Invalid date')
    {
     var pickup_date="";
    }
    if(deliver_date && pickup_date)
    {
       return deliver_date+" / "+ pickup_date;    
    }
    else if(pickup_date=="")
    {
      return deliver_date;    
    }
    else if(deliver_date=="")
    {
      return pickup_date;    
    }
    else
    {
       return "";
    }
}

$(document).ready(function() {
    $("body").tooltip({ selector: '[data-toggle=tooltip]' });
});

function Display_Driver_Image(x) 
{
  var y=x.split(",");
  var action='<form method="post" action="<?php echo base_url(); ?>driver/view" target="_self" id="frm'+y[0]+'" class="table-photo">';
  
  action+='<input type="hidden" name="driver_id" id="driver_id" value="'+y[0]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="29"><input type="hidden" name="all_parent_id" id="all_parent_id" value="27">';
  
  action+='<button style="border:none;background-color:#fff;" data-toggle="tooltip" data-placement="bottom" title="'+y[2]+y[3]+'" target="_self"  id="submit_form" >';
  if(y[1]==" ")
  {
    action+='<img src="<?php echo base_url(); ?>asset/img/avatar-sign.png" alt=""  data-toggle="tooltip" data-placement="bottom" title="" data-original-title="">';  
  }
  if(y[1]!=" ")
  {
    action+='<img src="../'+$.trim(y[1])+'" alt="">';
  }
  
  action+='</button></span>';
  action+='</form>';

  return action;
}
function action_driver_index_admin(x)
{ 
  var y=x.split(",");
  
  var action='<div class="dropdown dropdown-typical"> <a class="dropdown-toggle actionbtn" id="dd-header-form-builder" data-target="#"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span>Action</span> </a> <input type="hidden" name="delete_id_'+y[0]+'" id="delete_id_'+y[0]+'" value="'+y[0]+'"> <input type="hidden" name="status_'+y[0]+'" id="status_'+y[0]+'" value="'+y[1]+'">';

  action+='<div class="dropdown-menu" aria-labelledby="dd-header-form-builder">';

  action+='<form method="post" action="<?php echo base_url(); ?>driver/view" target="_self"><input type="hidden" name="driver_id" id="driver_id" value="'+y[0]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="29"><input type="hidden" name="all_parent_id" id="all_parent_id" value="27"><button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg2"><span class="glyphicon glyphicon-eye-open"></span> View Driver</button></form>';

  action+='<form method="post" action="<?php echo base_url(); ?>driver/update" target="_self"><input type="hidden" name="driver_id" id="driver_id" value="'+y[0]+'"><input type="hidden" name="all_menu_id" id="all_menu_id" value="29"><input type="hidden" name="all_parent_id" id="all_parent_id" value="27"><button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-pencil"></span> Edit Driver</button></form>';

  action+='<a class="dropdown-item status_update" href="#" data-toggle="modal" id="status_update_'+y[0]+'" data-id='+y[0]+'><span class="glyphicon glyphicon-off"></span> Active / Inactive</a>';

  action+='<a class="dropdown-item driver_warehouse" href="#" data-toggle="modal" id="myBtn_'+y[0]+'" data-target="#edit_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-link" ></span> Assign Warehouse</a>';

  action+='<a class="dropdown-item discharge" href="#" data-toggle="modal" id="discharge_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-erase" ></span> Discharge Warehouse</a>';

  action+='<a class="dropdown-item swal-btn-warning delete" href="#" data-toggle="modal" id="delete_'+y[0]+'" data-id="'+y[0]+'"><span class="glyphicon glyphicon-trash"></span> Delete Driver</a>';

  if(y[1]==1)
  {
    action+='<form method="post" target="_blank" action ="<?php echo base_url();?>driver_user/autologin"><input type="hidden" name="u_name" value="'+y[2]+'" /><input type="hidden" name="p_word" value="'+y[3]+'" /><button type="submit" class="dropdown-item"  data-toggle="modal" data-target=".bd-example-modal-lg1"><span class="glyphicon glyphicon-log-in"></span> Auto Login</button></form>';
  }
  
  action+='<a class="dropdown-item driver_location_modal" id="myBtn_'+y[0]+'" href="#" data-toggle="modal" data-target="#view'+y[0]+'" data-id="'+y[0]+'"><span class="fa fa-automobile" onclick="initialize('+y[0]+');"></span> Driver Location</a>';

  action+='</div>';

  action+='</div>';
  
  return action;
}
$('body').on('click', '.driver_warehouse', function() 
{
    $("#Driver_Warehouse_Modal").load("<?php echo base_url() ?>Driver_cntrl/driver_modal_warehouses_view/"+$(this).attr('data-id'),function(result)
    {
      $('#Driver_Warehouse_Modal').modal({show:true});
    });
});
  
$('body').on('click', '.driver_location_modal', function() 
{
    $("#Driver_Modal").load("<?php echo base_url() ?>Driver_cntrl/driver_modal_view/"+$(this).attr('data-id'),function(result)
    {
      $('#Driver_Modal').modal({show:true});
    });
});
  
function submit(name) 
{
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":name
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        $("#frm"+name).submit(); 
      }
    }
  }); 
}

function update_submit(name) 
{
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":name
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        $("#update_frm"+name).submit(); 
      }
    }
  }); 
}

function faulty_submit(name) 
{
 
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/faulty_order_detail",
    type: "POST",
    data: 
    {
      "id":name
    },
    success: function (data) 
    {
      
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        $("#faulty_frm"+name).submit(); 
      }
    }
  }); 
}

function faulty_update_submit(name) 
{
 
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/faulty_order_detail",
    type: "POST",
    data: 
    {
      "id":name
    },
    success: function (data) 
    {
      
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        $("#faulty_update_frm"+name).submit(); 
      }
    }
  }); 
}

function request_submit(name) 
{
 
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":name
    },
    success: function (data) 
    {
      
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        $("#frm_request"+name).submit(); 
      }
    }
  }); 
}

function delete_order(id)
{

  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":id
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        swal(
        {
          title: "Are you sure?",
          text: "want to delete orders!!",
          type: "input",
          showCancelButton: true,
          confirmButtonClass: "btn-success",
          confirmButtonText: "Yes",
          cancelButtonText: "No",
          closeOnConfirm: false,
          closeOnCancel: true,
          inputPlaceholder: "Remarks for order deleting",
        },
         function(inputValue) 
        { 
           if (inputValue === false) return false;
                if (inputValue === "") 
                {
                  swal.showInputError("You need to write something!");
                  return false
                }
         
            var order_id=$("#delete_id_"+id).val();
       
            $(".confirm").attr('disabled', 'disabled');

            $.ajax(
            {
              url: "<?php echo base_url(); ?>Order_cntrl/order_delete",
              type: "POST",
              data: 
              {
                "delete_id":order_id,
                "remark":inputValue,
              },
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
        
        });
      }
    }
  });
}

function driveruser_order_transfer_mdl(order_id,hospital_id,ward_id)
{
  /*alert(order_id);
  alert(hospital_id);
  alert(ward_id);*/
   $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":order_id
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        //alert($(""));
        var str=order_id+'_'+hospital_id+'_'+ward_id;
        $("#driveruser_order_transfer_mdl").load("<?php echo base_url() ?>Driver_cntrl/driveruser_order_transfer_modal_cntrl/"+str,function(result)
        {
          $('#driveruser_order_transfer_mdl').modal({show:true});
        });
      }
    }
  });
}
function transfer_status(x)
{
  if(x=="Reject")
  {
    return "Rejected";
  } 
  else if(x=="Cancel")
  {
    return "Cancelled";
  }
  else if(x=="Pending")
  {
    return "Pending";
  }
  else if(x=="Approved")
  {
    return "Approved";
  } 
}
function pickup_request(pickup_order_id)
{

 
  $.ajax({
    url: "<?php echo base_url(); ?>Admin_cntrl/view_order_detail",
    type: "POST",
    data: 
    {
      "id":pickup_order_id
    },
    success: function (data) 
    {
      if(data==0)
      {
        swal(
          {
            title: "Order Not Found!",
            type: "error",
            showConfirmButton: false,
            timer: 1500
          },
          function(isConfirm)
          {
            location.reload();
          }
        );
      }
      else
      {
        swal(
        {
            title: "Confirm lodge Pickup Request ?",
            text: "Are You Sure !!",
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
              $.ajax({url: "<?php echo base_url(); ?>Warduser_cntrl/pickup_order_request_cntrl",
                      type: "POST",
                      data: {"Order_id":pickup_order_id},
                              
                      success: function (data) 
                      { 
                        if(data==1)
                        {
                          swal(
                          {
                            title: "You Can't Pickup This Order !",
                            text: "Transfer Request Registered.",
                            type: "error",
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Ok"
                          });
                        }
                        else
                        {
                          swal(
                          {
                            title: "Order Pickup Request Lodge!",
                            text: "Your Request is Completed",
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
                      error:function()
                      {
                        
                      }
                    });
            } 
        });
      }
    }
  });

}
function product_view_action(x)
{
   var y=x.split(",");
   if(y[1]=="Available")
   { 
     // Deleted Barcode == 1
     if(y[3]==1)
     {
       var action='<div ><a href="#" onclick="product_barcode_restored('+y[0]+')"><i class="fa fa-undo" aria-hidden="true"></i></a></div>';
     }
     else
     { 
       var action='<div ><a href="#" onclick="product_barcode_update('+y[0]+','+y[2]+')"><i class="fa fa-pencil"></i></a><a href="#" style="padding:5px;" onclick="product_barcode_removed('+y[0]+','+y[2]+')"><i class="fa fa-trash"></i></a></div>';
      }
   }
    else
    {
      var action='';
    } 
    return action;
}
function product_barcode_removed(product_item_id,used_qty)
{
   swal(
        {
          title: "Are you sure?",
          text: "want to delete this product!!",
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
          if(isConfirm) 
          {
             $.ajax(
            {
              url: "<?php echo base_url(); ?>Product_cntrl/Delete_Product_Barcode",
              type: "POST",
              data: 
              {
                "product_item_id":product_item_id,
                "used_qty":used_qty
              },
              success: function (data) 
              { 
                swal(
                {
                  title: "Deleted product!",
                  text: "Your product is Deleted !",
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
function product_barcode_restored(product_item_id)
{
    swal(
        {
          title: "Are you sure?",
          text: "want to restored this product!!",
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
          if(isConfirm) 
          {
             $.ajax(
            {
              url: "<?php echo base_url(); ?>Product_cntrl/Restore_Product_Barcode",
              type: "POST",
              data: 
              {
                "product_item_id":product_item_id,
              
              },
              success: function (data) 
              { 
                swal(
                {
                  title: "Restore Product!",
                  text: "Your Product is Restored !",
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
 function product_barcode_update(product_item_id,used_qty) 
{
   if(used_qty>=1)
   {
      swal(
                    {
                      title: "Product is already used in past order - You can't edit!!",
                      text: "",
                      type: "error",
                      confirmButtonClass: "btn-danger",
                      confirmButtonText: "Ok"
                    });
   }
   else
   {
        $("#update_product_barcode_modal").load("<?php echo base_url() ?>Product_cntrl/fetch_product_update_modal/"+product_item_id,function(result)
        {
           
            $("#update_product_barcode_modal").modal({show:true});

        }); 

   } 
}
</script>