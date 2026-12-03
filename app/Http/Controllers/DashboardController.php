<?php

namespace App\Http\Controllers;

use App\Models\FnbItem;
use App\Models\Game;
use App\Models\PlaystationUnit;
use App\Models\Rental;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $units = PlaystationUnit::with(['rentals' => function ($query) {
            $query->whereIn('status', ['active', 'booked', 'pending_approval', 'overdue'])
                  ->with(['fnbItems.fnbItem', 'games'])
                  ->orderBy('start_time');
        }])->orderBy('code')->get();

        $fnbItems = FnbItem::where('is_available', true)->where('stock', '>', 0)->orderBy('name')->get();
        $games = Game::orderBy('title')->get();

        $stats = [
            'units_total' => $units->count(),
            'units_available' => $units->where('status', 'available')->count(),
            'units_in_use' => $units->where('status', 'in_use')->count(),
            'units_booked' => $units->where('status', 'booked')->count(),
            'pending_approvals' => Rental::where('status', 'pending_approval')->count(),
            'active_take_home' => Rental::where('rental_type', 'take_home')->whereIn('status', ['active', 'overdue'])->count(),
            'revenue_today' => (int) Rental::where('payment_status', 'paid')
                ->whereDate('created_at', today())
                ->sum('total_amount'),
            'revenue_total' => (int) Rental::where('payment_status', 'paid')->sum('total_amount'),
        ];

        $pendingRentals = Rental::with(['unit', 'user'])
            ->whereIn('status', ['pending_approval', 'booked'])
            ->orderBy('start_time')
            ->limit(8)
            ->get();

        return view('dashboard.index', compact('units', 'fnbItems', 'games', 'stats', 'pendingRentals'));
    }
}
