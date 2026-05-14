@extends('pages.layout.header')
@section('content')
<main class="yb-main-content" style="direction:rtl;">
    <section class="yb-section uk-overflow-hidden rtl" id="album">
        <div class="yb-section-point-wrapper">
            <div class="uk-container">
                <div class="yb-section-point">
                    
                    <span>{{ $album->name }}</span>
                </div>
            </div>
        </div>
        <div class="uk-container">
            {{-- Removed large heading for album name; the album name is displayed in the section point above. --}}
            <div class="uk-child-width-1-3@m uk-child-width-1-2@s uk-grid-small" data-uk-grid data-uk-lightbox="animation: fade; toggle: .yb-lightbox">
                @foreach($photos as $photo)
                <div>
                    <a href="{{ asset('storage/' . $photo->image) }}" data-caption="{{ $photo->title }}" class="yb-lightbox">
                        <div class="yb-work-item uk-transition-toggle">
                            <div class="yb-work-item-img-wrap">
                                <div class="yb-work-item-img">
                                    <img src="{{ asset('storage/' . $photo->image) }}" alt="{{ $photo->title }}" style="width:100%;">
                                </div>
                                @if($photo->title)
                                <div class="yb-work-item-overlay uk-transition-fade uk-position-cover uk-position-small uk-overlay uk-flex uk-flex-center uk-flex-middle">
                                    <div>
                                        <h5 class="uk-text-bold uk-text-center" style="color:#fff;">{{ $photo->title }}</h5>
                                    </div>
                                </div>
                                @endif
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