<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Tournament extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MTournament']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function copyData() {
        $name = $this->input->post("name");
        $icon = $this->input->post("icon");
        $id = $this->input->post("id");
        $check = $this->MTournament->getOneBy(["tournament_id" => $id]);
        if(empty($check)) {
            $url = $icon;
            $nameFolder = 'assets/images/tournaments/'.$id.".png";
            file_put_contents($nameFolder, file_get_contents($url));
            $data = [
                "name" => $name,
                "tournament_id" => $id,
                "icon" => $nameFolder
            ];
            $this->MTournament->insert($data);
        }
        echo json_encode(["success" => true]);
    }
}
