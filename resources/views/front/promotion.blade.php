@extends('front.layout.app')
@section('content')

<main>

        <!-- Banner -->
        <section class="banner bannerSlider">
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="bannerImg" data-background="{{ asset('front/images/Banner-01.webp') }}">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-9">
                                    <div class="bannerImg__content">
                                        <h1 data-swiper-parallax="-200">Promotion</h1>
                                        <p data-swiper-parallax="-200" class="mt-5 enhance"></p>
                                        <div class="bannerImg__contentBtn pt-5" data-swiper-parallax="-200">
                                            {{--                                        <a href="#" class="themeBtn">Free consultation</a>--}}
                                            {{--                                        <a href="#" class="themeBtn themeBtn--light">Find your procedure</a>--}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bannerImg" data-background="{{ asset('front/images/Banner-02.webp') }}">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-9">
                                    <div class="bannerImg__content">
                                        <h1 data-swiper-parallax="-200">Promotion</h1>

                                        <p data-swiper-parallax="-200" class="mt-5 enhance"></p>
                                        <div class="bannerImg__contentBtn pt-5" data-swiper-parallax="-200">
                                            {{--                                        <a href="#" class="themeBtn">Free consultation</a>--}}
                                            {{--                                        <a href="#" class="themeBtn themeBtn--light">Find your procedure</a>--}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    <!-- Inner Banner Html Start -->
    <!--<div class="inner-ban">-->
    <!--    <img src="{{ asset('front/images/Inner-Bann.webp') }}" class="img-fluid" alt="">-->
    <!--    <div class="overlay">-->
    <!--        <div class="container">-->
    <!--            <div class="row">-->
    <!--                <div class="col-md-12">-->
    <!--                    <h2>Promotions</h2>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <!-- Inner Banner Html Start -->


<!-- Promotion Page Html Start -->
    <section class="peckages promotion-page">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="packages-card">
                        <h5 class="price"><span>&dollar;</span>49<span>.99 <span>per Course</span></span></h5>
                        <h4 class="title">Basic Package <span>Righteous indignation & well dislike</span></h4>
                        <ul>
                            <li><span>Theory</span><span>Lorem Ipsum</span></li>
                            <li><span>Practical</span><span>Lorem Ipsum</span></li>
                            <li><span>20 Days</span><span>1 hr/day</span></li>
                            <li><span>Type</span><span>Lorem Ipsum</span></li>
                        </ul>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card">
                        <div class="badge">popular</div>
                        <h5 class="price"><span>&dollar;</span>124<span>.99 <span>per Test</span></span></h5>
                        <h4 class="title">Ultra Package <span>Welcomed and every pain avoided</span></h4>
                        <ul>
                            <li><span>Theory</span><span>Lorem Ipsum</span></li>
                            <li><span>Practical</span><span>Lorem Ipsum</span></li>
                            <li><span>20 Days</span><span>1 hr/day</span></li>
                            <li><span>Type</span><span>Lorem Ipsum</span></li>
                        </ul>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card">
                        <h5 class="price"><span>&dollar;</span>89<span>.99 <span>per Course</span></span></h5>
                        <h4 class="title">Premium Package <span>Light to find fault with who chooses</span></h4>
                        <ul>
                            <li><span>Theory</span><span>Lorem Ipsum</span></li>
                            <li><span>Practical</span><span>Lorem Ipsum</span></li>
                            <li><span>20 Days</span><span>1 hr/day</span></li>
                            <li><span>Type</span><span>Lorem Ipsum</span></li>
                        </ul>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Promotion Page Html Start -->




</main>

@endsection
