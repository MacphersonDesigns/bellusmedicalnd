<div id="accordion" class="pricing-main-container">
    <div class="row">
        <div class="col-md-6 mb-3">
            <input type="text" class="form-control"
                   name="pricing[section_title]" placeholder="Section Heading"
                   value="{{ isset($productService->section_title) ? $productService->section_title : 'Pricing'}}">
        </div>
    </div>
    <input type="hidden" name="pricing[id]" value="{{isset($productService->id) ? $productService->id : 0}}">
    @php
        $servicePrice = old('pricing', isset($productService->servicePrice) ? $productService->servicePrice : []);
        $servicePriceData = empty($servicePrice->pricing) ? [] : $servicePrice->pricing ?? [];
        $pricing_count = count($servicePriceData) < 1 ? 1 : count($servicePriceData);
    @endphp
    @for($key=0; $key<$pricing_count; $key++)
        @php
            $additional_pricing = $servicePrice->additional_pricing[$key] ?? [];
            $pricing = $servicePrice->pricing[$key] ?? [];
        @endphp
        <div class="card pricing-container">
            <div class="card-header" id="heading{{$key}}">
                <h5 class="mb-0">
                    <button type="button" class="btn btn-link collapse-btn accordian-btn" data-toggle="collapse"
                            data-target="#collapse{{$key}}" aria-expanded="true" aria-controls="collapse{{$key}}">
                        Pricing Item #{{$key + 1}}
                    </button>
                </h5>
            </div>

            <div id="collapse{{$key}}" class="collapse show" aria-labelledby="heading{{$key}}" data-parent="#accordion">
                <div class="card-body">
                    <div class="form-group">
                        <div class="pricing-item row g-2 mb-2">
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control const-item_heading"
                                       name="pricing[basic_info][{{$key}}][item_heading]" placeholder="Item Heading"
                                       value="{{$pricing['item_heading'] ?? ''}}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="number" class="form-control const-price"
                                       name="pricing[basic_info][{{$key}}][price]" placeholder="Price"
                                       value="{{$pricing['price'] ?? '00'}}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group additional-pricing-container">
                        <label class="form-label fw-bold">Additional Pricing</label>
                        <div class="additional-pricing-row">
                            @php
                                $additional_pricing_count = count($additional_pricing['price'] ?? []) < 1 ? 1 : count($additional_pricing['price'] ?? []);
                            @endphp
                            @for($i=0; $i<$additional_pricing_count; $i++)
                                <div class="pricing-item row g-2 mb-2 additional-pricing">
                                    <div class="col-md-3">
                                        <input type="text" class="form-control const-heading"
                                               name="pricing[additional_pricing][{{$key}}][heading][{{$i}}]"
                                               placeholder="Heading"
                                               value="{{$additional_pricing['heading'][$i] ?? ''}}">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" class="form-control const-price"
                                               name="pricing[additional_pricing][{{$key}}][price][{{$i}}]"
                                               placeholder="Price"
                                               value="{{$additional_pricing['price'][$i] ?? '00'}}">
                                    </div>
                                    @if ($i)
                                        <div class="col-md-3 additional-pricing-btns">
                                            <button type="button"
                                                    class="btn btn-sm btn-danger px-2 mt-2 remove-additional-pricing">
                                                <i class="fas fa-minus me-1"></i> Remove
                                            </button>
                                        </div>
                                    @else
                                        <div class="col-md-3 additional-pricing-btns">
                                            <button type="button"
                                                    class="btn btn-sm btn-success px-2 mt-2 add-additional-pricing">
                                                <i class="fas fa-plus me-1"></i> Add Additional Pricing
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="pricing-btns">
                        @if($key)
                            <button type="button" class="btn btn-sm btn-danger px-2 mt-2 remove-pricing">
                                <i class="fas fa-minus me-1"></i> Remove
                            </button>
                        @else
                            <button type="button" id="add-pricing" class="btn btn-sm btn-success px-2 mt-2">
                                <i class="fas fa-plus me-1"></i> Add Pricing Item
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endfor
</div>


<style>
    .accordian-btn {
        width: 100%;
        text-decoration: none;
        color: #fff;
        font-size: 26px;
        text-align: left;
    }

    .accordian-btn:hover {
        color: #fff !important;
    }

    .card-header .card-title, .card-header h1, .card-header h2, .card-header h3, .card-header h4, .card-header h5, .card-header h6 {
        display: inline-block;
        background-color: #000;
        padding: 12px 10px;
        border-radius: 14px;
        font-weight: 600;
        font-size: 1.2rem !important;
        width: 100%;
        text-decoration: none !important;
        color: #fff;
    }
</style>
