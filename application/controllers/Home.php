<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
  /**
   * Index Page for this controller.
   *
   * Maps to the following URL
   * 		http://example.com/index.php/welcome
   *	- or -
   * 		http://example.com/index.php/welcome/index
   *	- or -
   * Since this controller is set as the default controller in
   * config/routes.php, it's displayed at http://example.com/
   *
   * So any other public methods not prefixed with an underscore will
   * map to /index.php/welcome/<method_name>
   * @see https://codeigniter.com/userguide3/general/urls.html
   */
  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->load->model(['MTournament', 'MSkill', 'MNation', 'MLeague', 'MTraits', 'MTeam', 'MCountry', 'MPerson', 'Madmin']);
    $this->load->helper(['url', 'func_helper', 'images']);
  }

  public function index()
  {
    $request = $this->input->get();
    $request["limit"] = 0;
    $request["start"] = 0;
    $persons = [];
    for ($i = 0; $i < count($persons); $i++) {
      $persons[$i]["position"] = json_decode($persons[$i]["position"], true);
      $persons[$i]["properties"] = json_decode($persons[$i]["properties"], true);
    }
    $data["persons"] = $persons;
    // Fake POST sang controller1/search
    $postData = [
      'q' => '',
      'page' => 1,
      'positions' => [],
      'limit' => 20,
    ];
    $url = 'http://themes.niicolabs.org/Person/search';

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));

    $html = curl_exec($ch);
    curl_close($ch);

    $data['html_search'] = $html;


    $data['blog_new'] =  $this->Madmin->query_sql("SELECT title,alias FROM blogs where type = 1  ORDER BY updated_at DESC LIMIT 6");
    $seo = $this->Madmin->get_by("id = 1", 'urls');
    $data["title"] = $seo['title'];
    $data["description"] = $seo['description'];
    $data["keywords"] = $seo['keyword'];
    $data["index"] = $seo['index'];
    $data['meta_image'] = $seo['image'];
        $data['tags'] = $this->extractTagsFromContent($seo['content']);
    $data["seo"] = $seo;
    $data['canonical'] = base_url();
    $data["tab"] = 0;
    $this->load->view('index', $data);
  }

function extractTagsFromContent($htmlContent) {
	$dom = new DOMDocument();
	libxml_use_internal_errors(true);
	$dom->loadHTML('<?xml encoding="utf-8" ?>' . $htmlContent);
	libxml_clear_errors();

	$tags = [];
	$headings = ['h2'];
	$texts = [];
	foreach ($headings as $heading) {
		foreach ($dom->getElementsByTagName($heading) as $node) {
			$text = trim($node->textContent);
			if (!empty($text)) {
				$id = strtolower(str_replace(' ', '-', $text)); // Tạo ID duy nhất
				if(!in_array($texts, $texts)) {
					$tags[] = [
						'id' => $id,
						'title' => $text,
					];
					$texts[] = $text;
				}
			}
		}
	}

	return $tags;
}  
  public function detail($slug)
  {
    $page = $this->Madmin->query_sql_row("SELECT * FROM blogs WHERE type = 1 AND alias = '$slug' ");
    if (!$page) {

      set_status_header(410);
      return $this->load->view('errors/html/error_404');
      return redirect('/');
    }
    $data['pages'] = $page;
    $data['index'] = $page['index_blog'];
    $data['canonical'] = base_url($page['alias']);
    $data['meta_image'] = $page['image'];
    $data['title'] = $page['meta_title'];
    $data['description'] = $page['meta_des'];
    $data['keywords'] = $page['meta_key'];
    $this->load->view('front-end/blogs/page', $data);
  }
  public function author($alias)
  {
    $author = $this->Madmin->get_by(['alias' => $alias], 'admin');
    if ($author == null) {
      set_status_header(410);
      return $this->load->view('errors/html/error_404');
    } else {
      if ($_SERVER['REQUEST_URI'] != '/author/' . $author['alias'] . '.html') {
        redirect('/author/' . $author['alias'] . '.html', 'location', 301);
      }
      $data['author'] = $author;
      $data['title'] = $author['title'];
      $data['description'] = $author['meta_des'];
      $data['keywords'] = $author['name'];
      $data['meta_image'] = $author['image'];
      $data['index'] = 1;
      $data['canonical'] = base_url('author/' . $author['alias'] . '.html');
      return $this->load->view('front-end/author/index', $data);
    }
  }
}
