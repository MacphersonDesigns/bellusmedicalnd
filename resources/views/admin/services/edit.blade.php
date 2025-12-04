@extends('admin.layouts.admin')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary" data-aos="fade-up" data-aos-duration="1000">
                <div class="card-header text-white pb-0">
                    <h1 style="font-size: 24px">
                        Edit Service
                    </h1>
                </div>

                <div class="card-body">
                    <form method="post" action="{{ route('services.update', $service->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title" class="form-label">Title*</label>
                                    <input type="text" class="form-control" id="title" name="title"
                                           value="{{ old('title', $service->title) }}" required>
                                    @error('title')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" class="form-control" id="image" name="image">
                                    @error('image')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror

                                    <label>Current Image:</label><br>
                                    <div style="margin-top: 10px;">
                                        @if($service->getFirstMediaUrl('service_image'))
                                            <img src="{{ $service->getFirstMediaUrl('service_image') }}" width="150" height="150" style="object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                                                No Image
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="children">Select Child Services</label>
                                    <select name="children[]" id="children" class="form-control select2" multiple>
                                        @foreach(\App\Models\Service::all() as $child)
                                            <option value="{{ $child->id }}"
                                                @if(in_array($service->id, $child->wellness_service_ids ?? [])) selected @endif>
                                                {{ $child->name }}
                                            </option>

                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('services.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#children').select2({
            placeholder: "Select child services",
            allowClear: true
        });
    });
</script>
@endpush
