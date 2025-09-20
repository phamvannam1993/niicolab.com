<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view("includes/head"); ?>
<link rel="stylesheet" href="/assets/css/main.css?v=<?= time() ?>">
<link rel="stylesheet" href="/assets/css/main2.css?v=<?= time() ?>">
<link rel="stylesheet" href="/assets/css/search.css?v=<?= time() ?>">
<link rel="stylesheet" href="/assets/css/home.css?v=<?= time() ?>">
<link href="https://fonts.googleapis.com/css2?family=Tilt+Warp&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<body>
   <div id="app">
      <div  class="hasquery bg-layout" style="margin-top: -55px;">
         <?php $this->load->view("includes/header"); ?>
         <div class="banner">
             <div class="container">
               <div class="banner-content">
                  <h1>Khám phá,<br>Xây team, mua ngay<br>Bộ dữ liệu cầu thủ FO4</h1>
                  <p>Chỉ số theo mùa, vị trí tối ưu, chỉ số ẩn, đề xuất team & link tải PDF</p>
                  <a href="#" class="btn-home btn-cau-thu"><img src="/assets/images/ellipse.png"> <img class="arrow-forward" src="/assets/images/arrow_forward.png"> cầu thủ nổi bật</a>
                  <a href="#" class="btn-home btn-xay-team"><img src="/assets/images/ellipse.png"> <img class="arrow-forward" src="/assets/images/arrow_forward.png"> Xây team ngay</a>
               </div>
            </div>
         </div>
      </div>
      <div class="container">
         <section class="card-season">
         <h2>Mùa thẻ nổi bật</h2>
         <div class="top-bar">
               <!-- Nút Filter -->
               <button class="icon-btn icon-filter">
                  <img src="/assets/images/icon-filter.png">
               </button>

               <!-- Ô Search -->
               <div class="search-box">
                  <input type="text" placeholder="Tìm kiếm mùa giải">
                  <button><img src="/assets/images/search.png"></button>
               </div>
            </div>
         <div class="card-season-box">
        
            <div class="card-season-list">
               <!-- Các icon mùa -->
               <?php for($i = 1; $i < 40; $i++) { ?>
                  <img src="/assets/images/tournaments/1360.png" alt="1360">
                  <img src="/assets/images/tournaments/1360.png" alt="1360">
               <?php } ?>
            </div>
         </div>
            <div class="more">
               <a href="#">→ Xem thêm</a>
            </div>
         </section>

         <section class="player-grid">
            <h2 class="title-person">Danh sách cầu thủ FO4</h2>   
             <div class="top-bar">
                  <!-- Nút Filter -->
                  <button class="icon-btn icon-filter">
                     <img src="/assets/images/icon-filter.png">
                  </button>

                  <!-- Ô Search -->
                  <div class="search-box">
                     <input type="text" placeholder="Tìm kiếm mùa giải">
                     <button><img src="/assets/images/search.png"></button>
                  </div>

                  <!-- Nút Giỏ hàng -->
                  <button class="icon-btn icon-cart">
                     <img src="/assets/images/icon_cart.png">
                  </button>
               </div>
            <div class="player-grid-box">
      
            <div class="player-card">
                  <div class="card-header">
                     <img src="/assets/images/77407.png" alt="Avatar" class="avatar" />
                     <div class="info">
                        <h2 class="name">Abédi Pelé</h2>
                        <div class="nation">
                           Ghana <img src="/assets/teams/team667.png" alt="Ghana Flag" class="flag" />
                        </div>
                     </div>
                  </div>
                  <ul class="player-stats">
                  <li><span>Ngày sinh</span> <strong class="position">5/11/1964</strong></li>
                  <li><span>CLB</span> <img src="/assets/teams/team667.png" alt="CU" class="club-icon"></li>
                  <li><span>Vị trí</span> <strong class="position">Tiền vệ</strong></li>
                  <li><span>Cân nặng</span> <strong class="position">67 kg</strong></li>
                  <li><span>Chiều cao</span> <strong class="position">67 kg</strong></li>
                  </ul>
                  <div class="player-actions">
                  <a href="#" class="btn-detail">Chi tiết →</a>
                  <button class="btn-cart"><img src="/assets/images/icon_cart.png"></button>
                  </div>
               </div>

               <div class="player-card">
                  <div class="card-header">
                     <img src="/assets/images/77407.png" alt="Avatar" class="avatar" />
                     <div class="info">
                        <h2 class="name">Abédi Pelé</h2>
                        <div class="nation">
                           Ghana <img src="/assets/teams/team667.png" alt="Ghana Flag" class="flag" />
                        </div>
                     </div>
                  </div>
                  <ul class="player-stats">
                  <li><span>Ngày sinh</span> <strong>5/11/1964</strong></li>
                  <li><span>CLB</span> <img src="/assets/teams/team667.png" alt="CU" class="club-icon"></li>
                  <li><span>Vị trí</span> <strong class="position">Tiền vệ</strong></li>
                  <li><span>Cân nặng</span> 67 kg</li>
                  <li><span>Chiều cao</span> 174 cm</li>
                  </ul>
                  <div class="player-actions">
                  <a href="#" class="btn-detail">Chi tiết →</a>
                  <button class="btn-cart"><img src="/assets/images/icon_cart.png"></button>
                  </div>
               </div>

               <div class="player-card">
                  <div class="card-header">
                     <img src="/assets/images/77407.png" alt="Avatar" class="avatar" />
                     <div class="info">
                        <h2 class="name">Abédi Pelé</h2>
                        <div class="nation">
                           Ghana <img src="/assets/teams/team667.png" alt="Ghana Flag" class="flag" />
                        </div>
                     </div>
                  </div>
                  <ul class="player-stats">
                  <li><span>Ngày sinh</span> <strong>5/11/1964</strong></li>
                  <li><span>CLB</span> <img src="/assets/teams/team667.png" alt="CU" class="club-icon"></li>
                  <li><span>Vị trí</span> <strong class="position">Tiền vệ</strong></li>
                  <li><span>Cân nặng</span> 67 kg</li>
                  <li><span>Chiều cao</span> 174 cm</li>
                  </ul>
                  <div class="player-actions">
                  <a href="#" class="btn-detail">Chi tiết →</a>
                  <button class="btn-cart"><img src="/assets/images/icon_cart.png"></button>
                  </div>
               </div>

                <!-- copy player-card thêm các cầu thủ khác -->
                <div class="player-card">
                  <div class="card-header">
                     <img src="/assets/images/77407.png" alt="Avatar" class="avatar" />
                     <div class="info">
                        <h2 class="name">Abédi Pelé</h2>
                        <div class="nation">
                           Ghana <img src="/assets/teams/team667.png" alt="Ghana Flag" class="flag" />
                        </div>
                     </div>
                  </div>
                  <ul class="player-stats">
                  <li><span>Ngày sinh</span> <strong>5/11/1964</strong></li>
                  <li><span>CLB</span> <img src="/assets/teams/team667.png" alt="CU" class="club-icon"></li>
                  <li><span>Vị trí</span> <strong class="position">Tiền vệ</strong></li>
                  <li><span>Cân nặng</span> 67 kg</li>
                  <li><span>Chiều cao</span> 174 cm</li>
                  </ul>
                  <div class="player-actions">
                  <a href="#" class="btn-detail">Chi tiết →</a>
                     <button class="btn-cart"><img src="/assets/images/icon_cart.png"></button>
                  </div>
               </div>
           
            </div>
            <div class="more">
               <a href="#">→ Xem thêm</a>
            </div>
            </section>
      </div>
      <section class="squad-builder-2">
         <div class="squad-container">
            <div class="squad-left">
               <h2>SQUAD BUILDER</h2>
               <p class="subtitle">KÉO–THẢ ĐỘI HÌNH CÂN LƯƠNG - XÂY DỰNG TEAM FO4</p>
               <ul>
               <li>Chọn sơ đồ chiến thuật (4-2-3-1, 4-3-3, 3-5-2...).</li>
               <li>Thêm cầu thủ từ database bằng cách kéo thả.</li>
               <li>Tự động tính tổng lương, giá trị TTCN.</li>
               <li>Kiểm tra hiệu ứng Team Color.</li>
               </ul>
               <p class="note">
               Điểm tiện lợi là bạn có thể lưu đội hình để truy cập lại, hoặc chia sẻ link cho bạn bè,
               đồng đội. Đây là công cụ cực kỳ hữu ích khi bạn muốn thử nghiệm nhiều đội hình khác nhau
               trước khi đầu tư mua cầu thủ trong game.
               </p>
               <a href="#" class="btn-home btn-xay-team"><img src="/assets/images/ellipse.png"> <img class="arrow-forward" src="/assets/images/arrow_forward.png"> Xây team ngay</a>
            </div>
         </div>
         </section>

         <section class="benefit-section">
  <div class="benefit-container">
    <!-- Cột trái -->
    <div class="benefit-left">
      <h2>LỢI ÍCH KHI SỬ DỤNG DỮ LIỆU CẦU THỦ FO4</h2>
      <div class="benefit-box">
      <img src="/assets/images/icon_left.png" class="icon-left">
        <span>Dữ liệu cập nhật nhanh chóng</span>
         <img src="/assets/images/icon_1.png">
      </div>
      <div class="benefit-box">
      <img src="/assets/images/icon_left.png" class="icon-left">
        <span>Giao diện trực quan</span>
        <img src="/assets/images/icon_2.png">
      </div>
      <div class="benefit-box">
      <img src="/assets/images/icon_left.png" class="icon-left">
        <span>Đa dạng công cụ</span>
        <img src="/assets/images/icon_3.png">
      </div>
      <div class="benefit-box">
      <img src="/assets/images/icon_left.png" class="icon-left">
        <span>Cộng đồng người dùng đông đảo</span>
        <img src="/assets/images/icon_4.png">
      </div>
    </div>

    <!-- Cột phải -->
    <div class="benefit-right">
      <h2>CHÍNH SÁCH:</h2>
      <div class="benefit-box">
        <img src="/assets/images/icon_left.png" class="icon-left">
        <span>Thanh toán nhanh</span>
        <img src="/assets/images/icon_5.png">
      </div>
      <div class="benefit-box">
      <img src="/assets/images/icon_left.png" class="icon-left">
        <span>Tải PDF tức thì</span>
        <img src="/assets/images/icon_6.png">
      </div>
      <div class="benefit-box">
      <img src="/assets/images/icon_left.png" class="icon-left">
        <span>Hỗ trợ cập nhật nếu chỉ số thay đổi nhỏ.</span>
        <img src="/assets/images/icon_7.png">
      </div>
    </div>
  </div>
