<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'id_number',
    ];

    // -------------------------------------------------------
    // RELATIONSHIPS
    // -------------------------------------------------------

    /** A customer owns many vehicles */
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    /** A customer has many services (through vehicles) */
    public function services(): HasManyThrough
    {
        return $this->hasManyThrough(Service::class, Vehicle::class);
    }

    // -------------------------------------------------------
    // HELPERS
    // -------------------------------------------------------

    /** Full display label for dropdowns */
    public function getDisplayLabelAttribute(): string
    {
        return "{$this->name} — {$this->phone}";
    }

    /** Search customers by name or phone */
    public function scopeSearch($query, string $term)
    {
        return $query->where('name', 'like', "%{$term}%")
                     ->orWhere('phone', 'like', "%{$term}%")
                     ->orWhere('email', 'like', "%{$term}%");
    }
}
