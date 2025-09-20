<div id="playerRelation" tabindex="-1" class="modal fade show modal_thay_cau_thu" style="padding-left: 0px;z-index:999999" aria-modal="true" role="dialog">
    <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center head-name"></h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close btn btn-link text-danger btn-close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <!---->
                <div class="comp-fotable comp-fotable foglobal table-wrap table-player-relate-wrap" style="height: 500px;overflow: auto;">
                    <h5 class="text-center">Cầu thủ đội hình chính:</h5>
                    <table class="table b-table table-hover block-border shadow mb-3">
                        <tbody class="show-list-cau-thu-chinh">
                            
                        </tbody>
                    </table>
                    <h5 class="text-center">Cầu thủ M. Reus mùa khác:</h5>
                    <table class="table b-table table-hover block-border shadow mb-3">
                        <tbody class="show-list-mua">
                            
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer"><button type="button" data-dismiss="modal" class="btn btn-secondary btn-close">Đóng</button></div>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show modal_thay_cau_thu" style="display:none"></div>  
<script>
    function changePerson(boxId, person_id) {
        var person_ids = [];
        const playerThumbs = document.querySelectorAll('.show-list-person .p-card .player-thumb');

        const groupedData = [];

        playerThumbs.forEach(div => {
            const personId = parseInt(div.getAttribute('data-id'), 10); 
            if(personId) {
                person_ids.push(personId)
            }
        })

        var name = $(".card-"+boxId+' .player-thumb').attr('data-name')
        var data = new FormData();
        data.append("search_name", name);
        data.append("person_ids", person_ids);
        data.append("is_list", true);
        $.ajax({
            url: '/api/person/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                var data = JSON.parse(response)
                var persons = data.data
                var cauThuChinh = data.cauThuChinh
                var html = `
                    <tr class="text-center">
                        <th colspan="2" class="text-left pl-md-4">Cầu Thủ</th>
                        <th></th>
                    </tr>
                `
                for(var i = 0; i < persons.length; i++) {
                    if(parseInt(person_id) == parseInt(persons[i].person_id)) {
                        text_head = `Thay cầu thủ <img src="/`+persons[i].tournament.icon+`" alt="cap" /> `+persons[i].name+`:`
                    }

                    var positions = persons[i].positions
                    var tournament = persons[i].tournament
                    var pos_html = '';
                    for(var index = 0; index < positions.length; index++) {
                        pos_html = pos_html + `<span class="pos `+positions[index].name+`"><b>`+positions[index].name.toUpperCase()+`</b><i>`+positions[index].value+`</i></span>`
                    }
                    html += `
                    <tr>
                        <td aria-colindex="1" class="pos_rec text-uppercase text-center">
                            <div class="pos `+positions[0].name+`"><b>`+positions[0].name.toUpperCase()+`</b></div>
                            <div class="numstyle"><span class="foattrcolor1410">`+positions[0].value+`</span></div>
                        </td>
                        <td aria-colindex="2" class="info">
                            <div class="info-inner media">
                                <a href="#">
                                    <img src="/assets/images/persons/`+persons[i].person_id+`" alt="`+persons[i].name+`" title="`+persons[i].name+`" class="align-self-center" style="width: 42px;" />
                                </a>
                                <div class="media-body">
                                    <a href="#" class="player-name">
                                        <img src="/`+tournament.icon+`" class="`+tournament.name+`" />
                                        `+persons[i].name+`
                                    </a>
                                    <div>
                                        <span class="fp-item">
                                            <svg viewBox="0 0 120 100">
                                                <path d="M38,2 L82,2 A12,12 0 0,1 94,10 L112,44 A12,12 0 0,1 112,56 L94,90 A12,12 0 0,1 82,98 L38,98 A12,12 0 0,1 26,90 L8,56 A12,12 0 0,1 8,44 L26,10 A12,12 0 0,1 38,2"></path>
                                            </svg>
                                            <span class="fp-val">`+persons[i].pay+`</span>
                                        </span>
                                        <span class="poswrap">
                                            `+pos_html+`
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">`
                        if(parseInt(person_id) != parseInt(persons[i].person_id)) {
                        html += `
                            <button class="btn btn-outline-success" onclick="thayCauThu(`+persons[i].person_id+`, `+boxId+`)"><i class="fa fa-plus"></i></button>
                            `
                        }
                        html += `    
                        </td>
                    </tr>    
                    `
                }
                if(cauThuChinh) {
                    listCauThuChinh(cauThuChinh, boxId)
                } else {
                    $(".show-list-cau-thu-chinh").html( `
                        <tr class="text-center">
                            <th colspan="2" class="text-left pl-md-4">Cầu Thủ</th>
                            <th></th>
                        </tr>
                    `)
                }
                
                $(".show-list-mua").html(html)
                $(".head-name").html(text_head)
                $(".modal_thay_cau_thu").show()
            }
        });
    }

    function listCauThuChinh(persons, boxId) {
        var html = `
            <tr class="text-center">
                <th colspan="2" class="text-left pl-md-4">Cầu Thủ</th>
                <th></th>
            </tr>
        `
        var cardId = parseInt(boxId)
        for(var i = 0; i < persons.length; i++) {
            var positions = persons[i].positions
            var tournament = persons[i].tournament
            var pos_html = '';
            for(var index = 0; index < positions.length; index++) {
                pos_html = pos_html + `<span class="pos `+positions[index].name+`"><b>`+positions[index].name.toUpperCase()+`</b><i>`+positions[index].value+`</i></span>`
            }
            html += `
            <tr>
                <td aria-colindex="1" class="pos_rec text-uppercase text-center">
                    <div class="pos `+positions[0].name+`"><b>`+positions[0].name.toUpperCase()+`</b></div>
                    <div class="numstyle"><span class="foattrcolor1410">`+positions[0].value+`</span></div>
                </td>
                <td aria-colindex="2" class="info">
                    <div class="info-inner media">
                        <a href="#">
                            <img src="/assets/images/persons/`+persons[i].person_id+`" alt="`+persons[i].name+`" title="`+persons[i].name+`" class="align-self-center" style="width: 42px;" />
                        </a>
                        <div class="media-body">
                            <a href="#" class="player-name">
                                <img src="/`+tournament.icon+`" class="`+tournament.name+`" />
                                `+persons[i].name+`
                            </a>
                            <div>
                                <span class="fp-item">
                                    <svg viewBox="0 0 120 100">
                                        <path d="M38,2 L82,2 A12,12 0 0,1 94,10 L112,44 A12,12 0 0,1 112,56 L94,90 A12,12 0 0,1 82,98 L38,98 A12,12 0 0,1 26,90 L8,56 A12,12 0 0,1 8,44 L26,10 A12,12 0 0,1 38,2"></path>
                                    </svg>
                                    <span class="fp-val">`+persons[i].pay+`</span>
                                </span>
                                <span class="poswrap">
                                    `+pos_html+`
                                </span>
                            </div>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <button class="btn btn-outline-success" onclick="chuyenCauThu(`+persons[i].person_id+`, `+cardId+`)"><i class="fa fa-plus"></i></button>
                </td>
            </tr>    
            `
        }
        $(".show-list-cau-thu-chinh").html(html)
    }

    function thayCauThu(personId, cardId) {
        addPersonV2(personId, cardId)
    }

    function chuyenCauThu(personId, cardId) {
        var personId1 = $(".card-"+cardId).find('.player-thumb').attr('data-id')
        var cardId1 = $(".box-person-"+personId).attr('data-box-id') 
        addPersonV2(personId, cardId)
        addPersonV2(personId1, cardId1)
    }

    function addPersonV2(personId, cardId) {
        var data = new FormData();
        var textP = $(".card-"+cardId).find('.fom-pos .name').text()
        data.append("person_id", personId);
        $.ajax({
            url: '/api/person/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                var data = JSON.parse(response)
                var person = data.data
                if(person) {
                    var tournament = person.tournament
                    var country = person.country
                    var position_items = person.position_items
                    var total_positions = person.total_positions
                    position_items = JSON.parse(position_items)
                    var valueP = 0
                    if(textP) {
                        for(var i = 0; i < position_items.length; i++){
                            if(position_items[i].class.includes(textP.toLowerCase())) {
                                valueP = position_items[i].text
                            }
                        }
                    }
                    var position = person.position
                    var properties = person.properties
                    if(valueP == 0) {
                        valueP = parseInt(position[properties[0].slug]) + 3
                    }
                    if(!textP) { 
                        textP = properties[0].slug.toUpperCase()
                    }
                    var button = `
                        <div class="fom-change justify-content-between">
                            <button type="button" class="btn btn-sm btn-outline-info" onclick="changePerson(`+cardId+`, `+person.person_id+`)"><i class="fa fa-exchange-alt"></i></button> 
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deletePerson(`+cardId+`)"><i class="fa fa-times"></i></button>
                        </div>
                    `
                    if(cardId  <= 11) {
                        button = `
                        <div class="fom-change">
                            <div class="fom-change-left"><button type="button" class="btn btn-sm btn-warning"><i class="fa fa-cog"></i></button></div>
                            <div class="fom-change-right"><button type="button" class="btn btn-sm btn-danger btn-delete" onclick="deletePerson(`+cardId+`)"><i class="fa fa-times"></i></button></div>
                        </div>
                        `
                    }
                    var html = ` 
                    <div class="player-thumb box-person-`+person.person_id+`" data-fw="`+total_positions.fw+`" data-card="/assets/images/tournaments/`+person.class_id+`.png" data-class-id="`+person.class_id+`"  data-class-name="`+tournament.name+`" data-mf="`+total_positions.mf+`" data-df="`+total_positions.df+`" data-id="`+person.person_id+`" data-pay="`+person.pay+`" data-height="`+person.height+`" data-name="`+person.name+`" data-box-id="`+cardId+`">
                        <img src="`+tournament.card+`" class="card-bg"> 
                        <img src="/assets/images/persons/`+person.person_id+`.png" class="p-thumb"> 
                        <div class="fom-pos">
                            <div class="val fo-numb h5 mb-0">`+valueP+`</div>
                            <div class="name">`+textP+`</div>
                            <img src="/assets/images/country/`+person.nation_id+`.png" class="img-fluid">
                        </div>
                        <img src="`+tournament.card_big+`" class="rounded-circle img-fluid position-absolute icon"> 
                        <div class="dropdown form-level fo-level lv-1">
                            <a data-toggle="dropdown" href="javascript:void(0)" class="text-white text-center d-block">1</a> 
                            <ul class="text-center dropdown-menu p-0 rounded-0 fs-6">
                                <li class="border-bottom"><a class="btn btn-link dropdown-item p-0 fo-level lv-1">1</a></li>
                                <li class="border-bottom"><a class="btn btn-link dropdown-item p-0 fo-level lv-2">2</a></li>
                                <li class="border-bottom"><a class="btn btn-link dropdown-item p-0 fo-level lv-3">3</a></li>
                                <li class="border-bottom"><a class="btn btn-link dropdown-item p-0 fo-level lv-4">4</a></li>
                                <li class="border-bottom"><a class="btn btn-link dropdown-item p-0 fo-level lv-5">5</a></li>
                                <li class="border-bottom"><a class="btn btn-link dropdown-item p-0 fo-level lv-6">6</a></li>
                                <li class="border-bottom"><a class="btn btn-link dropdown-item p-0 fo-level lv-7">7</a></li>
                                <li class="border-bottom"><a class="btn btn-link dropdown-item p-0 fo-level lv-8">8</a></li>
                                <li class="border-bottom"><a class="btn btn-link dropdown-item p-0 fo-level lv-9">9</a></li>
                                <li class="border-bottom"><a class="btn btn-link dropdown-item p-0 fo-level lv-10">10</a></li>
                            </ul>
                        </div>
                        <div class="fom-pay">
                            <div class="fom-name font-weight-bold text-nowrap d-flex align-items-center justify-content-center"><img src="/assets/images/tournaments/`+person.class_id+`.png">
                                `+person.name+`
                            </div>
                            <div class="position-relative d-flex justify-content-center align-items-center">
                                <img src="/assets/images/ico_pay.png"> 
                                <div class="position-absolute">`+person.pay+`</div>
                            </div>
                        </div>
                        <!----> 
                            `+button+`
                        </div>
                    `
                    $(".card-"+cardId).html(html)
                    $(".modal_thay_cau_thu").hide()
                    updateTotalPos()
                    updateClass()
                }
            },
            error: function(xhr) {
                alert('Thất bại');
            }
        });
    }
</script>
