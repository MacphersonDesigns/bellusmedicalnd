<!-- Instagram -->
<section class="instagram pb-0">
    <div class="container">
        <h2 class="subText">
            <a href="https://www.instagram.com/bellusmedicalaesthetics/" target="_blank"> Instagram @bellusmedicalaesthetics</a>
        </h2>
    </div>
    <div class="container-fluid p-0">
        <div class="swiper instagramSlider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <figure class="instagram-img">
                        <img src="{{ asset('front/images/instagram1.webp') }}" alt="image" class="img-fluid">
                    </figure>
                </div>
                <div class="swiper-slide">
                    <figure class="instagram-img">
                        <img src="{{ asset('front/images/instagram2.webp') }}" alt="image" class="img-fluid">
                    </figure>
                </div>
                <div class="swiper-slide">
                    <figure class="instagram-img">
                        <img src="{{ asset('front/images/instagram3.webp') }}" alt="image" class="img-fluid">
                    </figure>
                </div>
                <div class="swiper-slide">
                    <figure class="instagram-img">
                        <img src="{{ asset('front/images/instagram4.webp') }}" alt="image" class="img-fluid">
                    </figure>
                </div>
                <div class="swiper-slide">
                    <figure class="instagram-img">
                        <img src="{{ asset('front/images/instagram5.webp') }}" alt="image" class="img-fluid">
                    </figure>
                </div>
                <div class="swiper-slide">
                    <figure class="instagram-img">
                        <img src="{{ asset('front/images/instagram6.webp') }}" alt="image" class="img-fluid">
                    </figure>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <ul class="footer-links">
            <li><a href="{{ route('front.index') }}">HOME</a></li>
            <li><a href="{{ route('front.about') }}">ABOUT</a></li>
            {{-- <li><a href="{{ route('front.shop') }}">SHOP</a></li> --}}
            {{-- <li><a href="{{ route('front.promotion') }}">PROMOTIONS</a></li> --}}
            <li><a href="https://www.nutrametrix.com/" target="_blank">SUPPLEMENTS</a></li>
            <li><a href="{{ route('front.blogs') }}" target="_blank">Blogs</a></li>
            <!-- <li><a href="{{ route('front.reviews') }}">REVIEWS</a></li> -->
            <li><a href="https://www.google.com/search?sca_esv=921846c6c5ac185b&sxsrf=AE3TifNMl43WRf7zi7x8HixQ5VTYNL08bA:1756411739719&si=AMgyJEtREmoPL4P1I5IDCfuA8gybfVI2d5Uj7QMwYCZHKDZ-ExL5I3viGVEU_B4sl9hBtGBOsxUs9zazXCTvr-FlRDJC93iOGwoLbaBa4uG-s8uz5Katmk_h7Z3OQ3C67p91TD_6ZT3A4PzjDyb67z-rF-dTKXAYxS_VfAF6OoBOkOuhvXD6Ty1ybl2_6ge0_1ldPKqDMady&q=Bellus+Medical+Aesthetics+and+Integrative+Wellness+Reviews&sa=X&ved=2ahUKEwj19MzOp66PAxW4wjgGHejLK8YQ0bkNegQIHhAE&biw=1852&bih=927&dpr=1">REVIEWS</a></li>
            {{-- <li><a href="{{ route('front.rewards') }}">REWARDS</a></li> --}}
            <li><a href="{{ route('front.contact') }}">CONTACT US</a></li>
        </ul>
        <div class="row justify-content-between">
            <div class="col-md-3">
                <div class="footer-quickLinks">
                    <h4>Address</h4>
                    <ul>
                        <li><a href="https://www.google.com/maps/search/?api=1&query=3108+South+Broadway,+Suite+H,+Minot,+ND+58701" target="_blank">{{ $websiteSettings['address'] ?? '' }}</a></li>
                        {{-- <li><a href="">Monday: Closed</a></li>--}}
                        {{-- <li><a href="">Tuesday – Saturday: 12PM to 6pm</a></li> --}}
                        <li><a href="">By Appointment</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-3">
                <div class="footer-quickLinks footer-logo">
                    <a href="{{ route('front.index') }}">
                        <img src="{{ $websiteSettings['logo_url'] ?? '' }}" alt="image" class="img-fluid" style="width: 220px; height: auto;">
                        <!--<img src="{{ asset('front/images/L-GK Bellus Rev TM ff 02-01.webp') }}" alt="image" class="img-fluid" >-->

                    </a>
                    {{-- <ul>--}}
                    {{-- <li><a href="">plastic surgery center</a></li>--}}
                    {{-- </ul>--}}
                </div>
            </div>
            <div class="col-md-3">
                <div class="footer-quickLinks footer-contact">
                    <h4>Contacts</h4>
                    <ul>
                        <li><a href="tel:7015095614">{{ $websiteSettings['phone_number'] ?? '' }}</a></li>
                        <li><a href="mailto:info@bellusmedicalaesthetics.com">{{ $websiteSettings['email'] ?? '' }}</a></li>
                    </ul>
                    <ul class="socailIcons">
                        <li><a href="{{ $websiteSettings['facebook_url'] ?? '' }}" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="{{ $websiteSettings['instagram_url'] ?? '' }}" target="_blank"><i class="fab fa-instagram"></i></a></li>
                        <!-- <li><a href="#"><i class="fab fa-youtube"></i></a></li> -->
                    </ul>
                    <div class="main-bnnn">
                        {{-- <a href="#searchBtn"><i class="far fa-search"></i></a>
                        <a href=""><i class="fa-regular fa-bag-shopping"></i></a> --}}
                        <a href="https://www.optimantra.com/optimus/om/patient/login?accessPoint=QWpST25tM3lDREc2WWtSSmwwNzJ5Zz09" class="themeBtn themeBtn--border" target="_blank">PATIENT PORTAL</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyRight">
            <p>{{ $websiteSettings['copyright_text'] ?? '' }}</p>
        </div>
    </div>
