@extends('pages.layout.header')

@section('content')
<main class="yb-main-content" style="direction:rtl;">
    <section style="padding-top:100px;padding-bottom:100px;">

        <div class="uk-container">
            <h1>أماكن زرتها</h1>

            {{-- خريطة Leaflet + OpenStreetMap (بديل Google My Maps) --}}
            <div id="visitedMap" style="width:100%; height:480px; border-radius:10px; overflow:hidden;"></div>

            {{-- Leaflet CSS --}}
            <link
                rel="stylesheet"
                href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
                integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
                crossorigin=""
            />

            {{-- Leaflet JS --}}
            <script
                src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
                crossorigin=""
            ></script>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    // Center: Mediterranean-ish / Middle East
                    var map = L.map('visitedMap', {
                        scrollWheelZoom: false
                    }).setView([30.0, 20.0], 3);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 18,
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);

                    // قائمة الدول + إحداثيات تقريبية (تقدر تعدلها لاحقًا)
                    var places = [
                        // أوروبا
                        { name: 'التشيك',     lat: 50.0755, lon: 14.4378 },
                        { name: 'بولندا',     lat: 52.2297, lon: 21.0122 },
                        { name: 'ألمانيا',    lat: 52.5200, lon: 13.4050 },
                        { name: 'البوسنة',    lat: 43.8563, lon: 18.4131 },
                        { name: 'سلوفينيا',   lat: 46.0569, lon: 14.5058 },
                        { name: 'النمسا',     lat: 48.2082, lon: 16.3738 },
                        { name: 'إيطاليا',    lat: 41.9028, lon: 12.4964 },

                        // الشرق الأوسط
                        { name: 'الإمارات',   lat: 25.2048, lon: 55.2708 },
                        { name: 'الأردن',     lat: 31.9539, lon: 35.9106 },
                        { name: 'مصر',        lat: 30.0444, lon: 31.2357 },
                        { name: 'سوريا',      lat: 33.5138, lon: 36.2765 },
                        { name: 'لبنان',      lat: 33.8938, lon: 35.5018 },
                        { name: 'اليمن',      lat: 15.3694, lon: 44.1910 },
                        { name: 'قطر',        lat: 25.2854, lon: 51.5310 },
                        { name: 'الكويت',     lat: 29.3759, lon: 47.9774 },
                        { name: 'البحرين',    lat: 26.0667, lon: 50.5577 },
                        { name: 'عمان',       lat: 23.5859, lon: 58.4059 },
                        { name: 'تركيا',      lat: 41.0082, lon: 28.9784 },

                        // آسيا
                        { name: 'الهند',      lat: 28.6139, lon: 77.2090 },
                        { name: 'سيرلانكا',   lat: 6.9271,  lon: 79.8612 },
                        { name: 'جزر المالديف', lat: 4.1755, lon: 73.5093 },
                        { name: 'أندونيسيا',  lat: -6.2088, lon: 106.8456 },
                        { name: 'ماليزيا',    lat: 3.1390,  lon: 101.6869 },

                        // (تنبيه) جورجيا عندك كانت مكتوبة بفلاغ US بالغلط
                        // جورجيا الدولة
                        { name: 'جورجيا',     lat: 41.7151, lon: 44.8271 },
                    ];

                    // إضافة markers
                    var markers = [];
                    places.forEach(function (p) {
                        var m = L.marker([p.lat, p.lon]).addTo(map).bindPopup(p.name);
                        markers.push(m);
                    });

                    // لو تحب تظبط zoom تلقائيًا على كل العلامات
                    if (markers.length > 0) {
                        var group = L.featureGroup(markers);
                        map.fitBounds(group.getBounds().pad(0.15));
                    }
                });
            </script>

            <div class="uk-grid" style="margin-top:25px;">

                <!-- العمود الأول -->
                <div class="uk-width-1-3">
                    <ul class="uk-list uk-list-striped">
                        <li><span class="label label-success"><span class="flag-icon flag-icon-cz"></span></span> التشيك</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-pl"></span></span> بولندا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-de"></span></span> ألمانيا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-ba"></span></span> البوسنة</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-ge"></span></span> جورجيا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-tr"></span></span> تركيا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-qa"></span></span> قطر</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-it"></span></span> إيطاليا</li>
                    </ul>
                </div>

                <!-- العمود الثاني -->
                <div class="uk-width-1-3">
                    <ul class="uk-list uk-list-striped">
                        <li><span class="label label-success"><span class="flag-icon flag-icon-ae"></span></span> الإمارات</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-jo"></span></span> الأردن</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-eg"></span></span> مصر</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-sy"></span></span> سوريا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-lb"></span></span> لبنان</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-ye"></span></span> اليمن</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-in"></span></span> الهند</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-at"></span></span> النمسا</li>
                    </ul>
                </div>

                <!-- العمود الثالث -->
                <div class="uk-width-1-3">
                    <ul class="uk-list uk-list-striped">
                        <li><span class="label label-success"><span class="flag-icon flag-icon-lk"></span></span> سيرلانكا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-mv"></span></span> جزر المالديف</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-id"></span></span> أندونيسيا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-my"></span></span> ماليزيا</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-om"></span></span> عمان</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-bh"></span></span> البحرين</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-kw"></span></span> الكويت</li>
                        <li><span class="label label-success"><span class="flag-icon flag-icon-si"></span></span> سلوفينيا</li>
                    </ul>
                </div>

            </div>
        </div>

    </section>
</main>
@endsection

@extends('pages.layout.footer')
