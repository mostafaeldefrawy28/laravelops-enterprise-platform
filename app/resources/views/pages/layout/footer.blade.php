@section('footer')
<footer class="yb-main-footer-wrapper">
    <div class="waveHorizontals">
        <div id="waveHorizontal1" class="waveHorizontal" data-uk-img data-src="src/img/bg/wave1.svg"></div>
        <div id="waveHorizontal2" class="waveHorizontal" data-uk-img data-src="src/img/bg/wave2.svg"></div>
        <div id="waveHorizontal3" class="waveHorizontal" data-uk-img data-src="src/img/bg/wave3.svg"></div>
    </div>
    <a href="#body-app" class="uk-visible@s yb-totop yb-inner-link" data-uk-totop></a>
    <div class="yb-main-footer">
        <div class="uk-container">
            <div data-uk-grid class="uk-child-width-1-2@s">
                <div class="uk-margin-remove uk-text-left@s">
                    &copy; 2026 Sami AlJar Allah, <a href="https://wa.me/201008878060/">
                        <p class="text-muted">Developed And Deployed By Eng Mohamed Zaghloula</p>
                    </a>
                </div>
                <!--<div class="uk-margin-remove uk-text-right@s">
                    <div class="yb-footer-social">
                        <a href="https://www.facebook.com/Sa1_Gar1">Facebook</a>
                        <a href="https://www.instagram.com/Sa1_Gar1">Instagram</a>
                        <a href="https://twitter.com/Sa1_Gar1">X</a>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</footer><!-- end main footer -->

<!-- js -->
<script src="{{asset('src/app/js/plugins.min.js')}}"></script>
<script src="{{asset('src/app/js/app.js')}}"></script>
<!-- Flags -->
<script src="{{asset('flag/assets/docs.js')}}"></script>
</body>

</html>
@endsection