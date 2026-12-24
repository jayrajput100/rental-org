<!DOCTYPE html >
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>JB Medical :  Order Agreement Report</title>
<style>
.body {
	font-family: 'Proxima Nova', sans-serif;
	font-size:6px;
}
.table-bordered {
	border: 1px solid #eceeef;
}
.table {
	width: 100%;
	max-width: 100%;
	margin-bottom: 1rem;
	border-collapse: collapse;
}
.table thead th {
	border-bottom: none;
	padding-top: 10px;
	padding-bottom: 9px;
	background: #d8e2e7;
	font-weight: bold;
}
.table td, .table th {
	vertical-align: middle;
	border-top-color: #d8e2e7;
	padding: 5px 5px 5px;
}
.table-bordered td, .table-bordered th {
	border: 1px solid #eceeef;
}
</style>
</head>
<body>
 
<div style="border:1px solid #ccc;border-radius:3mm; padding: 10px">
  <table width="100%" border="0">
    <tr>
      <td ><strong>Receipt of Rental Agreement for</strong></td>
      <td style="text-align:right"><strong>Order No:</strong>
        <?php  echo $order_detail[0]['id']; ?></td>
    </tr>
  </table>
  <table width="100%"  class="table table-bordered">
    <thead>
      <tr>
        <th style="text-align:left">#</th>
        <th style="text-align:left">Item</th>
        <th style="text-align:left">Serial No. / Barcode</th>
      
        <th style="text-align:center">Qty</th>
       
      </tr>
    </thead>
    <tbody>
      <?php 
    
       $i=1;
	   $unit_rent ='';

       foreach ($order_detail[0]['order_item'] as $key => $value)
         { 
          
       $unit_rent =  $value['rent_cost']/$value['product_qty'] ;
	  
          ?>
      <tr>
        <td><?php echo $i++ ?></td>
        <td><?php echo $value['product_name'] ?></td>
        <td><?php echo $value['product_barcode'] ?></td>
     
        <td style="text-align:center"><?php echo $value['product_qty'] ?></td>
       
      </tr>
      <?php }   ?>
     
    </tbody>
  </table>
  <?php
           
           $createDate = new DateTime($order_detail[0]['order_created_datetime']);
           $date1 = $createDate->format('Y-m-d');
           $date1 = new DateTime($date1);
           $createDate1 = new DateTime($order_detail[0]['order_deliver_datetime']);
           $date2 = $createDate1->format('Y-m-d');
           $date2 = new DateTime($date2); 
           
           $days  = $date2->diff($date1)->format('%a');
           //echo '<center>Minimal Rental Periods:<u>'. $date1.'-'.$date2.'</u></center>';
           
     ?>
  <p> Client: <strong><?php echo $order_detail[0]['hospital_name'] ?></strong> <br>
    Acknowledgement  receipt from JB Medical Equipment for the above item/s.<br>
    Ward: <strong><?php echo $order_detail[0]['hospital_ward_name'] ?></strong> | Address: <strong><?php echo $order_detail[0]['address'] ?></strong> <br> Bed No: <strong><?php echo $order_detail[0]['bed_name']?></strong> | MRN: <strong><?php echo $order_detail[0]['p_contactno']?></strong> | Patient's Name: <strong><?php echo $order_detail[0]['p_firstname'] .' '.$order_detail[0]['p_lastname'] ?></strong> </p>
  <p style="text-align:justify"> The rented item/s will be held by the client from JB Medical Equipment until this agreement is cancelled. Cancellation is by the client advising JB Medical Equipment that such item/s is no longer requiered. <br>
    The rental of the item/s will commence on the date of delivery as speciﬁ ed below on this rental agreement. </p>
  <p style="text-align:justify"> The rental fee to be paid by the client to JB Medical Equipment will be <strong>APC </strong> for
    <?php  foreach ($order_detail[0]['order_item'] as $key => $value)
         { 
     ?>
    <strong> <?php echo $value['product_name'] ?></strong>,
    <?php }   ?>
    <br>
    <br>
    Commencing on the <strong><?php echo date("d-m-Y H:i:s", strtotime($order_detail[0]['order_deliver_datetime'])); ?></strong> </p>
  <p style="text-align:justify"> Payment of rental to be made within seven days of invoice date from JB Medical Equipment. <br>
    <br>
    Terms and conditions of this rental agreement are as contained in the information memorandum relating to the rental of JB Medical Equipment dated 1st of May 2005 and copy of which has been handed by JB Medical Equipment to the client. </p>
  <table width="100%" border="0">
    <tr>
      <td width="42%">Representative:</td>
      <td width="6%">&nbsp;</td>
      <td width="42%">Received by:</td>
    </tr>
    <tr>
      <td width="42%"><strong>Name: </strong><?php echo $order_detail[0]['driver_name'] ?></td>
      <td width="6%">&nbsp;</td>
      <td width="42%"><strong>Name: </strong><?php echo $order_detail[0]['deliver_taken_person_name'] ?></td>
    </tr>
    <tr>
      <td width="42%"><img src="<?php echo $order_detail[0]['deliver_driver_signature'] ?>"  height="80px"/></td>
      <td width="6%">&nbsp;</td>
      <td width="42%"><img src="<?php echo $order_detail[0]['deliver_taken_person_signature'] ?>" height="80px" /></td>
    </tr>
    <tr>
      <td width="42%"><em>For or on behalf of JB Medical Equipment</em></td>
      <td width="6%">&nbsp;</td>
      <td width="42%"><em>For or on behalf of the client</em></td>
    </tr>
  </table>
  <br>
  <table width="100%" border="0">
    <tr>
      <td width="75%"><p style="text-align:left"> <strong>JB Medical Equipment PTY LTD</strong><br>
          ABN 18 114 865 520<br>
          Postal Address 4 Progress Circuit, Prestons  NSW 2170<br>
          Ph: 1300 788 182 | Web: www.jbmedical.com.au<br>
          Ph: (02) 8783 5511 | Fax: (02) 8783 5522 | Email: user@example.com<br>
          Head Office: 4 Progress Circuit,Prestons NSW 2170 </p></td>
      <td width="25%" style="text-align:right"><img  src="<?php echo base_url(); ?>asset/img/qac1.jpg" width="62px">
        <strong>International Standards
        Certifications</strong><br>
        Lic No: QAC/R61/0901 </td>
    </tr>
  </table>
</div>
</body>
