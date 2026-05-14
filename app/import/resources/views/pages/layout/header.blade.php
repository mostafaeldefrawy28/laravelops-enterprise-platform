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
                    <a class=" uk-navbar-item uk-logo" href="light-index.html"><span></span></a>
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
                        </ul>
                    </div>
                    <div class="uk-navbar-right">
                        <ul class="uk-navbar-nav yb-social-icons">
                            <li>
                                <a href="#">
                                    <span class="uk-icon " data-uk-icon="icon: facebook"></span>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/sami4881">
                                    <span class="uk-icon" data-uk-icon="icon: instagram"></span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-snapchat-ghost fa-lg" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://twitter.com/sami_332001">
                                    <span class="uk-icon" data-uk-icon="icon: twitter"></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav><!-- end main menu -->
    </header><!-- end main header -->

    @endsection
    @yield('header')
    @yield('content')
    @yield('footer')