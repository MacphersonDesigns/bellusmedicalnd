@extends('front.layout.app')

@section('title', $blog->meta_title)
@section('meta')
<meta name="title" content="{{ $blog->meta_title }}">
<meta name="description"
    content="{{ $blog->meta_description }}">
@endsection
@section('content')
    <style>
        .row.blog-row span {
            color: white !important;
        }
        .row.blog-row b {
            color: white !important;
        }
    </style>
<main>
    @php
    $bellus_medical_url = config('app.bellus_medical_url');
    $app_url = config('app.url');
    $blogImage = $blog->blogImage('blog_image');
    if($blogImage) {
    $relativeUrl = str_replace($app_url, '', $blogImage);
    }
    @endphp
    <!-- Inner Banner Html Start -->
    {{-- <div class="inner-ban">
        <img src="{{ asset('front/images/Inner-Bann.webp') }}" class="img-fluid" alt="cover service image">
        <div class="overlay">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2>
                            {{ $blog->title }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
            <div class="inner_banner">
            <h2 class="inner_head">{{ $blog->title }}</h2>
        </div>

    <div class="container">
        <div class="row blog-row">
            <div class="col-12 ">
                <img src="{{ $blogImage ? $bellus_medical_url . $relativeUrl : asset('front/images/bellus-facial3.webp') }}" alt="" width="100%">
                {{-- <h2 class="text-white">{{$blog->title}}</h2> --}}
                <p class="boost">{!! $blog->description !!}</p>
            </div>
        </div>
    </div>

</main>
@endsection
