<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['tenant_id', 'type', 'subject', 'description', 'status', 'admin_response'])]
class Complaint extends Model
{
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
