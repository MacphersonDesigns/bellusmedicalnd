@extends('front.layout.app')
@section('content')
<main>

    <!-- Inner Banner Html Start -->
    <div class="inner-ban">
        <img src="{{ asset('front/images/Inner-Bann.webp') }}" class="img-fluid" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2>Bellus Facials</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- About Us -->
    <section class="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <figure class="about__img" data-aos="zoom-in">
                        <img src="{{ asset('front/images/bellus-facial.webp') }}" alt="image" class="img-fluid">
                        <img src="{{ asset('front/images/bellus-facial3.webp') }}" alt="image" class="img-fluid">
                    </figure>
                </div>
                <div class="col-md-6">
                    <div class="about__content" data-aos="fade-up">
                        <h3 class="subHeading"> Services</h3>
                        <h2 class="heading">Bellus Facials</h2>
                        <p>
                            Bellus Facials is a comprehensive skincare solution designed to rejuvenate and refresh the
                            skin through various targeted treatments. These facials encompass a variety of services,
                            including the Bellus Signature Facial, Bellus Basic Facial, Signature Hydrodiamond Facial,
                            and monthly special facials. Each treatment involves a thorough double cleanse, gentle
                            exfoliation, a relaxing face and neck massage, custom face masks tailored to individual skin
                            needs, and the application of top-of-the-line serums. Specific treatments include advanced
                            techniques like diamond exfoliation, deep extraction, and LED therapy. Bellus Facials can
                            address various areas, including the face, neck, and back, offering a complete skincare
                            experience that targets different skin concerns, from dryness and dullness to deep cleansing
                            and hydration.
                            Bellus Facials in Minot, ND, are suitable for improving the appearance and health of the
                            skin, regardless of skin type. Results from these treatments can often be seen immediately,
                            with skin appearing more radiant and revitalized. It is recommended to schedule regular
                            sessions for longer-lasting results, as benefits typically last several weeks, depending on
                            the treatment and individual skin type.
                            There is minimal to no downtime, making it ideal for those with busy schedules. Book an
                            appointment at Bellus Medical Aesthetics and Wellness in Minot, ND, to experience the
                            benefits of Bellus Facials and achieve glowing, healthy skin.
                        </p>
                        <a href="about.php" class="themeBtn themeBtn--border border--secondary">about the clinic</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="peckages bellus-facial">
        <div class="container">
            <h2 class="heading text-center mb-5" data-aos="fade-up">Treatments </h2>
            <div class="row" data-aos="fade-up">
                <div class="col-md-4">
                    <div class="packages-card">
                        <div class="packages-pricing">
                            <h3>Bellus Signature
                                Facial</h3>
                            <h5 class="price"><span>&dollar;</span>175 <span> <span></span></span></h5>
                        </div>
                        <div class="packages-pricing">
                            <h3>Bacial (back)</h3>
                            <h5 class="price"><span>&dollar;</span>200<span> <span></span></span></h5>
                        </div>
                        <p class="para">The Bellus Signature Facial offers a complete skincare experience to enhance
                            your skin's
                            health and appearance. It includes a double cleanse, gentle exfoliation, a relaxing face and
                            neck massage, and a custom face mask tailored to your skin's needs. The treatment is
                            complemented by top-of-the-line serums, a luxurious lip and eye treatment, cool toning for
                            revitalized skin, and a facial LED treatment to achieve a radiant glow.</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card">
                        <div class="packages-pricing">
                            <h3>Signature <br> Hydrodiamond Facial</h3>
                            <h5 class="price"><span>&dollar;</span>275<span> <span></span></span></h5>
                        </div>
                        <div class="packages-pricing">
                            <h3>Bacial (back)</h3>
                            <h5 class="price"><span>&dollar;</span>300<span> <span></span></span></h5>
                        </div>
                        <p class="para">The Bellus Signature Hydrodiamond Facial provides a medical-grade resurfacing
                            treatment using patented diamond technology.
                            This facial includes diamond exfoliation to reveal fresh skin, deep extraction and infusion
                            with medical-grade serums, a soothing mask, a relaxing face and neck massage, a luxurious
                            lip and eye treatment, cool Toning, and a facial LED treatment to enhance your skin's
                            radiance.</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card">
                        <div class="packages-pricing">
                            <h3>Bellus Basic Facial </h3>
                            <h5 class="price"><span>&dollar;</span>100<span> <span></span></span></h5>
                        </div>
                        <div class="packages-pricing">
                            <h3>Bacial (back)</h3>
                            <h5 class="price"><span>&dollar;</span>125<span> <span></span></span></h5>
                        </div>
                        <p class="para">The Bellus Basic Facial combines gentle exfoliation, deep cleansing, and a
                            hydrating jelly mask to refresh and revitalize your skin.
                            This treatment includes cleansing, exfoliation, a hydrogel mask, a facial massage, and
                            top-of-the-line finishing serums, suitable for all skin types and maintaining healthy,
                            glowing skin.</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card pack-card">
                        <div class="packages-pricing mt-5 mb-5">
                            <h3>Facial of the month</h3>
                            <h5 class="price"><span>&dollar;</span>90 <span> <span></span></span></h5>
                        </div>
                        <p class="para">The Facial of the Month introduces new and unique services to enhance your
                            skincare routine each month.
                            This treatment features luxurious masks, advanced serums, and specialized care, offering a
                            fresh opportunity to pamper your skin and address various skin concerns.</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card">
                        <div class="packages-pricing">
                            <h3>Microdermabrasion Facial</h3>
                            <h5 class="price"><span>&dollar;</span>110 <span> <span>ADD</span></span></h5>
                        </div>
                        <div class="packages-pricing">
                            <h3>neck and decolletage</h3>
                            <h5 class="price"><span>&dollar;</span>30<span> <span></span></span></h5>
                        </div>
                        <p class="para">The Microdermabrasion Facial gently exfoliates the dead cells, reduces fine
                            lines, and improves skin texture by using fine crystals.
                            For comprehensive care, this treatment can be extended to the neck and décolletage area.</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card pack-card">
                        <div class="packages-pricing mt-5 mb-5">
                            <h3>Deluxe Dermaplaning Facial</h3>
                            <h5 class="price"><span>&dollar;</span>100<span> <span></span></span></h5>
                        </div>
                        <p class="para">The Deluxe Dermaplaning Facial effectively exfoliates dead skin cells and fine
                            facial hair for smoother skin and a brighter complexion.
                            This treatment improves the absorption of skincare products and provides a clean,
                            polished look.</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="peckages bellus-facial bellus-facial2">
        <div class="container">
            <h2 class="heading text-center mb-5" data-aos="fade-up">Optional Add-ons </h2>
            <div class="row" data-aos="fade-up">
                <div class="col-md-4">
                    <div class="packages-card packaeCard1">
                        <div class="packages-pricing">
                            <h3>Dermaplane</h3>
                            <h5 class="price"><span>&dollar;</span>50 <span> <span></span></span></h5>
                        </div>
                        <p class="para">Enhances exfoliation by removing dead skin and fine hair</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card">
                        <div class="packages-pricing">
                            <h3>Extractions</h3>
                            <h5 class="price"><span>&dollar;</span>15<span> <span></span></span></h5>
                        </div>
                        <p class="para">Clears clogged pores for a clearer complexion</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card">
                        <div class="packages-pricing">
                            <h3>Radiofrequency</h3>
                            <h5 class="price"><span>&dollar;</span>20<span> <span></span></span></h5>
                        </div>
                        <p class="para">Tightens skin and reduces wrinkles.</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card">
                        <div class="packages-pricing">
                            <h3>Cool Toning</h3>
                            <h5 class="price"><span>&dollar;</span>20<span> <span></span></span></h5>
                        </div>
                        <p class="para">Soothes and revitalizes the skin</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card">
                        <div class="packages-pricing">
                            <h3>Lip & Eye Treatment</h3>
                            <h5 class="price"><span>&dollar;</span>15<span> <span>ADD</span></span></h5>
                        </div>
                        <p class="para">Targets fine lines and hydrates delicate areas</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card">
                        <div class="packages-pricing">
                            <h3>LED 30-minute</h3>
                            <h5 class="price"><span>&dollar;</span>25<span> <span></span></span></h5>
                        </div>
                        <p class="para">Boosts skin health with LED light therapy</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="packages-card">
                        <div class="packages-pricing">
                            <h3>Neck "Facial”</h3>
                            <h5 class="price"><span>&dollar;</span>15<span> <span></span></span></h5>
                        </div>
                        <p class="para ">Extends facial care to the neck area for added rejuvenation</p>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn themeBtn--border border--secondary" target="_blank">book now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="peckages bellus-facial bellus-facial3">
        <div class="container">
            <h2 class="heading text-center mb-5" data-aos="fade-up">Bellus Facials </h2>
            <div class="row" data-aos="fade-up">
                <div class="col-md-6">
                    <div class="packages-card">
                        <ul>
                            <li>Improved skin texture</li>
                            <li>Enhanced skin tone and clarity</li>
                            <li>Deep cleansing and extraction</li>
                            <li>Increased hydration & moisture retention</li>
                            <li>Reduction of fine lines and wrinkles</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="packages-card">
                        <ul>
                            <li>Stimulation of collagen production</li>
                            <li>Minimized appearance of pores</li>
                            <li>Calming of irritated skin</li>
                            <li>Rejuvenated, radiant complexion</li>
                            <li>Customizable treatments for individual skin needs</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="faqSec faqInner">
        <div class="container">
            <h3 class="subHeading">Faq</h3>
            <h2 class="heading mb-5" data-aos="fade-up">FAQs</h2>
            <div class="row">
                <div class="col-md-12" data-aos="fade-right">
                    <div id="accordion">
                        <div class="card">
                            <div id="headingOne ">
                                <h5 class="mb-0 ">
                                    <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne"
                                        aria-expanded="true" aria-controls="collapseOne"><span></span>Who is a good
                                        candidate for Bellus Facials?
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                data-parent="#accordion">
                                <div class="card-body">
                                    <p>Bellus Facials are suitable for all skin types and conditions. These treatments
                                        are ideal for improving skin’s texture, tone, and overall health. Whether you
                                        have dry, oily, sensitive, or combination skin, a Bellus Facial can be tailored
                                        to meet your specific needs.
                                    </p>
                                </div>
                            </div>
                        </div>




                        <div class="card">
                            <div id="headingfive">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                        <span></span>When will I see the results from Bellus Facials?
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapsefive" class="collapse" aria-labelledby="headingfive"
                                data-parent="#accordion">
                                <div class="card-body">
                                    <p>Bellus Facials are suitable for all skin types and conditions. These treatments
                                        are ideal for improving skin’s texture, tone, and overall health. Whether you
                                        have dry, oily, sensitive, or combination skin, a Bellus Facial can be tailored
                                        to meet your specific needs.
                                    </p>
                                    </p>
                                </div>
                            </div>
                        </div>


                        <div class="card">
                            <div id="headingsix">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                        <span></span>How long do results from Bellus Facials last?
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapsesix" class="collapse" aria-labelledby="headingsix"
                                data-parent="#accordion">
                                <div class="card-body">
                                    <p>Bellus Facials are suitable for all skin types and conditions. These treatments
                                        are ideal for improving skin’s texture, tone, and overall health. Whether you
                                        have dry, oily, sensitive, or combination skin, a Bellus Facial can be tailored
                                        to meet your specific needs.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div id="headingseven">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#collapseseven" aria-expanded="false"
                                        aria-controls="collapseseven">
                                        <span></span>Is there any downtime or side effects with Bellus Facials?
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseseven" class="collapse" aria-labelledby="headingseven"
                                data-parent="#accordion">
                                <div class="card-body">
                                    <p>Bellus Facials are suitable for all skin types and conditions. These treatments
                                        are ideal for improving skin’s texture, tone, and overall health. Whether you
                                        have dry, oily, sensitive, or combination skin, a Bellus Facial can be tailored
                                        to meet your specific needs.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div id="headingeight">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#collapseeight" aria-expanded="false"
                                        aria-controls="collapseeight">
                                        <span></span>What should I do before and after Bellus Facials?
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseeight" class="collapse" aria-labelledby="headingeight"
                                data-parent="#accordion">
                                <div class="card-body">
                                    <p>Bellus Facials are suitable for all skin types and conditions. These treatments
                                        are ideal for improving skin’s texture, tone, and overall health. Whether you
                                        have dry, oily, sensitive, or combination skin, a Bellus Facial can be tailored
                                        to meet your specific needs.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div id="headingeight">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#collapseeight" aria-expanded="false"
                                        aria-controls="collapseeight">
                                        <span></span>What can I expect during a Bellus Facial treatment?
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseeight" class="collapse" aria-labelledby="headingeight"
                                data-parent="#accordion">
                                <div class="card-body">
                                    <p>Bellus Facials are suitable for all skin types and conditions. These treatments
                                        are ideal for improving skin’s texture, tone, and overall health. Whether you
                                        have dry, oily, sensitive, or combination skin, a Bellus Facial can be tailored
                                        to meet your specific needs.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ready-schedule">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="ready-wrap">
                        <h3 class="subHeading">SCHEDULE</h3>
                        <h2 class="heading">READY TO SCHEDULE YOUR BEAUTY<br> TREATMENT?</h2>
                        <a href="https://www.optimantra.com/optimus/patient/patientaccess/modalities?pid=ZE4vcHJiOHJKd3J5UVJ0ZWd1RzVTUT09&lid=bmIwczVieDF1WFBhZHJsZlRyN2pGZz09" class="themeBtn" target="_blank">book now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