</section>

<section class="feedback-section">
        <h1 class="section-title">ĐÁNH GIÁ TỪ NGƯỜI DÙNG</h1>
        <div class="feedback-container">
            <div class="feedback-item">
                <img class="feedback-img" src="/assets/images/avatar_1.png" alt="H. Nam">
                <div class="feedback-text">
                    <p class="name">H. Nam, Hà Nội</p>
                    <p class="date">Ngày: 01/01/2025, Lượt tải: 120</p>
                    <p class="comment">Dữ liệu chi tiết và gợi ý vị trí giúp tối ưu Rashford mùa EBS trong 2 trận là thấy khác biệt. Tải PDF nhanh, trình bày rõ ràng, dễ áp dụng trong rank.</p>
                </div>
            </div>
            <div class="feedback-item">
                <img class="feedback-img" src="/assets/images/avatar_2.png" alt="L. Phúc">
                <div class="feedback-text">
                    <p class="name">L. Phúc, TP.HCM</p>
                    <p class="date">Ngày: 01/01/2025, Lượt tải: 120</p>
                    <p class="comment">Chỉ số ấn và so sánh 3 phương án cùng vai trò giúp lựa chọn nhanh hơn. Gọi ý chinh thuận - đã sử dụng cái dạng cán.</p>
                </div>
            </div>
            <div class="feedback-item">
                <img class="feedback-img" src="/assets/images/avatar_3.png" alt="T. Quân">
                <div class="feedback-text">
                    <p class="name">T. Quân, Đà Nẵng</p>
                    <p class="date">Ngày: 01/01/2025, Lượt tải: 120</p>
                    <p class="comment">Combo 3 tiền vệ trung tâm kèm preset đội hình rất đáng tiền, đồ mắt công thử nghiệm. Gợi ý Work Rate và Playstyle chuẩn meta hiện tại.</p>
                </div>
            </div>
            <div class="feedback-item">
                <img class="feedback-img" src="/assets/images/avatar_4.png" alt="Duy Lâm">
                <div class="feedback-text">
                    <p class="name">Duy Lâm</p>
                    <p class="date">Ngày: 01/01/2025, Lượt tải: 120</p>
                    <p class="comment">Support phần hồi nhanh khi có patch, bản cập nhật PDF kèm ghi chú điều chỉnh AI chạy chỗ là điểm cộng.</p>
                </div>
            </div>
            <div class="feedback-item">
                <img class="feedback-img" src="/assets/images/avatar_5.png" alt="Bảo Long">
                <div class="feedback-text">
                    <p class="name">Bảo Long</p>
                    <p class="date">Ngày: 01/01/2025, Lượt tải: 120</p>
                    <p class="comment">Kéo thả đội hình và auto đề xuất theo ngân sách rất tiện. Một nội dung thêm tốt là vào ghi chi tiết kiệm những sai.</p>
                </div>
            </div>
            <div class="feedback-item">
                <img class="feedback-img" src="/assets/images/avatar_6.png" alt="Hoài Nam">
                <div class="feedback-text">
                    <p class="name">Hoài Nam</p>
                    <p class="date">Ngày: 01/01/2025, Lượt tải: 120</p>
                    <p class="comment">So sánh 3 lựa chọn cùng vị trí (giá/OVR/chỉ số ấn) giúp tiết kiệm chi phí thú vị. Đặc biệt hữu ích với người chơi mới.</p>
                </div>
            </div>
        </div>
    </section>
    
   </div>
   <div class="container">
      <div class="scroll-box">
         <div class="box-header">
            <h2>NGHIỀN FCO - CHỈ SỐ CẦU THỦ, CÂN LƯƠNG, <br> TÍNH THUẾ, NÂNG CẤP, TẠO THẺ, TEAM COLOR FC ONLINE</h2>
            <a href="#" class="btn-home btn-xem-them"><img src="/assets/images/ellipse.png"> <img class="arrow-forward" src="/assets/images/arrow_forward.png">XEM THÊM</a>
         </div>
       
         <div class="scroll-content">
            <p>
               Trong FC Online (FC Online hay tên gọi cũ là Fifa Online 4), mọi chi tiết nhỏ từ chỉ số cầu thủ, mức lương, thuế TTCN cho đến hiệu ứng Team Color đều ảnh hưởng trực tiếp đến sức mạnh đội hình. Tuy nhiên, việc tự mình theo dõi và tính toán những thông số này lại tốn khá nhiều thời gian, dễ gây nhầm lẫn. Nghiền FCO ra đời như một "trợ thủ đắc" của các HLV FO4, mang đến kho dữ liệu cầu thủ chuẩn xác và bộ công cụ hỗ trợ đa dạng. Với Nghiền FCO , bạn có thể tra cứu nhanh, xây dựng đội hình tối ưu, tính toán chi phí chính xác và nâng cao trải nghiệm chơi game.
            </p>
            <p>
               Trong FC Online (FC Online hay tên gọi cũ là Fifa Online 4), mọi chi tiết nhỏ từ chỉ số cầu thủ, mức lương, thuế TTCN cho đến hiệu ứng Team Color đều ảnh hưởng trực tiếp đến sức mạnh đội hình. Tuy nhiên, việc tự mình theo dõi và tính toán những thông số này lại tốn khá nhiều thời gian, dễ gây nhầm lẫn. Nghiền FCO ra đời như một "trợ thủ đắc" của các HLV FO4, mang đến kho dữ liệu cầu thủ chuẩn xác và bộ công cụ hỗ trợ đa dạng. Với Nghiền FCO , bạn có thể tra cứu nhanh, xây dựng đội hình tối ưu, tính toán chi phí chính xác và nâng cao trải nghiệm chơi game.
            </p>
            <p>
               Trong FC Online (FC Online hay tên gọi cũ là Fifa Online 4), mọi chi tiết nhỏ từ chỉ số cầu thủ, mức lương, thuế TTCN cho đến hiệu ứng Team Color đều ảnh hưởng trực tiếp đến sức mạnh đội hình. Tuy nhiên, việc tự mình theo dõi và tính toán những thông số này lại tốn khá nhiều thời gian, dễ gây nhầm lẫn. Nghiền FCO ra đời như một "trợ thủ đắc" của các HLV FO4, mang đến kho dữ liệu cầu thủ chuẩn xác và bộ công cụ hỗ trợ đa dạng. Với Nghiền FCO , bạn có thể tra cứu nhanh, xây dựng đội hình tối ưu, tính toán chi phí chính xác và nâng cao trải nghiệm chơi game.
            </p>
            <p>
               Trong FC Online (FC Online hay tên gọi cũ là Fifa Online 4), mọi chi tiết nhỏ từ chỉ số cầu thủ, mức lương, thuế TTCN cho đến hiệu ứng Team Color đều ảnh hưởng trực tiếp đến sức mạnh đội hình. Tuy nhiên, việc tự mình theo dõi và tính toán những thông số này lại tốn khá nhiều thời gian, dễ gây nhầm lẫn. Nghiền FCO ra đời như một "trợ thủ đắc" của các HLV FO4, mang đến kho dữ liệu cầu thủ chuẩn xác và bộ công cụ hỗ trợ đa dạng. Với Nghiền FCO , bạn có thể tra cứu nhanh, xây dựng đội hình tối ưu, tính toán chi phí chính xác và nâng cao trải nghiệm chơi game.
            </p>
            <p>
               Trong FC Online (FC Online hay tên gọi cũ là Fifa Online 4), mọi chi tiết nhỏ từ chỉ số cầu thủ, mức lương, thuế TTCN cho đến hiệu ứng Team Color đều ảnh hưởng trực tiếp đến sức mạnh đội hình. Tuy nhiên, việc tự mình theo dõi và tính toán những thông số này lại tốn khá nhiều thời gian, dễ gây nhầm lẫn. Nghiền FCO ra đời như một "trợ thủ đắc" của các HLV FO4, mang đến kho dữ liệu cầu thủ chuẩn xác và bộ công cụ hỗ trợ đa dạng. Với Nghiền FCO , bạn có thể tra cứu nhanh, xây dựng đội hình tối ưu, tính toán chi phí chính xác và nâng cao trải nghiệm chơi game.
            </p>
            <p>
               Trong FC Online (FC Online hay tên gọi cũ là Fifa Online 4), mọi chi tiết nhỏ từ chỉ số cầu thủ, mức lương, thuế TTCN cho đến hiệu ứng Team Color đều ảnh hưởng trực tiếp đến sức mạnh đội hình. Tuy nhiên, việc tự mình theo dõi và tính toán những thông số này lại tốn khá nhiều thời gian, dễ gây nhầm lẫn. Nghiền FCO ra đời như một "trợ thủ đắc" của các HLV FO4, mang đến kho dữ liệu cầu thủ chuẩn xác và bộ công cụ hỗ trợ đa dạng. Với Nghiền FCO , bạn có thể tra cứu nhanh, xây dựng đội hình tối ưu, tính toán chi phí chính xác và nâng cao trải nghiệm chơi game.
            </p>
            <p>
               Trong FC Online (FC Online hay tên gọi cũ là Fifa Online 4), mọi chi tiết nhỏ từ chỉ số cầu thủ, mức lương, thuế TTCN cho đến hiệu ứng Team Color đều ảnh hưởng trực tiếp đến sức mạnh đội hình. Tuy nhiên, việc tự mình theo dõi và tính toán những thông số này lại tốn khá nhiều thời gian, dễ gây nhầm lẫn. Nghiền FCO ra đời như một "trợ thủ đắc" của các HLV FO4, mang đến kho dữ liệu cầu thủ chuẩn xác và bộ công cụ hỗ trợ đa dạng. Với Nghiền FCO , bạn có thể tra cứu nhanh, xây dựng đội hình tối ưu, tính toán chi phí chính xác và nâng cao trải nghiệm chơi game.
            </p>
            <p>
               Trong FC Online (FC Online hay tên gọi cũ là Fifa Online 4), mọi chi tiết nhỏ từ chỉ số cầu thủ, mức lương, thuế TTCN cho đến hiệu ứng Team Color đều ảnh hưởng trực tiếp đến sức mạnh đội hình. Tuy nhiên, việc tự mình theo dõi và tính toán những thông số này lại tốn khá nhiều thời gian, dễ gây nhầm lẫn. Nghiền FCO ra đời như một "trợ thủ đắc" của các HLV FO4, mang đến kho dữ liệu cầu thủ chuẩn xác và bộ công cụ hỗ trợ đa dạng. Với Nghiền FCO , bạn có thể tra cứu nhanh, xây dựng đội hình tối ưu, tính toán chi phí chính xác và nâng cao trải nghiệm chơi game.
            </p>
            <p>... (có thể thêm đoạn dài để test scroll)</p>
         </div>
      </div>            
   </div>
  
   <div class="lucky-box-wrapper">
  <div class="lucky-box">
    <h2>VÉ SỐ TÀI LỘC NGHIỀN FC ONLINE</h2>
    <p>Cơ hội cho người chơi của nghiền FC Online trúng thưởng với các con số để trúng thưởng thẻ nạp FC Online Garena.</p>

    <div class="lucky-box-inner">
      <!-- Chọn số -->
      <div class="choose-number">
        <label for="lucky-number">Chọn số:</label>
        <input type="number" id="lucky-number" min="1" max="99" value="1">
      </div>

      <!-- Nhập thông tin -->
      <div class="lucky-inputs">
        <input type="text" placeholder=" Nhập link facebook của bạn">
        <input type="text" placeholder=" Nhập số Zalo của bạn">
      </div>
    </div>

    <!-- Nút -->
    <button class="lucky-submit">
      <span>➜</span> cược thắng
    </button>
  </div>
