<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    // Regular service: every 5000 km or 90 days
    const REGULAR_KM_INTERVAL = 5000;
    const REGULAR_DAY_INTERVAL = 90;

    // Full service: every 10000 km or 180 days
    const FULL_KM_INTERVAL = 10000;
    const FULL_DAY_INTERVAL = 180;

    protected $fillable = [
        'garage_entry_no',
        'vehicle_id',
        'customer_id',
        'service_type',
        'service_type_id',
        'driver_name',
        'driver_phone',
        'driver_email',
        'mileage_at_service',
        'next_service_mileage',
        'next_service_date',
        'status',
        'notes',
        'labour_cost',
        'parts_cost',
        'total_cost',
        'created_by',
    ];

    protected $casts = [
        'next_service_date' => 'date',
        'labour_cost' => 'decimal:2',
        'parts_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    // -------------------------------------------------------
    // RELATIONSHIPS
    // -------------------------------------------------------

    /** Service belongs to one vehicle */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** Service belongs to one customer */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** Service has one checklist */
    public function checklist(): HasOne
    {
        return $this->hasOne(ServiceChecklist::class);
    }

    /** Service has many parts replacements */
    public function parts(): HasMany
    {
        return $this->hasMany(Part::class);
    }

    /** Service has many repairs/diagnostics */
    public function repairs(): HasMany
    {
        return $this->hasMany(Repair::class);
    }

    /** Service has many payments */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** Technician/user who created the service */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Service has one service type */
    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    // -------------------------------------------------------
    // HELPERS
    // -------------------------------------------------------

    /** Auto-generate garage entry number */
    public static function generateEntryNumber(): string
    {
        $year = Carbon::now()->year;
        $count = self::whereYear('created_at', $year)->count() + 1;
        return 'AGMS-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    /** Calculate next service mileage based on service type name */
    public function calculateNextServiceMileage(): int
    {
        $name = $this->serviceType ? $this->serviceType->name : ($this->service_type ?? '');

        $interval = str_contains($name, 'Full')
            ? self::FULL_KM_INTERVAL
            : self::REGULAR_KM_INTERVAL;

        return $this->mileage_at_service + $interval;
    }

    /** Calculate next service date based on service type name */
    public function calculateNextServiceDate(): Carbon
    {
        $name = $this->serviceType ? $this->serviceType->name : ($this->service_type ?? '');

        $days = str_contains($name, 'Full')
            ? self::FULL_DAY_INTERVAL
            : self::REGULAR_DAY_INTERVAL;

        return Carbon::now()->addDays($days);
    }

    /** Recalculate and save total cost */
    public function recalculateTotalCost(): void
    {
        $this->parts_cost = $this->parts()->sum('total_price');
        $this->total_cost = $this->labour_cost + $this->parts_cost
            + $this->repairs()->sum('repair_cost');
        $this->save();
    }

    /** Total amount paid so far */
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()
            ->where(function ($query) {
                $query->where('payment_method', 'Cash')
                    ->orWhereNotNull('mpesa_transaction_code');
            })
            ->sum('amount_paid');
    }

    /** Outstanding balance */
    public function getBalanceAttribute(): float
    {
        return $this->total_cost - $this->total_paid;
    }

    /** Overall payment status */
    public function getPaymentStatusAttribute(): string
    {
        if ($this->total_paid <= 0)
            return 'Unpaid';
        if ($this->total_paid < $this->total_cost)
            return 'Partial';
        return 'Paid';
    }

    /** Scope: filter by status */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /** Scope: filter by service type */
    public function scopeServiceType($query, string $type)
    {
        return $query->where('service_type', $type);
    }
}
