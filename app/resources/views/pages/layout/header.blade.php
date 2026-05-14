@section('header')
<!DOCTYPE html>
<html lang="en">

<head>
    <title>
    </title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" href="{{asset('favicon.ico')}}" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{asset('font-awesome/css/font-awesome.min.css')}}">
    <!-- Flags -->
    <link href="{{asset('flag/css/flag-icon.css')}}" rel="stylesheet">
    <!-- css -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,500,700&display=swap">
    <link rel="stylesheet" href="{{asset('src/app/css/uikit-custom.min.css')}}" />
    <link rel="stylesheet" href="{{asset('src/app/css/app.css')}}" />
    <link rel="stylesheet" href="{{asset('src/app/css/custom.css')}}" />
     <!-- Fonts -->
    <link rel="stylesheet" href="{{asset('font-awesome/css/font-awesome.min.css')}}">
    <!-- Font Awesome (for X / TikTok / Telegram icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" referrerpolicy="no-referrer" />

    <style>
        /* Keep header always on top and prevent it from covering page content */
        #main-menu {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 9999;
            background: #fff;
        }

        /* Add global top spacing equal to header height so sections don't slide under the menu */
        body#body-app { padding-top: 78px; }

        /* Fix: prevent header menu + social icons from overlapping sections */
        #main-menu .uk-container[uk-navbar],
        #main-menu .uk-container[data-uk-navbar] {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        #main-menu .uk-navbar-left,
        #main-menu .uk-navbar-center,
        #main-menu .uk-navbar-right {
            display: flex;
            align-items: center;
        }

        /* Center menu stays centered but can wrap on smaller widths */
        #main-menu .uk-navbar-center {
            flex: 1;
            justify-content: center;
            min-width: 280px;
        }

        /* Keep the menu + icons in one row on desktop */
        #main-menu .yb-menu-toggle-wrapper{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
            width:100%;
        }

        #main-menu .uk-navbar-center{ flex: 1 1 auto; min-width: 0; }
        #main-menu .uk-navbar-right{ flex: 0 0 auto; }

        #main-menu .uk-navbar-nav {
            display: flex;
            flex-wrap: nowrap;
            justify-content: flex-end;
            align-items: center;
            gap: 6px;
            width: 100%;
        }

        #main-menu .uk-navbar-nav > li > a {
            padding: 0 10px;
        }

        /* Improve spacing on desktop so the social icons never sit on top of the menu */
        #main-menu .uk-navbar-center { padding: 6px 0; }
        #main-menu .uk-navbar-right { padding: 6px 0; }

        /* Social icons: never overlap, wrap when needed */
        #main-menu .yb-social-icons {
            display: flex;
            flex-wrap: nowrap;
            gap: 12px;
            align-items: center;
            justify-content: flex-end;
        }

        /* Only wrap on small screens */
        @media (max-width: 1200px) {
            #main-menu .uk-navbar-nav { flex-wrap: wrap; justify-content: center; }
            #main-menu .yb-social-icons { flex-wrap: wrap; justify-content: center; }
        }

        @media (max-width: 960px) {
            body#body-app { padding-top: 92px; }
            #main-menu .uk-navbar-center {
                order: 3;
                width: 100%;
                min-width: 0;
            }
            #main-menu .uk-navbar-right {
                order: 2;
            }
        }

        /* Slightly shift the logo to accommodate additional menu items */
        #main-menu .uk-navbar-left .uk-logo {
            margin-right: 12px;
        }
    </style>

</head>

<body id="body-app">
    <!-- page loader -->
    <div id="pageloader" class="yb-pageloader-wrapper">
        <div class="uk-position-center  uk-text-center">
            <div data-uk-spinner></div>
        </div>
    </div><!-- end page loader -->
    <!-- main header -->
    <header class="yb-main-header" id="main-header">

        <!-- main menu -->
        <nav class="yb-main-menu " id="main-menu">
            <div class="uk-container" data-uk-navbar>
                <div class="uk-navbar-left">
                    <a class="uk-navbar-item uk-logo" href="{{ url('/') }}"><span></span></a>
                </div>
                <div class="uk-navbar-right uk-hidden@m">
                    <a class="uk-navbar-toggle" href="#" id="btn-menu-toggle">
                        <span data-uk-navbar-toggle-icon class="yb-icon-menu"></span>
                        <span data-uk-icon="close" class="yb-icon-close"></span>
                    </a>
                </div>
                <div class="yb-menu-toggle-wrapper" id="menucollapse">
                    <div class="uk-navbar-center">
                        <ul class="uk-navbar-nav" style="direction:rtl;">
                            <li>
                                <a class="yb-inner-link" href="{{url('/')}}"> الرئيسية </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="{{url('/#about')}}"> عني</a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="{{url('/#resume')}}"> الخبرات </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="{{url('/#portfolio')}}"> أعمالي </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="{{url('/#blog')}}"> بقلمي </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="{{url('/#partners')}}"> شركاء النجاح </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="{{url('/#contact')}}"> تواصل معي </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="{{url('/visits')}}"> أماكن زرتها</a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="{{url('/news')}}"> آخر الأخبار</a>
                            </li>
                            {{-- New Photo Album section link --}}
                            <li>
                                <a class="yb-inner-link" href="{{ url('/albums') }}"> ألبوم الصور </a>
                            </li>

                            <!-- Dropdown instead of inline social icons (keeps navbar consistent across pages) -->
                            <li>
                                <a href="#">
                                    السوشيال ميديا
                                    <span uk-icon="icon: triangle-down"></span>
                                </a>

                                <div class="uk-navbar-dropdown uk-navbar-dropdown-bottom-right">
                                    <ul class="uk-nav uk-navbar-dropdown-nav uk-text-center">

                                        <li>
                                            <a href="https://www.facebook.com/Sa1_Gar1" target="_blank">
                                                <i class="fa-brands fa-facebook fa-lg"></i>
                                                <span class="uk-margin-small-right">فيسبوك</span>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="https://www.instagram.com/Sa1_Gar1" target="_blank">
                                                <i class="fa-brands fa-instagram fa-lg"></i>
                                                <span class="uk-margin-small-right">إنستجرام</span>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="https://www.snapchat.com/add/Sa1_Gar1" target="_blank">
                                                <i class="fa-brands fa-snapchat fa-lg"></i>
                                                <span class="uk-margin-small-right">سناب شات</span>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="https://twitter.com/Sa1_Gar1" target="_blank">
                                                <i class="fa-brands fa-x-twitter fa-lg"></i>
                                                <span class="uk-margin-small-right">إكس</span>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="http://www.tiktok.com/@sa1_gar1" target="_blank">
                                                <i class="fa-brands fa-tiktok fa-lg"></i>
                                                <span class="uk-margin-small-right">تيك توك</span>
                                            </a>
                                        </li>

                                        <li>
                                            <a href="https://t.me/Sa1_Gar1" target="_blank">
                                                <i class="fa-brands fa-telegram fa-lg"></i>
                                                <span class="uk-margin-small-right">تيليجرام</span>
                                            </a>
                                        </li>

        </ul>
    </div>
</li>

                        </ul>
                    </div>
                    <!-- Right area kept empty intentionally (icons moved to dropdown داخل "السوشيال ميديا") -->
                    <div class="uk-navbar-right"></div>
                </div>
            </div>
        </nav><!-- end main menu -->
    </header><!-- end main header -->

    @endsection
    @yield('header')
    @yield('content')
    @yield('footer')