</div>


</body>
<?php $this->load->view("includes/footer"); ?>
<script src="https://vnesports.net/assets/js/jquery.toc.min.js"></script>

<script>
   $(".content h1, .content h2, .content h3").each(function() {
      var text = $(this).text()
      var parent = $(this)
      liTag(parent, text)
   })

   function liTag(parent, text) {
      $("ul.toc_list>li:first-child>a").addClass("active")
      $(".toc_list li a").each(function() {
         var liText = $(this).text()
         if (liText == text) {
            var idTag = $(this).attr("data-id")
            parent.attr("id", idTag)
         }
      })
   }

   $(".toc_list li a").click(function() {
      $("ul li a").removeClass("active")
      $(this).addClass("active")
   })

   const scrollContainer = document.getElementById("content");
   const sections = document.querySelectorAll(".content h2, .content h3");

   function updateCurrentSection() {
      let currentSection = "";

      sections.forEach(section => {
         const rect = section.getBoundingClientRect();
         const containerRect = scrollContainer.getBoundingClientRect();

         if (rect.top >= containerRect.top && rect.top < containerRect.bottom / 2) {
            currentSection = section.id;
         }
      });

      if (currentSection) {
         $("ul li a").removeClass("active")
         $(".toc_list li a").each(function() {
            var id = $(this).attr("data-id")
            if (id == currentSection) {
               $(this).addClass("active")
            }
         })
      }
   }

   scrollContainer.addEventListener("scroll", updateCurrentSection);
</script>

</html>