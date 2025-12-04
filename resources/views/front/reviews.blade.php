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
                                        <h1 data-swiper-parallax="-200">Reviews</h1>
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
                                        <h1 data-swiper-parallax="-200">Reviews</h1>
                                        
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
    <!--                    <h2>Reviews</h2>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    
    <!-- Inner Banner Html End -->

    <section class="review-page">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="review-wraps">
                        <figure>
                            <img src="{{ asset('front/images/quote-rev1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <p>"Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                            unknown printer took a galle"</p>
                        <div class="userrev">
                            <figure>
                                <img src="{{ asset('front/images/quote-user1.webp') }}" class="img-fluid" alt="">
                            </figure>
                            <h4>Emma L</h4>
                            <h3>Boutique Owner</h3>
                        </div>
                    </div>
                    <div class="review-wraps">
                        <figure>
                            <img src="{{ asset('front/images/quote-rev1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <p>"Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                            unknown printer took a galle"</p>
                        <div class="userrev">
                            <figure>
                                <img src="{{ asset('front/images/quote-user2.webp') }}" class="img-fluid" alt="">
                            </figure>
                            <h4>Leo Smith</h4>
                            <h3>Boutique Owner</h3>
                        </div>
                    </div>
                    <div class="review-wraps">
                        <figure>
                            <img src="{{ asset('front/images/quote-rev1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <p>"Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                            unknown printer took a galle"</p>
                        <div class="userrev">
                            <figure>
                                <img src="{{ asset('front/images/quote-user1.webp') }}" class="img-fluid" alt="">
                            </figure>
                            <h4>Emma L</h4>
                            <h3>Boutique Owner</h3>
                        </div>
                    </div>
                    <div class="review-wraps lastreviw">
                        <figure>
                            <img src="{{ asset('front/images/quote-rev1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <p>"Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an
                            unknown printer took a galle"</p>
                        <div class="userrev">
                            <figure>
                                <img src="{{ asset('front/images/quote-user2.webp') }}" class="img-fluid" alt="">
                            </figure>
                            <h4>Leo Smith</h4>
                            <h3>Boutique Owner</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

@endsection
