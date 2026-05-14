@extends('pages.layout.header')
@section('content')
<main class="yb-main-content" style="direction:rtl;">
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
                                @foreach($catagories as $cat)
                                <li><a data-uk-filter-control=".data-{{$cat->id}}">{{$cat->name_ar}}</a></li>
                                @endforeach
                                {{-- Filter button for the locally uploaded "ترويقة سبت" collection --}}
                                <li><a data-uk-filter-control=".data-troweqa">ترويقة سبت</a></li>
                            </ul>
                            <ul class="js-filter uk-child-width-1-3 uk-grid-small " data-uk-grid
                                data-uk-lightbox="animation: fade;  toggle: .yb-lightbox">


                                @foreach($videos as $video)
                                <li class="data-{{$video->catagory}}">
                                    <div class="yb-work-item uk-transition-toggle">
                                        <div class="yb-work-item-img-wrap">
                                            <div class="yb-work-item-img custom-responsive-portfolio">
                                                <iframe src="{{$video->url}}" style="width:100%;"
                                                    class="custom-responsive-portfolio" height="470" frameborder="0"
                                                    allowfullscreen></iframe>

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
                                                <img src="{{asset('storage/'. $content->image)}}" style="width:100%;"
                                                    data-src="{{asset('storage/'. $content->image)}}"
                                                    class="uk-transition-scale-up uk-transition-opaque custom-responsive-portfolio"
                                                    alt="" data-uk-img />
                                            </div>
                                            <div
                                                class="yb-work-item-overlay uk-transition-fade uk-position-cover uk-position-small uk-overlay  uk-flex uk-flex-center uk-flex-middle">
                                                <div>
                                                    <!-- <a href="src/img/work/01.jpg"
                                                            class="yb-lightbox uk-transition-slide-left"
                                                            data-caption="وصف قصير">
                                                            <span data-uk-icon="icon:plus; ratio:1.2"></span>
                                                        </a> -->
                                                    <a href="{{url('view',$content->id)}}"
                                                        class="uk-transition-slide-right">
                                                        <span data-uk-icon="icon:link; ratio:1.2"></span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </li>
                                @endforeach
                                {{-- Display a single cover image for the "ترويقة سبت" series.
                                     Assign the class "data-troweqa" so the filter above can toggle it.
                                     Clicking the cover navigates to the episodes page (/troweqa). --}}
                                <li class="data-troweqa">
                                    <div class="yb-work-item uk-transition-toggle">
                                        <div class="yb-work-item-img-wrap">
                                            <div class="yb-work-item-img custom-responsive-portfolio">
                                                <a href="{{ url('troweqa') }}">
                                                    <img src="{{ asset('images/troweqa_cover.jpeg') }}" alt="ترويقة سبت" style="width:100%;" class="custom-responsive-portfolio" />
                                                </a>
                                            </div>
                                        </div>
                                        {{-- Show the series name underneath the cover with a dark color for readability --}}
                                        
                                </li>

                            </ul>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section><!-- end portfolio section -->
</main> <!-- end main section -->
@endsection
@extends('pages.layout.footer')