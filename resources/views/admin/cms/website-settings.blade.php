@extends('admin.layouts.admin')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary" data-aos="fade-up" data-aos-duration="1000">
                <div class="card-header text-white pb-0">
                    <h1 style="font-size: 24px">
                        {{ $pageData->pageName ?? 'Website Settings' }}
                    </h1>
                </div>

                <div class="card-body">
                    <form method="post" action="{{ route('website-settings.update', $cmsPage->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <h3>Logo</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-goup">
                                    <label for="logo" class="form-label">Website Logo</label>
                                    <input type="file" class="form-control" id="logo" name="logo">
                                    <small class="form-text text-muted">Recommended size: 200x60 pixels</small>

                                    <label class="mt-3">Current Logo:</label><br>
                                    <div style="margin-top: 10px;">
                                        @if($cmsPage->getFirstMediaUrl('logo'))
                                            <img src="{{ $cmsPage->getFirstMediaUrl('logo') }}" alt="Website Logo" style="max-height: 60px;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" style="width: 200px; height: 60px;">
                                                No Logo Uploaded
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h3 class="mt-4">Contact Information</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="3">{{ $decodedContent['address'] ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone_number" class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" id="phone_number" name="phone_number"
                                        value="{{ $decodedContent['phone_number'] ?? '' }}">
                                </div>
                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ $decodedContent['email'] ?? '' }}">
                                </div>
                            </div>
                        </div>

                        <h3 class="mt-4">Social Media Links</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facebook_url" class="form-label">Facebook URL</label>
                                    <input type="url" class="form-control" id="facebook_url" name="facebook_url"
                                        value="{{ $decodedContent['facebook_url'] ?? '' }}"
                                        placeholder="https://facebook.com/yourpage">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="instagram_url" class="form-label">Instagram URL</label>
                                    <input type="url" class="form-control" id="instagram_url" name="instagram_url"
                                        value="{{ $decodedContent['instagram_url'] ?? '' }}"
                                        placeholder="https://instagram.com/yourpage">
                                </div>
                            </div>
                        </div>

                        <h3 class="mt-4">Footer Settings</h3>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="copyright_text" class="form-label">Copyright Text</label>
                                    <input type="text" class="form-control" id="copyright_text" name="copyright_text"
                                        value="{{ $decodedContent['copyright_text'] ?? '' }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">Update Settings</button>
                            <a href="{{ route('cms.website-settings.edit') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
