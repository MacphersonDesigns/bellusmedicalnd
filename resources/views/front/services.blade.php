@extends('front.layout.app')
@section('title', $service->meta_title)
@section('meta')
    <meta name="title" content="{{ $service->meta_title }}">
    <meta name="description"
          content="{{ $service->meta_description }}">
@endsection
@section('content')
    <main>
        <style>
            .button-container {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 50vh;
            }

            #section123 {
                width: 100%;
                word-wrap: break-word;
            }

            .moretext {
                display: none;
            }

            .moreless-button {
                cursor: pointer;
                color: #007bff;
                text-decoration: underline;
            }

            .show-more {
                color: #007bff;
                cursor: pointer;
                display: inline-block;
                margin-top: 10px;
                margin-bottom: 20px;
            }
        </style>

        <!-- Inner Banner Html Start -->
        <div class="inner-ban">
            @php
                $bellus_medical_url = config('app.bellus_medical_url');
                $app_url = config('app.url');

                // Check if cover service image exists
                $coverServiceMedia = $service->getFirstMedia('cover_service_image');
                $cover_service_image = $coverServiceMedia ? $coverServiceMedia->getUrl() : null;
                if ($cover_service_image) {
                $relativeUrl = str_replace($app_url, '', $cover_service_image);
                }
            @endphp

            <img
                src="{{ $service->getFirstMediaUrl('cover_service_image') ?? '' }}"
                class="img-fluid"
                alt="cover service image">
            <div class="overlay">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h2>{{ $service->name }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- About Us -->
        <section class="about services-about">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        @php
                            // Check if service image exists
                            $serviceMedia = $service->getFirstMedia('service_image');
                            $service_image = $serviceMedia ? $serviceMedia->getUrl() : null;
                            if ($service_image) {
                            $relativeUrl1 = str_replace($app_url, '', $service_image);
                            }
                        @endphp
                        <figure class="about__img" data-aos="zoom-in">
                            <img
                                src="{{ $service->getFirstMediaUrl('cover_service_image') ?? '' }}"
                                class="img-fluid"
                                alt="service image">
                        </figure>
                    </div>
                    <div class="col-md-6">
                        <div class="about__content" data-aos="fade-up">
                            <h3 class="subHeading"> Services</h3>
                            <h2 class="heading">
                                @if($service->name == 'Fillers')
                                    Dermal {{ $service->name }}
                                @else
                                    {{ $service->name }}
                                @endif
                            </h2>
                            <!-- Initial truncated description -->
                            {{-- <div class="toggleText">
                                <p class="truncated-text">
                                    {{ $service->description }}
                                </p>
                            </div> --}}
                            <div class="">
                                <p class="truncated-text">
                                    {!! $service->description !!}
                                </p>
                            </div>

                            {{-- @if (!empty($service->description))
                            <button class="toggleBtn">Show More</button>
                            @endif --}}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @php
            use Illuminate\Support\Str;
        @endphp

        @if ($service->special_packages && $service->special_packages->count() > 0)
            <section class="packages bellus-facial bellus-facial2">
                <div class="container">
                    <h2 class="heading text-center mb-5" data-aos="fade-up">
                        Special Packages
                    </h2>
                    <div class="swiper packageSlidertwo">
                        <div class="swiper-wrapper">
                            @foreach ($service->special_packages as $package)
                                <div class="swiper-slide">
                                    <div class="packages-card packaeCard1">
                                        <div class="packages-pricing">
                                            <h3>{{ $package->package_name ?? 'Package Name' }}</h3>

                                            @if ($package->description)
                                                <div data-lenis-prevent>{!! $package->description !!}</div>
                                            @endif
                                        </div>
                                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09"
                                           class="themeBtn themeBtn--border border--secondary" target="_blank">
                                            Book Now
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        {{-- <div class="swiper-pagination"></div> --}}
                    </div>
                </div>
            </section>
        @endif


        @if ($service->id == 13923 || $service->id == 13924 || $service->id == 13932 || $service->id == 13938)
        <!-- Consultation Needed Section -->
        @endif
{{-- @dd($service->treatments->count()) --}}
        @php
            $validTreatments = $service->treatments->filter(function ($treatment) {
                return !empty($treatment->base_title) ||
                    !empty($treatment->base_price) ||
                    !empty($treatment->description) ||
                    !empty($treatment->additional_title) ||
                    !empty($treatment->additional_price);
            });
        @endphp

        @if (!empty($validTreatments) && $validTreatments->count() > 0)

            <section class="peckages bellus-facial">
                <div class="container">
                    <h2 class="heading text-center mb-5" data-aos="fade-up">Treatments </h2>

                    <div class="swiper packageSlider5">
                        <div class="swiper-wrapper row justify-content-center">
                            @foreach ($validTreatments as $treatment)
                                @php
                                    $hasContent =
                                        !empty($treatment->base_title) ||
                                        !empty($treatment->base_price) ||
                                        !empty($treatment->description) ||
                                        !empty($treatment->additional_title) ||
                                        !empty($treatment->additional_price);
                                @endphp
                                @if ($hasContent)
                                <div class="swiper-slide col-lg-4 col-md-6">
                                    <div class="packages-card ">
                                        <div class="packages-pricing">
                                            <h3>{{ $treatment->base_title }}</h3>
                                        <!--@if ($treatment->base_price > 0)-->
                                        <!--    <h5 class="price"><span>&dollar;</span>{{ number_format($treatment->base_price, 2) }}</h5>-->
                                            <!--    @endif-->
                                            @if ($treatment->base_price > 0)


                                                @if ($service->id == 13944)
                                                    <h5 class="price">
                                                        <span>&dollar;</span>{{ number_format($treatment->base_price, 2) }}
                                                         @if (!empty($treatment->comparison_price))
                                                            / ${{ number_format($treatment->comparison_price, 2) }}
                                                        @endif
                                                    </h5>
                                                @else
                                                    <h5 class="price">
                                                        <span>&dollar;</span>{{ number_format($treatment->base_price, 2) }}
                                                        @if (!empty($treatment->comparison_price))
                                                            / ${{ number_format($treatment->comparison_price, 2) }}
                                                        @endif
                                                    </h5>
                                                @endif

                                            @endif

                                        </div>
                                        @if ($treatment->additional_title)
                                            <div class="packages-pricing">
                                                <h3>{{ $treatment->additional_title }}</h3>
                                                <h5 class="price">
                                                    <span>&dollar;</span>{{ number_format($treatment->additional_price, 2) }}
                                                </h5>
                                            </div>
                                        @endif
                                        <p class="para" id="section123" data-lenis-prevent>
                                            {!! $treatment->description!!}
                                        </p>

                                        {{-- <a href="{{ route('front.service.detail') }}" class="themeBtn themeBtn--border border--secondary">book now</a> --}}
                                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09"
                                           class="themeBtn themeBtn--border border--secondary" target="_blank">
                                            Book Now
                                        </a>
                                    </div>

                                </div>
                                @endif
                        @endforeach



                        <!-- Modal for showing the full description -->
                        </div>
                        {{-- <div class="swiper-pagination"></div> --}}
                    </div>
                    <!-- Modal for showing full description -->
                    @foreach ($service->treatments as $treatment)
                        <div class="modal fade" id="descriptionModal{{ $treatment->id }}" tabindex="-1" role="dialog"
                             aria-labelledby="descriptionModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"
                                            id="descriptionModalLabel">{{ $treatment->base_title }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p>{{ $treatment->description }}</p>
                                    </div>
                                    <!--<div class="modal-footer">-->
                                    <!--    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
                                    <!--</div>-->
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($service->id == 13944)
            <section class="peckages bellus-facial bellus-facial2">
                <div class="container">
                    <h2 class="heading text-center mb-5" data-aos="fade-up">
                        CUSTOMIZABLE IV ADD-ONS & INJECTABLES
                    </h2>

                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="packages-card packaeCard1">
                                <div class="packages-pricing">
                                    <h3>Enhance any therapy with these additional nutrients: $10-$30</h3>

                                </div>

                                <ul class="addon-list">
                                    <li>Vitamin C</li>
                                    <li>Vitamin D (Injection Only)</li>
                                    <li>Glutathione</li>
                                    <li>Tri-Immune Boost</li>
                                    <li>B-Complex</li>
                                    <li>Mineral Blend</li>
                                    <li>Lipo Plus (Injection Only)</li>
                                    <li>Odansetron (for nausea)</li>
                                    <li>Anti-inflammatory (ketorolac)</li>
                                </ul>

                                <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09"
                                   class="themeBtn themeBtn--border border--secondary book-now addon-btn"
                                   target="_blank"
                                   data-treatment-id="{{ $treatment->id ?? '' }}">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif



        @php
            $servicePrice = $service->servicePrice ?? null;
        @endphp

        @if ($servicePrice)
            @php
                $pricing = is_string($servicePrice->pricing ?? null)
                    ? json_decode($servicePrice->pricing, true)
                    : ($servicePrice->pricing ?? []);

                $additional_pricing = is_string($servicePrice->additional_pricing ?? null)
                    ? json_decode($servicePrice->additional_pricing, true)
                    : ($servicePrice->additional_pricing ?? []);

                $validPricing = collect($pricing)->filter(function ($item) {
                    $heading = trim($item['item_heading'] ?? '');
                    $price   = floatval($item['price'] ?? 0);
                    return !empty($heading) && $price > 0;
                });
            @endphp

            @if ($validPricing->isNotEmpty())
                <section class="packages bellus-facial bellus-facial2">
                    <div class="container">
                        <h2 class="heading text-center mb-5" data-aos="fade-up">
                            {{ $servicePrice->section_title ?? 'Pricing' }}
                        </h2>
                        <div class="card_grid">
                            @foreach ($validPricing as $key => $priceItem)
                                @php
                                    $item_heading = $priceItem['item_heading'] ?? '';
                                    $price_value = $priceItem['price'] ?? 0;
                                    $addon = $additional_pricing[$key] ?? null;
                                @endphp

                                @if (!empty($item_heading) && $price_value > 0)
                                        <div class="packages-card packaeCard1">
                                            <div class="packages-pricing">
                                                <h3>{{ $item_heading }}</h3>

                                                <h5 class="price">
                                                    {!! $price_value ? '<span>&dollar;</span>' . number_format($price_value, 2) : '' !!}
                                                </h5>

                                                @if ($addon && !empty($addon['heading']) && is_array($addon['heading']))
                                                    @foreach ($addon['heading'] as $i => $head)
                                                        <h4>{{ $head ?? '' }}</h4>
                                                        <h5 class="price">
                                                            {!! isset($addon['price'][$i]) && $addon['price'][$i] !== ''
                                                                ? '<span>&dollar;</span>' . number_format($addon['price'][$i], 2)
                                                                : '' !!}
                                                        </h5>
                                                    @endforeach
                                                @endif
                                            </div>

                                            <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09"
                                            class="themeBtn themeBtn--border border--secondary" target="_blank">
                                                Book Now
                                            </a>
                                        </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif
        @endif



        @php
            session(['service_id' => $service->id]);
            $sessionServiceId = session('service_id');
        @endphp

        @if ($service->id != 13923 && $service->id != 13924)
            @if (!count($service->treatments) && !count($service->addons) && !optional($service->pricing)->count())
                <section class="ready-schedule">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="ready-wrap">
                                    <h3 class="subHeading">SCHEDULE</h3>
                                    <h2 class="heading">READY TO SCHEDULE YOUR BEAUTY<br> TREATMENT?</h2>
                                    <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09"
                                       class="themeBtn" target="_blank">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
        @endif


        @if (!empty($service->addons) && $service->addons->count() > 0)
            <section class="peckages bellus-facial bellus-facial2">
                <div class="container">
                    <h2 class="heading text-center mb-5" data-aos="fade-up">Optional Add-ons</h2>

                    <div class="swiper packageSlider">
                        <div class="swiper-wrapper">
                            @foreach ($service->addons as $addon)
                                <div class="swiper-slide">
                                    <div class="packages-card packaeCard1">
                                        <div class="packages-pricing">
                                            <h3>{{ $addon->name }}</h3>
                                            <h5 class="price"><span>&dollar;</span>{{ number_format($addon->price, 2) }}
                                            </h5>
                                        </div>
                                        <p class="para">{{ $addon->description }}</p>
                                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09"
                                           class="themeBtn themeBtn--border border--secondary book-now addon-btn"
                                           target="_blank"
                                           data-treatment-id="{{ $treatment->id ?? '' }}">
                                            Book Now
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        {{-- <div class="swiper-pagination"></div> --}}
                    </div>
                </div>
            </section>
        @endif


        @php
            $validBenefits = $service->benefits->filter(function ($benefit) {
                return !empty($benefit->benefit);
            });

            $validFaqs = $faqs->filter(function ($faq) {
                return !empty($faq->question) || !empty($faq->answer);
            });
        @endphp

        @if ($validBenefits->isNotEmpty())

            <section class="peckages bellus-facial bellus-facial3">
                <div class="container">
                    <h2 class="heading text-center mb-5" data-aos="fade-up">Benefits of {{ $service->name }}</h2>
                    <div class="row" data-aos="fade-up">
                        <div class="col-md-6">
                            <div class="packages-card">
                                <ul>
                                    @foreach($validBenefits->take(5) as $benefit)
                                        <li>{{ $benefit->benefit }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="packages-card">
                                <ul>
                                    @foreach($validBenefits->skip(5) as $benefit)
                                        <li>{{ $benefit->benefit }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if ($validFaqs->isNotEmpty())
            <section class="faqSec faqInner">
                <div class="container">
                    {{-- <h3 class="subHeading">Faq</h3> --}}
                    <h2 class="heading mb-5" data-aos="fade-up">FAQs</h2>
                    <div class="row">
                        <div class="col-md-12" data-aos="fade-right">
                            <div id="accordion">
                                @foreach($validFaqs as $key => $faq)
                                    <div class="card">
                                        <div id="heading{{ $key }}">
                                            <h5 class="mb-0">
                                                <button class="btn btn-link" data-toggle="collapse"
                                                        data-target="#collapse{{ $key }}"
                                                        aria-expanded="{{ $key == 0 ? 'true' : 'false' }}"
                                                        aria-controls="collapse{{ $key }}">
                                                    <span></span>{{ $faq->question }}
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </h5>
                                        </div>
                                        <div id="collapse{{ $key }}" class="collapse {{ $key == 0 ? 'show' : '' }}"
                                             aria-labelledby="heading{{ $key }}" data-parent="#accordion">
                                            <div class="card-body">
                                                <p>{{ $faq->answer }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @endsection

        @push('script')
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
            {{-- <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const sessionTreatmentId = @json(session('treatment_id'));
                    const addonsButtons = document.querySelectorAll('.addon-btn');

                    addonsButtons.forEach(function (button) {
                        button.addEventListener('click', function (e) {
                            if (!sessionTreatmentId) {
                                e.preventDefault();
                                alert('Please select treatment first!');
                            }
                        });
                    });
                });
            </script> --}}
    @endpush
