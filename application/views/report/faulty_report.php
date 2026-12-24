<div class="page-content">
  <header class="page-content-header">
    <div class="tbl">
      <div class="tbl-row">
        <div class="tbl-cell col-lg-10">
          <h4>Faulty Report</h4>
        </div>
        <div class="tbl-cell col-lg-2"> </div>
      </div>
    </div>
  </header>
  <div class="container-fluid"> 
    <section class="card card-blue-fill">
      <form method="post" action ="<?php echo base_url();?>report/faulty_report" id="frm_submit">
        <a data-toggle="collapse"
                   data-parent="#accordion"
                   href="#collapseOne"
                   aria-expanded="true"
                   aria-controls="collapseOne" class="headerlink">
        <header class="card-header" role="tab" id="headingOne">Report<i class="font-icon font-icon-arrow-down"></i> </header>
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
                  <span class="input-group-addon"> <i class="font-icon font-icon-calend"></i> </span> </div>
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
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-success btn-block" id="submit">Generate</button>
          </div>
        </div>
      </form>
    </section>
    <section class="card card-blue-fill">
      <header class="card-header">List Drivers</header>
      <div class="card-block">
        <div class="table-responsive">
        <div class="exp_buttons" style="float:right;">    
          <a class="btn" href="#" data-toggle="modal" onClick="doExport('#faulty_report', {type: 'excel',fileName:'Faulty Repair Report',ignoreColumn:[4]});">  XLS </a>
          <a class="btn" href="#" data-toggle="modal" onClick="doExport('#faulty_report',{type: 'pdf',fileName:'Faulty Repair Report',ignoreColumn:[4],jspdf: {orientation: 'l',margins: {right: 10, left: 10, top: 40, bottom: 40},autotable: {styles: {fillColor: 'inherit',textColor: 'inherit',fillStyle: 'DF',lineColor: 200,lineWidth: 0.1},tableWidth: 'auto'}}});">PDF </a>
      </div>
      <br>
      <br>
      <table id="faulty_report" class="display table table-bordered" cellspacing="0" width="100%">
        <thead id="primary_head">
          <tr>
            <th>Product Name</th>
            <th>Product Barcode</th>
            <th>Category</th>
            <th>Date Modified</th>
            <th>Repair Detail</th>
          </tr>
        </thead>
        <tbody id="body_main">
          <tr>
            <td class="dataTables_empty">loading data from server</td>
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
    
    swal({
          title: "to date is smaller then from date!",
          type: "error",
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Ok"
        });    
  }
});
$('#from_date').daterangepicker(
{
  singleDatePicker: true,
  showDropdowns: true,
  locale: 
  {
    format:'<?php echo $date_format[0]['option_value']; ?>'
  },
  maxDate:current_value,
});
$('#to_date').daterangepicker(
{
  singleDatePicker: true,
  showDropdowns: true,
  locale: 
  {
    format:'<?php echo $date_format[0]['option_value']; ?>'
  },
  maxDate:current_value,
});

var oTable;

$(document).ready(function () 
{
  var from_date1 = $("#from_date").val();
  var from_date2 = moment(from_date1).format('YYYY-MM-DD');
  var from_date3 = " 00:00:00";
  var from_date = from_date2.concat(from_date3);

  var to_date1 = $("#to_date").val();
  var to_date2 = moment(to_date1).format('YYYY-MM-DD');
  var to_date3 = " 23:59:00";
  var to_date = to_date2.concat(to_date3);

  oTable =   $('#faulty_report').dataTable(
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
    
    orderCellsTop: true,
    fixedHeader: true,

    "oLanguage": 
    {
      "sProcessing": "<img src='<?= base_url() ?>asset/img/loaderIcon.gif'>",
      "deferLoading": 57,
    },
    
    'sAjaxSource': '<?php echo base_url() . 'Serverside_cntrl/fetch_report_faulty_product_admin'; ?>',

    'fnServerParams': function ( aoData ) 
    {
      aoData.push(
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
      'fnRowCallback': function (nRow, aData, iDisplayIndex) 
      {
        var oSettings = oTable.fnSettings();
        nRow.id = aData[0];
        nRow.className = "product_link";
      },
      "fnCreatedRow": function( nRow, aData, iDataIndex ) 
      {
        var html=get_dyna_tbl(aData[4]);
        
        var type=html.split(',');

        if ( aData[4] !=null )
        { 
          $('td:eq(4)', nRow).html(type);
       
          var j=4;
          
          for(var i=0;i<type.length -1;i++)
          {   
            $('td:eq('+j+')', nRow).after('<td>'+type[i]+'</td>');
            
            j++;
          } 
        }
      },
      "aoColumns":[
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": ''},
                  {"mRender": order_alldatetime},
                  {"mRender": '','sClass':"hide","bsearchable":false},
                  ],
    })
  });    

var get_gbl_json=[];


function get_dyna_tbl(x) 
{
  get_gbl_json.push(x);

  var jsonObj = x.slice(1, -1);
  
  var obj = $.parseJSON(jsonObj);

  var action='';

  var td1='';

  for(var prop in obj)
  {
    td1+=obj[prop]+",";
  }

  var type=td1.split(',');
  
  $('tbody tr td:eq(5)').append(type[0]);

  return td1;
}

$(window).load(function () 
{
  var uniqueNames = [];

  $.each(get_gbl_json, function(i, el)
  {
    if($.inArray(el, uniqueNames) === -1) uniqueNames.push(el);
  });
  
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
});
</script>

