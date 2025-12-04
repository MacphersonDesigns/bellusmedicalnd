<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;

class Service extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'name',
        'description',
        'wellness_service_ids'
    ];

    protected $casts = [
      'wellness_service_ids' => 'array',
    ];

    public function treatments()
    {
        return $this->hasMany(Treatment::class);
    }

    /**
     * Define the relationship with the `Addon` model.
     */
    public function addons()
    {
        return $this->hasMany(Addon::class);
    }

    public function benefits()
    {
        return $this->hasMany(ServiceBenefit::class);
    }

    public function pricing()
    {
        return $this->hasOne(ServicesPricing::class, 'service_id');
    }

    public function servicePrice()
    {
        return $this->hasOne(ServicesPricing::class, 'service_id');
    }

    public function special_packages()
    {
        return $this->hasMany(SpecialPackage::class, 'service_id');
    }

    public function faqs()
    {
        return $this->hasMany(FAQ::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('service_image')->singleFile();
        $this->addMediaCollection('cover_service_image')->singleFile();
    }
}
