<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once "application/config/database.php";

$hook['pre_system'] [] = array(
        'class'    => 'ReplaceToken',
        'function' => 'fetch_key_data',
        'filename' => 'ReplaceToken.php',
        'filepath' => 'hooks',
        'params'   => array(
                    $db['default']['hostname'],
                                    $db['default']['username'],
                                    $db['default']['password'],
                                    $db['default']['database'],
                                    $db['default']['dbprefix'],
                                    )
);
$hook['pre_system'] [] = array(
        'class'    => 'ReplaceToken',
        'function' => 'fetch_secret_data',
        'filename' => 'ReplaceToken.php',
        'filepath' => 'hooks',
         'params'   => array(
                                    $db['default']['hostname'],
                                    $db['default']['username'],
                                    $db['default']['password'],
                                    $db['default']['database'],
                                    $db['default']['dbprefix'],
                                    )
);