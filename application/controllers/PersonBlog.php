<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class PersonBlog extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['MPost', 'MCategory','Madmin']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function form($id = 0) {
        $data['content'] = '/back-end/person_blog/form';
        $data['id'] = $id;
        $post = $this->input->post("post");
        if(!empty($post)) {
            $content = preg_replace('/(<[^>]+) id=".*?"/i', '$1', $post['content']);
            $post['content'] = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $content);
            if($id == 0) {
                $post['created_at'] = date('Y-m-d H:i:s');
            }
            $post['updated_at'] = date('Y-m-d H:i:s');
            try {
                if($id > 0) {
                    $this->Madmin->update("id = $id", $post,"person_blog");
                } else {
                    $this->Madmin->insert($post,'person_blog');
                }
                $this->sitemap();
                redirect('/admin/person_blog/form/'.$id);
            } catch(Exception $ex) {
               echo $ex;
               die;
            }
            
        }
        if($id > 0) {
            $post = $this->Madmin->get_by("id=$id", "person_blog");
            $data["post"] = $post;
        }
        $this->load->view('admin/index', $data);
    }

    function putFile($file, $folder, $name)
    {
        $time = time();
        if ($file['name'] !== "") {
            $ext = getExtensionFile($file['name']);
            if (empty($ext)) {
                return "";
            }
            $fileName = $time . $ext;
            $config['file_name'] = $fileName;
            $config['upload_path'] = $folder;
            $config['allowed_types'] = '*';
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if (!$this->upload->do_upload($name)) {
                $error = array('error' => $this->upload->display_errors());
            }
            return $config['upload_path'] . '/' . $fileName;
        }
        return "";
    }

    public function delete() {
        try {
            $id = $this->input->post("id");
            $this->MPost->delete($id);
            echo json_encode(["success" => true, "message" => "Xóa thành công"]);
        } catch(\Exception $ex) {
            echo json_encode(["success" => false, "message" => "Xóa thất bại"]);
        }
    }

    public function detail($slug) {
        $data['canonical'] = full_path();
        $post = $this->MPost->getOneBy(["slug" => $slug]);
        if(empty($post)) {
            
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
            redirect("/");
        }
        $list = $this->MPost->get([]);
        $data['title'] = $post->title;
        $data["description"] = $post->meta_des;
        $data["keyword"] = $post->keyword;
        $data['post'] = $post;
        $data['categories'] = $list;
        $this->load->view('front-end/person_blog/detail', $data);
    }

    public function index() {
        $data['title'] = "Danh sách bài viết";
        $data['list'] = $this->Madmin->query_sql("SELECT person_blog.*,persons.slug FROM person_blog INNER Join persons on person_blog.person_name = persons.name GROUP BY person_name ORDER BY person_name ASC");
        $data['content'] = '/back-end/person_blog/index';
        $this->load->view('admin/index', $data);
    }
    public function sitemap()
    {
        $sql = "SELECT persons.id,persons.name,persons.slug,person_blog.updated_at FROM persons INNER JOIN person_blog ON  person_blog.person_name = persons.name WHERE person_blog.index = 1 group by slug ORDER BY persons.id ASC ";
        $cate = $this->Madmin->query_sql($sql);
        $count = count($cate);
        $page = ceil($count / 400);
        for ($i = 1; $i <= $page; $i++) {
            $check_page = ($i - 1) * 400;
            $sql_limit = "SELECT persons.id,persons.name,persons.slug,person_blog.updated_at FROM persons INNER JOIN person_blog ON  person_blog.person_name = persons.name WHERE person_blog.index = 1 group by slug ORDER BY persons.id ASC  LIMIT {$check_page}, 400";
            $tag_limit = $this->Madmin->query_sql($sql_limit);
            $doc = new DOMDocument("1.0", "utf-8");
            $doc->formatOutput = true;
            $r = $doc->createElement("urlset");
            $r->setAttribute("xmlns", "http://www.sitemaps.org/schemas/sitemap/0.9");
            $doc->appendChild($r);
            foreach ($tag_limit as $val) {
                $url = $doc->createElement("url");
                $name = $doc->createElement("loc");
                $name->appendChild($doc->createTextNode(base_url()  .'cau-thu/'. $val['slug'].'.html'));
                $url->appendChild($name);
                $changefreq = $doc->createElement("changefreq");
                $changefreq->appendChild($doc->createTextNode('daily'));
                $url->appendChild($changefreq);
                $lastmod = $doc->createElement("lastmod");
                $lastmod->appendChild($doc->createTextNode(date('Y-m-d', strtotime($val['updated_at'])) . 'T07:24:06+00:00'));
                $url->appendChild($lastmod);
                $priority = $doc->createElement("priority");
                $priority->appendChild($doc->createTextNode('0.5'));
                $url->appendChild($priority);
                $r->appendChild($url);
            }
            $name = ($i == 1) ? '' : ("-".($i - 1));
            $name_file = 'cau_thu_fo4' . $name . ".xml";
            $doc->save($name_file);
            $date = date('Y-m-d', time());
            $sql_check = "SELECT * FROM sitemap  WHERE name = '$name_file' ";
            $row = $this->Madmin->query_sql_num($sql_check);
            if ($row == 0) {
                $data_insert = [
                    'name' => $name_file,
                    'time' => $date
                ];
                $insert = $this->Madmin->insert($data_insert, 'sitemap');
                //\/\/\/\/\/\/\/\\
                $sql = "SELECT * FROM sitemap";
                $sitemap = $this->Madmin->query_sql($sql);
                $doc = new DOMDocument("1.0", "utf-8");
                $doc->formatOutput = true;
                $doc->appendChild($doc->createProcessingInstruction('xml-stylesheet', 'type="text/xsl" href="https://niicolabs.org/assets/css/css_sitemap.xsl"'));
                $r = $doc->createElement("sitemapindex");
                $r->setAttribute("xmlns", "http://www.sitemaps.org/schemas/sitemap/0.9");
                $doc->appendChild($r);
                foreach ($sitemap as $key => $val) {
                    $url = $doc->createElement("sitemap");
                    $name = $doc->createElement("loc");
                    $name->appendChild($doc->createTextNode(base_url() . $val['name']));
                    $url->appendChild($name);
                    $lastmod = $doc->createElement("lastmod");
                    $lastmod->appendChild($doc->createTextNode($val['time'] . 'T17:28:31+07:00'));
                    $url->appendChild($lastmod);
                    $r->appendChild($url);
                }
                $doc->save("sitemap.xml");
            }
        }
    }
}
