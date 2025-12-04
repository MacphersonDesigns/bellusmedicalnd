<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicesPricing extends Model
{
    use HasFactory;

    protected $table = 'services_pricing';

    protected $fillable = [
        'service_id', 'section_title', 'pricing', 'additional_pricing', 'extras'
    ];

    protected $casts = [
        'pricing' => 'array',
        'additional_pricing' => 'array',
        'extras' => 'array'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
