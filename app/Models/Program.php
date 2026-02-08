<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'target_amount',
        'deadline',
        'is_active',
    ];

    protected $casts = [
        'deadline' => 'date',
        'is_active' => 'boolean',
        'target_amount' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS (AUTO CALCULATION)
    |--------------------------------------------------------------------------
    */

    // Total donasi terkumpul
    public function getTotalCollectedAttribute()
    {
        return $this->donations()->sum('amount');
    }

    // Progress dalam persen
    public function getProgressPercentageAttribute()
    {
        if ($this->target_amount == 0) {
            return 0;
        }

        return min(
            100,
            round(($this->total_collected / $this->target_amount) * 100)
        );
    }

    // Sisa hari menuju deadline
    public function getRemainingDaysAttribute()
    {
        if (!$this->deadline) {
            return null;
        }

        return now()->diffInDays($this->deadline, false);
    }
}
