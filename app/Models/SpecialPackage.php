<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'package_name',
        'price',
        'description',
        'sub_point1',
        'sub_point2',
    ];

    protected $casts = [
        'description' => 'string',
        'package_name' => 'string',
    ];


    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
