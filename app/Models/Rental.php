<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rental extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_nik',
        'collateral_type',
        'collateral_proof_path',
        'playstation_unit_id',
        'handled_by',
        'rental_type',
        'start_time',
        'end_time',
        'actual_end_time',
        'duration_hours',
        'duration_days',
        'extra_controllers',
        'base_amount',
        'fnb_amount',
        'extra_amount',
        'late_fee',
        'discount_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'payment_proof_path',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'actual_end_time' => 'datetime',
            'duration_hours' => 'integer',
            'duration_days' => 'integer',
            'extra_controllers' => 'integer',
            'base_amount' => 'integer',
            'fnb_amount' => 'integer',
            'extra_amount' => 'integer',
            'late_fee' => 'integer',
            'discount_amount' => 'integer',
            'total_amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(PlaystationUnit::class, 'playstation_unit_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function fnbItems(): HasMany
    {
        return $this->hasMany(RentalFnbItem::class);
    }

    public function games(): BelongsToMany
    {
        return $this->belongsToMany(Game::class, 'rental_games')->withTimestamps();
    }

    public function recalculateTotals(): void
    {
        $fnbSum = (int) $this->fnbItems()->sum('subtotal');
        $this->fnb_amount = $fnbSum;
        $this->total_amount = max(0, (int) $this->base_amount + $fnbSum + (int) $this->extra_amount + (int) $this->late_fee - (int) $this->discount_amount);
        $this->save();
    }
}
