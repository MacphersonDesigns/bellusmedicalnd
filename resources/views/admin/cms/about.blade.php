@extends('admin.layouts.admin')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary" data-aos="fade-up" data-aos-duration="1000">
                <div class="card-header text-white pb-0">
                    <h1 style="font-size: 24px">
                        {{ $pageData->pageName ?? 'About Page' }}
                    </h1>
                </div>

                <div class="card-body">
                    <form method="post" action="{{ route('about-pages.update', $cmsPage->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <h3>Meta Title And Description</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="banner_heading" class="form-label">Meta Title*</label>
                                    <input type="text" class="form-control" id="banner_heading" name="meta_title"
                                        placeholder="Meta Title" value="{{ $cmsPage->meta_title ?? '' }}"
                                        >
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="banner_paragraph" class="form-label">Meta Description</label>
                                    <input type="text" class="form-control" id="banner_paragraph" name="meta_description"
                                        placeholder="Banner Paragraph"
                                        value="{{ $cmsPage->meta_description ?? '' }}" >
                                </div>
                            </div>

                        </div>
                        <h3>Banner</h3>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="banner_video" class="form-label">Banner Video</label>
                                    <input type="file" class="form-control" id="banner_video"
                                        name="banner_video">

                                    <label>Preview:</label><br>
                                    <div style="margin-top: 10px;">
                                        <video width="100%" height="150" controls>
                                            <source src="{{ $cmsPage->getFirstMediaUrl('banner_video') }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h3>Meet Our Team Section</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="meet_our_team_heading" class="form-label">Heading 1</label>
                                    <input type="text" class="form-control" id="meet_our_team_heading"
                                        name="meet_our_team_heading"
                                        value="{{ $decodedContent['meet_our_team_heading'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="meet_our_team_heading_1" class="form-label">Heading 2</label>
                                    <input type="text" class="form-control" id="meet_our_team_heading_1"
                                        name="meet_our_team_heading_1"
                                        value="{{ $decodedContent['meet_our_team_heading_1'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <h3>Minot’s Premier Section</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="minot_premier_heading" class="form-label">Heading</label>
                                    <input type="text" class="form-control" id="minot_premier_heading"
                                        name="minot_premier_heading"
                                        value="{{ $decodedContent['minot_premier_heading'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="minot_premier_heading_1" class="form-label">Heading 1</label>
                                    <input type="text" class="form-control" id="minot_premier_heading_1"
                                        name="minot_premier_heading_1"
                                        value="{{ $decodedContent['minot_premier_heading_1'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="minot_premier_button_text" class="form-label">Button Text</label>
                                    <input type="text" class="form-control" id="minot_premier_button_text"
                                        name="minot_premier_button_text"
                                        value="{{ $decodedContent['minot_premier_button_text'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="minot_premier_button_link" class="form-label">Button Link</label>
                                    <input type="text" class="form-control" id="minot_premier_button_link"
                                        name="minot_premier_button_link"
                                        value="{{ $decodedContent['minot_premier_button_link'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="minot_premier_paragraph" class="form-label">Paragraph</label>
                                    <input type="text" class="form-control" id="minot_premier_paragraph"
                                        name="minot_premier_paragraph" value="{{ $decodedContent['minot_premier_paragraph'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                         <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="minot_premier_image_1" class="form-label">Image 1</label>
                                    <input type="file" class="form-control" id="minot_premier_image_1"
                                        name="minot_premier_image_1" value="Image">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="minot_premier_image_2" class="form-label">Image 2</label>
                                    <input type="file" class="form-control" id="minot_premier_image_2"
                                        name="minot_premier_image_2" value="Image">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label>Preview:</label><br>
                                <img src="{{ $cmsPage->getFirstMediaUrl('minot_premier_image_1') }}"
                                    alt="First Work Image" class="img-fluid" style="max-height: 150px;">
                            </div>
                            <div class="col-md-6">
                                <label>Preview:</label><br>
                                <img src="{{ $cmsPage->getFirstMediaUrl('minot_premier_image_2') }}"
                                    alt="First Work Image" class="img-fluid" style="max-height: 150px;">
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
