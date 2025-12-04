<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Addon extends Model
{
    protected $fillable = [
        'name',
        'price',
        'description',
        'service_id',
    ];

    /**
     * Define the relationship with the `Service` model.
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }


}
