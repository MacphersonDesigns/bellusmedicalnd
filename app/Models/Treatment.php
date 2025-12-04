<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
      /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'base_title',
        'base_price',
        'additional_title',
        'additional_price',
        'description',
        'service_id',
        'comparison_price',
    ];

    /**
     * Define the relationship with the `Service` model.
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }


}
