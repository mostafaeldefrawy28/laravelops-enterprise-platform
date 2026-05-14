@extends('pages.layout.header')
@section('content')
<main class="yb-main-content" style="direction:rtl;">
    <section>
        <div class="uk-container">


            <div id="portofolio-details" data-uk-height-viewport="" class="uk-overflow-hidden"
                style="min-height: calc(100vh);">
                <div class="uk-grid-collapse uk-child-width-1-1 uk-animation-scale-down uk-grid uk-grid-stack"
                    data-uk-grid="">
                    <div class="uk-background-cover uk-width-2-5@m yb-full-height uk-first-column" data-uk-img=""
                        data-src="{{asset('storage/'. $data->image)}}"
                        style="background-image: url(&quot;https://yobithemes.com/demo/html/freda/src/img/work/04.jpg&quot;);">
                    </div>
                    <div
                        class="uk-padding-large uk-width-expand@m yb-full-height yb-full-height-fixed yb-work-content uk-grid-margin uk-first-column">
                        <!-- <p><span class="yb-label uk-label uk-border-rounded">Completed</span> </p> -->
                        <h1 class="yb-section-title">{{$data->name_ar}}</h1>
                        <h5>{{$data->created_at->format('Y-m-d')}}</h5>
                        <hr>
                        <p>
                           {{$data->descreption_ar}}
                        </p>
                        <div data-uk-grid="" class="uk-child-width-1-2 uk-grid-medium uk-grid">
                            @foreach($images as $img)
                            <div>
                                <img src="{{asset('storage/' . $img->path)}}" class="uk-border-rounded" alt="">
                            </div>
                            @endforeach
                        </div>

                    </div>
                </div>


            </div>
    </section>
</main> <!-- end main section -->
@endsection
@extends('pages.layout.footer')