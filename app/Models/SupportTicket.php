<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['tenant_id', 'subject', 'description', 'priority', 'status', 'admin_notes'])]
class SupportTicket extends Model
{
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
