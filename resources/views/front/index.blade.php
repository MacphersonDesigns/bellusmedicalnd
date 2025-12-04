@extends('front.layout.app')
@section('title', 'Home')
@section('content')

    <!-- Preloader -->
{{--       <div class="preLoader black">--}}
{{--           <video src="{{ asset('front/images/0.Bellus Medical Aesthetic.mp4') }}" autoplay--}}
{{--    muted--}}

{{--    playsinline--}}
{{--    webkit-playsinline></video>--}}
{{--       </div>--}}
{{--       <div class="preLoader white"></div>--}}
    <main>

        <!-- Preloader -->

<!-- Banner -->
<section class="banner bannerSlider">
    <div class="swiper-wrapper">

        {{-- <div class="swiper-slide">
            <div class="bannerImg" data-background="{{ asset('front/images/Banner-01.webp') }}">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            <div class="bannerImg__content">
                                <h1 data-swiper-parallax="-200">Transform Your Wellness, Transform Your Life</h1>
                                <p data-swiper-parallax="-200" class="mt-5 enhance">
                                    Enhance your beauty, restore balance, and elevate your confidence with personalized aesthetic and wellness treatments.
                                </p>
                                <div class="bannerImg__contentBtn pt-5" data-swiper-parallax="-200">
                                    <a href="#" class="themeBtn">Book A Consultation</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="swiper-slide">
            @php $banner = get_media_url($cmsPage, 'banner_image'); @endphp
            <div class="bannerImg" style="background-image: url('{{ $banner }}')">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            <div class="bannerImg__content">
                                <h1 data-swiper-parallax="-200">{{ $decodedContent['banner_heading'] ?? '' }}</h1>
                                <p data-swiper-parallax="-200">{{ $decodedContent['banner_paragraph'] ?? '' }}</p>
                                <div class="bannerImg__contentBtn" data-swiper-parallax="-200">
                                    <a href="{{ $decodedContent['banner_button_link_1'] ?? '' }}" class="themeBtn" target="_blank">{{ $decodedContent['banner_button_text_1'] ?? '' }}</a>
                                    <a href="{{ $decodedContent['banner_button_link_2'] ?? '' }}" class="themeBtn themeBtn--light" target="_blank">{{ $decodedContent['banner_button_text_2'] ?? '' }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="swiper-slide">
            <div class="bannerImg" data-background="{{ asset('front/images/Banner-02.webp') }}">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            <div class="bannerImg__content">
                                <h1 data-swiper-parallax="-200">Transform Your Wellness, Transform Your Life</h1>
                                <p data-swiper-parallax="-200">The top destination for plastic surgery and non-surgical medspa services in Los Angeles.</p>
                                <div class="bannerImg__contentBtn" data-swiper-parallax="-200">
                                    <a href="#" class="themeBtn">Free consultation</a>
                                    <a href="#" class="themeBtn themeBtn--light">Find your procedure</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

    </div>
</section>


      <!-- About Us -->

{{-- <section class="all-type-skin">
    <div class="container">
        <div class="services-top text-center" data-aos="fade-up">
            <h3 class="subHeading mx-auto">we provide for You</h3>
            <h2 class="heading">We Treat All Types of <br> Skin</h2>
        </div>
        <ul class="all-type-skin__tab nav nav-pills mb-4 justify-content-center" id="pills-tab" role="tablist">
            <li class="nav-item">
                <a class="nav-link themeBtn active" id="pills-him-tab" data-toggle="pill" href="#pills-him"
                   role="tab" aria-controls="pills-him" aria-selected="true">For Him</a>
            </li>
            <li class="nav-item">
                <a class="nav-link themeBtn" id="pills-her-tab" data-toggle="pill" href="#pills-her"
                   role="tab" aria-controls="pills-her" aria-selected="false">For Her</a>
            </li>
        </ul>
        <div class="all-type-skin__tab--content tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-him" role="tabpanel" aria-labelledby="pills-him-tab">
                <figure class="text-center">
                    <img src="{{ asset('front/images/treat-bg.webp') }}" alt="image" class="img-fluid">
                </figure>
            </div>
            <div class="tab-pane fade" id="pills-her" role="tabpanel" aria-labelledby="pills-her-tab">
                <figure class="text-center">
                    <img src="{{ asset('front/images/treat-bg2.webp') }}" alt="image" class="img-fluid">
                </figure>
            </div>
        </div>
    </div>
</section> --}}

<section class="services" data-aos="fade-up">
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            @foreach ($services as $service)
                <div class="col-sm-4 col-lg-4">
                    <figure class="services-card">
                        <a href="{{ route('front.services.show', $service->id) }}" class="d-block text-decoration-none">
                            @php $service_image = get_media_url($service, 'service_image'); @endphp
                            <img src="{{ $service_image ?? '' }}" alt="image" class="img-fluid">
                            <figcaption>{{ $service->title ?? '' }}</figcaption>
                        </a>
                    </figure>
                </div>
            @endforeach


            {{-- <div class="col-sm-4 col-lg-4">
                <figure class="services-card">
                    <img src="{{ asset('front/images/Wellness Services.webp') }}" alt="image" class="img-fluid">
                    <figcaption>Wellness Services</figcaption>
                </figure>
            </div>
             <div class="col-sm-4 col-lg-4">
                <figure class="services-card">
                    <img src="{{ asset('front/images/generation-jones-boomers.webp') }}" alt="image" class="img-fluid">
                    <figcaption>Specialized Treatments</figcaption>
                </figure>
            </div>
            <div class="col-sm-4 col-lg-4">
                <figure class="services-card">
                    <img src="{{ asset('front/images/Aesthetic Treatments.webp') }}" alt="image" class="img-fluid">
                    <figcaption>Aesthetic Treatments</figcaption>
                </figure>
            </div> --}}
        </div>
    </div>
</section>

<section class="about faceialsec">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="about__content" data-aos="fade-up">
                    <h3 class="subHeading">{{ $decodedContent['rejuvenation_treatments_heading'] ?? '' }}</h3>
                    <h2 class="heading">{{ $decodedContent['rejuvenation_treatments_heading_second'] ?? '' }}</h2>
                    <p>
                        {{ $decodedContent['rejuvenation_treatments_paragraph'] ?? '' }}
                    </p>
                    <a href="{{ $decodedContent['rejuvenation_treatments_button_link'] ?? '' }}" class="themeBtn themeBtn--border" target="_blank">{{ $decodedContent['rejuvenation_treatments_button_text'] ?? '' }}</a>
                </div>
            </div>
            <div class="col-md-6">
                <div id="mySlider"></div>
            </div>
        </div>
    </div>
</section>


        <section class="explore-main">
            <figure class="explore-img" data-aos="fade-up">
                @php $discover_the_bellus_image = get_media_url($cmsPage, 'discover_the_bellus_image'); @endphp
                <img src="{{ $discover_the_bellus_image }}" class="img-fluid" alt="img">
                <div class="interest-box">
                    <h2>{{ $decodedContent['discover_the_bellus_button_heading'] ?? '' }}</h2>
                    <a href="{{ $decodedContent['discover_the_bellus_button_link_1'] ?? '' }}" class="themeBtn" target="_blank">{{ $decodedContent['discover_the_bellus_button_text_1'] ?? '' }}</a>
                </div>
            </figure>
            <div class="container">
                <div class="row justify-content-end">
                    <div class="col-md-7" data-aos="fade-right">
                        <div class="explore-content">
                            <h6 class="heading text-white">{{ $decodedContent['discover_the_bellus_heading'] ?? '' }}</h6>
                            <p>{{ $decodedContent['discover_the_bellus_paragraph'] ?? '' }}</p>
                            <ul>
                                <li><i class="fas fa-check"></i>{{ $decodedContent['discover_the_bellus_point_1'] ?? '' }}</li>
                                <li><i class="fas fa-check"></i>{{ $decodedContent['discover_the_bellus_point_2'] ?? '' }}</li>
                            </ul>
                            <ul>
                                <li><i class="fas fa-check"></i>{{ $decodedContent['discover_the_bellus_point_3'] ?? '' }}</li>
                                <li><i class="fas fa-check"></i>{{ $decodedContent['discover_the_bellus_point_4'] ?? '' }}</li>
                            </ul>
                            <ul>
                                <li><i class="fas fa-check"></i>{{ $decodedContent['discover_the_bellus_point_5'] ?? '' }}</li>
                                <li><i class="fas fa-check"></i>{{ $decodedContent['discover_the_bellus_point_6'] ?? '' }}</li>
                            </ul>
                            <p>{{ $decodedContent['discover_the_bellus_paragraph_1'] ?? '' }}</p>
                            <a href="{{ $decodedContent['discover_the_bellus_button_link'] ?? '' }}" class="fnd-btn" target="_blank">{{ $decodedContent['discover_the_bellus_button_text'] ?? '' }}<i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

       <section class="service-main">
            <div class="container">
                <div class="servc-heading mb-5" data-aos="fade-up">
                    <h2 class="subHeading">{{ $decodedContent['our_services_heading'] ?? '' }}</h2>
                    <h6 class="heading">{{ $decodedContent['our_services_heading_2'] ?? '' }}</h6>
                </div>
                <div class="shop-arrow">
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                <div class="swiper serviceSlider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="service-card">
                                <figure>
                                    <img src="{{ asset('front/images/service1.webp') }}" class="img-fluid" alt="img">
                                    <div class="servc-overlay">
                                        <div>
                                            <h3>Aesthetic Treatments</h3>
                                            <h6>Facials</h6>
                                        </div>
                                        <a href="{{ route('service.show', 'bellus-facials') }}" class="themeBtn">View
                                            Details</a>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-card">
                                <figure>
                                    <img src="{{ asset('front/images/master-combs-eyelashes-client-after-eyelash-extension-procedure-closeup-cosmetology_114963-19533.webp') }}" class="img-fluid" alt="img">
                                    <div class="servc-overlay">
                                        <div>
                                            <h3>Aesthetic Treatments</h3>
                                            <h6>Lash Extensions</h6>
                                        </div>
                                        <a href="{{ route('service.show', 'lash-and-brow') }}" class="themeBtn">View
                                            Details</a>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-card">
                                <figure>
                                    <img src="{{ asset('front/images/service3.webp') }}" class="img-fluid" alt="img">
                                    <div class="servc-overlay">
                                        <div>
                                            <h3>Aesthetic Treatments</h3>
                                            <h6>PRF Treatments</h6>
                                        </div>
                                        <a href="{{ route('service.show', 'prf') }}" class="themeBtn">View
                                            Details</a>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-card">
                                <figure>
                                    <img src="{{ asset('front/images/8p0bp6eqb197vatit0umsvh416lfa61u.webp') }}" class="img-fluid" alt="img">
                                    <div class="servc-overlay">
                                        <div>
                                            <h3>Wellness Services</h3>
                                            <h6>Hormone<br>Replacement Therapy</h6>
                                        </div>
                                        <a href="{{ route('service.show', 'iv-therapy') }}" class="themeBtn">View
                                            Details</a>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-card">
                                <figure>
                                    <img src="{{ asset('front/images/service5.webp') }}" class="img-fluid" alt="img">
                                    <div class="servc-overlay">
                                        <div>
                                            <h3>Wellness Services</h3>
                                            <h6>GLP-1 Weight Loss<br>Program</h6>
                                        </div>
                                        <a href="{{ route('service.show', 'medical-weight-loss-management') }}" class="themeBtn">View
                                            Details</a>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-card">
                                <figure>
                                    <img src="{{ asset('front/images/our_services_testerone.webp') }}" class="img-fluid" alt="img">
                                    <div class="servc-overlay">
                                        <div>
                                            <h3>Wellness Services</h3>
                                            <h6>Testosterone<br>Replacement Therapy</h6>
                                        </div>
                                        <a href="{{ route('service.show', 'testosterone-replacement') }}" class="themeBtn">View
                                            Details</a>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-card">
                                <figure>
                                    <img src="{{ asset('front/images/service7.webp') }}" class="img-fluid" alt="img">
                                    <div class="servc-overlay">
                                        <div>
                                            <h3>Specialized Treatments</h3>
                                            <h6>Endolift</h6>
                                        </div>
                                        <a href="{{ route('service.show', 'endolift-body') }}" class="themeBtn">View
                                            Details</a>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-card">
                                <figure>
                                    <img src="{{ asset('front/images/women-heart.webp') }}" class="img-fluid" alt="img">
                                    <div class="servc-overlay">
                                        <div>
                                            <h3>Specialized Treatments</h3>
                                            <h6>Ladylift</h6>
                                        </div>
                                        <a href="{{ route('service.show', 'ladylift-vaginal-rejuvenation') }}" class="themeBtn">View
                                            Details</a>
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-card">
                                <figure>
                                    <img src="{{ asset('front/images/service9.webp') }}" class="img-fluid" alt="img">
                                    <div class="servc-overlay">
                                        <div>
                                            <h3>Specialized Treatments</h3>
                                            <h6>Hair Restoration</h6>
                                        </div>
                                        <a href="{{ route('service.show', 'hair-restoration') }}" class="themeBtn">View
                                            Details</a>
                                    </div>
                                </figure>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="shop-main">
            <div class="container">
                <div class="servc-heading" data-aos="fade-up">
                    <h2 class="subHeading">Our Shop</h2>
                    <h6 class="heading">SHOP NOW Skincare Products</h6>
                </div>

                <div class="shop-arrow">
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="swiper shopSlider" data-aos="zoom-in">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="shop-card">
                                        <figure>
                                            <img src="{{ asset('front/images/shop1.webp') }}" class="img-fluid"
                                                 alt="img">
                                            <div class="servc-overlay">
                                                <div>
                                                    <h3>Aesthetic Treatments</h3>
                                                    <h6>Facials</h6>
                                                </div>
                                                <a href="{{ route('front.shop') }}" class="themeBtn">Coming Soon</a>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="shop-card">
                                        <figure>
                                            <img src="{{ asset('front/images/shop2.webp') }}" class="img-fluid"
                                                 alt="img">
                                            <div class="servc-overlay">
                                                <div>
                                                    <h3>Aesthetic Treatments</h3>
                                                    <h6>Facials</h6>
                                                </div>
                                                <a href="{{ route('front.shop') }}" class="themeBtn">Coming Soon</a>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="shop-card">
                                        <figure>
                                            <img src="{{ asset('front/images/shop3.webp') }}" class="img-fluid"
                                                 alt="img">
                                            <div class="servc-overlay">
                                                <div>
                                                    <h3>Aesthetic Treatments</h3>
                                                    <h6>Facials</h6>
                                                </div>
                                                <a href="{{ route('front.shop') }}" class="themeBtn">Coming Soon</a>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="shop-card">
                                        <figure>
                                            <img src="{{ asset('front/images/shop4.webp') }}" class="img-fluid"
                                                 alt="img">
                                            <div class="servc-overlay">
                                                <div>
                                                    <h3>Aesthetic Treatments</h3>
                                                    <h6>Facials</h6>
                                                </div>
                                                <a href="{{ route('front.shop') }}" class="themeBtn">Coming Soon</a>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="shop-card">
                                        <figure>
                                            <img src="{{ asset('front/images/shop5.webp') }}" class="img-fluid"
                                                 alt="img">
                                            <div class="servc-overlay">
                                                <div>
                                                    <h3>Aesthetic Treatments</h3>
                                                    <h6>Facials</h6>
                                                </div>
                                                <a href="{{ route('front.shop') }}" class="themeBtn">Coming Soon</a>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="heading wellnes-heading" data-aos="fade-up">Wellness Products</h6>
                <div class="product-arrow">
                    <div class="swiper-button-next next1"></div>
                    <div class="swiper-button-prev prev1"></div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="swiper productSlider" data-aos="zoom-in">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="shop-card">
                                        <figure>
                                            <img src="{{ asset('front/images/product1.webp') }}" class="img-fluid"
                                                 alt="img">
                                            <div class="servc-overlay">
                                                <div>
                                                    <h3>Facial Masks</h3>
                                                    <h6>11 SKIN MASK</h6>
                                                </div>
                                                <a href="{{ route('front.wellness-service') }}" class="themeBtn">Comming
                                                    Soon</a>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="shop-card">
                                        <figure>
                                            <img src="{{ asset('front/images/product2.webp') }}" class="img-fluid"
                                                 alt="img">
                                            <div class="servc-overlay">
                                                <div>
                                                    <h3>Essential Oils</h3>
                                                    <h6>Lavender Oil</h6>
                                                </div>
                                                <a href="{{ route('front.wellness-service') }}" class="themeBtn">Comming
                                                    Soon</a>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="shop-card">
                                        <figure>
                                            <img src="{{ asset('front/images/product3.webp') }}" class="img-fluid"
                                                 alt="img">
                                            <div class="servc-overlay">
                                                <div>
                                                    <h3>Body Care</h3>
                                                    <h6>All Body Kit</h6>
                                                </div>
                                                <a href="{{ route('front.wellness-service') }}" class="themeBtn">Comming
                                                    Soon</a>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="shop-card">
                                        <figure>
                                            <img src="{{ asset('front/images/product4.webp') }}" class="img-fluid"
                                                 alt="img">
                                            <div class="servc-overlay">
                                                <div>
                                                    <h3>Targeted Treatments</h3>
                                                    <h6>Anti Ace</h6>
                                                </div>
                                                <a href="{{ route('front.wellness-service') }}" class="themeBtn">Comming
                                                    Soon</a>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="shop-card">
                                        <figure>
                                            <img src="{{ asset('front/images/product5.webp') }}" class="img-fluid"
                                                 alt="img">
                                            <div class="servc-overlay">
                                                <div>
                                                    <h3>Targeted Treatments</h3>
                                                    <h6>Anti Ace</h6>
                                                </div>
                                                <a href="{{ route('front.wellness-service') }}" class="themeBtn">Comming
                                                    Soon</a>
                                            </div>
                                        </figure>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="about about--popular">
            <div class="container">
                <h2 class="heading text-center" data-aos="fade-up">{{ $decodedContent['popular_procedures_heading'] ?? '' }}</h2>
                <div class="row align-items-center flex-row-reverse mt-5">
                    <div class="col-md-7" data-aos="zoom-in">
                        <figure class="about__img">
                            @php $popular_procedures_image = get_media_url($cmsPage, 'popular_procedures_image'); @endphp
                            <img src="{{ $popular_procedures_image }}" alt="image" class="img-fluid w-100">
                        </figure>
                    </div>
                    <div class="col-md-5">
                        <div class="tab-content" data-aos="fade-up">
                            <div class="tab-pane active" id="facelift" role="tabpanel" aria-labelledby="facelift-tab">
                                <div class="about__content">
                                    <h2 class="heading heading--sm">{{ $decodedContent['popular_procedures_heading_2'] ?? '' }}</h2>
                                    <p>
                                        {{ $decodedContent['popular_procedures_paragraph'] ?? '' }}
                                    </p>
                                    <!-- <a href="" class="themeBtn themeBtn--border border--secondary">LEARN MORE</a> -->
                                </div>
                            </div>
                            <div class="tab-pane" id="rhinoplasty" role="tabpanel" aria-labelledby="rhinoplasty-tab">
                                <div class="about__content">
                                    <h2 class="heading heading--sm">Rhinoplasty</h2>
                                    <p>
                                        The facelift, or Rhytidectomy, is the third most common facial plastic
                                        surgery performed in the United States. As we age, crow’s feet
                                        become visible near our eyes. The near-invisible lines on the forehead
                                        become prominent, and the jawline sags. Choosing to get a facelift
                                        offers a boost in both appearance and self-esteem. We have the
                                        technology, it’s up to you to learn more and make the next step into a
                                        more youthful you.
                                    </p>
                                    <a href="" class="themeBtn themeBtn--border border--secondary">about the clinic</a>
                                </div>
                            </div>
                            <div class="tab-pane" id="mommy" role="tabpanel" aria-labelledby="mommy-tab">
                                <div class="about__content">
                                    <h2 class="heading heading--sm">Mommy Makeover</h2>
                                    <p>
                                        The facelift, or Rhytidectomy, is the third most common facial plastic
                                        surgery performed in the United States. As we age, crow’s feet
                                        become visible near our eyes. The near-invisible lines on the forehead
                                        become prominent, and the jawline sags. Choosing to get a facelift
                                        offers a boost in both appearance and self-esteem. We have the
                                        technology, it’s up to you to learn more and make the next step into a
                                        more youthful you.
                                    </p>
                                    <a href="" class="themeBtn themeBtn--border border--secondary">about the clinic</a>
                                </div>
                            </div>
                            <div class="tab-pane" id="tummy" role="tabpanel" aria-labelledby="tummy-tab">
                                <div class="about__content">
                                    <h2 class="heading heading--sm">Tummy Tuck</h2>
                                    <p>
                                        The facelift, or Rhytidectomy, is the third most common facial plastic
                                        surgery performed in the United States. As we age, crow’s feet
                                        become visible near our eyes. The near-invisible lines on the forehead
                                        become prominent, and the jawline sags. Choosing to get a facelift
                                        offers a boost in both appearance and self-esteem. We have the
                                        technology, it’s up to you to learn more and make the next step into a
                                        more youthful you.
                                    </p>
                                    <a href="" class="themeBtn themeBtn--border border--secondary">about the clinic</a>
                                </div>
                            </div>
                            <div class="tab-pane" id="liposuction" role="tabpanel" aria-labelledby="liposuction-tab">
                                <div class="about__content">
                                    <h2 class="heading heading--sm">Liposuction</h2>
                                    <p>
                                        The facelift, or Rhytidectomy, is the third most common facial plastic
                                        surgery performed in the United States. As we age, crow’s feet
                                        become visible near our eyes. The near-invisible lines on the forehead
                                        become prominent, and the jawline sags. Choosing to get a facelift
                                        offers a boost in both appearance and self-esteem. We have the
                                        technology, it’s up to you to learn more and make the next step into a
                                        more youthful you.
                                    </p>
                                    <a href="" class="themeBtn themeBtn--border border--secondary">about the clinic</a>
                                </div>
                            </div>
                            <div class="tab-pane" id="injectables" role="tabpanel" aria-labelledby="injectables-tab">
                                <div class="about__content">
                                    <h2 class="heading heading--sm">Injectables</h2>
                                    <p>
                                        The facelift, or Rhytidectomy, is the third most common facial plastic
                                        surgery performed in the United States. As we age, crow’s feet
                                        become visible near our eyes. The near-invisible lines on the forehead
                                        become prominent, and the jawline sags. Choosing to get a facelift
                                        offers a boost in both appearance and self-esteem. We have the
                                        technology, it’s up to you to learn more and make the next step into a
                                        more youthful you.
                                    </p>
                                    <a href="" class="themeBtn themeBtn--border border--secondary">about the clinic</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{--<ul class="aboutTabs nav nav-tabs justify-content-center border-0 mt-5" id="myTab" role="tablist"
                    data-aos="fade-up">
                    <li class="nav-item">
                        <a class="nav-link active" id="facelift-tab" data-toggle="tab" href="#facelift" role="tab"
                            aria-controls="facelift" aria-selected="true">
                            <img src="{{ asset('front/images/icon1.webp') }}" alt="image" class="img-fluid">Facelift
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="rhinoplasty-tab" data-toggle="tab" href="#rhinoplasty" role="tab"
                            aria-controls="rhinoplasty" aria-selected="false">
                            <img src="{{ asset('front/images/icon1.webp') }}" alt="image" class="img-fluid">Rhinoplasty
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="mommy-tab" data-toggle="tab" href="#mommy" role="tab" aria-controls="mommy"
                            aria-selected="false">
                            <img src="{{ asset('front/images/icon1.webp') }}" alt="image" class="img-fluid">Mommy Makeover
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tummy-tab" data-toggle="tab" href="#tummy" role="tab" aria-controls="tummy"
                            aria-selected="false">
                            <img src="{{ asset('front/images/icon1.webp') }}" alt="image" class="img-fluid">Tummy Tuck
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="liposuction-tab" data-toggle="tab" href="#liposuction" role="tab"
                            aria-controls="liposuction" aria-selected="false">
                            <img src="{{ asset('front/images/icon1.webp') }}" alt="image" class="img-fluid">Liposuction
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="injectables-tab" data-toggle="tab" href="#injectables" role="tab"
                            aria-controls="injectables" aria-selected="false">
                            <img src="{{ asset('front/images/icon1.webp') }}" alt="image" class="img-fluid">Injectables
                        </a>
                    </li>
                </ul>--}}
            </div>
        </section>

        <!-- <section class="subBanner" data-aos="fade-in">
            <div class="container">
                <div class="row justify-content-end">
                    <div class="col-md-5">
                        <div class="subBanner__content" data-aos="fade-up">
                            <h3 class="subHeading">Photo Gallery</h3>
                            <h2 class="heading">Explore Our before & after Gallery</h2>
                            <p>Results that speak for themselves.</p>
                            <a href="" class="themeBtn themeBtn--border">explore gallery</a>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->

       {{-- <section class="popular-section">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="right-popular">
                            <h3 class="subHeading">from our best Dermatologist</h3>
                            <h2 class="heading">Popular Services</h2>
                        </div>
                        <div class="popular-wrap">
                            <div class="subpop">
                                <figure>
                                    <img src="{{ asset('front/images/dermat1.webp') }}" class="img-fluid" alt="">
                                </figure>
                                <h3>Face</h3>
                                <h2>Treatment</h2>
                            </div>
                            <div class="subpop">
                                <figure>
                                    <img src="{{ asset('front/images/dermat2.webp') }}" class="img-fluid" alt="">
                                </figure>
                                <h3>Breast</h3>
                                <h2>Treatment</h2>
                            </div>
                        </div>
                        <div class="popular-wrap">
                            <div class="subpop">
                                <figure>
                                    <img src="{{ asset('front/images/dermat3.webp') }}" class="img-fluid" alt="">
                                </figure>
                                <h3>Body</h3>
                                <h2>Treatment</h2>
                            </div>
                            <div class="subpop">
                                <figure>
                                    <img src="{{ asset('front/images/dermat4.webp') }}" class="img-fluid" alt="">
                                </figure>
                                <h3>Mens</h3>
                                <h2>Treatment</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 " data-aos="fade-up">
                        <div class="swiper testimonialSlider" data-aos="zoom-in">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="testimonial-wrap">
                                        <h2 class="mainHead text-white">Client’s Testimonials</h2>
                                        <h3 class="subHead text-white">A Bit of Our Trusted Reviews</h3>
                                        <p>“Pellentesque ac lectus nec leo euismod ultrices. Lorem ipsum dolor sit amet,
                                            consectetur adipiscing elit amet risus.”</p>
                                        <img src="{{ asset('front/images/testi-sign.webp') }}" class="img-fluid" alt="">
                                        <h4>John McHill - <span>Customer</span></h4>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-wrap">
                                        <h2 class="mainHead text-white">Client’s Testimonials</h2>
                                        <h3 class="subHead text-white">A Bit of Our Trusted Reviews</h3>
                                        <p>“Pellentesque ac lectus nec leo euismod ultrices. Lorem ipsum dolor sit amet,
                                            consectetur adipiscing elit amet risus.”</p>
                                        <img src="{{ asset('front/images/testi-sign.webp') }}" class="img-fluid" alt="">
                                        <h4>John McHill - <span>Customer</span></h4>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-wrap">
                                        <h2 class="mainHead text-white">Client’s Testimonials</h2>
                                        <h3 class="subHead text-white">A Bit of Our Trusted Reviews</h3>
                                        <p>“Pellentesque ac lectus nec leo euismod ultrices. Lorem ipsum dolor sit amet,
                                            consectetur adipiscing elit amet risus.”</p>
                                        <img src="{{ asset('front/images/testi-sign.webp') }}" class="img-fluid" alt="">
                                        <h4>John McHill - <span>Customer</span></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>--}}

     <!-- About Us Surgical -->
<section class="about about--surgical">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <figure class="about__img" data-aos="zoom-in">
                        @php $elevate_your_eauty_image_1 = get_media_url($cmsPage, 'elevate_your_eauty_image_1'); @endphp
                        @php $elevate_your_eauty_image_2 = get_media_url($cmsPage, 'elevate_your_eauty_image_2'); @endphp
                    <img src="{{ $elevate_your_eauty_image_1 }}" alt="image" class="img-fluid">
                    <img src="{{ $elevate_your_eauty_image_2 }}" alt="image" class="img-fluid">
                </figure>
            </div>
            <div class="col-md-6">
                <div class="about__content" data-aos="fade-up">
                    <h3 class="subHeading">{{ $decodedContent['elevate_your_eauty_heading'] ?? '' }}</h3>
                    <h2 class="heading">{{ $decodedContent['elevate_your_eauty_heading_2'] ?? '' }}</h2>
                    <p>
                        {{ $decodedContent['elevate_your_eauty_paragraph'] ?? '' }}
                    </p>
                    <ul>
                        <li>{{ $decodedContent['elevate_your_beauty_point_1'] ?? '' }}</li>
                        <li>{{ $decodedContent['elevate_your_beauty_point_2'] ?? '' }}</li>
                        <li>{{ $decodedContent['elevate_your_beauty_point_3'] ?? '' }}</li>
                        <li>{{ $decodedContent['elevate_your_beauty_point_4'] ?? '' }}</li>
                        <li>{{ $decodedContent['elevate_your_beauty_point_5'] ?? '' }}</li>
                        <li>{{ $decodedContent['elevate_your_beauty_point_6'] ?? '' }}</li>
                    </ul>
                    <p>{{ $decodedContent['elevate_your_eauty_paragraph_1'] ?? '' }}</p>
                    <!-- <a href="" class="themeBtn themeBtn--border border--secondary">LEARN MORE</a> -->
                </div>
            </div>
        </div>
    </div>
</section>


        <!-- About Us Meet -->
        {{--<section class="about about--meet">
            <div class="container">
                <div class="row align-items-center flex-row-reverse">
                    <div class="col-md-6">
                        <figure class="about__img" data-aos="zoom-in">
                            <img src="{{ asset('front/images/about6.webp') }}" alt="image" class="img-fluid w-100">
                            <a href="" class="playBtn">
                                <i class="fa-solid fa-play"></i>
                                <div>
                                    <h4>Watch 5-Minute</h4>
                                    <h4>Welcome Video</h4>
                                </div>
                            </a>
                        </figure>
                    </div>
                    <div class="col-md-6">
                        <div class="about__content" data-aos="fade-up">
                            <h3 class="subHeading">Meet Dr. Hoffman</h3>
                            <h2 class="heading">Board Certified, World-Renowned Plastic Surgeon</h2>
                            <p>
                                Known as a specialist facial plastic surgeon in Beverly Hills, Dr. Hoffman
                                is sought after by patients from around the world for help in correcting
                                some of the most challenging complications.
                            </p>
                            <a href="" class="themeBtn themeBtn--border border--secondary">find out more</a>
                        </div>
                    </div>
                </div>
                <div class="counter" data-aos="fade-up">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="counter-number"><span>30+</span>Years in Business</div>
                        </div>
                        <div class="col-md-3">
                            <div class="counter-number"><span>50,000+</span>Coolsculpting Cycles</div>
                        </div>
                        <div class="col-md-3">
                            <div class="counter-number"><span>30,000+</span>Patients Cared For</div>
                        </div>
                        <div class="col-md-3">
                            <div class="counter-number"><span>100%</span>Professionalism & Love</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>--}}

        {{-- <section class="meet-team">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h2 class="subHeading mx-auto">{{ $decodedContent['meet_our_team_heading'] ?? '' }}</h2>
                    <h6 class="heading">{{ $decodedContent['meet_our_team_heading_1'] ?? '' }}</h6>
                </div>
                <div class="row">
                    <div class="col-md-4" data-aos="fade-right">
                        <div class="team-card">
                            <h6>Natasha Shipman</h6>
                            <p>Founder &amp; Clinical Director</p>
                            <figure><img src="{{ asset('front/images/Natasha Shipman AGNP-C (1).webp') }}" class="img-fluid" alt="img">
                            </figure>
                             <p>Natasha Shipman, AGNP-C, is the founder of Bellus Medical Aesthetics and
                                Integrative Wellness. She specializes in blending advanced aesthetics with functional
                                medicine and anti-aging therapies to help patients look and feel their best. Known for
                                her compassionate, honest care, Natasha is dedicated to empowering patients on their
                                journey to confidence, health, and longevity.</p>
                            <ul>
                                <li><a href="#" class="fnd-btn">Open Profile <i class="far fa-arrow-right"></i></a></li>
                                <li>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="team-card">
                            <h6>Zoe Loeffler, RN</h6>
                            <p>Registered Nurse | Aesthetic &amp; Wellness Specialist</p>
                            <figure><img src="{{ asset('front/images/Zoe Loeffler RN.webp') }}" class="img-fluid" alt="img">
                            </figure>
                                  <p>Zoe Loeffler, RN is a Registered Nurse at Bellus Medical Aesthetics and Integrative
                                        Wellness. With additional experience as a flight nurse for another local medical facility,
                                        Zoe combines clinical expertise with a caring, approachable style to help patients feel
                                        confident and supported. She enjoys walking her dogs and spending time with her
                                fiancé.</p>
                            <ul>
                                <li><a href="#" class="fnd-btn">Open Profile <i class="far fa-arrow-right"></i></a></li>
                                <li>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>

                        </div>
                    </div>
                     <div class="col-md-4" data-aos="fade-up">
                        <div class="team-card">
                            <h6>Kasandra Lund</h6>
                            <p>Master Esthetician</p>
                            <figure><img src="{{ asset('front/images/Kasandra Lund Master Esthetician.webp') }}" class="img-fluid" alt="img">
                            </figure>
                                                        <p>Kasandra brings expertise and a caring touch to every treatment at Bellus Medical
                            Aesthetics and Integrative Wellness. Trained at Josef’s School of Hair, Skin, and
                            Body, she specializes in facials, hydrodermabrasion, chemical peels, and lash
                            extensions. Kasandra is passionate about helping clients feel confident in their skin
                            while balancing life with her husband and infant son.</p>
                            <ul>
                                <li><a href="#" class="fnd-btn">Open Profile <i class="far fa-arrow-right"></i></a></li>
                                <li>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}
        <section class="meet-team">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h2 class="subHeading mx-auto">{{ $decodedContent['meet_our_team_heading'] ?? '' }}</h2>
                    <h6 class="heading">{{ $decodedContent['meet_our_team_heading_1'] ?? '' }}</h6>
                </div>
                <div class="row">
                    @php
                        $animationClasses = ['fade-right', 'fade-up', 'fade-up'];
                    @endphp

                    @forelse($teamMembers as $index => $member)
                        <div class="col-md-4" data-aos="{{ $animationClasses[$index % 3] ?? 'fade-up' }}">
                            <div class="team-card">
                                <h6>{{ $member->name ?? ''}}</h6>
                                <p>{{ $member->designation ?? ''}}</p>
                                <figure>
                                    @php $team_member_image = get_media_url($member, 'team_member_image'); @endphp
                                    <img src="{{ $team_member_image ?? '' }}" class="img-fluid" alt="{{ $member->name }}">
                                </figure>
                                <p>{{ $member->description ?? '' }}</p>
                            </div>
                        </div>
                    @empty

                    @endforelse
                </div>
            </div>
        </section>

        <section class="subBanner subBanner1" data-aos="fade-in">
            <div class="container">
                <div class="row">
                    <div class="col-md-5">
                        <div class="subBanner__content" data-aos="fade-up">
                            <h2 class="heading">{{ $decodedContent['discover_your_perfect_heading'] ?? '' }}</h2>
                            <p>{{ $decodedContent['discover_your_perfect_paragraph'] ?? '' }}</p>
                            <a href="{{ $decodedContent['discover_your_perfect_button_link'] ?? '' }}" class="themeBtn themeBtn--border" target="_blank">{{ $decodedContent['discover_your_perfect_button_text'] ?? '' }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

       {{-- <section class="peckages">
            <div class="container">
                <h2 class="heading text-center mb-5" data-aos="fade-up">VALUABLE PACKAGES & PROMOTIONS</h2>
                <div class="row" data-aos="fade-up">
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
                            <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary">book now</a>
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
                            <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary">book now</a>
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
                            <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary">book now</a>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        {{-- <section class="gallery-section">
            <div class="container">
                <div class="galller-top" data-aos="fade-up">
                    <h3 class="subHeading mx-auto">Desired Procedure to Begin</h3>
                    <h2 class="heading">Before After Gallery</h2>
                </div>
                <div class="row align-items-center">
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="gallerywrap">
                            <figure>
                                <img src="{{ asset('front/images/gallery1.webp') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="gallerycntnnt">
                                <h3>before</h3>
                                <h4>after</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="gallerywrap">
                            <figure>
                                <img src="{{ asset('front/images/gallery2.webp') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="gallerycntnnt">
                                <h3>before</h3>
                                <h4>after</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="gallerywrap">
                            <figure>
                                <img src="{{ asset('front/images/gallery3.webp') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="gallerycntnnt">
                                <h3>before</h3>
                                <h4>after</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="gallerywrap">
                            <figure>
                                <img src="{{ asset('front/images/gallery4.webp') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="gallerycntnnt">
                                <h3>before</h3>
                                <h4>after</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="gallerywrap">
                            <figure>
                                <img src="{{ asset('front/images/gallery5.webp') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="gallerycntnnt">
                                <h3>before</h3>
                                <h4>after</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="gallerywrap">
                            <figure>
                                <img src="{{ asset('front/images/gallery6.webp') }}" class="img-fluid" alt="">
                            </figure>
                            <div class="gallerycntnnt">
                                <h3>before</h3>
                                <h4>after</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        {{--<section class="products">
            <div class="container">
                <h2 class="heading text-center mb-5" data-aos="fade-up">OUR PRODUCTS</h2>
                <div class="row" data-aos="fade-up">
                    <div class="col-md-3">
                        <div class="products-card">
                            <figure>
                                <img src="{{ asset('front/images/product1.webp') }}" alt="image" class="img-fluid">
                            </figure>
                            <div class="products-card__content">
                                <h4 class="title">CREAM</h4>
                                <h5 class="price">$199.00</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="products-card">
                            <figure>
                                <img src="{{ asset('front/images/product2.webp') }}" alt="image" class="img-fluid">
                            </figure>
                            <div class="products-card__content">
                                <h4 class="title">CREAM</h4>
                                <h5 class="price">$199.00</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="products-card">
                            <figure>
                                <img src="{{ asset('front/images/product3.webp') }}" alt="image" class="img-fluid">
                            </figure>
                            <div class="products-card__content">
                                <h4 class="title">CREAM</h4>
                                <h5 class="price">$199.00</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="products-card">
                            <figure>
                                <img src="{{ asset('front/images/product4.webp') }}" alt="image" class="img-fluid">
                            </figure>
                            <div class="products-card__content">
                                <h4 class="title">CREAM</h4>
                                <h5 class="price">$199.00</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>--}}

        <section class="news">
            <div class="container">
                <h2 class="heading text-center mb-5" data-aos="fade-up">{{ $decodedContent['latest_news_heading'] ?? '' }}</h2>
                <div class="row" data-aos="fade-up">
                    @foreach($blogs as $blog)
                        @php
                            // $bellus_medical_url = config('app.bellus_medical_url');
                            $erp_url = config('app.erp_url');
                            $app_url = config('app.url');
                            $blogImage = $blog->blogImage('blog_image');
                            if($blogImage) {
                            $relativeUrl = str_replace($app_url, '', $blogImage);
                            }
                        @endphp
                        <div class="col-md-4">
                            <div class="news-card">
                                <figure>
                                    <img src="{{ $blogImage ? $erp_url . $relativeUrl : asset('front/images/bellus-facial3.webp') }}"
                                        alt="{{ $blog->title }}" class="img-fluid">
                                </figure>
                                <div class="news-card__content">
                                    <h5>{{ $blog->meta_title ?? 'Blog' }}</h5>
                                    <h4>{{ $blog->title }}</h4>
                                    <a href="{{ route('front.blog.detail', $blog->slug) }}">Read More</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('front.blogs') }}" class="themeBtn themeBtn--border mt-5 mx-auto">{{ $decodedContent['latest_news_button_text'] ?? '' }}</a>
            </div>
        </section>
        <section class="about">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <figure class="about__img" data-aos="zoom-in">
                            @php $minot_premier_image_1 = get_media_url($cmsPage, 'minot_premier_image_1'); @endphp
                            @php $minot_premier_image_2 = get_media_url($cmsPage, 'minot_premier_image_2'); @endphp
                            <img src="{{ $minot_premier_image_1 ?? '' }}" alt="image" class="img-fluid">
                            <img src="{{ $minot_premier_image_2 ?? '' }}" alt="image" class="img-fluid">
                        </figure>
                    </div>
                    <div class="col-md-6">
                        <div class="about__content" data-aos="fade-up">
                            <h3 class="subHeading">{{ $decodedContent['minot_premier_heading'] ?? '' }}</h3>
                            <h2 class="heading">{{ $decodedContent['minot_premier_heading_1'] ?? '' }}</h2>
                            <p>
                                {{ $decodedContent['minot_premier_paragraph'] ?? '' }}
                            </p>
                            <a href="{{ $decodedContent['minot_premier_button_link'] ?? '' }}" class="themeBtn themeBtn--border border--secondary">{{ $decodedContent['minot_premier_button_text'] ?? '' }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

@endsection


