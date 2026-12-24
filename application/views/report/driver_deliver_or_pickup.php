<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-10">
          <h4>Driver Deliver & Pickup Report</h4>
        </div>
        <div class="tbl-cell col-lg-2">
        </div>
      </div>
    </div>
  </header>
  <div class="container-fluid">
  <section class="card card-blue-fill">
    <form method="post" action ="<?php echo base_url();?>report/delivery_or_pickup" id="frm_submit">
      <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="headerlink">
        <header class="card-header" role="tab" id="headingOne">
          Report
          <i class="font-icon font-icon-arrow-down"></i>
        </header>
      </a>
      <div id="" class="card-block panel-collapse" role="tabpanel" aria-labelledby="headingOne">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-4">
              <fieldset class="form-group">
                <div class="form-group required">
                  <label class="form-label">From Date</label>
                  <div class='input-group date'>
                    <input  type="text" name="from_date" id="from_date" class="form-control" onkeypress="date_only(event)" value="<?php echo isset($from_date)?$from_date:'' ?>">
                    <span class="input-group-addon"> <i class="font-icon font-icon-calend"></i> </span>
                  </div>
                </div>
              </fieldset>
            </div>
            <div class="col-lg-4">
              <fieldset class="form-group">
                <div class="form-group required">
                  <label class="form-label">To Date</label>
                  <div class='input-group date'>
                    <input  type="text" name="to_date" id="to_date" class="form-control" onkeypress="date_only(event)" value="<?php echo isset($to_date)?$to_date:'' ?>">
                    <span class="input-group-addon"> <i class="font-icon font-icon-calend"></i> </span> </div>
                </div>
              </fieldset>
            </div>
            <div class="col-lg-2">
              <fieldset class="form-group required">
                <label class="form-label">Select Type:</label>

                <select name="type" id="type" class="form-control">
                  <?php if($type=="All"){ ?>
                  <option value="All" selected>All</option>
                  <option value="1" >Delivery</option>
                  <option value="2" >Pickup</option>

                  <?php }elseif($type=="1") {?>
                  <option value="All" >All</option>
                  <option value="1" selected>Delivery</option>
                  <option value="2" >Pickup</option>

                  <?php  }elseif($type=="2"){ ?>
                   <option value="All" >All</option>
                  <option value="1" >Delivery</option>
                  <option value="2" selected>Pickup</option>

                  <?php }else{?>
                  <option value="All" selected>All</option>
                  <option value="1" >Delivery</option>
                  <option value="2" >Pickup</option>

                  <?php } ?>
                </select>
                
              </fieldset>
            </div>
            <div class="col-lg-2">
              <label class="form-label">&nbsp;</label>
              <button type="submit" class="btn btn-success btn-block" id="submit">Generate</button>
           </div>
          </div>
      </form>
    </section>
    <section class="card card-blue-fill">
      <header class="card-header">Driver Deliver & Pickup</header>
        <div class="card-block">
          <div class="table-responsive">
            <div class="exp_buttons" style="float:right;">    
              <a class="btn" href="#" data-toggle="modal" onClick="doExport('#delivery_or_pickup_report',{type: 'excel',fileName:'Driver Delivery & Pickup',ignoreColumn:[9,10,11,12]});">XLS</a>

              <a class="btn" href="#" data-toggle="modal" onClick="doExport('#delivery_or_pickup_report',{type: 'pdf',fileName:'Driver Delivery & Pickup',ignoreColumn:[9,10,11,12],jspdf: { orientation: 'l',margins: { right: 10, left: 10, top: 40, bottom: 40},autotable: { styles: {fillColor: 'inherit',textColor: 'inherit',fillStyle: 'DF',lineColor: 200,lineWidth: 0.1}, tableWidth: 'auto' } } });">PDF </a>
            </div>
          <br>
          <br>
          <table id="delivery_or_pickup_report" class="display table table-bordered" cellspacing="0" width="100%">
          <thead>
            <tr>
              <th>Order #</th>
              <th>Hospital Name</th>
              <th>Order DateTime</th>
              <th>Order Accepted DateTime</th>
              <th>Deliver/Pickup DateTime</th>
              <th>Driver Name</th>
              <th>Order Status</th>
            </tr>
          </thead>
          <thead class="filters">
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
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
$("#frm_submit").submit(function(e)
{
       var start_date=$("#from_date").val();
       var end_date=$("#to_date").val();
       if(end_date < start_date)
       { 
        e.preventDefault();
        swal(
            {
              title: "to date is smaller then from date!",
              type: "error",
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Ok"
            });    
       }
});
  $('#from_date').daterangepicker({
        singleDatePicker: true,
    showDropdowns: true,
    locale: 
    {
      format:'<?php echo $date_format[0]['option_value']; ?>'
    },
    maxDate:current_value,
        
      });
    $('#to_date').daterangepicker({
        singleDatePicker: true,
    showDropdowns: true,
    locale: 
    {
      format:'<?php echo $date_format[0]['option_value']; ?>'
    },
    maxDate:current_value,
        
      });
</script>

<script type="text/javascript">
var oTable;
$(document).ready(function () 
{
  var status_type=$("#type").val();

  var from_date1 = $("#from_date").val();
  var from_date2 = moment(from_date1).format('YYYY-MM-DD');
  var from_date3 = " 00:00:00";
  var from_date = from_date2.concat(from_date3);

  var to_date1 = $("#to_date").val();
  var to_date2 = moment(to_date1).format('YYYY-MM-DD');
  var to_date3 = " 23:59:00";
  var to_date = to_date2.concat(to_date3);

  var fin_status;
  if(status_type=='All')
  {
    fin_status='All';
  }  
  else if(status_type=='1')
  {
    fin_status='Delivery';
  }
  else if(status_type=='2')
  {
    fin_status='Pickup';
  }

  oTable =   $('#delivery_or_pickup_report').dataTable(
  {
    "sDom": 'lfrtipT',
    "aaSorting": [[0, "desc"]],
    "aLengthMenu":[[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
    'bProcessing': true, 
    "bServerside": true,
    "sPaginationType":'full_numbers',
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
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_report_driver_delivery_pickup_admin'; ?>',

    'fnServerParams': function ( aoData ) 
    {
      aoData.push(
        {"name": "status_type","value": fin_status},
        {"name": "from_date","value": from_date},
        {"name": "to_date","value": to_date}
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
                  {"mRender":order_alldatetime},
                  {"mRender": order_alldatetime},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''}
                  ],
    })
    .dtFilter([
      {column_number: 1, filter_default_label: "Hospital", filter_type: "text", data: []},
      {column_number: 2, filter_default_label: "Order Date", filter_type: "date", datepicker_type:"jquery-ui" ,date_format:"dd-mm-yyyy",  data: []},
      {column_number: 3, filter_default_label: "Accept Date", filter_type: "date", datepicker_type:"jquery-ui" ,date_format:"dd-mm-yyyy",  data: []},
      {column_number: 4, filter_default_label: "Deliver/Pickup", filter_type: "date", datepicker_type:"jquery-ui" ,date_format:"dd-mm-yyyy",  data: []},
      {column_number: 5, filter_default_label: "Driver", filter_type: "text", data: []},
      {column_number: 6, filter_default_label: "All",filter_type: "select", data: ['Delivery','Pickup'],filter_reset_button_text: false, style_class: 'select2'}
      ], "header")
  });    
</script>




