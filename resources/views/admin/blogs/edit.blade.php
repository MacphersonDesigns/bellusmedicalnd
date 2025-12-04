@extends('admin.layouts.admin')
@section('content')
<form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
    @csrf
    @method('PUT')

    <div class="modal-body">
        {{-- start for ai module --}}
        @php
            $settings = \App\Models\Utility::settings();
        @endphp
        @if($settings['ai_chatgpt_enable'] == 'on')
        <div class="text-end">
            <a href="#" data-size="md" class="btn btn-primary btn-icon btn-sm" data-ajax-popup-over="true"
               data-url="{{ route('generate',['productservice']) }}"
               data-bs-placement="top" data-title="{{ __('Generate content with AI') }}">
                <i class="fas fa-robot"></i> <span>{{__('Generate with AI')}}</span>
            </a>
        </div>
        @endif
        {{-- end for ai module --}}

        <div class="row">
            <!-- Title -->
            <div class="col-md-6 mb-3">
                <label for="title" class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" class="form-control"
                       value="{{ old('title', $blog->title) }}" required>
            </div>

            <!-- Slug -->
            <div class="col-md-6 mb-3">
                <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                <input type="text" name="slug" id="slug" class="form-control"
                       value="{{ old('slug', $blog->slug) }}" required>
            </div>

            <!-- Meta Title -->
            <div class="col-md-6 mb-3">
                <label for="meta_title" class="form-label">Meta Title <span class="text-danger">*</span></label>
                <input type="text" name="meta_title" id="meta_title" class="form-control"
                       value="{{ old('meta_title', $blog->meta_title) }}" required>
            </div>

            <!-- Meta Description -->
            <div class="col-md-6 mb-3">
                <label for="meta_description" class="form-label">Meta Description <span class="text-danger">*</span></label>
                <input type="text" name="meta_description" id="meta_description" class="form-control"
                       value="{{ old('meta_description', $blog->meta_description) }}" required>
            </div>

            <!-- Blog Image -->
            <div class="col-md-6 mb-3">
                <label for="blog_image" class="form-label">Blog Image</label>
                <input type="file" class="form-control" name="blog_image" id="blog_image">

                {{-- Image Preview Section --}}
                <div class="mt-3">
                    <p class="fw-bold mb-1">Image Preview:</p>
                    <img id="preview"
                         src="{{ $blog->getFirstMediaUrl('blog_image') }}"
                         class="img-thumbnail rounded shadow"
                         style="max-width: 200px; height: auto; {{ $blog->getFirstMediaUrl('blog_image') ? '' : 'display:none;' }}" />
                </div>
            </div>

            <!-- Description -->
            <div class="col-md-12 mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" rows="5" class="form-control">{{ old('description', $blog->description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        {{-- <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button> --}}
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
</form>

<script>
    document.getElementById('blog_image').onchange = function () {
        var img = document.getElementById('preview');
        img.src = URL.createObjectURL(this.files[0]);
        img.style.display = "block";
    };
</script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#description'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
