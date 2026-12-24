
<style>
 .hide_table
 {
	  display:none;
 }
</style>
<div class="page-content">
		<div class="container-fluid">
			<section class="card" id="printableArea">
				<header class="card-header card-header-lg">
					JB Medical Invoice
				</header>
				<div class="card-block invoice">
					<div class="row">
					
						<div class="col-lg-6 company-info">
							<div class="invoice-block">
								<h5>Invoice To:</h5>
								<div>
									Hospital Name:<?php echo $invoice_detail[0]['hospital_name'] ?>
									<br>
									Hospital Address :<?php echo $invoice_detail[0]['hospital_address'] ?>
									<br>
                	<?php if($invoice_detail[0]['hospital_invoice_terms']=="H") { ?>
                  Hospital Attn Name :<?php echo $invoice_detail[0]['hospital_attn_name'] ?>
                  <br>
                	<?php  } else { ?>
                  Wards Num Name :<?php echo $invoice_detail[0]['ward_nums_name'] ?>
                  <br>    
                  <?php  }	?>
								</div>
							</div>
						</div>
						<div class="col-lg-6 clearfix invoice-info">
							<div class="text-lg-right">
								<h5>INVOICE No:<?php echo $invoice_detail[0]['invoice_no'] ?></h5>
								<div>Date: <?php echo date("Y-m-d", strtotime($invoice_detail[0]['invoice_date'] )); ?></div>
								<div>Due Date:<?php echo date("Y-m-d", strtotime($invoice_detail[0]['invoice_duedate'] )); ?> </div>
								<div> </div>
							</div>
						</div>
					</div>
					<br>
					<div class="row table-details ">
						<div class="col-lg-12">
							<table class="table table-bordered table-responsive show_table">
								<thead>
									<tr>
										<th>Order Number</th>
										<?php if($invoice_detail[0]['hospital_invoice_terms']=="H") { ?>
                  	<th>Ward Name</th> <?php } ?>   
                    <th>Patients Name</th>
                    <th>MRN</th>
                    <th>Start Date</th>
                    <th>Finish Date</th>
										<th>Item Name</th>
										<th>Item Code</th>
										<th>Days</th>
										<th>Price</th>
										<th>Total</th>
									</tr>
								</thead>
								<?php 
						      $i=1;  
						      foreach ($invoice_detail[0]['invoice_item'] as $key => $value) 
						      { 
										$date2 = date_create($value['bill_duration_from']); 
										$date3 = date_create($value['bill_duration_to']);    
					      	?>
								<tbody>
						      
					      	<tr>
										<td><?php echo $value['order_id']; ?></td>
										<?php 
										if($invoice_detail[0]['hospital_invoice_terms']=="H") { ?>
                    <td><?php echo $value['hospital_ward_name']; ?></td> <?php } ?>
										<td><?php echo $value['patient_name']; ?></td>
										<td><?php echo $value['patient_mrn_number'] ;?></td>
										<td><?php echo date_format($date2,"d/m/Y") ?></td>
										<td><?php echo date_format($date3,"d/m/Y") ?></td>
										<td><?php echo $value['product_name']; ?></td>
										<td><?php echo $value['product_barcode'] ?></td>
										<td><?php echo $value['rent_days']; ?></td>
										<td><?php echo  $value['product_price'] ; ?></td>
										<td><?php echo  $value['product_subtotal'];?></td>
									</tr>
							   
								</tbody>
								<?php  
							   	}	
							   	?>	
							</table>

							<table class="table-bordered table-responsive hide_table">
								<thead>
									<tr>
										<th style="padding:5px;">Order Number</th>
										<?php if($invoice_detail[0]['hospital_invoice_terms']=="H") { ?>
                  	<th style="padding:5px;">Ward Name</th> <?php } ?>   
                    <th style="padding:5px;">Patients Name</th>
                    <th style="padding:5px;">MRN</th>
                    <th style="padding:5px;">Start Date</th>
                    <th style="padding:5px;">Finish Date</th>
										<th style="padding:5px;">Item Name</th>
										<th style="padding:5px;">Item Code</th>
										<th style="padding:5px;">Days</th>
										<th style="padding:5px;">Price</th>
										<th style="padding:5px;">Total</th>
									</tr>
								</thead>
								<?php 
						      $i=1;  
						      foreach ($invoice_detail[0]['invoice_item'] as $key => $value) 
						      { 
										$date2 = date_create($value['bill_duration_from']); 
										$date3 = date_create($value['bill_duration_to']);    
					      	?>
								<tbody>
						      
					      	<tr>
										<td style="padding:5px;"><?php echo $value['order_id']; ?></td>
										<?php 
										if($invoice_detail[0]['hospital_invoice_terms']=="H") { ?>
                    <td style="padding:5px;"><?php echo $value['hospital_ward_name']; ?></td> <?php } ?>
										<td style="padding:5px;"><?php echo $value['patient_name']; ?></td>
										<td style="padding:5px;"><?php echo $value['patient_mrn_number'] ;?></td>
										<td style="padding:5px;"><?php echo date_format($date2,"d/m/Y") ?></td>
										<td style="padding:5px;"><?php echo date_format($date3,"d/m/Y") ?></td>
										<td style="padding:5px;"><?php echo $value['product_name']; ?></td>
										<td style="padding:5px;"><?php echo $value['product_barcode'] ?></td>
										<td style="padding:5px;"><?php echo $value['rent_days']; ?></td>
										<td style="padding:5px;"><?php echo  $value['product_price'] ; ?></td>
										<td style="padding:5px;"><?php echo  $value['product_subtotal'];?></td>
									</tr>
							   
								</tbody>
								<?php  
							   	}	
							   	?>	
							</table>
						</div>
					</div>
					<br>
					<div class="row">
						<div class="col-lg-9 terms-and-conditions">
							<strong>Terms and Conditions</strong>
							Thank you for your business. We do expect payment within 21 days, so please process this invoice within that time. There will be a 1.5% interest charge per month on late invoices.
						</div>
						<div class="col-lg-3 clearfix">
							<div class="total-amount">
								<div>Sub - Total amount: <b>$<?php echo $invoice_detail[0]['subtotal'] ?></b></div>
								<div>Total Tax: <b>$<?php echo $invoice_detail[0]['r_tax_amount'] ?></b></div>
								<div>Grand Total: <span class="colored">$<?php echo $invoice_detail[0]['grand_total'] ?></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			
			<div class="actions">
				<button class="btn btn-rounded btn-inline no-print">Send</button>
				<button class="btn btn-inline btn-secondary btn-rounded no-print" onclick="printDiv('printableArea')">Print</button>
				<button class="btn btn-rounded btn-inline no-print" onclick="SavePdf()">SavePdf</button>
			</div>
		</div>
	</div>
<?php $this->load->view('layout/admin_js.php'); ?>
<script>
function printDiv(divName) 
{

	$('table.hide_table').show();
	$('table.show_table').hide();
   setTimeout(function() {
	    $('table.show_table').show();
			$('table.hide_table').hide();
   },0);

	var printContents = document.getElementById(divName).innerHTML;
	
	var originalContents = document.body.innerHTML;

	document.body.innerHTML = printContents;

	window.print();

	document.body.innerHTML = originalContents;

    location.reload();
}

function SavePdf()
{

	var hosp_invoice_id='<?php print_r($hospital_invoice_id); ?>';
	var inputs="<input type='hidden' name='hosp_invoice_id' value='<?php print_r($hospital_invoice_id); ?>' />'";
	var url="<?php echo base_url();?>Hospital_cntrl/hospital_invoice_pdf_export";
   $('<form action="'+ url +'" method="post">'+inputs+'</form>')
    .appendTo('body').submit().remove();
}
</script>