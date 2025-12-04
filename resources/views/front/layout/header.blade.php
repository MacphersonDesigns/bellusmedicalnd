<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>@yield('title') </title>
    @yield('meta')
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('front/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/css/custom.min.css') }}?v={{ time() }}" />
    <link rel="stylesheet" href="{{ asset('front/css/responsive.css') }}?v={{ time() }}" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <meta name="google-site-verification" content="xftJwHdCCPzcpdlesDvB2Bf7j4HuPCd2N7KCPPP4kkg" />
</head>
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.css" rel="stylesheet">
<link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
<body>

    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>

    <!-- HEADER -->
    <header class="header">
        <div class="container">
            <div class="header-top">
                <ul class="header-top__links">
                    <li><a href="tel:7015095614"><i class="fa-solid fa-phone"></i> <span>{{ $websiteSettings['phone_number'] ?? '' }}</span></a></li>
                    <li><a href="https://www.google.com/maps/search/?api=1&query=3108+South+Broadway,+Suite+H,+Minot,+ND+58701" target="_blank"><i class="fa-solid fa-location-dot"></i> <span>{{ $websiteSettings['address'] ?? '' }}</span></a></li>
                </ul>
                <a href="{{ route('front.index') }}" class="header-top__logo">
                    <img src="{{ $websiteSettings['logo_url'] ?? '' }}" alt="image" class="img-fluid">

                    <!--<img src="{{ asset('front/images/L-GK Bellus Rev TM ff 01-011.webp') }}" alt="image" class="img-fluid">-->

                </a>
                <div class="header-top__btn">
                    {{-- <a href="#searchBtn"><i class="far fa-search"></i></a>
                    <a href=""><i class="fa-regular fa-bag-shopping"></i></a> --}}
                    <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border" target="_blank">book now</a>
                </div>
                <div class="header-top__btn">
                    {{-- <a href="#searchBtn"><i class="far fa-search"></i></a>
                    <a href=""><i class="fa-regular fa-bag-shopping"></i></a> --}}
                    <a href="https://www.optimantra.com/optimus/om/patient/login?accessPoint=QWpST25tM3lDREc2WWtSSmwwNzJ5Zz09" class="themeBtn themeBtn--border" target="_blank">PATIENT PORTAL</a>
                </div>
            </div>
            @include('front.components.navigation')
        </div>
    </header>
