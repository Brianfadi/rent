<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'first_name', 'last_name', 'email', 'phone', 'id_number', 'id_type', 'occupation', 'employer_name', 'employer_phone', 'employer_address', 'emergency_contact_name', 'emergency_contact_phone', 'photo', 'date_of_birth', 'gender', 'notes', 'documents', 'is_active'])]
class Tenant extends Model
{
    protected function casts(): array
    {
        return [
            'documents'    => 'array',
            'is_active'    => 'boolean',
            'date_of_birth' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }

    public function activeLease()
    {
        return $this->hasOne(Lease::class)->where('status', 'active');
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function utilities()
    {
        return $this->hasMany(Utility::class);
    }

    public function visitors()
    {
        return $this->hasMany(Visitor::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function moveOutRequests()
    {
        return $this->hasMany(MoveOutRequest::class);
    }

    public function leaseRenewalRequests()
    {
        return $this->hasMany(LeaseRenewalRequest::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
