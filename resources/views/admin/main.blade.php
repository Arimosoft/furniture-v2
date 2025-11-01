<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>لوحة التحكم - @yield('title') </title>
    {{-- <link rel="icon" type="image/x-icon" href="https://designreset.com/cork/html/rtl/src/assets/img/favicon.ico" /> --}}
    <link rel="icon" type="image/x-icon" href="{{ url('public/admin/uploaded/' . $dataShow->favicon) }}" />

    <link href="{{ url('public/admin/layouts/vertical-light-menu/css/light/loader.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('public/admin/layouts/vertical-light-menu/css/dark/loader.css') }}" rel="stylesheet"
        type="text/css" />
    <script src="{{ url('public/admin/layouts/vertical-light-menu/loader.js') }}"></script>

    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="{{ url('public/admin/src/bootstrap/css/bootstrap.rtl.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ url('public/admin/layouts/vertical-light-menu/css/light/plugins.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('public/admin/layouts/vertical-light-menu/css/dark/plugins.css') }}" rel="stylesheet"
        type="text/css" />
    <!-- END GLOBAL MANDATORY STYLES -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM STYLES -->
    <link href="{{ url('public/admin/src/plugins/src/apex/apexcharts.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ url('public/admin/src/assets/css/light/dashboard/dash_1.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ url('public/admin/src/assets/css/dark/dashboard/dash_1.css') }}" rel="stylesheet" type="text/css" />
    <!-- END PAGE LEVEL PLUGINS/CUSTOM STYLES -->




    <!-- BEGIN THEME GLOBAL STYLES -->
    <link rel="stylesheet" href="{{ url('public/admin/src/plugins/src/sweetalerts2/sweetalerts2.css') }}">

    <link href="{{ url('public/admin/src/assets/css/light/scrollspyNav.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ url('public/admin/src/plugins/css/light/sweetalerts2/custom-sweetalert.css') }}" rel="stylesheet"
        type="text/css" />

    <link href="{{ url('public/admin/src/assets/css/dark/scrollspyNav.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ url('public/admin/src/plugins/css/dark/sweetalerts2/custom-sweetalert.css') }}" rel="stylesheet"
        type="text/css" />

    <!--  BEGIN CUSTOM STYLE FILE  -->
    <link href="{{ url('public/admin/src/assets/css/light/components/list-group.css') }}" rel="stylesheet"
        type="text/css">
    <link href="{{ url('public/admin/src/assets/css/light/users/user-profile.css') }}" rel="stylesheet"
        type="text/css" />

    <link href="{{ url('public/admin/src/assets/css/dark/components/list-group.css') }}" rel="stylesheet"
        type="text/css">
    <link href="{{ url('public/admin/src/assets/css/dark/users/user-profile.css') }}" rel="stylesheet"
        type="text/css" />
    <!--  END CUSTOM STYLE FILE  -->


</head>

