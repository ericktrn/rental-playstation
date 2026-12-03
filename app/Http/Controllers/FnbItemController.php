<?php

namespace App\Http\Controllers;

use App\Models\FnbItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FnbItemController extends Controller
{
    public function index(Request $request): View
    {
        $query = FnbItem::orderBy('category')->orderBy('name');

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }

        $fnbItems = $query->get();

        return view('fnb.index', compact('fnbItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['Makanan', 'Minuman', 'Snack', 'Paket'])],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $item = FnbItem::create([
            'name' => trim($validated['name']),
            'category' => $validated['category'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'is_available' => $request->has('is_available') ? $request->boolean('is_available') : true,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('fnb.index')
            ->with('success', 'Menu F&B "' . $item->name . '" berhasil ditambahkan.');
    }

    public function update(Request $request, FnbItem $fnb): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['Makanan', 'Minuman', 'Snack', 'Paket'])],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $fnb->update([
            'name' => trim($validated['name']),
            'category' => $validated['category'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'is_available' => $request->has('is_available') ? $request->boolean('is_available') : true,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('fnb.index')
            ->with('success', 'Menu F&B "' . $fnb->name . '" berhasil diperbarui.');
    }

    public function destroy(FnbItem $fnb): RedirectResponse
    {
        $name = $fnb->name;
        $fnb->delete();

        return redirect()->route('fnb.index')
            ->with('success', 'Menu F&B "' . $name . '" berhasil dihapus.');
    }
}
