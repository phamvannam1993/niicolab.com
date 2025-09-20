<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Database extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model('MCategory');
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function exportDB() {
        $this->load->dbutil();
        $this->load->dbutil();
        $this->load->helper('file');
        // Export chỉ một bảng (thay your_table_name bằng bảng của bạn)
        $prefs = array(
            'tables'    => array('tournaments'), // Xuất bảng cụ thể
            'format'    => 'txt', // Định dạng text SQL
            'add_drop'  => TRUE, // Thêm câu lệnh DROP TABLE IF EXISTS
            'add_insert'=> TRUE, // Thêm câu INSERT INTO
            'newline'   => "\n"  // Xuống dòng
        );

        $backup = $this->dbutil->backup($prefs); // Tạo backup SQL

        // Tạo file SQL và tải xuống
        $filename = 'tournaments.sql';
        $this->load->helper('download');
        force_download($filename, $backup); 
    }
}
