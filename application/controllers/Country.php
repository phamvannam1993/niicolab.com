<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Country extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['MCountry', 'MPerson','Madmin']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function copyData()
    {
        for ($i = 1000; $i < 2000; $i++) {
            $url = "https://fo4s.com/storage/property/club/club" . $i . ".png";
            if (file_get_contents($url)) {
                $thumb = 'assets/images/country/' . $i . ".png";
                if (!file_exists($thumb)) {
                    file_put_contents($thumb, file_get_contents($url));
                }
            }
        }

        // $name = $this->input->post("name");
        // $id = $this->input->post("id");
        // $url = $this->input->post("url");
        // $check = $this->MCountry->getOneBy(["country_id" => $id]);
        // if(empty($check) && !empty($name)) {
        //     $data = [
        //         "name" => $name,
        //         "country_id" => $id,
        //     ];
        //     $thumb = 'assets/images/country/'.$id.".png";
        //     if(!file_exists($thumb)) {
        //         file_put_contents($thumb, file_get_contents($url));
        //     }
        //     $this->MCountry->insert($data);
        //     echo json_encode(["success" => true]);
        // }
        // echo json_encode(["success" => false]);
    }

    public function list()
    {
        $data = [];
        $data["tab"] = 3;
        $seo = $this->Madmin->get_by("id = 2", 'urls');
        $data["title"] = $seo['title'];
        $data["description"] = $seo['description'];
        $data["keywords"] = $seo['keyword'];
        $data["index"] = $seo['index'];
        $data["seo"] = $seo;
        $data['canonical'] = full_path();
        $limit = 40;
        $pageCurrent = 1;
        $request["limit"] =  $limit;
        $request["offset"] = ($pageCurrent - 1) * $limit;
        $data["countries"] = $this->MCountry->get($request);
        $total = $this->MCountry->getCount($request);
        $totalPage = ceil($total / $request["limit"]);
        $data["pageCurrent"] = $pageCurrent;
        $data["totalPage"] = $totalPage;
        $this->load->view('front-end/country/list', $data);
    }

    public function search()
    {
        $request = $this->input->post();
        $limit = $this->input->post("limit") ? $this->input->post("limit") : 100;
        $pageCurrent = $this->input->post("page") ? $this->input->post("page") : 1;
        $request["limit"] =  $limit;
        $request["offset"] = ($pageCurrent - 1) * $limit;
        $data["countries"] = $this->MCountry->get($request);
        $total = $this->MCountry->getCount($request);
        $totalPage = ceil($total / $request["limit"]);
        $data["pageCurrent"] = $pageCurrent;
        $data["totalPage"] = $totalPage;
        $this->load->view('front-end/country/view_list_country', $data);
    }

    public function totalPerson()
    {
        $request = $this->input->post();
        $total = $this->MPerson->getCount(["club_id" => $request["id"]]);
        echo json_encode(["total" => $total]);
    }

    public function detail($slug)
    {
        set_status_header(404);
        return $this->load->view('errors/html/error_404');
        $data = [];
        $data["tab"] = 3;
        $country = $this->MCountry->getOneBy(["slug" => $slug]);
        if (empty($country)) {
            
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
            redirect("/");
        }
        $data["country_id"] = $country->country_id; 
        $data["title"] = $country->title;
        $data["description"] = $country->description;
        $data["keywords"] = $country->keyword;
        $data["index"] = $country->index;
        $data['canonical'] = full_path();
        $this->load->view('front-end/person/list', $data);
    }
}
