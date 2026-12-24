<?php
class AppController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $config = $this->db->get('config')->result();

        foreach ($config as $config_item)
        {
            //$this->config->set_item($config_item->name, $config_item->value);
             var_dump($config_item);
        }
    }

}