@extends('admin.layouts.admin')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary" data-aos="fade-up" data-aos-duration="1000">
                <div class="card-header text-white pb-0">
                    <h1 style="font-size: 24px">
                        {{ $pageData->pageName ?? 'Contact Page' }}
                    </h1>
                </div>

                <div class="card-body">
                    <form method="post" action="{{ route('contact-pages.update', $cmsPage->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <h3>Banner</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="banner_heading" class="form-label">Heading*</label>
                                    <input type="text" class="form-control" id="banner_heading" name="banner_heading"
                                        placeholder="Banner Heading" value="{{ $decodedContent['banner_heading'] ?? '' }}"
                                        >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="banner_image" class="form-label">Banner image</label>
                                    <input type="file" class="form-control" id="banner_image"
                                        name="banner_image">

                                    <label>Preview:</label><br>
                                    <div style="margin-top: 10px;">
                                        <img src="{{ $cmsPage->getFirstMediaUrl('banner_image') }}" width="100%" height="150">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <button type="submit" class="btn btn-primary">Update Page</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
