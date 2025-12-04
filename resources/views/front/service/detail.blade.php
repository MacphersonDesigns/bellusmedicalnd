@extends('front.layout.app')
@section('content')
    <main>

        <!-- Inner Banner Html Start -->
        <div class="inner-ban">
            {{-- <img src="{{ asset('front/images/Inner-Bann.webp') }}" class="img-fluid" alt=""> --}}
            <img src="{{ $service->getFirstMediaUrl('cover_service_image') }}" class="img-fluid" alt="cover service image">
            <div class="overlay">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h2><a href="{{ route('front.bellus-facials') }}">
                                {{-- <i class="fa-solid fa-chevron-left"></i> --}}
                            </a> {{ $service->name }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <form action="{{ route('appointment.store') }}" method="POST" id="appointmentForm">
            @csrf
            <input type="hidden" id="serviceId" value="{{ $service->id }}">
        
            <!-- Treatments Section -->
            <!--<section class="packages bellus-facial">-->
            <!--    <div class="container">-->
            <!--        <h2 class="heading text-center mb-5" data-aos="fade-up">Treatment</h2>-->
            <!--        <div class="row" data-aos="fade-up">-->
            <!--            <div class="col-md-12">-->
            <!--                <div class="packages-card">-->
            <!--                    <div class="packages-pricing">-->
            <!--                        <h3>-->
            <!--                            <input type="radio" id="treatment_{{ $selectedTreatment->id }}" -->
            <!--                                   name="treatment_id[]" -->
            <!--                                   class="treatment-option" -->
            <!--                                   data-base-price="{{ $selectedTreatment->base_price }}" -->
            <!--                                   data-additional-price="{{ $selectedTreatment->additional_price }}" -->
            <!--                                   value="{{ $selectedTreatment->id }}">-->
            <!--                            <label for="treatment_{{ $selectedTreatment->id }}">{{ $selectedTreatment->base_title }}</label>-->
            <!--                        </h3>-->
            
            <!--                    </div>-->
            
            <!--                    @if ($selectedTreatment->additional_title)-->
            <!--                        <div class="packages-pricing">-->
            <!--                            <h3>-->
            <!--                                <input type="radio" id="treatment_additional_{{ $selectedTreatment->id }}" -->
            <!--                                    name="treatment_id[]" -->
            <!--                                    class="treatment-option" -->
            <!--                                    data-base-price="{{ $selectedTreatment->base_price }}" -->
            <!--                                    data-additional-price="{{ $selectedTreatment->additional_price }}" -->
            <!--                                    value="{{ $selectedTreatment->id }}">-->
            <!--                                <label for="treatment_additional_{{ $selectedTreatment->id }}">{{ $selectedTreatment->additional_title }}</label>-->
            <!--                            </h3>-->
            <!--                            <h5 class="price"><span>&dollar;</span>{{ number_format($selectedTreatment->additional_price, 2) }}</h5>-->
            <!--                        </div>-->
                
            <!--                        <div class="packages-pricing">-->
            <!--                            <h3>-->
            <!--                                <input type="radio" id="treatment_both_{{ $selectedTreatment->id }}" -->
            <!--                                    name="treatment_id[]" -->
            <!--                                    class="treatment-option" -->
            <!--                                    data-base-price="{{ $selectedTreatment->base_price }}" -->
            <!--                                    data-additional-price="{{ $selectedTreatment->additional_price }}" -->
            <!--                                    value="{{ $selectedTreatment->id }}">-->
            <!--                                <label for="treatment_both_{{ $selectedTreatment->id }}">Both</label>-->
            <!--                            </h3>-->
           
            <!--                        </div>-->
            <!--                    @endif-->

            <!--                    <p class="para">{{ $selectedTreatment->description }}</p>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</section>-->
            <section class="packages bellus-facial">
    <div class="container">
        <h2 class="heading text-center mb-5" data-aos="fade-up">Treatment</h2>
        <div class="row" data-aos="fade-up">
            <div class="col-md-12">
                <div class="packages-card">
                    <div class="packages-pricing">
                        <h3>
                            <input type="radio" id="treatment_{{ $selectedTreatment->id }}" 
                                   name="treatment_id[]" 
                                   class="treatment-option" 
                                   data-base-price="{{ $selectedTreatment->base_price }}" 
                                   data-additional-price="{{ $selectedTreatment->additional_price }}" 
                                   value="{{ $selectedTreatment->id }}">
                            <label for="treatment_{{ $selectedTreatment->id }}">{{ $selectedTreatment->base_title }}</label>
                        </h3>

                       
                         @if ($selectedTreatment->base_price > 0)
                                               
                                            
                                            @if ($selectedTreatment->id == 13944)
                                                <h5 class="price">
                                                    <span>&dollar;</span>{{ number_format($selectedTreatment->base_price, 2) }} / $180.00
                                                </h5>
                                            @else
                                                <h5 class="price">
                                                    <span>&dollar;</span>{{ number_format($selectedTreatment->base_price, 2) }}
                                                </h5>
                                        @endif
                        @endif
                    </div>

                    @if ($selectedTreatment->additional_title)
                        @if ($selectedTreatment->additional_price && $selectedTreatment->additional_price > 0)
                            <div class="packages-pricing">
                                <h3>
                                    <input type="radio" id="treatment_additional_{{ $selectedTreatment->id }}" 
                                           name="treatment_id[]" 
                                           class="treatment-option" 
                                           data-base-price="{{ $selectedTreatment->base_price }}" 
                                           data-additional-price="{{ $selectedTreatment->additional_price }}" 
                                           value="{{ $selectedTreatment->id }}">
                                    <label for="treatment_additional_{{ $selectedTreatment->id }}">{{ $selectedTreatment->additional_title }}</label>
                                </h3>
                                <h5 class="price"><span>&dollar;</span>{{ number_format($selectedTreatment->additional_price, 2) }}</h5>
                            </div>
                        @endif

                        @if (($selectedTreatment->base_price && $selectedTreatment->base_price > 0) && 
                             ($selectedTreatment->additional_price && $selectedTreatment->additional_price > 0))
                            <div class="packages-pricing">
                                <h3>
                                    <input type="radio" id="treatment_both_{{ $selectedTreatment->id }}" 
                                           name="treatment_id[]" 
                                           class="treatment-option" 
                                           data-base-price="{{ $selectedTreatment->base_price }}" 
                                           data-additional-price="{{ $selectedTreatment->additional_price }}" 
                                           value="{{ $selectedTreatment->id }}">
                                    <label for="treatment_both_{{ $selectedTreatment->id }}">Both</label>
                                </h3>
                                <h5 class="price"><span>&dollar;</span>{{ number_format($selectedTreatment->base_price + $selectedTreatment->additional_price, 2) }}</h5>
                            </div>
                        @endif
                    @endif

                    <p class="para">{{ $selectedTreatment->description }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

        
        
        @if (!empty($service->addons) && $service->addons->count() > 0)

            <!-- Add-ons Section -->
            <section class="peckages bellus-facial bellus-facial2">
                <div class="container">
                    <h2 class="heading text-center mb-5" data-aos="fade-up">Optional Add-ons</h2>
                    <div class="row" data-aos="fade-up">
                        @foreach ($service->addons as $addon)
                            <div class="col-md-4">
                                <div class="packages-card packaeCard1">
                                    <div class="packages-pricing">
                                        <h3>{{ $addon->name }}</h3>
                                        <h5 class="price"><span>&dollar;</span>{{ number_format($addon->price, 2) }}</h5>
                                    </div>
                                    <p class="para">{{ $addon->description }}</p>
                                    <input type="checkbox" class="themeBtn checkbox" data-price="{{ $addon->price }}" 
                                           value="{{ $addon->id }}" name="addons[]">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        
    @endif
            <!-- Submit Section -->
                <section class="peckages bellus-facial bellus-facial3">
                    <div class="container">
                        <form action="https://www.calystaproemr.com/appointments/onlineBooking/bellus-medical-aesthetics-and-wellness" 
                            method="get" 
                            target="_blank">
                            <button type="submit" class="themeBtn themeBtn--border border--secondary mx-auto">Book Now</button>
                        </form>
                    </div>
                </section>
        </form>
        


@endsection

@push('script')
<script>


    $(document).ready(function () {
        // Listen for changes on treatment radio buttons
        $(".treatment-option").on("change", function () {
            const selectedTreatmentId = $(this).val();
            const basePrice = parseFloat($(this).data("base-price")) || 0;
            const additionalPrice = parseFloat($(this).data("additional-price")) || 0;
    
            let treatment = {
                treatmentId: selectedTreatmentId,
                basePrice: 0,
                additionalPrice: 0
            };
    
            // Determine the selected treatment type
            if ($(this).is("#treatment_" + selectedTreatmentId)) {
                treatment.basePrice = basePrice;
            } else if ($(this).is("#treatment_additional_" + selectedTreatmentId)) {
                treatment.additionalPrice = additionalPrice;
            } else if ($(this).is("#treatment_both_" + selectedTreatmentId)) {
                treatment.basePrice = basePrice;
                treatment.additionalPrice = additionalPrice;
            }
    
            // Update the treatments array in sessionStorage
            sessionStorage.setItem("selected_treatments", JSON.stringify([treatment]));
        });
    
        // On form submission
        $("#appointmentForm").on("submit", function (e) {
            e.preventDefault();
    
            let formData = $(this).serialize();
            const treatments = JSON.parse(sessionStorage.getItem("selected_treatments")) || [];
            let addons = JSON.parse(sessionStorage.getItem("addons_id")) || [];
    
            // Filter out null or invalid values from the addons array
            addons = addons.filter(addon => addon !== null && addon !== '');
    
            // Retrieve the service_id from the hidden input field
            const serviceId = $("#serviceId").val();
    
            treatments.forEach((treatment, index) => {
                formData += `&treatments[${index}][treatment_id]=${treatment.treatmentId}`;
                formData += `&treatments[${index}][base_price]=${treatment.basePrice}`;
                formData += `&treatments[${index}][additional_price]=${treatment.additionalPrice}`;
            });
    
            formData += `&addons[]=${addons.join('&addons[]=')}`;
            formData += `&service_id=${serviceId}`;  // Include service_id
    
            // Send AJAX request
            $.ajax({
                url: $(this).attr("action"),
                method: "POST",
                data: formData,
                success: function (response) {
                    if (response.redirect_url) {
                        window.location.href = response.redirect_url;
                    } else {
                        alert(response.message || "Appointment successfully created.");
                    }
                },
                error: function () {
                    alert("There was an error processing your request. Please try again.");
                }
            });
        });
    
        $(".book-now").on("click", function (e) {
            const treatmentId = $(this).data("treatment-id");
    
            // Check if treatmentId is null or empty
            if (!treatmentId) {
                e.preventDefault(); // Prevent navigation
                alert("Please select a treatment before proceeding.");
            }
        });
    });
    
    </script>
@endpush