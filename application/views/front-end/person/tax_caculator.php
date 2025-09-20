<html>
<?php $this->load->view("includes/head"); ?>
<link rel="stylesheet" href="/assets/css/main2.css?v=<?= time() ?>">
<link rel="stylesheet" href="/assets/css/dulieubongda.css?v=<?= time() ?>">
<style>
   body {
      background-color: rgb(43 42 42);
   }

   .form-control {
      background-color: #fff;
   }

   .mainwidth {
      margin-top: 100px;
   }

   body,
   .form-control,
   input {
      color: #495057;
   }

   .content_page {
      margin: auto;
      margin-top: 30px;
      color: #fff;
      border-radius: 4px;
      position: relative;
      cursor: pointer;
      margin-bottom: 16px;
      padding: 20px;
      border: 1px solid #2f3447;
      max-width: 800px;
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
      border-bottom: 1px solid #fff !important;
      border-left: 1px solid #fff !important;
      text-align: center !important;
      padding: 10px;
   }

   .box_content table {
      width: 100% !important;
      border-spacing: 0px !important;
      border: 1px solid #fff !important;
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
      font-size: 14px !important;
      line-height: 1.5 !important;
   }

   .box_content table th p {
      text-align: center !important;
      font-weight: 700;
   }

   .box_content a {
      font-weight: bold;
      font-size: 14px;
      color: #009cff;
   }

   .box_content p,
   .box_content span {
      margin-bottom: 10px !important;
      font-size: 14px !important;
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
   }

   .box_content ul li {
      line-height: 1.5 !important;
      white-space: unset !important;
      margin: 0 0 10px 0 !important;
   }

   .box_content img {
      width: 100%;
      height: auto;
   }

   figcaption {
      font-size: 14px;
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
      font-size: 26px;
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
</style>

<body>
   <div id="app">
      <div id="the-layout" class="layout-fo4db-compare hasquery bg-layout" style="margin-top: -55px;">
         <?php $this->load->view("includes/header"); ?>
         <div class="mainwidth main-container">
            <?php $this->load->view("includes/tinh_thue_cn"); ?>
            <?php if ($seo['content'] != '') { ?>
               <div class="content_page mainwidth">
                  <div class="box_content">
                     <h1 class="title_h1">
                        <?= $seo['title'] ?>
                     </h1>
                     <div class="box_author">
                        <div class="box_date">
                           <p style="margin: 0 !important;" class="date_blog">
                              <?= replace_date(strtotime($seo['updated_at']))  ?>
                           </p>
                        </div>
                     </div>
                     <?= $seo['content'] ?>
                  </div>
               </div>
            <?php } ?>
         </div>
      </div>
   </div>
</body>
<?php $this->load->view("includes/footer"); ?>

</html>