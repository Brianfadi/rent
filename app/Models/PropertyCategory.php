<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'slug', 'description', 'image'])]
class PropertyCategory extends Model
{
    public function properties()
    {
        return $this->hasMany(Property::class, 'category', 'slug');
    }
}
