<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

 $ci=& get_instance();
 $ci->load->library('session');

 global $SECRET_KEY;
 global $SECRET_VALUE;
 if(!empty($SECRET_KEY)) $secret_key = $SECRET_KEY;
 if(!empty($SECRET_VALUE)) $secret_value = $SECRET_VALUE;

 $config = array(
	'consumer'	=> array(
	'key'		=>isset($secret_key)?$SECRET_KEY['Xero Consumer Key']:'',
	'secret'	=>isset($secret_value)?$SECRET_VALUE['Xero Consumer Secret']:'',
    ),
    'certs'		=> array(
	'private'  	=> APPPATH.'certs/privatekey.pem',
	'public'  	=> APPPATH.'certs/publickey.cer'
    ),
    'format'    => 'xml'
 );