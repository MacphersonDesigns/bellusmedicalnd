<div class="form-group">
    <label class="form-label fw-bold">Benefits</label>
    <div id="benefits-container">
        @php
            $benefits = old('benefits', isset($productService->benefits) ? $productService->benefits : []);
        @endphp

        @if (count($benefits) > 0)
            @foreach ($benefits as $index => $benefit)
                <div class="input-group mb-2 benefit-item">
                    <input type="hidden" name="benefits[id][{{$index}}]" value="{{$benefit->id ?? null}}">
                    <input type="text" class="form-control" name="benefits[benefit][{{$index}}]"
                           placeholder="Enter Benefit" value="{{ $benefit->benefit ?? '' }}">
                    {{-- @if ($index > 0) --}}
                        <button class="btn btn-outline-danger remove-benefit"
                                type="button">
                            Remove
                        </button>
                    {{-- @endif --}}
                </div>
            @endforeach
        @else
            <div class="input-group mb-2 benefit-item">
                <input type="hidden" name="benefits[id][0]" value="">
                <input type="text" class="form-control" name="benefits[benefit][0]" placeholder="Enter Benefit" value="">
            </div>
        @endif
    </div>
    <button type="button" id="add-benefit" class="btn btn-sm btn-success px-2 mt-2">
        <i class="fas fa-plus me-1"></i> Add Benefit
    </button>
</div>
