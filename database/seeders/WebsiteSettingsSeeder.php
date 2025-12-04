<?php
// database/seeders/WebsiteSettingsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CmsPage;

class WebsiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        CmsPage::where('slug', 'website-settings')->delete();

        $content = [
            'title' => 'Website Settings',
            'slug' => 'website-settings',
            'meta_title' => 'Website Settings - Bellus Medical',
            'meta_description' => 'Website settings and configuration',
            'logo' => 'front/images/L-GK Bellus Medical Aesthetic and Wellness new ff-01 (1).webp',
            'content' => json_encode([
                'address' => '3108 South Broadway, Suite H, Minot, ND 58701',
                'phone_number' => '(701) 509-5614',
                'email' => 'info@bellusmedicalaesthetics.com',
                'facebook_url' => 'https://www.facebook.com/people/Bellus-Medical-Aesthetics-and-Integrative-Wellness/61555754200114/',
                'instagram_url' => 'https://www.instagram.com/bellusmedicalaesthetics/',
                'copyright_text' => '© 2025 All Rights Reserved',
            ])
        ];

        $data = collect($content)->except([
            'logo',
        ])->all();

        $home = CmsPage::create($data);

        $home->clearMediaCollection('logo');
        $home->copyMedia(public_path($content['logo']))->toMediaCollection('logo');
    }
}
