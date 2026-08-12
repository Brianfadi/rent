<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['name', 'description', 'address', 'city', 'state', 'zip', 'country', 'category', 'property_type', 'status', 'image', 'images', 'documents', 'amenities', 'google_map_location', 'property_code', 'created_by', 'owner_id'])]
class Property extends Model
{
    protected function casts(): array
    {
        return [
            'documents' => 'array',
            'images' => 'array',
            'amenities' => 'array',
        ];
    }

    public function units()
    {
        return $this->hasMany(Unit::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }

    public function category()
    {
        return $this->belongsTo(PropertyCategory::class, 'category', 'slug');
    }

    public function getOccupiedUnitsCountAttribute()
    {
        return $this->units()->where('status', 'occupied')->count();
    }

    public function getVacantUnitsCountAttribute()
    {
        return $this->units()->where('status', 'vacant')->count();
    }
}
