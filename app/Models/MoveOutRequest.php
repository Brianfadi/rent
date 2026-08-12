<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['tenant_id', 'lease_id', 'requested_move_out_date', 'reason', 'status', 'admin_notes', 'inspection_completed', 'deposit_refund_amount', 'deposit_refunded'])]
class MoveOutRequest extends Model
{
    protected function casts(): array
    {
        return [
            'inspection_completed' => 'boolean',
            'deposit_refunded' => 'boolean',
            'deposit_refund_amount' => 'decimal:2',
        ];
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }
}
