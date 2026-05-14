@extends('pages.layout.header')

@section('content')
<main class="yb-main-content" style="direction:rtl;">
    <section>
        <div class="uk-container">
            <div id="portofolio-details" data-uk-height-viewport="" class="uk-overflow-hidden"
                 style="min-height: calc(100vh);">

                <div class="uk-grid-collapse uk-child-width-1-1 uk-animation-scale-down uk-grid uk-grid-stack"
                     data-uk-grid="">

                    {{-- صورة الغلاف الكبيرة (يمين/شمال حسب التصميم) --}}
                    <div class="uk-background-cover uk-width-2-5@m yb-full-height uk-first-column"
                         data-uk-img=""
                         data-src="{{ asset('storage/'. $data->image) }}"
                         style="background-image: url('{{ asset('storage/'. $data->image) }}');">
                    </div>

                    {{-- المحتوى --}}
                    <div class="uk-padding-large uk-width-expand@m yb-full-height yb-full-height-fixed yb-work-content uk-grid-margin uk-first-column">

                        <h1 class="yb-section-title">{{ $data->name_ar }}</h1>
                        <h5>{{ $data->created_at->format('Y-m-d') }}</h5>
                        <hr>

                        <p>
                            {{ $data->descreption_ar }}
                        </p>

                        {{-- الصور الصغيرة الإضافية --}}
                        <div data-uk-grid="" class="uk-child-width-1-2 uk-grid-medium uk-grid uk-margin-top">
                            @foreach($images as $img)
                                <div>
                                    <img src="{{ asset('storage/' . $img->path) }}" class="uk-border-rounded" alt="">
                                </div>
                            @endforeach
                        </div>

                        {{-- الأزرار تحت الصور الصغيرة مباشرة --}}
                        <div class="uk-margin-top uk-flex uk-flex-center" style="gap:10px; flex-wrap:wrap;">
                            @if($data->purchase_link)
                                <a href="{{ $data->purchase_link }}" target="_blank"
                                   class="yb-btn uk-button uk-button-primary uk-button-large">
                                    @lang('panel.purchase_book_button')
                                </a>
                            @endif

                            @if($data->read_link || $data->book_pdf)
                                @php
                                    // Prefer PDF if uploaded; otherwise use reading link
                                    $readUrl = $data->book_pdf
                                        ? asset('storage/' . $data->book_pdf)
                                        : $data->read_link;
                                @endphp

                                <a href="{{ $readUrl }}" target="_blank"
                                   class="yb-btn uk-button uk-button-primary uk-button-large">
                                    @lang('panel.read_book_button')
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@extends('pages.layout.footer')
