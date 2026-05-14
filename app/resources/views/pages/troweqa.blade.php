@extends('pages.layout.header')
@section('content')

<style>
    /* ===============================
       Troweqa Page – Final Fix + Lazy Load Videos
       =============================== */

    /* شيل العنوان الرمادي اللي فوق */
    #troweqa .yb-section-point-wrapper{
        display: none !important;
    }

    /* شيل أي مسافات فوق السكشن */
    #troweqa.yb-section,
    #troweqa .yb-section-padding-top,
    .yb-main-content{
        padding-top: 0 !important;
        margin-top: 0 !important;
    }

    /* عنوان ترويقة سبت الأسود */
    #troweqa .yb-section-title{
        margin-top: 0 !important;
        margin-bottom: 15px !important;
        padding-top: 0 !important;
    }

    /* مساحة تحت آخر صف عشان الموجة الزرقا */
    #troweqa{
        padding-bottom: 140px !important;
    }

    /* الفيديو */
    .troweqa-video-wrapper{
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        background: #000;
    }

    .troweqa-video-wrapper video{
        width: 100%;
        height: 470px;
        object-fit: cover;
        display: block;
        background:#000;
    }

    /* عنوان الحلقة Overlay */
    .troweqa-overlay-title{
        position: absolute;
        bottom: 14px;
        right: 14px;
        left: 14px;
        background: rgba(0,0,0,0.70);
        color: #fff;
        padding: 10px 14px;
        font-size: 16px;
        font-weight: 800;
        text-align: center;
        border-radius: 8px;
        line-height: 1.4;
        pointer-events: none;
        text-shadow: 0 1px 2px rgba(0,0,0,0.6);
        z-index: 2;
    }
</style>

<main class="yb-main-content" style="direction:rtl;">
    <section class="yb-section uk-overflow-hidden rtl" id="troweqa">

        <div class="uk-container">
            <div data-uk-grid>
                <div class="uk-width-expand@s yb-section-padding-top">
                    <div>

                        <h2 class="yb-section-title uk-heading-line">
                            <span>ترويقة سبت</span>
                        </h2>

                        <!-- Grid طبيعي: 3 أعمدة – بدون توسيط -->
                        <div class="uk-child-width-1-3 uk-grid-small" data-uk-grid>
                            @foreach($troweqas as $episode)
                                <div>
                                    <div class="yb-work-item">

                                        <div class="troweqa-video-wrapper">

                                            {{-- Lazy video: ما نحطش source دلوقتي --}}
                                            <video
                                                class="troweqa-video"
                                                controls
                                                preload="none"
                                                playsinline
                                                poster="{{ asset('images/troweqa_cover.jpeg') }}"
                                                data-src="{{ asset('storage/' . $episode->video) }}">
                                                @lang('panel.troweqa_nopreview')
                                            </video>

                                            <div class="troweqa-overlay-title">
                                                {{ $episode->title }}
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </section>
</main>

{{-- Lazy-load: نحط source وقت الضغط/التشغيل فقط --}}
<script>
(function () {
    function ensureSource(video) {
        if (!video || video.dataset.loaded === "1") return;
        const src = video.getAttribute('data-src');
        if (!src) return;

        // create source once
        const source = document.createElement('source');
        source.src = src;

        // optional: help some browsers
        source.type = "video/mp4";

        video.appendChild(source);
        video.load();
        video.dataset.loaded = "1";
    }

    // لو المستخدم ضغط على الفيديو أو حاول يشغله
    document.addEventListener('click', function (e) {
        const v = e.target.closest('video.troweqa-video');
        if (v) ensureSource(v);
    }, true);

    document.addEventListener('play', function (e) {
        const v = e.target;
        if (v && v.classList && v.classList.contains('troweqa-video')) {
            ensureSource(v);
        }
    }, true);

})();
</script>

@endsection
@extends('pages.layout.footer')
