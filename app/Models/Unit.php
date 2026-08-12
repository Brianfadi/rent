<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['property_id', 'unit_number', 'unit_type', 'rent_amount', 'deposit_amount', 'status', 'floor', 'size_sqm', 'features', 'amenities', 'notes'])]
class Unit extends Model
{
    protected function casts(): array
    {
        return [
            'features' => 'array',
            'amenities' => 'array',
            'rent_amount' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
        ];
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function currentLease()
    {
        return $this->hasOne(Lease::class)->where('status', 'active');
    }
}
