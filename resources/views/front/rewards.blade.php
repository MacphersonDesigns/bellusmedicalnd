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
                                        <h1 data-swiper-parallax="-200">Rewards</h1>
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
                                        <h1 data-swiper-parallax="-200">Rewards</h1>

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
    <!--                    <h2>Rewards</h2>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <!-- Inner Banner Html End -->



    <section class="rewards-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <h3 class="subHeading">bellus</h3>
                    <h2 class="heading">coming soon!</h2>
                </div>
            </div>
        </div>
    </section>


    <section class="ready-schedule">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="ready-wrap">
                        <h3 class="subHeading">SCHEDULE</h3>
                        <h2 class="heading">READY TO SCHEDULE YOUR BEAUTY<br> TREATMENT?</h2>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn" target="_blank">book now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>




</main>

@endsection
