<header id="header" class="header">

    {{-- <div class="header__info">
        <div class="global_container">

            <div class="header__info-node">
                <p>Numero Telephone: </p>
                <h3>{{ $contact_number_1 }}</h3>
            </div>

            <div class="header__info-node">
                <p>Numero Whatsapp: </p>
                <h3>{{ $contact_whatsapp_1 }}</h3>
            </div>

            <div class="header__info-node">
                <p>Contact Email: </p>
                <h3>{{ $contact_email_1 }} </h3>
            </div>
        </div>
    </div> --}}

    <div class="global_container">

        <div class="row v-center">
            <div class="header-item item-left">
                <div class="logo">
                    <a href="/accueil">
                        <img src={{@asset('./logos/primary-logo.png')}} alt="">
                    </a>
                </div>
            </div>

            <!-- menu start here -->
            <div class="header-item item-center">
                <div class="menu-overlay"></div>

                <nav class="menu">
                    <div class="mobile-menu-head">
                        <div class="go-back">
                            <x-chevron-icon></x-chevron-icon>
                        </div>
                        <div class="current-menu-title"></div>
                        <div class="mobile-menu-close">
                            <x-add-icon></x-add-icon>
                        </div>
                    </div>
                    <ul class="menu-main">
                        <li>
                            <a href="/accueil#mission_value_vision_style3">Comment ça marche ?</a>
                        </li>

                        <li>
                            <a href="/accueil#double_screen4">Lancez-vous</a>
                        </li>

                        <li>
                            <a href="/accueil#why_choose_us3">Pourquoi nous choisir ?</a>
                        </li>

                        <li>
                            <a href="/contact">Contact</a>
                        </li>
                    </ul>
                </nav>

            </div>

            <div class="row disappear-on-phone" style="gap: 1rem">
                    <a href="#"><img width="112px" class="maut_button-appstore-logo" src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/78/Google_Play_Store_badge_EN.svg/360px-Google_Play_Store_badge_EN.svg.png" alt="Get it on Google Play"></a>
                    <a href="#"> <img width="100px" class="maut_button-appstore-logo" src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="Get it on the app store"> </a>
                </div>

            {{-- <x-primary_button path="/contact" text="Télécharger Application"></x-primary_button>
            <!-- menu end here --> --}}

            {{-- <div class="header-item item-right">
                <div class="mobile-menu-trigger">
                    <span></span>
                </div>
            </div> --}}
        </div>
    </div>
</header>


