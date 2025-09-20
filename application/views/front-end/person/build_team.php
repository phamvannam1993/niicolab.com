<html>
<?php $this->load->view("includes/head"); ?>
    <link rel="stylesheet" href="/assets/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/assets/css/animate.css">
    <link rel="stylesheet" href="/assets/css/hover-image.css">
    <link rel="stylesheet" href="/assets/css/app1.css?v=4.6">
    <link rel="stylesheet" href="/assets/css/app3.css?v=4.6">
    <link rel="stylesheet" href="/assets/css/app2.css?v=4.6">
    <link rel="stylesheet" href="/assets/css/custom.css?v=4.6">
    <link rel="stylesheet" href="/assets/css/main2.css?v=4.6">

   <style>
        img.player.size-5 {
            width: 50px;
        }
        img.team.size-3 {
            width: 40px;
        }
        body {
            color:black
        }

        /* Card chung */
.shadow {
    border-radius: 12px;
    border: 1px solid rgba(255, 215, 0, 0.3);
    color: #c9a74a;
}

/* Tiêu đề trong card */
.shadow .mb-2 {
    color: #fff;
    font-size: 14px;
    text-transform: uppercase;
    border-bottom: 1px solid #c9a74a;
    padding-bottom: 2px;
    margin-bottom: 8px !important;
}

/* Font số liệu */
.font-weight-bold {
    font-size: 18px;
    font-weight: 600;
    color: #c9a74a;
}

/* Cờ giá trị */
.price-flag {
    width: 20px;
    height: 14px;
    margin-right: 6px;
    border-radius: 2px;
}

/* Progress bar */
.progress {
    background-color: #dcdcdc;
    height: 18px;
    border-radius: 8px;
}

.progress-bar {
    border-radius: 8px;
}

/* Màu cho từng bar */
.progress-bar-fw {
    background-color: #e53935 !important; /* đỏ */
}
.progress-bar-mf {
    background-color: #8bc34a !important; /* xanh lá */
}
.progress-bar-df {
    background-color: #3f51b5 !important; /* xanh dương */
}

/* Text trên progress */
.progress b {
    font-size: 13px;
}

/* Responsive ẩn số cầu thủ trên mobile */
@media (max-width: 576px) {
    .d-none-xs {
        display: none !important;
    }
}
/* Container ô nhỏ */


/* Nút dropdown */
.btn.dropdown-toggle,
.btn-show-dropdown,
.box-salary {
    background: #1a1d29 !important;
    border: 1px solid rgba(255, 215, 0, 0.3) !important;
    border-radius: 10px !important;
    color: #fff !important;
    font-weight: 500;
    padding: 6px 14px;
}

/* Khi hover */
.btn.dropdown-toggle:hover,
.btn-show-dropdown:hover {
    background: #222633 !important;
}

/* Text vàng cho số liệu */
.font-weight-bold,
.col-lg-9 span,
.col-lg-9 b {
    color: #c9a74a !important;  /* vàng */
    font-weight: 600;
}

/* Fix khoảng cách giữa các ô */
.col-lg-9 > * {
    margin-right: 20px;
}

.col-lg-9 > *:last-child {
    margin-right: 0;
}

.team-box {
    border-radius: 12px;
    overflow: hidden;
    margin: 20px auto;
    font-family: sans-serif;
    margin-left: -50px;
    position: absolute;
}

.team-title {
  text-align: center;
  color: #c9a74a;
  font-weight: 700;
  margin-bottom: 8px;
  text-transform: uppercase;
}

.team-table {
  width: 100%;
  border-collapse: collapse;
  background: #11141f;
}

