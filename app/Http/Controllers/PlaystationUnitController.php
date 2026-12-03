<?php

namespace App\Http\Controllers;

use App\Models\PlaystationUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlaystationUnitController extends Controller
{
    public function index(Request $request): View
    {
        $query = PlaystationUnit::orderBy('code');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('console_type')) {
            $query->where('console_type', $request->string('console_type'));
        }
        if ($request->filled('service_mode')) {
            $query->where('service_mode', $request->string('service_mode'));
        }

        $units = $query->get();

        return view('consoles.index', compact('units'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:playstation_units,code'],
            'name' => ['required', 'string', 'max:120'],
            'console_type' => ['required', Rule::in(['PS3', 'PS4', 'PS5'])],
            'service_mode' => ['required', Rule::in(['onsite', 'take_home', 'both'])],
            'room_category' => ['required', Rule::in(['Reguler', 'VIP', 'VVIP', 'Take Home'])],
            'hourly_rate' => ['required', 'integer', 'min:0'],
            'daily_rate' => ['required', 'integer', 'min:0'],
            'controllers_count' => ['required', 'integer', 'min:1', 'max:8'],
            'tv_spec' => ['nullable', 'string', 'max:150'],
            'status' => ['required', Rule::in(['available', 'in_use', 'booked', 'maintenance'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $unit = PlaystationUnit::create($validated);

        return redirect()->route('consoles.index')
            ->with('success', 'Unit PlayStation "' . $unit->name . '" (' . $unit->code . ') berhasil ditambahkan.');
    }

    public function update(Request $request, PlaystationUnit $console): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('playstation_units', 'code')->ignore($console->id)],
            'name' => ['required', 'string', 'max:120'],
            'console_type' => ['required', Rule::in(['PS3', 'PS4', 'PS5'])],
            'service_mode' => ['required', Rule::in(['onsite', 'take_home', 'both'])],
            'room_category' => ['required', Rule::in(['Reguler', 'VIP', 'VVIP', 'Take Home'])],
            'hourly_rate' => ['required', 'integer', 'min:0'],
            'daily_rate' => ['required', 'integer', 'min:0'],
            'controllers_count' => ['required', 'integer', 'min:1', 'max:8'],
            'tv_spec' => ['nullable', 'string', 'max:150'],
            'status' => ['required', Rule::in(['available', 'in_use', 'booked', 'maintenance'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $console->update($validated);

        return redirect()->route('consoles.index')
            ->with('success', 'Data unit "' . $console->name . '" berhasil diperbarui.');
    }

    public function destroy(PlaystationUnit $console): RedirectResponse
    {
        if ($console->hasActiveOrBookedRental()) {
            return redirect()->route('consoles.index')
                ->with('error', 'Unit "' . $console->name . '" tidak dapat dihapus karena sedang digunakan atau memiliki jadwal booking aktif.');
        }

        $name = $console->name;
        $console->delete();

        return redirect()->route('consoles.index')
            ->with('success', 'Unit "' . $name . '" berhasil dihapus dari inventaris.');
    }
}
