<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'plate_number',
        'make',
        'model',
        'category',
        'chassis_number',
        'color',
        'year_of_manufacture',
        'current_mileage',
        'next_service_mileage',
        'next_service_date',
    ];

    protected $casts = [
        'next_service_date' => 'date',
        'current_mileage'   => 'integer',
    ];

    // -------------------------------------------------------
    // RELATIONSHIPS
    // -------------------------------------------------------

    /** Vehicle belongs to one customer */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** Vehicle has many services */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    /** Latest service record */
    public function latestService()
    {
        return $this->hasOne(Service::class)->latestOfMany();
    }

    // -------------------------------------------------------
    // HELPERS
    // -------------------------------------------------------

    /** Short label: plate + make + model */
    public function getDisplayLabelAttribute(): string
    {
        return "{$this->plate_number} — {$this->make} {$this->model}";
    }

    /** Is this vehicle overdue for service? */
    public function isOverdue(): bool
    {
        if ($this->next_service_date && $this->next_service_date->isPast()) {
            return true;
        }
        if ($this->next_service_mileage && $this->current_mileage >= $this->next_service_mileage) {
            return true;
        }
        return false;
    }

    /** Search vehicles by plate number */
    public function scopeSearch($query, string $term)
    {
        return $query->where('plate_number', 'like', "%{$term}%")
                     ->orWhere('chassis_number', 'like', "%{$term}%")
                     ->orWhere('make', 'like', "%{$term}%");
    }
}
