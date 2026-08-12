<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['lease_id', 'tenant_id', 'requested_new_end_date', 'proposed_rent_amount', 'notes', 'status', 'admin_notes'])]
class LeaseRenewalRequest extends Model
{
    protected function casts(): array
    {
        return [
            'requested_new_end_date' => 'date',
            'proposed_rent_amount' => 'decimal:2',
        ];
    }

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
