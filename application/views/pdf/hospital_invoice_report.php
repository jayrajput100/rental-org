<!DOCTYPE html >
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>JB Medical :  Order Agreement Report</title>
<style>
.body 
{
	font-family: 'Proxima Nova', sans-serif;
	font-size:6px;
}
.table-bordered 
{
	border: 1px solid #eceeef;
}
.table 
{
	width: 100%;
	max-width: 100%;
	margin-bottom: 1rem;
	border-collapse: collapse;
}
/*.table thead th */
.table thead th 
{
	border-bottom: none;
	padding-top: 10px;
	padding-bottom: 9px;
	background: #d8e2e7;
	font-weight: bold;
}
.table td, .table th 
{
	vertical-align: middle;
	border-top-color: #d8e2e7;
	padding: 5px 5px 5px;
}
.table-bordered td, .table-bordered th 
{
	border: 1px solid #eceeef;
}
</style>
</head>
<body>
<div style="border:1px solid #ccc;border-radius:3mm; padding: 10px">
	<table width="100%" border="0">
    <tr>
      <td>
      	<strong>Invoice To:</strong>
      	<br>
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
      </td>
      <td>
      	<strong>Invoice No:</strong>
      	<?php echo $invoice_detail[0]['invoice_no'] ?>
    		<br>
    		Date: <?php echo date("Y-m-d", strtotime($invoice_detail[0]['invoice_date'] )); ?>
    		<br>
    		Due Date:<?php echo date("Y-m-d", strtotime($invoice_detail[0]['invoice_duedate'] )); ?>
      </td>
    </tr>
  </table>
  <br>
  <br>
  <br>
  <table width="100%"  class="table table-bordered">
  	<thead>
			<tr>
				<th width="10">Order Number</th>
				<?php if($invoice_detail[0]['hospital_invoice_terms']=="H") { ?>
      	<th>Ward Name</th> <?php  } ?>   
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
		<tbody>
      <?php 
      $i=1;  
      foreach ($invoice_detail[0]['invoice_item'] as $key => $value) 
      { 
				$date2 = date_create($value['bill_duration_from']); 
				$date3 = date_create($value['bill_duration_to']);    
    	?>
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
	   	<?php  
	   	}	
	   	?>	
		</tbody>
  </table>
  <table width="100%">
  	<tr>
  		<td width="70%">
  			
  		</td>
  		<td width="30%">
  			<br>
  			<br>
  			Sub - Total amount: <b>$<?php echo $invoice_detail[0]['subtotal'] ?></b>
  			<br>
				Total Tax: <b>$<?php echo $invoice_detail[0]['r_tax_amount'] ?></b>
				<br>
				Grand Total: <span class="colored">$<?php echo $invoice_detail[0]['grand_total'] ?>
				<br>
  		</td>
  	</tr>
  </table>
  <br>
  <br>
  <br>
  <table width="100%" class="table table-bordered">
  	<tr>
  		<td colspan="2">
  			<strong>Terms and Conditions</strong>
				Thank you for your business. We do expect payment within 21 days, so please process this invoice within that time. There will be a 1.5% interest charge per month on late invoices.
  		</td>
  	</tr>
  </table>
</div>
</body>