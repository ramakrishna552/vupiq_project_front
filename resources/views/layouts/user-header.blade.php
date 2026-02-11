<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<nav class="navbar navbar-expand-lg vupiq-header">
    <div class="container-fluid px-0 d-flex justify-content-between align-items-center">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="#">
            <img src="{{ asset('images/vupiq-logo.png') }}" height="32" alt="Vupiq Logo">
            <span class="text-white d-none d-lg-inline">|</span>
        </a>

        <!-- Mobile / Tablet Menu -->
        <div class="d-flex align-items-center gap-3 d-lg-none">
            <!-- User Icon Dropdown Mobile -->
            <div class="dropdown">
                <button class="btn user-btn p-0" type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <img src="images/userpic.png" alt="User Profile" class="user-icon-mobile">
                </button>

                <!-- User Details Dropdown Mobile -->
                <div class="dropdown-menu dropdown-menu-end user-dropdown">
                    <!-- User Icon with Title and Border -->
                    <div class="user-header-with-icon">
                        <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                            <img src="images/userpic.png" alt="User Profile" class="user-icon-header">
                            <div>
                                <div class="user-title">User Profile</div>
                                <div class="user-email">user@example.com</div>
                            </div>
                        </div>
                    </div>

                    <!-- Top Container -->
                    <div class="user-top-container">
                        <div class="user-id">User ID: 12345</div>
                        <div class="user-name">John Doe</div>
                    </div>

                    <!-- Bottom Container -->
                    <div class="user-bottom-container">

                        <div class="user-option">
                            <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21.6472 2.5218C21.6393 2.48333 21.6205 2.44794 21.5931 2.41979C21.5657 2.39163 21.5308 2.3719 21.4925 2.36289C18.9435 1.73945 13.055 3.96086 9.86144 7.15211C9.29229 7.71662 8.77331 8.32955 8.31035 8.98398C7.32598 8.89492 6.3416 8.96992 5.50348 9.33555C3.13676 10.3762 2.44816 13.094 2.25598 14.2607C2.24556 14.3246 2.25001 14.3901 2.26897 14.452C2.28794 14.514 2.32091 14.5707 2.36533 14.6178C2.40975 14.665 2.46443 14.7013 2.52513 14.7239C2.58583 14.7465 2.65092 14.7548 2.71535 14.7482L6.51551 14.331C6.51811 14.6176 6.53532 14.904 6.56707 15.1888C6.5869 15.3857 6.67475 15.5696 6.81551 15.7087L8.28691 17.1801C8.42615 17.3209 8.61016 17.4088 8.80723 17.4285C9.09039 17.4601 9.37497 17.4773 9.65988 17.4801L9.24316 21.277C9.23666 21.3413 9.24504 21.4063 9.26765 21.4669C9.29026 21.5275 9.32651 21.5821 9.37358 21.6264C9.42066 21.6708 9.4773 21.7037 9.53914 21.7227C9.60097 21.7417 9.66634 21.7462 9.73019 21.7359C10.8974 21.5484 13.6208 20.8598 14.6554 18.4935C15.021 17.6545 15.096 16.6752 15.0116 15.6955C15.668 15.233 16.2826 14.714 16.8486 14.1445C20.0539 10.957 22.2613 5.19789 21.6472 2.5218ZM13.9996 10.0152C13.7196 9.73533 13.5289 9.37869 13.4517 8.99041C13.3744 8.60213 13.414 8.19966 13.5655 7.8339C13.717 7.46813 13.9735 7.1555 14.3027 6.93555C14.6318 6.71559 15.0188 6.59819 15.4147 6.59819C15.8106 6.59819 16.1976 6.71559 16.5268 6.93555C16.8559 7.1555 17.1125 7.46813 17.264 7.8339C17.4155 8.19966 17.4551 8.60213 17.3778 8.99041C17.3005 9.37869 17.1099 9.73533 16.8299 10.0152C16.6442 10.2013 16.4236 10.349 16.1808 10.4497C15.9379 10.5504 15.6776 10.6023 15.4147 10.6023C15.1518 10.6023 14.8915 10.5504 14.6487 10.4497C14.4058 10.349 14.1853 10.2013 13.9996 10.0152Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M5.13937 16.5C4.67208 16.5574 4.23735 16.7692 3.90422 17.1019C3.07828 17.9306 3 21 3 21C3 21 6.07125 20.9217 6.89766 20.0948C7.23168 19.7622 7.44387 19.3268 7.5 18.8588" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                            <span>Upgrade Plan</span>
                        </div>


                        <div class="user-option">
                            <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 10C11.6569 10 13 8.65685 13 7C13 5.34315 11.6569 4 10 4C8.34315 4 7 5.34315 7 7C7 8.65685 8.34315 10 10 10Z" stroke="currentColor" stroke-width="1.5" />
                                <path d="M3 16C3 13.7909 4.79086 12 7 12H13C15.2091 12 17 13.7909 17 16" stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <span>Profile Settings</span>
                        </div>
                        <div class="user-option">
                            <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 6H16M4 10H16M4 14H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            <span>Account Details</span>
                        </div>
                        <div class="user-option">
                            <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 8V6C16 4.89543 15.1046 4 14 4H6C4.89543 4 4 4.89543 4 6V14C4 15.1046 4.89543 16 6 16H14C15.1046 16 16 15.1046 16 14V12" stroke="currentColor" stroke-width="1.5" />
                                <circle cx="14" cy="10" r="2" stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <span>Payment Methods</span>
                        </div>
                        <div class="user-option">
                            <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="4" y="6" width="12" height="8" rx="1" stroke="currentColor" stroke-width="1.5" />
                                <path d="M4 10H16" stroke="currentColor" stroke-width="1.5" />
                                <path d="M8 14H12" stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <span>Order History</span>
                        </div>
                        <div class="user-option">
                            <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="10" cy="10" r="7" stroke="currentColor" stroke-width="1.5" />
                                <path d="M10 7V10L12 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            <span>Support</span>
                        </div>
                        <div class="user-option logout">
                            <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13 7L16 10M16 10L13 13M16 10H7M10 16C6.13401 16 3 12.866 3 9C3 5.13401 6.13401 2 10 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            <span>Logout</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hamburger -->
            <button class="navbar-toggler border-0 p-0"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileMenu"
                aria-controls="mobileMenu">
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
                    <a class="nav-link {{ request()->routeIs('user-pricing') ? 'active' : '' }}"
                        href="{{ route('user-pricing') }}">
                        Pricing
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('history') ? 'active' : '' }}"
                        href="{{ route('history') }}">
                        History
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('payment') ? 'active' : '' }}"
                        href="{{ route('payment') }}">
                        Payment
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('support-ticket') ? 'active' : '' }}"
                        href="{{ route('support-ticket') }}">
                        Ticket
                    </a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('support-ticket') ? 'active' : '' }}"
                        href="{{ route('support-ticket') }}">
                        Ticket
                    </a>
                </li>
            </ul>
        </div>

        <!-- Desktop Right -->
        <div class="d-none d-lg-flex align-items-center gap-4">
            <span class="text-white">|</span>

            <!-- Language Dropdown -->
            <div class="dropdown">
                <button class="btn lang-btn dropdown-toggle d-flex align-items-center gap-2"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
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
                    <li><a class="dropdown-item active" href="#">English</a></li>
                    <li><a class="dropdown-item" href="#">Hindi</a></li>
                </ul>
            </div>

            <!-- User Icon Dropdown Desktop -->
            <div class="dropdown">
                
                <button class="btn user-btn p-0" type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <img src="images/userpic.png" alt="User Profile" class="user-icon-desktop">
                </button>
                <div class="dropdown-menu dropdown-menu-end user-dropdown">
                    <!-- User Icon with Title and Border -->
                    <!-- <div class="user-header-with-icon">
                        <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                            <img src="images/userpic.png" alt="User Profile" class="user-icon-header">
                            <div>
                                <div class="user-title">User Profile</div>
                                <div class="user-email">user@example.com</div>
                            </div>
                        </div>
                    </div> -->

                    <div class="user-top-container">
                        <div class="user-id">User ID: 12345</div>
                        <div class="user-name">John Doe</div>
                    </div>
                    <div class="user-bottom-container">

                        <div class="user-option">
                            <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21.6472 2.5218C21.6393 2.48333 21.6205 2.44794 21.5931 2.41979C21.5657 2.39163 21.5308 2.3719 21.4925 2.36289C18.9435 1.73945 13.055 3.96086 9.86144 7.15211C9.29229 7.71662 8.77331 8.32955 8.31035 8.98398C7.32598 8.89492 6.3416 8.96992 5.50348 9.33555C3.13676 10.3762 2.44816 13.094 2.25598 14.2607C2.24556 14.3246 2.25001 14.3901 2.26897 14.452C2.28794 14.514 2.32091 14.5707 2.36533 14.6178C2.40975 14.665 2.46443 14.7013 2.52513 14.7239C2.58583 14.7465 2.65092 14.7548 2.71535 14.7482L6.51551 14.331C6.51811 14.6176 6.53532 14.904 6.56707 15.1888C6.5869 15.3857 6.67475 15.5696 6.81551 15.7087L8.28691 17.1801C8.42615 17.3209 8.61016 17.4088 8.80723 17.4285C9.09039 17.4601 9.37497 17.4773 9.65988 17.4801L9.24316 21.277C9.23666 21.3413 9.24504 21.4063 9.26765 21.4669C9.29026 21.5275 9.32651 21.5821 9.37358 21.6264C9.42066 21.6708 9.4773 21.7037 9.53914 21.7227C9.60097 21.7417 9.66634 21.7462 9.73019 21.7359C10.8974 21.5484 13.6208 20.8598 14.6554 18.4935C15.021 17.6545 15.096 16.6752 15.0116 15.6955C15.668 15.233 16.2826 14.714 16.8486 14.1445C20.0539 10.957 22.2613 5.19789 21.6472 2.5218ZM13.9996 10.0152C13.7196 9.73533 13.5289 9.37869 13.4517 8.99041C13.3744 8.60213 13.414 8.19966 13.5655 7.8339C13.717 7.46813 13.9735 7.1555 14.3027 6.93555C14.6318 6.71559 15.0188 6.59819 15.4147 6.59819C15.8106 6.59819 16.1976 6.71559 16.5268 6.93555C16.8559 7.1555 17.1125 7.46813 17.264 7.8339C17.4155 8.19966 17.4551 8.60213 17.3778 8.99041C17.3005 9.37869 17.1099 9.73533 16.8299 10.0152C16.6442 10.2013 16.4236 10.349 16.1808 10.4497C15.9379 10.5504 15.6776 10.6023 15.4147 10.6023C15.1518 10.6023 14.8915 10.5504 14.6487 10.4497C14.4058 10.349 14.1853 10.2013 13.9996 10.0152Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M5.13937 16.5C4.67208 16.5574 4.23735 16.7692 3.90422 17.1019C3.07828 17.9306 3 21 3 21C3 21 6.07125 20.9217 6.89766 20.0948C7.23168 19.7622 7.44387 19.3268 7.5 18.8588" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span>Upgrade Plan</span>
                        </div>

                        <div class="user-option">
                            <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5.636 18.3639C7.10845 19.8364 9.04594 20.7527 11.1183 20.9567C13.1906 21.1607 15.2696 20.6398 17.0009 19.4827C18.7322 18.3256 20.0087 16.604 20.6129 14.6112C21.217 12.6184 21.1115 10.4778 20.3142 8.55408C19.5169 6.63039 18.0772 5.0427 16.2404 4.06158C14.4037 3.08045 12.2835 2.7666 10.2413 3.17352C8.19909 3.58043 6.36116 4.68293 5.04073 6.29312C3.72031 7.90332 2.99909 9.92157 3 12.0039V13.9999" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M1 12L3 14L5 12M11 8V13H16" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                            <span>History</span>
                        </div>
                        <div class="user-option">
                            <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 4.5H8.757C9.1511 4.49995 9.54135 4.57756 9.90545 4.72838C10.2696 4.8792 10.6004 5.10029 10.879 5.379L14 8.5M5 13.5H2M8.5 7.5L10.5 9.5C10.6313 9.63132 10.7355 9.78722 10.8066 9.9588C10.8776 10.1304 10.9142 10.3143 10.9142 10.5C10.9142 10.6857 10.8776 10.8696 10.8066 11.0412C10.7355 11.2128 10.6313 11.3687 10.5 11.5C10.3687 11.6313 10.2128 11.7355 10.0412 11.8066C9.86962 11.8776 9.68572 11.9142 9.5 11.9142C9.31428 11.9142 9.13038 11.8776 8.9588 11.8066C8.78722 11.7355 8.63132 11.6313 8.5 11.5L7 10C6.14 10.86 4.777 10.957 3.803 10.227L3.5 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M5 11V15.5C5 17.386 5 18.328 5.586 18.914C6.172 19.5 7.114 19.5 9 19.5H18C19.886 19.5 20.828 19.5 21.414 18.914C22 18.328 22 17.386 22 15.5V12.5C22 10.614 22 9.672 21.414 9.086C20.828 8.5 19.886 8.5 18 8.5H9.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M15.25 14C15.25 14.4641 15.0656 14.9092 14.7374 15.2374C14.4092 15.5656 13.9641 15.75 13.5 15.75C13.0359 15.75 12.5908 15.5656 12.2626 15.2374C11.9344 14.9092 11.75 14.4641 11.75 14C11.75 13.5359 11.9344 13.0908 12.2626 12.7626C12.5908 12.4344 13.0359 12.25 13.5 12.25C13.9641 12.25 14.4092 12.4344 14.7374 12.7626C15.0656 13.0908 15.25 13.5359 15.25 14Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span>Payments</span>
                        </div>

                        <div class="user-option">
                            <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M21.1441 5.47117L21.6378 7.31317C21.7036 7.559 21.6996 7.81827 21.6264 8.06199C21.5533 8.3057 21.4137 8.52425 21.2234 8.69317L21.157 8.74889C20.8298 9.00406 20.5838 9.34869 20.4487 9.74096C20.3137 10.1332 20.2953 10.5563 20.396 10.9587C20.4966 11.3612 20.7119 11.7258 21.0157 12.0084C21.3195 12.2909 21.6988 12.4791 22.1075 12.5503L22.2001 12.5645C22.459 12.5983 22.7021 12.7082 22.8985 12.8803C23.0949 13.0523 23.2359 13.2787 23.3037 13.5309L23.8064 15.4063C23.8647 15.6238 23.8797 15.8506 23.8503 16.0739C23.821 16.2971 23.7479 16.5124 23.6354 16.7074C23.5228 16.9024 23.373 17.0733 23.1944 17.2104C23.0157 17.3475 22.8119 17.448 22.5944 17.5063L5.20725 22.1649C4.76811 22.2824 4.30027 22.2207 3.90661 21.9934C3.51296 21.766 3.22573 21.3916 3.10811 20.9525L2.63539 19.188C2.56519 18.9254 2.56787 18.6487 2.64315 18.3875C2.71844 18.1263 2.86348 17.8905 3.06268 17.7056L3.13254 17.6456C3.45282 17.3843 3.69071 17.036 3.81755 16.6426C3.94439 16.2491 3.95476 15.8275 3.84741 15.4283C3.74007 15.0291 3.51959 14.6695 3.21254 14.3928C2.90548 14.116 2.52496 13.934 2.11682 13.8686C1.83454 13.8231 1.57145 13.6969 1.35923 13.5053C1.14701 13.3137 0.994709 13.0648 0.920678 12.7886L0.445821 11.0173C0.387565 10.7998 0.372727 10.573 0.402155 10.3497C0.431582 10.1265 0.504698 9.91126 0.617327 9.71629C0.729956 9.52132 0.87989 9.35045 1.05857 9.21343C1.23725 9.07641 1.44116 8.97594 1.65868 8.91775L19.0445 4.25917C19.262 4.20084 19.4888 4.18592 19.7121 4.21526C19.9353 4.2446 20.1506 4.31763 20.3456 4.43018C20.5406 4.54273 20.7115 4.69259 20.8486 4.8712C20.9857 5.04982 21.0863 5.25369 21.1445 5.47117M19.3595 5.73132L2.12196 10.35C1.88411 10.4139 1.74268 10.6586 1.80654 10.8965L2.14554 12.162C2.87862 12.3097 3.5559 12.6592 4.10108 13.1711C4.64626 13.6829 5.03768 14.3368 5.23125 15.0592C5.42485 15.7815 5.41289 16.5436 5.19671 17.2595C4.98053 17.9755 4.56872 18.6168 4.00768 19.1113L4.34668 20.3769C4.41096 20.6147 4.65525 20.7562 4.89311 20.6923L22.1302 16.0736C22.3681 16.0097 22.5095 15.765 22.4457 15.5272L22.1071 14.262C21.374 14.1143 20.6967 13.7648 20.1515 13.2528C19.6063 12.7409 19.2149 12.0869 19.0214 11.3645C18.8277 10.6421 18.8396 9.88008 19.0557 9.16415C19.2718 8.44822 19.6836 7.80686 20.2445 7.31232L19.9055 6.04675C19.8904 5.99013 19.8643 5.93704 19.8286 5.89054C19.793 5.84403 19.7485 5.80501 19.6977 5.77571C19.647 5.74641 19.5909 5.72741 19.5328 5.71979C19.4747 5.71218 19.4161 5.71609 19.3595 5.73132ZM18.8092 14.9709C18.8529 15.134 18.864 15.3041 18.842 15.4715C18.8199 15.6389 18.7651 15.8003 18.6806 15.9465C18.5962 16.0927 18.4838 16.2209 18.3498 16.3236C18.2158 16.4264 18.0629 16.5018 17.8998 16.5455C17.7367 16.5891 17.5666 16.6003 17.3992 16.5782C17.2318 16.5561 17.0704 16.5013 16.9242 16.4169C16.778 16.3324 16.6498 16.22 16.5471 16.086C16.4443 15.952 16.3689 15.7991 16.3252 15.636C16.237 15.3066 16.2833 14.9557 16.4539 14.6604C16.6244 14.3651 16.9053 14.1497 17.2347 14.0615C17.5641 13.9733 17.915 14.0195 18.2103 14.1901C18.5056 14.3606 18.721 14.6415 18.8092 14.9709ZM17.9221 11.6589C18.0104 11.9883 17.9642 12.3393 17.7936 12.6346C17.6231 12.9299 17.3423 13.1454 17.0129 13.2337C16.6835 13.3219 16.3325 13.2757 16.0372 13.1052C15.7419 12.9347 15.5264 12.6539 15.4381 12.3245C15.3549 11.9968 15.4041 11.6495 15.575 11.3578C15.7459 11.0662 16.0249 10.8535 16.3514 10.766C16.678 10.6785 17.0259 10.7232 17.3198 10.8903C17.6137 11.0574 17.8303 11.3335 17.9221 11.6589ZM17.0341 8.34732C17.0778 8.51042 17.089 8.68053 17.0669 8.84794C17.0449 9.01535 16.9901 9.17678 16.9056 9.32301C16.8212 9.46925 16.7088 9.59742 16.5749 9.70021C16.4409 9.803 16.288 9.8784 16.1249 9.9221C15.9618 9.9658 15.7917 9.97695 15.6243 9.95491C15.4569 9.93287 15.2954 9.87807 15.1492 9.79364C15.003 9.70922 14.8748 9.59681 14.772 9.46285C14.6692 9.32889 14.5938 9.17599 14.5501 9.01289C14.4618 8.68349 14.5081 8.33252 14.6786 8.03719C14.8491 7.74186 15.1299 7.52636 15.4593 7.4381C15.7887 7.34984 16.1397 7.39605 16.435 7.56656C16.7303 7.73707 16.9458 8.01792 17.0341 8.34732ZM12.5928 2.71932L13.6865 4.28103C13.7025 4.30417 13.7178 4.3276 13.7324 4.35132L3.26882 7.15503L10.2052 2.29803C10.5777 2.0374 11.0384 1.93537 11.4861 2.01438C11.9337 2.09338 12.3321 2.34695 12.5928 2.71932Z" fill="black" />
                            </svg>
                            <span>Support Tickets</span>
                        </div>


                        <!-- <div class="user-option">
                            <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M12 10C14.2091 10 16 8.20914 16 6C16 3.79086 14.2091 2 12 2C9.79086 2 8 3.79086 8 6C8 8.20914 9.79086 10 12 10Z" stroke="black" stroke-width="1.5"/>
