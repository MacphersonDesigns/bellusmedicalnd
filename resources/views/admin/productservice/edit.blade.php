        @extends('admin.layouts.admin')

        @section('content')
            <div class="row">
                <div class="col-12">
                    <div class="card card-primary" data-aos="fade-up" data-aos-duration="1000">
                        <div class="card-header text-white pb-0"
                            style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <h1 style="font-size: 24px; margin: 0;">Edit Product / Service</h1>
                        </div>
                        <form action="{{ route('productservice.update', $productService->id) }}" method="POST"
                            enctype="multipart/form-data" id="serviceForm">
                            <div class="card-body">
                                @csrf
                                @method('PUT')

                                <!-- Nav Tabs -->
                                <ul class="nav nav-tabs mb-4" id="serviceTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="basic-tab" data-bs-toggle="tab"
                                                data-bs-target="#basic"
                                                type="button" role="tab">
                                            Basic Info
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pricing-tab" data-bs-toggle="tab" data-bs-target="#pricing"
                                                type="button" role="tab">
                                            Pricing
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="benefits-tab" data-bs-toggle="tab"
                                                data-bs-target="#benefits"
                                                type="button" role="tab">
                                            Benefits
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="faqs-tab" data-bs-toggle="tab" data-bs-target="#faqs"
                                                type="button" role="tab">
                                            FAQs
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="treatment-tab" data-bs-toggle="tab"
                                                data-bs-target="#treatment"
                                                type="button" role="tab">
                                            Treatment
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="add-ons-tab" data-bs-toggle="tab" data-bs-target="#addOns"
                                                type="button" role="tab">
                                            Add-ons
                                        </button>
                                    </li>

                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="special-package-tab" data-bs-toggle="tab"
                                                data-bs-target="#special-package" type="button" role="tab">
                                            Special Package
                                        </button>
                                    </li>
                                </ul>

                                <!-- Tab Content -->
                                @include('admin/productservice/partials/services-form')
                            </div>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-success px-5">
                                    <i class="fas fa-save me-2"></i> Update Service
                                </button>
                                <a href="{{ route('productservice.index') }}" class="btn btn-secondary px-5 ms-2">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endsection
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Define the editor IDs
    const editorSelectors = ['#description', '#description1'];

    editorSelectors.forEach(selector => {
        const el = document.querySelector(selector);

        // Check if the element exists in the DOM
        if (el) {
            ClassicEditor
                .create(el)
                .then(editor => {
                    console.log(` CKEditor initialized for ${selector}`);
                })
                .catch(error => {
                    console.error(`CKEditor initialization failed for ${selector}:`, error);
                });
        } else {
            console.warn(`Element ${selector} not found in DOM`);
        }
    });
});
</script>
        @section('common_script')

            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    // ✅ Initialize CKEditor

                    // document.querySelectorAll('.description').forEach(function (el) {
                    //     CKEDITOR.replace(el, {
                    //         height: 250
                    //     });
                    // });


                    // ✅ Image Preview
                    function previewImage(inputId, previewId) {
                        let input = document.getElementById(inputId);
                        let preview = document.getElementById(previewId);
                        if (input && preview) {
                            input.addEventListener('change', e => {
                                let file = e.target.files[0];
                                if (file) {
                                    let reader = new FileReader();
                                    reader.onload = ev => {
                                        preview.src = ev.target.result;
                                        preview.style.display = 'block';
                                    };
                                    reader.readAsDataURL(file);
                                }
                            });
                        }
                    }

                    previewImage('service_image_input', 'service_image_preview');
                    previewImage('cover_service_image_input', 'cover_service_image_preview');
                });

                // faq
                document.getElementById('add-faq').addEventListener('click', function () {
                    let faqIndex = document.querySelectorAll('.faq-item').length;
                    const newFaq = document.createElement('div');
                    newFaq.className = 'input-group mb-2 faq-item';
                    newFaq.innerHTML = `
                    <div class="input-group mb-2 faq-item row">
                        <input type="hidden" name="faqs[id][${faqIndex}]" value="0">
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="faqs[question][${faqIndex}]"
                                placeholder="Enter FAQ">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="faqs[answer][${faqIndex}]"
                                placeholder="Enter FAQ Answer">
                        </div>
                    </div>
                    <button class="btn btn-outline-danger remove-faq" type="button">
                        Remove
                    </button>
                `;
                    document.getElementById('faqs-container').appendChild(newFaq);
                });

                // Remove FAQ
                document.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-faq') || e.target.closest('.remove-faq')) {
                        const button = e.target.classList.contains('remove-faq') ? e.target : e.target.closest(
                            '.remove-faq');
                            button.closest('.faq-item').remove();
                    }
                });

                //benefits
                document.addEventListener("DOMContentLoaded", function () {
                    let benefitIndex = document.querySelectorAll('.benefit-item').length;

                    // Add Benefit
                    document.getElementById('add-benefit').addEventListener('click', function () {
                        const newBenefit = document.createElement('div');
                        newBenefit.className = 'input-group mb-2 benefit-item';
                        newBenefit.innerHTML = `
                            <input type="hidden" name="benefits[id][${benefitIndex}]" value="0">
                            <input type="text" class="form-control" name="benefits[benefit][${benefitIndex}]" placeholder="Enter Benefit">
                            <button class="btn btn-outline-danger remove-benefit" type="button">Remove</button>
                        `;
                        document.getElementById('benefits-container').appendChild(newBenefit);
                        benefitIndex++; // ✅ increment index
                    });

                    // Remove Benefit
                    document.addEventListener('click', function (e) {
                        if (e.target.classList.contains('remove-benefit') || e.target.closest('.remove-benefit')) {
                            const button = e.target.classList.contains('remove-benefit') ? e.target : e.target.closest('.remove-benefit');
                                button.closest('.benefit-item').remove();
                        }
                    });
                });

                // treatments
                document.addEventListener("DOMContentLoaded", function () {
                    let treatmentIndex = {{ isset($productService->treatments) ? count($productService->treatments) : 1 }};

                    // Add New Treatment
                    document.getElementById("add-treatment").addEventListener("click", function () {
                        let container = document.getElementById("treatments-container");

                        let html = `
                            <div class="treatment-item row g-2 mb-2">
                                <div class="col-md-3">
                                    <input type="text" class="form-control"
                                        name="treatments[base_title][${treatmentIndex}]"
                                        placeholder="Base Title">
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control"
                                        name="treatments[base_price][${treatmentIndex}]"
                                        placeholder="Base Price">
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control"
                                        name="treatments[comparison_price][${treatmentIndex}]"
                                        placeholder="Comparison Price">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control"
                                        name="treatments[additional_title][${treatmentIndex}]"
                                        placeholder="Additional Title">
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control"
                                        name="treatments[additional_price][${treatmentIndex}]"
                                        placeholder="Additional Price">
                                </div>
                                <div class="col-md-10 mt-2">
                                    <input type="text" class="form-control"
                                        name="treatments[description][${treatmentIndex}]"
                                        placeholder="Description">
                                </div>
                                <div class="col-md-2 mt-2">
                                    <button class="btn btn-outline-danger remove-treatment" type="button">Remove</button>
                                </div>
                            </div>
                        `;

                        container.insertAdjacentHTML("beforeend", html);
                        treatmentIndex++;
                    });

                    // Remove Treatment
                    document.addEventListener("click", function (e) {
                        if (e.target.classList.contains("remove-treatment")) {
                            e.target.closest(".treatment-item").remove();
                        }
                    });
                });

                // ad-ons
                document.addEventListener("DOMContentLoaded", function () {
                    let addonIndex = document.querySelectorAll('.addon-item').length;

                    document.getElementById('add-addon').addEventListener('click', function () {
                        const newAddon = document.createElement('div');
                        newAddon.className = 'addon-item row g-2 mb-2';
                        newAddon.innerHTML = `
                            <div class="col-md-3">
                                <input type="hidden" name="addons[${addonIndex}][id]" value="0">
                                <input type="text" class="form-control" name="addons[${addonIndex}][name]" placeholder="Heading">
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control" name="addons[${addonIndex}][price]" placeholder="Price">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="addons[${addonIndex}][description]" placeholder="Description">
                            </div>
                            <div class="col-md-1">
                                <button class="btn btn-outline-danger remove-addon mt-1" type="button">Remove</button>
                            </div>
                        `;
                        document.getElementById('addons-container').appendChild(newAddon);
                        addonIndex++;
                    });

                    // remove
                    document.addEventListener('click', function (e) {
                        if (e.target.classList.contains('remove-addon') || e.target.closest('.remove-addon')) {
                            const button = e.target.closest('.remove-addon');
                            // if (document.querySelectorAll('.addon-item').length > 1) {
                                button.closest('.addon-item').remove();
                            // }
                        }
                    });
                });


                // special package
                document.addEventListener("DOMContentLoaded", function () {
                    let packageIndex = {{ isset($productService->special_packages) ? count($productService->special_packages) : 0 }};

                    document.getElementById('add-package').addEventListener('click', function () {
                        let wrapper = document.getElementById('special-packages-wrapper');
                        let html = `
                            <div class="row mb-2 special-package-item">
                                <div class="form-group mb-3 col-md-12">
                                    <label>Package Name</label>
                                    <input type="hidden" name="special_package[${packageIndex}][id]" value="0">
                                    <input type="text" class="form-control" name="special_package[${packageIndex}][package_name]">
                                </div>

                                <div class="form-group mb-3 col-md-12">
                                    <label>Description</label>
                                    <textarea class="form-control description" rows="3"
                                            name="special_package[${packageIndex}][description]"></textarea>
                                </div>

                                <div class="form-group mb-3 col-md-2">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn btn-danger w-100 remove-package">Remove</button>
                                </div>
                            </div>`;
                        wrapper.insertAdjacentHTML('beforeend', html);
                        packageIndex++;
                    });

                    document.addEventListener('click', function (e) {
                        if (e.target.classList.contains('remove-package')) {
                            e.target.closest('.special-package-item').remove();
                        }
                    });
                });

                $(document).ready(function () {
                    let cloneCount = 1;
                    let additionalPricingIndex = 1;

                    // Handler for Add Pricing button click
                    $(document).on('click', '#add-pricing', function () {
                        // Clone the pricing container
                        const pricing_container = $('.pricing-container').first().clone();
                        const pricingContainerLen = $('.pricing-container').length

                        // Generate unique IDs for the clone
                        const newId = `collapse${pricingContainerLen}`;
                        const newHeadingId = `heading${pricingContainerLen}`;

                        // Update the clone's IDs and data-target
                        pricing_container.find('.card-header').attr('id', newHeadingId);

                        pricing_container.find('.const-item_heading').attr('name', `pricing[basic_info][${pricingContainerLen}][item_heading]`).val('')
                        pricing_container.find('.const-price').attr('name', `pricing[basic_info][${pricingContainerLen}][price]`).val('')
                        pricing_container.find('.const-description').attr('name', `pricing[basic_info][${pricingContainerLen}][description]`).val('')

                        pricing_container.find('.additional-pricing').each(function (i) {
                            $(this).find('.const-heading').attr('name', `pricing[additional_pricing][${pricingContainerLen}][heading][${i}]`).val('')
                            $(this).find('.const-price').attr('name', `pricing[additional_pricing][${pricingContainerLen}][price][${i}]`).val('')
                        })

                        pricing_container.find('.collapse').attr({
                            'id': newId,
                            'aria-labelledby': newHeadingId,
                            'data-parent': '#accordion'
                        });

                        // Remove existing .show class so it starts collapsed
                        pricing_container.find('.collapse').removeClass('show');

                        pricing_container.find('.collapse-btn').attr({
                            'type': 'button',
                            'data-toggle': 'collapse',
                            'data-target': `#${newId}`,
                            'aria-expanded': 'false', // Set aria-expanded to false as it starts collapsed
                            'aria-controls': newId
                        });

                        // Update button text in the clone (Optional)
                        pricing_container.find('.collapse-btn').text(`Pricing Item #${pricingContainerLen + 1}`);

                        // Collapse all other pricing containers
                        $('.pricing-main-container .collapse.show').collapse('hide'); // Bootstrap collapse hide others

                        pricing_container.find('#add-pricing').remove()

                        // Append the clone to the container
                        $('.pricing-main-container').append(pricing_container);

                        // Open the new clone collapse by adding .show and setting aria-expanded attribute
                        pricing_container.find('.collapse').addClass('show');
                        pricing_container.find('.collapse-btn').attr('aria-expanded', 'true');

                        // Add a Remove button for the cloned pricing container
                        let removeBtn = $('<button type="button" class="btn btn-sm btn-danger px-2 mt-2 remove-pricing"><i class="fas fa-minus me-1"></i> Remove</button>');
                        pricing_container.find('.pricing-btns').append(removeBtn);

                        // Increment the counter for the next clone
                        cloneCount++;
                    });

                    // Handler for Add Additional Pricing button click
                    $(document).on('click', '.add-additional-pricing', function () {
                        $('.pricing-container').removeClass('active')

                        $(this).parents('.pricing-container').addClass('active')

                        const $pricingContainer = $('.pricing-container');
                        const theIdx = $pricingContainer.length - 1
                        const additionalPricingIdx = $('.pricing-container.active').find('.additional-pricing .const-price').length

                        // Clone the first .additional-pricing div (without the Add button)
                        let $clone = $('.additional-pricing').first().clone();

                        // Update the input names with the new index
                        $clone.find('.const-heading').attr('name', `pricing[additional_pricing][${theIdx}][heading][${additionalPricingIdx}]`).val('')
                        $clone.find('.const-price').attr('name', `pricing[additional_pricing][${theIdx}][price][${additionalPricingIdx}]`).val('')

                        // Remove the Add button from the clone and add a Remove button instead
                        $clone.find('.add-additional-pricing').remove();

                        // Add a Remove button for the additional pricing row
                        let removeBtn = $('<button type="button" class="btn btn-sm btn-danger px-2 mt-2 remove-additional-pricing"><i class="fas fa-minus me-1"></i> Remove</button>');
                        $clone.find('.additional-pricing-btns').append(removeBtn);

                        // Append the cloned row to the container
                        $(this).parents('.additional-pricing-row').append($clone);

                        // Increment the index for the next additional pricing row
                        additionalPricingIndex++;
                    });

                    // Handler for Remove Additional Pricing button click (event delegation)
                    $(document).on('click', '.remove-additional-pricing', function () {
                        $(this).closest('.additional-pricing').remove();
                    });

                    // Handler for Remove Pricing Item button click (event delegation)
                    $(document).on('click', '.remove-pricing', function () {
                        $(this).parents('.pricing-container').remove();
                    });
                });


            </script>
        @endsection
