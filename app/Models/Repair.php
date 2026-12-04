<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Repair extends Model
{
    protected $fillable = [
        'customer_id',
        'device_type',
        'brand',
        'model',
        'problem_description',
        'status',
        'date_received',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function parts()
    {
        return $this->hasMany(Part::class);
    }

    public function billing()
    {
        return $this->hasOne(Billing::class);
    }
}
