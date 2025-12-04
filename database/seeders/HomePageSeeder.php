<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomePageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CmsPage::where('slug', 'home')->delete();

        $content = [
            'title' => 'Home',
            'slug' => 'home',
            'meta_title' => 'Bellus Medical - Home',
            'meta_description' => 'The top destination for aesthetics, wellness, and longevity in Minot – helping patients thrive inside and out.',
            'banner_image' => 'front/images/banner-new.webp',
            'rejuvenation_treatments_image' => 'front/images/before-after1.webp',
            'discover_the_bellus_image' => 'front/images/Discover the Bellus Experience.webp',
            'popular_procedures_image' => 'front/images/popular-procedures.webp',
            'discover_your_perfect_image' => 'front/images/Discover Your Perfect Treatment.webp',
            'elevate_your_eauty_image_1' => 'front/images/Elevate Your Beauty, Redefine Youth.webp',
            'elevate_your_eauty_image_2' => 'front/images/Elevate Your Beauty.webp',
            'minot_premier_image_1' => 'front/images/Happy-senior-couple-hug-each-other-in-nature.webp',
            'minot_premier_image_2' => 'front/images/picture-2.webp',
            'content' => json_encode([
                'banner_heading' => 'Transform Your Wellness, Transform Your Life',
                'banner_paragraph' => 'The top destination for aesthetics, wellness, and longevity in Minot – helping patients thrive inside and out.',
                'banner_button_text_1' => 'Free consultation',
                'banner_button_text_2' => 'Find your procedure',
                'banner_button_link_1' => 'https://www.calystaproemr.com/appointments/onlineBooking/bellus-medical-aesthetics-and-wellness',
                'banner_button_link_2' => 'https://www.calystaproemr.com/appointments/onlineBooking/bellus-medical-aesthetics-and-wellness',
                'rejuvenation_treatments_heading' => 'Bellus Medical Aesthetic & Wellness Experts',
                'rejuvenation_treatments_heading_second' => 'Advanced Facial Rejuvenation Treatments',
                'rejuvenation_treatments_paragraph' => 'Revitalize your skin with our cutting-edge facial treatments designed to combat aging, improve skin tone, and restore a youthful glow. From Bellus Facials, Chemical Peels, Microdermabrasion, Microneedling (PRF, Radiofrequency, Skin Pen), Neurotoxins, PRF, Fillers, and Radiofrequency Facial Contouring, our expert solutions target fine lines, wrinkles, acne scars, and uneven skin texture for a radiant, refreshed look.',
                'rejuvenation_treatments_button_text' => 'FREE CONSULTATION',
                'rejuvenation_treatments_button_link' => 'https://www.calystaproemr.com/appointments/onlineBooking/bellus-medical-aesthetics-and-wellness',
                'discover_the_bellus_heading' => 'Discover the Bellus Experience',
                'discover_the_bellus_paragraph' => 'At Bellus Medical Aesthetics, we blend science and artistry to offer transformative treatments that enhance your natural beauty and well-being. Our expert-led services are designed to rejuvenate, sculpt, and restore confidence with precision and care.',
                'discover_the_bellus_point_1' => 'Facial Rejuvenation',
                'discover_the_bellus_point_2' => 'Body Contouring & Skin Tightening',
                'discover_the_bellus_point_3' => 'Medical Weight Loss & Wellness',
                'discover_the_bellus_point_4' => 'Hair Restoration & Removal',
                'discover_the_bellus_point_5' => 'Vaginal Rejuvenation & Sexual Wellness',
                'discover_the_bellus_point_6' => 'IV Therapy & Skin Revitalization',
                'discover_the_bellus_paragraph_1' => 'Experience personalized treatments backed by advanced techniques and compassionate care. Whether youre looking to refresh your skin, reshape your body, or restore vitality, Bellus is here to help you look and feel your best.',
                'discover_the_bellus_button_text' => 'GET IN TOUCH',
                'discover_the_bellus_button_link' => 'https://www.calystaproemr.com/appointments/onlineBooking/bellus-medical-aesthetics-and-wellness',
                'discover_the_bellus_button_heading' => 'Interested In Our Services?',
                'discover_the_bellus_button_text_1' => 'Contact Us',
                'discover_the_bellus_button_link_1' => 'https://www.calystaproemr.com/appointments/onlineBooking/bellus-medical-aesthetics-and-wellness',
                'our_services_heading' => 'OUR SERVICES',
                'our_services_heading_2' => 'Renew Your Confidence Through Our TREATMENTS',
                'popular_procedures_heading' => 'Popular procedures',
                'popular_procedures_heading_2' => 'Turn Back Time with Neurotoxins',
                'popular_procedures_paragraph' => 'Smooth fine lines and wrinkles with Botox, Dysport, or Xeomin for a youthful look. This quick, non-invasive treatment relaxes targeted facial muscles to prevent wrinkle-causing movements while maintaining natural expressions. With a fine needle, small amounts of neurotoxin are injected, taking just 15-30 minutes with no downtime. Results appear within 3-7 days and last up to 3-4 months, leaving skin smooth and youthful.',
                'elevate_your_eauty_heading' => 'Bellus Medical Aesthetic & Wellness Experts',
                'elevate_your_eauty_heading_2' => 'Elevate Your Beauty, Redefine Youth',
                'elevate_your_eauty_paragraph' => 'At Bellus Medical Aesthetics, we blend artistry with advanced science to enhance your natural radiance. Our expert treatments are designed to rejuvenate, sculpt, and restore youthful confidence with precision and care.',
                'elevate_your_beauty_point_1' => 'Signature Bellus Facials',
                'elevate_your_beauty_point_2' => 'Advanced Dermal Fillers',
                'elevate_your_beauty_point_3' => 'Neurotoxin Wrinkle Relaxers',
                'elevate_your_beauty_point_4' => 'Microneedling with PRF',
                'elevate_your_beauty_point_5' => 'Radiofrequency Skin Tightening',
                'elevate_your_beauty_point_6' => 'IPL Skin Rejuvenation',
                'elevate_your_eauty_paragraph_1' => 'Experience personalized aesthetic treatments that refine, refresh, and revitalize your skin, leaving you with a timeless, luminous glow.',
                'meet_our_team_heading' => 'Meet our team',
                'meet_our_team_heading_1' => 'Friendly Faces, Personalized Care',
                'discover_your_perfect_heading' => 'Discover Your Perfect Treatment',
                'discover_your_perfect_button_text' => 'FREE CONSULTATION',
                'discover_your_perfect_button_link' => 'https://www.calystaproemr.com/appointments/onlineBooking/bellus-medical-aesthetics-and-wellness',
                'discover_your_perfect_paragraph' => 'Let our experts guide you to the ideal aesthetic solution for your unique beauty needs—schedule a consultation today!',
                'latest_news_heading' => 'Latest News & Offers',
                'latest_news_button_text' => 'VIEW MORE BLOGS',
                'minot_premier_heading' => 'Welcome to Bellus Medical',
                'minot_premier_heading_1' => 'Minot’s Premier Longevity & Wellness Clinic',
                'minot_premier_paragraph' => 'Bellus Medical Aesthetics redefines aging by offering integrative, science-backed treatments beyond aesthetics. Led by Natasha Shipman, AGNP-C, our clinic blends medical expertise with advanced longevity solutions to support external beauty and internal wellness. We specialize in anti-aging and regenerative treatments to enhance vitality, confidence, and well-being. Our expert-led services include weight loss programs, Endolift, neurotoxins, fillers, microneedling, chemical peels, and IPL skin rejuvenation, helping clients achieve youthful, radiant skin. We also specialize in hair restoration, sexual wellness, and testosterone optimization, ensuring comprehensive care tailored for both men and women. At Bellus Medical Aesthetics, we are a results-driven wellness clinic focused on helping you look and feel your best. Book your consultation today for a healthier, vibrant you!',
                'minot_premier_button_text' => 'ABOUT THE CLINIC',
                'minot_premier_button_link' => '#',
            ])
        ];

        $data = collect($content)->except([
            'banner_image',
            'rejuvenation_treatments_image',
            'discover_the_bellus_image',
            'popular_procedures_image',
            'discover_your_perfect_image',
            'elevate_your_eauty_image_1',
            'elevate_your_eauty_image_2',
            'minot_premier_image_1',
            'minot_premier_image_2',
        ])->all();

        $home = CmsPage::create($data);

        $home->clearMediaCollection('banner_image');
        $home->copyMedia(public_path($content['banner_image']))->toMediaCollection('banner_image');

        $home->clearMediaCollection('rejuvenation_treatments_image');
        $home->copyMedia(public_path($content['rejuvenation_treatments_image']))->toMediaCollection('rejuvenation_treatments_image');


        $home->clearMediaCollection('discover_the_bellus_image');
        $home->copyMedia(public_path($content['discover_the_bellus_image']))->toMediaCollection('discover_the_bellus_image');


        $home->clearMediaCollection('popular_procedures_image');
        $home->copyMedia(public_path($content['popular_procedures_image']))->toMediaCollection('popular_procedures_image');

        $home->clearMediaCollection('discover_your_perfect_image');
        $home->copyMedia(public_path($content['discover_your_perfect_image']))->toMediaCollection('discover_your_perfect_image');

        $home->clearMediaCollection('elevate_your_eauty_image_1');
        $home->copyMedia(public_path($content['elevate_your_eauty_image_1']))->toMediaCollection('elevate_your_eauty_image_1');

        $home->clearMediaCollection('elevate_your_eauty_image_2');
        $home->copyMedia(public_path($content['elevate_your_eauty_image_2']))->toMediaCollection('elevate_your_eauty_image_2');

        $home->clearMediaCollection('minot_premier_image_1');
        $home->copyMedia(public_path($content['minot_premier_image_1']))->toMediaCollection('minot_premier_image_1');

        $home->clearMediaCollection('minot_premier_image_2');
        $home->copyMedia(public_path($content['minot_premier_image_2']))->toMediaCollection('minot_premier_image_2');
    }
}
