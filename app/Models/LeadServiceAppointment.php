<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadServiceAppointment extends Model
{
    use HasFactory;

    // Define the table associated with the model
    protected $table = 'lead_service_appointments';

    protected $fillable = [
        'service_id',
        'lead_id',
        'user_id',
        'total_price',
        'addons_id',
        'treatment_id',
    ];

    protected $casts = [
        'addons_id' => 'array',
        'total_price' => 'decimal:2',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function treatment()
    {
        return $this->belongsTo(Treatment::class, 'treatment_id');
    }

    public function addons()
    {
        return $this->belongsToMany(Addon::class, 'appointment_addon', 'appointment_id', 'addon_id');
    }
}
