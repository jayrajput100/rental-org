<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class ReplaceToken 
{
  public function fetch_key_data($params)
  {
     global $SECRET_KEY;
     $conn=new mysqli($params[0], $params[1], $params[2],$params[3]);
     $query=mysqli_query($conn,"select * from option_tbl where option_name='Xero Consumer Key'");
     $routes = array();
        while ($route = mysqli_fetch_array($query, MYSQLI_ASSOC)) {
           $routes[$route['option_name']] = $route['option_value'];
        }
        $SECRET_KEY = $routes;
      
  }

 public function fetch_secret_data($params)
 {
     global $SECRET_VALUE;
     $conn=new mysqli($params[0], $params[1], $params[2],$params[3]);
     $query=mysqli_query($conn,"select * from option_tbl where option_name='Xero Consumer Secret'");
     $routes1 = array();
     while ($route1 = mysqli_fetch_array($query, MYSQLI_ASSOC)) {
           $routes1[$route1['option_name']] = $route1['option_value'];
        }
        $SECRET_VALUE = $routes1;
 }
  

} 
