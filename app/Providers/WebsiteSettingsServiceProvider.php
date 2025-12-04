<?php
// app/Providers/WebsiteSettingsServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\CmsPage;
use Illuminate\Support\Facades\View;

class WebsiteSettingsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $websiteSettings = $this->getWebsiteSettings();
            $view->with('websiteSettings', $websiteSettings);
        });
    }

    /**
     * Get website settings from database
     */
    protected function getWebsiteSettings()
    {
        try {
            $settingsPage = CmsPage::where('slug', 'website-settings')->first();

            if ($settingsPage && $settingsPage->content) {
                $settings = json_decode($settingsPage->content, true);
                $logo = get_media_url($settingsPage, 'logo');
                $settings['logo_url'] = $logo;

                return $settings;
            }

            return $this->getDefaultSettings();

        } catch (\Exception $e) {
            return $this->getDefaultSettings();
        }
    }

    /**
     * Default settings if database not available
     */
    protected function getDefaultSettings()
    {
        return [
            'logo_url' => '',
            'address' => '123 Medical Street, Minot, ND 58701',
            'phone_number' => '(701) 123-4567',
            'email' => 'info@bellusmedical.com',
            'facebook_url' => 'https://facebook.com/bellusmedical',
            'instagram_url' => 'https://instagram.com/bellusmedical',
            'copyright_text' => '© 2024 Bellus Medical. All rights reserved.',
        ];
    }
}