<body class="layout-boxed">
    <!-- BEGIN LOADER -->
    <div id="load_screen">
        <div class="loader">
            <div class="loader-content">
                <div class="spinner-grow align-self-center"></div>
            </div>
        </div>
    </div>
    <!--  END LOADER -->

    <!--  BEGIN NAVBAR  -->
    <div class="header-container container-xxl">
        <header class="header navbar navbar-expand-sm expand-header">

            <ul class="navbar-item theme-brand flex-row  text-center">

                <li class="nav-item theme-text">
                    <img src="{{ url('public/admin/uploaded/' . $dataShow->logo) }}" alt="logo" width="150"
                        height="50">
                </li>
            </ul>



            <ul class="navbar-item flex-row ms-lg-auto ms-0 action-area">



                <li class="nav-item theme-toggle-item">
                    <a href="javascript:void(0);" class="nav-link theme-toggle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="feather feather-moon dark-mode">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="feather feather-sun light-mode">
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                    </a>
                </li>


                <li class="nav-item dropdown user-profile-dropdown  order-lg-0 order-1">
                    @php
                        $admin = Auth::guard('admin')->user();
                    @endphp

                    <a href="javascript:void(0);" class="nav-link dropdown-toggle user d-flex align-items-center"
                        id="userProfileDropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">

                        <div class="avatar-container me-2">
                            <div class="avatar avatar-sm avatar-indicators avatar-online">
                                @if ($admin->image)
                                    <img src="{{ url('public/admin/uploaded/' . $admin->image) }}" alt="Avatar"
                                        width="40" height="40"
                                        class="rounded-circle border border-2 border-light shadow-sm">
                                @else
                                    <img src="{{ asset('admin/src/assets/img/default-avatar.png') }}"
                                        alt="Default Avatar" width="40" height="40"
                                        class="rounded-circle border border-2 border-light shadow-sm">
                                @endif
                            </div>
                        </div>
                    </a>


                    <div class="dropdown-menu position-absolute" aria-labelledby="userProfileDropdown">
                        <div class="user-profile-section">
                            <div class="media mx-auto">
                                <div class="emoji me-2">
                                    &#x1F44B;
                                </div>
                                <div class="media-body">
                                    <h5>{{ Auth::guard('admin')->user()->name }}</h5>
                                    <p>{{ Auth::guard('admin')->user()->email }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-item">
                            <a href="{{ route('admin.profile') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-user">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg> <span>الملف الشخصي</span>
                            </a>
                        </div>


                        <div class="dropdown-item">
                            <a href="{{ route('admin.logout') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg> <span>تسجيل الخروج</span>
                            </a>
                        </div>
                    </div>

                </li>
            </ul>
        </header>
    </div>
    <!--  END NAVBAR  -->

    <!--  BEGIN MAIN CONTAINER  -->
    <div class="main-container" id="container">

        <div class="overlay"></div>
        <div class="search-overlay"></div>

        <!--  BEGIN SIDEBAR  -->
        <div class="sidebar-wrapper sidebar-theme">

            <nav id="sidebar">



                <ul class="list-unstyled menu-categories" id="accordionExample">


                    <li class="menu {{ Request::is('matrixzone/dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard.index') }}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                                <span>لوحة التحكم</span>
                            </div>
                        </a>
                    </li>

                    <li class="menu {{ Request::is('matrixzone/countries') ? 'active' : '' }}">
                        <a href="{{ route('countries.index') }}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-map">
                                    <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon>
                                    <line x1="8" y1="2" x2="8" y2="18"></line>
                                    <line x1="16" y1="6" x2="16" y2="22"></line>
                                </svg>
                                <span>المدن</span>
                            </div>
                        </a>
                    </li>


                    <li class="menu {{ Request::is('matrixzone/admins') ? 'active' : '' }}">
                        <a href="{{ route('admin.index') }}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-users">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                                <span>المشرفين</span>
                            </div>
                        </a>
                    </li>

                    <li class="menu {{ Request::is('matrixzone/settings') ? 'active' : '' }}">
                        <a href="{{ route('settings.index') }}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-settings">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path
                                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 8.6 19a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1-1.51V13a2 2 0 0 1-2-2h-.09A1.65 1.65 0 0 0 3 8.6a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 7.4 5a1.65 1.65 0 0 0 1.51-1H10a2 2 0 0 1 2-2h1a2 2 0 0 1 2 2v.09A1.65 1.65 0 0 0 15.4 5a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 .01 2.83l-.07.07A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 .6-1z">
                                    </path>
                                </svg>
                                <span>الإعدادات الرئيسية</span>
                            </div>
                        </a>
                    </li>

                    <li
                        class="menu {{ Request::is('matrixzone/page/about*') || Request::is('matrixzone/page/contacts*') || Request::is('matrixzone/page/services*') ? 'active' : '' }}">
                        <a href="#components" data-bs-toggle="collapse"
                            aria-expanded="{{ Request::is('matrixzone/page/about*') || Request::is('matrixzone/page/contacts*') || Request::is('matrixzone/page/services*') ? 'true' : 'false' }}"
                            class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-box">
                                    <path
                                        d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                                    </path>
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                </svg>
                                <span>إعدادات الصفحات</span>
                            </div>
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-chevron-right">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </div>
                        </a>

                        <ul class="collapse submenu list-unstyled {{ Request::is('matrixzone/page/about*') || Request::is('matrixzone/page/contacts*') || Request::is('matrixzone/page/services*') || Request::is('matrixzone/page/articles*') ? 'show' : '' }}"
                            id="components" data-bs-parent="#accordionExample">

                            <li>
                                <a href="{{ route('about.index') }}"
                                    class="{{ Request::is('matrixzone/page/about*') ? 'active' : '' }}">من نحن</a>
                            </li>

                            <li>
                                <a href="{{ route('contacts.index') }}"
                                    class="{{ Request::is('matrixzone/page/contacts*') ? 'active' : '' }}">التواصل</a>
                            </li>

                            <li>
                                <a href="{{ route('services.index') }}"
                                    class="{{ Request::is('matrixzone/page/services*') ? 'active' : '' }}">الخدمات</a>
                            </li>

                            <li>
                                <a href="{{ route('articles.index') }}"
                                    class="{{ Request::is('matrixzone/page/articles*') ? 'active' : '' }}">المقالات</a>
                            </li>
                        </ul>
                    </li>

                    <hr>
                    <p class="">اعدادات الصفحة الرئسيسة</p>
                    <li class="menu {{ Request::is('matrixzone/home/sliders') ? 'active' : '' }}">
                        <a href="{{ route('sliders.index') }}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-image">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                <span>سلايدر البانرات</span>
                            </div>
                        </a>
                    </li>
                    <li class="menu {{ Request::is('matrixzone/home/photo_gallerys') ? 'active' : '' }}">
                        <a href="{{ route('photo_gallerys.index') }}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-image">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                    </rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                <span>معرض الصور</span>
                            </div>
                        </a>
                    </li>

                    

                    <li class="menu {{ Request::is('matrixzone/home/opinions') ? 'active' : '' }}">
                        <a href="{{ route('opinions.index') }}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-message-square">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                                <span>الآراء</span>
                            </div>
                        </a>
                    </li>


                    <li class="menu {{ Request::is('matrixzone/home/manual_statistics') ? 'active' : '' }}">
                        <a href="{{ route('manual_statistics.index') }}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-bar-chart-2">
                                    <line x1="18" y1="20" x2="18" y2="10"></line>
                                    <line x1="12" y1="20" x2="12" y2="4"></line>
                                    <line x1="6" y1="20" x2="6" y2="14"></line>
                                </svg>
                                <span>الاحصائات اليدوية</span>
                            </div>
                        </a>
                    </li>

                    <li class="menu {{ Request::is('matrixzone/home/news_tickers') ? 'active' : '' }}">
                        <a href="{{ route('news_tickers.index') }}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-calendar">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <span>شريط الاخبار</span>
                            </div>
                        </a>
                    </li>

                    <li class="menu {{ Request::is('matrixzone/home/action_steps') ? 'active' : '' }}">
                        <a href="{{ route('action_steps.index') }}" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-list">
                                    <line x1="8" y1="6" x2="21" y2="6"></line>
                                    <line x1="8" y1="12" x2="21" y2="12"></line>
                                    <line x1="8" y1="18" x2="21" y2="18"></line>
                                    <line x1="3" y1="6" x2="3" y2="6"></line>
                                    <line x1="3" y1="12" x2="3" y2="12"></line>
                                    <line x1="3" y1="18" x2="3" y2="18"></line>
                                </svg>
                                <span>خطوات العمل</span>
                            </div>
                        </a>
                    </li>

                    <hr style="margin-bottom: 10px;">
                </ul>

            </nav>

        </div>
        <!--  END SIDEBAR  -->

        <!--  BEGIN CONTENT AREA  -->
        <div id="content" class="main-content">
            <div class="layout-px-spacing">

                <div class="middle-content container-xxl p-0">

                    <!--  BEGIN BREADCRUMBS  -->
                    <div class="secondary-nav">
                        <div class="breadcrumbs-container" data-page-heading="Analytics">
                            <header class="header navbar navbar-expand-sm">
                                <a href="javascript:void(0);" class="btn-toggle sidebarCollapse"
                                    data-placement="bottom">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu">
                                        <line x1="3" y1="12" x2="21" y2="12">
                                        </line>
                                        <line x1="3" y1="6" x2="21" y2="6">
                                        </line>
                                        <line x1="3" y1="18" x2="21" y2="18">
                                        </line>
                                    </svg>
                                </a>

                                @yield('page-title')
                            </header>
                        </div>
                    </div>
                    <!--  END BREADCRUMBS  -->

                    <div class="row layout-top-spacing">
                        @if (Session::has('success'))
                            <div class="alert alert-success" role="alert">
                                {{ Session::get('success') }}
                            </div>
                        @endif
                        @if (Session::has('info'))
                            <div class="alert alert-info" role="alert">
                                {{ Session::get('info') }}
                            </div>
                        @endif
                        @if (Session::has('error'))
                            <div class="alert alert-danger" role="alert">
                                {{ Session::get('error') }}
                            </div>
                        @endif
                        @yield('content')
                    </div>

                </div>

            </div>
            <!--  BEGIN FOOTER  -->
            <div class="footer-wrapper">
                <div class="footer-section f-section-1">
                    <p class="">جميع الحقوق محفوظة &copy; {{ date('Y') }} <a target="_blank"
                            href="#">{{ $dataShow->meta_title }}</a></p>
                </div>

            </div>
            <!--  END FOOTER  -->
        </div>
        <!--  END CONTENT AREA  -->

    </div>
    <!-- END MAIN CONTAINER -->

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="{{ url('public/admin/src/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('public/admin/src/plugins/src/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ url('public/admin/src/plugins/src/mousetrap/mousetrap.min.js') }}"></script>
    <script src="{{ url('public/admin/src/plugins/src/waves/waves.min.js') }}"></script>
    <script src="{{ url('public/admin/layouts/vertical-light-menu/app.js') }}"></script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    <script src="{{ url('public/admin/src/plugins/src/apex/apexcharts.min.js') }}"></script>
    <script src="{{ url('public/admin/src/assets/js/dashboard/dash_1.js') }}"></script>
    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->


    <!-- BEGIN THEME GLOBAL STYLE -->
    <script src="{{ url('public/admin/src/assets/js/scrollspyNav.js') }}"></script>
    <script src="{{ url('public/admin/src/plugins/src/sweetalerts2/sweetalerts2.min.js') }}"></script>
    <script src="{{ url('public/admin/src/plugins/src/sweetalerts2/custom-sweetalert.js') }}"></script>
    <!-- END THEME GLOBAL STYLE -->

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#description'), {
                language: 'ar',
                toolbar: [
                    'heading', '|', 'bold', 'italic', 'underline', 'strikethrough',
                    'link', '|', 'bulletedList', 'numberedList', 'outdent', 'indent', '|',
                    'blockQuote', '|', 'undo', 'redo', '|', 'fontColor', 'fontBackgroundColor',
                    'fontSize', 'fontFamily'
                ],
            })
            .catch(error => {
                console.error(error);
            });
    </script>
    @yield('script')
</body>

</html>
