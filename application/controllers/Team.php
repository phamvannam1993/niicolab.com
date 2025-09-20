<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Team extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MBuildTeam']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function copyData() {
        $name = $this->input->post("name");
        $datas = $this->input->post("datas");
        $check = $this->MBuildTeam->getOneBy(['name' => $name]);
        if(empty($check) && !empty($name)) {
            $data = [
                "name" => $name,
                "datas" => $datas,
            ];
            $this->MBuildTeam->insert($data);
        }
        echo json_encode(["success" => true]);
    }

    public function getBuildTeam() {
        $name = $this->input->post("name");
        $result = $this->MBuildTeam->getOneBy(['name' => $name]);
        echo json_encode(["data" => $result]);
    }
}
