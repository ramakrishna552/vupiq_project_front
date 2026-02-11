<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<nav class="navbar navbar-expand-lg vupiq-header">
    <div class="container-fluid px-0 d-flex justify-content-between">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="#">
            <img src="{{ asset('images/vupiq-logo.png') }}" height="32">
            <span class="text-white d-none d-lg-inline">|</span>
        </a>

        <!-- Mobile / Tablet Right -->
        <!-- Mobile / Tablet Right -->
        <div class="d-flex align-items-center gap-3 d-lg-none ms-auto">

            <!-- Login -->
            <a href="{{ 'login' }}" class="login-btn">Login</a>

            <!-- Hamburger -->
            <button class="navbar-toggler border-0 p-0"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileMenu">

                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 4H18M2 10H18M2 16H14"
                        stroke="white" stroke-width="2"
                        stroke-linecap="round" />
                </svg>
            </button>

        </div>
        <!-- Desktop Menu -->
        <div class="collapse navbar-collapse justify-content-center">
            <ul class="navbar-nav gap-4">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('faqs') ? 'active' : '' }}"
                        href="{{ route('faqs') }}">
                        FAQ’s
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pricing') ? 'active' : '' }}"
                        href="{{ route('pricing') }}">
                        Pricing
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blog') ? 'active' : '' }}"
                        href="{{ route('blog') }}">
                        Blog
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                        href="{{ route('contact') }}">
                        Contact
                    </a>
                </li>

            </ul>
        </div>
        <!-- Desktop Right -->
        <!-- Desktop Right -->
        <div class="d-none d-lg-flex align-items-center gap-4">
            <span class=" text-white">|</span>

            <!-- Language Dropdown -->
            <div class="dropdown">
                <button class="btn lang-btn dropdown-toggle d-flex align-items-center gap-2"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">

                    <!-- Globe Icon -->
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.5 8H14.5" stroke="white" stroke-width="1.2" />
                        <path d="M8 14.5C11.59 14.5 14.5 11.59 14.5 8
                         C14.5 4.41 11.59 1.5 8 1.5
                         C4.41 1.5 1.5 4.41 1.5 8
                         C1.5 11.59 4.41 14.5 8 14.5Z"
                            stroke="white" stroke-width="1.2" />
                        <path d="M10.7 8C10.7 12.33 8 14.5 8 14.5
                         C8 14.5 5.3 12.33 5.3 8
                         C5.3 3.67 8 1.5 8 1.5
                         C8 1.5 10.7 3.67 10.7 8Z"
                            stroke="white" stroke-width="1.2" />
                    </svg>

                    <span class="lang-text">English</span>
                    <!-- Custom Dropdown Arrow -->
                    <svg class="dropdown-arrow" width="24" height="24"
                        viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 10L12 15L17 10"
                            stroke="white"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>

                <ul class="dropdown-menu dropdown-menu-end lang-menu">
                    <li>
                        <a class="dropdown-item active" href="#">English</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">Hindi</a>
                    </li>
                </ul>
            </div>

            <a href="{{ 'login' }}" class="login-btn">Login</a>
            
        </div>

    </div>

    </div>
</nav>

<!-- OFFCANVAS -->
<div class="offcanvas offcanvas-end mobile-menu" id="mobileMenu">
    <button class="btn-close btn-close-white offcanvas-close"
        data-bs-dismiss="offcanvas"></button>

    <img src="{{ asset('images/vupiq-logo.png') }}" height="36" class="mb-4">

    <!-- Language -->
    <div class="dropdown mb-3">
        <button class="btn lang-btn dropdown-toggle d-flex align-items-center gap-2"
            type="button"
            data-bs-toggle="dropdown"
            data-bs-auto-close="outside"
            aria-expanded="false">

            <!-- Globe -->
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g filter="url(#filter0_i_558_1841)">
                    <rect width="24" height="24" rx="12" fill="black" />
                    <path d="M6.4 10H17.6M6.4 14H17.6M6 12C6 12.7879 6.15519 13.5681 6.45672 14.2961C6.75825 15.0241 7.20021 15.6855 7.75736 16.2426C8.31451 16.7998 8.97595 17.2417 9.7039 17.5433C10.4319 17.8448 11.2121 18 12 18C12.7879 18 13.5681 17.8448 14.2961 17.5433C15.0241 17.2417 15.6855 16.7998 16.2426 16.2426C16.7998 15.6855 17.2417 15.0241 17.5433 14.2961C17.8448 13.5681 18 12.7879 18 12C18 10.4087 17.3679 8.88258 16.2426 7.75736C15.1174 6.63214 13.5913 6 12 6C10.4087 6 8.88258 6.63214 7.75736 7.75736C6.63214 8.88258 6 10.4087 6 12Z" stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M11.6667 6C10.5436 7.79974 9.94815 9.87858 9.94815 12C9.94815 14.1214 10.5436 16.2003 11.6667 18M12.3333 6C13.4565 7.79974 14.0519 9.87858 14.0519 12C14.0519 14.1214 13.4565 16.2003 12.3333 18" stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                    <filter id="filter0_i_558_1841" x="0" y="0" width="24" height="24" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                        <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feOffset />
                        <feGaussianBlur stdDeviation="11" />
                        <feComposite in2="hardAlpha" operator="arithmetic" k2="-1" k3="1" />
                        <feColorMatrix type="matrix" values="0 0 0 0 1 0 0 0 0 1 0 0 0 0 1 0 0 0 0.44 0" />
                        <feBlend mode="normal" in2="shape" result="effect1_innerShadow_558_1841" />
                    </filter>
                </defs>
            </svg>


            <span class="lang-text">English</span>

            <svg class="dropdown-arrow" width="20" height="20"
                viewBox="0 0 24 24" fill="none">
                <path d="M7 10L12 15L17 10"
                    stroke="white" stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </button>

        <ul class="dropdown-menu lang-menu">
            <li><a class="dropdown-item active" href="#">English</a></li>
            <li><a class="dropdown-item" href="#">हिंदी</a></li>
        </ul>
    </div>

    <!-- Login -->
    <!-- <a href="#" class="btn login-btn mb-4" style="width:86px;">Login</a> -->

    <!-- Nav -->
    <ul class="mobile-nav">
        <li><a class="active" href="#">Home</a></li>
        <li><a href="#">FAQ’s</a></li>
        <li><a href="#">Pricing</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Contact</a></li>
    </ul>
