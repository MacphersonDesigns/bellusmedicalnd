@extends('admin.layouts.admin')
@section('content')
<form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
    @csrf
    <div class="modal-body">
        <div class="row">
            <!-- Blog Title -->
            <div class="col-md-6 mb-3">
                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>

            <!-- Slug -->
            <div class="col-md-6 mb-3">
                <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                <input type="text" name="slug" id="slug" class="form-control" required>
            </div>

            <!-- Meta Title -->
            <div class="col-md-6 mb-3">
                <label for="meta_title" class="form-label">Meta Title <span class="text-danger">*</span></label>
                <input type="text" name="meta_title" id="meta_title" class="form-control" required>
            </div>

            <!-- Meta Description -->
            <div class="col-md-6 mb-3">
                <label for="meta_description" class="form-label">Meta Description <span class="text-danger">*</span></label>
                <input type="text" name="meta_description" id="meta_description" class="form-control" required>
            </div>

            <!-- Blog Image -->
            <div class="col-md-6 mb-3">
                <label for="blog_image" class="form-label">Blog Image</label>
                <input type="file" class="form-control" name="blog_image" id="blog_image">
                <img id="preview" class="mt-3" style="width:25%; display:none;"/>
            </div>

            <!-- Description -->
            <div class="col-md-12 mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" rows="3" class="form-control"></textarea>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        {{-- <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button> --}}
        <button type="submit" class="btn btn-primary">Create</button>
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
