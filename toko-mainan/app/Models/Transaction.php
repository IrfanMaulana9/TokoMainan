<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'mainan_id',
        'nama_pembeli',
        'alamat_pembeli',
        'jumlah',
        'total_harga',
        'status',
        'stripe_payment_intent_id',
        'payment_status',
        'paid_at',
        'payment_method',
        'payment_submethod',
        'payment_details',
        'payment_proof',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function mainan()
    {
        return $this->belongsTo(Mainan::class);
    }

    public function scopeCompleted($query)
    {
        return $query->where('payment_status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopeByUser($query, $userName)
    {
        return $query->where('nama_pembeli', $userName);
    }

    public function scopeByPaymentMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->payment_status) {
            'completed' => 'success',
            'pending' => 'warning',
            'failed' => 'danger',
            'refunded' => 'info',
            'pending_verification' => 'secondary',
            default => 'secondary',
        };
    }
}
