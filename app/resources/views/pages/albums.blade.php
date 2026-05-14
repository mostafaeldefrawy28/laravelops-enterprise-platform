@extends('pages.layout.header')
@section('content')
<main class="yb-main-content" style="direction:rtl;">
    <section class="yb-section uk-overflow-hidden rtl" id="albums">
        <div class="yb-section-point-wrapper">
            <div class="uk-container">
                <div class="yb-section-point">
                    
                    {{-- Removed the small duplicated "ألبوم الصور" label to avoid overlapping text --}}
                </div>
            </div>
        </div>
        <div class="uk-container">
            <h2 class="yb-section-title uk-heading-line"><span>ألبوم الصور</span></h2>
            <div class="uk-child-width-1-3@m uk-child-width-1-2@s uk-grid-small" data-uk-grid>
                @foreach($albums as $album)
                <div>
                    <a href="{{ url('albums/' . $album->id) }}" class="yb-work-item uk-transition-toggle">
                        <div class="yb-work-item-img-wrap">
                            <div class="yb-work-item-img">
                                @php
                                    $cover = $album->photos->first();
                                @endphp
                                @if($cover)
                                <img src="{{ asset('storage/' . $cover->image) }}" alt="{{ $album->name }}" style="width:100%;" />
                                @else
                                <img src="{{ asset('images/logo.png') }}" alt="{{ $album->name }}" style="width:100%;" />
                                @endif
                            </div>
                            <div class="yb-work-item-overlay uk-transition-fade uk-position-cover uk-position-small uk-overlay uk-flex uk-flex-center uk-flex-middle">
                                <div>
                                    <h5 class="uk-text-bold uk-text-center" style="color:#fff;">{{ $album->name }}</h5>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
@extends('pages.layout.footer')