<div class="BottomNav">
    <div class="BottomNav__left">
        <a href="/accueil">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path
                    d="M1.5 7.99999L7.46933 2.02999C7.76267 1.73732 8.23733 1.73732 8.53 2.02999L14.5 7.99999M3 6.49999V13.25C3 13.664 3.336 14 3.75 14H6.5V10.75C6.5 10.336 6.836 9.99999 7.25 9.99999H8.75C9.164 9.99999 9.5 10.336 9.5 10.75V14H12.25C12.664 14 13 13.664 13 13.25V6.49999M5.5 14H11"
                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <p>Accueil</p>
        </a>
        <a href="/accueil#double_screen4">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-info"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <p>Lancez-vous</p>
        </a>
    </div>
    <div class="BottomNav__middle">
        <button>
            <a href="/accueil#homepage_cta_style2">
                <svg data-testid="geist-icon" height="16" stroke-linejoin="round" viewBox="0 0 16 16" width="16" style="color: white; stroke: transparent"><path fill-rule="evenodd" clip-rule="evenodd" d="M8.75 1V1.75V8.68934L10.7197 6.71967L11.25 6.18934L12.3107 7.25L11.7803 7.78033L8.70711 10.8536C8.31658 11.2441 7.68342 11.2441 7.29289 10.8536L4.21967 7.78033L3.68934 7.25L4.75 6.18934L5.28033 6.71967L7.25 8.68934V1.75V1H8.75ZM13.5 9.25V13.5H2.5V9.25V8.5H1V9.25V14C1 14.5523 1.44771 15 2 15H14C14.5523 15 15 14.5523 15 14V9.25V8.5H13.5V9.25Z" fill="currentColor"></path></svg>
            </a>
        </button>
    </div>

    <div class="BottomNav__right">
        <a href="/accueil#why_choose_us3">
            <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M12.1667 1.66666H5.50001C5.05798 1.66666 4.63406 1.84225 4.3215 2.15481C4.00894 2.46737 3.83334 2.8913 3.83334 3.33332V16.6667C3.83334 17.1087 4.00894 17.5326 4.3215 17.8452C4.63406 18.1577 5.05798 18.3333 5.50001 18.3333H15.5C15.942 18.3333 16.366 18.1577 16.6785 17.8452C16.9911 17.5326 17.1667 17.1087 17.1667 16.6667V6.66666L12.1667 1.66666Z"
                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M12.1667 1.66666V6.66666H17.1667" stroke="white" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                <path d="M13.8333 10.8333H7.16666" stroke="white" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                <path d="M13.8333 14.1667H7.16666" stroke="white" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                <path d="M8.83332 7.5H7.16666" stroke="white" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
            <p>Pourquoi nous choisir ?</p>
        </a>
        <a href="/contact">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M17.5 9.58333C17.5029 10.6832 17.2459 11.7682 16.75 12.75C16.162 13.9264 15.2581 14.916 14.1395 15.6077C13.021 16.2995 11.7319 16.6662 10.4167 16.6667C9.31678 16.6695 8.23176 16.4126 7.25 15.9167L2.5 17.5L4.08333 12.75C3.58744 11.7682 3.33047 10.6832 3.33333 9.58333C3.33384 8.26812 3.70051 6.97904 4.39227 5.86045C5.08402 4.74187 6.07355 3.83797 7.25 3.24999C8.23176 2.7541 9.31678 2.49713 10.4167 2.49999H10.8333C12.5703 2.59582 14.2109 3.32896 15.441 4.55904C16.671 5.78912 17.4042 7.4297 17.5 9.16666V9.58333Z"
                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <p>Contact</p>
        </a>
    </div>
</div>


<script>
    const menu = document.querySelector(".menu");
    const menuMain = menu.querySelector(".menu-main");
    const goBack = menu.querySelector(".go-back");
    const menuTrigger = document.querySelector(".mobile-menu-trigger");
    const closeMenu = menu.querySelector(".mobile-menu-close");
    let subMenu;
    menuMain.addEventListener("click", (e) =>{
    if(!menu.classList.contains("active")){
    return;
    }
    if(e.target.closest(".menu-item-has-children")){
    const hasChildren = e.target.closest(".menu-item-has-children");
    showSubMenu(hasChildren);
    }
    });
    goBack.addEventListener("click",() =>{
    hideSubMenu();
    })
    menuTrigger.addEventListener("click",() =>{
    toggleMenu();
    })
    closeMenu.addEventListener("click",() =>{
    toggleMenu();
    })
    document.querySelector(".menu-overlay").addEventListener("click",() =>{
    toggleMenu();
    })
    function toggleMenu(){
    menu.classList.toggle("active");
    document.querySelector(".menu-overlay").classList.toggle("active");
    }
    function showSubMenu(hasChildren){
    subMenu = hasChildren.querySelector(".sub-menu");
    subMenu.classList.add("active");
    subMenu.style.animation = "slideLeft 0.5s ease forwards";
    const menuTitle = hasChildren.querySelector("i").parentNode.childNodes[0].textContent;
    menu.querySelector(".current-menu-title").innerHTML=menuTitle;
    menu.querySelector(".mobile-menu-head").classList.add("active");
    }
    
    function hideSubMenu(){
    subMenu.style.animation = "slideRight 0.5s ease forwards";
    setTimeout(() =>{
    subMenu.classList.remove("active");
    },300);
    menu.querySelector(".current-menu-title").innerHTML="";
    menu.querySelector(".mobile-menu-head").classList.remove("active");
    }
    
    window.onresize = function(){
    if(this.innerWidth >991){
    if(menu.classList.contains("active")){
    toggleMenu();
    }
    
    }
    }
</script>

<script>
    window.addEventListener('scroll', function() {
        var header = document.getElementById('header');
        var scrollPosition = window.scrollY;

        if (scrollPosition > 100) { // Change '100' to the desired scroll amount
            header.style.position = 'fixed';
        } else {
            header.style.position = 'static'; // Change to 'relative' or 'absolute' as needed
        }
    });
</script>