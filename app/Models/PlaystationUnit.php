<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class PlaystationUnit extends Model
{
    protected $fillable = [
        'code',
        'name',
        'console_type',
        'service_mode',
        'room_category',
        'hourly_rate',
        'daily_rate',
        'controllers_count',
        'tv_spec',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'hourly_rate' => 'integer',
            'daily_rate' => 'integer',
            'controllers_count' => 'integer',
        ];
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'playstation_unit_id');
    }

    public function hasActiveOrBookedRental(): bool
    {
        if (in_array($this->status, ['in_use', 'booked'], true)) {
            return true;
        }

        if (! Schema::hasTable('rentals')) {
            return false;
        }

        return $this->rentals()
            ->whereIn('status', ['pending_approval', 'booked', 'active', 'overdue'])
            ->exists();
    }
}
