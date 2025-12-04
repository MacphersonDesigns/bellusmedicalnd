<div class="form-group">
    <label class="form-label fw-bold">Treatments</label>
    <div id="treatments-container">
        @if(isset($productService->treatments) && count($productService->treatments) > 0)
            @foreach($productService->treatments as $index => $treatment)
                <div class="treatment-item row g-2 mb-2">
                    <input type="hidden" name="treatments[id][{{ $index }}]" value="{{ $treatment->id }}">

                    <div class="col-md-3">
                        <input type="text" class="form-control"
                               name="treatments[base_title][{{ $index }}]"
                               placeholder="Base Title"
                               value="{{ $treatment->base_title }}">
                    </div>

                    <div class="col-md-2">
                        <input type="number" class="form-control"
                               name="treatments[base_price][{{ $index }}]"
                               placeholder="Base Price"
                               value="{{ $treatment->base_price }}">
                    </div>
                     <div class="col-md-2">
                        <input type="number" class="form-control"
                            name="treatments[comparison_price][{{ $index }}]"
                            placeholder="Comparison Price"
                            value="{{ $treatment->comparison_price }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control"
                               name="treatments[additional_title][{{ $index }}]"
                               placeholder="Additional Title"
                               value="{{ $treatment->additional_title }}">
                    </div>

                    <div class="col-md-2">
                        <input type="number" class="form-control"
                               name="treatments[additional_price][{{ $index }}]"
                               placeholder="Additional Price"
                               value="{{ $treatment->additional_price }}">
                    </div>
                    <div class="col-md-10 mt-2">
                        <input type="text" class="form-control"
                               name="treatments[description][{{ $index }}]"
                               placeholder="Description"
                               value="{{ $treatment->description }}">
                    </div>

                    <div class="col-md-2 mt-2">
                        <button class="btn btn-outline-danger remove-treatment" type="button">Remove</button>
                    </div>
                </div>
            @endforeach
        @else
            {{-- Default Empty Row --}}
            <div class="treatment-item row g-2 mb-2">
                <div class="col-md-3">
                    <input type="text" class="form-control" name="treatments[base_title][0]" placeholder="Base Title">
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control" name="treatments[base_price][0]" placeholder="Base Price">
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control" name="treatments[comparison_price][0]" placeholder="Comparison Price">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control" name="treatments[additional_title][0]" placeholder="Additional Title">
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control" name="treatments[additional_price][0]" placeholder="Additional Price">
                </div>
                <div class="col-md-10 mt-2">
                    <input type="text" class="form-control" name="treatments[description][0]" placeholder="Description">
                </div>
            </div>
        @endif
    </div>

    <button type="button" id="add-treatment" class="btn btn-sm btn-success mt-2">
        <i class="fas fa-plus me-1"></i> Add Treatment
    </button>
</div>
