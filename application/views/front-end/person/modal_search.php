<div id="formationSelector" tabindex="-1" role="dialog" class="modal fade show modal-search" aria-modal="true" style="padding-left: 0px;">
    <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tìm thêm cầu thủ vào đội hình:</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close btn btn-link text-danger btn-close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <div id="comp-foformsearch" class="foglobal form-wrap py-1 shadow mb-2">
                    <form id="foformsearch">
                        <div id="input-top" class="foflex lr inputmb px-1">
                            <input id="fosPlayerName" type="text" placeholder="Player name" class="border flex-fill" />
                            <button type="button" class="btn btn-fa btn-submit btn-primary btn-sm" onclick="search()"><span class="d-none d-md-inline">Tìm kiếm</span></button>
                            <!-- <span variant="info" size="sm" class="btn btn-dark btn-sm btn-fa btn-advance active">Nâng cao</span> -->
                            <!-- <a href="javascript:void(0)" class="ml-1 btn btn-fa btn-reset btn-dark btn-sm"><span class="d-none d-md-inline"> Tạo lại</span></a> -->
                        </div>
                        <div class="">
                            <div class="select-group-wrap inputmb">
                                <div class="formposwrap text-left">
                                    <div class="mb-1 px-1 input-label">Vị trí</div>
                                    <div class="posinputwrap">
                                        <label class="foinputcheck fw"><input type="checkbox" name="pos[]" value="st" /><b>ST</b></label><label class="foinputcheck fw"><input type="checkbox" name="pos[]" value="cf" /><b>CF</b></label>
                                        <label class="foinputcheck fw"><input type="checkbox" name="pos[]" value="lw" /><b>LW</b></label><label class="foinputcheck fw"><input type="checkbox" name="pos[]" value="rw" /><b>RW</b></label>
                                        <label class="foinputcheck mf"><input type="checkbox" name="pos[]" value="cm" /><b>CM</b></label><label class="foinputcheck mf"><input type="checkbox" name="pos[]" value="cam" /><b>CAM</b></label>
                                        <label class="foinputcheck mf"><input type="checkbox" name="pos[]" value="cdm" /><b>CDM</b></label><label class="foinputcheck mf"><input type="checkbox" name="pos[]" value="lm" /><b>LM</b></label>
                                        <label class="foinputcheck mf"><input type="checkbox" name="pos[]" value="rm" /><b>RM</b></label><label class="foinputcheck df"><input type="checkbox" name="pos[]" value="cb" /><b>CB</b></label>
                                        <label class="foinputcheck df"><input type="checkbox" name="pos[]" value="rb" /><b>RB</b></label><label class="foinputcheck df"><input type="checkbox" name="pos[]" value="lb" /><b>LB</b></label>
                                        <label class="foinputcheck df"><input type="checkbox" name="pos[]" value="rwb" /><b>RWB</b></label>
                                        <label class="foinputcheck df"><input type="checkbox" name="pos[]" value="lwb" /><b>LWB</b></label> <label class="foinputcheck gk"><input type="checkbox" name="pos[]" value="gk" /><b>GK</b></label>
                                        <label class="foinputcheck lf"><input type="checkbox" name="pos[]" value="lf" /><b>LF</b></label> <label class="foinputcheck rf"><input type="checkbox" name="pos[]" value="rf" /><b>RF</b></label>
                                        <label class="foinputcheck sw"><input type="checkbox" name="pos[]" value="sw" /><b>SW</b></label>
                                    </div>
                                </div>
                                <div class="seasonswrap text-left">
                                    <div class="mb-1 px-1 input-label">Mùa giải</div>
                                        <div class="classwrap">
                                            <?php foreach($tournaments as $tournament) {?>
                                            <label title="<?=$tournament['name']?>" class="foinputcheck 2002">
                                                <input type="checkbox" name="class[]" value="<?=$tournament['tournament_id']?>" /> <b><img alt="" src="/<?=$tournament['icon']?>" class="badgedss" /></b>
                                            </label>
                                             <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </form>
                </div>
               
                <div id="comp-fotable" class="comp-fotable foglobal table-wrap table-player-relate-wrap lever-table table-responsive p-md-2 box-person">
                  
                </div>


            </div>
            <div class="modal-footer"><button type="button" data-dismiss="modal" class="btn btn-secondary btn-close">Đóng</button></div>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show modal-search" style="display:none"></div>    
<style>
    .box-person {
        overflow: auto;
        height: 200px;
    }
    #formationSelector {
        z-index: 999999;
    }
</style>