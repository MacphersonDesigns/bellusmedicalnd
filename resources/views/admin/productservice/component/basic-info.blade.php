<div class="row">
    <div class="col-md-6">
        <div class="form-group mb-3">
            <label class="form-label fw-bold">Service Name*</label>
            <input type="text" class="form-control form-control-lg" name="service_name"
                   value="{{ isset($productService->name) ? $productService->name : '' }}"
                   placeholder="Enter service name" required>
        </div>

    </div>

    {{-- <div class="col-md-6">
        <div class="form-group mb-3">
            <label class="form-label fw-bold">Treatment Name</label>
            <input type="text" class="form-control form-control-lg" name="treatment_name"
                   value="{{ old('treatment_name', $productService->treatment_name ?? '') }}"
                   placeholder="Enter treatment name">
        </div>
    </div> --}}
</div>

<div class="form-group mb-3">
    <label class="form-label fw-bold">Description</label>
    <textarea class="form-control description" id="description" name="description" rows="6">{{ old('description', isset($productService->description) ? $productService->description : '' ) }}</textarea>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group mb-3">
            <label class="form-label fw-bold">Service Image</label>
            <input type="file" class="form-control" name="service_image"
                   id="service_image_input">
            @if (count($productService->toArray()) && $productService->getFirstMediaUrl('service_image'))
                <img id="service_image_preview"
                     src="{{ $productService->getFirstMediaUrl('service_image') }}"
                     width="150" class="mt-2 img-thumbnail">
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group mb-3">
            <label class="form-label fw-bold">Cover Service Image</label>
            <input type="file" class="form-control" name="cover_service_image"
                   id="cover_service_image_input">
            @if (count($productService->toArray()) && $productService->getFirstMediaUrl('cover_service_image'))
                <img id="cover_service_image_preview"
                     src="{{ $productService->getFirstMediaUrl('cover_service_image') }}"
                     width="150" class="mt-2 img-thumbnail">
            @endif
        </div>
    </div>
</div>
