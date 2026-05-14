<!DOCTYPE html>
<html lang="en">

<head>
    <title>
        سامي الجار الله
    </title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" href="{{asset('favicon.ico')}}" />
    <!-- Fonts -->
    <link rel="stylesheet" href="{{asset('font-awesome/css/font-awesome.min.css')}}">
    <!-- Font Awesome (for X / TikTok / Telegram icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" referrerpolicy="no-referrer" />

    <!-- Slick -->
    <link rel="stylesheet" type="text/css" href="{{asset('slick/slick/slick.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{asset('slick/slick/slick-theme.css')}}" />
    <!-- css -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,500,700&display=swap">
    <link rel="stylesheet" href="src/app/css/uikit-custom.min.css" />
    <link rel="stylesheet" href="src/app/css/app.css" />
    <link rel="stylesheet" href="src/app/css/custom.css" />
    <link rel="stylesheet" href="{{asset('css/style.css')}}">

    <style>
        /* Navbar layout fix: keep menu + social icons aligned and not overlapping */
        #main-menu .yb-menu-toggle-wrapper{
            display:flex;
            align-items:center;
            justify-content:space-between;
            width:100%;
            gap:18px;
            flex-wrap:nowrap;
        }
        #main-menu .uk-navbar-center{flex:1 1 auto; min-width:0;}
        #main-menu .uk-navbar-right{flex:0 0 auto;}
        #main-menu .uk-navbar-nav{display:flex; flex-wrap:nowrap; justify-content:center; gap:14px; white-space:nowrap;}
        #main-menu .yb-social-icons{display:flex; align-items:center; gap:14px;}
        /* Allow wrapping on small screens only */
        @media (max-width: 960px){
            #main-menu .yb-menu-toggle-wrapper{flex-wrap:wrap; justify-content:center;}
            #main-menu .uk-navbar-nav{flex-wrap:wrap; white-space:normal;}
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

        <!-- home section -->
        <div class="yb-full-height " id="home">

            <section class="yb-profile-desc rtl">
                <div class="yb-section-point-wrapper" data-uk-parallax="opacity: 1, 0;">
                    <div class="uk-container">
                        <div class="yb-section-point">
                            <sup></sup>
                            <span>مرحباً بكم</span>
                        </div>
                    </div>
                </div>
                <div class="yb-graphics">
                    <!-- <div class="yb-graphic-1" data-uk-parallax="blur: 0,30;"></div>
                    <div class="yb-graphic-2" data-uk-parallax="blur: 0,30;"></div> -->
                </div>
                <div class="uk-container uk-text-center yb-profile-desc-wrap uk-position-relative">
                    <img src="{{asset('images/logo.png')}}" style="height:300px;" class="img-fluid" />
                    <!-- <h1 class="uk-text-bold yb-gradient-text"><span>سامي</span> <span>جار الله</span></h1> -->
                    <div class="uk-text-bold yb-myjob" style="margin-top:50px;">
                        <span id="typed" class="typed"></span>
                    </div>
                </div>
            </section>

        </div><!-- end home section -->

        <!-- main menu -->
        <nav class="yb-main-menu " id="main-menu">
            <div class="uk-container" data-uk-navbar>
                <div class="uk-navbar-left">
                    <a class="uk-navbar-item " href="light-index.html"><span>
                            {{-- Slightly shift the logo to make space for the Photo Album menu item --}}
                            <img src="{{asset('images/logo.png')}}" style="height:50px; margin-left: 1200px;" alt="">
                        </span></a>
                </div>
                <div class="uk-navbar-right uk-hidden@m">
                    <a class="uk-navbar-toggle" href="#" id="btn-menu-toggle">
                        <span data-uk-navbar-toggle-icon class="yb-icon-menu"></span>
                        <span data-uk-icon="close" class="yb-icon-close"></span>
                    </a>
                </div>
                <div class="yb-menu-toggle-wrapper" id="menucollapse">
                    <div class="uk-navbar-center">
                        <ul class="uk-navbar-nav" data-uk-scrollspy-nav="closest: li; scroll: false; offset: 79 ">
                            <li>
                                <a class="yb-inner-link" href="#home"> الرئيسية </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="#about"> عني</a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="#resume"> الخبرات </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="#portfolio"> أعمالي </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="#blog"> بقلمي </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="#partners"> شركاء النجاح </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="#contact"> تواصل معي </a>
                            </li>
                            <li>
                                <a class="yb-inner-link" href="{{url('/visits')}}"> أماكن زرتها</a>
                            </li>

                            <li>
                                <a class="yb-inner-link" href="{{url('/news')}}"> آخر الأخبار</a>
                            </li>

                            {{-- Insert Photo Album link before social media dropdown --}}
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

                    
                    <div class="uk-navbar-right"></div>

                </div>
            </div>
        </nav><!-- end main menu -->
    </header><!-- end main header -->

    <!-- main section -->
    <main class="yb-main-content">
        <!-- about section -->
        <section id="about" class="yb-section">
            <div class="yb-my-profile">
                <div class="uk-container">
                    <div class="uk-grid-collapse uk-child-width-expand@m" data-uk-grid>
                        <div class="home-slider">
                            <div>
                                <img src="{{asset('src/img/profile.png')}}" alt="">
                                <div data-uk-lightbox>
                                    <a href="https://www.youtube.com/watch?v=RrEG2JrmvBc" class="yb-my-intro">
                                        <span data-uk-icon="icon: play; ratio: 2"></span>
                                        <span>نبذة</span>
                                    </a>
                                </div>
                            </div>
                            <div>
                                <img src="{{asset('images/2.jpg')}}" alt="">
                                <div data-uk-lightbox>
                                    <a href="https://www.youtube.com/watch?v=RrEG2JrmvBc&feature=youtu.be" class="yb-my-intro">
                                        <span data-uk-icon="icon: play; ratio: 2"></span>
                                        <span>نبذة</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="yb-my-profile-desc">
                                <div class="yb-section-point-wrapper">
                                    <div class="yb-section-point right">
                                        <sup>01</sup>
                                        <span>عني</span>
                                    </div>
                                </div>
                                <div class="yb-my-profile-desc-top">
                                    <h2 class="yb-section-title">سامي بن عبدالعزيز بن يوسف الجارالله </h2>
                                    <p>
                                        إعلامي مقدم تلفزيوني ومعد محتوى في
                                        قناة المجد الفضائية مشارك في المحافل
                                        الإعلامية وقدمت عشرات البرامج التلفزيونية
                                    </p>
                                </div>
                                <div class="yb-my-profile-desc-bottom yb-bg-soft">
                                    <ul class="yb-my-profile-desc-info uk-list" style="direction:rtl;">
                                        <li>
                                            <span>العنوان</span> : الرياض, المملكة العربية السعودية
                                        </li>
                                        <li>
                                            <span>البريد الإلكتروني</span> : samialjarallahh@gmail.com
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="yb-border-top yb-border-bottom ">
                <div class="uk-container">
                    <div data-uk-grid class="yb-box-services uk-child-width-1-4@l uk-child-width-1-2 uk-text-center uk-grid-divider" style="direction:rtl;">
                        <div>
                            <div class="yb-box-service">
                                <span class="uk-icon" data-uk-icon="icon: tv; ratio: 1.5"></span>
                                <h5>إعلامي, مقدم, معد محتوى</h5>
                            </div>
                        </div>
                        <div>
                            <div class="yb-box-service">
                                <span class="uk-icon" data-uk-icon="icon: user; ratio: 1.5"></span>
                                <h5>قائد</h5>
                            </div>
                        </div>
                        <div>
                            <div class="yb-box-service">
                                <span class="uk-icon" data-uk-icon="icon: copy; ratio: 1.5"></span>
                                <h5>مدير مشاريع</h5>
                            </div>
                        </div>
                        <div>
                            <div class="yb-box-service">
                                <span class="uk-icon" data-uk-icon="icon: users; ratio: 1.5"></span>
                                <h5>مدرب </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- end about section -->

        <!-- resume section -->
        <section class="yb-section rtl" id="resume">
            <div class="yb-section-point-wrapper">
                <div class="uk-container">
                    <div class="yb-section-point">
                        <sup>02</sup>
                        <span>إنجازات رئيسية</span>
                    </div>
                </div>
            </div>
            <div class="uk-container">
                <div data-uk-grid class="uk-grid-divider">
                    <div class="uk-width-1-4@s uk-visible@s uk-margin-large-bottom yb-section-padding-top " id="resume-nav-wrapper">
                        <div data-uk-sticky="bottom: #resume-nav-wrapper; offset: 100; media: 650">
                            <ul class="yb-nav-left uk-tab-left uk-tab" data-uk-scrollspy-nav="closest: li; scroll: false; offset: 120">
                                <li class="uk-active">
                                    <a href="#education" class="yb-inner-link" data-offset="120">
                                        <span data-uk-icon="minus"></span>
                                        التعليم
                                    </a>
                                </li>
                                <li>
                                    <a href="#experience" class="yb-inner-link" data-offset="120">
                                        <span data-uk-icon="minus"></span>
                                        إنجازات رئيسية
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="uk-width-expand@s yb-section-padding-top">
                        <div>
                            <h2 class="yb-section-title  uk-heading-line " id="experience">
                                <span>إنجازات رئيسية</span>
                            </h2>
                            <div class="yb-resume-list">
                                <ul class="uk-list uk-list-large uk-list-divider">
                                    <li>
                                        <div class="yb-resume-item">
                                            <div class="yb-resume-item-date">
                                                <div class="yb-resume-item-date-icon"> <span data-uk-icon="calendar"></span></div>
                                                <div class="yb-resume-item-date-text"><span>2002 - مستمر</span></div>
                                            </div>
                                            <h4 class="yb-section-title">مقدم برامج - شبكة قنوات المجد الفضائية</h4>
                                            <div class="uk-text-small">
                                                <p>أقدم العديد من البرامج التلفزيونية المنوعة، وأدير العديد من المحافل
                                                    والحوارات من خلال عملي في شبكة قنوات المجد الفضائية.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="yb-resume-item">
                                            <div class="yb-resume-item-date">
                                                <div class="yb-resume-item-date-icon"> <span data-uk-icon="calendar"></span></div>
                                                <div class="yb-resume-item-date-text"><span>2018</span></div>
                                            </div>
                                            <h4 class="yb-section-title">مدير مشاريع – جمعية مكارم الأخلاق</h4>
                                            <div class="uk-text-small">
                                                <p>مدير مشاريع في جميعة مكارم الأخلاق حيث أدير العديد من المشاريع في
                                                    مجال العمل الخيري والتنمية المجتمعية .</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="yb-resume-item">
                                            <div class="yb-resume-item-date">
                                                <div class="yb-resume-item-date-icon"> <span data-uk-icon="calendar"></span></div>
                                                <div class="yb-resume-item-date-text"><span>2018</span></div>
                                            </div>
                                            <h4 class="yb-section-title">سفير أممي في الشراكة المجتمعية </h4>
                                            <div class="uk-text-small">
                                                <p>
                                                    الشهادة الدولية الاحترافية لسفراء الشراكة المجتمعية
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div>
                            <h2 class="yb-section-title uk-heading-line" id="education">
                                <span>التعليم</span>
                            </h2>
                            <div class="yb-resume-list">
                                <ul class="uk-list uk-list-large uk-list-divider">
                                    <li>
                                        <div class="yb-resume-item">
                                            <div class="yb-resume-item-date">
                                                <div class="yb-resume-item-date-icon"> <span data-uk-icon="calendar"></span></div>
                                                <div class="yb-resume-item-date-text"><span>2018 - 2020</span></div>
                                            </div>
                                            <h4 class="yb-section-title">حاصل علي درجة الماجستير</h4>
                                            <div class="uk-text-small">
                                                <p>
                                                    درجة الماجستير في الاتصال والنص الأدبي.
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="yb-resume-item">
                                            <div class="yb-resume-item-date">
                                                <div class="yb-resume-item-date-icon"> <span data-uk-icon="calendar"></span></div>
                                                <div class="yb-resume-item-date-text"><span>2017</span></div>
                                            </div>
                                            <h4 class="yb-section-title">شهادة تدريب المدربين TOT
                                            </h4>
                                            <div class="uk-text-small">
                                                <p>
                                                    حاصل على شهادة تدريب المدربين TOT ومقدم للعديد من البرامج التدريبية.
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="yb-section yb-section-padding uk-background-cover uk-background-fixed " data-uk-parallax="bgy: -200" data-src="{{asset('images/bg.jpg')}}" data-uk-img>
                <div class="yb-overlay-primary uk-position-cover"></div>
                <div class="uk-container uk-text-center uk-position-relative">
                    <div data-uk-grid class="uk-grid-small  uk-flex-center">
                        <div>
                            {{-- CV download button links directly to the stored PDF file --}}
                            <a href="{{ asset('storage/cv/cv.pdf') }}" target="_blank" class=" yb-btn uk-button uk-button-primary uk-button-large">تحميل السيرة
                                الذاتية</a>
                        </div>
                        <div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- end resume section -->

        <!-- portfolio section -->
        <section class="yb-section  uk-overflow-hidden rtl" id="portfolio">
            <div class="yb-section-point-wrapper">
                <div class="uk-container">
                    <div class="yb-section-point">
                        <sup>03</sup>
                        <span>أعمالي</span>
                    </div>
                </div>
            </div>
            <div class="uk-container">
                <div data-uk-grid class="uk-grid-divider">


                    <div class="uk-width-expand@s yb-section-padding-top">
                        <div>
                            <h2 class="yb-section-title uk-heading-line " id="myworks"><span>أعمالي</span></h2>
                            <div data-uk-filter="target: .js-filter" class="yb-margin-top-1 yb-margin-bottom-1">
                                <ul class="yb-nav-filter uk-subnav uk-subnav-pill ">
                                    <li><a data-uk-filter-control>الكل</a></li>
                                    @foreach($portfolio as $cat)
                                    <li><a data-uk-filter-control=".data-{{$cat->id}}">{{$cat->name_ar}}</a></li>
                                    @endforeach
                                    {{-- Add a dedicated filter for the locally uploaded "ترويقة سبت" collection.
                                         When clicked, the filter will show only the cover for the ترويقة سبت
                                         series.  See the grid below for the single cover item. --}}
                                    <li><a data-uk-filter-control=".data-troweqa">ترويقة سبت</a></li>
                                </ul>
                                <ul class="js-filter uk-child-width-1-2 uk-grid-small " data-uk-grid data-uk-lightbox="animation: fade;  toggle: .yb-lightbox">


                                    @foreach($videos as $video)
                                    <li class="data-{{$video->catagory}}">
                                        <div class="yb-work-item uk-transition-toggle">
                                            <div class="yb-work-item-img-wrap">
                                                <div class="yb-work-item-img custom-responsive">
                                                    <iframe src="{{$video->url}}" style="width:100%;" class="custom-responsive" height="470" frameborder="0" allowfullscreen></iframe>

                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    @endforeach

                                    @foreach($contents as $content)
                                    <li class="data-{{$content->catagory}}">
                                        <div class="yb-work-item uk-transition-toggle">
                                            <div class="yb-work-item-img-wrap">
                                                <div class="yb-work-item-img ">
                                                    <img src="{{asset('storage/'. $content->image)}}" style="width:100%;" data-src="{{asset('storage/'. $content->image)}}" class="uk-transition-scale-up uk-transition-opaque custom-responsive" alt="" data-uk-img />
                                                </div>
                                                <div class="yb-work-item-overlay uk-transition-fade uk-position-cover uk-position-small uk-overlay  uk-flex uk-flex-center uk-flex-middle">
                                                    <div>
                                                        <a href="{{url('view',$content->id)}}" class="uk-transition-slide-right">
                                                            <span data-uk-icon="icon:link; ratio:1.2"></span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </li>
                                    @endforeach

                                    {{-- Display a single cover image for the "ترويقة سبت" series.
                                         Clicking the cover takes the visitor to the episodes page (/troweqa).
                                         Assign the class "data-troweqa" so the filter above can toggle it. --}}
                                    <li class="data-troweqa">
                                        <div class="yb-work-item uk-transition-toggle">
                                            <div class="yb-work-item-img-wrap">
                                                <div class="yb-work-item-img custom-responsive">
                                                    <a href="{{ url('troweqa') }}">
                                                        <img src="{{ asset('images/troweqa_cover.jpeg') }}" alt="ترويقة سبت" style="width:100%;" class="custom-responsive" />
                                                    </a>
                                                </div>
                                            </div>
                                            {{-- Show the series name underneath the cover with a dark color for readability --}}
                                        </div>
                                    </li>

                                </ul>
                                <h5 class="uk-heading-line uk-text-right uk-text-bold">
                                    <a href="{{url('portfolio')}}" class="uk-link-heading">عرض المزيد
                                        <span data-uk-icon="icon:arrow-left; ratio: 2"></span>
                                    </a>
                                </h5>
                                <div class="yb-border-top yb-border-bottom">
                                    <div class="uk-container">
                                        <div data-uk-grid class="yb-box-services uk-child-width-1-4@l uk-child-width-1-2 uk-text-center uk-grid-divider">
                                            <div>
                                                <div class="yb-box-fact">
                                                    <div class="yb-box-fact-count uk-h3">50</div>
                                                    <span class="yb-box-fact-desc ">برنامج تلفزيوني</span>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="yb-box-fact">
                                                    <div class="yb-box-fact-count uk-h3">70</div>
                                                    <span class="yb-box-fact-desc">تقديم لقاءات / أحتفالات</span>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="yb-box-fact">
                                                    <div class="yb-box-fact-count uk-h3">15</div>
                                                    <span class="yb-box-fact-desc">دورة تدريبية</span>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="yb-box-fact">
                                                    <div class="yb-box-fact-count uk-h3">20</div>
                                                    <span class="yb-box-fact-desc">كتابة سيناريو</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="show-portofolio-details" class="uk-modal-full" data-uk-modal>
                                    <div class="uk-modal-dialog ">
                                        <button class="uk-modal-close-full uk-close-large" type="button" data-uk-close></button>
                                        <div id="portofolio-details" data-uk-height-viewport class="uk-animation-toggle uk-overflow-hidden">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section><!-- end portfolio section -->

        <!-- blog section -->
        <section class="yb-section yb-section-padding rtl" id="blog">
            <div class="yb-section-point-wrapper">
                <div class="uk-container">
                    <div class="yb-section-point">
                        <sup>04</sup>
                        <span>المدونة</span>
                    </div>
                </div>
            </div>
            <div class="uk-container">
                <h2 class="yb-section-title uk-heading-line"><span>بقلمي</span></h2>

                <div data-uk-grid class="uk-grid-medium yb-margin-top-1 yb-margin-bottom-2" style="direction:rtl;">

                    @foreach($blogs as $blog)
                    <div class="uk-width-1-3@m uk-width-1-2@s" style="direction:rtl;">
                        <a href="{{url('v/' . $blog->id)}}">

                            @php
                                $hasImage = (bool) $blog->image;
                            @endphp
                            <div class="yb-blog-item uk-background-cover"
                                 data-src="{{ $hasImage ? asset('storage/'.$blog->image) : asset('images/logo.png') }}"
                                 data-uk-img
                                 style="{{ $hasImage ? '' : 'background-color:#fff;' }}">
                                {{-- Remove dark overlay when there is no image to keep text visible over white backgrounds --}}
                                @if($hasImage)
                                    <div class="uk-overlay uk-position-cover"></div>
                                @endif
                                <div class="uk-overlay uk-position-top">
                                </div>
                                <div class="uk-overlay uk-position-bottom">
                                    <h5 class="yb-blog-item-title uk-text-truncate">{{$blog->title}}</h5>
                                    <div class="yb-blog-item-meta">
                                        <div>
                                            <span>{{$blog->created_at->format('Y-m-d')}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>


                <h5 class="uk-heading-line uk-text-right uk-text-bold">
                    <a href="{{url('blogs')}}" class="uk-link-heading">عرض المزيد
                        <span data-uk-icon="icon:arrow-left; ratio: 2"></span>
                    </a>
                </h5>
            </div>
        </section><!-- end blog section -->

        <section class="yb-section yb-section-padding rtl" id="partners">
            <div class="yb-section-point-wrapper">
                <div class="uk-container">
                    <div class="yb-section-point ">
                        <sup>05</sup>
                        <span>شركاء النجاح</span>
                    </div>
                </div>
            </div>
            <div class="uk-container rtl" style="direction:rtl;">
                <div class="partners">
                    <div><img src="{{asset('images/partners/1.jpg')}}" class="img-fluid partners-slide"></div>
                    <div><img src="{{asset('images/partners/2.jpg')}}" class="img-fluid partners-slide"></div>
                    <div><img src="{{asset('images/partners/3.jpg')}}" class="img-fluid partners-slide"></div>
                    <div><img src="{{asset('images/partners/4.jpg')}}" class="img-fluid partners-slide"></div>
                    <div><img src="{{asset('images/partners/1.jpg')}}" class="img-fluid partners-slide"></div>
                    <div><img src="{{asset('images/partners/6.png')}}" class="img-fluid partners-slide"></div>
                </div>
            </div>
        </section>

        <!-- contact section -->
        <section class="yb-section yb-border-top rtl" id="contact">
            <div class="yb-section-point-wrapper">
                <div class="uk-container">
                    <div class="yb-section-point ">
                        <sup>06</sup>
                        <span>تواصل معي</span>
                    </div>
                </div>
            </div>
            <div class="uk-container" style="direction:rtl;">
                <div data-uk-grid class=" uk-grid-divider">
                    <div class="yb-section-padding yb-contact-left uk-width-3-4@m uk-first-column">
                        <div>
                            <h2 class="yb-section-title uk-heading-line ">
                                <span>تواصل معي</span>
                            </h2>
                            <p class="uk-text-bold">يمكنك التواصل عبر البريد الإلكتروني أو الواتساب مباشرةً</p>
                            <!-- Contact icons section -->
                            <div class="uk-flex uk-flex-center uk-child-width-auto uk-grid-small" data-uk-grid>
                                <div class="uk-text-center">
                                    <a href="mailto:samialjarallahh@gmail.com" class="uk-icon-button uk-button-primary uk-border-circle" title="البريد الإلكتروني">
                                        <i class="fa-solid fa-envelope fa-lg"></i>
                                    </a>
                                    <div class="uk-margin-small-top">البريد الإلكتروني</div>
                                </div>
                                <div class="uk-text-center">
                                    <!-- Replace the number below with the correct WhatsApp number in international format (e.g. 966501234567) -->
                                    <a href="https://wa.me/966555291462" target="_blank" class="uk-icon-button uk-button-primary uk-border-circle" title="واتساب">
                                        <i class="fa-brands fa-whatsapp fa-lg"></i>
                                    </a>
                                    <div class="uk-margin-small-top">واتساب</div>
                                </div>
                            </div>
                            <!-- End contact icons -->
                            <!-- start contact form section -->
                                <!--
                                    Updated contact form
                                    This form now posts directly to the back‑end route that sends an email to the site owner.
                                    It includes a name field in addition to email, phone and message. Laravel's CSRF
                                    protection is added automatically and validation errors or success messages are
                                    displayed below the form. Styling matches the existing design.
                                -->
                                <!--
                                <form id="contact-form" class="uk-form-stacked" action="{{ route('contact.send') }}" method="POST">
                                    @csrf
                                    <div class="uk-margin">
                                        <label for="f_name" class="uk-form-label">الاسم*</label>
                                        <div class="uk-form-controls uk-inline uk-width-1-1">
                                            <span class="uk-form-icon" data-uk-icon="icon: user"></span>
                                            <input class="yb-input uk-input uk-border-rounded" type="text" name="name" id="f_name" placeholder="ادخل اسمك" required value="{{ old('name') }}">
                                        </div>
                                        @error('name')
                                            <small class="uk-text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="uk-margin">
                                        <label for="f_email" class="uk-form-label">البريد الإلكتروني*</label>
                                        <div class="uk-form-controls uk-inline uk-width-1-1">
                                            <span class="uk-form-icon" data-uk-icon="icon: mail"></span>
                                            <input class="yb-input uk-input uk-border-rounded" type="email" name="email" id="f_email" placeholder="مثال: me@jarallahs.sa" required value="{{ old('email') }}">
                                        </div>
                                        @error('email')
                                            <small class="uk-text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="uk-margin">
                                        <label for="f_phone" class="uk-form-label">رقم الجوال*</label>
                                        <div class="uk-form-controls uk-inline uk-width-1-1">
                                            <span class="uk-form-icon" data-uk-icon="icon: phone"></span>
                                            <input class="yb-input uk-input uk-border-rounded" type="text" name="phone" id="f_phone" placeholder="رقم الجوال المكون من عشر أرقام." required value="{{ old('phone') }}">
                                        </div>
                                        @error('phone')
                                            <small class="uk-text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="uk-margin">
                                        <label for="f_message" class="uk-form-label">الرسالة*</label>
                                        <div class="uk-form-controls">
                                            <textarea class="yb-input uk-textarea uk-border-rounded" rows="7" name="message" id="f_message" placeholder="اكتب رسالتك هنا" required>{{ old('message') }}</textarea>
                                        </div>
                                        @error('message')
                                            <small class="uk-text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="uk-margin-top">
                                        <button class="uk-button uk-button-primary uk-button-large yb-btn" type="submit" id="btn-contact-form">
                                            <span class="uk-margin-small-right btn-text-wrap">ارسل الرسالة</span>
                                            <span data-uk-icon="arrow-left" class="uk-icon"></span>
                                        </button>
                                    </div>
                                    <!-- Success message -->
                                    @if(session('success'))
                                        <div class="uk-alert-success uk-margin-top" uk-alert>
                                            <a class="uk-alert-close" uk-close></a>
                                            <p>{{ session('success') }}</p>
                                        </div>
                                    @endif
                                    <!-- Validation errors -->
                                    @if($errors->any())
                                        <div class="uk-alert-danger uk-margin-top" uk-alert>
                                            <a class="uk-alert-close" uk-close></a>
                                            <ul class="uk-list">
                                                @foreach($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </form>
                               
                        </div>
                    </div>

                    <div class="uk-width-1-4@m yb-section-padding yb-contact-right">
                        <a class="twitter-timeline" data-height="500" href="https://twitter.com/sami_332001?ref_src=twsrc%5Etfw"></a>
                        <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
                    </div>
                </div>
        </section>
        <!-- end contact section -->

    </main> <!-- end main section -->

    <!-- main footer -->
    <footer class="yb-main-footer-wrapper">
        <a href="#body-app" class="uk-visible@s yb-totop yb-inner-link" data-uk-totop></a>
        <div class="yb-main-footer">
            <div class="uk-container">
                <div data-uk-grid class="uk-child-width-1-2@s">
                    <div class="uk-margin-remove uk-text-left@s">
                        &copy; 2026 Sami AlJar Allah <a href="https://wa.me/201008878060/">
                            <p class="text-muted">Developed And Deployed By Eng Mohamed Zaghloula</p>
                           
                        </a>
                    </div>
                   <!-- <div class="uk-margin-remove uk-text-right@s">
                        <div class="yb-footer-social">
                            <a href="https://www.facebook.com/Sa1_Gar1">Facebook</a>
                            <a href="https://www.instagram.com/Sa1_Gar1">Instagram</a>
                            <a href="https://twitter.com/Sa1_Gar1">X</a>
                            <a href="http://www.tiktok.com/@sa1_gar1?_t=8cjouTqxXVp&_r=1">TikTok</a>
                            <a href="https://t.me/Sa1_Gar1">Telegram</a>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>

        <!-- This is the modal -->
        <div id="modal-welcome" uk-modal>
            <div class="uk-modal-dialog uk-modal-body">
                <h2 class="uk-modal-title uk-text-center">مرحباً بك</h2>
                <p class="uk-text-center">يشرفني متابعتك لي على حسابات التواصل الاجتماعي الخاصة بي</p>

                <!-- ✅ Social Icons in Modal (Updated: X + TikTok + Telegram) -->
                <ul class="uk-navbar-nav yb-social-icons uk-flex-center">
                    <li>
                        <a href="https://www.facebook.com/Sa1_Gar1">
                            <span class="uk-icon " data-uk-icon="icon: facebook"></span>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.instagram.com/Sa1_Gar1">
                            <span class="uk-icon" data-uk-icon="icon: instagram"></span>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.snapchat.com/add/Sa1_Gar1">
                            <i class="fa-brands fa-snapchat" aria-hidden="true"></i>
                        </a>
                    </li>

                    <!-- X -->
                    <li>
                        <a href="https://twitter.com/Sa1_Gar1" title="X">
                            <i class="fa-brands fa-x-twitter fa-lg" aria-hidden="true"></i>
                        </a>
                    </li>

                    <!-- TikTok -->
                    <li>
                        <a href="http://www.tiktok.com/@sa1_gar1?_t=8cjouTqxXVp&_r=1" title="TikTok">
                            <i class="fa-brands fa-tiktok fa-lg" aria-hidden="true"></i>
                        </a>
                    </li>

                    <!-- Telegram -->
                    <li>
                        <a href="https://t.me/Sa1_Gar1" title="Telegram">
                            <i class="fa-brands fa-telegram fa-lg" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

    </footer><!-- end main footer -->

    <!-- js -->
    <script src="src/app/js/plugins.min.js"></script>
    <script src="src/app/js/app.js"></script>
    <!-- Slick -->
    <script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script type="text/javascript" src="{{asset('slick/slick/slick.min.js')}}"></script>
    <script src="{{asset('js/slick.js')}}"></script>
    <script>
        $(document).ready(function() {
            var modal = UIkit.modal("#modal-welcome");
            modal.show();
        })
    </script>
</body>

</html>
