@extends('pages.layout.header')
@section('content')
<main class="yb-main-content" style="direction:rtl;">
    <section style="padding-top:100px;padding-bottom:100px;">

        <div class="uk-container">
            <h1>أمكان زرتها</h1>
            <iframe src="https://www.google.com/maps/d/u/0/embed?mid=1GFl9gklALP4Ktcrr__tn76MXbrGx_9gH"
                style="width:100%;" height="480"></iframe>
            <div class="uk-grid">
                <div class="uk-width-1-3">
                    <ul class="uk-list uk-list-striped">
                        <li><span class="label label-success"><span class="flag-icon flag-icon-cz"></span></span> التشيك
                        </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-pl"></span></span> بولندا
                        </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-gr"></span></span>
                            ألمانيا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-ba"></span></span>
                            البوسنة</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-us"></span></span> جورجيا
                        </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-tr"></span></span> تركيا
                        </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-qa"></span></span> قطر
                        </li>
                    </ul>
                </div>
                <div class="uk-width-1-3">
                    <ul class="uk-list uk-list-striped">
                        <li><span class="label label-success"><span class="flag-icon flag-icon-ae"></span></span>
                            الإمارات </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-jo"></span></span> الأردن
                        </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-eg"></span></span> مصر
                        </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-sy"></span></span> سوريا
                        </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-lb"></span></span> لبنان
                        </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-ye"></span></span> اليمن
                        </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-in"></span></span> الهند
                        </li>

                    </ul>
                </div>
                <div class="uk-width-1-3">
                    <ul class="uk-list uk-list-striped">
                        <li><span class="label label-success"><span class="flag-icon flag-icon-lk"></span></span>
                            سيرلانكا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-mv"></span></span> جزر
                            المالديف</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-id"></span></span>
                            أندونيسيا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-my"></span></span>
                            ماليزيا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-om"></span></span> عمان
                        </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-bh"></span></span>
                            البحرين </li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-kw"></span></span> الكويت
                        </li>

                    </ul>
                </div>

            </div>


        </div>
    </section>
</main> <!-- end main section -->
@endsection
@extends('pages.layout.footer')