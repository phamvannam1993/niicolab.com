<table class="table b-table table-hover">
    <tbody>
        <?php foreach($persons as $person) {?>
        <tr>
            <td class="info">
                <div class="info-inner media">
                    <a href="/<?=$person['slug']?>-<?=$person['tournament']->slug?>" target="_blank">
                        <img src="<?=$person['thumb']?>" alt="<?=$person['name']?>" title="<?=$person['name']?>" class="icon-48 align-self-center" />
                    </a>
                    <div class="media-body">
                        <a href="/<?=$person['slug']?>-<?=$person['tournament']->slug?>" class="player-name">
                            <img src="/<?=$person['tournament']->icon?>" class="badgedss" />
                            <?=$person['name']?>
                        </a>
                        <div>
                            <span class="fp-item">
                                <svg viewBox="0 0 120 100">
                                    <path d="M38,2 L82,2 A12,12 0 0,1 94,10 L112,44 A12,12 0 0,1 112,56 L94,90 A12,12 0 0,1 82,98 L38,98 A12,12 0 0,1 26,90 L8,56 A12,12 0 0,1 8,44 L26,10 A12,12 0 0,1 38,2"></path>
                                </svg>
                                <span class="fp-val"><?=$person['pay']?></span>
                            </span>
                            <span class="poswrap">
                                <?php if(!empty($person['position'])) { foreach($person['position'] as $key => $value) { ?>
                                    <span class="pos <?=$key?>"> <b><?=$key?></b><i><?=$value?></i></span>
                                <?php }}?>
                                    <!-- <span class="pos cf"><b>cf</b><i>135</i> -->
                                </span>
                            </span>
                        </div>
                        <div class="skillwrap">
                            <span class="skillmove sklv<?=$person['skill']?>"></span>
                            <!---->
                        </div>
                    </div>
                </div>
            </td>
            <td class="text-right">
                <span class="ml-2 checkbox box-add-person-<?=$person['person_id']?>">
                    <a href="javascript:void(0)" class="text-success" onclick="addPerson(<?=$person['person_id']?>)"><i class="fa fa-plus fa-2x"></i></a>
                </span>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>