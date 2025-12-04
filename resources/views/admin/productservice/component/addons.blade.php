<div class="form-group">
    <label class="form-label fw-bold">Optional Add-ons</label>
    <div id="addons-container">
        @php
            $addons = old(
                'addons',
                isset($productService->addons)
                    ? json_decode($productService->addons, true)
                    : [],
            );
        @endphp

        @if (!empty($addons) && count($addons) > 0)
            @php
                $addons = old('addons', isset($productService->addons) ? $productService->addons : []);
            @endphp

            @foreach ($addons as $index => $addon)
                <div class="addon-item row g-2 mb-2">
                    <div class="col-md-3">
                        <input type="hidden" name="addons[{{ $index }}][id]" value="{{ $addon->id ?? 0 }}">
                        <input type="text" class="form-control"
                            name="addons[{{ $index }}][name]"
                            placeholder="Heading" value="{{ $addon->name ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control"
                            name="addons[{{ $index }}][price]" placeholder="Price"
                            value="{{ $addon->price ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control"
                            name="addons[{{ $index }}][description]"
                            placeholder="Description"
                            value="{{ $addon->description ?? '' }}">
                    </div>
                    <div class="col-md-1">
                        <button class="btn btn-outline-danger remove-addon mt-1" type="button">Remove</button>
                    </div>
                </div>
            @endforeach
        @else
            <div class="addon-item row g-2 mb-2">
                <div class="col-md-3">
                    <input type="hidden" name="addons[0][id]" value="0">
                    <input type="text" class="form-control"
                        name="addons[0][name]" placeholder="Heading">
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control"
                        name="addons[0][price]" placeholder="Price">
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control"
                        name="addons[0][description]" placeholder="Description">
                </div>
            </div>
        @endif
    </div>
    <button type="button" id="add-addon" class="btn btn-sm btn-success px-2 mt-2">
        <i class="fas fa-plus me-1"></i> Add Add-on
    </button>
</div>
