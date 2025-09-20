<!DOCTYPE html>
<html lang="vi">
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

<body>
    <div id="app">
        <div id="the-layout" class="layout-fo4db-compare hasquery bg-layout" style="background-color: rgb(43 42 42);">
            <?php $this->load->view("includes/header"); ?>
            <div class="container mt-4 fo4db-player mainwidth">
                <?php $this->load->view("front-end/person/show_detail") ?>
            </div>
        </div>
    </div>
</body>
<!-- <link rel="stylesheet" href="/assets/css/bootstrap.min.css"> -->
<?php $this->load->view("includes/footer"); ?>
<style>
    @media (min-width: 1536px) {
        .container {
            max-width: 1536px;
            padding-right: 6rem;
            padding-left: 6rem;
        }
    }

    body {
        background-color: #2b2a2a;
        display: flex;
        min-height: 100svh;
        flex-direction: column;
        background-color: #2b2a2a;
        font-family: "SVN-Poppins";
        color: #fff;
        line-height: 1.5;
    }

    .mainwidth {
        margin: 0 auto;
        max-width: 1000px;
        padding: 0 10px;
    }

    .body_width {
        margin: auto;
        display: flex;
        gap: 32px;
        align-items: flex-start;
    }

    .bg_content {
        /* border-radius: 16px; */
        background: #252525;
        padding: 10px 19px;
    }

    .left_content {
        width: 310px;
    }

    .p-card {
        max-width: 150px !important;
        margin: auto;
        position: relative;
        margin-bottom: 20px;
    }

    .img_person .img-fluid {
        width: 100%;
        height: auto;
    }

    .img_person .p-thumb {
        position: absolute;
        bottom: 26%;
        right: 4%;
        width: 80%;
        height: auto;
    }

    .img-fluid {
        max-width: 100%;
        height: auto;
    }

    .fom-pos {
        width: 25%;
        text-align: center;
        position: absolute;
        top: 12%;
        left: 5%;
        letter-spacing: 0;
        text_index: 0 0 2px #000;
        color: #fff;
    }

    .position-relative {
        position: relative !important;
    }

    .position-absolute {
        position: absolute !important;
    }

    .p-card .p-thumb {
        position: absolute;
        bottom: 26%;
        right: 4%;
        width: 80%;
        height: 50%
    }

    .p-card .fom-pos {
        width: 25%;
        text-align: center;
        position: absolute;
        top: 12%;
        left: 5%;
        letter-spacing: 0;
        text_index: 0 0 2px #000;
        color: #fff
    }

    .p-card .fom-pay {
        position: absolute !important;
        transform: translateX(-50%) !important;
        left: 50% !important;
        bottom: 2%;
        width: 100%
    }

    .p-card .fom-name {
        color: #040640;
        overflow: hidden
    }

    .p-card .fom-name img {
        width: 18px !important;
        height: auto
    }

    .p-card .fom-pay img {
        width: 16% !important;
        height: auto
    }

    .p-card .fom-pay .val {
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important
    }

    .p-card .form-level {
        position: absolute;
        right: 3%;
        bottom: 26%;
        line-height: 1;
        padding: 1px;
        text-align: center;
        width: 20%
    }

    .p-card .form-level .btn {
        width: 100%
    }

    .p-card .icon {
        bottom: 28.4%;
        width: 25.5%;
        height: 15.8%;
        left: 5%;
        background: #fff;
        border-radius: 50%;
        padding: 2px
    }

    p.name_person {
        font-weight: 700;
        font-size: 22px;
        line-height: 100%;
        text-align: center;
        color: rgba(239, 57, 0, 1);
        vertical-align: middle;
    }

    .des_person {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .des_person img {
        width: 26px;
        border-radius: 5px;
        height: auto;
    }

    .pos_person {
        color: rgba(175, 22, 22, 1);
        width: unset !important;
        background: unset !important;
        height: unset !important;
    }

    .des_person span {
        font-weight: 500;
        font-size: 16px;
        line-height: 40px;
        vertical-align: middle;
        background: #fff;
        width: 1px;
        height: 24px;
        font-weight: 700;
    }

    .lv_person {
        color: #fff;
        width: unset !important;
        background: unset !important;
        height: unset !important;
    }

    .data_person {
        color: #fff;
        /* padding: 0 24px; */
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .data_nav {
        color: rgba(221, 221, 221, 1);
        font-size: 14pX;
    }

    .fisrt_box {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
        margin-top: 15px;
    }

    .right_content {
        width: calc(100% - 340px);
    }

    .title_index {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .text_index {
        color: rgba(221, 221, 221, 1);
        font-size: 14px;
    }

    .num_index,
    .total-point {
        color: rgba(221, 221, 221, 1);
        font-size: 14px;
        font-weight: 700;
    }

    .this_index {
        width: calc((100% - 50px) / 3);
    }

    .ratio_bar {
        width: 100%;
        height: 8px;
        border-radius: 4px;
        background: rgba(69, 69, 69, 1);
    }

    .ratio_bar_in {
        height: 8px;
        border-radius: 4px;
        background: rgba(87, 202, 255, 1);
    }

    .title_index p {
        margin-bottom: 5px;
        font-size: 15px;
    }

    .title_second {
        display: flex;
        border-bottom: 1px solid rgba(153, 153, 153, 1);
    }

    .title_second h2 {
        font-weight: 700;
        font-size: 16px;
        line-height: 28px;
        text-align: center;
        vertical-align: middle;
        color: rgba(187, 187, 187, 1);
        min-width: 150px;
        margin: 0;
        padding-bottom: 10px;
    }

    .p_title.active {
        color: #fff;
        box-shadow: 0 2px 0 0 rgba(239, 57, 0, 1);
    }

    .data_second .title_index {
        width: calc((100% - 45px)/ 4);
        border-bottom: 0.5px solid rgba(153, 153, 153, 1)
    }

    .data_second .title_index p {
        font-size: 14px;
    }

    .data_second .title_index.data_second_all p {
        font-weight: 700;
    }

    .data_second .title_index.data_second_all .num_index,
    .data_second .title_index.data_second_all .total-point {
        font-size: 16px;
    }

    .data_second {
        gap: 15px;
        width: 100%;
    }

    .title_index.data_second_all {
        margin-left: 20px;
    }

    .third_box .title_second {
        border-bottom: none;
    }

    .third_box .p_title.active {
        box-shadow: unset;
        text-align: left;
        border-top: 3px solid #ef9003;
        border-bottom: 1px solid #000;
        width: 100%;
    }

    .ovr_set img {
        width: 100%;
    }

    .ovr_set {
        max-width: 100%;
    }

    .ovr_set .position {
        position: absolute;
        text-align: center;
        line-height: 1;
        color: #fff;
        font-size: 70%;
        font-weight: 600;
        width: 5%;
        transform: translate(-50%, -50%) !important
    }

    .ovr_set .position.st {
        top: 52%;
        right: 4%
    }

    .ovr_set .position.lw {
        top: 17%;
        right: 15.8%
    }

    .ovr_set .position.cf {
        top: 52%;
        right: 15.8%
    }

    .ovr_set .position.rw {
        bottom: 8%;
        right: 15.8%
    }

    .ovr_set .position.cam {
        top: 52%;
        right: 27.5%
    }

    .ovr_set .position.lm {
        top: 29%;
        right: 39.5%
    }

    .ovr_set .position.cm {
        top: 52%;
        right: 39.5%
    }

    .ovr_set .position.rm {
        top: 76%;
        right: 39.5%
    }

    .ovr_set .position.cdm {
        top: 52%;
        left: 43.8%
    }

    .ovr_set .position.lwb {
        top: 17%;
        left: 32%
    }

    .ovr_set .position.cb {
        top: 52%;
        left: 32%
    }

    .ovr_set .position.rwb {
        top: 87%;
        left: 32%
    }

    .ovr_set .position.lb {
        top: 25%;
        left: 20%
    }

    .ovr_set .position.sw {
        top: 52%;
        left: 20%
    }

    .ovr_set .position.rb {
        top: 79.5%;
        left: 20%
    }

    .ovr_set .position.gk {
        top: 52%;
        left: 8%
    }

    .data_4th img {
        width: 80px;
    }

    .bg_thead {
        background-color: #535353;
    }

    .bg_tbody {
        background-color: #2d2d2d;
    }

    .table_4th tr {
        border: none;
    }

    .table_4th {

        color: #FFF;
        width: 100%;
    }

    .table_4th .text-white {
        color: rgba(221, 221, 221, 1) !important;
        font-size: 14px;
    }

    .bg_thead {
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
    }

    .bg_tbody tr:last-child td {
        border-bottom-left-radius: 16px;
        border-bottom-right-radius: 16px;
    }

    .box_list_detail {
        width: 100%;
        border-bottom: 1px solid #000;
        padding-bottom: 15px;
    }

    .list_person_info {
        display: flex;
        flex-wrap: wrap;
        gap: 15px 25px;
        margin-top: 15px;
    }

    .title_list_detail {
        font-size: 14px;
        font-weight: 600;
        position: relative;
    }


    .des_box {
        font-size: 13px;
        text-align: justify;
        margin-bottom: 10px;
        width: calc(100% + 38px);
        margin-left: -19px;
        padding: 0px 19px 10px;
        line-height: 2;
            max-height: 130px;
    overflow: hidden;
    }

    .des_cs_chung {
        margin-bottom: 0;
        margin-top: 10px;
        border-top: 1px solid #000;
        border-bottom: none;
        padding: 10px 19px 0px;
    }

    .des_box li,
    .des_box p {
        margin-bottom: 6pt;
    }

    h1.p_title.bg_content.active {
        font-size: 20px;
        font-weight: 600;
        line-height: 1.5;
    }

    .des_box ul {
        list-style: disc;
        padding-left: 20px;
    }
.fade {
    position: absolute;
    bottom: 0;
    left: -19px;
    right: 0;
    height: 100px;
    background: linear-gradient(to bottom, rgb(255 255 255 / 0%), rgb(43 42 42));
    width: calc(100% + 38px);
}.btn_load {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    text-align: center;
    background: unset;
    color: #fff;
    cursor: pointer;
}

.re_cnt {
    position: relative;
    padding-bottom: 20px;
}
    @media screen and (max-width: 768px) {
        .body_width {
            flex-direction: column;
        }

        .left_content {
            width: 100%;
        }

        .right_content {
            width: 100%;
        }

        .this_index {
            width: 100%;
        }

        .bg_content {
            padding: 20px;
            gap: 12px;
        }

        .data_person {
            padding: 0;
            gap: 12px;
        }

        .data_second .title_index {
            width: 100%;
        }

        .text_index {
            font-size: 15px;
        }

        .num_index {
            font-size: 16px;
        }

        .table_4th td {
            font-size: 14px;
            padding: 1rem !important;
        }

        .list_person_info {
            display: none;
        }

        .box_list_detail:hover .list_person_info {
            display: flex;
            flex-direction: column;
        }

        .title_list_detail:after {
            content: "<";
            position: absolute;
            right: 0;
            rotate: 270deg;
        }

        .box_list_detail:hover .title_list_detail:after {
            rotate: 90deg;
        }
    }
</style>
<script>
    updateTotal()

    function updateTotal() {
        var total = 0;

        $(".num_index").each(function() {
            var foNum = $(this).text();
            total += parseInt(foNum);
        });

        $(".total-point").text(total);

    }

    document.addEventListener("DOMContentLoaded", function() {
        const images = document.querySelectorAll("[data-toggle='tooltip']");

        images.forEach(img => {
            const tooltip = document.createElement("div");
            tooltip.classList.add("tooltip");
            tooltip.textContent = img.getAttribute("alt");
            document.body.appendChild(tooltip);

            img.addEventListener("mouseover", (event) => {
                tooltip.style.visibility = "visible";
                tooltip.style.opacity = "1";
                tooltip.style.left = event.pageX + "px";
                tooltip.style.top = event.pageY - 30 + "px";
            });

            img.addEventListener("mouseout", () => {
                tooltip.style.visibility = "hidden";
                tooltip.style.opacity = "0";
            });
        });
    });

    function updateFoNum() {
        var val1 = $(".form-level button").text()
        var val2 = $(".lv-selector div").text()
        $(".fo-numb").each(function() {
            var num = $(this).attr('o-val')
            num = parseInt(num) + parseInt(val1) - 1
            for (var i = 1; i <= val2; i++) {
                if (i > 1 && i < 5) {
                    num = num + 1
                }
                if (i > 4 && i <= 6) {
                    num = num + 2
                }
                if (i == 7) {
                    num = num + 3
                }
                if (i > 7 && i <= 9) {
                    num = num + 4
                }
                if (i == 10) {
                    num = num + 5
                }
            }
            $(this).parents('.this_index').find('.num_index').text(num)
            $(this).parents('.title_index').find('.num_index').text(num)
        })
        updateTotal()
    }
    $("body").on("click", ".player-lever .lv-selector-item", function() {
        var text = $(this).attr("data-val")
        $('.lv-selector-item').removeClass("btn-warning")
        $('.lv-selector-item').addClass("btn-outline-warning")
        $(this).addClass("btn-warning")
        $(this).removeClass("btn-outline-warning")
        $(".player-lever .dropdown-menu").removeClass("show")
        for (var i = 1; i <= 5; i++) {
            $(".lv-selector div").removeClass("lv-" + i)
        }
        $(".lv-selector div").addClass("lv-" + text)
        $(".lv-selector div").text(text)
        updateFoNum()
    })

    $("body").on("click", ".dropdown-item", function() {
        var value = $(this).text()
        for (var i = 1; i <= 10; i++) {
            $(".form-level button").removeClass("lv-" + i)
        }
        $(".form-level button").addClass("lv-" + value)
        $(".form-level button").text(value)
        $(".form-level .dropdown-menu").removeClass("show")
        updateFoNum()
    })

    $("body").on("click", ".form-level button", function() {
        $(".form-level .dropdown-menu").toggleClass("show")
    })

    $("body").on("click", ".lv-selector", function() {
        $(".player-lever .dropdown-menu").toggleClass("show")
    })
    $("body").on("click", ".pos-attr a", function() {
        var dataPos = $(this).attr('data-pos')
        if (dataPos == "all") {
            $(".align-items-stretch .attr-item").show()
            $(".align-items-stretch .attr-item").addClass("d-flex")
        } else {
            $(".align-items-stretch .attr-item").hide()
            $(".align-items-stretch .attr-item").removeClass("d-flex")
            $(".align-items-stretch .attr-item").each(function() {
                var dataPosItem = $(this).attr("data-pos")
                console.log(dataPosItem, dataPos)
                if (dataPosItem.includes(dataPos)) {
                    $(this).show()
                    $(this).addClass("d-flex")
                }
            })
        }
    })

    function showDetail(personId) {
        var url = "/api/person/show-detail"
        var data = new FormData($("#form-search")[0]);
        data.append("person_id", personId);
        $.ajax({
            url: url,
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                $(".tooltip").remove()
                $(".fo4db-player").html(response)
                const images = document.querySelectorAll("[data-toggle='tooltip']");
                images.forEach(img => {
                    const tooltip = document.createElement("div");
                    tooltip.classList.add("tooltip");
                    tooltip.textContent = img.getAttribute("alt");
                    document.body.appendChild(tooltip);

                    img.addEventListener("mouseover", (event) => {
                        tooltip.style.visibility = "visible";
                        tooltip.style.opacity = "1";
                        tooltip.style.left = event.pageX + "px";
                        tooltip.style.top = event.pageY - 30 + "px";
                    });

                    img.addEventListener("mouseout", () => {
                        tooltip.style.visibility = "hidden";
                        tooltip.style.opacity = "0";
                    });
                });
            },
            error: function(xhr) {
                alert('Thất bại');
            }
        });
    }
    var isExpanded = false;
$('.btn_load').click(function () {
 if (isExpanded) {
        $(this).parent().find('.des_box').css('max-height', '130px');
        $(this).css('rotate','-90deg');
         $(this).parent().find('.fade').show();
    } else {
         $(this).parent().find('.des_box').css('max-height', 'unset');
        $(this).css('rotate','90deg');
         $(this).parent().find('.fade').hide();
    }
    isExpanded = !isExpanded;
    
});
</script>

</html>