<path d="M20 17.5C20 19.985 20 22 12 22C4 22 4 19.985 4 17.5C4 15.015 7.582 13 12 13C16.418 13 20 15.015 20 17.5Z" stroke="black" stroke-width="1.5"/>
</svg>

                            <span>Profile Setting</span>
                        </div> -->
                        <a href="{{ route('profile-setting') }}" class="user-option">
                            <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 10C14.2091 10 16 8.20914 16 6C16 3.79086 14.2091 2 12 2C9.79086 2 8 3.79086 8 6C8 8.20914 9.79086 10 12 10Z"
                                    stroke="black" stroke-width="1.5" />
                                <path d="M20 17.5C20 19.985 20 22 12 22C4 22 4 19.985 4 17.5C4 15.015 7.582 13 12 13C16.418 13 20 15.015 20 17.5Z"
                                    stroke="black" stroke-width="1.5" />
                            </svg>

                            <span>Profile Setting</span>
                        </a>

                        <a href="{{ route('change-password') }}" class="user-option">
                            <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.5 9L10.5 15M10.5 9L13.5 15M9.75 12H14.25M6.75 9L3.75 15M3.75 9L6.75 15M3 12H7.5M20.25 9L17.25 15M17.25 9L20.25 15M16.5 12H21" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                            <span>Change Password</span>
                        </a>

                        <!-- <div class="user-option">
                            <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.5 9L10.5 15M10.5 9L13.5 15M9.75 12H14.25M6.75 9L3.75 15M3.75 9L6.75 15M3 12H7.5M20.25 9L17.25 15M17.25 9L20.25 15M16.5 12H21" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                            <span>Change Password</span>
                        </div> -->
                        <div class="user-option logout">
                            <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.25 3V12H12.75V3H11.25ZM9 3.516C5.5095 4.7535 3 8.091 3 12C3 16.9628 7.03725 21 12 21C16.9628 21 21 16.9628 21 12C21 8.09025 18.4905 4.7535 15 3.51525V5.133C17.6445 6.2925 19.5 8.9325 19.5 12C19.5 16.1355 16.1355 19.5 12 19.5C7.8645 19.5 4.5 16.1355 4.5 12C4.5 8.9325 6.3555 6.2925 9 5.133V3.516Z" fill="black" />
                            </svg>

                            <span>Logout</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- MOBILE OFFCANVAS MENU -->
