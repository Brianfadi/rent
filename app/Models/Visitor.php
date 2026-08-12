<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['tenant_id', 'visitor_name', 'phone', 'id_number', 'visit_date', 'visit_time', 'purpose', 'pass_code', 'status'])]
class Visitor extends Model
{
    protected $casts = [
        'visit_date' => 'date',
    ];
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
