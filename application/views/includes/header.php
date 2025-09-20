<style>
@media only screen and (min-width: 600px) {
   .btn-show-menu {
      display:none;
   }
}
</style>
<header class="sticky top-0 z-[9800] bg-dark-gray ">
   <div class="container mx-auto">
      <div class="flex items-center h-[50px] h_menu">
         <div class="pr-1 ">
            <button href="#" aria-label="Open Nav" data-js-selector="global-mega-menu__trigger" class="btn-show-menu">
               <span style="padding: 10px !important;" class="icon_menu text-white p-4 -ml-4 block leading-none leading-none-icon " data-js-selector="global-mega-menu__open">
                  <svg class="svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                     <path fill="#FFF" d="M16 132h416c8.837 0 16-7.163 16-16V76c0-8.837-7.163-16-16-16H16C7.163 60 0 67.163 0 76v40c0 8.837 7.163 16 16 16zm0 160h416c8.837 0 16-7.163 16-16v-40c0-8.837-7.163-16-16-16H16c-8.837 0-16 7.163-16 16v40c0 8.837 7.163 16 16 16zm0 160h416c8.837 0 16-7.163 16-16v-40c0-8.837-7.163-16-16-16H16c-8.837 0-16 7.163-16 16v40c0 8.837 7.163 16 16 16z"></path>
                  </svg>
               </span>
               <span style="padding: 10px !important;" class="icon_menu text-white p-4 -ml-4 hidden leading-none leading-none-icon" data-js-selector="global-mega-menu__close">
                  <svg class="svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 352 512">
                     <path fill="#FFF" d="M242.72 256l100.07-100.07c12.28-12.28 12.28-32.19 0-44.48l-22.24-22.24c-12.28-12.28-32.19-12.28-44.48 0L176 189.28 75.93 89.21c-12.28-12.28-32.19-12.28-44.48 0L9.21 111.45c-12.28 12.28-12.28 32.19 0 44.48L109.28 256 9.21 356.07c-12.28 12.28-12.28 32.19 0 44.48l22.24 22.24c12.28 12.28 32.2 12.28 44.48 0L176 322.72l100.07 100.07c12.28 12.28 32.2 12.28 44.48 0l22.24-22.24c12.28-12.28 12.28-32.19 0-44.48L242.72 256z"></path>
                  </svg>
               </span>
            </button>
         </div>
         <div class="p-2 mr-1 " style="margin-top: -4px;">
            <a class="a_logo" href="/">
            <img class="hidden lg:block w-[120px] h-auto md:h-[20px]" src="/assets/images/logo.png?v=<?=time()?>" alt="Niico labs" width="150" height="15">
            <img class=" lg:hidden w-[30px] h-auto " src="/assets/images/favicon.png" alt="Niico labs" width="30" height="30">
            </a>
         </div>
         <div class="hidden lg:block -1 h-full relative pl-2 ml-auto">
            <div class="hidden lg:block h-full">
               <nav class="h-full flex items-center">
                  <div class="flex h-full items-center">
                     <div class=" relative h-full items-center flex mr-4  hover:after:opacity-100
                        after:content-[''] after:block after:absolute after:left-0 after:bottom-0 after:right-0 after:h-[2px] after:bg-gradient-to-r  after:transition-all 
                        <?= isset($tab) && $tab == 0 ? "" : "after:opacity-0" ?>
                        after:from-orange after:to-dark-orange
                        ">
                        <a class="
                           block text-sm p-1
                           text-white font-medium 
                           " href="/">
                         Trang Chủ
                        </a>
                     </div>
                     <div class=" relative h-full items-center flex mr-4  hover:after:opacity-100
                        after:content-[''] after:block after:absolute after:left-0 after:bottom-0 after:right-0 after:h-[2px] after:bg-gradient-to-r  after:transition-all 
                        <?= isset($tab) && $tab == 1 ? "" : "after:opacity-0" ?>
                        after:from-orange after:to-dark-orange
                        ">
                        <a class="
                           block text-sm p-1
                           text-white font-medium 
                           " href="/cau-thu">
                           Cầu Thủ
                        </a>
                     </div>
                     <div class=" relative h-full items-center flex mr-4  hover:after:opacity-100
                        after:content-[''] after:block after:absolute after:left-0 after:bottom-0 after:right-0 after:h-[2px] after:bg-gradient-to-r  after:transition-all 
                        <?= isset($tab) && $tab == 5 ? "" : "after:opacity-0" ?>
                        after:from-orange after:to-dark-orange
                        ">
                        <a class="
                           block text-sm p-1
                           text-white font-medium 
                           " href="/nang-cap-the" >
                           Nâng Cấp Thẻ
                        </a>
                     </div>
                     <div class=" relative h-full items-center flex mr-4  hover:after:opacity-100
                        after:content-[''] after:block after:absolute after:left-0 after:bottom-0 after:right-0 after:h-[2px] after:bg-gradient-to-r  after:transition-all 
                        <?= isset($tab) && $tab == 3 ? "" : "after:opacity-0" ?>
                        after:from-orange after:to-dark-orange
                        ">
                        <a class="
                           block text-sm p-1
                           text-white font-medium 
                           " href="/team-color" >
                           Team Color
                        </a>
                     </div>
                     <div class="
                        relative h-full items-center flex mr-4 
                        hover:after:opacity-100
                        after:content-[''] after:block after:absolute after:left-0 after:bottom-0 after:right-0 after:h-[2px] after:bg-gradient-to-r  after:transition-all 
                        <?= isset($tab) && $tab == 2 ? "" : "after:opacity-0" ?>
                        after:from-orange after:to-dark-orange
                        ">
                        <a class="
                           block text-sm p-1
                           text-white font-medium 
                           " href="/squad-builder" >
                              Squad Builder
                        </a>
                     </div>
                     <div class="
                        relative h-full items-center flex mr-4 
                        hover:after:opacity-100
                        after:content-[''] after:block after:absolute after:left-0 after:bottom-0 after:right-0 after:h-[2px] after:bg-gradient-to-r  after:transition-all 
                        after:opacity-0
                        after:from-orange after:to-dark-orange
                        ">
                        <a class="
                           block text-sm p-1
                           text-white font-medium 
                           " href="/tax-caculator" >
                         Tính Thuế
                        </a>
                     </div>
                     <div class="
                        relative h-full items-center flex mr-4 
                        hover:after:opacity-100
                        after:content-[''] after:block after:absolute after:left-0 after:bottom-0 after:right-0 after:h-[2px] after:bg-gradient-to-r  after:transition-all 
                        after:opacity-0
                        after:from-orange after:to-dark-orange
                        ">
                        <a class="
                           block text-sm p-1
                           text-white font-medium 
                           " href="/custom-card" >
                         Tạo Thẻ
                        </a>
                     </div>
                  </div>
               </nav>
               <div data-js-selector="desktop-global-search-app" data-placeholder="Nhập tên cầu thủ...." data-more-button-base-url="/players/" data-game-slug="25" data-theme="dark">
                  <div class="flex items-center absolute top-0 h-[50px] left-2 right-2 pointer-events-none">
                     <div class="flex-1 flex justify-end bg-dark-gray pointer-events-none">
                        <div class="w-0 transition-all duration-150"></div>
                     </div>
                     <p class="text-xs opacity-50 hidden 2xl:inline-block"></p>
                     <div class="w-[50px] flex items-center justify-center cursor-pointer pointer-events-auto hidden" data-js-selector="desktop-global-search-app-key-listener">
                        <svg class="svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                           <path fill="currentColor" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"></path>
                        </svg>
                     </div>
                  </div>
               </div>
            </div>
            <!-- <div class="lg:hidden flex items-center h-full ">
               <div class="js-global-search-app flex-grow" data-placeholder="Nhập tên cầu thủ..." data-more-button-base-url="/players/" data-enable-close-button="true" data-theme="dark" data-enable-body-overflow="true" data-game-slug="25">
                  <div class="relative search-box--theme-dark">
                     <div class="items-center">
                           <div class="relative flex-1">
                              <input type="search" name="name" class="bg-darkest-gray text-white border border-gray placeholder:text-faded-darker-gray rounded-lg pr-14 pl-4 flex-1 w-full appearance-none focus:outline-none focus:border-orange py-2 input-search" placeholder="Nhập tên cầu thủ..." autocomplete="off" value="">
                              <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                                 <button class="border-0 bg-transparent w-8 h-8 text-faded-darker-gray leading-none" aria-label="Search" type="submit">
                                    <svg class="svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                       <path fill="currentColor" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"></path>
                                    </svg>
                                 </button>
                              </div>
                           </div>
                        </div>
                  </div>
               </div>
            </div> -->
         </div>
         <div class="hidden lg:flex flex justify-end items-center h-full">
            <div class="max-lg:hidden flex items-center">
               <div class="pl-2 border-l border-faded-dark-gray xl:pl-4">
                  <div class="js-user-menu-app">
                     <div class="user-menu"><button class="button button--size-sm mr-2">Log In</button><button class="button button--size-sm button--primary">Sign Up</button></div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="fixed md:absolute top-[50px] left-0 right-0 bottom-0 z-[1000] w-full border-b-2 border-dark-gray bg-darker-gray show-menu-mobile hidden" data-js-selector="global-mega-menu__content">
      <div class="container py-4 h-full">
         <nav class="global-mega-menu grid grid-rows-[1fr_auto] h-full">
            <div class="global-mega-menu__content overflow-y-auto h-full">
               <div class="global-mega-menu__user">
                  <div class="px-1 js-mobile-user-menu-app">
                     <div class="grid grid-cols-2 gap-2">
                        <div class=""><button class="button button--mobile-block">Log In</button></div>
                        <div class=""><button class="button button--mobile-block button--primary">Sign Up</button></div>
                     </div>
                  </div>
                  <hr class="mt-4">
               </div>
               <div class="global-mega-menu__groups">
                  <div class="global-mega-menu__group">
                     <ul class="global-mega-menu__nav">
                        <li class="global-mega-menu__nav-item">
                           <a class="global-mega-menu__nav-link" href="/">Trang Chủ</a>
                        </li>
                        <li class="global-mega-menu__nav-item">
                           <a class="global-mega-menu__nav-link" href="/cau-thu" >Cầu Thủ</a>
                        </li>
                        <li class="global-mega-menu__nav-item">
                           <a class="global-mega-menu__nav-link" href="/team-color" >Team Color</a>
                        </li>
                        <li class="global-mega-menu__nav-item">
                           <a class="global-mega-menu__nav-link" href="/squad-builder" >Squad Builder</a>
                        </li>
                        <li class="global-mega-menu__nav-item">
                           <a class="global-mega-menu__nav-link" href="/nang-cap-the" >Nâng Cấp Thẻ</a>
                        </li>
                        <li class="global-mega-menu__nav-item">
                           <a class="global-mega-menu__nav-link" href="/tax-caculator" >Tính Thuế</a>
                        </li>
                        <li class="global-mega-menu__nav-item">
                           <a class="global-mega-menu__nav-link" href="/custom-card" >Tạo Thẻ</a>
                        </li>
                     </ul>
                  </div>
               </div>
               <div class="global-mega-menu__social d-lg-none">
                  <hr>
                  <div class="mobile-nav__social">
                     <div class="social-nav">
                        <ul class="social-nav__list">
                           <li class="social-nav__item">
                              <a class="social-nav__link" href="https://twitter.com/FUTxGG" title="Twitter" target="_blank" rel="noopener">
                                 <svg class="svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path fill="#FFF" d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"></path>
                                 </svg>
                              </a>
                           </li>
                           <li class="social-nav__item">
                              <a class="social-nav__link" href="https://instagram.com/futggsite" title="Instagram" target="_blank" rel="noopener">
                                 <svg class="svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path fill="#FFF" d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"></path>
                                 </svg>
                              </a>
                           </li>
                           <li class="social-nav__item">
                              <a class="social-nav__link" href="https://discord.gg/futgg" title="Discord" target="_blank" rel="noopener">
                                 <svg class="svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path fill="#FFF" d="M297.216 243.2c0 15.616-11.52 28.416-26.112 28.416-14.336 0-26.112-12.8-26.112-28.416s11.52-28.416 26.112-28.416c14.592 0 26.112 12.8 26.112 28.416zm-119.552-28.416c-14.592 0-26.112 12.8-26.112 28.416s11.776 28.416 26.112 28.416c14.592 0 26.112-12.8 26.112-28.416.256-15.616-11.52-28.416-26.112-28.416zM448 52.736V512c-64.494-56.994-43.868-38.128-118.784-107.776l13.568 47.36H52.48C23.552 451.584 0 428.032 0 398.848V52.736C0 23.552 23.552 0 52.48 0h343.04C424.448 0 448 23.552 448 52.736zm-72.96 242.688c0-82.432-36.864-149.248-36.864-149.248-36.864-27.648-71.936-26.88-71.936-26.88l-3.584 4.096c43.52 13.312 63.744 32.512 63.744 32.512-60.811-33.329-132.244-33.335-191.232-7.424-9.472 4.352-15.104 7.424-15.104 7.424s21.248-20.224 67.328-33.536l-2.56-3.072s-35.072-.768-71.936 26.88c0 0-36.864 66.816-36.864 149.248 0 0 21.504 37.12 78.08 38.912 0 0 9.472-11.52 17.152-21.248-32.512-9.728-44.8-30.208-44.8-30.208 3.766 2.636 9.976 6.053 10.496 6.4 43.21 24.198 104.588 32.126 159.744 8.96 8.96-3.328 18.944-8.192 29.44-15.104 0 0-12.8 20.992-46.336 30.464 7.68 9.728 16.896 20.736 16.896 20.736 56.576-1.792 78.336-38.912 78.336-38.912z"></path>
                                 </svg>
                              </a>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </nav>
      </div>
   </div>
</header>
<script>
   $(".btn-show-menu").click(function() {
      $(".show-menu-mobile").toggleClass("hidden")
      $(".leading-none-icon").toggleClass("hidden")
   })
</script>