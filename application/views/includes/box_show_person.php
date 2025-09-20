<div class="responsive-table">
    <table class="table table-striped table-players">
        <thead>
            <tr>
                <th class="stt ">STT</th>
                <!-- <th class="photo"></th> -->
                <th class="name">Cầu thủ</th>
                <th class="flag  m-hidden">Quốc gia</th>
                <th class="ratings  m-hidden">Chỉ số</th>
                <th class="positions  m-hidden">Vị trí</th>
                <th class="positions bt-hidden m-hidden">Tốc độ</th>
                <th class="positions bt-hidden m-hidden">Thể lực</th>
                <th class="positions bt-hidden m-hidden">Sức mạnh</th>
                <th class="age bt-hidden">Năm sinh</th>
                <th class="logo m-hidden">CLB</th>
                <th class="logo th-add-person"></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($persons as $key=> $person) { 
            $position = $person["position"];
            $propertie = $person["properties"][0];
        ?>
            <tr data-playerid="255434">
                <td class="bt-hidden "><?=++$key?></td>
                <td><a href="/cau-thu/<?=$person["slug"]?>-mua-<?=$person['tournament']->slug?>.html"><?=$person["name"]?></a></td>
                <td class="m-hidden" ><img src="/assets/images/country/<?=$person["nation_id"]?>.png" alt="Paraguay" class="nation size-2" loading="lazy"></td>
                <td class="m-hidden"><span class="badge badge-dark rating r2"><?=$person["ovr"] + 3?></span></td>
                <td class="nowrap m-hidden">
                    <?php foreach($person["properties"] as $proper) { ?>
                        <span class="badge badge-dark position <?=$proper["slug"]?>" title="<?=$position[$proper["slug"]] + 3?>"><?=$proper["name"]?></span>
                    <?php } ?>
                </td>
                <td class="bt-hidden m-hidden"><?=$person["col1"] + 3?></td>
                <td class="bt-hidden m-hidden"><?=$person["col2"] + 3?></td>
                <td class="bt-hidden m-hidden"><?=$person["col3"] + 3?></td>
                <td class="bt-hidden"><?=$person["bt_year"]?></td>
                <td class="m-hidden">
                    <?php 
                         $icon_url = "/assets/images/country/".$person["club_id"].".png";
                         if(!$person["club_id"]) {
                            $icon_url = '/assets/images/tournaments/'.$person["class_id"].'.png';
                         }
                    ?>
                    <img src="<?=$icon_url ?>" alt="<?= $person["tournament"]->name ? $person["tournament"]->name : '' ?>" class="team size-3" loading="lazy">
                </td>
                <td class="text-right btn-add-person"><span class="ml-2 checkbox">
                    <a href="javascript:void(0)" onclick="addPerson(<?=$person['person_id']?>)">Chọn</a></span>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<div id="bigpagination">
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <li class="btn-primary page-item"><a class="page-link"  href="javascript:void(0)" data-page="1"> First</a></li>
            <?php 
                $start = 1; 
                $end = 5;
                if($pageCurrent >= 3) {
                    $start = $pageCurrent - 2;
                    $end = $pageCurrent + 2;
                }
                if($totalPage < $end) {
                    $end = $totalPage;
                }
            ?>
            <?php for($i = $start; $i <= $end; $i++) { ?>
                <li class="page-item <?= $i == $pageCurrent ? 'active' : ''?>"><a class="page-link"  href="javascript:void(0)" data-page="<?=$i?>"><?=$i?></a></li>
            <?php } ?>
            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page="<?=$totalPage?>">Last</a></li>
        </ul>
    </nav>
</div>
<style>
    table.table.table-striped.table-players {
        line-height: 30px;
    }
    td, th {
        font-size: 13px;
        text-align:center;
        font-weight: normal;
    }
    img.size-5 {
        width: 36px;
        height: 36px;
    }
    img.size-3 {
        width: 24px;
        height: 24px;
    }
    img.size-5.player {
        border-radius: 0px;
    }
   
    @media only screen and (max-width: 600px) {
        .m-hidden {
            display:none
        }
    }
</style>