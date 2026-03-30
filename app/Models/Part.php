<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Part extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'part_name',
        'part_number',
        'quantity',
        'unit_price',
        'total_price',
    ];

    protected $casts = [
        'quantity'    => 'integer',
        'unit_price'  => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    // -------------------------------------------------------
    // RELATIONSHIPS
    // -------------------------------------------------------

    /** Part belongs to one service */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    // -------------------------------------------------------
    // BOOT — auto-calculate total_price & sync service cost
    // -------------------------------------------------------

    protected static function booted(): void
    {
        // Auto-compute total_price before saving
        static::saving(function ($part) {
            $part->total_price = $part->quantity * $part->unit_price;
        });

        // Keep service cost in sync
        static::saved(fn($part)   => $part->service->recalculateTotalCost());
        static::deleted(fn($part) => $part->service->recalculateTotalCost());
    }
}
