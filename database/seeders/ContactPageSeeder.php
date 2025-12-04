<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CmsPage;


class ContactPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CmsPage::where('slug', 'contact')->delete();

        $content = [
            'title' => 'Contact',
            'slug' => 'contact',
            'meta_title' => 'Bellus Medical - Home',
            'meta_description' => 'The top destination for aesthetics, wellness, and longevity in Minot – helping patients thrive inside and out.',
            'banner_image' => 'front/images/Banner-01.webp',
            'content' => json_encode([
                'banner_heading' => 'CONTACT US',
            ])
        ];

        $data = collect($content)->except([
            'banner_image',
        ])->all();

        $home = CmsPage::create($data);

        $home->clearMediaCollection('banner_image');
        $home->copyMedia(public_path($content['banner_image']))->toMediaCollection('banner_image');
    }
}
