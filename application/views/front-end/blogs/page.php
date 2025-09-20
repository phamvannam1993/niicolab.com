<!DOCTYPE html> <html lang="vi">
<link rel="stylesheet" href="/assets/css/all.min.css">
<link rel="stylesheet" href="/assets/css/materialdesignicons.min.css">
<link rel="stylesheet" href="/assets/css/animate.css">
<link rel="stylesheet" href="/assets/css/hover-image.css">
<link rel="stylesheet" href="/assets/css/app1.css?v=4.6">
<link rel="stylesheet" href="/assets/css/app3.css?v=4.6">
<link rel="stylesheet" href="/assets/css/app2.css?v=4.6">
<link rel="stylesheet" href="/assets/css/custom.css?v=4.6">
<?php $this->load->view("includes/head"); ?>
<link rel="stylesheet" href="/assets/css/main2.css?v=4.6">
<link rel="stylesheet" href="/assets/css/page.css">
<style>
    .tooltip {
        position: absolute;
        background-color: black;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 14px;
        white-space: nowrap;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .active img {
        border: 2px solid #dd3601;
    }

    .content_page {
        margin: auto;
        margin-top: 0;
        color: #fff;
        border-radius: 4px;
        position: relative;
        cursor: pointer;
        margin-bottom: 16px;
        padding: 20px;
        border: 1px solid #2f3447;
    }

    .box_content h2,
    .box_content h2 span,
    .box_content h2 p {
        font-weight: 700 !IMPORTANT;
        font-size: 24px !important;
        line-height: 32px !important;
        color: #fff !important;
        text-align: left !important;
        margin: 12px 0 !important;
    }

    .box_content h3 span,
    .box_content h3 {
        font-size: 23px !important;
        line-height: 32px !important;
        font-weight: 600 !important;
        margin-bottom: 12px !important;
        color: #fff !important;
        text-align: left !important;
    }

    .box_content h4 span,
    .box_content h4 p,
    .box_content h4 {
        font-size: 18px !important;
        line-height: 30px !important;
        font-weight: 500 !important;
        margin-bottom: 12px !important;
        color: #fff !important;
        text-align: left !important;
    }

    .box_content h5,
    .box_content h6,
    .box_content h5 span,
    .box_content h6 span,
    .box_content h5 p,
    .box_content h6 p {
        font-weight: 500 !important;
        color: #fff !important;
        text-align: left !important;
    }

    .box_content th,
    .box_content td {
        border: none !important;
        border-bottom: 1px solid #000 !important;
        border-left: 1px solid #000 !important;
        text-align: center !important;
        padding: 10px;
    }

    .box_content table {
        width: 100% !important;
        border-spacing: 0px !important;
        border: 1px solid #000 !important;
        border-bottom: none !important;
        border-color: black !important;
    }

    .box_content th:first-child,
    .box_content td:first-child {
        border-left: none !important;
    }

    .box_content table p,
    .box_content table span {
        margin-bottom: 0 !important;
        font-size: 15px !important;
        line-height: 1.5 !important;
    }

    .box_content table th p {
        text-align: center !important;
        font-weight: 700;
    }

    .box_content a {
        font-weight: bold;
        font-size: 15px;
        color: #009cff;
    }

    .box_content p,
    .box_content span {
        margin-bottom: 10px !important;
        font-size: 15px !important;
        line-height: 1.5 !important;
        text-align: justify !important;
        white-space: unset !important;
        word-wrap: break-word;
    }

    .box_content a p,
    .box_content a span {
        color: unset !important;
    }

    .box_content ul {
        padding: 0 !important;
        padding-left: 30px !important;
        list-style: disc;
        display: list-item;
    }

    .box_content ul li {
        line-height: 1.5 !important;
        white-space: unset !important;
        margin: 0 0 10px 0 !important;
    }

    .box_content img {
        width: 100%;
    }

    figcaption {
        font-size: 16px;
        text-align: center;
        font-style: italic;
        background: #ccc;
        line-height: 28px;
    }

    figure {
        margin: auto;
        width: 100%;
        margin-bottom: 10pt;
    }

    .title_h1 {
        line-height: 1.3;
        color: #fff;
        font-size: 30px;
        font-weight: 700;
        margin: 0;
        margin-bottom: 10pt;
    }

    .box_author {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .box_date {
        display: flex;
        align-items: center;
    }

    @media (min-width: 768px) {
        .col-md-12 {
            flex: 0 0 100%;
            max-width: 70%;
            margin-left: 15%;
        }
    }
</style>

<body>
    <div id="app">
        <div id="the-layout" class="layout-fo4db-compare hasquery bg-layout" style="background-color:#2b2a2a">
            <?php $this->load->view("includes/header"); ?>
            <div class="mainwidth main-container">
                <div id="mainlayout" class="row">
                    <div class="col">

                        <div class="container_widget_about body_width">
                            <div class="breadcrumb">
                                <div class="breadcrumb_cate">
                                    <div class="breadcrumb_home">
                                        <a href="/" class="this_breadcrumb">
                                            <svg class="sc-cJSrbW kFhJXo" xmlns="http://www.w3.org/2000/svg" width="17.1" height="16" viewBox="0 0 17.067 16">
                                                <path fill="rgb(247, 141, 3)" d="M8.533 0l8.533 8.533h-2.133V16h-4.266v-5.333H6.4V16H2.133V8.533H0z"></path>
                                            </svg>
                                        </a>
                                        <div class="breadcrumb_after breadcrumb_after_home"></div>
                                    </div>
                                    <div class="breadcrumb_page">
                                        <div class="_4q7jo">
                                            <a href="#" class="this_breadcrumb"><span class="_1Pu8x">Trang chủ > <?= $pages['meta_key'] ?></span></a>
                                            <div class="breadcrumb_after"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="left_detail">
                                <div class="content_blog" id="content_blog">
                                <h1 class="title_h1"><?= $pages['meta_title'] ?></h1>
                                <div class="box_author">
                                    <div class="box_date">
                                        <p style="margin: 0 !important;" class="date_blog">
                                            <?= replace_date($pages['updated_at'])  ?>
                                        </p>
                                    </div>
                                </div>
                                    <?= $pages['content'] ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<?php $this->load->view("includes/footer"); ?>

</html>
<script>
    updateTotal()

    function updateTotal() {
        var total = 0
        $(".align-items-stretch").find(".val.fo-numb").each(function() {
            var foNum = $(this).text()
            total = total + parseInt(foNum)
        })
        $(".total-point").text(total)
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
            $(this).text(num)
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
</script>