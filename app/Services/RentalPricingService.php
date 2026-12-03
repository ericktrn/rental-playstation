<?php

namespace App\Services;

use App\Models\PlaystationUnit;
use App\Models\Rental;
use Carbon\Carbon;

class RentalPricingService
{
    public const EXTRA_CONTROLLER_RATE_ONSITE = 5000;
    public const EXTRA_CONTROLLER_RATE_DAILY = 15000;

    public function generateInvoiceNumber(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';
        $countToday = Rental::where('invoice_number', 'like', $prefix . '%')->count() + 1;

        return $prefix . str_pad((string) ($countToday + random_int(1, 899)), 4, '0', STR_PAD_LEFT);
    }

    public function hasScheduleConflict(int $unitId, Carbon $start, Carbon $end, ?int $ignoreRentalId = null): bool
    {
        $query = Rental::where('playstation_unit_id', $unitId)
            ->whereIn('status', ['pending_approval', 'booked', 'active', 'overdue']);

        if ($ignoreRentalId) {
            $query->where('id', '!=', $ignoreRentalId);
        }

        $activeRentals = $query->get();

        foreach ($activeRentals as $existing) {
            $existingStart = $existing->start_time;
            // Open bill sessions without an end_time block the next 3 hours by default while active
            $existingEnd = $existing->end_time ?? $existingStart->copy()->addHours(3);

            if ($start->lt($existingEnd) && $end->gt($existingStart)) {
                return true;
            }
        }

        return false;
    }

    public function calculateBaseAmount(PlaystationUnit $unit, string $rentalType, ?int $hours, ?int $days): int
    {
        if ($rentalType === 'take_home') {
            $d = max(1, (int) $days);
            return $d * (int) $unit->daily_rate;
        }

        if ($rentalType === 'onsite_open') {
            // Open bill base amount is calculated upon completion; starts at 1 hour minimum deposit/estimate
            return (int) $unit->hourly_rate;
        }

        $h = max(1, (int) $hours);
        return $h * (int) $unit->hourly_rate;
    }

    public function calculateExtraControllerAmount(string $rentalType, int $extraControllers, ?int $days = 1): int
    {
        if ($extraControllers <= 0) {
            return 0;
        }

        if ($rentalType === 'take_home') {
            return $extraControllers * self::EXTRA_CONTROLLER_RATE_DAILY * max(1, (int) $days);
        }

        return $extraControllers * self::EXTRA_CONTROLLER_RATE_ONSITE;
    }

    public function calculateOpenBillAmount(PlaystationUnit $unit, Carbon $start, Carbon $actualEnd): array
    {
        $minutes = max(15, (int) $start->diffInMinutes($actualEnd));
        // Round up to nearest 30 minutes (0.5 hour) with 1 hour minimum
        $halfHours = max(2, (int) ceil($minutes / 30));
        $hoursBilled = $halfHours * 0.5;
        $amount = (int) round($hoursBilled * $unit->hourly_rate);

        return [
            'hours_billed' => $hoursBilled,
            'amount' => $amount,
        ];
    }

    public function calculateLateFee(Rental $rental, Carbon $returnedAt): int
    {
        if (! $rental->end_time || $returnedAt->lte($rental->end_time)) {
            return 0;
        }

        $unit = $rental->unit;
        $lateMinutes = (int) $rental->end_time->diffInMinutes($returnedAt);

        // 15-minute grace period
        if ($lateMinutes <= 15) {
            return 0;
        }

        $lateHours = (int) ceil($lateMinutes / 60);

        if ($rental->rental_type === 'take_home') {
            // Take-home late fee: hourly_rate * 1.5 per late hour (capped at daily_rate * 1.5 per 24h)
            $hourlyPenalty = (int) round(($unit?->hourly_rate ?? 20000) * 1.5);
            return $lateHours * $hourlyPenalty;
        }

        return $lateHours * ($unit?->hourly_rate ?? 15000);
    }
}