</footer>
<!-- searchBtn -->
<div class="searchPopup" id="searchBtn">
    <button class="close" type="button">×</button>
    <form>
        <input placeholder="SEARCH" type="search" value="">
        <div class="srch-btn">
            <a href="#" class="themeBtn">Search</a>
        </div>
    </form>
</div>


{{--<a href="javascript:viod(0);" data-toggle="modal" data-target="#exampleModal" class="splineChat-btn">Play</a>--}}

<div class="splineChat modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <spline-viewer url="https://prod.spline.design/oxOVTaKkIPkMwfaH/scene.splinecode"></spline-viewer>
        </div>
    </div>
</div>



<script src="{{ asset('front/js/all.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/before-after-slider@1.0.0/dist/slider.bundle.js"></script>
<script src="{{ asset('front/js/custom.min.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
<script type="module" src="https://unpkg.com/@splinetool/viewer@1.9.51/build/spline-viewer.js"></script>
{{--<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>--}}

<!-- Add in <head> -->
{{--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>--}}

@stack('script')



@if (session()->has('success'))
<script type="text/javascript">
    toastr.success('{{ session('
        success ') }}');
</script>
@endif
@if (session()->has('error'))
<script type="text/javascript">
    toastr.error('{{ session('
        error ') }}');
</script>
@endif
<!-- <script>!function(window){const host="https://labs.heygen.com",url=host+"/guest/streaming-embed?share=eyJxdWFsaXR5IjoiaGlnaCIsImF2YXRhck5hbWUiOiJXYXluZV8yMDI0MDcxMSIsInByZXZpZXdJ%0D%0AbWciOiJodHRwczovL2ZpbGVzMi5oZXlnZW4uYWkvYXZhdGFyL3YzL2EzZmRiMGM2NTIwMjRmNzk5%0D%0AODRhYWVjMTFlYmYyNjk0XzM0MzUwL3ByZXZpZXdfdGFyZ2V0LndlYnAiLCJuZWVkUmVtb3ZlQmFj%0D%0Aa2dyb3VuZCI6ZmFsc2UsImtub3dsZWRnZUJhc2VJZCI6ImJkNGEzZDUxYjk0YzQwOWJhNjVhNGY3%0D%0ANzlhODI0M2U1IiwidXNlcm5hbWUiOiIxZmNjYzZmODhlMTE0YTEyYTg5MzljNmFkMzQwOThhZiJ9&inIFrame=1",clientWidth=document.body.clientWidth,wrapDiv=document.createElement("div");wrapDiv.id="heygen-streaming-embed";const container=document.createElement("div");container.id="heygen-streaming-container";const stylesheet=document.createElement("style");stylesheet.innerHTML=`\n  #heygen-streaming-embed {\n    z-index: 9999;\n    position: fixed;\n    left: 40px;\n    bottom: 40px;\n    width: 200px;\n    height: 200px;\n    border-radius: 50%;\n    border: 2px solid #fff;\n    box-shadow: 0px 8px 24px 0px rgba(0, 0, 0, 0.12);\n    transition: all linear 0.1s;\n    overflow: hidden;\n\n    opacity: 0;\n    visibility: hidden;\n  }\n  #heygen-streaming-embed.show {\n    opacity: 1;\n    visibility: visible;\n  }\n  #heygen-streaming-embed.expand {\n    ${clientWidth<540?"height: 266px; width: 96%; left: 50%; transform: translateX(-50%);":"height: 366px; width: calc(366px * 16 / 9);"}\n    border: 0;\n    border-radius: 8px;\n  }\n  #heygen-streaming-container {\n    width: 100%;\n    height: 100%;\n  }\n  #heygen-streaming-container iframe {\n    width: 100%;\n    height: 100%;\n    border: 0;\n  }\n  `;const iframe=document.createElement("iframe");iframe.allowFullscreen=!1,iframe.title="Streaming Embed",iframe.role="dialog",iframe.allow="microphone",iframe.src=url;let visible=!1,initial=!1;window.addEventListener("message",(e=>{e.origin===host&&e.data&&e.data.type&&"streaming-embed"===e.data.type&&("init"===e.data.action?(initial=!0,wrapDiv.classList.toggle("show",initial)):"show"===e.data.action?(visible=!0,wrapDiv.classList.toggle("expand",visible)):"hide"===e.data.action&&(visible=!1,wrapDiv.classList.toggle("expand",visible)))})),container.appendChild(iframe),wrapDiv.appendChild(stylesheet),wrapDiv.appendChild(container),document.body.appendChild(wrapDiv)}(globalThis);</script> -->

</body>

</html>
