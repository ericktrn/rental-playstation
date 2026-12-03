<?php

namespace App\Http\Controllers;

use App\Models\FnbItem;
use App\Models\Game;
use App\Models\PlaystationUnit;
use App\Models\Rental;
use App\Services\RentalPricingService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerPortalController extends Controller
{
    public function __construct(private readonly RentalPricingService $pricingService)
    {
    }

    public function index(): View
    {
        $units = PlaystationUnit::orderBy('code')->get();
        $featuredGames = Game::orderByDesc('is_featured')->orderBy('title')->limit(8)->get();
        $fnbItems = FnbItem::where('is_available', true)->orderBy('category')->limit(8)->get();

        return view('portal.index', compact('units', 'featuredGames', 'fnbItems'));
    }

    public function booking(Request $request): View
    {
        $units = PlaystationUnit::where('status', '!=', 'maintenance')->orderBy('code')->get();
        $games = Game::where('stock_available', '>', 0)->orderBy('title')->get();
        $selectedUnitId = $request->integer('unit_id') ?: ($units->first()?->id ?? 0);
        $selectedMode = $request->string('mode')->toString() ?: 'online_booking_onsite';

        return view('portal.booking', compact('units', 'games', 'selectedUnitId', 'selectedMode'));
    }

    public function storeBooking(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'playstation_unit_id' => ['required', 'exists:playstation_units,id'],
            'rental_type' => ['required', Rule::in(['online_booking_onsite', 'take_home'])],
            'start_time' => ['required', 'date'],
            'duration_hours' => ['nullable', 'integer', 'min:1', 'max:12'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:14'],
            'extra_controllers' => ['nullable', 'integer', 'min:0', 'max:4'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'customer_nik' => ['nullable', 'string', 'max:32'],
            'collateral_type' => ['nullable', Rule::in(['None', 'KTP', 'SIM', 'Kartu Pelajar', 'Deposit'])],
            'payment_method' => ['required', Rule::in(['cash', 'qris', 'transfer'])],
            'notes' => ['nullable', 'string', 'max:500'],
            'games' => ['nullable', 'array', 'max:3'],
            'games.*' => ['integer', 'exists:games,id'],
        ]);

        $user = $request->user();
        $unit = PlaystationUnit::findOrFail($validated['playstation_unit_id']);

        if ($unit->status === 'maintenance') {
            return back()->withInput()->with('error', 'Unit "' . $unit->name . '" sedang dalam perawatan.');
        }

        $rentalType = $validated['rental_type'];
        $startTime = Carbon::parse($validated['start_time']);
        $hours = max(1, (int) ($validated['duration_hours'] ?? 2));
        $days = max(1, (int) ($validated['duration_days'] ?? 1));
        $extraControllers = (int) ($validated['extra_controllers'] ?? 0);

        $endTime = $rentalType === 'take_home'
            ? $startTime->copy()->addDays($days)
            : $startTime->copy()->addHours($hours);

        if ($this->pricingService->hasScheduleConflict($unit->id, $startTime, $endTime)) {
            return back()->withInput()->with('error', 'Jadwal pada unit "' . $unit->name . '" sudah terisi di jam tersebut. Silakan pilih waktu atau unit lain.');
        }

        $baseAmount = $this->pricingService->calculateBaseAmount($unit, $rentalType, $hours, $days);
        $extraAmount = $this->pricingService->calculateExtraControllerAmount($rentalType, $extraControllers, $days);
        $totalAmount = $baseAmount + $extraAmount;

        $collateralType = $validated['collateral_type'] ?? ($rentalType === 'take_home' ? 'KTP' : 'None');

        $rental = Rental::create([
            'invoice_number' => $this->pricingService->generateInvoiceNumber(),
            'user_id' => $user->id,
            'customer_name' => trim($validated['customer_name'] ?? $user->name),
            'customer_phone' => $validated['customer_phone'] ?? $user->phone,
            'customer_nik' => $validated['customer_nik'] ?? $user->identity_number,
            'collateral_type' => $collateralType,
            'playstation_unit_id' => $unit->id,
            'rental_type' => $rentalType,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration_hours' => $rentalType === 'online_booking_onsite' ? $hours : null,
            'duration_days' => $rentalType === 'take_home' ? $days : null,
            'extra_controllers' => $extraControllers,
            'base_amount' => $baseAmount,
            'fnb_amount' => 0,
            'extra_amount' => $extraAmount,
            'late_fee' => 0,
            'discount_amount' => 0,
            'total_amount' => $totalAmount,
            'payment_method' => $validated['payment_method'],
            'payment_status' => $validated['payment_method'] === 'cash' ? 'unpaid' : 'waiting_verification',
            'status' => 'pending_approval',
            'notes' => $validated['notes'] ?? null,
        ]);

        if (! empty($validated['games'])) {
            $rental->games()->sync($validated['games']);
        }

        if ($unit->status === 'available') {
            $unit->update(['status' => 'booked']);
        }

        return redirect()->route('portal.my-rentals')
            ->with('success', 'Pesanan ' . $rental->invoice_number . ' berhasil dikirim dan sedang menunggu konfirmasi kasir.');
    }

    public function myRentals(Request $request): View
    {
        $rentals = Rental::with(['unit', 'fnbItems.fnbItem', 'games'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->get();

        return view('portal.my-rentals', compact('rentals'));
    }

    public function cancelMyRental(Request $request, Rental $rental): RedirectResponse
    {
        if ($rental->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($rental->status !== 'pending_approval') {
            return back()->with('error', 'Hanya pesanan yang masih berstatus menunggu konfirmasi yang dapat dibatalkan sendiri.');
        }

        $rental->update(['status' => 'cancelled']);

        $unit = $rental->unit;
        if ($unit && ! $unit->rentals()->whereIn('status', ['pending_approval', 'booked', 'active', 'overdue'])->exists()) {
            $unit->update(['status' => 'available']);
        }

        return redirect()->route('portal.my-rentals')
            ->with('success', 'Pesanan ' . $rental->invoice_number . ' berhasil dibatalkan.');
    }
}
