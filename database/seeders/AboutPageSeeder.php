<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CmsPage;


class AboutPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CmsPage::where('slug', 'about')->delete();

        $content = [
            'title' => 'About',
            'slug' => 'about',
            'meta_title' => 'Bellus Medical - Home',
            'meta_description' => 'The top destination for aesthetics, wellness, and longevity in Minot – helping patients thrive inside and out.',
            'banner_video' => 'front/images/MicrosoftTeams-video.mp4',
            'minot_premier_image_1' => 'front/images/Happy-senior-couple-hug-each-other-in-nature.webp',
            'minot_premier_image_2' => 'front/images/picture-2.webp',
            'content' => json_encode([
                'meet_our_team_heading' => 'Meet our team',
                'meet_our_team_heading_1' => 'Friendly Faces, Personalized Care',
                'minot_premier_heading' => 'Welcome to Bellus Medical',
                'minot_premier_heading_1' => 'Minot’s Premier Longevity & Wellness Clinic',
                'minot_premier_paragraph' => 'Bellus Medical Aesthetics redefines aging by offering integrative, science-backed treatments beyond aesthetics. Led by Natasha Shipman, AGNP-C, our clinic blends medical expertise with advanced longevity solutions to support external beauty and internal wellness. We specialize in anti-aging and regenerative treatments to enhance vitality, confidence, and well-being. Our expert-led services include weight loss programs, Endolift, neurotoxins, fillers, microneedling, chemical peels, and IPL skin rejuvenation, helping clients achieve youthful, radiant skin. We also specialize in hair restoration, sexual wellness, and testosterone optimization, ensuring comprehensive care tailored for both men and women. At Bellus Medical Aesthetics, we are a results-driven wellness clinic focused on helping you look and feel your best. Book your consultation today for a healthier, vibrant you!',
                'minot_premier_button_text' => 'ABOUT THE CLINIC',
                'minot_premier_button_link' => '#',
            ])
        ];

        $data = collect($content)->except([
            'banner_video',
            'minot_premier_image_1',
            'minot_premier_image_2',
        ])->all();

        $home = CmsPage::create($data);

        $home->clearMediaCollection('banner_video');
        $home->copyMedia(public_path($content['banner_video']))->toMediaCollection('banner_video');

        $home->clearMediaCollection('minot_premier_image_1');
        $home->copyMedia(public_path($content['minot_premier_image_1']))->toMediaCollection('minot_premier_image_1');

        $home->clearMediaCollection('minot_premier_image_2');
        $home->copyMedia(public_path($content['minot_premier_image_2']))->toMediaCollection('minot_premier_image_2');
    }
}
