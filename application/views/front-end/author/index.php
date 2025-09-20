<!DOCTYPE html>
<html lang="vi">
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
<link rel="stylesheet" href="/assets/css/author.css">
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
        <div id="the-layout" class="layout-fo4db-compare hasquery bg-layout" style="background-color: #2b2a2a">
            <?php $this->load->view("includes/header"); ?>
            <div class="mainwidth main-container">
                <div id="mainlayout" class="row">
                    <div class="col">
                        <div class="container_width">
                            <div class="content_page" id="content_page">
                                <h1><?= $title ?></h1>
                                <?= $author['content'] ?>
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