@php
    $specialPackages = isset($productService->special_packages) ? $productService->special_packages : [];
@endphp

<div class="form-group">
    <div id="special-packages-wrapper">
        @foreach($specialPackages as $index => $specialPackage)
            <div class="row mb-2 special-package-item">
                <div class="form-group mb-3 col-md-12">
                    <label>Package Name</label>
                    <input type="hidden" name="special_package[{{ $index }}][id]"
                           value="{{ $specialPackage->id }}">
                    <input type="text" class="form-control"
                           name="special_package[{{ $index }}][package_name]"
                           value="{{ $specialPackage->package_name }}">
                </div>

                <div class="form-group mb-3 col-md-12">
                    <label>Description</label>
                    <textarea class="form-control description1" id="description1" rows="3"
                              name="special_package[{{ $index }}][description]">{{ $specialPackage->description }}</textarea>
                </div>

                <div class="form-group mb-3 col-md-2">
                    <label>&nbsp;</label>
                    <button type="button" class="btn btn-danger w-100 remove-package">Remove</button>
                </div>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn btn-success" id="add-package">+ Add Package</button>

</div>