<div class="offcanvas offcanvas-end mobile-menu" id="mobileMenu">
    <div class="offcanvas-header">
        <button class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <img src="{{ asset('images/vupiq-logo.png') }}" height="36" class="mb-4 d-block mx-auto" alt="Vupiq Logo">

        <!-- User Info with Icon and Title in Offcanvas -->
        <div class="user-info-mobile mb-4">
            <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                <img src="images/userpic.png" alt="User Profile" class="user-icon-offcanvas">
                <div>
                    <div class="user-title-mobile">User Profile</div>
                    <div class="user-email-mobile">user@example.com</div>
                </div>
            </div>

            <div class="user-details-mobile p-3">
                <div class="user-name-mobile mb-2">John Doe</div>
                <div class="user-id-mobile">ID: 12345</div>
            </div>
        </div>

        <!-- Language Dropdown in Offcanvas -->
        <div class="dropdown mb-4">
            <button class="btn lang-btn-offcanvas dropdown-toggle d-flex align-items-center gap-2 w-100"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                <svg class="dropdown-arrow ms-auto" width="20" height="20"
                    viewBox="0 0 24 24" fill="none">
                    <path d="M7 10L12 15L17 10"
                        stroke="white" stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
            <ul class="dropdown-menu lang-menu w-100">
                <li><a class="dropdown-item active" href="#">English</a></li>
                <li><a class="dropdown-item" href="#">हिंदी</a></li>
            </ul>
        </div>

        <!-- Navigation Menu in Offcanvas -->
        <ul class="mobile-nav">
            <li><a class="active" href="#">Home</a></li>
            <li><a href="#">FAQ's</a></li>
            <li><a href="#">Pricing</a></li>
            <li><a href="#">Blog</a></li>
            <li><a href="#">Contact</a></li>
        </ul>

        <!-- User Options in Offcanvas -->
        <div class="user-options-mobile mt-4">
            <div class="user-option-mobile">
                <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 10C11.6569 10 13 8.65685 13 7C13 5.34315 11.6569 4 10 4C8.34315 4 7 5.34315 7 7C7 8.65685 8.34315 10 10 10Z" stroke="currentColor" stroke-width="1.5" />
                    <path d="M3 16C3 13.7909 4.79086 12 7 12H13C15.2091 12 17 13.7909 17 16" stroke="currentColor" stroke-width="1.5" />
                </svg>
                <span>Profile Settings</span>
            </div>
            <div class="user-option-mobile">
                <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 6H16M4 10H16M4 14H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </svg>
                <span>Account Details</span>
            </div>
            <div class="user-option-mobile">
                <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 8V6C16 4.89543 15.1046 4 14 4H6C4.89543 4 4 4.89543 4 6V14C4 15.1046 4.89543 16 6 16H14C15.1046 16 16 15.1046 16 14V12" stroke="currentColor" stroke-width="1.5" />
                    <circle cx="14" cy="10" r="2" stroke="currentColor" stroke-width="1.5" />
                </svg>
                <span>Payment Methods</span>
            </div>
            <!-- <div class="user-option-mobile">
                <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="4" y="6" width="12" height="8" rx="1" stroke="currentColor" stroke-width="1.5" />
                    <path d="M4 10H16" stroke="currentColor" stroke-width="1.5" />
                    <path d="M8 14H12" stroke="currentColor" stroke-width="1.5" />
                </svg>
                <span>Order History</span>
            </div> -->
            <a href="{{ route('profile-setting') }}" class="user-option-mobile">
                <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 10C14.2091 10 16 8.20914 16 6C16 3.79086 14.2091 2 12 2C9.79086 2 8 3.79086 8 6C8 8.20914 9.79086 10 12 10Z"
                        stroke="black" stroke-width="1.5" />
                    <path d="M20 17.5C20 19.985 20 22 12 22C4 22 4 19.985 4 17.5C4 15.015 7.582 13 12 13C16.418 13 20 15.015 20 17.5Z"
                        stroke="black" stroke-width="1.5" />
                </svg>

                <span>Profile Setting</span>
            </a>
            <a href="{{ route('change-password') }}" class="user-option-mobile">
                <svg class="user-option-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M13.5 9L10.5 15M10.5 9L13.5 15M9.75 12H14.25M6.75 9L3.75 15M3.75 9L6.75 15M3 12H7.5M20.25 9L17.25 15M17.25 9L20.25 15M16.5 12H21" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>

                <span>Change Password</span>
            </a>
            <!-- <div class="user-option-mobile">
                <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="10" cy="10" r="7" stroke="currentColor" stroke-width="1.5" />
                    <path d="M10 7V10L12 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </svg>
                <span>Support</span>
            </div> -->
            <div class="user-option-mobile logout-mobile">
                <svg class="user-option-icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M13 7L16 10M16 10L13 13M16 10H7M10 16C6.13401 16 3 12.866 3 9C3 5.13401 6.13401 2 10 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </svg>
                <span>Logout</span>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        font-family: 'Orbitron', sans-serif;
    }

    /* HEADER */
    .vupiq-header {
        min-height: 68px;
        padding: 16px 80px;
        background: #232323;
    }

    @media (max-width: 1199.98px) {
        .vupiq-header {
            padding: 16px 40px;
        }
    }

    /* NAV LINKS */
    .vupiq-header .nav-link {
        color: #ffffff;
        opacity: 0.7;
        font-size: 14px;
        transition: 0.2s;
        white-space: nowrap;
    }

    .vupiq-header .nav-link:hover,
    .vupiq-header .nav-link.active {
        opacity: 1;
        color: #ffffff;
    }

    /* USER ICONS */
    .user-icon-mobile {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ffffff;
    }

    .user-icon-desktop {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ffffff;
    }

    .user-icon-header {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #007bff;
    }

    .user-icon-offcanvas {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ffffff;
    }

    /* USER BUTTON */
    .user-btn {
        background: transparent;
        border: none;
        padding: 0;
    }

    .user-btn:focus {
        box-shadow: none;
    }

    /* LANGUAGE DROPDOWN */
    .lang-btn {
        color: #ffffff;
        background: transparent;
        border: none;
        padding: 0;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .lang-btn:focus {
        box-shadow: none;
    }

    .lang-text {
        color: #ffffff;
        font-size: 14px;
    }

    .lang-btn-offcanvas {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        padding: 12px 16px;
        color: white;
        justify-content: space-between;
    }

    /* Dropdown menus */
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

    /* User Header with Icon and Title */
    .user-header-with-icon {
        border-bottom: 1px solid #000000 !important;
    }

    .user-header-with-icon .border-bottom {
        border-bottom: 1px solid #e0e0e0 !important;
    }

    .user-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin-bottom: 4px;
    }

    .user-email {
        font-size: 14px;
        color: #666;
    }

    /* User Dropdown Menu */
    .user-dropdown {
        width: 320px;
        background: #fff;
        border-radius: 8px;
        border: 1px solid #000000 !important;
        padding: 0;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    /* Top Container */
    .user-top-container {
        width: 100%;
        min-height: 112px;
        border-bottom: 1px solid #e0e0e0;
        padding: 20px;
        background: #f8f9fa;
    }

    .user-id {
        font-size: 14px;
        color: #666;
        margin-bottom: 8px;
    }

    .user-name {
        font-size: 20px;
        font-weight: 600;
        color: #000;
    }

    /* Bottom Container */
    .user-bottom-container {
        width: 100%;
        min-height: 376px;
        padding: 20px;
        background: #fff;
    }

    .user-option {
        padding: 12px 0;
        font-size: 16px;
        color: #333;
        border-bottom: 1px solid #eee;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        text-decoration: none;
        align-items: center;
        gap: 12px;
    }

    .user-option:hover {
        color: #007bff;
        background: #f8f9fa;
    }

    .user-option.logout {
        color: #dc3545;
        border-bottom: none;
        margin-top: 20px;
        font-weight: 600;
    }

    .user-option-icon {
        color: inherit;
        flex-shrink: 0;
    }

    /* Arrow animation */
    .dropdown-arrow {
        transition: transform 0.25s ease;
    }

    .dropdown.show .dropdown-arrow {
        transform: rotate(180deg);
    }

    .lang-btn::after {
        display: none !important;
    }

    /* OFFCANVAS MOBILE MENU */
    .mobile-menu {
        width: 300px !important;
        background: #000;
        border-left: 1px solid #333;
    }

    .offcanvas-header {
        padding: 20px 20px 0;
        border-bottom: 1px solid #333;
    }

    .offcanvas-body {
        padding: 20px;
    }

    /* User Info in Offcanvas */
    .user-info-mobile {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 0;
        margin-bottom: 20px;
        overflow: hidden;
        border: 1px solid #333;
    }

    .user-info-mobile .border-bottom {
        border-bottom: 1px solid #333 !important;
        padding: 20px;
    }

    .user-details-mobile {
        padding: 20px;
        border-top: 1px solid #333;
    }

    .user-title-mobile {
        font-size: 16px;
        font-weight: 600;
        color: white;
        margin-bottom: 4px;
    }

    .user-email-mobile {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.7);
    }

    .user-name-mobile {
        font-size: 18px;
        font-weight: 600;
        color: white;
    }

    .user-id-mobile {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.7);
    }

    /* Mobile Navigation */
    .mobile-nav {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .mobile-nav li {
        margin-bottom: 0;
    }

    .mobile-nav a {
        display: block;
        color: #bfbfbf;
        text-decoration: none;
        font-size: 16px;
        padding: 16px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.2s;
    }

    .mobile-nav a:hover,
    .mobile-nav a.active {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.05);
        padding-left: 10px;
    }

    /* User Options in Offcanvas */
    .user-options-mobile {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 0;
        overflow: hidden;
        border: 1px solid #333;
    }

    .user-option-mobile {
        padding: 16px 20px;
        font-size: 16px;
        color: rgba(255, 255, 255, 0.9);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        text-decoration: none;
        align-items: center;
        gap: 12px;
    }

    .user-option-mobile:hover {
        color: white;
        background: rgba(255, 255, 255, 0.1);
    }

    .user-option-mobile:last-child {
        border-bottom: none;
    }

    .logout-mobile {
        color: #ff6b6b !important;
        font-weight: 600;
    }

    /* RESPONSIVE FIXES */
    @media (max-width: 991.98px) {
        .vupiq-header {
            padding: 12px 20px;
        }

        .navbar-nav.gap-4 {
            gap: 1.5rem !important;
        }
    }

    @media (max-width: 767.98px) {
        .vupiq-header {
            padding: 12px 16px;
            min-height: 60px;
        }

        .user-dropdown {
            width: 280px;
            position: fixed;
            top: 70px !important;
            right: 10px !important;
            left: auto !important;
            max-width: calc(100vw - 40px);
        }

        .mobile-menu {
            width: 85vw !important;
        }

        .user-icon-mobile {
            width: 32px;
            height: 32px;
        }
    }

    @media (max-width: 575.98px) {
        .vupiq-header {
            padding: 10px 12px;
        }

        .user-dropdown {
            width: calc(100vw - 40px);
            max-width: 300px;
            right: 10px !important;
        }

        .mobile-menu {
            width: 90vw !important;
        }

        .user-icon-header {
            width: 36px;
            height: 36px;
        }

        .user-title {
            font-size: 16px;
        }

        .user-email {
            font-size: 12px;
        }
    }

    /* HAMBURGER BUTTON */
    .navbar-toggler {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.1);
        transition: all 0.2s;
    }

    .navbar-toggler:hover {
        background: rgba(255, 255, 255, 0.2);
    }
</style>