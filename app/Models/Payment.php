<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'amount_paid',
        'payment_method',
        'mpesa_transaction_code',
        'mpesa_phone',
        'payment_status',
        'notes',
        'paid_at',
        'received_by',
        'merchant_request_id',
        'checkout_request_id',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    // -------------------------------------------------------
    // RELATIONSHIPS
    // -------------------------------------------------------

    /** Payment belongs to one service */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** User who received the payment */
    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    // -------------------------------------------------------
    // BOOT — auto-update payment_status on service after save
    // -------------------------------------------------------

    protected static function booted(): void
    {
        static::saved(function ($payment) {
            $service = $payment->service;
            $totalPaid = $service->payments()
                ->where(function ($query) {
                    $query->where('payment_method', 'Cash')
                        ->orWhereNotNull('mpesa_transaction_code');
                })
                ->sum('amount_paid');
            $totalCost = $service->total_cost;

            $status = match (true) {
                $totalPaid <= 0 => 'Unpaid',
                $totalPaid < $totalCost => 'Partial',
                default => 'Paid',
            };

            // Update status on all payments for this service
            self::where('service_id', $service->id)
                ->update(['payment_status' => $status]);
        });

        // Set paid_at timestamp automatically
        static::creating(function ($payment) {
            $payment->paid_at = $payment->paid_at ?? Carbon::now();
        });
    }

    // -------------------------------------------------------
    // HELPERS
    // -------------------------------------------------------

    /** Validate M-Pesa transaction code format */
    public static function isValidMpesaCode(string $code): bool
    {
        return (bool) preg_match('/^[A-Z0-9]{10}$/', strtoupper($code));
    }

    /** Scope: filter by payment method */
    public function scopeMethod($query, string $method)
    {
        return $query->where('payment_method', $method);
    }
}
