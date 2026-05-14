@extends('pages.layout.header')
@section('content')
<main class="yb-main-content" style="direction:rtl;">
    <section>
        <div class="uk-container">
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
                            {{-- Only apply the dark overlay when a real image exists to keep titles visible on white backgrounds --}}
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
        </div>
    </section>
</main> <!-- end main section -->
@endsection
@extends('pages.layout.footer')