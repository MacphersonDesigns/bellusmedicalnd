@extends('front.layout.app')
@section('content')

<div class="inner-ban position-relative">
    <img src="{{ $service->getFirstMediaUrl('cover_service_image') ?: asset('front/images/Inner-Bann.webp') }}"
         class="img-fluid w-100"
         alt="{{ $service->name }} cover">

    <div class="overlay d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center text-white">
                    {{-- <h2 class="mb-0">{{ $service->name }}</h2> --}}
                    <h2 class="section-title text-white">{{ $service->title }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="services-inner py-5">
    <div class="container">
        <div class="text-center mb-5">
            {{-- <h2 class="section-title text-white">{{ $service->title }}</h2>
            <p class="section-subtitle">Explore our {{ $service->title }} services</p> --}}
        </div>

        {{-- <div class="row">
            @forelse ($service->services as $child)
                <div class="col-sm-6 col-lg-4 mb-4">
                    <div class="card service-child-card h-100 shadow-sm">
                        @php $child_image = get_media_url($child, 'service_image'); @endphp
                      <img src="{{ $child->getFirstMediaUrl('service_image') }}"
                        alt="{{ $child->name }}"
                        class="card-img-top"
                        style="height:200px; object-fit:cover;">

                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $child->name }}</h5>
                            @if($child->description)
                                <p class="card-text">{{ Str::limit($child->description, 100) }}</p>
                            @endif
                            <a href="{{ route('service.show', $child->slug) }}" class="btn btn-primary btn-sm">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No services available under {{ $service->title }} yet.</p>
                </div>
            @endforelse
        </div> --}}
          <div class="row">
            @forelse ($service->services() as $child)
                <div class="col-sm-6 col-lg-4 mb-4">
                    <a href="{{ route('service.show', $child->slug) }}" class="car-design-ser">
                         @php
                            $bellus_medical_url = config('app.bellus_medical_url');
                            $app_url = config('app.url');
                            $serviceMedia = $child->getFirstMedia('service_image');
                            $service_image = $serviceMedia ? $serviceMedia->getUrl() : null;
                            if ($service_image) {
                            $relativeUrl1 = str_replace($app_url, '', $service_image);
                            }
                        @endphp
                      <img src="{{ $child->getFirstMediaUrl('service_image') ?? '' }}"
                        alt="{{ $child->name }}"
                        class="card-img-top"
                        style="height:200px; object-fit:cover;">

                        <div class="card-body py-3 px-2 text-center">
                            <h5 class="card-title">{{ $child->name }}</h5>


                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No services available under {{ $service->title }} yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>


@endsection
