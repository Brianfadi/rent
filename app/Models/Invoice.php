<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['invoice_number', 'lease_id', 'tenant_id', 'unit_id', 'amount', 'late_penalty', 'total_amount', 'due_date', 'status', 'period_start', 'period_end', 'notes'])]
class Invoice extends Model
{
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'period_start' => 'date',
            'period_end' => 'date',
            'amount' => 'decimal:2',
            'late_penalty' => 'decimal:2',
            'total_amount' => 'decimal:2',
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

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
