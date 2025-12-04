<?php

use Illuminate\Support\Facades\Config;

if (! function_exists('get_media_url')) {
    /**
     * Get media URL and replace app.url with erp_url
     *
     * @param  object  $model
     * @param  string  $collectionName
     * @return string|null
     */
    function get_media_url($model, string $collectionName)
    {
        if (! $model) {
            return null;
        }

        $appUrl = Config::get('app.url');
        $erpUrl = Config::get('app.erp_url');

        $mediaUrl = $model->getFirstMediaUrl($collectionName);

        return $mediaUrl ? str_replace($appUrl, $erpUrl, $mediaUrl) : null;
    }
}
