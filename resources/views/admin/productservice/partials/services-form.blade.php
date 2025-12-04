@php
    $productService = $productService ?? collect([]);
@endphp
<div class="tab-content" id="serviceTabContent">

    <!-- Basic Info Tab -->
    <div class="tab-pane fade show active" id="basic" role="tabpanel">
        @include('admin/productservice/component/basic-info')
    </div>

    <!-- Pricing Tab -->
    <div class="tab-pane fade" id="pricing" role="tabpanel">
        @include('admin/productservice/component/pricing')
    </div>

    <!-- Benefits Tab -->
    <div class="tab-pane fade" id="benefits" role="tabpanel">
        @include('admin/productservice/component/benefits')
    </div>

    <!-- FAQs Tab -->
    <div class="tab-pane fade" id="faqs" role="tabpanel">
        @include('admin/productservice/component/faqs')
    </div>

    <!-- Treatment Tab -->
    <div class="tab-pane fade" id="treatment" role="tabpanel">
        @include('admin/productservice/component/treatments')
    </div>

    <!-- Add-ons Tab -->
    <div class="tab-pane fade" id="addOns" role="tabpanel">
        @include('admin/productservice/component/addons')
    </div>

    <!-- Special Package Tab -->
    <div class="tab-pane fade" id="special-package" role="tabpanel">
        @include('admin/productservice/component/special-package')
    </div>
</div>
