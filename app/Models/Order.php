<?php
// app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_amount', 
        'status',
        'payment_status',
        'payment_method',
        'payment_reference',
        'transaction_id',
        'paid_at',
        'shipping_address',
        'billing_address', 
        'notes',
    ];

    protected $casts = [
        'shipping_address' => 'array',
        'billing_address' => 'array',
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime'
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            $order->order_number = 'TL-' . strtoupper(Str::random(8));
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    // Methods
    public function markAsPaid($paymentData = null)
    {
        $this->update([
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'transaction_id' => $paymentData['reference'] ?? null,
            'payment_method' => $paymentData['channel'] ?? 'paystack',
            'paid_at' => now()
        ]);

        // TODO: Send email notification
        // TODO: Update inventory
    }

    // Paystack-specific methods
    public function initializePaystackPayment()
    {
        $paystack = new \App\Services\PaystackService();
        return $paystack->initializePayment([
            'email' => auth()->user()->email,
            'amount' => $this->total_amount * 100, // Convert to kobo
            'reference' => $this->order_number,
            'callback_url' => route('payment.verify'),
            'metadata' => [
                'order_id' => $this->id,
                'user_id' => $this->user_id,
                'order_number' => $this->order_number
            ]
        ]);
    }

    public function verifyPaystackPayment($reference)
    {
        $paystack = new \App\Services\PaystackService();
        return $paystack->verifyPayment($reference);
    }

    public function getFormattedTotalAttribute()
    {
        return '₦' . number_format($this->total_amount, 2);
    }

    public function getShippingAddressTextAttribute()
    {
        $address = $this->shipping_address;
        return "{$address['first_name']} {$address['last_name']}, {$address['address']}, {$address['city']}, {$address['state']} {$address['zip_code']}";
    }
}