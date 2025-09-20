<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Person extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['MPerson', 'MTournament', 'MPersonInfo', 'MTraits', 'MTraitPerson', 'MCountry', 'MNation', 'MTeam', 'MSkill', 'MLeague', 'Madmin']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->helper('cookie');
    }

    public function copyData()
    {
        $country = $this->MCountry->get([]);
        foreach ($country as $item) {
            // for($page = 4; $page < 100; $page++) {
            $slug = $this->slug($item["name"]);
            $this->MCountry->update($item["id"], ["slug" => $slug]);
            // $slug = $slug."-".$item["country_id"];
            // $url = "https://fo4s.com/fo4-team-color/spain-710?page=".$page;
            // $response = file_get_contents($url);
            // $data = json_decode($response, true);
            // foreach($data["result"] as $key => $dt) {
            //     $check = $this->MPerson->getOneBy(["person_id" => $dt["id"]]);
            //     $dt["person_id"] = $dt["id"];
            //     unset($dt["id"]);
            //     $dt["position"] = json_encode($dt["position"]);
            //     $dt["properties"] = json_encode($dt["properties"]);

            //     if(empty($check)) {
            //         $thumPath = "assets/images/persons/".$dt["person_id"].".png";
            //         $thumb = $dt["thumb"];
            //         file_put_contents($thumPath, file_get_contents($thumb));
            //         $dt["thumb"] = $thumPath;
            //         $this->MPerson->insert($dt);
            //         $urlNew = "https://fo4s.com/ajax?action=player_popup&id=".$dt["person_id"];
            //         $response = file_get_contents($urlNew);
            //         $dataNew = json_decode($response, true);
            //         unset($dataNew["id"]);
            //         $dataNew["general_stats"] = json_encode($dataNew["general_stats"]);
            //         $dataNew["properties"] = json_encode($dataNew["properties"]);
            //         $dataNew["person_id"] = $dt["person_id"];
            //         $checkNew = $this->MPersonInfo->getOneBy(["person_id" => $dt["person_id"]]);
            //         if(!$checkNew) {
            //             $this->MPersonInfo->insert($dataNew);
            //         }
            //     } else {
            //         // $url = "http://localhost:8002/?tab=".$dt["person_id"];
            //         // $response = file_get_contents($url);
            //         // var_dump($dt["person_id"]);die;
            //         // $this->MPerson->update($check ->id, ["position_items" => json_encode($position_items)]);
            //         // $this->MPerson->update($check ->id, $dt);
            //         // $urlNew = "https://fo4s.com/ajax?action=player_popup&id=".$dt["person_id"];
            //         // $response = file_get_contents($urlNew);
            //         // $dataNew = json_decode($response, true);
            //         // unset($dataNew["id"]);
            //         // $dataNew["general_stats"] = json_encode($dataNew["general_stats"]);
            //         // $dataNew["properties"] = json_encode($dataNew["properties"]);
            //         // $dataNew["person_id"] = $dt["person_id"];
            //         // $checkNew = $this->MPersonInfo->getOneBy(["person_id" => $dt["person_id"]]);
            //         // if(!$checkNew) {
            //         //     $this->MPersonInfo->insert($dataNew);
            //         // }
            //     }
            // }
            // }
        }
    }

    public function update()
    {
        $position_items = $this->input->post("position_items");
        $id = $this->input->post("id");
        $person = $this->MPerson->getOneBy(["person_id" => $id]);
        $this->MPerson->update($person->id, ["position_items" => $position_items]);
    }

    public function apiList()
    {
        $limit = $this->input->post("limit");
        $page = $this->input->post("page");
        $lists = $this->MPerson->getList(["limit" => $limit, "offset" => 0]);
        // $list = [];
        // foreach($lists as $item) {
        //    $slug = $this->slug($item["name"]);
        //    $this->MPerson->update($item["id"], ["slug" => $slug]);
        // }
        echo json_encode(["data" => $lists]);
    }

    function slug($str)
    {
        $str = trim(mb_strtolower($str)); // Chuyển thành chữ thường

        // Danh sách ký tự có dấu và không dấu
        $unicode = [
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ'
        ];

        foreach ($unicode as $nonAccent => $accented) {
            $str = preg_replace("/($accented)/i", $nonAccent, $str);
        }

        $str = preg_replace('/[^a-z0-9-\s]/', '', $str); // Xóa ký tự đặc biệt
        $str = preg_replace('/[\s]+/', '-', $str); // Thay khoảng trắng bằng dấu "-"
        $str = trim($str, '-'); // Xóa dấu "-" thừa ở đầu và cuối

        return $str;
    }

    public function convertName($str)
    {
        $str = trim(mb_strtolower($str)); // Chuyển thành chữ thường

        // Danh sách ký tự có dấu và không dấu
        $unicode = [
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ'
        ];

        foreach ($unicode as $nonAccent => $accented) {
            $str = preg_replace("/($accented)/i", $nonAccent, $str);
        }

        return $str;
    }

    public function getHtml($personId)
    {
        $person = $this->MPerson->getOneBy(["person_id" => $personId]);
        $url = "https://fo4player.top/p" . $personId;
        $response = file_get_contents($url, true);
        $resArr = explode('<div class="d-lg-flex justify-content-between">', $response);
        $resArr2 = explode('<div id="thecomment" class="shadow block-border">', $resArr[1]);
        $position_items = $resArr2[0];
        echo $position_items;
    }

    public function detail($slug, $slug2)
    {
        $tournament = $this->MTournament->getOneBy(["slug" => $slug2]);
        if (!$tournament) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $person = $this->MPerson->getOneBy(["slug" => $slug, 'class_id' => $tournament->tournament_id]);
        if (!$person) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $person_id = $person->person_id;
        $person_info = $this->MPersonInfo->getOneBy(["person_id" => $person_id]);
        if (!empty($person->position)) {
            $person->position = !empty($person->position) ? json_decode($person->position, true) : [];
        }
        if (!empty($person->properties)) {
            $person->properties = json_decode($person->properties, true);
        }
        $data["person"] = $person;
        $data["person_info"] = $person_info;
        if (!$person || !$person_info) {

            set_status_header(404);
            return $this->load->view('errors/html/error_404');
            return redirect("/");
        }
        $traitPersons = $this->MTraitPerson->get(["person_id" => $person_id]);
        for ($i = 0; $i < count($traitPersons); $i++) {
            $traitPersons[$i]["trait"] = $this->MTraits->getOneBy(["traits_id" => $traitPersons[$i]["trait_id"]]);
        }
        $data["traitPersons"] = $traitPersons;
        $listPerson = $this->MPerson->get(["name" =>  $person->name]);
        for ($i = 0; $i < count($listPerson); $i++) {
            $listPerson[$i]["tournament"] = $this->MTournament->getOneBy(["tournament_id" => $listPerson[$i]["class_id"]]);
        }
        $data["tournament"] = $this->MTournament->getOneBy(["tournament_id" => $person->class_id]);
        $data["listPerson"] = $listPerson;
        $data["country"] = $country = $this->MCountry->getOneBy(["country_id" => $person->nation_id]);
        $person_info->build = $this->MPerson->getNameBuild($person_info->build_id);
        $person_info->fame = $this->MPerson->getNameFame($person_info->fame_id);
        $data["person_blog"] = $person_blog = $this->Madmin->get_by("person_name like '" . addslashes($person->name) . "'", "person_blog");
        $data['title'] = "Dữ liệu cầu thủ $person->name FO4 mùa thẻ " . $tournament->short_name . ": Thông tin cầu thủ, Chỉ số, Vị trí, Chỉ số ẩn";
        $data['meta_image'] = $person->thumb;
        $y = date("Y") - $person->bt_year;
        $data["year"] = $y;
        $data["description"] = "Xem ngay dữ liệu cầu thủ $person->name FO4 mùa $tournament->short_name: thông tin cơ bản, chỉ số, vị trí phù hợp, các mùa thẻ và lịch sử CLB của $person->name trong FC Online.";
        $data["keywords"] = $person_blog['keyword'];
        $data['canonical'] =full_path();
        $data["tab"] = 1;
        $data["index"] = 1;
        $this->load->view('front-end/person/detail', $data);
    } 

    public function showDetail()
    {
        $personId = $this->input->post("person_id");
        $person = $this->MPerson->getOneBy(["person_id" => $personId]);
        if (!$person) {
            echo "";
            die;
        }
        $person_id = $person->person_id;
        $person_info = $this->MPersonInfo->getOneBy(["person_id" => $person_id]);
        if (!empty($person->position)) {
            $person->position = !empty($person->position) ? json_decode($person->position, true) : [];
        }
        if (!empty($person->properties)) {
            $person->properties = json_decode($person->properties, true);
        }
        $data["person"] = $person;
        $data["person_info"] = $person_info;
        if (!$person || !$person_info) {

            set_status_header(404);
            return $this->load->view('errors/html/error_404');
            return redirect("/");
        }
        $traitPersons = $this->MTraitPerson->get(["person_id" => $person_id]);
        for ($i = 0; $i < count($traitPersons); $i++) {
            $traitPersons[$i]["trait"] = $this->MTraits->getOneBy(["traits_id" => $traitPersons[$i]["trait_id"]]);
        }
        $data["traitPersons"] = $traitPersons;
        $listPerson = $this->MPerson->get(["name" =>  $person->name]);
        for ($i = 0; $i < count($listPerson); $i++) {
            $listPerson[$i]["tournament"] = $this->MTournament->getOneBy(["tournament_id" => $listPerson[$i]["class_id"]]);
        }
        $data["tournament"] = $this->MTournament->getOneBy(["tournament_id" => $person->class_id]);
        $data["listPerson"] = $listPerson;
        $data["country"] = $country = $this->MCountry->getOneBy(["country_id" => $person->country_id]);
        $person_info->build = $this->MPerson->getNameBuild($person_info->build_id);
        $person_info->fame = $this->MPerson->getNameFame($person_info->fame_id);
        $data["person_blog"] = $person_blog = $this->Madmin->get_by("person_name like '" . addslashes($person->name) . "'", "person_blog");
        $data['title'] = "$person->name FO4: Chỉ số, vị trí, mùa thẻ, sự nghiệp cầu thủ FC Online";
        $data['meta_image'] = $person->thumb;
        $y = date("Y") - $person->bt_year;
        $data["year"] = $y;
        $data["description"] = "Cầu thủ $person->name FO4 ($person->bt_day tháng $person->bt_month năm $person->bt_year), $y tuổi, $person->name hiện đang là một cầu thủ vô cùng ấn tượng của Quốc gia $country->name được sử dụng trong FO4 (FC Online).";
        $data["keywords"] = $person_blog['keyword'];
        $data['canonical'] = full_path();
        $this->load->view('front-end/person/show_detail', $data);
    }

    public function updateTraitPerson()
    {
        $user_traits = $this->input->post("user_traits");
        $clb_infos = $this->input->post("clb_infos");
        $position_items = $this->input->post("position_items");
        $person_id = $this->input->post("person_id");
        $user_traits = json_decode($user_traits, true);
        foreach ($user_traits as $key => $value) {
            $person_id = $value["person_id"];
            $name = $value["name"];
            $icon = $value["icon"];
            $checkTrait = $this->MTraits->getOneBy(["name" => $name]);
            if (!empty($checkTrait)) {
                $checkExist = $this->MTraitPerson->getOneBy(["person_id" => $person_id, "trait_id" => $checkTrait->traits_id]);
                if (!$checkExist) {
                    $data = [
                        'person_id' =>  $person_id,
                        'trait_id' => $checkTrait->traits_id
                    ];
                    $this->MTraitPerson->insert($data);
                }
                $this->MTraits->update($checkTrait->id, ["icon" => $icon]);
            }
        }
        $bt_day = $this->input->post("bt_day");
        $bt_month = $this->input->post("bt_month");
        $bt_year = $this->input->post("bt_year");
        $person = $this->MPerson->getOneBy(["person_id" => $person_id]);
        $clb_infos =  json_decode($clb_infos, true);
        for ($i = 0; $i < count($clb_infos); $i++) {
            if ($clb_infos[$i]["img_url"]) {
                $url = $clb_infos[$i]["img_url"];
                $urls = str_replace("https://i.fo4player.top/property/club/", "", $url);
                $urls = explode('?', $urls);
                $name = $urls[0];
                $nameFolder = 'assets/images/clubs/' . $urls[0];
                if (!file_exists($nameFolder)) {
                    file_put_contents($nameFolder, file_get_contents($url));
                }
                $clb_infos[$i]["img_url"] = '/assets/images/clubs/' . $urls[0];
            }
        }
        $clb_infos = json_encode($clb_infos);
        $dataUpdate = [
            "clb_infos" => $clb_infos,
            "bt_day" => $bt_day,
            "bt_month" => $bt_month,
            "bt_year" => $bt_year,
            "bt_year" => $bt_year,
            "position_items" => $position_items
        ];
        $data = $this->MPerson->update($person->id, $dataUpdate);
        var_dump($person->id);
        die;
        // $thumb = $this->input->post("thumb");

        // if($thumb) {
        //     $url = $thumb;
        //     $thumbs = explode("/",$thumb);
        //     $name =  $thumbs[count($thumbs) - 1];
        //     $nameArr = explode("?",$name);
        //     $name = $nameArr[0];
        //     $thumb = 'assets/images/persons/'.$name;
        //     if(!file_exists($thumb)) {
        //         file_put_contents($thumb, file_get_contents($url));
        //     }
        //     // $thumb = "/".$thumb;
        //     // $this->MTournament->update($tournament->id, ["card_big" => $thumb]);
        // }
        // if($card) {
        //     $url = "https://fo4player.top".$card;
        //     $cards = explode("/",$card);
        //     $name =  $cards[count($cards) - 1];
        //     $nameArr = explode("?",$name);
        //     $name = $nameArr[0];
        //     $thumb = 'assets/images/cards/'.$name;
        //     if(!file_exists($thumb)) {
        //         file_put_contents($thumb, file_get_contents($url));
        //     }
        //     $thumb = "/".$thumb;
        //     $this->MTournament->update($tournament->id, ["card" => $thumb]);
        // }

        echo json_encode(["success" => true]);
    }

    public function search()
    {
        $request = $this->input->post();
        return  $this->getData($request);
    }

    public function getData($request)
    {
        $path = "assets/data/person.json";
        if ($request["is_person"]) {
            $path = "assets/data/person_2.json";
        }
        $ckPerson = file_get_contents($path);
        $dataArr = json_decode($ckPerson, true);
        //
        $person_show = $this->Madmin->query_sql("SELECT person_name FROM person_blog WHERE `index` = 1");
        $nameList = array_column($person_show, 'person_name');
        $filteredArr = [];
        $seenNames = [];

        foreach ($dataArr as $item) {
            if (in_array($item['name'], $nameList) && !in_array($item['name'], $seenNames)) {
                $filteredArr[] = $item;
                $seenNames[] = $item['name'];
            }
        }
        $dataArr = $filteredArr;
        $persons = [];
        $request["limit"] = $request["limit"] ? $request["limit"] : 100;
        $request["offset"] = $this->input->post("page") ? ($this->input->post('page') - 1) * $request["limit"] : 0;
        if (isset($request["person_id"])) {
          
            $person = $this->MPerson->getOneBy(["person_id" => $request["person_id"]]);
            if (!empty($person->position)) {
                $person->position = !empty($person->position) ? json_decode($person->position, true) : [];
            }
            if (!empty($person->properties)) {
                $person->properties = json_decode($person->properties, true);
            }
            $person->tournament = $this->MTournament->getOneBy(["tournament_id" => $person->class_id]);
            $person->country = $this->MCountry->getOneBy(["country_id" => $person->country_id]);
            $person->person_info = $this->MPersonInfo->getOneBy(["person_id" => $person->person_id]);
            $person->total_positions = $this->callPosition($person->position);
            echo json_encode(["data" => $person]);
            die;
        }

        if(isset($request['search_name'])) {
            $persons = $this->MPerson->get(["name" => $request["search_name"]]);
            for($i = 0; $i < count($persons); $i++) {
                $positions = json_decode($persons[$i]['position'], true);
                $postisonArr = [];
                foreach( $positions as $key => $value) {
                    $postisonArr[] = [
                        'name' => $key,
                        'value' => $value
                    ];
                }
                $persons[$i]['positions'] = $postisonArr;
                $persons[$i]['tournament'] = $this->MTournament->getOneBy(["tournament_id" =>  $persons[$i]['class_id']]);
            }
            $cauThuChinh = [];
            if(isset($request['person_ids']) && !empty($request['person_ids'])) {
                $person_ids = explode(',', $request['person_ids']);
                foreach($person_ids as $person_id) {
                    $person = $this->MPerson->getOneBy(["person_id" => $person_id]);
                    $positions = json_decode($person->position, true);
                    $postisonArr = [];
                    foreach( $positions as $key => $value) {
                        $postisonArr[] = [
                            'name' => $key,
                            'value' => $value
                        ];
                    }
                    $person->positions = $postisonArr;
                    $person->tournament = $this->MTournament->getOneBy(["tournament_id" =>  $person->class_id]);
                    $cauThuChinh[] = $person;
                }
            }
            echo json_encode(["data" => $persons, 'cauThuChinh' => $cauThuChinh]);
            die;
        }

        $dataSearch = $this->getSearchBy($dataArr, $request);
        for ($i = 0; $i < count($dataSearch); $i++) {
            if ($i >= $request["offset"] && $i < ($request["offset"] + $request["limit"])) {
                $dataSearch[$i]['tournament'] = $this->MTournament->getOneBy(["tournament_id" =>  $dataSearch[$i]['class_id']]);
                if (isset($dataSearch[$i]['tournament']) && !empty($dataSearch[$i]['tournament'])) {
                    $persons[] = $dataSearch[$i];
                }
            }
        }
       
        // $persons = $this->MPerson->getLit($request);
        // $total = $this->MPerson->getCount($request);
        // $dataId = [];
        for ($i = 0; $i < count($persons); $i++) {
            // $persons[$i]["person_info"] = $this->MPersonInfo->getOneBy(["person_id" => $persons[$i]["person_id"]]); 
            $persons[$i]["tournament"] = $this->MTournament->getOneBy(["tournament_id" => $persons[$i]["class_id"]]);
            // $country = $this->MCountry->getOneBy(["country_id" => $persons[$i]["nation_id"]]); 
            // $persons[$i]["country_name"] = $country->name;
        }
        $data["persons"] = $persons;
        if (isset($request['is_list'])) {
            return $data;
        }
        $total = count($dataSearch);

        $totalPage = ceil($total / $request["limit"]);
        $pageCurrent = $this->input->post("page") ? $this->input->post("page") : 1;
        $data["pageCurrent"] = $pageCurrent;
        $data["totalPage"] = $totalPage;
        // }
        if (isset($request["type"]) && $request["type"] == 'json') {
            echo json_encode(["data" => $data]);
        } else if (isset($request["is_person"])) {
            echo json_encode(["data" => $data]);
        } else if (isset($request["is_upgrade_card"])) {
            $this->load->view('front-end/card/box_show_person', $data);
        } else if (isset($request["is_buid_team"])) { 
            $this->load->view('front-end/person/show_search_person', $data);
        } else {
            $this->load->view('includes/box_show_person', $data);
        }
    }

    public function callPosition($positions) {
        $data = $positions;
        $fw_positions = ['st', 'cf', 'lw', 'rw', 'lf', 'rf'];
        $mf_positions = ['cm', 'cam', 'cdm', 'lm', 'rm'];
        $df_positions = ['cb', 'rb', 'lb', 'rwb', 'lwb', 'sw'];
        $fw_total = 0;
        $fw_count = 0;
        
        $mf_total = 0;
        $mf_count = 0;
        
        $df_total = 0;
        $df_count = 0;
   
        foreach ($data as $pos => $value) {
            if (in_array($pos, $fw_positions)) {
                $fw_total += $value;
                $fw_count++;
            } elseif (in_array($pos, $mf_positions)) {
                $mf_total += $value;
                $mf_count++;
            } elseif (in_array($pos, $df_positions)) {
                $df_total += $value;
                $df_count++;
            }
        }
        $fw = $fw_count > 0 ? round($fw_total / $fw_count) : 0;
        $mf = $mf_count > 0 ? round($mf_total / $mf_count) : 0;
        $df = $df_count > 0 ? round($df_total / $df_count) : 0;
        return [
            'fw' => $fw,
            'mf' => $mf,
            'df' => $df,
        ];
    }

    public function list()
    {
         $seo = $this->Madmin->get_by("id = 8", 'urls');
        $data["title"] = $seo['title'];
        $data["description"] = $seo['description'];
        $data["keywords"] = $seo['keyword'];
        $data["index"] = $seo['index'];
        $data["seo"] = $seo;
        $request['is_person'] = 1;
        $request['is_list'] = 1;
        $request['limit'] = 15;
        $data = $this->getData($request);
        $data["tab"] = 1;
        $data["cauthu"] = 1;
        $this->load->view('front-end/person/list', $data);
    }

    public function muathe($slug)
    {
        $request['is_person'] = 1;
        $request['is_list'] = 1;
        $tournament = $this->MTournament->getOneBy(['slug' => $slug]);
        
        if ($tournament == null) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $request['class_id'] = $tournament->tournament_id;
        $data = $this->getData($request);

        $count_peson = $this->Madmin->num_rows("class_id = $tournament->tournament_id ", 'persons');
        $list_persons = $this->Madmin->query_sql("SELECT p.name_sort, p.position, pi.ovr  FROM person_info AS pi INNER JOIN persons AS p ON pi.person_id = p.id  WHERE p.class_id = {$tournament->tournament_id} ORDER BY pi.ovr DESC LIMIT 5");
        $used_positions = [];
        $final_positions = [];      // Lưu vị trí cầu thủ

        foreach ($list_persons as $person) {
            $positions = json_decode($person['position'], true);
            if (!empty($positions)) {
                arsort($positions);
                foreach ($positions as $pos => $stat) {
                    if (!in_array($pos, $used_positions)) {
                        $used_positions[] = $pos;
                        $final_positions[] = $pos;
                        break;
                    }
                }
            }
        }
        $list_positions = implode(", ", $final_positions);
        $list__3_positions = implode(", ", array_slice($final_positions, 0, 3));
        $list_persons_min = $this->Madmin->query_sql("SELECT p.name_sort, p.position, pi.ovr  FROM person_info AS pi INNER JOIN persons AS p ON pi.person_id = p.id  WHERE p.class_id = {$tournament->tournament_id} ORDER BY pi.ovr ASC LIMIT 5");
        $list_name_persons = array_slice(array_column($list_persons, 'name_sort'), 0, 2);
        $data['list_name_persons'] = implode(", ", array_column($list_persons, 'name_sort'));
        $data['ovr_max'] = $list_persons[0]['ovr'] ?? 0;
        $data['ovr_min'] = $list_persons_min[0]['ovr'] ?? 0;
        $data['count_peson'] = $count_peson;
        $data['list_positions'] = $list_positions;
        $data['list__3_positions'] = $list__3_positions;
        $data["canonical"] = full_path();
        $data["tab"] = 1;
        $data["index"] = 1;
        $data["muathe"] = 1;
        $data["title"] = "$tournament->name FO4: Danh sách cầu thủ $tournament->name dữ liệu mới nhất";
        $data["class_id"] = $tournament->tournament_id;
        $data["tournament"] = $tournament;
        $data["description"] = "$tournament->name FO4 với đầy đủ dữ liệu cầu thủ. Danh sách $count_peson cầu thủ trong mùa $tournament->short_name FO4: $list_name_persons,...";
        $this->load->view('front-end/person/list', $data);
    }

    public function teamColor($slug) {
        $request['is_person'] = 0;
        $request['is_list'] = 1;
        $country = $this->MCountry->getOneBy(['slug' => $slug]);
        
        if ($country == null) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
        $request['country_id'] = $country->country_id;
        $data = $this->getData($request);

        $count_peson = $this->Madmin->num_rows("nation_id = $country->country_id ", 'persons');
        $list_persons = $this->Madmin->query_sql("SELECT p.name_sort, p.position, pi.ovr  FROM person_info AS pi INNER JOIN persons AS p ON pi.person_id = p.id  WHERE p.class_id = {$country->country_id} ORDER BY pi.ovr DESC LIMIT 5");
        $used_positions = [];
        $final_positions = [];      // Lưu vị trí cầu thủ

        foreach ($list_persons as $person) {
            $positions = json_decode($person['position'], true);
            if (!empty($positions)) {
                arsort($positions);
                foreach ($positions as $pos => $stat) {
                    if (!in_array($pos, $used_positions)) {
                        $used_positions[] = $pos;
                        $final_positions[] = $pos;
                        break;
                    }
                }
            }
        }
        $list_positions = implode(", ", $final_positions);
        $list__3_positions = implode(", ", array_slice($final_positions, 0, 3));
        $list_persons_min = $this->Madmin->query_sql("SELECT p.name_sort, p.position, pi.ovr  FROM person_info AS pi INNER JOIN persons AS p ON pi.person_id = p.id  WHERE p.class_id = {$country->country_id} ORDER BY pi.ovr ASC LIMIT 5");
        $list_name_persons = array_slice(array_column($list_persons, 'name_sort'), 0, 2);
        $data['list_name_persons'] = implode(", ", array_column($list_persons, 'name_sort'));
        $data['ovr_max'] = $list_persons[0]['ovr'] ?? 0;
        $data['ovr_min'] = $list_persons_min[0]['ovr'] ?? 0;
        $data['count_peson'] = $count_peson;
        $data['list_positions'] = $list_positions;
        $data['list__3_positions'] = $list__3_positions;
        $data["canonical"] = full_path();
        $data["tab"] = 1;
        $data["index"] = 1;
        $data["muathe"] = 1;
        $data["title"] = "$country->name FO4: Danh sách cầu thủ $country->name dữ liệu mới nhất";
        $data["country_id"] = $country->country_id;
        $data["country"] = $country;
        $data["description"] = "$country->name FO4 với đầy đủ dữ liệu cầu thủ. Danh sách $count_peson cầu thủ trong team $country->short_name FO4: $list_name_persons,...";
        $this->load->view('front-end/person/list', $data);
    }

    public function taxCaculator()
    {
        $data = [];
        $data["tab"] = 6;
         $seo = $this->Madmin->get_by("id = 5", 'urls');
        $data["title"] = $seo['title'];
        $data["description"] = $seo['description'];
        $data["keywords"] = $seo['keyword'];
        $data["index"] = $seo['index'];
        $data["seo"] = $seo;
        $data['canonical'] = full_path();
        $this->load->view('front-end/person/tax_caculator', $data);
    }
    function getSearchBy($data, $request)
    {
        $dataNew = [];
        
        for ($i = 0; $i < count($data); $i++) {
            if ($request["position"] != "") {
                $properties = $data[$i]["properties"];
                if (count($properties) == 0 || $properties[0]["name"] != $request["position"]) {
                    continue;
                }
            }
            if ($request["country_id"] > 0) {
                if ($data[$i]["club_id"] != $request["country_id"] && $data[$i]["nation_id"] != $request["country_id"]) {
                    continue;
                }
            }
            if (!$this->checkExistPosition($request, $data[$i]["properties"], $data[$i]["position"])) {
                continue;
            }

            if (!$this->checkExistClassID($request, $data[$i]["class_id"])) {
                continue;
            }
            if ($this->checkExistUser($request,  $data[$i]["person_id"])) {
                continue;
            }
            if (isset($request["search_name"])) { 
                if ($request['search_name'] != $data[$i]["name"]) { 
                    continue;
                }
            }
            if (isset($request['q']) && !empty($request['q'])) {
                $name = $data[$i]["name"];
                $slug = $this->convertName($name);
                $slug2 = $this->convertName($request['q']);
                if ($this->contains($slug2, $slug)) {
                    $dataNew[] = $data[$i];
                }
            } else if (isset($request['person_id'])) {
                if ($request['person_id'] == $data[$i]["person_id"]) {
                    $dataNew[] = $data[$i];
                }
            } else {
                $dataNew[] = $data[$i];
            }
        }
        return $dataNew;
    }

    function checkExistClassID($request, $class_id) {
        if($request["class"] && count($request["class"]) > 0) {
            if(in_array($class_id, $request["class"])) {
                return true;
            }
            return false;
        }
        return true;
    }

    function checkExistPosition($request, $properties, $position = [])
    {
        if ($request["positions"] != "") {
            $postions = explode(",", $request["positions"]);
            if (count($postions) > 0) {
                foreach ($postions as $key => $value) {
                    if ($value == $properties[0]["name"]) {
                        return true;
                    }
                }
                return false;
            }
        } else if($request["pos"] && count($request["pos"]) > 0) {
            foreach($position as $key => $value) {
                if(in_array( $key, $request["pos"])) {
                    return true;
                }
            }
            return false;
        }
        return true;
    }

    function checkExistPersonName($data, $name)
    {
        if (!empty($data)) {
            for ($i = 0; $i < count($data); $i++) {
                if ($data[$i]['name'] == $name) {
                    return true;
                }
            }
        }
        return false;
    }

    function checkExistUser($request, $personId)
    {
        $personIds = json_decode($request["person_ids"], true);
        if (!empty($personIds)) {
            for ($i = 0; $i < count($personIds); $i++) {
                if ($personIds[$i] == $personId) {
                    return true;
                }
            }
        }
        return false;
    }

    function contains($needle, $haystack)
    {
        return strpos($haystack, $needle) !== false;
    }

    public function exportDataTableUser()
    {
        set_time_limit(0);
        $listPerson = [];
        for ($page = 1; $page < 46; $page++) {
            $offset = ($page - 1) * 1000;
            $persons = $this->MPerson->getList(["limit" => 1000, "offset" => $offset]);
            for ($i = 0; $i < count($persons); $i++) {
                // if($this->checkExistPersonName($listPerson, $persons[$i]["name"])) {
                //     continue;
                // }
                $person_info = $this->MPersonInfo->getOneBy(["person_id" => $persons[$i]["person_id"]]);
                if (!$person_info) {
                    continue;
                }
                $country = $this->MCountry->getOneBy(["country_id" => $persons[$i]["nation_id"]]);
                $dataPeson = [
                    "person_id" => $persons[$i]["person_id"],
                    "position" => json_decode($persons[$i]["position"], true),
                    "general_stats" => $person_info->general_stats,
                    "name" => $persons[$i]["name"],
                    "slug" => $persons[$i]["slug"],
                    "col1" => $persons[$i]["col1"],
                    "col2" => $persons[$i]["col2"],
                    "country_name" => $country->name,
                    "col3" => $persons[$i]["col3"],
                    "height" => $person_info->height,
                    "skill" => $person_info->skill,
                    "weight" => $person_info->weight,
                    "ovr" => $persons[$i]["ovr"],
                    "pay" => $persons[$i]["pay"],
                    "bt_month" => $persons[$i]["bt_month"],
                    "bt_day" => $persons[$i]["bt_day"],
                    "bt_year" => $persons[$i]["bt_year"],
                    "properties" => json_decode($persons[$i]["properties"], true),
                    "nation_id" => $persons[$i]["nation_id"],
                    "club_id" => $persons[$i]["club_id"],
                    "class_id" => $persons[$i]["class_id"],
                ];
                $listPerson[] = $dataPeson;
            }
        }
        $dataPerson = json_encode($listPerson);
        $path = "assets/data/person.json";
        file_put_contents($path, $dataPerson);
    }

    public function getBoxSearch()
    {
        $data['tournaments'] = $this->MTournament->get([]);
        $data['skills'] = $this->MSkill->get([]);
        $data['nations'] = $this->MNation->get([]);
        $data['league'] = $this->MLeague->get([]);
        $data['countries'] = $this->MCountry->get([]);
        $data['teams'] = $this->MTeam->get([]);
        $data['traits'] = $this->MTraits->get([]);
        $this->load->view('includes/search_value', $data);
    }

    public function buildTeam()
    {
        $data = [];
        $seo = $this->Madmin->get_by("id = 3", 'urls');
        $tournaments = $this->MTournament->get();
        $data["tournaments"] = $tournaments;
        $data["title"] = $seo['title'];
        $data["description"] = $seo['description'];
        $data["keywords"] = $seo['keyword'];
        $data["index"] = $seo['index'];
        $data["seo"] = $seo;
        $data['canonical'] = full_path();
        $data["tab"] = 2;
        $this->load->view('front-end/person/build_team', $data);
    }

    public function upgradeCard()
    {
        $request['page'] = 1;
        $request['is_upgrade_card'] = true;
        $request['limit'] = 20;
        $data = $this->getData($request);
        $seo = $this->Madmin->get_by("id = 4", 'urls');
        $data["title"] = $seo['title'];
        $data["description"] = $seo['description'];
        $data["keywords"] = $seo['keyword'];
        $data["index"] = $seo['index'];
        $data["seo"] = $seo;
        $data['canonical'] = full_path();
        $data["tab"] = 5;
        $this->load->view('front-end/card/upgrade_card', $data);
    }

    public function customCard()
    {
        $data = [];
        $data["tab"] = 6;
        $data['traits'] = $this->MTraits->get([]);
        $data['tournaments'] = $this->MTournament->get([]);
         $seo = $this->Madmin->get_by("id = 6", 'urls');
        $data["title"] = $seo['title'];
        $data["description"] = $seo['description'];
        $data["keywords"] = $seo['keyword'];
        $data["index"] = $seo['index'];
        $data["seo"] = $seo;
        $data['canonical'] = full_path();
        $this->load->view('front-end/person/custom_card', $data);
    }
}
