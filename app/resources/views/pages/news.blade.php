@extends('pages.layout.header')

@section('content')
<main class="yb-main-content" style="direction:rtl;">
    <section style="padding-top:110px;padding-bottom:90px;">
        <div class="uk-container uk-container-small" style="max-width:1100px;margin:0 auto;">
            <h1 style="margin-bottom:34px;text-align:center;">آخر الأخبار</h1>

            <div class="uk-grid uk-grid-large uk-flex-center" uk-grid>
                <!-- Instagram -->
                <div class="uk-width-1-2@m">
                    <h3 style="margin-top:0;text-align:center;">انستجرام</h3>

                    @if(isset($instagramPosts) && $instagramPosts->count())
                        @foreach($instagramPosts as $post)
                            {{--
                                Instagram and most browsers block embedding instagram.com pages in iframes.
                                So we render a clean “post card” that opens the post in a new tab.
                            --}}
                            <div class="uk-card uk-card-default" style="margin-bottom:24px;overflow:hidden;border-radius:12px;">
                                @if(!empty($post->image))
                                    <div style="background:#f3f3f3;">
                                        <img src="{{ asset('storage/'.$post->image) }}" alt="" style="width:100%;height:360px;object-fit:cover;display:block;">
                                    </div>
                                @else
                                    <div style="background:#f3f3f3;height:360px;display:flex;align-items:center;justify-content:center;opacity:.7;">
                                        لا توجد صورة لهذا المنشور
                                    </div>
                                @endif

                                <div class="uk-card-body" style="padding:18px;">
                                    <a class="uk-button uk-button-primary uk-width-1-1" href="{{ $post->url }}" target="_blank" rel="noopener">فتح المنشور</a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="uk-alert uk-alert-warning">لا توجد أخبار حاليا من منصة انستجرام</div>
                    @endif
                </div>

                <!-- X / Twitter -->
                <div class="uk-width-1-2@m">
                    <h3 style="margin-top:0;text-align:center;">X</h3>

                    @if(isset($twitterPosts) && $twitterPosts->count())
                        @foreach($twitterPosts as $tweet)
                            @php
                                // Twitter widgets sometimes fail with x.com links, so normalize.
                                $tweetUrl = isset($tweet->url) ? $tweet->url : '';
                                $tweetUrl = str_replace('https://x.com/', 'https://twitter.com/', $tweetUrl);
                                $tweetUrl = str_replace('http://x.com/', 'https://twitter.com/', $tweetUrl);
                            @endphp

                            <div class="uk-card uk-card-default" style="margin-bottom:24px;overflow:hidden;border-radius:12px;">
                                <div class="uk-card-body" style="padding:18px;">
                                    <div style="display:flex;justify-content:center;">
                                        <div style="max-width:560px;width:100%;">
                                            <blockquote class="twitter-tweet" data-dnt="true" style="margin:0 auto;">
                                                <a href="{{ $tweetUrl }}"></a>
                                            </blockquote>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="uk-alert uk-alert-warning">لا توجد أخبار حاليا من منصة إكس</div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Twitter Widgets (required to render embedded tweets) -->
<script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
@endsection

@extends('pages.layout.footer')