</div>



<style>
    body {
        font-family: 'Orbitron', sans-serif;
    }

    /* HEADER */
    .vupiq-header {
        height: 68px;
        padding: 16px 80px;
        background: #232323;
    }

    /* NAV LINKS */
    .vupiq-header .nav-link {
        color: #ffffff;
        opacity: 0.7;
        font-size: 14px;
        transition: 0.2s;
    }

    .vupiq-header .nav-link:hover,
    .vupiq-header .nav-link.active {
        opacity: 1;
        color: #ffffff;
    }

    /* .nav-link.active {
    color: #ffffff;
    font-weight: 600;
    position: relative;
} */

    /* .nav-link.active::after {
    content: '';
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 100%;
    height: 2px;
    background: #ffffff;
} */


    /* LANGUAGE */
    /* LANGUAGE DROPDOWN FIX */
    .lang-btn {
        color: #ffffff;
        background: transparent;
        border: none;
        padding: 0;
        font-size: 14px;
    }

    .lang-btn:focus {
        box-shadow: none;
    }

    .lang-text {
        color: #ffffff;
        font-size: 14px;
    }

    /* Dropdown menu */
    .lang-menu {
        background: #232323;
        border-radius: 6px;
        border: none;
        padding: 6px 0;
    }

    .lang-menu .dropdown-item {
        color: #ffffff;
        font-size: 14px;
        padding: 8px 16px;
    }

    .lang-menu .dropdown-item:hover,
    .lang-menu .dropdown-item.active {
        background: #2a2a2a;
        color: #ffffff;
    }


    /* LOGIN */
    .login-btn {
        background: linear-gradient(90deg, #93C3FD, #7D86ED, #5B63ED);
        color: #ffffff;
        border-radius: 8px;
        padding: 8px 20px;
        font-size: 14px;
        text-decoration: none
    }

    /* OFFCANVAS */
    .mobile-menu {
        width: 290px !important;
        background: #000;
        padding: 80px 32px;
    }

    .offcanvas-close {
        position: absolute;
        top: 24px;
        right: 24px;
    }

    /* MOBILE NAV */
    .mobile-nav {
        list-style: none;
        padding: 0;
    }

    .mobile-nav li {
        margin-bottom: 22px;
    }

    .mobile-nav a {
        color: #bfbfbf;
        text-decoration: none;
        font-size: 18px;
    }

    .mobile-nav a:hover,
    .mobile-nav a.active {
        color: #ffffff;
    }

    .lang-btn::after {
        display: none !important;
    }


    /* Arrow animation */
    .dropdown-arrow {
        transition: transform 0.25s ease;
    }

    /* Rotate arrow when dropdown open */
    .dropdown.show .dropdown-arrow {
        transform: rotate(180deg);
    }

    /* Button styling */
    .lang-btn {
        background: transparent;
        border: none;
        padding: 0;
        color: #ffffff;
    }

    .lang-btn:focus {
        box-shadow: none;
    }

    /* MOBILE PADDING */
    @media (max-width: 767.98px) {
        .vupiq-header {
            padding: 12px 20px;

            height: auto;
            width: auto;

        }
    }

    /* /* @media(max-width:325px){
        .vupiq-header {
            padding: 12px 16px;
        } *
    } */
</style>