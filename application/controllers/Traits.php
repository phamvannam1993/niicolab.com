<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Traits extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MTraits']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function copyData() {
        $name = $this->input->post("name");
        $id = $this->input->post("id");
        $check = $this->MTraits->getOneBy(["traits_id" => $id]);
        if(empty($check) && !empty($name)) {
            $data = [
                "name" => $name,
                "traits_id" => $id,
            ];
            $this->MTraits->insert($data);
        }
        echo json_encode(["success" => true]);
    }
}
