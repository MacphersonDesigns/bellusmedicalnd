@extends('front.layout.app')
@section('content')

<main>

    <!-- Preloader -->

           <!-- Banner -->
        <section class="sdsdsdsd">
            <div class="">
                <div class="swiper-slide">
                    <div class="bannerImg">
                                    @php $banner_video = get_media_url($cmsPage, 'banner_video'); @endphp
                                   <video class="video-banenr" src="{{ $banner_video ?? '' }}" autoplay muted playsinline></video>
                         {{-- <h2>
                            About Us
                         </h2> --}}
                    </div>
                </div>

              {{--  <div class="swiper-slide">
                    <div class="bannerImg" data-background="{{ asset('front/images/banner.webp') }}">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-9">
                                    <div class="bannerImg__content">
                                        <h1 data-swiper-parallax="-200">Transform Your Wellness, Transform Your
                                            Life</h1>
                                        <p data-swiper-parallax="-200">The top destination for plastic surgery and
                                            non-surgical medspa services in Los Angeles.</p>
                                        <div class="bannerImg__contentBtn" data-swiper-parallax="-200">
                                            <a href="#" class="themeBtn">Free consultation</a>
                                            <a href="#" class="themeBtn themeBtn--light">Find your procedure</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>--}}
            </div>
        </section>

    <section class="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <figure class="about__img">
                        @php $minot_premier_image_1 = get_media_url($cmsPage, 'minot_premier_image_1'); @endphp
                        @php $minot_premier_image_2 = get_media_url($cmsPage, 'minot_premier_image_2'); @endphp
                        <img src="{{ $minot_premier_image_1 ?? '' }}" alt="image" class="img-fluid">
                        <img src="{{ $minot_premier_image_2 ?? '' }}" alt="image" class="img-fluid">
                    </figure>
                </div>
                <div class="col-md-6">
                    <div class="about__content">
                        <h3 class="subHeading">{{ $decodedContent['minot_premier_heading'] ?? '' }}</h3>
                        <h2 class="heading">{{ $decodedContent['minot_premier_heading_1'] ?? '' }}</h2>
                        <p>
                            {{ $decodedContent['minot_premier_paragraph'] ?? '' }}
                        </p>
                    </div>
                </div>
                {{--<div class="col-md-12 pt-4">
                    <div class="about__content">
                        <p>
                             Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took
                            a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also
                            the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release
                            of L Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer.
                        </p>
                    </div>
                </div>--}}
            </div>
        </div>
    </section>


    {{--<section class="about our-vision">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-md-6">
                    <div class="about__content">
                        <h3 class="subHeading">Vision</h3>
                        <h2 class="heading">Our Vision</h2>
                        <p>
                             Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley
                            of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into
                            electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset
                            sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker
                            including versions of Lorem Ipsum
                        </p>
                        <p>
                             Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took
                            a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but
                            also the leap into electronic typesetting, remaining essen.
                        </p>
                        <p>
                            1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not
                            only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised
                            in the 1960s with the release of Letraset.
                        </p>

                    </div>
                </div>
                <div class="col-md-5">
                    <figure class="our-vision-Imag">
                        <img src="{{ asset('front/images/about-vision.webp') }}" alt="image" class="img-fluid">
                    </figure>
                    <figure class="vision-sub-Imag">
                        <img src="{{ asset('front/images/about-sub-Imag.webp') }}" alt="image" class="img-fluid">
                    </figure>
                </div>
            </div>
        </div>
    </section>--}}



        {{-- <section class="meet-team">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h2 class="subHeading mx-auto">Meet our team</h2>
                    <h6 class="heading">Friendly Faces, Personalized Care</h6>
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



   {{-- <section class="mission">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="subHeading mx-auto">MISSION</h2>
                <h6 class="heading">Our MISSION</h6>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="about__content text-center">
                        <p>
                             Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type
                            and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic
                            typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing
                            Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem
                            Ipsum
                        </p>
                        <p>
                             Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of
                            type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into
                            electronic typesetting, remaining essen.
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </section>--}}


</main>


@endsection
