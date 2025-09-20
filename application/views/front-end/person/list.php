<html>
   <?php $this->load->view("includes/head"); ?>
    <link rel="stylesheet" href="/assets/css/main2.css?v=<?=time()?>">
    <link rel="stylesheet" href="/assets/css/dulieubongda.css?v=<?=time()?>">
    <style>
      .btn-add-person,
      .th-add-person {
         display:none;
      }
      @media (max-width: 768px) {
        .wrap-list-cauthu .list-cauthu {
            width: 100%;
        }
      }
      body {
         background: center -10px #2b2a2a no-repeat;
      }
      .header-search-doibong .btn-search { 
         line-height: 0px;
      }
    </style>
   <body>
      <div id="app">
         <div id="the-layout" class="layout-fo4db-compare hasquery bg-layout" style="margin-top: -55px;">
         <?php $this->load->view("includes/header"); ?>
            <div class="mainwidth main-container">
                <?php $this->load->view("front-end/person/box_show_person"); ?>
            </div>
         </div>
      </div>
   </body>
   <?php $this->load->view("includes/footer"); ?>
</html>
