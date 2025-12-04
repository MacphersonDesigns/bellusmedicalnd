@extends('front.layout.app')
@section('content')

    <main>
        <!-- Banner -->
        {{-- <section class="banner bannerSlider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="bannerImg" >
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-9">
                                    <div class="bannerImg__content">
                                        <h1 data-swiper-parallax="-200">Blogs</h1>
                                        <p data-swiper-parallax="-200" class="mt-5 enhance"></p>
                                        <div class="bannerImg__contentBtn pt-5" data-swiper-parallax="-200">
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
                                        <h1 data-swiper-parallax="-200">Blogs</h1>

                                        <p data-swiper-parallax="-200" class="mt-5 enhance"></p>
                                        <div class="bannerImg__contentBtn pt-5" data-swiper-parallax="-200">

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section> --}}
        <div class="inner_banner">
            <h2 class="inner_head">BLOGS</h2>
        </div>
        <section class="contact-page">
            <div class="container">
                <div class="row">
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
                        <div class="col-lg-6">
                            <a href="{{ route('front.blog.detail', ['slug'=>$blog->slug]) }}">
                                <img
                                    src="{{ $blogImage ? $erp_url . $relativeUrl : asset('front/images/bellus-facial3.webp') }}"
                                    class="namebnuj" alt="">
                                <h2>{{ $blog->title }}</h2>
                                <p>{{ $blog->created_at->format('F d, Y') }}</p>
                                {{--<p class="para" id="section123" data-lenis-prevent>
                                    {!! Str::limit($blog->description, 300) !!}
                                </p>--}}
                            </a>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
    </main>

@endsection
