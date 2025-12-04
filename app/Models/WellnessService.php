<?php
// app/Models/Service.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class WellnessService extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'title',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('service_image')
            ->singleFile();
    }

    /*public function services()
    {
        return $this->hasMany(Service::class)->whereJsonContains('wellness_service_ids', $this->id);
    }*/

    // public function services()
    // {
    //     return $this->hasMany(Service::class, 'wellness_service_ids');
    // }

    public function services()
    {
        return Service::whereJsonContains('wellness_service_ids', $this->id)->get();
    }
}
