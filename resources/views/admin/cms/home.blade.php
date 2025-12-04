@extends('admin.layouts.admin')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary" data-aos="fade-up" data-aos-duration="1000">
                <div class="card-header text-white pb-0">
                    <h1 style="font-size: 24px">
                        {{ $pageData->pageName ?? 'Home Page' }}
                    </h1>
                </div>

                <div class="card-body">
                    <form method="post" action="{{ route('home-pages.update', $cmsPage->id) }}" enctype="multipart/form-data">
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="banner_heading" class="form-label">Heading*</label>
                                    <input type="text" class="form-control" id="banner_heading" name="banner_heading"
                                        placeholder="Banner Heading" value="{{ $decodedContent['banner_heading'] ?? '' }}"
                                        >
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="banner_paragraph" class="form-label">Paragraph*</label>
                                    <input type="text" class="form-control" id="banner_paragraph" name="banner_paragraph"
                                        placeholder="Banner Paragraph"
                                        value="{{ $decodedContent['banner_paragraph'] ?? '' }}" >
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="banner_button_text_1" class="form-label">Button Text 1</label>
                                    <input type="text" class="form-control" id="banner_button_text_1"
                                        name="banner_button_text_1" placeholder="Button Text"
                                        value="{{ $decodedContent['banner_button_text_1'] ?? '' }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="banner_button_link_1" class="form-label">Button Link</label>
                                    <input type="text" class="form-control" id="banner_button_link_1"
                                        name="banner_button_link_1" placeholder="Button Link"
                                        value="{{ $decodedContent['banner_button_link_1'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="banner_button_text_2" class="form-label">Button Text 2</label>
                                    <input type="text" class="form-control" id="banner_button_text_2"
                                        name="banner_button_text_2" placeholder="Button Text"
                                        value="{{ $decodedContent['banner_button_text_2'] ?? '' }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="banner_button_link_2" class="form-label">Button Link 2</label>
                                    <input type="text" class="form-control" id="banner_button_link_2"
                                        name="banner_button_link_2" placeholder="Button Link"
                                        value="{{ $decodedContent['banner_button_link_2'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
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

                        <h3>Rejuvenation Treatments Section</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rejuvenation_treatments_heading" class="form-label">First Heading Text*</label>
                                    <input type="text" class="form-control" id="rejuvenation_treatments_heading"
                                        name="rejuvenation_treatments_heading" placeholder="Banner Heading"
                                        value="{{ $decodedContent['rejuvenation_treatments_heading'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rejuvenation_treatments_heading_second" class="form-label">Second Heading Text*</label>
                                    <input type="text" class="form-control" id="rejuvenation_treatments_heading_second"
                                        name="rejuvenation_treatments_heading_second" placeholder="Banner Heading"
                                        value="{{ $decodedContent['rejuvenation_treatments_heading_second'] ?? '' }}" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="rejuvenation_treatments_paragraph" class="form-label">Paragraph</label>
                                    <input type="text" class="form-control" id="rejuvenation_treatments_paragraph"
                                        name="rejuvenation_treatments_paragraph" placeholder="Paragraph"
                                        value="{{ $decodedContent['rejuvenation_treatments_paragraph'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="rejuvenation_treatments_button_text" class="form-label">Button Text</label>
                                    <input type="text" class="form-control" id="rejuvenation_treatments_button_text"
                                        name="rejuvenation_treatments_button_text" placeholder="Button Text"
                                        value="{{ $decodedContent['rejuvenation_treatments_button_text'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="rejuvenation_treatments_button_link" class="form-label">Button Link</label>
                                    <input type="text" class="form-control" id="rejuvenation_treatments_button_link"
                                        name="rejuvenation_treatments_button_link" placeholder="Button Link"
                                        value="{{ $decodedContent['rejuvenation_treatments_button_link'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="rejuvenation_treatments_image" class="form-label">Image</label>
                                    <input type="file" class="form-control" id="rejuvenation_treatments_image"
                                        name="rejuvenation_treatments_image">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div style="margin-top: 10px;">
                                        <label>Preview:</label><br>
                                       <img src="{{ $cmsPage->getFirstMediaUrl('rejuvenation_treatments_image') }}"
                                        alt="Preview Image"
                                        width="100%" height="150"
                                        style="object-fit: cover; border-radius: 5px;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h3>Discover the Bellus Section</h3>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="discover_the_bellus_heading" class="form-label">Heading</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_heading"
                                        name="discover_the_bellus_heading" placeholder="Heading"
                                        value="{{ $decodedContent['discover_the_bellus_heading'] ?? '' }}" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="discover_the_bellus_paragraph" class="form-label">Paragraph</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_paragraph"
                                        name="discover_the_bellus_paragraph"
                                        value="{{ $decodedContent['discover_the_bellus_paragraph'] ?? '' }}" >
                                </div>
                            </div>
                        </div>
                        <h3>Discover the Bellus Points</h3>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discover_the_bellus_point_1" class="form-label">Point 1</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_point_1"
                                        name="discover_the_bellus_point_1"
                                        value="{{ $decodedContent['discover_the_bellus_point_1'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discover_the_bellus_point_2" class="form-label">Point 2</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_point_2"
                                        name="discover_the_bellus_point_2"
                                        value="{{ $decodedContent['discover_the_bellus_point_2'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discover_the_bellus_point_3" class="form-label">Point 3</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_point_3"
                                        name="discover_the_bellus_point_3"
                                        value="{{ $decodedContent['discover_the_bellus_point_3'] ?? '' }}" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discover_the_bellus_point_4" class="form-label">Point 4</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_point_4"
                                        name="discover_the_bellus_point_4"
                                        value="{{ $decodedContent['discover_the_bellus_point_4'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discover_the_bellus_point_5" class="form-label">Point 5</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_point_5"
                                        name="discover_the_bellus_point_5"
                                        value="{{ $decodedContent['discover_the_bellus_point_5'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discover_the_bellus_point_6" class="form-label">Point 6</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_point_6"
                                        name="discover_the_bellus_point_6"
                                        value="{{ $decodedContent['discover_the_bellus_point_6'] ?? '' }}" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="discover_the_bellus_paragraph_1" class="form-label">Paragraph</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_paragraph_1"
                                        name="discover_the_bellus_paragraph_1"
                                        value="{{ $decodedContent['discover_the_bellus_paragraph_1'] ?? '' }}" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="discover_the_bellus_button_text" class="form-label">Button Text</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_button_text"
                                        name="discover_the_bellus_button_text"
                                        value="{{ $decodedContent['discover_the_bellus_button_text'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="discover_the_bellus_button_link" class="form-label">Button Link</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_button_link"
                                        name="discover_the_bellus_button_link"
                                        value="{{ $decodedContent['discover_the_bellus_button_link'] ?? '' }}" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="discover_the_bellus_button_heading" class="form-label">Button Heading</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_button_heading"
                                        name="discover_the_bellus_button_heading"
                                        value="{{ $decodedContent['discover_the_bellus_button_heading'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="discover_the_bellus_button_text_1" class="form-label">Button Text 1</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_button_text_1"
                                        name="discover_the_bellus_button_text_1"
                                        value="{{ $decodedContent['discover_the_bellus_button_text_1'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="discover_the_bellus_button_link_1" class="form-label">Button Link</label>
                                    <input type="text" class="form-control" id="discover_the_bellus_button_link_1"
                                        name="discover_the_bellus_button_link_1"
                                        value="{{ $decodedContent['discover_the_bellus_button_link_1'] ?? '' }}" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discover_the_bellus_image" class="form-label">Image</label>
                                    <input type="file" class="form-control" id="discover_the_bellus_image"
                                        name="discover_the_bellus_image">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Preview:</label><br>
                                <img src="{{ $cmsPage->getFirstMediaUrl('discover_the_bellus_image') }}"
                                    alt="Image Preview" class="img-fluid" style="max-height: 150px;">
                            </div>
                        </div>
                        <h3>Our Services Section</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="our_services_heading" class="form-label">Heading</label>
                                    <input type="text" class="form-control" id="our_services_heading"
                                        name="our_services_heading"
                                        value="{{ $decodedContent['our_services_heading'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="our_services_heading_2" class="form-label">Heading 2</label>
                                    <input type="text" class="form-control" id="our_services_heading_2"
                                        name="our_services_heading_2"
                                        value="{{ $decodedContent['our_services_heading_2'] ?? '' }}" >
                                </div>
                            </div>
                        </div>
                        <h3>Popular procedures Section</h3>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="popular_procedures_paragraph" class="form-label">Paragraph</label>
                                    <input type="text" class="form-control" id="popular_procedures_paragraph"
                                        name="popular_procedures_paragraph" value="{{ $decodedContent['popular_procedures_paragraph'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="popular_procedures_image" class="form-label">Image</label>
                                    <input type="file" class="form-control" id="popular_procedures_image"
                                        name="popular_procedures_image" value="Image">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="popular_procedures_heading" class="form-label">Heading</label>
                                    <input type="text" class="form-control" id="popular_procedures_heading"
                                        name="popular_procedures_heading"
                                        value="{{ $decodedContent['popular_procedures_heading'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="popular_procedures_heading_2" class="form-label">Heading 2</label>
                                    <input type="text" class="form-control" id="popular_procedures_heading_2"
                                        name="popular_procedures_heading_2"
                                        value="{{ $decodedContent['popular_procedures_heading_2'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Preview:</label><br>
                                <img src="{{ $cmsPage->getFirstMediaUrl('popular_procedures_image') }}"
                                    alt="First Work Image" class="img-fluid" style="max-height: 150px;">
                            </div>
                        </div>
                        <h3>Elevate Your Beauty Section</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="elevate_your_eauty_heading" class="form-label">Heading</label>
                                    <input type="text" class="form-control" id="elevate_your_eauty_heading"
                                        name="elevate_your_eauty_heading"
                                        value="{{ $decodedContent['elevate_your_eauty_heading'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="elevate_your_eauty_heading_2" class="form-label">Heading 2</label>
                                    <input type="text" class="form-control" id="elevate_your_eauty_heading_2"
                                        name="elevate_your_eauty_heading_2"
                                        value="{{ $decodedContent['elevate_your_eauty_heading_2'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="elevate_your_eauty_paragraph" class="form-label">Paragraph</label>
                                    <input type="text" class="form-control" id="elevate_your_eauty_paragraph"
                                        name="elevate_your_eauty_paragraph" value="{{ $decodedContent['elevate_your_eauty_paragraph'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                         <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="elevate_your_eauty_image_1" class="form-label">Image</label>
                                    <input type="file" class="form-control" id="elevate_your_eauty_image_1"
                                        name="elevate_your_eauty_image_1" value="Image">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="elevate_your_eauty_image_2" class="form-label">Image</label>
                                    <input type="file" class="form-control" id="elevate_your_eauty_image_2"
                                        name="elevate_your_eauty_image_2" value="Image">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label>Preview:</label><br>
                                <img src="{{ $cmsPage->getFirstMediaUrl('elevate_your_eauty_image_1') }}"
                                    alt="First Work Image" class="img-fluid" style="max-height: 150px;">
                            </div>
                            <div class="col-md-6">
                                <label>Preview:</label><br>
                                <img src="{{ $cmsPage->getFirstMediaUrl('elevate_your_eauty_image_2') }}"
                                    alt="First Work Image" class="img-fluid" style="max-height: 150px;">
                            </div>
                        </div>
                         <h3>Elevate Your Beauty Points</h3>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="elevate_your_beauty_point_1" class="form-label">Point 1</label>
                                    <input type="text" class="form-control" id="elevate_your_beauty_point_1"
                                        name="elevate_your_beauty_point_1"
                                        value="{{ $decodedContent['elevate_your_beauty_point_1'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="elevate_your_beauty_point_2" class="form-label">Point 2</label>
                                    <input type="text" class="form-control" id="elevate_your_beauty_point_2"
                                        name="elevate_your_beauty_point_2"
                                        value="{{ $decodedContent['elevate_your_beauty_point_2'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="elevate_your_beauty_point_3" class="form-label">Point 3</label>
                                    <input type="text" class="form-control" id="elevate_your_beauty_point_3"
                                        name="elevate_your_beauty_point_3"
                                        value="{{ $decodedContent['elevate_your_beauty_point_3'] ?? '' }}" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="elevate_your_beauty_point_4" class="form-label">Point 4</label>
                                    <input type="text" class="form-control" id="elevate_your_beauty_point_4"
                                        name="elevate_your_beauty_point_4"
                                        value="{{ $decodedContent['elevate_your_beauty_point_4'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="elevate_your_beauty_point_5" class="form-label">Point 5</label>
                                    <input type="text" class="form-control" id="elevate_your_beauty_point_5"
                                        name="elevate_your_beauty_point_5"
                                        value="{{ $decodedContent['elevate_your_beauty_point_5'] ?? '' }}" >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="elevate_your_beauty_point_6" class="form-label">Point 6</label>
                                    <input type="text" class="form-control" id="elevate_your_beauty_point_6"
                                        name="elevate_your_beauty_point_6"
                                        value="{{ $decodedContent['elevate_your_beauty_point_6'] ?? '' }}" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="elevate_your_eauty_paragraph_1" class="form-label">Paragraph 1</label>
                                    <input type="text" class="form-control" id="elevate_your_eauty_paragraph_1"
                                        name="elevate_your_eauty_paragraph_1" value="{{ $decodedContent['elevate_your_eauty_paragraph_1'] ?? '' }}">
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
                        <h3>Discover Your Perfect Section</h3>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discover_your_perfect_heading" class="form-label">Heading 1</label>
                                    <input type="text" class="form-control" id="discover_your_perfect_heading"
                                        name="discover_your_perfect_heading"
                                        value="{{ $decodedContent['discover_your_perfect_heading'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discover_your_perfect_button_text" class="form-label">Button Text</label>
                                    <input type="text" class="form-control" id="discover_your_perfect_button_text"
                                        name="discover_your_perfect_button_text"
                                        value="{{ $decodedContent['discover_your_perfect_button_text'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discover_your_perfect_button_link" class="form-label">Button Link</label>
                                    <input type="text" class="form-control" id="discover_your_perfect_button_link"
                                        name="discover_your_perfect_button_link"
                                        value="{{ $decodedContent['discover_your_perfect_button_link'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="discover_your_perfect_paragraph" class="form-label">Paragraph</label>
                                    <input type="text" class="form-control" id="discover_your_perfect_paragraph"
                                        name="discover_your_perfect_paragraph" value="{{ $decodedContent['discover_your_perfect_paragraph'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discover_your_perfect_image" class="form-label">Image</label>
                                    <input type="file" class="form-control" id="discover_your_perfect_image"
                                        name="discover_your_perfect_image" value="Image">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>Preview:</label><br>
                                <img src="{{ $cmsPage->getFirstMediaUrl('discover_your_perfect_image') }}"
                                    alt="First Work Image" class="img-fluid" style="max-height: 150px;">
                            </div>
                        </div>
                        <h3>Latest News Section</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="latest_news_heading" class="form-label">Heading</label>
                                    <input type="text" class="form-control" id="latest_news_heading"
                                        name="latest_news_heading"
                                        value="{{ $decodedContent['latest_news_heading'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="latest_news_button_text" class="form-label">Button Text</label>
                                    <input type="text" class="form-control" id="latest_news_button_text"
                                        name="latest_news_button_text"
                                        value="{{ $decodedContent['latest_news_button_text'] ?? '' }}">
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

