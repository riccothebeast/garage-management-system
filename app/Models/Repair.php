<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Repair extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'diagnosis',
        'repair_action',
        'repair_cost',
        'status',
    ];

    protected $casts = [
        'repair_cost' => 'decimal:2',
    ];

    // -------------------------------------------------------
    // RELATIONSHIPS
    // -------------------------------------------------------

    /** Repair belongs to one service */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    // -------------------------------------------------------
    // BOOT — keep service total cost in sync
    // -------------------------------------------------------

    protected static function booted(): void
    {
        static::saved(fn($repair) => $repair->service->recalculateTotalCost());
        static::deleted(fn($repair) => $repair->service->recalculateTotalCost());
    }
}
