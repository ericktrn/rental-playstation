<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(Request $request): View
    {
        $query = Game::orderByDesc('is_featured')->orderBy('title');

        if ($request->filled('platform')) {
            $query->where('platform', $request->string('platform'));
        }
        if ($request->filled('search')) {
            $s = trim($request->string('search'));
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('genre', 'like', "%{$s}%");
            });
        }

        $games = $query->get();

        return view('games.index', compact('games'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'platform' => ['required', Rule::in(['PS3', 'PS4', 'PS5', 'PS4/PS5'])],
            'genre' => ['required', 'string', 'max:80'],
            'publisher' => ['nullable', 'string', 'max:100'],
            'release_year' => ['nullable', 'integer', 'min:1994', 'max:2030'],
            'stock_total' => ['required', 'integer', 'min:0'],
            'stock_available' => ['required', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 1;
        while (Game::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . (++$counter);
        }

        $game = Game::create([
            'title' => trim($validated['title']),
            'slug' => $slug,
            'platform' => $validated['platform'],
            'genre' => trim($validated['genre']),
            'publisher' => $validated['publisher'] ?? null,
            'release_year' => $validated['release_year'] ?? null,
            'stock_total' => $validated['stock_total'],
            'stock_available' => min($validated['stock_available'], $validated['stock_total']),
            'is_featured' => $request->boolean('is_featured'),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('games.index')
            ->with('success', 'Game "' . $game->title . '" berhasil ditambahkan ke katalog.');
    }

    public function update(Request $request, Game $game): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'platform' => ['required', Rule::in(['PS3', 'PS4', 'PS5', 'PS4/PS5'])],
            'genre' => ['required', 'string', 'max:80'],
            'publisher' => ['nullable', 'string', 'max:100'],
            'release_year' => ['nullable', 'integer', 'min:1994', 'max:2030'],
            'stock_total' => ['required', 'integer', 'min:0'],
            'stock_available' => ['required', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $game->update([
            'title' => trim($validated['title']),
            'platform' => $validated['platform'],
            'genre' => trim($validated['genre']),
            'publisher' => $validated['publisher'] ?? null,
            'release_year' => $validated['release_year'] ?? null,
            'stock_total' => $validated['stock_total'],
            'stock_available' => min($validated['stock_available'], $validated['stock_total']),
            'is_featured' => $request->boolean('is_featured'),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('games.index')
            ->with('success', 'Data game "' . $game->title . '" berhasil diperbarui.');
    }

    public function destroy(Game $game): RedirectResponse
    {
        $title = $game->title;
        $game->delete();

        return redirect()->route('games.index')
            ->with('success', 'Game "' . $title . '" berhasil dihapus dari katalog.');
    }
}
