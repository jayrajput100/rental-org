<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

include_once APPPATH.'/third_party/mpdf/mpdf.php';

class M_pdf 
{
  public $params;
  
  public $pdf;

  public function __construct($params)
  {   
  	if($params!=Null)
  	{  
      $this->params = $params;
      $this->pdf = new mPDF($params[0],$params[1],$params[2],$params[3],$params[4],$params[5],$params[6],$params[7],$params[8],$params[9],$params[10]);
  	}	
  	else
  	{
  		$this->pdf = new mPDF('','A4',0,'',5,5,5,5,9,9,'P');
  	}	
  }
}




