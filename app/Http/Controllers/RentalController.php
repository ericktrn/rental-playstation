<?php

namespace App\Http\Controllers;

use App\Models\FnbItem;
use App\Models\Game;
use App\Models\PlaystationUnit;
use App\Models\Rental;
use App\Models\RentalFnbItem;
use App\Services\RentalPricingService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function __construct(private readonly RentalPricingService $pricingService)
    {
    }

    public function index(Request $request): View
    {
        $query = Rental::with(['unit', 'user', 'handler', 'fnbItems.fnbItem', 'games'])->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('rental_type')) {
            $query->where('rental_type', $request->string('rental_type'));
        }
        if ($request->filled('search')) {
            $s = trim($request->string('search'));
            $query->where(function ($q) use ($s) {
                $q->where('invoice_number', 'like', "%{$s}%")
                  ->orWhere('customer_name', 'like', "%{$s}%")
                  ->orWhere('customer_phone', 'like', "%{$s}%");
            });
        }

        $rentals = $query->get();
        $units = PlaystationUnit::orderBy('code')->get();
        $fnbItems = FnbItem::where('is_available', true)->where('stock', '>', 0)->orderBy('name')->get();
        $games = Game::orderBy('title')->get();

        return view('rentals.index', compact('rentals', 'units', 'fnbItems', 'games'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'playstation_unit_id' => ['required', 'exists:playstation_units,id'],
            'rental_type' => ['required', Rule::in(['onsite_package', 'onsite_open', 'online_booking_onsite', 'take_home'])],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'customer_nik' => ['nullable', 'string', 'max:32'],
            'collateral_type' => ['nullable', Rule::in(['None', 'KTP', 'SIM', 'Kartu Pelajar', 'Deposit'])],
            'start_time' => ['nullable', 'date'],
            'duration_hours' => ['nullable', 'integer', 'min:1', 'max:24'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:30'],
            'extra_controllers' => ['nullable', 'integer', 'min:0', 'max:4'],
            'payment_method' => ['required', Rule::in(['cash', 'qris', 'transfer'])],
            'payment_status' => ['nullable', Rule::in(['unpaid', 'waiting_verification', 'paid'])],
            'notes' => ['nullable', 'string', 'max:500'],
            'games' => ['nullable', 'array'],
            'games.*' => ['integer', 'exists:games,id'],
        ]);

        $unit = PlaystationUnit::findOrFail($validated['playstation_unit_id']);

        if ($unit->status === 'maintenance') {
            return back()->withInput()->with('error', 'Unit "' . $unit->name . '" sedang dalam status Maintenance.');
        }

        $rentalType = $validated['rental_type'];
        $startTime = ! empty($validated['start_time']) ? Carbon::parse($validated['start_time']) : now();
        $hours = (int) ($validated['duration_hours'] ?? 1);
        $days = (int) ($validated['duration_days'] ?? 1);
        $extraControllers = (int) ($validated['extra_controllers'] ?? 0);

        $endTime = match ($rentalType) {
            'take_home' => $startTime->copy()->addDays(max(1, $days)),
            'onsite_open' => null,
            default => $startTime->copy()->addHours(max(1, $hours)),
        };

        $conflictEnd = $endTime ?? $startTime->copy()->addHours(2);

        if ($this->pricingService->hasScheduleConflict($unit->id, $startTime, $conflictEnd)) {
            return back()->withInput()->with('error', 'Jadwal unit "' . $unit->name . '" bentrok pada jam tersebut. Silakan pilih unit atau waktu lain.');
        }

        $baseAmount = $this->pricingService->calculateBaseAmount($unit, $rentalType, $hours, $days);
        $extraAmount = $this->pricingService->calculateExtraControllerAmount($rentalType, $extraControllers, $days);
        $totalAmount = $baseAmount + $extraAmount;

        $isImmediateOnsite = in_array($rentalType, ['onsite_package', 'onsite_open'], true);
        $status = $isImmediateOnsite ? 'active' : 'booked';
        $paymentStatus = $validated['payment_status'] ?? ($isImmediateOnsite && $rentalType === 'onsite_package' ? 'paid' : 'unpaid');

        $rental = Rental::create([
            'invoice_number' => $this->pricingService->generateInvoiceNumber(),
            'user_id' => null,
            'customer_name' => trim($validated['customer_name']),
            'customer_phone' => $validated['customer_phone'] ?? null,
            'customer_nik' => $validated['customer_nik'] ?? null,
            'collateral_type' => $validated['collateral_type'] ?? ($rentalType === 'take_home' ? 'KTP' : 'None'),
            'playstation_unit_id' => $unit->id,
            'handled_by' => $request->user()?->id,
            'rental_type' => $rentalType,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration_hours' => $rentalType !== 'take_home' && $rentalType !== 'onsite_open' ? $hours : null,
            'duration_days' => $rentalType === 'take_home' ? $days : null,
            'extra_controllers' => $extraControllers,
            'base_amount' => $baseAmount,
            'fnb_amount' => 0,
            'extra_amount' => $extraAmount,
            'late_fee' => 0,
            'discount_amount' => 0,
            'total_amount' => $totalAmount,
            'payment_method' => $validated['payment_method'],
            'payment_status' => $paymentStatus,
            'status' => $status,
            'notes' => $validated['notes'] ?? null,
        ]);

        if (! empty($validated['games'])) {
            $rental->games()->sync($validated['games']);
        }

        if ($status === 'active') {
            $unit->update(['status' => 'in_use']);
        } elseif ($status === 'booked' && $unit->status === 'available') {
            $unit->update(['status' => 'booked']);
        }

        return back()->with('success', 'Sesi / transaksi ' . $rental->invoice_number . ' pada "' . $unit->name . '" berhasil dibuat.');
    }

    public function show(Rental $rental): View
    {
        $rental->load(['unit', 'user', 'handler', 'fnbItems.fnbItem', 'games']);
        $fnbItems = FnbItem::where('is_available', true)->where('stock', '>', 0)->orderBy('name')->get();

        return view('rentals.show', compact('rental', 'fnbItems'));
    }

    public function update(Request $request, Rental $rental): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'customer_nik' => ['nullable', 'string', 'max:32'],
            'collateral_type' => ['required', Rule::in(['None', 'KTP', 'SIM', 'Kartu Pelajar', 'Deposit'])],
            'status' => ['required', Rule::in(['pending_approval', 'booked', 'active', 'completed', 'overdue', 'cancelled'])],
            'payment_status' => ['required', Rule::in(['unpaid', 'waiting_verification', 'paid', 'refunded'])],
            'payment_method' => ['required', Rule::in(['cash', 'qris', 'transfer'])],
            'discount_amount' => ['nullable', 'integer', 'min:0'],
            'late_fee' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $rental->fill([
            'customer_name' => trim($validated['customer_name']),
            'customer_phone' => $validated['customer_phone'] ?? null,
            'customer_nik' => $validated['customer_nik'] ?? null,
            'collateral_type' => $validated['collateral_type'],
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
            'payment_method' => $validated['payment_method'],
            'discount_amount' => (int) ($validated['discount_amount'] ?? $rental->discount_amount),
            'late_fee' => (int) ($validated['late_fee'] ?? $rental->late_fee),
            'notes' => $validated['notes'] ?? null,
        ]);

        $rental->recalculateTotals();
        $this->syncUnitStatus($rental->unit);

        return redirect()->route('rentals.show', $rental)
            ->with('success', 'Data transaksi ' . $rental->invoice_number . ' berhasil diperbarui.');
    }

    public function addFnb(Request $request, Rental $rental): RedirectResponse
    {
        $validated = $request->validate([
            'fnb_item_id' => ['required', 'exists:fnb_items,id'],
            'qty' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $item = FnbItem::findOrFail($validated['fnb_item_id']);
        $qty = (int) $validated['qty'];

        if ($item->stock < $qty) {
            return back()->with('error', 'Stok "' . $item->name . '" tidak mencukupi (tersisa: ' . $item->stock . ').');
        }

        $existingLine = RentalFnbItem::where('rental_id', $rental->id)
            ->where('fnb_item_id', $item->id)
            ->first();

        if ($existingLine) {
            $newQty = $existingLine->qty + $qty;
            $existingLine->update([
                'qty' => $newQty,
                'subtotal' => $newQty * $existingLine->price,
            ]);
        } else {
            RentalFnbItem::create([
                'rental_id' => $rental->id,
                'fnb_item_id' => $item->id,
                'qty' => $qty,
                'price' => $item->price,
                'subtotal' => $qty * $item->price,
            ]);
        }

        $item->decrement('stock', $qty);
        $rental->recalculateTotals();

        return back()->with('success', $qty . 'x "' . $item->name . '" berhasil ditambahkan ke tagihan ' . $rental->invoice_number . '.');
    }

    public function extendSession(Request $request, Rental $rental): RedirectResponse
    {
        $validated = $request->validate([
            'add_hours' => ['nullable', 'integer', 'min:1', 'max:24'],
            'add_days' => ['nullable', 'integer', 'min:1', 'max:14'],
        ]);

        $unit = $rental->unit;

        if ($rental->rental_type === 'take_home') {
            $addDays = max(1, (int) ($validated['add_days'] ?? 1));
            $rental->duration_days = ((int) $rental->duration_days) + $addDays;
            $rental->end_time = ($rental->end_time ?? now())->copy()->addDays($addDays);
            $rental->base_amount = $this->pricingService->calculateBaseAmount($unit, 'take_home', null, $rental->duration_days);
        } else {
            $addHours = max(1, (int) ($validated['add_hours'] ?? 1));
            $rental->duration_hours = ((int) $rental->duration_hours) + $addHours;
            $rental->end_time = ($rental->end_time ?? now())->copy()->addHours($addHours);
            $rental->base_amount = $this->pricingService->calculateBaseAmount($unit, 'onsite_package', $rental->duration_hours, null);
        }

        $rental->recalculateTotals();

        return back()->with('success', 'Durasi sesi ' . $rental->invoice_number . ' berhasil diperpanjang.');
    }

    public function verifyBooking(Request $request, Rental $rental): RedirectResponse
    {
        $action = $request->input('action', 'approve');

        if ($action === 'start') {
            $rental->update([
                'status' => 'active',
                'payment_status' => 'paid',
                'handled_by' => $request->user()?->id,
            ]);
            $rental->unit?->update(['status' => 'in_use']);

            return back()->with('success', 'Sesi rental ' . $rental->invoice_number . ' telah diaktifkan.');
        }

        $rental->update([
            'status' => 'booked',
            'payment_status' => 'paid',
            'handled_by' => $request->user()?->id,
        ]);
        $rental->unit?->update(['status' => 'booked']);

        return back()->with('success', 'Booking & pembayaran ' . $rental->invoice_number . ' berhasil diverifikasi.');
    }

    public function completeSession(Request $request, Rental $rental): RedirectResponse
    {
        $now = now();
        $unit = $rental->unit;

        if ($rental->rental_type === 'onsite_open') {
            $openCalc = $this->pricingService->calculateOpenBillAmount($unit, $rental->start_time, $now);
            $rental->base_amount = $openCalc['amount'];
            $rental->duration_hours = (int) ceil($openCalc['hours_billed']);
        } else {
            $lateFee = $this->pricingService->calculateLateFee($rental, $now);
            if ($request->filled('late_fee')) {
                $lateFee = max(0, (int) $request->input('late_fee'));
            }
            $rental->late_fee = $lateFee;
        }

        $rental->actual_end_time = $now;
        $rental->status = 'completed';
        $rental->payment_status = 'paid';
        if ($request->filled('payment_method')) {
            $rental->payment_method = $request->string('payment_method');
        }
        $rental->handled_by = $request->user()?->id ?? $rental->handled_by;
        $rental->recalculateTotals();

        $this->syncUnitStatus($unit);

        return back()->with('success', 'Transaksi ' . $rental->invoice_number . ' selesai. Total tagihan: Rp' . number_format($rental->total_amount, 0, ',', '.') . '.');
    }

    public function receipt(Rental $rental): View
    {
        $rental->load(['unit', 'user', 'handler', 'fnbItems.fnbItem', 'games']);
        return view('rentals.receipt', compact('rental'));
    }

    public function destroy(Rental $rental): RedirectResponse
    {
        $unit = $rental->unit;
        $inv = $rental->invoice_number;
        $rental->delete();

        if ($unit) {
            $this->syncUnitStatus($unit);
        }

        return redirect()->route('rentals.index')
            ->with('success', 'Data transaksi ' . $inv . ' berhasil dihapus.');
    }

    private function syncUnitStatus(?PlaystationUnit $unit): void
    {
        if (! $unit || $unit->status === 'maintenance') {
            return;
        }

        $hasActive = $unit->rentals()->whereIn('status', ['active', 'overdue'])->exists();
        if ($hasActive) {
            $unit->update(['status' => 'in_use']);
            return;
        }

        $hasBooked = $unit->rentals()->whereIn('status', ['pending_approval', 'booked'])->exists();
        if ($hasBooked) {
            $unit->update(['status' => 'booked']);
            return;
        }

        $unit->update(['status' => 'available']);
    }
}
