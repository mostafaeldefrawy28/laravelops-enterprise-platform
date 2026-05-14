@section('header')
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Control Panel</title>
    @if(App::isLocale('ar'))
    <link href="{{asset('sb/css/rtl/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/rtl/bootstrap.rtl.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/plugins/metisMenu/metisMenu.min.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/plugins/timeline.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/rtl/sb-admin-2.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/plugins/morris.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/font-awesome/font-awesome.min.css')}}" rel="stylesheet" type="text/css">
    @else
    <link href="{{asset('sb/css/ltr/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/ltr/bootstrap.ltr.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/plugins/metisMenu/metisMenu.min.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/plugins/timeline.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/ltr/sb-admin-2.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/plugins/morris.css')}}" rel="stylesheet">
    <link href="{{asset('sb/css/font-awesome/font-awesome.min.css')}}" rel="stylesheet" type="text/css">
    @endif

</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.html">@lang('panel.title')</a>
            </div>
            <!-- /.navbar-header -->

            <ul class="nav navbar-top-links navbar-right">
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-globe fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="{{url('lang','ar')}}"> عربي</a></li>
                        <li><a href="{{url('lang','en')}}"> English</a></li>

                    </ul>
                    <!-- /.dropdown-user -->
                </li>
                <!-- /.dropdown -->
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="#"><i class="fa fa-user fa-fw"></i> @lang('panel.newuser')</a>
                        </li>
                        <li class="divider"></li>
                        <li><a href="#"><i class="fa fa-sign-out fa-fw"></i> @lang('panel.logout')</a>
                        </li>
                    </ul>
                    <!-- /.dropdown-user -->
                </li>
                <!-- /.dropdown -->
            </ul>
            <!-- /.navbar-top-links -->

            <div class="navbar-default sidebar" role="navigation">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li class="sidebar-search">
                            <div class="input-group custom-search-form">
                                <input type="text" class="form-control" placeholder="Search...">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                        </li>
                        <li>
                            <a class="active" href="index.html"><i class="fa fa-dashboard fa-fw"></i>
                                @lang('panel.dashboard')</a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> @lang('panel.catagories')<span
                                    class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="flot.html">@lang('panel.view')</a>
                                </li>
                                <li>
                                    <a href="morris.html">@lang('panel.new')</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> @lang('panel.videos')<span
                                    class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="{{ route('video.index') }}">@lang('panel.view')</a>
                                </li>
                                <li>
                                    <a href="{{ route('video.create') }}">@lang('panel.new')</a>
                                </li>
                            </ul>
                        </li>

                        {{-- Troweqa management menu --}}
                        <li>
                            <a href="#"><i class="fa fa-play-circle-o fa-fw"></i> @lang('panel.troweqa_videos')<span
                                    class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="{{ route('troweqa.index') }}">@lang('panel.view')</a>
                                </li>
                                <li>
                                    <a href="{{ route('troweqa.create') }}">@lang('panel.new')</a>
                                </li>
                            </ul>
                        </li>

                        {{-- Photo albums management --}}
                        <li>
                            <a href="#"><i class="fa fa-picture-o fa-fw"></i> ألبوم الصور<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="{{ route('album.index') }}">عرض الألبومات</a></li>
                                <li><a href="{{ route('album.create') }}">ألبوم جديد</a></li>
                                <li><a href="{{ route('photo.index') }}">عرض الصور</a></li>
                                <li><a href="{{ route('photo.create') }}">إضافة صورة</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> @lang('panel.contents')<span
                                    class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="{{ route('content.index') }}">@lang('panel.view')</a>
                                </li>
                                <li>
                                    <a href="{{ route('content.create') }}">@lang('panel.new')</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> @lang('panel.blog')<span
                                    class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="{{ route('blog.index') }}">@lang('panel.view')</a>
                                </li>
                                <li>
                                    <a href="{{ route('blog.create') }}">@lang('panel.new')</a>
                                </li>
                            </ul>
                        </li>

                        <li>
                            <a href="#"><i class="fa fa-rss fa-fw"></i> @lang('panel.latestnews')<span
                                    class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="{{ route('social.edit') }}">@lang('panel.latestnews_settings')</a>
                                </li>
                                <li>
                                    <a href="{{ route('instagram.index') }}">@lang('panel.instagram')</a>
                                </li>
                                <li>
                                    <a href="{{ route('instagram.create') }}">@lang('panel.instagram_add')</a>
                                </li>
                                <li>
                                    <a href="{{ route('twitter.index') }}">@lang('panel.twitter')</a>
                                </li>
                                <li>
                                    <a href="{{ route('twitter.create') }}">@lang('panel.twitter_add')</a>
                                </li>
                            </ul>
                        </li>



                        <div claass="divder"></div>
                        <!-- 
                        <li>
                            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> @lang('panel.productscatagory')<span
                                    class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="flot.html">@lang('panel.view')</a>
                                </li>
                                <li>
                                    <a href="morris.html">@lang('panel.new')</a>
                                </li>
                            </ul>
                        </li> -->

                        <!-- <li>
                            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> @lang('panel.products')<span
                                    class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="flot.html">@lang('panel.view')</a>
                                </li>
                                <li>
                                    <a href="morris.html">@lang('panel.new')</a>
                                </li>
                            </ul>
                        </li> -->


                        <li>
                            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> @lang('panel.slider')<span
                                    class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="flot.html">@lang('panel.view')</a>
                                </li>
                                <li>
                                    <a href="morris.html">@lang('panel.new')</a>
                                </li>
                            </ul>
                        </li>

                        {{-- The contact messages section has been removed.  No navigation item is rendered here. --}}
                        <!-- 
                        <li>
                            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> @lang('panel.joinus')</a>
                        </li> -->

                        <!-- <li>
                            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> @lang('panel.orders')</a>
                        </li> -->
                    </ul>
                    <!-- /.nav-second-level -->
                    </li>
                    </ul>
                </div>
                <!-- /.sidebar-collapse -->
            </div>
            <!-- /.navbar-static-side -->
        </nav>

        <div id="page-wrapper">
            @endsection
            @yield('header')
            @yield('content')
            @yield('footer')