.team-table thead th {
  background: linear-gradient(to bottom, #caa64c, #8d6d2c);
  color: #fff;
  font-weight: 600;
  text-align: left;
  padding: 8px 12px;
  font-size: 14px;
}

.team-table tbody td {
  padding: 8px 12px;
  border-bottom: 1px solid rgba(201,167,74,0.4);
  color: #fff;
  font-size: 14px;
}

.team-table tbody td.highlight {
  color: #c9a74a;
  font-weight: 600;
}

.team-table .flag {
  width: 16px;
  height: 12px;
  margin-right: 4px;
}

.team-table .badge {
  width: 24px;
  height: 16px;
  margin-right: 6px;
}

.grade {
  display: inline-block;
  background: #222633;
  padding: 2px 8px;
  border-radius: 4px;
  font-weight: 600;
  color: #fff;
}

.substitute {
  background: #1a1d29;
  padding: 10px 12px;
  color: #fff;
  font-weight: 600;
  text-transform: uppercase;
  border-radius: 0 0 12px 12px;
}

.table-wrapper {
  max-height: 400px;         /* chiều cao tối đa khung bảng */
  overflow-y: auto;          /* bật scroll dọc */
  overflow-x: hidden;
}

.team-table {
  width: 100%;
  border-collapse: collapse;
  background: #11141f;
}

.team-table thead th {
  position: sticky;          /* cố định */
  top: 0;                    /* bám sát trên cùng */
  z-index: 2;                /* nổi lên trên body */
  background: linear-gradient(to bottom, #caa64c, #8d6d2c);
  color: #fff;
  font-weight: 600;
  text-align: left;
  padding: 8px 12px;
  font-size: 14px;
}

.team-table tbody td {
  padding: 8px 12px;
  border-bottom: 1px solid rgba(201,167,74,0.4);
  color: #fff;
  font-size: 14px;
}

.team-table tbody td.highlight {
  color: #c9a74a;
  font-weight: 600;
}

.team-table .flag {
  width: 16px;
  height: 12px;
  margin-right: 4px;
}

.team-table .badge {
  width: 24px;
  height: 16px;
  margin-right: 6px;
}

.grade {
  display: inline-block;
  background: #222633;
  padding: 2px 8px;
  border-radius: 4px;
  font-weight: 600;
  color: #fff;
}

.substitute {
  background: #1a1d29;
  padding: 10px 12px;
  color: #fff;
  font-weight: 600;
  text-transform: uppercase;
  border-radius: 0 0 12px 12px;
}
.table-wrapper {
  max-height: 300px;   /* cố định chiều cao 300px */
  overflow-y: auto;    /* bật scroll dọc */
}
.dropdown-menu.dropdown-menu-full {
    width: 1000px;
}
   </style>
   <body>
      <div id="app">
         <div id="the-layout" class="layout-fo4db-compare hasquery bg-layout" style="background-color: rgb(0, 0, 0);">
         <?php $this->load->view("includes/header"); ?>
         <div class="mainwidth main-container">
            <div id="mainlayout">
                <div class="">
                    <h1 class="h4 mb-2 text-center py-2"><a rel="nofollow" href="javascript:void()" class="active-link">Xây dựng đội hình</a></h1>
                    <div id="formation">
                        <div>
                        <div class="row">
                            <div class="col-6 col-md-4 mb-2">
                                <div class="p-2 shadow h-100">
                                    <div class="progress position-relative mb-2">
                                    <div aria-valuenow="68.75" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-danger progress-bar-fw" style=""></div>
                                    <b class="position-absolute top-50 translate-middle-y pl-2 text-white">FW</b> <b class="position-absolute top-50 end-0 translate-middle-y pr-2 total_fw">0</b>
                                    </div>
                                    <div class="progress position-relative mb-2">
                                    <div aria-valuenow="54.375" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-success progress-bar-mf"></div>
                                    <b class="position-absolute top-50 translate-middle-y pl-2 text-white">MF</b> <b class="position-absolute top-50 end-0 translate-middle-y pr-2 total_mf">0</b>
                                    </div>
                                    <div class="progress position-relative mb-2">
                                    <div aria-valuenow="49.375" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-primary progress-bar-df"></div>
                                    <b class="position-absolute top-50 translate-middle-y pl-2 text-white">DF</b> <b class="position-absolute top-50 end-0 translate-middle-y pr-2 total_df">0</b>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-2 text-center mb-2">
                                <div class="p-2 shadow h-100">
                                    <div class="mb-2">Giá trị CLB</div>
                                    <div class="font-weight-bold"><img src="/assets/images/vn.png" class="price-flag"> 0
                                    </div>
                                    <div class="font-weight-bold"><img src="/assets/images/kr.png" class="price-flag"> 0
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-2 text-center mb-2">
                                <div class="p-2 shadow h-100">
                                    <div class="mb-2">Chiều cao TB</div>
                                    <div class="font-weight-bold height-tb">0</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-2 text-center mb-2">
                                <div class="p-2 shadow h-100">
                                    <div class="mb-2">Lương</div>
                                    <div class="font-weight-bold"><span class="text-success total-pay">0</span>/270</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-2 text-center mb-2 d-none-xs">
                                <div class="p-2 shadow h-100">
                                    <div class="mb-2">Số cầu thủ</div>
                                    <div class="font-weight-bold total-person">0</div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-2 position-relative">
                            <div class="col-lg-9 d-flex justify-content-center">
                                <div class="p-2 border border-secondary h-100 d-flex align-items-center mr-4 box-salary">
                                    <div>Lương</div>
                                    <div class="font-weight-bold ml-2"><span class="text-success total-pay">0</span>/270</div>
                                </div>
                                <button type="button" data-toggle="dropdown" aria-expanded="false" class="btn btn-outline-secondary dropdown-toggle mr-4">
                                Đội hình 4-3-3
                                </button> 
                                <div class="dropdown-menu dropdown-menu-full p-0">
                                    <div class="row"  style="padding: 20px;">
                                    <div class="col-4 col-md-3 pb-2">
                                        <div class="h5 text-center py-2">3 Back</div>
                                        <div class="row">
                                            <div class="col-md-6"><button type="button" class="btn btn-outline-secondary btn-block">3-4-3</button><button type="button" class="btn btn-outline-secondary btn-block">3-4-1-2</button></div>
                                            <div class="col-md-6"><button type="button" class="btn btn-outline-secondary btn-block">3-2-3-2</button><button type="button" class="btn btn-outline-secondary btn-block">3-2-2-1-2</button><button type="button" class="btn btn-outline-secondary btn-block">3-1-2-1-3</button><button type="button" class="btn btn-outline-secondary btn-block">3-1-4-2</button></div>
                                        </div>
                                    </div>
                                    <div class="col-4 col-md-7 border-left pb-2">
                                        <div class="h5 text-center py-2">4 Back</div>
                                        <div class="row">
                                            <div class="col-md-3"><button type="button" class="btn btn-outline-secondary btn-block">4-5-1</button><button type="button" class="btn btn-outline-secondary btn-block">4-4-2</button><button type="button" class="btn btn-outline-secondary btn-block">4-4-1-1</button></div>
                                            <div class="col-md-3"><button type="button" class="btn btn-outline-secondary btn-block active">4-3-3</button><button type="button" class="btn btn-outline-secondary btn-block">4-3-2-1</button><button type="button" class="btn btn-outline-secondary btn-block">4-3-1-2</button></div>
                                            <div class="col-md-3"><button type="button" class="btn btn-outline-secondary btn-block">4-2-4</button><button type="button" class="btn btn-outline-secondary btn-block">4-2-3-1</button><button type="button" class="btn btn-outline-secondary btn-block">4-2-2-2</button><button type="button" class="btn btn-outline-secondary btn-block">4-2-2-1-1</button><button type="button" class="btn btn-outline-secondary btn-block">4-2-1-3</button></div>
                                            <div class="col-md-3"><button type="button" class="btn btn-outline-secondary btn-block">4-1-4-1</button><button type="button" class="btn btn-outline-secondary btn-block">4-1-3-2</button><button type="button" class="btn btn-outline-secondary btn-block">4-1-2-3</button><button type="button" class="btn btn-outline-secondary btn-block">4-1-2-1-2</button></div>
                                        </div>
                                    </div>
                                    <div class="col-4 col-md-2 border-left pb-2">
                                        <div class="h5 text-center py-2">5 Back</div>
                                        <div class="row">
                                            <div class="col-12"><button type="button" class="btn btn-outline-secondary btn-block">5-4-1</button><button type="button" class="btn btn-outline-secondary btn-block">5-3-2</button><button type="button" class="btn btn-outline-secondary btn-block">5-2-3</button><button type="button" class="btn btn-outline-secondary btn-block">5-2-1-2</button><button type="button" class="btn btn-outline-secondary btn-block">5-1-2-1-1</button></div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                <div class="dropdown player-lever">
                                    <button data-toggle="dropdown" class="btn btn-outline-warning btn-show-dropdown">LV.1</button> 
                                    <div class="text-center dropdown-menu dropdown-menu-right">
                                        <button class="btn btn-sm btn-outline-warning mr-2 mb-2 btn-level" data-id="1">LV.1</button>
                                        <button class="btn btn-sm btn-outline-warning mr-2 mb-2 btn-level" data-id="2">LV.2</button>
                                        <button class="btn btn-sm btn-outline-warning mr-2 mb-2 btn-level" data-id="3">LV.3</button>
                                        <button class="btn btn-sm btn-outline-warning mr-2 mb-2 btn-level" data-id="4">LV.4</button>
                                        <button class="btn btn-sm btn-outline-warning mr-2 mb-2 btn-level" data-id="5">LV.5</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-9">
                                <div form="4-3-3" class="formation mb-2 show-list-person" id="team">
                                    <img src="/assets/images/team-builder-bg-2.png" class="stadium" />
                                    <div pos="1" class="p-card formation-player card-1">
                                        <div class="player-thumb">
                                            <img src="/assets/images/default.png" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">GK</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <a href="javascript:void(0)" onclick="showModal(0)" class="text-warning"><i class="fa fa-plus fa-3x"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div pos="2" class="p-card formation-player card-2">
                                        <div class="player-thumb">
                                            <img src="/assets/images/default.png" class="card-bg" />
                                            <div class="fom-pos"> 
                                                <div class="name">LB</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <a href="javascript:void(0)" onclick="showModal(1)" class="text-primary"><i class="fa fa-plus fa-3x"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div pos="3" class="p-card formation-player card-3">
                                        <div class="player-thumb">
                                            <img src="/assets/images/default.png" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">LCB</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <a href="javascript:void(0)" onclick="showModal(2)" class="text-primary"><i class="fa fa-plus fa-3x"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div pos="4" class="p-card formation-player card-4">
                                        <div class="player-thumb">
                                            <img src="/assets/images/default.png" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">RCB</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <a href="javascript:void(0)" onclick="showModal(3)" class="text-primary"><i class="fa fa-plus fa-3x"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div pos="5" class="p-card formation-player card-5">
                                        <div class="player-thumb">
                                            <img src="/assets/images/default.png" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">RB</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <a href="javascript:void(0)" onclick="showModal(4)" class="text-primary"><i class="fa fa-plus fa-3x"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div pos="6" class="p-card formation-player card-6">
                                        <div class="player-thumb">
                                            <img src="/assets/images/default.png" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">LCM</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <a href="javascript:void(0)" onclick="showModal(5)" class="text-success"><i class="fa fa-plus fa-3x"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div pos="7" class="p-card formation-player card-7">
                                        <div class="player-thumb">
                                            <img src="/assets/images/default.png" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">CM</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <a href="javascript:void(0)" onclick="showModal(6)" class="text-primary"><i class="fa fa-plus fa-3x"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div pos="8" class="p-card formation-player card-8">
                                        <div class="player-thumb">
                                            <img src="/assets/images/default.png" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">RCM</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <a href="javascript:void(0)" onclick="showModal(7)" class="text-success"><i class="fa fa-plus fa-3x"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div pos="9" class="p-card formation-player card-9">
                                        <div class="player-thumb">
                                            <img src="/assets/images/default.png" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">LW</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <a href="javascript:void(0)" onclick="showModal(8)" class="text-danger"><i class="fa fa-plus fa-3x"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div pos="10" class="p-card formation-player card-10">
                                        <div class="player-thumb">
                                            <img src="/assets/images/default.png" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">ST</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <a href="javascript:void(0)" onclick="showModal(9)" class="text-danger"><i class="fa fa-plus fa-3x"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div pos="11" class="p-card formation-player card-11">
                                        <div class="player-thumb">
                                            <img src="/assets/images/default.png" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">RW</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <a href="javascript:void(0)" onclick="showModal(10)" class="text-danger"><i class="fa fa-plus fa-3x"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div mb-2="" class="p-1 p-md-2 border border-info position-relative shadow">
                                    <div class="row">
                                    <div class="col-lg-3 col-md-2"></div>
                                    <div class="col-lg-9 col-md-10">
                                        <div class="row">
                                            <div index="sub-1" class="col-custom col-md-custom mb-4">
                                                <div class="p-card formation-player card-12" draggable="true">
                                                <div class="player-thumb">
                                                    <img src="/assets/images/default.png" class="card-bg"> 
                                                    <div class="position-absolute top-50 start-50 translate-middle"><a href="javascript:void(0)" onclick="showModal(11)" class="text-white"><i class="fa fa-plus fa-3x"></i></a></div>
                                                </div>
                                                </div>
                                            </div>
                                            <div index="sub-2" class="col-custom col-md-custom mb-4">
                                                <div class="p-card formation-player card-13">
                                                <div class="player-thumb">
                                                    <img src="/assets/images/default.png" class="card-bg"> 
                                                    <div class="position-absolute top-50 start-50 translate-middle"><a href="javascript:void(0)" onclick="showModal(12)" class="text-white"><i class="fa fa-plus fa-3x"></i></a></div>
                                                </div>
                                                </div>
                                            </div>
                                            <div index="sub-3" class="col-custom col-md-custom mb-4">
                                                <div class="p-card formation-player card-14" draggable="true">
                                                <div class="player-thumb">
                                                    <img src="/assets/images/default.png" class="card-bg"> 
                                                    <div class="position-absolute top-50 start-50 translate-middle"><a href="javascript:void(0)" onclick="showModal(13)" class="text-white"><i class="fa fa-plus fa-3x"></i></a></div>
                                                </div>
                                                </div>
                                            </div>
                                            <div index="sub-4" class="col-custom col-md-custom mb-4">
                                                <div class="p-card formation-player card-15" draggable="true">
                                                <div class="player-thumb">
                                                    <img src="/assets/images/default.png" class="card-bg"> 
                                                    <div class="position-absolute top-50 start-50 translate-middle"><a href="javascript:void(0)" onclick="showModal(14)" class="text-white"><i class="fa fa-plus fa-3x"></i></a></div>
                                                </div>
                                                </div>
                                            </div>
                                            <div index="sub-5" class="col-custom col-md-custom mb-4">
                                                <div class="p-card formation-player card-16" draggable="true">
                                                <div class="player-thumb">
                                                    <img src="/assets/images/default.png" class="card-bg"> 
                                                    <div class="position-absolute top-50 start-50 translate-middle"><a href="javascript:void(0)" onclick="showModal(15)" class="text-white"><i class="fa fa-plus fa-3x"></i></a></div>
                                                </div>
                                                </div>
                                            </div>
                                            <div index="sub-6" class="col-custom col-md-custom mb-4">
                                                <div class="p-card formation-player card-17" draggable="true">
                                                    <div class="player-thumb" draggable="true">
                                                        <img src="/assets/images/default.png" class="card-bg"> 
                                                        <div class="position-absolute top-50 start-50 translate-middle"><a href="javascript:void(0)" onclick="showModal(16)" class="text-white"><i class="fa fa-plus fa-3x"></i></a></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div index="sub-7" class="col-custom col-md-custom mb-4">
                                                <div class="p-card formation-player card-18" draggable="true">
                                                <div class="player-thumb">
                                                    <img src="/assets/images/default.png" class="card-bg"> 
                                                    <div class="position-absolute top-50 start-50 translate-middle"><a href="javascript:void(0)" onclick="showModal(17)" class="text-white"><i class="fa fa-plus fa-3x"></i></a></div>
                                                </div>
                                                </div>
                                            </div>
                                            <!----><!----><!----><!----><!----><!----><!----><!----><!----><!---->
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="bg-triped mb-2 show-list-team">
                                    <div class="team-box">
                                        <div class="team-title">TEAM COLOR:</div>
                                        <div class="table-wrapper">
                                            <table class="team-table">
                                            <thead>
                                                <tr>
                                                <th>POS</th>
                                                <th>TÊN</th>
                                                <th>LƯƠNG</th>
                                                <th>OVR</th>
                                                <th>GRADE</th>
                                                </tr>
                                            </thead>
                                            <tbody class="show-team">
                                             
                                            </tbody>
                                            </table>
                                        </div>
                                        <div class="substitute">SUBSTITUTE</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-md-2">
                            <div role="alert" class="alert alert-info alert-dismissible fade show">
                                <h6>Hướng Dẫn:</h6>
                                <ul>
                                    <li>Chỉ con trỏ chuột(Hoặc trên Điện thoại chạm vào phần đầu ảnh cầu thủ) để hiện nút thao tác</li>
                                    <li>Ấn nút <button class="btn btn-sm btn-outline-danger"><i class="fa fa-times"></i></button> để xoá cầu thủ.</li>
                                    <li>Ấn nút <button class="btn btn-sm btn-outline-info"><i class="fa fa-exchange-alt"></i></button> để chọn cầu thủ cần thay.</li>
                                    <li>Khi đã chọn được cầu thủ cần thay (Vòng chấm tròn xoay), chỉ con trỏ (hoặc chạm) vào phần trên của cầu thủ khác để hiện và ấn nút <button class="btn btn-sm btn-outline-info"><i class="fa fa-exchange-alt"></i></button>.</li>
                                </ul>
                                <button type="button" data-dismiss="alert" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                            </div>
                        </div>
                        <?php $this->load->view('front-end/person/modal_search');?>
                        <?php $this->load->view('front-end/person/modal_thay_cau_thu');?>
                        <div id="playerRelation" tabindex="-1" role="dialog" aria-hidden="true" class="modal fade">
                            <div role="document" class="modal-dialog modal-lg">
                                <!---->
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
         </div>
      </div>
      <script src="/assets/js/jquery-3.3.1.min.js"></script>
      <script src="/assets/js/bootstrap.min.js?v=v4.6.2"></script>
      <?php $this->load->view("includes/footer"); ?>
   </body>

</html>
<script>
    var cardId = 0;
    var level = 1;
    $(".dropdown-toggle").click(function() {
        $(".dropdown-menu-full").toggleClass("show")
    })
    $(".player-lever .btn-show-dropdown").click(function() {
        $(".dropdown-menu-right").toggleClass("show")
    })

    $(".btn-level").click(function() {
        level = parseInt($(this).attr('data-id'))
        $(".dropdown-menu-right").toggleClass("show")
        $(".btn-show-dropdown").text('LV.'+level)
        updateTotalPos()
    })
    $(".btn-block").click(function() {
        $(".btn-block").removeClass("active")
        $(this).addClass("active")
        var text = $(this).text();
        $(".show-list-person").attr('form', text)
        $(".dropdown-menu-full").removeClass("show")
    })

    function showModal(index) {
        cardId = index + 1
        $(".modal-search").show()
        search()
    }

    $(".btn-close").click(function() {
        $(".modal-search, .modal_thay_cau_thu").hide()
    })

    function search() {
        var form = document.getElementById("foformsearch");
        var data = new FormData(form);
        var q = $("#fosPlayerName").val()
        data.append("q", q);
        data.append("is_buid_team", true);
        $.ajax({
            url: '/api/person/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                $("#comp-fotable").html(response)
                const playerThumbs = document.querySelectorAll('.p-card .player-thumb');
                const groupedData = [];
                playerThumbs.forEach(div => {
                    const personId = parseInt(div.getAttribute('data-id'), 10); 
                    if(personId) {
                        $(".box-add-person-"+personId).remove()
                    }
                })
            }
        });
    }

    function addPerson(personId) {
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
                    <div class="player-thumb box-person-`+person.person_id+`"  data-fw="`+total_positions.fw+`" data-lv="`+person.lv+`"  data-ovr="`+person.ovr+`" data-card="/assets/images/tournaments/`+person.class_id+`.png" data-class-id="`+person.class_id+`"  data-class-name="`+tournament.name+`" data-mf="`+total_positions.mf+`"  data-pos="`+textP+`" data-df="`+total_positions.df+`" data-id="`+person.person_id+`" data-pay="`+person.pay+`" data-height="`+person.height+`" data-name="`+person.name+`" data-box-id="`+cardId+`">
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
                    $(".modal-search").hide()
                    updateTotalPos()
                    updateClass()
                }
            },
            error: function(xhr) {
                alert('Thất bại');
            }
        });
    }

    let draggedElement = null;

        document.querySelectorAll('.formation-player').forEach(player => {
            player.addEventListener('dragstart', (e) => {
                draggedElement = e.target;
                e.target.style.opacity = '0.5';
            });

            player.addEventListener('dragend', (e) => {
                e.target.style.opacity = '1';
            });

            player.addEventListener('dragover', (e) => {
                e.preventDefault(); 
                e.target.classList.add('drag-over');
            });

            player.addEventListener('dragleave', (e) => {
                e.target.classList.remove('drag-over');
            });

            player.addEventListener('drop', (e) => {
                e.preventDefault();
                e.target.classList.remove('drag-over');

                if (draggedElement !== e.target) {
                    let parent = draggedElement.parentNode;
                    let next = e.target.nextElementSibling; // Sử dụng nextElementSibling để tránh lỗi
                    let closestPlayer = draggedElement.closest(',formation-player');
                    console.log(closestPlayer.innerText)
                    closestPlayer = next.closest(',formation-player');
                    console.log(closestPlayer.getAttribute("pos"))
                    // if (next === draggedElement) {
                    //     parent.insertBefore(draggedElement, e.target); // Nếu kéo xuống ngay sau nó
                    // } else {
                    //     parent.insertBefore(draggedElement, next); // Hoán đổi đúng vị trí
                    // }
                }
            });
        });

        function listTeam() {
            return [
                {
                    name:'3-4-3',
                    data:['GK', 'LCB', 'CB', 'RCB', 'LM','LCM', 'RCM', 'RM', 'LF', 'ST', 'RF']
                },
                {
                    name:'3-4-1-2',
                    data:['GK', 'LCB', 'CB', 'RCB', 'LM','LCM', 'RCM', 'RM', 'CAM', 'LF', 'RS']
                },
                {
                    name:'3-2-3-2',
                    data:['GK', 'LCB', 'CB', 'RCB', 'LDM','RDM', 'LM', 'CM', 'RM', 'LS', 'RS']
                },
                {
                    name:'3-2-2-1-2',
                    data:['GK', 'LCB', 'CB', 'RCB', 'LDM','RDM', 'LM', 'CAM', 'RM', 'LS', 'RS']
                },
                {
                    name:'3-1-2-1-3',
                    data:['GK', 'LCB', 'CB', 'RCB', 'CMD','LM', 'RM', 'CAM', 'LW', 'ST', 'RW']
                },
                {
                    name:'3-1-4-2',
                    data:['GK', 'LCB', 'CB', 'RCB', 'CMD','LM', 'LCM', 'RCM', 'RM', 'LS', 'RS']
                },
                {
                    name:'4-5-1',
                    data:['GK', 'LCB', 'CB', 'RCB', 'RB','LM', 'LCM', 'CM', 'RCM', 'RM', 'ST']
                },
                {
                    name:'4-5-1',
                    data:['GK', 'LCB', 'CB', 'RCB', 'RB','LM', 'LCM', 'RCM', 'RM', 'LS', 'RS']
                },
                {
                    name:'4-4-1-1',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB','LM', 'LCM', 'RCM', 'RM', 'CAM', 'ST']
                },
                {
                    name:'4-3-3',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB',  'LCM', 'CM', 'RCM', 'LW', 'ST', 'RW']
                },
                {
                    name:'4-3-2-1',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB',  'LM', 'CM', 'RM', 'LAM', 'RAM', 'ST']
                },
                {
                    name:'4-3-1-2',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LCM', 'CM', 'RCM', 'LAM', 'LS', 'RS']
                },
                {
                    name:'4-2-4',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LCM', 'RCM', 'LW', 'LS', 'RS', 'RW']
                },
                {
                    name:'4-2-3-1',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LDM', 'RDM', 'LAM', 'RAM', 'CAM', 'ST']
                },
                {
                    name:'4-2-2-2',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LDM', 'RDM', 'LM', 'RM', 'LS', 'RS']
                },
                {
                    name:'4-2-2-1-1',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LDM', 'RDM', 'LM', 'CAM', 'RM', 'ST']
                },
                {
                    name:'4-2-1-3',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LCM', 'RCM', 'CAM', 'LW', 'ST', 'RW']
                },
                {
                    name:'4-1-4-1',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'CMD', 'LM', 'LCM', 'RCM', 'RM', 'ST']
                },
                {
                    name:'4-1-3-2',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'CMD', 'LM', 'CM', 'RM', 'LS', 'RS']
                },
                {
                    name:'4-1-2-3',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'CMD', 'LCM', 'RCM', 'LW', 'LS', 'RW']
                },
                {
                    name:'4-1-2-1-2',
                    data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'CMD', 'LM', 'CAM', 'RM', 'LS', 'RS']
                },
                {
                    name:'5-4-1',
                    data:['GK', 'LWB', 'LCB', 'CB', 'RCB', 'RWB', 'LCM', 'RCM', 'LM', 'RM', 'ST']
                },
                {
                    name:'5-3-2',
                    data:['GK', 'LWB', 'LCB', 'CB', 'RCB', 'RWB', 'LCM', 'CM', 'RCM', 'LS', 'RS']
                },
                {
                    name:'5-2-3',
                    data:['GK', 'LWB', 'LCB', 'CB', 'RCB', 'RWB', 'LCM', 'RCM', 'LW', 'ST', 'RW']
                },
                {
                    name:'5-2-1-2',
                    data:['GK', 'LWB', 'LCB', 'CB', 'RCB', 'RWB', 'LCM', 'RCM', 'CAN', 'LS', 'RS']
                },
                {
                    name:'5-1-2-1-1',
                    data:['GK', 'LWB', 'LCB', 'CB', 'RCB', 'RWB', 'CMD', 'LM', 'RM', 'CAM', 'ST']
                },
            ];
        }
        genTeamHTML()
        function genTeamHTML(team = '3-4-3') {
            var data = getTeamBy(team)
            var html = '<img src="/assets/images/team-builder-bg-2.png" class="stadium"> '
            if(data) {              
                for(var i = 0; i < data.length; i++) {
                    var index = i + 1
                    var classIcon = 'text-primary'
                    var dataDanger = ['LS', 'RS', 'ST', 'LF', 'RF', 'LW', 'RW']
                    var dataSuccess = ['LCM', 'CAM', 'RCM', 'LM', 'RM']
                    if(dataDanger.includes(data[i])) {
                        classIcon = 'text-danger';
                    }
                    if(dataSuccess.includes(data[i])) {
                        classIcon = 'text-success';
                    }
                    if(data[i] == 'GK') {
                        classIcon = 'text-warning';
                    }
                    html += `
                        <div pos="`+index+`" class="p-card formation-player card-`+(i+1)+`">
                            <div class="player-thumb">
                                <img src="/assets/images/default.png" class="card-bg"> 
                                <div class="fom-pos">
                                    <div class="name">`+data[i]+`</div>
                                </div>
                                <div class="position-absolute top-50 start-50 translate-middle"><a href="javascript:void(0)" onclick="showModal(`+i+`)" class="`+classIcon+`"><i class="fa fa-plus fa-3x"></i></a></div>
                            </div>
                        </div>
                    `
                }
            }
            $("#team").html(html)
        }
        
        function deletePerson(index) {
            var name = $(".card-"+index).find('.name').text()
            var classIcon = 'text-primary'
            var dataDanger = ['LS', 'RS', 'ST', 'LF', 'RF', 'LW', 'RW']
            var dataSuccess = ['LCM', 'CAM', 'RCM', 'LM', 'RM']
            if(dataDanger.includes(name)) {
                classIcon = 'text-danger';
            }
            if(dataSuccess.includes(name)) {
                classIcon = 'text-success';
            }
            if(name == 'GK') {
                classIcon = 'text-warning';
            }
            if(index > 11) {
                name = ''
                classIcon = 'text-white';
            }
            var html = `
                    <div class="player-thumb">
                            <img src="/assets/images/default.png" class="card-bg"> 
                            <div class="fom-pos">
                                <div class="name">`+name+`</div>
                            </div>
                            <div class="position-absolute top-50 start-50 translate-middle"><a href="javascript:void(0)" onclick="showModal(`+(index-1)+`)" class="`+classIcon+`"><i class="fa fa-plus fa-3x"></i></a></div>
                        </div>
                    `
            $(".card-"+index).html(html)
            updateTotalPos()
            updateClass()
        }

        function getTeamBy(team = '3-4-3') {
            var list = listTeam()
            for(var i = 0; i < list.length; i++) {
                if(list[i].name == team) {
                    return list[i].data;
                }
            }
            return ''
        }

        function updateTotalPos() {
            var total_fw = 0;
            var total_mf = 0;
            var total_df = 0;
            var count_fw = 0;
            var count_mf = 0;
            var count_df = 0;
            var total_person = 0;
            var total_pay = 0
            var total_height = 0
            var count_height = 0
            $(".show-list-person .p-card").each(function() {
                var id = $(this).find('.player-thumb').attr('data-id');
                if(id && parseInt(id) > 0) { 
                    total_person = total_person + 1
                }
                var pay = $(this).find('.player-thumb').attr('data-pay');
                if(pay && parseInt(pay) > 0) { 
                    total_pay = total_pay + parseInt(pay)
                }
                var height = $(this).find('.player-thumb').attr('data-height');
                if(height && parseInt(height) > 0) { 
                    total_height = total_height + parseInt(height)
                    count_height = count_height + 1
                }
                var fw = $(this).find('.player-thumb').attr('data-fw');
                var mf = $(this).find('.player-thumb').attr('data-mf');
                var df = $(this).find('.player-thumb').attr('data-df');
    
                if(fw && parseInt(fw) > 0) {
                    total_fw = total_fw + parseInt(fw)
                    count_fw = count_fw + 1
                }

                if(mf && parseInt(mf) > 0) {
                    total_mf = total_mf + parseInt(mf)
                    count_mf = count_mf + 1
                }
                if(df && parseInt(df) > 0) {
                    total_df = total_df + parseInt(df)
                    count_df = count_df + 1
                }
            })
           
            var total_max = 150;
            fw_tb = count_fw > 0 ? parseInt(total_fw/count_fw) + (level -1) : 0
            df_tb = count_df > 0 ? parseInt(total_df/count_df) + (level -1) : 0
            mf_tb = count_mf > 0 ? parseInt(total_mf/count_mf) + (level -1) : 0
            var height_tb = count_height > 0 ? parseInt(total_height/count_height) : 0
            $('.height-tb').text(height_tb)

            fw_percent = count_fw > 0 ? fw_tb*100/total_max : 0
            df_percent = count_df > 0 ? df_tb*100/total_max : 0
            mf_percent = count_mf > 0 ? mf_tb*100/total_max : 0

            $('.progress-bar-fw').css('width', fw_percent+'%');
            $('.progress-bar-df').css('width', df_percent+'%');
            $('.progress-bar-mf').css('width', mf_percent+'%');
            
            $('.total_fw').text(fw_tb)
            $('.total_df').text(df_tb)
            $('.total_mf').text(mf_tb)
            $('.total-person').text(total_person)
            $('.total-pay').text(total_pay)
            if(total_pay > 270) {
                $('.total-pay').removeClass('text-success')
                $('.total-pay').addClass('text-danger')
            } else {
                $('.total-pay').removeClass('text-danger')
                $('.total-pay').addClass('text-success')
            }
        }
       
        function updateClass() {
            const playerThumbs = document.querySelectorAll('.show-list-person .p-card .player-thumb');

            const groupedData = [];

            playerThumbs.forEach(div => {
                const card = div.getAttribute('data-card');
                const pos = div.getAttribute('data-pos');
                const name = div.getAttribute('data-name');
                const pay = div.getAttribute('data-pay');
                const ovr = div.getAttribute('data-ovr');
                const lv = div.getAttribute('data-lv');
                group = {
                    card: card,
                    pos: pos,
                    name:name,
                    pay:pay,
                    ovr:ovr,
                    lv:lv
                };
                groupedData.push(group)
            });
            console.log(groupedData)
            var html = ''
            for(var i = 0; i < groupedData.length; i++) {
                if(groupedData[i].card) {
                    html += `
                        <tr>
                            <td>`+groupedData[i].pos+`</td>
                            <td><img src="`+groupedData[i].card+`" class="badge">`+groupedData[i].name+`</td>
                            <td>`+groupedData[i].pay+`</td>
                            <td class="highlight">`+groupedData[i].ovr+`</td>
                            <td><span class="grade">`+groupedData[i].lv+`</span></td>
                        </tr>
                    `
                }
            }
            $('.show-team').html(html)
        }

</script>