<div class="form-group">
    <label class="form-label fw-bold">FAQs</label>
    <small class="text-muted d-block mb-2">
        Only FAQs with both <strong>question</strong> and <strong>answer</strong> will be saved.
    </small>
    <div id="faqs-container">
        @php
            $faqs = old('faqs', isset($productService->faqs) ? $productService->faqs : []);
        @endphp

        @if (count($faqs) > 0)
            @foreach ($faqs as $index => $faq)
                <div class="input-group mb-2 faq-item">
                    <div class="input-group mb-2 faq-item row">
                        <div class="col-md-6">
                            <input type="hidden" name="faqs[id][{{$index}}]" value="{{ $faq['id'] ?? $faq->id ?? 0 }}">
                            <input type="text" class="form-control" name="faqs[question][{{$index}}]"
                                   placeholder="Enter FAQ" value="{{ trim($faq['question'] ?? $faq->question ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control"
                                   name="faqs[answer][{{$index}}]" placeholder="Enter FAQ Answer"
                                   value="{{ trim($faq['answer'] ?? $faq->answer ?? '') }}">
                        </div>
                    </div>
                    {{-- @if ($index > 0) --}}
                        <button class="btn btn-outline-danger remove-faq" type="button">
                            Remove
                        </button>
                    {{-- @endif --}}
                </div>
            @endforeach
        @else
            <div class="input-group mb-2 faq-item row">
                <input type="hidden" name="faqs[id][0]" value="0">
                <div class="col-md-6">
                    <input type="text" class="form-control" name="faqs[question][0]"
                        placeholder="Enter FAQ">
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" name="faqs[answer][0]"
                        placeholder="Enter FAQ Answer">
                </div>
            </div>
        @endif
    </div>
    <button type="button" id="add-faq" class="btn btn-sm btn-success px-2 mt-2">
        <i class="fas fa-plus me-1"></i> Add FAQ
    </button>
</div>
