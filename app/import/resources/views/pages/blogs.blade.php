@extends('pages.layout.header')
@section('content')
<main class="yb-main-content" style="direction:rtl;">
    <section>
        <div class="uk-container">
            <div data-uk-grid class="uk-grid-medium yb-margin-top-1 yb-margin-bottom-2" style="direction:rtl;">

                @foreach($blogs as $blog)
                <div class="uk-width-1-3@m uk-width-1-2@s" style="direction:rtl;">
                    <a href="{{url('v/' . $blog->id)}}">

                        <div class="yb-blog-item uk-background-cover" data-src="{{asset('storage/'.$blog->image)}}"
                            data-uk-img>
                            <div class="uk-overlay uk-position-cover"> </div>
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
        </div>
    </section>
</main> <!-- end main section -->
@endsection
@extends('pages.layout.footer')